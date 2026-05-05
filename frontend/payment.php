<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Payment - SkySync</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">

<style>
body {
    margin: 0;
    font-family: 'Inter', sans-serif;
    background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.85)), url('../assets/images/plane.jpg') center/cover no-repeat fixed;
    display: flex;
    flex-direction: column;
    height: 100vh;
}

.navbar {
    background: rgba(0,0,0,0.6) !important;
}

.main-content {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.card {
    width: 100%;
    max-width: 450px;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    padding: 40px;
    text-align: center;
    box-shadow: 0 15px 35px rgba(0,0,0,0.4);
    color: white;
}

.card h2 {
    margin-top: 0;
    font-size: 28px;
    font-weight: 800;
    margin-bottom: 30px;
}

.total {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 30px;
    background: rgba(0,0,0,0.3);
    padding: 15px;
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,0.1);
}

.total span {
    font-size: 28px;
    font-weight: 800;
    color: #1e90ff;
    margin-left: 5px;
}

.options-grid {
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-bottom: 30px;
}

.option {
    background: rgba(255, 255, 255, 0.05);
    border: 2px solid rgba(255, 255, 255, 0.2);
    padding: 18px;
    border-radius: 12px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 600;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.option:hover {
    background: rgba(255, 255, 255, 0.1);
}

.option.selected {
    border-color: #1e90ff;
    background: rgba(30, 144, 255, 0.2);
    box-shadow: 0 0 15px rgba(30, 144, 255, 0.3);
}

.pay-btn {
    width: 100%;
    padding: 18px;
    border: none;
    border-radius: 12px;
    background: linear-gradient(135deg, #1e90ff, #0066cc);
    color: white;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(30,144,255,0.4);
}

.pay-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(30,144,255,0.6);
}
</style>
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="main-content">
    <div class="card">

        <h2>💳 Secure Checkout</h2>

        <div class="total">
            Total Due: <span class="money" id="total" data-base-price="0">0</span>
        </div>

        <div class="options-grid">
            <div class="option" onclick="selectOption('paid')" id="payNow">
                💳 Pay Now
            </div>
            
            <div class="option" onclick="selectOption('pending')" id="payLater">
                ⏳ Pay Later (7 days)
            </div>
        </div>

        <button class="pay-btn" onclick="processPayment()">Complete Booking</button>

    </div>
</div>

<script>
// ======================
let selected = "paid";
let reference = new URLSearchParams(window.location.search).get("ref");

// ======================
// LOAD BOOKING
// ======================
fetch("../backend/get_booking_by_ref.php?ref=" + reference)
.then(res => res.json())
.then(data => {
    if(!data){
        alert("Booking not found");
        window.location.href = "user_dashboard.php";
        return;
    }
    // Update base price for currency script
    document.getElementById("total").setAttribute("data-base-price", data.total);
    if(window.updateAllPrices) window.updateAllPrices();
})
.catch(() => alert("Error loading booking details"));

// ======================
// SELECT OPTION
// ======================
function selectOption(type){
    selected = type;

    document.getElementById("payNow").classList.remove("selected");
    document.getElementById("payLater").classList.remove("selected");

    if(type === "paid"){
        document.getElementById("payNow").classList.add("selected");
    } else {
        document.getElementById("payLater").classList.add("selected");
    }
}

// Default select
selectOption("paid");

// ======================
// PROCESS PAYMENT
// ======================
function processPayment(){
    fetch("../backend/update_payment.php", {
        method:"POST",
        headers:{"Content-Type":"application/json"},
        body: JSON.stringify({
            reference: reference,
            payment_status: selected
        })
    })
    .then(res => res.text())
    .then(ref => {
        if(!ref){
            alert("Payment failed");
            return;
        }
        // Redirect to ticket page using the reference returned
        window.location.href = "ticket.php?ref=" + ref;
    })
    .catch(() => alert("Payment processing error. Please try again."));
}
</script>

</body>
</html>