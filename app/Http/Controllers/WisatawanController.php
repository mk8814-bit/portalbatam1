<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Favorite;
use App\Models\Payment;
use App\Models\Rating;
use Illuminate\Http\Request;

class WisatawanController extends Controller
{
    public function dashboard()
    {
        $destinations = Destination::where('is_active', true)->get();
        $favorites = Favorite::where('user_id', auth()->id())->pluck('destination_id')->toArray();
        $myPayments = Payment::where('user_id', auth()->id())
            ->with(['destination', 'rating'])
            ->latest()
            ->get();

        return view('dashboard.wisatawan', compact('destinations', 'favorites', 'myPayments'));
    }

    public function toggleFavorite(Request $request, Destination $destination)
    {
        $existing = Favorite::where('user_id', auth()->id())
            ->where('destination_id', $destination->id)
            ->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Dihapus dari favorit.');
        } else {
            Favorite::create([
                'user_id' => auth()->id(),
                'destination_id' => $destination->id,
            ]);
            return back()->with('success', 'Ditambahkan ke favorit!');
        }
    }

    public function makePayment(Request $request, Destination $destination)
    {
        $request->validate([
            'visit_date' => 'required|date|after:today',
            'num_visitors' => 'required|integer|min:1',
            'payment_method' => 'required|in:transfer_bank,e_wallet,qris',
        ]);

        if ($destination->availableQuota() < $request->num_visitors) {
            return back()->with('error', 'Kuota tidak mencukupi.');
        }

        $amount = $destination->price * $request->num_visitors;
        $tourGuideFee = $destination->tour_guide_fee;
        $total = $amount + $tourGuideFee;

        Payment::create([
            'invoice_number' => Payment::generateInvoice(),
            'user_id' => auth()->id(),
            'destination_id' => $destination->id,
            'amount' => $amount,
            'tour_guide_fee' => $tourGuideFee,
            'total' => $total,
            'status' => 'pending',
            'payment_method' => $request->payment_method,
            'visit_date' => $request->visit_date,
            'num_visitors' => $request->num_visitors,
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Pembayaran berhasil diajukan! Menunggu konfirmasi admin.');
    }

    public function submitRating(Request $request, Payment $payment)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:500',
        ]);

        if ($payment->user_id !== auth()->id()) {
            abort(403);
        }

        if ($payment->status !== 'approved') {
            return back()->with('error', 'Hanya bisa memberi rating untuk kunjungan yang sudah dikonfirmasi.');
        }

        Rating::updateOrCreate(
            ['user_id' => auth()->id(), 'payment_id' => $payment->id],
            [
                'destination_id' => $payment->destination_id,
                'rating' => $request->rating,
                'review' => $request->review,
            ]
        );

        return back()->with('success', 'Rating berhasil diberikan!');
    }

    public function searchDestinations(Request $request)
    {
        $query = $request->get('q', '');
        $category = $request->get('category', '');

        $destinations = Destination::where('is_active', true)
            ->when($query, function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('location', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            })
            ->when($category, function ($q) use ($category) {
                $q->where('category', $category);
            })
            ->get();

        return response()->json($destinations);
    }
}
