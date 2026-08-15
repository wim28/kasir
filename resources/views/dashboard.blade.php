<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - KasirKu</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

<div class="dashboard-container">

    <!-- ================= SIDEBAR ================= -->
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <i class="fa-solid fa-store"></i>
            </div>

            <h2>KasirKu</h2>
            <span>Professional POS</span>
        </div>

        <div class="sidebar-menu">

            <a href="#" class="new-sale">
                <i class="fa-solid fa-plus"></i>
                <span>New Sale</span>
            </a>

            <div class="menu-title">MENU</div>

            <a href="#" class="menu-item active">
                <i class="fa-solid fa-table-columns"></i>
                <span>Dashboard</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fa-solid fa-cash-register"></i>
                <span>POS</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fa-solid fa-box"></i>
                <span>Products</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fa-solid fa-tags"></i>
                <span>Categories</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fa-solid fa-truck"></i>
                <span>Suppliers</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fa-solid fa-boxes-stacked"></i>
                <span>Stock</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fa-solid fa-receipt"></i>
                <span>Transactions</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fa-solid fa-chart-column"></i>
                <span>Reports</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fa-solid fa-users"></i>
                <span>Users</span>
            </a>

            <a href="#" class="menu-item">
                <i class="fa-solid fa-gear"></i>
                <span>Settings</span>
            </a>

        </div>

        <div class="sidebar-bottom">

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="logout-btn">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                </button>
            </form>

        </div>

    </aside>


    <!-- ================= MAIN CONTENT ================= -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="topbar-left">
                <h3>KasirKu</h3>

                <a href="#" class="top-link active">
                    Dashboard
                </a>

                <a href="#" class="top-link">
                    POS
                </a>
            </div>

            <div class="topbar-center">

                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input type="text"
                           placeholder="Search...">
                </div>

            </div>

            <div class="topbar-right">

                <button class="quick-btn">
                    Quick
                    <span>Transaction</span>
                </button>

                <button class="icon-btn">
                    <i class="fa-regular fa-bell"></i>
                </button>

                <button class="icon-btn">
                    <i class="fa-regular fa-circle-question"></i>
                </button>

            </div>

        </header>


        <!-- DASHBOARD CONTENT -->
        <section class="content">

            <div class="welcome-section">

                <div>
                    <h1>Overview</h1>
                    <p>Ringkasan performa toko hari ini.</p>
                </div>

                <div class="update-time">
                    Update Terakhir: Hari ini, 14:30
                </div>

            </div>


            <!-- ================= STATISTICS ================= -->

            <div class="stats-grid">

                <!-- Card 1 -->
                <div class="stat-card">

                    <div class="stat-header">
                        <div class="stat-icon">
                            <i class="fa-solid fa-wallet"></i>
                        </div>

                        <span class="growth positive">
                            +12.5%
                        </span>
                    </div>

                    <div class="stat-title">
                        Total Penjualan Hari Ini
                    </div>

                    <div class="stat-value">
                        Rp 5.250.000
                    </div>

                </div>


                <!-- Card 2 -->
                <div class="stat-card">

                    <div class="stat-header">
                        <div class="stat-icon">
                            <i class="fa-solid fa-receipt"></i>
                        </div>

                        <span class="growth positive">
                            +8.2%
                        </span>
                    </div>

                    <div class="stat-title">
                        Total Transaksi
                    </div>

                    <div class="stat-value">
                        125
                    </div>

                </div>


                <!-- Card 3 -->
                <div class="stat-card">

                    <div class="stat-header">

                        <div class="stat-icon">
                            <i class="fa-solid fa-box"></i>
                        </div>

                    </div>

                    <<div class="stat-title">
                        Total Produk
                    </div>

                    <div class="stat-value">
                        {{ $totalProducts }}
                    </div>

                </div>


                <!-- Card 4 -->
                <div class="stat-card warning-card">

                    <div class="stat-header">

                        <div class="stat-icon">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>

                        <a href="#" class="view-link">
                            Lihat →
                        </a>

                    </div>

                    <div class="stat-title">
                        Stok Menipis
                    </div>

                    <div class="stat-value">
                        {{ $lowStockProducts }} <span>items</span>
                    </div>

                </div>

            </div>


            <!-- ================= SALES CHART ================= -->

            <div class="chart-card">

                <div class="card-heading">

                    <div>
                        <h3>Grafik Penjualan</h3>
                    </div>

                    <button class="period-btn">
                        Minggu Ini
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>

                </div>

                <div class="chart-container">

                    <svg viewBox="0 0 900 260"
                         preserveAspectRatio="none"
                         class="sales-chart">

                        <defs>

                            <linearGradient id="chartGradient"
                                            x1="0"
                                            y1="0"
                                            x2="0"
                                            y2="1">

                                <stop offset="0%"
                                      stop-color="#3046a8"
                                      stop-opacity="0.20"/>

                                <stop offset="100%"
                                      stop-color="#3046a8"
                                      stop-opacity="0"/>

                            </linearGradient>

                        </defs>

                        <path
                            d="M0 190
                               C80 150, 130 220, 220 180
                               C300 145, 340 100, 400 110
                               C470 120, 500 210, 570 190
                               C650 170, 660 80, 720 30
                               C780 -10, 820 60, 900 10
                               L900 260
                               L0 260 Z"
                            fill="url(#chartGradient)"
                        />

                        <path
                            d="M0 190
                               C80 150, 130 220, 220 180
                               C300 145, 340 100, 400 110
                               C470 120, 500 210, 570 190
                               C650 170, 660 80, 720 30
                               C780 -10, 820 60, 900 10"
                            fill="none"
                            stroke="#3046a8"
                            stroke-width="4"
                        />

                    </svg>

                    <div class="chart-days">

                        <span>Sen</span>
                        <span>Sel</span>
                        <span>Rab</span>
                        <span>Kam</span>
                        <span>Jum</span>
                        <span>Sab</span>
                        <span>Min</span>

                    </div>

                </div>

            </div>


