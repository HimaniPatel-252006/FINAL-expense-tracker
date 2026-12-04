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
$amount = "";
$source = "";
$date = "";


// ======================================
// DELETE INCOME
// ======================================

if (isset($_POST['delete_income'])) {

    $incomeid = intval($_POST['incomeid']);

    if ($incomeid > 0) {

        $query = "DELETE FROM income
                  WHERE incomeid='$incomeid'
                  AND uid='$uid'";

        if (mysqli_query($conn, $query)) {

            if (mysqli_affected_rows($conn) > 0) {

                $message = "Income deleted successfully.";

            } else {

                $error = "Income not found.";

            }

        } else {

            $error = "Unable to delete income.";

        }
    }
}


// ======================================
// EDIT INCOME - GET DATA
// ======================================

if (isset($_GET['edit'])) {

    $edit_id = intval($_GET['edit']);

    if ($edit_id > 0) {

        $query = "SELECT incomeid, amount, source, date
                  FROM income
                  WHERE incomeid='$edit_id'
                  AND uid='$uid'";

        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {

            $row = mysqli_fetch_assoc($result);

            $amount = $row['amount'];
            $source = $row['source'];
            $date = $row['date'];

        } else {

            $error = "Income not found.";
            $edit_id = 0;

        }
    }
}


// ======================================
// ADD / UPDATE INCOME
// ======================================

if (isset($_POST['save_income'])) {

    $amount = trim($_POST['amount']);
    $source = trim($_POST['source']);
    $date = $_POST['date'];

    $incomeid = intval($_POST['incomeid']);


    // Validation

    if (
        empty($amount) ||
        empty($source) ||
        empty($date)
    ) {

        $error = "Please fill all required fields.";

    }

    elseif (!is_numeric($amount) || $amount <= 0) {

        $error = "Please enter a valid amount.";

    }

    else {

        // ======================================
        // UPDATE INCOME
        // ======================================

        if ($incomeid > 0) {

            $query = "UPDATE income
                      SET
                      amount='$amount',
                      source='$source',
                      date='$date'
                      WHERE incomeid='$incomeid'
                      AND uid='$uid'";

            if (mysqli_query($conn, $query)) {

                $message = "Income updated successfully.";

                $edit_id = 0;
                $amount = "";
                $source = "";
                $date = "";

            } else {

                $error = "Unable to update income.";

            }

        }


        // ======================================
        // ADD INCOME
        // ======================================

        else {

            $query = "INSERT INTO income
                      (uid, amount, source, date)
                      VALUES
                      ('$uid',
                       '$amount',
                       '$source',
                       '$date')";

            if (mysqli_query($conn, $query)) {

                $message = "Income added successfully.";

                $amount = "";
                $source = "";
                $date = "";

            } else {

                $error = "Unable to add income.";

            }
        }
    }
}


// ======================================
// FETCH USER INCOME
// ======================================

$query = "SELECT
          incomeid,
          amount,
          source,
          date
          FROM income
          WHERE uid='$uid'
          ORDER BY date DESC, incomeid DESC";

