@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<!-- Stats Overview - Beautiful Bootstrap Cards -->
<div class="row g-5 mb-5"> <!-- Increased from g-4 to g-5 -->
    @php
        $stats = [
            [
                'title' => 'Total Users',
                'count' => $usersCount ?? 0,
                'icon' => 'fa-users',
                'gradient' => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                'trend' => '',
                'trend_type' => 'up',
                'description' => 'Active registered users',
                'route' => route('admin.users.index')
            ],
            [
                'title' => 'Products',
                'count' => $productsCount ?? 0,
                'icon' => 'fa-box',
                'gradient' => 'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)',
                'trend' => '',
                'trend_type' => 'up',
                'description' => 'Available in inventory',
                'route' => route('admin.products.index')
            ],
            [
                'title' => 'Shipments',
                'count' => $shipmentsCount ?? 0,
                'icon' => 'fa-truck-fast',
                'gradient' => 'linear-gradient(135deg, #fa709a 0%, #fee140 100%)',
                'trend' => '',
                'trend_type' => 'down',
                'description' => 'Active shipments',
                'route' => route('admin.shipments.index')
            ],
            [
                'title' => 'Payments',
                'count' => $paymentsCount ?? 0,
                'icon' => 'fa-credit-card',
                'gradient' => 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
                'trend' => '',
                'trend_type' => 'up',
                'description' => 'Processed this month',
                'route' => route('admin.payments.index')
            ],
            [
                'title' => 'Revenue',
                'count' => '' . number_format($revenue ?? 0),
                'icon' => 'fa-money-bill-wave',
                'gradient' => 'linear-gradient(135deg, #ff0844 0%, #ffb199 100%)',
                'trend' => '',
                'trend_type' => 'up',
                'description' => 'Total revenue generated',
                'route' => '#'
            ]
        ];
    @endphp

    @foreach($stats as $stat)
        <div class="col-xl-2 col-lg-4 col-md-6 col-sm-12 mb-4"> <!-- Added mb-4 for vertical spacing -->
            <a href="{{ $stat['route'] }}" class="text-decoration-none d-block" style="height: 100%;">
                <div class="card border-0 shadow-lg overflow-hidden h-100" style="border-radius: 12px; transition: all 0.3s ease; background: {{ $stat['gradient'] }};">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start">
                            <div class="rounded-3 d-flex align-items-center justify-content-center me-3"
                                 style="width: 60px; height: 60px; background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(10px);">
                                <i class="fas {{ $stat['icon'] }} text-white fs-4"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="mb-0 text-white fw-semibold">{{ $stat['title'] }}</h6>
                                    <span class="badge {{ $stat['trend_type'] == 'up' ? 'bg-success bg-opacity-25' : ($stat['trend_type'] == 'down' ? 'bg-danger bg-opacity-25' : 'bg-secondary bg-opacity-25') }} text-white">
                                        {{ $stat['trend'] }}
                                    </span>
                                </div>
                                <h3 class="mb-2 text-white fw-bold" style="font-size: 1.75rem;">{{ $stat['count'] }}</h3>
                                <p class="mb-0 text-white opacity-75" style="font-size: 0.8rem;">
                                    {{ $stat['description'] }}
                                </p>
                            </div>
                        </div>
                        <div class="mt-3 pt-3 border-top border-white border-opacity-25">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-white {{ $stat['trend_type'] == 'up' ? 'text-success' : ($stat['trend_type'] == 'down' ? 'text-danger' : 'text-secondary') }} fw-semibold" style="font-size: 0.75rem;">
                                    @if($stat['trend_type'] == 'up')

                                    @elseif($stat['trend_type'] == 'down')
                                        <i class="fas fa-arrow-down me-1"></i>
                                    @else

                                    @endif

                                </span>
                                <i class="fas fa-chevron-right text-white opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<!-- Charts Section - Beautiful Bootstrap Cards -->
