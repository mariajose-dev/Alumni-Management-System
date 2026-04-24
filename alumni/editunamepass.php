<?php
session_start(); // Start the session

// Ensure that the Alumni_id is set in the session
if (!isset($_SESSION['Alumni_id'])) {
    echo "<script>alert('User not logged in. Please log in first.'); window.location.href = '../home/alumnilogin.php';</script>";
    exit();
}

$alumni_id = $_SESSION['Alumni_id']; // Get the current session ID

// Display error messages if any
if (isset($_SESSION['error_messages'])) {
    foreach ($_SESSION['error_messages'] as $error) {
        echo "<div class='error'>$error</div>";
    }
    unset($_SESSION['error_messages']); // Clear messages after displaying
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Username and Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #caf0f8;
        }
        form {
            max-width: 600px;
            margin: 0 auto;
        }
        label {
            display: block;
            margin-bottom: 10px;
        }
        .bttn {
    padding: 10px 20px;
    background-color: #007BFF;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    width: 40%;
    font-weight: bold;
}
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        
        .error {
            color: red;
            margin-bottom: 10px;
        }

        .container {
            background-color: #FAF9F6;
            max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        input[type='submit']{
            width: 40%;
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
            margin-top: 20px; 
            margin-left: 4px;
        }
        .alumnidashbtn {
            position: absolute;
            width: 40%;
            margin-top: 20px; /* Adds space above the button to push it down */
            margin-left: 5px;
            top: 1%;
        }
        h2 {
            text-align: left;
            border-bottom: 3px solid #007BFF;
            padding-bottom: 10px;
        }
        .toggle-password {
            position: absolute;
            right: 460px;
            top: 40%;
            transform: translateY(-50%);
            cursor: pointer;
        }
        .toggle-password1 {
            position: absolute;
            right: 460px;
            top: 55%;
            transform: translateY(-50%);
            cursor: pointer;
        }
    </style>
    <script>
        function togglePassword() {
            var passwordField = document.getElementById("new_password");
            if (passwordField.type === "password") {
                passwordField.type = "text";
            } else {
                passwordField.type = "password";
            }
        }
        function togglePassword1() {
            var passwordField = document.getElementById("confirm_password");
            if (passwordField.type === "password") {
                passwordField.type = "text";
            } else {
                passwordField.type = "password";
            }
        }
    </script>
</head>
<body>
<div class="alumnidashbtn">
    <form action="alumnidashboard.php" method="get">
    <input type="submit" value="Go to Alumni Dashboard"></input>
</form>
</div>
<div class="container">
<h2>Edit Username and Password</h2>

<form action="update_credentials.php" method="post">
    <label for="username">Username</label>
    <input type="text" id="alumni_uname" name="username" placeholder="Enter new username">
    <small style="color: red;">Leave blank to keep the current username</small><br>
    <br>

    <label for="new_password">New Password</label>
    <input type="password" id="new_password" name="new_password" placeholder="Enter new password">
    <span class="toggle-password" onclick="togglePassword()"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M480.18-311Q559-311 614-366.18q55-55.17 55-134Q669-579 613.82-634q-55.17-55-134-55Q401-689 346-633.82q-55 55.17-55 134Q291-421 346.18-366q55.17 55 134 55Zm-.12-101q-36.64 0-62.35-25.65T392-499.94q0-36.64 25.65-62.35T479.94-588q36.64 0 62.35 25.65T568-500.06q0 36.64-25.65 62.35T480.06-412ZM480-157q-163 0-294.5-95T-5-500q59-153 190.5-248T480-843q163 0 294.5 95T965-500q-59 153-190.5 248T480-157Zm0-343Zm.09 222q112.91 0 207.2-60.54Q781.58-399.08 832-500q-50.42-100.92-144.8-161.46Q592.82-722 479.91-722t-207.2 60.54Q178.42-600.92 128-500q50.42 100.92 144.8 161.46Q367.18-278 480.09-278Z"/></svg></span>
    <small style="color: red;">Leave blank to keep the current password</small><br>
    <br>
    
    <label for="confirm_password">Confirm New Password</label>
    <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter new password">
    <span class="toggle-password1" onclick="togglePassword1()"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M480.18-311Q559-311 614-366.18q55-55.17 55-134Q669-579 613.82-634q-55.17-55-134-55Q401-689 346-633.82q-55 55.17-55 134Q291-421 346.18-366q55.17 55 134 55Zm-.12-101q-36.64 0-62.35-25.65T392-499.94q0-36.64 25.65-62.35T479.94-588q36.64 0 62.35 25.65T568-500.06q0 36.64-25.65 62.35T480.06-412ZM480-157q-163 0-294.5-95T-5-500q59-153 190.5-248T480-843q163 0 294.5 95T965-500q-59 153-190.5 248T480-157Zm0-343Zm.09 222q112.91 0 207.2-60.54Q781.58-399.08 832-500q-50.42-100.92-144.8-161.46Q592.82-722 479.91-722t-207.2 60.54Q178.42-600.92 128-500q50.42 100.92 144.8 161.46Q367.18-278 480.09-278Z"/></svg></span>

    <input type="submit" value="Update Credentials">
</form>
<br>
</div>



</body>
</html>

