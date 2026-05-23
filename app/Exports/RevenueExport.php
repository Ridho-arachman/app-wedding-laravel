<?php

namespace App\Exports;

use App\Models\Payment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RevenueExport implements FromCollection, WithHeadings, WithMapping
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        return Payment::with("order")
            ->whereBetween("payment_date", [$this->startDate, $this->endDate])
            ->where(function ($q) {
                $q->where("method", "cash")->orWhere(function ($q2) {
                    $q2->where("method", "midtrans")->whereIn(
                        "midtrans_status",
                        ["settlement", "capture"],
                    );
                });
            })
            ->get();
    }

    public function headings(): array
    {
        return [
            "No. Order",
            "Tipe",
            "Jumlah",
            "Metode",
            "Tanggal",
            "Status Midtrans",
        ];
    }

    public function map($payment): array
    {
        return [
            $payment->order->order_number ?? "-",
            $payment->type,
            $payment->amount,
            $payment->method,
            $payment->payment_date?->format("d-m-Y") ?? "-",
            $payment->midtrans_status ?? "-",
        ];
    }
}
