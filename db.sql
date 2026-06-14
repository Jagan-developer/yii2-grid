-- Create database if not exists
CREATE DATABASE IF NOT EXISTS yii2_grid CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE yii2_grid;

-- Drop tables if they exist (for clean setup)
DROP TABLE IF EXISTS history_record;
DROP TABLE IF EXISTS claim_record;
DROP TABLE IF EXISTS column_config;

-- Create column_config table
CREATE TABLE column_config (
    column_key VARCHAR(50) PRIMARY KEY,
    label VARCHAR(100) NOT NULL,
    is_visible TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0
) ENGINE=InnoDB;

-- Insert default configurations
INSERT INTO column_config (column_key, label, is_visible, sort_order) VALUES
('file_number', 'File Number', 1, 1),
('manager_name', 'Manager Name', 1, 2),
('service_provider_name', 'Service Provider Name', 1, 3),
('claim_number', 'Claim Number', 1, 4),
('assignment_id', 'Assignment ID', 0, 5),
('company_name', 'Company Name', 1, 6),
('invoice_date', 'Invoice Date', 1, 7),
('closing_date', 'Closing Date', 0, 8),
('expenses', 'Expenses', 1, 9),
('sales_tax', 'Sales Tax', 1, 10),
('payment_amount', 'Payment Amount', 0, 11),
('balance_amount', 'Balance Amount', 0, 12),
('payment_date', 'Payment Date', 0, 13),
('loss_amount', 'Loss Amount', 0, 14);

-- Create claim_record table
CREATE TABLE claim_record (
    id INT AUTO_INCREMENT PRIMARY KEY,
    file_number VARCHAR(50) NOT NULL,
    manager_name VARCHAR(100) NOT NULL,
    service_provider_name VARCHAR(100) NOT NULL,
    claim_number VARCHAR(50) NOT NULL,
    assignment_id VARCHAR(50) NOT NULL,
    company_name VARCHAR(100) NOT NULL,
    invoice_date DATE NOT NULL,
    closing_date DATE DEFAULT NULL,
    expenses DECIMAL(10, 2) DEFAULT 0.00,
    sales_tax DECIMAL(10, 2) DEFAULT 0.00,
    payment_amount DECIMAL(10, 2) DEFAULT 0.00,
    balance_amount DECIMAL(10, 2) DEFAULT 0.00,
    payment_date DATE DEFAULT NULL,
    loss_amount DECIMAL(10, 2) DEFAULT 0.00
) ENGINE=InnoDB;

