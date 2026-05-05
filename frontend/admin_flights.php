<?php
session_start();
include "../backend/config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

// ======================
// DELAY FLIGHT
// ======================
if (isset($_POST['delay_id'])) {
    $id = intval($_POST['delay_id']);
    $minutes = intval($_POST['delay_minutes']); // 30 or -30
    
    $sched = $conn->query("SELECT delayed_minutes FROM schedules WHERE id = $id")->fetch_assoc();
    $current_delay = (int)$sched['delayed_minutes'];
    
    if ($current_delay + $minutes < 0) {
        // cannot advance before original time
    } else {
        $conn->query("UPDATE schedules SET 
            departure_time = DATE_ADD(departure_time, INTERVAL $minutes MINUTE),
            arrival_time = DATE_ADD(arrival_time, INTERVAL $minutes MINUTE),
            delayed_minutes = delayed_minutes + $minutes
            WHERE id = $id");
    }

    header("Location: admin_flights.php");
    exit;
}

// ======================
// ADD NEW FLIGHT
// ======================
if (isset($_POST['add_flight'])) {
    $flight_id = intval($_POST['flight_id']);
    $from = intval($_POST['from']);
    $to = intval($_POST['to']);
    $departure = $_POST['departure'];
    $arrival = $_POST['arrival'];
    $flight_date = !empty($_POST['flight_date']) ? "'".$_POST['flight_date']."'" : "NULL";
    $price = intval($_POST['price']);

    $conn->query("INSERT INTO schedules (flight_id, from_airport, to_airport, flight_date, departure_time, arrival_time, price, status) 
                  VALUES ($flight_id, $from, $to, $flight_date, '$departure', '$arrival', $price, 'active')");
                  
    header("Location: admin_flights.php");
    exit;
}

// Fetch dropdown data
$airports = $conn->query("SELECT * FROM airports");
$flights = $conn->query("SELECT * FROM flights");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Flights</title>
    <link rel="stylesheet" href="admin.css?v=<?= time() ?>">
    <style>
        .action-btn {
            padding: 6px 10px;
            margin: 2px;
            font-size: 11px;
            border-radius: 6px;
            display: inline-block;
        }
        .action-btn.delay {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
        }
        .action-btn.advance {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
        }
        .add-flight-form {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            max-width: 900px;
        }
        .form-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            align-items: flex-end;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-width: 150px;
        }
        .form-group label {
            font-size: 12px;
            color: #aaa;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .form-group input, .form-group select {
            width: 100%;
        }
    </style>
</head>
<body>

<div class="layout">

    <!-- Sidebar -->
    <?php include 'layout/sidebar.php'; ?>

    <!-- Main -->
    <div class="main">

        <h2>✈ Manage Flights</h2>

        <!-- ADD FLIGHT FORM -->
        <div class="add-flight-form">
            <h3 style="margin-top:0; color:#f39c12; margin-bottom:15px;">➕ Schedule New Flight</h3>
            <form method="POST" class="form-row">
                <input type="hidden" name="add_flight" value="1">
                
                <div class="form-group">
                    <label>Airline</label>
                    <select name="flight_id" required>
                        <option value="">Select Airline</option>
                        <?php while($f = $flights->fetch_assoc()) { ?>
                            <option value="<?= $f['id'] ?>"><?= $f['airline'] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>From</label>
                    <select name="from" required>
                        <option value="">Origin Airport</option>
                        <?php while($a = $airports->fetch_assoc()) { ?>
                            <option value="<?= $a['id'] ?>"><?= $a['name'] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>To</label>
                    <select name="to" required>
                        <option value="">Destination Airport</option>
                        <?php mysqli_data_seek($airports, 0); while($a = $airports->fetch_assoc()) { ?>
                            <option value="<?= $a['id'] ?>"><?= $a['name'] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="flight_date" required>
                </div>

                <div class="form-group">
                    <label>Departure Time</label>
                    <input type="time" name="departure" required step="1">
                </div>

                <div class="form-group">
                    <label>Arrival Time</label>
                    <input type="time" name="arrival" required step="1">
                </div>

                <div class="form-group">
                    <label>Price ($)</label>
                    <input type="number" name="price" required min="1" placeholder="e.g. 500">
                </div>

                <div class="form-group" style="grid-column: span 4;">
                    <button type="submit" style="width: 100%; padding: 12px;">Schedule</button>
                </div>
            </form>
        </div>

        <!-- SEARCH / FILTER BAR -->
        <?php
        $f_airline = $_GET['f_airline'] ?? '';
        $f_from = $_GET['f_from'] ?? '';
        $f_to = $_GET['f_to'] ?? '';
        $f_date = $_GET['f_date'] ?? '';

        // Reset dropdown for filters
        mysqli_data_seek($flights, 0);
        mysqli_data_seek($airports, 0);
        ?>

        <div class="add-flight-form" style="padding: 15px; background: rgba(255,255,255,0.02); border-color: rgba(255,255,255,0.1);">
            <h4 style="margin-top:0; color:#aaa; margin-bottom:10px; font-size:12px; text-transform:uppercase; letter-spacing:1px;">🔍 Search & Filter</h4>
            <form method="GET" class="form-row" style="grid-template-columns: repeat(5, 1fr);">
                
                <div class="form-group">
                    <select name="f_airline">
                        <option value="">All Airlines</option>
                        <?php while($f = $flights->fetch_assoc()) { ?>
                            <option value="<?= $f['id'] ?>" <?= $f_airline == $f['id'] ? 'selected' : '' ?>><?= $f['airline'] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <select name="f_from">
                        <option value="">Any Origin</option>
                        <?php while($a = $airports->fetch_assoc()) { ?>
                            <option value="<?= $a['id'] ?>" <?= $f_from == $a['id'] ? 'selected' : '' ?>><?= $a['name'] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <select name="f_to">
                        <option value="">Any Destination</option>
                        <?php mysqli_data_seek($airports, 0); while($a = $airports->fetch_assoc()) { ?>
                            <option value="<?= $a['id'] ?>" <?= $f_to == $a['id'] ? 'selected' : '' ?>><?= $a['name'] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <input type="date" name="f_date" value="<?= htmlspecialchars($f_date) ?>">
                </div>

                <div class="form-group">
                    <button type="submit" style="background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.3); padding: 8px;">Filter</button>
                    <a href="admin_flights.php" style="display:block; text-align:center; color:#aaa; font-size:11px; margin-top:5px; text-decoration:none;">Reset</a>
                </div>
            </form>
        </div>

        <?php
        // =========================
        // FETCH REAL FLIGHTS
        // =========================
        $sql = "
        SELECT 
            s.id,
            f.airline,
            a1.name AS from_city,
            a2.name AS to_city,
            s.departure_time,
            s.arrival_time,
            s.flight_date,
            s.price,
            s.status,
            s.delayed_minutes
        FROM schedules s
        JOIN flights f ON s.flight_id = f.id
        JOIN airports a1 ON s.from_airport = a1.id
        JOIN airports a2 ON s.to_airport = a2.id
        WHERE 1
        ";

        if($f_airline) $sql .= " AND f.id = " . intval($f_airline);
        if($f_from)    $sql .= " AND s.from_airport = " . intval($f_from);
        if($f_to)      $sql .= " AND s.to_airport = " . intval($f_to);
        if($f_date)    $sql .= " AND s.flight_date = '" . mysqli_real_escape_string($conn, $f_date) . "'";

        $sql .= " ORDER BY s.id DESC";

        $result = $conn->query($sql);
        ?>

        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Flight</th>
                        <th>Route</th>
                        <th>Time</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Delay Status</th>
                        <th>Time Adjust</th>
                    </tr>
                </thead>

                <tbody>

                <?php if($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>

                        <tr>

                            <td><?= $row['id'] ?></td>

                            <!-- Airline -->
                            <td>
                                <div class="route-main"><?= htmlspecialchars($row['airline']) ?></div>
                            </td>

                            <!-- Route -->
                            <td class="left">
                                <div class="route-main">
                                    ✈ <?= $row['from_city'] ?> → <?= $row['to_city'] ?>
                                </div>
                            </td>

                            <!-- Time -->
                            <td>
                                <?php if($row['flight_date']): ?>
                                    <div style="font-size:11px; color:#aaa; margin-bottom:2px;"><?= date("d M Y", strtotime($row['flight_date'])) ?></div>
                                <?php endif; ?>
                                <div class="time-main">
                                    <?= $row['departure_time'] ?> - <?= $row['arrival_time'] ?>
                                </div>
                            </td>

                            <!-- Price -->
                            <td>
                                $<?= $row['price'] ?? 300 ?>
                            </td>

                            <!-- Status -->
                            <td>
                                <?php
                                if ($row['status'] == 'cancelled') {
                                    echo "<span class='flight-cancelled'>Cancelled</span>";
                                } else {
                                    if ($row['flight_date']) {
                                        $datetime = $row['flight_date'] . ' ' . $row['departure_time'];
                                        $now_dt = date('Y-m-d H:i:s');
                                        if ($datetime > $now_dt) {
                                            echo "<span class='flight-active'>Upcoming</span>";
                                        } else {
                                            echo "<span style='color:gray;font-weight:bold;'>Completed</span>";
                                        }
                                    } else {
                                        $now = date("H:i:s");
                                        if ($row['departure_time'] > $now) {
                                            echo "<span class='flight-active'>Upcoming</span>";
                                        } else {
                                            echo "<span style='color:gray;font-weight:bold;'>Completed</span>";
                                        }
                                    }
                                }
                                ?>
                            </td>

                            <!-- Delay Status -->
                            <td>
                                <?php if ($row['delayed_minutes'] > 0): ?>
                                    <span style="color:#e74c3c; font-weight:bold; font-size:12px;">Delayed: <?= $row['delayed_minutes'] ?>m</span>
                                <?php else: ?>
                                    <span style="color:#aaa; font-size:12px;">Not Delayed</span>
                                <?php endif; ?>
                            </td>

                            <!-- Time Adjust Actions -->
                            <td>
                                <?php if($row['status'] != 'cancelled'): ?>
                                    <form method="POST" style="margin:0; display:inline-block;">
                                        <input type="hidden" name="delay_id" value="<?= $row['id'] ?>">
                                        <input type="hidden" name="delay_minutes" value="-30">
                                        <button type="submit" class="action-btn advance" title="Advance by 30 mins">-30m</button>
                                    </form>
                                    <form method="POST" style="margin:0; display:inline-block;">
                                        <input type="hidden" name="delay_id" value="<?= $row['id'] ?>">
                                        <input type="hidden" name="delay_minutes" value="30">
                                        <button type="submit" class="action-btn delay" title="Delay by 30 mins">+30m</button>
                                    </form>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>

                        </tr>

                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">No flights found.</td>
                    </tr>
                <?php endif; ?>

                </tbody>
            </table>
        </div>

    </div>
</div>

<script>
document.querySelector("select[name='flight_id']").addEventListener("change", function() {
    let airlineId = this.value;
    let fromSelect = document.querySelector("select[name='from']");
    let toSelect = document.querySelector("select[name='to']");
    
    // Reset display
    Array.from(fromSelect.options).forEach(opt => opt.style.display = "");
    Array.from(toSelect.options).forEach(opt => opt.style.display = "");

    if (!airlineId) return;

    fetch(`../backend/get_airline_airports.php?airline_id=${airlineId}`)
    .then(res => res.json())
    .then(validAirportIds => {
        if (validAirportIds.length > 0) {
            Array.from(fromSelect.options).forEach(opt => {
                if(opt.value && !validAirportIds.includes(parseInt(opt.value))) {
                    opt.style.display = "none";
                }
            });
            Array.from(toSelect.options).forEach(opt => {
                if(opt.value && !validAirportIds.includes(parseInt(opt.value))) {
                    opt.style.display = "none";
                }
            });
            
            if(fromSelect.options[fromSelect.selectedIndex] && fromSelect.options[fromSelect.selectedIndex].style.display === "none") fromSelect.value = "";
            if(toSelect.options[toSelect.selectedIndex] && toSelect.options[toSelect.selectedIndex].style.display === "none") toSelect.value = "";
        }
    });
});
</script>

</body>
</html>