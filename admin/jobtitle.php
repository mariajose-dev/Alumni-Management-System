<?php
include('admindbconnection.php'); // Include your database connection

$edit_mode = false;
$job_title_id = '';
$job_title_name = '';

// Add or update course
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["sub"])) {
    $job_title_name = trim($_POST['Job_title_name']);
    $errors = [];

    // Validation
    if (empty($job_title_name)) {
        $errors[] = "Job title cannot be empty.";
    }

    if (!preg_match("/^[a-zA-Z\s]+$/", $job_title_name)) {
        $errors[] = "Job title can only contain letters and spaces.";
    }

    if (strlen($job_title_name) < 5 || strlen($job_title_name) > 20) {
        $errors[] = "Job title must be between 5 and 20 characters long.";
    }

    if (empty($errors)) {
        if ($edit_mode) {
            // Exclude the current job title from the duplicate check when in edit mode
            $stmt = $conn->prepare("SELECT * FROM tbl_job_title WHERE Job_title_name = ? AND Job_title_id != ?");
            $stmt->bind_param("si", $job_title_name, $job_title_id);
        } else {
            // Check for duplicates when adding a new job title
            $stmt = $conn->prepare("SELECT * FROM tbl_job_title WHERE Job_title_name = ?");
            $stmt->bind_param("s", $job_title_name);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $errors[] = "This Job title name already exists.";
        }
        $stmt->close();
    }

    if (empty($errors)) {
        // If in edit mode, update the course
        if (isset($_POST['Job_title_id']) && $_POST['Job_title_id'] != '') {
            $job_title_id = $_POST['Job_title_id'];
            $stmt = $conn->prepare("UPDATE tbl_job_title SET Job_title_name = ? WHERE Job_title_id = ?");
            $stmt->bind_param("si", $job_title_name, $job_title_id);
            $stmt->execute();
            $stmt->close();
           $message ="Job Title updated successfully!";
        } else {
            // Insert new job title
            $status = 1; // Assuming '1' means active
            $stmt = $conn->prepare("INSERT INTO tbl_job_title (Job_title_name, Status) VALUES (?, ?)");
            $stmt->bind_param("si", $job_title_name, $status);
            $stmt->execute();
            $stmt->close();
            $message ="Job title added successfully!";
        }

        echo "<script type='text/javascript'>
        alert('$message');
        setTimeout(function() {
            window.location.href = '" . $_SERVER['PHP_SELF'] . "';
        }, 1000);
      </script>";
        exit();
    } else {
        // Display errors
        foreach ($errors as $error) {
            echo "<p>$error</p>";
        }
    }
}

// Fetch data to prefill the form for editing
if (isset($_GET['edit'])) {
    $job_title_id = $_GET['edit'];
    $edit_mode = true;
    $stmt = $conn->prepare("SELECT * FROM tbl_job_title WHERE Job_title_id = ?");
    $stmt->bind_param("i", $job_title_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $jobtitle = $result->fetch_assoc();
    if ($jobtitle) {
        $job_title_name = $jobtitle['Job_title_name'];
    }
    $stmt->close();
}

// Update course status to 0 (soft delete)
if (isset($_GET['deactivate'])) {
    $job_title_id = $_GET['deactivate'];
    $stmt = $conn->prepare("UPDATE tbl_job_title SET Status = 0 WHERE Job_title_id = ?");
    $stmt->bind_param("i", $job_title_id);
    $stmt->execute();
    $stmt->close();
    header("Location: {$_SERVER['PHP_SELF']}");
    exit();
}

// Update course status to 1 (activate)
if (isset($_GET['activate'])) {
    $job_title_id = $_GET['activate'];
    $stmt = $conn->prepare("UPDATE tbl_job_title SET Status = 1 WHERE Job_title_id = ?");
    $stmt->bind_param("i", $job_title_id);
    $stmt->execute();
    $stmt->close();
    header("Location: {$_SERVER['PHP_SELF']}");
    exit();
}

// Fetch all courses with status
$jobtitle = $conn->query("SELECT * FROM tbl_job_title"); 
?>

<html>
<head>
    <title>Job Title Management</title>
    <link rel="stylesheet" href="styles.css"> <!-- External CSS -->
    <style>
        body {
            background-color: #caf0f8;
        }
        .container {
            background-color: #FAF9F6;
        }
        input[type='submit']{
            width: 20%;
            padding: 10px;
            background-color: #007BFF;
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
            display: block;        /* Makes the button a block element */
            margin: 0 auto;       /* Centers the button horizontally */
        }
        .admindashbtn a{
            position: absolute;
            text-decoration: none;
            background-color: #007BFF; /* Bright blue background */
            color: white; /* White text */
            border: none; /* No border */
            cursor: pointer; /* Pointer cursor on hover */
            font-weight: bold;
            /* Adjust these properties to change the button size */
            padding: 10px 15px; /* Reduced padding */
            font-size: 14px; /* Smaller font size */
            border-radius: 4px; /* Less rounded corners */
            margin-top: 20px; /* Adds space above the button to push it down */
            margin-left: 10px;
            display: inline-block; /* Ensures the margin-top applies correctly */
        }
    </style>
</head>
<body>
<div class="admindashbtn">
<a href="dash.php">Go to Admin Dashboard</a>
</div>
<div class="container">
    <h1><center>Job Title Management</center></h1>
    
    <h2><?php echo $edit_mode ? 'Edit Job Title' : 'Add New Job Title'; ?></h2>

    <form method="POST" action="" name="JobTitleForm" onsubmit="return validateJobTitleName()">
        <label for="Job_title_name">Job Title Name:</label>
        <input type="text" name="Job_title_name" id="Job_title_name" pattern="[A-Za-z\s]+" title="Only alphabets and spaces are allowed" value="<?php echo htmlspecialchars($job_title_name); ?>" maxlength="20" required>
        <input type="hidden" name="Job_title_id" value="<?php echo htmlspecialchars($job_title_id); ?>"> <!-- Hidden input for job_title_id -->
        <br><br>
        <input type="submit" name="sub" value="<?php echo $edit_mode ? 'Update Job Title' : 'Add Job Title'; ?>">
    </form>

<script>
    function validateJobTitleName() {
        const JobTitleNameInput = document.getElementById("Job_title_name").value;
        if (JobTitleNameInput.length < 5 || JobTitleNameInput.length > 20) {
            alert("Job Title must be between 5 and 20 characters long.");
            return false;
        }
        return true; // Valid input
    }
    </script>



    <h2>List of Job Titles</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>Job Title ID</th>
            <th>Job Title Name</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $jobtitle->fetch_assoc()) : ?>
            <tr>
                <td><?php echo $row['Job_title_id']; ?></td>
                <td><?php echo htmlspecialchars($row['Job_title_name']); ?></td>
                <td><?php echo $row['status']== 1 ? 'Active' : 'Inactive'; ?></td>
                <td>
                <?php if ($row['status'] == 1) { ?>
                    <a href="?edit=<?php echo $row['Job_title_id']; ?>">Edit</a> | 
                    <a href="?deactivate=<?php echo $row['Job_title_id']; ?>" onclick="return confirm('Are you sure you want to deactivate this job title?');">Deactivate</a>
                <?php } else { ?>
                    <a href="?activate=<?php echo $row['Job_title_id']; ?>" onclick="return confirm('Are you sure you want to activate this job title?')">Activate</a>
                <?php } ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
<br>
<br>

</div>
</body>

</html>

<?php
$conn->close();
?>






