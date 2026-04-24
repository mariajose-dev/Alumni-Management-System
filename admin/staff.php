<?php
include 'admindbconnection.php'; // include your database connection

// Handle Add and Edit form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $staff_id = $_POST['Staff_id'] ?? null;
    $staff_name = $_POST['Staff_name'];
    $staff_uname = $_POST['Staff_uname'];
    $dept_id = $_POST['Dept_id'];
    $status = 1;

    // Create a function to resize the image
    function resizeImage($filePath, $targetWidth, $targetHeight) {
        // Get the image dimensions and type
        list($width, $height, $type) = getimagesize($filePath);
        
        // Create a new image resource
        $srcImage = imagecreatefromstring(file_get_contents($filePath));
        
        // Create a new true color image
        $newImage = imagecreatetruecolor($targetWidth, $targetHeight);
        
        // Resize the image
        imagecopyresampled($newImage, $srcImage, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);
        
        // Output to a temporary variable for base64 encoding
        ob_start();
        imagejpeg($newImage, null, 85); // 85 is the quality factor
        $imageData = ob_get_contents();
        ob_end_clean();
        
        // Free up memory
        imagedestroy($srcImage);
        imagedestroy($newImage);
        
        return base64_encode($imageData);
    }

    // Username validation
    if (!preg_match('/^(?=.*[a-zA-Z])(?=.*[0-9])[a-zA-Z0-9_]{4,20}$/', $staff_uname)) {
        echo "<script type='text/javascript'>
                alert('Username must be alphanumeric, can contain underscores, and must be between 4 to 20 characters.');
                setTimeout(function() {
                    window.location.href = '" . $_SERVER['PHP_SELF'] . "';
                }, 1000);
              </script>";
        exit();
    }

    if($staff_uname) {
  // Check if username exists in tbl_staff
            $sql = "SELECT Staff_id FROM tbl_staff WHERE Staff_uname = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "s", $staff_uname);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
        
            if (mysqli_stmt_num_rows($stmt) > 0) {
                echo "<script type='text/javascript'>
                alert('This username is already taken.');
                setTimeout(function() {
                    window.location.href = '" . $_SERVER['PHP_SELF'] . "';
                }, 10);
              </script>";
            }
            mysqli_stmt_close($stmt);
        
    }

    // Check if password is provided; otherwise, keep the existing one
    if (!empty($_POST['Staff_pass'])) {
        $staff_pass = $_POST['Staff_pass'];

        // Password validation function
        function isValidPassword($password) {
            if (strlen($password) < 8) return false; // Minimum length
            if (!preg_match('/[A-Z]/', $password)) return false; // At least one uppercase letter
            if (!preg_match('/[a-z]/', $password)) return false; // At least one lowercase letter
            if (!preg_match('/\d/', $password)) return false; // At least one digit
            if (!preg_match('/[!@#$%^&*()_+{}\[\]:;"\'<>,.?~`-]/', $password)) return false; // At least one special character
            return true;
        }

        // Validate password if it's not empty
        if (!isValidPassword($staff_pass)) {
            echo "<script type='text/javascript'>
                    alert('Password must be at least 8 characters long and include uppercase, lowercase, numeric, and special characters.');
                    setTimeout(function() {
                        window.location.href = '" . $_SERVER['PHP_SELF'] . "';
                    }, 1000);
                  </script>";
            exit();
        }

        // Hash the password if valid
        $staff_pass = password_hash($staff_pass, PASSWORD_DEFAULT); // Hash the new password
    } else if ($staff_id) {
        // Fetch the existing password if in edit mode and no new password is provided
        $stmt = $conn->prepare("SELECT Staff_pass FROM tbl_staff WHERE Staff_id=?");
        $stmt->bind_param("i", $staff_id);
        $stmt->execute();
        $stmt->bind_result($staff_pass);
        $stmt->fetch();
        $stmt->close();
    }

    // Check if a new photo is uploaded; otherwise, keep the existing one
    $staff_photo = '';
if (isset($_FILES['Staff_photo']) && $_FILES['Staff_photo']['error'] == 0) {
    // Define target dimensions
    $targetWidth = 200;
    $targetHeight = 300;

    // Resize and encode the uploaded image
    $staff_photo = resizeImage($_FILES['Staff_photo']['tmp_name'], $targetWidth, $targetHeight);
}
 else if ($staff_id) {
        // Fetch the existing photo if in edit mode and no new photo is uploaded
        $stmt = $conn->prepare("SELECT Staff_photo FROM tbl_staff WHERE Staff_id=?");
        $stmt->bind_param("i", $staff_id);
        $stmt->execute();
        $stmt->bind_result($staff_photo);
        $stmt->fetch();
        $stmt->close();
    }

    // If $staff_photo is still empty (i.e., no new photo uploaded), keep the existing photo
