-- Allied Tajar Master Database Schema
-- This is a single-table architecture for simplicity and easy management.

CREATE DATABASE IF NOT EXISTS allied_tajar;
USE allied_tajar;

-- The Master Table
CREATE TABLE IF NOT EXISTS master_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    record_type ENUM('EMPLOYEE', 'TRANSACTION', 'SETTING') NOT NULL,

    -- Employee & Transaction Fields
    name VARCHAR(100),
    role VARCHAR(50),
    whatsapp_number VARCHAR(20),

    -- Transaction Specific Fields
    amount DECIMAL(10, 2),
    message TEXT,

    -- Setting Specific Fields
    meta_key VARCHAR(100),
    meta_value TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Indexing for performance
CREATE INDEX idx_record_type ON master_records(record_type);
CREATE INDEX idx_meta_key ON master_records(meta_key);

-- Sample Data: Employees
INSERT INTO master_records (record_type, name, role, whatsapp_number) VALUES
('EMPLOYEE', 'Ahmed Ali', 'Manager', '3001234567'),
('EMPLOYEE', 'Fatima Khan', 'Accountant', '3012345678'),
('EMPLOYEE', 'Mohammad Hassan', 'Sales Executive', '3023456789');

-- Sample Data: Settings (Message Template)
INSERT INTO master_records (record_type, meta_key, meta_value) VALUES
('SETTING', 'whatsapp_payout_template', '*Allied Tajar Payout Alert*\n\nAssalam-o-Alaikum {{employee_name}},\n\nAap ko Rs. {{amount}} ka payout receive hua hai.\n\nDate: {{date}}\n\nShukriya,\nAllied Tajar Team');
