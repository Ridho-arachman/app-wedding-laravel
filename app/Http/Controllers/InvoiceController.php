<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Routing\Controller;

class InvoiceController extends Controller
{
    public function generate(Payment $payment)
    {
        // Pastikan hanya pembayaran yang sukses yang bisa di-invoice (opsional)
        if (
            $payment->method === "midtrans" &&
            $payment->midtrans_status !== "settlement"
        ) {
            abort(403, "Pembayaran belum sukses.");
        }

        $data = [
            "payment" => $payment,
            "order" => $payment->order,
            "invoice_number" => "INV-" . $payment->id, // atau format lain
            "date" => now(),
        ];

        $pdf = Pdf::loadView("invoices.payment", $data);
        return $pdf->download("invoice-" . $payment->id . ".pdf");
    }
}
