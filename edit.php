<?php
require_once "config/db.php";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(400);
    exit("Invalid employee ID.");
}

$stmt = $pdo->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->execute([$id]);
$employee = $stmt->fetch();
if (!$employee) {
    http_response_code(404);
    exit("Employee not found.");
}

$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $department = trim($_POST["department"] ?? "");

    if ($name === "") $errors[] = "Name is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Enter a valid email address.";

    if (!$errors) {
        $update = $pdo->prepare("UPDATE employees SET name=?, email=?, phone=?, department=? WHERE id=?");
        $update->execute([$name, $email, $phone, $department, $id]);
        header("Location: index.php?message=" . urlencode("Employee updated successfully."));
        exit;
    }
    $employee = array_merge($employee, compact("name", "email", "phone", "department"));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="./style.css" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee</title>
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <div class="container narrow">
        <a class="back" href="index.php">← Back to employees</a>
        <div class="panel">
            <h1>Edit Employee</h1>
            <?php foreach ($errors as $error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endforeach; ?>
            <form method="POST">
                <label>Full Name</label><input type="text" name="name" value="<?= htmlspecialchars($employee['name']) ?>" required>
                <label>Email</label><input type="email" name="email" value="<?= htmlspecialchars($employee['email']) ?>" required>
                <label>Phone</label><input type="text" name="phone" value="<?= htmlspecialchars($employee['phone'] ?? '') ?>">
                <label>Department</label><input type="text" name="department" value="<?= htmlspecialchars($employee['department'] ?? '') ?>">
                <button class="btn" type="submit">Update Employee</button>
            </form>
        </div>
    </div>
</body>

</html>