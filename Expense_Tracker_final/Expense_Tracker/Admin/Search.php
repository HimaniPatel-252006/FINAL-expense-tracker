<?php

session_start();

include "connection.php";


/* =========================
   LOGIN CHECK
========================= */

if (!isset($_SESSION['uid'])) {

    header("Location: UserLogin.php");

    exit();

}

$uid = $_SESSION['uid'];

$search = "";


/* =========================
   GET SEARCH VALUE
========================= */

if (isset($_GET['search'])) {

    $search = trim($_GET['search']);

}


/* =========================
   SEARCH QUERY
========================= */

if ($search != "") {

    $searchValue = "%" . $search . "%";

    $query = "SELECT
                e.eid,
                e.amount,
                e.date,
                e.des,
                c.cname

              FROM expense e

              LEFT JOIN category c
              ON e.cid = c.cid

              WHERE e.uid = '$uid'

              AND (
                  c.cname LIKE '$searchValue'
                  OR e.amount LIKE '$searchValue'
                  OR e.date LIKE '$searchValue'
                  OR e.des LIKE '$searchValue'
              )

              ORDER BY e.date DESC, e.eid DESC";


} else {

    $query = "SELECT
                e.eid,
                e.amount,
                e.date,
                e.des,
                c.cname

              FROM expense e

              LEFT JOIN category c
              ON e.cid = c.cid

              WHERE e.uid = '$uid'

              ORDER BY e.date DESC, e.eid DESC";

}


$result = mysqli_query($conn, $query);


/* =========================
   AJAX LIVE SEARCH RESPONSE
========================= */

if (isset($_GET['live'])) {

    if ($result && mysqli_num_rows($result) > 0) {

        while ($row = mysqli_fetch_assoc($result)) {

?>

<tr>

    <td>
        <?php echo $row['eid']; ?>
    </td>

    <td>

        <?php

        if ($row['cname'] != "") {

            echo $row['cname'];

        } else {

            echo "N/A";

        }

        ?>

    </td>

    <td>
        ₹<?php echo $row['amount']; ?>
    </td>

    <td>
        <?php echo $row['date']; ?>
    </td>

    <td>
        <?php echo $row['des']; ?>
    </td>

</tr>

<?php

        }

    } else {

?>

<tr>

    <td colspan="5" class="no-record">

        <?php

        if ($search != "") {

            echo "No matching expense found.";

        } else {

            echo "No expense records found.";

        }

        ?>

    </td>

</tr>

<?php

    }

    exit();

}

?>


<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Search Expense</title>


    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <!-- Bootstrap Icons -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    >


    <style>

        /* =========================
           MAIN AREA
        ========================= */

        .search-page {

            margin-left: 245px;

            min-height: calc(100vh - 105px);

            background-color: #c5d4f3;

            padding: 32px 30px;

            box-sizing: border-box;

        }


        /* =========================
           PAGE TITLE
        ========================= */

        .search-page-title {

            color: #5267ad;

            font-size: 28px;

            font-weight: 600;

            margin-bottom: 18px;

        }


        .search-page-title i {

            font-size: 30px;

            margin-right: 7px;

        }


        /* =========================
           SEARCH CARD
        ========================= */

        .search-card {

            background-color: white;

            border-radius: 8px;

            overflow: hidden;

            box-shadow:
                0px 3px 8px rgba(0, 0, 0, 0.15);

            margin-bottom: 20px;

        }


        .search-card-header {

            height: 48px;

            background-color: #5668ae;

            color: white;

            display: flex;

            align-items: center;

            padding: 0 16px;

            font-size: 18px;

            font-weight: 600;

        }


        .search-card-header i {

            font-size: 19px;

            margin-right: 7px;

        }


        .search-card-body {

            padding: 16px 20px;

        }


        /* =========================
           SEARCH INPUT
        ========================= */

        .search-input {

            height: 40px;

            border: 1px solid #d9d9d9;

            border-radius: 6px;

            font-size: 16px;

            box-shadow: none !important;

        }


        .search-input:focus {

            border-color: #8bc5f0;

            box-shadow: none !important;

        }


        /* =========================
           EXPENSE RECORD CARD
        ========================= */

        .expense-record-card {

            background-color: white;

            border-radius: 8px;

            overflow: hidden;

            box-shadow:
                0px 3px 8px rgba(0, 0, 0, 0.15);

        }


        .expense-record-header {

            height: 48px;

            background-color: #5668ae;

            color: white;

            display: flex;

            align-items: center;

            padding: 0 16px;

            font-size: 18px;

            font-weight: 600;

        }


        .expense-record-header i {

            margin-right: 7px;

            font-size: 18px;

        }


        /* =========================
           TABLE
        ========================= */

        .expense-table {

            width: calc(100% - 32px);

            margin: 12px 16px;

            border-collapse: collapse;

        }


        .expense-table thead th {

            background-color: #8bc5f0;

            color: #173f63;

            font-size: 14px;

            font-weight: 600;

            padding: 10px;

            border: none;

            text-align: left;

        }


        .expense-table tbody td {

            padding: 10px;

            font-size: 14px;

            color: #222;

            border: none;

            text-align: left;

        }


        .expense-table tbody tr:hover {

            background-color: #f5f9ff;

        }


        /* =========================
           NO RECORD
        ========================= */

        .no-record {

            text-align: center !important;

            color: #777 !important;

            padding: 20px !important;

        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 992px) {

            .search-page {

                margin-left: 245px;

                padding: 25px 20px;

            }

        }


        @media (max-width: 768px) {

            .search-page {

                margin-left: 0;

                padding: 20px 15px;

            }


            .search-page-title {

                font-size: 24px;

            }

        }

    </style>

