<?php
session_start();
require "db.php";

/* Allowed courses (whitelist) */
$courses = [
    'Computer Science',
    'Information Technology',
    'Business',
    'Engineering'
];

/* Generate CSRF token */
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = "";

/* Handle form submission */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* CSRF validation */
    if (
        empty($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die("Invalid CSRF token");
    }

    /* Sanitize inputs */
    $name   = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS));
    $email  = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $course = trim(filter_input(INPUT_POST, 'course', FILTER_SANITIZE_SPECIAL_CHARS));

    /* Validation */
    if ($name === '' || $email === '' || $course === '') {
        $error = "All fields are required.";
    } 
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    }
    elseif (!in_array($course, $courses, true)) {
        $error = "Invalid course selected.";
    }

    /* Insert if no errors */
    if ($error === "") {
        $sql = "INSERT INTO students (name, email, course)
                VALUES (:name, :email, :course)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':name'   => $name,
            ':email'  => $email,
            ':course' => $course
        ]);

        header("Location: index.php?success=1");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-5">

<div class="card shadow">
<div class="card-header bg-primary text-white text-center">
    <h4>Add Student</h4>
</div>

<div class="card-body">

<?php if ($error): ?>
<div class="alert alert-danger">
    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
</div>
<?php endif; ?>

<form method="POST" novalidate>
<input type="hidden" name="csrf_token"
       value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

<div class="mb-3">
<label class="form-label">Name</label>
<input type="text" name="name" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Course</label>
<select name="course" class="form-select" required>
<option value="">Select course</option>
<?php foreach ($courses as $c): ?>
<option value="<?= htmlspecialchars($c, ENT_QUOTES, 'UTF-8') ?>">
    <?= htmlspecialchars($c, ENT_QUOTES, 'UTF-8') ?>
</option>
<?php endforeach; ?>
</select>
</div>

<div class="d-grid">
<button type="submit" name="submit" class="btn btn-primary">
    Save
</button>
</div>

</form>
</div>

<div class="card-footer text-center">
<a href="index.php">← Back</a>
</div>

</div>
</div>
</div>
</div>

</body>
</html>
