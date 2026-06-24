<?php
include("includes/db.php");

$totalBillsQuery = mysqli_query($conn, "SELECT COUNT(*) as total_bills FROM consumer_bills");
$totalBills = mysqli_fetch_assoc($totalBillsQuery)['total_bills'];

$totalRevenueQuery = mysqli_query($conn, "SELECT SUM(bill_amount) as total_revenue FROM consumer_bills");
$totalRevenue = mysqli_fetch_assoc($totalRevenueQuery)['total_revenue'];
if (!$totalRevenue) $totalRevenue = 0;

$highestQuery = mysqli_query($conn, "SELECT * FROM consumer_bills ORDER BY units_consumed DESC LIMIT 1");
$highest = mysqli_fetch_assoc($highestQuery);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include("navbar.php"); ?>

<div class="container">
    <h2 style="margin-top:20px;">Dashboard</h2>

    <div class="stats-grid">
        <div class="stat-box">
            <h3>Total Bills</h3>
            <p><?php echo $totalBills; ?></p>
        </div>
        <div class="stat-box">
            <h3>Total Revenue</h3>
            <p>₹ <?php echo number_format($totalRevenue, 2); ?></p>
        </div>
        <div class="stat-box">
            <h3>Highest Units</h3>
            <p><?php echo $highest ? $highest['units_consumed'] . " units" : "No data"; ?></p>
        </div>
    </div>

    <?php if ($highest) { ?>
    <div class="card">
        <h3>Highest Consumption Consumer</h3>
        <p><strong>Name:</strong> <?php echo $highest['consumer_name']; ?></p>
        <p><strong>Consumer ID:</strong> <?php echo $highest['consumer_id']; ?></p>
        <p><strong>Units:</strong> <?php echo $highest['units_consumed']; ?></p>
        <p><strong>Bill Amount:</strong> ₹<?php echo $highest['bill_amount']; ?></p>
    </div>
    <?php } ?>
</div>

</body>
</html>
