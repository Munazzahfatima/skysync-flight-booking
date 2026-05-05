document.addEventListener("DOMContentLoaded", () => {

    const form = document.getElementById("searchForm");
    
    // Elements
    const fromInput = document.getElementById("fromInput");
    const toInput = document.getElementById("toInput");
    const fromHidden = document.getElementById("from");
    const toHidden = document.getElementById("to");
    const fromList = document.getElementById("fromList");
    const toList = document.getElementById("toList");
    const swapBtn = document.getElementById("swapBtn");
    const flexToggle = document.getElementById("flexToggle");
    const dateRangeInput = document.getElementById("dateRange");

    let airports = [];
    let isFlexible = false;

    // =========================
    // LOAD AIRPORTS
    // =========================
    fetch("../backend/airports.php")
    .then(res => res.json())
    .then(data => {
        airports = data;
    })
    .catch(err => {});

    // =========================
    // AUTOCOMPLETE LOGIC
    // =========================
    function setupAutocomplete(inputEl, hiddenEl, listEl) {
        
        inputEl.addEventListener("input", function() {
            const val = this.value.toLowerCase();
            listEl.innerHTML = "";
            hiddenEl.value = ""; // Clear selected ID if typing changes

            if (!val) {
                listEl.style.display = "none";
                return;
            }

            const matches = airports.filter(a => 
                a.name.toLowerCase().includes(val) || 
                a.code.toLowerCase().includes(val) ||
                (a.city && a.city.toLowerCase().includes(val)) ||
                (a.country && a.country.toLowerCase().includes(val))
            );

            if (matches.length > 0) {
                listEl.style.display = "block";
                matches.forEach(a => {
                    const li = document.createElement("li");
                    li.innerHTML = `
                        <div class="airport-icon">✈️</div>
                        <div class="airport-details">
                            <span class="airport-name">${a.name} (${a.code})</span>
                            <span class="airport-code">${a.city || ''}, ${a.country || ''}</span>
                        </div>
                    `;
                    li.addEventListener("click", () => {
                        inputEl.value = `${a.name} (${a.code})`;
                        hiddenEl.value = a.id;
                        listEl.style.display = "none";
                    });
                    listEl.appendChild(li);
                });
            } else {
                listEl.style.display = "none";
            }
        });

        // Hide list when clicking outside
        document.addEventListener("click", (e) => {
            if (e.target !== inputEl && e.target !== listEl) {
                listEl.style.display = "none";
            }
        });
        
        // Show all on click if empty
        inputEl.addEventListener("click", function() {
            if(!this.value && airports.length > 0) {
                // Manually trigger an input event with empty string to show all (or we can just filter '')
                // Actually, let's just show top 10 if empty
                listEl.innerHTML = "";
                airports.slice(0, 15).forEach(a => {
                    const li = document.createElement("li");
                    li.innerHTML = `
                        <div class="airport-icon">📍</div>
                        <div class="airport-details">
                            <span class="airport-name">${a.name} (${a.code})</span>
                            <span class="airport-code">${a.city || ''}, ${a.country || ''}</span>
                        </div>
                    `;
                    li.addEventListener("click", () => {
                        inputEl.value = `${a.name} (${a.code})`;
                        hiddenEl.value = a.id;
                        listEl.style.display = "none";
                    });
                    listEl.appendChild(li);
                });
                listEl.style.display = "block";
            }
        });
    }

    if (fromInput) setupAutocomplete(fromInput, fromHidden, fromList);
    if (toInput) setupAutocomplete(toInput, toHidden, toList);

    // =========================
    // SWAP BUTTON
    // =========================
    if (swapBtn) {
        swapBtn.addEventListener("click", () => {
            // Swap visible text
            const tempText = fromInput.value;
            fromInput.value = toInput.value;
            toInput.value = tempText;

            // Swap hidden values
            const tempVal = fromHidden.value;
            fromHidden.value = toHidden.value;
            toHidden.value = tempVal;
            
            // Add a little animation
            swapBtn.style.transform = "rotate(180deg) scale(1.1)";
            setTimeout(() => {
                swapBtn.style.transform = "rotate(0deg) scale(1)";
            }, 300);
        });
    }

    // =========================
    // FLATPICKR RANGE
    // =========================
    let fp = null;
    if (dateRangeInput) {
        fp = flatpickr(dateRangeInput, {
            mode: "range",
            minDate: "today",
            showMonths: 2,
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "D, M j",
            placeholder: "Depart - Return",
            onChange: function(selectedDates, dateStr, instance) {
                // Could do something when dates are selected
            }
        });
    }

    // =========================
    // FLEXIBLE TOGGLE
    // =========================
    if (flexToggle) {
        const spans = flexToggle.querySelectorAll("span");
        spans.forEach(span => {
            span.addEventListener("click", function() {
                spans.forEach(s => s.classList.remove("active"));
                this.classList.add("active");
                isFlexible = (this.getAttribute("data-val") === "flexible");
            });
        });
    }

    // =========================
    // SEARCH
    // =========================
    form?.addEventListener("submit", (e) => {
        e.preventDefault();

        let fromVal = fromHidden.value;
        let toVal = toHidden.value;
        
        let selectedDates = fp ? fp.selectedDates : [];

        if(!fromVal || !toVal || selectedDates.length < 2){
            alert("Please select origin, destination, and both dates (Departure and Return).");
            return;
        }

        // Format dates as YYYY-MM-DD
        let depDateObj = selectedDates[0];
        let retDateObj = selectedDates[1];
        
        // Adjust for timezone offset to get local string
        let depDate = new Date(depDateObj.getTime() - (depDateObj.getTimezoneOffset() * 60000)).toISOString().split('T')[0];
        let retDate = new Date(retDateObj.getTime() - (retDateObj.getTimezoneOffset() * 60000)).toISOString().split('T')[0];

        // Pass flexibility param as well, so results.php can pre-select the "Flexible" filter!
        let flexParam = isFlexible ? "&flex=true" : "";

        window.location.href = `results.php?from=${fromVal}&to=${toVal}&date=${depDate}&return_date=${retDate}${flexParam}`;
    });

});