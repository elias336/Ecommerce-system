<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductTag;
use App\Models\Payment;
use App\Models\Tag;
use App\Models\Shipment;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::guard('admin')->user();

        /* =========================
           DASHBOARD CARD COUNTS
        ========================== */
        $usersCount = User::count();
        $productsCount = Product::count();
        $categoriesCount = Category::count();
        $paymentsCount = Payment::count();
        $shipmentsCount = Shipment::count();
        $tagsCount = Tag::count();
        $revenue = Payment::sum('amount');

        /* =========================
           MONTH LABELS (LAST 6 MONTHS)
        ========================== */
        $months = collect(range(0, 5))->map(function ($i) {
            return Carbon::now()->subMonths(5 - $i)->format('M');
        });

        /* =========================
           USERS & PRODUCTS (BAR CHART)
        ========================== */
        $usersMonthly = User::select(
            DB::raw('COUNT(*) as total'),
            DB::raw('MONTH(created_at) as month')
        )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->pluck('total', 'month');

        $productsMonthly = Product::select(
            DB::raw('COUNT(*) as total'), // SAFE FOR product_id
            DB::raw('MONTH(created_at) as month')
        )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->pluck('total', 'month');

        $barUsersData = [];
        $barProductsData = [];

        foreach (range(1, 12) as $month) {
            if (count($barUsersData) < 6) {
                $barUsersData[] = $usersMonthly[$month] ?? 0;
                $barProductsData[] = $productsMonthly[$month] ?? 0;
            }
        }

        /* =========================
           PRODUCT STOCK (PIE CHART)
        ========================== */
        $availableProducts = Product::where('stock', '>', 10)->count();
        $lowStockProducts = Product::whereBetween('stock', [1, 10])->count();
        $outOfStock = Product::where('stock', 0)->count();

        $pieChartData = [
            $availableProducts,
            $lowStockProducts,
            $outOfStock
        ];

        /* =========================
           REVENUE & ORDERS (LINE)
        ========================== */
        $revenueMonthly = Payment::select(
            DB::raw('SUM(amount) as total'),
            DB::raw('MONTH(created_at) as month')
        )
            ->where('created_at', '>=', now()->subMonths(4))
            ->groupBy('month')
            ->pluck('total', 'month');

        $ordersMonthly = Payment::select(
            DB::raw('COUNT(*) as total'),
            DB::raw('MONTH(created_at) as month')
        )
            ->where('created_at', '>=', now()->subMonths(4))
            ->groupBy('month')
            ->pluck('total', 'month');

        $lineRevenue = [];
        $lineOrders = [];

        foreach (range(1, 12) as $month) {
            if (count($lineRevenue) < 4) {
                $lineRevenue[] = $revenueMonthly[$month] ?? 0;
                $lineOrders[] = $ordersMonthly[$month] ?? 0;
            }
        }

        /* =========================
           PAGINATED TABLES
        ========================== */
        $items = ProductTag::with('product', 'tag')->paginate(10);
        $shipmentItems = Shipment::with(['user', 'payment'])->paginate(10);
        $paymentItems = Payment::with('product')->paginate(10);
        $categoriesPaginated = Category::paginate(10);
        $usersPaginated = User::paginate(10);
        $tagsPaginated = Tag::paginate(10);

        return view('admin.dashboard', compact(
            'user',


            'usersCount',
            'productsCount',
            'categoriesCount',
            'paymentsCount',
            'shipmentsCount',
            'tagsCount',
            'revenue',

            'months',
            'barUsersData',
            'barProductsData',
            'pieChartData',
            'lineRevenue',
            'lineOrders',

            'items',
            'shipmentItems',
            'paymentItems',
            'categoriesPaginated',
            'usersPaginated',
            'tagsPaginated'
        ));
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
