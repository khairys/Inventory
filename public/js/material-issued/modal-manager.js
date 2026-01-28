/**
 * Material Issued - Modal Manager Module
 * 
 * Handles all lookup modals:
 * - Ship To (Business Partners)
 * - Vehicles
 * - Drivers
 * - Stock RM (Items)
 */

import { log, warn } from './config.js';
import { searchShipTo, searchVehicles, searchDrivers, searchStock } from './api.js';
import { addItemRow } from './table-manager.js';

// ================================
// SHIP TO LOOKUP MODAL
// ================================

let sortDirection = { shipto: [true, true, true], vehicle: [true, true], driver: [true, true], stock: [true, true, true, true] };

/**
 * Open Ship To lookup modal
 */
export async function openCustomerLookup() {
    const modal = document.getElementById('customerModal');
    const searchInput = document.getElementById('customerSearch');
    
    if (!modal || !searchInput) {
        warn('Customer modal elements not found');
        return;
    }
    
    modal.style.display = 'flex';
    searchInput.focus();
    document.body.classList.add('modal-open');
    
    // Load initial data
    await loadShipToData();
    log('Customer lookup modal opened');
}

/**
 * Load Ship To data
 */
async function loadShipToData(search = '') {
    try {
        const data = await searchShipTo(search);
        const tbody = document.getElementById('customerTableBody');
        
        if (!tbody) return;
        
        tbody.innerHTML = '';
        
        if (data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="3" style="text-align: center; padding: 20px; color: #6b7280;">No data found</td></tr>';
            return;
        }
        
        data.forEach(customer => {
            const row = tbody.insertRow();
            row.onclick = () => selectCustomer(customer.Name, customer.AddShipTo || '');
            row.style.cursor = 'pointer';
            row.className = 'hover:bg-gray-50';
            row.innerHTML = `
                <td class="px-3 py-2 border-b">${customer.Name || ''}</td>
                <td class="px-3 py-2 border-b">${customer.BP_Code || ''}</td>
                <td class="px-3 py-2 border-b">${customer.AddShipTo || ''}</td>
            `;
        });
        
        log('Ship to data loaded:', data.length);
    } catch (error) {
        console.error('Error loading ship to data:', error);
    }
}

/**
 * Close Ship To lookup modal
 */
export function closeCustomerLookup() {
    const modal = document.getElementById('customerModal');
    const searchInput = document.getElementById('customerSearch');
    
    if (modal) modal.style.display = 'none';
    if (searchInput) searchInput.value = '';
    document.body.classList.remove('modal-open');
    
    log('Customer lookup modal closed');
}

/**
 * Select customer from modal
 */
function selectCustomer(name, address) {
    const shipToInput = document.getElementById('shipToInput');
    if (shipToInput) {
        shipToInput.value = name;
    }
    
    closeCustomerLookup();
    
    // Mark form as changed
    if (window.markFormChanged) {
        window.markFormChanged();
    }
    
    log('Customer selected:', name);
}

/**
 * Filter customers
 */
export async function filterCustomers() {
    const searchInput = document.getElementById('customerSearch');
    const searchValue = searchInput?.value || '';
    await loadShipToData(searchValue);
}

/**
 * Sort customer table
 */
export function sortCustomerTable(columnIndex) {
    const table = document.getElementById('customerTable');
    if (!table) return;
    
    const tbody = table.getElementsByTagName('tbody')[0];
    const rows = Array.from(tbody.getElementsByTagName('tr'));
    
    // Skip if no data rows
    if (rows.length === 0 || rows[0].cells.length === 1) return;
    
    rows.sort((a, b) => {
        const aText = a.getElementsByTagName('td')[columnIndex]?.textContent.trim().toLowerCase() || '';
        const bText = b.getElementsByTagName('td')[columnIndex]?.textContent.trim().toLowerCase() || '';
        
        if (sortDirection.shipto[columnIndex]) {
            return aText > bText ? 1 : -1;
        } else {
            return aText < bText ? 1 : -1;
        }
    });
    
    sortDirection.shipto[columnIndex] = !sortDirection.shipto[columnIndex];
    
    tbody.innerHTML = '';
    rows.forEach(row => tbody.appendChild(row));
}

