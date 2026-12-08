<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Exports\SalesExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $status = $request->input('status');

        $query = Order::query()->with('user');

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);
        }

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        // Summary Statistics (calculated based on filtered data)
        // Total Pendapatan based on 'completed' orders mostly, or all paid, but usually completed
        $totalRevenue = (clone $query)->where('payment_status', 'paid')->where('status', '!=', 'cancelled')->sum('total_price');
        $totalCompleted = (clone $query)->where('status', 'completed')->count();
        // Total products sold based on filtered orders
        $totalProductsSold = (clone $query)->where('status', 'completed')->withCount(['items as total_qty' => function ($q) {
            $q->select(\DB::raw('SUM(qty)'));
        }])->get()->sum('total_qty');


        $orders = $query->latest()->paginate(20)->withQueryString();

        return view('admin.reports.index', compact(
            'orders', 'totalRevenue', 'totalCompleted', 'totalProductsSold',
            'startDate', 'endDate', 'status'
        ));
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new SalesExport($request->start_date, $request->end_date, $request->status), 'laporan-penjualan.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $status = $request->input('status');

        $query = Order::query()->with('user');

        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay()
            ]);
        }

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $orders = $query->latest()->get();
        $totalRevenue = $orders->where('payment_status', 'paid')->where('status', '!=', 'cancelled')->sum('total_price');

        $pdf = Pdf::loadView('admin.reports.pdf', compact('orders', 'startDate', 'endDate', 'status', 'totalRevenue'));
        
        return $pdf->download('laporan-penjualan.pdf');
    }
}
