<?php
// app/Http/Controllers/TrackingController.php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TrackingController extends Controller
{
    public function show($orderNumber)
    {
        $order = Order::with('package')->where('order_number', $orderNumber)->first();
        if (!$order) {
            return response()->json(['order' => null]);
        }

        $payments = Payment::where('order_number', $orderNumber)->orderBy('payment_date', 'asc')->get();
        $totalPaid = $payments->where('is_confirmed', true)->sum('amount'); // ✅ hanya confirmed

        $fitting = $order->fitting;

        return response()->json([
            'order' => [
                'order_number' => $order->order_number,
                'customer_name' => $order->customer_name,
                'event_date' => $order->event_date,
                'package_code' => $order->package_code,
                'package_name' => $order->package?->name,
                'total_price' => $order->total_price,
                'status' => $order->status,
                'total_paid' => $totalPaid,
                'remaining_payment' => $order->total_price - $totalPaid,
                'dp_amount' => $order->dp_amount,
                'can_fitting' => $order->canFitting(),
            ],
            'payments' => $payments->map(fn($p) => [
                'id' => $p->id,
                'type' => $p->type,
                'type_label' => $p->type == 'dp' ? 'DP Booking' : ($p->type == 'final' ? 'Pelunasan' : 'Cicilan'),
                'amount' => $p->amount,
                'payment_date' => $p->payment_date?->format('Y-m-d'),
                'method' => $p->method,
                'proof' => $p->proof ? asset('storage/' . $p->proof) : null,
                'notes' => $p->notes,
                'is_confirmed' => $p->is_confirmed,
            ]),
            'fitting' => $fitting ? [
                'fitting_date' => $fitting->fitting_date,
                'total_clothes' => $fitting->total_clothes,
                'size' => $fitting->size,
                'color' => $fitting->color,
                'notes' => $fitting->notes,
            ] : null,
        ]);
    }

    public function uploadPayment(Request $request)
    {
        $validated = $request->validate([
            'order_number' => 'required|exists:orders,order_number',
            'amount' => 'required|integer|min:1',
            'method' => 'required|in:transfer,qris',
            'proof' => 'required|image|max:2048',
        ]);

        $order = Order::where('order_number', $request->order_number)->first();
        $proofPath = $request->file('proof')->store('payment_proofs', 'public');

        // Hitung type berdasarkan total confirmed saja
        $existingConfirmed = $order->payments()->where('is_confirmed', true)->sum('amount');
        $type = $existingConfirmed == 0 ? 'dp' : 'installment';
        $totalAfter = $existingConfirmed + $request->amount;
        if ($totalAfter >= $order->total_price) {
            $type = 'final';
        }

        Payment::create([
            'order_number' => $order->order_number,
            'type' => $type,
            'amount' => $request->amount,
            'payment_date' => now(),
            'method' => $request->method,
            'proof' => $proofPath,
            'is_confirmed' => false, // ❗ butuh konfirmasi admin
            'notes' => 'Upload oleh customer, menunggu konfirmasi admin',
        ]);

        return response()->json(['message' => 'Bukti pembayaran terkirim, menunggu konfirmasi admin']);
    }
}
