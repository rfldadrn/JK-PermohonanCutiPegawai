<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\NotifikasiService;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    protected $notifikasiService;

    public function __construct(NotifikasiService $notifikasiService)
    {
        $this->notifikasiService = $notifikasiService;
    }

    public function index()
    {
        $notifikasi = Auth::user()->notifikasi()->latest()->get();
        $unreadCount = $this->notifikasiService->getUnreadCount(Auth::id());
        return view('notifikasi.index', compact('notifikasi', 'unreadCount'));
    }

    public function markAsRead($id)
    {
        $notif = Auth::user()->notifikasi()->findOrFail($id);
        $notif->update(['is_read' => true]);
        return redirect()->back()->with('status', 'Notifikasi ditandai sebagai dibaca.');
    }

    public function markAllAsRead()
    {
        $this->notifikasiService->markAllAsRead(Auth::id());
        return redirect()->back()->with('status', 'Semua notifikasi ditandai sebagai dibaca.');
    }
}
