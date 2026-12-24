-- Import this AFTER restaurant_management.sql, while restaurant_management is selected.
CREATE TABLE IF NOT EXISTS nayem_people (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    id_number VARCHAR(50) NOT NULL UNIQUE,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(254) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    website VARCHAR(255) NOT NULL DEFAULT '',
    comment VARCHAR(500) NOT NULL DEFAULT '',
    gender VARCHAR(10) NOT NULL,
    photo VARCHAR(100) NOT NULL DEFAULT '',
    role VARCHAR(10) NOT NULL DEFAULT 'customer'
);

CREATE TABLE IF NOT EXISTS nayem_contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    account_id INT NOT NULL,
    name VARCHAR(400) NOT NULL,
    customer_id CHAR(8) NOT NULL,
    email VARCHAR(254) NOT NULL,
    phone VARCHAR(14) NOT NULL,
    gender VARCHAR(10) NOT NULL,
    message VARCHAR(500) NOT NULL,
    terms TINYINT NOT NULL,
    website VARCHAR(255) NOT NULL DEFAULT '',
    photo VARCHAR(100) NOT NULL DEFAULT ''
);

-- Local demonstration account. Re-importing this add-on SQL resets the demo admin password to Admin@123.
INSERT INTO nayem_people (name, id_number, username, email, password_hash, gender, role)
VALUES ('Administrator', 'ADMIN-001', 'admin', 'admin@example.com',
    '$2y$12$ZF8eOcgkOOV.Yi/qFJj1zOlIMNKHqTdfef2FjhWb0H5EsFgpORgyK', 'other', 'admin')
ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash), role = VALUES(role);