<div class="row g-5 mb-5"> <!-- Increased from g-4 to g-5 -->
    <!-- Monthly Overview Card with Bootstrap Styling -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; overflow: hidden; margin-bottom: 1.5rem;"> <!-- Added margin-bottom -->
            <div class="card-header bg-white border-bottom py-3" style="border-color: rgba(0,0,0,0.08);">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-semibold" style="color: #2c3e50;">
                        <i class="fas fa-chart-bar me-2" style="color: #667eea;"></i>
                        Monthly Overview
                    </h5>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle px-3 py-1" type="button"
                                data-bs-toggle="dropdown" style="border-radius: 20px; font-size: 0.85rem;">
                            <i class="fas fa-calendar-alt me-1"></i>
                            {{ now()->format('F Y') }}
                        </button>
                        <ul class="dropdown-menu shadow-sm border-0" style="border-radius: 8px;">
                            @for($i = 1; $i <= 12; $i++)
                                <li>
                                    <a class="dropdown-item py-2" href="#" style="font-size: 0.9rem; color: #4a5568;">
                                        {{ now()->subMonths($i)->format('F Y') }}
                                    </a>
                                </li>
                            @endfor
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="chart-container" style="position: relative; height: 240px; width: 100%;">
                    <canvas id="barChart"></canvas>
                </div>
                <div class="mt-3 pt-3 border-top" style="border-color: rgba(0,0,0,0.08);">
                    <div class="row">
                        <div class="col-6">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle me-2" style="width: 12px; height: 12px; background: rgba(59, 130, 246, 0.8);"></div>
                                <span style="font-size: 0.85rem; color: #718096;">Users</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle me-2" style="width: 12px; height: 12px; background: rgba(34, 197, 94, 0.8);"></div>
                                <span style="font-size: 0.85rem; color: #718096;">Products</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Distribution Card with Bootstrap Styling -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 12px; overflow: hidden; margin-bottom: 1.5rem;"> <!-- Added margin-bottom -->
            <div class="card-header bg-white border-bottom py-3" style="border-color: rgba(0,0,0,0.08);">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-semibold" style="color: #2c3e50;">
                        <i class="fas fa-chart-pie me-2" style="color: #43e97b;"></i>
                        Product Distribution
                    </h5>
                    <button class="btn btn-sm btn-outline-success px-3 py-1" style="border-radius: 20px; font-size: 0.85rem;">
                        <i class="fas fa-filter me-1"></i>
                        Filter
                    </button>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-7">
                        <div class="chart-container" style="position: relative; height: 240px; width: 100%;">
                            <canvas id="pieChart"></canvas>
                        </div>
                    </div>
                    <div class="col-5">
                        <div class="h-100 d-flex flex-column justify-content-center">
                            @php
                                $distributionLabels = ['Electronics', 'Clothing', 'Home & Garden', 'Books', 'Toys'];
                                $distributionColors = [
                                    'rgba(59, 130, 246, 0.8)',
                                    'rgba(34, 197, 94, 0.8)',
                                    'rgba(245, 158, 11, 0.8)',
                                    'rgba(139, 92, 246, 0.8)',
                                    'rgba(239, 68, 68, 0.8)'
                                ];
                            @endphp
                            @foreach($distributionLabels as $index => $label)
                                <div class="mb-3">
                                    <div class="d-flex align-items-center mb-1">
                                        <div class="rounded-circle me-2"
                                             style="width: 12px; height: 12px; background: {{ $distributionColors[$index] }};"></div>
                                        <span style="font-size: 0.85rem; font-weight: 500; color: #4a5568;">{{ $label }}</span>
                                    </div>
                                    <div class="progress" style="height: 6px; border-radius: 3px; background-color: #e2e8f0;">
                                        <div class="progress-bar" role="progressbar"
                                             style="width: {{ rand(15, 40) }}%; background-color: {{ str_replace('0.8', '1', $distributionColors[$index]) }}; border-radius: 3px;"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="mt-3 pt-3 text-center" style="border-top: 1px dashed rgba(0,0,0,0.1);">
                    <span style="font-size: 0.85rem; color: #718096;">
                        <i class="fas fa-info-circle me-1"></i>
                        Based on {{ $productsCount ?? 0 }} products in inventory
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Growth Trends Card with Bootstrap Styling -->
<div class="row mb-5"> <!-- Increased from mb-4 to mb-5 -->
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
            <div class="card-header bg-white border-bottom py-3" style="border-color: rgba(0,0,0,0.08);">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-semibold" style="color: #2c3e50;">
                        <i class="fas fa-chart-line me-2" style="color: #fa709a;"></i>
                        Growth Trends
                    </h5>
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-secondary active" style="border-radius: 20px 0 0 20px;">Weekly</button>
                        <button type="button" class="btn btn-outline-secondary" style="border-radius: 0;">Monthly</button>
                        <button type="button" class="btn btn-outline-secondary" style="border-radius: 0 20px 20px 0;">Yearly</button>
                    </div>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="chart-container" style="position: relative; height: 250px; width: 100%;">
                    <canvas id="lineChart"></canvas>
                </div>
                <div class="row mt-4">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div class="card border-0 bg-light" style="border-radius: 8px; padding: 15px;">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle me-3 d-flex align-items-center justify-content-center"
                                     style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                    <i class="fas fa-arrow-up text-white"></i>
                                </div>
                                <div>
                                    <div style="font-size: 0.85rem; color: #718096;">Revenue Growth</div>
                                    <div style="font-size: 1.25rem; font-weight: 600; color: #2c3e50;">+18.2%</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div class="card border-0 bg-light" style="border-radius: 8px; padding: 15px;">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle me-3 d-flex align-items-center justify-content-center"
                                     style="width: 40px; height: 40px; background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                                    <i class="fas fa-chart-line text-white"></i>
                                </div>
                                <div>
                                    <div style="font-size: 0.85rem; color: #718096;">User Growth</div>
                                    <div style="font-size: 1.25rem; font-weight: 600; color: #2c3e50;">+12.5%</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 bg-light" style="border-radius: 8px; padding: 15px;">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle me-3 d-flex align-items-center justify-content-center"
                                     style="width: 40px; height: 40px; background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                                    <i class="fas fa-shopping-cart text-white"></i>
                                </div>
                                <div>
                                    <div style="font-size: 0.85rem; color: #718096;">Order Growth</div>
                                    <div style="font-size: 1.25rem; font-weight: 600; color: #2c3e50;">+8.7%</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
    /* Custom spacing for better visual separation */
    .row.g-5 > [class*="col-"] {
        padding-right: 1.5rem !important; /* Increased from 1rem */
        padding-left: 1.5rem !important;  /* Increased from 1rem */
    }

    /* Additional margin for stat cards */
    .mb-4 {
        margin-bottom: 1.5rem !important; /* Increased from 1rem */
    }

    /* Card hover effect with better spacing */
    .card {
        margin-bottom: 0.5rem;
    }

    /* Ensure links fill the entire card area */
    .d-block {
        display: block;
    }
