<?php

namespace App\Http\Controllers;

use App\Http\Requests\LookupApplicationsRequest;
use App\Http\Requests\SaveCreditDraftRequest;
use App\Services\CreditApplicationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class DraftCreditApplicationController extends Controller
{
    public function store(
        SaveCreditDraftRequest $request,
        CreditApplicationService $applications,
    ): JsonResponse {
        $draft = $applications->saveDraft($request->validated());

        return response()->json([
            'draft_id' => $draft->id,
            'estimated_monthly_payment' => $draft->estimated_monthly_payment,
            'formatted_estimated_monthly_payment' => $this->money($draft->estimated_monthly_payment),
            'saved_at' => $draft->updated_at?->format('H:i'),
        ]);
    }

    public function continue(
        LookupApplicationsRequest $request,
        CreditApplicationService $applications,
    ): RedirectResponse {
        $data = $request->validated();
        $applicant = $applications->findApplicant($data);

        if (! $applicant || ! $applications->activeDraftFor($applicant)) {
            return redirect()
                ->route('applications.create')
                ->with('status', 'No encontramos un borrador activo con esos datos.');
        }

        return redirect()
            ->route('applications.create', $data)
            ->with('status', 'Borrador encontrado. Puedes continuar desde donde quedaste.');
    }

    private function money(?int $amount): ?string
    {
        if ($amount === null) {
            return null;
        }

        return '$'.number_format($amount, 0, ',', '.').' COP';
    }
}
