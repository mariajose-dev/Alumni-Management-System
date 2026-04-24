<?php
session_start();

// Include the database configuration file
require_once 'dbconnection.php'; // Include the database connection



// Fetch all active staff members and update their passwords
$query = "SELECT Staff_id, Staff_pass FROM tbl_staff WHERE status = 1";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $staff_id = $row['Staff_id'];
        $plain_password = $row['Staff_pass'];  // Fetch the plain-text password from the database

        // Check if the password is already hashed
        if (password_needs_rehash($plain_password, PASSWORD_BCRYPT)) {
            // Rehash the plain-text password
            $hashed_password = password_hash($plain_password, PASSWORD_BCRYPT);

            // Update the hashed password back into the database
            $update_query = "UPDATE tbl_staff SET Staff_pass = ? WHERE Staff_id = ?";
            $stmt = $conn->prepare($update_query);
            $stmt->bind_param('si', $hashed_password, $staff_id);
            $stmt->execute();
            $stmt->close();
        }
    }
} else {
    echo "No active staff members found.";
}

// Handle login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $staff_uname = $_POST['Staff_uname'];
    $staff_pass = $_POST['Staff_pass'];

    // Prepare and execute the statement for login
    if ($stmt = $conn->prepare("SELECT Staff_id, Staff_pass, Staff_name FROM tbl_staff WHERE Staff_uname = ? AND status = 1")) {
        $stmt->bind_param("s", $staff_uname);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            $staff_id = $row['Staff_id']; // Fetch the Staff ID
            $hashed_pass = $row['Staff_pass'];  // This should be the hashed password stored in DB
            $staff_name=$row['Staff_name'];
            // Verify the password using password_verify
            if (password_verify($staff_pass, $hashed_pass)) {
                // Password is correct, start the session and redirect to staff dashboard
                $_SESSION['Staff_uname'] = $staff_uname; // Store the username in session
                $_SESSION['Staff_name'] = $staff_name;
                $_SESSION['Staff_id'] = $staff_id;
                // Check if the staff is part of the executive and of type STAFF
                $executive_query = "SELECT Executive_id FROM tbl_executive WHERE Staff_id = ? AND Executive_type = 'STAFF'";
                $exec_stmt = $conn->prepare($executive_query);
                $exec_stmt->bind_param('i', $staff_id);
                $exec_stmt->execute();
                $exec_result = $exec_stmt->get_result();

                if ($exec_result->num_rows > 0) {
                    // Staff is part of the executive
                    $executive_data = $exec_result->fetch_assoc();
                    $_SESSION['Executive_id'] = $executive_data['Executive_id']; // Store executive_id
                    $_SESSION['is_executive'] = true; // Flag to indicate executive status
                } else {
                    // Staff is not part of the executive
                    $_SESSION['is_executive'] = false;
                }

                // Redirect to the appropriate dashboard
                if ($staff_uname === 'admin_123') {
                    header("Location: ../admin/dash.php");  // Redirect to admin dashboard
                } else {
                    header("Location: ../staff/staffdashboard.php");  // Redirect to staff dashboard
                }
                exit();
            } else {
                // Invalid password
                $error = "Invalid username or password.";
            }
        } else {
            // Username not found or inactive
            $error = "Invalid username or password.";
        }

        // Close the statement
        $stmt->close();
    } else {
        // Handle statement preparation error
        $error = "Database query error.";
    }
}
?>

<html>
<head>
    <title>Staff Login</title>
    <link rel="stylesheet" href="home.css">
    
    <style>
        /* Background image setup */
body::before {
    content: "";
    position: fixed;
    top: 50px;
    left: 0;
    width: 100%;
    height: 100%;
    background: url('staffloginpic3.jpg') no-repeat center center/cover;
    z-index: 1;
    filter: blur(1px);
    opacity: 0.9;
}
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-container {
            z-index:2;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            position: relative;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
        .error {
            color: red;
            text-align: center;
        }
        /* CSS to fix header and navigation */
        header, nav {
            position: fixed; /* Fix the position */
            width: 100%;    /* Make it span full width */
            z-index: 1000;  /* Ensure it stays above other elements */
        }

        header {
            top: 0; /* Position at the top of the page */
            background-color: white; /* Background color for header */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Optional shadow for visual effect */
        }

        nav {
            top: 70px; /* Adjust according to header height */
            background-color: white; /* Background color for nav */
        }

        /* To avoid content being hidden behind the fixed elements */
        body {
            padding-top: 100px; /* Adjust based on header and nav height */
        }
        .toggle-password {
            position: absolute;
            right: 500px;
            top: 57.5%;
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
<?php include 'header.php'; ?>
<?php include 'nav.php'; ?><br>
    <div class="login-container">
        <h2>Staff Login</h2>

        <!-- Display error if exists -->
        <?php if (isset($error)): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="Staff_uname">Username:</label>
            <input type="text" name="Staff_uname" id="Staff_uname" required>
            
            <label for="Staff_pass">Password:</label>
            <input type="password" name="Staff_pass" id="Staff_pass" required>
            <span class="toggle-password" onclick="togglePassword()"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M480.18-311Q559-311 614-366.18q55-55.17 55-134Q669-579 613.82-634q-55.17-55-134-55Q401-689 346-633.82q-55 55.17-55 134Q291-421 346.18-366q55.17 55 134 55Zm-.12-101q-36.64 0-62.35-25.65T392-499.94q0-36.64 25.65-62.35T479.94-588q36.64 0 62.35 25.65T568-500.06q0 36.64-25.65 62.35T480.06-412ZM480-157q-163 0-294.5-95T-5-500q59-153 190.5-248T480-843q163 0 294.5 95T965-500q-59 153-190.5 248T480-157Zm0-343Zm.09 222q112.91 0 207.2-60.54Q781.58-399.08 832-500q-50.42-100.92-144.8-161.46Q592.82-722 479.91-722t-207.2 60.54Q178.42-600.92 128-500q50.42 100.92 144.8 161.46Q367.18-278 480.09-278Z"/></svg></span>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>

