<!DOCTYPE html>
<html>
<head>
    <title>Flight Results</title>
    <link rel="stylesheet" href="../assets/css/results.css">
</head>
<body>

<!-- ================= NAVBAR ================= -->
<?php include('navbar.php'); ?>

<!-- ================= TOP SEARCH ================= -->
<div class="top-search">
    <form id="modifySearchForm">
        <select id="from"></select>
        <select id="to"></select>
        <input type="date" id="date" required title="Departure Date">
        <input type="date" id="return_date" title="Return Date">
        <button type="submit">Search</button>
    </form>
</div>

<!-- ================= MAIN LAYOUT ================= -->
<div class="results-container">

    <!-- FILTER -->
    <div class="filters">
        <h3>Filter</h3>

        <label>Max Price</label>
        <input type="range" id="priceFilter" min="50" max="500">

        <label>Airline</label>
        <select id="airlineFilter">
            <option value="">All</option>
        </select>

        <label>Flexibility</label>
        <select id="flexFilter">
            <option value="exact">Exact Dates</option>
            <option value="flexible">Flexible (±3 Days)</option>
        </select>

        <label>Sort</label>
        <select id="sort">
            <option value="">Default (Earliest Dep)</option>
            <option value="price-asc">Price: Low to High</option>
            <option value="price-desc">Price: High to Low</option>
        </select>
    </div>

    <!-- RESULTS -->
    <div class="flights">
        <div id="results">
            <h3 style="text-align:center; opacity:0.6;">Loading flights...</h3>
        </div>
    </div>

</div>

<!-- ================= JS ================= -->
<script src="../assets/js/results.js"></script>

<!-- ================= FIX: PARAM CHECK (IMPORTANT) ================= -->
<script>
const params = new URLSearchParams(window.location.search);

const from = params.get("from");
const to = params.get("to");
const date = params.get("date");

// 🔴 If user opened page manually → redirect back
if (!from || !to || !date) {
    document.getElementById("results").innerHTML = `
        <h3 style="text-align:center; margin-top:40px;">
            Please search flights first
        </h3>
    `;
}
</script>

</body>
</html>