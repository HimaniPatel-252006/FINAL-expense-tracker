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
    if ($_POST["action"] == "add") {
        $cname = $_POST["cname"];
        $limit = $_POST["limit"];
        $status = $_POST["status"];
        if ($cname != "" && $limit > 0) {
            // Check  kare if category already exists duplicate insert ni kare
            $checkSql = "SELECT * FROM category WHERE cname = '$cname'";
            $checkResult = mysqli_query($conn, $checkSql);
            if (mysqli_num_rows($checkResult) > 0) {
                $message = "This category already exists!";
                $messageType = "error";
            } else {
                $sql = "INSERT INTO category (cname, `limit`, status)
                        VALUES ('$cname', '$limit', '$status')";
                $result = mysqli_query($conn, $sql);
                if ($result) {
                    $message = "Category added successfully!";
                    $messageType = "success";
                } else {
                    $message = "Error adding category.";
                    $messageType = "error";
                }
            }
        } else {
            $message = "Please fill in all required fields properly.";
            $messageType = "error";
        }
    }
    if ($_POST["action"] == "update") {
        $cid = $_POST["cid"];
        $cname = $_POST["cname"];
        $limit = $_POST["limit"];
        $status = $_POST["status"];
        if ($cid > 0 && $cname != "" && $limit > 0) {
            $sql = "UPDATE category
                    SET cname = '$cname',
                        `limit` = '$limit',
                        status = '$status'
                    WHERE cid = '$cid'";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                $message = "Category updated successfully!";
                $messageType = "success";
            } else {
                $message = "Error updating category.";
                $messageType = "error";
            }
        } else {
            $message = "Please fill in all required fields properly.";
            $messageType = "error";
        }
    }
}
if (isset($_GET["delete_id"])) {
    $deleteId = $_GET["delete_id"];
    if ($deleteId > 0) {
        $sql = "DELETE FROM category WHERE cid = '$deleteId'";
        $result = mysqli_query($conn, $sql);
        if ($result) {
            $message = "Category deleted successfully!";
            $messageType = "success";
        } else {
            $message = "Error deleting category.";
            $messageType = "error";
        }
    }
}
$categories = array();
$sql = "SELECT * FROM category ORDER BY cid DESC";
$resultCategoryList = mysqli_query($conn, $sql);
if ($resultCategoryList) {
    while ($row = mysqli_fetch_assoc($resultCategoryList)) {
        $categories[] = $row;
    }
}
$editCategory = "";
if (isset($_GET["edit_id"])) {
    $editId = $_GET["edit_id"];
    foreach ($categories as $category) {
        if ($category["cid"] == $editId) {
            $editCategory = $category;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Settings - Expense Tracker</title>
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
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        .alert-msg {
            padding: 12px 16px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.9rem;
        }
        .alert-msg.success {
            background-color: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }
        .alert-msg.error {
            background-color: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }
        .card {
            background: #ffffff;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .card-title {
            color: #1d4ed8;
            font-size: 1.5rem;
            font-weight: 500;
            margin-bottom: 20px;
        }
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 20px;
            align-items: flex-end;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .form-group label {
            font-size: 0.8rem;
            font-weight: 700;
            color: #1e293b;
        }
        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 0.9rem;
            outline: none;
            color: #334155;
            background-color: #ffffff;
        }
        .form-control:focus {
            border-color: #3b82f6;
        }
        .btn-primary {
            background-color: #0c4a6e;
            color: #ffffff;
            border: none;
            padding: 10px 24px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            height: 40px;
            transition: background 0.2s;
        }
        .btn-primary:hover {
            background-color: #075985;
        }
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }
        .custom-table {
            width: 100%;
            border-collapse: collapse;
        }
        .custom-table th {
            background-color: #e0f2fe;
            color: #1e293b;
            text-align: left;
            padding: 14px 16px;
            font-size: 0.9rem;
            font-weight: 600;
        }
        .custom-table td {
            padding: 14px 16px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            font-size: 0.9rem;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .text-empty {
            color: #64748b;
            padding: 24px !important;
        }
        .btn-save {
            background-color: #16a34a;
            color: #ffffff;
            border: none;
            padding: 6px 14px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            margin-right: 6px;
        }
        .btn-cancel {
            background-color: #64748b;
            color: #ffffff;
            border: none;
            padding: 6px 14px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.85rem;
            display: inline-block;
        }
        .btn-edit {
            border: 1px solid #2563eb;
            background: transparent;
            color: #2563eb;
            padding: 5px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.85rem;
            margin-right: 6px;
            font-weight: 500;
        }
        .btn-delete {
            border: 1px solid #dc2626;
            background: transparent;
            color: #dc2626;
            padding: 5px 12px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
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
                <a href="CategorySettings.php" class="active">Category Settings</a>
                <a href="GenerateReports.php">Generate Reports</a>
            </nav>
        </aside>
        <div class="main-wrapper">
            <header class="top-header">
                <h1>Admin Control Dashboard</h1>
                <a href="Logout.php" class="btn-logout">Logout</a>
            </header>
            <main class="content-body">
                <?php if ($message != ""): ?>
                    <div class="alert-msg <?php echo $messageType; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>
                <section class="card">
                    <h2 class="card-title">Add New Category</h2>
                    <form method="POST" action="CategorySettings.php" class="form-grid">
                        <input type="hidden" name="action" value="add">
                        <div class="form-group">
                            <label>Category Name</label>
                            <input type="text" name="cname" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Monthly Limit (₹)</label>
                            <input type="number" name="limit" class="form-control" placeholder="e.g. 5000" required>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                        <button type="submit" class="btn-primary">Add</button>
                    </form>
                </section>
                <section class="card">
                    <h2 class="card-title">Category Settings</h2>
                    <div class="table-responsive">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th style="width: 30%;">Name</th>
                                    <th style="width: 25%;">Limit</th>
                                    <th style="width: 25%;">Status</th>
                                    <th style="width: 20%;" class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($categories) == 0): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-empty">
                                            No categories found.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($categories as $category): ?>
                                        <?php if ($editCategory != "" && $editCategory["cid"] == $category["cid"]): ?>
                                            <tr>
                                                <form method="POST" action="CategorySettings.php">
                                                    <input type="hidden" name="action" value="update">
                                                    <input type="hidden" name="cid" value="<?php echo $category["cid"]; ?>">
                                                    <td>
                                                        <input type="text" name="cname" value="<?php echo $category["cname"]; ?>" class="form-control" required>
                                                    </td>
                                                    <td>
                                                        <input type="number" name="limit" value="<?php echo $category["limit"]; ?>" class="form-control" required>
                                                    </td>
                                                    <td>
                                                        <select name="status" class="form-control">
                                                            <option value="Active" <?= $category['status'] === 'Active' ? 'selected' : '' ?>>Active</option>
                                                            <option value="Inactive" <?= $category['status'] === 'Inactive' ? 'selected' : '' ?>>Inactive</option>
                                                        </select>
                                                    </td>
                                                    <td class="text-right">
                                                        <button type="submit" class="btn-save">Save</button>
                                                        <a href="CategorySettings.php" class="btn-cancel">Cancel</a>
                                                    </td>
                                                </form>
                                            </tr>
                                        <?php else: ?>
                                            <tr>
                                                <td><?php echo $category["cname"]; ?></td>
                                                <td>Rs.<?php echo $category["limit"]; ?></td>
                                                <td style="color: <?= $category['status'] === 'Active' ? '#16a34a' : '#dc2626' ?>; font-weight: 500;">
                                                    <?php echo $category["status"]; ?>
                                                </td>
                                                <td class="text-right">
                                                    <a href="CategorySettings.php?edit_id=<?php echo $category["cid"]; ?>" class="btn-edit">Edit</a>
                                                    <a href="CategorySettings.php?delete_id=<?php echo $category["cid"]; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this category?');">Delete</a>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </main>
            <footer class="main-footer">
                Expense Tracker System Admin Panel &copy; 2026 Smt. Tanuben & Dr. Manubhai Trivedi College of Information Science.
            </footer>
        </div>
    </div>
</body>
</html>