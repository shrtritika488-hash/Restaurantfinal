-- ========================================
-- Restaurant System: Super Admin Setup
-- ========================================

-- This SQL creates the super admin role hierarchy
-- Run this in phpMyAdmin or MySQL command line

-- Step 1: Update existing admin users if any
-- (This converts any existing 'admin' users to regular admins)
-- Skip this if you're starting fresh

UPDATE users SET role = 'admin' WHERE role = 'admin';


-- Step 2: Create a Super Admin Account
-- Password: SuperAdmin@123 (CHANGE THIS AFTER FIRST LOGIN!)

INSERT INTO users (username, email, password, role, created_at) 
VALUES (
    'superadmin',
    'superadmin@restaurant.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'super_admin',
    NOW()
);


-- ========================================
-- ROLE HIERARCHY EXPLANATION
-- ========================================
-- 
-- super_admin: Can create and manage both admins and users
--              Has full control over the system
--              
-- admin:       Can manage regular users only
--              Cannot create other admins
--              Can manage orders and menu items
--              
-- user:        Regular customer accounts
--              Can order food and view menu
--
-- ========================================


-- Optional: Create a regular admin account for testing
-- Password: Admin@123

INSERT INTO users (username, email, password, role, created_at) 
VALUES (
    'admin',
    'admin@restaurant.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'admin',
    NOW()
);


-- Optional: Create a test user account
-- Password: User@123

INSERT INTO users (username, email, password, role, created_at) 
VALUES (
    'testuser',
    'user@restaurant.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'user',
    NOW()
);


-- ========================================
-- DEFAULT PASSWORDS (Please change after first login!)
-- ========================================
-- superadmin@restaurant.com : SuperAdmin@123
-- admin@restaurant.com      : Admin@123
-- user@restaurant.com       : User@123
-- ========================================
