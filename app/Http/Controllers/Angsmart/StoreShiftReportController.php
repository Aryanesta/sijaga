<?php

namespace App\Http\Controllers\Angsmart;

use App\Http\Controllers\Controller;
use App\Http\Requests\Angsmart\StoreShiftReportRequest;
use App\Models\Patient;
use App\Support\Angsmart\ShiftReportRepository;
use Illuminate\Http\RedirectResponse;

final class StoreShiftReportController extends Controller
{
    public function __invoke(StoreShiftReportRequest $request, ShiftReportRepository $repository): RedirectResponse
    {
        $patient = Patient::query()->where('slug', $request->validated('patient_slug'))->firstOrFail();

        $content = $request->validated('report_content');
        $outgoing = $request->validated('outgoing_nurse');
        $incoming = $request->validated('incoming_nurse');

        if ((is_string($outgoing) && $outgoing !== '') || (is_string($incoming) && $incoming !== '')) {
            $content = sprintf(
                "Perawat saat ini: %s\nPerawat penerima: %s\n\n%s",
                $outgoing ?? '-',
                $incoming ?? '-',
                $content,
            );
        }

        $repository->storeLocked(
            $patient,
            $request->user(),
            $content,
            $request->validated('shift'),
            $request->validated('outgoing_nurse'),
            $request->validated('incoming_nurse'),
        );

        return redirect()
            ->route('apps.angsmart.handover.index', ['patient' => $patient->slug])
            ->with('status', 'Laporan shift tersimpan.');
    }
}
