<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Material Issued - Dropdown Debug Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .card { background: white; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
        .badge { padding: 6px 16px; border-radius: 20px; font-size: 14px; font-weight: 600; }
        .badge.success { background: #48bb78; color: white; }
        .badge.error { background: #f56565; color: white; }
        .series-item { transition: all 0.3s; cursor: pointer; }
        .series-item:hover { background: #f7fafc; transform: translateX(4px); }
    </style>
</head>
<body class="p-8">
    <div class="max-w-6xl mx-auto">
        <div class="card p-8 mb-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">🔍 Material Issued Dropdown Debug</h1>
            <p class="text-gray-600 mb-6">Real-time endpoint test - Login sebagai user Internship (ID: 1)</p>
            
            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
                <h2 class="font-bold text-blue-900 mb-2">ℹ️ Test Info</h2>
                <p class="text-blue-800 text-sm"><strong>Endpoint:</strong> /material/issued/document-series</p>
                <p class="text-blue-800 text-sm"><strong>Expected:</strong> 10 document series</p>
                <p class="text-blue-800 text-sm"><strong>Module ID:</strong> 84 (Material Issued)</p>
            </div>
            
            <div class="flex gap-4 mb-6">
                <button onclick="testEndpoint()" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg font-semibold hover:shadow-lg transition-all">
                    🌐 Test Endpoint NOW
                </button>
                <button onclick="testWithCache()" class="px-6 py-3 bg-gradient-to-r from-purple-600 to-purple-700 text-white rounded-lg font-semibold hover:shadow-lg transition-all">
                    🔄 Test With Cache
                </button>
                <button onclick="clearAndTest()" class="px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-lg font-semibold hover:shadow-lg transition-all">
                    🗑️ Clear Cache & Test
                </button>
                <button onclick="location.reload(true)" class="px-6 py-3 bg-gray-600 text-white rounded-lg font-semibold hover:bg-gray-700 transition-all">
                    ♻️ Hard Reload (Ctrl+F5)
                </button>
            </div>
            
            <div id="results" class="hidden">
                <div class="border-t-2 border-gray-200 pt-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xl font-bold text-gray-800">Test Results</h3>
                        <span id="badge" class="badge">Loading...</span>
                    </div>
                    <div id="content"></div>
                </div>
            </div>
        </div>
        
        <div id="console" class="card p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">📋 Console Log</h3>
            <div id="consoleOutput" class="bg-gray-900 text-green-400 p-4 rounded-lg font-mono text-xs max-h-96 overflow-y-auto">
                <div>Ready to test... Click button above.</div>
            </div>
        </div>
    </div>
    
    <script>
        function log(message, type = 'info') {
            const console = document.getElementById('consoleOutput');
            const timestamp = new Date().toLocaleTimeString();
            const colors = {
                info: 'text-green-400',
                success: 'text-blue-400',
                error: 'text-red-400',
                warning: 'text-yellow-400'
            };
            const color = colors[type] || colors.info;
            console.innerHTML += `<div class="${color}">[${timestamp}] ${message}</div>`;
            console.scrollTop = console.scrollHeight;
        }
        
        async function testEndpoint() {
            log('Starting endpoint test...', 'info');
            const results = document.getElementById('results');
            const content = document.getElementById('content');
            const badge = document.getElementById('badge');
            
            results.classList.remove('hidden');
            badge.className = 'badge';
            badge.textContent = 'Loading...';
            content.innerHTML = '<div class="text-center py-8"><div class="animate-spin inline-block w-12 h-12 border-4 border-blue-600 border-t-transparent rounded-full"></div><p class="mt-4 text-gray-600">Fetching data...</p></div>';
            
            try {
                log('Fetching /material/issued/document-series', 'info');
                const response = await fetch('/material/issued/document-series', {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Cache-Control': 'no-cache, no-store, must-revalidate',
                        'Pragma': 'no-cache'
                    },
                    cache: 'no-store'
                });
                
                log(`Response status: ${response.status}`, response.ok ? 'success' : 'error');
                
                const data = await response.json();
                log('Response received', 'success');
                
                if (data.success && Array.isArray(data.series)) {
                    const count = data.series.length;
                    log(`Series count: ${count}`, count >= 10 ? 'success' : 'warning');
                    
                    badge.className = count >= 10 ? 'badge success' : 'badge error';
                    badge.textContent = `${count} Series Found`;
                    
                    let html = `
                        <div class="bg-white border border-gray-200 rounded-lg p-4 mb-4">
                            <h4 class="font-bold text-gray-800 mb-2">📊 Summary</h4>
                            <div class="grid grid-cols-3 gap-4 text-sm">
                                <div><strong>Expected:</strong> 10 series</div>
                                <div><strong>Received:</strong> ${count} series</div>
                                <div><strong>Status:</strong> ${count >= 10 ? '✅ PASS' : '❌ FAIL'}</div>
                            </div>
                        </div>
                        
                        <h4 class="font-bold text-gray-800 mb-3">📋 Document Series List</h4>
                        <div class="space-y-2 mb-6">
                    `;
                    
                    data.series.forEach((series, index) => {
                        log(`Series ${index + 1}: ${series.code} - ${series.name}`, 'info');
                        html += `
                            <div class="series-item bg-white border border-gray-200 rounded-lg p-3">
                                <div class="flex items-center gap-3">
                                    <div class="text-2xl">${series.icon || '📄'}</div>
                                    <div class="flex-1">
                                        <div class="font-semibold text-gray-800">${series.name}</div>
                                        <div class="text-xs text-gray-500">Series: ${series.series} | Code: ${series.code} | ID: ${series.id}</div>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    
                    html += '</div>';
                    
                    // JSON view
                    html += `
                        <details class="bg-gray-50 border border-gray-300 rounded-lg p-4">
                            <summary class="font-bold text-gray-800 cursor-pointer">🔧 View Raw JSON Response</summary>
                            <pre class="mt-3 bg-gray-900 text-green-400 p-4 rounded text-xs overflow-x-auto">${JSON.stringify(data, null, 2)}</pre>
                        </details>
                    `;
                    
                    content.innerHTML = html;
                    log('Rendering complete!', 'success');
                    
                } else {
                    log('Invalid response structure', 'error');
                    badge.className = 'badge error';
                    badge.textContent = 'Error';
                    content.innerHTML = `
                        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded">
                            <h4 class="font-bold text-red-900 mb-2">⚠️ Unexpected Response</h4>
                            <pre class="text-xs text-red-800">${JSON.stringify(data, null, 2)}</pre>
                        </div>
                    `;
                }
                
            } catch (error) {
                log(`ERROR: ${error.message}`, 'error');
                badge.className = 'badge error';
                badge.textContent = 'Failed';
                content.innerHTML = `
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded">
                        <h4 class="font-bold text-red-900 mb-2">❌ Request Failed</h4>
                        <p class="text-red-800">${error.message}</p>
                    </div>
                `;
            }
        }
        
        async function testWithCache() {
            log('Testing WITH cache (normal fetch)...', 'warning');
            const response = await fetch('/material/issued/document-series');
            const data = await response.json();
            log(`Cached result: ${data.series?.length || 0} series`, 'warning');
            alert(`Cached result: ${data.series?.length || 0} series found`);
        }
        
        async function clearAndTest() {
            log('Clearing cache and testing...', 'warning');
            
            // Clear localStorage
            localStorage.clear();
            log('localStorage cleared', 'success');
            
            // Clear sessionStorage
            sessionStorage.clear();
            log('sessionStorage cleared', 'success');
            
            // Wait a bit
            await new Promise(resolve => setTimeout(resolve, 500));
            
            // Test
            await testEndpoint();
        }
        
        // Auto-test on load
        window.addEventListener('load', () => {
            log('Page loaded. User can start testing.', 'success');
        });
    </script>
</body>
</html>
