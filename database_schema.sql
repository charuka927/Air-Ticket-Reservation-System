-- ============================================
-- CS Air Booking Management System Tables
-- Database: cs_air
-- ============================================

-- Table: bookings
-- Stores flight booking records linked to users
CREATE TABLE IF NOT EXISTS bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    booking_reference VARCHAR(20) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    flight_id INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (flight_id) REFERENCES flights(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_flight_id (flight_id),
    INDEX idx_status (status),
    INDEX idx_booking_date (booking_date)
);

-- Table: passengers
-- Stores passenger information for each booking
CREATE TABLE IF NOT EXISTS passengers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    booking_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    passport_number VARCHAR(50),
    nic VARCHAR(50),
    dob DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    INDEX idx_booking_id (booking_id),
    INDEX idx_nic (nic)
);

-- Table: seats
-- Stores seat availability and booking status for each flight
CREATE TABLE IF NOT EXISTS seats (
    id INT PRIMARY KEY AUTO_INCREMENT,
    flight_id INT NOT NULL,
    seat_number VARCHAR(10) NOT NULL,
    is_booked TINYINT(1) DEFAULT 0,
    booking_id INT,
    class VARCHAR(20) DEFAULT 'Economy',
    seat_price DECIMAL(10, 2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_flight_seat (flight_id, seat_number),
    FOREIGN KEY (flight_id) REFERENCES flights(id) ON DELETE CASCADE,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE SET NULL,
    INDEX idx_flight_id (flight_id),
    INDEX idx_is_booked (is_booked),
    INDEX idx_booking_id (booking_id)
);

-- ============================================
-- Optional: Add booking_id column to link passengers to seats
-- Uncomment if you want to track seat-passenger relationship
-- ============================================
-- ALTER TABLE passengers ADD COLUMN seat_id INT;
-- ALTER TABLE passengers ADD FOREIGN KEY (seat_id) REFERENCES seats(id) ON DELETE SET NULL;
