// ======================
// GLOBAL STATE
// ======================
let baggage1 = 0;
let baggage2 = 0;

let seat1 = "";
let seat2 = "";

let seatPrice1 = 0;
let seatPrice2 = 0;

// ✅ BOOKED SEATS
let bookedOutboundSeats = [];
let bookedReturnSeats = [];

// ======================
// LOAD BOOKED SEATS
// ======================
async function loadBookedSeats(sch_id, type){
    const dateParams = new URLSearchParams(window.location.search);
    const dateStr = type === "outbound" ? dateParams.get("date") : dateParams.get("return_date");

    try {
        const res = await fetch(`../backend/get_booked_seats.php?schedule_id=${sch_id}&date=${dateStr}`);
        const data = await res.json();

        if(type === "outbound"){
            bookedOutboundSeats = data.outbound || [];
        } else {
            bookedReturnSeats = data.return || [];
        }
    } catch (err) {
        // seat load failed silently
    }
}

// ======================
// SEAT GENERATOR
// ======================
function generateSeats(containerId, type){
    const container = document.getElementById(containerId);
    if(!container) return;

    const rows = 6;
    const cols = ["A","B","C","D","E","F"];
    container.innerHTML = "";

    for(let r=1; r<=rows; r++){
        cols.forEach((c, i)=>{
            if(i === 3){
                let gap = document.createElement("div");
                gap.className = "aisle";
                container.appendChild(gap);
            }

            let seat = c + r;
            let div = document.createElement("div");
            div.className = "seat";
            div.innerText = seat;

            let isBooked = (type === "outbound")
                ? bookedOutboundSeats.includes(seat)
                : bookedReturnSeats.includes(seat);

            if(isBooked){
                div.classList.add("booked");
                div.innerText = "X";
                div.style.pointerEvents = "none";
            }

            div.onclick = () => {
                if(isBooked) return;

                container.querySelectorAll(".seat").forEach(s => s.classList.remove("selected"));
                div.classList.add("selected");

                if(type === "outbound"){
                    seat1 = seat;
                    seatPrice1 = 5000;
                } else {
                    seat2 = seat;
                    seatPrice2 = 5000;
                }
                updateTotal();
            };
            container.appendChild(div);
        });
    }
}

// ======================
// INIT
// ======================
document.addEventListener("DOMContentLoaded", async () => {

    if(typeof schedule_id !== "undefined" && schedule_id){
        await loadBookedSeats(schedule_id, "outbound");
    }
    
    if(typeof return_schedule_id !== "undefined" && return_schedule_id){
        await loadBookedSeats(return_schedule_id, "return");
    }

    document.getElementById("seatToggle1")?.addEventListener("change", function(){
        const outboundWrap = document.getElementById("seatMap1Wrap");
        if(this.checked){
            outboundWrap.style.display = "block";
            generateSeats("seatMap1", "outbound");
        } else {
            outboundWrap.style.display = "none";
            seat1 = "";
            seatPrice1 = 0;
        }
        updateTotal();
    });
    
    document.getElementById("seatToggle2")?.addEventListener("change", function(){
        const returnWrap = document.getElementById("seatMap2Wrap");
        if(this.checked){
            returnWrap.style.display = "block";
            generateSeats("seatMap2", "return");
        } else {
            returnWrap.style.display = "none";
            seat2 = "";
            seatPrice2 = 0;
        }
        updateTotal();
    });

    document.getElementById("baggage1")?.addEventListener("change", function(){
        baggage1 = parseInt(this.value) || 0;
        updateTotal();
    });

    document.getElementById("baggage2")?.addEventListener("change", function(){
        baggage2 = parseInt(this.value) || 0;
        updateTotal();
    });

    window.addEventListener('currencyChanged', updateTotal);
    updateTotal();
});

// ======================
// TOTAL
// ======================
function updateTotal(){
    document.getElementById("seatPrice1").setAttribute('data-base-price', seatPrice1);
    
    if (document.getElementById("seatPrice2")) {
        document.getElementById("seatPrice2").setAttribute('data-base-price', seatPrice2);
    }
    
    document.getElementById("bagPrice1").setAttribute('data-base-price', baggage1);
    
    if (document.getElementById("bagPrice2")) {
        document.getElementById("bagPrice2").setAttribute('data-base-price', baggage2);
    }

    let total = base_outbound_price + base_return_price + baggage1 + baggage2 + seatPrice1 + seatPrice2;
    document.getElementById("total").setAttribute('data-base-price', total);
    
    if(window.updateAllPrices) window.updateAllPrices();
}

// ======================
// CHECKOUT
// ======================
function checkout(){
    const dateParams = new URLSearchParams(window.location.search);
    const flight_date = dateParams.get("date") || "";

    const data = {
        schedule_id: schedule_id,
        return_schedule_id: return_schedule_id,
        flight_date: flight_date,

        name: document.getElementById("name").value.trim(),
        email: document.getElementById("email").value.trim(),
        phone: document.getElementById("phone").value.trim(),
        cnic: document.getElementById("cnic").value.trim(),

        seat_outbound: seat1 || null,
        seat_return: seat2 || null,

        baggage: baggage1,
        baggage_return: baggage2
    };

    if(!data.name || !data.email){
        alert("Please fill all required details");
        return;
    }

    fetch("../backend/check_auth.php")
    .then(res => res.json())
    .then(auth => {
        if(!auth.logged_in){
            localStorage.setItem("redirectAfterLogin", window.location.href);

            const loginUrl = new URL("login.html", window.location.origin + window.location.pathname);
            loginUrl.searchParams.set("redirect", "booking_page");
            loginUrl.searchParams.set("schedule_id", data.schedule_id);
            if (data.return_schedule_id) loginUrl.searchParams.set("return_schedule_id", data.return_schedule_id);
            if (data.flight_date) loginUrl.searchParams.set("flight_date", data.flight_date);
            loginUrl.searchParams.set("name", data.name);
            loginUrl.searchParams.set("email", data.email);
            loginUrl.searchParams.set("phone", data.phone);
            loginUrl.searchParams.set("cnic", data.cnic);
            if (data.seat_outbound) loginUrl.searchParams.set("seat_outbound", data.seat_outbound);
            if (data.seat_return) loginUrl.searchParams.set("seat_return", data.seat_return);
            loginUrl.searchParams.set("baggage", data.baggage);

            window.location.href = loginUrl.toString();
            return;
        }

        fetch("../backend/booking.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(data)
        })
        .then(res => res.text())
        .then(reference => {
            if(!reference || reference.includes("Error")){
                alert("Booking failed. Try again.");
                return;
            }
            window.location.href = "payment.php?ref=" + reference;
        })
        .catch(err => {
            alert("Something went wrong while booking");
        });
    })
    .catch(err => {
        alert("Unable to verify login");
    });
}