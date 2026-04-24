<?php
// Database connection
include 'admindbconnection.php';

// Fetch alumni names and descriptions
$alumni_result = $conn->query("
    SELECT a.Alumni_id, a.Alumni_name, p.Description 
    FROM tbl_alumni a 
    LEFT JOIN tbl_al_profile p ON a.Alumni_id = p.Alumni_id
");

// Fetch alumni IDs that already have descriptions
$disabled_alumni = [];
$disable_result = $conn->query("SELECT Alumni_id FROM tbl_al_profile WHERE Description IS NOT NULL");
while ($row = $disable_result->fetch_assoc()) {
    $disabled_alumni[] = $row['Alumni_id'];
}

// Initialize variables for form fields
$selected_alumni_id = '';
$selected_description = '';
$selected_batch_id = '';

// Check if the edit button was clicked
if (isset($_POST['edit'])) {
    $selected_alumni_id = $_POST['alumni_id'];
    $selected_description = $_POST['description'];

    // Fetch the batch ID for the selected alumni
    $batch_query = "SELECT Batch_id FROM tbl_alumni WHERE Alumni_id = ?";
    $stmt = $conn->prepare($batch_query);
    $stmt->bind_param("i", $selected_alumni_id);
    $stmt->execute();
    $stmt->bind_result($selected_batch_id);
    $stmt->fetch();
    $stmt->close();
}

// Handle form submission for updating description or adding a new one
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $alumni_id = $_POST['alumni_id'];
    $batch_id = $_POST['Batch_id'];
    $description = $_POST['description'];

    // Validate alumni and batch
    $validation_query = "SELECT b.Batch_name 
        FROM tbl_alumni a 
        JOIN tbl_batch b ON a.Batch_id = b.Batch_id 
        WHERE a.Alumni_id = ? AND b.Batch_id = ?";
    $stmt = $conn->prepare($validation_query);
    $stmt->bind_param("ii", $alumni_id, $batch_id);
    $stmt->execute();
    $result_exists = $stmt->fetch();
    $stmt->close();

    if (!$result_exists) {
        echo "<script>alert('Invalid Alumni or Batch selected.');</script>";
    } else {
        // Check if record exists in tbl_al_profile
        $check_query = "SELECT 1 FROM tbl_al_profile WHERE Alumni_id = ?";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param("i", $alumni_id);
        $stmt->execute();
        $exists = $stmt->fetch();
        $stmt->close();

        if ($exists) {
            // Update existing record
            $update_query = "UPDATE tbl_al_profile SET Description = ? WHERE Alumni_id = ?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param("si", $description, $alumni_id);
        } else {
            // Insert new record
            $insert_query = "INSERT INTO tbl_al_profile (Alumni_id, Description) VALUES (?, ?)";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("is", $alumni_id, $description);
        }
        
        if ($stmt->execute()) {
            echo "<script>alert('Description " . ($exists ? "updated" : "added") . " successfully');</script>";
        } else {
            echo "<script>alert('Failed to " . ($exists ? "update" : "add") . " description');</script>";
        }
        $stmt->close();
    }
}

// Fetch all descriptions which are not null
$descriptions_query = "
    SELECT a.Alumni_id, a.Alumni_name, p.Description 
    FROM tbl_al_profile p
    JOIN tbl_alumni a ON p.Alumni_id = a.Alumni_id 
    WHERE p.Description IS NOT NULL
";
$descriptions_result = $conn->query($descriptions_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Description Form</title>
    <link rel="stylesheet" href="styles.css">
    <script>
        function fetchDetails(alumniId) {
            if (alumniId === "") {
                document.getElementById("description").value = "";
                document.getElementById("Batch_id").selectedIndex = 0; // Reset batch select
                return;
            }
            fetch('get_details.php?alumni_id=' + alumniId)
                .then(response => response.json())
                .then(data => {
                    document.getElementById("description").value = data.description;
                    document.getElementById("Batch_id").value = data.batch_id; // Update selected batch id
                });
        }
    </script>
    <style>
        textarea {
    width: 100%;
    max-width: 770px; /* Limits the max width of the textarea */
    min-height: 100px; /* Minimum height */
    padding: 10px;
    margin-top: 4px;
    font-family: Arial, sans-serif;
    font-size: 16px;
    border: 1px solid #ccc;
    border-radius: 5px;
    resize: vertical; /* Allows users to resize vertically only */
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

textarea:focus {
    outline: none;
    box-shadow: 0 2px 8px rgba(0, 0, 0.2, 0.2); /* Adds a subtle shadow on focus */
}

        body {
            background-color: #caf0f8;
        }
        .container {
            background-color: #FAF9F6;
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
        <h1><center>Alumni Description Form</center></h1>
        <h2>
            <?php 
            // Display "Add Description" if no alumni and description are selected; otherwise, display "Edit Description"
            echo ($selected_alumni_id && $selected_description) ? "Edit Description" : "Add Description"; 
            ?>
        </h2>
        <form action="" method="POST">
            <label for="alumni">Select Alumni:</label>
            <select name="alumni_id" id="alumni" required onchange="fetchDetails(this.value)">
                <option value="">Select Alumni</option>
                <?php while ($row = $alumni_result->fetch_assoc()) { ?>
                    <option value="<?php echo $row['Alumni_id']; ?>" <?php echo ($row['Alumni_id'] == $selected_alumni_id) ? 'selected' : ''; ?> <?php echo in_array($row['Alumni_id'], $disabled_alumni) ? 'disabled' : ''; ?>>
                        <?php echo $row['Alumni_name']; ?>
                    </option>             
                <?php } ?>
            </select><br><br>

            <label for="Batch_id">Select Batch:</label>
            <select name="Batch_id" id="Batch_id" required>
                <option value="">Select Batch</option>
                <?php 
                // Fetch batch names
                $batch_result = $conn->query("SELECT Batch_id, Batch_name FROM tbl_batch");
                while ($row = $batch_result->fetch_assoc()) { ?>
                    <option value="<?php echo $row['Batch_id']; ?>" <?php echo ($row['Batch_id'] == $selected_batch_id) ? 'selected' : ''; ?> >  <?php echo $row['Batch_name']; ?></option>
                <?php } ?>
            </select><br><br>

            <label for="description">Description:</label><br>
            <textarea id="description" name="description" rows="4" cols="50" required><?php echo htmlspecialchars($selected_description); ?></textarea><br><br>

            <?php if ($selected_alumni_id && $selected_description): ?>
                <input type="hidden" name="alumni_id" value="<?php echo $selected_alumni_id; ?>">
                <input type="submit" name="save" value="Update Description">
            <?php else: ?>
                <input type="submit" name="save" value="Add Description">
            <?php endif; ?>
        </form>
        
        <h2>Alumni Descriptions</h2>
        <?php if ($descriptions_result->num_rows > 0) { ?>
            <table>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
                <?php while ($desc_row = $descriptions_result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($desc_row['Alumni_name']); ?></td>
                        <td><?php echo htmlspecialchars($desc_row['Description']); ?></td>
                        <td>
                            <form action="" method="POST" style="display:inline;">
                                <input type="hidden" name="alumni_id" value="<?php echo $desc_row['Alumni_id']; ?>">
                                <input type="hidden" name="description" value="<?php echo htmlspecialchars($desc_row['Description']); ?>">
                                <input type="submit" name="edit" value="Edit">
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        <?php } else { ?>
            <p>No descriptions available.</p>
        <?php } ?>
        
        <br>

    </div>
</body>
</html>

<?php
$conn->close();
?>