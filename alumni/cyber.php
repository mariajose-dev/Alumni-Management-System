<?php
// Include the database connection
require_once 'dbconnection.php';

// Update the status of expired events
$update_status_query = "UPDATE tbl_event SET status = 0 WHERE Event_date < NOW() AND status = 1";
$conn->query($update_status_query);

// Start the session at the top
session_start();

// Get the event ID from the URL
$current_event_id = $_GET['event_id'] ?? null;

// Fetch the details of the current event
$event_query = "SELECT * FROM tbl_event WHERE Event_id = ?";
$stmt = $conn->prepare($event_query);
$stmt->bind_param("i", $current_event_id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();
if (isset($_SESSION['Alumni_id'])) {
    $alum_id = $_SESSION['Alumni_id'];}
    date_default_timezone_set('Asia/Kolkata');
    $current_time = date('Y-m-d H:i:s');
    
    $other_events_query = "
        SELECT e.* 
        FROM tbl_event e 
        WHERE e.Event_id != ? 
        AND e.status = 1 
        AND e.Event_date > ?
        AND e.Event_id NOT IN (
            SELECT r.Event_id
            FROM tbl_event_registration r
            WHERE r.Alumni_id = ?
        )
        ORDER BY e.Event_date ASC
    ";
    
    $other_stmt = $conn->prepare($other_events_query);
    $other_stmt->bind_param("isi", $current_event_id, $current_time, $alum_id);
    $other_stmt->execute();
    $other_events = $other_stmt->get_result();


// Check if the alumni is logged in
if (!isset($_SESSION['Alumni_id'])) {
    echo "<script>alert('Please log in to register for this event.'); window.location.href = '/miniproject/home/alumnilogin.php';</script>";
    exit;
}

// Get the current time to compare with event date
$current_time = date('Y-m-d H:i:s');
$alumni_id = $_SESSION['Alumni_id'];

// Check if alumni is already registered for the event
$check_query = "SELECT * FROM tbl_event_registration WHERE Alumni_id = ? AND Event_id = ?";
$check_stmt = $conn->prepare($check_query);
$check_stmt->bind_param("ii", $alumni_id, $current_event_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

// Check if the event is over
$event_is_over = strtotime($event['Event_date']) < strtotime($current_time);

// If the form is submitted, handle registration
if (isset($_POST['register'])) {
    // Check if already registered or event is over
    if ($check_result->num_rows > 0) {
        echo "<script>
            alert('You are already registered for this event.');
            window.location.href = window.location.href; // Redirect instead of reload
        </script>";
        exit;
    }

    if ($event_is_over) {
        echo "<script>
            alert('Registration is closed for this event.');
            window.location.href = window.location.href; // Redirect instead of reload
        </script>";
        exit;
    }

    // Check event capacity
    $capacity_query = "SELECT Event_capacity, 
                              (SELECT COUNT(*) FROM tbl_event_registration WHERE Event_id = ?) AS current_registrations 
                       FROM tbl_event 
                       WHERE Event_id = ?";
    $capacity_stmt = $conn->prepare($capacity_query);
    $capacity_stmt->bind_param("ii", $current_event_id, $current_event_id);
    $capacity_stmt->execute();
    $capacity_result = $capacity_stmt->get_result();
    
    if ($capacity_row = $capacity_result->fetch_assoc()) {
        // Check if current registrations have reached or exceeded capacity
        if ($capacity_row['current_registrations'] >= $capacity_row['Event_capacity']) {
            echo "<script>
                alert('Sorry, this event is full. Better luck next time!');
                window.location.href = window.location.href; // Redirect instead of reload
            </script>";
            exit;
        }
    }
    $capacity_stmt->close();

    // Register the alumni for the event
    $register_query = "INSERT INTO tbl_event_registration (Alumni_id, Event_id, Registered_at) VALUES (?, ?, NOW())";
    $stmt = $conn->prepare($register_query);
    $stmt->bind_param("ii", $alumni_id, $current_event_id);

    if ($stmt->execute()) {
        echo "<script>
            alert('Registered successfully!');
            window.location.href = window.location.href; // Redirect instead of reload
        </script>";
    } else {
        echo "<script>
            alert('Registration failed. Please try again.');
            window.history.back();
        </script>";
    }
    $stmt->close();
}

// Determine button display logic
$show_register_button = !$event_is_over && $check_result->num_rows == 0;
$show_feedback_button = $event_is_over && $check_result->num_rows > 0;



// Query to fetch feedback for the specific event
$query = "SELECT 
    f.Feedback_text, 
    f.Rating, 
    f.Feedback_date, 
    a.Alumni_name
FROM 
    tbl_event_feedback f
JOIN 
    tbl_event_registration r ON f.Registration_id = r.Registration_id
JOIN 
    tbl_alumni a ON r.Alumni_id = a.Alumni_id
WHERE 
    f.Event_id = ?
ORDER BY 
    f.Feedback_date DESC;
";

$stmt = $conn->prepare($query);

if ($stmt) {
    $stmt->bind_param("i", $current_event_id);
    $stmt->execute();
    $result = $stmt->get_result();

} else {
    echo "<script>alert('Database query failed');</script>";
}


// Close statements
$check_stmt->close();
$stmt->close();
$other_stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
       <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($event['Event_name']); ?></title>
    <style>
        /* CSS styling for the event page */
        body {
            font-family: Arial, sans-serif;
            background-color: #caf0f8;
        }
        .container {
            display: flex;
            justify-content: space-between; /* Adjusts spacing between the two boxes */
            gap: 10px; /* Adds space between the two boxes */
            margin: 20px auto;
            max-width: 1700px; /* Ensures a maximum width for the container */
        }
        .con {   
    width: 80%;
    max-width: 900px;
    padding: 20px;
    background: white;
    border: 1px solid #ddd;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
margin-left: 50px;
        }
        .event-page {
            max-width: 900px;
            margin: 20px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            flex: 4; /* Takes up more space relative to the other box */
        }
        .event-page h1 {
            color: #2b6cb0;
            font-size: 2em;
        }
        .event-description {
            font-size: 1.1em;
            color: #555555;
            line-height: 1.6;
            margin-top: 10px;
            padding: 10px;
            background-color: #e9f5ff;
            border-left: 4px solid #2b6cb0;
        }
        .event-image {
            width: 100%;
            max-width: 600px;
            height: auto;
            margin-top: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .eventrecomend-page {
            max-width: 300px;
            height: auto;
            overflow: auto;
            margin: 20px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            flex: 1; /* Takes up less space relative to the other box */
            right:20px;
        }
        button {
            background-color: #2b6cb0;
            color: #ffffff;
            padding: 10px 20px;
            font-size: 1em;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #1a4a74;
        }
        .back-button {
            margin-top: 10px;
            background-color: #555555;
        }
        .other-events h2 {
            color: #2b6cb0;
        }

        .event-link {
            display: block;
            color: #1a4a74;
            font-size: 1.1em;
            text-decoration: none;
            margin: 10px 0;
        }
        .event-link:hover {
            text-decoration: underline;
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
        .event-photo {
            width: 150px;
            height: 200px;
            object-fit: cover;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 2px 2px 8px rgba(0, 0, 0, 0.1);
        }
        a {
            text-decoration: none;
        }
        /* Event link styling */
.event-link {
    text-decoration: none;
    font-size: 18px;
    font-weight: bold;
    color: #007BFF;
    display: block;
    margin-top: 10px;
}
.feedback-list {
            margin-top: 20px;
        }
        .feedback-item {
            border-bottom: 1px solid #eee;
            padding: 10px 0;
        }
        .feedback-item p {
            font-size: 1em;
            margin: 5px 0;
        }
        .feedback-item small {
            color: #888;
        }
        .rating-stars {
            color: #f5b301;
        }
    </style>

</head>
<body>
<div class="alumnidashbtn">
    <a href="alumnidashboard.php">Go to Alumni Dashboard</a>
</div>
<div class="container"> 
    <div class="event-page">
        <h1><?php echo htmlspecialchars($event['Event_name']); ?></h1>
        <p><strong>Date:</strong> 
            <?php
            $datetime = strtotime($event['Event_date']);
            $day = date("j", $datetime);
            $suffix = date("S", $datetime);
            $formattedDate = $day . $suffix . " " . date("F Y", $datetime);
            echo htmlspecialchars($formattedDate);
            ?>
        </p>
        <p><strong>Time:</strong> 
            <?php
            $formattedTime = date("g:i A", $datetime);
            echo htmlspecialchars($formattedTime);
            ?>
        </p>
        <p><strong>Location:</strong> <?php echo htmlspecialchars($event['Event_loc']); ?></p>
        <p class="event-description"><?php echo nl2br(htmlspecialchars($event['Event_description'])); ?></p>

        <!-- Display Event Photo -->
        <?php 
function isBase64Encoded($data) {
    return base64_decode($data, true) !== false && base64_encode(base64_decode($data, true)) === $data;
}
?>

<?php if (!empty($event['Event_photo']) && isBase64Encoded($event['Event_photo'])): ?>
    <!-- First Case: Display Base64-encoded photo (direct output) -->
    <img src="data:image/jpeg;base64,<?php echo htmlspecialchars($event['Event_photo']); ?>" class="event-photo" />
<?php elseif (!empty($event['Event_photo'])): ?>
    <!-- Second Case: Display Base64-encoded photo (encoded properly) -->
    <img src="data:image/jpeg;base64,<?php echo base64_encode($event['Event_photo']); ?>" class="event-photo" />
<?php else: ?>
    <!-- Third Case: No image available -->
    <p>No image available for this event.</p>
<?php endif; ?>

        <!-- Conditional Button Display -->
        <?php if ($show_register_button): ?>
            <form method="POST">
                <input type="hidden" name="event_id" value="<?php echo htmlspecialchars($current_event_id); ?>" />
                <button type="submit" name="register">Register</button>
            </form>
        <?php elseif ($show_feedback_button): ?>
            <form action="feedback.php" method="get">
                <input type="hidden" name="event_id" value="<?php echo htmlspecialchars($current_event_id); ?>" />
                <button type="submit">Give Feedback</button>
            </form>
        <?php endif; ?>

        <!-- Back Button -->
        <form action="eventview.php" method="get">
            <button type="submit" class="back-button">Back to Events</button>
        </form>
    </div>
    <div class="eventrecomend-page">
        <div class="other-events">
            <h2>Other Events You May Like:</h2>
            <?php while ($other_event = $other_events->fetch_assoc()): ?>
                <?php if ($other_event['Event_photo']): ?>
                    <?php echo '<img src="data:image/jpeg;base64,' . htmlspecialchars($other_event['Event_photo']) . '" alt="Event Photo" class="event-photo">'; ?>
                <?php endif; ?>
                <a class="event-link" href="cyber.php?event_id=<?php echo $other_event['Event_id']; ?>">
                    <?php echo htmlspecialchars($other_event['Event_name']); ?>
                </a>
            <?php endwhile; ?>
            <?php if ($other_events->num_rows === 0): ?>
    <div class="no-events-message">
        <p>No other available events found for this alumni.</p>
    </div>
<?php endif; ?>
        </div>
    </div>
    
</div>
</div>



<div class="con">
    <h1>Participant Feedback</h1>
    <?php if (isset($result) && $result->num_rows > 0): ?>
        <div class="feedback-list">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="feedback-item">
                    <p><strong><?php  echo htmlspecialchars($row['Alumni_name']); ?></strong></p>
                    <p><?php echo htmlspecialchars($row['Feedback_text']); ?></p>
                    <p><span class="rating-stars"><?php echo str_repeat("&#9733;", intval($row['Rating'])); ?></span></p>
                    <small>Submitted on: <?php echo htmlspecialchars($row['Feedback_date']); ?></small>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p>No feedback available for this event.</p>
    <?php endif; ?>
    </div>
    </div>


</body>
</html>