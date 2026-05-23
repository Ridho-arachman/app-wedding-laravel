<?php

namespace App\Http\Controllers;

use App\Exports\RevenueExport;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function exportExcel(Request $request)
    {
        $start = Carbon::parse(
            $request->get("start_date", now()->startOfMonth()),
        );
        $end = Carbon::parse($request->get("end_date", now()->endOfMonth()));

        return Excel::download(
            new RevenueExport($start, $end),
            "pendapatan_" .
                $start->format("Ymd") .
                "-" .
                $end->format("Ymd") .
                ".xlsx",
        );
    }

    public function exportPdf(Request $request)
    {
        $start = Carbon::parse(
            $request->get("start_date", now()->startOfMonth()),
        );
        $end = Carbon::parse($request->get("end_date", now()->endOfMonth()));

        $payments = Payment::with("order")
            ->whereBetween("payment_date", [$start, $end])
            ->where(function ($q) {
                $q->where("method", "cash")->orWhere(function ($q2) {
                    $q2->where("method", "midtrans")->whereIn(
                        "midtrans_status",
                        ["settlement", "capture"],
                    );
                });
            })
            ->get();

        $pdf = Pdf::loadView(
            "reports.revenue",
            compact("payments", "start", "end"),
        );
        return $pdf->download("pendapatan.pdf");
    }
}
