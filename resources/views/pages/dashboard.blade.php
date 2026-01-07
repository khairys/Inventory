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
                <li><a href="{{ route('item-received') }}">Item Received</a></li>
                <li><a href="{{ route('raw-material.stock') }}">Raw Material Stock</a></li>
                <li><a href="{{ route('material-issued') }}">Material Issued</a></li>
                <li><a href="{{ route('material-stock') }}">Material Monitoring Stock</a></li>
                <li class="mt-auto"><a href="{{ route('logout') }}" class="logout-btn">Logout</a></li>
            </ul>
        </nav>

        <main class="main-content">
            
            <header class="top-header glass-panel">
                <div class="header-title">
                    <h3>Overview</h3>
                    <p>Welcome back, {{ $user['NamaUser'] ?? 'User' }} ({{ $user['DeptName'] ?? 'Department' }})</p>
                </div>
                <div class="user-profile">
                    <div class="avatar">{{ strtoupper(substr($user['NamaUser'] ?? 'US', 0, 2)) }}</div>
                </div>
            </header>

            <div class="content-grid">
                
                <section class="card glass-panel area-approval">
                    <div class="card-header">
                        <h4>Approval List Dokumen IN</h4>
                        <span class="badge warning">{{ count($pendingApprovals) }} Pending</span>
                    </div>
                    <div class="card-body scrollable">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Doc No</th>
                                    <th>Ref Number</th>
                                    <th>Dept From</th>
                                    <th>Dept To</th>
                                    <th>Operator</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingApprovals as $doc)
                                <tr>
                                    <td>{{ date('d/m/Y', strtotime($doc->TRX_Date)) }}</td>
                                    <td>{{ $doc->DocNo }}</td>
                                    <td>{{ $doc->DocReff }}</td>
                                    <td>{{ $doc->DeptFrom ?? 'N/A' }}</td>
                                    <td>{{ $doc->DeptTo ?? 'N/A' }}</td>
                                    <td>{{ $doc->Operator ?? 'N/A' }}</td>
                                    <td>
                                        @if($doc->LastDocStatus == 1)
                                            <span class="status-dot orange"></span> Draft
                                        @elseif($doc->LastDocStatus == 2)
                                            <span class="status-dot orange"></span> Dept Verified
                                        @else
                                            <span class="status-dot green"></span> Approved
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" style="text-align: center;">No pending approvals</td>
                                </tr>
                                @endforelse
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
                            @forelse($lowStockItems as $item)
                            <li>
                                <div class="item-info">
                                    <span class="item-name">{{ $item->ItemName ?? 'Unknown Item' }}</span>
                                    <span class="item-sku">{{ $item->ItemCode }}</span>
                                </div>
                                <div class="item-qty {{ $item->EndingStock < 5 ? 'red-text' : 'orange-text' }}">
                                    Qty: {{ number_format($item->EndingStock, 0) }}
                                </div>
                            </li>
                            @empty
                            <li style="text-align: center; padding: 20px;">
                                <span class="item-name">No low stock items</span>
                            </li>
                            @endforelse
                        </ul>
                    </div>
                </section>

                <section class="card glass-panel area-outgoing">
                    <div class="card-header">
                        <h4>Most Outgoing Item (This Month)</h4>
                    </div>
                    <div class="card-body">
                        <div class="bar-chart">
                            @php
                                $maxQty = $mostIssuedItems->isNotEmpty() ? $mostIssuedItems->first()->TotalQty : 1;
                            @endphp
                            @forelse($mostIssuedItems as $item)
                            <div class="bar-group">
                                <div class="bar-label">
                                    <span>{{ Str::limit($item->ItemName ?? $item->ItemCode, 20) }}</span>
                                    <span>{{ number_format($item->TotalQty, 0) }} pcs</span>
                                </div>
                                <div class="bar-track">
                                    <div class="bar-fill" style="width: {{ ($item->TotalQty / $maxQty) * 100 }}%;"></div>
                                </div>
                            </div>
                            @empty
                            <div style="text-align: center; padding: 20px;">
                                <span>No data for this month</span>
                            </div>
                            @endforelse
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
