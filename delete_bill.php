<?php
include("includes/db.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM consumer_bills WHERE id='$id'");
}

header("Location: view_bills.php");
exit();
