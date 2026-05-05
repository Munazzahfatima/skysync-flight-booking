-- ============================================================
-- SkySync Flight Booking System  23P0005
-- Complete SQL Script
-- ============================================================

-- Create and select database
CREATE DATABASE IF NOT EXISTS skysync;
USE skysync;

-- ============================================================
-- SECTION 1: CREATE TABLES (DDL)
-- ============================================================

-- 1. Users table
CREATE TABLE IF NOT EXISTS users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(255) NOT NULL,
    email    VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- 1b. Admins table
CREATE TABLE IF NOT EXISTS admins (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(255) NOT NULL,
    email      VARCHAR(255) UNIQUE NOT NULL,
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin (password: admin1234)
-- Hash generated with: password_hash("admin1234", PASSWORD_DEFAULT)
INSERT IGNORE INTO admins (name, email, password) VALUES
('Super Admin', 'admin@skysync.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- 2. Flights (Airlines) table
CREATE TABLE IF NOT EXISTS flights (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    airline VARCHAR(255) NOT NULL
);

-- 3. Airports table
CREATE TABLE IF NOT EXISTS airports (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    code VARCHAR(10) UNIQUE NOT NULL
);

-- 4. Airline-Airport junction table (Many-to-Many)
CREATE TABLE IF NOT EXISTS airline_airports (
    airline_id INT NOT NULL,
    airport_id INT NOT NULL,
    PRIMARY KEY (airline_id, airport_id),
    FOREIGN KEY (airline_id) REFERENCES flights(id)  ON DELETE CASCADE,
    FOREIGN KEY (airport_id) REFERENCES airports(id) ON DELETE CASCADE
);

-- 5. Schedules table
CREATE TABLE IF NOT EXISTS schedules (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    flight_id       INT NOT NULL,
    from_airport    INT NOT NULL,
    to_airport      INT NOT NULL,
    flight_date     DATE,
    departure_time  TIME,
    arrival_time    TIME,
    price           DECIMAL(10,2),
    delayed_minutes INT DEFAULT 0,
    status          VARCHAR(50) DEFAULT 'active',
    FOREIGN KEY (flight_id)    REFERENCES flights(id)  ON DELETE CASCADE,
    FOREIGN KEY (from_airport) REFERENCES airports(id),
    FOREIGN KEY (to_airport)   REFERENCES airports(id)
);

-- 6. Bookings table
CREATE TABLE IF NOT EXISTS bookings (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    user_id            INT NOT NULL,
    schedule_id        INT NOT NULL,
    return_schedule_id INT NULL,
    flight_date        DATE,
    name               VARCHAR(255) NOT NULL,
    email              VARCHAR(255) NOT NULL,
    phone              VARCHAR(50)  NOT NULL,
    cnic               VARCHAR(50)  NOT NULL,
    seat_outbound      VARCHAR(10),
    seat_return        VARCHAR(10),
    baggage            INT DEFAULT 0,
    baggage_return     INT DEFAULT 0,
    total              DECIMAL(10,2),
    reference          VARCHAR(50) UNIQUE,
    status             VARCHAR(50) DEFAULT 'active',
    payment_status     VARCHAR(50) DEFAULT 'pending',
    created_at         TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)            REFERENCES users(id)     ON DELETE CASCADE,
    FOREIGN KEY (schedule_id)        REFERENCES schedules(id) ON DELETE CASCADE,
    FOREIGN KEY (return_schedule_id) REFERENCES schedules(id) ON DELETE SET NULL
);

-- ============================================================
-- SECTION 2: INDEXES
-- ============================================================

CREATE INDEX idx_schedules_route_date ON schedules (from_airport, to_airport, flight_date);
CREATE INDEX idx_bookings_user        ON bookings  (user_id);
CREATE INDEX idx_bookings_reference   ON bookings  (reference);
CREATE INDEX idx_airports_code        ON airports  (code);

-- ============================================================
-- SECTION 3: VIEWS
-- ============================================================

-- View 1: All upcoming active flights with full details
CREATE OR REPLACE VIEW vw_upcoming_flights AS
SELECT
    s.id,
    f.airline,
    a1.name AS from_city,
    a1.code AS from_code,
    a2.name AS to_city,
    a2.code AS to_code,
    s.flight_date,
    s.departure_time,
    s.arrival_time,
    s.price,
    s.delayed_minutes
FROM schedules s
JOIN flights  f  ON s.flight_id    = f.id
JOIN airports a1 ON s.from_airport = a1.id
JOIN airports a2 ON s.to_airport   = a2.id
WHERE s.status = 'active'
  AND s.flight_date >= CURDATE()
ORDER BY s.flight_date, s.departure_time;

-- View 2: Booking summary per user
CREATE OR REPLACE VIEW vw_user_booking_summary AS
SELECT
    u.id,
    u.name,
    u.email,
    COUNT(b.id)       AS total_bookings,
    SUM(b.total)      AS total_spent,
    MAX(b.created_at) AS last_booking
FROM users u
LEFT JOIN bookings b ON u.id = b.user_id
GROUP BY u.id;

-- View 3: Revenue report by route
CREATE OR REPLACE VIEW vw_route_revenue AS
SELECT
    a1.name      AS origin,
    a2.name      AS destination,
    COUNT(b.id)  AS total_bookings,
    SUM(b.total) AS total_revenue,
    AVG(b.total) AS avg_fare
FROM bookings b
JOIN schedules s ON b.schedule_id  = s.id
JOIN airports a1 ON s.from_airport = a1.id
JOIN airports a2 ON s.to_airport   = a2.id
GROUP BY a1.id, a2.id;

-- ============================================================
-- SECTION 4: SAMPLE DATA (INSERT)
-- ============================================================

-- Airlines
INSERT INTO flights (airline) VALUES
('Pakistan International Airlines'),
('Emirates'),
('Qatar Airways'),
('Turkish Airlines'),
('Etihad Airways');

-- Airports
INSERT INTO airports (name, code) VALUES
('Islamabad - Pakistan', 'ISB'),
('Dubai - UAE',          'DXB'),
('Istanbul - Turkey',    'IST'),
('Doha - Qatar',         'DOH'),
('Abu Dhabi - UAE',      'AUH'),
('New York - USA',       'JFK');

-- Link all airlines to all airports
INSERT INTO airline_airports (airline_id, airport_id)
SELECT f.id, a.id FROM flights f CROSS JOIN airports a;

-- Sample users (passwords are bcrypt hashed — plain: 'password123')
INSERT INTO users (name, email, password) VALUES
('Anwar Khan',   'anwar.khan42@gmail.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Sara Ahmed',   'sara.ahmed85@hotmail.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Ali Hassan',   'ali.hassan31@yahoo.com',     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Fatima Malik', 'fatima.malik67@gmail.com',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Usman Tariq',  'usman.tariq19@outlook.com',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Sample schedules (ISB → DXB, ISB → IST, ISB → DOH)
INSERT INTO schedules (flight_id, from_airport, to_airport, flight_date, departure_time, arrival_time, price, status) VALUES
(1, 1, 2, CURDATE() + INTERVAL 1 DAY,  '08:00:00', '11:30:00', 150000, 'active'),
(2, 1, 2, CURDATE() + INTERVAL 1 DAY,  '14:30:00', '18:00:00', 180000, 'active'),
(3, 1, 3, CURDATE() + INTERVAL 2 DAY,  '09:00:00', '14:00:00', 200000, 'active'),
(4, 1, 3, CURDATE() + INTERVAL 2 DAY,  '16:00:00', '21:00:00', 220000, 'active'),
(5, 1, 4, CURDATE() + INTERVAL 3 DAY,  '07:30:00', '10:00:00', 175000, 'active'),
(1, 2, 1, CURDATE() + INTERVAL 5 DAY,  '10:00:00', '14:30:00', 160000, 'active'),
(2, 3, 1, CURDATE() + INTERVAL 6 DAY,  '15:00:00', '20:00:00', 210000, 'active');

-- Sample bookings
INSERT INTO bookings (user_id, schedule_id, return_schedule_id, flight_date, name, email, phone, cnic, seat_outbound, seat_return, baggage, baggage_return, total, reference, status, payment_status) VALUES
(1, 1, 6, CURDATE() + INTERVAL 1 DAY, 'Anwar Khan',   'anwar.khan42@gmail.com',    '+923001234567', '35202-1234567-1', 'A1', 'B2', 20000, 20000, 350000, 'REF001', 'confirmed', 'paid'),
(2, 3, 7, CURDATE() + INTERVAL 2 DAY, 'Sara Ahmed',   'sara.ahmed85@hotmail.com',  '+923111234567', '42101-9876543-2', 'C3', 'D4', 20000, 20000, 470000, 'REF002', 'confirmed', 'paid'),
(3, 5, NULL, CURDATE() + INTERVAL 3 DAY, 'Ali Hassan', 'ali.hassan31@yahoo.com',   '+923211234567', '61101-1122334-3', 'E5', NULL, 20000, 0, 195000, 'REF003', 'active', 'pending'),
(4, 2, NULL, CURDATE() + INTERVAL 1 DAY, 'Fatima Malik','fatima.malik67@gmail.com','+923311234567', '37405-5566778-4', 'F6', NULL, 0, 0, 180000, 'REF004', 'confirmed', 'paid'),
(5, 4, NULL, CURDATE() + INTERVAL 2 DAY, 'Usman Tariq','usman.tariq19@outlook.com','+923411234567', '31303-9988776-5', 'A2', NULL, 20000, 0, 240000, 'REF005', 'active', 'pending');

-- ============================================================
-- SECTION 5: DML QUERIES
-- ============================================================

-- UPDATE: Mark booking as paid
UPDATE bookings
SET payment_status = 'paid', status = 'confirmed'
WHERE reference = 'REF003';

-- UPDATE: Delay a flight by 30 minutes
UPDATE schedules
SET departure_time  = DATE_ADD(departure_time, INTERVAL 30 MINUTE),
    arrival_time    = DATE_ADD(arrival_time,   INTERVAL 30 MINUTE),
    delayed_minutes = delayed_minutes + 30
WHERE id = 5;

-- DELETE: Remove cancelled old schedules
DELETE FROM schedules
WHERE flight_date < CURDATE() AND status = 'cancelled';

-- ============================================================
-- SECTION 6: SELECT QUERIES WITH JOINS
-- ============================================================

-- Query 1: All bookings with passenger and flight details
SELECT
    b.reference,
    u.name        AS passenger,
    f.airline,
    a1.name       AS from_city,
    a2.name       AS to_city,
    s.flight_date,
    s.departure_time,
    s.arrival_time,
    b.seat_outbound,
    b.total,
    b.payment_status
FROM bookings b
JOIN users     u  ON b.user_id      = u.id
JOIN schedules s  ON b.schedule_id  = s.id
JOIN flights   f  ON s.flight_id    = f.id
JOIN airports  a1 ON s.from_airport = a1.id
JOIN airports  a2 ON s.to_airport   = a2.id
ORDER BY b.created_at DESC;

-- Query 2: Round-trip bookings (both legs shown)
SELECT
    b.reference,
    u.name AS passenger,
    a1.name AS dep_from, a2.name AS dep_to,
    s_out.departure_time AS dep_time,
    a3.name AS ret_from, a4.name AS ret_to,
    s_ret.departure_time AS ret_time,
    b.total
FROM bookings b
JOIN users     u     ON b.user_id            = u.id
JOIN schedules s_out ON b.schedule_id        = s_out.id
JOIN schedules s_ret ON b.return_schedule_id = s_ret.id
JOIN airports  a1    ON s_out.from_airport   = a1.id
JOIN airports  a2    ON s_out.to_airport     = a2.id
JOIN airports  a3    ON s_ret.from_airport   = a3.id
JOIN airports  a4    ON s_ret.to_airport     = a4.id
WHERE b.return_schedule_id IS NOT NULL;

-- Query 3: Available flights from ISB to DXB today onwards
SELECT
    s.id,
    f.airline,
    s.flight_date,
    s.departure_time,
    s.arrival_time,
    s.price
FROM schedules s
JOIN flights  f  ON s.flight_id    = f.id
JOIN airports a1 ON s.from_airport = a1.id
JOIN airports a2 ON s.to_airport   = a2.id
WHERE a1.code = 'ISB'
  AND a2.code = 'DXB'
  AND s.flight_date >= CURDATE()
  AND s.status = 'active'
ORDER BY s.flight_date, s.price;

-- ============================================================
-- SECTION 7: SUBQUERIES
-- ============================================================

-- Subquery 1: Users who spent more than average
SELECT name, email
FROM users
WHERE id IN (
    SELECT user_id
    FROM bookings
    GROUP BY user_id
    HAVING SUM(total) > (SELECT AVG(total) FROM bookings)
);

-- Subquery 2: Most expensive flight per route
SELECT from_airport, to_airport,
       (SELECT MAX(price) FROM schedules s2
        WHERE s2.from_airport = s1.from_airport
          AND s2.to_airport   = s1.to_airport) AS max_price
FROM schedules s1
GROUP BY from_airport, to_airport;

-- Subquery 3: Flights with at least one booking
SELECT id, departure_time, price
FROM schedules
WHERE id IN (SELECT DISTINCT schedule_id FROM bookings);

-- ============================================================
-- SECTION 8: AGGREGATE / REPORT QUERIES
-- ============================================================

-- Total bookings and revenue
SELECT COUNT(*) AS total_bookings, SUM(total) AS total_revenue FROM bookings;

-- Average booking value
SELECT AVG(total) AS avg_booking_value FROM bookings;

-- Revenue by payment status
SELECT payment_status, COUNT(*) AS count, SUM(total) AS revenue
FROM bookings
GROUP BY payment_status;

-- Bookings per day
SELECT DATE(created_at) AS booking_date, COUNT(*) AS bookings
FROM bookings
GROUP BY DATE(created_at)
ORDER BY booking_date;

-- Top 5 customers
SELECT name, COUNT(*) AS total_bookings, SUM(total) AS total_spent
FROM bookings
GROUP BY name
ORDER BY total_bookings DESC
LIMIT 5;

-- Most popular routes
SELECT a1.name AS origin, a2.name AS destination, COUNT(*) AS bookings
FROM bookings b
JOIN schedules s ON b.schedule_id  = s.id
JOIN airports a1 ON s.from_airport = a1.id
JOIN airports a2 ON s.to_airport   = a2.id
GROUP BY a1.name, a2.name
ORDER BY bookings DESC
LIMIT 5;

-- Cheapest flight from ISB to each destination
SELECT a_to.name AS destination, MIN(s.price) AS min_price
FROM schedules s
JOIN airports a_from ON s.from_airport = a_from.id
JOIN airports a_to   ON s.to_airport   = a_to.id
WHERE a_from.code = 'ISB'
  AND s.status    = 'active'
  AND s.flight_date >= CURDATE()
GROUP BY a_to.id
ORDER BY min_price;

-- ============================================================
-- SECTION 9: USE VIEWS
-- ============================================================

SELECT * FROM vw_upcoming_flights WHERE from_code = 'ISB';
SELECT * FROM vw_user_booking_summary ORDER BY total_spent DESC;
SELECT * FROM vw_route_revenue ORDER BY total_revenue DESC;
