

CREATE DATABASE IF NOT EXISTS hostel_management
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE hostel_management;

-- ── DDL: CREATE TABLES ───────────────────────────────────────────

-- Table: users
CREATE TABLE users (
    id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(255)    NOT NULL,
    email      VARCHAR(255)    NOT NULL UNIQUE,
    password   VARCHAR(255)    NOT NULL,
    role       ENUM('admin','user') NOT NULL DEFAULT 'user',
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: students
CREATE TABLE students (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    registration_no VARCHAR(50)     NOT NULL UNIQUE,
    name            VARCHAR(255)    NOT NULL,
    cnic            VARCHAR(15)     NOT NULL UNIQUE,
    gender          ENUM('male','female','other') NOT NULL,
    phone           VARCHAR(15)     NOT NULL,
    email           VARCHAR(255)    NOT NULL UNIQUE,
    address         TEXT            NOT NULL,
    department      VARCHAR(100)    NOT NULL,
    admission_date  DATE            NOT NULL,
    created_at      TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_students_registration (registration_no),
    INDEX idx_students_department   (department)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: hostel_blocks
CREATE TABLE hostel_blocks (
    id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    block_name  VARCHAR(100)    NOT NULL,
    description TEXT            NULL,
    created_at  TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: rooms
CREATE TABLE rooms (
    id               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    hostel_block_id  BIGINT UNSIGNED NOT NULL,
    room_number      VARCHAR(20)     NOT NULL,
    capacity         INT             NOT NULL DEFAULT 1 CHECK (capacity BETWEEN 1 AND 10),
    occupied_beds    INT             NOT NULL DEFAULT 0 CHECK (occupied_beds >= 0),
    status           ENUM('available','full','maintenance') NOT NULL DEFAULT 'available',
    created_at       TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    UNIQUE KEY uq_rooms_block_number (hostel_block_id, room_number),
    CONSTRAINT fk_rooms_block
        FOREIGN KEY (hostel_block_id) REFERENCES hostel_blocks(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_rooms_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: room_allocations
CREATE TABLE room_allocations (
    id              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    student_id      BIGINT UNSIGNED NOT NULL,
    room_id         BIGINT UNSIGNED NOT NULL,
    allocation_date DATE            NOT NULL,
    vacate_date     DATE            NULL,
    status          ENUM('active','vacated','transferred') NOT NULL DEFAULT 'active',
    remarks         TEXT            NULL,
    created_at      TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_allocations_student
        FOREIGN KEY (student_id) REFERENCES students(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_allocations_room
        FOREIGN KEY (room_id) REFERENCES rooms(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_allocations_status  (status),
    INDEX idx_allocations_student (student_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: payments
CREATE TABLE payments (
    id               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    student_id       BIGINT UNSIGNED NOT NULL,
    amount           DECIMAL(10,2)   NOT NULL,
    month            VARCHAR(50)     NOT NULL,
    payment_date     DATE            NOT NULL,
    payment_status   ENUM('paid','pending','overdue') NOT NULL DEFAULT 'pending',
    transaction_id   VARCHAR(100)    NULL,
    remarks          TEXT            NULL,
    created_at       TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_payments_student
        FOREIGN KEY (student_id) REFERENCES students(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_payments_status (payment_status),
    INDEX idx_payments_date   (payment_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: complaints
CREATE TABLE complaints (
    id               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    student_id       BIGINT UNSIGNED NOT NULL,
    complaint_type   VARCHAR(100)    NOT NULL,
    description      TEXT            NOT NULL,
    complaint_date   DATE            NOT NULL,
    status           ENUM('pending','in_progress','resolved','rejected') NOT NULL DEFAULT 'pending',
    resolution_note  TEXT            NULL,
    resolved_date    DATE            NULL,
    created_at       TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at       TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_complaints_student
        FOREIGN KEY (student_id) REFERENCES students(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_complaints_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: visitors
CREATE TABLE visitors (
    id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    student_id   BIGINT UNSIGNED NOT NULL,
    visitor_name VARCHAR(255)    NOT NULL,
    cnic         VARCHAR(15)     NOT NULL,
    phone        VARCHAR(15)     NOT NULL,
    relation     VARCHAR(50)     NULL,
    visit_date   DATE            NOT NULL,
    check_in     DATETIME        NOT NULL,
    check_out    DATETIME        NULL,
    purpose      TEXT            NULL,
    created_at   TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_visitors_student
        FOREIGN KEY (student_id) REFERENCES students(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX idx_visitors_date (visit_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ── DDL: ALTER TABLE EXAMPLES ────────────────────────────────────

-- Add a column
ALTER TABLE students ADD COLUMN profile_photo VARCHAR(255) NULL AFTER email;

-- Modify a column
ALTER TABLE rooms MODIFY COLUMN capacity INT NOT NULL DEFAULT 2 CHECK (capacity BETWEEN 1 AND 10);

-- Add an index
ALTER TABLE payments ADD INDEX idx_payments_student (student_id);

-- Drop a column (example)
-- ALTER TABLE students DROP COLUMN profile_photo;

-- Drop a table (example)
-- DROP TABLE IF EXISTS visitors;


-- ── DML: INSERT SAMPLE DATA ──────────────────────────────────────

-- Insert admin user (password = bcrypt('password'))
INSERT INTO users (name, email, password, role) VALUES
('Admin User',   'admin@hostel.edu',  '$2y$12$T2r6xFzgqpqB9xFzGqPqBuKvM6jJlZbZGqPqBuKvM6jJlZbZG', 'admin'),
('Muhammad Ali', 'staff1@hostel.edu', '$2y$12$T2r6xFzgqpqB9xFzGqPqBuKvM6jJlZbZGqPqBuKvM6jJlZbZG', 'user');

-- Insert hostel blocks
INSERT INTO hostel_blocks (block_name, description) VALUES
('Block A', 'Ground floor block with garden view'),
('Block B', 'Second floor block, north wing'),
('Block C', 'South wing block with cafeteria access'),
('Block D', 'New block with modern facilities'),
('Block E', 'Postgraduate student block');

-- Insert rooms
INSERT INTO rooms (hostel_block_id, room_number, capacity, occupied_beds, status) VALUES
(1, 'A-01', 2, 1, 'available'),
(1, 'A-02', 3, 3, 'full'),
(1, 'A-03', 2, 0, 'maintenance'),
(2, 'B-01', 2, 0, 'available'),
(2, 'B-02', 3, 2, 'available');

-- Insert students
INSERT INTO students (registration_no, name, cnic, gender, phone, email, address, department, admission_date)
VALUES
('STU-2024-0001', 'Ali Hassan',    '42201-1234567-1', 'male',   '03001234567', 'ali@student.edu',    '123 Main St, Karachi', 'Computer Science',  '2024-01-15'),
('STU-2024-0002', 'Ayesha Malik',  '42201-2345678-2', 'female', '03012345678', 'ayesha@student.edu', '456 Park Rd, Lahore',  'Business Admin',    '2024-01-20'),
('STU-2024-0003', 'Ahmed Khan',    '42201-3456789-3', 'male',   '03023456789', 'ahmed@student.edu',  '789 City Ave, Karachi','Electrical Eng',    '2024-02-01');

-- Insert room allocations
INSERT INTO room_allocations (student_id, room_id, allocation_date, status) VALUES
(1, 1, '2024-02-01', 'active'),
(2, 4, '2024-02-05', 'active');

-- Insert payments
INSERT INTO payments (student_id, amount, month, payment_date, payment_status) VALUES
(1, 8000.00, 'January 2024', '2024-01-10', 'paid'),
(1, 8000.00, 'February 2024', '2024-02-08', 'paid'),
(2, 9000.00, 'January 2024', '2024-01-15', 'paid'),
(3, 8000.00, 'January 2024', NULL,          'pending');

-- Insert complaints
INSERT INTO complaints (student_id, complaint_type, description, complaint_date, status) VALUES
(1, 'Maintenance', 'Water tap is leaking in room A-01', '2024-03-01', 'pending'),
(2, 'Electricity',  'Power socket not working',         '2024-03-05', 'resolved');

-- Insert visitors
INSERT INTO visitors (student_id, visitor_name, cnic, phone, relation, visit_date, check_in, check_out) VALUES
(1, 'Hassan Ali Senior', '42201-9876543-9', '03109876543', 'Father', '2024-03-10', '2024-03-10 10:00:00', '2024-03-10 14:00:00');


-- ── DML: UPDATE EXAMPLES ─────────────────────────────────────────

-- Update a student's phone number
UPDATE students
SET phone = '03331234567', updated_at = NOW()
WHERE registration_no = 'STU-2024-0001';

-- Mark a payment as paid
UPDATE payments
SET payment_status = 'paid', payment_date = CURDATE()
WHERE student_id = 3 AND month = 'January 2024';

-- Resolve a complaint
UPDATE complaints
SET status = 'resolved', resolution_note = 'Fixed by maintenance team', resolved_date = CURDATE()
WHERE id = 1;

-- Vacate a room allocation
UPDATE room_allocations
SET status = 'vacated', vacate_date = CURDATE()
WHERE student_id = 1 AND status = 'active';

-- Decrement occupied beds when student vacates
UPDATE rooms
SET occupied_beds = occupied_beds - 1,
    status = IF(occupied_beds - 1 < capacity, 'available', 'full')
WHERE id = 1;


-- ── DML: DELETE EXAMPLES ─────────────────────────────────────────

-- Delete a visitor record
DELETE FROM visitors WHERE id = 1;

-- Delete a student (cascades to allocations, payments, complaints, visitors)
-- DELETE FROM students WHERE id = 3;


-- ── SELECT QUERIES ───────────────────────────────────────────────

-- 1. All students with their room details (JOIN)
SELECT
    s.registration_no,
    s.name          AS student_name,
    s.department,
    hb.block_name,
    r.room_number,
    ra.allocation_date,
    ra.status       AS allocation_status
FROM students s
LEFT JOIN room_allocations ra ON ra.student_id = s.id AND ra.status = 'active'
LEFT JOIN rooms r             ON r.id = ra.room_id
LEFT JOIN hostel_blocks hb    ON hb.id = r.hostel_block_id
ORDER BY s.name;

-- 2. Total revenue per month (GROUP BY + SUM)
SELECT
    month,
    COUNT(*) AS total_payments,
    SUM(amount) AS total_amount,
    SUM(CASE WHEN payment_status = 'paid' THEN amount ELSE 0 END) AS collected,
    SUM(CASE WHEN payment_status = 'pending' THEN amount ELSE 0 END) AS pending
FROM payments
GROUP BY month
ORDER BY MIN(payment_date);

-- 3. Occupancy per block (GROUP BY + COUNT + AVG)
SELECT
    hb.block_name,
    COUNT(r.id)                            AS total_rooms,
    SUM(r.capacity)                        AS total_beds,
    SUM(r.occupied_beds)                   AS occupied_beds,
    ROUND(AVG(r.occupied_beds / r.capacity * 100), 1) AS avg_occupancy_pct,
    MAX(r.capacity)                        AS max_room_capacity,
    MIN(r.capacity)                        AS min_room_capacity
FROM hostel_blocks hb
LEFT JOIN rooms r ON r.hostel_block_id = hb.id
GROUP BY hb.id, hb.block_name
ORDER BY hb.block_name;

-- 4. Blocks with occupancy > 50% (HAVING)
SELECT
    hb.block_name,
    ROUND(SUM(r.occupied_beds) / SUM(r.capacity) * 100, 1) AS occupancy_pct
FROM hostel_blocks hb
JOIN rooms r ON r.hostel_block_id = hb.id
WHERE r.status != 'maintenance'
GROUP BY hb.id, hb.block_name
HAVING occupancy_pct > 50
ORDER BY occupancy_pct DESC;

-- 5. Complaint statistics by type (GROUP BY + COUNT)
SELECT
    complaint_type,
    COUNT(*)                                              AS total,
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END)  AS pending,
    SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) AS resolved,
    AVG(DATEDIFF(resolved_date, complaint_date))          AS avg_resolution_days
FROM complaints
GROUP BY complaint_type
ORDER BY total DESC;

-- 6. Students with overdue payments (Subquery)
SELECT
    s.registration_no, s.name, s.email,
    p.month, p.amount
FROM students s
JOIN payments p ON p.student_id = s.id
WHERE p.payment_status = 'overdue'
ORDER BY p.payment_date;

-- 7. Room availability summary
SELECT
    status,
    COUNT(*) AS room_count,
    SUM(capacity) AS total_beds,
    SUM(occupied_beds) AS occupied,
    SUM(capacity - occupied_beds) AS available_beds
FROM rooms
GROUP BY status;

-- 8. Top students by complaint count (ORDER BY + LIMIT)
SELECT
    s.name,
    s.registration_no,
    COUNT(c.id) AS complaint_count
FROM students s
LEFT JOIN complaints c ON c.student_id = s.id
GROUP BY s.id, s.name, s.registration_no
ORDER BY complaint_count DESC
LIMIT 10;

-- 9. Monthly visitor count (GROUP BY + COUNT)
SELECT
    YEAR(visit_date)  AS year,
    MONTH(visit_date) AS month,
    COUNT(*)          AS visitor_count,
    COUNT(DISTINCT student_id) AS unique_students_visited
FROM visitors
GROUP BY YEAR(visit_date), MONTH(visit_date)
ORDER BY year, month;

-- 10. Payment summary with student info (multi-table JOIN)
SELECT
    s.name,
    s.registration_no,
    COUNT(p.id)               AS total_payments,
    SUM(p.amount)             AS total_amount,
    MAX(p.payment_date)       AS last_payment_date,
    SUM(CASE WHEN p.payment_status='paid' THEN p.amount ELSE 0 END)    AS paid_amount,
    SUM(CASE WHEN p.payment_status='pending' THEN p.amount ELSE 0 END) AS pending_amount
FROM students s
LEFT JOIN payments p ON p.student_id = s.id
GROUP BY s.id, s.name, s.registration_no
ORDER BY total_amount DESC;