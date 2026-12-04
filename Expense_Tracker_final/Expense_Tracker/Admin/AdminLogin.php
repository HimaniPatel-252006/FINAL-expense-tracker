<?php
session_start();
require "connection.php";
$errors = [];
$email = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    if (empty($email)) {
        $errors["email"] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Please enter a valid email address.";
    }
    if (empty($password)) {
        $errors["password"] = "Password is required.";
    }
    if (empty($errors)) {
        $sql = "SELECT * FROM admin WHERE email = '$email' LIMIT 1";
        $result = mysqli_query($conn, $sql);
        if (!$result) {
            $errors["login"] = "Database error: " . mysqli_error($conn);
        } else {
            $admin = mysqli_fetch_assoc($result);
            if ($admin) {
                if ($password === $admin["password"])//admin na enter karela password ne db sathe compare kare
                {
                    $_SESSION["admin_logged_in"] = true;
                    $_SESSION["admin_uid"] = $admin["uid"];
                    $_SESSION["admin_name"] = $admin["uname"];
                    $_SESSION["admin_email"] = $admin["email"];
                    $_SESSION["admin_cno"] = $admin["cno"];
                    header("Location: AdminDashboard.php");
                    exit();
                } else {
                    $errors["login"] = "Incorrect email or password.";
                }
            } else {
                $errors["login"] = "Incorrect email or password.";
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
    <title>Admin Login - Expense Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background-color: #f5f7fb;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }
        .login-card {
            background-color: #ffffff;
            border: 1px solid #e5e5e5;
            border-radius: 10px;
            overflow: hidden;
            box-shadow:
                0 4px 15px
                rgba(0, 0, 0, 0.08);
        }
        .login-header {
            color: white;
            text-align: center;
            padding: 20px;
        }
        .login-header h3 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .login-body {
            padding: 30px;
        }
        .form-label {
            color: #333;
            font-weight: 500;
            margin-bottom: 7px;
        }
        .form-control {
            height: 45px;
            border: 1px solid #d5d5d5;
            border-radius: 6px;
        }
        .form-control:focus {
            border-color: #1557a6;
            box-shadow:
                0 0 0 0.15rem
                rgba(21, 87, 166, 0.15);
        }
        .login-btn {
            width: 100%;
            height: 45px;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 16px;
            font-weight: 500;
        }
        .error-message {
            color: #dc3545;
            font-size: 14px;
            margin-top: 5px;
        }
        .login-error {
            background-color: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
        }
        .register-text {
            text-align: center;
            margin-top: 20px;
            color: #777;
            font-size: 14px;
        }
        .register-text a {
            color: #1557a6;
            text-decoration: none;
            font-weight: 500;
        }
        .register-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="login-container">
    <div class="login-card">
        <div class="login-header bg-primary">
            <h3>
                Admin Login
            </h3>
        </div>    
        <div class="login-body">
           <?php
                if (isset($errors["login"])) {
                    echo "<div class='login-error'>";
                    echo $errors["login"];
                    echo "</div>";
                }
            ?>
            <form method="POST" action="AdminLogin.php">
                <div class="mb-3">
                    <label for="email" class="form-label">
                        Email
                    </label>
                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        
                    >
                    <?php
                        if (isset($errors["email"])) {
                            echo "<div class='error-message'>";
                            echo $errors["email"];
                            echo "</div>";
                        }
                    ?>
                </div>       
                <div class="mb-3">
                    <label for="password" class="form-label">
                        Password
                    </label>
                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                    >
                    <?php
                        if (isset($errors["password"])) {
                            echo "<div class='error-message'>";
                            echo $errors["password"];
                            echo "</div>";
                        }
                    ?>
                </div>
                <div class="d-grid">
                    <input
                        type="submit"
                        class="btn btn-primary login-btn"
                        value="Admin Login"
                        name="login"
                    >
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>