-- Create history_record table
CREATE TABLE history_record (
    id INT AUTO_INCREMENT PRIMARY KEY,
    claim_record_id INT NOT NULL,
    history_type VARCHAR(100) NOT NULL,
    trans_date DATETIME NOT NULL,
    description VARCHAR(255) NOT NULL,
    memo TEXT,
    amount_due DECIMAL(10, 2) DEFAULT 0.00,
    amount DECIMAL(10, 2) DEFAULT 0.00,
    balance DECIMAL(10, 2) DEFAULT 0.00,
    FOREIGN KEY (claim_record_id) REFERENCES claim_record(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Insert dummy data into claim_record
INSERT INTO claim_record (id, file_number, manager_name, service_provider_name, claim_number, assignment_id, company_name, invoice_date, closing_date, expenses, sales_tax, payment_amount, balance_amount, payment_date, loss_amount) VALUES
(1, '436546-S1', 'John Doe', 'Colonial Claims LLC', '9700', '10575574', 'Fire Insurance Exchange', '2018-02-16', '2018-03-15', 1000.00, 82.50, 0.00, 1082.50, NULL, 5000.00),
(2, '436547-S2', 'Alice Smith', 'Apex Adjusters Inc', '9812', '10575575', 'State Farm Insurance', '2019-05-12', '2019-06-30', 1500.00, 120.00, 500.00, 1120.00, '2019-06-01', 3000.00),
(3, '436548-S3', 'Robert Johnson', 'National Claims Group', '9934', '10575576', 'Allstate Insurance', '2020-11-20', '2020-12-15', 800.00, 64.00, 864.00, 0.00, '2020-12-05', 1200.00),
(4, '436549-S4', 'Emily Davis', 'Precision Claim Services', '9988', '10575577', 'Liberty Mutual', '2021-08-15', NULL, 2450.00, 196.00, 0.00, 2646.00, NULL, 8500.00),
(5, '436550-S5', 'Michael Brown', 'Elite Adjusting', '10045', '10575578', 'Geico General', '2022-03-10', '2022-05-01', 1250.00, 100.00, 1250.00, 100.00, '2022-04-12', 4000.00),
(6, '436551-S6', 'Sarah Wilson', 'Standard Claims Co', '10123', '10575579', 'Progressive Casualty', '2023-07-22', '2023-09-01', 1750.00, 140.00, 1890.00, 0.00, '2023-08-10', 6000.00),
(7, '436552-S7', 'James Taylor', 'Colonial Claims LLC', '10256', '10575580', 'Fire Insurance Exchange', '2024-01-05', NULL, 950.00, 76.00, 0.00, 1026.00, NULL, 2500.00),
(8, '436553-S8', 'Patricia Martinez', 'Apex Adjusters Inc', '10367', '10575581', 'State Farm Insurance', '2024-09-18', '2024-11-10', 2100.00, 168.00, 2268.00, 0.00, '2024-10-01', 7500.00),
(9, '436554-S9', 'Linda Anderson', 'National Claims Group', '10489', '10575582', 'Allstate Insurance', '2025-02-14', '2025-04-01', 1100.00, 88.00, 500.00, 688.00, '2025-03-01', 3500.00),
(10, '436555-S10', 'Thomas Jackson', 'Precision Claim Services', '10599', '10575583', 'Liberty Mutual', '2025-05-30', NULL, 3200.00, 256.00, 0.00, 3456.00, NULL, 12000.00);

-- Insert dummy data into history_record
INSERT INTO history_record (claim_record_id, history_type, trans_date, description, memo, amount_due, amount, balance) VALUES
-- Claim 1 history
(1, 'Invoice History', '2018-02-16 12:00:00', 'Correction', 'RAP is a denial only / Inv $395 + $32.59 TT', 1082.50, 654.91, 427.59),
(1, 'Invoice History', '2018-02-20 11:41:00', 'Correction', 'RAP is a denial only / Inv $395 + $32.59 TT', 1082.50, 654.91, 427.59),
(1, 'Adjuster History', '2019-02-28 11:42:00', 'Correction', 'Denial only - Min Fee Due', 700.00, 423.50, 276.50),
(1, 'Adjuster History', '2019-02-28 11:42:00', 'Correction', 'Denial only - Min Fee Due', 700.00, 423.50, 276.50),
-- Claim 2 history
(2, 'Invoice History', '2019-05-12 09:15:00', 'Original Invoice', 'Initial Invoice Generated', 1620.00, 0.00, 1620.00),
(2, 'Payment History', '2019-06-01 14:30:00', 'Payment Received', 'Partial Payment check #45920', 1620.00, 500.00, 1120.00),
-- Claim 3 history
(3, 'Invoice History', '2020-11-20 10:00:00', 'Original Invoice', 'Full fee schedule applied', 864.00, 0.00, 864.00),
(3, 'Payment History', '2020-12-05 16:00:00', 'Payment Received', 'Full Payment check #99211', 864.00, 864.00, 0.00),
-- Claim 4 history
(4, 'Invoice History', '2021-08-15 11:00:00', 'Original Invoice', 'Initial assessment invoice', 2646.00, 0.00, 2646.00),
-- Claim 5 history
(5, 'Invoice History', '2022-03-10 13:00:00', 'Original Invoice', 'Standard handling fee', 1350.00, 0.00, 1350.00),
(5, 'Payment History', '2022-04-12 10:15:00', 'Payment Received', 'Electronic transfer', 1350.00, 1250.00, 100.00),
-- Claim 6 history
(6, 'Invoice History', '2023-07-22 09:00:00', 'Original Invoice', 'Standard rate applied', 1890.00, 0.00, 1890.00),
(6, 'Payment History', '2023-08-10 11:00:00', 'Payment Received', 'Full Payment wire', 1890.00, 1890.00, 0.00),
-- Claim 7 history
(7, 'Invoice History', '2024-01-05 15:30:00', 'Original Invoice', 'Colonial standard fees', 1026.00, 0.00, 1026.00),
-- Claim 8 history
(8, 'Invoice History', '2024-09-18 10:00:00', 'Original Invoice', 'Apex corporate rates', 2268.00, 0.00, 2268.00),
(8, 'Payment History', '2024-10-01 14:00:00', 'Payment Received', 'Auto check dispatch', 2268.00, 2268.00, 0.00),
-- Claim 9 history
(9, 'Invoice History', '2025-02-14 11:30:00', 'Original Invoice', 'Standard review fee', 1188.00, 0.00, 1188.00),
(9, 'Payment History', '2025-03-01 16:45:00', 'Payment Received', 'Check #88392', 1188.00, 500.00, 688.00),
-- Claim 10 history
(10, 'Invoice History', '2025-05-30 08:30:00', 'Original Invoice', 'Large loss fee schedule', 3456.00, 0.00, 3456.00);
