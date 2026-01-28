/**
 * Material Received - Transaction Log Modal Module
 * View and search transaction history
 */

let transactionLogData = [];

/**
 * Show Transaction Log Modal
 */
async function showTransactionLog(trxUid, docNo) {
    console.log('📊 Opening transaction log modal', { trxUid, docNo });

    try {
        document.getElementById('transactionLogModal').style.display = 'flex';
        document.body.classList.add('modal-open');

        const tbody = document.getElementById('transactionLogBody');
        tbody.innerHTML = `
            <tr>
                <td colspan="3" class="px-4 py-8 text-center text-gray-400">
                    <svg class="w-8 h-8 mx-auto mb-2 text-gray-300 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Loading transaction log...
                </td>
            </tr>
        `;

        const url = window.APP_ROUTES.materialReceivedTransactionLog.replace('__ID__', trxUid);
        console.log('🔗 Fetching from:', url);

        const response = await fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json'
            }
        });

        const result = await response.json();

        if (!result.success) {
            throw new Error(result.message || 'Failed to fetch transaction log');
        }

        console.log('✅ Transaction log loaded', result.data);
        transactionLogData = result.data;

        populateTransactionLog(transactionLogData);

    } catch (error) {
        console.error('❌ Error loading transaction log:', error);
        document.getElementById('transactionLogBody').innerHTML = `
            <tr>
                <td colspan="3" class="px-4 py-8 text-center text-red-600">
                    <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    ${error.message || 'Failed to load transaction log'}
                </td>
            </tr>
        `;
    }
}

/**
 * Populate Transaction Log Table
 */
function populateTransactionLog(data) {
    const tbody = document.getElementById('transactionLogBody');

    if (!data || data.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="3" class="px-4 py-8 text-center text-gray-400">
                    <svg class="w-8 h-8 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    No transaction log found
                </td>
            </tr>
        `;
        return;
    }

    tbody.innerHTML = data.map((log, index) => `
        <tr class="hover:bg-gray-50 transition-colors" data-index="${index}">
            <td class="px-3 py-2 text-left text-gray-700">${log.ActionWhat || '-'}</td>
            <td class="px-3 py-2 text-center text-gray-700">${log.ActionDate || '-'}</td>
            <td class="px-3 py-2 text-center text-gray-700">${log.ActionBy || '-'}</td>
        </tr>
    `).join('');
}

/**
 * Search Transaction Log
 */
function searchTransactionLog() {
    const searchTerm = document.getElementById('logSearchInput').value.toLowerCase().trim();
    
    if (!searchTerm) {
        populateTransactionLog(transactionLogData);
        return;
    }

    console.log('🔍 Searching transaction log:', searchTerm);

    const filtered = transactionLogData.filter(log => {
        return (
            (log.ActionWhat || '').toLowerCase().includes(searchTerm) ||
            (log.ActionDate || '').toLowerCase().includes(searchTerm) ||
            (log.ActionBy || '').toLowerCase().includes(searchTerm)
        );
    });

    populateTransactionLog(filtered);

    setTimeout(() => {
        document.querySelectorAll('#transactionLogBody tr').forEach(row => {
            row.classList.add('highlight');
        });
    }, 100);
}

/**
 * Clear Log Search
 */
function clearLogSearch() {
    document.getElementById('logSearchInput').value = '';
    populateTransactionLog(transactionLogData);
}

/**
 * Close Transaction Log Modal
 */
function closeTransactionLogModal() {
    document.getElementById('transactionLogModal').style.display = 'none';
    document.body.classList.remove('modal-open');
    document.getElementById('logSearchInput').value = '';
    transactionLogData = [];
}

// Export to global scope
window.showTransactionLog = showTransactionLog;
window.populateTransactionLog = populateTransactionLog;
window.searchTransactionLog = searchTransactionLog;
window.clearLogSearch = clearLogSearch;
window.closeTransactionLogModal = closeTransactionLogModal;
