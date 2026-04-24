<?php
session_start();

include 'dbconnection.php';
if (!isset($_SESSION['Alumni_name'])) {
    header("Location: ..\home\alumnilogin.php");
    exit();
}
if (!isset($_SESSION['Alumni_id'])) {
    header("Location: ..\home\alumnilogin.php");
    exit();
}

// Add session variable to track first dashboard load
if (!isset($_SESSION['alumni_dashboard_loaded'])) {
    $_SESSION['show_alumni_announcements'] = true;
    $_SESSION['alumni_dashboard_loaded'] = true;
} else {
    $_SESSION['show_alumni_announcements'] = false;
}

$alumni_name = $_SESSION['Alumni_name'];
$alumni_id = $_SESSION['Alumni_id'];

$query = "SELECT * FROM tbl_executive WHERE Alumni_id = ?";  
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $alumni_id);
$stmt->execute();
$result = $stmt->get_result();

// Check if 'Alumni_id' exists in the session
if (isset($_SESSION['Alumni_id'])) {
    $alum_id = $_SESSION['Alumni_id'];

    // Fetch events registered by the specific alumni
    $events_query = "
        SELECT e.*
        FROM tbl_event e
        INNER JOIN tbl_event_registration r ON e.Event_id = r.Event_id
        WHERE r.Alumni_id = ? 
        AND (e.status = 1 OR e.status = 0)";

    // Use prepared statement to prevent SQL injection
    $stmt = $conn->prepare($events_query);
    $stmt->bind_param("i", $alum_id);
    $stmt->execute();
    $events_result = $stmt->get_result();
}

function isBase64Encoded($data) {
    return base64_decode($data, true) !== false && base64_encode(base64_decode($data, true)) === $data;
}


?>

