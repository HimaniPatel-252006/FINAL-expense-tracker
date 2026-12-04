<?php
session_start();
require "connection.php";
if (isset($_SESSION["admin_logged_in"])) {
} else {
    header("Location: AdminLogin.php");
    exit();
}
if (isset($_POST["send_alert"])) {
    $userId = $_SESSION["admin_uid"];
    $message = $_POST["message"];
    $sql = "INSERT INTO notifications (uid, message, type, status)
            VALUES ('$userId', '$message', 'warning', 'unread')";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        $alertMessage = "Alert sent successfully";
    } else {
        $alertMessage = "Failed to send alert";
    }
}
$sql = "SELECT COUNT(*) AS total FROM user";
$result = mysqli_query($conn, $sql);
$totalUsers = 0;
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $totalUsers = $row["total"];
}
$sql = "SELECT COUNT(*) AS total FROM category";
$result = mysqli_query($conn, $sql);
$totalCategories = 0;
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $totalCategories = $row["total"];
}
$sql = "SELECT SUM(amount) AS total FROM expense";
$result = mysqli_query($conn, $sql);
$totalVolume = 0;
if ($result) {
    $row = mysqli_fetch_assoc($result);
    if ($row["total"] == "") {
        $totalVolume = 0;
    } else {
        $totalVolume = $row["total"];
    }
}
$users = array();
$sql = "SELECT * FROM user";
$result = mysqli_query($conn, $sql);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
}
$categories = array();
$sql = "SELECT * FROM category";
$result = mysqli_query($conn, $sql);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $categories[] = $row;
    }
}
$userExpenses = array();
$sql = "SELECT uid, amount FROM expense";
$result = mysqli_query($conn, $sql);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $uId = $row["uid"];
        $amount = $row["amount"];
        if (isset($userExpenses[$uId])) {
            $userExpenses[$uId] = $userExpenses[$uId] + $amount;
        } else {
            $userExpenses[$uId] = $amount;
        }
    }
}
$categoryLabels = array();
$categoryLimits = array();
foreach ($categories as $category) {
    $categoryLabels[] = $category["cname"];
    $categoryLimits[] = $category["limit"];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Control Dashboard - Expense Tracker</title>
    <!-- chart import karva mate -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        html, body {
            width: 100%;
            height: 100vh;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }
        .layout-container {
            display: flex;
            width: 100vw;
            height: 100vh;
            overflow: hidden;
        }
        .sidebar {
            width: 240px;
            height: 100vh;
            background-color: #1e3a68;
            display: flex;
            flex-direction: column;
        }
        .sidebar-brand {
            padding: 24px 20px;
            color: #ffffff;
        }
        .sidebar-brand h2 {
            font-size: 20px;
            font-weight: 600;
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
            height: 100vh;
            overflow: hidden;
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
            font-size: 24px;
            font-weight: 500;
        }
        .btn-logout {
            background-color: #2563eb;
            color: #ffffff;
            padding: 8px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }
        .btn-logout:hover {
            background-color: #1d4ed8;
        }
        .content-body {
            padding: 24px 30px;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 20px;
            overflow-y: auto;
        }
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
        .metric-card {
            background: #ffffff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .metric-title {
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }
        .metric-value {
            font-size: 30px;
            font-weight: 700;
            color: #0f172a;
        }
        .metric-value.green {
            color: #16a34a;
        }
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .card {
            background: #ffffff;
            border-radius: 8px;
            padding: 20px 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
        }
        .card-title {
            color: #1e293b;
            font-size: 21px;
            font-weight: 600;
            margin-bottom: 4px;
        }
        .card-subtitle {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 16px;
        }
        .alert-message {
            background-color: #dcfce7;
            color: #166534;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            text-align: center;
        }
        .user-table {
            width: 100%;
            border-collapse: collapse;
        }
        .user-table th {
            text-align: left;
            padding: 10px;
            background-color: #f8fafc;
            color: #334155;
            font-size: 14px;
            font-weight: 600;
            border-bottom: 1px solid #e2e8f0;
        }
        .user-table td {
            padding: 10px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .user-name {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
        }
        .user-email {
            font-size: 12px;
            color: #64748b;
        }
        .spent-amount {
            color: #16a34a;
            font-weight: 600;
            font-size: 14px;
        }
        .btn-alert {
            background-color: #dc2626;
            color: #ffffff;
            border: none;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 13px;
            cursor: pointer;
        }
        .btn-alert:hover {
            background-color: #b91c1c;
        }
        .message-box {
            margin-top: 8px;
            padding: 6px;
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
        }
        .empty-text {
            text-align: center;
            color: #94a3b8;
            padding: 20px;
            font-size: 14px;
        }
        .main-footer {
            background-color: #1e3a68;
            color: #ffffff;
            text-align: center;
            padding: 14px 20px;
            font-size: 13px;
        }
        body {
            background-color: #f1f5f9;
        }
        @media (max-width: 1000px)//screen size according layout set kare
        {
            .metrics-grid {
                grid-template-columns: 1fr 1fr;
            }
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="layout-container">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h2>Expense Tracker</h2>
            <p>Admin Panel</p>
        </div>
        <nav class="sidebar-nav">
            <a href="AdminDashboard.php" class="active">Dashboard</a>
            <a href="ManageUsers.php">Manage Users</a>
            <a href="ViewAllRecords.php">View All Records</a>
            <a href="CategorySettings.php">Category Settings</a>
            <a href="GenerateReports.php">Generate Reports</a>
        </nav>
    </aside>
    <div class="main-wrapper">
        <!-- Header -->
        <header class="top-header">
            <h1>Admin Control Dashboard</h1>
            <a href="Logout.php" class="btn-logout">Logout</a>
        </header>
        <main class="content-body">
            <?php
            if (isset($alertMessage)) {
                echo "<div class='alert-message'>";
                echo $alertMessage;
                echo "</div>";
            }
            ?>
            <div class="metrics-grid">
                <div class="metric-card">
                    <div class="metric-title">Total Registered Users</div>
                    <div class="metric-value">
                        <?php echo $totalUsers; ?>
                    </div>
                </div>
                <div class="metric-card">
                    <div class="metric-title">Total Volume Tracked</div>
                    <div class="metric-value green">
                        Rs.<?php echo $totalVolume; ?>
                    </div>
                </div>
                <div class="metric-card">
                    <div class="metric-title">Active Categories</div>
                    <div class="metric-value">
                        <?php echo $totalCategories; ?>
                    </div>
                </div>
                <div class="metric-card">
                    <div class="metric-title">System Health</div>
                    <div class="metric-value green">Optimal</div>
                </div>
            </div>
            <!-- Dashboard na alag Sections -->
            <div class="dashboard-grid">
                <!-- Category Chart -->
                <div class="card">
                    <h2 class="card-title">Expense Categories Overview</h2>
                    <p class="card-subtitle">Category Monthly Budget Allocations</p>
                    <div style="position: relative; height: 260px; width: 100%;">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
                <!-- User Controls -->
                <div class="card">
                    <h2 class="card-title">User Account Controls &amp; Records</h2>
                    <p class="card-subtitle">Manage user activity and send notifications</p>
                    <?php
                    if (isset($users[0])) {
                    ?>
                    <div style="overflow-x: auto;">
                        <table class="user-table">
                            <thead>
                                <tr>
                                    <th>User Name</th>
                                    <th>Total Spent</th>
                                    <th style="text-align: center;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                            foreach ($users as $u) {
                                $uId = $u["uid"];
                                $uName = $u["uname"];
                                $uEmail = $u["email"];
                                $spent = 0;
                                if (isset($userExpenses[$uId])) {
                                    $spent = $userExpenses[$uId];
                                }
                            ?>
                                <tr>
                                    <td>
                                        <div class="user-name">
                                            <?php echo $uName; ?>
                                        </div>
                                        <div class="user-email">
                                            <?php echo $uEmail; ?>
                                        </div>
                                    </td>
                                    <td class="spent-amount">
                                        Rs.<?php echo $spent; ?>
                                    </td>
                                    <td style="text-align: center;">
                                        <form method="post" action="AdminDashboard.php">
                                            <input type="hidden" name="userId" value="<?php echo $uId; ?>">
                                            <input type="text" name="message" class="message-box" placeholder="Enter message">
                                            <br>
                                            <button type="submit" name="send_alert" class="btn-alert">
                                                Send Alert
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
                        echo "<div class='empty-text'>No registered users found.</div>";
                    }
                    ?>
                </div>
            </div>
        </main>
        <footer class="main-footer">
            Expense Tracker System Admin Panel &copy; 2026 Smt. Tanuben &amp; Dr. Manubhai Trivedi College of Information Science.
        </footer>
    </div>
</div>
<script>
    // Category na data PHP mathi ave using json_encode()
    const categoryLabels = <?php echo json_encode($categoryLabels); ?>;
    const categoryLimits = <?php echo json_encode($categoryLimits); ?>;
    const ctx = document.getElementById('categoryChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: categoryLabels,
            datasets: [{
                label: 'Monthly Limit (Rs.)',
                data: categoryLimits,
                backgroundColor: '#5b67ca',
                borderRadius: 4,
                barThickness: 65
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 16000,
                    ticks: {
                        stepSize: 2000
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>
</body>
</html>
