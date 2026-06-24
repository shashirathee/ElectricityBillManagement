<?php
include("includes/db.php");
$result = mysqli_query($conn, "SELECT * FROM consumer_bills ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Bills</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include("navbar.php"); ?>

<div class="container">
    <div class="card">
        <h2>All Consumer Bills</h2>
        <div class="table-wrapper">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Consumer ID</th>
                    <th>Name</th>
                    <th>Meter No.</th>
                    <th>Prev</th>
                    <th>Current</th>
                    <th>Units</th>
                    <th>Amount (₹)</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['consumer_id']; ?></td>
                    <td><?php echo $row['consumer_name']; ?></td>
                    <td><?php echo $row['meter_number']; ?></td>
                    <td><?php echo $row['previous_reading']; ?></td>
                    <td><?php echo $row['current_reading']; ?></td>
                    <td><?php echo $row['units_consumed']; ?></td>
                    <td><?php echo $row['bill_amount']; ?></td>
                    <td><?php echo $row['bill_date']; ?></td>
                    <td>
                        <a href="update_bill.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">Edit</a>
                        <a href="delete_bill.php?id=<?php echo $row['id']; ?>" class="btn btn-danger" onclick="return confirm('Delete this bill?')">Delete</a>
                        <a href="print_bill.php?id=<?php echo $row['id']; ?>" class="btn btn-success">Print</a>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>

</body>
</html>
