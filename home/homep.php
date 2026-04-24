<?php
// Database connection
include ("dbconnection.php");

// Fetch batch count
$sql = "SELECT COUNT(DISTINCT Alumni_id) as alumni_count FROM tbl_alumni";
$result = $conn->query($sql);
$alumniCount = $result->fetch_assoc()['alumni_count'];

$sql1 = "SELECT COUNT(DISTINCT Course_id) as course_count FROM tbl_course";
$res = $conn->query($sql1);
$courseCount = $res->fetch_assoc()['course_count'];

$sql2 = "SELECT COUNT(DISTINCT Dept_id) as dept_count FROM tbl_department";
$re = $conn->query($sql2);
$deptCount = $re->fetch_assoc()['dept_count'];

$sql3 = "SELECT COUNT(DISTINCT Staff_id) as staff_count FROM tbl_staff";
$r = $conn->query($sql3);
$staffCount = $r->fetch_assoc()['staff_count'];
$conn->close();
?>

<html>
<head>
        <title>KGM College</title>
        <link rel="stylesheet" href="home.css">
        <style>
        /* Hero Section */
        .hero {
            position: relative;
            width: 100%; /* Set the width to 100% to fit the viewport */
            height: 90%; /* Adjust the height as per your requirement */
            background-image: url('ww1.jpeg');
            background-size: cover;  /*Ensure the image covers the container */
            background-position: center;/* Center the background image */
            background-repeat: no-repeat; /* Prevent image repetition */
        }
        #contact {
            background-color: #f9f9f9;
            padding: 40px 20px;
            text-align: center;
            font-family: Arial, sans-serif;
            color: #333;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            max-width: 600px;
            margin: 0 auto;
        }

        #contact p {
            font-size: 18px;
            line-height: 1.6;
            margin: 10px 0;
            color: #555;
        }

        #contact p:last-of-type {
            margin-bottom: 0;
        }

        #contact br {
            display: none;
        }
        .banner {
            background-color: maroon;
            padding: 10px;
            text-align: center;
            color: white;
        }
        .event-photos {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            margin: 20px;
        }
        .event-photo {
            width: 200px;
            height: 300px;
            object-fit: cover;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 2px 2px 8px rgba(0, 0, 0, 0.1);
        }
        .no-events {
            text-align: center;
            font-size: 18px;
            color: #555;
            margin-top: 20px;
        }
        </style>
        
</head>
<body>
<?php include 'header.php'; ?>
<?php include 'nav.php'; ?>
<div class="banner">
    <marquee>Alumni Meetup <b>Retrospect 2025</b> on January 24th</marquee>
</div>

<div class="hero">
    <!-- Hero Section Background Image -->
</div>


<!-- Stats Section -->
<div class="stats">
    <div class="stat">
        <h2><?php echo number_format($alumniCount); ?>+</h2>
        <p>Alumni</p>
    </div>
    <div class="stat">
        <h2><?php echo number_format($courseCount); ?>+</h2>
        <p>Courses</p>
    </div>
    <div class="stat">
        <h2><?php echo number_format($deptCount); ?>+</h2>
        <p>Departments</p>
    </div>
    <div class="stat">
        <h2><?php echo number_format($staffCount); ?>+</h2>
        <p>Faculties</p>
    </div>
</div>



<!-- Placed Students Section -->
<div class="students">
<h1>Welcome to KGM College</h2>
            <p>
                Sprawling over 29acres of land and situated in the cultural capital of a state lauded for its rich heritage, KGM Irinjalakuda a citadel of education, enlightenment and progress of young women in 1967. Undying enthusiasm, visionary diligence and passion to bring out change, defined, moulded, and transformed the dream of the CMC Management into what the College has become today.The main objectives of the institution was to impart higher education to all the students of any caste and any race of SC/ST, OBC, Minorities and the students from the below poverty line with nominal tuition fee to come in to the main stream of the society and to make them self sufficient to stand on their own feet 
            </p>


</div>



<!-- College Life Gallery Section -->
<div class="gallery">
    <h1>A Glimpse into College Life</h1>
    <div class="gallery-grid">
         <img src="ga3.jpg.jpeg" alt="college Life Image3">
        <img src="ga1.jpg.jpeg" alt="college Life Image1">
<img src="ga4.jpg.jpeg" alt="college Life Image4">
       <img src="ga2.jpg.jpeg" alt="college Life Image2">
   </div>
</div>
        <h1 align="center"><b>Upcoming Events</b></h1>
<center>   <?php
// Set timezone
date_default_timezone_set('Asia/Kolkata');
$current_time = date('Y-m-d H:i:s');

// Database connection
$conn = new mysqli("localhost", "root", "", "mini_ams");

// Check connection
if ($conn->connect_error) {
    die("<p style='color: red; text-align: center;'>Connection failed: " . $conn->connect_error . "</p>");
}

// Query with timezone-aware comparison
$sql = "SELECT Event_photo FROM tbl_event WHERE Event_date > ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $current_time);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<div class='event-photos'>";
    while ($row = $result->fetch_assoc()) {
        echo "<img src='data:image/jpeg;base64," . htmlspecialchars($row['Event_photo']) . "' alt='Event Photo' class='event-photo'>";
    }
    echo "</div>";
} else {
    echo "<p class='no-events'>No upcoming events to display.</p>";
}

$conn->close();
?>
    </center>
        
<br><br>
    </div>

<br>
<br>
<br>

<footer>
    &copy; KGM College All Rights Are Reserved
</footer>

</body>
</html>
<?php
// Start of PHP section
?>
