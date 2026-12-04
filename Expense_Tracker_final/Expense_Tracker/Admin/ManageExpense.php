<?php

session_start();

include "connection.php";


// Login Check

if (!isset($_SESSION['uid'])) {

    header("Location: UserLogin.php");
    exit();

}

$uid = $_SESSION['uid'];

$message = "";
$error = "";


// Default Values

$edit_id = 0;
$cid = "";
$amount = "";
$date = "";
$des = "";


// ==============================
// DELETE EXPENSE
// ==============================

if (isset($_POST['delete_expense'])) {

    $eid = intval($_POST['eid']);

    if ($eid > 0) {

        $query = "DELETE FROM expense
                  WHERE eid='$eid'
                  AND uid='$uid'";

        $result = mysqli_query($conn, $query);

        if ($result) {

            if (mysqli_affected_rows($conn) > 0) {

                $message = "Expense deleted successfully.";

            } else {

                $error = "Expense not found.";

            }

        } else {

            $error = "Unable to delete expense.";

        }

    }

}


// ==============================
// GET EDIT EXPENSE
// ==============================

if (isset($_GET['edit'])) {

    $edit_id = intval($_GET['edit']);

    if ($edit_id > 0) {

        $query = "SELECT eid, cid, amount, date, des
                  FROM expense
                  WHERE eid='$edit_id'
                  AND uid='$uid'";

        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {

            $row = mysqli_fetch_assoc($result);

            $cid = $row['cid'];
            $amount = $row['amount'];
            $date = $row['date'];
            $des = $row['des'];

        } else {

            $error = "Expense not found.";

            $edit_id = 0;

        }

    }

}


// ==============================
// ADD / UPDATE EXPENSE
// ==============================

if (isset($_POST['save_expense'])) {

    $cid = intval($_POST['cid']);

    $amount = trim($_POST['amount']);

    $date = $_POST['date'];

    $des = trim($_POST['des']);

    $eid = intval($_POST['eid']);


    // Validation

    if (
        empty($cid) ||
        empty($amount) ||
        empty($date) ||
        empty($des)
    ) {

        $error = "Please fill all required fields.";

    }

    elseif (!is_numeric($amount) || $amount <= 0) {

        $error = "Please enter a valid amount.";

    }

    else {


        // ==============================
        // CHECK CATEGORY
        // ==============================

        $categoryQuery = "SELECT cid
                          FROM category
                          WHERE cid='$cid'
                          AND uid=0
                          AND status='Active'";

        $categoryResult = mysqli_query(
            $conn,
            $categoryQuery
        );


        if (
            !$categoryResult ||
            mysqli_num_rows($categoryResult) == 0
        ) {

            $error = "Please select a valid active category.";

        }

        else {


            // ==============================
            // UPDATE EXPENSE
            // ==============================

            if ($eid > 0) {

                $query = "UPDATE expense
                          SET
                              cid='$cid',
                              amount='$amount',
                              date='$date',
                              des='$des'
                          WHERE eid='$eid'
                          AND uid='$uid'";

                if (mysqli_query($conn, $query)) {

                    $message = "Expense updated successfully.";

                    $edit_id = 0;

                    $cid = "";
                    $amount = "";
                    $date = "";
                    $des = "";

                }

                else {

                    $error = "Unable to update expense.";

                }

            }


            // ==============================
            // ADD EXPENSE
            // ==============================

            else {

                $query = "INSERT INTO expense
                          (uid, cid, amount, date, des)
                          VALUES
                          ('$uid',
                           '$cid',
                           '$amount',
                           '$date',
                           '$des')";

                if (mysqli_query($conn, $query)) {

                    $message = "Expense added successfully.";

                    $cid = "";
                    $amount = "";
                    $date = "";
                    $des = "";

                }

                else {

                    $error = "Unable to add expense.";

                }

            }

        }

    }

}

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Manage Expense</title>


<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
rel="stylesheet">


<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<style>

body {

    margin: 0;

    background: #E3F2FD;

    font-family: Arial, sans-serif;

}


.main-content {

    margin-left: 250px;

    padding: 20px 25px;

}


.page-title {

    color: #525EA7;

    font-size: 24px;

    font-weight: 600;

    margin-bottom: 15px;

}


.validation-message {

    width: 100%;

    margin-bottom: 12px;

    padding: 8px 12px;

    font-size: 14px;

}


