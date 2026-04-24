<?php
session_start();

// Include the database configuration file
include 'dbconnection.php'; // Adjust the path as necessary

// Check if the user is logged in
if (!isset($_SESSION['Staff_uname'])) {
    header("Location: ../home/stafflogin.php"); // Redirect to login if not logged in
    exit();
}

// Check if the user is an executive
if (isset($_SESSION['is_executive']) && $_SESSION['is_executive']) {
    $executive_id = $_SESSION['Executive_id'];
} else {
    // Redirect if the user is not an executive (or handle as per your system's requirements)
    header("Location: ../home/stafflogin.php");
    exit();
}

// Check if "approve" action is requested
if (isset($_POST['approve']) && $_SESSION['is_executive']) {
    $announcement_id = $_POST['announcement_id'];

    // Update the tbl_announcement table to mark the announcement as approved
    $update_query = "UPDATE tbl_announcement SET verified = 1, status = 1 WHERE Announcement_id = ?";
    $update_stmt = $conn->prepare($update_query);
    if ($update_stmt) {
        $update_stmt->bind_param("i", $announcement_id);
        $update_stmt->execute();
    }

    // Insert a record in tbl_announcement_moderation with the moderation details
    $insert_query = "INSERT INTO tbl_announcement_moderation (Announcement_id, Executive_id, status, reason, moderated_at) VALUES (?, ?, 'Approve', NULL, NOW())";
    $insert_stmt = $conn->prepare($insert_query);
    if ($insert_stmt) {
        $insert_stmt->bind_param("ii", $announcement_id, $executive_id);
        $insert_stmt->execute();
    }

    // Redirect to avoid re-processing if the page is refreshed
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Handle the reject action with a reason
if (isset($_POST['reject']) && $_SESSION['is_executive']) {
    $announcement_id = $_POST['announcement_id'];
    $reason = $_POST['reason'];

    $update_query = "UPDATE tbl_announcement SET verified = 1, status = 0 WHERE Announcement_id = ?";
    $update_stmt = $conn->prepare($update_query);
    if ($update_stmt) {
        $update_stmt->bind_param("i", $announcement_id);
        $update_stmt->execute();
    }

    $insert_query = "INSERT INTO tbl_announcement_moderation (Announcement_id, Executive_id, status, reason, moderated_at) VALUES (?, ?, 'Reject', ?, NOW())";
    $insert_stmt = $conn->prepare($insert_query);
    if ($insert_stmt) {
        $insert_stmt->bind_param("iis", $announcement_id, $executive_id, $reason);
        $insert_stmt->execute();
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Fetch announcements posted by alumni that need moderation
$announcements_query = "SELECT 
    ann.Announcement_id,
    a.Alumni_name, 
    ann.title,
    ann.content,
    ann.posted_by_type, 
    b.Batch_name
FROM 
    tbl_announcement ann
JOIN 
    tbl_alumni a ON ann.Alumni_id = a.Alumni_id
JOIN 
    tbl_batch b ON a.Batch_id = b.Batch_id
WHERE 
    ann.status = 0 AND ann.verified = 0";

$announcements_result = $conn->query($announcements_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moderate Alumni Announcements</title>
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
            width: 510px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        input[type="text"], textarea, select {
            width: 95%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 7px;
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
        .announcement-actions button {
            margin-right: 15px;
            color: white;
            text-decoration: none;
            margin-bottom: 10px;
        }

        select, input[type="text"], input[type="submit"] {
            width: 96%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }

        input[type="submit"] {
            background-color: #007BFF; /* Bright blue background */
            color: white; /* White text */
            border: none; /* No border */
            cursor: pointer; /* Pointer cursor on hover */
    
            /* Adjust these properties to change the button size */
            padding: 10px 15px; /* Reduced padding */
            font-size: 14px; /* Smaller font size */
            border-radius: 4px; /* Less rounded corners */
            font-weight: bold;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .staffdashbtn {
            position: absolute;
            left: 20px;
            
        }
    </style>
    </style>
    <script>
        function showRejectForm(announcementId) {
            document.getElementById('rejectForm-' + announcementId).style.display = 'block';
        }
    </script>
</head>
<body>
<div class="staffdashbtn">
<form action="staffdashboard.php" method="get">
<input type="submit" value="Go to Staff Dashboard">
</form>
</div>
    <div class="container">
        <div class="announcement-list">
            <h2>Moderate Alumni Announcements</h2>
            <?php if ($announcements_result && $announcements_result->num_rows > 0): ?>
                <?php while ($row = $announcements_result->fetch_assoc()): ?>
                    <div class="announcement-item">
                        <h4><?php echo htmlspecialchars($row['title']); ?></h4>
                        <p><?php echo htmlspecialchars($row['content']); ?></p>
                        <p>Posted by: <?php echo htmlspecialchars($row['posted_by_type']); ?></p>
                        <p>Name: <?php echo htmlspecialchars($row['Alumni_name']); ?></p>
                        <p>Batch: <?php echo htmlspecialchars($row['Batch_name']); ?></p>
                        <div class="announcement-actions">
                            <form action="" method="POST" style="display: inline;">
                                <input type="hidden" name="announcement_id" value="<?php echo $row['Announcement_id']; ?>">
                                <button type="submit" name="approve">Approve</button>
                            </form>
    
                            <button onclick="showRejectForm('<?php echo $row['Announcement_id']; ?>')">Reject</button>
                            <!-- Reject Form -->
                            <form id="rejectForm-<?php echo $row['Announcement_id']; ?>" action="" method="POST" style="display: none;">
                                <input type="hidden" name="announcement_id" value="<?php echo $row['Announcement_id']; ?>">
                                <label for="reason">Reason for Rejection:</label>
                                <textarea name="reason" required></textarea>
                                <button type="submit" name="reject">Submit Rejection</button>
                            </form>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No active alumni announcements found.</p>
            <?php endif; ?>
        </div>
        <br>

    </div>
</body>
</html>
