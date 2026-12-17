<?php
include "database/db.php";
$errors = [];
$name = "";
$email = "";
$role = "student";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $cpassword = $_POST["cpassword"] ?? "";
    $role = $_POST["role"] ?? "";

    if ($name === "") {
        $errors[] = "Name is required";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address";
    }

    if (!in_array($role, ["student", "admin"], true)) {
        $errors[] = "Please select a role (Student or Admin)";
    }

    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long";
    }

    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Password must contain at least 1 uppercase letter";
    }

    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "Password must contain at least 1 lowercase letter";
    }

    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Password must contain at least 1 digit";
    }

    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        $errors[] = "Password must contain at least 1 special character";
    }

    if ($password !== $cpassword) {
        $errors[] = "Passwords do not match";
    }

    
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = "Email is already registered";
            $stmt->close();
        } else {
            $stmt->close();

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $hash, $role);

            if ($stmt->execute()) {
                $stmt->close();
                header("Location: login.php");
                exit;
            } else {
                $errors[] = "Something went wrong. Please try again";
                $stmt->close();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>

    
    

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assert/css/style.css?v=<?= filemtime('assert/css/style.css') ?>">
</head>
<body class="bg-black" data-bs-theme="dark">

    <div class="container-fluid d-flex align-items-center min-vh-100 py-4">
        <div class="row justify-content-center w-100">
            <div class="col-12 col-md-8 col-lg-4">

              
                <a href="dashboard.php" class="d-flex align-items-center justify-content-center text-decoration-none mb-4">
                    <img src="assert/img/logo.png" alt="Logo" width="50" height="50"
                         class="rounded-circle object-fit-cover me-2">
                    <span class="fw-bold fs-4 auth-title">Solar System</span>
                </a>

                <div class="card auth-card bg-black rounded-4">
                    <div class="card-body p-4">

                        <h1 class="text-center fw-bold fs-2 auth-title mb-4">Signup</h1>

                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <?php foreach ($errors as $error): ?>
                                    <p class="mb-0"><?= htmlspecialchars($error) ?></p>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" novalidate>
                            <div class="mb-3">
                                <label for="name" class="form-label text-uppercase">Name</label>
                                <input type="text" id="name" name="name" class="form-control" placeholder="abc" value="<?= htmlspecialchars($name) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label text-uppercase">Email</label>
                                <input type="email" id="email" name="email" class="form-control" placeholder="abc@gmail.com" value="<?= htmlspecialchars($email) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="role" class="form-label text-uppercase">Role</label>
                                <select id="role" name="role" class="form-select" required>
                                    <option value="student" <?= $role === "student" ? "selected" : "" ?>>Student</option>
                                    <option value="admin" <?= $role === "admin" ? "selected" : "" ?>>Admin</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label text-uppercase">Password</label>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Abc123**" minlength="8" required>
                            </div>

                            <div class="mb-4">
                                <label for="cpassword" class="form-label text-uppercase">Confirm Password</label>
                                <input type="password" id="cpassword" name="cpassword" class="form-control" placeholder="Abc123**" minlength="8" required>
                            </div>

                            <button type="submit" name="submit" class="btn btn-logout w-100 text-uppercase fw-bold">Signup</button>
                        </form>

                        <p class="text-center text-secondary mt-3 mb-0">
                            Already have an account? <a href="login.php">Login</a>
                        </p>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>