.expense-card,
.table-card {

    background: white;

    border-radius: 7px;

    box-shadow: 0 2px 7px rgba(0,0,0,0.10);

    overflow: hidden;

}


.expense-card {

    margin-bottom: 20px;

}


.card-header-custom,
.table-header {

    background: #525EA7;

    color: white;

    padding: 10px 16px;

    font-size: 17px;

    font-weight: 600;

}


.form-body {

    padding: 15px 18px;

}


.form-label {

    font-size: 13px;

    font-weight: 600;

    color: #333;

    margin-bottom: 4px;

}


.form-control,
.form-select {

    height: 36px;

    font-size: 13px;

    border: 1px solid #b8c5d6;

    border-radius: 5px;

    padding: 5px 10px;

}


.btn-submit {

    background: #525EA7;

    color: white;

    border: none;

    padding: 7px 16px;

    border-radius: 5px;

    font-size: 13px;

    font-weight: 600;

}


.btn-cancel {

    background: #90CAF9;

    color: #1f3c55;

    padding: 7px 16px;

    border-radius: 5px;

    text-decoration: none;

    margin-left: 5px;

    font-size: 13px;

    font-weight: 600;

}


.table-container {

    padding: 12px 15px;

    overflow-x: auto;

}


table {

    width: 100%;

    border-collapse: collapse;

    font-size: 13px;

}


th {

    background: #90CAF9;

    color: #1f3c55;

    padding: 8px 10px;

    text-align: left;

}


td {

    padding: 7px 10px;

    border-bottom: 1px solid #e5e5e5;

}


.btn-edit {

    display: inline-block;

    background: #525EA7;

    color: white;

    padding: 5px 9px;

    border-radius: 4px;

    text-decoration: none;

    font-size: 12px;

}


.btn-delete {

    background: #dc3545;

    color: white;

    border: none;

    padding: 5px 9px;

    border-radius: 4px;

    font-size: 12px;

}


.no-record {

    text-align: center;

    padding: 18px;

    color: #777;

}


</style>

</head>


<body>


<?php include "Includes/ExpensHeader.php"; ?>

<?php include "Includes/Navbar.php"; ?>

<?php include "Includes/Slidebar.php"; ?>


