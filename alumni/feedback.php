<?php
session_start();
require_once 'dbconnection.php';


// Check if event_id is provided in the URL
if (isset($_GET['event_id']) && !empty($_GET['event_id'])) {
    $event_id = $_GET['event_id'];
} else {
    echo "<script>alert('Event ID not provided.'); window.location.href = 'eventview.php';</script>";
    exit;
}

// Check if alumni is logged in
if (!isset($_SESSION['Alumni_id'])) {
    echo "<script>alert('Please log in to provide feedback.'); window.location.href = '../home/alumnilogin.php';</script>";
    exit;
}

$alumni_name = $_SESSION['Alumni_name'];
$alumni_id = $_SESSION['Alumni_id'];

// Retrieve the event details to display event name
$event_query = "SELECT Event_name FROM tbl_event WHERE Event_id = ?";
$stmt = $conn->prepare($event_query);
$stmt->bind_param("i", $event_id);
$stmt->execute();
$event_result = $stmt->get_result();
$event = $event_result->fetch_assoc();
$stmt->close();

// Retrieve the Registration ID of the alumni for the specific event
$retrieve_registration_id_query = "SELECT Registration_id FROM tbl_event_registration WHERE Alumni_id = ? AND Event_id = ?";
$stmt = $conn->prepare($retrieve_registration_id_query);
$stmt->bind_param("ii", $alumni_id, $event_id);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

// Check if a registration exists for this alumni and event
if ($result->num_rows > 0) {
    $registration = $result->fetch_assoc();
    $registration_id = $registration['Registration_id'];
} else {
    echo "<script>alert('No registration found for this event.'); window.location.href = 'eventview.php';</script>";
    exit;
}

    // Check if feedback has already been submitted for this event
    $feedback_check_query = "SELECT Registration_id FROM tbl_event_feedback WHERE Registration_id = ?";
    $stmt = $conn->prepare($feedback_check_query);
    $stmt->bind_param("i", $registration_id);
    $stmt->execute();
    $feedback_result = $stmt->get_result();
    $stmt->close();

    if ($feedback_result->num_rows > 0) {
        // Feedback already submitted
        echo "<script>alert('You have already submitted feedback for this event.'); window.location.href = 'alumnidashboard.php';</script>";
        exit;
    }

// Handle form submission for feedback
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Trim and sanitize inputs
    $feedback = trim($_POST['feedback']);
    $rating = intval($_POST['rating']);
    $event_id = intval($_POST['event_id']);
    $registration_id = intval($_POST['registration_id']);

    // Validate feedback input
    if (empty($feedback)) {
        echo "<script>
                alert('Feedback cannot be empty.');
                window.history.back();
              </script>";
        exit;
    }

    // Validate rating input
    if (!isset($_POST['rating']) || empty($rating)) {
        echo "<script>
                alert('Please select a rating.');
                window.history.back();
              </script>";
        exit;
    }

    // Get current date for Feedback_date
    $feedback_date = date("Y-m-d H:i:s");

    // Insert feedback into the database
    $insert_feedback = "INSERT INTO tbl_event_feedback (Event_id, Registration_id, Feedback_text, Rating, Feedback_date) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_feedback);

    if ($stmt) {
        $stmt->bind_param("iisis", $event_id, $registration_id, $feedback, $rating, $feedback_date);

        if ($stmt->execute()) {
            echo "<script>alert('Thank you for your feedback!'); window.location.href = 'alumnidashboard.php';</script>";
            exit;
        } else {
            echo "<script>alert('Failed to submit feedback. Error: " . htmlspecialchars($stmt->error) . "');</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Database error: Unable to prepare statement.');</script>";
    }
}




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Feedback</title>
    <style>
            /* CSS styling */
            .feedback-form input[type="radio"] {
            margin-top: 10px; padding: 10px;
            border-radius: 5px; border: 1px solid #ccc;
        }
        .feedback-form button { 
            background-color: #007BFF; 
            color: white; 
            padding: 10px 20px; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            margin-top: 10px;
        }
        .feedback-list { 
            margin-top: 20px; }
        .feedback-item { 
            border-bottom: 1px solid #eee; 
            padding: 10px 0; }
        .feedback-item p { 
            font-size: 1em; 
        }
        .feedback-item small { 
            color: #888; 
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #caf0f8;
            display: flex;
            justify-content: center;
            padding: 20px;
        }
        .form-container {
            background-color: #FAF9F6;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            width: 50%;
            margin-top: 40px;
        }
        textarea {
            width: 98%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .star-rating {
    display: flex;
    direction: rtl; /* Stars fill from left to right */
    justify-content: left;
}

.star-rating input[type="radio"] {
    display: none;
}

.star-rating label {
    color: #ccc; /* Unfilled star color */
    font-size: 2em;
    cursor: pointer;
    transition: color 0.3s;
}

.star-rating label:hover,
.star-rating label:hover ~ label {
    color: #f5b301; /* Hover color */
}

.star-rating input[type="radio"]:checked ~ label {
    color: #ccc; /* Reset unchecked stars after selection */
}

.star-rating input[type="radio"]:checked + label,
.star-rating input[type="radio"]:checked + label ~ label {
    color: #f5b301; /* Fill stars up to the checked rating */
}


    .rating-stars {
        color: #f5b301;
    }
    button {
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
        .alumdashbtn {
            position: absolute;
            left: 20px;
        }
        input[type='submit'] {
            width: 100%;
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
<div class="alumdashbtn"><form action="alumnidashboard.php" method="get">
    <input type="submit" value="Go to Alumni Dashboard"></input>
</form></div><br>
    <div class="form-container">
        <h1>Feedback for Event: <?php echo htmlspecialchars($event['Event_name']); ?></h1>
        <form method="post" name="feedbackForm">
            <input type="hidden" name="event_id" value="<?php echo htmlspecialchars($event_id); ?>">
            <input type="hidden" name="registration_id" value="<?php echo htmlspecialchars($registration_id); ?>">
            <label>Feedback:</label>
            <textarea name="feedback" placeholder="Write your feedback here..."></textarea><br>
            <label>Please Rate the Event:</label>
            <div class="star-rating">
                <input type="radio" name="rating" value="5" id="star5" ><label for="star5">&#9733;</label>
                <input type="radio" name="rating" value="4" id="star4"><label for="star4">&#9733;</label>
                <input type="radio" name="rating" value="3" id="star3"><label for="star3">&#9733;</label>
                <input type="radio" name="rating" value="2" id="star2"><label for="star2">&#9733;</label>
                <input type="radio" name="rating" value="1" id="star1"><label for="star1">&#9733;</label>
            </div>
            <button type="submit" name="submit">Submit Feedback</button>
        </form>
        
    </div>
</body>
</html>


