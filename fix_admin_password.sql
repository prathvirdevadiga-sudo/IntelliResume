-- Run this in phpMyAdmin SQL tab to fix admin password
-- Admin email: admin@intelliresume.com
-- Admin password: admin123

-- First check if admin exists
SELECT id, name, email, role FROM users WHERE role = 'admin';

-- Update admin password to admin123
UPDATE users SET password = '$2y$10$TKh8H1.PfunDgP1kxXP5muVOnGNDe3xFNhg.M8oSZxIhMvBahaZYC' WHERE email = 'admin@intelliresume.com';

-- If admin doesn't exist, insert one
INSERT INTO users (name, email, password, role) 
SELECT 'Admin', 'admin@intelliresume.com', '$2y$10$TKh8H1.PfunDgP1kxXP5muVOnGNDe3xFNhg.M8oSZxIhMvBahaZYC', 'admin'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'admin@intelliresume.com');

-- Verify admin account
SELECT id, name, email, role, created_at FROM users WHERE role = 'admin';
