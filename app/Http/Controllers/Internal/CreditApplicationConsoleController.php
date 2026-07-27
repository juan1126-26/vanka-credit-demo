<?php

namespace App\Http\Controllers\Internal;

use App\Enums\CreditApplicationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\ApproveCreditApplicationRequest;
use App\Http\Requests\RejectCreditApplicationRequest;
use App\Http\Requests\RequestMoreInformationRequest;
use App\Models\CreditApplication;
use App\Services\InternalCreditApplicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CreditApplicationConsoleController extends Controller
{
    public function index(Request $request): View
    {
        $applications = CreditApplication::query()
            ->where('status', '!=', CreditApplicationStatus::Draft->value)
            ->with(['applicant.naturalProfile', 'applicant.legalProfile'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->when($request->filled('amount_min'), fn ($query) => $query->where('requested_amount', '>=', (int) $request->input('amount_min')))
            ->when($request->filled('amount_max'), fn ($query) => $query->where('requested_amount', '<=', (int) $request->input('amount_max')))
            ->when($request->filled('date_from'), fn ($query) => $query->whereDate('created_at', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn ($query) => $query->whereDate('created_at', '<=', $request->date('date_to')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('internal.applications.index', [
            'applications' => $applications,
            'statuses' => [
                CreditApplicationStatus::Received,
                CreditApplicationStatus::Analyzed,
                CreditApplicationStatus::Approved,
                CreditApplicationStatus::Rejected,
            ],
            'filters' => $request->only(['status', 'amount_min', 'amount_max', 'date_from', 'date_to']),
        ]);
    }

    public function show(CreditApplication $creditApplication): View
    {
        abort_if($creditApplication->status === CreditApplicationStatus::Draft, 404);

        return view('internal.applications.show', [
            'application' => $creditApplication->load([
                'applicant.naturalProfile',
                'applicant.legalProfile',
                'histories.user',
                'decisionUser',
            ]),
        ]);
    }

    public function approve(
        ApproveCreditApplicationRequest $request,
        CreditApplication $creditApplication,
        InternalCreditApplicationService $applications,
    ): RedirectResponse {
        $applications->approve($creditApplication, $request->user(), $request->validated());

        return back()->with('status', 'Solicitud aprobada correctamente.');
    }

    public function reject(
        RejectCreditApplicationRequest $request,
        CreditApplication $creditApplication,
        InternalCreditApplicationService $applications,
    ): RedirectResponse {
        $applications->reject($creditApplication, $request->user(), $request->validated('analyst_note'));

        return back()->with('status', 'Solicitud rechazada correctamente.');
    }

    public function requestInformation(
        RequestMoreInformationRequest $request,
        CreditApplication $creditApplication,
        InternalCreditApplicationService $applications,
    ): RedirectResponse {
        $applications->requestMoreInformation($creditApplication, $request->user(), $request->validated('analyst_note'));

        return back()->with('status', 'Solicitud marcada como analizada con informacion pendiente.');
    }
}
