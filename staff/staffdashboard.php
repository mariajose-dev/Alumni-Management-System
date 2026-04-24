<?php
include 'dbconnection.php';
session_start();

if (!isset($_SESSION['Staff_name'])) {
    header("Location: ..\home\stafflogin.php");
    exit();
}

if (!isset($_SESSION['Staff_id'])) {
    header("Location: ..\home\stafflogin.php");
    exit();
}

// Add a session variable to track if this is the first load after login
if (!isset($_SESSION['dashboard_loaded'])) {
    $_SESSION['show_announcements'] = true;
    $_SESSION['dashboard_loaded'] = true;
} else {
    $_SESSION['show_announcements'] = false;
}

$staff_id = $_SESSION['Staff_id'];
$staff_name = $_SESSION['Staff_name'];

$query = "SELECT * FROM tbl_executive WHERE Staff_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $staff_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<html>
<head>
    <title>Staff Dashboard</title>
    <link rel="stylesheet" href="staffdashboardstyle.css">
    <link rel="stylesheet" href="..\admin\announcementCSS.css">
    <style>
        body {
            background-color: #caf0f8;
        }
        .announcement-container {
            display: none;
            width: 80%;
            max-width: 1000px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            overflow: hidden;
            position: relative;
            height: 400px;
            position: fixed;
            top: 30%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 1000;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>ALUMNI MANAGEMENT SYSTEM</h2>
            <ul>
                <li><a href="alumnisearch.php">Alumni Search</a></li>
                <?php
                if ($result->num_rows > 0) {
                    echo '<li><a href="announce.php">Manage Announcement</a></li>';
                    echo '<li><a href="alumniannouncemoderate.php">Moderate Alumni Announcement</a></li>';
                    echo '<li><a href="staffevent.php">Manage Event</a></li>';
                }
                ?>
                <li><a href="editstaffunamepass.php">Edit Login Details</a></li>
                <li><a href="eventview.php">Events Available</a></li>
                <li><a href="javascript:void(0);" onclick="openAnnouncements()">View Announcements</a></li>
            </ul>
            <form action="stafflogout.php" method="post">
                <button type="submit" class="logout-button">Logout</button>
            </form>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <h1 style="font-size: 33">Staff Dashboard</h1>
            <h1>Welcome, <?php echo htmlspecialchars($staff_name); ?></h1>
            <div id="content-area">
                <p>Please! Select an option from the sidebar.</p>
            </div>
        </div>
    </div>

    <div class="announcement-container">
        <button class="announcement-exit-btn" onclick="closeAnnouncements()">×</button>
        
        <div class="announcement-sidebar">
            <?php
            $host = 'localhost';
            $user = 'root';
            $password = '';
            $dbname = 'mini_ams';
            $conn = new mysqli($host, $user, $password, $dbname);

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            $sql = "SELECT Announcement_id, Title, Content, Posted_at FROM tbl_announcement WHERE status = 1 ORDER BY Posted_at DESC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $title = base64_encode($row['Title']);
                    $content = base64_encode($row['Content']);
                    $date = date('d-m-Y', strtotime($row['Posted_at']));
                    
                    echo "<div class='announcement-item' onclick='loadAnnouncement(\"$title\", \"$date\", \"$content\")'>".htmlspecialchars($row['Title'])."</div>";
                }
            } else {
                echo "<p>No announcements found.</p>";
            }

            $conn->close();
            ?>
        </div>
        
        <div class="announcement-content" id="announcementContent">
            <h2>Welcome to Announcements</h2>
            <p>Select an announcement from the sidebar to view details.</p>
        </div>
    </div>

    <script>
        function escapeHtml(unsafe) {
            return unsafe
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        function loadAnnouncement(title, date, content) {
            content = decodeURIComponent(atob(content).replace(/\+/g, ' '));
            title = decodeURIComponent(atob(title).replace(/\+/g, ' '));
            
            document.getElementById('announcementContent').innerHTML = `
                <h2>${escapeHtml(title)}</h2>
                <p class="announcement-date">${escapeHtml(date)}</p>
                <p>${escapeHtml(content)}</p>
            `;
        }

        function closeAnnouncements() {
            document.querySelector('.announcement-container').style.display = 'none';
        }

        function openAnnouncements() {
            document.querySelector('.announcement-container').style.display = 'flex';
        }

        // Check if we should show announcements on page load
        window.addEventListener('DOMContentLoaded', function() {
            <?php if (isset($_SESSION['show_announcements']) && $_SESSION['show_announcements']): ?>
                openAnnouncements();
            <?php endif; ?>
        });
    </script>
</body>
</html>