<?php
// Database connection
$host = "localhost";
$username = "root";
$password = "";
$database = "mini_ams";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch events for the dropdown
$events_query = "SELECT Event_id, Event_name FROM tbl_event";
$events_result = $conn->query($events_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Participants & Feedback</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            background-color: #caf0f8;
        }

        .container {
    max-width: 900px;
    margin: 0 auto;
    background:  #FAF9F6;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    margin-top:50px;
}
        .admindashbtn a{
            position: absolute;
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
            margin-top: 20px; /* Adds space above the button to push it down */
            margin-left: 10px;
            display: inline-block; /* Ensures the margin-top applies correctly */
        }
        table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 10px;
    text-align: left;
    border-bottom: 1px solid #ddd;
    font-weight:bold ;
}

th {
    background-color: #007BFF;
    color: white;
}
button[type='submit']{
            width: 20%;
            padding: 10px;
            background-color: #007BFF;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
            display: block;        /* Makes the button a block element */
            margin: 0 auto;       /* Centers the button horizontally */
        }
    </style>
    
</head>
<body>
<div class="admindashbtn">
<a href="dash.php">Go to Admin Dashboard</a>
</div>
<div class="container">
    <h1>Event Participants & Feedback</h1>
    <form method="POST" action="">
        <label for="event">Event:</label>
        <select name="event_id" id="event">
            <option value="">--Select Event--</option>
            <?php
            if ($events_result->num_rows > 0) {
                while ($row = $events_result->fetch_assoc()) {
                    echo "<option value='" . $row['Event_id'] . "'>" . $row['Event_name'] . "</option>";
                }
            }
            ?>
        </select>
        <button type="submit">Submit</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['event_id'])) {
        $event_id = intval($_POST['event_id']);

        // Check if the event is over
        $event_check_query = "SELECT Event_name, Event_date FROM tbl_event WHERE Event_id = ?";
        $stmt = $conn->prepare($event_check_query);
        $stmt->bind_param("i", $event_id);
        $stmt->execute();
        $stmt->bind_result($event_name, $event_date);
        $stmt->fetch();
        $stmt->close();
        
// Set the timezone to Kerala (Indian Standard Time)
date_default_timezone_set('Asia/Kolkata');

// Get the current date and time in Kerala timezone
$current_date = date("Y-m-d H:i:s");

// Compare the event date with the current date
if ($event_date < $current_date) {
    echo "<p style='color: red;'>The event <strong>$event_name</strong> is over. Feedback details are displayed below.</p>";
} else {
    echo "<p style='color: green;'>The event <strong>$event_name</strong> is upcoming or ongoing.</p>";
}

        

        $feedback_query = "
            SELECT 
                e.Event_id, 
                r.Registration_id, 
                a.Alumni_name, 
                COALESCE(f.Feedback_text, '-') AS Feedback_text, 
                COALESCE(f.Rating, '-') AS Rating, 
                COALESCE(f.Feedback_date, '-') AS Feedback_date
            FROM tbl_event_registration r
            JOIN tbl_alumni a ON r.Alumni_id = a.Alumni_id
            JOIN tbl_event e ON r.Event_Id = e.Event_id
            LEFT JOIN tbl_event_feedback f ON r.Registration_id = f.Registration_id
            WHERE r.Event_Id = ?
        ";

        $stmt = $conn->prepare($feedback_query);
        $stmt->bind_param("i", $event_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo "<table>";
            echo "<tr><th>Registration ID</th><th>Participant Name</th><th>Feedback Text</th><th>Rating(out of 5)</th><th>Feedback Date</th></tr>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['Registration_id'] . "</td>";
                echo "<td>" . $row['Alumni_name'] . "</td>";
                echo "<td>" . $row['Feedback_text'] . "</td>";
                echo "<td>" . $row['Rating'] . "</td>";
                echo "<td>" . $row['Feedback_date'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No participants found for the selected event.</p>";
        }

        $stmt->close();
    }

    $conn->close();
    ?>
    </div>
</body>
</html>
