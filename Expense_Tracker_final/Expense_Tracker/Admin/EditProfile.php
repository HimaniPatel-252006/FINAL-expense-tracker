<?php
session_start();

include "connection.php";


// Check user login
if (!isset($_SESSION['uid'])) {
    header("Location: UserLogin.php");
    exit();
}

$uid = $_SESSION['uid'];

$message = "";
$error = "";


// Update Profile
if (isset($_POST['update'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $password = trim($_POST['password']);


    // Validation
    if (empty($name) || empty($email) || empty($mobile)) {

        $error = "Please fill all required fields.";

    } else {

        // If password is entered
        if (!empty($password)) {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $query = "UPDATE `user`
                      SET uname='$name',
                          email='$email',
                          cno='$mobile',
                          password='$hashedPassword'
                      WHERE uid='$uid'";

        } else {

            // Password not entered
            $query = "UPDATE `user`
                      SET uname='$name',
                          email='$email',
                          cno='$mobile'
                      WHERE uid='$uid'";
        }


        // Execute query
        if (mysqli_query($conn, $query)) {

            // Update session
            $_SESSION['user_name'] = $name;
            $_SESSION['email'] = $email;

            $message = "Profile updated successfully.";

        } else {

            $error = "Profile update failed.";
        }
    }
}



// Fetch current user data
$query = "SELECT uid, uname, email, cno
          FROM `user`
          WHERE uid='$uid'";

$result = mysqli_query($conn, $query);

if ($result) {

    $user = mysqli_fetch_assoc($result);

} else {

    $error = "Unable to fetch user data.";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Profile</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>

        body {
            background-color: #E3F2FD;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .form-label {
            font-weight: bold;
        }

    </style>

</head>

<body>

    <?php include 'Includes/ExpensHeader.php'; ?>

    <?php include 'Includes/Navbar.php'; ?>

    <?php include 'Includes/Slidebar.php'; ?>


    <div class="main-content">

        <div class="content-area">

            <div class="row justify-content-center">

                <div class="col-md-6">

                    <div class="card">

                        <div class="card-header text-white"
                             style="background-color:#525EA7">

                            <h3 align="center">Edit Profile</h3>

                        </div>


                        <div class="card-body"
                             style="background-color:#90CAF9">


                           

                            <?php if ($message != "") { ?>

                                <div class="alert alert-success">
                                    <?php echo $message; ?>
                                </div>

                            <?php } ?>



                            <?php if ($error != "") { ?>

                                <div class="alert alert-danger">
                                    <?php echo $error; ?>
                                </div>

                            <?php } ?>


                            <form method="post" action="">


                                <div class="mb-3">

                                    <label for="name"
                                           class="form-label">
                                        Name
                                    </label>

                                    <input type="text"
                                           name="name"
                                           id="name"
                                           class="form-control"
                                           value="<?php echo htmlspecialchars($user['uname']); ?>"
                                           required>

                                </div>



                                <div class="mb-3">

                                    <label for="email"
                                           class="form-label">
                                        Email
                                    </label>

                                    <input type="email"
                                           name="email"
                                           id="email"
                                           class="form-control"
                                           value="<?php echo htmlspecialchars($user['email']); ?>"
                                           required>

                                </div>



                                <div class="mb-3">

                                    <label for="mobile"
                                           class="form-label">
                                        Mobile
                                    </label>

                                    <input type="text"
                                           name="mobile"
                                           id="mobile"
                                           class="form-control"
                                           value="<?php echo htmlspecialchars($user['cno']); ?>"
                                           required>

                                </div>


                                <div class="mb-3">

                                    <label for="password"
                                           class="form-label">
                                        New Password
                                    </label>

                                    <input type="password"
                                           name="password"
                                           id="password"
                                           class="form-control"
                                           placeholder="Enter new password">

                                   

                                </div>



                                <div class="d-grid">

                                    <input type="submit"
                                           value="Update Profile"
                                           name="update"
                                           class="btn text-white"
                                           style="background-color:#525EA7">

                                </div>

                            </form>


                        </div>

                    </div>

                </div>

            </div>

        </div>


        <?php include 'Includes/Footer.php'; ?>

    </div>

</body>

</html>