// Make functions global for onclick handlers
window.openCustomerLookup = openCustomerLookup;
window.closeCustomerLookup = closeCustomerLookup;
window.filterCustomers = filterCustomers;
window.sortTable = sortCustomerTable; // Legacy name from original code

// ================================
// VEHICLE LOOKUP MODAL
// ================================

/**
 * Open Vehicle lookup modal
 */
export async function openVehicleLookup() {
    const modal = document.getElementById('vehicleModal');
    const searchInput = document.getElementById('vehicleSearch');
    
    if (!modal || !searchInput) {
        warn('Vehicle modal elements not found');
        return;
    }
    
    modal.style.display = 'flex';
    searchInput.focus();
    document.body.classList.add('modal-open');
    
    await loadVehicleData();
    log('Vehicle lookup modal opened');
}

/**
 * Load Vehicle data
 */
async function loadVehicleData(search = '') {
    try {
        const data = await searchVehicles(search);
        const tbody = document.getElementById('vehicleTableBody');
        
        if (!tbody) return;
        
        tbody.innerHTML = '';
        
        if (data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="2" style="text-align: center; padding: 20px; color: #6b7280;">No data found</td></tr>';
            return;
        }
        
        data.forEach(vehicle => {
            const row = tbody.insertRow();
            row.onclick = () => selectVehicle(vehicle.VehicleNo, vehicle.VehicleNo);
            row.style.cursor = 'pointer';
            row.className = 'hover:bg-gray-50';
            row.innerHTML = `
                <td class="px-3 py-2 border-b">${vehicle.VehicleNo || ''}</td>
                <td class="px-3 py-2 border-b">${vehicle.VehicleNo || ''}</td>
            `;
        });
        
        log('Vehicle data loaded:', data.length);
    } catch (error) {
        console.error('Error loading vehicle data:', error);
    }
}

/**
 * Close Vehicle lookup modal
 */
export function closeVehicleLookup() {
    const modal = document.getElementById('vehicleModal');
    const searchInput = document.getElementById('vehicleSearch');
    
    if (modal) modal.style.display = 'none';
    if (searchInput) searchInput.value = '';
    document.body.classList.remove('modal-open');
    
    log('Vehicle lookup modal closed');
}

/**
 * Select vehicle from modal
 */
function selectVehicle(vehicleNo, description) {
    const vehicleInput = document.getElementById('vehicleInput');
    if (vehicleInput) {
        vehicleInput.value = vehicleNo;
    }
    
    closeVehicleLookup();
    
    if (window.markFormChanged) {
        window.markFormChanged();
    }
    
    log('Vehicle selected:', vehicleNo);
}

/**
 * Filter vehicles
 */
export async function filterVehicles() {
    const searchInput = document.getElementById('vehicleSearch');
    const searchValue = searchInput?.value || '';
    await loadVehicleData(searchValue);
}

/**
 * Sort vehicle table
 */
export function sortVehicleTable(columnIndex) {
    const table = document.getElementById('vehicleTable');
    if (!table) return;
    
    const tbody = table.getElementsByTagName('tbody')[0];
    const rows = Array.from(tbody.getElementsByTagName('tr'));
    
    if (rows.length === 0 || rows[0].cells.length === 1) return;
    
    rows.sort((a, b) => {
        const aText = a.getElementsByTagName('td')[columnIndex]?.textContent.trim().toLowerCase() || '';
        const bText = b.getElementsByTagName('td')[columnIndex]?.textContent.trim().toLowerCase() || '';
        
        if (sortDirection.vehicle[columnIndex]) {
            return aText > bText ? 1 : -1;
        } else {
            return aText < bText ? 1 : -1;
        }
    });
    
    sortDirection.vehicle[columnIndex] = !sortDirection.vehicle[columnIndex];
    
    tbody.innerHTML = '';
    rows.forEach(row => tbody.appendChild(row));
}

// Make functions global
window.openVehicleLookup = openVehicleLookup;
window.closeVehicleLookup = closeVehicleLookup;
window.filterVehicles = filterVehicles;
window.sortVehicleTable = sortVehicleTable;

// ================================
// DRIVER LOOKUP MODAL
// ================================

