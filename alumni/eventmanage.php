<?php
session_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include the database connection
require_once 'dbconnection.php';

// Initialize variables
$event_id = null;
$title = '';
$description = '';
$event_date = '';
$event_loc = '';
$event_capacity = '';
$executive_id = $_SESSION['Executive_id']; // Get executive_id from session
$status = 1; // Default active status
$error = '';
$message = '';
$current_datetime = date('Y-m-d\TH:i');

// Check if the user is logged in and is an executive
if (!isset($_SESSION['Alumni_name']) || !isset($_SESSION['is_executive']) || !$_SESSION['is_executive']) {
    header("Location: ../home/alumnilogin.php");
    exit();
}


// Handle form submission for adding/editing events
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $event_date = $_POST['event_date'];
    $event_loc = trim($_POST['event_loc']);
    $event_capacity = intval($_POST['event_capacity']);

    // Create a function to resize the image
    function resizeImage($filePath, $targetWidth, $targetHeight) {
        list($width, $height, $type) = getimagesize($filePath);
        $srcImage = imagecreatefromstring(file_get_contents($filePath));
        $newImage = imagecreatetruecolor($targetWidth, $targetHeight);
        imagecopyresampled($newImage, $srcImage, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);
        ob_start();
        imagejpeg($newImage, null, 85); // 85 is the quality factor
        $imageData = ob_get_contents();
        ob_end_clean();
        imagedestroy($srcImage);
        imagedestroy($newImage);
        return base64_encode($imageData);
    }

    // Check if a new photo is uploaded
    $event_photo = '';
    if (isset($_FILES['Event_photo']) && $_FILES['Event_photo']['error'] == 0) {
        $targetWidth = 200;
        $targetHeight = 300;
        $event_photo = resizeImage($_FILES['Event_photo']['tmp_name'], $targetWidth, $targetHeight);
    } elseif (isset($_POST['existing_photo']) && $_POST['existing_photo']) {
        // If no new photo is uploaded, use the existing photo
        $event_photo = $_POST['existing_photo'];
    }

    // Validate input
    if (empty($title) || empty($description) || empty($event_date) || empty($event_loc) || empty($event_capacity)) {
        $error = "All fields are required.";
    } else {
                // Handle photo upload and resizing
                $event_photo = '';
                if (isset($_FILES['Event_photo']) && $_FILES['Event_photo']['error'] == 0) {
                    // Resize and encode the new photo
                    $targetWidth = 200;
                    $targetHeight = 300;
                    $event_photo = resizeImage($_FILES['Event_photo']['tmp_name'], $targetWidth, $targetHeight);
                } elseif (isset($_POST['existing_photo']) && $_POST['existing_photo']) {
                    // If no new photo is uploaded, use the existing photo
                    $event_photo = $_POST['existing_photo'];
                }
        
                // If the event_id is set, update the event
        if (isset($_POST['event_id']) && !empty($_POST['event_id'])) {
            $event_id = $_POST['event_id'];
            // Update the event with the photo (either new or existing)
            $query = "UPDATE tbl_event SET Event_name = ?, Event_description = ?, Event_date = ?, Event_loc = ?, Event_capacity = ?, Event_photo = ?,Updated_at = NOW() WHERE Event_id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ssssiss", $title, $description, $event_date, $event_loc, $event_capacity, $event_photo,$event_id);
            if ($stmt->execute()) {
                $message = "Event updated successfully!";
            } else {
                $error = "Failed to update event.";
            }
            $stmt->close();
            echo "<script>alert('$message'); window.location.href='eventmanage.php';</script>";
        } else {
            // Insert new event
            $insert_query = "INSERT INTO tbl_event (Event_name, Event_description, Event_date, Event_loc, Event_capacity, Executive_id, Created_at, Updated_at, status, Event_photo) VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW(), ?,?)";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param('ssssiiis', $title, $description, $event_date, $event_loc, $event_capacity, $executive_id, $status, $event_photo);
            if ($stmt->execute()) {
                $message = "Event added successfully!";
            } else {
                $error = "Failed to add event.";
            }
            $stmt->close();
            echo "<script>alert('$message'); window.location.href='eventmanage.php';</script>";
        }
    }
}

// Handle prefill of event editing
if (isset($_GET['edit'])) {
    $event_id = $_GET['edit'];
    $edit_query = "SELECT * FROM tbl_event WHERE Event_id = ?";
    $stmt = $conn->prepare($edit_query);
    $stmt->bind_param('i', $event_id);
    $stmt->execute();
    $result = $stmt->get_result();
    

    if ($result->num_rows > 0) {
        $e = $result->fetch_assoc();
        $title = $e['Event_name'];
        $description = $e['Event_description'];
        $event_date = $e['Event_date'];
        $event_loc = $e['Event_loc'];
        $event_capacity = $e['Event_capacity'];
        $executive_id = $e['Executive_id'];
        $status = $e['status'];
        $event_photo = $e['Event_photo'];
    } else {
        $error = "Event not found.";
    }
    $stmt->close();
}