<html>
<head>
    <title>Alumni Dashboard</title>
    <link rel="stylesheet" href="alumnidashboardstyle.css">
    <link rel="stylesheet" href="..\admin\announcementCSS.css">
    <style>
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
        .main-content {
            background-color: #caf0f8;
        }
        .myevent-container {
            padding: 20px;
            margin: 0 auto;
            max-width: 1200px;
            background-color: #f8f8f8;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            align-items: center;
        }
        .myevent-container .event-list {
            width: 100%;
        }
        .myevent-container table {
            width: 80%;
            border-collapse: collapse;
        }
        table {
            margin-left: auto;
            margin-right: auto;
            width: 80%;
        }
        .myevent-container table th, .myevent-container table td {
            padding: 10px;
            text-align: left;
        }
        .myevent-container table th {
            background-color: #007BFF;
            color: white;
        }
        .myevent-container table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .myevent-container table tr {
            border-bottom: 1px solid #ddd;
        }
        .myevent-container img {
            border-radius: 8px;
            width: 100px;
            height: 100px;
        }
        .myevent-container a {
            color: black;
            text-decoration: none;
            font-weight: bold;
        }
        .myevent-container a:hover {
            color:#007BFF;
        }
        .myevent-container .event-photo {
            width: 150px;
            height: 200px;
            object-fit: cover;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 2px 2px 8px rgba(0, 0, 0, 0.1);
        }
        .myevent-scroll-container {
    max-height: 600px; /* Adjust the height as needed */
    overflow-y: auto;
    border: 1px solid #ddd;
    padding: 10px;
    border-radius: 8px;
    box-shadow: 2px 2px 8px rgba(0, 0, 0, 0.1);
}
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
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <h2>ALUMNI MANAGEMENT SYSTEM</h2>
            <ul>
                <li><a href="profilepage.php">Profile</a></li>
                <li><a href="alsearch.php">Alumni Search</a></li>
                <li><a href="editunamepass.php">Edit Login Details</a></li>
                <li><a href="alumannounce.php">Manage Announcements </a></li>
                <li><a href="eventview.php">Available Events</a></li>
                <li><a href="contribute.php">Contribution</a></li>
                <?php
                if ($result->num_rows > 0) {
                    echo '<li><a href="announcemoderatebyexecutive.php">Moderate Alumni Announcement</a></li>';
                    echo '<li><a href="eventmanage.php">Event Management</a></li>';
                }
                ?>
                <li><a href="javascript:void(0);" onclick="openAnnouncements()">View Announcements</a></li>
            </ul>
            <form action="alumnilogout.php" method="post">
                <button type="submit" class="logout-button">Logout</button>
            </form>
        </div>

        <div class="main-content">
            <h1 style="font-size: 33">Alumni Dashboard</h1>
            <h1>Welcome, <?php echo htmlspecialchars($alumni_name); ?></h1>
            <div class="myevent-scroll-container">
            <div class="myevent-container">
                <h1><center>Registered Events</center></h1>
                
                <?php if (isset($events_result) && $events_result->num_rows > 0): ?>
                    <div class="event-list">
                        <table>
                            <tr>
                                <th>Event Photo</th>
                                <th>Event Name</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Reminder</th>
                            </tr>

                            <?php while ($event = $events_result->fetch_assoc()): ?>
                                <?php
                                $current_time = new DateTime();
                                $event_date = new DateTime($event['Event_date']);
                                $interval = $current_time->diff($event_date);
                                $is_future_event = $current_time < $event_date;
                                ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($event['Event_photo']) && isBase64Encoded($event['Event_photo'])): ?>
                                            <img src="data:image/jpeg;base64,<?php echo htmlspecialchars($event['Event_photo']); ?>" class="event-photo" />
                                        <?php elseif (!empty($event['Event_photo'])): ?>
                                            <img src="data:image/jpeg;base64,<?php echo base64_encode($event['Event_photo']); ?>" class="event-photo" />
                                        <?php else: ?>
                                            <p>No image available for this event.</p>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="cyber.php?event_id=<?php echo $event['Event_id']; ?>">
                                            <?php echo htmlspecialchars($event['Event_name']); ?>
                                        </a>
                                    </td>
                                    <td>
                                        <?php 
                                        $date = new DateTime($event['Event_date']);
                                        echo htmlspecialchars($date->format('jS F Y'));
                                        ?>
                                    </td>
                                    <td><?php echo htmlspecialchars(date("g:i A", strtotime($event['Event_date']))); ?></td>
                                    <td>
                                    
    <p> 
    <?php if ($is_future_event): ?>
    <div class="reminder-container">
        <p>
        <?php
        date_default_timezone_set('Asia/Kolkata');
        $current_time = new DateTime('now', new DateTimeZone('Asia/Kolkata'));
        $event_date = new DateTime($event['Event_date'], new DateTimeZone('Asia/Kolkata'));
        $interval = $current_time->diff($event_date);
        
        $remaining_text = [];
        if ($interval->y > 0) $remaining_text[] = $interval->y . " year" . ($interval->y > 1 ? 's' : '');
        if ($interval->m > 0) $remaining_text[] = $interval->m . " month" . ($interval->m > 1 ? 's' : '');
        if ($interval->d > 0) $remaining_text[] = $interval->d . " day" . ($interval->d > 1 ? 's' : '');
        if ($interval->h > 0) $remaining_text[] = $interval->h . " hour" . ($interval->h > 1 ? 's' : '');
        if ($interval->i > 0) $remaining_text[] = $interval->i . " minute" . ($interval->i > 1 ? 's' : '');
        if ($interval->s > 0) $remaining_text[] = $interval->s . " second" . ($interval->s > 1 ? 's' : '');
        
        echo implode(", ", $remaining_text) . " left until the event.";
        ?>
        </p>
    </div>
<?php else: ?>
    <div class="reminder-container">
        <p>This event is over. Please give feedback if not yet given.</p>
    </div>
<?php endif; ?>
    </p>

                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </table>
                    </div>
                <?php else: ?>
                    <p>No registered events found</p>
                <?php endif; ?>
            </div>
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

        // Modified event listener to check session status
        window.addEventListener('DOMContentLoaded', function() {
            <?php if (isset($_SESSION['show_alumni_announcements']) && $_SESSION['show_alumni_announcements']): ?>
                openAnnouncements();
            <?php endif; ?>
        });
    </script>
</body>
</html>

