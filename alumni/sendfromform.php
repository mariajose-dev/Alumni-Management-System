<?php
// Include database connection
include('dbconnection.php');

// Function to fetch batch year and course name from database based on selected IDs
function getBatchYearAndCourseName($batch_id, $course_id, $conn) {
    // Fetch batch year
    $batchQuery = "SELECT Batch_name FROM tbl_batch WHERE Batch_id = '$batch_id'";
    $batchResult = mysqli_query($conn, $batchQuery);
    $batchRow = mysqli_fetch_assoc($batchResult);
    $batch_name = $batchRow['Batch_name'];

    // Fetch course name
    $courseQuery = "SELECT Course_name FROM tbl_course WHERE Course_id = '$course_id'";
    $courseResult = mysqli_query($conn, $courseQuery);
    $courseRow = mysqli_fetch_assoc($courseResult);
    $course_name = $courseRow['Course_name'];

    return array($batch_name, $course_name);
}

// Function to check if the CSV contains the valid data
function validateAlumni($alumni_name_lower, $batch_name, $course_name, $csvFile) {
    $file = fopen($csvFile, 'r');
    while (($data = fgetcsv($file)) !== FALSE) {
        // Assuming CSV structure: Alumni_name, Batch_year, Course_name
        if (trim($data[0]) == $alumni_name_lower && trim($data[1]) == $batch_name && trim($data[2]) == $course_name) {
            fclose($file);
            return true; // Valid data
        }
    }
    fclose($file);
    return false; // No match found
}

if (isset($_POST['submit'])) {
    // Retrieve form data
    $alumni_name = mysqli_real_escape_string($conn, $_POST['Alumni_name']);
    $alumni_name_lower = strtolower($alumni_name);
    $alumni_email = mysqli_real_escape_string($conn, $_POST['Alumni_email']);
    $batch_id = mysqli_real_escape_string($conn, $_POST['Batch_id']);
    $course_id = mysqli_real_escape_string($conn, $_POST['Course_id']);

    // Define the path to the CSV file
    $csvFile = 'stud.csv';
    
    // Validate email
    if (!filter_var(trim($_POST["Alumni_email"]), FILTER_VALIDATE_EMAIL)) {
        echo "<script> alert('Invalid email format.'); window.location.href='alsignup.php';</script>";
    } else {
        // Get batch year and course name from the database
        list($batch_name, $course_name) = getBatchYearAndCourseName($batch_id, $course_id, $conn);

        // Check if alumni data is valid by verifying with the CSV file
        if (validateAlumni($alumni_name_lower, $batch_name, $course_name, $csvFile)) {
            
            // Check if the alumni already exists in the database
            $checkQuery = "SELECT * FROM tbl_alumni WHERE Alumni_name = '$alumni_name' 
                           AND Alumni_email = '$alumni_email' 
                           AND Batch_id = '$batch_id' 
                           AND Course_id = '$course_id'";
            $checkResult = mysqli_query($conn, $checkQuery);

            if (mysqli_num_rows($checkResult) > 0) {
                // Alumni already exists
                echo "<script> alert('This alumni entry already exists in the database.'); window.location.href='alsignup.php';</script>";

            } else {
                // Insert the data into tbl_alumni if validation is successful
                $status = 1; // Default status as per your requirements

             // Step 1: Insert the alumni data into tbl_alumni
             $insertQuery = "INSERT INTO tbl_alumni (Alumni_name, Alumni_email, Batch_id, Course_id, status) 
                VALUES ('$alumni_name', '$alumni_email', '$batch_id', '$course_id', '$status')";

             if (mysqli_query($conn, $insertQuery)) {
                // Alumni data successfully inserted
               // Step 2: Get the last inserted Alumni_id
               $alumni_id = mysqli_insert_id($conn);

              // Step 3: Use JavaScript for alert and then redirect
              echo "<script>
                  alert('Alumni data successfully inserted');
                  window.location.href = 'allogin.php?Alumni_id=$alumni_id';
          </script>";
               exit();} 
                 else {echo "Error inserting data: " . mysqli_error($conn);}
            }
        } else {
            // Validation failed
            echo "<script> alert('Invalid Alumni details. Please check the input data.'); window.location.href='alsignup.php'; </script>";
        }
    }

    // Close the database connection
    mysqli_close($conn);
}


