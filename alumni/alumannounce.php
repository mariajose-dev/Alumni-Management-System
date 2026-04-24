<?php
session_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include the database configuration file
require_once 'dbconnection.php';

// Initialize variables
$announcement_id = null;
$title = '';
$content = '';
$posted_by_type = 'ALUMNI';
$posted_at = date('Y-m-d H:i:s');
$verified = 0; // Default for non-executive posts
$status = 0; // Default inactive for non-executive posts
$error = '';
$message = '';

// Check if the user is logged in
if (!isset($_SESSION['Alumni_id'])) {
    header("Location: ../home/alumnilogin.php"); // Redirect to login if not logged in
    exit();
}

// Handle form submission for adding/editing announcements
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['Title']);
    $content = trim($_POST['Content']);
    
    // Automatically get the appropriate ID from the session
    $alumni_id = $_SESSION['Alumni_id'];
    $executive_id = null;

    if (isset($_SESSION['is_executive']) && $_SESSION['is_executive']) {
        // Set properties for executive members
        $executive_id = $_SESSION['Executive_id'];
        $posted_by_type = 'EXECUTIVE';
        $verified = 1;
        $status = 1;
        $message = "Announcement added successfully!";
    } else {
        // Set message for non-executive posts
        $message = "Announcement will be reviewed by the executive committee.";
    }

    $posted_at = date('Y-m-d H:i:s');

    // Validate input
    if (empty($title) || empty($content)) {
        $error = "Title and content are required.";
    } else {
        if (isset($_POST['announcement_id']) && !empty($_POST['announcement_id'])) {
            // Update existing announcement
            $announcement_id = $_POST['announcement_id'];
            $update_query = "UPDATE tbl_announcement SET Title = ?, Content = ?, Posted_by_type = ?, Alumni_id = ?, Executive_id = ?, Verified = ?, status = ? WHERE Announcement_id = ?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param('sssiisii', $title, $content, $posted_by_type, $alumni_id, $executive_id, $verified, $status, $announcement_id);
            $stmt->execute();
            echo "<script>alert('Announcement updated successfully!'); window.location.href='alumannounce.php';</script>";
        } else {
            // Add new announcement
            $insert_query = "INSERT INTO tbl_announcement (Title, Content, Posted_by_type, Alumni_id, Executive_id, Posted_at, Verified, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param('sssiisii', $title, $content, $posted_by_type, $alumni_id, $executive_id, $posted_at, $verified, $status);
            $stmt->execute();
            echo "<script>alert('$message'); window.location.href='alumnidashboard.php';</script>";
        }
        $stmt->close();
    }
}

// Handle announcement editing
if (isset($_GET['edit'])) {
    $announcement_id = $_GET['edit'];
    $edit_query = "SELECT * FROM tbl_announcement WHERE Announcement_id = ?";
    $stmt = $conn->prepare($edit_query);
    $stmt->bind_param('i', $announcement_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $announcement = $result->fetch_assoc();
        $title = $announcement['Title'];
        $content = $announcement['Content'];
        $posted_by_type = $announcement['Posted_by_type'];
        $alumni_id = $announcement['Alumni_id'];
        $executive_id = $announcement['Executive_id'];
        $verified = $announcement['Verified'];
        $status = $announcement['status'];
    } else {
        $error = "Announcement not found.";
    }
    $stmt->close();
}

// Handle soft delete
if (isset($_GET['delete'])) {
    $announcement_id = $_GET['delete'];
    $delete_query = "UPDATE tbl_announcement SET status = 0 WHERE Announcement_id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param('i', $announcement_id);
    if ($stmt->execute()) {
        $message = "Announcement deactivated successfully!";
    } else {
        $error = "Failed to deactivate announcement.";
    }
    $stmt->close();
}

// Fetch all announcements for display
$announcements_query = "SELECT * FROM tbl_announcement WHERE status = 1"; // Only fetch active announcements
$announcements_result = $conn->query($announcements_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcement Management</title>
    <link rel="stylesheet" href="alstyle.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #caf0f8;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 20px;
        }
        .container {
            background-color: #FAF9F6;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            width: 800px;
        }

         h2 {
            text-align: center;
            color: #333;
            border-bottom: 3px solid #007BFF;
            padding-bottom: 10px;
        }
        input[type="text"], textarea {
            width: 775px;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
         select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background-color: #218838;
        }
        .error {
            color: red;
            text-align: center;
        }
        .message {
            color: green;
            text-align: center;
        }
        .announcement-list {
            margin-top: 20px;
        }
        .announcement-item {
            background-color: white;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin: 10px 0;
        }
        .announcement-actions a {
            margin-right: 10px;
            color: #007bff;
            text-decoration: none;
        }
        .announcement-actions a:hover {
            text-decoration: underline;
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
        .alumnidashbtn a{
            position:absolute;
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
            left: 20px;
        }
    </style>
</head>
<body>
<div class="alumnidashbtn">
<a href="alumnidashboard.php">Go to Alumni Dashboard</a>
</div>
    <div class="container">
        <h2><?php echo isset($announcement_id) ? "Edit Announcement" : "Add Announcement"; ?></h2>

        <!-- Display error if exists -->
        <?php if ($error): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <!-- Display success message if exists -->
        <?php if ($message): ?>
            <p class="message"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST" action="" >
            <input type="hidden" name="announcement_id" value="<?php echo $announcement_id; ?>">
            <label for="title">Title:</label>
            <input type="text" name="Title" id="title" value="<?php echo htmlspecialchars($title); ?>" required>

            <label for="content">Content:</label>
            <textarea name="Content" id="content" rows="10" required><?php echo htmlspecialchars($content); ?></textarea>

            <label for="posted_by_type">Posted By Type:</label>
            <select name="Posted_by_type" id="posted_by_type" required>
            <?php 
            if ($_SESSION['is_executive']) {
                // If the user is an executive, disable the Alumni option
                echo '<option value="EXECUTIVE" selected>Executive</option>';
                echo '<option value="ALUMNI" disabled>Alumni</option>';
            } else {
                // If the user is not an executive, disable the Executive option
                echo '<option value="EXECUTIVE" disabled>Executive</option>';
                echo '<option value="ALUMNI" selected>Alumni</option>';
            }
            ?>
            </select>

            <button type="submit"><?php echo isset($announcement_id) ? "Update" : "Post"; ?></button>
        </form>

        <div class="announcement-list">
            <h3>Announcements</h3>
            <?php if ($announcements_result->num_rows > 0): ?>
                <?php while ($announcement = $announcements_result->fetch_assoc()): ?>
                    <div class="announcement-item">
                        <h4><?php echo htmlspecialchars($announcement['Title']); ?></h4>
                        <p><?php echo htmlspecialchars($announcement['Content']); ?></p>
                        <div class="announcement-actions">
                            <?php if ($_SESSION['is_executive']) : ?>
                                <a href="alumannounce.php?edit=<?php echo $announcement['Announcement_id']; ?>">Edit</a>
                                <a href="alumannounce.php?delete=<?php echo $announcement['Announcement_id']; ?>" onclick="return confirm('Are you sure you want to deactivate this announcement?');">Deactivate</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No announcements found.</p>
            <?php endif; ?>
        </div>
        <br>
<br>
    </div>
</body>
</html>



