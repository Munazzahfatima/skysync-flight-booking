<?php
session_start();
include("../backend/config.php");

// ======================
// GET DATA
// ======================
$schedule_id = isset($_GET['schedule_id']) ? intval($_GET['schedule_id']) : 0;
$return_schedule_id = isset($_GET['return_schedule_id']) ? intval($_GET['return_schedule_id']) : 0;

if (!$schedule_id) {
    die("Invalid schedule ID");
}

// ======================
// FETCH OUTBOUND FLIGHT
// ======================
$query = $conn->prepare("
SELECT 
    s.id as schedule_id,
    f.airline,
    s.departure_time,
    s.arrival_time,
    s.flight_date,
    s.price,
    a1.id as from_id,
    a2.id as to_id,
    a1.name AS departure_city,
    a2.name AS arrival_city
FROM schedules s
JOIN flights f ON s.flight_id = f.id
JOIN airports a1 ON s.from_airport = a1.id
JOIN airports a2 ON s.to_airport = a2.id
WHERE s.id = ?
");
$query->bind_param("i", $schedule_id);
$query->execute();
$flight = $query->get_result()->fetch_assoc();

if (!$flight) {
    die("Outbound flight not found");
}

// ======================
// FETCH RETURN FLIGHT
// ======================
$return_flight = null;
if ($return_schedule_id) {
    $query2 = $conn->prepare("
    SELECT 
        s.id as schedule_id,
        f.airline,
        s.departure_time,
        s.arrival_time,
        s.flight_date,
        s.price,
        a1.name AS departure_city,
        a2.name AS arrival_city
    FROM schedules s
    JOIN flights f ON s.flight_id = f.id
    JOIN airports a1 ON s.from_airport = a1.id
    JOIN airports a2 ON s.to_airport = a2.id
    WHERE s.id = ?
    ");
    $query2->bind_param("i", $return_schedule_id);
    $query2->execute();
    $return_flight = $query2->get_result()->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Booking - SkySync</title>
<link rel="stylesheet" href="../assets/css/style.css">
<!-- intl-tel-input -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@23/build/css/intlTelInput.css">
<style>
.money-label { font-weight: bold; color: #2ecc71; }
.field-wrap { position: relative; }
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
@media(max-width:600px){ .form-grid { grid-template-columns: 1fr; } }
</style>
</head>
<body>

<!-- NAVBAR -->
<?php include 'navbar.php'; ?>

<div class="booking-container" style="margin-top: 80px;">

<!-- ================= LEFT PANEL ================= -->
<div class="left-panel">

    <div class="flight-header">
        <div class="flight-title">Round Trip Booking</div>

        <div class="flight-options" style="margin-top: 15px;">
            <label>
                <input type="checkbox" id="seatToggle1"> Outbound Seat ( <span class="money money-label" data-base-price="5000"></span> )
            </label>

            <?php if($return_flight): ?>
            <label id="returnSeatToggleWrap">
                <input type="checkbox" id="seatToggle2"> Return Seat ( <span class="money money-label" data-base-price="5000"></span> )
            </label>
            <?php endif; ?>
        </div>
    </div>

    <!-- OUTBOUND SEATS -->
    <div id="seatMap1Wrap" style="display:none;">
        <h4>Outbound Seat</h4>
        <div class="seat-container">
            <div id="seatMap1" class="seat-map"></div>
        </div>
    </div>

    <!-- RETURN SEATS -->
    <?php if($return_flight): ?>
    <div id="seatMap2Wrap" style="display:none;">
        <h4>Return Seat</h4>
        <div class="seat-container">
            <div id="seatMap2" class="seat-map"></div>
        </div>
    </div>
    <?php endif; ?>

</div>

<!-- ================= RIGHT PANEL ================= -->
<div class="right-panel">

<!-- OUTBOUND -->
<div class="card" style="border-left: 4px solid #1e90ff;">
    <h3 style="color: #1e90ff;">✈️ Outbound Flight</h3>
    <p><strong><?php echo $flight['airline']; ?></strong></p>
    <p><?php echo $flight['departure_city']; ?> → <?php echo $flight['arrival_city']; ?></p>
    <small><?php echo date("d M Y H:i", strtotime($flight['flight_date'] . ' ' . $flight['departure_time'])); ?></small>
</div>

<!-- RETURN -->
<?php if($return_flight): ?>
<div class="card" style="border-left: 4px solid #e74c3c; margin-top: 15px;">
    <h3 style="color: #e74c3c;">🔁 Return Flight</h3>
    <p><strong><?php echo $return_flight['airline']; ?></strong></p>
    <p><?php echo $return_flight['departure_city']; ?> → <?php echo $return_flight['arrival_city']; ?></p>
    <small><?php echo date("d M Y H:i", strtotime($return_flight['flight_date'] . ' ' . $return_flight['departure_time'])); ?></small>
</div>
<?php endif; ?>

<!-- PASSENGER -->
<div class="card" style="margin-top: 15px;">
    <h3>Passenger Info</h3>
    <div class="form-grid">

        <!-- Full Name -->
        <div class="field-wrap">
            <input type="text" id="name" placeholder="Full Name"
                   value="<?php echo htmlspecialchars($_GET['name'] ?? ''); ?>">
        </div>

        <!-- Email -->
        <div class="field-wrap">
            <input type="email" id="email" placeholder="Email  e.g. name@gmail.com"
                   value="<?php echo htmlspecialchars($_GET['email'] ?? ''); ?>">
            <span class="field-msg"></span>
        </div>

        <!-- Phone with country flag -->
        <div class="field-wrap" style="grid-column: span 2;">
            <label style="font-size:12px; color:rgba(255,255,255,0.6); margin-bottom:4px; display:block;">
                Phone Number
            </label>
            <input type="tel" id="phone"
                   value="<?php echo htmlspecialchars($_GET['phone'] ?? ''); ?>">
            <span class="field-msg"></span>
        </div>

        <!-- CNIC / Passport -->
        <div class="field-wrap" style="grid-column: span 2;">
            <label style="font-size:12px; color:rgba(255,255,255,0.6); margin-bottom:4px; display:block;">
                ID Document
            </label>
            <div style="display:flex; gap:10px; align-items:flex-start;">
                <select id="doc-type" style="padding:13px 10px; border-radius:10px; border:1px solid rgba(255,255,255,0.2); background:rgba(255,255,255,0.08); color:#fff; font-size:14px; cursor:pointer; flex-shrink:0;">
                    <option value="cnic">🇵🇰 CNIC</option>
                    <option value="passport">🛂 Passport</option>
                </select>
                <div style="flex:1;">
                    <input type="text" id="cnic" placeholder="XXXXX-XXXXXXX-X"
                           value="<?php echo htmlspecialchars($_GET['cnic'] ?? ''); ?>"
                           maxlength="15" style="width:100%; box-sizing:border-box;">
                    <span class="field-msg"></span>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- BAGGAGE -->
<div class="baggage-grid" style="margin-top: 15px; display:flex; gap: 15px;">

    <div class="baggage-box" style="flex: 1;">
        <label>Outbound Baggage</label>
        <select id="baggage1" style="width: 100%; padding: 8px;">
            <option value="0">7kg Free</option>
            <option value="5000">+10kg (Base: 5000)</option>
            <option value="10000">+20kg (Base: 10000)</option>
        </select>
    </div>

    <?php if($return_flight): ?>
    <div class="baggage-box" id="returnBaggageWrap" style="flex: 1;">
        <label>Return Baggage</label>
        <select id="baggage2" style="width: 100%; padding: 8px;">
            <option value="0">7kg Free</option>
            <option value="5000">+10kg (Base: 5000)</option>
            <option value="10000">+20kg (Base: 10000)</option>
        </select>
    </div>
    <?php endif; ?>

</div>

<!-- PRICE -->
<div class="price-card" style="margin-top: 15px;">
    <h3>Price Summary</h3>

    <div class="price-row" style="display:flex; justify-content:space-between; margin-bottom: 5px;">
        <span>Outbound Fare</span>
        <span class="money" data-base-price="<?php echo $flight['price']; ?>"></span>
    </div>

    <?php if($return_flight): ?>
    <div class="price-row" id="returnFlightRow" style="display:flex; justify-content:space-between; margin-bottom: 5px;">
        <span>Return Fare</span>
        <span class="money" data-base-price="<?php echo $return_flight['price']; ?>"></span>
    </div>
    <?php endif; ?>

    <div class="price-row" style="display:flex; justify-content:space-between; margin-bottom: 5px;">
        <span>Seat (Outbound)</span>
        <span class="money" id="seatPrice1" data-base-price="0"></span>
    </div>

    <?php if($return_flight): ?>
    <div class="price-row" id="returnSeatRow" style="display:flex; justify-content:space-between; margin-bottom: 5px;">
        <span>Seat (Return)</span>
        <span class="money" id="seatPrice2" data-base-price="0"></span>
    </div>
    <?php endif; ?>

    <div class="price-row" style="display:flex; justify-content:space-between; margin-bottom: 5px;">
        <span>Baggage (Outbound)</span>
        <span class="money" id="bagPrice1" data-base-price="0"></span>
    </div>

    <?php if($return_flight): ?>
    <div class="price-row" id="returnBagRow" style="display:flex; justify-content:space-between; margin-bottom: 5px;">
        <span>Baggage (Return)</span>
        <span class="money" id="bagPrice2" data-base-price="0"></span>
    </div>
    <?php endif; ?>

    <hr style="margin: 10px 0; border-color: rgba(255,255,255,0.2);">

    <div class="total-row" style="display:flex; justify-content:space-between; font-size: 20px; font-weight: bold; color: #2ecc71;">
        <span>Total</span>
        <span class="money" id="total" data-base-price="<?php echo $flight['price'] + ($return_flight ? $return_flight['price'] : 0); ?>"></span>
    </div>

    <button class="checkout-btn" onclick="checkout()" style="width:100%; margin-top: 15px; padding: 12px; font-size: 16px;">Proceed to Payment</button>
</div>

</div>

</div>

<!-- PASS DATA -->
<script>
const schedule_id = <?php echo $schedule_id; ?>;
const return_schedule_id = <?php echo $return_schedule_id; ?>;
const base_outbound_price = <?php echo $flight['price']; ?>;
const base_return_price = <?php echo $return_flight ? $return_flight['price'] : 0; ?>;
</script>

<script src="../assets/js/booking.js?v=<?php echo time(); ?>"></script>

<!-- intl-tel-input + validation -->
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@23/build/js/intlTelInput.min.js"></script>
<script src="../assets/js/validation.js?v=<?php echo time(); ?>"></script>
<script>
// ── Phone field init ──────────────────────────────────────────────────────────
let phoneIti = null;

document.addEventListener('DOMContentLoaded', function () {
    const phoneInput = document.getElementById('phone');

    phoneIti = window.intlTelInput(phoneInput, {
        initialCountry: 'pk',
        separateDialCode: true,
        preferredCountries: ['pk', 'ae', 'sa', 'gb', 'us'],
        utilsScript: 'https://cdn.jsdelivr.net/npm/intl-tel-input@23/build/js/utils.js'
    });

    // Live phone validation
    phoneInput.addEventListener('blur', function () {
        if (phoneInput.value.trim() === '') {
            clearFieldState(phoneInput.closest('.iti') || phoneInput);
            return;
        }
        if (!phoneIti.isValidNumber()) {
            const err = phoneIti.getValidationError();
            const msgs = {
                1: 'Invalid country code.',
                2: 'Number is too short.',
                3: 'Number is too long.',
                4: 'Invalid number.',
                5: 'Invalid number for this country.'
            };
            setFieldError(phoneInput, '⚠ ' + (msgs[err] || 'Invalid phone number.'));
            // Mark the iti wrapper
            const wrap = phoneInput.closest('.iti');
            if (wrap) wrap.classList.add('field-error');
        } else {
            setFieldOk(phoneInput);
            const wrap = phoneInput.closest('.iti');
            if (wrap) { wrap.classList.remove('field-error'); wrap.classList.add('field-ok'); }
        }
    });

    // Live email validation
    const emailInput = document.getElementById('email');
    emailInput.addEventListener('blur', function () {
        if (!emailInput.value.trim()) return;
        if (!validateEmail(emailInput.value)) {
            setFieldError(emailInput, '⚠ Enter a valid email  e.g. name@gmail.com');
        } else {
            setFieldOk(emailInput);
        }
    });

    // CNIC / Passport
    const docType  = document.getElementById('doc-type');
    const cnicInput = document.getElementById('cnic');

    docType.addEventListener('change', function () {
        if (this.value === 'cnic') {
            cnicInput.placeholder = 'XXXXX-XXXXXXX-X  (13 digits)';
            cnicInput.maxLength = 15;
        } else {
            cnicInput.placeholder = 'Passport No.  e.g. AB1234567';
            cnicInput.maxLength = 9;
        }
        cnicInput.value = '';
        clearFieldState(cnicInput);
    });

    // Auto-format CNIC while typing
    cnicInput.addEventListener('input', function () {
        if (docType.value === 'cnic') {
            const pos = this.selectionStart;
            this.value = formatCNIC(this.value);
        }
    });

    cnicInput.addEventListener('blur', function () {
        if (!cnicInput.value.trim()) return;
        if (docType.value === 'cnic') {
            if (!validateCNIC(cnicInput.value)) {
                setFieldError(cnicInput, '⚠ CNIC must be 13 digits  e.g. 12345-6789012-3');
            } else {
                setFieldOk(cnicInput);
            }
        } else {
            if (!validatePassport(cnicInput.value)) {
                setFieldError(cnicInput, '⚠ Passport must be 6–9 alphanumeric characters.');
            } else {
                setFieldOk(cnicInput);
            }
        }
    });
});

// ── Override checkout to validate before submitting ───────────────────────────
const _originalCheckout = checkout;
window.checkout = function () {
    let ok = true;

    // Name
    const nameEl = document.getElementById('name');
    if (!nameEl.value.trim()) {
        setFieldError(nameEl, '⚠ Full name is required.');
        ok = false;
    } else { setFieldOk(nameEl); }

    // Email
    const emailEl = document.getElementById('email');
    if (!validateEmail(emailEl.value)) {
        setFieldError(emailEl, '⚠ Enter a valid email  e.g. name@gmail.com');
        ok = false;
    } else { setFieldOk(emailEl); }

    // Phone
    const phoneEl = document.getElementById('phone');
    if (!phoneIti || !phoneIti.isValidNumber()) {
        setFieldError(phoneEl, '⚠ Enter a valid phone number with country code.');
        const wrap = phoneEl.closest('.iti');
        if (wrap) wrap.classList.add('field-error');
        ok = false;
    } else {
        setFieldOk(phoneEl);
        const wrap = phoneEl.closest('.iti');
        if (wrap) { wrap.classList.remove('field-error'); wrap.classList.add('field-ok'); }
    }

    // CNIC / Passport
    const cnicEl  = document.getElementById('cnic');
    const docType = document.getElementById('doc-type').value;
    if (docType === 'cnic' && !validateCNIC(cnicEl.value)) {
        setFieldError(cnicEl, '⚠ CNIC must be 13 digits  e.g. 12345-6789012-3');
        ok = false;
    } else if (docType === 'passport' && !validatePassport(cnicEl.value)) {
        setFieldError(cnicEl, '⚠ Passport must be 6–9 alphanumeric characters.');
        ok = false;
    } else { setFieldOk(cnicEl); }

    if (!ok) return;

    // Store full international phone number back into the input
    // so booking.js picks it up correctly
    document.getElementById('phone').value = phoneIti.getNumber();

    _originalCheckout();
};
</script>

</body>
</html>