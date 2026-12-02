CREATE DATABASE IF NOT EXISTS tattoo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tattoo;

CREATE TABLE works (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    style VARCHAR(60) DEFAULT '',
    body_zone VARCHAR(100) DEFAULT '',
    image VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    description VARCHAR(255) DEFAULT '',
    price_from INT NOT NULL DEFAULT 0,
    duration VARCHAR(60) DEFAULT '',
    sort_order INT DEFAULT 0
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    idea TEXT NOT NULL,
    body_zone VARCHAR(100) DEFAULT '',
    size VARCHAR(30) DEFAULT '',
    reference_image VARCHAR(255) DEFAULT NULL,
    status ENUM('new','discuss','booked','declined') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO services (name, description, price_from, duration, sort_order) VALUES
('малая работа', 'до 5 см, линия или простой рисунок', 3000, '1 час', 1),
('средняя работа', 'от 5 до 15 см', 8000, '2–3 часа', 2),
('крупная работа', 'от 15 см, проработка и тени', 20000, 'несколько сеансов', 3),
('кавер-ап', 'перекрытие старой работы', 15000, 'по согласованию', 4);
