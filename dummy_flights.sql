-- Dummy flights for CS Air
-- Run in phpMyAdmin (SQL tab) or via MySQL CLI: mysql -u root cs_air < dummy_flights.sql

INSERT INTO flights (flight_name, source, destination, departure_time, arrival_time, seats_available, price, class) VALUES
('CS Air 101', 'Colombo', 'Singapore', '2026-07-01 08:00:00', '2026-07-01 12:00:00', 150, 45000.00, 'Economy'),
('CS Air 102', 'Colombo', 'Dubai', '2026-07-02 09:30:00', '2026-07-02 13:00:00', 140, 38000.00, 'Economy'),
('CS Air 201', 'Colombo', 'London', '2026-07-05 22:00:00', '2026-07-06 06:30:00', 200, 120000.00, 'Business'),
('CS Air 202', 'Colombo', 'Melbourne', '2026-07-10 23:30:00', '2026-07-11 11:45:00', 180, 98000.00, 'Economy'),
('CS Air 301', 'Colombo', 'Maldives', '2026-07-03 06:00:00', '2026-07-03 07:15:00', 100, 18000.00, 'Economy'),
('CS Air 302', 'Colombo', 'Bangkok', '2026-07-04 07:45:00', '2026-07-04 11:00:00', 160, 32000.00, 'Economy'),
('CS Air 401', 'Colombo', 'Dubai', '2026-07-02 20:00:00', '2026-07-03 00:30:00', 120, 52000.00, 'Business'),
('CS Air 402', 'Colombo', 'Singapore', '2026-07-06 14:00:00', '2026-07-06 18:00:00', 150, 47000.00, 'Business');
