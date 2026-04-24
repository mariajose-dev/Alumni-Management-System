<?php
// Start the session
session_start();
include 'dbconnection.php';

// Check if 'Alumni_id' exists in the session
if (isset($_SESSION['Alumni_id'])) {
    $alum_id = $_SESSION['Alumni_id'];

    // Fetch events registered by the specific alumni
    $events_query = "
        SELECT e.*
        FROM tbl_event e
        INNER JOIN tbl_event_registration r ON e.Event_id = r.Event_id
        WHERE r.Alumni_id = ? 
        AND (e.status = 1 OR e.status = 0)";

    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare($events_query);
    $stmt->bind_param("i", $alum_id);
    $stmt->execute();
    $events_result = $stmt->get_result();

    // Optional: for debugging
    if ($events_result->num_rows === 0) {
        echo "No events found for this specific alumni.";
    }
} else {
    echo "Alumni ID is not set in the session. Please log in again.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Events</title>
    <link rel="stylesheet" href="styles.css"> <!-- Your CSS file -->
    <style>
        /* Container for events and sidebar */
        .container {
            margin-left: 20px;
            margin-right: 20px;
        }

        /* Event list */
        .event-list {
            width: 100%;
        }


        /* Event table styling */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th, table td {
            padding: 10px;
            text-align: left;
        }

        table th {
            background-color: #ffafbd;
            color: white;
        }

        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* Add some margin and spacing between the events */
        table tr {
            border-bottom: 1px solid #ddd;
        }

        /* Event image styling */
        img {
            border-radius: 8px;
            width: 100px;
            height: 100px;
        }

        /* Link styling for event details */
        a {
            color: #ffafbd;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            color: #d79a94;
        }
        .event-photo {
            width: 150px;
            height: 200px;
            object-fit: cover;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 2px 2px 8px rgba(0, 0, 0, 0.1);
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

    <h1><center>Registered Events</center></h1>

    <div class="container">
        <div class="event-list">
            <table>
                <tr>
                    <th>Event Photo</th>
                    <th>Event Name</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Location</th>
                    <th>Details</th>
                </tr>

                <?php if (isset($events_result) && $events_result->num_rows > 0): ?>
                    <?php while ($event = $events_result->fetch_assoc()): ?>
                        <tr>
                            <td>
                            <?php if (!empty($event['Event_photo'])) {
                                // Assuming Event_photo is a blob, convert it to base64 for display
                                echo '<img src="data:image/jpeg;base64,' . htmlspecialchars($event['Event_photo']) . '" alt="Event Photo" class="event-photo">';
                                } else {
                                // Default image if no photo is found
                                echo "No image";
                            }
                            ?>
                        </td>
                            <td><?php echo htmlspecialchars($event['Event_name']); ?></td>
                            <td><?php 
    $date = new DateTime($event['Event_date']);
    echo htmlspecialchars($date->format('jS F Y'));
?></td>
                            <td><?php echo htmlspecialchars(date("F j, Y g:i A", strtotime($event['Event_date']))); ?></td>
                            <td><?php echo htmlspecialchars($event['Event_loc']); ?></td>
                            <td>
                                <a href="cyber.php?event_id=<?php echo $event['Event_id']; ?>">View Details</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">No registered events found.</td>
                    </tr>
                <?php endif; ?>
            </table>
        </div>
    </div>

</body>
</html>

<?php
// Close database connection
$stmt->close();
$conn->close();
?>