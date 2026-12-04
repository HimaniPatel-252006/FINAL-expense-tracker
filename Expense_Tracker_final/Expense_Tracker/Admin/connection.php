<!-- <?php
    // $link=mysqli_connect("localhost","root","","expense_db") or die("Connection failed!!!".mysqli_connect_error())
?> -->
<?php

$conn = mysqli_connect("localhost", "root", "", "expense_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>
