CREATE DATABASE IF NOT EXISTS electricity_bill_db;
USE electricity_bill_db;

CREATE TABLE IF NOT EXISTS consumer_bills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    consumer_id VARCHAR(50) NOT NULL,
    consumer_name VARCHAR(100) NOT NULL,
    meter_number VARCHAR(50) NOT NULL,
    previous_reading INT NOT NULL,
    current_reading INT NOT NULL,
    units_consumed INT NOT NULL,
    bill_amount DECIMAL(10,2) NOT NULL,
    bill_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
