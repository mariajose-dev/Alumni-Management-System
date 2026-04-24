<?php
// Connection to database
include('dbconnection.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Alumni_id = $_POST['Alumni_id'];
    $Job_title_id = $_POST['Job_title_id'];
    $Company_name = $_POST['Company_name'];
    $Phone_no = $_POST['Phone_no'];
    $status = 1; // Status set to 1

    // Handling file upload (photo)
    $photo = '';
    if (isset($_FILES['Photo']) && $_FILES['Photo']['error'] == 0) {
        $image_data = file_get_contents($_FILES['Photo']['tmp_name']);
        $photo = base64_encode($image_data);
    }
    
    // Sanitize phone number to prevent SQL injection
    $Phone_no = mysqli_real_escape_string($conn, $Phone_no);

    // Check for duplicate phone number
    $checkQuery = "SELECT * FROM tbl_al_profile WHERE Phone_no = '$Phone_no'";
    $checkResult = $conn->query($checkQuery);

    if ($checkResult->num_rows > 0) {
        // Duplicate phone number found
        echo "<script>
                alert('Error: Phone number already exists.');
                window.location.href = 'alprofilesetup.php?Alumni_id=$Alumni_id';
              </script>";
    } 
    else {
        // Validate phone number format (ensure 10 digits)
        if (preg_match('/^[0-9]{10}$/', $Phone_no)) {
            // Proceed with insertion if all fields are not empty
            if (!empty($photo) && !empty($Alumni_id) && !empty($Job_title_id) && !empty($Company_name) && !empty($Phone_no) && !empty($status)) {
                $sql = "INSERT INTO tbl_al_profile (Alumni_id, Job_title_id, Company_name, Photo, Phone_no, Status) 
                        VALUES ('$Alumni_id', '$Job_title_id', '$Company_name', '$photo', '$Phone_no', '$status')";

                if ($conn->query($sql) === TRUE) {
                    echo "<script>
                           alert('Profile setup details stored successfully!');
                           window.location.href = '../home/alumnilogin.php';
                          </script>";
                } else {
                    echo "<script>alert('Error: " . $conn->error . "');</script>";
                }
            } else {
                echo "<script>alert('File upload error or missing data!');</script>";
            }
        } else {
            echo "<script>alert('Invalid phone number! Phone number should be 10 digits.');</script>";
        }
    }
}

$conn->close();
?>
