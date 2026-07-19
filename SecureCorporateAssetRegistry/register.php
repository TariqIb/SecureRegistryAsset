<?php
require 'config.php';

$error = '';
$success = '';

// PASSWORD STRENGTH VALIDATION FUNCTION
function isStrongPassword($password) {
    // 1. Minimum 8 characters
    if (strlen($password) < 8) return false;
    // 2. At least one Uppercase letter
    if (!preg_match('/[A-Z]/', $password)) return false;
    // 3. At least one Lowercase letter
    if (!preg_match('/[a-z]/', $password)) return false;
    // 4. At least one Number
    if (!preg_match('/[0-9]/', $password)) return false;
    // 5. At least one Special Character (!@#$%^&*)
    if (!preg_match('/[\W_]/', $password)) return false;

    return true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Protection
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("CSRF Token Validation Failed");
    }

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // VALIDATION STEPS
    if (empty($username) || empty($password)) {
        $error = "All fields are required.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (!isStrongPassword($password)) {
        // Enforce the Strong Password Policy
        $error = "Password is too weak! It must be at least 8 characters long and include uppercase, lowercase, numbers, and special symbols.";
    } else {
        // Check if Username Exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);
        
        if ($stmt->rowCount() > 0) {
            $error = "Username is already taken.";
        } else {
            // Hash and Insert
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Force role to 'employee' (Least Privilege)
            $sql = "INSERT INTO users (username, password_hash, role) VALUES (?, ?, 'employee')";
            $stmt = $pdo->prepare($sql);
            
            try {
                $stmt->execute([$username, $hashed_password]);
                $success = "Registration successful! You can now <a href='login.php'>login here</a>.";
            } catch (PDOException $e) {
                $error = "Database Error: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register New User</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="height: 100vh;">
    <div class="card shadow p-4" style="width: 450px;">
        <h3 class="text-center mb-4">Create Account</h3>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?= escape($error) ?></div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php else: ?>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                
                <div class="mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                    <div class="form-text text-muted" style="font-size: 0.85em;">
                        Must be 8+ chars, include Uppercase (A-Z), Lowercase (a-z), Number (0-9), and Symbol (!@#$).
                    </div>
                </div>

                <div class="mb-3">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
                
                <button type="submit" class="btn btn-success w-100">Register</button>
            </form>
        <?php endif; ?>
        
        <div class="text-center mt-3">
            <a href="login.php" class="text-decoration-none">Already have an account? Login</a>
        </div>
    </div>
</body>
</html>
