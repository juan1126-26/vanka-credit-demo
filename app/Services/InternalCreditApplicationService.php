<?php

namespace App\Services;

use App\Enums\CreditApplicationStatus;
use App\Models\CreditApplication;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InternalCreditApplicationService
{
    public function approve(CreditApplication $application, User $user, array $data): CreditApplication
    {
        $this->ensureActionable($application);

        return $this->transition($application, $user, CreditApplicationStatus::Approved, [
            'approved_amount' => (int) $data['approved_amount'],
            'approved_term_months' => (int) $data['approved_term_months'],
            'approved_monthly_rate' => $data['approved_monthly_rate'],
            'analyst_note' => $data['analyst_note'],
        ]);
    }

    public function reject(CreditApplication $application, User $user, string $note): CreditApplication
    {
        $this->ensureActionable($application);

        return $this->transition($application, $user, CreditApplicationStatus::Rejected, [
            'analyst_note' => $note,
        ]);
    }

    public function requestMoreInformation(CreditApplication $application, User $user, string $note): CreditApplication
    {
        $this->ensureActionable($application);

        // Fase 2 no define un estado "more_information"; usamos analyzed para indicar revision con informacion pendiente.
        return $this->transition($application, $user, CreditApplicationStatus::Analyzed, [
            'analyst_note' => $note,
        ]);
    }

    private function transition(
        CreditApplication $application,
        User $user,
        CreditApplicationStatus $newStatus,
        array $attributes,
    ): CreditApplication {
        return DB::transaction(function () use ($application, $user, $newStatus, $attributes): CreditApplication {
            $previousStatus = $application->status;

            $application->fill($attributes + [
                'status' => $newStatus,
                'decided_by' => $user->id,
                'decided_at' => now(),
            ]);
            $application->save();

            $application->histories()->create([
                'user_id' => $user->id,
                'previous_status' => $previousStatus,
                'new_status' => $newStatus,
                'note' => $attributes['analyst_note'] ?? null,
            ]);

            return $application->load(['applicant.naturalProfile', 'applicant.legalProfile', 'histories.user', 'decisionUser']);
        });
    }

    private function ensureActionable(CreditApplication $application): void
    {
        if (! in_array($application->status, [CreditApplicationStatus::Received, CreditApplicationStatus::Analyzed], true)) {
            throw ValidationException::withMessages([
                'application' => 'Esta solicitud ya tiene una decision final o no puede ser gestionada.',
            ]);
        }
    }
}
