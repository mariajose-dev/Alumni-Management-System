<?php
// Database connection
include ("admindbconnection.php");

// Fetch batch count
$sql = "SELECT COUNT(DISTINCT Batch_id) as batch_count FROM tbl_batch";
$result = $conn->query($sql);
$batchCount = $result->fetch_assoc()['batch_count'];

$sql1 = "SELECT COUNT(DISTINCT Course_id) as course_count FROM tbl_course";
$res = $conn->query($sql1);
$courseCount = $res->fetch_assoc()['course_count'];

$sql2 = "SELECT COUNT(DISTINCT Dept_id) as dept_count FROM tbl_department";
$re = $conn->query($sql2);
$deptCount = $re->fetch_assoc()['dept_count'];

$sql3 = "SELECT COUNT(DISTINCT Staff_id) as staff_count FROM tbl_staff";
$r = $conn->query($sql3);
$staffCount = $r->fetch_assoc()['staff_count'];

$sql4 = "SELECT COUNT(DISTINCT Job_title_id) as job_title_count FROM tbl_job_title";
$re = $conn->query($sql4);
$jobtitleCount = $re->fetch_assoc()['job_title_count'];

$sql5 = "SELECT COUNT(DISTINCT CommitteePos_id) as committeepos_count FROM tbl_committee_pos";
$re = $conn->query($sql5);
$committeeposCount = $re->fetch_assoc()['committeepos_count'];

// Query to get distinct staff and alumni count
$sql6 = "
    SELECT 
        COUNT(DISTINCT staff_id) AS distinct_staff_count, 
        COUNT(DISTINCT alumni_id) AS distinct_alumni_count
    FROM tbl_executive
    WHERE status = 1";  // Optional condition to count only active executives

$re = $conn->query($sql6);

// Fetch the results
$result = $re->fetch_assoc();

// Get the distinct counts
$distinctStaffCount = $result['distinct_staff_count'];
$distinctAlumniCount = $result['distinct_alumni_count'];

// Add the distinct staff and alumni counts to get total executive count
$executiveCount = ($distinctStaffCount + $distinctAlumniCount)-1;





$sql7 = "SELECT COUNT(DISTINCT Event_id) as event_count FROM tbl_event";
$re = $conn->query($sql7);
$eventCount = $re->fetch_assoc()['event_count'];

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="announcementCSS.css">
    <style>
        .sidebar {
            width: 210px;
            background-color: #007BFF;
            padding: 20px;
            color: white;
            height: 100vh;
            position: fixed; /* Keep the sidebar fixed on the left */
            top: 0;
            left: 0;
        }

        .sidebar h2 {
            margin-bottom: 20px;
            color:white;
        }

        .sidebar ul {
            list-style-type: none;
            padding: 0;
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px 15px;
            background-color: #444;
            border-radius: 5px;
            text-align: left;
        }

        .sidebar ul li {
            margin-bottom: 10px; /* Adds space between each sidebar element */
        }

        .sidebar ul li a:hover {
            background-color: #555;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            height: 100vh;
        }



        .main-content {
            flex-grow: 1;
            padding: 20px;
            background-color: #caf0f8;
            margin-left: 250px;
        }
        .tiles {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .tile {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .tile h2 {
            margin-top: 0;
            color: #333;
        }
        .tile p {
            font-size: 24px;
            font-weight: bold;
            color: #0066cc;
        }

        .logout-button {
            background-color: #ff4d4d; /* Red background */
            color: white; /* White text */
            border: none; /* No border */
            padding: 12px 24px; /* Padding for size */
            font-size: 16px; /* Font size */
            font-weight: bold; /* Bold text */
            text-transform: uppercase; /* Uppercase letters */
            border-radius: 5px; /* Rounded corners */
            cursor: pointer; /* Pointer cursor on hover */
            transition: background-color 0.3s, transform 0.2s; /* Smooth transitions */
        }

        .logout-button:hover {
            background-color: #ff1a1a; /* Darker red on hover */
            transform: translateY(-2px); /* Slight lift effect */
        }

        .logout-button:active {
            background-color: #e60000; /* Even darker red when pressed */
            transform: translateY(0); /* Reset lift effect */
        }

        .logout-button:focus {
            outline: none; /* Remove outline on focus */
            box-shadow: 0 0 0 3px rgba(255, 77, 77, 0.5); /* Glow effect on focus */
        }

        a{
            text-decoration: none;
        }

        .announcement-container {
            display: none;
            width: 80%;
            max-width: 1000px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            overflow: hidden;
            position: relative;
            height: 400px; /* Fixed height */
            position: fixed; /* Use fixed positioning to center in viewport */
            top: 30%; /* Center vertically */
            left: 50%; /* Center horizontally */
            transform: translate(-50%, -50%); /* Adjust for center alignment */
            z-index: 1000; /* Ensures it appears above other content */
        }

    </style>
</head>
<body>
    <div class="sidebar">
        <center><h2>ALUMNI MANAGEMENT SYSTEM</h2></center>
            <ul>
                <li><a href="editallogindetails.php">Edit Alumni Login Details</a></li>
                <li><a href="alumsearch.php">Alumni Search</a></li>
                <li><a href="announcement.php">Manage Announcement</a></li>
                <li><a href="javascript:void(0);" onclick="openAnnouncements()">View Announcements</a></li>
                <li><a href="alumnidescription.php">Add Alumni Description</a></li>
                <li><a href="alannouncemoderation.php">Moderate Alumni Announcement</a></li>
                <li><a href="report_admin.php">Report</a></li>
            </ul>
        <form action="logout.php" method="post">
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </div>
    <div class="main-content">
        <h1 style="font-size: 33">Welcome to Admin Dashboard</h1>
        <div class="tiles">
            <div class="tile"><a href="batch.php">
                <h2>Batches</h2>
                <p><?php echo $batchCount; ?></p></a>
            </div>
            <div class="tile"><a href="course.php">
                <h2>Courses</h2>
                <p><?php echo $courseCount; ?></p></a>
            </div>
            <div class="tile"><a href="department.php">
                <h2>Departments</h2>
                <p><?php echo $deptCount; ?></p></a>
            </div>
            <div class="tile"><a href="staff.php">
                <h2>Staff Members</h2>
                <p><?php echo $staffCount; ?></p></a>
            </div>
        </div>
       <br>
        <div class="tiles">
            <div class="tile"><a href="jobtitle.php">
                <h2>Job Titles</h2>
                <p><?php echo $jobtitleCount; ?></p></a>
            </div>
            <div class="tile"><a href="committeepos.php">
                <h2>Committee Positions</h2>
                <p><?php echo $committeeposCount; ?></p></a>
            </div>
            <div class="tile"><a href="executive.php">
                <h2>Executive Members</h2>
                <p><?php echo $executiveCount; ?></p></a>
            </div>
        </div>
        <br>
        <div class="tiles">
            <div class="tile"><a href="eventss.php">
                <h2>Events</h2>
                <p><?php echo $eventCount; ?></p></a>
            </div>
            <div class="tile"><a href="eventfeedback.php">
                <h2>Event Participants & Feedback</h2>
                </a>
            </div>
        </div>
    </div>

    
    <div class="announcement-container" style="display: none;">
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


</body>
</html>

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
</script>

