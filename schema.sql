-- Cloudflare D1 (SQLite) Schema for Computer and Mobile Repair Shop Management System (RSMS)
PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS client_list (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  firstname TEXT NOT NULL,
  middlename TEXT DEFAULT '',
  lastname TEXT NOT NULL,
  contact TEXT NOT NULL,
  email TEXT NOT NULL,
  address TEXT NOT NULL,
  delete_flag INTEGER NOT NULL DEFAULT 0 CHECK (delete_flag IN (0, 1)),
  date_created TEXT NOT NULL DEFAULT (datetime('now')),
  date_updated TEXT DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS message_list (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  fullname TEXT NOT NULL,
  contact TEXT NOT NULL,
  email TEXT NOT NULL,
  message TEXT NOT NULL,
  status INTEGER NOT NULL DEFAULT 0 CHECK (status IN (0, 1)),
  date_created TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE IF NOT EXISTS service_list (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  service TEXT NOT NULL,
  description TEXT NOT NULL,
  cost REAL NOT NULL DEFAULT 0 CHECK (cost >= 0),
  delete_flag INTEGER NOT NULL DEFAULT 0 CHECK (delete_flag IN (0, 1)),
  date_created TEXT NOT NULL DEFAULT (datetime('now')),
  date_updated TEXT DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS repair_list (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  code TEXT NOT NULL UNIQUE,
  client_id INTEGER NOT NULL,
  remarks TEXT DEFAULT '',
  total_amount REAL NOT NULL DEFAULT 0 CHECK (total_amount >= 0),
  payment_status INTEGER NOT NULL DEFAULT 0 CHECK (payment_status IN (0, 1)),
  status INTEGER NOT NULL DEFAULT 0 CHECK (status IN (0, 1, 2, 3, 4, 5)),
  date_created TEXT NOT NULL DEFAULT (datetime('now')),
  date_updated TEXT DEFAULT NULL,
  FOREIGN KEY (client_id) REFERENCES client_list (id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS repair_materials (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  repair_id INTEGER NOT NULL,
  material TEXT NOT NULL,
  cost REAL NOT NULL DEFAULT 0 CHECK (cost >= 0),
  FOREIGN KEY (repair_id) REFERENCES repair_list (id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS repair_services (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  repair_id INTEGER NOT NULL,
  service_id INTEGER NOT NULL,
  fee REAL NOT NULL DEFAULT 0 CHECK (fee >= 0),
  status INTEGER NOT NULL DEFAULT 0 CHECK (status IN (0, 1)),
  FOREIGN KEY (repair_id) REFERENCES repair_list (id) ON DELETE CASCADE,
  FOREIGN KEY (service_id) REFERENCES service_list (id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS system_info (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  meta_field TEXT NOT NULL UNIQUE,
  meta_value TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  firstname TEXT NOT NULL,
  middlename TEXT DEFAULT '',
  lastname TEXT NOT NULL,
  username TEXT NOT NULL UNIQUE,
  password TEXT NOT NULL,
  avatar TEXT DEFAULT NULL,
  last_login TEXT DEFAULT NULL,
  type INTEGER NOT NULL DEFAULT 2 CHECK (type IN (1, 2)),
  status INTEGER NOT NULL DEFAULT 1 CHECK (status IN (0, 1)),
  date_added TEXT NOT NULL DEFAULT (datetime('now')),
  date_updated TEXT DEFAULT NULL
);

CREATE INDEX IF NOT EXISTS idx_client_list_delete_flag ON client_list (delete_flag);
CREATE INDEX IF NOT EXISTS idx_client_list_email ON client_list (email);
CREATE INDEX IF NOT EXISTS idx_service_list_delete_flag ON service_list (delete_flag);
CREATE INDEX IF NOT EXISTS idx_repair_list_client_id ON repair_list (client_id);
CREATE INDEX IF NOT EXISTS idx_repair_list_status ON repair_list (status);
CREATE INDEX IF NOT EXISTS idx_repair_list_date_created ON repair_list (date_created);
CREATE INDEX IF NOT EXISTS idx_repair_materials_repair_id ON repair_materials (repair_id);
CREATE INDEX IF NOT EXISTS idx_repair_services_repair_id ON repair_services (repair_id);
CREATE INDEX IF NOT EXISTS idx_repair_services_service_id ON repair_services (service_id);
CREATE INDEX IF NOT EXISTS idx_message_list_status ON message_list (status);
CREATE INDEX IF NOT EXISTS idx_message_list_date_created ON message_list (date_created);

-- Seed Data (Current 2026+ dates and bcrypt password hashes)
INSERT OR IGNORE INTO client_list (id, firstname, middlename, lastname, contact, email, address, delete_flag, date_created, date_updated) VALUES
  (1, 'John', 'D', 'Smith', '09123456789', 'jsmith@sample.com', 'Block 6, Lot 23, Here City, Anywhere 2306', 0, '2026-12-27 10:10:55', NULL),
  (2, 'Claire', 'C', 'Blake', '09178882233', 'cblake@sample.com', '124 Tech Park Ave, Metro District 2308', 0, '2026-12-28 10:33:18', NULL);

INSERT OR IGNORE INTO message_list (id, fullname, contact, email, message, status, date_created) VALUES
  (1, 'John Smith', '09123456789', 'jsmith@sample.com', 'Hi, I would like to inquire about motherboard diagnostics and SSD upgrade turnaround time.', 1, '2026-12-29 11:05:00'),
  (2, 'Aria Patel', '09981234567', 'aria.patel@sample.com', 'Do you replace OLED screens for flagship smartphones with same-day pickup?', 0, '2026-12-30 09:20:00');

INSERT OR IGNORE INTO service_list (id, service, description, cost, delete_flag, date_created, date_updated) VALUES
  (1, 'Hardware Cleaning', 'Deep internal dust removal, fan servicing, and thermal paste replacement for laptops and desktops.', 350.00, 0, '2026-12-27 09:39:51', NULL),
  (2, 'Mobile Reformatting', 'Full factory reset, backup assistance, and OS optimization for Android and iOS devices.', 250.00, 0, '2026-12-27 09:40:21', NULL),
  (3, 'Mobile Reprogram', 'Firmware flashing, bootloader recovery, and system software repair for mobile phones.', 450.00, 0, '2026-12-27 09:40:41', NULL),
  (4, 'OS Installation', 'Clean installation and driver setup for licensed Windows or Linux operating systems.', 1200.00, 0, '2026-12-27 09:50:26', NULL),
  (5, 'Screen & Battery Replacement', 'Precision display panel and battery replacement with post-repair diagnostic testing.', 1800.00, 0, '2026-12-28 11:15:00', NULL);

INSERT OR IGNORE INTO repair_list (id, code, client_id, remarks, total_amount, payment_status, status, date_created, date_updated) VALUES
  (1, 'RSMS-2026120001', 1, 'Completed deep hardware cleaning, OS installation, and NVMe thermal pad replacement. Ready for final stress check.', 3400.00, 1, 3, '2026-12-28 14:37:53', '2026-12-30 10:02:39'),
  (2, 'RSMS-2026120002', 2, 'Smartphone screen assembly replacement in progress; awaiting calibration check.', 2250.00, 0, 2, '2026-12-29 15:10:00', '2026-12-30 09:45:00');

INSERT OR IGNORE INTO repair_materials (id, repair_id, material, cost) VALUES
  (1, 1, 'Thermal Pad & Paste Kit', 1850.00),
  (2, 2, 'OLED Display Adhesive & Seal', 450.00);

INSERT OR IGNORE INTO repair_services (id, repair_id, service_id, fee, status) VALUES
  (1, 1, 1, 350.00, 1),
  (2, 1, 4, 1200.00, 1),
  (3, 2, 5, 1800.00, 0);

INSERT OR IGNORE INTO system_info (meta_field, meta_value) VALUES
  ('name', 'Computer and Mobile Repair Shop Management System'),
  ('short_name', 'RSMS'),
  ('logo', 'uploads/logo-default.png'),
  ('user_avatar', 'uploads/user_avatar.png'),
  ('cover', 'uploads/cover-default.png'),
  ('email', 'info@digirepairs.com'),
  ('contact', '+1 (555) 234-5678 / 7894-5632'),
  ('from_time', '09:00'),
  ('to_time', '20:00'),
  ('address', 'XYZ Tech Avenue, Suite 204, Metro City');

INSERT OR IGNORE INTO users (id, firstname, middlename, lastname, username, password, avatar, last_login, type, status, date_added, date_updated) VALUES
  (1, 'Administrator', '', 'Admin', 'admin', '$2y$10$/a/uqQhPF8S7AxUTD8d8z.h3byJki5cvbhvZjBy761wO/iD2O0EDu', 'uploads/avatar-1.png', NULL, 1, 1, '2026-12-27 08:00:00', '2026-12-30 08:00:00'),
  (2, 'Claire', '', 'Blake', 'cblake', '$2y$10$xIwShZMuBc0JLQGZq0CU.uW30dTZhLOmDhBI6lU2yu4kg/V9FshVi', 'uploads/avatar-2.png', NULL, 2, 1, '2026-12-28 09:00:00', '2026-12-30 08:00:00');