if ($staff_id && empty($_FILES['Staff_photo']['name'])) {
    // Fetch the existing photo
    $stmt = $conn->prepare("SELECT Staff_photo FROM tbl_staff WHERE Staff_id=?");
    $stmt->bind_param("i", $staff_id);
    $stmt->execute();
    $stmt->bind_result($staff_photo);
    $stmt->fetch();
    $stmt->close();
}

    if ($staff_id) {
        // Edit existing staff
        $sql = "UPDATE tbl_staff SET Staff_name=?, Staff_uname=?, Staff_pass=?, Dept_id=?, Staff_photo=?, status=? WHERE Staff_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssi", $staff_name, $staff_uname, $staff_pass, $dept_id, $staff_photo, $status, $staff_id);
        $stmt->execute();
        $stmt->close();
        echo "<script type='text/javascript'>
                    alert('Staff updated successfully!');
                    setTimeout(function() {
                        window.location.href = '" . $_SERVER['PHP_SELF'] . "';
                    }, 1000);
                  </script>";
            exit();

    } else {
        // Add new staff
        $sql = "INSERT INTO tbl_staff (Staff_name, Staff_uname, Staff_pass, Dept_id, Staff_photo, status) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $staff_name, $staff_uname, $staff_pass, $dept_id, $staff_photo, $status);
        $stmt->execute();
        $stmt->close();
        echo "<script type='text/javascript'>
                    alert('Staff added successfully!');
                    setTimeout(function() {
                        window.location.href = '" . $_SERVER['PHP_SELF'] . "';
                    }, 1000);
                  </script>";
            exit();

    }
   
}

// Soft delete staff
if (isset($_GET['deactivate_id'])) {
    $staff_id = $_GET['deactivate_id'];
    $sql = "UPDATE tbl_staff SET status=0 WHERE Staff_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $staff_id);
    $stmt->execute();
    $stmt->close();
}

// activate staff
if (isset($_GET['activate_id'])) {
    $staff_id = $_GET['activate_id'];
    $sql = "UPDATE tbl_staff SET status=1 WHERE Staff_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $staff_id);
    $stmt->execute();
    $stmt->close();
}



// Fetch staff data for editing
$edit_data = null;
if (isset($_GET['edit_id'])) {
    $staff_id = $_GET['edit_id'];
    $sql = "SELECT * FROM tbl_staff WHERE Staff_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $staff_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_data = $result->fetch_assoc();
    $stmt->close();
}



