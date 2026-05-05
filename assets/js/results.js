document.addEventListener("DOMContentLoaded", () => {

    const params = new URLSearchParams(window.location.search);

    const fromVal = params.get("from");
    const toVal = params.get("to");
    const dateVal = params.get("date");
    const returnDateVal = params.get("return_date");
    const flexVal = params.get("flex");

    const from = document.getElementById("from");
    const to = document.getElementById("to");
    const date = document.getElementById("date");
    const returnDate = document.getElementById("return_date");
    const resultsDiv = document.getElementById("results");

    let originalData = [];

    // ❌ STOP if params missing
    if (!fromVal || !toVal || !dateVal) {
        resultsDiv.innerHTML = "<h3>Missing search data</h3>";
        return;
    }

    const isOneWay = !returnDateVal;

    // ================= LOAD AIRPORTS =================
    fetch("../backend/airports.php")
    .then(res => res.json())
    .then(data => {
        from.innerHTML = "";
        to.innerHTML = "";

        data.forEach(a => {
            from.innerHTML += `<option value="${a.id}">${a.name} (${a.code})</option>`;
            to.innerHTML += `<option value="${a.id}">${a.name} (${a.code})</option>`;
        });

        from.value = fromVal;
        to.value = toVal;
        date.value = dateVal;
        returnDate.value = returnDateVal;
    });

    // ================= LOAD FLIGHTS =================
    const flightUrl = isOneWay
        ? `../backend/flight.php?from=${fromVal}&to=${toVal}&date=${dateVal}`
        : `../backend/flight.php?from=${fromVal}&to=${toVal}&date=${dateVal}&return_date=${returnDateVal}`;

    fetch(flightUrl)
    .then(res => res.json())
    .then(response => {

        originalData = response.flights;

        if (!originalData || originalData.length === 0) {
            resultsDiv.innerHTML = "<h3>No flights found anywhere near these dates/routes.</h3>";
            return;
        }

        populateAirlineFilter(originalData);
        applyFilters(); // Initial render
    })
    .catch(err => {
        resultsDiv.innerHTML = "<h3>Error loading flights</h3>";
    });

    // ================= FILTERS =================
    const priceFilter = document.getElementById("priceFilter");
    const airlineFilter = document.getElementById("airlineFilter");
    const sortFilter = document.getElementById("sort");
    const flexFilter = document.getElementById("flexFilter");

    if (flexFilter && flexVal === "true") {
        flexFilter.value = "flexible";
    }

    [priceFilter, airlineFilter, sortFilter, flexFilter].forEach(el => {
        if (el) {
            el.addEventListener("input", applyFilters);
        }
    });

    window.addEventListener('currencyChanged', applyFilters);

    function populateAirlineFilter(data){
        let airlines = new Set();
        let prices = [];
        data.forEach(f => {
            airlines.add(f.dep_airline);
            airlines.add(f.ret_airline);
            prices.push(parseFloat(f.total_price));
        });

        airlineFilter.innerHTML = `<option value="">All Airlines</option>`;
        airlines.forEach(a => {
            airlineFilter.innerHTML += `<option value="${a}">${a}</option>`;
        });
        
        let minPrice = Math.floor(Math.min(...prices));
        let maxPrice = Math.ceil(Math.max(...prices));
        
        // Ensure some range exists
        if (maxPrice <= minPrice) {
            minPrice = 0;
            if (maxPrice <= 0) maxPrice = 1000000;
        }

        priceFilter.min = minPrice;
        priceFilter.max = maxPrice;
        priceFilter.value = maxPrice; // Default to showing all
        priceFilter.step = 100;
        
        if(!document.getElementById("priceLabel")) {
            priceFilter.insertAdjacentHTML('afterend', `<div id="priceLabel" style="font-size:14px; color:#1e90ff; font-weight:800; margin-top:10px;"></div>`);
        }
        updatePriceLabel();
    }

    function updatePriceLabel() {
        const label = document.getElementById("priceLabel");
        if(label && window.formatPrice) {
            label.innerText = `Up to ${window.formatPrice(priceFilter.value)}`;
        }
    }

    function applyFilters() {
        updatePriceLabel();
        
        let isExactMode = (flexFilter && flexFilter.value === "exact");

        let filtered = originalData.filter(f => {
            if (isExactMode && !f.is_exact) return false;
            if (airlineFilter.value && f.dep_airline !== airlineFilter.value && f.ret_airline !== airlineFilter.value) return false;
            if (parseFloat(f.total_price) > parseFloat(priceFilter.value)) return false;
            return true;
        });

        // AUTO FALLBACK: If no exact matches found, show flexible options
        if (isExactMode && filtered.length === 0) {
            isExactMode = false;
            if (flexFilter) flexFilter.value = "flexible";
            
            filtered = originalData.filter(f => {
                if (airlineFilter.value && f.dep_airline !== airlineFilter.value && f.ret_airline !== airlineFilter.value) return false;
                if (parseFloat(f.total_price) > parseFloat(priceFilter.value)) return false;
                return true;
            });
        }

        if (sortFilter.value === "price-asc") {
            filtered.sort((a, b) => a.total_price - b.total_price);
        } else if (sortFilter.value === "price-desc") {
            filtered.sort((a, b) => b.total_price - a.total_price);
        } else {
            // default sort by date/time (earliest departure)
            filtered.sort((a, b) => new Date(`${a.dep_date} ${a.dep_time}`) - new Date(`${b.dep_date} ${b.dep_time}`));
        }

        renderFlights(filtered, isExactMode);
    }

    function renderFlights(data, isExactMode){
        let html = "";

        if (data.length === 0) {
            html += `<h3>No flights match your filter criteria.</h3>`;
            resultsDiv.innerHTML = html;
            return;
        }

        // Check if there are no exact matches when in flexible mode, just to show a warning
        if (!isExactMode && !data.some(f => f.is_exact)) {
            html += `<div style="background:rgba(255,150,0,0.2); border:1px solid orange; padding:15px; border-radius:10px; margin-bottom:20px; text-align:center;">
                        <h4 style="margin:0; color:orange;">No exact matches for your dates. Showing nearby flexible options.</h4>
                     </div>`;
        }

        data.forEach(f => {
            let depD = new Date(`${f.dep_date} ${f.dep_time}`);
            let depA = new Date(`${f.dep_date} ${f.dep_arr_time}`);

            let flexBadge = !f.is_exact 
                ? `<span style="background: #e67e22; color: white; padding: 3px 8px; border-radius: 4px; font-size: 12px; margin-left: 10px;">Flexible Dates</span>` 
                : `<span style="background: #2ecc71; color: white; padding: 3px 8px; border-radius: 4px; font-size: 12px; margin-left: 10px;">Exact Match</span>`;

            const returnSection = isOneWay ? '' : `
                        <!-- RETURN -->
                        <div>
                            <div style="display: flex; align-items: center; margin-bottom: 5px;">
                                <h4 style="margin:0; color: #e74c3c;">🔁 Return</h4>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <strong style="font-size: 18px;">${f.ret_time.substring(0,5)}</strong>
                                    <p style="margin: 0; font-size: 14px; opacity: 0.7;">${f.dep_to_city}</p>
                                </div>
                                <div style="text-align: center; flex: 1; margin: 0 20px; opacity: 0.6;">
                                    <p style="margin:0; font-size: 12px;">${f.ret_date}</p>
                                    <hr style="border-color: rgba(255,255,255,0.3);">
                                    <p style="margin:0; font-size: 12px;">${f.ret_airline}</p>
                                </div>
                                <div style="text-align: right;">
                                    <strong style="font-size: 18px;">${f.ret_arr_time.substring(0,5)}</strong>
                                    <p style="margin: 0; font-size: 14px; opacity: 0.7;">${f.dep_from_city}</p>
                                </div>
                            </div>
                        </div>`;

            const bookArgs = isOneWay
                ? `${f.dep_schedule_id}, null, '${f.dep_date}', null`
                : `${f.dep_schedule_id}, ${f.ret_schedule_id}, '${f.dep_date}', '${f.ret_date}'`;

            const depBorderBottom = isOneWay ? '' : 'border-bottom: 1px dashed rgba(255,255,255,0.2);';

            html += `
                <div class="flight-card" style="display: flex; justify-content: space-between; align-items: center; background: rgba(255,255,255,0.05); padding: 20px; border-radius: 12px; margin-bottom: 20px; border: 1px solid rgba(255,255,255,0.1);">
                    <div style="flex: 1;">
                        
                        <!-- DEPARTURE -->
                        <div style="margin-bottom: ${isOneWay ? '0' : '15px'}; padding-bottom: ${isOneWay ? '0' : '15px'}; ${depBorderBottom}">
                            <div style="display: flex; align-items: center; margin-bottom: 5px;">
                                <h4 style="margin:0; color: #1e90ff;">✈️ ${isOneWay ? 'Flight' : 'Departure'}</h4>
                                ${flexBadge}
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <strong style="font-size: 18px;">${f.dep_time.substring(0,5)}</strong>
                                    <p style="margin: 0; font-size: 14px; opacity: 0.7;">${f.dep_from_city}</p>
                                </div>
                                <div style="text-align: center; flex: 1; margin: 0 20px; opacity: 0.6;">
                                    <p style="margin:0; font-size: 12px;">${f.dep_date}</p>
                                    <hr style="border-color: rgba(255,255,255,0.3);">
                                    <p style="margin:0; font-size: 12px;">${f.dep_airline}</p>
                                </div>
                                <div style="text-align: right;">
                                    <strong style="font-size: 18px;">${f.dep_arr_time.substring(0,5)}</strong>
                                    <p style="margin: 0; font-size: 14px; opacity: 0.7;">${f.dep_to_city}</p>
                                </div>
                            </div>
                        </div>

                        ${returnSection}

                    </div>

                    <!-- PRICE & BOOK -->
                    <div style="width: 180px; text-align: center; border-left: 1px solid rgba(255,255,255,0.2); margin-left: 20px; padding-left: 20px;">
                        <p style="margin: 0 0 5px 0; opacity: 0.8; font-size: 14px;">Total Price</p>
                        <h2 class="money" data-base-price="${f.total_price}" style="color:#2ecc71; margin: 0 0 15px 0;">Rs ${f.total_price}</h2>
                        <button style="background: linear-gradient(135deg,#1e90ff,#0066cc); color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; width: 100%; font-weight: bold; font-size: 16px;" onclick="bookFlight(${bookArgs})">
                            Select
                        </button>
                    </div>
                </div>
            `;
        });

        resultsDiv.innerHTML = html;
        if(window.updateAllPrices) window.updateAllPrices(); // Format prices
    }

    // ================= MODIFY SEARCH =================
    document.getElementById("modifySearchForm").addEventListener("submit", (e)=>{
        e.preventDefault();

        const newFrom = from.value;
        const newTo = to.value;
        const newDate = date.value;
        const newRetDate = returnDate.value;

        if(!newFrom || !newTo || !newDate){
            alert("Fill all fields");
            return;
        }

        if (newRetDate && new Date(newRetDate) < new Date(newDate)) {
            alert("Return date cannot be before departure date");
            return;
        }

        const retParam = newRetDate ? `&return_date=${newRetDate}` : '';
        window.location.href = `results.php?from=${newFrom}&to=${newTo}&date=${newDate}${retParam}`;
    });

});

// ================= BOOK =================
function bookFlight(dep_schedule_id, ret_schedule_id, dep_date, ret_date){
    if(ret_schedule_id && ret_date) {
        window.location.href = `booking.php?schedule_id=${dep_schedule_id}&return_schedule_id=${ret_schedule_id}&date=${dep_date}&return_date=${ret_date}`;
    } else {
        window.location.href = `booking.php?schedule_id=${dep_schedule_id}&date=${dep_date}`;
    }
}