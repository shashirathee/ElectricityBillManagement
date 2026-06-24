<?php
include("includes/db.php");
$message = "";

function calculateBill($units) {
    if ($units <= 100) {
        return $units * 5;
    } elseif ($units <= 300) {
        return (100 * 5) + (($units - 100) * 7);
    } else {
        return (100 * 5) + (200 * 7) + (($units - 300) * 10);
    }
}

if (isset($_POST['add_bill'])) {
    $consumer_id = $_POST['consumer_id'];
    $consumer_name = $_POST['consumer_name'];
    $meter_number = $_POST['meter_number'];
    $previous_reading = (int)$_POST['previous_reading'];
    $current_reading = (int)$_POST['current_reading'];
    $bill_date = $_POST['bill_date'];

    if ($current_reading < $previous_reading) {
        $message = "<div class='message error'>Current reading cannot be less than previous reading.</div>";
    } else {
        $units_consumed = $current_reading - $previous_reading;
        $bill_amount = calculateBill($units_consumed);

        $sql = "INSERT INTO consumer_bills
                (consumer_id, consumer_name, meter_number, previous_reading, current_reading, units_consumed, bill_amount, bill_date)
                VALUES
                ('$consumer_id', '$consumer_name', '$meter_number', '$previous_reading', '$current_reading', '$units_consumed', '$bill_amount', '$bill_date')";

        if (mysqli_query($conn, $sql)) {
            $message = "<div class='message success'>Bill added successfully.</div>";
        } else {
            $message = "<div class='message error'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Bill</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include("navbar.php"); ?>

<div class="container">
    <div class="card">
        <h2>Add New Bill</h2>
        <?php echo $message; ?>
        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Consumer ID</label>
                    <input type="text" name="consumer_id" required>
                </div>

                <div class="form-group">
                    <label>Consumer Name</label>
                    <input type="text" name="consumer_name" required>
                </div>

                <div class="form-group">
                    <label>Meter Number</label>
                    <input type="text" name="meter_number" required>
                </div>

                <div class="form-group">
                    <label>Previous Reading</label>
                    <input type="number" name="previous_reading" required>
                </div>

                <div class="form-group">
                    <label>Current Reading</label>
                    <input type="number" name="current_reading" required>
                </div>

                <div class="form-group">
                    <label>Bill Date</label>
                    <input type="date" name="bill_date" required>
                </div>
            </div>
            <br>
            <button type="submit" name="add_bill" class="btn btn-primary">Add Bill</button>
        </form>
    </div>
</div>

</body>
</html>
