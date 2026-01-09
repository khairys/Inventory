/**
 * Material Issued - Alert & Confirmation System
 * Handles custom alert and confirm dialogs
 */

let alertCallback = null;

function customAlert(message, title = '⚠️ Alert') {
    return new Promise((resolve) => {
        document.getElementById('alertTitle').innerHTML = title;
        document.getElementById('alertMessage').innerHTML = message;
        document.getElementById('alertBtnCancel').style.display = 'none';
        document.getElementById('alertBtnOk').textContent = 'OK';
        document.getElementById('customAlert').style.display = 'flex';
        document.body.classList.add('modal-open');
        alertCallback = () => {
            resolve(true);
        };
    });
}

function customConfirm(message, title = '❓ Confirmation') {
    return new Promise((resolve) => {
        document.getElementById('alertTitle').innerHTML = title;
        document.getElementById('alertMessage').innerHTML = message;
        document.getElementById('alertBtnCancel').style.display = 'inline-block';
        document.getElementById('alertBtnOk').textContent = 'Yes';
        document.getElementById('customAlert').style.display = 'flex';
        document.body.classList.add('modal-open');
        alertCallback = (result) => {
            resolve(result);
        };
    });
}

function closeCustomAlert(result) {
    document.getElementById('customAlert').style.display = 'none';
    document.body.classList.remove('modal-open');
    if (alertCallback) {
        alertCallback(result);
        alertCallback = null;
    }
}
