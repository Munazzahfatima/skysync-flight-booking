const CURRENCIES = {
    PKR: { rate: 1, symbol: 'Rs ' },
    USD: { rate: 1 / 278, symbol: '$' },
    EUR: { rate: 1 / 300, symbol: '€' }
};

// Global format function
window.formatPrice = function(basePricePkr) {
    let currentCurrency = localStorage.getItem('skysync_currency') || 'PKR';
    let curr = CURRENCIES[currentCurrency];
    let converted = parseFloat(basePricePkr) * curr.rate;
    
    // Add commas and fix to 0 decimals for PKR, 2 for others
    let formatted = currentCurrency === 'PKR' 
        ? Math.round(converted).toLocaleString() 
        : converted.toFixed(2).toLocaleString();
        
    return `${curr.symbol}${formatted}`;
};

// Update all elements with class 'money'
window.updateAllPrices = function() {
    document.querySelectorAll('.money').forEach(el => {
        let basePrice = el.getAttribute('data-base-price');
        if (basePrice) {
            el.innerText = window.formatPrice(basePrice);
        }
    });
};

document.addEventListener('DOMContentLoaded', () => {
    // Inject the currency selector into the navbar if not present
    let navLinks = document.querySelector('.nav-links');
    if (navLinks && !document.getElementById('currencySelector')) {
        let selectorHtml = `
            <select id="currencySelector" style="background: rgba(255,255,255,0.1); color: white; border: 1px solid rgba(255,255,255,0.3); padding: 5px 10px; border-radius: 5px; margin-right: 15px; font-weight: bold;">
                <option value="PKR" style="color: black;">PKR (₨)</option>
                <option value="USD" style="color: black;">USD ($)</option>
                <option value="EUR" style="color: black;">EUR (€)</option>
            </select>
        `;
        navLinks.insertAdjacentHTML('afterbegin', selectorHtml);
        
        let selector = document.getElementById('currencySelector');
        selector.value = localStorage.getItem('skysync_currency') || 'PKR';
        
        selector.addEventListener('change', (e) => {
            localStorage.setItem('skysync_currency', e.target.value);
            window.updateAllPrices();
            
            // Dispatch a custom event in case other scripts need to re-render (like charts or sliders)
            window.dispatchEvent(new Event('currencyChanged'));
        });
    }

    // Initial update
    window.updateAllPrices();
});
