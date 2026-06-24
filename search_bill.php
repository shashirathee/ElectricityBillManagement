<?php
include("includes/db.php");
$searchText = "";
$result = null;

if (isset($_GET['search'])) {
    $searchText = $_GET['search_text'];
    $sql = "SELECT * FROM consumer_bills
            WHERE consumer_id LIKE '%$searchText%'
            OR consumer_name LIKE '%$searchText%'
            OR meter_number LIKE '%$searchText%'
            ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Bill</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include("navbar.php"); ?>

<div class="container">
    <div class="card">
        <h2>Search Consumer Bill</h2>

        <form method="GET" class="search-box">
            <input type="text" name="search_text" placeholder="Enter Consumer ID / Name / Meter Number" required>
            <button type="submit" name="search" class="btn btn-primary">Search</button>
        </form>

        <?php if ($result) { ?>
            <div class="table-wrapper">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Consumer ID</th>
                        <th>Name</th>
                        <th>Meter No.</th>
                        <th>Units</th>
                        <th>Amount (₹)</th>
                        <th>Date</th>
                        <th>Print</th>
                    </tr>
                    <?php while($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['consumer_id']; ?></td>
                        <td><?php echo $row['consumer_name']; ?></td>
                        <td><?php echo $row['meter_number']; ?></td>
                        <td><?php echo $row['units_consumed']; ?></td>
                        <td><?php echo $row['bill_amount']; ?></td>
                        <td><?php echo $row['bill_date']; ?></td>
                        <td><a href="print_bill.php?id=<?php echo $row['id']; ?>" class="btn btn-success">Print</a></td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>
