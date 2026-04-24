<?php
// Start the session
session_start();
include 'dbconnection.php';

    $events_query = "
        SELECT e.*
        FROM tbl_event e
    ";
    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare($events_query);
    $stmt->execute();
    $events_result = $stmt->get_result();
    function isBase64Encoded($data) {
        $decoded = base64_decode($data, true);
        // Check if decoding is successful and re-encoded data matches the original
        return $decoded !== false && base64_encode($decoded) === $data;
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
        body { background-color: #caf0f8; }
        /* Container for events and sidebar */
        .container {
            display: flex;
            justify-content: space-between;
            margin: 20px;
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
            background-color: #007BFF;
            color: white;
        }

        table tr {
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
            color: black;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            color: #007BFF;
        }

        .event-photo {
            width: 150px;
            height: 200px;
            object-fit: cover;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 2px 2px 8px rgba(0, 0, 0, 0.1);
        }

        .staffdashbtn a {
            text-decoration: none;
            background-color: #007BFF; /* Bright blue background */
            color: white; /* White text */
            border: none; /* No border */
            cursor: pointer; /* Pointer cursor on hover */
            font-weight: bold;
            padding: 10px 15px;
            font-size: 14px;
            border-radius: 4px;
            margin-top: 40px;
            margin-left: 40px;
            display: inline-block;
        }

        /* CSS for reminder container */
        .reminder-container {
            background-color: #fffae6;
            padding: 10px;
            border: 1px solid #ffe082;
            border-radius: 5px;
            font-size: 14px;
            color: #e57373;
            text-align: center;
        }

        .reminder-container strong {
            color: #d32f2f;
        }
        table {
    margin-left: auto;
    margin-right: auto;
    width: 80%; /* Optional: Set a fixed width for the table */
}
    </style>
</head>
<body>
<div class="staffdashbtn">
    <a href="staffdashboard.php">Go to Staff Dashboard</a>
</div>

<h1><center>Available Events</center></h1>

<div class="container">
    <!-- Event list -->
    <div class="event-list">
        <table>
            <tr>
                <th>Event Photo</th>
                <th>Event Name</th>
                <th>Date</th>
                <th>Time</th>
                <th>Location</th>
                <th>Reminder</th>
            </tr>

            <?php if (isset($events_result) && $events_result->num_rows > 0): ?>
                <?php while ($event = $events_result->fetch_assoc()): ?>
                    <?php
                    // Get the current time
                    $current_time = new DateTime();

                    // Get the event date
                    $event_date = new DateTime($event['Event_date']);

                    // Calculate the difference between the event date and current date
                    $interval = $current_time->diff($event_date);

                    // Determine if the event is in the future
                    $is_future_event = $current_time < $event_date;
                    ?>
                    <tr>
                        <td>
                            <?php
                            // Display image if available in database
                            if (!empty($event['Event_photo'])) {
                                if (isBase64Encoded($event['Event_photo'])) {
                                    // First Case: Display Base64-encoded photo (direct output)
                                    echo '<img src="data:image/jpeg;base64,' . htmlspecialchars($event['Event_photo']) . '" alt="Event Photo" class="event-photo">';
                                } else {
                                    // Second Case: Convert to Base64 and display
                                    echo '<img src="data:image/jpeg;base64,' . base64_encode($event['Event_photo']) . '" alt="Event Photo" class="event-photo">';
                                }
                            } else {
                                // Third Case: No image available
                                echo '<p>No image available for this event.</p>';
                            }
                            
                            ?>
                        </td>
                        <td>
    <a href="cyber.php?event_id=<?php echo $event['Event_id']; ?>">
        <?php echo htmlspecialchars($event['Event_name']); ?>
    </a>
</td>

                        <td><?php echo htmlspecialchars((new DateTime($event['Event_date']))->format('jS F Y')); ?></td>
                        <td><?php echo htmlspecialchars(date("g:i A", strtotime($event['Event_date']))); ?></td>
                        <td><?php echo htmlspecialchars($event['Event_loc']); ?></td>
                        <td>
                            <div class="reminder-container">
                                <p>
                                <?php
date_default_timezone_set('Asia/Kolkata');
$current_time = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
$event_date = new DateTime($event['Event_date'], new DateTimeZone('Asia/Kolkata'));
$interval = $current_time->diff($event_date);

if ($is_future_event) {
    $remaining_text = [];
    if ($interval->y > 0) $remaining_text[] = $interval->y . " year" . ($interval->y > 1 ? 's' : '');
    if ($interval->m > 0) $remaining_text[] = $interval->m . " month" . ($interval->m > 1 ? 's' : '');
    if ($interval->d > 0) $remaining_text[] = $interval->d . " day" . ($interval->d > 1 ? 's' : '');
    if ($interval->h > 0) $remaining_text[] = $interval->h . " hour" . ($interval->h > 1 ? 's' : '');
    if ($interval->i > 0) $remaining_text[] = $interval->i . " minute" . ($interval->i > 1 ? 's' : '');
    
    echo implode(", ", $remaining_text) . " left until the event.";
} else {
    echo "This event is over.";
}
?>
                                </p>
                            </div>
                        </td>

                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>
        </table>
    </div>

</div>

</body>
</html>
