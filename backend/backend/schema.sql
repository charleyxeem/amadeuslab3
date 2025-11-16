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

