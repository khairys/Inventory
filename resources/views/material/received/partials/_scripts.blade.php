{{-- Material Received - Inline Scripts --}}
{{-- Action Dropdown Styles --}}
<style>
    .action-dropdown-container {
        position: relative;
    }
    
    .action-dropdown {
        min-width: 160px;
        animation: dropdownFadeIn 0.15s ease-out;
    }
    
    @keyframes dropdownFadeIn {
        from {
            opacity: 0;
            transform: translateY(-8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .action-dropdown a:first-child {
        border-top-left-radius: 0.5rem;
        border-top-right-radius: 0.5rem;
    }
    
    .action-dropdown a:last-child {
        border-bottom-left-radius: 0.5rem;
        border-bottom-right-radius: 0.5rem;
    }
</style>

<script>
    // Custom Alert & Confirm Functions - Using window to avoid redeclaration
    window.alertCallback = window.alertCallback || null;
    
    window.customAlert = function(message, title = 'Alert') {
        return new Promise((resolve) => {
            document.getElementById('alertTitle').innerHTML = `
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                ${title}
            `;
            document.getElementById('alertMessage').innerHTML = message;
            document.getElementById('alertBtnCancel').style.display = 'none';
            document.getElementById('alertBtnOk').textContent = 'OK';
            document.getElementById('customAlert').style.display = 'flex';
            document.body.classList.add('modal-open');
            window.alertCallback = () => {
                resolve(true);
            };
        });
    };

    window.customConfirm = function(message, title = 'Confirmation') {
        return new Promise((resolve) => {
            document.getElementById('alertTitle').innerHTML = `
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                ${title}
            `;
            document.getElementById('alertMessage').innerHTML = message;
            document.getElementById('alertBtnCancel').style.display = 'inline-block';
            document.getElementById('alertBtnOk').textContent = 'Yes';
            document.getElementById('customAlert').style.display = 'flex';
            document.body.classList.add('modal-open');
            window.alertCallback = (result) => {
                resolve(result);
            };
        });
    };

    window.closeCustomAlert = function(result) {
        document.getElementById('customAlert').style.display = 'none';
        document.body.classList.remove('modal-open');
        if (window.alertCallback) {
            window.alertCallback(result);
            window.alertCallback = null;
        }
    };
    
    // Toggle Action Dropdown
    window.toggleActionDropdown = function(button, trxUid) {
        const dropdown = button.nextElementSibling;
        const allDropdowns = document.querySelectorAll('.action-dropdown');
        
        // Close all other dropdowns
        allDropdowns.forEach(dd => {
            if (dd !== dropdown) {
                dd.classList.add('hidden');
            }
        });
        
        // Toggle current dropdown
        dropdown.classList.toggle('hidden');
        
        // Load dynamic actions when dropdown opens
        if (!dropdown.classList.contains('hidden')) {
            const row = document.getElementById('row-' + trxUid);
            const docStatus = row ? (row.dataset.status || 1) : 1;
            checkAndApplyDynamicActions(docStatus, trxUid);
        }
    };
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.action-dropdown-container')) {
            const allDropdowns = document.querySelectorAll('.action-dropdown');
            allDropdowns.forEach(dd => dd.classList.add('hidden'));
        }
    });
    
    // Handle action clicks
    window.handleAction = function(action, trxUid, docNo) {
        // Close dropdown
        const allDropdowns = document.querySelectorAll('.action-dropdown');
        allDropdowns.forEach(dd => dd.classList.add('hidden'));
        
        console.log('Action:', action, 'TRX_UID:', trxUid, 'DocNo:', docNo);
        
        switch(action) {
            case 'appCEO':
                handleAppCEO(trxUid, docNo);
                break;
            case 'openDoc':
                customAlert('Open Doc feature will be implemented soon.', 'Feature Not Available');
                break;
            case 'cancel':
                // Just close dropdown - no action needed
                break;
            case 'appDept':
                handleAppDept(trxUid, docNo);
                break;
            case 'approve':
                handleApprove(trxUid, docNo);
                break;
            case 'print':
                handlePrint(trxUid, docNo);
                break;
            case 'open':
                if (typeof openDetailWithStatusCheck === 'function') {
                    openDetailWithStatusCheck(docNo, 'Open Data');
                } else {
                    window.location.href = window.APP_ROUTES.materialReceivedShow.replace('__ID__', docNo);
                }
                break;
            default:
                console.log('Unknown action:', action);
        }
    };

    // Handle Print Action
    window.handlePrint = async function(trxUid, docNo) {
        const confirmed = await customConfirm(`Print document ${docNo}?`, 'Print Document');
        if (!confirmed) return;

        const url = window.APP_ROUTES.materialReceivedActionPrint.replace('__TRXUID__', trxUid);
        
        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            });

            const contentType = response.headers.get('content-type');
            
            if (!contentType || !contentType.includes('application/json')) {
                const text = await response.text();
                console.error('Non-JSON response:', text);
                await customAlert(`Server returned an invalid response.<br><br>Status: ${response.status}`, 'Error');
                return;
            }

            const data = await response.json();
            
            if (data.success) {
                setTimeout(() => { window.print(); }, 100);
                setTimeout(() => { window.location.reload(); }, 1500);
            } else {
                await customAlert('Error: ' + data.message, 'Error');
            }
        } catch (error) {
            console.error('Fetch error:', error);
            await customAlert('An error occurred while printing the document:<br>' + error.message, 'Error');
        }
    };

    // Handle App Dept Action
    window.handleAppDept = async function(trxUid, docNo) {
        const confirmed = await customConfirm(`Approve document ${docNo} by department?`, 'Department Approval');
        if (!confirmed) return;

        const url = window.APP_ROUTES.materialReceivedActionAppDept.replace('__TRXUID__', trxUid);
        
        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            });

            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                const text = await response.text();
                console.error('Non-JSON response:', text);
                await customAlert('Server returned an invalid response. Please check console for details.', 'Error');
                return;
            }

            const data = await response.json();
            
            if (data.success) {
                await customAlert(data.message, 'Success');
                window.location.reload();
            } else {
                await customAlert('Error: ' + data.message, 'Error');
            }
        } catch (error) {
            console.error('Error:', error);
            await customAlert('An error occurred while approving the document: ' + error.message, 'Error');
        }
    };

    // Select Row Function
    window.selectRow = function(trxUid, docNo, dataStatus) {
        document.querySelectorAll('.row-selectable').forEach(row => {
            row.classList.remove('bg-blue-50', 'border-l-4', 'border-blue-500');
        });
        
        const currentRow = document.getElementById('row-' + trxUid);
        if (currentRow) {
            currentRow.classList.add('bg-blue-50', 'border-l-4', 'border-blue-500');
        }
        
        window.selectedRowTrxUid = trxUid;
        window.selectedRowDocNo = docNo;
        window.selectedRowDataStatus = dataStatus;
        
        const btnEdit = document.getElementById('btnEdit');
        const btnEditMobile = document.getElementById('btnEditMobile');
        
        if (btnEdit) btnEdit.disabled = false;
        if (btnEditMobile) btnEditMobile.disabled = false;
        
        console.log('Row selected:', { trxUid, docNo, dataStatus });
    };

    // Check & Apply Dynamic Actions
    window.checkAndApplyDynamicActions = async function(docStatus, trxUid) {
        try {
            const url = window.APP_ROUTES.materialReceivedAvailableActions + 
                       `?doc_status=${docStatus}&trx_uid=${trxUid || ''}`;
            
            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                applyActionsToDropdown(data.actions, trxUid);
            }
        } catch (error) {
            console.error('Error checking available actions:', error);
        }
    };

    // Apply actions to dropdown buttons
    window.applyActionsToDropdown = function(actions, trxUid) {
        const row = document.getElementById('row-' + trxUid);
        if (!row) return;
        
        const dropdown = row.querySelector('.action-dropdown');
        if (!dropdown) return;
        
        const actionMap = {
            'AppDept': 'appDept',
            'AppCEO': 'appCEO',
            'Print': 'print',
            'APPROVE': 'approve'
        };
        
        actions.forEach(action => {
            const actionKey = actionMap[action.name];
            if (!actionKey) return;
            
            const links = dropdown.querySelectorAll('a');
            links.forEach(link => {
                const onclick = link.getAttribute('onclick');
                if (onclick && onclick.includes(`handleAction('${actionKey}'`)) {
                    if (!action.visible) {
                        link.style.display = 'none';
                    } else {
                        link.style.display = 'block';
                    }
                    
                    if (!action.enabled) {
                        link.classList.add('opacity-50', 'cursor-not-allowed', 'pointer-events-none');
                        link.style.pointerEvents = 'none';
                    } else {
                        link.classList.remove('opacity-50', 'cursor-not-allowed', 'pointer-events-none');
                        link.style.pointerEvents = 'auto';
                    }
                }
            });
        });
    };

    // Handle App CEO Action (placeholder)
    window.handleAppCEO = async function(trxUid, docNo) {
        await customAlert('App CEO feature will be implemented soon for document: ' + docNo, 'Feature Not Available');
    };

    // Handle Approve Inter-Warehouse Transfer
    window.handleApprove = async function(trxUid, docNo) {
        const confirmed = await customConfirm(
            `<div class="text-left">
                <p class="mb-3">Approve inter-warehouse transfer for document:</p>
                <div class="bg-blue-50 border border-blue-200 rounded p-3 text-sm">
                    <strong>Doc No:</strong> ${docNo}
                </div>
                <p class="mt-3 text-xs text-gray-600">This action will approve the transfer from source warehouse to destination warehouse.</p>
            </div>`,
            'Approve Document'
        );
        
        if (!confirmed) return;

        const url = window.APP_ROUTES.materialReceivedApprove.replace('__TRXUID__', trxUid);
        
        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ remarks: '' })
            });

            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                const text = await response.text();
                console.error('Non-JSON response:', text);
                await customAlert('Server returned an invalid response. Please check console for details.', 'Error');
                return;
            }

            const data = await response.json();
            
            if (data.success) {
                await customAlert(
                    `<div class="text-center">
                        <div class="text-5xl mb-3">✅</div>
                        <div class="text-lg font-semibold mb-2">Document Approved Successfully</div>
                        <div class="text-sm text-gray-600">
                            Doc No: <strong>${data.data.doc_no}</strong><br>
                            Approved by: <strong>${data.data.approved_by}</strong>
                        </div>
                    </div>`,
                    'Success'
                );
                window.location.reload();
            } else {
                await customAlert('Error: ' + data.message, 'Error');
            }
        } catch (error) {
            console.error('Error:', error);
            await customAlert('An error occurred while approving the document: ' + error.message, 'Error');
        }
    };
</script>
