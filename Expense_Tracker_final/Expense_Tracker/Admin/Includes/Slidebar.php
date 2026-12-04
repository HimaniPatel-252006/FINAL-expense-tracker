<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <style>

    .sidebar {

        position: fixed;
        top: 65px;
        left: 0;

        width: 230px;
        height: 150%;
        background-color: #124d98;
        padding-top: 20px;
        z-index: 999;

    }


    .sidebar-menu a {

        display: flex;

        align-items: center;

        gap: 12px;

        color: white;

        text-decoration: none;

        padding: 14px 22px;

        font-size: 15px;

        transition: 0.2s;

    }


    .sidebar-menu a:hover {

        background-color: #2196e8;

    }


    .sidebar-menu a.active {

        background-color: #2196e8;

    }


    .sidebar-menu span {

        width: 22px;

        text-align: center;

    }

</style>
</head>
<body>
    <aside class="sidebar">

    <div class="sidebar-menu">

        <a href="Dashboard.php" class="active">
          
            Dashboard
        </a>

        <a href="ManageExpense.php">
           
            Manage Expense
        </a>

        <a href="ManageIncome.php">
           
            Manage Income
        </a>

        <a href="Search.php">
           
            Search 
        </a>

        <a href="EditProfile.php">   
            Edit Profile
        </a>

    </div>

</aside>
</body>
</html>




