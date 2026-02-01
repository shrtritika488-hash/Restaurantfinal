<?php
// public/admin/manage_users.php
require_once '../../config/db.php';
require_once '../../includes/functions.php';

require_login();
require_admin();

$success = '';
$error = '';

// Handle User Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf_token($_POST['csrf_token'])) {
        $error = 'Invalid CSRF token.';
    } else {
        // Create User
        if (isset($_POST['create_user'])) {
            $username = trim($_POST['username']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $role = $_POST['role'];

            // Only super admins can create admin or super_admin accounts
            if (($role === 'admin' || $role === 'super_admin') && !is_super_admin()) {
                $error = 'Only super admins can create admin accounts.';
            } else {

            // Check if user exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            if ($stmt->fetch()) {
                $error = 'Username or email already exists.';
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
                if ($stmt->execute([$username, $email, $hashed_password, $role])) {
                    $success = 'User created successfully.';
                } else {
                    $error = 'Failed to create user.';
                }
            }
            }
        }

        // Update User Role
        if (isset($_POST['update_role'])) {
            $user_id = $_POST['user_id'];
            $new_role = $_POST['role'];

            // Only super admins can promote users to admin or super_admin
            if (($new_role === 'admin' || $new_role === 'super_admin') && !is_super_admin()) {
                $error = 'Only super admins can create admin accounts.';
            } else {

            // Prevent admin from demoting themselves
            if ($user_id == $_SESSION['user_id'] && $new_role !== 'admin') {
                $error = 'You cannot demote yourself from admin.';
            } else {
                $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
                if ($stmt->execute([$new_role, $user_id])) {
                    $success = 'User role updated successfully.';
                } else {
                    $error = 'Failed to update user role.';
                }
            }
            }
        }

        // Delete User
        if (isset($_POST['delete_user'])) {
            $user_id = $_POST['user_id'];

            // Prevent admin from deleting themselves
            if ($user_id == $_SESSION['user_id']) {
                $error = 'You cannot delete your own account.';
            } else {
                $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                if ($stmt->execute([$user_id])) {
                    $success = 'User deleted successfully.';
                } else {
                    $error = 'Failed to delete user.';
                }
            }
        }
    }
}

// Fetch All Users
$stmt = $pdo->query("SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();

include '../../includes/header.php';
?>

<div class="admin-container">
    <h1>Manage Users</h1>

    <?php if ($success): ?>
        <p class="success">
            <?= escape($success) ?>
        </p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p class="error">
            <?= escape($error) ?>
        </p>
    <?php endif; ?>

    <!-- Create New User Form -->
    <div class="create-user-section">
        <h2>Create New User</h2>
        <form method="POST" class="user-form">
            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label>Role</label>
                <select name="role" required>
                    <option value="user">User</option>
                    <?php if (is_super_admin()): ?>
                        <option value="admin">Admin</option>
                        <option value="super_admin">Super Admin</option>
                    <?php endif; ?>
                </select>
            </div>

            <button type="submit" name="create_user" class="btn">Create User</button>
        </form>
    </div>

    <!-- Users Table -->
    <h2>All Users</h2>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td>#
                        <?= $user['id'] ?>
                    </td>
                    <td>
                        <?= escape($user['username']) ?>
                    </td>
                    <td>
                        <?= escape($user['email']) ?>
                    </td>
                    <td>
                        <form method="POST" class="inline-form">
                            <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                            <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                            <select name="role" onchange="this.form.submit()" <?= $user['id'] == $_SESSION['user_id'] ? 'disabled' : '' ?>>
                                <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>User</option>
                                <?php if (is_super_admin()): ?>
                                    <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                                    <option value="super_admin" <?= $user['role'] == 'super_admin' ? 'selected' : '' ?>>Super Admin</option>
                                <?php elseif (is_admin()): ?>
                                    <?php if ($user['role'] == 'admin' || $user['role'] == 'super_admin'): ?>
                                        <option value="<?= $user['role'] ?>" selected disabled><?= ucfirst(str_replace('_', ' ', $user['role'])) ?></option>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </select>
                            <input type="hidden" name="update_role" value="1">
                        </form>
                    </td>
                    <td>
                        <?= date('Y-m-d', strtotime($user['created_at'])) ?>
                    </td>
                    <td>
                        <?php if ($user['id'] != $_SESSION['user_id']): ?>
                            <form method="POST" class="inline-form"
                                onsubmit="return confirm('Are you sure you want to delete this user?');">
                                <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                <button type="submit" name="delete_user" class="btn-delete">Delete</button>
                            </form>
                        <?php else: ?>
                            <span class="text-muted">(You)</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../../includes/footer.php'; ?>