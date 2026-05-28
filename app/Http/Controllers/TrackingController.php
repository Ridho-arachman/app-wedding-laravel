<?php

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

        $payments = Payment::where('order_number', $orderNumber)->get();
        $totalPaid = $payments->sum('amount');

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
            ],
            'payments' => $payments->map(fn($p) => [
                'type' => $p->type,
                'amount' => $p->amount,
                'payment_date' => $p->payment_date,
                'method' => $p->method,
            ])
        ]);
    }

    public function uploadPayment(Request $request)
    {
        $request->validate([
            'order_number' => 'required|exists:orders,order_number',
            'amount' => 'required|integer|min:1',
            'method' => 'required|in:transfer,qris',
            'proof' => 'required|image|max:2048',
        ]);

        $order = Order::where('order_number', $request->order_number)->first();

        // Simpan bukti
        $proofPath = $request->file('proof')->store('payment_proofs', 'public');

        // Tentukan type pembayaran (DP jika belum pernah bayar, else installment)
        $existingPayments = Payment::where('order_number', $order->order_number)->sum('amount');
        $type = $existingPayments == 0 ? 'dp' : 'installment';

        // Cek jika pembayaran ini membuat lunas
        $totalPaidAfter = $existingPayments + $request->amount;
        if ($totalPaidAfter >= $order->total_price) {
            $type = 'final';
            $order->status = 'paid';
            $order->save();
        }

        Payment::create([
            'order_number' => $order->order_number,
            'type' => $type,
            'amount' => $request->amount,
            'payment_date' => now(),
            'method' => $request->method,
            'proof' => $proofPath,
            'notes' => 'Upload oleh customer',
        ]);

        return response()->json(['message' => 'Bukti pembayaran terkirim, menunggu konfirmasi admin']);
    }
}
