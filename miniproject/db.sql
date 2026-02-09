
DROP DATABASE IF EXISTS sport_booking;
CREATE DATABASE sport_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sport_booking;

-- =====================
-- 2️⃣ USERS 
-- =====================
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@gmail.com', '$2y$10$HAtPqGc0eGe6JiVr023sIeBEZGKAN.raDoRxozGhRgqUvhq8qbf1K', 'admin');

-- =====================
-- 3️⃣ SPORTS 
-- =====================
CREATE TABLE sports (
    sport_id INT AUTO_INCREMENT PRIMARY KEY,
    sport_name VARCHAR(100) NOT NULL,
    description TEXT
);

INSERT INTO sports (sport_name, description) VALUES
('badminton', 'indoor badminton court'),
('tennis', 'indoor tennis court');

-- =====================
-- 4️⃣ FACILITIES 
-- =====================
CREATE TABLE facilities (
    facility_id INT AUTO_INCREMENT PRIMARY KEY,
    facility_name VARCHAR(100) NOT NULL,
    sport_id INT NOT NULL,
    status ENUM('available','maintenance') DEFAULT 'available',
    FOREIGN KEY (sport_id) REFERENCES sports(sport_id) ON DELETE CASCADE
);

INSERT INTO facilities (facility_name, sport_id) VALUES
('Court 1', 1),
('Court 2', 1),
('Court 3', 1),
('Court 4', 1),
('Court 5', 1),
('Court 6', 1),
('Court 7', 1),
('Court 8', 1),
('Court 9', 1),
('Court 10', 1);

-- =====================
-- 5️⃣ TIME SLOTS 
-- =====================
CREATE TABLE time_slots (
    slot_id INT AUTO_INCREMENT PRIMARY KEY,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL
);

INSERT INTO time_slots (start_time, end_time) VALUES
('08:00:00','09:00:00'),
('09:00:00','10:00:00'),
('10:00:00','11:00:00'),
('11:00:00','12:00:00'),
('12:00:00','13:00:00'),
('13:00:00','14:00:00'),
('14:00:00','15:00:00'),
('15:00:00','16:00:00'),
('16:00:00','17:00:00'),
('17:00:00','18:00:00'),
('18:00:00','19:00:00'),
('19:00:00','20:00:00'),
('20:00:00','21:00:00'),
('21:00:00','22:00:00'),
('22:00:00','23:00:00');

-- =====================
-- 6️⃣ BOOKINGS 
-- =====================
CREATE TABLE bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    facility_id INT NOT NULL,
    member_id INT NOT NULL,
    slot_id INT NOT NULL,
    booking_date DATE NOT NULL,
    status ENUM('pending','approved','cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (facility_id) REFERENCES facilities(facility_id) ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (slot_id) REFERENCES time_slots(slot_id) ON DELETE CASCADE,
    UNIQUE(facility_id, booking_date, slot_id)
);

-- =====================
-- 7️⃣ PAYMENTS 
-- =====================
CREATE TABLE payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_status ENUM('pending','paid','failed') DEFAULT 'pending',
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE
);

SELECT * FROM users;
UPDATE users SET role = 'admin' WHERE user_id = 2;

