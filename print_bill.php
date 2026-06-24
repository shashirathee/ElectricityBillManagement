<?php
include("includes/db.php");

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM consumer_bills WHERE id='$id'");
$bill = mysqli_fetch_assoc($result);

if (!$bill) {
    die("Bill not found");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Print Bill</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .print-area {
            max-width: 700px;
            margin: 20px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        @media print {
            .no-print {
                display: none;
            }
            body {
                background: #fff;
            }
            .print-area {
                box-shadow: none;
                margin: 0;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>

<div class="print-area">
    <h2>Electricity Bill</h2>
    <hr><br>

    <p><strong>Consumer ID:</strong> <?php echo $bill['consumer_id']; ?></p>
    <p><strong>Consumer Name:</strong> <?php echo $bill['consumer_name']; ?></p>
    <p><strong>Meter Number:</strong> <?php echo $bill['meter_number']; ?></p>
    <p><strong>Previous Reading:</strong> <?php echo $bill['previous_reading']; ?></p>
    <p><strong>Current Reading:</strong> <?php echo $bill['current_reading']; ?></p>
    <p><strong>Units Consumed:</strong> <?php echo $bill['units_consumed']; ?></p>
    <p><strong>Bill Amount:</strong> ₹<?php echo $bill['bill_amount']; ?></p>
    <p><strong>Bill Date:</strong> <?php echo $bill['bill_date']; ?></p>

    <br>
    <button onclick="window.print()" class="btn btn-primary no-print">Print Bill</button>
    <a href="view_bills.php" class="btn btn-success no-print">Back</a>
</div>

</body>
</html>