// Handle soft delete (deactivate)
if (isset($_GET['deactivate'])) {
    $event_id = $_GET['deactivate'];
    $delete_query = "UPDATE tbl_event SET status = 0 WHERE Event_id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param('i', $event_id);
    if ($stmt->execute()) {
        $message = "Event deactivated successfully!";
    } else {
        $error = "Failed to deactivate event.";
    }
    $stmt->close();
    echo "<script>alert('$message'); window.location.href='eventmanage.php';</script>";
}

// Handle activate event
if (isset($_GET['activate'])) {
    $event_id = $_GET['activate'];
    $query = "UPDATE tbl_event SET status = 1 WHERE Event_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $event_id);
    if ($stmt->execute()) {
        $message = "Event activated successfully!";
    } else {
        $error = "Failed to activate event.";
    }
    $stmt->close();
    echo "<script>alert('$message'); window.location.href='eventmanage.php';</script>";
}

// Fetch active events for display
$events_query = "SELECT * FROM tbl_event"; // Only fetch active events
$events_result = $conn->query($events_query);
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
    <title>Event Management</title>
    <style>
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
            max-width: 900px;
        }
        h2 {
            text-align: left;
            border-bottom: 3px solid #007BFF;
            padding-bottom: 10px;
        }

        input, textarea,input[type='text'] {
            width: 98%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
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
        .error { color: red; text-align: center; }
        .message { color: green; text-align: center; }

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
        
        tr:hover {
            background-color: #f1f1f1;
        }
        td a{color: #007BFF; text-decoration: none;}
    </style>
</head>
<body>
<div class="alumdashbtn"><form action="alumnidashboard.php" method="get">
    <input type="submit" value="Go to Alumni Dashboard"></input>
</form></div><br>
    <div class="form-container">
    <h1><center>Event Management</center></h1>
        <h2><?php echo isset($event_id) ? "Edit Event" : "Add Event"; ?></h2>

        <?php if ($error): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <?php if ($message): ?>
            <p class="message"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="event_id" value="<?php echo $event_id; ?>">
            <label for="title">Event Title</label>
            <input type="text" name="title" value="<?php echo $title; ?>" required>

            <label for="description">Event Description</label>
            <textarea name="description" rows="4" required><?php echo $description; ?></textarea>

            <label for="event_date">Event Date</label>
            <input type="datetime-local" name="event_date" value="<?php echo $event_date; ?>" min="<?php echo $current_datetime; ?>" required>

            <label for="event_loc">Event Location</label>
            <input type="text" name="event_loc" value="<?php echo $event_loc; ?>" required>

            <label for="event_capacity">Event Capacity</label>
            <input type="number" name="event_capacity" value="<?php echo $event_capacity; ?>" required>

            <label for="Event_photo">Event Photo (Optional)</label>
            <input type="file" id="Event_photo" name="Event_photo" accept="image/*">
            <?php if (isset($event_photo) && $event_photo): ?>
            <br>Current Photo of Event:<br>
            <img src="data:image/jpeg;base64,<?php echo $event_photo; ?>" alt="Event Photo" style="width: 100px; margin-top: 10px;"><br>
            <input type="hidden" name="existing_photo" value="<?php echo $event_photo; ?>">
            <small style="color: red;">Leave empty to keep the current photo</small><br>
            <?php endif; ?>

            <button type="submit"><?php echo isset($event_id) ? "Update Event" : "Add Event"; ?></button>
        </form>
        <h2>Event List</h2>
        <table>
            <tr>
                <th>Event Name</th>
                <th>Description</th>
                <th>Date</th>
                <th>Location</th>
                <th>Event photo</th>
                <th>Capacity</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php while ($event = $events_result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($event['Event_name']); ?></td>
                    <td><?php echo htmlspecialchars($event['Event_description']); ?></td>
                    <td><?php echo htmlspecialchars($event['Event_date']); ?></td>
                    <td><?php echo htmlspecialchars($event['Event_loc']); ?></td>
                    <td>
                        <?php
                            // Display image if available in database
                            if (!empty($event['Event_photo'])) {
                                if (isBase64Encoded($event['Event_photo'])) {
                                    // First Case: Display Base64-encoded photo (direct output)
                                    echo '<img height="90%" width="90%" src="data:image/jpeg;base64,' . htmlspecialchars($event['Event_photo']) . '" alt="Event Photo" class="event-photo">';
                                } else {
                                    // Second Case: Convert to Base64 and display
                                    echo '<img height="90%" width="90%" src="data:image/jpeg;base64,' . base64_encode($event['Event_photo']) . '" alt="Event Photo" class="event-photo">';
                                }
                            } else {
                                // Third Case: No image available
                                echo '<p>No image available for this event.</p>';
                            }
                            
                            ?>
                    </td>
                    <td><?php echo htmlspecialchars($event['Event_capacity']); ?></td>
                    <td><?php echo htmlspecialchars($event['status']==1? 'Active':'Inactive'); ?></td>
                    <td>
                        <?php if ($event['status'] == 1) { ?>
                            <a href="?edit=<?php echo $event['Event_id']; ?>">Edit</a> |
                            <a href="?deactivate=<?php echo $event['Event_id']; ?>" onclick="return confirm('Are you sure you want to deactivate this event?');">Deactivate</a>
                        <?php } else { ?>
                            <a href="?activate=<?php echo $event['Event_id']; ?>" onclick="return confirm('Are you sure you want to activate this event?')">Activate</a>
                        <?php } ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>