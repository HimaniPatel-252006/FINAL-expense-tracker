<?php
session_start();
include "connection.php";
if (!isset($_SESSION['uid'])) {

    header("Location: UserLogin.php");
    exit();
}
$uid = $_SESSION['uid'];
$userName = $_SESSION['user_name'] ?? 'User';
$totalExpense = 0;

$query = "SELECT SUM(amount) AS total
          FROM expense
          WHERE uid='$uid'";

$result = mysqli_query($conn, $query);

if ($result) {

    $row = mysqli_fetch_assoc($result);

    if ($row['total'] != NULL) {

        $totalExpense = $row['total'];
    }

}


$thisMonthExpense = 0;

$query = "SELECT SUM(amount) AS total
          FROM expense
          WHERE uid='$uid'
          AND MONTH(date) = MONTH(CURDATE())
          AND YEAR(date) = YEAR(CURDATE())";

$result = mysqli_query($conn, $query);

if ($result) {

    $row = mysqli_fetch_assoc($result);

    if ($row['total'] != NULL) {

        $thisMonthExpense = $row['total'];

    }

}




$expenseCount = 0;

$query = "SELECT COUNT(*) AS total
          FROM expense
          WHERE uid='$uid'";

$result = mysqli_query($conn, $query);

if ($result) {

    $row = mysqli_fetch_assoc($result);

    $expenseCount = $row['total'];

}


$query = "SELECT
            e.eid,
            e.amount,
            e.date,
            c.cname
          FROM expense e
          LEFT JOIN category c
          ON e.cid = c.cid
          WHERE e.uid='$uid'
          ORDER BY e.date DESC, e.eid DESC
          LIMIT 5";

$recentResult = mysqli_query($conn, $query);

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Expense Tracker Dashboard</title>


<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">


<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<style>

body {

    margin: 0;

    background: #c5d5f4;

    font-family: Arial, sans-serif;

}


.main-content {

    margin-left: 250px;

    padding: 20px 25px;

}


.stats-row {

    display: flex;

    gap: 20px;

    margin-bottom: 20px;

}


.stat-card {

    background: white;

    width: 32%;

    padding: 16px 20px;

    border-radius: 8px;

    box-shadow: 0 2px 7px rgba(0,0,0,0.10);

}


.stat-icon {

    width: 38px;

    height: 38px;

    background: #e8efff;

    color: #525ea7;

    border-radius: 8px;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 18px;

    margin-bottom: 8px;

}


.stat-title {

    color: #777;

    font-size: 14px;

    margin-bottom: 4px;

}


.stat-value {

    color: #1764ad;

    font-size: 25px;

    font-weight: 600;

}


/* Recent Expense */

.recent-card {

    background: white;

    border-radius: 8px;

    padding: 18px;

    box-shadow: 0 2px 7px rgba(0,0,0,0.10);

}


.recent-title {

    font-size: 20px;

    font-weight: 600;

    color: #222;

    margin-bottom: 15px;

}


.recent-subtitle {

    color: #888;

    font-size: 12px;

    margin-top: -10px;

    margin-bottom: 15px;

}


.expense-table {

    width: 100%;

    border-collapse: collapse;

    font-size: 13px;

}


.expense-table th {

    background: #f2f5fa;

    color: #333;

    padding: 9px 10px;

    border: 1px solid #ddd;

    text-align: left;

}


.expense-table td {

    padding: 9px 10px;

    border: 1px solid #ddd;

}


.expense-table tr:hover {

    background: #f7faff;

}


.category-badge {

    display: inline-block;

    background: #edf3ff;

    color: #525ea7;

    padding: 4px 9px;

    border-radius: 15px;

    font-size: 11px;

    font-weight: 600;

}


.amount {

    color: #1764ad;

    font-weight: 600;

}


.date {

    color: #777;

}


.no-record {

    text-align: center;

    color: #888;

    padding: 15px !important;

}


/* Responsive */

@media(max-width: 768px) {

    .main-content {

        margin-left: 0;

        padding: 15px;

    }

    .stats-row {

        flex-direction: column;

    }

    .stat-card {

        width: 100%;

    }

}

</style>

</head>


<body>


<?php include 'Includes/ExpensHeader.php'; ?>


<?php include 'Includes/Navbar.php'; ?>


<?php include 'Includes/Slidebar.php'; ?>


<div class="main-content">


    <div class="stats-row">


        <!-- Total Expenses -->

        <div class="stat-card">

            <div class="stat-icon">

                <i class="bi bi-wallet2"></i>

            </div>


            <div class="stat-title">

                Total Expenses

            </div>


            <div class="stat-value">

                RS. <?php echo $totalExpense; ?>

            </div>

        </div>



        <!-- This Month -->

        <div class="stat-card">

            <div class="stat-icon">

                <i class="bi bi-calendar-month"></i>

            </div>


            <div class="stat-title">

                This Month

            </div>


            <div class="stat-value">

                RS. <?php echo $thisMonthExpense; ?>

            </div>

        </div>



        <!-- Total Records -->

        <div class="stat-card">

            <div class="stat-icon">

                <i class="bi bi-receipt"></i>

            </div>


            <div class="stat-title">

                Total Records

            </div>


            <div class="stat-value">

                <?php echo $expenseCount; ?>

            </div>

        </div>


    </div>




    <div class="recent-card">


        <div class="recent-title">

            Recent Expenses

        </div>


        <div class="recent-subtitle">

            Your latest expense transactions

        </div>



        <table class="expense-table">


            <thead>

                <tr>

                    <th>#</th>

                    <th>Expense</th>

                    <th>Amount</th>

                    <th>Date</th>

                </tr>

            </thead>



            <tbody>


            <?php

            $count = 1;


            if ($recentResult && mysqli_num_rows($recentResult) > 0) {


                while ($row = mysqli_fetch_assoc($recentResult)) {

            ?>


                <tr>


                    <td>

                        <?php echo $count; ?>

                    </td>



                    <td>

                        <span class="category-badge">

                            <?php

                            if ($row['cname'] != NULL) {

                                echo $row['cname'];

                            } else {

                                echo "No Category";

                            }

                            ?>

                        </span>

                    </td>



                    <td class="amount">

                        ₹<?php echo $row['amount']; ?>

                    </td>



                    <td class="date">

                        <?php echo $row['date']; ?>

                    </td>


                </tr>


            <?php

                    $count++;

                }


            } else {

            ?>


                <tr>

                    <td colspan="4" class="no-record">

                        No expenses found.

                    </td>

                </tr>


            <?php

            }

            ?>


            </tbody>


        </table>


    </div>


</div>


<?php include 'Includes/Footer.php'; ?>


</body>

</html>