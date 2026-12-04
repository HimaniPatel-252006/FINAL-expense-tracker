<?php

session_start();

include "connection.php";

$error = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

   
    if (empty($email) || empty($password)) {

        $error = "Please enter email and password.";

    } else {

       
        $query = "SELECT * FROM `user` WHERE email = ?";

        $stmt = mysqli_prepare($conn, $query);

        mysqli_stmt_bind_param($stmt, "s", $email);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);


        if (mysqli_num_rows($result) == 1) {

            $user = mysqli_fetch_assoc($result);

      
            if (password_verify($password, $user['password'])) {

              
                $_SESSION['uid'] = $user['uid'];
                $_SESSION['user_name'] = $user['uname'];
                $_SESSION['email'] = $user['email'];

        
                header("Location: Dashboard.php");
                exit();

            } else {

                $error = "Invalid password.";

            }

        } else {

            $error = "Email not registered.";

        }

        mysqli_stmt_close($stmt);
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Login - Expense Tracker</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>

        body {
            background-color: #f5f7fb;
        }

        .login-container {
            min-height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            width: 450px;

            background-color: white;

            border: 1px solid #ddd;

            border-radius: 15px;

            padding: 40px;

            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .title {
            color: #2161ad;

            font-size: 40px;

            font-weight: bold;

            text-align: center;

            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;

            color: #666;

            margin-bottom: 30px;
        }

        .form-label {
            font-weight: 500;
        }

        .btn-login {
            background-color: #2161ad;

            color: white;

            border: none;

            width: 100%;

            padding: 12px;

            border-radius: 6px;

            font-size: 17px;
        }

        .btn-login:hover {
            background-color: #174d8c;

            color: white;
        }

        .signup-link {
            text-align: center;

            margin-top: 20px;

            color: #666;
        }

        .signup-link a {
            color: #2161ad;

            text-decoration: none;

            font-weight: 600;
        }

    </style>

</head>


<body>

<div class="login-container">

    <div class="login-card">

        <h1 class="title">
            Expense Tracker
        </h1>

        <p class="subtitle">
            Login to manage your expenses
        </p>




        <?php if ($error != "") { ?>

            <div class="alert alert-danger">
                <?php echo $error; ?>
            </div>

        <?php } ?>




        <form method="POST">


 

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


        

            <div class="mb-4">

                <label class="form-label">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter your password"
                    required>

            </div>


          

            <button
                type="submit"
                name="login"
                class="btn-login">

                Login

            </button>

        </form>



        <div class="signup-link">

            Don't have an account?

            <a href="Signup.php">
                Sign Up
            </a>

        </div>

    </div>

</div>


</body>

</html>