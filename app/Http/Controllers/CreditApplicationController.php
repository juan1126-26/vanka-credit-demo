<?php

namespace App\Http\Controllers;

use App\Enums\CreditApplicationStatus;
use App\Enums\PersonType;
use App\Http\Requests\LookupApplicationsRequest;
use App\Http\Requests\SubmitCreditApplicationRequest;
use App\Services\CreditApplicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CreditApplicationController extends Controller
{
    public function create(Request $request, CreditApplicationService $applications): View
    {
        $draft = null;
        $lookup = $request->only(['person_type', 'email', 'document_number', 'nit']);

        if (! empty($lookup['person_type']) && ! empty($lookup['email'])) {
            $applicant = $applications->findApplicant($lookup);
            $draft = $applicant ? $applications->activeDraftFor($applicant) : null;
        }

        return view('credit-applications.create', [
            'personTypes' => PersonType::cases(),
            'draft' => $draft,
            'lookup' => $lookup,
        ]);
    }

    public function submit(
        SubmitCreditApplicationRequest $request,
        CreditApplicationService $applications,
    ): RedirectResponse {
        $application = $applications->submit($request->validated());

        return redirect()
            ->route('applications.mine')
            ->with('status', 'Solicitud enviada correctamente. Estado inicial: '.CreditApplicationStatus::Received->label().'.')
            ->with('lookup', [
                'person_type' => $application->person_type->value,
                'email' => $application->applicant->email,
                'document_number' => $application->applicant->document_number,
                'nit' => $application->applicant->nit,
            ]);
    }

    public function mine(): View
    {
        return view('credit-applications.mine', [
            'personTypes' => PersonType::cases(),
            'applications' => collect(),
            'draft' => null,
            'searched' => false,
            'lookup' => session('lookup', []),
        ]);
    }

    public function lookup(
        LookupApplicationsRequest $request,
        CreditApplicationService $applications,
    ): View {
        $data = $request->validated();
        $applicant = $applications->findApplicant($data);

        return view('credit-applications.mine', [
            'personTypes' => PersonType::cases(),
            'applications' => $applicant ? $applications->submittedApplicationsFor($applicant) : collect(),
            'draft' => $applicant ? $applications->activeDraftFor($applicant) : null,
            'searched' => true,
            'lookup' => $data,
        ]);
    }
}
