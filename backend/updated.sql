-- updated.sql
-- Combined schema + safe seeds for admin and defaults
-- Import this into your database (u625466827_ama) via phpMyAdmin.
-- Note: Choose the target DB first in phpMyAdmin, then import.

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- Schema
-- --------------------------------------------------------

-- portfolios
CREATE TABLE IF NOT EXISTS portfolio_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  url VARCHAR(500) NOT NULL,
  thumb VARCHAR(255) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- inquiries
CREATE TABLE IF NOT EXISTS inquiries (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(50) NULL,
  country_code VARCHAR(4) NOT NULL, -- PK, AU, AE, UK
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- invoices
CREATE TABLE IF NOT EXISTS invoices (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  invoice_no VARCHAR(50) UNIQUE NOT NULL,
  client_name VARCHAR(150) NOT NULL,
  client_email VARCHAR(150) NULL,
  client_phone VARCHAR(50) NULL,
  issue_date DATE NOT NULL,
  due_date DATE NULL,
  status ENUM('draft','sent','paid','void') NOT NULL DEFAULT 'draft',
  currency VARCHAR(10) NOT NULL DEFAULT 'PKR',
  notes TEXT NULL,
  terms_id INT UNSIGNED NULL,
  payment_method_id INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS invoice_items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  invoice_id INT UNSIGNED NOT NULL,
  item VARCHAR(200) NOT NULL,
  qty DECIMAL(10,2) NOT NULL DEFAULT 1,
  rate DECIMAL(12,2) NOT NULL DEFAULT 0,
  tax_percent DECIMAL(5,2) NOT NULL DEFAULT 0,
  FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE
);

-- project charters
CREATE TABLE IF NOT EXISTS charters (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  project_name VARCHAR(150) NOT NULL,
  sponsor VARCHAR(150) NULL,
  manager VARCHAR(150) NULL,
  scope TEXT NULL,
  objectives TEXT NULL,
  assumptions TEXT NULL,
  constraints TEXT NULL,
  risks TEXT NULL,
  approval_by VARCHAR(150) NULL,
  approved_on DATE NULL,
  terms_id INT UNSIGNED NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- settings
CREATE TABLE IF NOT EXISTS terms (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,        -- e.g., "Default Invoice T&C", "Default Charter T&C"
  type ENUM('invoice','charter') NOT NULL,
  body MEDIUMTEXT NOT NULL,
  is_default TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS payment_methods (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  label VARCHAR(120) NOT NULL,       -- e.g., "Bank Transfer (Meezan)", "Cash", "Card"
  details TEXT NULL,                 -- account #, IBAN, instructions
  is_default TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- admin user
CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- services (for Services page)
CREATE TABLE IF NOT EXISTS services (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  gif VARCHAR(255) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- logos (About page sliders)
CREATE TABLE IF NOT EXISTS client_logos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  logo VARCHAR(255) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS expertise_logos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  logo VARCHAR(255) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- --------------------------------------------------------
-- Seeds (idempotent where possible)
-- --------------------------------------------------------

-- Admin: username 'admin', email 'admin@site.test', password 'amadues@2025'
-- bcrypt generated via Python bcrypt (cost ~12)
INSERT INTO admins (name, email, password_hash)
VALUES ('admin', 'admin@site.test', '$2b$12$3dbW3zBXTdnHzGbWx4qJQeg1LPEabxsEr/2TevuCaXaiWAV77r/rC')
ON DUPLICATE KEY UPDATE
  name = VALUES(name),
  password_hash = VALUES(password_hash);

-- Default invoice term (insert only if not present)
INSERT INTO terms (name, type, body, is_default)
SELECT 'Default Invoice T&C','invoice','Payment due within 14 days unless otherwise agreed. Late fees may apply.',1
FROM DUAL
WHERE NOT EXISTS (
  SELECT 1 FROM terms t WHERE t.name='Default Invoice T&C' AND t.type='invoice'
);

-- Default charter term (insert only if not present)
INSERT INTO terms (name, type, body, is_default)
SELECT 'Default Charter T&C','charter','Scope and objectives agreed by stakeholders. Changes require formal approval.',1
FROM DUAL
WHERE NOT EXISTS (
  SELECT 1 FROM terms t WHERE t.name='Default Charter T&C' AND t.type='charter'
);

-- Default payment method (insert only if not present)
INSERT INTO payment_methods (label, details, is_default)
SELECT 'Bank Transfer (Meezan)','Account #: 000000000 | IBAN: PK00XXXX0000000000000000',1
FROM DUAL
WHERE NOT EXISTS (
  SELECT 1 FROM payment_methods p WHERE p.label='Bank Transfer (Meezan)'
);

COMMIT;
