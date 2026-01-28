/**
 * Material Received - Document Series Module
 * Document type dropdown and series loading functionality
 */

/**
 * Load Document Series for dropdown
 */
async function loadDocumentSeries() {
    try {
        console.log('📄 Loading document series...');
        const response = await fetch(window.APP_ROUTES.materialReceivedDocumentSeries);
        const data = await response.json();
        
        console.log('Document series response:', data);
        
        if (data.success && data.series && data.series.length > 0) {
            renderDocTypeDropdown(data.series);
        } else {
            console.warn('No document series found');
        }
    } catch (error) {
        console.error('Error loading document series:', error);
    }
}

/**
 * Render Document Type Dropdown
 */
function renderDocTypeDropdown(series) {
    const container = document.getElementById('receivedDocTypeDropdown');
    if (!container) return;
    
    container.innerHTML = '';
    
    series.forEach((item, index) => {
        const div = document.createElement('div');
        div.className = 'doc-type-item';
        div.onclick = () => selectDocType(item);
        
        div.innerHTML = `
            <div class="doc-type-icon">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div class="doc-type-content">
                <span class="doc-type-title">${item.name || item.DocType || ''}</span>
                <span class="doc-type-code">${item.series || item.Series || ''}</span>
            </div>
        `;
        
        container.appendChild(div);
        
        if (index < series.length - 1) {
            const divider = document.createElement('div');
            divider.className = 'doc-type-divider';
            container.appendChild(divider);
        }
    });
}

/**
 * Select Document Type
 */
function selectDocType(docType) {
    console.log('📋 Selected doc type:', docType);
    selectedDocType = docType;
    
    // Update display
    const btnText = document.getElementById('docTypeButtonText');
    if (btnText) {
        btnText.textContent = docType.name || docType.DocType || 'Select Type';
    }
    
    // Hide dropdown
    toggleReceivedDocTypeDropdown();
    
    // Generate new document number
    if (typeof generateNewDocNo === 'function') {
        generateNewDocNo();
    }
    
    markFormChanged();
}

/**
 * Toggle Document Type Dropdown
 */
function toggleReceivedDocTypeDropdown() {
    const dropdown = document.getElementById('receivedDocTypeDropdown');
    if (!dropdown) return;
    
    if (dropdown.style.display === 'none' || !dropdown.style.display) {
        dropdown.style.display = 'block';
        
        // Close on outside click
        setTimeout(() => {
            document.addEventListener('click', closeDocTypeDropdownOnOutside);
        }, 10);
    } else {
        dropdown.style.display = 'none';
        document.removeEventListener('click', closeDocTypeDropdownOnOutside);
    }
}

function closeDocTypeDropdownOnOutside(e) {
    const dropdown = document.getElementById('receivedDocTypeDropdown');
    const button = document.getElementById('docTypeButton');
    
    if (dropdown && button && !dropdown.contains(e.target) && !button.contains(e.target)) {
        dropdown.style.display = 'none';
        document.removeEventListener('click', closeDocTypeDropdownOnOutside);
    }
}

// Export to global scope
window.MaterialReceived = window.MaterialReceived || {};
window.MaterialReceived.DocumentSeries = {
    loadDocumentSeries,
    renderDocTypeDropdown,
    selectDocType,
    toggleReceivedDocTypeDropdown
};

// Direct exports for backward compatibility
window.loadDocumentSeries = loadDocumentSeries;
window.selectDocType = selectDocType;
window.toggleReceivedDocTypeDropdown = toggleReceivedDocTypeDropdown;
