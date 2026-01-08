<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - WMS Pro</title>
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
                <li><a href="{{ route('material-received') }}">Material Received</a></li>
                <li><a href="{{ route('material-issued') }}">Material Issued</a></li>
                <li><a href="{{ route('material-stock') }}">Material Monitoring Stock</a></li>
                <li class="mt-auto"><a href="{{ route('logout') }}" class="logout-btn" style="text-align: center;">Logout</a></li>
            </ul>
        </nav>

        <main class="main-content">
            
            <header class="top-header glass-panel">
                <div class="header-title">
                    <h3>Dashboard Overview</h3>
                    <p>{{ $user['NamaUser'] ?? 'User' }} • {{ $user['DeptName'] ?? 'Department' }} • {{ date('d M Y, H:i') }}</p>
                </div>
                <div class="user-profile">
                    <div class="avatar">{{ strtoupper(substr($user['NamaUser'] ?? 'US', 0, 2)) }}</div>
                </div>
            </header>

            <!-- Content Grid Layout -->
            <div class="dashboard-grid">
                
                <!-- Approval List Dokumen IN -->
                <section class="glass-panel dashboard-section">
                    <div class="section-header">
                        <h4>Approval List Dokumen IN</h4>
                        <div class="badge-count badge-blue">
                            <span class="count">{{ count($pendingApprovals) }}</span>
                            <span class="label">Pending</span>
                        </div>
                    </div>
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Doc No</th>
                                    <th>Reference</th>
                                    <th>Type</th>
                                    <th>From Dept</th>
                                    <th>To Dept</th>
                                    <th>Operator</th>
                                    <th class="text-right">Qty Items</th>
                                    <th class="text-right">Total Value</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-right">Days</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingApprovals as $doc)
                                @php
                                    $daysPending = now()->diffInDays($doc->TRX_Date);
                                    $statusClass = $doc->LastDocStatus == 1 ? 'warning' : 'info';
                                    $statusText = $doc->LastDocStatus == 1 ? 'Draft' : 'Verified';
                                    $urgencyClass = $daysPending > 7 ? 'text-danger' : ($daysPending > 3 ? 'text-warning' : '');
                                @endphp
                                <tr class="hover-row">
                                    <td>{{ date('d/m/y', strtotime($doc->TRX_Date)) }}</td>
                                    <td><span class="highlight-text">{{ $doc->DocNo }}</span></td>
                                    <td>{{ $doc->DocReff ?? '-' }}</td>
                                    <td>{{ $doc->DocType ?? 'FGIN' }}</td>
                                    <td>{{ $doc->DeptFrom ?? 'N/A' }}</td>
                                    <td>{{ $doc->DeptTo ?? 'N/A' }}</td>
                                    <td>{{ $doc->Operator ?? '-' }}</td>
                                    <td class="text-right">{{ isset($doc->QtyItems) ? number_format($doc->QtyItems) : '-' }}</td>
                                    <td class="text-right"><strong>{{ isset($doc->TotalValue) ? 'Rp ' . number_format($doc->TotalValue, 0) : '-' }}</strong></td>
                                    <td class="text-center">
                                        <span class="badge {{ $statusClass }}">{{ $statusText }}</span>
                                    </td>
                                    <td class="text-right {{ $urgencyClass }}"><strong>{{ $daysPending }}d</strong></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="11" class="text-center" style="padding: 40px;">
                                        <div style="font-size: 3rem; opacity: 0.2; margin-bottom: 8px;">✓</div>
                                        <div style="color: #999;">No pending approvals</div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Low Stock Item List -->
                <section class="glass-panel dashboard-section">
                    <div class="section-header">
                        <h4>Low Stock Item List</h4>
                        <div class="badge-count badge-red">
                            <span class="count">{{ count($lowStockItems) }}</span>
                            <span class="label">Critical</span>
                        </div>
                    </div>
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th class="text-right">Current</th>
                                    <th class="text-right">Min</th>
                                    <th class="text-right">Level</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lowStockItems as $item)
                                @php
                                    $percentage = $item->StockPercentage ?? 0;
                                    $levelClass = $percentage < 30 ? 'text-danger' : ($percentage < 60 ? 'text-warning' : 'text-info');
                                    $rowClass = $percentage < 30 ? 'row-danger' : ($percentage < 60 ? 'row-warning' : 'row-info');
                                @endphp
                                <tr class="hover-row {{ $rowClass }}">
                                    <td>
                                        <div class="item-name">{{ Str::limit($item->ItemName ?? 'Unknown', 35) }}</div>
                                        <div class="item-code">{{ $item->ItemCode }}</div>
                                    </td>
                                    <td class="text-right"><strong class="{{ $levelClass }}">{{ number_format($item->EndingStock ?? 0) }}</strong></td>
                                    <td class="text-right">{{ number_format($item->MinStock ?? 0) }}</td>
                                    <td class="text-right" style="color: #999;">{{ number_format($item->MaxStock ?? 0) }}</td>
                                    <td class="text-right"><strong class="{{ $levelClass }}">{{ round($percentage) }}%</strong></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center" style="padding: 40px;">
                                        <div style="font-size: 3rem; opacity: 0.2; margin-bottom: 8px;">✓</div>
                                        <div style="color: #999;">All stock levels are safe</div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Most Outgoing Item (Full Width) -->
                <section class="glass-panel dashboard-section dashboard-full">
                    <div class="section-header">
                        <h4>Most Outgoing Item ({{ date('F Y') }})</h4>
                        <div class="badge-count badge-green">
                            <span class="count">{{ count($mostIssuedItems) }}</span>
                            <span class="label">Items</span>
                        </div>
                    </div>
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">#</th>
                                    <th>Item</th>
                                    <th class="text-right">Total Qty</th>
                                    <th class="text-right">Transactions</th>
                                    <th style="width: 250px;">Percentage</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($mostIssuedItems as $index => $item)
                                @php
                                    $maxQty = $mostIssuedItems->first()->TotalQty ?? 1;
                                    $percentage = round(($item->TotalQty / $maxQty) * 100);
                                    $rankBadge = $index == 0 ? 'badge-gold' : ($index == 1 ? 'badge-silver' : ($index == 2 ? 'badge-bronze' : 'badge-rank'));
                                @endphp
                                <tr class="hover-row">
                                    <td class="text-center">
                                        <span class="rank-badge {{ $rankBadge }}">{{ $index + 1 }}</span>
                                    </td>
                                    <td>
                                        <div class="item-name">{{ Str::limit($item->ItemName ?? 'Unknown', 50) }}</div>
                                        <div class="item-code">{{ $item->ItemCode }}</div>
                                    </td>
                                    <td class="text-right"><strong style="color: #3b82f6;">{{ number_format($item->TotalQty ?? 0) }}</strong></td>
                                    <td class="text-right">{{ $item->TransactionCount ?? 0 }}×</td>
                                    <td>
                                        <div class="progress-container">
                                            <div class="progress-bar">
                                                <div class="progress-fill" style="width: {{ $percentage }}%"></div>
                                            </div>
                                            <span class="progress-text">{{ $percentage }}%</span>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center" style="padding: 40px;">
                                        <div style="font-size: 3rem; opacity: 0.2; margin-bottom: 8px;">📊</div>
                                        <div style="color: #999;">No outgoing data for this month</div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

            </div>

        </main>
    </div>

</body>
</html>
