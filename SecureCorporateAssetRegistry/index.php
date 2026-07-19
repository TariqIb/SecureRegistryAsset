<?php
require 'config.php';

// Enforce Authentication
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Handle New Asset Submission (INSERT)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    // CSRF Check
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        die("CSRF Token Validation Failed");
    }

    $name = $_POST['item_name'];
    $serial = $_POST['serial_number'];
    $value = $_POST['value'];
    $assign = $_POST['assigned_to'];

    // Prepared Statement (SQL Injection Protection)
    $sql = "INSERT INTO assets (item_name, serial_number, value, assigned_to) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    try {
        $stmt->execute([$name, $serial, $value, $assign]);
        $success = "Asset added successfully.";
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Fetch Assets (READ)
$stmt = $pdo->query("SELECT * FROM assets ORDER BY created_at DESC");
$assets = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Secure Asset Registry</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Secure Asset Registry</h1>
        <div>
            <span class="badge bg-secondary me-2">User: <?= escape($_SESSION['username']) ?></span>
            <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
    </div>

    <div class="card mb-5 shadow-sm">
        <div class="card-header bg-primary text-white">Add New Asset</div>
        <div class="card-body">
            <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
            <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
            
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <input type="hidden" name="action" value="add">
                <div class="row">
                    <div class="col-md-3"><input type="text" name="item_name" class="form-control" placeholder="Item Name" required></div>
                    <div class="col-md-3"><input type="text" name="serial_number" class="form-control" placeholder="Serial #" required></div>
                    <div class="col-md-2"><input type="number" step="0.01" name="value" class="form-control" placeholder="Value ($)" required></div>
                    <div class="col-md-3"><input type="text" name="assigned_to" class="form-control" placeholder="Assigned User" required></div>
                    <div class="col-md-1"><button type="submit" class="btn btn-success w-100">Add</button></div>
                </div>
            </form>
        </div>
    </div>

    <table class="table table-bordered table-hover shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Item Name</th>
                <th>Serial Number</th>
                <th>Value</th>
                <th>Assigned To</th>
                <?php if($_SESSION['role'] === 'admin'): ?>
                    <th>Action</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($assets as $row): ?>
            <tr>
                <td><?= escape($row['id']) ?></td>
                <td><?= escape($row['item_name']) ?></td>
                <td><?= escape($row['serial_number']) ?></td>
                <td>$<?= escape($row['value']) ?></td>
                <td><?= escape($row['assigned_to']) ?></td>
                
                <?php if($_SESSION['role'] === 'admin'): ?>
                <td>
                    <form action="delete.php" method="POST" onsubmit="return confirm('Are you sure?');">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
