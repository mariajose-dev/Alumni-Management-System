<?php
include('admindbconnection.php'); // Include your database connection

$edit_mode = false;
$batch_id = '';
$batch_duration = '';
$batch_name = '';

// Add or update batch
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $batch_duration = $_POST['Batch_duration'];
    $batch_name = $_POST['Batch_name'];
    
    if (!empty($batch_duration) && !empty($batch_name) && preg_match("/^\d{4}-\d{4}$/", $batch_name)) {
        // Check if the batch name already exists
        $stmt = $conn->prepare("SELECT COUNT(*) FROM tbl_batch WHERE Batch_name = ? AND Batch_id != ?");
        $stmt->bind_param("si", $batch_name, $batch_id);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();
    
        if ($count > 0) {
            // If the batch name already exists
            echo "<script type='text/javascript'>alert('Error: The batch name already exists!');setTimeout(function() {
                            window.location.href = '" . $_SERVER['PHP_SELF'] . "';
                        }, 1000);</script>";
        } else {
            if (isset($_POST['batch_id']) && !empty($_POST['batch_id'])) {
                // Update batch
                $batch_id = $_POST['batch_id'];
                $stmt = $conn->prepare("UPDATE tbl_batch SET Batch_duration = ?, Batch_name = ? WHERE Batch_id = ?");
                $stmt->bind_param("ssi", $batch_duration, $batch_name, $batch_id);
                $stmt->execute();
                $stmt->close();
                echo "<script type='text/javascript'>
                        alert('Batch updated successfully!');
                        setTimeout(function() {
                            window.location.href = '" . $_SERVER['PHP_SELF'] . "';
                        }, 1000);
                      </script>";
            } else {
                // Insert new batch
                $status = 1;
                $stmt = $conn->prepare("INSERT INTO tbl_batch (Batch_duration, Batch_name, status) VALUES (?, ?, ?)");
                $stmt->bind_param("ssi", $batch_duration, $batch_name, $status);
                $stmt->execute();
                $stmt->close();
                echo "<script type='text/javascript'>
                        alert('Batch added successfully!');
                        setTimeout(function() {
                            window.location.href = '" . $_SERVER['PHP_SELF'] . "';
                        }, 1000);
                      </script>";
            }
        }
    } else {
        echo "<script type='text/javascript'>alert('Please fill out all fields with valid values.');</script>";
    }
}    

// Fetch data to prefill the form for editing
if (isset($_GET['edit'])) {
    $batch_id = $_GET['edit'];
    $edit_mode = true;
    $stmt = $conn->prepare("SELECT * FROM tbl_batch WHERE Batch_id = ?");
    $stmt->bind_param("i", $batch_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $batch = $result->fetch_assoc();
    $batch_duration = $batch['Batch_duration'];
    $batch_name = $batch['Batch_name'];
    $stmt->close();
}

// Update batch status to 0 (soft delete)
if (isset($_GET['deactivate'])) {
    $batch_id = $_GET['deactivate'];
    $stmt = $conn->prepare("UPDATE tbl_batch SET status = 0 WHERE Batch_id = ?");
    $stmt->bind_param("i", $batch_id);
    $stmt->execute();
    $stmt->close();
    header("Location: {$_SERVER['PHP_SELF']}");
    exit();
}

// Update batch status active
if (isset($_GET['activate'])) {
    $batch_id = $_GET['activate'];
    $stmt = $conn->prepare("UPDATE tbl_batch SET status = 1 WHERE Batch_id = ?");
    $stmt->bind_param("i", $batch_id);
    $stmt->execute();
    $stmt->close();
    header("Location: {$_SERVER['PHP_SELF']}");
    exit();
}

// Fetch all batches with status 
$batches = $conn->query("SELECT * FROM tbl_batch");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Batch Management</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        #Batch_name {
            width: 97.2%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }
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
        <h1><center>Batch Management</center></h1>
        <h2><?php echo $edit_mode ? 'Edit Batch' : 'Add New Batch'; ?></h2>
        <form method="POST" action="">
            <input type="hidden" name="batch_id" value="<?php echo $batch_id; ?>">
            
            <label for="Batch_duration">Batch Duration:</label>
            <select name="Batch_duration" id="Batch_duration" required>
                <option value="">Select Duration</option>
                <option value="2 year" <?php if ($batch_duration == '2 year') echo 'selected'; ?>>2 Year</option>
                <option value="3 year" <?php if ($batch_duration == '3 year') echo 'selected'; ?>>3 Year</option>
                <option value="4 year" <?php if ($batch_duration == '4 year') echo 'selected'; ?>>4 Year</option>
            </select>
            <br><br>

            <label for="Batch_name">Batch Name (format: YYYY-YYYY):</label>
            <input type="text" name="Batch_name" id="Batch_name" pattern="\d{4}-\d{4}" title="Format: YYYY-YYYY" value="<?php echo $batch_name; ?>" required>
            <span id="batchError" style="color: red;"></span>
            <br><br>

            <input type="submit" value="<?php echo $edit_mode ? 'Update Batch' : 'Add Batch'; ?>">
        </form>

        

        <h2>List of Batches</h2>
        <table border="1" cellpadding="10">
            <tr>
                <th>Batch ID</th>
                <th>Batch Duration</th>
                <th>Batch Name</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = $batches->fetch_assoc()) : ?>
                <tr>
                    <td><?php echo $row['Batch_id']; ?></td>
                    <td><?php echo $row['Batch_duration']; ?></td>
                    <td><?php echo $row['Batch_name']; ?></td>
                    <td><?php echo $row['status']== 1 ? 'Active' : 'Inactive'; ?></td>
                    <td>
                        <?php if ($row['status'] == 1) { ?>
                            <a href="?edit=<?php echo $row['Batch_id']; ?>">Edit</a> | 
                            <a href="?deactivate=<?php echo $row['Batch_id']; ?>" onclick="return confirm('Are you sure you want to deactivate this batch?');">Deactivate</a>
                        <?php } else { ?>
                            <a href="?activate=<?php echo $row['Batch_id']; ?>" onclick="return confirm('Are you sure you want to activate this batch?')">Activate</a>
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

<script>
    document.getElementById('Batch_name').addEventListener('input', function() {
    var batchInput = this.value;
    var errorMsg = document.getElementById('batchError');
    
    // Clear any previous error message
    errorMsg.textContent = '';

    // Regular expression to check the format YYYY-YYYY
    var batchPattern = /^\d{4}-\d{4}$/;
    if (!batchPattern.test(batchInput)) {
        errorMsg.textContent = 'Invalid format! Please use YYYY-YYYY.';
        return;
    }


    // Split the input to get the start and end year
    var years = batchInput.split('-');
    var startYear = parseInt(years[0]);
    var endYear = parseInt(years[1]);
    var currentYear = new Date().getFullYear();

    // Check if the start and end year are valid (must be strictly in the past)
    if (startYear >= currentYear || endYear >= currentYear) {
        errorMsg.textContent = 'Both years must be strictly before the current year.';
        return;
    }

    // Check if the end year is greater than the start year
    if (endYear <= startYear) {
        errorMsg.textContent = 'End year must be greater than the start year.';
        return;
    }
});
</script>

<?php
$conn->close();
?>
