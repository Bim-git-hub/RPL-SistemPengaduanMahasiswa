<?php

namespace App\Controllers;

use App\Models\AuditLogModel;
use App\Models\KategoriModel;
use App\Models\LampiranModel;
use App\Models\PengaduanModel;
use App\Models\UnitModel;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\UploadedFile;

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

        $this->storeAttachments($pengaduanId, $ticketNumber);

        model(AuditLogModel::class)->record(
            'pengaduan_created',
            'pengaduan',
            (string) $pengaduanId,
            $anonim ? null : (int) session('userId'),
            $this->request->getIPAddress(),
        );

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

        return redirect()->to('/pengaduan/cek')->with('pengaduan', $pengaduan);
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

    private function storeAttachments(int $pengaduanId, string $ticketNumber): void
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
                'original_name' => $file->getClientName(),
                'mime_type' => strtolower($file->getMimeType()),
                'size' => $file->getSize() === false ? 0 : $file->getSize(),
                'storage_path' => 'writable/uploads/pengaduan/' . $storedName,
                'is_encrypted' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    private function generateTicketNumber(): string
    {
        return 'PM-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));
    }
}
