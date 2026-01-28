
// ========== DYNAMIC ACTION BUTTONS ==========

/**
 * Load available actions dari server berdasarkan document status
 * @param {number} docStatus - Status dokumen (1=Draft, 2=Verified, 3=Printed)
 * @param {string} trxUid - TRX_UID dokumen
 */
async function loadAvailableActions(docStatus, trxUid) {
    try {
        console.log('🔍 Loading available actions...', { docStatus, trxUid });
        
        const response = await fetch(
            `${window.APP_ROUTES.materialReceivedAvailableActions}?doc_status=${docStatus}&trx_uid=${trxUid || ''}`
        );
        const data = await response.json();
        
        if (data.success) {
            console.log('✅ Available actions loaded:', data.actions);
            
            // Update button states berdasarkan actions
            data.actions.forEach(action => {
                updateActionButton(action);
            });
            
            // Show/hide specific buttons
            updateButtonVisibility(data.actions);
            
        } else {
            console.error('❌ Failed to load actions:', data.message);
        }
        
    } catch (error) {
        console.error('❌ Error loading available actions:', error);
    }
}

/**
 * Update single action button state
 * @param {Object} action - Action object dari server
 */
function updateActionButton(action) {
    const btnMap = {
        'ADD': 'btnNew',
        'EDIT': 'btnEdit',
        'DELETE': 'btnDelete',
        'APPROVE': 'btnApprove',
        'PRINT': 'btnPrint',
        'VIEW': 'btnView'
    };
    
    const buttonId = btnMap[action.name];
    if (!buttonId) return;
    
    // Try desktop and mobile versions
    const desktopBtn = document.getElementById(buttonId + 'Desktop');
    const mobileBtn = document.getElementById(buttonId + 'Mobile');
    const genericBtn = document.getElementById(buttonId);
    
    [desktopBtn, mobileBtn, genericBtn].forEach(btn => {
        if (btn) {
            btn.disabled = !action.enabled;
            
            // Update visual style
            if (action.enabled) {
                btn.classList.remove('opacity-50', 'cursor-not-allowed', 'bg-gray-400');
            } else {
                btn.classList.add('opacity-50', 'cursor-not-allowed');
            }
        }
    });
}

/**
 * Update button visibility berdasarkan actions
 * @param {Array} actions - Array of action objects
 */
function updateButtonVisibility(actions) {
    // Cek apakah APPROVE action ada dan enabled
    const approveAction = actions.find(a => a.name === 'APPROVE');
    const btnApprove = document.getElementById('btnApprove');
    
    if (btnApprove) {
        if (approveAction && approveAction.enabled) {
            btnApprove.style.display = 'flex';
        } else {
            btnApprove.style.display = 'none';
        }
    }
}

/**
 * Call loadAvailableActions saat document loaded
 * Tambahkan di fungsi populateForm() atau openDetail()
 */
function onDocumentLoaded(document) {
    // ... existing code ...
    
    // Load available actions
    const docStatus = document.LastDocStatus || document.DataStatus || 1;
    const trxUid = document.TRX_UID || '';
    loadAvailableActions(docStatus, trxUid);
}


// ========== APPROVE FUNCTIONALITY ==========

/**
 * Approve dokumen Material Received (khusus antar gudang)
 */
async function approveDocument() {
    if (!currentDocument || !currentDocument.TRX_UID) {
        await customAlert('No document selected', 'Error');
        return;
    }
    
    // Cek apakah dokumen antar gudang
    if (!currentDocument.DeptIdFrom) {
        await customAlert(
            'This document is not inter-warehouse transfer.<br>Approval not required.',
            'Information'
        );
        return;
    }
    
    // Cek status dokumen
    if (currentDocument.LastDocStatus != 1) {
        const statusMap = {
            1: 'Draft',
            2: 'Approved/Verified',
            3: 'Printed',
            4: 'Closed'
        };
        
        await customAlert(
            `Document status is "${statusMap[currentDocument.LastDocStatus] || 'Unknown'}".<br>` +
            'Only Draft documents can be approved.',
            'Cannot Approve'
        );
        return;
    }
    
    // Konfirmasi approval
    const confirmed = await customConfirm(
        '<div class="text-left">' +
        'Are you sure you want to approve this document?<br><br>' +
        '<div class="bg-blue-50 border border-blue-200 rounded p-3 text-sm">' +
        `<strong>Doc No:</strong> ${currentDocument.DocNo || 'N/A'}<br>` +
        `<strong>Date:</strong> ${formatDate(currentDocument.TRX_Date)}<br>` +
        `<strong>From:</strong> ${currentDocument.DeptFrom || 'N/A'}<br>` +
        `<strong>To:</strong> ${currentDocument.DeptTo || 'N/A'}<br>` +
        `<strong>Items:</strong> ${currentItems.length} items` +
        '</div>' +
        '</div>',
        'Approve Document'
    );
    
    if (!confirmed) return;
    
    // Optional: Ask for approval remarks
    const remarks = prompt('Approval remarks (optional):');
    
    try {
        console.log('🔐 Approving document...', { trxUid: currentDocument.TRX_UID });
        
        const response = await fetch(
            window.APP_ROUTES.materialReceivedApprove.replace('__ID__', currentDocument.TRX_UID),
            {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    remarks: remarks || ''
                })
            }
        );
        
        const data = await response.json();
        
        if (data.success) {
            console.log('✅ Document approved successfully');
            
            await customAlert(
                '<div class="text-center">' +
                '<div class="text-5xl mb-3">✅</div>' +
                '<div class="text-lg font-semibold mb-2">Document Approved Successfully</div>' +
                '<div class="text-sm text-gray-600">' +
                `Doc No: <strong>${data.data.doc_no}</strong><br>` +
                `Approved by: <strong>${data.data.approved_by}</strong><br>` +
                `Time: ${formatDateTime(data.data.approved_at)}` +
                '</div>' +
                '</div>',
                'Success'
            );
            
            // Reload document atau back to list
            handleBack();
            
        } else {
            console.error('❌ Failed to approve:', data.message);
            
            await customAlert(
                data.message || 'Failed to approve document. Please try again.',
                'Error'
            );
        }
        
    } catch (error) {
        console.error('❌ Error approving document:', error);
        await customAlert(
            'Error approving document. Please check your connection and try again.',
            'Error'
        );
    }
}