<div class="bottom-grid">

    <!-- PRODUK TERLARIS -->

    <div class="table-card">

        <div class="table-heading">

            <h3>Produk Terlaris</h3>

            <a href="#">
                Lihat Semua
            </a>

        </div>

        <table>

            <thead>
                <tr>
                    <th style="width: 8%;">No</th>
                    <th style="width: 45%;">Produk</th>
                    <th style="width: 18%;">Terjual</th>
                    <th style="width: 29%;">Total</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td>1</td>

                    <td>
                        <div class="product-info">

                            <div class="product-image">
                                <i class="fa-solid fa-bottle-water"></i>
                            </div>

                            <div>
                                <strong>Indomie Goreng</strong>
                                <small>Mie Instan</small>
                            </div>

                        </div>
                    </td>

                    <td>245</td>
                    <td>Rp 735.000</td>
                </tr>


                <tr>
                    <td>2</td>

                    <td>
                        <div class="product-info">

                            <div class="product-image">
                                <i class="fa-solid fa-bottle-water"></i>
                            </div>

                            <div>
                                <strong>Aqua 600ml</strong>
                                <small>Minuman</small>
                            </div>

                        </div>
                    </td>

                    <td>182</td>
                    <td>Rp 546.000</td>
                </tr>


                <tr>
                    <td>3</td>

                    <td>
                        <div class="product-info">

                            <div class="product-image">
                                <i class="fa-solid fa-box"></i>
                            </div>

                            <div>
                                <strong>Roti Coklat</strong>
                                <small>Makanan</small>
                            </div>

                        </div>
                    </td>

                    <td>156</td>
                    <td>Rp 468.000</td>
                </tr>

            </tbody>

        </table>

    </div>


    <!-- TRANSAKSI TERBARU -->

    <div class="table-card">

        <div class="table-heading">

            <h3>Transaksi Terbaru</h3>

            <a href="#">
                ↻ Reload
            </a>

        </div>

        <table>

            <thead>

                <tr>
                    <th>ID Transaksi</th>
                    <th>Waktu</th>
                    <th>Kasir</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>

            </thead>

            <tbody>

                <tr>
                    <td>#TRX-00125</td>
                    <td>14:28</td>
                    <td>Budi</td>
                    <td>Rp 125.000</td>

                    <td>
                        <span class="status success">
                            Success
                        </span>
                    </td>
                </tr>


                <tr>
                    <td>#TRX-00124</td>
                    <td>14:15</td>
                    <td>Siti</td>
                    <td>Rp 45.500</td>

                    <td>
                        <span class="status success">
                            Success
                        </span>
                    </td>
                </tr>


                <tr>
                    <td>#TRX-00123</td>
                    <td>13:52</td>
                    <td>Budi</td>
                    <td>Rp 210.000</td>

                    <td>
                        <span class="status success">
                            Success
                        </span>
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>