<?php

session_start();

include "connection.php";

$message = "";
$messageType = "";

if (isset($_POST['signup'])) {

    $uname = trim($_POST['uname']);
    $email = trim($_POST['email']);
    $cno = trim($_POST['cno']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

   
    if ($uname == "" || $email == "" || $cno == "" || $password == "") {

        $message = "Please fill all fields.";
        $messageType = "danger";

    } 
   
    elseif ($password != $confirm_password) {

        $message = "Password and Confirm Password do not match.";
        $messageType = "danger";

    } 
    else {

    
        $checkQuery = "SELECT uid FROM user WHERE email = ?";

        $checkStmt = mysqli_prepare($conn, $checkQuery);

        mysqli_stmt_bind_param($checkStmt, "s", $email);

        mysqli_stmt_execute($checkStmt);

        $checkResult = mysqli_stmt_get_result($checkStmt);

        if (mysqli_num_rows($checkResult) > 0) {

            $message = "Email already registered.";
            $messageType = "danger";

        } 
        else {

        
            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

   
            $query = "INSERT INTO user 
                      (uname, email, cno, password)
                      VALUES (?, ?, ?, ?)";

            $stmt = mysqli_prepare($conn, $query);

            mysqli_stmt_bind_param(
                $stmt,
                "ssss",
                $uname,
                $email,
                $cno,
                $hashedPassword
            );

            if (mysqli_stmt_execute($stmt)) {

                $message = "Registration successful!";
                $messageType = "success";

                
                $_POST = [];

            } 
            else {

                $message = "Registration failed: " . mysqli_error($conn);
                $messageType = "danger";
            }

            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($checkStmt);
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Sign Up - Expense Tracker</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>

        body {
            margin: 0;
            background: #E3F2FD;
            font-family: Arial, sans-serif;
        }

        .signup-container {
            min-height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .signup-card {
            width: 420px;

            background: white;

            border-radius: 10px;

            overflow: hidden;

            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }

        .signup-header {
            background: #525EA7;

            color: white;

            text-align: center;

            padding: 18px;
        }

        .signup-header h3 {
            margin: 0;
        }

        .signup-body {
            padding: 25px;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
        }

        .form-control {
            height: 40px;
        }

        .signup-btn {
            width: 100%;

            background: #525EA7;

            color: white;

            border: none;

            padding: 10px;

            border-radius: 5px;

            font-weight: 600;
        }

        .signup-btn:hover {
            background: #414b8d;
            color: white;
        }

        .login-link {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        .login-link a {
            color: #525EA7;
            font-weight: 600;
            text-decoration: none;
        }

    </style>

</head>

<body>

<div class="signup-container">

    <div class="signup-card">

        <div class="signup-header">

            <h3>
                Create Account
            </h3>

        </div>

        <div class="signup-body">

            <?php if ($message != "") { ?>

                <div class="alert alert-<?php echo $messageType; ?>">

                    <?php echo htmlspecialchars($message); ?>

                </div>

            <?php } ?>


            <form method="POST">


                <div class="mb-3">

                    <label class="form-label">
                        Full Name
                    </label>

                    <input
                        type="text"
                        name="uname"
                        class="form-control"
                        placeholder="Enter your name"
                        required>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter your email"
                        required>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Contact Number
                    </label>

                    <input
                        type="text"
                        name="cno"
                        class="form-control"
                        placeholder="Enter contact number"
                        maxlength="10"
                        required>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter password"
                        required>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        name="confirm_password"
                        class="form-control"
                        placeholder="Confirm password"
                        required>

                </div>


                <button
                    type="submit"
                    name="signup"
                    class="signup-btn">

                    Sign Up

                </button>


            </form>


            <div class="login-link">

                Already have an account?

                <a href="UserLogin.php">
                    Login
                </a>

            </div>

        </div>

    </div>

</div>

</body>

</html>