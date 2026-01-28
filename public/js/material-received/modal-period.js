/**
 * Material Received - Period Modal Module
 * Period selection and management
 */

let allPeriods = [];
let selectedPeriod = null;
let currentSortColumn = 'PeriodCode';
let currentSortOrder = 'DESC';

/**
 * Open Period Modal
 */
async function openPeriodModal() {
    document.getElementById('periodModal').style.display = 'flex';
    await loadPeriods();
}

/**
 * Load Periods from Backend
 */
async function loadPeriods(sortBy = null, sortOrder = null) {
    if (sortBy) currentSortColumn = sortBy;
    if (sortOrder) currentSortOrder = sortOrder;
    
    const tbody = document.getElementById('periodTableBody');
    tbody.innerHTML = '<tr><td colspan="3" class="px-4 py-4 text-center text-gray-400">Loading...</td></tr>';
    
    try {
        const url = `${window.APP_ROUTES.materialReceivedPeriods}?sort_by=${currentSortColumn}&sort_order=${currentSortOrder}`;
        console.log('Loading periods from:', url);
        
        const response = await fetch(url, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        
        const data = await response.json();
        console.log('Periods data:', data);
        
        if (data.success && data.periods && data.periods.length > 0) {
            allPeriods = data.periods;
            displayPeriods(allPeriods);
        } else if (data.success && data.periods && data.periods.length === 0) {
            tbody.innerHTML = '<tr><td colspan="3" class="px-4 py-8 text-center text-gray-400">No periods found</td></tr>';
        } else {
            tbody.innerHTML = `<tr><td colspan="3" class="px-4 py-8 text-center text-red-500">Error: ${data.message || 'Unknown error'}</td></tr>`;
        }
    } catch (error) {
        console.error('Error loading periods:', error);
        tbody.innerHTML = `<tr><td colspan="3" class="px-4 py-8 text-center text-red-500">Error: ${error.message}</td></tr>`;
    }
}

/**
 * Sort Periods by Column
 */
function sortPeriods(column) {
    if (currentSortColumn === column) {
        currentSortOrder = currentSortOrder === 'DESC' ? 'ASC' : 'DESC';
    } else {
        currentSortOrder = 'DESC';
    }
    
    document.querySelectorAll('.sort-indicator').forEach(indicator => {
        const col = indicator.getAttribute('data-column');
        if (col === column) {
            indicator.textContent = currentSortOrder === 'DESC' ? '↓' : '↑';
        } else {
            indicator.textContent = '↕';
        }
    });
    
    loadPeriods(column, currentSortOrder);
}

/**
 * Display Periods in Table
 */
function displayPeriods(periods) {
    const tbody = document.getElementById('periodTableBody');
    const currentPeriod = window.APP_DATA.currentPeriode;
    tbody.innerHTML = '';
    
    if (!periods || periods.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="3" class="px-4 py-12 text-center">
                    <div class="flex flex-col items-center gap-3">
                        <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                        <span class="text-gray-400 text-sm">No periods found</span>
                    </div>
                </td>
            </tr>
        `;
        return;
    }
    
    periods.forEach((period, index) => {
        const row = document.createElement('tr');
        const isCurrentPeriod = period.PeriodCode == currentPeriod;
        
        row.className = isCurrentPeriod 
            ? 'selected-period cursor-pointer transition-all' 
            : 'cursor-pointer transition-all hover:shadow-sm';
        row.onclick = () => selectPeriod(period);
        
        const isPosted = period.Posted === 1 || period.Posted === '1' || period.Posted === true || period.Posted === 'Yes';
        
        row.innerHTML = `
            <td class="px-4 py-3 text-sm border-r border-gray-100">
                <div class="flex items-center gap-2">
                    ${isCurrentPeriod ? '<span class="w-1.5 h-1.5 bg-blue-600 rounded-full animate-pulse"></span>' : ''}
                    <span class="${isCurrentPeriod ? 'font-semibold text-blue-700' : 'text-gray-700'}">${period.JournalPeriod || ''}</span>
                </div>
            </td>
            <td class="px-4 py-3 text-sm border-r border-gray-100">
                <span class="${isCurrentPeriod ? 'font-semibold text-blue-700' : 'text-gray-700'}">${period.PeriodCode || ''}</span>
            </td>
            <td class="px-4 py-3 text-sm text-center">
                ${isPosted 
                    ? '<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700"><svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>Posted</span>' 
                    : '<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-500">-</span>'}
            </td>
        `;
        tbody.appendChild(row);
    });
}

/**
 * Search Periods
 */
function searchPeriods() {
    const searchText = document.getElementById('periodSearch').value.toLowerCase();
    
    if (!searchText) {
        displayPeriods(allPeriods);
        return;
    }
    
    const filtered = allPeriods.filter(period => {
        return (period.JournalPeriod && period.JournalPeriod.toLowerCase().includes(searchText)) ||
               (period.PeriodCode && period.PeriodCode.toString().includes(searchText));
    });
    
    displayPeriods(filtered);
}

/**
 * Clear Period Search
 */
function clearPeriodSearch() {
    document.getElementById('periodSearch').value = '';
    displayPeriods(allPeriods);
}

/**
 * Select Period
 */
function selectPeriod(period) {
    selectedPeriod = period;
    
    showConfirmModal(
        'Change Period',
        `Change period to ${period.JournalPeriod} (${period.PeriodCode})?`,
        () => {
            savePeriodChange(period);
        }
    );
}

/**
 * Save Period Change to Backend
 */
async function savePeriodChange(period) {
    try {
        console.log('Saving period:', period.PeriodCode, period.JournalPeriod);
        
        const response = await fetch(window.APP_ROUTES.materialReceivedSavePeriod, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                period_code: period.PeriodCode,
                journal_period: period.JournalPeriod
            })
        });
        
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        
        const data = await response.json();
        console.log('Save period response:', data);
        
        if (data.success) {
            closePeriodModal();
            
            // Show loading overlay
            const overlay = document.createElement('div');
            overlay.id = 'period-loading-overlay';
            overlay.className = 'fixed inset-0 bg-black bg-opacity-75 z-[100] flex items-center justify-center';
            overlay.innerHTML = `
                <div class="bg-white rounded-xl shadow-2xl p-8 max-w-md text-center">
                    <div class="flex justify-center mb-4">
                        <svg class="animate-spin h-16 w-16 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Changing Period...</h3>
                    <p class="text-gray-600 mb-1">Loading data for <strong class="text-blue-600">${period.JournalPeriod}</strong></p>
                    <p class="text-sm text-gray-500">Period Code: ${period.PeriodCode}</p>
                </div>
            `;
            document.body.appendChild(overlay);
            
            setTimeout(() => {
                console.log('Reloading page with new period:', period.PeriodCode);
                window.location.href = window.APP_ROUTES.materialReceivedIndex;
            }, 800);
        } else {
            alert('Failed to save period: ' + (data.message || 'Unknown error'));
        }
    } catch (error) {
        console.error('Error saving period:', error);
        alert('Error saving period: ' + error.message);
    }
}

/**
 * Close Period Modal
 */
function closePeriodModal() {
    document.getElementById('periodModal').style.display = 'none';
}

// Export to global scope
window.openPeriodModal = openPeriodModal;
window.closePeriodModal = closePeriodModal;
window.loadPeriods = loadPeriods;
window.sortPeriods = sortPeriods;
window.displayPeriods = displayPeriods;
window.searchPeriods = searchPeriods;
window.clearPeriodSearch = clearPeriodSearch;
window.selectPeriod = selectPeriod;
window.savePeriodChange = savePeriodChange;
