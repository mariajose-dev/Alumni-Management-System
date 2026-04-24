<?php
// Start of PHP section
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Stories</title>
    <link rel="stylesheet" href="home.css">

    <style>
        /* General Styles */
        body {
            font-family: 'Helvetica', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f0f0;
            color: #333;
        }

        
        /* Alumni Stories Section */
        .stories {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-evenly;
            max-width: 1200px;
        }

        .alumni-story {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
            margin: 20px;
            overflow: hidden;
            width: 320px;
            height: 450px; 
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .alumni-story:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        }

        .alumni-story img {
            width: 100%;
            height: 240px;
            object-fit: cover;
        }

        .story-content {
            padding: 20px;
            background-color: #ecf0f1;
            max-height: 220px; /* Set a max height for scrolling */
            overflow-y: auto; /* Add vertical scroll when content overflows */
        }

        .story-content h2 {
            margin-top: 0;
            font-size: 1.6em;
            color: #2980b9;
        }

        .story-content p {
            margin: 10px 0;
            color: #7f8c8d;
            line-height: 1.6;
        }

        .story-content p:first-of-type {
            font-weight: bold;
            color: #34495e;
        }
        .container {
            width: 90%;
            margin: 0 auto;
            max-width: 1200px;
        }

    </style>
</head>
<body>
<?php include 'header.php'; ?>
    <?php include 'nav.php'; ?>
        <br>
        <h1><center>Alumni Spotlight</center></h1>
        <p><center>Celebrating the success and achievements of our esteemed alumni</center></p>
        <div class="container">
        <?php
// Database connection
$servername = "localhost";
$username = "root"; // Replace with your DB username
$password = ""; // Replace with your DB password
$database = "mini_ams"; // Replace with your DB name

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Step 1: Check if records in tbl_al_profile have Description not null
$sqlCheck = "SELECT Alumni_id, Description, Photo, Company_name, Job_title_id 
             FROM tbl_al_profile 
             WHERE Description IS NOT NULL";
$result = $conn->query($sqlCheck);

if ($result->num_rows > 0) {
    // Step 2: Process each record
    while ($row = $result->fetch_assoc()) {
        $alumni_id = $row['Alumni_id'];
        $description = $row['Description'];
        $photo = $row['Photo'];
        $company_name = $row['Company_name'];
        $job_title_id = $row['Job_title_id'];

        // Step 3: Get Job_title_name using Job_title_id
        $sqlJobTitle = "SELECT Job_title_name FROM tbl_job_title WHERE Job_title_id = ?";
        $stmtJobTitle = $conn->prepare($sqlJobTitle);
        $stmtJobTitle->bind_param("i", $job_title_id);
        $stmtJobTitle->execute();
        $resultJobTitle = $stmtJobTitle->get_result();
        $job_title_name = $resultJobTitle->fetch_assoc()['Job_title_name'];

        // Step 4: Get Batch_id and Alumni_name using Alumni_id
        $sqlAlumni = "SELECT Batch_id, Alumni_name FROM tbl_alumni WHERE Alumni_id = ?";
        $stmtAlumni = $conn->prepare($sqlAlumni);
        $stmtAlumni->bind_param("i", $alumni_id);
        $stmtAlumni->execute();
        $resultAlumni = $stmtAlumni->get_result();
        $alumni_data = $resultAlumni->fetch_assoc();
        $batch_id = $alumni_data['Batch_id'];
        $alumni_name = $alumni_data['Alumni_name'];

        // Step 5: Get Batch_name using Batch_id
        $sqlBatch = "SELECT Batch_name FROM tbl_batch WHERE Batch_id = ?";
        $stmtBatch = $conn->prepare($sqlBatch);
        $stmtBatch->bind_param("i", $batch_id);
        $stmtBatch->execute();
        $resultBatch = $stmtBatch->get_result();
        $batch_name = $resultBatch->fetch_assoc()['Batch_name'];

        // Output the data dynamically
        echo '<section class="stories">';
        echo '<article class="alumni-story">';
        echo '<img src="data:image/jpeg;base64,' . htmlspecialchars($photo) . '" alt="' . htmlspecialchars($alumni_name) . ' Photo">';
        echo '<div class="story-content">';
        echo '<h2>' . htmlspecialchars($alumni_name) . '</h2>';
        echo '<p>Batch ' . htmlspecialchars($batch_name) . ' | ' . htmlspecialchars($job_title_name) . ' at ' . htmlspecialchars($company_name) . '</p>';
        echo '<p>' . htmlspecialchars($description) . '</p>';
        echo '</div>';
        echo '</article>';
    }
    
    echo '</section>'; // End of the stories section
    
} else {
    echo "No records found with non-null Description.";
}

// Close connections
$stmtJobTitle->close();
$stmtAlumni->close();
$stmtBatch->close();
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
// end of PHP section
?>