$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Manage Income</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <style>

    body {
        margin: 0;
        background: #E3F2FD;
        font-family: Arial, sans-serif;
    }

    .main-content {
        margin-left: 250px;
        padding: 20px 25px;
        min-height: 100vh;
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

    .income-card,
    .table-card {
        background: white;
        border-radius: 7px;
        box-shadow: 0 2px 7px rgba(0,0,0,0.10);
        overflow: hidden;
    }

    .income-card {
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

    .form-control {
        height: 36px;
        font-size: 13px;
        border: 1px solid #b8c5d6;
        border-radius: 5px;
        padding: 5px 10px;
    }

    .form-control:focus {
        border-color: #525EA7;
        box-shadow: 0 0 0 0.15rem rgba(82,94,167,0.15);
    }

    .form-body .mb-3 {
        margin-bottom: 10px !important;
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

    .btn-submit:hover {
        background: #414b8d;
        color: white;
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

    .btn-cancel:hover {
        background: #64B5F6;
        color: #1f3c55;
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
        font-weight: 600;
    }

    td {
        padding: 7px 10px;
        border-bottom: 1px solid #e5e5e5;
        vertical-align: middle;
    }

    tr:hover {
        background: #F4FAFF;
    }

    .btn-edit {
        display: inline-block;
        background: #525EA7;
        color: white;
        padding: 5px 9px;
        border-radius: 4px;
        text-decoration: none;
        font-size: 12px;
        margin-right: 3px;
    }

    .btn-edit:hover {
        background: #414b8d;
        color: white;
    }

    .btn-delete {
        background: #dc3545;
        color: white;
        border: none;
        padding: 5px 9px;
        border-radius: 4px;
        font-size: 12px;
        cursor: pointer;
    }

    .btn-delete:hover {
        background: #bb2d3b;
    }

    .no-record {
        text-align: center;
        padding: 18px;
        color: #777;
        font-size: 13px;
    }

    @media (max-width: 768px) {

        .main-content {
            margin-left: 0;
            padding: 15px;
        }

    }

    </style>

</head>


<body>


<?php include "Includes/ExpensHeader.php"; ?>

<?php include "Includes/Navbar.php"; ?>

<?php include "Includes/Slidebar.php"; ?>


<div class="main-content">


    <div class="page-title">

        <i class="bi bi-cash-stack"></i>
        Manage Income

    </div>


    <?php if (!empty($message)) { ?>

        <div class="alert alert-success validation-message">

            <i class="bi bi-check-circle"></i>

            <?php echo $message; ?>

        </div>

    <?php } ?>


    <?php if (!empty($error)) { ?>

        <div class="alert alert-danger validation-message">

            <i class="bi bi-exclamation-circle"></i>

            <?php echo $error; ?>

        </div>

    <?php } ?>


    <!-- ADD / EDIT INCOME -->

    <div class="income-card">

        <div class="card-header-custom">

            <?php if ($edit_id > 0) { ?>

                <i class="bi bi-pencil-square"></i>
                Edit Income

            <?php } else { ?>

                <i class="bi bi-plus-circle"></i>
                Add Income

            <?php } ?>

        </div>


        <div class="form-body">

            <form method="POST">

                <input
                    type="hidden"
                    name="incomeid"
                    value="<?php echo $edit_id; ?>"
                >


                <div class="row">


                    <div class="col-md-4">

                        <label class="form-label">
                            Amount
                        </label>

                        <input
                            type="number"
                            name="amount"
                            class="form-control"
                            placeholder="Enter amount"
                            step="0.01"
                            min="0"
                            value="<?php echo $amount; ?>"
                            required
                        >

                    </div>


                    <div class="col-md-4">

                        <label class="form-label">
                            Source
                        </label>

                        <input
                            type="text"
                            name="source"
                            class="form-control"
                            placeholder="Enter income source"
                            value="<?php echo $source; ?>"
                            required
                        >

                    </div>


                    <div class="col-md-4">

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


                </div>


                <div class="mt-2">

                    <button
                        type="submit"
                        name="save_income"
                        class="btn-submit"
                    >

                        <?php if ($edit_id > 0) { ?>

                            <i class="bi bi-check-circle"></i>
                            Update Income

                        <?php } else { ?>

                            <i class="bi bi-plus-circle"></i>
                            Add Income

                        <?php } ?>

                    </button>


                    <?php if ($edit_id > 0) { ?>

                        <a
                            href="ManageIncome.php"
                            class="btn-cancel"
                        >

                            <i class="bi bi-x-circle"></i>
                            Cancel

                        </a>

                    <?php } ?>

                </div>


            </form>

        </div>

    </div>


    <!-- INCOME TABLE -->

    <div class="table-card">

        <div class="table-header">

            <i class="bi bi-table"></i>
            Income Records

        </div>


        <div class="table-container">

            <table>

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Source</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Actions</th>

                    </tr>

                </thead>


                <tbody>


                <?php

                if ($result && mysqli_num_rows($result) > 0) {

                    while ($row = mysqli_fetch_assoc($result)) {

                ?>

                    <tr>

                        <td>
                            <?php echo $row['incomeid']; ?>
                        </td>


                        <td>
                            <?php echo $row['source']; ?>
                        </td>


                        <td>
                            ₹<?php echo $row['amount']; ?>
                        </td>


                        <td>
                            <?php echo $row['date']; ?>
                        </td>


                        <td>


                            <a
                                href="ManageIncome.php?edit=<?php echo $row['incomeid']; ?>"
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
                                    name="incomeid"
                                    value="<?php echo $row['incomeid']; ?>"
                                >


                                <button
                                    type="submit"
                                    name="delete_income"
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

                } else {

                ?>

                    <tr>

                        <td
                            colspan="5"
                            class="no-record"
                        >

                            <i class="bi bi-inbox"></i>

                            No income records found.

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


<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js">
</script>


</body>

</html>