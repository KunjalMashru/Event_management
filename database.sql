CREATE DATABASE event_management;

USE event_management;

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_id VARCHAR(50) UNIQUE,
    name VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(15),
    event VARCHAR(100),
    event_type VARCHAR(50),
    from_date DATE,
    to_date DATE,
    guest INT,
    message TEXT,
    password VARCHAR(255),
    status VARCHAR(50) DEFAULT 'Pending',
    payment_status VARCHAR(50) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);