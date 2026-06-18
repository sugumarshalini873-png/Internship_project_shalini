CREATE DATABASE IF NOT EXISTS food_waste_mgmt;
USE food_waste_mgmt;

CREATE TABLE IF NOT EXISTS donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donor_name VARCHAR(255) NOT NULL,
    food_details TEXT NOT NULL,
    quantity VARCHAR(100) NOT NULL,
    pickup_address TEXT NOT NULL,
    contact_number VARCHAR(20) NOT NULL,
    status ENUM('Available', 'Collected') DEFAULT 'Available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
