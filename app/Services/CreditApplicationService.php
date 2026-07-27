<?php

namespace App\Services;

use App\Enums\CreditApplicationStatus;
use App\Enums\PersonType;
use App\Models\Applicant;
use App\Models\CreditApplication;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class CreditApplicationService
{
    public function __construct(
        private readonly CreditApplicationCalculator $calculator,
    ) {
    }

    public function saveDraft(array $data): CreditApplication
    {
        return DB::transaction(function () use ($data): CreditApplication {
            $applicant = $this->findOrCreateApplicant($data);
            $this->syncProfile($applicant, $data);

            $draft = CreditApplication::query()->updateOrCreate(
                ['active_draft_key' => $this->draftKey($applicant)],
                [
                    'applicant_id' => $applicant->id,
                    'person_type' => $applicant->person_type,
                    'requested_amount' => Arr::get($data, 'requested_amount'),
                    'term_months' => Arr::get($data, 'term_months'),
                    'credit_purpose' => Arr::get($data, 'credit_purpose'),
                    'status' => CreditApplicationStatus::Draft,
                    'estimated_monthly_payment' => $this->estimatedPayment($data),
                ],
            );

            return $draft->load(['applicant.naturalProfile', 'applicant.legalProfile']);
        });
    }

    public function submit(array $data): CreditApplication
    {
        return DB::transaction(function () use ($data): CreditApplication {
            $applicant = $this->findOrCreateApplicant($data);
            $this->syncProfile($applicant, $data);

            $application = CreditApplication::query()->firstOrNew([
                'active_draft_key' => $this->draftKey($applicant),
            ]);

            $application->fill([
                'applicant_id' => $applicant->id,
                'person_type' => $applicant->person_type,
                'requested_amount' => (int) $data['requested_amount'],
                'term_months' => (int) $data['term_months'],
                'credit_purpose' => $data['credit_purpose'],
                'status' => CreditApplicationStatus::Received,
                'estimated_monthly_payment' => $this->calculator->monthlyPayment(
                    (int) $data['requested_amount'],
                    (int) $data['term_months'],
                ),
                'active_draft_key' => null,
                'submitted_at' => now(),
            ]);

            $application->save();

            return $application->load(['applicant.naturalProfile', 'applicant.legalProfile']);
        });
    }

    public function findApplicant(array $data): ?Applicant
    {
        $query = Applicant::query()
            ->where('person_type', $data['person_type'])
            ->where('email', $this->normalizeEmail($data['email']));

        if ($data['person_type'] === PersonType::Natural->value) {
            $query->where('document_number', $this->normalizeIdentity($data['document_number'] ?? null));
        } else {
            $query->where('nit', $this->normalizeIdentity($data['nit'] ?? null));
        }

        return $query->first();
    }

    public function activeDraftFor(Applicant $applicant): ?CreditApplication
    {
        return $applicant->creditApplications()
            ->where('status', CreditApplicationStatus::Draft->value)
            ->where('active_draft_key', $this->draftKey($applicant))
            ->with(['applicant.naturalProfile', 'applicant.legalProfile'])
            ->first();
    }

    public function submittedApplicationsFor(Applicant $applicant)
    {
        return $applicant->creditApplications()
            ->where('status', '!=', CreditApplicationStatus::Draft->value)
            ->latest('submitted_at')
            ->latest()
            ->get();
    }

    private function findOrCreateApplicant(array $data): Applicant
    {
        $personType = $data['person_type'];
        $email = $this->normalizeEmail($data['email']);
        $identity = $personType === PersonType::Natural->value
            ? ['document_number' => $this->normalizeIdentity($data['document_number'] ?? null), 'nit' => null]
            : ['document_number' => null, 'nit' => $this->normalizeIdentity($data['nit'] ?? null)];

        return Applicant::query()->firstOrCreate(
            ['person_type' => $personType, 'email' => $email] + $identity,
            ['person_type' => $personType, 'email' => $email] + $identity,
        );
    }

    private function syncProfile(Applicant $applicant, array $data): void
    {
        if ($applicant->person_type === PersonType::Natural) {
            $applicant->naturalProfile()->updateOrCreate(
                ['applicant_id' => $applicant->id],
                [
                    'first_names' => Arr::get($data, 'first_names'),
                    'last_names' => Arr::get($data, 'last_names'),
                    'birth_date' => Arr::get($data, 'birth_date'),
                    'phone' => Arr::get($data, 'phone'),
                ],
            );

            return;
        }

        $applicant->legalProfile()->updateOrCreate(
            ['applicant_id' => $applicant->id],
            [
                'business_name' => Arr::get($data, 'business_name'),
                'phone' => Arr::get($data, 'phone'),
            ],
        );
    }

    private function estimatedPayment(array $data): ?int
    {
        if (empty($data['requested_amount']) || empty($data['term_months'])) {
            return null;
        }

        return $this->calculator->monthlyPayment((int) $data['requested_amount'], (int) $data['term_months']);
    }

    private function draftKey(Applicant $applicant): string
    {
        return 'applicant:'.$applicant->id;
    }

    private function normalizeEmail(string $email): string
    {
        return mb_strtolower(trim($email));
    }

    private function normalizeIdentity(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        return trim($value);
    }
}
