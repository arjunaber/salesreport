<?php

namespace App\Http\Controllers;

use App\Models\SalesReport;
use App\Models\Channel;
use App\Models\UploadHistory; // <-- TAMBAHKAN INI
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. Setup Channel
        $shopee = Channel::where('name', 'Shopee')->first();
        $tiktok = Channel::where('name', 'TikTok')->first();

        // 2. Inisialisasi Query Utama
        $shopeeQuery = SalesReport::where('channel_id', $shopee->id ?? 0);
        $tiktokQuery = SalesReport::where('channel_id', $tiktok->id ?? 0);
        $topProductsQuery = SalesReport::select('product_name', DB::raw('SUM(quantity) as total_qty'))->groupBy('product_name');
        $recentSalesQuery = SalesReport::with('channel');

        // Query untuk Grafik Tren (Area & Line)
        $trendQuery = SalesReport::select(
            DB::raw("DATE(order_date) as date"),
            DB::raw("
                SUM(
                    CASE
                        WHEN channel_id = {$shopee->id}
                        THEN gross_revenue
                        ELSE 0
                    END
                ) as shopee_revenue
            "),
            DB::raw("
                SUM(
                    CASE
                        WHEN channel_id = {$tiktok->id}
                        THEN gross_revenue
                        ELSE 0
                    END
                ) as tiktok_revenue
            ")
        )
            ->groupBy('date')
            ->orderBy('date', 'ASC');

        // 3. Filter Tanggal
        if ($request->has('daterange') && !empty($request->daterange) && str_contains($request->daterange, ' to ')) {
            $dates = explode(' to ', $request->daterange);
            $startDate = Carbon::parse($dates[0])->startOfDay();
            $endDate = Carbon::parse($dates[1])->endOfDay();

            $shopeeQuery->whereBetween('order_date', [$startDate, $endDate]);
            $tiktokQuery->whereBetween('order_date', [$startDate, $endDate]);
            $topProductsQuery->whereBetween('order_date', [$startDate, $endDate]);
            $recentSalesQuery->whereBetween('order_date', [$startDate, $endDate]);
            $trendQuery->whereBetween('order_date', [$startDate, $endDate]);
        } else {
            $earliest = SalesReport::min('order_date');
            $latest = SalesReport::max('order_date');

            if ($earliest && $latest) {
                $shopeeQuery->whereBetween('order_date', [$earliest, $latest]);
                $tiktokQuery->whereBetween('order_date', [$earliest, $latest]);
                $topProductsQuery->whereBetween('order_date', [$earliest, $latest]);
                $recentSalesQuery->whereBetween('order_date', [$earliest, $latest]);
                $trendQuery->whereBetween('order_date', [$earliest, $latest]);
            }
        }

        // 4. Kalkulasi Finansial Utama (METRICS CARD)
        $totalOmset = SalesReport::whereIn('id', (clone $shopeeQuery)->pluck('id')->merge((clone $tiktokQuery)->pluck('id')))->sum('gross_revenue');
        $totalModal = SalesReport::whereIn('id', (clone $shopeeQuery)->pluck('id')->merge((clone $tiktokQuery)->pluck('id')))->sum('total_cogs');
        $totalProfit = SalesReport::whereIn('id', (clone $shopeeQuery)->pluck('id')->merge((clone $tiktokQuery)->pluck('id')))->sum('profit');
        $totalDiskon = SalesReport::whereIn('id', (clone $shopeeQuery)->pluck('id')->merge((clone $tiktokQuery)->pluck('id')))->sum('discount');

        $shopeeTotal = $shopeeQuery->sum('gross_revenue');
        $tiktokTotal = $tiktokQuery->sum('gross_revenue');
        $grandTotal = $shopeeTotal + $tiktokTotal;

        $shopeePercent = $grandTotal > 0 ? round(($shopeeTotal / $grandTotal) * 100, 1) : 0;
        $tiktokPercent = $grandTotal > 0 ? round(($tiktokTotal / $grandTotal) * 100, 1) : 0;

        // 5. Data Grafik Shopee vs TikTok
        $trends = $trendQuery->get();

        $chartLabels = json_encode($trends->pluck('date')->toArray());
        $chartShopeeRevenue = json_encode($trends->pluck('shopee_revenue')->map(fn($v) => (float) $v)->toArray());
        $chartTiktokRevenue = json_encode($trends->pluck('tiktok_revenue')->map(fn($v) => (float) $v)->toArray());

        // 6. Query Top 5 Produk Terlaris (Grafik Batang)
        $topProducts = $topProductsQuery->orderByDesc('total_qty')->limit(5)->get();
        $productNames = json_encode($topProducts->pluck('product_name')->toArray());
        $productSales = json_encode($topProducts->pluck('total_qty')->map(fn($v) => (int)$v)->toArray());

        // 7. Histori Transaksi Terbaru
        $recentSales = $recentSalesQuery->orderByDesc('order_date')->orderByDesc('id')->paginate(5)->appends(['daterange' => $request->daterange]);

        // ================================================
        // 8. UPLOAD HISTORY - TAMBAHKAN INI
        // ================================================
        $uploadHistory = UploadHistory::orderBy('created_at', 'desc')
            ->whereIn('status', ['completed', 'partial', 'failed'])
            ->paginate(10);

        // ================================================
        // 9. KEMBALIKAN VIEW DENGAN SEMUA VARIABEL
        // ================================================
        return view('dashboard', compact(
            'shopee',
            'tiktok',
            'grandTotal',
            'shopeeTotal',
            'tiktokTotal',
            'shopeePercent',
            'tiktokPercent',
            'productNames',
            'productSales',
            'recentSales',
            'totalOmset',
            'totalModal',
            'totalProfit',
            'totalDiskon',
            'chartLabels',
            'chartShopeeRevenue',
            'chartTiktokRevenue',
            'uploadHistory' // <-- PASTIKAN INI ADA
        ));
    }
}
