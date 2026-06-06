<?php

namespace App\Modules\Laporan\Services;

use App\Models\ScheduledReport;
use App\Modules\Laporan\Repositories\ReportRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class ReportService
{
    public function __construct(private readonly ReportRepository $reports) {}

    public function rows(string $jenisLaporan, array $filters = []): Collection
    {
        return $this->reports->reportRows($jenisLaporan, $filters);
    }

    public function export(string $jenisLaporan, string $format, array $filters = []): array
    {
        $rows = $this->rows($jenisLaporan, $filters);
        $filename = Str::slug($jenisLaporan).'-report-'.now()->format('Ymd-His');

        activity('laporan')
            ->event('generated')
            ->withProperties(['jenis_laporan' => $jenisLaporan, 'format' => $format, 'filters' => $filters])
            ->log('Generate Report');

        return match ($format) {
            'pdf' => [
                'content' => $this->renderTextReport($jenisLaporan, $rows),
                'filename' => "{$filename}.pdf",
                'mime' => 'application/pdf',
            ],
            'excel' => [
                'content' => $this->renderExcel($jenisLaporan, $rows),
                'filename' => "{$filename}.xls",
                'mime' => 'application/vnd.ms-excel; charset=UTF-8',
            ],
            default => [
                'content' => $this->renderCsv($rows),
                'filename' => "{$filename}.csv",
                'mime' => 'text/csv',
            ],
        };
    }

    public function schedules(int $perPage = 15): LengthAwarePaginator
    {
        return $this->reports->scheduledReports($perPage);
    }

    public function schedule(array $data): ScheduledReport
    {
        $scheduledReport = $this->reports->createScheduledReport($data);

        activity('laporan')
            ->performedOn($scheduledReport)
            ->event('scheduled')
            ->withProperties($data)
            ->log('Schedule Report');

        return $scheduledReport;
    }

    public function generateScheduled(ScheduledReport $scheduledReport): array
    {
        return $this->export($scheduledReport->jenis_laporan, 'pdf');
    }

    private function renderCsv(Collection $rows): string
    {
        if ($rows->isEmpty()) {
            return '';
        }

        $headers = array_keys($rows->first());
        $lines = [$this->csvLine($headers)];

        foreach ($rows as $row) {
            $lines[] = $this->csvLine(array_map(fn ($value) => (string) $value, $row));
        }

        return implode("\n", $lines)."\n";
    }

    private function csvLine(array $values): string
    {
        return implode(',', array_map(fn ($value) => '"'.str_replace('"', '""', (string) $value).'"', $values));
    }

    private function renderExcel(string $jenisLaporan, Collection $rows): string
    {
        $headers = $rows->isNotEmpty() ? array_keys($rows->first()) : ['informasi'];
        $title = strtoupper(str_replace('_', ' ', $jenisLaporan)).' REPORT';
        $escapedTitle = $this->escapeExcelValue($title);
        $generatedAt = $this->escapeExcelValue(now()->toDateTimeString());
        $rowCount = $rows->count();

        $headCells = collect($headers)
            ->map(fn (string $header) => '<th>'.$this->escapeExcelValue(str_replace('_', ' ', Str::title($header))).'</th>')
            ->implode('');

        $bodyRows = $rows->isEmpty()
            ? '<tr><td>Tidak ada data untuk filter yang dipilih.</td></tr>'
            : $rows->map(function (array $row) use ($headers): string {
                $cells = collect($headers)
                    ->map(fn (string $header) => '<td style="mso-number-format:\'\@\';">'.$this->escapeExcelValue($row[$header] ?? '').'</td>')
                    ->implode('');

                return '<tr>'.$cells.'</tr>';
            })->implode('');

        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        table { border-collapse: collapse; font-family: Arial, sans-serif; font-size: 11pt; }
        th { background: #0B6E4F; color: #ffffff; font-weight: bold; text-align: left; }
        th, td { border: 1px solid #CBD5E1; padding: 8px; vertical-align: top; }
        .meta { margin-bottom: 12px; font-family: Arial, sans-serif; }
        .title { color: #1E293B; font-size: 16pt; font-weight: bold; }
    </style>
</head>
<body>
    <div class="meta">
        <div class="title">{$escapedTitle}</div>
        <div>Generated at: {$generatedAt}</div>
        <div>Total rows: {$rowCount}</div>
    </div>
    <table>
        <thead><tr>{$headCells}</tr></thead>
        <tbody>{$bodyRows}</tbody>
    </table>
</body>
</html>
HTML;
    }

    private function escapeExcelValue(mixed $value): string
    {
        return e((string) $value);
    }

    private function renderTextReport(string $jenisLaporan, Collection $rows): string
    {
        $title = strtoupper($jenisLaporan).' REPORT';
        $content = [$title, 'Generated at: '.now()->toDateTimeString(), 'Total rows: '.$rows->count(), ''];

        foreach ($rows->take(500) as $row) {
            $content[] = collect($row)
                ->map(fn ($value, $key) => "{$key}: {$value}")
                ->implode(' | ');
        }

        return implode("\n", $content);
    }
}