/**
 * Open Driver lookup modal
 */
export async function openDriverLookup() {
    const modal = document.getElementById('driverModal');
    const searchInput = document.getElementById('driverSearch');
    
    if (!modal || !searchInput) {
        warn('Driver modal elements not found');
        return;
    }
    
    modal.style.display = 'flex';
    searchInput.focus();
    document.body.classList.add('modal-open');
    
    await loadDriverData();
    log('Driver lookup modal opened');
}

/**
 * Load Driver data
 */
async function loadDriverData(search = '') {
    try {
        const data = await searchDrivers(search);
        const tbody = document.getElementById('driverTableBody');
        
        if (!tbody) return;
        
        tbody.innerHTML = '';
        
        if (data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="2" style="text-align: center; padding: 20px; color: #6b7280;">No data found</td></tr>';
            return;
        }
        
        data.forEach(driver => {
            const row = tbody.insertRow();
            row.onclick = () => selectDriver(driver.EmployeeNo, driver.FullName);
            row.style.cursor = 'pointer';
            row.className = 'hover:bg-gray-50';
            row.innerHTML = `
                <td class="px-3 py-2 border-b">${driver.EmployeeNo || ''}</td>
                <td class="px-3 py-2 border-b">${driver.FullName || ''}</td>
            `;
        });
        
        log('Driver data loaded:', data.length);
    } catch (error) {
        console.error('Error loading driver data:', error);
    }
}

/**
 * Close Driver lookup modal
 */
export function closeDriverLookup() {
    const modal = document.getElementById('driverModal');
    const searchInput = document.getElementById('driverSearch');
    
    if (modal) modal.style.display = 'none';
    if (searchInput) searchInput.value = '';
    document.body.classList.remove('modal-open');
    
    log('Driver lookup modal closed');
}

/**
 * Select driver from modal
 */
function selectDriver(id, driverName) {
    const driverInput = document.getElementById('driverInput');
    if (driverInput) {
        driverInput.value = driverName;
    }
    
    closeDriverLookup();
    
    if (window.markFormChanged) {
        window.markFormChanged();
    }
    
    log('Driver selected:', driverName);
}

/**
 * Filter drivers
 */
export async function filterDrivers() {
    const searchInput = document.getElementById('driverSearch');
    const searchValue = searchInput?.value || '';
    await loadDriverData(searchValue);
}

/**
 * Sort driver table
 */
export function sortDriverTable(columnIndex) {
    const table = document.getElementById('driverTable');
    if (!table) return;
    
    const tbody = table.getElementsByTagName('tbody')[0];
    const rows = Array.from(tbody.getElementsByTagName('tr'));
    
    if (rows.length === 0 || rows[0].cells.length === 1) return;
    
    rows.sort((a, b) => {
        const aText = a.getElementsByTagName('td')[columnIndex]?.textContent.trim().toLowerCase() || '';
        const bText = b.getElementsByTagName('td')[columnIndex]?.textContent.trim().toLowerCase() || '';
        
        if (sortDirection.driver[columnIndex]) {
            return aText > bText ? 1 : -1;
        } else {
            return aText < bText ? 1 : -1;
        }
    });
    
    sortDirection.driver[columnIndex] = !sortDirection.driver[columnIndex];
    
    tbody.innerHTML = '';
    rows.forEach(row => tbody.appendChild(row));
}

// Make functions global
window.openDriverLookup = openDriverLookup;
window.closeDriverLookup = closeDriverLookup;
window.filterDrivers = filterDrivers;
window.sortDriverTable = sortDriverTable;

// ================================
// STOCK RM LOOKUP MODAL
// ================================

/**
 * Open Stock RM lookup modal
 */
export async function openStockRMLookup() {
    const modal = document.getElementById('itemModal');
    const searchInput = document.getElementById('itemSearch');
    
    if (!modal || !searchInput) {
        warn('Stock RM modal elements not found');
        return;
    }
    
    modal.style.display = 'flex';
    searchInput.focus();
    document.body.classList.add('modal-open');
    
    await loadStockRMData();
    log('Stock RM lookup modal opened');
}

/**
 * Load Stock RM data
 */