<div class="main-content">


    <!-- Page Title -->

    <div class="page-title">

        <i class="bi bi-wallet2"></i>

        Manage Expense

    </div>



    <!-- Success Message -->

    <?php

    if (!empty($message)) {

    ?>

        <div class="alert alert-success validation-message">

            <i class="bi bi-check-circle"></i>

            <?php echo $message; ?>

        </div>

    <?php

    }

    ?>



    <!-- Error Message -->

    <?php

    if (!empty($error)) {

    ?>

        <div class="alert alert-danger validation-message">

            <i class="bi bi-exclamation-circle"></i>

            <?php echo $error; ?>

        </div>

    <?php

    }

    ?>



    <!-- ==============================
         ADD / EDIT FORM
    =============================== -->


    <div class="expense-card">


        <div class="card-header-custom">

            <?php

            if ($edit_id > 0) {

            ?>

                <i class="bi bi-pencil-square"></i>

                Edit Expense

            <?php

            } else {

            ?>

                <i class="bi bi-plus-circle"></i>

                Add Expense

            <?php

            }

            ?>

        </div>



        <div class="form-body">


            <form method="POST">


                <input
                    type="hidden"
                    name="eid"
                    value="<?php echo $edit_id; ?>"
                >


                <div class="row">


                    <!-- Category -->

                    <div class="col-md-3">

                        <label class="form-label">

                            Category

                        </label>


                        <select
                            name="cid"
                            class="form-select"
                            required
                        >

                            <option value="">

                                Select Category

                            </option>


                            <?php

                            $categoryQuery = "SELECT cid, cname
                                              FROM category
                                              WHERE uid=0
                                              AND status='Active'
                                              ORDER BY cname ASC";

                            $categoryResult = mysqli_query(
                                $conn,
                                $categoryQuery
                            );


                            if ($categoryResult) {

                                while ($category = mysqli_fetch_assoc($categoryResult)) {

                            ?>

                                <option
                                    value="<?php echo $category['cid']; ?>"

                                    <?php

                                    if ($cid == $category['cid']) {

                                        echo "selected";

                                    }

                                    ?>
                                >

                                    <?php echo $category['cname']; ?>

                                </option>


                            <?php

                                }

                            }

                            ?>

                        </select>

                    </div>



                    <!-- Amount -->

                    <div class="col-md-3">

                        <label class="form-label">

                            Amount

                        </label>


                        <input
                            type="number"
                            name="amount"
                            class="form-control"
                            placeholder="Enter amount"
                            value="<?php echo $amount; ?>"
                            required
                        >

                    </div>



                    <!-- Date -->

                    <div class="col-md-3">

                        <label class="form-label">

                            Date

                        </label>


                        <input
                            type="date"
                            name="date"
                            class="form-control"
                            value="<?php echo $date; ?>"
                            required
                        >

                    </div>



                    <!-- Description -->

                    <div class="col-md-3">

                        <label class="form-label">

                            Description

                        </label>


                        <input
                            type="text"
                            name="des"
                            class="form-control"
                            placeholder="Enter description"
                            value="<?php echo $des; ?>"
                            required
                        >

                    </div>


                </div>



                <div style="margin-top:10px;">


                    <button
                        type="submit"
                        name="save_expense"
                        class="btn-submit"
                    >

                        <?php

                        if ($edit_id > 0) {

                            ?>

                            <i class="bi bi-check-circle"></i>

                            Update Expense

                            <?php

                        } else {

                            ?>

                            <i class="bi bi-plus-circle"></i>

                            Add Expense

                            <?php

                        }

                        ?>

                    </button>



                    <?php

                    if ($edit_id > 0) {

                    ?>

                        <a
                            href="ManageExpense.php"
                            class="btn-cancel"
                        >

                            <i class="bi bi-x-circle"></i>

                            Cancel

                        </a>

                    <?php

                    }

                    ?>


                </div>


            </form>


        </div>

    </div>



    <!-- ==============================
         EXPENSE TABLE
    =============================== -->


    <div class="table-card">


        <div class="table-header">

            <i class="bi bi-table"></i>

            Expense Records

        </div>



        <div class="table-container">


            <table>


                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Category</th>

                        <th>Amount</th>

                        <th>Date</th>

                        <th>Description</th>

                        <th>Actions</th>

                    </tr>

                </thead>



                <tbody>


                <?php

                $expenseQuery = "SELECT
                                    e.eid,
                                    e.cid,
                                    e.amount,
                                    e.date,
                                    e.des,
                                    c.cname
                                 FROM expense e

                                 LEFT JOIN category c
                                 ON e.cid = c.cid

                                 WHERE e.uid='$uid'

                                 ORDER BY e.date DESC,
                                          e.eid DESC";


                $expenseResult = mysqli_query(
                    $conn,
                    $expenseQuery
                );


                if ($expenseResult &&
                    mysqli_num_rows($expenseResult) > 0) {


                    while ($row = mysqli_fetch_assoc($expenseResult)) {

                ?>


                    <tr>


                        <!-- ID -->

                        <td>

                            <?php echo $row['eid']; ?>

                        </td>



                        <!-- Category -->

                        <td>

                            <?php

                            if ($row['cname'] != NULL) {

                                echo $row['cname'];

                            } else {

                                echo "N/A";

                            }

                            ?>

                        </td>



                        <!-- Amount -->

                        <td>

                            ₹<?php echo $row['amount']; ?>

                        </td>



                        <!-- Date -->

                        <td>

                            <?php echo $row['date']; ?>

                        </td>



                        <!-- Description -->

                        <td>

                            <?php echo $row['des']; ?>

                        </td>



                        <!-- Actions -->

                        <td>


                            <a
                                href="ManageExpense.php?edit=<?php echo $row['eid']; ?>"
                                class="btn-edit"
                            >

                                <i class="bi bi-pencil"></i>

                                Edit

                            </a>



                            <form
                                method="POST"
                                style="display:inline;"
                            >


                                <input
                                    type="hidden"
                                    name="eid"
                                    value="<?php echo $row['eid']; ?>"
                                >


                                <button
                                    type="submit"
                                    name="delete_expense"
                                    class="btn-delete"
                                >

                                    <i class="bi bi-trash"></i>

                                    Delete

                                </button>


                            </form>


                        </td>


                    </tr>


                <?php

                    }

                }

                else {

                ?>


                    <tr>

                        <td
                            colspan="6"
                            class="no-record"
                        >

                            <i class="bi bi-inbox"></i>

                            No expense records found.

                        </td>

                    </tr>


                <?php

                }

                ?>


                </tbody>


            </table>


        </div>

    </div>


</div>


<?php include "Includes/Footer.php"; ?>


</body>

</html>