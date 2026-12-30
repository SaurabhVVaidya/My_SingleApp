<?php
require_once "config/db.php";
$stmt = $pdo->query("SELECT * FROM employees ORDER BY id DESC");
$employees = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="./style.css" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management - PHP CRUD</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <header>
        <div><h1>Employee Management</h1><p>PHP + MySQL CRUD Application</p></div>
        <a class="btn" href="create.php">+ Add Employee</a>
    </header>

    <?php if (isset($_GET['message'])): ?>
        <div class="success"><?= htmlspecialchars($_GET['message']) ?></div>
    <?php endif; ?>

    <div class="panel">
        <h2>Employee List</h2>
        <?php if (!$employees): ?>
            <p class="empty">No employees found. Click “Add Employee” to create one.</p>
        <?php else: ?>
        <div class="table-wrap">
        <table>
            <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Department</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($employees as $employee): ?>
                <tr>
                    <td><?= (int)$employee['id'] ?></td>
                    <td><?= htmlspecialchars($employee['name']) ?></td>
                    <td><?= htmlspecialchars($employee['email']) ?></td>
                    <td><?= htmlspecialchars($employee['phone'] ?? '') ?></td>
                    <td><?= htmlspecialchars($employee['department'] ?? '') ?></td>
                    <td class="actions">
                        <a class="edit" href="edit.php?id=<?= (int)$employee['id'] ?>">Edit</a>
                        <form action="delete.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this employee?');">
                            <input type="hidden" name="id" value="<?= (int)$employee['id'] ?>">
                            <button class="delete" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
