<?php
session_start();
include "database/db.php";

// 1. Variables
$errors = [];
$email = "";

// 2. Form submit hone par
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Values lena
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // Validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address";
    }

    if ($password === "") {
        $errors[] = "Password is required";
    }

    // 3. Database check (sirf tab jab upar koi error na ho)
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if (!$user) {
            $errors[] = "Email is incorrect";
        } elseif (!password_verify($password, $user["password"])) {
            $errors[] = "Password is incorrect";
        } else {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];
            $_SESSION["role"] = $user["role"];

        
            if ($user["role"] === "admin") {
                header("Location: manage_question.php");
            } else {
                header("Location: quiz.php");
            }
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    
    

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assert/css/style.css?v=<?= filemtime('assert/css/style.css') ?>">
</head>
<body class="bg-black" data-bs-theme="dark">

    <div class="container-fluid d-flex align-items-center min-vh-100 py-4">
        <div class="row justify-content-center w-100">
            <div class="col-12 col-md-8 col-lg-3">

               
                <a href="dashboard.php" class="d-flex align-items-center justify-content-center text-decoration-none mb-4">
                    <img src="assert/img/logo.png" alt="Logo" width="50" height="50"
                         class="rounded-circle object-fit-cover me-2">
                    <span class="fw-bold fs-4 auth-title">Solar System</span>
                </a>

                <div class="card auth-card bg-black rounded-4">
                    <div class="card-body p-4">

                        <h1 class="text-center fw-bold fs-2 auth-title mb-4">Login</h1>

                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <?php foreach ($errors as $error): ?>
                                    <p class="mb-0"><?= htmlspecialchars($error) ?></p>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" novalidate>
                            <div class="mb-3">
                                <label for="email" class="form-label text-uppercase">Email</label>
                                <input type="email" id="email" name="email" class="form-control" placeholder="abc@gmail.com" value="<?= htmlspecialchars($email) ?>" required>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label text-uppercase">Password</label>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Abc123**" required>
                            </div>

                            <button type="submit" name="submit" class="btn btn-logout w-100 text-uppercase fw-bold">Login</button>
                        </form>

                        <p class="text-center text-secondary mt-3 mb-0">
                            Don't have an account? <a href="signup.php">Signup</a>
                        </p>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>