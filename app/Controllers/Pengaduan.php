<?php

namespace App\Controllers;

use App\Models\AuditLogModel;
use App\Models\KategoriModel;
use App\Models\LampiranModel;
use App\Models\PengaduanModel;
use App\Models\RiwayatStatusModel;
use App\Models\TanggapanModel;
use App\Models\UnitModel;
use App\Libraries\Notifier;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\HTTP\Files\UploadedFile;

class Pengaduan extends BaseController
{
    private const MAX_ATTACHMENTS = 5;
    private const MAX_ATTACHMENT_BYTES = 10 * 1024 * 1024; // PRD F-02: 10 MB per file
    private const ALLOWED_EXTENSIONS = ['pdf', 'jpg', 'jpeg', 'png', 'mp4'];
    private const ALLOWED_MIME_TYPES = [
        'application/pdf',
        'image/jpeg',
        'image/png',
        'video/mp4',
    ];

    public function buat(): string
    {
        return view('pengaduan/buat', [
            'kategori' => model(KategoriModel::class)->orderBy('name', 'ASC')->findAll(),
            'unit' => model(UnitModel::class)->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function attemptCreate(): RedirectResponse
    {
        $rules = [
            'kategori_id' => 'required|is_natural_no_zero',
            'judul' => 'permit_empty|max_length[191]',
            'uraian' => 'required', // PRD F-02: kategori + uraian wajib; uraian terenkripsi at rest
            'anonim' => 'permit_empty|in_list[0,1]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $kategoriId = (int) $this->request->getPost('kategori_id');
        $kategori = model(KategoriModel::class)->find($kategoriId);

        if ($kategori === null) {
            return redirect()->back()->withInput()->with('errors', ['kategori_id' => 'Kategori tidak ditemukan.']);
        }

        $attachmentError = $this->validateAttachments();
        if ($attachmentError !== null) {
            return redirect()->back()->withInput()->with('errors', ['lampiran' => $attachmentError]);
        }

        $anonim = (int) $this->request->getPost('anonim') === 1;
        $uraian = trim((string) $this->request->getPost('uraian'));
        $judul = trim((string) $this->request->getPost('judul'));
        $accessCode = $anonim ? bin2hex(random_bytes(8)) : null; // 16 karakter; hanya plaintext sekali, simpan SHA-256
        $ticketNumber = $this->generateTicketNumber();
        $start = new \DateTimeImmutable('now');
        $completionDays = $kategori['completion_days'] !== null ? (int) $kategori['completion_days'] : null;
        $sensitif = ($kategori['sensitivity'] ?? 'normal') === 'sensitif';

        // Anonimitas PRD §5/§6/F-03: `user_id` NULL; identitas tidak disimpan di tabel terlihat petugas.
        $pengaduanData = [
            'ticket_number' => $ticketNumber,
            'user_id' => $anonim ? null : (int) session('userId'),
            'kategori_id' => $kategoriId,
            'unit_id' => $kategori['default_unit_id'] !== null ? (int) $kategori['default_unit_id'] : null,
            'judul' => $judul !== '' ? $judul : null,
            'uraian' => service('encrypter')->encrypt($uraian),
            'anonim' => $anonim ? 1 : 0,
            'access_code_hash' => $anonim ? hash('sha256', $accessCode) : null,
            'status' => 'Baru',
            'prioritas' => $sensitif ? 'tinggi' : 'normal',
            'first_response_due_at' => PengaduanModel::addWorkingDays($start, (int) $kategori['first_response_days']),
            'sla_deadline' => $completionDays !== null ? PengaduanModel::addWorkingDays($start, $completionDays) : null,
        ];

        $pengaduanModel = model(PengaduanModel::class);
        $pengaduanModel->insert($pengaduanData);
        $pengaduanId = (int) $pengaduanModel->getInsertID();

        // PRD §3 tahap 2 + riwayat status awal.
        model(RiwayatStatusModel::class)->insert([
            'pengaduan_id' => $pengaduanId,
            'status_lama' => null,
            'status_baru' => 'Baru',
            'pelaku' => 'Sistem',
            'pelaku_id' => null,
            'pelaku_role' => 'sistem',
            'waktu' => date('Y-m-d H:i:s'),
            'alasan' => 'Tiket dibuat; konfirmasi dikirim; unit + SLA ditetapkan.',
        ]);

        $this->storeAttachments($pengaduanId, $ticketNumber);

        model(AuditLogModel::class)->record(
            'pengaduan_created',
            'pengaduan',
            (string) $pengaduanId,
            $anonim ? null : (int) session('userId'),
            $this->request->getIPAddress(),
        );

        // PRD §6 notifikasi `tiket diterima`, `tiket baru`, `eskalasi`; F-15 Satgas kategori sensitif.
        // `uraian` terenkripsi sudah tersimpan sebelum notifikasi; jangan mutate row `pengaduan`.
        $created = $pengaduanModel->find($pengaduanId) ?? $pengaduanData;
        $notifier = new Notifier();
        $notifier->notifyReporter($created, 'tiket_diterima', 'Tiket diterima', 'Nomor tiket ' . $ticketNumber . ' dibuat; konfirmasi dikirim.');
        $notifier->notifyUnit($created, 'tiket_baru', 'Tiket baru', 'Tiket ' . $ticketNumber . ' masuk ke unit.');
        $notifier->notifyAdmin('tiket_baru', 'Tiket baru', 'Tiket ' . $ticketNumber . ' perlu verifikasi dalam 1 hari kerja.', 'pengaduan', (string) $pengaduanId);
        if ($sensitif) {
            $notifier->notifySatgas($created, 'eskalasi', 'Kasus sensitif', 'Tiket ' . $ticketNumber . ' kategori sensitif dirujuk ke Satgas.');
        }

        // Kode akses plaintext hanya di response ini; tidak disimpan. PRD F-03.
        return redirect()->to('/pengaduan/konfirmasi')->with('konfirmasi', [
            'ticket_number' => $ticketNumber,
            'access_code' => $accessCode,
            'anonim' => $anonim,
        ]);
    }

    public function konfirmasi(): string
    {
        return view('pengaduan/konfirmasi', ['konfirmasi' => session()->getFlashdata('konfirmasi')]);
    }

    public function cek(): string
    {
        return view('pengaduan/cek', [
            'pengaduan' => session()->getFlashdata('pengaduan'),
            'riwayat' => session()->getFlashdata('riwayat') ?? [],
            'tanggapan' => session()->getFlashdata('tanggapan') ?? [],
            'lampiran' => session()->getFlashdata('lampiran') ?? [],
            'accessCode' => session()->getFlashdata('accessCode'),
        ]);
    }

    public function checkAnonymous(): RedirectResponse
    {
        $rules = [
            'ticket_number' => 'required|max_length[32]',
            'access_code' => 'required|max_length[64]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $ticketNumber = trim((string) $this->request->getPost('ticket_number'));
        $accessCode = trim((string) $this->request->getPost('access_code'));
        $pengaduan = model(PengaduanModel::class)->findByTicketNumber($ticketNumber);

        // PRD F-03/F-04 lanjut commit 4 untuk linimasa; commit 3 hanya cek akses anonim.
        if (
            $pengaduan === null
            || (int) $pengaduan['anonim'] !== 1
            || $pengaduan['access_code_hash'] === null
            || ! hash_equals((string) $pengaduan['access_code_hash'], hash('sha256', $accessCode))
        ) {
            return redirect()->back()->withInput()->with('error', 'Nomor tiket atau kode akses salah.');
        }

        model(AuditLogModel::class)->record('anonymous_ticket_accessed', 'pengaduan', (string) $pengaduan['id'], null, $this->request->getIPAddress());

        $pengaduan = model(PengaduanModel::class)->decryptUraian($pengaduan);

        $pengaduanId = (int) $pengaduan['id'];

        return redirect()->to('/pengaduan/cek')
            ->with('pengaduan', $pengaduan)
            ->with('riwayat', model(RiwayatStatusModel::class)->where('pengaduan_id', $pengaduanId)->orderBy('waktu', 'ASC')->findAll())
            ->with('tanggapan', model(TanggapanModel::class)->where('pengaduan_id', $pengaduanId)->where('jenis', 'publik')->orderBy('waktu', 'ASC')->findAll())
            ->with('lampiran', model(LampiranModel::class)->where('pengaduan_id', $pengaduanId)->orderBy('created_at', 'ASC')->findAll())
            ->with('accessCode', $accessCode);
    }

    // F-04 PRD §3 + §6: tiket sendiri, filter status, timeline. `role:mahasiswa`.
    public function saya(): string
    {
        $status = (string) ($this->request->getGet('status') ?? '');
        $query = model(PengaduanModel::class)->where('user_id', (int) session('userId'))->orderBy('created_at', 'DESC');

        if ($status !== '') {
            $query->where('status', $status);
        }

        $rows = $query->findAll(200);

        return view('pengaduan/saya', [
            'pengaduan' => $rows,
            'status' => $status,
            'statuses' => ['Baru', 'Diverifikasi', 'Diproses', 'Menunggu Pelapor', 'Selesai', 'Ditutup', 'Ditolak', 'Dibuka Kembali'],
        ]);
    }

    public function show(int $id): string
    {
        $pengaduanModel = model(PengaduanModel::class);
        $pengaduan = $pengaduanModel->find($id);

        if ($pengaduan === null || ! $this->canView($pengaduan)) {
            return view('pengaduan/tiket', ['error' => 'Tiket tidak ditemukan / akses ditolak.']);
        }

        $pengaduan = $pengaduanModel->decryptUraian($pengaduan);
        $role = (string) session('role', '');
        $isOwner = (int) ($pengaduan['user_id'] ?? 0) === (int) session('userId') && ! (int) $pengaduan['anonim'];

        // PRD F-07: catatan internal tidak terlihat pelapor. Mahasiswa hanya `publik`.
        $tanggapanQuery = model(TanggapanModel::class)->where('pengaduan_id', $id)->orderBy('waktu', 'ASC');
        if (! in_array($role, ['petugas', 'admin', 'satgas'], true)) {
            $tanggapanQuery->where('jenis', 'publik');
        }

        $kategori = model(KategoriModel::class)->find((int) $pengaduan['kategori_id']);
        $unit = ! empty($pengaduan['unit_id']) ? model(UnitModel::class)->find((int) $pengaduan['unit_id']) : null;

        return view('pengaduan/tiket', [
            'pengaduan' => $pengaduan,
            'kategori' => $kategori,
            'unit' => $unit,
            'tanggapan' => $tanggapanQuery->findAll(),
            'riwayat' => model(RiwayatStatusModel::class)->where('pengaduan_id', $id)->orderBy('waktu', 'ASC')->findAll(),
            'lampiran' => model(LampiranModel::class)->where('pengaduan_id', $id)->orderBy('created_at', 'ASC')->findAll(),
            'canHandle' => $this->canHandleTicket($pengaduan, $role),
            'isOwner' => $isOwner,
            'role' => $role,
        ]);
    }

    // F-10 membalas hasil + reopen. PRD §3/F-10. `role:mahasiswa`. status `Selesai`.
    public function rate(int $id): RedirectResponse
    {
        if (! $this->validate(['rating' => 'required|integer|greater_than[0]|less_than[6]', 'komentar' => 'permit_empty', 'puas' => 'required|in_list[0,1]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $pengaduanModel = model(PengaduanModel::class);
        $pengaduan = $pengaduanModel->find($id);

        if ($pengaduan === null || (int) $pengaduan['anonim'] === 1 || (int) $pengaduan['user_id'] !== (int) session('userId') || $pengaduan['status'] !== 'Selesai') {
            return redirect()->back()->with('error', 'Nilai hanya untuk tanggapan akhir pada tiket sendiri.');
        }

        $rating = (int) $this->request->getPost('rating');
        $komentar = trim((string) $this->request->getPost('komentar'));
        $puas = (int) $this->request->getPost('puas') === 1;
        $reopenedCount = (int) $pengaduan['reopened_count'];

        // PRD F-10: buka ulang maks 1; lalu naik ke Admin/pimpinan. `Dibuka Kembali`.
        if (! $puas && $reopenedCount >= 1) {
            return redirect()->back()->with('error', 'Tiket hanya bisa dibuka kembali satu kali.');
        }

        $pengaduanModel->update($id, [
            'rating' => $rating,
            'komentar' => $komentar !== '' ? $komentar : null,
            'rating_at' => date('Y-m-d H:i:s'),
        ]);

        if ($puas) {
            $pengaduanModel->transition($id, 'Ditutup', (string) session('name'), (int) session('userId'), 'mahasiswa', 'Pelapor puas');
        } else {
            $pengaduanModel->update($id, ['reopened_count' => $reopenedCount + 1, 'reopened_at' => date('Y-m-d H:i:s')]);
            $pengaduanModel->transition($id, 'Dibuka Kembali', (string) session('name'), (int) session('userId'), 'mahasiswa', 'Pelapor tidak puas');
            $notifier = new Notifier();
            $notifier->notifyUnit($pengaduan, 'tiket_dibuka_kembali', 'Tiket dibuka kembali', 'Tiket ' . $pengaduan['ticket_number'] . ' dibuka kembali.');
            $notifier->notifyAdmin('tiket_dibuka_kembali', 'Tiket dibuka kembali', 'Tiket ' . $pengaduan['ticket_number'] . ' dibuka kembali; naik ke Admin/pimpinan.', 'pengaduan', (string) $id);
        }

        model(AuditLogModel::class)->record($puas ? 'ticket_closed_by_reporter' : 'ticket_reopened', 'pengaduan', (string) $id, (int) session('userId'), $this->request->getIPAddress());

        return redirect()->back()->with('message', $puas ? 'Terima kasih; tiket ditutup.' : 'Tiket dibuka kembali.');
    }

    // F-10 anonim menilai hasil via nomor tiket + kode akses. Tidak simpan identitas.
    public function anonymousRate(): RedirectResponse
    {
        $rules = ['ticket_number' => 'required|max_length[32]', 'access_code' => 'required|max_length[64]', 'rating' => 'required|integer|greater_than[0]|less_than[6]', 'komentar' => 'permit_empty', 'puas' => 'required|in_list[0,1]'];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $pengaduanModel = model(PengaduanModel::class);
        $pengaduan = $pengaduanModel->findByTicketNumber(trim((string) $this->request->getPost('ticket_number')));
        $accessCode = trim((string) $this->request->getPost('access_code'));

        if ($pengaduan === null || (int) $pengaduan['anonim'] !== 1 || $pengaduan['access_code_hash'] === null || ! hash_equals((string) $pengaduan['access_code_hash'], hash('sha256', $accessCode)) || $pengaduan['status'] !== 'Selesai') {
            return redirect()->back()->withInput()->with('error', 'Tiket/kode akses salah atau bukan status Selesai.');
        }

        $reopenedCount = (int) $pengaduan['reopened_count'];
        $puas = (int) $this->request->getPost('puas') === 1;
        if (! $puas && $reopenedCount >= 1) {
            return redirect()->back()->withInput()->with('error', 'Tiket hanya bisa dibuka kembali satu kali.');
        }

        $id = (int) $pengaduan['id'];
        $pengaduanModel->update($id, ['rating' => (int) $this->request->getPost('rating'), 'komentar' => trim((string) $this->request->getPost('komentar')) ?: null, 'rating_at' => date('Y-m-d H:i:s')]);

        if ($puas) {
            $pengaduanModel->transition($id, 'Ditutup', 'Pelapor anonim', null, 'mahasiswa', 'Pelapor puas');
        } else {
            $pengaduanModel->update($id, ['reopened_count' => $reopenedCount + 1, 'reopened_at' => date('Y-m-d H:i:s')]);
            $pengaduanModel->transition($id, 'Dibuka Kembali', 'Pelapor anonim', null, 'mahasiswa', 'Pelapor tidak puas');
            $notifier = new Notifier();
            $notifier->notifyUnit($pengaduan, 'tiket_dibuka_kembali', 'Tiket dibuka kembali', 'Tiket ' . $pengaduan['ticket_number'] . ' dibuka kembali.');
            $notifier->notifyAdmin('tiket_dibuka_kembali', 'Tiket dibuka kembali', 'Tiket ' . $pengaduan['ticket_number'] . ' dibuka kembali.', 'pengaduan', (string) $id);
        }

        model(AuditLogModel::class)->record($puas ? 'ticket_closed_by_reporter' : 'ticket_reopened', 'pengaduan', (string) $id, null, $this->request->getIPAddress());

        return redirect()->to('/pengaduan/cek')->with('message', $puas ? 'Terima kasih; tiket ditutup.' : 'Tiket dibuka kembali.');
    }

    // F-05 membalas permintaan info; balasan lampiran; status Menunggu Pelapor → Diproses. `role:mahasiswa`.
    public function reply(int $id): RedirectResponse
    {
        if (! $this->validate(['isi' => 'required'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $attachmentError = $this->validateAttachments();
        if ($attachmentError !== null) {
            return redirect()->back()->withInput()->with('errors', ['lampiran' => $attachmentError]);
        }

        $pengaduanModel = model(PengaduanModel::class);
        $pengaduan = $pengaduanModel->find($id);

        if (
            $pengaduan === null
            || (int) $pengaduan['anonim'] !== 0
            || (int) $pengaduan['user_id'] !== (int) session('userId')
            || $pengaduan['status'] !== 'Menunggu Pelapor'
        ) {
            return redirect()->back()->with('error', 'Balasan hanya untuk permintaan info pada tiket sendiri.');
        }

        $tanggapanModel = model(TanggapanModel::class);
        $tanggapanModel->insert([
            'pengaduan_id' => $id,
            'penulis' => (string) session('name'),
            'penulis_id' => (int) session('userId'),
            'penulis_role' => 'mahasiswa',
            'isi' => (string) $this->request->getPost('isi'),
            'jenis' => 'publik',
            'waktu' => date('Y-m-d H:i:s'),
        ]);
        $tanggapanId = (int) $tanggapanModel->getInsertID();

        $this->storeAttachments($id, (string) $pengaduan['ticket_number'], $tanggapanId);
        $pengaduanModel->transition($id, 'Diproses', (string) session('name'), (int) session('userId'), 'mahasiswa', 'Pelapor membalas permintaan info');

        (new Notifier())->notifyUnit($pengaduan, 'pelapor_membalas', 'Pelapor membalas', 'Tiket ' . $pengaduan['ticket_number'] . ': pelapor membalas.');
        model(AuditLogModel::class)->record('reporter_replied', 'pengaduan', (string) $id, (int) session('userId'), $this->request->getIPAddress());

        return redirect()->back()->with('message', 'Balasan dikirim; status Diproses.');
    }

    // F-05 anonim membalas permintaan info dengan nomor tiket + kode akses. No `auth`, CSRF. Status Diproses.
    public function anonymousReply(): RedirectResponse
    {
        $rules = ['ticket_number' => 'required|max_length[32]', 'access_code' => 'required|max_length[64]', 'isi' => 'required'];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $attachmentError = $this->validateAttachments();
        if ($attachmentError !== null) {
            return redirect()->back()->withInput()->with('errors', ['lampiran' => $attachmentError]);
        }

        $ticketNumber = trim((string) $this->request->getPost('ticket_number'));
        $accessCode = trim((string) $this->request->getPost('access_code'));
        $pengaduanModel = model(PengaduanModel::class);
        $pengaduan = $pengaduanModel->findByTicketNumber($ticketNumber);

        if (
            $pengaduan === null
            || (int) $pengaduan['anonim'] !== 1
            || $pengaduan['access_code_hash'] === null
            || ! hash_equals((string) $pengaduan['access_code_hash'], hash('sha256', $accessCode))
            || $pengaduan['status'] !== 'Menunggu Pelapor'
        ) {
            return redirect()->back()->withInput()->with('error', 'Tiket/kode akses salah atau bukan status Menunggu Pelapor.');
        }

        $tanggapanModel = model(TanggapanModel::class);
        $tanggapanModel->insert([
            'pengaduan_id' => (int) $pengaduan['id'],
            'penulis' => 'Pelapor anonim',
            'penulis_id' => null, // anonim tidak simpan identitas
            'penulis_role' => 'mahasiswa',
            'isi' => (string) $this->request->getPost('isi'),
            'jenis' => 'publik',
            'waktu' => date('Y-m-d H:i:s'),
        ]);
        $tanggapanId = (int) $tanggapanModel->getInsertID();

        $this->storeAttachments((int) $pengaduan['id'], (string) $pengaduan['ticket_number'], $tanggapanId);
        $pengaduanModel->transition((int) $pengaduan['id'], 'Diproses', 'Pelapor anonim', null, 'mahasiswa', 'Pelapor membalas permintaan info');

        (new Notifier())->notifyUnit($pengaduan, 'pelapor_membalas', 'Pelapor membalas', 'Tiket ' . $ticketNumber . ': pelapor anonim membalas.');
        model(AuditLogModel::class)->record('reporter_replied', 'pengaduan', (string) $pengaduan['id'], null, $this->request->getIPAddress());

        return redirect()->to('/pengaduan/cek')->with('message', 'Balasan dikirim; status Diproses.');
    }

    public function downloadLampiran(int $id): ResponseInterface
    {
        $lampiran = model(LampiranModel::class)->find($id);
        if ($lampiran === null) {
            return $this->response->setStatusCode(404)->setBody('Lampiran tidak ditemukan.');
        }

        $pengaduan = model(PengaduanModel::class)->find((int) $lampiran['pengaduan_id']);
        if ($pengaduan === null || ! $this->canView($pengaduan)) {
            return $this->response->setStatusCode(403)->setBody('Akses ditolak.');
        }

        model(AuditLogModel::class)->record('lampiran_downloaded', 'lampiran', (string) $id, (int) session('userId'), $this->request->getIPAddress());

        return $this->serveLampiran($lampiran);
    }

    public function downloadLampiranAnon(int $id): ResponseInterface|RedirectResponse
    {
        $rules = ['ticket_number' => 'required|max_length[32]', 'access_code' => 'required|max_length[64]'];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $lampiran = model(LampiranModel::class)->find($id);
        if ($lampiran === null) {
            return redirect()->back()->withInput()->with('error', 'Lampiran tidak ditemukan.');
        }

        $ticketNumber = trim((string) $this->request->getPost('ticket_number'));
        $accessCode = trim((string) $this->request->getPost('access_code'));
        $pengaduan = model(PengaduanModel::class)->findByTicketNumber($ticketNumber);

        if (
            $pengaduan === null
            || (int) $pengaduan['id'] !== (int) $lampiran['pengaduan_id']
            || (int) $pengaduan['anonim'] !== 1
            || $pengaduan['access_code_hash'] === null
            || ! hash_equals((string) $pengaduan['access_code_hash'], hash('sha256', $accessCode))
        ) {
            return redirect()->back()->withInput()->with('error', 'Tiket/kode akses salah.');
        }

        model(AuditLogModel::class)->record('lampiran_downloaded', 'lampiran', (string) $id, null, $this->request->getIPAddress());

        return $this->serveLampiran($lampiran);
    }

    private function serveLampiran(array $lampiran): ResponseInterface
    {
        $base = realpath(WRITEPATH . 'uploads/pengaduan');
        $stored = basename((string) ($lampiran['storage_path'] ?? ''));
        if ($base === false || $stored === '' || ! str_ends_with($stored, '.enc')) {
            return $this->response->setStatusCode(404)->setBody('Lampiran tidak ditemukan.');
        }

        $path = realpath($base . DIRECTORY_SEPARATOR . $stored);
        if ($path === false || strpos($path, $base) !== 0 || ! is_file($path)) {
            return $this->response->setStatusCode(404)->setBody('Lampiran tidak ditemukan.');
        }

        $encrypted = file_get_contents($path);
        if ($encrypted === false) {
            return $this->response->setStatusCode(500)->setBody('Gagal membaca lampiran.');
        }

        try {
            $bytes = (int) ($lampiran['is_encrypted'] ?? 0) === 1
                ? service('encrypter')->decrypt($encrypted)
                : $encrypted;
        } catch (\Throwable $e) {
            log_message('error', 'Lampiran decrypt gagal: {id}', ['id' => $lampiran['id'] ?? null]);

            return $this->response->setStatusCode(500)->setBody('Gagal membuka lampiran.');
        }

        $name = (string) ($lampiran['original_name'] ?? 'lampiran');
        $name = preg_replace('/[\r\n"\\\\;]/', '_', $name) ?: 'lampiran';
        $mime = (string) ($lampiran['mime_type'] ?? 'application/octet-stream');

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'attachment; filename="' . addslashes($name) . '"; filename*=UTF-8\'\'' . rawurlencode($name))
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody($bytes);
    }

    /**
     * @return list<UploadedFile>
     */
    private function uploadedFiles(): array
    {
        $files = $this->request->getFileMultiple('lampiran');

        if ($files === null) {
            return [];
        }

        return array_values(array_filter($files, static fn ($file) => $file instanceof UploadedFile));
    }

    private function validateAttachments(): ?string
    {
        $files = array_values(array_filter($this->uploadedFiles(), static fn (UploadedFile $file): bool => $file->getError() !== UPLOAD_ERR_NO_FILE));

        if (count($files) > self::MAX_ATTACHMENTS) {
            return 'Maksimal 5 lampiran.';
        }

        foreach ($files as $file) {
            if (! $file->isValid()) {
                return 'Lampiran tidak valid: ' . $file->getErrorString();
            }

            $size = $file->getSize();
            if ($size === false || $size > self::MAX_ATTACHMENT_BYTES) {
                return 'Ukuran lampiran maksimal 10 MB per file.';
            }

            $extension = strtolower($file->getClientExtension() ?: $file->getExtension());
            $mime = strtolower($file->getMimeType());

            // PRD F-02: PDF, JPG, PNG, MP4. Validasi ekstensi + MIME, bukan percaya nama client.
            if (! in_array($extension, self::ALLOWED_EXTENSIONS, true) || ! in_array($mime, self::ALLOWED_MIME_TYPES, true)) {
                return 'Tipe lampiran hanya PDF, JPG, PNG, MP4.';
            }

            if ($file->getTempName() === '' || ! is_file($file->getTempName())) {
                return 'File sementara tidak ditemukan.';
            }
        }

        return null;
    }

    private function storeAttachments(int $pengaduanId, string $ticketNumber, ?int $tanggapanId = null): void
    {
        $files = array_values(array_filter($this->uploadedFiles(), static fn (UploadedFile $file): bool => $file->getError() !== UPLOAD_ERR_NO_FILE));

        if ($files === []) {
            return;
        }

        $targetPath = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'pengaduan' . DIRECTORY_SEPARATOR;
        if (! is_dir($targetPath) && ! mkdir($targetPath, 0775, true) && ! is_dir($targetPath)) {
            throw new \RuntimeException('Gagal membuat direktori upload.');
        }

        $lampiranModel = model(LampiranModel::class);
        $encryption = service('encrypter');

        foreach ($files as $file) {
            $contents = file_get_contents($file->getTempName());
            if ($contents === false) {
                throw new \RuntimeException('Gagal membaca lampiran.');
            }

            $storedName = bin2hex(random_bytes(16)) . '.enc';
            $encrypted = $encryption->encrypt($contents);

            if (file_put_contents($targetPath . $storedName, $encrypted) === false) {
                throw new \RuntimeException('Gagal menyimpan lampiran terenkripsi.');
            }

            $lampiranModel->insert([
                'pengaduan_id' => $pengaduanId,
                'tanggapan_id' => $tanggapanId,
                'original_name' => $file->getClientName(),
                'mime_type' => strtolower($file->getMimeType()),
                'size' => $file->getSize() === false ? 0 : $file->getSize(),
                'storage_path' => 'writable/uploads/pengaduan/' . $storedName,
                'is_encrypted' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    /**
     * PRD §3 kontrol akses. Petugas hanya unit; Satgas kategori sensitif; Pimpinan hanya dashboard/eskalasi (commit 5).
     *
     * @param array<string, mixed> $pengaduan
     */
    private function canView(array $pengaduan): bool
    {
        $role = (string) session('role', '');

        if ($role === 'admin') {
            return true;
        }
        if ($role === 'satgas') {
            $kategori = model(KategoriModel::class)->find((int) $pengaduan['kategori_id']);

            return ($kategori['sensitivity'] ?? 'normal') === 'sensitif'; // F-15
        }
        if ((int) ($pengaduan['user_id'] ?? 0) === (int) session('userId') && ! (int) $pengaduan['anonim']) {
            return true;
        }
        if ($role === 'petugas' && ! empty($pengaduan['unit_id'])) {
            $kategori = model(KategoriModel::class)->find((int) $pengaduan['kategori_id']);
            if (($kategori['sensitivity'] ?? 'normal') === 'sensitif') {
                return false; // F-15: sensitif hanya Satgas
            }
            $user = model(\App\Models\UserModel::class)->findById((int) session('userId'));
            $unit = model(UnitModel::class)->find((int) $pengaduan['unit_id']);

            return ($user['unit'] ?? null) !== null && ($user['unit'] ?? null) === ($unit['name'] ?? null);
        }

        return false;
    }

    /**
     * @param array<string, mixed> $pengaduan
     */
    private function canHandleTicket(array $pengaduan, string $role): bool
    {
        if (in_array((string) ($pengaduan['status'] ?? ''), ['Selesai', 'Ditutup', 'Ditolak'], true)) {
            return false;
        }

        $kategori = model(KategoriModel::class)->find((int) $pengaduan['kategori_id']);
        $sensitif = ($kategori['sensitivity'] ?? 'normal') === 'sensitif';

        if ($role === 'satgas') {
            return $sensitif;
        }
        if ($role === 'petugas') {
            if ($sensitif || empty($pengaduan['unit_id'])) {
                return false;
            }
            $user = model(\App\Models\UserModel::class)->findById((int) session('userId'));
            $unit = model(UnitModel::class)->find((int) $pengaduan['unit_id']);

            return ($user['unit'] ?? null) !== null && ($user['unit'] ?? null) === ($unit['name'] ?? null);
        }

        return false;
    }

    private function generateTicketNumber(): string
    {
        return 'PM-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));
    }
}
