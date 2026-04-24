<?php
include('admindbconnection.php'); // Include your database connection

// Initialize variables
$edit_mode = false;
$executive_id = '';
$executive_type = '';
$staff_id = '';
$alumni_id = '';
$committeePos_id = '';
$status = 1;

// Handle form submission for adding/editing an executive
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $executive_id = $_POST['Executive_id'];
    $executive_type = $_POST['Executive_type'];
    $staff_id = !empty($_POST['Staff_id']) ? (int)$_POST['Staff_id'] : 'NULL';
    $alumni_id = !empty($_POST['Alumni_id']) ? (int)$_POST['Alumni_id'] : 'NULL';
    $committeePos_id = (int)$_POST['CommitteePos_id']; // Ensure this is an integer

    // Check if the CommitteePos_id already exists for another executive
    if (empty($executive_id)) {
        $checkQuery = "SELECT COUNT(*) FROM tbl_executive WHERE CommitteePos_id = $committeePos_id";
        $checkResult = mysqli_query($conn, $checkQuery);
        $checkRow = mysqli_fetch_row($checkResult);

        if ($checkRow[0] > 0) {
            echo "<script>
                    alert('Error: Committee position ID already exists. Please choose a different Committee Position.');
                    window.location.href = '" . $_SERVER['PHP_SELF'] . "';
                  </script>";
            exit();
        }
    }

    // Proceed with the insert or update as before
    if (!empty($executive_id)) {
        // Update executive details
        $query = "UPDATE tbl_executive SET 
                    Executive_type = '$executive_type',
                    Staff_id = $staff_id,
                    Alumni_id = $alumni_id,
                    CommitteePos_id = $committeePos_id,
                    status = $status
                  WHERE Executive_id = $executive_id";
    } else {
        // Insert a new executive record
        $query = "INSERT INTO tbl_executive (Executive_type, Staff_id, Alumni_id, CommitteePos_id, status)
                  VALUES ('$executive_type', $staff_id, $alumni_id, $committeePos_id, $status)";
    }

    // Execute the query
    if (mysqli_query($conn, $query)) {
        echo "Executive details saved successfully.";
        // Redirect to avoid form resubmission
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Handle deletion of an executive
if (isset($_GET['deactivate_id'])) {
    $delete_id = $_GET['deactivate_id'];
    $delete_query = "UPDATE tbl_executive SET status = 0 WHERE Executive_id = $delete_id";
    mysqli_query($conn, $delete_query);
}

// Handle activate of an executive
if (isset($_GET['activate_id'])) {
    $delete_id = $_GET['activate_id'];
    $delete_query = "UPDATE tbl_executive SET status = 1 WHERE Executive_id = $delete_id";
    mysqli_query($conn, $delete_query);
}



// Check for edit request
if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $edit_query = "SELECT * FROM tbl_executive WHERE Executive_id = $edit_id";
    $edit_result = mysqli_query($conn, $edit_query);
    $executive = mysqli_fetch_assoc($edit_result);
    
    $executive_id = $executive['Executive_id'];
    $executive_type = $executive['Executive_type'];
    $staff_id = $executive['Staff_id'];
    $alumni_id = $executive['Alumni_id'];
    $committeePos_id = $executive['CommitteePos_id'];

    // Set edit mode to true when editing
    $edit_mode = true;
}

