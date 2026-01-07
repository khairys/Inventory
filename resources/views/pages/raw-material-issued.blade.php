<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raw Material Issued - WMS Pro</title>
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/material-issued.css') }}">
</head>
<body>

    <div class="dashboard-container">
        
        <nav class="sidebar glass-panel">
            <div class="brand">
                <h2>WMS<span class="highlight">Pro</span></h2>
            </div>
            <ul class="nav-links">
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li><a href="{{ route('raw-material.receive') }}">Item Received</a></li>
                <li class="active"><a href="{{ route('raw-material.stock') }}">Raw Material Stock</a></li>
                <li><a href="{{ route('material-issued') }}">Material Issued</a></li>
                <li class="mt-auto"><a href="{{ route('logout') }}" class="logout-btn">Logout</a></li>
            </ul>
        </nav>

        <main class="main-content">
            
            <header class="top-header glass-panel">
                <div class="header-title">
                    <h3>Raw Material Issued (RMOUT)</h3>
                    <p>Pengeluaran Bahan Baku</p>
                </div>
                <div class="user-profile">
                    <div class="avatar">{{ substr($user->UserLogon ?? 'AX', 0, 2) }}</div>
                </div>
            </header>

            <section id="view-list" class="glass-panel full-height-card">
                <div class="toolbar-container">
                    <div class="action-buttons">
                        <button class="btn-tool" onclick="location.reload()"><span class="icon">↻</span> Refresh</button>
                        <button class="btn-tool primary-tool" onclick="openNew()"><span class="icon">+</span> New</button>
                        <button class="btn-tool" disabled><span class="icon">✎</span> Edit</button>
                        <button class="btn-tool" disabled><span class="icon">💾</span> Save</button>
                        <button class="btn-tool" disabled><span class="icon">✕</span> Cancel</button>
                        <button class="btn-tool excel-tool" onclick="exportExcel()"><span class="icon">📊</span> To Excel</button>
                    </div>

                    <div class="filter-group">
                        <div class="search-box">
                            <input type="text" id="searchInput" placeholder="Search Doc No...">
                            <button class="btn-sm" onclick="doSearch()">Find</button>
                        </div>
                    </div>
                </div>

                @if(isset($error))
                    <div style="padding: 20px; color: #ff6b6b; background: rgba(255,107,107,0.1); border-radius: 8px; margin: 20px;">
                        <strong>Error:</strong> {{ $error }}
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="data-table hover-table">
                        <thead>
                            <tr>
                                <th style="width: 40px;">*</th>
                                <th>Date</th>
                                <th>Series</th>
                                <th>Doc No</th>
                                <th>Reff No</th>
                                <th>Dept From</th>
                                <th>Dept To</th>
                                <th>Ship To</th>
                                <th>Vehicle</th>
                                <th>Driver</th>
                                <th>Operator</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($documents as $doc)
                            <tr onclick="openDetail('{{ $doc->DocNo }}')" style="cursor: pointer;">
                                <td><input type="checkbox" onclick="event.stopPropagation()"></td>
                                <td>{{ date('d/m/Y', strtotime($doc->TRX_Date)) }}</td>
                                <td>{{ $doc->DocSeriesName }}</td>
                                <td><span class="highlight-text">{{ $doc->DocNo }}</span></td>
                                <td>{{ $doc->ReffNo ?? '-' }}</td>
                                <td>{{ $doc->DeptFrom ?? '-' }}</td>
                                <td>{{ $doc->DeptTo ?? '-' }}</td>
                                <td>{{ $doc->ShipTo ?? '-' }}</td>
                                <td>{{ $doc->VehicleNo ?? '-' }}</td>
                                <td>{{ $doc->DriverName ?? '-' }}</td>
                                <td>{{ $doc->Operator ?? '-' }}</td>
                                <td>
                                    @if($doc->DataStatus == 'Open Data')
                                        <span class="badge success">{{ $doc->DataStatus }}</span>
                                    @elseif($doc->DataStatus == 'Draft')
                                        <span class="badge warning">{{ $doc->DataStatus }}</span>
                                    @else
                                        <span class="badge">{{ $doc->DataStatus }}</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="12" style="text-align: center; padding: 30px; color: #888;">
                                    No data available
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="panel-footer">
                    <span>Showing {{ count($documents) }} entries</span>
                </div>
            </section>

            <footer class="footer glass-panel">
                <p>&copy; {{ date('Y') }} Inventory System. On-Site V.1.0</p>
            </footer>

        </main>
    </div>

    <script>
        function openDetail(docNo) {
            alert('Detail view for: ' + docNo + '\n(Feature under development)');
        }

        function openNew() {
            alert('New document form\n(Feature under development)');
        }

        function doSearch() {
            const keyword = document.getElementById('searchInput').value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        }

        function exportExcel() {
            fetch('{{ route("raw-material.export") }}?type=issued')
                .then(response => response.json())
                .then(data => alert(data.message))
                .catch(error => alert('Export failed'));
        }
    </script>

</body>
</html>
