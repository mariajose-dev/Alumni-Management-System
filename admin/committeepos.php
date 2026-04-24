<?php
include('admindbconnection.php'); // Include your database connection

$edit_mode = false;
$committeepos_id = '';
$committeepos_name = '';

// Add or update course
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["sub"])) {
    $committeepos_name = trim($_POST['CommitteePos_name']);
    $errors = [];

    // Validation
    if (empty($committeepos_name)) {
        $errors[] = "Committee committeepos name cannot be empty.";
    }

    if (!preg_match("/^[a-zA-Z\s]+$/", $committeepos_name)) {
        $errors[] = "Committee committeepos name can only contain letters and spaces.";
    }

    if (strlen($committeepos_name) < 5 || strlen($committeepos_name) > 25) {
        $errors[] = "Committee committeepos name must be between 5 and 25 characters long.";
    }

    if (empty($errors)) {
        if ($edit_mode) {
            // Exclude the current committe Position name from the duplicate check when in edit mode
            $stmt = $conn->prepare("SELECT * FROM tbl_committee_pos WHERE CommitteePos_name = ? AND CommitteePos_id != ?");
            $stmt->bind_param("si", $committeepos_name, $committeepos_id);
        } else {
            // Check for duplicates when adding a new committee position
            $stmt = $conn->prepare("SELECT * FROM tbl_committee_pos WHERE CommitteePos_name = ?");
            $stmt->bind_param("s", $committeepos_name);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $errors[] = "This committee position already exists.";
        }
        $stmt->close();
    }

    if (empty($errors)) {
        // If in edit mode, update the committeepos name
        if (isset($_POST['CommitteePos_id']) && $_POST['CommitteePos_id'] != '') {
            $committeepos_id = $_POST['CommitteePos_id'];
            $stmt = $conn->prepare("UPDATE tbl_committee_pos SET CommitteePos_name = ? WHERE CommitteePos_id = ?");
            $stmt->bind_param("si", $committeepos_name, $committeepos_id);
            $stmt->execute();
            $stmt->close();
            $message = "Committee position name updated successfully!";
        } else {
            // Insert new committee position name
            $status = 1; // Assuming '1' means active
            $stmt = $conn->prepare("INSERT INTO tbl_committee_pos (CommitteePos_name, status) VALUES (?, ?)");
            $stmt->bind_param("si", $committeepos_name, $status);
            $stmt->execute();
            $stmt->close();
            $message = "New Committee Position added successfully!";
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
    $committeepos_id = $_GET['edit'];
    $edit_mode = true;
    $stmt = $conn->prepare("SELECT * FROM tbl_committee_pos WHERE CommitteePos_id = ?");
    $stmt->bind_param("i", $committeepos_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $committee = $result->fetch_assoc();
    if ($committee) {
        $committeepos_name = $committee['CommitteePos_name'];
    }
    $stmt->close();
}

// Update committee position status to 0 (soft delete)
if (isset($_GET['deactivate'])) {
    $committeepos_id = $_GET['deactivate'];
    $stmt = $conn->prepare("UPDATE tbl_committee_pos SET Status = 0 WHERE CommitteePos_id = ?");
    $stmt->bind_param("i", $committeepos_id);
    $stmt->execute();
    $stmt->close();
    header("Location: {$_SERVER['PHP_SELF']}");
    exit();
}
// Update committee position status to 1(activate)
if (isset($_GET['activate'])) {
    $committeepos_id = $_GET['activate'];
    $stmt = $conn->prepare("UPDATE tbl_committee_pos SET Status = 1 WHERE CommitteePos_id = ?");
    $stmt->bind_param("i", $committeepos_id);
    $stmt->execute();
    $stmt->close();
    header("Location: {$_SERVER['PHP_SELF']}");
    exit();
}

// Fetch all courses with status
$committee = $conn->query("SELECT * FROM tbl_committee_pos"); 

?>

<html>
<head>
    <title>Committee Position Management</title>
    <link rel="stylesheet" href="styles.css"> <!-- External CSS -->
    <style>
                body {
            background-color: #caf0f8;
        }
        .container {
            background-color: #FAF9F6;
        }
        input[type='submit']{
            width: 25%;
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
    <h1><center>Committee Position Management</center></h1>
    
    <h2><?php echo $edit_mode ? 'Edit Committee position' : 'Add New Committee Position'; ?></h2>

    <form method="POST" action="" name="CommitteePosForm" onsubmit="return validateCommitteePosName()">
        <label for="committeepos_name">Committee Position Name:</label>
        <input type="text" name="CommitteePos_name" id="committeepos_name" pattern="[A-Za-z\s]+" title="Only alphabets and spaces are allowed" value="<?php echo htmlspecialchars($committeepos_name); ?>" maxlength="25" required>
        <input type="hidden" name="CommitteePos_id" value="<?php echo htmlspecialchars($committeepos_id); ?>"> <!-- Hidden input for committeepos_id -->
        <br><br>
        <input type="submit" name="sub" value="<?php echo $edit_mode ? 'Update Committee Position' : 'Add Committee Position'; ?>">
    </form>

<script>
    function validateCommitteePosName() {
        const CommitteePosNameInput = document.getElementById("committeepos_name").value;
        if (CommitteePosNameInput.length < 5 || JobTitleNameInput.length > 20) {
            alert("Committee position must be between 5 and 20 characters long.");
            return false;
        }
        return true; // Valid input
    }
    </script>


    <h2>List of Committee Positions</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>Committee Pos ID</th>
            <th>Committee Pos Name</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $committee->fetch_assoc()) : ?>
            <tr>
                <td><?php echo $row['CommitteePos_id']; ?></td>
                <td><?php echo htmlspecialchars($row['CommitteePos_name']); ?></td>
                <td><?php echo $row['status']==1? 'Active' : 'Inactive'; ?></td>
                <td>
                <?php if ($row['status'] == 1) { ?>
                    <a href="?edit=<?php echo $row['CommitteePos_id']; ?>">Edit</a> | 
                    <a href="?deactivate=<?php echo $row['CommitteePos_id']; ?>" onclick="return confirm('Are you sure you want to deactivate this committee position?');">Deactivate</a>
                <?php } else { ?>
                    <a href="?activate=<?php echo $row['CommitteePos_id']; ?>" onclick="return confirm('Are you sure you want to activate this committee position?')">Activate</a>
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

