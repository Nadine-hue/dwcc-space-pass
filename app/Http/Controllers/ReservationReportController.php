<?php

namespace App\Http\Controllers;

use App\Services\ReservationReportService;
use App\Support\RequestStatus;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class ReservationReportController extends Controller
{
    public function __construct(private readonly ReservationReportService $reports) {}

    public function index(Request $request)
    {
        $filters = $this->filters($request);

        $adminRoute = $request->routeIs('admin.reports.*');
        $reportIndexRoute = $adminRoute ? 'admin.reports.reservations' : 'reports.index';
        $reportData = $this->reports->results($request->user(), $filters);
        $reportData['paginator']->withPath(route($reportIndexRoute));

        return view('reports.index', $reportData + ['filters' => $filters, 'reportRoutes' => [
            'index' => $reportIndexRoute,
            'export' => $adminRoute ? 'admin.reports.reservations.export' : 'reports.export',
            'print' => $adminRoute ? 'admin.reports.reservations.print' : 'reports.print',
        ], 'isAdminReservationReport' => $request->user()->role?->code === 'system_administrator']);
    }

    public function print(Request $request)
    {
        $filters = $this->filters($request);

        return view('reports.print', $this->reports->results($request->user(), $filters) + ['filters' => $filters]);
    }

    public function export(Request $request): StreamedResponse
    {
        $result = $this->reports->results($request->user(), $this->filters($request));

        return response()->streamDownload(function () use ($result): void {
            $out = fopen('php://output', 'wb');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ReservationReportService::COLUMNS, ',', '"', '', "\r\n");
            foreach ($result['rows'] as $row) {
                fputcsv($out, array_map(self::safeCsvCell(...), $row), ',', '"', '', "\r\n");
            }
            if ($result['accountability']->isNotEmpty()) {
                fputcsv($out, [], ',', '"', '', "\r\n");
                fputcsv($out, ReservationReportService::ACCOUNTABILITY_COLUMNS, ',', '"', '', "\r\n");
                foreach ($result['accountability'] as $item) {
                    fputcsv($out, array_map(self::safeCsvCell(...), [
                        $item['equipment'], $item['status'], $item['requested'], $item['returned'],
                        $item['damaged'], $item['lost'], $item['outstanding'], $item['overdue'] ? 'Yes' : 'No', $item['expected'],
                    ]), ',', '"', '', "\r\n");
                }
            }
            fclose($out);
        }, 'space-pass-'.$result['type'].'-report.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public static function safeCsvCell(mixed $value): string
    {
        $cell = (string) $value;

        // Spreadsheet applications may ignore initial whitespace before a formula.
        return preg_match('/^[\x00-\x20]*[=+\-@]/', $cell) || preg_match('/^[\x00-\x1F]/', $cell)
            ? "'".$cell : $cell;
    }

    private function filters(Request $request): array
    {
        $this->reports->authorizeRequestedType($request->user(), $request->input('type'));

        $types = array_keys($this->reports->availableTypes($request->user()));

        return $request->validate([
            'type' => ['sometimes', Rule::in($types)],
            'search' => ['nullable', 'string', 'max:150'],
            'status' => ['nullable', Rule::in(RequestStatus::ALL)],
            'department' => ['nullable', 'integer', 'min:1'],
            'resource' => ['nullable', 'integer', 'min:1'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
            'after' => ['nullable', 'date_format:H:i'],
            'before' => ['nullable', 'date_format:H:i', 'after_or_equal:after'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);
    }
}
