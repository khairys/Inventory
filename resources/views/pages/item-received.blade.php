<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Material Received - WMS Pro</title>
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

    <div class="dashboard-container">
        
        <nav class="sidebar glass-panel">
            <div class="brand">
                <h2>WMS<span class="highlight">Pro</span></h2>
            </div>
            <ul class="nav-links">
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="active"><a href="{{ route('material-received') }}">Material Received</a></li>
                <li><a href="{{ route('material-issued') }}">Material Issued</a></li>
                <li><a href="{{ route('material-stock') }}">Material Monitoring Stock</a></li>
                <li class="mt-auto"><a href="{{ route('logout') }}" class="logout-btn">Logout</a></li>
            </ul>
        </nav>

        <main class="main-content">
            
            <header class="top-header glass-panel">
                <div class="header-title">
                    <h3>Material Received</h3>
                    <p>Raw Material Receiving Documents</p>
                </div>
                <div class="user-profile">
                    <div class="avatar">{{ strtoupper(substr($user['NamaUser'] ?? 'US', 0, 2)) }}</div>
                </div>
            </header>

            <div class="content-grid" style="grid-template-columns: 1fr;">
                
                <section class="card glass-panel">
                    <div class="card-header">
                        <h4>Filter & Search</h4>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="{{ route('material-received') }}" class="filter-form">
                            <div class="form-row">
                                <div class="form-group" style="flex: 2;">
                                    <label>Search Doc No / Ref</label>
                                    <input type="text" name="search" value="{{ $search }}" placeholder="Enter Doc No or Ref Number" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Date From</label>
                                    <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Date To</label>
                                    <input type="date" name="date_to" value="{{ $dateTo }}" class="form-control">
                                </div>
                                <div class="form-group" style="align-self: flex-end;">
                                    <button type="submit" class="btn-primary">
                                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="margin-right: 5px;">
                                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                                        </svg>
                                        Find
                                    </button>
                                </div>
                                <div class="form-group" style="align-self: flex-end;">
                                    <a href="{{ route('material-received.export', ['search' => $search, 'date_from' => $dateFrom, 'date_to' => $dateTo]) }}" class="btn-success">
                                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="margin-right: 5px;">
                                            <path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/>
                                            <path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/>
                                        </svg>
                                        To Excel
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </section>

                <section class="card glass-panel">
                    <div class="card-header">
                        <h4>Item Received List</h4>
                        <span class="badge">{{ count($receivedItems) }} Records</span>
                    </div>
                    <div class="card-body scrollable" style="max-height: 600px;">
                        <table class="data-table expandable-table">
                            <thead>
                                <tr>
                                    <th style="width: 40px;"></th>
                                    <th>Date</th>
                                    <th>Doc Series</th>
                                    <th>Doc No</th>
                                    <th>Doc References</th>
                                    <th>Dept From</th>
                                    <th>Dept To</th>
                                    <th>Created By</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($receivedItems as $item)
                                <tr class="master-row" data-trx-uid="{{ $item->TRX_UID }}">
                                    <td>
                                        <button class="expand-btn" onclick="toggleDetails('{{ $item->TRX_UID }}')">▶</button>
                                    </td>
                                    <td>{{ date('d/m/Y', strtotime($item->TRX_Date)) }}</td>
                                    <td>{{ $item->DocSeriesName ?? 'N/A' }}</td>
                                    <td>{{ $item->DocNo }}</td>
                                    <td>{{ $item->RefNumber }}</td>
                                    <td>{{ $item->DeptFrom ?? 'N/A' }}</td>
                                    <td>{{ $item->DeptTo ?? 'OFFICE' }}</td>
                                    <td>{{ $item->Operator ?? 'N/A' }}</td>
                                    <td>
                                        @if($item->LastDocStatus == 1)
                                            <span class="status-dot orange"></span> Draft
                                        @elseif($item->LastDocStatus == 2)
                                            <span class="status-dot orange"></span> {{ $item->DataStatus }}
                                        @elseif($item->LastDocStatus == 3)
                                            <span class="status-dot green"></span> {{ $item->DataStatus }}
                                        @else
                                            <span class="status-dot gray"></span> {{ $item->DataStatus ?? 'Unknown' }}
                                        @endif
                                    </td>
                                </tr>
                                <tr class="detail-row" id="detail-{{ $item->TRX_UID }}" style="display: none;">
                                    <td colspan="9">
                                        <div class="detail-container">
                                            <div class="loading">Loading details...</div>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" style="text-align: center; padding: 40px;">
                                        No data found for the selected date range
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

            </div>

            <footer class="footer glass-panel">
                <p>&copy; {{ date('Y') }} Inventory System. On-Site V.1.0</p>
            </footer>

        </main>
    </div>

    <style>
        .filter-form .form-row {
            display: flex;
            gap: 15px;
            align-items: flex-end;
        }
        .filter-form .form-group {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .filter-form label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 500;
            color: #555;
        }
        .filter-form .form-control {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.2s;
        }
        .filter-form .form-control:focus {
            outline: none;
            border-color: #667eea;
        }
        .filter-form .btn-primary {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 9px 24px;
            height: 40px;
        }

        .expandable-table .expand-btn {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            padding: 4px 8px;
            color: #667eea;
            transition: transform 0.2s;
        }
        .expandable-table .expand-btn.expanded {
            transform: rotate(90deg);
        }
        .expandable-table .master-row {
            cursor: pointer;
        }
        .expandable-table .master-row:hover {
            background-color: #f8f9fa;
        }
        .expandable-table .detail-row {
            background-color: #f8f9fa;
        }
        .detail-container {
            padding: 20px;
        }
        .detail-container .loading {
            text-align: center;
            color: #999;
            padding: 20px;
        }
        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .detail-table th {
            background-color: #e9ecef;
            padding: 8px 12px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
        }
        .detail-table td {
            padding: 8px 12px;
            border-bottom: 1px solid #dee2e6;
            font-size: 13px;
        }
        
        .btn-success {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 9px 24px;
            height: 40px;
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(17, 153, 142, 0.3);
        }
    </style>

    <script>
        const loadedDetails = new Set();

        async function toggleDetails(trxUid) {
            const detailRow = document.getElementById(`detail-${trxUid}`);
            const expandBtn = document.querySelector(`[data-trx-uid="${trxUid}"] .expand-btn`);
            
            if (detailRow.style.display === 'none') {
                detailRow.style.display = 'table-row';
                expandBtn.classList.add('expanded');
                
                // Load detail jika belum pernah di-load
                if (!loadedDetails.has(trxUid)) {
                    await loadItemDetails(trxUid);
                    loadedDetails.add(trxUid);
                }
            } else {
                detailRow.style.display = 'none';
                expandBtn.classList.remove('expanded');
            }
        }

        async function loadItemDetails(trxUid) {
            const container = document.querySelector(`#detail-${trxUid} .detail-container`);
            
            try {
                const response = await fetch(`/material-received/details/${trxUid}`, {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });
                
                if (!response.ok) throw new Error('Failed to load details');
                
                const data = await response.json();
                
                if (data.details && data.details.length > 0) {
                    let html = '<h5 style="margin-bottom: 15px;">Detail Items:</h5>';
                    html += '<table class="detail-table">';
                    html += '<thead><tr>';
                    html += '<th>TRX Date</th>';
                    html += '<th>Item Code</th>';
                    html += '<th>Item Name</th>';
                    html += '<th>Brand</th>';
                    html += '<th>Qty Total</th>';
                    html += '<th>Unit Content</th>';
                    html += '<th>Remark</th>';
                    html += '<th>Ref No</th>';
                    html += '</tr></thead><tbody>';
                    
                    data.details.forEach(item => {
                        html += '<tr>';
                        html += `<td>${item.TRX_Date ? new Date(item.TRX_Date).toLocaleDateString('en-GB') : ''}</td>`;
                        html += `<td>${item.ItemCode || ''}</td>`;
                        html += `<td>${item.ItemName || ''}</td>`;
                        html += `<td>${item.Brand || '--'}</td>`;
                        html += `<td>${item.QtyTotal || 0} ${item.UnitContent || ''}</td>`;
                        html += `<td>${item.UnitContent || ''}</td>`;
                        html += `<td>${item.LineRemark || ''}</td>`;
                        html += `<td>${item.RefNo || ''}</td>`;
                        html += '</tr>';
                    });
                    
                    html += '</tbody></table>';
                    container.innerHTML = html;
                } else {
                    container.innerHTML = '<p style="text-align: center; color: #999;">No detail items found</p>';
                }
            } catch (error) {
                console.error('Error loading details:', error);
                container.innerHTML = '<p style="text-align: center; color: #dc3545;">Failed to load details</p>';
            }
        }
    </script>

</body>
</html>
