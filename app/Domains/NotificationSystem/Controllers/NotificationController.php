<?php

namespace App\Domains\NotificationSystem\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\NotificationSystem\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct(private NotificationService $service) {}

    public function index()
    {
        $notifications = $this->service->getRecent(auth()->id(), 50);

        return view('domains.notification.index', compact('notifications'));
    }

    public function markAsRead(int $id)
    {
        $this->service->markAsRead($id, auth()->id());

        return redirect()->back()->with('success', '通知を既読にしました。');
    }

    public function unreadCount()
    {
        return response()->json(['count' => $this->service->getUnreadCount(auth()->id())]);
    }

    public function markAllAsRead()
    {
        $this->service->markAllAsRead(auth()->id());

        return redirect()->back()->with('success', '全ての通知を既読にしました。');
    }
}
