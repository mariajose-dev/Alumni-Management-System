<?php
session_start();

// Include the database configuration file
require_once 'dbconnection.php'; // Adjust the path as necessary

// Initialize variables
$announcement_id = null;
$title = '';
$content = '';
$status = 1; // Default to active
$error = '';
$message = '';

// Check if the user is logged in and is an executive
if (!isset($_SESSION['Staff_uname']) || !isset($_SESSION['is_executive']) || !$_SESSION['is_executive']) {
    header("Location: ..\home\stafflogin.php"); // Redirect to login if not logged in or not an executive
    exit();
}

$executive_id = $_SESSION['Executive_id']; // Get executive_id from session

// Handle form submission for adding/editing announcements
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $status = $_POST['status'];

    // Validate input
    if (empty($title) || empty($content)) {
        $error = "Title and content are required.";
    } else {
        if (isset($_POST['announcement_id']) && !empty($_POST['announcement_id'])) {
            // Update existing announcement
            $announcement_id = $_POST['announcement_id'];
            $update_query = "UPDATE tbl_announcement SET Title = ?, Content = ?, status = ? WHERE Announcement_id = ?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param('ssii', $title, $content, $status, $announcement_id);
            $stmt->execute();
            $message = "Announcement updated successfully!";
        } else {
            // Add new announcement
            $insert_query = "INSERT INTO tbl_announcement (Title, Content, Posted_by_type, Posted_by_id, posted_at, status) VALUES (?, ?, 'EXECUTIVE', ?, NOW(), ?)";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param('siii', $title, $content, $executive_id, $status);
            $stmt->execute();
            $message = "Announcement added successfully!";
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
    $stmt->execute();
    $message = "Announcement marked as inactive.";
    $stmt->close();
}

// Fetch all announcements for display
$announcements_query = "SELECT * FROM tbl_announcement";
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
            background-color: #f7f7f7;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 20px;
        }
        .container {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            width: 500px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        input[type="text"], textarea {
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
            background-color: #f9f9f9;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin: 10px 0;
        }
        .announcement-actions a {
            margin-right: 10px;
        }
    </style>
</head>
<body>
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
            <textarea name="content" id="content" rows="4" required><?php echo htmlspecialchars($content); ?></textarea>

            <label for="status">Status:</label>
            <select name="status" id="status">
                <option value="1" <?php echo ($status == 1) ? 'selected' : ''; ?>>Active</option>
                <option value="0" <?php echo ($status == 0) ? 'selected' : ''; ?>>Inactive</option>
            </select>

            <button type="submit"><?php echo isset($announcement_id) ? "Update Announcement" : "Add Announcement"; ?></button>
        </form>

        <div class="announcement-list">
            <h3>Active Announcements</h3>
            <?php while ($announcement = $announcements_result->fetch_assoc()): ?>
                <div class="announcement-item">
                    <h4><?php echo htmlspecialchars($announcement['Title']); ?></h4>
                    <p><?php echo htmlspecialchars($announcement['Content']); ?></p>
                    <div class="announcement-actions">
                        <a href="?edit=<?php echo $announcement['Announcement_id']; ?>">Edit</a>
                        <a href="?delete=<?php echo $announcement['Announcement_id']; ?>" onclick="return confirm('Are you sure you want to mark this announcement as inactive?');">Delete</a>
                    </div>
                </div>
            <?php endwhile; ?>
            <?php if ($announcements_result->num_rows === 0): ?>
                <p>No active announcements found.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