/**
 * View approval history
 */
async function viewApprovalHistory() {
    if (!currentDocument || !currentDocument.TRX_UID) {
        await customAlert('No document selected', 'Error');
        return;
    }
    
    try {
        console.log('📋 Loading approval history...');
        
        const response = await fetch(
            window.APP_ROUTES.materialReceivedApprovalHistory.replace('__ID__', currentDocument.TRX_UID)
        );
        const data = await response.json();
        
        if (data.success) {
            if (data.history.length === 0) {
                await customAlert('No approval history found for this document.', 'Information');
                return;
            }
            
            // Build history HTML
            let historyHtml = '<div class="text-left max-h-96 overflow-y-auto">';
            historyHtml += '<div class="space-y-3">';
            
            data.history.forEach((item, index) => {
                historyHtml += `
                    <div class="border-l-4 border-green-500 pl-3 py-2 bg-gray-50 rounded">
                        <div class="text-sm font-semibold text-gray-800">
                            ${item.ApproverName || 'Unknown User'}
                        </div>
                        <div class="text-xs text-gray-600">
                            ${formatDateTime(item.ApprovedDate)}
                        </div>
                        ${item.Remarks ? `
                            <div class="text-xs text-gray-700 mt-1 italic">
                                "${item.Remarks}"
                            </div>
                        ` : ''}
                    </div>
                `;
            });
            
            historyHtml += '</div></div>';
            
            await customAlert(historyHtml, 'Approval History');
            
        } else {
            await customAlert(data.message || 'Failed to load approval history', 'Error');
        }
        
    } catch (error) {
        console.error('❌ Error loading approval history:', error);
        await customAlert('Error loading approval history', 'Error');
    }
}

/**
 * Update approve button visibility based on document
 * Call this in populateForm() or openDetail()
 */
function updateApproveButtonVisibility() {
    const btnApprove = document.getElementById('btnApprove');
    const btnApproveHistory = document.getElementById('btnApproveHistory');
    
    if (!currentDocument) {
        if (btnApprove) btnApprove.style.display = 'none';
        if (btnApproveHistory) btnApproveHistory.style.display = 'none';
        return;
    }
    
    // Show Approve button jika:
    // 1. Dokumen antar gudang (DeptIdFrom != null)
    // 2. Status = Draft (1)
    // 3. User punya permission APPROVE
    if (btnApprove) {
        if (currentDocument.DeptIdFrom && 
            currentDocument.LastDocStatus == 1) {
            btnApprove.style.display = 'flex';
        } else {
            btnApprove.style.display = 'none';
        }
    }
    
    // Show Approval History button jika dokumen antar gudang
    if (btnApproveHistory) {
        if (currentDocument.DeptIdFrom) {
            btnApproveHistory.style.display = 'flex';
        } else {
            btnApproveHistory.style.display = 'none';
        }
    }
}

/**
 * Helper: Format date
 */
function formatDate(dateString) {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
    });
}

/**
 * Helper: Format datetime
 */
function formatDateTime(dateString) {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    return date.toLocaleString('id-ID', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// ========== TAMBAHKAN DI window.APP_ROUTES ==========
/*
Tambahkan di received.blade.php di bagian:
<script>
    window.APP_ROUTES = {
        // ... existing routes ...
        materialReceivedAvailableActions: '{{ route("material.received.available-actions") }}',
        materialReceivedApprove: '{{ route("material.received.approve", ["trxUid" => "__ID__"]) }}'.replace('/__ID__', ''),
        materialReceivedApprovalHistory: '{{ route("material.received.approval-history", ["trxUid" => "__ID__"]) }}'.replace('/__ID__', '')
    };
</script>
*/

// ========== INTEGRATION EXAMPLE ==========
/*
// Di fungsi populateForm() atau openDetail(), tambahkan:

async function populateForm() {
    // ... existing code ...
    
    // ✅ Load available actions
    if (currentDocument) {
        const docStatus = currentDocument.LastDocStatus || 1;
        const trxUid = currentDocument.TRX_UID || '';
        await loadAvailableActions(docStatus, trxUid);
    }
    
    // ✅ Update approve button visibility
    updateApproveButtonVisibility();
    
    // ... rest of code ...
}
*/
