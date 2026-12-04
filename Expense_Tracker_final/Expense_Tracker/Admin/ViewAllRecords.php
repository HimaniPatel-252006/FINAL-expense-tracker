<?php
session_start();
require "connection.php";
if (isset($_SESSION["admin_logged_in"])) {
} else {
    header("Location: AdminLogin.php");
    exit();
}
$expenses = array();
$sql = "SELECT expense.eid,
               expense.uid,
               expense.cid,
               expense.amount,
               expense.date,
               expense.des,
               user.uname
        FROM expense
        LEFT JOIN user
        ON expense.uid = user.uid
        ORDER BY expense.eid DESC";
$result = mysqli_query($conn, $sql);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $expenses[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View All Records - Expense Tracker</title>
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
            flex: 1;
            width: 100%;
        }
        .sidebar {
            width: 240px;
            background-color: #1e3a68;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }
        .sidebar-brand {
            padding: 24px 20px;
            color: #ffffff;
        }
        .sidebar-brand h2 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 2px;
        }
        .sidebar-brand p {
            font-size: 0.75rem;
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
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }
        .sidebar-nav a:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.05);
        }
        .sidebar-nav a.active {
            background-color: #3b82f6;
            color: #ffffff;
        }
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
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
            color: #ffffff;
            font-size: 1.5rem;
            font-weight: 500;
        }
        .btn-logout {
            background-color: #2563eb;
            color: #ffffff;
            padding: 8px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
        }
        .btn-logout:hover {
            background-color: #1d4ed8;
        }
        .content-body {
            padding: 30px;
            flex: 1;
        }
        .card {
            background: #ffffff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .card-title {
            color: #0d47a1;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .custom-table {
            width: 100%;
            border-collapse: collapse;
        }
        .custom-table th {
            background-color: #f8f9fa;
            color: #1e293b;
            text-align: left;
            padding: 12px;
            font-size: 0.9rem;
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
        }
        .custom-table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            color: #334155;
            font-size: 0.9rem;
            vertical-align: middle;
        }
        .amount-cell {
            color: #dc3545;
            font-weight: bold;
        }
        .empty-text {
            color: #666666;
            padding: 15px 0;
            font-size: 0.95rem;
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
                <a href="ManageUsers.php">Manage Users</a>
                <a href="ViewAllRecords.php" class="active">View All Records</a>
                <a href="CategorySettings.php">Category Settings</a>
                <a href="GenerateReports.php"> Generate Reports</a>
            </nav>
        </aside>
        <div class="main-wrapper">
            <header class="top-header">
                <h1>Admin Control Dashboard</h1>
                <a href="Logout.php" class="btn-logout">Logout</a>
            </header>
            <main class="content-body">
                <div class="card">
                    <h2 class="card-title">
                        View All Expense Records
                    </h2>
                    <?php
                    if (isset($expenses[0])) {
                    ?>
                        <div style="overflow-x: auto;">
                            <table class="custom-table">
                                <thead>
                                    <tr>
                                        <th>User Name</th>
                                        <th>Description</th>
                                        <th>Amount</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                foreach ($expenses as $record) {
                                    $userName = $record["uname"];
                                    $description = $record["des"];
                                    $amount = $record["amount"];
                                    $date = $record["date"];
                                ?>
                                    <tr>
                                        <td style="font-weight: bold;">
                                            <?php
                                            echo $userName;
                                            ?>
                                        </td>
                                        <td>
                                            <?php
                                            echo $description;
                                            ?>
                                        </td>
                                        <td class="amount-cell">
                                            Rs.<?php echo $amount; ?>
                                        </td>
                                        <td>
                                            <?php
                                            echo $date;
                                            ?>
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
                        echo 'No expense records found.';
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