console.log('=== STOCK RM DEBUG: Browser Console Test ===');
console.log('This script will help debug why no data is displayed');
console.log('Open DevTools Console (F12) and paste this script\n');

console.log('Step 1: Check if loadStockRMData function exists');
console.log('typeof loadStockRMData:', typeof loadStockRMData);

console.log('\nStep 2: Test API endpoint directly');
fetch(window.APP_ROUTES.materialIssuedStockRM + '?search=', {
    headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        'Accept': 'application/json'
    }
})
.then(response => {
    console.log('Response status:', response.status);
    console.log('Response OK:', response.ok);
    return response.json();
})
.then(result => {
    console.log('\n=== API RESPONSE ===');
    console.log('Success:', result.success);
    console.log('Count:', result.count);
    console.log('Data length:', result.data ? result.data.length : 'undefined');
    console.log('Data exists:', !!result.data);
    console.log('Data is array:', Array.isArray(result.data));
    
    if (result.data && result.data.length > 0) {
        console.log('\n✅ DATA FOUND!');
        console.log('First item:', result.data[0]);
        console.log('Field check:');
        console.log('  - StockPack:', result.data[0].StockPack);
        console.log('  - StockContent:', result.data[0].StockContent);
        console.log('  - ItemCode:', result.data[0].ItemCode);
        console.log('  - ItemName:', result.data[0].ItemName);
    } else {
        console.log('\n❌ NO DATA!');
        console.log('Full result:', result);
    }
})
.catch(error => {
    console.error('❌ ERROR:', error);
});

console.log('\nStep 3: Check stockRMData global variable');
console.log('typeof stockRMData:', typeof stockRMData);
console.log('stockRMData:', stockRMData);
