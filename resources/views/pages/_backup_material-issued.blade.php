<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Material Issued - WMS Pro</title>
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
                <li class="active"><a href="{{ route('material-issued') }}">Material Issued</a></li>
                <li><a href="{{ route('material-stock') }}">Material Monitoring Stock</a></li>
                <li class="mt-auto"><a href="{{ route('logout') }}" class="logout-btn">Logout</a></li>
            </ul>
        </nav>

        <main class="main-content">
            
            <header class="top-header glass-panel">
                <div class="header-title">
                    <h3>Material Issued</h3>
                    <p>Pengeluaran Bahan Baku (RMOUT)</p>
                </div>
                <div class="user-profile">
                    <div class="avatar">{{ substr($user->UserLogon ?? 'AX', 0, 2) }}</div>
                </div>
            </header>

            <section id="view-list" class="glass-panel full-height-card">
                <div class="toolbar-container">
                    <div class="action-buttons">
                        <button class="btn-tool" onclick="location.reload()"><span class="icon">↻</span> Refresh</button>
                        <button class="btn-tool primary-tool" onclick="openDetail()"><span class="icon">+</span> New</button>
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
                                <th>Document Series</th>
                                <th>Doc No</th>
                                <th>Reff No</th>
                                <th>Dept From</th>
                                <th>Dept To</th>
                                <th>Vehicle No</th>
                                <th>Driver</th>
                                <th>Ship To</th>
                                <th>Location</th>
                                <th>Remark</th>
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
                                <td>{{ $doc->VehicleNo ?? '-' }}</td>
                                <td>{{ $doc->DriverName ?? '-' }}</td>
                                <td>{{ $doc->ShipTo ?? '-' }}</td>
                                <td>{{ $doc->Location ?? '-' }}</td>
                                <td>{{ $doc->Remarks ?? '-' }}</td>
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
                                <td colspan="13" style="text-align: center; padding: 30px; color: #888;">
                                    No data available
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="panel-footer">
                    <span>Showing {{ count($documents ?? []) }} entries</span>
                </div>
            </section>

            <!-- DETAIL VIEW -->
            <section id="view-detail" class="glass-panel full-height-card" style="display: none;">
                <div class="detail-toolbar">
                    <button class="btn-action back-btn" onclick="handleBack()">← Back</button>
                    <button class="btn-action save-btn" onclick="handleSave()">💾 Save</button>
                    <button class="btn-action" onclick="handleCancel()">✕ Cancel</button>
                    <button class="btn-action excel-action" onclick="exportExcel()">📊 To Excel</button>
                </div>

                <div class="status-row">
                    <span id="statusBadge" class="success-pill">Status: Open Data</span>
                </div>

                <div style="flex-grow: 1; overflow-y: auto; padding-bottom: 20px;">
                    <div class="form-container">
                        <div class="form-row">
                            <label>Doc No:</label>
                            <input type="text" id="docNoInput" class="input-white" value="SJ.XII.25-0024" disabled>
                        </div>

                        <div class="form-row">
                            <label>Doc Date:</label>
                            <input type="date" id="docDateInput" class="input-white" value="2025-12-18" disabled>
                        </div>

                        <div class="form-row">
                            <label>From Dept:</label>
                            <select id="fromDeptSelect" class="input-white" onchange="markFormChanged()" disabled>
                                <option value="">- Pilih Dept -</option>
                                <option value="OFFICE" selected>OFFICE</option>
                                <option value="WAREHOUSE">WAREHOUSE</option>
                                <option value="PRODUCTION">PRODUCTION</option>
                                <option value="MAINTENANCE">MAINTENANCE</option>
                                <option value="IT">IT</option>
                                <option value="HR">HR</option>
                                <option value="FINANCE">FINANCE</option>
                            </select>
                        </div>

                        <div class="form-row">
                            <label>To Dept:</label>
                            <select id="toDeptSelect" class="input-white" onchange="markFormChanged()" disabled>
                                <option value="">- Pilih Dept -</option>
                                <option value="PROYEK" selected>PROYEK</option>
                                <option value="OFFICE">OFFICE</option>
                                <option value="WAREHOUSE">WAREHOUSE</option>
                                <option value="PRODUCTION">PRODUCTION</option>
                                <option value="MAINTENANCE">MAINTENANCE</option>
                                <option value="IT">IT</option>
                                <option value="HR">HR</option>
                                <option value="FINANCE">FINANCE</option>
                            </select>
                        </div>

                        <div class="form-row">
                            <label>Ship To:</label>
                            <div class="input-group-icon">
                                <input type="text" id="shipToInput" class="input-white" value="PT NEW ASIA PACIFIC COPPER INDONESIA" disabled>
                                <button id="btnShipTo" class="icon-btn-blue" onclick="openCustomerLookup()">🔍</button>
                            </div>
                        </div>

                        <div class="form-row">
                            <label>Vehicle:</label>
                            <div class="input-group-icon">
                                <input type="text" id="vehicleInput" class="input-white" value="B 1234 CD" disabled>
                                <button id="btnVehicle" class="icon-btn-blue" onclick="openVehicleLookup()">🔍</button>
                            </div>
                        </div>

                        <div class="form-row">
                            <label>Driver:</label>
                            <div class="input-group-icon">
                                <input type="text" id="driverInput" class="input-white" value="Ika" disabled>
                                <button id="btnDriver" class="icon-btn-blue" onclick="openDriverLookup()">🔍</button>
                            </div>
                        </div>
                    </div>

                    <div class="detail-area">
                        <table class="data-table transparent-table">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">+</th>
                                    <th style="width: 50px;">X</th>
                                    <th style="width: 50px;">L</th>
                                    <th style="width: 150px;">Job Order</th>
                                    <th>Part No</th>
                                    <th>Item Code</th>
                                    <th>Item Name</th>
                                    <th>Warehouse</th>
                                    <th style="width: 100px;">Qty</th>
                                    <th>Unit</th>
                                    <th>Batch No</th>
                                    <th>Doc PO</th>
                                </tr>
                            </thead>
                            <tbody id="itemTableBody">
                                <tr>
                                    <td><button class="btn-icon-table" onclick="addNewRow(this)" title="Add Row">📋</button></td>
                                    <td><button class="btn-icon-table delete-btn" onclick="deleteRow(this)" title="Delete Row">🗑️</button></td>
                                    <td><input type="checkbox" style="cursor: pointer;"></td>
                                    <td><input type="text" class="table-input" value="" placeholder="Job Order"></td>
                                    <td>CPC25Boss</td>
                                    <td>CPC25Boss</td>
                                    <td>Clamp Pipa conduit 25mm Boss</td>
                                    <td>--</td>
                                    <td class="text-right"><input type="number" class="table-input" value="50.00" step="0.01" style="text-align: right; width: 80px;"></td>
                                    <td>Pcs</td>
                                    <td><input type="text" class="table-input" placeholder="-" style="width: 120px;"></td>
                                    <td><input type="text" class="table-input" placeholder="" style="width: 100px;"></td>
                                </tr>
                                <tr>
                                    <td><button class="btn-icon-table" onclick="addNewRow(this)" title="Add Row">📋</button></td>
                                    <td><button class="btn-icon-table delete-btn" onclick="deleteRow(this)" title="Delete Row">🗑️</button></td>
                                    <td><input type="checkbox" style="cursor: pointer;"></td>
                                    <td><input type="text" class="table-input" value="" placeholder="Job Order"></td>
                                    <td>IDSKSex</td>
                                    <td>IDSKSex</td>
                                    <td>Inbow dus single kaleng sedang (bekas)</td>
                                    <td>--</td>
                                    <td class="text-right"><input type="number" class="table-input" value="20.00" step="0.01" style="text-align: right; width: 80px;"></td>
                                    <td>Pcs</td>
                                    <td><input type="text" class="table-input" placeholder="-" style="width: 120px;"></td>
                                    <td><input type="text" class="table-input" placeholder="" style="width: 100px;"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="detail-footer">
                        <div class="remark-box">
                            <label>Remark:</label>
                            <textarea id="remarkTextarea" placeholder="Add notes here..." onkeydown="handleRemarkEnter(event)"></textarea>
                            <div class="remark-buttons">
                                <button type="button" class="btn-remark-add" onclick="addRemarkNote()">
                                    <span>✓</span> Add Note
                                </button>
                                <button type="button" class="btn-remark-cancel" onclick="clearRemarkTextarea()">
                                    <span>✕</span> Clear
                                </button>
                            </div>
                        </div>
                        <div class="notes-list" id="notesList">
                            <label>Notes History:</label>
                            <div class="notes-items" id="notesItems">
                                <p style="color: rgba(0,0,0,0.5); font-style: italic; font-size: 0.9rem;">No notes yet. Press Enter to add from Remark.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- Modal Popup Vehicle Lookup -->
    <div id="vehicleModal" class="modal" style="display: none;">
        <div class="modal-content glass-panel">
            <div class="modal-header">
                <h3>Find dan choice Vehicle use For expedition</h3>
            </div>
            <div class="modal-body">
                <div class="modal-search">
                    <input type="text" id="vehicleSearch" placeholder="Enter text to search..." class="input-white" onkeyup="filterVehicles()">
                    <button class="btn-action" onclick="filterVehicles()">Find</button>
                    <button class="btn-action" onclick="clearVehicleSearch()">Clear</button>
                    <button class="btn-action" onclick="closeVehicleLookup()">Close</button>
                </div>
                <div class="modal-table-wrapper">
                    <table id="vehicleTable" class="data-table modal-table">
                        <thead>
                            <tr>
                                <th onclick="sortVehicleTable(0)" style="cursor: pointer;">Vehicle No ▲▼</th>
                                <th onclick="sortVehicleTable(1)" style="cursor: pointer;">Vehicle Description ▲▼</th>
                            </tr>
                        </thead>
                        <tbody id="vehicleTableBody">
                            <tr onclick="selectVehicle('B 1234 CD', 'Truck Fuso 2015')">
                                <td>B 1234 CD</td>
                                <td>Truck Fuso 2015</td>
                            </tr>
                            <tr onclick="selectVehicle('B 5678 EF', 'Van Toyota Hiace')">
                                <td>B 5678 EF</td>
                                <td>Van Toyota Hiace</td>
                            </tr>
                            <tr onclick="selectVehicle('B 9012 GH', 'Pick Up Mitsubishi Triton')">
                                <td>B 9012 GH</td>
                                <td>Pick Up Mitsubishi Triton</td>
                            </tr>
                            <tr onclick="selectVehicle('B 3456 IJ', 'Box Isuzu Elf')">
                                <td>B 3456 IJ</td>
                                <td>Box Isuzu Elf</td>
                            </tr>
                            <tr onclick="selectVehicle('B 7890 KL', 'Truck Hino Ranger')">
                                <td>B 7890 KL</td>
                                <td>Truck Hino Ranger</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Popup Driver Lookup -->
    <div id="driverModal" class="modal" style="display: none;">
        <div class="modal-content glass-panel">
            <div class="modal-header">
                <h3>Find dan choice Driver expedition</h3>
            </div>
            <div class="modal-body">
                <div class="modal-search">
                    <input type="text" id="driverSearch" placeholder="Enter text to search..." class="input-white" onkeyup="filterDrivers()">
                    <button class="btn-action" onclick="filterDrivers()">Find</button>
                    <button class="btn-action" onclick="clearDriverSearch()">Clear</button>
                    <button class="btn-action" onclick="closeDriverLookup()">Close</button>
                </div>
                <div class="modal-table-wrapper">
                    <table id="driverTable" class="data-table modal-table">
                        <thead>
                            <tr>
                                <th onclick="sortDriverTable(0)" style="cursor: pointer;">Id ▲▼</th>
                                <th onclick="sortDriverTable(1)" style="cursor: pointer;">Driver Name ▲▼</th>
                            </tr>
                        </thead>
                        <tbody id="driverTableBody">
                            <tr onclick="selectDriver('1080', 'Ika')">
                                <td>1080</td>
                                <td>Ika</td>
                            </tr>
                            <tr onclick="selectDriver('1081', 'Budi Santoso')">
                                <td>1081</td>
                                <td>Budi Santoso</td>
                            </tr>
                            <tr onclick="selectDriver('1082', 'Ahmad Yani')">
                                <td>1082</td>
                                <td>Ahmad Yani</td>
                            </tr>
                            <tr onclick="selectDriver('1083', 'Rudi Hartono')">
                                <td>1083</td>
                                <td>Rudi Hartono</td>
                            </tr>
                            <tr onclick="selectDriver('1084', 'Slamet Riyadi')">
                                <td>1084</td>
                                <td>Slamet Riyadi</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Popup Item Selection -->
    <div id="itemModal" class="modal" style="display: none;">
        <div class="modal-content glass-panel" style="max-width: 1400px;">
            <div class="modal-header">
                <h3>Find dan choice Raw Material Item Good for issued process : Pengeluaran Barang (Retur/Dll) :</h3>
            </div>
            <div class="modal-body">
                <div class="modal-search">
                    <input type="text" id="itemSearch" placeholder="Enter text to search..." class="input-white" onkeyup="filterItems()">
                    <button class="btn-action" onclick="filterItems()">Find</button>
                    <button class="btn-action" onclick="clearItemSearch()">Clear</button>
                    <button class="btn-action" onclick="choiceAllItems()" style="background: rgba(46, 204, 113, 0.2); border-color: rgba(46, 204, 113, 0.4); color: #2ecc71;">✓ Choice All</button>
                </div>
                <div class="modal-table-wrapper">
                    <table id="itemSelectionTable" class="data-table modal-table">
                        <thead>
                            <tr>
                                <th style="width: 60px;">Choice</th>
                                <th onclick="sortItemTable(1)" style="cursor: pointer;">Doc PO ▲▼</th>
                                <th onclick="sortItemTable(2)" style="cursor: pointer;">Line UID ▲▼</th>
                                <th onclick="sortItemTable(3)" style="cursor: pointer;">Item Code ▲▼</th>
                                <th onclick="sortItemTable(4)" style="cursor: pointer;">Item Name ▲▼</th>
                            </tr>
                        </thead>
                        <tbody id="itemSelectionTableBody">
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="034" data-itemname="PANEL SPN DB-1 WATER S TANK (PUMP ROOM)" data-docpo="0188/ME/V/2023" data-lineuid="CFFC9B02-9CEF-4490-AD6D-455DE48341F6"></td>
                                <td>0188/ME/V/2023</td>
                                <td>CFFC9B02-9CEF-4490-AD6D-455DE48341F6</td>
                                <td>034</td>
                                <td>PANEL SPN DB-1 WATER S TANK (PUMP ROOM)</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="10A 250VG2" data-itemname="10A 250V 2 Gang 1 Way Switch" data-docpo="0127/ME/IV/2023" data-lineuid="893B2ABF-5D43-450B-845B-08838ABEB53E"></td>
                                <td>0127/ME/IV/2023</td>
                                <td>893B2ABF-5D43-450B-845B-08838ABEB53E</td>
                                <td>10A 250VG2</td>
                                <td>10A 250V 2 Gang 1 Way Switch</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="10A 250VG3" data-itemname="10A 250V 3 Gang 1 Way Switch" data-docpo="0127/ME/IV/2023" data-lineuid="2E614875-C0FF-4B28-8D6B-A96B5D1ADE3A"></td>
                                <td>0127/ME/IV/2023</td>
                                <td>2E614875-C0FF-4B28-8D6B-A96B5D1ADE3A</td>
                                <td>10A 250VG3</td>
                                <td>10A 250V 3 Gang 1 Way Switch</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="10A 250VG4" data-itemname="10A 250V 4 Gang 1 Way Switch" data-docpo="0127/ME/IV/2023" data-lineuid="6B814039-30AC-4B2E-9915-FCB2D8A20327"></td>
                                <td>0127/ME/IV/2023</td>
                                <td>6B814039-30AC-4B2E-9915-FCB2D8A20327</td>
                                <td>10A 250VG4</td>
                                <td>10A 250V 4 Gang 1 Way Switch</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="10A250V" data-itemname="10A 250V 1 Gang 1 Way Switch" data-docpo="0127/ME/IV/2023" data-lineuid="7614C46E-EE48-4B97-B94D-71BAF2891AD4"></td>
                                <td>0127/ME/IV/2023</td>
                                <td>7614C46E-EE48-4B97-B94D-71BAF2891AD4</td>
                                <td>10A250V</td>
                                <td>10A 250V 1 Gang 1 Way Switch</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="16A 250V" data-itemname="16A 250V 1 gang Shuko-Socket Outlet+Safety Shutter" data-docpo="0127/ME/IV/2023" data-lineuid="10BB05D9-67A6-4D8D-8AEC-A83522F458AC"></td>
                                <td>0127/ME/IV/2023</td>
                                <td>10BB05D9-67A6-4D8D-8AEC-A83522F458AC</td>
                                <td>16A 250V</td>
                                <td>16A 250V 1 gang Shuko-Socket Outlet+Safety Shutter</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="1stISO9001" data-itemname="1st Survelliance Audit of ISO 9001:2015" data-docpo="0001/ME/I/2025" data-lineuid="70337FD9-FA91-4692-94B8-B1F5E6E0B840"></td>
                                <td>0001/ME/I/2025</td>
                                <td>70337FD9-FA91-4692-94B8-B1F5E6E0B840</td>
                                <td>1stISO9001</td>
                                <td>1st Survelliance Audit of ISO 9001:2015</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="20A - 500V" data-itemname="20A - 500V 4 Rounds Pins Surface Socket Outlet IP56" data-docpo="0127/ME/IV/2023" data-lineuid="E974A48E-9054-4CAD-B95E-AB2889B79F76"></td>
                                <td>0127/ME/IV/2023</td>
                                <td>E974A48E-9054-4CAD-B95E-AB2889B79F76</td>
                                <td>20A - 500V</td>
                                <td>20A - 500V 4 Rounds Pins Surface Socket Outlet IP56</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="AB01" data-itemname="Asuransi Barang" data-docpo="0146/ME/V/2025" data-lineuid="A3948CD2-2F6B-4C16-B176-29FA1AFA9A36"></td>
                                <td>0146/ME/V/2025</td>
                                <td>A3948CD2-2F6B-4C16-B176-29FA1AFA9A36</td>
                                <td>AB01</td>
                                <td>Asuransi Barang</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="AB01" data-itemname="Asuransi Barang" data-docpo="0027/ME/XI/2022" data-lineuid="B3132D3B-9E9C-45C9-80B0-13623DFD774A"></td>
                                <td>0027/ME/XI/2022</td>
                                <td>B3132D3B-9E9C-45C9-80B0-13623DFD774A</td>
                                <td>AB01</td>
                                <td>Asuransi Barang</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="AB01" data-itemname="Asuransi Barang" data-docpo="0184/ME/VI/2025" data-lineuid="D876AE2E-E362-4044-A0D4-539F4B1C1C6A"></td>
                                <td>0184/ME/VI/2025</td>
                                <td>D876AE2E-E362-4044-A0D4-539F4B1C1C6A</td>
                                <td>AB01</td>
                                <td>Asuransi Barang</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="AKC1" data-itemname="Akta Kantor Cabang PT. MEI" data-docpo="0196/ME/XII/2024" data-lineuid="D01F52BB-087C-4DE0-8C5F-9F969511C485"></td>
                                <td>0196/ME/XII/2024</td>
                                <td>D01F52BB-087C-4DE0-8C5F-9F969511C485</td>
                                <td>AKC1</td>
                                <td>Akta Kantor Cabang PT. MEI</td>
                            </tr>
                            <tr>
                                <td><input type="checkbox" class="item-checkbox" data-itemcode="AKC1" data-itemname="Akta Kantor Cabang PT. MEI" data-docpo="0169/ME/VI/2025" data-lineuid="46726667-2FBF-453C-8C2E-3E2FBEFD76E2"></td>
                                <td>0169/ME/VI/2025</td>
                                <td>46726667-2FBF-453C-8C2E-3E2FBEFD76E2</td>
                                <td>AKC1</td>
                                <td>Akta Kantor Cabang PT. MEI</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div style="padding: 15px; border-top: 1px solid rgba(255,255,255,0.2); display: flex; justify-content: space-between; align-items: center;">
                    <span id="selectedCount" style="color: #000;">Selected: 0 items</span>
                    <div style="display: flex; gap: 10px;">
                        <button class="btn-action" onclick="addSelectedItems()" style="background: rgba(46, 204, 113, 0.3); border-color: rgba(46, 204, 113, 0.5); color: #2ecc71; font-weight: bold;">✓ OK</button>
                        <button class="btn-action" onclick="exportItemsExcel()" style="background: rgba(46, 204, 113, 0.2); border-color: rgba(46, 204, 113, 0.4); color: #2ecc71;">📊 To Excel</button>
                        <button class="btn-action" onclick="closeItemLookup()">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Popup Customer Lookup -->
    <div id="customerModal" class="modal" style="display: none;">
        <div class="modal-content glass-panel">
            <div class="modal-header">
                <h3>Find dan choice Customer</h3>
            </div>
            <div class="modal-body">
                <div class="modal-search">
                    <input type="text" id="customerSearch" placeholder="Enter text to search..." class="input-white" onkeyup="filterCustomers()">
                    <button class="btn-action" onclick="filterCustomers()">Find</button>
                    <button class="btn-action" onclick="clearSearch()">Clear</button>
                    <button class="btn-action" onclick="closeCustomerLookup()">Close</button>
                </div>
                <div class="modal-table-wrapper">
                    <table id="customerTable" class="data-table modal-table">
                        <thead>
                            <tr>
                                <th onclick="sortTable(0)" style="cursor: pointer;">Customer Name ▲▼</th>
                                <th onclick="sortTable(1)" style="cursor: pointer;">Pre Name ▲▼</th>
                                <th onclick="sortTable(2)" style="cursor: pointer;">Shipment Address ▲▼</th>
                            </tr>
                        </thead>
                        <tbody id="customerTableBody">
                            <tr onclick="selectCustomer('Andrian Sulaeman', 'Jakarta Pusat')">
                                <td>Andrian Sulaeman</td>
                                <td>Bpk</td>
                                <td>Jakarta Pusat</td>
                            </tr>
                            <tr onclick="selectCustomer('PT NEW ASIA PACIFIC COPPER INDONESIA', 'Serang, Banten')">
                                <td>PT NEW ASIA PACIFIC COPPER INDONESIA</td>
                                <td>PT</td>
                                <td>Serang, Banten</td>
                            </tr>
                            <tr onclick="selectCustomer('A2 Box Panel', '')">
                                <td>A2 Box Panel</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr onclick="selectCustomer('Abadi Berkat Makmur', '')">
                                <td>Abadi Berkat Makmur</td>
                                <td>PT</td>
                                <td></td>
                            </tr>
                            <tr onclick="selectCustomer('ACA ASURANSI', 'BOGOR')">
                                <td>ACA ASURANSI</td>
                                <td>PT</td>
                                <td>BOGOR</td>
                            </tr>
                            <tr onclick="selectCustomer('ACS Listrik', '')">
                                <td>ACS Listrik</td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr onclick="selectCustomer('ADELINDO GEMILANG', 'Gedung Kenari Lama AKS Lantai II No. 117-178, Jl Salemba Raya No.2 Jakarta Pusat 10430')">
                                <td>ADELINDO GEMILANG</td>
                                <td>PT</td>
                                <td>Gedung Kenari Lama AKS Lantai II No. 117-178, Jl Salemba Raya No.2 Jakarta Pusat 10430</td>
                            </tr>
                            <tr onclick="selectCustomer('AFRA KONEKTRA UTAMA', 'JL. BINTARO UTAMA SEKTOR 9 JB1 NO.10, RT.001/RW.010, PD. PUCUNG, PD. AREN - TANGGERANG SELATAN 1521')">
                                <td>AFRA KONEKTRA UTAMA</td>
                                <td></td>
                                <td>JL. BINTARO UTAMA SEKTOR 9 JB1 NO.10, RT.001/RW.010, PD. PUCUNG, PD. AREN - TANGGERANG SELATAN 1521</td>
                            </tr>
                            <tr onclick="selectCustomer('AGRES INFO TEKNOLOGI', 'RUKAN MANGGA DUA SQUARE, JL GUNUNG SAHARI RAYA NO. 1 A NO.1 - 8, RT 000, RW 000, ANCOL, PADEMANG')">
                                <td>AGRES INFO TEKNOLOGI</td>
                                <td></td>
                                <td>RUKAN MANGGA DUA SQUARE, JL GUNUNG SAHARI RAYA NO. 1 A NO.1 - 8, RT 000, RW 000, ANCOL, PADEMANG</td>
                            </tr>
                            <tr onclick="selectCustomer('AKLI', 'JAKARTA 12530')">
                                <td>AKLI</td>
                                <td>PT</td>
                                <td>JAKARTA 12530</td>
                            </tr>
                            <tr onclick="selectCustomer('ANIUGRAH JAYA ABADI', 'Jl.Tanjung Pura II No.49A')">
                                <td>ANIUGRAH JAYA ABADI</td>
                                <td>PT</td>
                                <td>Jl.Tanjung Pura II No.49A</td>
                            </tr>
                            <tr onclick="selectCustomer('APC Official Store', 'Jakarta Utara')">
                                <td>APC Official Store</td>
                                <td>PT</td>
                                <td>Jakarta Utara</td>
                            </tr>
                            <tr onclick="selectCustomer('ARKHAN JAYA', 'CIKARANG BARAT')">
                                <td>ARKHAN JAYA</td>
                                <td>PT</td>
                                <td>CIKARANG BARAT</td>
                            </tr>
                            <tr onclick="selectCustomer('ASKONAS', '')">
                                <td>ASKONAS</td>
                                <td>PT</td>
                                <td></td>
                            </tr>
                            <tr onclick="selectCustomer('AURA ELECTRINDO', 'GEDUNG KENARI MAS LT/LG BLOK B NO.193')">
                                <td>AURA ELECTRINDO</td>
                                <td>PT</td>
                                <td>GEDUNG KENARI MAS LT/LG BLOK B NO.193</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Alert Modal -->
    <div id="customAlert" class="modal" style="display: none; z-index: 2000;">
        <div class="modal-content glass-panel" style="max-width: 450px; padding: 0;">
            <div class="modal-header" style="background: rgba(118, 75, 162, 0.3); border-bottom: 2px solid rgba(255,255,255,0.2);">
                <h3 id="alertTitle" style="font-size: 1.1rem; margin: 0;">⚠️ Alert</h3>
            </div>
            <div class="modal-body" style="padding: 25px;">
                <p id="alertMessage" style="color: #000; font-size: 1rem; line-height: 1.6; margin: 0;"></p>
            </div>
            <div style="padding: 15px 25px; border-top: 1px solid rgba(255,255,255,0.2); display: flex; justify-content: flex-end; gap: 10px;">
                <button id="alertBtnCancel" class="btn-action" onclick="closeCustomAlert(false)" style="background: rgba(255,69,58,0.2); border-color: rgba(255,69,58,0.4); color: #ff453a; display: none;">Cancel</button>
                <button id="alertBtnOk" class="btn-action" onclick="closeCustomAlert(true)" style="background: rgba(46, 204, 113, 0.3); border-color: rgba(46, 204, 113, 0.5); color: #2ecc71; font-weight: bold;">OK</button>
            </div>
        </div>
    </div>

    <script>
        // Custom Alert & Confirm System
        let alertCallback = null;

        function customAlert(message, title = '⚠️ Alert') {
            return new Promise((resolve) => {
                document.getElementById('alertTitle').innerHTML = title;
                document.getElementById('alertMessage').innerHTML = message;
                document.getElementById('alertBtnCancel').style.display = 'none';
                document.getElementById('alertBtnOk').textContent = 'OK';
                document.getElementById('customAlert').style.display = 'flex';
                document.body.classList.add('modal-open');
                alertCallback = () => {
                    resolve(true);
                };
            });
        }

        function customConfirm(message, title = '❓ Confirmation') {
            return new Promise((resolve) => {
                document.getElementById('alertTitle').innerHTML = title;
                document.getElementById('alertMessage').innerHTML = message;
                document.getElementById('alertBtnCancel').style.display = 'inline-block';
                document.getElementById('alertBtnOk').textContent = 'Yes';
                document.getElementById('customAlert').style.display = 'flex';
                document.body.classList.add('modal-open');
                alertCallback = (result) => {
                    resolve(result);
                };
            });
        }

        function closeCustomAlert(result) {
            document.getElementById('customAlert').style.display = 'none';
            document.body.classList.remove('modal-open');
            if (alertCallback) {
                alertCallback(result);
                alertCallback = null;
            }
        }

        // Simulasi Export Excel
        async function exportExcel() {
            await customAlert("Downloading Excel File...<br><span style='font-size: 0.9rem; opacity: 0.8;'>(Simulasi Export Data)</span>", "📊 Export to Excel");
        }

        // Track form changes
        let formChanged = false;
        let originalFormData = {};

        function captureFormData() {
            originalFormData = {
                shipTo: document.getElementById('shipToInput').value,
                vehicle: document.getElementById('vehicleInput').value,
                driver: document.getElementById('driverInput').value,
                remark: document.getElementById('remarkTextarea').value,
                itemCount: document.getElementById('itemTableBody').getElementsByTagName('tr').length
            };
            formChanged = false;
        }

        function checkFormChanged() {
            const currentData = {
                shipTo: document.getElementById('shipToInput').value,
                vehicle: document.getElementById('vehicleInput').value,
                driver: document.getElementById('driverInput').value,
                remark: document.getElementById('remarkTextarea').value,
                itemCount: document.getElementById('itemTableBody').getElementsByTagName('tr').length
            };
            
            return JSON.stringify(originalFormData) !== JSON.stringify(currentData);
        }

        function markFormChanged() {
            formChanged = true;
        }

        // Handle Back Button
        async function handleBack() {
            if (checkFormChanged() || formChanged) {
                const confirmed = await customConfirm(
                    'You have <strong>unsaved changes</strong>.<br>Are you sure you want to go back?',
                    '⚠️ Unsaved Changes'
                );
                if (confirmed) {
                    closeDetail();
                }
            } else {
                closeDetail();
            }
        }

        // Handle Save Button
        async function handleSave() {
            const confirmed = await customConfirm(
                'Do you want to <strong>save all changes</strong>?',
                '💾 Save Confirmation'
            );
            if (confirmed) {
                // Simulate save process
                await customAlert(
                    'Data saved <strong>successfully</strong>! ✅',
                    '✅ Success'
                );
                formChanged = false;
                captureFormData();
            }
        }

        // Handle Cancel Button
        async function handleCancel() {
            const confirmed = await customConfirm(
                '<strong>Cancel all changes</strong> and reset form?<br><span style="font-size: 0.9rem; opacity: 0.8;">This action cannot be undone.</span>',
                '❌ Cancel Changes'
            );
            if (confirmed) {
                // Reset form to original data
                document.getElementById('shipToInput').value = originalFormData.shipTo;
                document.getElementById('vehicleInput').value = originalFormData.vehicle;
                document.getElementById('driverInput').value = originalFormData.driver;
                document.getElementById('remarkTextarea').value = originalFormData.remark;
                formChanged = false;
                await customAlert(
                    'All changes have been <strong>cancelled</strong> and form has been reset.',
                    'ℹ️ Form Reset'
                );
            }
        }

        // Navigasi List <-> Detail
        let currentMode = 'view'; // Track current mode: 'new' or 'view'

        function openDetail(docId) {
            document.getElementById('view-list').style.display = 'none';
            document.getElementById('view-detail').style.display = 'flex';
            
            // If no docId provided, it's NEW mode
            if (!docId) {
                currentMode = 'new';
                clearFormData();
                setNewMode();
            } else {
                // VIEW mode - load existing data
                currentMode = 'view';
                setViewMode();
            }
            
            // Capture initial form state
            setTimeout(() => captureFormData(), 100);
        }

        function closeDetail() {
            document.getElementById('view-detail').style.display = 'none';
            document.getElementById('view-list').style.display = 'flex';
            formChanged = false;
        }

        // Mode Baru: Buka kunci input agar bisa dipilih
        function setNewMode() {
            // Enable fields for new document
            document.getElementById('docNoInput').disabled = false;
            document.getElementById('docDateInput').disabled = false;
        
            // Set tanggal hari ini
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('docDateInput').value = today;
        
            // ====================================================
            // BAGIAN PENTING: Mengaktifkan Dropdown Dept
            // ====================================================
            document.getElementById('fromDeptSelect').disabled = false;
            document.getElementById('toDeptSelect').disabled = false;
        
            // Enable Ship To, Vehicle, Driver inputs
            document.getElementById('shipToInput').disabled = false;
            document.getElementById('vehicleInput').disabled = false;
            document.getElementById('driverInput').disabled = false;
        
            // Update status badge
            document.getElementById('statusBadge').className = 'badge warning-pill';
            document.getElementById('statusBadge').textContent = 'Status: New Document';
        
            // Enable buttons lookup
            document.getElementById('btnShipTo').disabled = false;
            document.getElementById('btnVehicle').disabled = false;
            document.getElementById('btnDriver').disabled = false;
        }

        // Mode View: Kunci input agar tidak bisa diedit
        function setViewMode() {
            // Disable fields for viewing existing document
            document.getElementById('docNoInput').disabled = true;
            document.getElementById('docDateInput').disabled = true;

            // ====================================================
            // BAGIAN PENTING: Mematikan Dropdown Dept (Read Only)
            // ====================================================
            document.getElementById('fromDeptSelect').disabled = true;
            document.getElementById('toDeptSelect').disabled = true;
        
            // Buttons remain enabled for lookup but fields are readonly
            document.getElementById('btnShipTo').disabled = false; 
            document.getElementById('btnVehicle').disabled = false;
            document.getElementById('btnDriver').disabled = false;
        }

        // Reset Form: Kembalikan pilihan ke placeholder awal
        function clearFormData() {
            document.getElementById('docNoInput').value = '';
            document.getElementById('docDateInput').value = '';
            document.getElementById('shipToInput').value = '';
            document.getElementById('vehicleInput').value = '';
            document.getElementById('driverInput').value = '';
            document.getElementById('remarkTextarea').value = '';
        
            // Reset selects to first option (Placeholder "- Pilih Dept -")
            document.getElementById('fromDeptSelect').selectedIndex = 0;
            document.getElementById('toDeptSelect').selectedIndex = 0;
        
            const tbody = document.getElementById('itemTableBody');
            tbody.innerHTML = '';
        
            const notesItems = document.getElementById('notesItems');
            notesItems.innerHTML = '<p style="color: rgba(0,0,0,0.5); font-style: italic; font-size: 0.9rem;">No notes yet. Press Enter to add from Remark.</p>';
        }

        // Handle Enter key on Remark textarea
        function handleRemarkEnter(event) {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                addRemarkNote();
            }
        }

        // Add note from remark textarea
        function addRemarkNote() {
            const textarea = document.getElementById('remarkTextarea');
            const noteText = textarea.value.trim();
            
            if (noteText) {
                addNoteToList(noteText);
                textarea.value = '';
                markFormChanged();
            }
        }

        // Clear remark textarea
        function clearRemarkTextarea() {
            const textarea = document.getElementById('remarkTextarea');
            textarea.value = '';
        }

        // Add note to the notes list
        function addNoteToList(noteText) {
            const notesItems = document.getElementById('notesItems');
            
            // Remove placeholder message if exists
            const placeholder = notesItems.querySelector('p[style*="italic"]');
            if (placeholder) {
                notesItems.innerHTML = '';
            }
            
            // Create note item
            const noteDiv = document.createElement('div');
            noteDiv.className = 'note-item';
            noteDiv.innerHTML = `
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 8px; padding: 10px; background: rgba(255,255,255,0.1); border-radius: 6px; border-left: 3px solid #2ecc71;">
                    <div style="flex: 1;">
                        <small style="color: rgba(0,0,0,0.6); font-size: 0.75rem;">${new Date().toLocaleString()}</small>
                        <p style="margin: 5px 0 0 0; color: #000; line-height: 1.4;">${noteText}</p>
                    </div>
                    <button onclick="removeNote(this)" style="background: rgba(255,69,58,0.3); border: 1px solid rgba(255,69,58,0.5); color: #ff453a; padding: 4px 8px; border-radius: 4px; cursor: pointer; font-size: 0.85rem; margin-left: 10px;">✕</button>
                </div>
            `;
            
            notesItems.appendChild(noteDiv);
        }

        // Remove note from list
        async function removeNote(button) {
            const confirmed = await customConfirm(
                'Are you sure you want to <strong>delete this note</strong>?',
                '🗑️ Delete Note'
            );
            if (confirmed) {
                button.closest('.note-item').remove();
                markFormChanged();
                
                // Add placeholder if no notes left
                const notesItems = document.getElementById('notesItems');
                if (notesItems.children.length === 0) {
                    notesItems.innerHTML = '<p style="color: rgba(0,0,0,0.5); font-style: italic; font-size: 0.9rem;">No notes yet. Press Enter to add from Remark.</p>';
                }
            }
        }

        // Customer Lookup Modal
        function openCustomerLookup() {
            document.getElementById('customerModal').style.display = 'flex';
            document.getElementById('customerSearch').focus();
            document.body.classList.add('modal-open');
        }

        function closeCustomerLookup() {
            document.getElementById('customerModal').style.display = 'none';
            clearSearch();
            document.body.classList.remove('modal-open');
        }

        function selectCustomer(name, address) {
            document.getElementById('shipToInput').value = name;
            closeCustomerLookup();
            markFormChanged();
        }

        function clearSearch() {
            document.getElementById('customerSearch').value = '';
            filterCustomers();
        }

        // Search/Filter Function
        function filterCustomers() {
            const searchValue = document.getElementById('customerSearch').value.toLowerCase();
            const table = document.getElementById('customerTable');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

            for (let i = 0; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                let found = false;
                
                for (let j = 0; j < cells.length; j++) {
                    const cellText = cells[j].textContent || cells[j].innerText;
                    if (cellText.toLowerCase().indexOf(searchValue) > -1) {
                        found = true;
                        break;
                    }
                }
                
                rows[i].style.display = found ? '' : 'none';
            }
        }

        // Sorting Function
        let sortDirection = [true, true, true]; // true = ascending, false = descending

        function sortTable(columnIndex) {
            const table = document.getElementById('customerTable');
            const tbody = table.getElementsByTagName('tbody')[0];
            const rows = Array.from(tbody.getElementsByTagName('tr'));
            
            // Sort rows
            rows.sort((a, b) => {
                const aText = a.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                const bText = b.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                
                if (sortDirection[columnIndex]) {
                    return aText > bText ? 1 : -1;
                } else {
                    return aText < bText ? 1 : -1;
                }
            });
            
            // Toggle direction for next click
            sortDirection[columnIndex] = !sortDirection[columnIndex];
            
            // Clear and re-append sorted rows
            while (tbody.firstChild) {
                tbody.removeChild(tbody.firstChild);
            }
            rows.forEach(row => tbody.appendChild(row));
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const customerModal = document.getElementById('customerModal');
            const vehicleModal = document.getElementById('vehicleModal');
            const driverModal = document.getElementById('driverModal');
            const itemModal = document.getElementById('itemModal');
            
            if (event.target === customerModal) {
                closeCustomerLookup();
            } else if (event.target === vehicleModal) {
                closeVehicleLookup();
            } else if (event.target === driverModal) {
                closeDriverLookup();
            } else if (event.target === itemModal) {
                closeItemLookup();
            }
        }

        // ========== VEHICLE LOOKUP ==========
        function openVehicleLookup() {
            document.getElementById('vehicleModal').style.display = 'flex';
            document.getElementById('vehicleSearch').focus();
            document.body.classList.add('modal-open');
        }

        function closeVehicleLookup() {
            document.getElementById('vehicleModal').style.display = 'none';
            clearVehicleSearch();
            document.body.classList.remove('modal-open');
        }

        function selectVehicle(vehicleNo, description) {
            document.getElementById('vehicleInput').value = vehicleNo;
            closeVehicleLookup();
            markFormChanged();
        }

        function clearVehicleSearch() {
            document.getElementById('vehicleSearch').value = '';
            filterVehicles();
        }

        function filterVehicles() {
            const searchValue = document.getElementById('vehicleSearch').value.toLowerCase();
            const table = document.getElementById('vehicleTable');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

            for (let i = 0; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                let found = false;
                
                for (let j = 0; j < cells.length; j++) {
                    const cellText = cells[j].textContent || cells[j].innerText;
                    if (cellText.toLowerCase().indexOf(searchValue) > -1) {
                        found = true;
                        break;
                    }
                }
                
                rows[i].style.display = found ? '' : 'none';
            }
        }

        let sortVehicleDirection = [true, true];
        function sortVehicleTable(columnIndex) {
            const table = document.getElementById('vehicleTable');
            const tbody = table.getElementsByTagName('tbody')[0];
            const rows = Array.from(tbody.getElementsByTagName('tr'));
            
            rows.sort((a, b) => {
                const aText = a.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                const bText = b.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                
                if (sortVehicleDirection[columnIndex]) {
                    return aText > bText ? 1 : -1;
                } else {
                    return aText < bText ? 1 : -1;
                }
            });
            
            sortVehicleDirection[columnIndex] = !sortVehicleDirection[columnIndex];
            
            while (tbody.firstChild) {
                tbody.removeChild(tbody.firstChild);
            }
            rows.forEach(row => tbody.appendChild(row));
        }

        // ========== DRIVER LOOKUP ==========
        function openDriverLookup() {
            document.getElementById('driverModal').style.display = 'flex';
            document.getElementById('driverSearch').focus();
            document.body.classList.add('modal-open');
        }

        function closeDriverLookup() {
            document.getElementById('driverModal').style.display = 'none';
            clearDriverSearch();
            document.body.classList.remove('modal-open');
        }

        function selectDriver(id, driverName) {
            document.getElementById('driverInput').value = driverName;
            closeDriverLookup();
            markFormChanged();
        }

        function clearDriverSearch() {
            document.getElementById('driverSearch').value = '';
            filterDrivers();
        }

        function filterDrivers() {
            const searchValue = document.getElementById('driverSearch').value.toLowerCase();
            const table = document.getElementById('driverTable');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

            for (let i = 0; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                let found = false;
                
                for (let j = 0; j < cells.length; j++) {
                    const cellText = cells[j].textContent || cells[j].innerText;
                    if (cellText.toLowerCase().indexOf(searchValue) > -1) {
                        found = true;
                        break;
                    }
                }
                
                rows[i].style.display = found ? '' : 'none';
            }
        }

        let sortDriverDirection = [true, true];
        function sortDriverTable(columnIndex) {
            const table = document.getElementById('driverTable');
            const tbody = table.getElementsByTagName('tbody')[0];
            const rows = Array.from(tbody.getElementsByTagName('tr'));
            
            rows.sort((a, b) => {
                const aText = a.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                const bText = b.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                
                if (sortDriverDirection[columnIndex]) {
                    return aText > bText ? 1 : -1;
                } else {
                    return aText < bText ? 1 : -1;
                }
            });
            
            sortDriverDirection[columnIndex] = !sortDriverDirection[columnIndex];
            
            while (tbody.firstChild) {
                tbody.removeChild(tbody.firstChild);
            }
            rows.forEach(row => tbody.appendChild(row));
        }

        // ========== ITEM LOOKUP ==========
        function openItemLookup() {
            document.getElementById('itemModal').style.display = 'flex';
            document.getElementById('itemSearch').focus();
            updateSelectedCount();
            document.body.classList.add('modal-open');
        }

        function closeItemLookup() {
            document.getElementById('itemModal').style.display = 'none';
            clearItemSearch();
            // Uncheck all checkboxes
            const checkboxes = document.querySelectorAll('.item-checkbox');
            checkboxes.forEach(cb => cb.checked = false);
            document.body.classList.remove('modal-open');
        }

        function clearItemSearch() {
            document.getElementById('itemSearch').value = '';
            filterItems();
        }

        function filterItems() {
            const searchValue = document.getElementById('itemSearch').value.toLowerCase();
            const table = document.getElementById('itemSelectionTable');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

            for (let i = 0; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                let found = false;
                
                for (let j = 1; j < cells.length; j++) { // Skip checkbox column
                    const cellText = cells[j].textContent || cells[j].innerText;
                    if (cellText.toLowerCase().indexOf(searchValue) > -1) {
                        found = true;
                        break;
                    }
                }
                
                rows[i].style.display = found ? '' : 'none';
            }
        }

        function choiceAllItems() {
            const checkboxes = document.querySelectorAll('.item-checkbox');
            const visibleCheckboxes = Array.from(checkboxes).filter(cb => {
                return cb.closest('tr').style.display !== 'none';
            });
            
            const allChecked = visibleCheckboxes.every(cb => cb.checked);
            visibleCheckboxes.forEach(cb => cb.checked = !allChecked);
            updateSelectedCount();
        }

        function updateSelectedCount() {
            const checkboxes = document.querySelectorAll('.item-checkbox:checked');
            document.getElementById('selectedCount').textContent = `Selected: ${checkboxes.length} items`;
        }

        // Update count when checkbox changes
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('item-checkbox')) {
                updateSelectedCount();
            }
        });

        let sortItemDirection = [true, true, true, true, true];
        function sortItemTable(columnIndex) {
            const table = document.getElementById('itemSelectionTable');
            const tbody = table.getElementsByTagName('tbody')[0];
            const rows = Array.from(tbody.getElementsByTagName('tr'));
            
            rows.sort((a, b) => {
                const aText = a.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                const bText = b.getElementsByTagName('td')[columnIndex].textContent.trim().toLowerCase();
                
                if (sortItemDirection[columnIndex]) {
                    return aText > bText ? 1 : -1;
                } else {
                    return aText < bText ? 1 : -1;
                }
            });
            
            sortItemDirection[columnIndex] = !sortItemDirection[columnIndex];
            
            while (tbody.firstChild) {
                tbody.removeChild(tbody.firstChild);
            }
            rows.forEach(row => tbody.appendChild(row));
        }

        // Add new row to item table
        function addNewRow(button) {
            openItemLookup();
        }

        // Delete row from item table
        async function deleteRow(button) {
            const confirmed = await customConfirm(
                'Are you sure you want to <strong>delete this row</strong>?',
                '🗑️ Delete Row'
            );
            if (confirmed) {
                button.closest('tr').remove();
                markFormChanged();
            }
        }

        async function addSelectedItems() {
            const checkboxes = document.querySelectorAll('.item-checkbox:checked');
            if (checkboxes.length === 0) {
                await customAlert('Please select at least <strong>one item</strong>!', '⚠️ No Item Selected');
                return;
            }

            const tbody = document.getElementById('itemTableBody');

            checkboxes.forEach((checkbox) => {
                const itemCode = checkbox.dataset.itemcode;
                const itemName = checkbox.dataset.itemname;
                const docPo = checkbox.dataset.docpo || '';

                const newRow = tbody.insertRow();
                newRow.innerHTML = `
                    <td><button class="btn-icon-table" onclick="addNewRow(this)" title="Add Row">📋</button></td>
                    <td><button class="btn-icon-table delete-btn" onclick="deleteRow(this)" title="Delete Row">🗑️</button></td>
                    <td><input type="checkbox" style="cursor: pointer;"></td>
                    <td><input type="text" class="table-input" value="" placeholder="Job Order"></td>
                    <td>${itemCode}</td>
                    <td>${itemCode}</td>
                    <td>${itemName}</td>
                    <td>--</td>
                    <td class="text-right"><input type="number" class="table-input" value="1.00" step="0.01" style="text-align: right; width: 80px;"></td>
                    <td>Pcs</td>
                    <td><input type="text" class="table-input" placeholder="-" style="width: 120px;"></td>
                    <td><input type="text" class="table-input" value="${docPo}" style="width: 100px;"></td>
                `;
            });

            closeItemLookup();
            markFormChanged();
            await customAlert(
                `<strong>${checkboxes.length} item(s)</strong> added successfully! ✅`,
                '✅ Items Added'
            );
        }

        async function removeItem(button) {
            const confirmed = await customConfirm(
                'Remove this item?',
                '🗑️ Remove Item'
            );
            if (confirmed) {
                const row = button.closest('tr');
                row.remove();
                markFormChanged();
            }
        }

        function exportItemsExcel() {
            alert('Exporting items to Excel...\n(Simulasi Export Data)');
        }
    </script>
</body>
</html>