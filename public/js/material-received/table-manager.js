/**
 * Material Received - Table Manager Module
 * 
 * Handles DataTable operations: initialization, refresh, row operations
 * 
 * @module table-manager
 */

import { TABLE_CONFIG, STATUS_LABELS, STATUS_COLORS } from './config.js';
import { formatDate, formatDateTime, formatNumber } from './ui-helpers.js';

let dataTable = null;
let selectedRow = null;

/**
 * Initialize DataTable
 */
export function initializeDataTable() {
    if ($.fn.DataTable.isDataTable('#receivedTable')) {
        $('#receivedTable').DataTable().destroy();
    }

    dataTable = $('#receivedTable').DataTable({
        ...TABLE_CONFIG,
        order: [[1, 'desc']], // Sort by date descending
        columnDefs: [
            { orderable: false, targets: [0, -1] }, // Disable sorting on checkbox and actions
            { className: 'text-center', targets: [0, -1] }
        ]
    });

    // Row selection handler
    $('#receivedTable tbody').on('click', 'tr', function(e) {
        if ($(e.target).closest('.action-menu, input[type="checkbox"]').length) {
            return; // Ignore clicks on action menu or checkbox
        }

        if ($(this).hasClass('selected-row')) {
            $(this).removeClass('selected-row');
            selectedRow = null;
        } else {
            $('#receivedTable tbody tr').removeClass('selected-row');
            $(this).addClass('selected-row');
            selectedRow = this;
        }
    });

    return dataTable;
}

/**
 * Refresh table data
 */
export function refreshTable() {
    if (dataTable) {
        dataTable.ajax.reload(null, false); // Keep current page
    }
}

/**
 * Add row to table
 */
export function addTableRow(document) {
    const row = createRowHtml(document);
    if (dataTable) {
        dataTable.row.add($(row)).draw(false);
    }
}

/**
 * Update table row
 */
export function updateTableRow(trxUid, document) {
    if (!dataTable) return;

    const row = dataTable.row(`[data-trx-uid="${trxUid}"]`);
    if (row.length) {
        const rowHtml = createRowHtml(document);
        row.data($(rowHtml).children()).draw(false);
    }
}

/**
 * Remove table row
 */
export function removeTableRow(trxUid) {
    if (!dataTable) return;

    const row = dataTable.row(`[data-trx-uid="${trxUid}"]`);
    if (row.length) {
        row.remove().draw(false);
    }
}

/**
 * Get selected row data
 */
export function getSelectedRow() {
    if (!selectedRow) return null;

    return {
        element: selectedRow,
        trxUid: $(selectedRow).data('trx-uid'),
        docNo: $(selectedRow).data('doc-no'),
        status: $(selectedRow).data('status')
    };
}

/**
 * Clear row selection
 */
export function clearSelection() {
    $('#receivedTable tbody tr').removeClass('selected-row');
    selectedRow = null;
}

/**
 * Create row HTML
 */
function createRowHtml(doc) {
    const statusClass = STATUS_COLORS[doc.LastDocStatus] || 'bg-gray-100 text-gray-800';
    const statusLabel = STATUS_LABELS[doc.LastDocStatus] || 'Unknown';

    return `
        <tr class="row-selectable" data-trx-uid="${doc.TRX_UID}" data-doc-no="${doc.DocNo}" data-status="${doc.LastDocStatus}">
            <td>
                <input type="checkbox" class="rounded border-gray-300">
            </td>
            <td>${formatDate(doc.TRX_Date)}</td>
            <td><strong>${doc.DocNo}</strong></td>
            <td>${doc.RefNumber || '-'}</td>
            <td>${doc.DeptFromName || '-'}</td>
            <td>${doc.DeptToName || 'OFFICE'}</td>
            <td>${doc.BPName || '-'}</td>
            <td>
                <span class="px-2 py-1 text-xs font-semibold rounded ${statusClass}">
                    ${statusLabel}
                </span>
            </td>
            <td>
                <div class="flex items-center justify-center gap-1">
                    <button onclick="window.viewDocument('${doc.DocNo}')" 
                            class="text-blue-600 hover:text-blue-800" title="View">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button onclick="window.editDocument('${doc.TRX_UID}')" 
                            class="text-yellow-600 hover:text-yellow-800" title="Edit">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button onclick="window.deleteDocument('${doc.TRX_UID}')" 
                            class="text-red-600 hover:text-red-800" title="Delete">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `;
}

/**
 * Filter table by status
 */
export function filterByStatus(status) {
    if (!dataTable) return;

    if (status === 'all') {
        dataTable.search('').draw();
    } else {
        dataTable.search(STATUS_LABELS[status]).draw();
    }
}

/**
 * Export table data
 */
export function exportTableData(format = 'excel') {
    if (format === 'excel') {
        // Trigger backend export
        const filters = {
            search: dataTable ? dataTable.search() : '',
            date_from: $('#dateFrom').val(),
            date_to: $('#dateTo').val()
        };
        
        window.exportToExcel(filters);
    }
}

export default {
    initializeDataTable,
    refreshTable,
    addTableRow,
    updateTableRow,
    removeTableRow,
    getSelectedRow,
    clearSelection,
    filterByStatus,
    exportTableData
};
