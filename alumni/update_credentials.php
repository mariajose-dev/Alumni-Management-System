<?php
session_start(); // Start the session

// Ensure that the Alumni_id is set in the session
if (!isset($_SESSION['Alumni_id'])) {
    echo "<script>alert('User not logged in. Please log in first.'); window.location.href = '../home/alumnilogin.php';</script>";
    exit();
}

$alumni_id = $_SESSION['Alumni_id']; // Get the current session ID

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Include database connection
    include('dbconnection.php');

    // First, fetch the current username and password
    $currentQuery = "SELECT Alumni_uname, Alumni_pass FROM tbl_al_login WHERE Alumni_id = ?";
    $stmt = $conn->prepare($currentQuery);
    $stmt->bind_param("i", $alumni_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $currentData = $result->fetch_assoc();
    $stmt->close();

    // Collect form data
    $username = trim($_POST['username']); // Get the submitted username
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Initialize an error variable to store validation messages
    $error_messages = [];

    // Only validate username if it's provided (not empty)
    if (!empty($username)) {
        if (strlen($username) < 5) {
            $error_messages[] = 'Username must be at least 5 characters long!';
        }
                    // Username validation
    if (!preg_match('/^(?=.*[a-zA-Z])(?=.*[0-9])[a-zA-Z0-9_]{4,20}$/', $username)) {
        echo "<script type='text/javascript'>
                alert('Username must be alphanumeric, can contain underscores, and must be between 4 to 20 characters.');
                window.location.href = 'editunamepass.php';
              </script>";
        exit();
    }
    if($username) {
        // Check if username exists in tbl_staff
                  $sql = "SELECT Alumni_id FROM tbl_al_login WHERE Alumni_uname = ?";
                  $stmt = mysqli_prepare($conn, $sql);
                  mysqli_stmt_bind_param($stmt, "s", $username);
                  mysqli_stmt_execute($stmt);
                  mysqli_stmt_store_result($stmt);
              
                  if (mysqli_stmt_num_rows($stmt) > 0) {
                      echo "<script type='text/javascript'>
                      alert('This username is already taken.');
                      window.location.href = 'editunamepass.php';
                    </script>";
                  }
                  mysqli_stmt_close($stmt);
              
          }
    } else {
        // If username is empty, use the current username
        $username = $currentData['Alumni_uname'];
    }

    // Only validate password if it's provided
    if (!empty($new_password)) {
        // Validate password match
        if ($new_password !== $confirm_password) {
            $error_messages[] = 'Passwords do not match!';
        }

        // Password strength validation
        if (strlen($new_password) < 8 || 
            !preg_match('/[A-Z]/', $new_password) || 
            !preg_match('/[a-z]/', $new_password) || 
            !preg_match('/[0-9]/', $new_password) || 
            !preg_match('/[\W_]/', $new_password)) {
            $error_messages[] = 'Password must be at least 8 characters long, contain at least one uppercase letter, one lowercase letter, one digit, and one special character.';
        }
    }

    // If there are errors, redirect back with error messages
    if (!empty($error_messages)) {
        $_SESSION['error_messages'] = $error_messages;
        header("Location: editunamepass.php");
        exit();
    }

    // Prepare the update query
    $updateQuery = "UPDATE tbl_al_login SET Alumni_uname = ?";
    $params = [$username];
    $paramTypes = "s";

    // Only add password to update query if a new password was provided
    if (!empty($new_password)) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $updateQuery .= ", Alumni_pass = ?";
        $params[] = $hashed_password;
        $paramTypes .= "s";
    }

    // Add WHERE clause
    $updateQuery .= " WHERE Alumni_id = ?";
    $params[] = $alumni_id;
    $paramTypes .= "i";

    // Prepare and execute the update
    if ($stmt = $conn->prepare($updateQuery)) {
        $stmt->bind_param($paramTypes, ...$params);
        if ($stmt->execute()) {
            echo "<script>alert('Credentials updated successfully!'); window.location.href = 'alumnidashboard.php';</script>";
        } else {
            echo "<script>alert('Error updating credentials.'); window.history.back();</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Error preparing statement.'); window.history.back();</script>";
    }

    $conn->close();
}
?>