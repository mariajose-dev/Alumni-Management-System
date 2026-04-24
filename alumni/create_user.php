<?php
// Include database connection
include('dbconnection.php');

if (isset($_POST['submit'])) {
    // Retrieve the Alumni_id from the form
    $alumni_id = mysqli_real_escape_string($conn, $_POST['Alumni_id']);
    $username = mysqli_real_escape_string($conn, $_POST['Alumni_uname']);
    $password = mysqli_real_escape_string($conn, $_POST['Alumni_pass']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    // Check for empty fields
    if (empty($alumni_id) || empty($username) || empty($password) || empty($confirm_password)) {
        echo "<script>alert('Please fill all required fields.'); window.location.href='allogin.php?Alumni_id=$alumni_id';</script>";
        exit();
    }
    
    function isValidPassword($password) {
        // Minimum length
        if (strlen($password) < 8) {
            return false;
        }
        // Check for at least one uppercase letter
        if (!preg_match('/[A-Z]/', $password)) {
            return false;
        }
        // Check for at least one lowercase letter
        if (!preg_match('/[a-z]/', $password)) {
            return false;
        }
        // Check for at least one digit
        if (!preg_match('/\d/', $password)) {
            return false;
        }
        // Check for at least one special character
        if (!preg_match('/[!@#$%^&*()_+{}\[\]:;"\'<>,.?~`-]/', $password)) {
            return false;
        }
        return true;
    }
    if (!empty($_POST['Alumni_pass'])) {
    // Validate password
    if (!isValidPassword($password)) {
        echo "<script>alert('Password must be at least 8 characters long and include uppercase, lowercase, numeric, and special characters.');
            setTimeout(function() {
            window.location.href = 'allogin.php?Alumni_id=$alumni_id';
        }, 1000);</script>";
        exit();
    }}
    // Validate passwords
    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match. Please try again.'); window.location.href='allogin.php?Alumni_id=$alumni_id';</script>";
        exit();
    }
     
    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
            // **USERNAME VALIDATION** //
            if (!preg_match('/^(?=.*[a-zA-Z])(?=.*[0-9])[a-zA-Z0-9_]{4,20}$/', $username)) {
                echo "<script type='text/javascript'>
                alert('Username must be alphanumeric, can contain underscores, and must be between 4 to 20 characters.');
                setTimeout(function() {
                window.location.href = 'allogin.php?Alumni_id=$alumni_id';
                }, 1000);
                </script>";
                exit();}
  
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
                      window.location.href = 'allogin.php?Alumni_id=$alumni_id';
                    </script>";
                  }
                  mysqli_stmt_close($stmt);
              
          }
    // Step 5: Insert into tbl_al_login
    $status=1;

    $insertLoginQuery = "INSERT INTO tbl_al_login (Alumni_id, Alumni_uname, Alumni_pass,status) 
                         VALUES ($alumni_id, '$username', '$hashed_password',$status)";

    // Check if the username already exists
    $checkQuery = "SELECT * FROM tbl_al_login WHERE Alumni_uname = '$username'";
    $checkResult = mysqli_query($conn, $checkQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        echo "<script>alert('Username already exists. Please choose another.'); window.location.href='allogin.php?Alumni_id=$alumni_id';</script>";
    } else {
        // Execute the insert into tbl_al_login
        if (mysqli_query($conn, $insertLoginQuery)) {
            echo "<script>
                    alert('Alumni credentials set up successfully!');
                    window.location.href = 'alprofilesetup.php?Alumni_id=$alumni_id';
                  </script>";
        } else {
            echo "Error creating login: " . mysqli_error($conn);
        }
    }
}

// Close the database connection
mysqli_close($conn);

