<?php
session_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include the database configuration file
require_once 'dbconnection.php'; // Adjust the path as necessary

// Initialize variables
$announcement_id = null;
$title = '';
$content = '';
$posted_by_type = '';
$posted_at = date('Y-m-d H:i:s');
$verified = 1; // Default to verified for EXECUTIVE posts
$status = 1; // Default to active
$error = '';
$message = '';

// Check if the user is logged in
if (!isset($_SESSION['Staff_uname'])) {
    header("Location: ..\home\stafflogin.php"); // Redirect to login if not logged in
    exit();
}

if (isset($_SESSION['Staff_uname'])) {
// Check if the user is an executive
if (!isset($_SESSION['is_executive']) || !$_SESSION['is_executive']) {
    echo "<script>alert('No access since you are not an executive.');
    window.location.href='staffdashboard.php'</script>"; 
}}

// Handle form submission for adding/editing announcements
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $posted_by_type = $_POST['posted_by_type'];
    
    // Automatically get the appropriate ID from the session
    if ($posted_by_type === 'EXECUTIVE') {
        $executive_id = $_SESSION['Executive_id'];
        $alumni_id = null;
    } elseif ($posted_by_type === 'ALUMNI') {
        $alumni_id = $_SESSION['Alumni_id'];
        $executive_id = null;
    }

    $posted_at = date('Y-m-d H:i:s');
    $status = 1; // Always active by default

    // Validate input
    if (empty($title) || empty($content) || empty($posted_by_type)) {
        $error = "Title, content, and posted by type are required.";
    } else {
        if (isset($_POST['announcement_id']) && !empty($_POST['announcement_id'])) {
            // Update existing announcement
            $announcement_id = $_POST['announcement_id'];
            $update_query = "UPDATE tbl_announcement SET Title = ?, Content = ?, Posted_by_type = ?, Alumni_id = ?, Executive_id = ?, Verified = ?, status = ? WHERE Announcement_id = ?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param('sssiisii', $title, $content, $posted_by_type, $alumni_id, $executive_id, $verified, $status, $announcement_id);
            $stmt->execute();
            echo "<script>alert('Announcement updated successfully!');
            window.location.href='announce.php';</script>";
        } else {
            // Add new announcement
            $insert_query = "INSERT INTO tbl_announcement (Title, Content, Posted_by_type, Alumni_id, Executive_id, Posted_at, Verified, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param('sssiisii', $title, $content, $posted_by_type, $alumni_id, $executive_id, $posted_at, $verified, $status);
            $stmt->execute();
            echo "<script>alert('Announcement added successfully!');
            window.location.href='announce.php';</script>";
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
if (isset($_GET['deactivate'])) {
    $announcement_id = $_GET['deactivate'];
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

// Handle activate announcements
if (isset($_GET['activate'])) {
    $announcement_id = $_GET['activate'];
    $delete_query = "UPDATE tbl_announcement SET status = 1 WHERE Announcement_id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param('i', $announcement_id);
    if ($stmt->execute()) {
        $message = "Announcement activated successfully!";
    } else {
        $error = "Failed to activate announcement.";
    }
    $stmt->close();
}

// Fetch all announcements for display
$announcements_query = "SELECT * FROM tbl_announcement "; // Only fetch active announcements
$announcements_result = $conn->query($announcements_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add/Edit Announcement</title>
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
            width: 20%;
            padding: 10px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background-color: #007BFF;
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

input[type='submit']{
           position: absolute;
            left: 20px;
            width: 15%;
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
        .staffdashbtn {
            background-color: #007BFF; /* Bright blue background */
            color: white; /* White text */
    
        }



    </style>
</head>
<body>
<div class="staffdashbtn"><form action="staffdashboard.php" method="get">
    <input type="submit" value="Go to Staff Dashboard"></input>
</form></div><br>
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

        <form method="POST" action="">
            <input type="hidden" name="announcement_id" value="<?php echo $announcement_id; ?>">
            <label for="title">Title:</label>
            <input type="text" name="title" id="title" value="<?php echo htmlspecialchars($title); ?>" required>

            <label for="content">Content:</label>
            <textarea name="content" id="content" rows="10" required><?php echo htmlspecialchars($content); ?></textarea>

            <label for="posted_by_type">Posted By Type:</label>
            <select name="posted_by_type" id="posted_by_type" <?php echo ($_SESSION['is_executive']) ? 'disabled' : ''; ?> required>
                <option value="EXECUTIVE" <?php echo ($posted_by_type == 'EXECUTIVE') ? 'selected' : ''; ?>>Executive</option>
                <option value="ALUMNI" <?php echo ($posted_by_type == 'ALUMNI') ? 'selected' : ''; ?>>Alumni</option>
            </select>

            <?php if ($_SESSION['is_executive']): ?>
             <input type="hidden" name="posted_by_type" value="EXECUTIVE">
            <?php endif; ?>

            <!-- No need for executive_id and alumni_id fields -->
            
            <button type="submit"><?php echo isset($announcement_id) ? "Update" : "Add"; ?></button>
        </form>

        <div class="announcement-list">
            <h3>Announcements</h3>
            <?php if ($announcements_result->num_rows > 0): ?>
                <?php while ($row = $announcements_result->fetch_assoc()): ?>
                    <div class="announcement-item">
                        <h4><?php echo htmlspecialchars($row['Title']); ?></h4>
                        <p><?php echo htmlspecialchars($row['Content']); ?></p>
                        <p>Posted by: <?php echo htmlspecialchars($row['Posted_by_type']); ?></p>
                        <div class="announcement-actions">
                        <?php if ($row['status'] == 1) { ?>
                            <a href="?edit=<?php echo $row['Announcement_id']; ?>">Edit</a> |
                            <a href="?deactivate=<?php echo $row['Announcement_id']; ?>" onclick="return confirm('Are you sure you want to deactivate this announcement?');">Deactivate</a>
                            <?php } else { ?>
                                <a href="?activate=<?php echo $row['Announcement_id']; ?>" onclick="return confirm('Are you sure you want to activate this announcement?')">Activate</a>
                            <?php } ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No active announcements found.</p>
            <?php endif; ?>
        </div>
<br>
<br>

    </div>
</body>
</html>