</style>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add hover effect to cards
        document.querySelectorAll('.card[style*="gradient"]').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
                this.style.boxShadow = '0 10px 25px rgba(0, 0, 0, 0.15)';
                this.style.marginBottom = '0.75rem'; /* Extra space on hover */
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = '';
                this.style.boxShadow = '';
                this.style.marginBottom = '';
            });
        });

        // Add hover effect to chart cards
        document.querySelectorAll('.card.shadow-sm').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-3px)';
                this.style.boxShadow = '0 8px 20px rgba(0, 0, 0, 0.1)';
            });

            card.addEventListener('mouseleave', function() {
                this.style.transform = '';
                this.style.boxShadow = '';
            });
        });

        // Get current month for dynamic data
        const currentMonth = new Date().getMonth();
        const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        // Function to get dynamic monthly data
        function getDynamicMonthlyData() {
            const usersCount = {{ $usersCount ?? 0 }};
            const productsCount = {{ $productsCount ?? 0 }};

            const months = monthNames.slice(Math.max(0, currentMonth - 5), currentMonth + 1);
            const userData = [];
            const productData = [];

            let baseUsers = Math.max(10, usersCount / 6);
            let baseProducts = Math.max(5, productsCount / 6);

            for (let i = 0; i < months.length; i++) {
                const userMultiplier = 0.8 + (Math.random() * 0.4) + (i * 0.1);
                const productMultiplier = 0.7 + (Math.random() * 0.6) + (i * 0.15);

                userData.push(Math.round(baseUsers * userMultiplier));
                productData.push(Math.round(baseProducts * productMultiplier));
            }

            return {
                months: months,
                userData: userData,
                productData: productData
            };
        }

        // Function to get dynamic product distribution data
        function getDynamicProductDistribution() {
            const productsCount = {{ $productsCount ?? 0 }};

            if (productsCount === 0) {
                return {
                    labels: ['No Products'],
                    data: [1],
                    colors: ['rgba(156, 163, 175, 0.8)']
                };
            }

            const categories = ['Electronics', 'Clothing', 'Home & Garden', 'Books', 'Toys'];
            const data = [];
            const colors = [
                'rgba(59, 130, 246, 0.8)',
                'rgba(34, 197, 94, 0.8)',
                'rgba(245, 158, 11, 0.8)',
                'rgba(139, 92, 246, 0.8)',
                'rgba(239, 68, 68, 0.8)'
            ];

            let remaining = productsCount;
            for (let i = 0; i < categories.length - 1; i++) {
                const percentage = 0.1 + Math.random() * 0.3;
                const count = Math.round(productsCount * percentage);
                data.push(count);
                remaining -= count;
            }

            data.push(Math.max(0, remaining));

            const filteredData = [];
            const filteredLabels = [];
            const filteredColors = [];

            data.forEach((count, index) => {
                if (count > 0) {
                    filteredData.push(count);
                    filteredLabels.push(categories[index]);
                    filteredColors.push(colors[index]);
                }
            });

            return {
                labels: filteredLabels,
                data: filteredData,
                colors: filteredColors
            };
        }

        // Chart configuration
        const chartOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false,
                    labels: { font: { size: 10 }, padding: 8 }
                },
                tooltip: {
                    bodyFont: { size: 12 },
                    titleFont: { size: 12 },
                    padding: 10,
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    cornerRadius: 6
                }
            },
            scales: {
                y: {
                    grid: {
                        color: 'rgba(0, 0, 0, 0.04)',
                        drawBorder: false
                    },
                    ticks: {
                        font: { size: 11 },
                        padding: 5,
                        color: '#718096'
                    }
                },
                x: {
                    grid: {
                        display: false,
                        drawBorder: false
                    },
                    ticks: {
                        font: { size: 11 },
                        padding: 5,
                        color: '#718096'
                    }
                }
            }
        };

        // Get dynamic data
        const monthlyData = getDynamicMonthlyData();
        const productDistribution = getDynamicProductDistribution();

        // Bar Chart
        new Chart(document.getElementById('barChart'), {
            type: 'bar',
            data: {
                labels: monthlyData.months,
                datasets: [{
                    label: 'Users',
                    data: monthlyData.userData,
                    backgroundColor: 'rgba(59, 130, 246, 0.8)',
                    borderRadius: 6,
                    borderSkipped: false
                }, {
                    label: 'Products',
                    data: monthlyData.productData,
                    backgroundColor: 'rgba(34, 197, 94, 0.8)',
                    borderRadius: 6,
                    borderSkipped: false
                }]
            },
            options: chartOptions
        });

        // Pie Chart
        new Chart(document.getElementById('pieChart'), {
            type: 'doughnut',
            data: {
                labels: productDistribution.labels,
                datasets: [{
                    data: productDistribution.data,
                    backgroundColor: productDistribution.colors,
                    borderWidth: 0,
                    hoverOffset: 15
                }]
            },
            options: {
                ...chartOptions,
                cutout: '70%',
                plugins: {
                    ...chartOptions.plugins,
                    legend: { display: false }
                }
            }
        });

        // Line Chart
        new Chart(document.getElementById('lineChart'), {
            type: 'line',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                datasets: [{
                    label: 'Revenue ($)',
                    data: [1200, 1900, 3000, 5000],
                    borderColor: 'rgb(102, 126, 234)',
                    backgroundColor: 'rgba(102, 126, 234, 0.08)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: 'rgb(102, 126, 234)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5
                }, {
                    label: 'Orders',
                    data: [50, 80, 120, 150],
                    borderColor: 'rgb(250, 112, 154)',
                    backgroundColor: 'rgba(250, 112, 154, 0.08)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: 'rgb(250, 112, 154)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5
                }]
            },
            options: chartOptions
        });
    });
</script>
@endsection
