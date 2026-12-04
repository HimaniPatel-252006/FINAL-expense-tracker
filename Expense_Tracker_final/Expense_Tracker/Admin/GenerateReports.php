<?php
session_start();
require "connection.php";
if (isset($_SESSION["admin_logged_in"])) {
} else {
    header("Location: AdminLogin.php");
    exit();
}
$selectedUserId = "ALL";

if (isset($_GET["user_id"])) {
    $selectedUserId = $_GET["user_id"];
}
$users = array();
$sql = "SELECT uid, uname, email FROM user ORDER BY uname ASC";
$resultUsers = mysqli_query($conn, $sql);
if ($resultUsers) {
    while ($row = mysqli_fetch_assoc($resultUsers)) {
        $users[] = $row;
    }
}
$categories = array();
$sql = "SELECT cid, cname FROM category ORDER BY cname ASC";
$resultCategories = mysqli_query($conn, $sql);
if ($resultCategories) {
    while ($row = mysqli_fetch_assoc($resultCategories)) {
        $categories[] = $row;
    }
}
$expenses = array();
if ($selectedUserId == "ALL") {
    $sql = "SELECT eid, uid, cid, amount, date, des
            FROM expense
            ORDER BY eid DESC";
} else {
    $sql = "SELECT eid, uid, cid, amount, date, des
            FROM expense
            WHERE uid = '$selectedUserId'
            ORDER BY eid DESC";
}
$resultExpenses = mysqli_query($conn, $sql);
$totalRecords = 0;
$totalAmount = 0;
if ($resultExpenses) {
    while ($row = mysqli_fetch_assoc($resultExpenses)) {
        $expenses[] = $row;
        $totalRecords = $totalRecords + 1;
        $totalAmount = $totalAmount + $row["amount"];
    }
}
$userNames = array();
foreach ($users as $user) {
    $userNames[$user["uid"]] = $user["uname"];
}
$categoryNames = array();
foreach ($categories as $category) {
    $categoryNames[$category["cid"]] = $category["cname"];
}
/* convert the data in to CSV */
if (isset($_GET["export"])) {
    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=expense_report.csv");
    $file = fopen("php://output", "w");
    fputcsv($file, array("Record ID", "User Name", "Category", "Amount", "Date", "Description"));
    foreach ($expenses as $expense) {
        $userName = "Unknown User";
        $categoryName = "Unknown Category";
        if (isset($userNames[$expense["uid"]])) {
            $userName = $userNames[$expense["uid"]];
        }
        if (isset($categoryNames[$expense["cid"]])) {
            $categoryName = $categoryNames[$expense["cid"]];
        }
        fputcsv($file, array(
            $expense["eid"],
            $userName,
            $categoryName,
            $expense["amount"],
            $expense["date"],
            $expense["des"]
        ));
    }
    fclose($file);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Reports - Expense Tracker</title>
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
            transition: background 0.2s;
        }
        .btn-logout:hover {
            background-color: #1d4ed8;
        }
        .content-body {
            padding: 30px;
            flex: 1;
        }
        .report-card {
            background: #ffffff;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .report-title {
            color: #0d47a1;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 24px;
        }
        .filter-group {
            margin-bottom: 24px;
            max-width: 350px;
        }
        .filter-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #333;
            font-size: 0.9rem;
        }
        .filter-control {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 14px;
            background-color: #fff;
            outline: none;
        }
        .filter-control:focus {
            border-color: #3b82f6;
        }
        .summary-cards-container {
            display: flex;
            gap: 20px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }
        .summary-card-records {
            flex: 1;
            min-width: 220px;
            background-color: #e8f0fe;
            padding: 20px;
            border-radius: 8px;
            border-left: 5px solid #1976d2;
        }
        .summary-card-records .card-label {
            font-size: 16px;
            color: #1565c0;
            font-weight: bold;
        }
        .summary-card-records .card-value {
            font-size: 28px;
            font-weight: bold;
            margin-top: 8px;
            color: #0d47a1;
        }
        .summary-card-amount {
            flex: 1;
            min-width: 220px;
            background-color: #e8f5e9;
            padding: 20px;
            border-radius: 8px;
            border-left: 5px solid #2e7d32;
        }
        .summary-card-amount .card-label {
            font-size: 16px;
            color: #2e7d32;
            font-weight: bold;
        }
        .summary-card-amount .card-value {
            font-size: 28px;
            font-weight: bold;
            margin-top: 8px;
            color: #1b5e20;
        }
        .btn-export {
            background-color: #0d47a1;
            color: #ffffff;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background 0.2s;
        }
        .btn-export:hover {
            background-color: #0a3880;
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
                <a href="ViewAllRecords.php">View All Records</a>
                <a href="CategorySettings.php">Category Settings</a>
                <a href="GenerateReports.php" class="active">Generate Reports</a>
            </nav>
        </aside>
        <div class="main-wrapper">
            <header class="top-header">
                <h1>Admin Control Dashboard</h1>
                <a href="Logout.php" class="btn-logout">Logout</a>
            </header>
            <main class="content-body">
                <div class="report-card">
                    <h2 class="report-title">Generate System Reports</h2>
                    <div class="filter-group">
                        <form method="GET" action="GenerateReports.php">
                            <label for="userSelect">Select User to Filter Report:</label>
                            <select name="user_id" id="userSelect" class="filter-control"
                                    onchange="this.form.submit()">
                                <option value="ALL">All Users</option>
                                <?php
                                foreach ($users as $user) {
                                    if ($selectedUserId == $user["uid"]) {
                                        echo "<option value='" . $user["uid"] . "' selected>";
                                    } else {
                                           echo "<option value='" . $user["uid"] . "'>";
                                    }
                                    echo $user["uname"] . " (" . $user["email"] . ")";
                                    echo "</option>";
                                }
                                ?>
                            </select>
                        </form>
                    </div>
                    <div class="summary-cards-container">
                        <div class="summary-card-records">
                            <div class="card-label">Total Tracked Records</div>
                            <div class="card-value">
                                <?php echo $totalRecords; ?>
                            </div>
                        </div>
                        <div class="summary-card-amount">
                            <div class="card-label">Total Cumulative Amount</div>
                            <div class="card-value">
                                Rs.<?php echo $totalAmount; ?>
                            </div>
                        </div>
                    </div>
                    <div style="margin-bottom: 24px;">
                        <?php
                        if ($selectedUserId == "ALL") {
                            echo '<a href="GenerateReports.php?export=csv" class="btn-export">Export to CSV</a>';
                        } else {
                            echo '<a href="GenerateReports.php?user_id=' . $selectedUserId . '&export=csv" class="btn-export">Export to CSV</a>';
                        }
                        ?>
                    </div>
                </div>
            </main>
            <footer class="main-footer">
                Expense Tracker System Admin Panel &copy; 2026 Smt. Tanuben & Dr. Manubhai Trivedi College of Information Science.
            </footer>
        </div>
    </div>
</body>
</html>