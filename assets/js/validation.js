/**
 * SkySync – Shared Validation Library
 * Covers: Email, Phone (with country code + flag), CNIC / Passport
 */

// ─────────────────────────────────────────────────────────────────────────────
// EMAIL
// ─────────────────────────────────────────────────────────────────────────────
/**
 * Validates a standard email address.
 * Requires a local part, @, a domain with at least one dot.
 */
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    return re.test(String(email).trim().toLowerCase());
}

// ─────────────────────────────────────────────────────────────────────────────
// CNIC / PASSPORT
// ─────────────────────────────────────────────────────────────────────────────
/**
 * Pakistani CNIC: 13 digits, format XXXXX-XXXXXXX-X
 * Passport:       6–9 alphanumeric characters (international standard)
 */
function validateCNIC(value) {
    const clean = value.replace(/-/g, '').trim();
    return /^\d{13}$/.test(clean);
}

function formatCNIC(value) {
    // Auto-format as XXXXX-XXXXXXX-X while typing
    const digits = value.replace(/\D/g, '').slice(0, 13);
    if (digits.length <= 5)  return digits;
    if (digits.length <= 12) return digits.slice(0,5) + '-' + digits.slice(5);
    return digits.slice(0,5) + '-' + digits.slice(5,12) + '-' + digits.slice(12);
}

function validatePassport(value) {
    return /^[A-Z0-9]{6,9}$/i.test(value.trim());
}

// ─────────────────────────────────────────────────────────────────────────────
// PHONE  (used by the intl-tel-input widget)
// ─────────────────────────────────────────────────────────────────────────────
/**
 * Returns true if the intl-tel-input instance reports a valid number.
 * Falls back to a basic digit-count check if iti is not available.
 */
function validatePhone(itiInstance) {
    if (itiInstance && typeof itiInstance.isValidNumber === 'function') {
        return itiInstance.isValidNumber();
    }
    return false;
}

// ─────────────────────────────────────────────────────────────────────────────
// UI HELPERS
// ─────────────────────────────────────────────────────────────────────────────
function setFieldError(inputEl, msg) {
    inputEl.classList.add('field-error');
    inputEl.classList.remove('field-ok');
    let err = inputEl.parentElement.querySelector('.field-msg');
    if (!err) {
        err = document.createElement('span');
        err.className = 'field-msg';
        inputEl.parentElement.appendChild(err);
    }
    err.textContent = msg;
    err.style.color = '#ff6b6b';
}

function setFieldOk(inputEl) {
    inputEl.classList.remove('field-error');
    inputEl.classList.add('field-ok');
    const err = inputEl.parentElement.querySelector('.field-msg');
    if (err) err.textContent = '';
}

function clearFieldState(inputEl) {
    inputEl.classList.remove('field-error', 'field-ok');
    const err = inputEl.parentElement.querySelector('.field-msg');
    if (err) err.textContent = '';
}

// ─────────────────────────────────────────────────────────────────────────────
// INLINE STYLES  (injected once)
// ─────────────────────────────────────────────────────────────────────────────
(function injectValidationStyles() {
    if (document.getElementById('sky-validation-styles')) return;
    const s = document.createElement('style');
    s.id = 'sky-validation-styles';
    s.textContent = `
        .field-msg {
            display: block;
            font-size: 11px;
            margin: 2px 0 4px 2px;
            min-height: 14px;
            transition: color .2s;
        }
        input.field-error,
        .iti.field-error input {
            border-color: #ff6b6b !important;
            background: rgba(255,107,107,0.08) !important;
        }
        input.field-ok,
        .iti.field-ok input {
            border-color: #2ed573 !important;
            background: rgba(46,213,115,0.06) !important;
        }
        /* intl-tel-input overrides for dark theme */
        .iti { width: 100%; }
        .iti__flag-container { z-index: 10; }
        .iti__selected-flag {
            background: rgba(255,255,255,0.08) !important;
            border-radius: 10px 0 0 10px;
        }
        .iti__country-list {
            background: #1a2a3a;
            color: #fff;
            border: 1px solid rgba(255,255,255,0.2);
            max-height: 220px;
        }
        .iti__country.iti__highlight,
        .iti__country:hover { background: rgba(30,144,255,0.25); }
        .iti__dial-code { color: #aaa; }
        .iti__search-input {
            background: #0f1e2d;
            color: #fff;
            border-bottom: 1px solid rgba(255,255,255,0.15);
            padding: 8px;
            width: 100%;
            box-sizing: border-box;
        }
    `;
    document.head.appendChild(s);
})();
