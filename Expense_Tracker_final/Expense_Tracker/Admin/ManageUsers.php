<?php
session_start();
require "connection.php";
if (isset($_SESSION["admin_logged_in"])) {
} else {
    header("Location: AdminLogin.php");
    exit();
}
$message = "";
$messageType = "";
if (isset($_POST["action"])) {
    if ($_POST["action"] == "toggle_status") {
        $userId = $_POST["user_id"];
        $currentStatus = $_POST["current_status"];
        if ($currentStatus == "Active") {
            $newStatus = "Deactive";
        } else {
            $newStatus = "Active";
        }
        if ($userId > 0) {
            $sql = "UPDATE user
                    SET status = '$newStatus'
                    WHERE uid = '$userId'";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                $message = "User status updated successfully!";
                $messageType = "success";
            } else {
                $message = "Failed to update user status.";
                $messageType = "error";
            }
        }
    }
}
$users = array();
$sql = "SELECT * FROM user ORDER BY uname ASC";
$resultUsers = mysqli_query($conn, $sql);
if ($resultUsers) {
    while ($row = mysqli_fetch_assoc($resultUsers)) {
        $users[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Expense Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        body {
            background-color: #f1f5f9;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .layout-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }
        .sidebar {
            width: 240px;
            background-color: #1e3a68;
            min-height: 100vh;
        }
        .sidebar-brand {
            padding: 24px 20px;
            color: white;
        }
        .sidebar-brand h2 {
            font-size: 20px;
            margin-bottom: 2px;
        }
        .sidebar-brand p {
            font-size: 12px;
            color: #94a3b8;
        }
        .sidebar-nav {
            display: flex;
            flex-direction: column;
            margin-top: 10px;
        }
        .sidebar-nav a {
            padding: 12px 20px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 14px;
        }
        .sidebar-nav a:hover {
            color: white;
            background-color: #334d75;
        }
        .sidebar-nav a.active {
            background-color: #3b82f6;
            color: white;
        }
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            min-height: 100vh;
        }
        .top-header {
            background-color: #3b82f6;
            height: 70px;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .top-header h1 {
            color: white;
            font-size: 24px;
        }
        .btn-logout {
            background-color: #2563eb;
            color: white;
            padding: 8px 18px;
            border-radius: 6px;
            text-decoration: none;
        }
        .content-body {
            padding: 30px;
            flex: 1;
        }
        .alert-msg {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
        }
        .alert-msg.success {
            background-color: #dcfce7;
            color: #15803d;
        }
        .alert-msg.error {
            background-color: #fee2e2;
            color: #b91c1c;
        }
        .card {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
        }
        .card-title {
            color: #0d47a1;
            font-size: 24px;
            margin-bottom: 20px;
        }
        .custom-table {
            width: 100%;
            border-collapse: collapse;
        }
        .custom-table th {
            background-color: #e3f2fd;
            color: #1e293b;
            text-align: left;
            padding: 12px 10px;
        }
        .custom-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #eee;
            color: #334155;
        }
        .badge-status {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            color: white;
            font-size: 12px;
        }
        .badge-status.active {
            background-color: #2e7d32;
        }
        .badge-status.blocked {
            background-color: #c62828;
        }
        .btn-toggle {
            background-color: white;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-toggle.block {
            border: 1px solid #c62828;
            color: #c62828;
        }
        .btn-toggle.unblock {
            border: 1px solid #2e7d32;
            color: #2e7d32;
        }
        .empty-text {
            color: #666;
            padding: 15px 0;
        }
        .main-footer {
            background-color: #1e3a68;
            color: #ffffff;
            text-align: center;
            padding: 16px 20px;
            font-size: 0.85rem;
            margin-top: auto;
        }
    </style>
</head>
<body>
<div class="layout-container">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h2>Expense Tracker</h2>
            <p>Admin Panel</p>
        </div>
        <nav class="sidebar-nav">
            <a href="AdminDashboard.php">Dashboard</a>
            <a href="ManageUsers.php" class="active">Manage Users</a>
            <a href="ViewAllRecords.php">View All Records</a>
            <a href="CategorySettings.php">Category Settings</a>
            <a href="GenerateReports.php"> Generate Reports</a>
        </nav>
    </aside>
    <div class="main-wrapper">
        <header class="top-header">
            <h1>Admin Control Dashboard</h1>
            <a href="Logout.php" class="btn-logout"> Logout</a>
        </header>
        <main class="content-body">
            <?php
            if ($message != "") {
                echo '<div class="alert-msg ' . $messageType . '">';
                echo $message;
                echo '</div>';
            }
            ?>
            <div class="card">
                <h2 class="card-title">
                    Manage Users
                </h2>
                <?php
                if (isset($users[0])) {
                ?>
                    <div style="overflow-x: auto;">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            foreach ($users as $user) {
                                $uId = $user["uid"];
                                $uName = $user["uname"];
                                $uEmail = $user["email"];
                                $status = $user["status"];
                                if ($status == "") {
                                    $status = "Active";
                                }
                                if ($status == "Active") {
                                    $statusClass = "active";
                                    $buttonClass = "block";
                                    $buttonText = "Block User";
                                } else {
                                    $statusClass = "blocked";
                                    $buttonClass = "unblock";
                                    $buttonText = "Unblock User";
                                }
                            ?>
                                <tr>
                                    <td style="font-weight: bold;">
                                        <?php
                                        echo $uName;
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        echo $uEmail;
                                        ?>
                                    </td>
                                    <td>
                                        <span class="badge-status <?php echo $statusClass; ?>">
                                            <?php
                                            echo $status;
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <form method="POST"
                                              action="ManageUsers.php"
                                              style="display: inline;">
                                            <input type="hidden"
                                                   name="action"
                                                   value="toggle_status">
                                            <input type="hidden"
                                                   name="user_id"
                                                   value="<?php echo $uId; ?>">
                                            <input type="hidden"
                                                   name="current_status"
                                                   value="<?php echo $status; ?>">
                                            <button type="submit" class="btn-toggle <?php echo $buttonClass; ?>">
                                                <?php
                                                echo $buttonText;
                                                ?>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php
                            }
                            ?>
                            </tbody>
                        </table>
                    </div>
                <?php
                } else {
                    echo '<p class="empty-text">';
                    echo 'No users found in database.';
                    echo '</p>';
                }
                ?>
            </div>
        </main>
        <footer class="main-footer">
                Expense Tracker System Admin Panel &copy; 2026 Smt. Tanuben & Dr. Manubhai Trivedi College of Information Science.
        </footer>
    </div>
</div>
</body>
</html>