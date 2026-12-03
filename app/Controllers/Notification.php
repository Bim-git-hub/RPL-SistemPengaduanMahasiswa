<?php

namespace App\Controllers;

use App\Models\NotificationModel;
use CodeIgniter\HTTP\RedirectResponse;

class Notification extends BaseController
{
    public function index(): string
    {
        $notifications = model(NotificationModel::class)
            ->where('user_id', (int) session('userId'))
            ->orderBy('created_at', 'DESC')
            ->findAll(200);

        return view('notifications/index', ['notifications' => $notifications]);
    }

    public function markRead(int $id): RedirectResponse
    {
        model(NotificationModel::class)
            ->where('id', $id)
            ->where('user_id', (int) session('userId'))
            ->update(null, ['read_at' => date('Y-m-d H:i:s')]);

        return redirect()->back();
    }

    public function markAllRead(): RedirectResponse
    {
        model(NotificationModel::class)
            ->where('user_id', (int) session('userId'))
            ->where('read_at', null)
            ->set('read_at', date('Y-m-d H:i:s'))
            ->update();

        return redirect()->back()->with('message', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