async function loadStockRMData(search = '') {
    try {
        const data = await searchStock(search);
        const tbody = document.getElementById('itemTableBody');
        
        if (!tbody) return;
        
        tbody.innerHTML = '';
        
        if (data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" style="text-align: center; padding: 20px; color: #6b7280;">No data found</td></tr>';
            return;
        }
        
        data.forEach(item => {
            const row = tbody.insertRow();
            row.onclick = () => selectStockItem(item);
            row.style.cursor = 'pointer';
            row.className = 'hover:bg-gray-50';
            row.innerHTML = `
                <td class="px-3 py-2 border-b text-center">
                    <span class="text-blue-600 font-medium">${item.ItemCode || ''}</span>
                </td>
                <td class="px-3 py-2 border-b">${item.ItemName || ''}</td>
                <td class="px-3 py-2 border-b text-center">${item.Brand || '--'}</td>
                <td class="px-3 py-2 border-b text-right">
                    <span class="text-green-600 font-medium">${item.TotalStock || 0}</span>
                </td>
            `;
        });
        
        log('Stock RM data loaded:', data.length);
    } catch (error) {
        console.error('Error loading stock RM data:', error);
    }
}

/**
 * Close Stock RM lookup modal
 */
export function closeItemLookup() {
    const modal = document.getElementById('itemModal');
    const searchInput = document.getElementById('itemSearch');
    
    if (modal) modal.style.display = 'none';
    if (searchInput) searchInput.value = '';
    document.body.classList.remove('modal-open');
    
    log('Stock RM lookup modal closed');
}

/**
 * Select stock item from modal
 */
function selectStockItem(item) {
    // Add item to table
    addItemRow({
        ItemCode: item.ItemCode,
        ItemName: item.ItemName,
        Brand: item.Brand,
        Qty: 0,
        QtyOut: 0,
        UnitContent: item.Uom || 'Pcs',
        Uom: item.Uom || 'Pcs',
        UomOut: item.UomId || 1,
        UomId: item.UomId || 1,
        LineRemark: '',
        Remark: ''
    });
    
    closeItemLookup();
    
    if (window.markFormChanged) {
        window.markFormChanged();
    }
    
    log('Stock item selected:', item.ItemCode);
}

/**
 * Filter stock items
 */
export async function filterItems() {
    const searchInput = document.getElementById('itemSearch');
    const searchValue = searchInput?.value || '';
    await loadStockRMData(searchValue);
}

/**
 * Sort stock table
 */
export function sortItemTable(columnIndex) {
    const table = document.getElementById('itemTable');
    if (!table) return;
    
    const tbody = table.getElementsByTagName('tbody')[0];
    const rows = Array.from(tbody.getElementsByTagName('tr'));
    
    if (rows.length === 0 || rows[0].cells.length === 1) return;
    
    rows.sort((a, b) => {
        const aText = a.getElementsByTagName('td')[columnIndex]?.textContent.trim().toLowerCase() || '';
        const bText = b.getElementsByTagName('td')[columnIndex]?.textContent.trim().toLowerCase() || '';
        
        if (sortDirection.stock[columnIndex]) {
            return aText > bText ? 1 : -1;
        } else {
            return aText < bText ? 1 : -1;
        }
    });
    
    sortDirection.stock[columnIndex] = !sortDirection.stock[columnIndex];
    
    tbody.innerHTML = '';
    rows.forEach(row => tbody.appendChild(row));
}

// Make functions global
window.openStockRMLookup = openStockRMLookup;
window.closeItemLookup = closeItemLookup;
window.filterItems = filterItems;
window.sortItemTable = sortItemTable;

// ================================
// GLOBAL MODAL CLICK HANDLER
// ================================

/**
 * Close modal when clicking outside
 */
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
};

export default {
    openCustomerLookup,
    closeCustomerLookup,
    filterCustomers,
    sortCustomerTable,
    openVehicleLookup,
    closeVehicleLookup,
    filterVehicles,
    sortVehicleTable,
    openDriverLookup,
    closeDriverLookup,
    filterDrivers,
    sortDriverTable,
    openStockRMLookup,
    closeItemLookup,
    filterItems,
    sortItemTable
};
