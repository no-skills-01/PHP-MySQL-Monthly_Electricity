<?php
$servername = "mysql";
$username = "php-user";
$password = "password";
$dbname = "mydb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Bill calculation function
function calculateBill($units) {
    if ($units <= 50) {
        return $units * 3.5;
    } elseif ($units <= 150) {
        return (50 * 3.5) + (($units - 50) * 4.0);
    } elseif ($units <= 250) {
        return (50 * 3.5) +
               (100 * 4.0) +
               (($units - 150) * 5.2);
    } else {
        return (50 * 3.5) +
               (100 * 4.0) +
               (100 * 5.2) +
               (($units - 250) * 6.5);
    }
}

// Insert into DB
if (isset($_POST['month']) && isset($_POST['units'])) {

    $month = $_POST['month'];
    $units = intval($_POST['units']);
    $billAmount = calculateBill($units);

    $stmt = $conn->prepare("INSERT INTO monthly_bills (month, units, bill_amount) VALUES (?, ?, ?)");
    $stmt->bind_param("sid", $month, $units, $billAmount);
    $stmt->execute();
    $stmt->close();
}

// Fetch all bills
$result = $conn->query("SELECT * FROM monthly_bills ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Electricity Bill Calculator</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">
<div class="container mt-5">

    <div class="card p-4 mb-4">
        <h3>Electricity Bill Calculator</h3>

        <form method="post">
            <div class="mb-3">
                <label>Select Month</label>
                <select name="month" class="form-control" required>
                    <option value="">-- Select Month --</option>
                    <option>January</option>
                    <option>February</option>
                    <option>March</option>
                    <option>April</option>
                    <option>May</option>
                    <option>June</option>
                    <option>July</option>
                    <option>August</option>
                    <option>September</option>
                    <option>October</option>
                    <option>November</option>
                    <option>December</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Units Consumed</label>
                <input type="number" name="units" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">
                Add Bill
            </button>
        </form>
    </div>

    <?php if ($result->num_rows > 0) { ?>

    <div class="card p-4">
        <h4>Monthly Bill Details</h4>

        <table class="table table-bordered mt-3">
            <tr>
                <th>Month</th>
                <th>Units</th>
                <th>Bill Amount (₹)</th>
            </tr>

            <?php
            $total = 0;
            $count = 0;

            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['month']}</td>
                        <td>{$row['units']}</td>
                        <td>₹ " . number_format($row['bill_amount'], 2) . "</td>
                      </tr>";

                $total += $row['bill_amount'];
                $count++;
            }

            $average = $count > 0 ? $total / $count : 0;
            ?>
        </table>

        <p><strong>Average Electricity Bill:</strong>
           ₹ <?php echo number_format($average, 2); ?>
        </p>
    </div>

    <?php } ?>

</div>
</body>
</html>
