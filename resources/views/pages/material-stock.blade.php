<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Material Monitoring Stock - WMS Pro</title>
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/material-issued.css') }}">
    <style>
        /* Loading Spinner Styles */
        .loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(167, 171, 200, 0.95);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            border-radius: 15px;
        }
        
        .loading-overlay.hidden {
            display: none;
        }
        
        .spinner {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(255, 255, 255, 0.1);
            border-top-color: #00d4ff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .loading-text {
            color: #000000;
            margin-top: 20px;
            font-size: 14px;
            animation: pulse 1.5s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        .error-message {
            padding: 20px;
            color: #ff6b6b;
            background: rgba(255,107,107,0.1);
            border-radius: 8px;
            margin: 20px;
            display: none;
        }
        
        .error-message.show {
            display: block;
        }
        
        /* Search Box Styles */
        .search-box {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .search-box input {
            padding: 8px 12px;
            border: 1px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.05);
            color: #fff;
            border-radius: 6px;
            min-width: 300px;
        }
        
        .search-box input:focus {
            outline: none;
            border-color: #00d4ff;
            background: rgba(255,255,255,0.1);
        }
        
        .btn-sm {
            padding: 8px 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-sm:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
    </style>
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

            <section id="view-list" class="glass-panel full-height-card" style="position: relative;">
                <!-- Loading Overlay -->
                <div class="loading-overlay" id="loadingOverlay">
                    <div class="spinner"></div>
                    <div class="loading-text">Loading stock data...</div>
                </div>

                <!-- Error Message -->
                <div class="error-message" id="errorMessage">
                    <strong>Error:</strong> <span id="errorText"></span>
                </div>

                <div class="toolbar-container" style="display: flex; gap: 15px; align-items: center; padding: 15px; flex-wrap: wrap;">
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <label style="font-weight: 600; white-space: nowrap;">Position Stock --&gt; From Date</label>
                        <input type="date" id="dateFrom" value="{{ $dateFrom }}" class="input-white" style="padding: 5px 10px;">
                        <label style="font-weight: 600;">to</label>
                        <input type="date" id="dateTo" value="{{ $dateTo }}" class="input-white" style="padding: 5px 10px;">
                    </div>
                    
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <label style="font-weight: 600;">Department</label>
                        <select id="department" class="input-white" style="padding: 5px 10px; min-width: 150px;">
                            <option value="ALL" {{ $department == 'ALL' ? 'selected' : '' }}>ALL DEPARTMENT</option>
                            @foreach($departments ?? [] as $dept)
                                <option value="{{ $dept->Id }}" {{ $department == $dept->Id ? 'selected' : '' }}>
                                    {{ $dept->Department }} ({{ $dept->Initial }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <!-- Search Box -->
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
                                <th style="width: 100px; text-align: right;" id="headerEndUntil">End Until: {{ date('d-M-y', strtotime($dateFrom)) }}</th>
                                <th style="width: 100px; text-align: right;" id="headerEndFor">End For: {{ date('d-M-y', strtotime($dateTo)) }}</th>
                                <th style="width: 120px; text-align: right;">Subtotal</th>
                                <th style="width: 100px; text-align: right;">PPN (11%)</th>
                                <th style="width: 120px; text-align: right;">Total</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            <tr>
                                <td colspan="12" style="text-align: center; padding: 30px; color: #888;">
                                    Loading data...
                                </td>
                            </tr>
                        </tbody>
                        <tfoot style="background: #2a2f4a; font-weight: bold; position: sticky; bottom: 0;">
                            <tr>
                                <td colspan="9" style="text-align: right; padding: 10px;">Grand Total:</td>
                                <td style="text-align: right;" id="footerSubtotal">0.00</td>
                                <td style="text-align: right;" id="footerPPN">0.00</td>
                                <td style="text-align: right;" id="footerTotal">0.00</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="panel-footer">
                    <span id="entryCount">Showing 0 entries</span>
                </div>
            </section>

            <footer class="footer glass-panel">
                <p>&copy; {{ date('Y') }} Inventory System. On-Site V.1.0</p>
            </footer>

        </main>
    </div>

    <script>
        let currentData = [];
        
        // Load data on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadStockData();
            
            // Auto-reload when date or department changes
            document.getElementById('dateFrom').addEventListener('change', loadStockData);
            document.getElementById('dateTo').addEventListener('change', loadStockData);
            document.getElementById('department').addEventListener('change', loadStockData);
        });
        
        // Function to load stock data via AJAX
        function loadStockData() {
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            const department = document.getElementById('department').value;
            
            // Show loading overlay
            document.getElementById('loadingOverlay').classList.remove('hidden');
            document.getElementById('errorMessage').classList.remove('show');
            
            // Make AJAX request
            fetch(`{{ route('material-stock.data') }}?date_from=${dateFrom}&date_to=${dateTo}&department=${department}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        currentData = data.data;
                        renderTable(data.data);
                        updateTotals(data.totals);
                        updateHeaders(data.dateFrom, data.dateTo);
                        document.getElementById('entryCount').textContent = `Showing ${data.totals.count} entries`;
                    } else {
                        showError(data.message);
                    }
                })
                .catch(error => {
                    showError('Failed to load data: ' + error.message);
                })
                .finally(() => {
                    // Hide loading overlay
                    document.getElementById('loadingOverlay').classList.add('hidden');
                });
        }
        
        // Function to render table rows
        function renderTable(stocks) {
            const tbody = document.getElementById('tableBody');
            
            if (stocks.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="12" style="text-align: center; padding: 30px; color: #888;">
                            No stock data available
                        </td>
                    </tr>
                `;
                return;
            }
            
            let html = '';
            stocks.forEach(stock => {
                const hasStock = (stock.OnhandStock > 0 || stock.OnPacking > 0);
                const bgColor = hasStock ? '#e8f5e9' : 'transparent';
                const checked = hasStock ? 'checked' : '';
                
                html += `
                    <tr style="background: ${bgColor};" data-item="${stock.ItemCode}">
                        <td style="text-align: center;">
                            <input type="checkbox" class="stock-checkbox" ${checked}>
                        </td>
                        <td>${stock.ItemCode || ''}</td>
                        <td>${stock.ItemName || ''}</td>
                        <td style="text-align: center;">${stock.Unit || 'PCS'}</td>
                        <td>${stock.Category || '-'}</td>
                        <td style="text-align: right;">${formatNumber(stock.BasePrice)}</td>
                        <td style="text-align: right;">${formatNumber(stock.LastPO)}</td>
                        <td style="text-align: right;">${formatNumber(stock.EndUntil)}</td>
                        <td style="text-align: right;">${formatNumber(stock.EndFor)}</td>
                        <td style="text-align: right;">${formatNumber(stock.Subtotal)}</td>
                        <td style="text-align: right;">${formatNumber(stock.PPN)}</td>
                        <td style="text-align: right; font-weight: 600;">${formatNumber(stock.Total)}</td>
                    </tr>
                `;
            });
            
            tbody.innerHTML = html;
        }
        
        // Function to update totals in footer
        function updateTotals(totals) {
            document.getElementById('footerSubtotal').textContent = formatNumber(totals.subtotal);
            document.getElementById('footerPPN').textContent = formatNumber(totals.ppn);
            document.getElementById('footerTotal').textContent = formatNumber(totals.total);
        }
        
        // Function to update table headers with dynamic dates
        function updateHeaders(dateFrom, dateTo) {
            const formattedDateFrom = formatDate(dateFrom);
            const formattedDateTo = formatDate(dateTo);
            document.getElementById('headerEndUntil').textContent = `End Until: ${formattedDateFrom}`;
            document.getElementById('headerEndFor').textContent = `End For: ${formattedDateTo}`;
        }
        
        // Format number with 2 decimals
        function formatNumber(num) {
            return parseFloat(num || 0).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }
        
        // Format date to dd-MMM-yy
        function formatDate(dateString) {
            const date = new Date(dateString);
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            const day = String(date.getDate()).padStart(2, '0');
            const month = months[date.getMonth()];
            const year = String(date.getFullYear()).slice(-2);
            return `${day}-${month}-${year}`;
        }
        
        // Show error message
        function showError(message) {
            document.getElementById('errorText').textContent = message;
            document.getElementById('errorMessage').classList.add('show');
            document.getElementById('tableBody').innerHTML = `
                <tr>
                    <td colspan="12" style="text-align: center; padding: 30px; color: #ff6b6b;">
                        Error loading data. Please try again.
                    </td>
                </tr>
            `;
        }
        
        // Apply filter - reload data with new parameters
        function applyFilter() {
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            
            if (!dateFrom || !dateTo) {
                alert('Please select both From and To dates');
                return;
            }
            
            loadStockData();
        }
        
        // Search functionality
        function doSearch() {
            const keyword = document.getElementById('searchInput').value.toLowerCase();
            const rows = document.querySelectorAll('#tableBody tr');
            
            let visibleCount = 0;
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const isVisible = text.includes(keyword);
                row.style.display = isVisible ? '' : 'none';
                if (isVisible) visibleCount++;
            });
            
            document.getElementById('entryCount').textContent = `Showing ${visibleCount} entries`;
        }

        function clearSearch() {
            document.getElementById('searchInput').value = '';
            const rows = document.querySelectorAll('#tableBody tr');
            rows.forEach(row => row.style.display = '');
            document.getElementById('entryCount').textContent = `Showing ${currentData.length} entries`;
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
