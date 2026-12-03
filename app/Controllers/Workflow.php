<?php

namespace App\Controllers;

use App\Libraries\Notifier;
use App\Models\AuditLogModel;
use App\Models\KategoriModel;
use App\Models\PengaduanModel;
use App\Models\TanggapanModel;
use App\Models\UnitModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Workflow extends BaseController
{
    // F-04 + F-15. `Pengaduan::show` for detail; this list for roles.
    public function admin(): string
    {
        $pengaduan = model(PengaduanModel::class)->orderBy('created_at', 'DESC')->findAll(200);

        return view('workflow/admin', [
            'pengaduan' => array_map(fn (array $row) => $this->withKategori($row), $pengaduan),
            'unit' => model(UnitModel::class)->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function petugas(): string
    {
        $rows = $this->inboxRows($this->unitQuery((string) session('role', 'petugas')));

        return view('workflow/petugas', ['pengaduan' => $rows, 'area' => 'Petugas']);
    }

    public function satgas(): string
    {
        $query = model(PengaduanModel::class)
            ->select('pengaduan.*')
            ->join('kategori', 'kategori.id = pengaduan.kategori_id')
            ->where('kategori.sensitivity', 'sensitif'); // F-15 PRD: hanya tiket kategori sensitif yang dirujuk

        return view('workflow/petugas', ['pengaduan' => $this->inboxRows($query), 'area' => 'Satgas']);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function inboxRows(object $query): array
    {
        $rows = $query
            ->select('pengaduan.*, kategori.name as kategori_name, kategori.sensitivity as kategori_sensitivity, units.name as unit_name')
            ->select('(SELECT COUNT(*) FROM lampiran WHERE lampiran.pengaduan_id = pengaduan.id) as lampiran_count', false)
            ->select('(SELECT COUNT(*) FROM tanggapan WHERE tanggapan.pengaduan_id = pengaduan.id AND tanggapan.jenis = "publik") as tanggapan_count', false)
            ->join('units', 'units.id = pengaduan.unit_id', 'left')
            ->orderBy('pengaduan.created_at', 'DESC')
            ->findAll(200);

        $pengaduanModel = model(PengaduanModel::class);

        return array_map(static fn (array $row): array => $pengaduanModel->decryptUraian($row), $rows);
    }

    // F-06 Admin verifikasi. `role:admin`.
    public function verifikasi(int $id): RedirectResponse
    {
        $pengaduan = model(PengaduanModel::class)->find($id);
        if ($pengaduan === null) {
            return redirect()->back()->with('error', 'Tiket tidak ditemukan.');
        }
        if ($this->isTerminal((string) $pengaduan['status'])) {
            return redirect()->back()->with('error', 'Tiket sudah selesai/ditutup/ditolak; aksi tidak diizinkan.');
        }

        model(PengaduanModel::class)->transition($id, 'Diverifikasi', (string) session('name'), (int) session('userId'), 'admin', null);
        (new Notifier())->notifyReporter($pengaduan, 'status_berubah', 'Tiket diverifikasi', 'Tiket ' . $pengaduan['ticket_number'] . ' diverifikasi dan punya unit penanggung jawab.');
        model(AuditLogModel::class)->record('pengaduan_verified', 'pengaduan', (string) $id, (int) session('userId'), $this->request->getIPAddress());

        return redirect()->back()->with('message', 'Tiket diverifikasi.');
    }

    // F-06 tolak; alasan wajib; pelapor notified.
    public function tolak(int $id): RedirectResponse
    {
        if (! $this->validate(['alasan' => 'required'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $alasan = (string) $this->request->getPost('alasan');
        $pengaduan = model(PengaduanModel::class)->find($id);
        if ($pengaduan === null) {
            return redirect()->back()->with('error', 'Tiket tidak ditemukan.');
        }
        if ($this->isTerminal((string) $pengaduan['status'])) {
            return redirect()->back()->with('error', 'Tiket sudah selesai/ditutup/ditolak; aksi tidak diizinkan.');
        }

        model(PengaduanModel::class)->transition($id, 'Ditolak', (string) session('name'), (int) session('userId'), 'admin', $alasan);
        (new Notifier())->notifyReporter($pengaduan, 'status_berubah', 'Tiket ditolak', 'Tiket ' . $pengaduan['ticket_number'] . ' ditolak. Alasan: ' . $alasan);
        model(AuditLogModel::class)->record('pengaduan_rejected', 'pengaduan', (string) $id, (int) session('userId'), $this->request->getIPAddress());

        return redirect()->back()->with('message', 'Tiket ditolak.');
    }

    // F-06 + PRD §3: hanya Admin pengalihan unit. `role:admin`.
    public function pengalihan(int $id): RedirectResponse
    {
        $rules = ['unit_id' => 'required|is_natural_no_zero', 'alasan' => 'permit_empty'];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $unitId = (int) $this->request->getPost('unit_id');
        $alasan = (string) $this->request->getPost('alasan');
        $pengaduan = model(PengaduanModel::class)->find($id);
        $unit = model(UnitModel::class)->find($unitId);

        if ($pengaduan === null || $unit === null) {
            return redirect()->back()->with('error', 'Tiket/unit tidak ditemukan.');
        }
        if ($this->isTerminal((string) $pengaduan['status'])) {
            return redirect()->back()->with('error', 'Tiket sudah selesai/ditutup/ditolak; aksi tidak diizinkan.');
        }

        model(PengaduanModel::class)->update($id, ['unit_id' => $unitId, 'updated_at' => date('Y-m-d H:i:s')]);
        model(PengaduanModel::class)->transition($id, 'Diverifikasi', (string) session('name'), (int) session('userId'), 'admin', $alasan ?: 'Pengalihan unit');
        $updated = model(PengaduanModel::class)->find($id);
        (new Notifier())->notifyUnit($updated ?? $pengaduan, 'pengalihan', 'Pengalihan unit', 'Tiket ' . $pengaduan['ticket_number'] . ' dialihkan ke ' . $unit['name'] . '.');
        (new Notifier())->notifyReporter($pengaduan, 'pengalihan', 'Unit penanggung jawab diubah', 'Tiket ' . $pengaduan['ticket_number'] . ' dialihkan ke ' . $unit['name'] . '.');
        model(AuditLogModel::class)->record('pengaduan_reassigned', 'pengaduan', (string) $id, (int) session('userId'), $this->request->getIPAddress());

        return redirect()->back()->with('message', 'Unit dialihkan.');
    }

    // F-07 petugas menangani tiket unit sendiri. `role:petugas`. `catatan internal` tidak tampil pelapor.
    public function tanggapan(int $id, string $area = 'petugas'): RedirectResponse
    {
        if (! $this->validate(['isi' => 'required'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $pengaduan = model(PengaduanModel::class)->find($id);
        if ($pengaduan === null) {
            return redirect()->back()->with('error', 'Tiket tidak ditemukan.');
        }
        if ($this->isTerminal((string) $pengaduan['status'])) {
            return redirect()->back()->with('error', 'Tiket sudah selesai/ditutup/ditolak; aksi tidak diizinkan.');
        }
        if (! $this->canHandle($pengaduan)) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $jenis = $this->request->getPost('jenis') === 'catatan_internal' ? 'catatan_internal' : 'publik';
        $pengaduanModel = model(PengaduanModel::class);
        if ($pengaduan['status'] === 'Baru') {
            $pengaduanModel->transition($id, 'Diverifikasi', (string) session('name'), (int) session('userId'), (string) session('role'), 'Auto verifikasi petugas');
        }
        $pengaduanModel->transition($id, 'Diproses', (string) session('name'), (int) session('userId'), (string) session('role'), null);

        $tanggapanModel = model(TanggapanModel::class);
        $tanggapanModel->insert([
            'pengaduan_id' => $id,
            'penulis' => (string) session('name'),
            'penulis_id' => (int) session('userId'),
            'penulis_role' => (string) session('role'),
            'isi' => (string) $this->request->getPost('isi'),
            'jenis' => $jenis,
            'waktu' => date('Y-m-d H:i:s'),
        ]);

        if ($jenis === 'publik') {
            (new Notifier())->notifyReporter($pengaduan, 'ada_tanggapan', 'Ada tanggapan', 'Tiket ' . $pengaduan['ticket_number'] . ' mendapat tanggapan.');
        }
        model(AuditLogModel::class)->record('tanggapan_added', 'pengaduan', (string) $id, (int) session('userId'), $this->request->getIPAddress());

        return redirect()->back()->with('message', 'Tanggapan ditambahkan.');
    }

    // F-07 meminta info tambahan → Menunggu Pelapor; SLA pause. `role` petugas/satgas.
    public function mintaInfo(int $id): RedirectResponse
    {
        if (! $this->validate(['isi' => 'required'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $pengaduan = model(PengaduanModel::class)->find($id);
        if ($pengaduan === null) {
            return redirect()->back()->with('error', 'Tiket tidak ditemukan.');
        }
        if ($this->isTerminal((string) $pengaduan['status'])) {
            return redirect()->back()->with('error', 'Tiket sudah selesai/ditutup/ditolak; aksi tidak diizinkan.');
        }
        if (! $this->canHandle($pengaduan)) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $pengaduanModel = model(PengaduanModel::class);
        $pengaduanModel->transition($id, 'Diproses', (string) session('name'), (int) session('userId'), (string) session('role'), null);

        model(TanggapanModel::class)->insert([
            'pengaduan_id' => $id,
            'penulis' => (string) session('name'),
            'penulis_id' => (int) session('userId'),
            'penulis_role' => (string) session('role'),
            'isi' => (string) $this->request->getPost('isi'),
            'jenis' => 'publik',
            'waktu' => date('Y-m-d H:i:s'),
        ]);
        $pengaduanModel->transition($id, 'Menunggu Pelapor', (string) session('name'), (int) session('userId'), (string) session('role'), 'Meminta informasi tambahan');

        (new Notifier())->notifyReporter($pengaduan, 'minta_info', 'Permintaan informasi tambahan', 'Tiket ' . $pengaduan['ticket_number'] . ' membutuhkan informasi tambahan.');
        model(AuditLogModel::class)->record('info_requested', 'pengaduan', (string) $id, (int) session('userId'), $this->request->getIPAddress());

        return redirect()->back()->with('message', 'Status Menunggu Pelapor.');
    }

    // F-07 tanggapan akhir. PRD §3 `Selesai`; pelapor rating/reopen commit 5. `role`.
    public function selesai(int $id): RedirectResponse
    {
        $pengaduan = model(PengaduanModel::class)->find($id);
        if ($pengaduan === null) {
            return redirect()->back()->with('error', 'Tiket tidak ditemukan.');
        }
        if ($this->isTerminal((string) $pengaduan['status'])) {
            return redirect()->back()->with('error', 'Tiket sudah selesai/ditutup/ditolak; aksi tidak diizinkan.');
        }
        if (! $this->canHandle($pengaduan)) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        model(PengaduanModel::class)->transition($id, 'Selesai', (string) session('name'), (int) session('userId'), (string) session('role'), null);
        (new Notifier())->notifyReporter($pengaduan, 'status_berubah', 'Tanggapan akhir', 'Tiket ' . $pengaduan['ticket_number'] . ' memiliki tanggapan akhir.');
        model(AuditLogModel::class)->record('pengaduan_resolved', 'pengaduan', (string) $id, (int) session('userId'), $this->request->getIPAddress());

        return redirect()->back()->with('message', 'Tiket Selesai.');
    }

    private function unitQuery(string $role)
    {
        $query = model(PengaduanModel::class)
            ->select('pengaduan.*')
            ->join('kategori', 'kategori.id = pengaduan.kategori_id', 'left');

        if ($role !== 'admin') {
            $user = model(UserModel::class)->findById((int) session('userId'));
            $unitName = $user['unit'] ?? null;

            // PRD F-07/F-15: petugas hanya tiket unit sendiri; Satgas hanya kategori sensitif.
            if ($role === 'satgas') {
                $query->where('kategori.sensitivity', 'sensitif');
            } else {
                $query->where('kategori.sensitivity !=', 'sensitif');
                if ($unitName !== null) {
                    $query->where('pengaduan.unit_id IN (SELECT id FROM units WHERE name = ' . $query->escape($unitName) . ')', null, false);
                }
            }
        }

        return $query;
    }

    private function canHandle(array $pengaduan): bool
    {
        if ($this->isTerminal((string) ($pengaduan['status'] ?? ''))) {
            return false;
        }

        $role = (string) session('role', '');

        // PRD F-15: Satgas hanya kasus sensitif; petugas hanya unit sendiri; admin pemilah.
        $kategori = model(KategoriModel::class)->find((int) $pengaduan['kategori_id']);
        $sensitif = ($kategori['sensitivity'] ?? 'normal') === 'sensitif';

        if ($role === 'admin') {
            return ! $sensitif || $role === 'admin'; // admin pemilah; sensitif tetap jalur Satgas untuk handling
        }
        if ($role === 'satgas') {
            return $sensitif;
        }
        if ($role === 'petugas') {
            if ($sensitif) {
                return false; // kasus sensitif tidak ke petugas unit
            }
            $user = model(UserModel::class)->findById((int) session('userId'));
            $unitName = $user['unit'] ?? null;
            if ($unitName === null || empty($pengaduan['unit_id'])) {
                return false;
            }
            $unit = model(UnitModel::class)->find((int) $pengaduan['unit_id']);

            return ($unit['name'] ?? null) === $unitName;
        }

        return false;
    }

    private function isTerminal(string $status): bool
    {
        return in_array($status, ['Selesai', 'Ditutup', 'Ditolak'], true);
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function withKategori(array $row): array
    {
        $kategori = model(KategoriModel::class)->find((int) $row['kategori_id']);
        $row['kategori_name'] = $kategori['name'] ?? null;

        return $row;
    }
}
