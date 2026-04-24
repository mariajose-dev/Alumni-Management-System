<?php
include('admindbconnection.php'); // Include your database connection

$edit_mode = false;
$dept_id = '';
$dept_name = '';

// Add or update department
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["sub"])) {
    $dept_name = trim($_POST['Dept_name']);
    $errors = [];

    // Validation
    if (empty($dept_name)) {
        $errors[] = "Department name cannot be empty.";
    }

    if (!preg_match("/^[a-zA-Z\s]+$/", $dept_name)) {
        $errors[] = "Department name can only contain letters and spaces.";
    }

    if (strlen($dept_name) < 5 || strlen($dept_name) > 40) {
        $errors[] = "Department name must be between 5 and 40 characters long.";
    }

    if (empty($errors)) {
        if ($edit_mode) {
            // Exclude the current department from the duplicate check when in edit mode
            $stmt = $conn->prepare("SELECT * FROM tbl_department WHERE Dept_name = ? AND Dept_id != ?");
            $stmt->bind_param("si", $dept_name, $dept_id);
        } else {
            // Check for duplicates when adding a new department
            $stmt = $conn->prepare("SELECT * FROM tbl_department WHERE Dept_name = ?");
            $stmt->bind_param("s", $dept_name);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $errors[] = "A department with this name already exists.";
        }
        $stmt->close();
    }

    if (empty($errors)) {
        // If in edit mode, update the department
        if (isset($_POST['Dept_id']) && $_POST['Dept_id'] != '') {
            $dept_id = $_POST['Dept_id'];  // Use correct variable
            $stmt = $conn->prepare("UPDATE tbl_department SET Dept_name = ? WHERE Dept_id = ?");
            $stmt->bind_param("si", $dept_name, $dept_id); // Correctly use Dept_id
            $stmt->execute();
            $stmt->close();
            $message = "Department updated successfully!";
        } else {
            // Insert new department
            $status = 1; // Assuming '1' means active
            $stmt = $conn->prepare("INSERT INTO tbl_department (Dept_name, status) VALUES (?, ?)");
            $stmt->bind_param("si", $dept_name, $status);
            $stmt->execute();
            $stmt->close();
            $message ="Department added successfully!";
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
    $dept_id = $_GET['edit'];
    $edit_mode = true;
    $stmt = $conn->prepare("SELECT * FROM tbl_department WHERE Dept_id = ?");
    $stmt->bind_param("i", $dept_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $dept = $result->fetch_assoc();
    if ($dept) {
        $dept_name = $dept['Dept_name'];
    }
    $stmt->close();
}

// Update department status to 0 (soft delete)
if (isset($_GET['deactivate'])) {
    $dept_id = $_GET['deactivate'];
    $stmt = $conn->prepare("UPDATE tbl_department SET status = 0 WHERE Dept_id = ?");
    $stmt->bind_param("i", $dept_id);
    $stmt->execute();
    $stmt->close();
    header("Location: {$_SERVER['PHP_SELF']}");
    exit();
}

// Update department status as activate or 1
if (isset($_GET['activate'])) {
    $dept_id = $_GET['activate'];
    $stmt = $conn->prepare("UPDATE tbl_department SET status = 1 WHERE Dept_id = ?");
    $stmt->bind_param("i", $dept_id);
    $stmt->execute();
    $stmt->close();
    header("Location: {$_SERVER['PHP_SELF']}");
    exit();
}

// Fetch all active departments (status = 1)
$courses = $conn->query("SELECT * FROM tbl_department"); // Fetch only active departments

?>

<html>
<head>
    <title>Department Management</title>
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
    <h1><center>Department Management</center></h1>
    
    <h2><?php echo $edit_mode ? 'Edit Department' : 'Add New Department'; ?></h2>

    <form method="POST" action="" name="deptForm" onsubmit="return validateDepartmentName()">
        <label for="Dept_name">Department Name:</label>
        <input type="text" name="Dept_name" id="Dept_name" pattern="[A-Za-z\s]+" title="Only alphabets and spaces are allowed" value="<?php echo htmlspecialchars($dept_name); ?>" maxlength="40" required>
        <input type="hidden" name="Dept_id" value="<?php echo htmlspecialchars($dept_id); ?>"> <!-- Hidden input for dept_id -->
        <br><br>
        <input type="submit" name="sub" value="<?php echo $edit_mode ? 'Update Department' : 'Add Department'; ?>">
    </form>
       
    <script>
    function validateDepartmentName() {
        const deptNameInput = document.getElementById("Dept_name").value;
        if (deptNameInput.length < 5 || deptNameInput.length > 40) {
            alert("Department name must be between 5 and 40 characters long.");
            return false;
        }
        return true; // Valid input
    }
    </script>

    

    <h2>List of Departments</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>Department ID</th>
            <th>Department Name</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $courses->fetch_assoc()) : ?>
            <tr>
                <td><?php echo $row['Dept_id']; ?></td>
                <td><?php echo htmlspecialchars($row['Dept_name']); ?></td>
                <td><?php echo $row['status']== 1 ? 'Active' : 'Inactive'; ?></td>
                <td>
                <?php if ($row['status'] == 1) { ?>
                    <a href="?edit=<?php echo $row['Dept_id']; ?>">Edit</a> | 
                    <a href="?deactivate=<?php echo $row['Dept_id']; ?>" onclick="return confirm('Are you sure you want to deactivate this department?');">Deactivate</a>
                <?php } else { ?>
                    <a href="?activate=<?php echo $row['Dept_id']; ?>" onclick="return confirm('Are you sure you want to activate this department?')">Activate</a>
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
