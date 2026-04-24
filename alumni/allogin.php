<html>
<head>
    <title>Alumni Credentials Setup Form</title>
    <link rel="stylesheet" type="text/css" href="alstyle.css">
    <style>
        .toggle-password {
            position: absolute;
            right: 400px;
            top: 44.5%;
            transform: translateY(-50%);
            cursor: pointer;
        }
        .toggle-password1 {
            position: absolute;
            right: 400px;
            top: 57.5%;
            transform: translateY(-50%);
            cursor: pointer;
        }
        body {
            background-color: #caf0f8;
        }
        .form-container {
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
        input[type='submit']:hover {
            background-color: #007BFF;
        }

    </style>
    <script>
        function togglePassword() {
            var passwordField = document.getElementById("Alumni_pass");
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
<div class="form-container">
    <h2>Alumni Credentials Setup Form</h2>
    <form action="create_user.php" method="POST">
    <?php
     // Check if Alumni_id is set in the URL
     if (isset($_GET['Alumni_id'])) {
         $alumni_id = htmlspecialchars($_GET['Alumni_id']);
    } else {
    // Handle the case where Alumni_id is missing
    echo "Alumni ID not provided!";
    exit();
    }
    ?>
    <input type="hidden" name="Alumni_id" value="<?php echo $alumni_id; ?>"> 
       <div class="form-group">
        <label for="Alumni_uname">Username:</label>
        <input type="text" id="Alumni_uname" name="Alumni_uname" required></div>
        <br>
        <div class="form-group">
        <label for="Alumni_pass">Password:</label>
        <input type="password" id="Alumni_pass" name="Alumni_pass" required minlength="6">
        <span class="toggle-password" onclick="togglePassword()"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M480.18-311Q559-311 614-366.18q55-55.17 55-134Q669-579 613.82-634q-55.17-55-134-55Q401-689 346-633.82q-55 55.17-55 134Q291-421 346.18-366q55.17 55 134 55Zm-.12-101q-36.64 0-62.35-25.65T392-499.94q0-36.64 25.65-62.35T479.94-588q36.64 0 62.35 25.65T568-500.06q0 36.64-25.65 62.35T480.06-412ZM480-157q-163 0-294.5-95T-5-500q59-153 190.5-248T480-843q163 0 294.5 95T965-500q-59 153-190.5 248T480-157Zm0-343Zm.09 222q112.91 0 207.2-60.54Q781.58-399.08 832-500q-50.42-100.92-144.8-161.46Q592.82-722 479.91-722t-207.2 60.54Q178.42-600.92 128-500q50.42 100.92 144.8 161.46Q367.18-278 480.09-278Z"/></svg></span>
        </div><br>
        <div class="form-group">
        <label for="confirm_password">Confirm Password:</label>
        <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
        <span class="toggle-password1" onclick="togglePassword1()"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#5f6368"><path d="M480.18-311Q559-311 614-366.18q55-55.17 55-134Q669-579 613.82-634q-55.17-55-134-55Q401-689 346-633.82q-55 55.17-55 134Q291-421 346.18-366q55.17 55 134 55Zm-.12-101q-36.64 0-62.35-25.65T392-499.94q0-36.64 25.65-62.35T479.94-588q36.64 0 62.35 25.65T568-500.06q0 36.64-25.65 62.35T480.06-412ZM480-157q-163 0-294.5-95T-5-500q59-153 190.5-248T480-843q163 0 294.5 95T965-500q-59 153-190.5 248T480-157Zm0-343Zm.09 222q112.91 0 207.2-60.54Q781.58-399.08 832-500q-50.42-100.92-144.8-161.46Q592.82-722 479.91-722t-207.2 60.54Q178.42-600.92 128-500q50.42 100.92 144.8 161.46Q367.18-278 480.09-278Z"/></svg></span>
        </div><br>
        <input type="submit" name="submit" value="SUBMIT">
    </form>
    </div>
</body>
</html>
