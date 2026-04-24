<?php

session_start();
include 'dbconnection.php';


$alumni_id = $_SESSION['Alumni_id'];

// Set timezone to Asia/Kolkata
date_default_timezone_set('Asia/Kolkata');
$current_date = date('Y-m-d H:i:s');



// Fetch events the alumni has registered for
$sql = "SELECT e.Event_id, e.Event_name, e.Event_date, e.fee, e.status
        FROM tbl_event_registration er
        INNER JOIN tbl_event e ON er.Event_id = e.Event_id
        WHERE er.Alumni_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $alumni_id);
$stmt->execute();
$result = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Fee Payment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        .pay-btn {
            padding: 8px 12px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        .pay-btn:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }
        .alumnidashbtn a{
            text-decoration: none;
            background-color: #007BFF; /* Bright blue background */
            color: white; /* White text */
            border: none; /* No border */
            cursor: pointer; /* Pointer cursor on hover */
            font-weight: bold;
            /* Adjust these properties to change the button size */
            padding: 10px 15px; /* Reduced padding */
            font-size: 14px; /* Smaller font size */
            border-radius: 4px; /* Less rounded corners */
            margin-top: 40px; /* Adds space above the button to push it down */
            margin-left: 40px;
            display: inline-block; /* Ensures the margin-top applies correctly */
        }
    </style>
</head>
<body>
<div class="alumnidashbtn">
        <a href="alumnidashboard.php">Go to Alumni Dashboard</a>
    </div>
    <h2>Registered Events and Payment</h2>
    <table>
        <thead>
            <tr>
                <th>Event Name</th>
                <th>Fee (INR)</th>
                <th>Event Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['Event_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['fee']); ?></td>
                        <td><?php echo htmlspecialchars(date('d-m-Y H:i', strtotime($row['Event_date']))); ?></td>
                        <td>
                            <?php
                            if ($row['Event_date'] < $current_date) {
                                echo "Event Over";
                            } else {
                                echo "Upcoming";
                            }
                            ?>
                        </td>
                        <td>
                            <?php if ($row['Event_date'] >= $current_date && $row['status'] == 1): ?>
                                <form action="pay_event_fee.php" method="POST">
                                    <input type="hidden" name="Event_id" value="<?php echo $row['Event_id']; ?>">
                                    <input type="hidden" name="Alumni_id" value="<?php echo $alumni_id; ?>">
                                    <button type="submit" class="pay-btn">Pay</button>
                                </form>
                            <?php else: ?>
                                <button class="pay-btn" disabled>Pay</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No registered events found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
