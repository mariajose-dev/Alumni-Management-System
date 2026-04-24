<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['Alumni_id'])) {
    header("Location: ../home/alumnilogin.php"); // Redirect to login if not logged in
    exit();
}

// Database connection
$servername = "localhost";
$username = "root"; // Your database username
$password = ""; // Your database password
$dbname = "mini_ams"; // Your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get Alumni ID from session
$alumni_id = $_SESSION['Alumni_id'];

// Prepare and bind
/*$stmt = $conn->prepare("
    SELECT 
        a.Alumni_name, 
        a.Alumni_email, 
        a.Batch_id, 
        a.Course_id, 
        p.Job_title_id, 
        p.Company_Name, 
        p.Photo, 
        p.Phone_no
    FROM 
        tbl_alumni AS a
    JOIN 
        tbl_al_profile AS p ON a.Alumni_id = p.Alumni_id
    WHERE 
        a.Alumni_id = ?
");*/

$stmt = $conn->prepare("
SELECT 
    a.Alumni_name, 
    a.Alumni_email, 
    b.Batch_name, 
    c.Course_name, 
    d.Dept_name, 
    p.Phone_no, 
    p.Photo,
    jt.Job_title_name, 
    p.Company_name
FROM 
    tbl_alumni a
JOIN 
    tbl_batch b ON a.Batch_id = b.Batch_id
JOIN 
    tbl_course c ON a.Course_id = c.Course_id
JOIN 
    tbl_department d ON c.Dept_id = d.Dept_id
JOIN 
    tbl_al_profile p ON a.Alumni_id = p.Alumni_id
JOIN 
    tbl_job_title jt ON p.Job_title_id = jt.Job_title_id
WHERE 
    a.Alumni_id = ? ");

$stmt->bind_param("i", $alumni_id); // "i" indicates that the parameter is an integer

// Execute the statement
$stmt->execute();

// Get the result
$result = $stmt->get_result();

// Fetch the data
$row = $result->fetch_assoc();
?>



<html>
<head>
    <title>Alumni Profile</title>
    <style>
        /* (Include your CSS styles here as shown previously) */
        body {
    font-family: Arial, sans-serif;
    background-color: #caf0f8;
    margin: 0;
    padding: 20px;
    font-size: 18px; /* Base font size increased for better readability */
}

.profile-container {
    display: flex;
    background: #ffffff; /* White background for the profile */
    border-radius: 12px; /* Increased border radius for a softer look */
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15); /* Softer shadow for depth */
    overflow: hidden;
    max-width: 800px; /* Set a max width for better layout */
    margin: auto; /* Center the profile container */
}

.profile-photo {
    flex: 0 0 250px; /* Fixed width for photo */
    padding: 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: #f9f9f9; /* Light background for the photo section */
}

.profile-photo img {
    width: 100%;
    height: 100%;
    border-radius: 50%; /* Circle shape */
    border: 3px solid #ddd; /* Slightly thicker border for emphasis */
}

.profile-details {
    padding: 20px;
    flex: 1; /* Take the remaining space */
}

.profile-details h2 {
    margin: 0 0 15px; /* More space below the heading */
    color: #333;
    font-size: 24px; /* Increased font size for the heading */
}

.profile-details p {
    margin: 8px 0; /* More spacing between paragraphs */
    color: #555;
    line-height: 1.6; /* Increased line height for better readability */
}

select, input[type="text"] {
    width: 30%; /* Increased width for better input field size */
    padding: 12px; /* Increased padding for a more substantial feel */
    margin-bottom: 20px; /* More spacing below input fields */
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 18px; /* Increased font size for input fields */
}

/* Styling for the anchor tag that behaves like a button and is centered */
a {
    display: inline-block; /* Makes the anchor tag behave like a button */
    text-decoration: none; /* Removes underline from the anchor text */
    background-color: #007BFF; /* Bright blue background */
    color: white; /* White text color */
    padding: 12px 20px; /* Padding for a button-like look */
    font-size: 13px; /* Font size for readability */
    border-radius: 4px; /* Rounded corners */
    transition: background-color 0.3s ease; /* Smooth transition for hover effect */
    margin: 0 auto; /* Auto margin to center the element */
    border: none; /* Removes border to prevent double box appearance */
    font-weight: bold;
}

.alumdashbtn {
            position: absolute;
            left: 30px;
            top: 30px;
        }
input[type='submit'] {
            width: 100%;
            padding: 10px;
            background-color: #007BFF;
            font-size: 13px;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
            display: block;        /* Makes the button a block element */
            margin: 0 auto;       /* Centers the button horizontally */
        }
    </style>
</head>
<body>
<br><br><br><br>
<div class="alumdashbtn"><form action="alumnidashboard.php" method="get">
    <input type="submit" value="Go to Alumni Dashboard"></input>
</form></div><br>
<div class="profile-container">
    <!-- Alumni image -->
    <div class="profile-photo">
                <?php if (!empty($row['Photo'])) { ?>
                    <img src="data:image/jpeg;base64,<?php echo $row['Photo']; ?>" alt="Profile Picture">
                    <?php } else { ?>
                        No Image
                    <?php } ?>


        </div>
    <div class="profile-details">
        <?php if ($row) : ?>
            <h1><?php echo htmlspecialchars($row['Alumni_name']); ?></h1> <!-- Welcome message -->
            <p><strong>Email:</strong> <?php echo htmlspecialchars($row['Alumni_email']); ?></p>
            <p><strong>Batch Name:</strong> <?php echo htmlspecialchars($row['Batch_name']); ?></p>
            <p><strong>Course Name:</strong> <?php echo htmlspecialchars($row['Course_name']); ?></p>
            <p><strong>Department Name:</strong> <?php echo htmlspecialchars($row['Dept_name']); ?></p>
            <p><strong>Job Title Name:</strong> <?php echo htmlspecialchars($row['Job_title_name']); ?></p>
            <p><strong>Company Name:</strong> <?php echo htmlspecialchars($row['Company_name']); ?></p>
            <p><strong>Phone Number:</strong> <?php echo htmlspecialchars($row['Phone_no']); ?></p>
        <?php else: ?>
            <p>No profile found.</p>
        <?php endif; ?>
    </div>
    <br>
<br>


</div><br><br>
<center><a href="editprofile.php?Alumni_id=<?php echo $alumni_id; ?>">Edit Profile</a></center><br>
</body>
</html>

<?php
// Close connections
$stmt->close();
$conn->close();
?>
