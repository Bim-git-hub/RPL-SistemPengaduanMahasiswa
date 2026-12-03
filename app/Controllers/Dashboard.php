<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

// F-12 PRD. `role:pimpinan`. Dashboard + ekspor CSV. Data pribadi tidak ditampilkan.
class Dashboard extends BaseController
{
    public function index(): string
    {
        $filters = $this->filters();
        $tickets = $this->tickets($filters);

        return view('dashboard/pimpinan', [
            'filters' => $filters,
            'stats' => $this->stats($tickets),
            'unitOptions' => db_connect()->table('units')->orderBy('name', 'ASC')->get()->getResultArray(),
            'kategoriOptions' => db_connect()->table('kategori')->orderBy('name', 'ASC')->get()->getResultArray(),
        ]);
    }

    public function export(): ResponseInterface
    {
        $filters = $this->filters();
        $tickets = $this->tickets($filters);
        $stats = $this->stats($tickets);
        $stream = fopen('php://temp', 'r+');

        fputcsv($stream, ['Metrik', 'Nilai']);
        foreach ($stats['summary'] as $key => $value) {
            fputcsv($stream, [$key, $value]);
        }

        fputcsv($stream, []);
        fputcsv($stream, ['Dimensi', 'Nama', 'Jumlah']);
        foreach (['kategori' => 'kategori', 'unit' => 'unit', 'status' => 'status'] as $dimension => $field) {
            $label = match ($dimension) { 'kategori' => 'Kategori', 'unit' => 'Unit', 'status' => 'Status' };
            foreach ($stats[$dimension] as $name => $count) {
                fputcsv($stream, [$label, $name, $count]);
            }
        }

        rewind($stream);
        $csv = stream_get_contents($stream);
        fclose($stream);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="dashboard-pimpinan.csv"')
            ->setBody((string) $csv);
    }

    /**
     * @return array{period: string, unit_id: string, kategori_id: string}
     */
    private function filters(): array
    {
        return [
            'period' => in_array($this->request->getGet('period') ?? 'bulanan', ['harian', 'bulanan', 'semester'], true) ? (string) ($this->request->getGet('period') ?? 'bulanan') : 'bulanan',
            'unit_id' => (string) ($this->request->getGet('unit_id') ?? ''),
            'kategori_id' => (string) ($this->request->getGet('kategori_id') ?? ''),
        ];
    }

    /**
     * @param array{period: string, unit_id: string, kategori_id: string} $filters
     * @return list<array<string, mixed>>
     */
    private function tickets(array $filters): array
    {
        $since = match ($filters['period']) {
            'harian' => date('Y-m-d H:i:s', time() - 86400),
            'semester' => date('Y-m-d H:i:s', time() - 183 * 86400),
            default => date('Y-m-d H:i:s', time() - 31 * 86400),
        };

        $db = db_connect();
        $query = $db->table('pengaduan')
            ->select('pengaduan.*, kategori.name AS kategori_name, units.name AS unit_name')
            ->join('kategori', 'kategori.id = pengaduan.kategori_id', 'left')
            ->join('units', 'units.id = pengaduan.unit_id', 'left')
            ->where('pengaduan.created_at >=', $since)
            ->orderBy('pengaduan.created_at', 'DESC');

        if ($filters['unit_id'] !== '') {
            $query->where('pengaduan.unit_id', (int) $filters['unit_id']);
        }
        if ($filters['kategori_id'] !== '') {
            $query->where('pengaduan.kategori_id', (int) $filters['kategori_id']);
        }

        // PRD §5/§6: pimpinan tidak lihat data pribadi; `uraian` tidak ditampilkan/diekspor. Satgas tidak di dashboard unit; kategori sensitif tetap agregat.
        return $query->get()->getResultArray();
    }

    /**
     * @param list<array<string, mixed>> $tickets
     * @return array<string, mixed>
     */
    private function stats(array $tickets): array
    {
        $kategori = [];
        $unit = [];
        $status = [];
        $responseSeconds = [];
        $completionSeconds = [];
        $slaCompleted = 0;
        $slaOnTime = 0;
        $firstResponseCompleted = 0;
        $firstResponseOnTime = 0;
        $ratingSum = 0;
        $ratingCount = 0;

        foreach ($tickets as $ticket) {
            $kategoriName = (string) ($ticket['kategori_name'] ?? '-');
            $unitName = (string) ($ticket['unit_name'] ?? 'Tanpa unit');
            $statusName = (string) $ticket['status'];
            $kategori[$kategoriName] = ($kategori[$kategoriName] ?? 0) + 1;
            $unit[$unitName] = ($unit[$unitName] ?? 0) + 1;
            $status[$statusName] = ($status[$statusName] ?? 0) + 1;

            $created = strtotime((string) $ticket['created_at']);
            if (! empty($ticket['waktu_respons']) && $created !== false) {
                $responseSeconds[] = max(0, strtotime((string) $ticket['waktu_respons']) - $created);
                $firstResponseCompleted++;
                if (! empty($ticket['first_response_due_at']) && strtotime((string) $ticket['waktu_respons']) <= strtotime((string) $ticket['first_response_due_at'])) {
                    $firstResponseOnTime++;
                }
            }
            if (! empty($ticket['waktu_selesai']) && $created !== false) {
                $completionSeconds[] = max(0, strtotime((string) $ticket['waktu_selesai']) - $created);
                $slaCompleted++;
                if (empty($ticket['sla_deadline']) || strtotime((string) $ticket['waktu_selesai']) <= strtotime((string) $ticket['sla_deadline'])) {
                    $slaOnTime++;
                }
            }
            if ($ticket['rating'] !== null) {
                $ratingSum += (int) $ticket['rating'];
                $ratingCount++;
            }
        }

        $summary = [
            'total_ticket' => count($tickets),
            'rata_rata_waktu_respons_detik' => $responseSeconds === [] ? null : (int) round(array_sum($responseSeconds) / count($responseSeconds)),
            'rata_rata_waktu_penyelesaian_detik' => $completionSeconds === [] ? null : (int) round(array_sum($completionSeconds) / count($completionSeconds)),
            'kepatuhan_sla_penyelesaian_persen' => $slaCompleted === 0 ? null : round(100 * $slaOnTime / $slaCompleted, 1),
            'kepatuhan_respons_pertama_persen' => $firstResponseCompleted === 0 ? null : round(100 * $firstResponseOnTime / $firstResponseCompleted, 1),
            'skor_kepuasan' => $ratingCount === 0 ? null : round($ratingSum / $ratingCount, 2),
            'jumlah_penilaian' => $ratingCount,
        ];

        arsort($kategori);

        return [
            'summary' => $summary,
            'kategori' => $kategori,
            'unit' => $unit,
            'status' => $status,
            'topik_berulang' => array_slice($kategori, 0, 5, true), // PRD §6 topik berulang; tidak ada identitas.
        ];
    }
}
