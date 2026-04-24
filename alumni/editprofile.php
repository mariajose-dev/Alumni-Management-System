<?php
session_start();
include('dbconnection.php');

// Check if user is logged in and Alumni_id is provided
if (!isset($_SESSION['Alumni_id'])) {
    header("Location: ../home/alumnilogin.php");
    exit();
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect the data from the form and validate
    $alumni_id = $_GET['Alumni_id'];
    $job_title_id = $_POST['job_title_id'];
    $company_name = $_POST['company_name'];
    $phone_no = $_POST['phone_no'];


    // Photo upload handling
    $photo = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        // Check for valid image file (optional)
        $allowed_types = ['image/jpeg', 'image/png'];
        if (in_array($_FILES['photo']['type'], $allowed_types)) {
            $photo = file_get_contents($_FILES['photo']['tmp_name']);
        } else {
            $error_message = "Only JPEG or PNG images are allowed.";
        }
    }

    // Validate phone number (should be 10 digits)
    if (strlen($phone_no) != 10 || !ctype_digit($phone_no)) {
        $error_message = "Phone number should be 10 digits!";
    } else {
        // Update the profile in the database
        $sql = "UPDATE tbl_al_profile SET Job_title_id = ?, Company_name = ?, Phone_no = ?, Photo = ? WHERE Alumni_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $job_title_id, $company_name, $phone_no, $photo, $alumni_id);

        if ($stmt->execute()) {
            $success_message = "Profile updated successfully!";
        } else {
            $error_message = "Error updating profile!";
        }
    }
}

// Fetch existing data to populate the form (to display current values)
$alumni_id = $_GET['Alumni_id'];
$sql = "SELECT * FROM tbl_al_profile WHERE Alumni_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $alumni_id);
$stmt->execute();
$result = $stmt->get_result();
$alumni_profile = $result->fetch_assoc();

// Fetch job titles for dropdown
$sql_job_titles = "SELECT * FROM tbl_job_title WHERE status = 1";
$result_job_titles = $conn->query($sql_job_titles);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Alumni Profile</title>
    <style>
        /* Simple styling for the form */
        form {
            width: 50%;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            background-color: white;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .error {
            color: red;
        }
        .success {
            color: green;
        }
        .alumdashbtn {
            position: absolute;
            left: 30px;
            top: 30px;
        }
        a.button-link {
    width: 100%;
    padding: 10px;
    background-color: #007BFF;
    font-size: 13px;
    color: white;
    font-weight: bold;
    text-decoration: none;  /* Removes underline from the link */
    border-radius: 5px;
    cursor: pointer;
    text-align: center;
    display: block;         /* Makes the link behave like a block element */
    margin: 0 auto;         /* Centers the link horizontally */
    text-align: center;     /* Ensures the text is centered */
}
body {
            font-family: Arial, sans-serif;
            background-color: #caf0f8;
            padding: 20px;
        }
    </style>
</head>
<body>
<div class="alumdashbtn">
    <a href="profilepage.php" class="button-link">Go back to Profile Page</a>
</div><br><br>

<h2><center>Edit Alumni Profile</center></h2>

<?php if (isset($error_message)) { echo "<div class='error'>$error_message</div>"; } ?>
<?php if (isset($success_message)) { echo "<div class='success'>$success_message</div>"; } ?>

<form method="POST" enctype="multipart/form-data">
    <label for="job_title_id">Job Title</label>
    <select name="job_title_id" required>
        <option value="">Select Job Title</option>
        <?php while ($job = $result_job_titles->fetch_assoc()) { ?>
            <option value="<?= $job['Job_title_id'] ?>" <?= ($alumni_profile['Job_title_id'] == $job['Job_title_id']) ? 'selected' : '' ?>><?= $job['Job_title_name'] ?></option>
        <?php } ?>
    </select>

    <label for="company_name">Company Name</label>
    <input type="text" name="company_name" value="<?= $alumni_profile['Company_name'] ?>" required>

    <label for="phone_no">Phone Number</label>
    <input type="text" name="phone_no" value="<?= $alumni_profile['Phone_no'] ?>" pattern="\d{10}" title="Phone number must be 10 digits" required>

    <label for="photo">Upload Photo (JPEG or PNG)</label>
    <input type="file" name="photo" accept="image/jpeg, image/png">
    <br>

    <button type="submit">Update Profile</button>
</form>

</body>
</html>