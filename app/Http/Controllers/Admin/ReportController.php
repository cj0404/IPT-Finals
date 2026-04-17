<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\MapsAppointmentData;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReportFilterRequest;
use App\Services\AppointmentReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    use MapsAppointmentData;

    public function index(ReportFilterRequest $request, AppointmentReportService $reportService): Response
    {
        Gate::authorize('viewReports');

        $filters = $request->validated();
        $appointments = $reportService->paginateAppointments($filters, 15);

        return Inertia::render('admin/Reports/Index', [
            'filters' => $filters,
            'summary' => $reportService->summarizeAdmin($filters),
            'appointments' => $appointments->through(fn ($appointment) => $this->appointmentData($appointment)),
            'doctors' => $reportService->doctorsForSelect(),
        ]);
    }

    public function analytics(ReportFilterRequest $request, AppointmentReportService $reportService): JsonResponse
    {
        Gate::authorize('viewReports');

        return response()->json($reportService->summarizeAdmin($request->validated()));
    }

    public function export(ReportFilterRequest $request, AppointmentReportService $reportService)
    {
        Gate::authorize('exportReports');

        $filters = $request->validated();
        $appointments = $reportService->paginateAppointments($filters, 100)->getCollection();

        return Pdf::loadView('pdf.appointments-report', [
            'appointments' => $appointments,
            'summary' => $reportService->summarizeAdmin($filters),
            'generatedAt' => now(),
            'filters' => $filters,
        ])->download('appointments-report-'.now()->format('Ymd-His').'.pdf');
    }
}
