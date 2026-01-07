<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Inventory System</title>
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>

    <div class="dashboard-container">
        
        <nav class="sidebar glass-panel">
            <div class="brand">
                <h2>WMS<span class="highlight">Pro</span></h2>
            </div>
            <ul class="nav-links">
                <li class="active"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li><a href="{{ route('raw-material.receive') }}">Item Received</a></li>
                <li><a href="{{ route('raw-material.stock') }}">Raw Material Stock</a></li>
                <li><a href="{{ route('material-issued') }}">Material Issued</a></li>
                <li class="mt-auto"><a href="{{ route('logout') }}" class="logout-btn">Logout</a></li>
            </ul>
        </nav>

        <main class="main-content">
            
            <header class="top-header glass-panel">
                <div class="header-title">
                    <h3>Overview</h3>
                    <p>Welcome back, {{ Auth::user()->name ?? 'Axel' }} (On-Site Manager)</p>
                </div>
                <div class="user-profile">
                    <div class="avatar">{{ substr(Auth::user()->name ?? 'AX', 0, 2) }}</div>
                </div>
            </header>

            <div class="content-grid">
                
                <section class="card glass-panel area-approval">
                    <div class="card-header">
                        <h4>Approval List Dokumen IN</h4>
                        <span class="badge warning">3 Pending</span>
                    </div>
                    <div class="card-body scrollable">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Doc ID</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#IN-001</td>
                                    <td>06 Jan</td>
                                    <td><span class="status-dot orange"></span> Pending</td>
                                    <td><button class="btn-sm">Check</button></td>
                                </tr>
                                <tr>
                                    <td>#IN-002</td>
                                    <td>05 Jan</td>
                                    <td><span class="status-dot orange"></span> Pending</td>
                                    <td><button class="btn-sm">Check</button></td>
                                </tr>
                                <tr>
                                    <td>#IN-003</td>
                                    <td>04 Jan</td>
                                    <td><span class="status-dot red"></span> Urgent</td>
                                    <td><button class="btn-sm">Check</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="card glass-panel area-stock">
                    <div class="card-header">
                        <h4>Low Stock Item List</h4>
                        <span class="badge danger">Alert</span>
                    </div>
                    <div class="card-body">
                        <ul class="stock-list">
                            <li>
                                <div class="item-info">
                                    <span class="item-name">Safety Helmet YL</span>
                                    <span class="item-sku">SKU-992</span>
                                </div>
                                <div class="item-qty red-text">Qty: 2</div>
                            </li>
                            <li>
                                <div class="item-info">
                                    <span class="item-name">Gloves Rubber M</span>
                                    <span class="item-sku">SKU-102</span>
                                </div>
                                <div class="item-qty orange-text">Qty: 5</div>
                            </li>
                            <li>
                                <div class="item-info">
                                    <span class="item-name">Hydraulic Oil 5L</span>
                                    <span class="item-sku">OIL-550</span>
                                </div>
                                <div class="item-qty orange-text">Qty: 4</div>
                            </li>
                        </ul>
                    </div>
                </section>

                <section class="card glass-panel area-outgoing">
                    <div class="card-header">
                        <h4>Most Outgoing Item (This Month)</h4>
                    </div>
                    <div class="card-body">
                        <div class="bar-chart">
                            <div class="bar-group">
                                <div class="bar-label">
                                    <span>Cement 50kg</span>
                                    <span>850 pcs</span>
                                </div>
                                <div class="bar-track">
                                    <div class="bar-fill" style="width: 85%;"></div>
                                </div>
                            </div>
                            
                            <div class="bar-group">
                                <div class="bar-label">
                                    <span>Steel Rod 10mm</span>
                                    <span>650 pcs</span>
                                </div>
                                <div class="bar-track">
                                    <div class="bar-fill" style="width: 65%;"></div>
                                </div>
                            </div>
                            
                            <div class="bar-group">
                                <div class="bar-label">
                                    <span>Bricks Red</span>
                                    <span>450 pcs</span>
                                </div>
                                <div class="bar-track">
                                    <div class="bar-fill" style="width: 45%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

            </div>

            </div>

            <footer class="footer glass-panel">
                <p>&copy; {{ date('Y') }} Inventory System. On-Site V.1.0</p>
            </footer>

        </main>
    </div>

</body>
</html>
