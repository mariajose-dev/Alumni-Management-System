<?php
// Start of PHP section
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KGM College</title>
    <link rel="stylesheet" href="home.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #372e75;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .header img {
            height: 50px;
        }
        .navbar {
            background-color: #444;
            overflow: hidden;
        }
        .navbar a {
            float: left;
            display: block;
            color: white;
            text-align: center;
            padding: 14px 20px;
            text-decoration: none;
        }
        .navbar a:hover {
            background-color: #ddd;
            color: black;
        }

        .program-section {
            background-color: #f8f8f8;
            padding: 20px;
            text-align: center;
        }
        .program-section h2 {
            color: #572a72;
        }

.program-card {
    display: inline-block;
    background-color: #ffffff;
    border-radius: 15px; /* Rounded corners */
    width: 300px;
    margin: 20px;
    padding: 20px;
    box-sizing: border-box;
    vertical-align: top;
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease; /* Smooth transition for hover effect */
    box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.1); /* Soft shadow */
    border: 1px solid #ddd;
}

.program-card:hover {
    transform: translateY(-10px); /* Slight lift effect on hover */
    box-shadow: 0px 12px 25px rgba(0, 0, 0, 0.2); /* Darker and larger shadow on hover */
    border-color: #572a72; /* Highlight border color on hover */
}

.program-card img {
    width: 100%;
    height: 300px; /* Increased height to elongate the image */
    object-fit: cover; /* Ensures image covers the area without distortion */
    border-radius: 10px; /* Rounded corners for images */
    transition: transform 0.3s ease, box-shadow 0.3s ease; /* Smooth transition for hover effects */
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1); /* Subtle shadow around the image */
}

.program-card img:hover {
    transform: scale(1.05); /* Slight zoom effect on image hover */
}

.program-card h3 {
    color: #572a72;
    font-size: 1.3em;
    margin: 15px 0;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 1px;
    background: linear-gradient(to right, #9c27b0, #572a72);
    -webkit-background-clip: text;
    color: transparent;
}

.program-card p {
    font-size: 1em;
    color: #444;
    line-height: 1.6;
    margin: 10px 0;
    text-align: left;
}

.program-card ul {
    padding-left: 20px;
    text-align: left;
}

.program-card ul li {
    font-size: 0.9em;
    color: #572a72;
    margin: 5px 0;
    background-color: #f1f1f1;
    padding: 5px;
    border-radius: 5px;
}

.program-card .staff-card {
    margin-top: 15px;
    
    padding-top: 10px;
}

.program-card .staff-card img {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    margin-bottom: 10px;
    border: 2px solid #572a72;
    transition: transform 0.3s ease;
}

.program-card .staff-card img:hover {
    transform: scale(1.1); /* Slight zoom effect on staff image hover */
}

.program-card .staff-card p {
    font-size: 1em;
    color: #572a72;
    font-weight: bold;
}


    </style>
</head>
<body>
<?php include 'header.php'; ?>
    <?php include 'nav.php'; ?>
    
    <div class="program-section">
<h1>Departments ,Programmes & Faculty</h1>
<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "mini_ams");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch departments
$dept_query = "SELECT * FROM tbl_department WHERE status = 1 and Dept_name!='other' and Dept_name!='department of commerce' ";
$dept_result = $conn->query($dept_query);

// Loop through each department
if ($dept_result->num_rows > 0) {
    while ($dept = $dept_result->fetch_assoc()) {
        $dept_id = $dept['Dept_id'];
        $dept_name = $dept['Dept_name'];

        echo "<div class='program-card'>";
        echo "<h3>$dept_name</h3>";
        
        // Fetch courses for this department
        $course_query = "SELECT * FROM tbl_course WHERE Dept_id = $dept_id AND status = 1";
        $course_result = $conn->query($course_query);

        if ($course_result->num_rows > 0) {
            echo "<p><strong>UG Programs Offered:</strong></p>";
            echo "<ul>";
            while ($course = $course_result->fetch_assoc()) {
                echo  $course['Course_name'] ;
            }
            echo "</ul>";
        } else {
            echo "<p>No courses available for this department.</p>";
        }

        // Fetch staff for this department
$staff_query = "SELECT * FROM tbl_staff WHERE Dept_id = $dept_id AND status = 1";
$staff_result = $conn->query($staff_query);

if ($staff_result->num_rows > 0) {
    echo "<p><strong>Faculty:</strong></p>";
    $staff_count = 0; // Initialize staff count to track if it's the first staff member

    while ($staff = $staff_result->fetch_assoc()) {
        echo "<div class='staff-card'>";
        echo "<img src='data:image/jpeg;base64," . htmlspecialchars($staff['Staff_photo']) . "' alt='Staff Photo' style='width:100px;height:80px;border-radius:50%;'>";
        
        // Check if it's the first staff member
        if ($staff_count == 0) {
            echo "<p>" . $staff['Staff_name'] . " \n (HOD)</p>";
        } else {
            echo "<p>" . $staff['Staff_name'] . " \n (Assistant Professor)</p>";
        }
        
        echo "</div>";
        $staff_count++; // Increment the staff count after each iteration
    }
} else {
    echo "<p>No staff available for this department.</p>";
}


        echo "</div>"; // Close program-card
    }
} else {
    echo "<p>No departments found.</p>";
}

$conn->close();
?>
</div>


<br>
<br>

<footer>
    &copy; KGM College All Rights Are Reserved
</footer>
</body>
</html>
<?php
// End of PHP section
?>