// Fetch all executive details
//$executives = mysqli_query($conn, "SELECT * FROM tbl_executive");
$executives = mysqli_query($conn, "
    SELECT e.Executive_id, 
           e.Executive_type, 
           s.Staff_name,
           a.Alumni_name,
           c.CommitteePos_name, 
           e.status 
    FROM tbl_executive e
    LEFT JOIN tbl_staff s ON e.Staff_id = s.Staff_id
    LEFT JOIN tbl_alumni a ON e.Alumni_id = a.Alumni_id
    LEFT JOIN tbl_committee_pos c ON e.CommitteePos_id = c.CommitteePos_id
");
?>

<html>
<head>
    <title>Executive Committee Management</title>
    <link rel="stylesheet" href="styles.css">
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
<h1><center>Executive Committee Management</center></h1>
    <h2><?php echo $edit_mode ? 'Edit Executive' : 'Add Executive'; ?></h2>
    
    <form action="" method="POST">
        <input type="hidden" name="Executive_id" value="<?php echo isset($executive_id) ? $executive_id : ''; ?>">

        <label for="executive_type">Executive Type:</label>
        <select id="executive_type" name="Executive_type" onchange="toggleDropdowns()" required>
            <option value="">Select Type</option>
            <option value="STAFF" <?php echo (isset($executive_type) && $executive_type == 'STAFF') ? 'selected' : ''; ?>>STAFF</option>
            <option value="ALUMNI" <?php echo (isset($executive_type) && $executive_type == 'ALUMNI') ? 'selected' : ''; ?>>ALUMNI</option>
        </select>
        <br><br>

        <div id="staff_dropdown" style="display:none;">
            <label for="Staff_id">Select Staff:</label>
            <select id="Staff_id" name="Staff_id">
                <option value="">Select Staff</option>
                <?php
                $staff_query = "SELECT Staff_id, Staff_name FROM tbl_staff";
                $result = mysqli_query($conn, $staff_query);
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '<option value="'.$row['Staff_id'].'" '.(isset($staff_id) && $staff_id == $row['Staff_id'] ? 'selected' : '').'>'.$row['Staff_name'].'</option>';
                }
                ?>
            </select>
        </div>

        <div id="alumni_dropdown" style="display:none;">
            <label for="Alumni_id">Select Alumni:</label>
            <select id="Alumni_id" name="Alumni_id">
                <option value="">Select Alumni</option>
                <?php
                $alumni_query = "SELECT Alumni_id, Alumni_name FROM tbl_alumni";
                $result = mysqli_query($conn, $alumni_query);
                while ($row = mysqli_fetch_assoc($result)) {
                    echo '<option value="'.$row['Alumni_id'].'" '.(isset($alumni_id) && $alumni_id == $row['Alumni_id'] ? 'selected' : '').'>'.$row['Alumni_name'].'</option>';
                }
                ?>
            </select>
        </div>
        <br>

        <label for="CommitteePos_id">Committee Position:</label>
        <select id="CommitteePos_id" name="CommitteePos_id" required>
            <option value="">Select Position</option>
            <?php
            $committee_query = "SELECT CommitteePos_id, CommitteePos_name FROM tbl_committee_pos";
            $result = mysqli_query($conn, $committee_query);
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<option value="'.$row['CommitteePos_id'].'" '.(isset($committeePos_id) && $committeePos_id == $row['CommitteePos_id'] ? 'selected' : '').'>'.$row['CommitteePos_name'].'</option>';
            }
            ?>
        </select>
        <br><br>

        <input type="hidden" name="status" value="1">
        <input type="submit" value="<?php echo $edit_mode ? 'Update Executive' : 'Add Executive'; ?>">
    </form>

    <h2>Executive List</h2>
    <table border="1">
        <tr>
            <th>Executive ID</th>
            <th>Type</th>
            <th>Staff Name</th>
            <th>Alumni Name</th>
            <th>Committee Position Name</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($executives)): ?>
        <tr>
            <td><?php echo $row['Executive_id']; ?></td>
            <td><?php echo $row['Executive_type']; ?></td>
            <td><?php echo $row['Staff_name'] !== null ? $row['Staff_name'] : '-'; ?></td>
            <td><?php echo $row['Alumni_name'] !== null ? $row['Alumni_name'] : '-'; ?></td>
            <td><?php echo $row['CommitteePos_name']; ?></td>
            <td><?php echo $row['status'] == 1 ? 'Active' : 'Inactive'; ?></td>
            <td>
            <?php if ($row['status'] == 1) { ?>
                <a href="?edit_id=<?php echo $row['Executive_id']; ?>">Edit</a> | 
                <a href="?deactivate_id=<?php echo $row['Executive_id']; ?>" onclick="return confirm('Are you sure you want to deactivate this executive?');">Deactivate</a>
            <?php } else { ?>
                <a href="?activate_id=<?php echo $row['Executive_id']; ?>" onclick="return confirm('Are you sure you want to activate this executive?')">Activate</a>
            <?php } ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <script>
        function toggleDropdowns() {
            var executiveType = document.getElementById('executive_type').value;
            var staffDropdown = document.getElementById('staff_dropdown');
            var alumniDropdown = document.getElementById('alumni_dropdown');

            if (executiveType === 'STAFF') {
                staffDropdown.style.display = 'block';
                alumniDropdown.style.display = 'none';
            } else if (executiveType === 'ALUMNI') {
                staffDropdown.style.display = 'none';
                alumniDropdown.style.display = 'block';
            } else {
                staffDropdown.style.display = 'none';
                alumniDropdown.style.display = 'none';
            }
        }

        // Call on page load to set the correct dropdowns
        window.onload = function() {
            toggleDropdowns();
        }
    </script>
<br>
<br>

</div>
</body>
</html>


