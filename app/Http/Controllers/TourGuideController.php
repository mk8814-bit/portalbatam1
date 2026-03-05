<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\TourNotification;
use Illuminate\Http\Request;

class TourGuideController extends Controller
{
    public function dashboard()
    {
        $destinations = Destination::where('is_active', true)->get();

        $notifications = TourNotification::where('tour_guide_id', auth()->id())
            ->with(['destination', 'payment.user'])
            ->latest()
            ->get();

        $unreadCount = TourNotification::where('tour_guide_id', auth()->id())
            ->where('is_read', false)
            ->count();

        return view('dashboard.tourguide', compact('destinations', 'notifications', 'unreadCount'));
    }

    public function markNotificationRead(TourNotification $notification)
    {
        if ($notification->tour_guide_id !== auth()->id()) {
            abort(403);
        }

        $notification->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'notification' => $notification->load(['destination', 'payment.user']),
        ]);
    }

    public function markAllRead()
    {
        TourNotification::where('tour_guide_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', 'Semua notifikasi telah dibaca.');
    }
}
