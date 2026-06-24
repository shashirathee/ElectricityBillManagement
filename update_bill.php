<?php
include("includes/db.php");
$message = "";

function calculateBill($units) {
    if ($units <= 100) return $units * 5;
    elseif ($units <= 300) return (100 * 5) + (($units - 100) * 7);
    else return (100 * 5) + (200 * 7) + (($units - 300) * 10);
}

$id = $_GET['id'];
$getData = mysqli_query($conn, "SELECT * FROM consumer_bills WHERE id='$id'");
$data = mysqli_fetch_assoc($getData);

if (isset($_POST['update_bill'])) {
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

        $sql = "UPDATE consumer_bills SET
                consumer_id='$consumer_id',
                consumer_name='$consumer_name',
                meter_number='$meter_number',
                previous_reading='$previous_reading',
                current_reading='$current_reading',
                units_consumed='$units_consumed',
                bill_amount='$bill_amount',
                bill_date='$bill_date'
                WHERE id='$id'";

        if (mysqli_query($conn, $sql)) {
            header("Location: view_bills.php");
            exit();
        } else {
            $message = "<div class='message error'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Bill</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include("navbar.php"); ?>

<div class="container">
    <div class="card">
        <h2>Update Bill</h2>
        <?php echo $message; ?>
        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Consumer ID</label>
                    <input type="text" name="consumer_id" value="<?php echo $data['consumer_id']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Consumer Name</label>
                    <input type="text" name="consumer_name" value="<?php echo $data['consumer_name']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Meter Number</label>
                    <input type="text" name="meter_number" value="<?php echo $data['meter_number']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Previous Reading</label>
                    <input type="number" name="previous_reading" value="<?php echo $data['previous_reading']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Current Reading</label>
                    <input type="number" name="current_reading" value="<?php echo $data['current_reading']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Bill Date</label>
                    <input type="date" name="bill_date" value="<?php echo $data['bill_date']; ?>" required>
                </div>
            </div>
            <br>
            <button type="submit" name="update_bill" class="btn btn-primary">Update Bill</button>
        </form>
    </div>
</div>

</body>
</html>