</head>


<body>


<!-- HEADER -->

<?php include "Includes/ExpensHeader.php"; ?>


<!-- NAVBAR -->

<?php include "Includes/Navbar.php"; ?>


<!-- SIDEBAR -->

<?php include "Includes/Slidebar.php"; ?>


<!-- =========================
     SEARCH PAGE
========================= -->

<div class="search-page">


    <!-- PAGE TITLE -->

    <div class="search-page-title">

        <i class="bi bi-search"></i>

        Search Expense

    </div>


    <!-- =========================
         SEARCH BOX
    ========================= -->

    <div class="search-card">


        <div class="search-card-header">

            <i class="bi bi-search"></i>

            Search Expense

        </div>


        <div class="search-card-body">


            <div class="row">


                <div class="col-md-8">


                    <input
                        type="text"
                        id="searchBox"
                        name="search"
                        class="form-control search-input"
                        placeholder="Search by category, amount, description or date..."
                        value="<?php echo $search; ?>"
                    >


                </div>


            </div>


        </div>

    </div>


    <!-- =========================
         EXPENSE RECORDS
    ========================= -->

    <div class="expense-record-card">


        <div class="expense-record-header">

            <i class="bi bi-table"></i>

            Expense Records

        </div>


        <div class="table-responsive">


            <table class="expense-table">


                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Category</th>

                        <th>Amount</th>

                        <th>Date</th>

                        <th>Description</th>

                    </tr>

                </thead>


                <tbody id="expenseTable">


<?php

if ($result && mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

?>

                    <tr>

                        <td>
                            <?php echo $row['eid']; ?>
                        </td>


                        <td>

                            <?php

                            if ($row['cname'] != "") {

                                echo $row['cname'];

                            } else {

                                echo "N/A";

                            }

                            ?>

                        </td>


                        <td>

                            ₹<?php echo $row['amount']; ?>

                        </td>


                        <td>

                            <?php echo $row['date']; ?>

                        </td>


                        <td>

                            <?php echo $row['des']; ?>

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


<!-- FOOTER -->

<?php include "Includes/Footer.php"; ?>


<!-- =========================
     AJAX LIVE SEARCH
========================= -->

<script>

function searchExpense() {


    var search =
        document.getElementById("searchBox").value;


    var xhr =
        new XMLHttpRequest();


    xhr.open(
        "GET",
        "Search.php?search="
        + encodeURIComponent(search)
        + "&live=1",
        true
    );


    xhr.onload = function() {

        if (xhr.status == 200) {

            document.getElementById(
                "expenseTable"
            ).innerHTML =
                xhr.responseText;

        }

    };


    xhr.send();

}


/* LIVE SEARCH */

document.getElementById(
    "searchBox"
).addEventListener(
    "keyup",
    function() {

        searchExpense();

    }
);

</script>


</body>

</html>