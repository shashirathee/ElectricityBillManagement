<?php
include("includes/db.php");

$sql = "SELECT DATE_FORMAT(bill_date, '%Y-%m') as bill_month, SUM(bill_amount) as monthly_revenue
        FROM consumer_bills
        GROUP BY DATE_FORMAT(bill_date, '%Y-%m')
        ORDER BY bill_month DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Monthly Revenue Report</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include("navbar.php"); ?>

<div class="container">
    <div class="card">
        <h2>Monthly Revenue Report</h2>
        <div class="table-wrapper">
            <table>
                <tr>
                    <th>Month</th>
                    <th>Total Revenue (₹)</th>
                </tr>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['bill_month']; ?></td>
                    <td><?php echo number_format($row['monthly_revenue'], 2); ?></td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>

</body>
</html>
