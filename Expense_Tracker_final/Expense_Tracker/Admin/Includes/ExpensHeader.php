<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Tracker</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #c2d3f7;
        }
        .header {
            height: 65px;
            background-color: #1557a6;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
        }
        .header-title {
            font-size: 21px;
            font-weight: bold;
        }
        .header-user {
            font-size: 14px;
        }
        .main-content {
            margin-top: 65px;
            margin-left: 230px;
            height: 600px;
            padding: 30px;
            background-color: #c2d3f7;
            justify-content: center;
            position: relative;
        }
    </style>
</head>

    <body>

        <header class="header">

            <div class="header-title">
                Expense Tracker
            </div>

            Welcome,
            <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?>
        </header>
    </body>
</html>