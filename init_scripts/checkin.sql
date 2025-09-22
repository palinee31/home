CREATE DATABASE IF NOT EXISTS attendance CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE attendance;

CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    date DATE NOT NULL,
    time TIME NOT NULL
);

-- สร้าง user สำหรับ PHP connect
CREATE USER IF NOT EXISTS 'palinee'@'%' IDENTIFIED BY '123456';
GRANT ALL PRIVILEGES ON attendance.* TO 'palinee'@'%';
FLUSH PRIVILEGES;
