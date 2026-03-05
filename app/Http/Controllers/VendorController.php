<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Payment;
use App\Models\Attendance;
use App\Models\Payroll;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function dashboard()
    {
        $employees = User::whereIn('role', ['admin', 'tour_guide'])
            ->where('is_active', true)
            ->get();

        $monthlyRevenue = Payment::where('status', 'approved')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total');

        $yearlyRevenue = Payment::where('status', 'approved')
            ->whereYear('created_at', now()->year)
            ->sum('total');

        $monthlyPayments = Payment::where('status', 'approved')
            ->whereYear('created_at', now()->year)
            ->selectRaw("strftime('%m', created_at) as month, SUM(total) as revenue")
            ->groupBy('month')
            ->get();

        $attendances = Attendance::with('user')
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->orderBy('date', 'desc')
            ->get();

        $payrolls = Payroll::with('user')
            ->whereYear('created_at', now()->year)
            ->latest()
            ->get();

        return view('dashboard.vendor', compact(
            'employees', 'monthlyRevenue', 'yearlyRevenue',
            'monthlyPayments', 'attendances', 'payrolls'
        ));
    }

    public function createPayroll(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'month' => 'required|string',
            'year' => 'required|integer',
            'base_salary' => 'required|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'deduction' => 'nullable|numeric|min:0',
        ]);

        $bonus = $request->bonus ?? 0;
        $deduction = $request->deduction ?? 0;
        $total = $request->base_salary + $bonus - $deduction;

        Payroll::updateOrCreate(
            ['user_id' => $request->user_id, 'month' => $request->month, 'year' => $request->year],
            [
                'base_salary' => $request->base_salary,
                'bonus' => $bonus,
                'deduction' => $deduction,
                'total' => $total,
                'status' => 'pending',
            ]
        );

        return back()->with('success', 'Gaji karyawan berhasil dibuat.');
    }

    public function payPayroll(Payroll $payroll)
    {
        $payroll->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        return back()->with('success', 'Gaji berhasil dibayarkan.');
    }

    public function addAttendance(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,late,leave',
            'clock_in' => 'nullable|string',
            'clock_out' => 'nullable|string',
        ]);

        Attendance::updateOrCreate(
            ['user_id' => $request->user_id, 'date' => $request->date],
            [
                'clock_in' => $request->clock_in,
                'clock_out' => $request->clock_out,
                'status' => $request->status,
                'notes' => $request->notes,
            ]
        );

        return back()->with('success', 'Absensi berhasil dicatat.');
    }
}
