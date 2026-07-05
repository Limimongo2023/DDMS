// Disable right click (not reliable)
document.addEventListener('contextmenu', function(e) {
    e.preventDefault();
    return false;
});

// Disable F12, Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+U
document.addEventListener('keydown', function(e) {
    // F12 key
    if (e.key === 'F12') {
        e.preventDefault();
        return false;
    }
    // Ctrl+Shift+I
    if (e.ctrlKey && e.shiftKey && e.key === 'I') {
        e.preventDefault();
        return false;
    }
    // Ctrl+Shift+J
    if (e.ctrlKey && e.shiftKey && e.key === 'J') {
        e.preventDefault();
        return false;
    }
    // Ctrl+U
    if (e.ctrlKey && e.key === 'u') {
        e.preventDefault();
        return false;
    }
    // Ctrl+S
    if (e.ctrlKey && e.key === 's') {
        e.preventDefault();
        return false;
    }
});

// Detect DevTools opening (advanced)
let devToolsOpen = false;
const element = new Image();
Object.defineProperty(element, 'id', {
    get: function() {
        devToolsOpen = true;
        console.log('DevTools is open!');
        // You can redirect or show alert
        // alert('Developer tools detected!');
        return '';
    }
});
console.log(element);
import './bootstrap';

// Global functions for loan calculations
window.calculateLoanAmount = function(principal, interest, days) {
    const dailyInterest = interest / 365;
    const totalInterest = principal * dailyInterest * days;
    const totalAmount = principal + totalInterest;
    console.log('Total amount:', totalAmount);
    return totalAmount;
};

// Or use modules
export function calculateLoanAmount(principal, interest, days) {
    const dailyInterest = interest / 365;
    const totalInterest = principal * dailyInterest * days;
    const totalAmount = principal + totalInterest;
    return totalAmount;
}