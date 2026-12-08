-- Haven Brook: demo accounts (demo-only, not real or personal accounts)
-- Password for both accounts: Demo1234!
-- Safe to run more than once: existing demo accounts are updated, not duplicated.

INSERT INTO users (name, email, password, role) VALUES
('Demo User',  'user@haven-brook.test',  '$2y$10$0NsZSIYl2mCEpc6GZEijnOdrz.ZnKyEGO1dxvDDSH859y.nRKbQca', 'user'),
('Demo Admin', 'admin@haven-brook.test', '$2y$10$0NsZSIYl2mCEpc6GZEijnOdrz.ZnKyEGO1dxvDDSH859y.nRKbQca', 'admin')
ON DUPLICATE KEY UPDATE
  name = VALUES(name),
  password = VALUES(password),
  role = VALUES(role);
