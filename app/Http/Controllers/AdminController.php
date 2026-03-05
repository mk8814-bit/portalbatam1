<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Payment;
use App\Models\Destination;
use App\Models\TourNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalPayments = Payment::count();
        $pendingPayments = Payment::where('status', 'pending')->orWhere('status', 'reviewing')->count();
        $approvedPayments = Payment::where('status', 'approved')->count();
        $totalRevenue = Payment::where('status', 'approved')->sum('total');

        $monthlyRevenue = Payment::where('status', 'approved')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total');

        $yearlyRevenue = Payment::where('status', 'approved')
            ->whereYear('created_at', now()->year)
            ->sum('total');

        $recentPayments = Payment::with(['user', 'destination'])
            ->latest()
            ->take(10)
            ->get();

        $destinations = Destination::withCount('payments')->get();
        $users = User::where('role', '!=', 'super_admin')->get();

        return view('dashboard.admin', compact(
            'totalUsers', 'totalPayments', 'pendingPayments', 'approvedPayments',
            'totalRevenue', 'monthlyRevenue', 'yearlyRevenue',
            'recentPayments', 'destinations', 'users'
        ));
    }

    public function updatePaymentStatus(Request $request, Payment $payment)
    {
        $request->validate([
            'status' => 'required|in:pending,reviewing,approved,rejected',
        ]);

        $payment->update([
            'status' => $request->status,
            'approved_by' => $request->status === 'approved' ? auth()->id() : null,
            'approved_at' => $request->status === 'approved' ? now() : null,
        ]);

        // If approved, notify tour guides
        if ($request->status === 'approved') {
            $tourGuides = User::where('role', 'tour_guide')->where('is_active', true)->get();
            foreach ($tourGuides as $guide) {
                TourNotification::create([
                    'tour_guide_id' => $guide->id,
                    'payment_id' => $payment->id,
                    'destination_id' => $payment->destination_id,
                    'tourist_name' => $payment->user->name,
                    'visit_date' => $payment->visit_date,
                    'working_hours' => $payment->destination->operating_hours,
                    'guide_fee' => $payment->destination->tour_guide_fee,
                    'message' => 'Wisatawan ' . $payment->user->name . ' akan mengunjungi ' . $payment->destination->name . ' pada tanggal ' . $payment->visit_date->format('d M Y'),
                ]);
            }

            // Update quota
            $payment->destination->increment('quota_used', $payment->num_visitors);
        }

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    public function updateUser(Request $request, User $user)
    {
        $data = [];

        if ($request->filled('name')) {
            $data['name'] = $request->name;
        }

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        if (!empty($data)) {
            $user->update($data);
        }

        return back()->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function getReport(Request $request)
    {
        $type = $request->get('type', 'monthly');

        if ($type === 'monthly') {
            $payments = Payment::where('status', 'approved')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->with(['user', 'destination'])
                ->get();
            $period = now()->format('F Y');
        } else {
            $payments = Payment::where('status', 'approved')
                ->whereYear('created_at', now()->year)
                ->with(['user', 'destination'])
                ->get();
            $period = now()->format('Y');
        }

        return response()->json([
            'period' => $period,
            'type' => $type,
            'total_revenue' => $payments->sum('total'),
            'total_transactions' => $payments->count(),
            'payments' => $payments,
        ]);
    }
}
