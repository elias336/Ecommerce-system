@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')
<style>
    /* Dashboard Cards - Colorful & Compact */
    .dashboard-card {
        background: var(--card-bg);
        border-radius: var(--radius-xl);
        border: none;
        box-shadow: var(--shadow-lg);
        transition: all var(--transition-base);
        height: 100%;
        overflow: hidden;
        position: relative;
        min-height: 160px;
    }

    .clickable-card {
        cursor: pointer;
    }

    .dashboard-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-500), var(--primary-300));
        opacity: 0.8;
        transition: opacity var(--transition-base);
    }

    .clickable-card:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow: var(--shadow-2xl);
    }

    .clickable-card:hover::before {
        opacity: 1;
        height: 6px;
    }

    .dashboard-card-body {
        padding: 1.25rem;
        position: relative;
        z-index: 1;
    }

    /* White Card Theme - Enhanced for dark mode */
    .white-card {
        background: #ffffff !important;
        border: 1px solid #e5e7eb !important;
        color: #111827 !important;
    }

    .white-card h6,
    .white-card .text-primary,
    .white-card .fw-bold,
    .white-card .compact-value,
    .white-card .compact-label,
    .white-card .metric-value,
    .white-card .small,
    .white-card .extra-small,
    .white-card .activity-title {
        color: #111827 !important;
    }

    .white-card .text-muted {
        color: #6b7280 !important;
    }

    [data-theme="dark"] .white-card {
        background: var(--card-bg) !important;
        border: 1px solid var(--border-color) !important;
        color: var(--text-primary) !important;
    }

    [data-theme="dark"] .white-card h6,
    [data-theme="dark"] .white-card .text-primary,
    [data-theme="dark"] .white-card .fw-bold,
    [data-theme="dark"] .white-card .compact-value,
    [data-theme="dark"] .white-card .compact-label,
    [data-theme="dark"] .white-card .metric-value,
    [data-theme="dark"] .white-card .small,
    [data-theme="dark"] .white-card .extra-small,
    [data-theme="dark"] .white-card .activity-title {
        color: var(--text-primary) !important;
    }

    [data-theme="dark"] .white-card .text-muted {
        color: var(--text-secondary) !important;
    }

    /* Colorful Card Variations */
    .card-primary {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: white;
    }

    .card-success {
        background: linear-gradient(135deg, #10b981, #34d399);
        color: white;
    }

    .card-warning {
        background: linear-gradient(135deg, #f59e0b, #fbbf24);
        color: white;
    }

    .card-danger {
        background: linear-gradient(135deg, #ef4444, #f87171);
        color: white;
    }

    .card-info {
        background: linear-gradient(135deg, #3b82f6, #60a5fa);
        color: white;
    }

    .card-purple {
        background: linear-gradient(135deg, #8b5cf6, #a78bfa);
        color: white;
    }

    /* Glass Effect for non-colored cards */
    .glass-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    [data-theme="dark"] .glass-card {
        background: rgba(0, 0, 0, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Compact Metric Cards */
    .compact-metric {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem;
        border-radius: var(--radius-lg);
        transition: all var(--transition-fast);
        cursor: pointer;
        min-height: 100px;
        position: relative;
        overflow: hidden;
    }

    .compact-metric::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0));
        opacity: 0;
        transition: opacity var(--transition-base);
    }

    .compact-metric:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
    }

    .compact-metric:hover::before {
        opacity: 1;
    }

    .compact-icon {
        width: 48px;
        height: 48px;
        border-radius: var(--radius-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: white;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        position: relative;
        z-index: 1;
    }

    .compact-content {
        flex: 1;
        position: relative;
        z-index: 1;
    }

    .compact-label {
        font-size: 0.75rem;
        font-weight: 500;
        opacity: 0.9;
        margin-bottom: 0.25rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: rgba(255, 255, 255, 0.9);
    }

    .compact-value {
        font-size: 1.5rem;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 0.25rem;
        color: white;
    }

    .compact-trend {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.25rem 0.5rem;
        border-radius: var(--radius-full);
        font-size: 0.7rem;
        font-weight: 600;
        backdrop-filter: blur(10px);
        color: white;
    }

    .trend-up {
        background: rgba(255, 255, 255, 0.2);
    }

    .trend-down {
        background: rgba(0, 0, 0, 0.2);
    }

    /* Clickable Activity Items */
    .clickable-activity {
        padding: 0.875rem;
        border-radius: var(--radius-md);
        transition: all var(--transition-fast);
        cursor: pointer;
        margin-bottom: 0.5rem;
        border: 1px solid var(--border-color);
        background: var(--card-bg);
    }

    .clickable-activity:hover {
        transform: translateX(5px);
        background: var(--hover-bg);
        border-color: var(--primary-300);
        box-shadow: var(--shadow-sm);
    }

    .activity-icon-small {
        width: 36px;
        height: 36px;
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.875rem;
        color: white;
        flex-shrink: 0;
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.15);
    }

    /* Progress Circle */
    .progress-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: conic-gradient(var(--color) calc(var(--progress) * 1%), transparent 0);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .progress-circle::before {
        content: '';
        position: absolute;
        width: 30px;
        height: 30px;
        background: var(--card-bg);
        border-radius: 50%;
    }

    .progress-circle span {
        position: relative;
        z-index: 1;
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--color);
    }

    /* Stats Grid Compact */
    .stats-grid-compact {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    /* Quick Actions */
    .quick-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
        gap: 0.75rem;
        margin-top: 1rem;
    }

    .quick-action-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 0.75rem;
        border-radius: var(--radius-lg);
        background: var(--hover-bg);
        border: 1px solid var(--border-color);
        transition: all var(--transition-fast);
        cursor: pointer;
        text-align: center;
        text-decoration: none;
        color: var(--text-primary);
    }

    .quick-action-btn:hover {
        background: var(--primary-50);
        border-color: var(--primary-300);
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
    }

    .quick-action-btn i {
        font-size: 1.25rem;
        margin-bottom: 0.5rem;
        color: var(--primary-500);
    }

    .quick-action-btn span {
        font-size: 0.75rem;
        font-weight: 500;
    }

    /* Metric boxes in white cards */
    .white-metric-box {
        background: #f9fafb !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 8px !important;
        color: #111827 !important;
    }

    .white-metric-box .small {
        color: #6b7280 !important;
    }

    .white-metric-box .fw-bold {
        color: #111827 !important;
    }

    [data-theme="dark"] .white-metric-box {
        background: var(--hover-bg) !important;
        border: 1px solid var(--border-color) !important;
        color: var(--text-primary) !important;
    }

    [data-theme="dark"] .white-metric-box .small {
        color: var(--text-secondary) !important;
    }

    [data-theme="dark"] .white-metric-box .fw-bold {
        color: var(--text-primary) !important;
    }

    /* Progress bars */
    .progress {
        height: 4px;
        background: var(--border-color);
        border-radius: 3px;
        overflow: hidden;
    }

    .progress-bar {
        border-radius: 3px;
        background: var(--primary-500);
    }

    /* Inventory items */
    .inventory-item {
        color: var(--text-primary);
    }

    /* Text utilities */
    .text-success {
        color: #10b981 !important;
    }

    .text-danger {
        color: #ef4444 !important;
    }

    [data-theme="dark"] .text-success {
        color: #34d399 !important;
    }

    [data-theme="dark"] .text-danger {
        color: #f87171 !important;
    }

    /* Dropdown styling */
    .dropdown-menu {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
    }

    .dropdown-item {
        color: var(--text-primary);
    }

    .dropdown-item:hover {
        background: var(--hover-bg);
        color: var(--text-primary);
    }

    /* Button styling */
    .btn-outline-primary {
        color: var(--primary-500);
        border-color: var(--primary-500);
    }

    .btn-outline-primary:hover {
        background: var(--primary-500);
        color: white;
        border-color: var(--primary-500);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .stats-grid-compact {
            grid-template-columns: repeat(2, 1fr);
            gap: 0.75rem;
        }

        .compact-metric {
            min-height: 90px;
            padding: 0.75rem;
        }

        .compact-icon {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }

        .compact-value {
            font-size: 1.25rem;
        }
    }
</style>

@php
    // Dynamic data
    $currentMonth = date('M Y');
    $lastMonth = date('M Y', strtotime('-1 month'));
    $currentYear = date('Y');

    // Get last 6 months
    $months = [];
    $monthLabels = [];
    for ($i = 5; $i >= 0; $i--) {
        $date = date('Y-m', strtotime("-$i months"));
        $months[] = $date;
        $monthLabels[] = date('M', strtotime($date));
    }

    // Fetch monthly analytics data from database
    $monthlyData = [];
    foreach ($months as $month) {
        $yearMonth = date('Y-m', strtotime($month));

        // Get user registrations for this month
        $newUsers = \App\Models\User::whereYear('created_at', date('Y', strtotime($month)))
            ->whereMonth('created_at', date('m', strtotime($month)))
            ->count();

        // Get new orders for this month
        $newOrders = \App\Models\shipment::whereYear('created_at', date('Y', strtotime($month)))
            ->whereMonth('created_at', date('m', strtotime($month)))
            ->count();

        // Get new products added this month
        $newProducts = \App\Models\Product::whereYear('created_at', date('Y', strtotime($month)))
            ->whereMonth('created_at', date('m', strtotime($month)))
            ->count();

        // Get revenue for this month (assuming you have a payments or orders table with amount)
        $revenue = \App\Models\Payment::whereYear('created_at', date('Y', strtotime($month)))
            ->whereMonth('created_at', date('m', strtotime($month)))
            ->where('status', 'completed')
            ->sum('amount');

        $monthlyData[] = [
            'month' => $yearMonth,
            'label' => date('M', strtotime($month)),
            'users' => $newUsers,
            'orders' => $newOrders,
            'products' => $newProducts,
            'revenue' => $revenue
        ];
    }

    // Extract data for charts
    $usersData = array_column($monthlyData, 'users');
    $ordersData = array_column($monthlyData, 'orders');
    $productsData = array_column($monthlyData, 'products');
    $revenueData = array_column($monthlyData, 'revenue');

    // Calculate totals for current month
    $currentMonthData = end($monthlyData);
    $currentMonthUsers = $currentMonthData['users'] ?? 0;
    $currentMonthOrders = $currentMonthData['orders'] ?? 0;
    $currentMonthProducts = $currentMonthData['products'] ?? 0;
    $currentMonthRevenue = $currentMonthData['revenue'] ?? 0;

    // Calculate previous month for comparison
    $prevMonthData = $monthlyData[count($monthlyData) - 2] ?? null;

    // Calculate growth percentages
    $userGrowth = $prevMonthData ?
        ($prevMonthData['users'] > 0 ?
            round((($currentMonthUsers - $prevMonthData['users']) / $prevMonthData['users']) * 100, 1) : 100) : 0;

    $orderGrowth = $prevMonthData ?
        ($prevMonthData['orders'] > 0 ?
            round((($currentMonthOrders - $prevMonthData['orders']) / $prevMonthData['orders']) * 100, 1) : 100) : 0;

    // Inventory Status
    $inStock = \App\Models\Product::where('stock', '>', 10)->count();
    $lowStock = \App\Models\Product::where('stock', '>', 0)->where('stock', '<=', 10)->count();
    $outOfStock = \App\Models\Product::where('stock', '<=', 0)->count();
    $totalProducts = $inStock + $lowStock + $outOfStock;

    // If Activity model doesn't exist, use sample data
    if (empty($recentActivities)) {
        $recentActivities = [
            [
                'icon' => 'fa-user-plus',
                'color' => '#6366f1',
                'title' => 'New User Registration',
                'description' => 'John Doe registered as a new customer',
                'time' => '2 minutes ago',
                'link' => '/admin/users'
            ],
            [
                'icon' => 'fa-shopping-cart',
                'color' => '#10b981',
                'title' => 'New Order Placed',
                'description' => 'Order #ORD-' . rand(1000, 9999),
                'time' => '15 minutes ago',
                'link' => '/admin/orders'
            ],
            [
                'icon' => 'fa-box',
                'color' => '#f59e0b',
                'title' => 'Product Restock Alert',
                'description' => 'iPhone 15 Pro stock updated',
                'time' => '1 hour ago',
                'link' => '/admin/products'
            ],
            [
                'icon' => 'fa-truck',
                'color' => '#3b82f6',
                'title' => 'Shipment Dispatched',
                'description' => 'Order #ORD-' . rand(1000, 9999),
                'time' => '2 hours ago',
                'link' => '/admin/shipments'
            ],
            [
                'icon' => 'fa-credit-card',
                'color' => '#ef4444',
                'title' => 'Payment Received',
                'description' => '$' . rand(50, 500) . ' payment received',
                'time' => '3 hours ago',
                'link' => '/admin/payments'
            ]
        ];
    }

    // Calculate overall stats from database
    $productsCount = \App\Models\Product::count();
    $shipmentsCount = \App\Models\Shipment::whereIn('status', ['processing', 'shipped'])->count();
    $paymentsCount = \App\Models\Payment::where('status', 'completed')->count();
    $revenue = \App\Models\Payment::where('status', 'completed')->sum('amount');
    $usersCount = \App\Models\User::count();
@endphp

<div class="dashboard-wrapper">
    <!-- Compact Stats Cards -->
    <div class="stats-grid-compact">
        <div class="compact-metric card-primary clickable-card" onclick="window.location.href='/admin/products'">
            <div class="compact-icon" style="background: rgba(255, 255, 255, 0.3);">
                <i class="fas fa-box"></i>
            </div>
            <div class="compact-content">
                <div class="compact-label">Total Products</div>
                <div class="compact-value">{{ $productsCount }}</div>
                <div class="d-flex align-items-center gap-2">
                    <span class="compact-trend {{ $currentMonthProducts > ($prevMonthData['products'] ?? 0) ? 'trend-up' : 'trend-down' }}">
                        <i class="fas fa-arrow-{{ $currentMonthProducts > ($prevMonthData['products'] ?? 0) ? 'up' : 'down' }}"></i>
                        {{ $prevMonthData ?
                            ($prevMonthData['products'] > 0 ?
                                round((($currentMonthProducts - $prevMonthData['products']) / $prevMonthData['products']) * 100, 1) :
                                '100') :
                            '0' }}%
                    </span>
                </div>
            </div>
        </div>

        <div class="compact-metric card-success clickable-card" onclick="window.location.href='/admin/shipments'">
            <div class="compact-icon" style="background: rgba(255, 255, 255, 0.3);">
                <i class="fas fa-truck-fast"></i>
            </div>
            <div class="compact-content">
                <div class="compact-label">Active Shipments</div>
                <div class="compact-value">{{ $shipmentsCount }}</div>
                <div class="d-flex align-items-center gap-2">
                    <span class="compact-trend trend-up">
                        <i class="fas fa-arrow-up"></i>
                        8.2%
                    </span>
                </div>
            </div>
        </div>

        <div class="compact-metric card-warning clickable-card" onclick="window.location.href='/admin/payments'">
            <div class="compact-icon" style="background: rgba(255, 255, 255, 0.3);">
                <i class="fas fa-credit-card"></i>
            </div>
            <div class="compact-content">
                <div class="compact-label">Total Payments</div>
                <div class="compact-value">{{ $paymentsCount }}</div>
                <div class="d-flex align-items-center gap-2">
                    <span class="compact-trend trend-up">
                        <i class="fas fa-arrow-up"></i>
                        15.3%
                    </span>
                </div>
            </div>
        </div>

        <div class="compact-metric card-danger clickable-card" onclick="window.location.href='/admin/revenue'">
            <div class="compact-icon" style="background: rgba(255, 255, 255, 0.3);">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="compact-content">
                <div class="compact-label">Total Revenue</div>
                <div class="compact-value">${{ number_format($revenue, 2) }}</div>
                <div class="d-flex align-items-center gap-2">
                    <span class="compact-trend {{ $currentMonthRevenue > ($prevMonthData['revenue'] ?? 0) ? 'trend-up' : 'trend-down' }}">
                        <i class="fas fa-arrow-{{ $currentMonthRevenue > ($prevMonthData['revenue'] ?? 0) ? 'up' : 'down' }}"></i>
                        {{ $prevMonthData && $prevMonthData['revenue'] > 0 ?
                            round((($currentMonthRevenue - $prevMonthData['revenue']) / $prevMonthData['revenue']) * 100, 1) :
                            '0' }}%
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row g-3 mb-4">
        <!-- Revenue Analytics - WHITE CARD -->
        <div class="col-lg-8">
            <div class="dashboard-card white-card clickable-card">
                <div class="dashboard-card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="mb-1 text-primary">
                                <i class="fas fa-chart-line me-2"></i>
                                Revenue Analytics - {{ $currentYear }}
                            </h6>
                            <p class="text-muted small mb-0">Last 6 months trend</p>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-calendar-alt me-1"></i>
                                Period
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#" data-period="monthly">Monthly</a></li>
                                <li><a class="dropdown-item" href="#" data-period="quarterly">Quarterly</a></li>
                                <li><a class="dropdown-item" href="#" data-period="yearly">Yearly</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="chart-container" style="height: 180px;">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monthly Analytics - WHITE CARD -->
        <div class="col-lg-4">
            <div class="dashboard-card white-card">
                <div class="dashboard-card-body">
                    <h6 class="mb-3 text-primary">
                        <i class="fas fa-chart-bar me-2"></i>
                        Monthly Analytics - {{ date('M Y') }}
                    </h6>
                    <div class="chart-container" style="height: 150px;">
                        <canvas id="monthlyChart"></canvas>
                    </div>
                    <div class="row mt-3 g-2">
                        <div class="col-6">
                            <div class="white-metric-box d-flex align-items-center p-2">
                                <div class="me-2">
                                    <i class="fas fa-users" style="color: #6366f1;"></i>
                                </div>
                                <div>
                                    <div class="small text-muted">New Users</div>
                                    <div class="fw-bold text-primary">{{ $currentMonthUsers }}</div>
                                    <div class="extra-small {{ $userGrowth >= 0 ? 'text-success' : 'text-danger' }}" style="font-size: 0.7rem;">
                                        <i class="fas fa-arrow-{{ $userGrowth >= 0 ? 'up' : 'down' }}"></i>
                                        {{ abs($userGrowth) }}%
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="white-metric-box d-flex align-items-center p-2">
                                <div class="me-2">
                                    <i class="fas fa-shopping-cart" style="color: #10b981;"></i>
                                </div>
                                <div>
                                    <div class="small text-muted">New Orders</div>
                                    <div class="fw-bold text-primary">{{ $currentMonthOrders }}</div>
                                    <div class="extra-small {{ $orderGrowth >= 0 ? 'text-success' : 'text-danger' }}" style="font-size: 0.7rem;">
                                        <i class="fas fa-arrow-{{ $orderGrowth >= 0 ? 'up' : 'down' }}"></i>
                                        {{ abs($orderGrowth) }}%
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2 g-2">
                        <div class="col-6">
                            <div class="white-metric-box d-flex align-items-center p-2">
                                <div class="me-2">
                                    <i class="fas fa-box" style="color: #f59e0b;"></i>
                                </div>
                                <div>
                                    <div class="small text-muted">New Products</div>
                                    <div class="fw-bold text-primary">{{ $currentMonthProducts }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="white-metric-box d-flex align-items-center p-2">
                                <div class="me-2">
                                    <i class="fas fa-dollar-sign" style="color: #ef4444;"></i>
                                </div>
                                <div>
                                    <div class="small text-muted">Revenue</div>
                                    <div class="fw-bold text-primary">${{ number_format($currentMonthRevenue, 2) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Inventory & Activity Section -->
    <div class="row g-3">
        <!-- Inventory Status -->
        <div class="col-lg-6">
            <div class="dashboard-card clickable-card" onclick="window.location.href='/admin/inventory'">
                <div class="dashboard-card-body">
                    <h6 class="mb-3 inventory-item">
                        <i class="fas fa-chart-pie me-2"></i>
                        Inventory Status
                    </h6>
                    <div class="row align-items-center">
                        <div class="col-5">
                            <div class="chart-container d-flex align-items-center justify-content-center">
                                <canvas id="inventoryChart" style="height: 120px;"></canvas>
                            </div>
                        </div>
                        <div class="col-7">
                            @php
                                $inventoryData = [
                                    ['label' => 'In Stock', 'color' => '#22c55e', 'value' => $inStock],
                                    ['label' => 'Low Stock', 'color' => '#f59e0b', 'value' => $lowStock],
                                    ['label' => 'Out of Stock', 'color' => '#ef4444', 'value' => $outOfStock]
                                ];
                            @endphp

                            @foreach($inventoryData as $item)
                            <div class="mb-2 inventory-item">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle"
                                             style="width: 8px; height: 8px; background: {{ $item['color'] }};"></div>
                                        <span class="small">
                                            {{ $item['label'] }}
                                        </span>
                                    </div>
                                    <span class="fw-bold">
                                        {{ $item['value'] }}
                                    </span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar"
                                         style="width: {{ $totalProducts > 0 ? ($item['value'] / $totalProducts * 100) : 0 }}%;
                                                background: {{ $item['color'] }};">
                                    </div>
                                </div>
                            </div>
                            @endforeach

                            <div class="mt-3 pt-2 border-top" style="border-color: var(--border-color);">
                                <div class="text-center">
                                    <div class="small text-muted">Total Products</div>
                                    <div class="h4 mb-0 inventory-item">{{ $totalProducts }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="col-lg-6">
            <div class="dashboard-card">
                <div class="dashboard-card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="inventory-item">
                            <i class="fas fa-history me-2"></i>
                            Recent Activity
                        </h6>
                        <a href="/admin/activity" class="btn btn-sm btn-outline-primary">
                            View All
                        </a>
                    </div>
                    <div class="activity-list">
                        @foreach($recentActivities as $activity)
                        <div class="clickable-activity" onclick="window.location.href='{{ $activity['link'] }}'">
                            <div class="d-flex align-items-start">
                                <div class="activity-icon-small me-3" style="background: {{ $activity['color'] }};">
                                    <i class="fas {{ $activity['icon'] }}"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="small fw-bold activity-title">
                                        {{ $activity['title'] }}
                                    </div>
                                    <div class="small text-muted">{{ $activity['description'] }}</div>
                                    <div class="small text-muted">{{ $activity['time'] }}</div>
                                </div>
                                <div class="ms-2">
                                    <i class="fas fa-chevron-right text-muted"></i>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Get theme colors from CSS variables
    function getThemeColors() {
        const style = getComputedStyle(document.documentElement);
        const isDarkTheme = document.documentElement.getAttribute('data-theme') === 'dark';

        return {
            isDarkTheme: isDarkTheme,
            textPrimary: style.getPropertyValue('--text-primary'),
            textSecondary: style.getPropertyValue('--text-secondary'),
            borderColor: style.getPropertyValue('--border-color'),
            cardBg: style.getPropertyValue('--card-bg'),
            gridColor: isDarkTheme ? '#374151' : '#e5e7eb',
            tooltipBg: isDarkTheme ? '#1f2937' : '#ffffff',
            tooltipText: isDarkTheme ? '#f3f4f6' : '#374151'
        };
    }

    const themeColors = getThemeColors();

    // Monthly data from PHP
    const monthLabels = @json($monthLabels);
    const revenueData = @json($revenueData);
    const usersData = @json($usersData);
    const productsData = @json($productsData);
    const ordersData = @json($ordersData);

    // Chart configuration for theme switching
    function getChartConfig(isDark) {
        return {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        color: isDark ? '#f3f4f6' : '#111827',
                        font: {
                            size: 11,
                            family: "'Inter', 'Segoe UI', sans-serif"
                        }
                    }
                },
                tooltip: {
                    backgroundColor: isDark ? '#1f2937' : '#ffffff',
                    titleColor: isDark ? '#f3f4f6' : '#111827',
                    bodyColor: isDark ? '#d1d5db' : '#374151',
                    borderColor: isDark ? '#374151' : '#e5e7eb',
                    borderWidth: 1,
                    cornerRadius: 6,
                    padding: 12
                }
            },
            scales: {
                x: {
                    grid: {
                        color: isDark ? '#374151' : '#e5e7eb',
                        drawBorder: false
                    },
                    ticks: {
                        color: isDark ? '#d1d5db' : '#374151',
                        font: { size: 10 }
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: isDark ? '#374151' : '#e5e7eb',
                        drawBorder: false
                    },
                    ticks: {
                        color: isDark ? '#d1d5db' : '#374151',
                        font: { size: 10 }
                    }
                }
            }
        };
    }

    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart');
    if (revenueCtx) {
        const config = getChartConfig(themeColors.isDarkTheme);
        config.scales.y.ticks.callback = function(value) {
            return '$' + value;
        };

        window.revenueChart = new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: monthLabels,
                datasets: [
                    {
                        label: 'Revenue ($)',
                        data: revenueData,
                        borderColor: '#6366f1',
                        backgroundColor: themeColors.isDarkTheme ? 'rgba(99, 102, 241, 0.2)' : 'rgba(99, 102, 241, 0.1)',
                        tension: 0.4,
                        fill: true,
                        borderWidth: 3,
                        pointBackgroundColor: '#6366f1',
                        pointBorderColor: themeColors.isDarkTheme ? '#1f2937' : '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4
                    },
                    {
                        label: 'Orders',
                        data: ordersData,
                        borderColor: '#10b981',
                        backgroundColor: 'transparent',
                        tension: 0.4,
                        fill: false,
                        borderWidth: 2,
                        borderDash: [5, 5]
                    }
                ]
            },
            options: config
        });
    }

    // Monthly Analytics Chart
    const monthlyCtx = document.getElementById('monthlyChart');
    if (monthlyCtx) {
        const config = getChartConfig(themeColors.isDarkTheme);
        config.scales.x.grid.display = false;
        config.scales.y.grid.color = themeColors.isDarkTheme ? '#37415140' : '#e5e7eb40';

        window.monthlyChart = new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: monthLabels,
                datasets: [
                    {
                        label: 'New Users',
                        data: usersData,
                        backgroundColor: '#6366f1',
                        borderRadius: 6,
                        borderWidth: 0
                    },
                    {
                        label: 'New Products',
                        data: productsData,
                        backgroundColor: '#10b981',
                        borderRadius: 6,
                        borderWidth: 0
                    }
                ]
            },
            options: config
        });
    }

    // Inventory Chart
    const inventoryCtx = document.getElementById('inventoryChart');
    if (inventoryCtx) {
        window.inventoryChart = new Chart(inventoryCtx, {
            type: 'doughnut',
            data: {
                labels: ['In Stock', 'Low Stock', 'Out of Stock'],
                datasets: [{
                    data: @json([$inStock, $lowStock, $outOfStock]),
                    backgroundColor: ['#22c55e', '#f59e0b', '#ef4444'],
                    borderColor: themeColors.cardBg,
                    borderWidth: 2,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                cutout: '60%'
            }
        });
    }

    // Theme change observer
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.attributeName === 'data-theme') {
                const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
                const newThemeColors = getThemeColors();

                // Update all charts
                if (window.revenueChart) {
                    const config = getChartConfig(isDark);
                    config.scales.y.ticks.callback = function(value) {
                        return '$' + value;
                    };
                    window.revenueChart.options = config;
                    window.revenueChart.data.datasets[0].backgroundColor = isDark ?
                        'rgba(99, 102, 241, 0.2)' : 'rgba(99, 102, 241, 0.1)';
                    window.revenueChart.data.datasets[0].pointBorderColor = isDark ? '#1f2937' : '#ffffff';
                    window.revenueChart.update();
                }

                if (window.monthlyChart) {
                    const config = getChartConfig(isDark);
                    config.scales.x.grid.display = false;
                    config.scales.y.grid.color = isDark ? '#37415140' : '#e5e7eb40';
                    window.monthlyChart.options = config;
                    window.monthlyChart.update();
                }

                if (window.inventoryChart) {
                    window.inventoryChart.data.datasets[0].borderColor = newThemeColors.cardBg;
                    window.inventoryChart.update();
                }
            }
        });
    });

    observer.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['data-theme']
    });

    // Add click effects
    document.querySelectorAll('.clickable-card, .clickable-activity').forEach(card => {
        card.addEventListener('click', function(e) {
            if (e.target.tagName === 'BUTTON' || e.target.closest('button') || e.target.closest('.dropdown')) {
                return;
            }

            this.style.transform = 'scale(0.98)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);

            setTimeout(() => {
                const url = this.getAttribute('onclick')?.match(/href=['"]([^'"]+)['"]/)?.[1];
                if (url) {
                    window.location.href = url;
                }
            }, 200);
        });
    });

    // Period selector
    document.querySelectorAll('[data-period]').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const period = this.getAttribute('data-period');
            const button = document.querySelector('.btn-outline-primary.dropdown-toggle');
            if (button) {
                button.innerHTML = `<i class="fas fa-calendar-alt me-1"></i>${period.charAt(0).toUpperCase() + period.slice(1)}`;
            }
        });
    });
});
</script>
@endsection
