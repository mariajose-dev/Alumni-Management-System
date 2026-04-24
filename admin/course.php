<?php
include('admindbconnection.php'); // Include your database connection

$edit_mode = false;
$course_id = '';
$course_name = '';


// Add or update course
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["sub"])) {
    $course_name = trim($_POST['Course_name']);
    $dept_id = $_POST['Dept_id'];
    $errors = [];

    // Validation
    if (empty($course_name)) {
        $errors[] = "Course name cannot be empty.";
    }

    if (!preg_match("/^[a-zA-Z\s\.]+$/", $course_name)) {
        $errors[] = "Course name can only contain letters, spaces, and periods.";
    }

    if (strlen($course_name) < 3 || strlen($course_name) > 20) {
        $errors[] = "Course name must be between 3 and 20 characters long.";
    }
    if (empty($dept_id)) {
        $errors[] = "Please select a department.";
    }

        // Check for duplicates if no errors yet
        if (empty($errors)) {
            if (isset($_POST['course_id']) && $_POST['course_id'] != '') {
                // Edit mode: Check if the new course name already exists
                $course_id = $_POST['course_id'];
                $stmt = $conn->prepare("SELECT * FROM tbl_course WHERE Course_name = ? AND Course_id != ?");
                $stmt->bind_param("si", $course_name, $course_id);
            } else {
                // Add mode: Check if the course name already exists
                $stmt = $conn->prepare("SELECT * FROM tbl_course WHERE Course_name = ?");
                $stmt->bind_param("s", $course_name);
            }
    
            $stmt->execute();
            $result = $stmt->get_result();
    
            if ($result->num_rows > 0) {
                $errors[] = "A course with this name already exists.";
            }
            $stmt->close();
        }

    if (empty($errors)) {
        // If in edit mode, update the course
        if (isset($_POST['course_id']) && $_POST['course_id'] != '') {
            $course_id = $_POST['course_id'];
            $stmt = $conn->prepare("UPDATE tbl_course SET Course_name = ?, Dept_id = ? WHERE Course_id = ?");
            $stmt->bind_param("sii", $course_name, $dept_id, $course_id);
            $stmt->execute();
            $stmt->close();
            $message = "Course updated successfully!";
        }
    
         else {
            // Insert new course
            $status = 1; // Assuming '1' means active
            $stmt = $conn->prepare("INSERT INTO tbl_course (Course_name, Dept_id, Status) VALUES (?, ?, ?)");
            $stmt->bind_param("sii", $course_name, $dept_id, $status);
            $stmt->execute();
            $stmt->close();
            $message = "Course added successfully!";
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
    $course_id = $_GET['edit'];
    $edit_mode = true;
    $stmt = $conn->prepare("SELECT * FROM tbl_course WHERE Course_id = ?");
    $stmt->bind_param("i", $course_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $course = $result->fetch_assoc();
    if ($course) {
        $course_name = $course['Course_name'];
        $dept_id = $course['Dept_id']; // Retrieve the Dept_id for editing
    }
    $stmt->close();
}

// Update course status to 0 (soft delete)
if (isset($_GET['deactivate'])) {
    $course_id = $_GET['deactivate'];
    $stmt = $conn->prepare("UPDATE tbl_course SET Status = 0 WHERE Course_id = ?");
    $stmt->bind_param("i", $course_id);
    $stmt->execute();
    $stmt->close();
    header("Location: {$_SERVER['PHP_SELF']}");
    exit();
}
// Update course status to 1 (activate)
if (isset($_GET['activate'])) {
    $course_id = $_GET['activate'];
    $stmt = $conn->prepare("UPDATE tbl_course SET Status = 1 WHERE Course_id = ?");
    $stmt->bind_param("i", $course_id);
    $stmt->execute();
    $stmt->close();
    header("Location: {$_SERVER['PHP_SELF']}");
    exit();
}

// Fetch all courses with status
//$courses = $conn->query("SELECT * FROM tbl_course"); // Fetch only active courses
$courses = $conn->query("SELECT c.Course_id, c.Course_name, d.Dept_name, c.status FROM tbl_course c JOIN tbl_department d ON c.Dept_id = d.Dept_id");
?>

<html>
<head>
    <title>Course Management</title>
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
    <h1><center>Course Management</center></h1>
    
    <h2><?php echo $edit_mode ? 'Edit Course' : 'Add New Course'; ?></h2>

    <form method="POST" action="" name="courseForm" onsubmit="return validateCourseName()">

        <label for="Course_name">Course Name:</label>
        <input type="text" name="Course_name" id="Course_name" pattern="[A-Za-z\s]+" title="Only alphabets and spaces and period(.) are allowed" value="<?php echo htmlspecialchars($course_name); ?>" maxlength="20" required>
        
         <!-- Department dropdown -->
         <label for="Dept_id">Department Name:</label>
<select id="Dept_id" name="Dept_id" required>
    <option value="">Select Department</option>
    <?php
        include('admindbconnection.php');
        $dep = mysqli_query($conn, "SELECT * FROM tbl_department");

        while ($d = mysqli_fetch_array($dep)) { 
            // Check if we are in edit mode and the department ID matches
            $selected = ($edit_mode && isset($dept_id) && $d['Dept_id'] == $dept_id) ? 'selected' : '';
    ?>
        <option value="<?php echo $d['Dept_id']; ?>" <?php echo $selected; ?>>
            <?php echo $d['Dept_name']; ?>
        </option>
    <?php } ?> 
</select>
        
        
        <input type="hidden" name="course_id" value="<?php echo htmlspecialchars($course_id); ?>"> <!-- Hidden input for course_id -->
        <br><br>
        <input type="submit" name="sub" value="<?php echo $edit_mode ? 'Update Course' : 'Add Course'; ?>">
    </form>
       
    <script>
    function validateCourseName() {
        const courseNameInput = document.getElementById("Course_name").value;
        if (courseNameInput.length < 3 || courseNameInput.length > 20) {
            alert("Course name must be between 3 and 20 characters long.");
            return false;
        }
        return true; // Valid input
    }
    </script>

    <h2>List of Courses</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>Course ID</th>
            <th>Course Name</th>
            <th>Department Name</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $courses->fetch_assoc()) : ?>
            <tr>
                <td><?php echo $row['Course_id']; ?></td>
                <td><?php echo htmlspecialchars($row['Course_name']); ?></td>
                <td><?php echo $row['Dept_name']; ?></td>
                <td><?php echo $row['status']== 1 ? 'Active' : 'Inactive'; ?></td>
                <td>
                    <?php if ($row['status'] == 1) { ?>
                            <a href="?edit=<?php echo $row['Course_id']; ?>">Edit</a> |
                            <a href="?deactivate=<?php echo $row['Course_id']; ?>" onclick="return confirm('Are you sure you want to deactivate this course?');">Deactivate</a>
                    <?php } else { ?>
                            <a href="?activate=<?php echo $row['Course_id']; ?>" onclick="return confirm('Are you sure you want to activate this course?')">Activate</a>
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



