<?php
require_once "config/db.php";
$errors = [];
$name = $email = $phone = $department = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $department = trim($_POST["department"] ?? "");

    if ($name === "") $errors[] = "Name is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email address.";

    if (!$errors) {
        $stmt = $pdo->prepare("INSERT INTO employees (name, email, phone, department) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $department]);
        header("Location: index.php?message=" . urlencode("Employee added successfully."));
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Add Employee</title><link rel="stylesheet" href="assets/style.css"></head>
<body><div class="container narrow">
<a class="back" href="index.php">← Back to employees</a>
<div class="panel"><h1>Add Employee</h1>
<?php foreach ($errors as $error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endforeach; ?>
<form method="POST">
    <label>Full Name</label><input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required>
    <label>Email</label><input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
    <label>Phone</label><input type="text" name="phone" value="<?= htmlspecialchars($phone) ?>">
    <label>Department</label><input type="text" name="department" value="<?= htmlspecialchars($department) ?>">
    <button class="btn" type="submit">Save Employee</button>
</form></div></div></body></html>
