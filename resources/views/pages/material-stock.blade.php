<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Material Monitoring Stock - WMS Pro</title>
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
                <li><a href="{{ route('material-received') }}">Material Received</a></li>
                <li><a href="{{ route('material-issued') }}">Material Issued</a></li>
                <li class="active"><a href="{{ route('material-stock') }}">Material Monitoring Stock</a></li>
                <li class="mt-auto"><a href="{{ route('logout') }}" class="logout-btn">Logout</a></li>
            </ul>
        </nav>

        <main class="main-content">
            
            <header class="top-header glass-panel">
                <div class="header-title">
                    <h3>Material Monitoring Stock</h3>
                    <p>Position Stock - Monitoring Stok Bahan Baku</p>
                </div>
                <div class="user-profile">
                    <div class="avatar">{{ substr($user->UserLogon ?? 'AX', 0, 2) }}</div>
                </div>
            </header>

            <section id="view-list" class="glass-panel full-height-card">
                <div class="toolbar-container" style="display: flex; gap: 15px; align-items: center; padding: 15px; flex-wrap: wrap;">
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <label style="font-weight: 600; white-space: nowrap;">Position Stock --&gt; From Date</label>
                        <input type="date" id="dateFrom" value="{{ $dateFrom ?? date('Y-m-01') }}" class="input-white" style="padding: 5px 10px;">
                        <label style="font-weight: 600;">to</label>
                        <input type="date" id="dateTo" value="{{ $dateTo ?? date('Y-m-d') }}" class="input-white" style="padding: 5px 10px;">
                    </div>
                    
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <label style="font-weight: 600;">Department</label>
                        <select id="department" class="input-white" style="padding: 5px 10px; min-width: 150px;">
                            <option value="IT">IT</option>
                            <option value="ALL">ALL</option>
                            <option value="WAREHOUSE">WAREHOUSE</option>
                        </select>
                    </div>
                    
                    <button class="btn-tool" onclick="applyFilter()" style="padding: 8px 20px;">
                        <span class="icon">🔍</span> Apply
                    </button>
                    
                    <div style="display: flex; gap: 10px; align-items: center; margin-left: auto;">
                        <label><input type="checkbox" id="priceCheckbox"> Price</label>
                        <button class="btn-tool excel-tool" onclick="exportExcel()"><span class="icon">📊</span> Excel</button>
                        <button class="btn-tool" onclick="window.close()"><span class="icon">✕</span> Close</button>
                    </div>
                </div>
                
                <div class="filter-group" style="padding: 10px 15px;">
                    <div class="search-box">
                        <input type="text" id="searchInput" placeholder="Enter text to search...">
                        <button class="btn-sm" onclick="doSearch()">Find</button>
                        <button class="btn-sm" onclick="clearSearch()">Clear</button>
                    </div>
                </div>

                @if(isset($error))
                    <div style="padding: 20px; color: #ff6b6b; background: rgba(255,107,107,0.1); border-radius: 8px; margin: 20px;">
                        <strong>Error:</strong> {{ $error }}
                    </div>
                @endif

                <div class="table-responsive" style="max-height: calc(100vh - 350px); overflow-y: auto;">
                    <table class="data-table hover-table" style="font-size: 12px;">
                        <thead style="position: sticky; top: 0; background: #1a1f3a; z-index: 10;">
                            <tr>
                                <th style="width: 40px;">List</th>
                                <th style="min-width: 120px;">Item Code</th>
                                <th style="min-width: 250px;">Item Name</th>
                                <th style="width: 60px;">Unit</th>
                                <th style="min-width: 100px;">Category</th>
                                <th style="width: 100px; text-align: right;">Item Price</th>
                                <th style="width: 100px; text-align: right;">Last PO</th>
                                <th style="width: 100px; text-align: right;">End Until: {{ date('d-M-y', strtotime($dateTo ?? date('Y-m-d'))) }}</th>
                                <th style="width: 100px; text-align: right;">End For: {{ date('d-M-y', strtotime($dateTo ?? date('Y-m-d'))) }}</th>
                                <th style="width: 120px; text-align: right;">Subtotal</th>
                                <th style="width: 120px; text-align: right;">PPN</th>
                                <th style="width: 120px; text-align: right;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $totalSubtotal = 0;
                                $totalPPN = 0;
                                $grandTotal = 0;
                            @endphp
                            
                            @forelse($stocks ?? [] as $stock)
                            @php
                                $totalSubtotal += $stock->Subtotal ?? 0;
                                $totalPPN += $stock->PPN ?? 0;
                                $grandTotal += $stock->Total ?? 0;
                                $hasStock = ($stock->OnhandStock ?? 0) > 0 || ($stock->OnPacking ?? 0) > 0;
                            @endphp
                            <tr style="background: {{ $hasStock ? '#e8f5e9' : 'transparent' }};">
                                <td style="text-align: center;">
                                    <input type="checkbox" class="stock-checkbox" {{ $hasStock ? 'checked' : '' }}>
                                </td>
                                <td>{{ $stock->ItemCode }}</td>
                                <td>{{ $stock->ItemName }}</td>
                                <td style="text-align: center;">{{ $stock->UnitStock }}</td>
                                <td>{{ $stock->Category ?? '-' }}</td>
                                <td style="text-align: right;">{{ number_format($stock->ItemPrice ?? 0, 2) }}</td>
                                <td style="text-align: right;">{{ number_format($stock->LastPO ?? 0, 2) }}</td>
                                <td style="text-align: right;">{{ number_format($stock->EndUntil ?? 0, 2) }}</td>
                                <td style="text-align: right;">{{ number_format($stock->EndFor ?? 0, 2) }}</td>
                                <td style="text-align: right;">{{ number_format($stock->Subtotal ?? 0, 2) }}</td>
                                <td style="text-align: right;">{{ number_format($stock->PPN ?? 0, 2) }}</td>
                                <td style="text-align: right; font-weight: 600;">{{ number_format($stock->Total ?? 0, 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="12" style="text-align: center; padding: 30px; color: #888;">
                                    No stock data available
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot style="background: #2a2f4a; font-weight: bold; position: sticky; bottom: 0;">
                            <tr>
                                <td colspan="9" style="text-align: right; padding: 10px;">Grand Total:</td>
                                <td style="text-align: right;">{{ number_format($totalSubtotal, 2) }}</td>
                                <td style="text-align: right;">{{ number_format($totalPPN, 2) }}</td>
                                <td style="text-align: right;">{{ number_format($grandTotal, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="panel-footer">
                    <span>Showing {{ count($stocks ?? []) }} entries</span>
                </div>
            </section>

            <footer class="footer glass-panel">
                <p>&copy; {{ date('Y') }} Inventory System. On-Site V.1.0</p>
            </footer>

        </main>
    </div>

    <script>
        function doSearch() {
            const keyword = document.getElementById('searchInput').value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            
            let visibleCount = 0;
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const isVisible = text.includes(keyword);
                row.style.display = isVisible ? '' : 'none';
                if (isVisible) visibleCount++;
            });
            
            document.querySelector('.panel-footer span').textContent = `Showing ${visibleCount} entries`;
        }

        function clearSearch() {
            document.getElementById('searchInput').value = '';
            doSearch();
        }

        function applyFilter() {
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            const department = document.getElementById('department').value;
            
            if (!dateFrom || !dateTo) {
                alert('Please select both From and To dates');
                return;
            }
            
            window.location.href = `{{ route('material-stock') }}?date_from=${dateFrom}&date_to=${dateTo}&department=${department}`;
        }

        function exportExcel() {
            alert('Export to Excel feature coming soon');
        }
        
        // Toggle price column visibility
        document.getElementById('priceCheckbox')?.addEventListener('change', function() {
            const priceColumns = document.querySelectorAll('table th:nth-child(6), table td:nth-child(6)');
            priceColumns.forEach(col => {
                col.style.display = this.checked ? '' : 'none';
            });
        });
    </script>

</body>
</html>
