        let currentData = [];
        let stockCardData = [];
        let stockCardTotals = null;
        let priceHistoryData = [];
        let priceHistoryTotals = null;
        
        // Initialize page when DOM loaded
        document.addEventListener('DOMContentLoaded', function() {
            const deptSelect = document.getElementById('department');
            const dateFrom = document.getElementById('dateFrom');
            const dateTo = document.getElementById('dateTo');
            
            // Load initial data
            loadStockData();
            
            // Auto-reload on filter changes
            dateFrom.addEventListener('change', validateAndLoadData);
            dateTo.addEventListener('change', validateAndLoadData);
            deptSelect.addEventListener('change', loadStockData);
        });
        
        // Validate date range and load data
        function validateAndLoadData() {
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            
            if (dateFrom && dateTo) {
                const fromDate = new Date(dateFrom);
                const toDate = new Date(dateTo);
                
                if (fromDate > toDate) {
                    alert('Error: "From Date" cannot be greater than "To Date"');
                    // Reset dateTo to dateFrom
                    document.getElementById('dateTo').value = dateFrom;
                    return;
                }
            }
            
            loadStockData();
        }
        
        // Load stock data
        function loadStockData() {
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            const department = document.getElementById('department').value;
            
            // Show loading overlay
            document.getElementById('loadingOverlay').classList.remove('hidden');
            document.getElementById('errorMessage').classList.remove('show');
            
            // Make AJAX request
            fetch(`${window.APP_ROUTES.materialStockData}?date_from=${dateFrom}&date_to=${dateTo}&department=${department}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        currentData = data.data;
                        renderTable(data.data);
                        updateTotals(data.totals);
                        updateHeaders(data.dateFrom, data.dateTo);
                        document.getElementById('entryCount').textContent = `Showing ${data.totals.count} entries`;
                        
                        // Show filter info if exists
                        const filterInfo = document.getElementById('filterInfoMessage');
                        const filterInfoText = document.getElementById('filterInfoText');
                        if (data.filterInfo && data.filterInfo.message) {
                            filterInfoText.textContent = data.filterInfo.message;
                            filterInfo.style.display = 'block';
                        } else {
                            filterInfo.style.display = 'none';
                        }
                    } else {
                        showError(data.message || 'Failed to load data');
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
        
        // Render tabel
        function renderTable(stocks) {
            const tbody = document.getElementById('tableBody');
            
            if (stocks.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="11" class="px-4 py-12 text-center text-gray-400">
                            <div class="text-sm">No stock data available</div>
                        </td>
                    </tr>
                `;
                return;
            }
            
            let html = '';
            stocks.forEach(stock => {
                const hasStock = (stock.EndStock > 0);
                const bgColor = hasStock ? '#e8f5e9' : 'transparent';
                
                html += `
                    <tr style="background: ${bgColor};" data-item="${stock.ItemCode}" class="hover:bg-gray-50 border-b border-gray-100 transition-colors cursor-pointer" onclick="showStockCard('${stock.ItemCode}', '${stock.ItemName}')">
                        <td class="px-2 py-1.5 text-center">
                            ${stock.ItemCode || ''}
                        </td>
                        <td class="px-2 py-1.5 text-center">
                            ${stock.ItemName || ''}
                        </td>
                        <td class="px-2 py-1.5 text-center">${stock.Unit || 'PCS'}</td>
                        <td class="px-2 py-1.5 text-center">${stock.Category || '-'}</td>
                        <td class="clickable-column px-2 py-1.5 text-center" onclick="event.stopPropagation(); showPriceHistory('${stock.ItemCode}', '${stock.ItemName}')">
                            ${formatNumber(stock.BasePrice)}
                            <span class="info-icon">i</span>
                        </td>
                        <td class="px-2 py-1.5 text-center"></td>
                        <td class="px-2 py-1.5 text-center" style="background-color: #e3f2fd;"></td>
                        <td class="px-2 py-1.5 text-center" style="background-color: #e8f5e9;"></td>
                        <td class="px-2 py-1.5 text-center">${formatNumber(stock.Subtotal)}</td>
                        <td class="px-2 py-1.5 text-center">${formatNumber(stock.PPN)}</td>
                        <td class="px-2 py-1.5 text-center" style="font-weight: 600;">${formatNumber(stock.Total)}</td>
                    </tr>
                `;
            });
            
            tbody.innerHTML = html;
        }
        
        // Update total
        function updateTotals(totals) {
            document.getElementById('footerSubtotal').textContent = formatNumber(totals.subtotal);
            document.getElementById('footerPPN').textContent = formatNumber(totals.ppn);
            document.getElementById('footerTotal').textContent = formatNumber(totals.total);
        }
        
        // Update header
        function updateHeaders(dateFrom, dateTo) {
            const formattedDateFrom = formatDate(dateFrom);
            const formattedDateTo = formatDate(dateTo);
            document.getElementById('headerEndUntil').textContent = `End Until: ${formattedDateFrom}`;
            document.getElementById('headerEndFor').textContent = `End For: ${formattedDateTo}`;
        }
        
        // Format angka
        function formatNumber(num) {
            return parseFloat(num || 0).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }
        
        // Format tanggal ke dd-MMM-yy
        function formatDate(dateString) {
            const date = new Date(dateString);
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            const day = String(date.getDate()).padStart(2, '0');
            const month = months[date.getMonth()];
            const year = String(date.getFullYear()).slice(-2);
            return `${day}-${month}-${year}`;
        }
        
        // Tampilkan pesan error
        function showError(message) {
            document.getElementById('errorText').textContent = message;
            document.getElementById('errorMessage').classList.add('show');
            document.getElementById('tableBody').innerHTML = `
                <tr>
                    <td colspan="11" class="px-4 py-12 text-center text-gray-400">
                        <div class="text-sm">Error loading data. Please try again.</div>
                    </td>
                </tr>
            `;
        }
        
        // Terapkan filter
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
            // Get value from visible input (mobile or desktop)
            const mobileInput = document.getElementById('searchInputMobile');
            const desktopInput = document.getElementById('searchInputDesktop');
            const keyword = (mobileInput.offsetParent !== null ? mobileInput.value : desktopInput.value).toLowerCase();
            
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
            // Clear both inputs
            document.getElementById('searchInputMobile').value = '';
            document.getElementById('searchInputDesktop').value = '';
            const rows = document.querySelectorAll('#tableBody tr');
            rows.forEach(row => row.style.display = '');
            document.getElementById('entryCount').textContent = `Showing ${currentData.length} entries`;
        }

        function exportExcel() {
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            const department = document.getElementById('department').value;
            
            // Get search value from visible input (mobile or desktop)
            const mobileInput = document.getElementById('searchInputMobile');
            const desktopInput = document.getElementById('searchInputDesktop');
            const searchInput = (mobileInput.offsetParent !== null ? mobileInput.value : desktopInput.value);
            
            // Build URL with parameters
            const params = new URLSearchParams({
                date_from: dateFrom,
                date_to: dateTo,
                department: department,
                search: searchInput
            });
            
            // Redirect ke endpoint export
            window.location.href = `/material/stock/export?${params.toString()}`;
        }
        
        // Toggle visibilitas kolom harga
        document.getElementById('priceCheckbox')?.addEventListener('change', function() {
            const priceColumns = document.querySelectorAll('table th:nth-child(6), table td:nth-child(6)');
            priceColumns.forEach(col => {
                col.style.display = this.checked ? '' : 'none';
            });
        });

        // Stock Card Functions
        let currentStockCardItem = '';

        function showStockCard(itemCode, itemName) {
            currentStockCardItem = itemCode;

            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;

            // Update modal info details
            document.getElementById('stockCardItemCode').textContent = itemCode;
            document.getElementById('stockCardItemName').textContent = itemName;
            document.getElementById('stockCardItemName').setAttribute('title', itemName);
            document.getElementById('stockCardPeriod').textContent = `${formatDateShort(dateFrom)} - ${formatDateShort(dateTo)}`;

            // Show modal
            document.getElementById('stockCardModal').style.display = 'flex';

            // Load stock card data
            loadStockCardData(itemCode, dateFrom, dateTo);
        }

        function loadStockCardData(itemCode, dateFrom, dateTo) {
            const tbody = document.getElementById('stockCardTableBody');
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="px-4 py-12 text-center text-gray-400">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <svg class="animate-spin h-8 w-8 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="text-sm font-medium">Loading data...</span>
                            <span class="text-xs">Please wait</span>
                        </div>
                    </td>
                </tr>
            `;
            
            fetch(`${window.APP_ROUTES.materialStockStockCard}?item_code=${encodeURIComponent(itemCode)}&date_from=${dateFrom}&date_to=${dateTo}&location=SKI`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        stockCardData = data.data;
                        stockCardTotals = data.totals || null;
                        renderStockCardTable(data.data, stockCardTotals);
                    } else {
                        tbody.innerHTML = `<tr><td colspan="8" class="px-4 py-12 text-center text-red-500 font-medium">${data.message || 'Failed to load stock card'}</td></tr>`;
                    }
                })
                .catch(error => {
                    console.error('Stock card error:', error);
                    tbody.innerHTML = `<tr><td colspan="8" class="px-4 py-12 text-center text-red-500 font-medium">Error: ${error.message}</td></tr>`;
                });
        }

        function renderStockCardTable(data, totals = null) {
            const tbody = document.getElementById('stockCardTableBody');
            
            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" class="px-4 py-12 text-center text-gray-400">No transaction found</td></tr>';
                updateStockCardTotals([], totals);
                return;
            }
            
            let html = '';
            data.forEach((item, index) => {
                html += `
                    <tr class="hover:bg-blue-50 transition-colors">
                        <td class="px-2 py-2 text-center">
                            <input type="checkbox" class="stock-card-checkbox w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" data-index="${index}">
                        </td>
                        <td class="px-2 py-2 text-left text-gray-700">${item.DocNo || '-'}</td>
                        <td class="px-2 py-2 text-left text-gray-700">${item.TglEntry ? formatDateOnly(item.TglEntry) : (item.DocDate ? formatDateOnly(item.DocDate) : '-')}</td>
                        <td class="px-2 py-2 text-right text-gray-900 font-medium">${formatNumber(item.QtyIN || item.QtyIn || 0)}</td>
                        <td class="px-2 py-2 text-right text-gray-900 font-medium">${formatNumber(item.QtyOUT || item.QtyOut || 0)}</td>
                        <td class="px-2 py-2 text-right text-gray-900 font-semibold">${formatNumber(item.Balance)}</td>
                        <td class="px-2 py-2 text-left text-gray-700 text-xs">${item.CutOffIn || '-'}</td>
                        <td class="px-2 py-2 text-left text-gray-700 text-xs">${item.CutOffOut || '-'}</td>
                    </tr>
                `;
            });
            
            tbody.innerHTML = html;
            updateStockCardTotals(data, totals);
        }

        function updateStockCardTotals(data, totals = null) {
            // Use backend totals if available, otherwise calculate from data
            let totalIn, totalOut;
            
            if (totals && totals.qtyIn !== undefined && totals.qtyOut !== undefined) {
                // Backend already calculated totals, use them directly
                totalIn = totals.qtyIn;
                totalOut = totals.qtyOut;
            } else {
                // Fallback to frontend calculation - support both QtyIN/QtyIn naming
                totalIn = data.reduce((sum, item) => sum + (parseFloat(item.QtyIN || item.QtyIn || 0)), 0);
                totalOut = data.reduce((sum, item) => sum + (parseFloat(item.QtyOUT || item.QtyOut || 0)), 0);
            }
            
            document.getElementById('stockCardCount').textContent = `${data.length} entries`;
            document.getElementById('totalQtyIn').textContent = formatNumber(totalIn);
            document.getElementById('totalQtyOut').textContent = formatNumber(totalOut);
        }

        function searchStockCard() {
            const searchText = document.getElementById('stockCardSearch').value.toLowerCase();
            
            if (!searchText) {
                renderStockCardTable(stockCardData, stockCardTotals);
                return;
            }
            
            const filtered = stockCardData.filter(item => 
                (item.DocNo && item.DocNo.toLowerCase().includes(searchText)) ||
                (item.Remarks && item.Remarks.toLowerCase().includes(searchText))
            );
            
            renderStockCardTable(filtered, stockCardTotals);
        }

        function clearStockCardSearch() {
            document.getElementById('stockCardSearch').value = '';
            renderStockCardTable(stockCardData, stockCardTotals);
        }

        function confirmStockCard() {
            const checkedItems = document.querySelectorAll('.stock-card-checkbox:checked');

            closeStockCardModal();
        }

        function exportStockCard() {

            // Implement Excel export logic here
            alert('Export functionality will be implemented');
        }

        function closeStockCardModal() {
            document.getElementById('stockCardModal').style.display = 'none';
            document.getElementById('stockCardSearch').value = '';
            stockCardData = [];
        }

        function formatDateShort(dateString) {
            const date = new Date(dateString);
            const day = String(date.getDate()).padStart(2, '0');
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            const month = months[date.getMonth()];
            const year = String(date.getFullYear()).slice(-2);
            return `${day}-${month}-${year}`;
        }

        function formatDateOnly(dateString) {
            const date = new Date(dateString);
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const year = date.getFullYear();
            const hours = String(date.getHours()).padStart(2, '0');
            const minutes = String(date.getMinutes()).padStart(2, '0');
            const seconds = String(date.getSeconds()).padStart(2, '0');
            return `${day}/${month}/${year} ${hours}:${minutes}:${seconds}`;
        }

        // Close modal when clicking outside
        document.getElementById('stockCardModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeStockCardModal();
            }
        });

        document.getElementById('priceHistoryModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closePriceHistoryModal();
            }
        });

        // Close modal with ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const stockModal = document.getElementById('stockCardModal');
                const priceModal = document.getElementById('priceHistoryModal');
                
                if (stockModal && stockModal.style.display === 'flex') {
                    closeStockCardModal();
                }
                if (priceModal && priceModal.style.display === 'flex') {
                    closePriceHistoryModal();
                }
            }
        });

        // Price History Functions
        let currentPriceHistoryItem = '';

        function showPriceHistory(itemCode, itemName) {
            currentPriceHistoryItem = itemCode;
            const dateFrom = document.getElementById('dateFrom').value;
            const dateTo = document.getElementById('dateTo').value;
            
            // Update modal info details
            document.getElementById('priceHistoryItemCode').textContent = itemCode;
            document.getElementById('priceHistoryItemName').textContent = itemName;
            document.getElementById('priceHistoryItemName').setAttribute('title', itemName);
            
            // Show modal
            document.getElementById('priceHistoryModal').style.display = 'flex';
            
            // Load price history data
            loadPriceHistoryData(itemCode, dateFrom, dateTo);
        }

        function loadPriceHistoryData(itemCode, dateFrom, dateTo) {
            const tbody = document.getElementById('priceHistoryTableBody');
            tbody.innerHTML = `
                <tr>
                    <td colspan="9" class="px-4 py-12 text-center text-gray-400">
                        <div class="flex flex-col items-center justify-center gap-3">
                            <svg class="animate-spin h-8 w-8 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span class="text-sm font-medium">Loading price history...</span>
                            <span class="text-xs">Please wait</span>
                        </div>
                    </td>
                </tr>
            `;
            
            fetch(`${window.APP_ROUTES.materialStockPriceHistory}?item_code=${encodeURIComponent(itemCode)}&date_from=${dateFrom}&date_to=${dateTo}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        priceHistoryData = data.data;
                        priceHistoryTotals = data.totals || null;
                        renderPriceHistoryTable(data.data, priceHistoryTotals);
                    } else {
                        tbody.innerHTML = `<tr><td colspan="9" class="px-4 py-12 text-center text-red-500 font-medium">${data.message || 'Failed to load price history'}</td></tr>`;
                    }
                })
                .catch(error => {
                    console.error('Price history error:', error);
                    tbody.innerHTML = `<tr><td colspan="9" class="px-4 py-12 text-center text-red-500 font-medium">Error: ${error.message}</td></tr>`;
                });
        }

        function renderPriceHistoryTable(data, totals = null) {
            const tbody = document.getElementById('priceHistoryTableBody');
            
            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="9" class="px-4 py-12 text-center text-gray-400">No purchase order found</td></tr>';
                updatePriceHistoryTotals([], totals);
                return;
            }
            
            let html = '';
            data.forEach((item, index) => {
                html += `
                    <tr class="hover:bg-blue-50 transition-colors">
                        <td class="px-2 py-2 text-left text-gray-700">${item.DocNo || '-'}</td>
                        <td class="px-2 py-2 text-left text-gray-700">${item.TRX_Date ? formatDateOnly(item.TRX_Date) : '-'}</td>
                        <td class="px-2 py-2 text-left text-gray-700">${item.ItemCode || '-'}</td>
                        <td class="px-2 py-2 text-left text-gray-700">${item.ItemName || '-'}</td>
                        <td class="px-2 py-2 text-right text-blue-600 font-semibold">${formatNumber(item.ItemPrice)}</td>
                        <td class="px-2 py-2 text-right text-gray-900 font-medium">${formatNumber(item.QtyPO)}</td>
                        <td class="px-2 py-2 text-left text-gray-700">${item.Uom || 'PCS'}</td>
                        <td class="px-2 py-2 text-right text-green-600 font-semibold">${formatNumber(item.SubTotalFinal)}</td>
                        <td class="px-2 py-2 text-left text-gray-700">${item.Vendor || '-'}</td>
                    </tr>
                `;
            });
            
            tbody.innerHTML = html;
            updatePriceHistoryTotals(data, totals);
        }

        function updatePriceHistoryTotals(data, totals = null) {
            // Use backend totals if available, otherwise calculate from data
            let totalQty, totalAmount, totalItemPrice;
            
            if (totals && totals.totalPrice !== undefined && totals.totalSubTotal !== undefined) {
                // Backend already calculated totals, use them directly
                totalQty = data.reduce((sum, item) => sum + (parseFloat(item.QtyPO) || 0), 0);
                totalItemPrice = totals.totalPrice;
                totalAmount = totals.totalSubTotal;
            } else {
                // Fallback to frontend calculation
                totalQty = data.reduce((sum, item) => sum + (parseFloat(item.QtyPO) || 0), 0);
                totalItemPrice = data.reduce((sum, item) => sum + (parseFloat(item.ItemPrice) || 0), 0);
                totalAmount = data.reduce((sum, item) => sum + (parseFloat(item.SubTotalFinal) || 0), 0);
            }
            
            document.getElementById('priceHistoryCount').textContent = `${data.length} entries`;
            document.getElementById('totalQtyPO').textContent = formatNumber(totalQty);
            document.getElementById('totalItemPrice').textContent = formatNumber(totalItemPrice);
            document.getElementById('totalSubTotalFinal').textContent = formatNumber(totalAmount);
        }

        function searchPriceHistory() {
            const searchField = document.getElementById('priceHistorySearchField').value;
            const searchText = document.getElementById('priceHistorySearch').value.toLowerCase();
            
            if (!searchField || !searchText) {
                alert('Please select a field and enter search text');
                return;
            }
            
            const filtered = priceHistoryData.filter(item => {
                const fieldValue = item[searchField];
                return fieldValue && fieldValue.toString().toLowerCase().includes(searchText);
            });
            
            renderPriceHistoryTable(filtered, priceHistoryTotals);
        }

        function clearPriceHistorySearch() {
            document.getElementById('priceHistorySearchField').value = '';
            document.getElementById('priceHistorySearch').value = '';
            renderPriceHistoryTable(priceHistoryData, priceHistoryTotals);
        }

        function closePriceHistoryModal() {
            document.getElementById('priceHistoryModal').style.display = 'none';
            document.getElementById('priceHistorySearchField').value = '';
            document.getElementById('priceHistorySearch').value = '';
            priceHistoryData = [];
        }

        // Close price history modal when clicking outside
        document.getElementById('priceHistoryModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closePriceHistoryModal();
            }
        });
        
        // Global fetch handler untuk 403 errors
        const originalFetch = window.fetch;
        window.fetch = function(...args) {
            return originalFetch.apply(this, args).then(response => {
                if (response.status === 403) {
                    response.clone().json().then(data => {
                        showNotPermittedModal(data.message || 'You do not have permission to perform this action');
                    }).catch(() => {
                        showNotPermittedModal('You do not have permission to perform this action');
                    });
                }
                return response;
            });
        };
        // ===== ACTION DROPDOWN SYSTEM WITH PRIVILEGE CHECKING =====
        
        let currentActionItem = null;
        
        /**
         * Show action dropdown for specific item
         * Fetches available actions based on user privileges
         */
        async function showActionDropdown(itemCode, itemName, event) {
            event.stopPropagation();
            
            // Close any existing dropdowns
            closeActionDropdown();
            
            currentActionItem = { itemCode, itemName };
            
            try {
                // Fetch available actions from backend
                const response = await fetch(
                    `${window.APP_ROUTES.materialStockAvailableActions}?item_code=${itemCode}`
                );
                
                if (!response.ok) {
                    throw new Error('Failed to fetch actions');
                }
                
                const data = await response.json();
                
                if (!data.success) {
                    alert(data.message || 'Failed to load available actions');
                    return;
                }
                
                // Create dropdown HTML
                const actions = data.actions || [];
                const stockInfo = data.stockInfo;
                
                let dropdownHtml = `
                    <div class="action-dropdown" id="actionDropdown" style="position: fixed; z-index: 9999;">
                        <div class="action-dropdown-header">
                            <span class="font-semibold">${itemName}</span>
                            <button onclick="closeActionDropdown()" class="close-btn">&times;</button>
                        </div>
                        ${stockInfo ? `
                        <div class="action-dropdown-info">
                            <div class="info-item">
                                <span>On Hand:</span>
                                <span class="font-semibold">${formatNumber(stockInfo.OnhandStock)}</span>
                            </div>
                            <div class="info-item">
                                <span>Available:</span>
                                <span class="font-semibold">${formatNumber(stockInfo.AvailableStock || 0)}</span>
                            </div>
                        </div>
                        ` : ''}
                        <div class="action-dropdown-body">
                `;
                
                if (actions.length === 0) {
                    dropdownHtml += '<div class="text-gray-500 text-xs p-2">No actions available</div>';
                } else {
                    actions.forEach(action => {
                        const disabled = !action.Enabled ? 'disabled' : '';
                        const title = action.Reason || action.ActionName;
                        const iconSvg = getActionIconSvg(action.Icon);
                        
                        dropdownHtml += `
                            <button 
                                class="action-btn ${action.Class}" 
                                onclick="handleActionClick('${action.ActionName}', '${itemCode}', '${itemName}')"
                                ${disabled}
                                title="${title}">
                                ${iconSvg}
                                <span>${action.ActionName}</span>
                                ${action.Reason ? `<span class="text-xs opacity-70">(${action.Reason})</span>` : ''}
                            </button>
                        `;
                    });
                }
                
                dropdownHtml += `
                        </div>
                    </div>
                `;
                
                // Add to page
                document.body.insertAdjacentHTML('beforeend', dropdownHtml);
                
                // Position dropdown near click event
                const dropdown = document.getElementById('actionDropdown');
                const rect = event.target.getBoundingClientRect();
                
                dropdown.style.top = `${rect.bottom + 5}px`;
                dropdown.style.left = `${rect.left}px`;
                
                // Close dropdown when clicking outside
                setTimeout(() => {
                    document.addEventListener('click', closeActionDropdownOnOutsideClick);
                }, 100);
                
            } catch (error) {
                console.error('Error loading actions:', error);
                alert('Failed to load available actions. Please try again.');
            }
        }
        
        /**
         * Close action dropdown
         */
        function closeActionDropdown() {
            const dropdown = document.getElementById('actionDropdown');
            if (dropdown) {
                dropdown.remove();
            }
            document.removeEventListener('click', closeActionDropdownOnOutsideClick);
            currentActionItem = null;
        }
        
        /**
         * Close dropdown when clicking outside
         */
        function closeActionDropdownOnOutsideClick(event) {
            const dropdown = document.getElementById('actionDropdown');
            if (dropdown && !dropdown.contains(event.target)) {
                closeActionDropdown();
            }
        }
        
        /**
         * Handle action button click
         */
        async function handleActionClick(actionName, itemCode, itemName) {
            closeActionDropdown();
            
            switch (actionName) {
                case 'Open':
                    await viewStockDetail(itemCode, itemName);
                    break;
                case 'Print':
                    await exportStockItem(itemCode, itemName);
                    break;
                case 'Open Doc':
                    await viewStockHistory(itemCode, itemName);
                    break;
                default:
                    alert(`Action "${actionName}" is not yet implemented`);
            }
        }
        
        /**
         * View detailed stock information
         */
        async function viewStockDetail(itemCode, itemName) {
            try {
                const response = await fetch(
                    `${window.APP_ROUTES.materialStockViewDetail}?item_code=${itemCode}`
                );
                
                const data = await response.json();
                
                if (!data.success) {
                    alert(data.message || 'Failed to load stock details');
                    return;
                }
                
                // Show modal with stock details
                showStockDetailModal(data);
                
            } catch (error) {
                console.error('Error loading stock detail:', error);
                alert('Failed to load stock details. Please try again.');
            }
        }
        
        /**
         * View stock transaction history
         */
        async function viewStockHistory(itemCode, itemName) {
            try {
                const dateFrom = document.getElementById('dateFrom').value;
                const dateTo = document.getElementById('dateTo').value;
                
                const response = await fetch(
                    `${window.APP_ROUTES.materialStockViewHistory}?item_code=${itemCode}&date_from=${dateFrom}&date_to=${dateTo}`
                );
                
                const data = await response.json();
                
                if (!data.success) {
                    alert(data.message || 'Failed to load stock history');
                    return;
                }
                
                // Show modal with history
                showStockHistoryModal(data, itemName);
                
            } catch (error) {
                console.error('Error loading stock history:', error);
                alert('Failed to load stock history. Please try again.');
            }
        }
        
        /**
         * Export specific stock item
         */
        async function exportStockItem(itemCode, itemName) {
            try {
                const dateFrom = document.getElementById('dateFrom').value;
                const dateTo = document.getElementById('dateTo').value;
                
                const url = `${window.APP_ROUTES.materialStockExportAdvanced}?item_code=${itemCode}&date_from=${dateFrom}&date_to=${dateTo}`;
                
                window.location.href = url;
                
            } catch (error) {
                console.error('Error exporting stock:', error);
                alert('Failed to export stock data. Please try again.');
            }
        }
        
        /**
         * Show stock detail modal
         */
        function showStockDetailModal(data) {
            const itemData = data.itemData || {};
            const stockSummary = data.stockSummary || {};
            const lotDetails = data.lotDetails || [];
            
            let modalHtml = `
                <div id="stockDetailModal" class="modal-overlay" style="display: flex; z-index: 10000;">
                    <div class="modal-content" style="max-width: 900px; width: 90%;">
                        <div class="modal-header">
                            <h3 class="text-lg font-bold">Stock Detail - ${itemData.ItemCode}</h3>
                            <button onclick="closeStockDetailModal()" class="close-btn">&times;</button>
                        </div>
                        <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                            <!-- Item Information -->
                            <div class="detail-section">
                                <h4 class="font-semibold mb-2 text-blue-600">Item Information</h4>
                                <div class="grid grid-cols-2 gap-2 text-sm">
                                    <div><span class="font-medium">Item Name:</span> ${itemData.ItemName || '-'}</div>
                                    <div><span class="font-medium">Brand:</span> ${itemData.Brand || '-'}</div>
                                    <div><span class="font-medium">Group:</span> ${itemData.ItemGroup || '-'}</div>
                                    <div><span class="font-medium">Type:</span> ${itemData.ItemType || '-'}</div>
                                    <div><span class="font-medium">Base Price:</span> ${formatNumber(itemData.BasePrice || 0)}</div>
                                    <div class="col-span-2"><span class="font-medium">Description:</span> ${itemData.Description || '-'}</div>
                                </div>
                            </div>
                            
                            <!-- Stock Summary -->
                            <div class="detail-section mt-4">
                                <h4 class="font-semibold mb-2 text-green-600">Stock Summary</h4>
                                <div class="grid grid-cols-2 gap-2 text-sm">
                                    <div><span class="font-medium">On Hand:</span> <span class="font-bold text-green-600">${formatNumber(stockSummary.OnhandStock || 0)}</span></div>
                                    <div><span class="font-medium">Available:</span> <span class="font-bold text-blue-600">${formatNumber(stockSummary.AvailableStock || 0)}</span></div>
                                    <div><span class="font-medium">Ordered:</span> ${formatNumber(stockSummary.Ordered || 0)}</div>
                                    <div><span class="font-medium">On Packing:</span> ${formatNumber(stockSummary.OnPacking || 0)}</div>
                                    <div><span class="font-medium">Delivered:</span> ${formatNumber(stockSummary.Delivered || 0)}</div>
                                    <div><span class="font-medium">Reserved:</span> ${formatNumber(stockSummary.ReservedStock || 0)}</div>
                                    <div class="col-span-2"><span class="font-medium">Location:</span> ${stockSummary.Location || '-'}</div>
                                </div>
                            </div>
                            
                            <!-- Lot Details -->
                            <div class="detail-section mt-4">
                                <h4 class="font-semibold mb-2 text-purple-600">Lot Details</h4>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-xs border-collapse">
                                        <thead class="bg-gray-100">
                                            <tr>
                                                <th class="border px-2 py-1">Lot Number</th>
                                                <th class="border px-2 py-1">Doc No</th>
                                                <th class="border px-2 py-1">Qty On Hand</th>
                                                <th class="border px-2 py-1">Location</th>
                                                <th class="border px-2 py-1">Expired Date</th>
                                                <th class="border px-2 py-1">Remark</th>
                                            </tr>
                                        </thead>
                                        <tbody>
            `;
            
            if (lotDetails.length === 0) {
                modalHtml += '<tr><td colspan="6" class="border px-2 py-1 text-center text-gray-500">No lot details available</td></tr>';
            } else {
                lotDetails.forEach(lot => {
                    modalHtml += `
                        <tr>
                            <td class="border px-2 py-1">${lot.LotNumberComplete || '-'}</td>
                            <td class="border px-2 py-1">${lot.DocNo || '-'}</td>
                            <td class="border px-2 py-1 text-right">${formatNumber(lot.QtyOnHand || 0)}</td>
                            <td class="border px-2 py-1">${lot.Location || '-'}</td>
                            <td class="border px-2 py-1">${lot.ExpiredDate ? formatDate(lot.ExpiredDate) : '-'}</td>
                            <td class="border px-2 py-1">${lot.LineRemark || '-'}</td>
                        </tr>
                    `;
                });
            }
            
            modalHtml += `
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button onclick="closeStockDetailModal()" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Close</button>
                        </div>
                    </div>
                </div>
            `;
            
            document.body.insertAdjacentHTML('beforeend', modalHtml);
        }
        
        /**
         * Show stock history modal
         */
        function showStockHistoryModal(data, itemName) {
            const history = data.data || [];
            
            let modalHtml = `
                <div id="stockHistoryModal" class="modal-overlay" style="display: flex; z-index: 10000;">
                    <div class="modal-content" style="max-width: 1000px; width: 90%;">
                        <div class="modal-header">
                            <h3 class="text-lg font-bold">Transaction History - ${itemName}</h3>
                            <button onclick="closeStockHistoryModal()" class="close-btn">&times;</button>
                        </div>
                        <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                            <div class="text-sm mb-2 text-gray-600">
                                Period: ${formatDate(data.dateFrom)} to ${formatDate(data.dateTo)}
                            </div>
                            <table class="w-full text-xs border-collapse">
                                <thead class="bg-gray-100 sticky top-0">
                                    <tr>
                                        <th class="border px-2 py-1">Doc No</th>
                                        <th class="border px-2 py-1">Item Code</th>
                                        <th class="border px-2 py-1">Item Name</th>
                                        <th class="border px-2 py-1">Lot Number</th>
                                        <th class="border px-2 py-1">Qty</th>
                                        <th class="border px-2 py-1">Location</th>
                                        <th class="border px-2 py-1">Date</th>
                                        <th class="border px-2 py-1">Created By</th>
                                        <th class="border px-2 py-1">Remark</th>
                                    </tr>
                                </thead>
                                <tbody>
            `;
            
            if (history.length === 0) {
                modalHtml += '<tr><td colspan="9" class="border px-2 py-1 text-center text-gray-500">No transaction history found</td></tr>';
            } else {
                history.forEach(trx => {
                    modalHtml += `
                        <tr>
                            <td class="border px-2 py-1">${trx.DocNo || '-'}</td>
                            <td class="border px-2 py-1">${trx.ItemCode || '-'}</td>
                            <td class="border px-2 py-1">${trx.ItemName || '-'}</td>
                            <td class="border px-2 py-1">${trx.LotNumberComplete || '-'}</td>
                            <td class="border px-2 py-1 text-right">${formatNumber(trx.QtyOnHand || 0)}</td>
                            <td class="border px-2 py-1">${trx.Location || '-'}</td>
                            <td class="border px-2 py-1">${trx.CreatedDate ? formatDate(trx.CreatedDate) : '-'}</td>
                            <td class="border px-2 py-1">${trx.CreatedByName || '-'}</td>
                            <td class="border px-2 py-1">${trx.LineRemark || '-'}</td>
                        </tr>
                    `;
                });
            }
            
            modalHtml += `
                                </tbody>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button onclick="closeStockHistoryModal()" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Close</button>
                        </div>
                    </div>
                </div>
            `;
            
            document.body.insertAdjacentHTML('beforeend', modalHtml);
        }
        
        /**
         * Close stock detail modal
         */
        function closeStockDetailModal() {
            const modal = document.getElementById('stockDetailModal');
            if (modal) {
                modal.remove();
            }
        }
        
        /**
         * Close stock history modal
         */
        function closeStockHistoryModal() {
            const modal = document.getElementById('stockHistoryModal');
            if (modal) {
                modal.remove();
            }
        }
        
        /**
         * Get SVG icon for action
         */
        function getActionIconSvg(iconName) {
            const icons = {
                'eye': '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>',
                'download': '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>',
                'clock': '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
                'circle': '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke-width="2"/></svg>'
            };
            
            return icons[iconName] || icons['circle'];
        }
        
        // Expose functions to window for onclick handlers
        window.showActionDropdown = showActionDropdown;
        window.closeActionDropdown = closeActionDropdown;
        window.handleActionClick = handleActionClick;
        window.viewStockDetail = viewStockDetail;
        window.viewStockHistory = viewStockHistory;
        window.exportStockItem = exportStockItem;
        window.closeStockDetailModal = closeStockDetailModal;
        window.closeStockHistoryModal = closeStockHistoryModal;