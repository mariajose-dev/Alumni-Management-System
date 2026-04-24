<?php
session_start();
require_once 'admindbconnection.php'; // Include your database connection



// Handle form submission for editing
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $alumni_id = $_POST['alumni_id'];
    $alumni_uname = $_POST['alumni_uname'];
    $alumni_pass = $_POST['alumni_pass'];

    // Hash the new password
    $hashed_password = password_hash($alumni_pass, PASSWORD_BCRYPT);

    // Update query
    $update_query = "UPDATE tbl_al_login SET Alumni_uname = ?, Alumni_pass = ? WHERE Alumni_id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param('ssi', $alumni_uname, $hashed_password, $alumni_id);
    
    if ($stmt->execute()) {
        // Optional: You can set a success message here
        $success_message = "Record updated successfully.";
    } else {
        // Optional: You can set an error message here
        $error_message = "Error updating record: " . $conn->error();
    }

    // Close the statement
    $stmt->close();
}

// Fetch all alumni records
$query = "SELECT Alumni_id, Alumni_uname, Alumni_pass FROM tbl_al_login";
$result = $conn->query($query);
?>


<html >
<head>
    <title>Edit Alumni Login Details</title>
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

<h2>Edit Alumni Login Details</h2>

<?php if (isset($success_message)): ?>
    <div class="message"><?php echo $success_message; ?></div>
<?php endif; ?>

<?php if (isset($error_message)): ?>
    <div class="error"><?php echo $error_message; ?></div>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>Alumni ID</th>
            <th>Username</th>
            <th>Password</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    
    <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['Alumni_id']; ?></td>
                    <td>
                        <form method="POST" action="">
                            <input type="hidden" name="alumni_id" value="<?php echo $row['Alumni_id']; ?>">
                            <input type="text" name="alumni_uname" value="<?php echo $row['Alumni_uname']; ?>" required>
                    </td>
                    <td>
                            <input type="password" name="alumni_pass" value="<?php echo $row['Alumni_pass']; ?>" required>
                    </td>
                    <td>
                            <button type="submit" class="edit-button">Edit</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">No records found.</td>
            </tr>
        <?php endif; ?>
    

    </tbody>
</table>
<br>
<br>
</div>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