// Fetch all active staff
$sql = "
SELECT s.*, d.Dept_name 
FROM tbl_staff s 
LEFT JOIN tbl_department d ON s.Dept_id = d.Dept_id
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Management</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* CSS style for the form */
        label {
            font-size: 16px;
            margin-bottom: 8px;
            display: block;
        }
        input[type=text], input[type=password]{
            width: 97%;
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
        button[type='submit']{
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
        .toggle-password {
            position: absolute;
            right: 390px;
            top: 56.5%;
            transform: translateY(-50%);
            cursor: pointer;
        }
         
    </style>
    <script>
        function togglePassword() {
            var passwordField = document.getElementById("Staff_pass");
            if (passwordField.type === "password") {
                passwordField.type = "text";
            } else {
                passwordField.type = "password";
            }
        }
    </script> 
</head>
<body>
<div class="admindashbtn">
<a href="dash.php">Go to Admin Dashboard</a>
</div>

<div class="container">
<h1><center>Staff Management</center></h1>
<h2><?php echo isset($edit_data) ? 'Update Staff' : 'Add Staff'; ?></h2>
<!-- Staff Form -->
<form action="staff.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="Staff_id" id="Staff_id" value="<?php echo isset($edit_data['Staff_id']) ? $edit_data['Staff_id'] : ''; ?>">
    
    <label for="Staff_name">Staff Name:</label>
    <input type="text" name="Staff_name" id="Staff_name" value="<?php echo isset($edit_data['Staff_name']) ? $edit_data['Staff_name'] : ''; ?>" required><br>
    
    <label for="Staff_uname">Username:</label>
    <input type="text" name="Staff_uname" id="Staff_uname" value="<?php echo isset($edit_data['Staff_uname']) ? $edit_data['Staff_uname'] : ''; ?>" required><br>
    
    <label for="Staff_pass">Password:</label>
    <input type="password" name="Staff_pass" id="Staff_pass"><br>
    <span class="toggle-password" onclick="togglePassword()"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M480.18-311Q559-311 614-366.18q55-55.17 55-134Q669-579 613.82-634q-55.17-55-134-55Q401-689 346-633.82q-55 55.17-55 134Q291-421 346.18-366q55.17 55 134 55Zm-.12-101q-36.64 0-62.35-25.65T392-499.94q0-36.64 25.65-62.35T479.94-588q36.64 0 62.35 25.65T568-500.06q0 36.64-25.65 62.35T480.06-412ZM480-157q-163 0-294.5-95T-5-500q59-153 190.5-248T480-843q163 0 294.5 95T965-500q-59 153-190.5 248T480-157Zm0-343Zm.09 222q112.91 0 207.2-60.54Q781.58-399.08 832-500q-50.42-100.92-144.8-161.46Q592.82-722 479.91-722t-207.2 60.54Q178.42-600.92 128-500q50.42 100.92 144.8 161.46Q367.18-278 480.09-278Z"/></svg></span>
        <!-- Display password hint only when editing -->
        <?php if (isset($edit_data)): ?>
        <small style="color: red;">Leave blank to keep the current password</small><br>
    <?php endif; ?>
    
<!-- Department dropdown -->
<label for="Dept_id">Department Name:</label>
<select id="Dept_id" name="Dept_id" required>
    <option value="">Select Department</option>
    <?php
        include('admindbconnection.php');
        $dep = mysqli_query($conn, "SELECT * FROM tbl_department");

        while ($d = mysqli_fetch_array($dep)) { 
            // Set the selected attribute if the department ID matches the one in edit mode
            $selected = (isset($edit_data['Dept_id']) && $d['Dept_id'] == $edit_data['Dept_id']) ? 'selected' : '';
    ?>
        <option value="<?php echo $d['Dept_id']; ?>" <?php echo $selected; ?>>
            <?php echo $d['Dept_name']; ?>
        </option>
    <?php } ?> 
</select>


    <label for="Staff_photo">Photo:</label>
    <input type="file" name="Staff_photo" id="Staff_photo"><br>
    <?php if (!empty($edit_data['Staff_photo'])): ?>
        <br>Current Photo:<br>
        <img src="data:image/jpeg;base64,<?php echo htmlspecialchars($edit_data['Staff_photo']); ?>" alt="Current Photo" width="70" height="80"><br>
        <small style="color: red;">Leave empty to keep the current photo</small><br>
    <?php endif; ?>
    <br>
    <button type="submit"><?php echo isset($edit_data) ? 'Update Staff' : 'Add Staff'; ?></button>
</form>

<!-- Staff List -->
<h3>Staff List</h3>
<table border="1">
    <tr>
        <th>Id</th>
        <th>Name</th>
        <th>Username</th>
        <th>Department Name</th>
        <th>Photo</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['Staff_id']); ?></td>
            <td><?php echo htmlspecialchars($row['Staff_name']); ?></td>
            <td><?php echo htmlspecialchars($row['Staff_uname']); ?></td>
            <td><?php echo htmlspecialchars($row['Dept_name']); ?></td>
            <td>
    <?php if (!empty($row['Staff_photo'])) { ?>
        <img height="30%" width="30%" src="data:image/jpeg;base64,<?php echo htmlspecialchars($row['Staff_photo']); ?>" alt="Staff Image">
    <?php } else { ?>
        No Image
    <?php } ?>
</td>

            <td><?php echo $row['status']== 1 ? 'Active' : 'Inactive'; ?></td>
            <td>
            <?php if ($row['status'] == 1) { ?>
                <a href="staff.php?edit_id=<?php echo $row['Staff_id']; ?>">Edit</a> |
                <a href="staff.php?deactivate_id=<?php echo $row['Staff_id']; ?>" onclick="return confirm('Are you sure you want to deactivate this staff?')">Deactivate</a>
            <?php } else { ?>
                <a href="staff.php?activate_id=<?php echo $row['Staff_id']; ?>" onclick="return confirm('Are you sure you want to activate this staff?')">Activate</a>
                <?php } ?>
            </td>
        </tr>
    <?php } ?>
</table>
<br>
<br>
</div>
</body>
</html>

<?php
$conn->close();
?>

