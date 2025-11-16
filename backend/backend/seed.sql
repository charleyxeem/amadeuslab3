-- Admin user (email: admin@site.test, password: admin123)
INSERT INTO admins (name, email, password_hash) VALUES
('Administrator', 'admin@site.test', '$2y$10$e0NR2JrjC5wCFYI8aAkaeeC1vGjufH6G6D/adJzi10BGSAdoo6gW6');

-- Default invoice term
INSERT INTO terms (name,type,body,is_default) VALUES
('Default Invoice T&C','invoice','Payment due within 14 days unless otherwise agreed. Late fees may apply.',1);

-- Default charter term
INSERT INTO terms (name,type,body,is_default) VALUES
('Default Charter T&C','charter','Scope and objectives agreed by stakeholders. Changes require formal approval.',1);

-- Default payment method
INSERT INTO payment_methods (label,details,is_default) VALUES
('Bank Transfer (Meezan)','Account #: 000000000 | IBAN: PK00XXXX0000000000000000',1);

