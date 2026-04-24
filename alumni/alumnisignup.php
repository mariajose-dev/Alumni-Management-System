<html>
<head>
    <title>Alumni Information Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }
        .form-container {
            width: 50%;
            margin: 100px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .form-container h2 {
            text-align: center;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-group .error {
            color: red;
            font-size: 12px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-align: center;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Alumni Information</h2>
    <form name="alumniForm" action="send.php" method="POST" onsubmit="return validateForm()">
        <div class="form-group">
            <label for="Alumni_name">Alumni Name:</label>
            <input type="text" id="Alumni_name" name="Alumni_name" required>
            <div class="error" id="nameError"></div>
        </div>
        <div class="form-group">
            <label for="Alumni_email">Alumni Email:</label>
            <input type="email" id="Alumni_email" name="Alumni_email" required>
            <div class="error" id="emailError"></div>
        </div>
        <div class="form-group">
            <label for="Recent_batch">Recent Batch:</label>
            <select id="Recent_batch" name="Recent_batch" required>
                <option value="">Select batch</option>
                <?php
                    include('dbconnection.php');
                    $batches=mysqli_query($conn, "select * from tbl_batch");
                    while ($b = mysqli_fetch_array($batches)) { 
                ?>
                    <option value="<?php echo $b['Batch_id']; ?>"> <?php echo $b['Batch_year']; ?></option>
                <?php } mysqli_close($conn);?> 
            </select>
        </div>
        <div class="form-group">
            <label for="Recent_course">Recent Course:</label>
            <select id="Recent_course" name="Recent_course" required>
                <option value="">Select course</option>
                <?php
                    include('dbconnection.php');
                    $courses=mysqli_query($conn, "select * from tbl_course");
                    while ($c = mysqli_fetch_array($courses)) { 
                ?>
                    <option value="<?php echo $c['Course_id']; ?>"> <?php echo $c['Course_name'];?></option>
                <?php } mysqli_close($conn);?>
            </select>
        </div>
        <div class="form-group">
            <button type="button" class="btn" onclick="sendOTP()">Send OTP</button>
        </div>
        <div class="form-group">
            <label for="otp">Enter OTP:</label>
            <input type="text" id="otp" name="otp" maxlength="6" pattern="[0-9]+" required>
            <div class="error" id="otpError"></div> <!-- Add OTP error div -->
        </div>
        <div class="form-group">
            <button type="submit" class="btn" name="submit">Submit</button>
        </div>
    </form>
</div>

<script>
    function validateForm() {
        var name = document.getElementById("Alumni_name").value;
        var email = document.getElementById("Alumni_email").value;
        var otp = document.getElementById("otp").value;

        var nameError = document.getElementById("nameError");
        var emailError = document.getElementById("emailError");
        var otpError = document.getElementById("otpError");

        nameError.textContent = "";
        emailError.textContent = "";
        otpError.textContent = "";

        var valid = true;

        // Name validation
        if (name === "") {
            nameError.textContent = "Alumni Name is required";
            valid = false;
        }

        // Email validation
        var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
            emailError.textContent = "Invalid Email format";
            valid = false;
        }

        // OTP validation (only if the form is being submitted)
        if (otp.length !== 6 || !otp.match(/^[0-9]{6}$/)) {
            otpError.textContent = "OTP must be 6 digits";
            valid = false;
        }

        return valid;
    }

    function sendOTP() {
        var name = document.getElementById("Alumni_name").value;
        var email = document.getElementById("Alumni_email").value;
        var batch = document.getElementById("Recent_batch").value;
        var course = document.getElementById("Recent_course").value;

        if (!email) {
            alert("Please enter your email to send OTP.");
            return;
        }

        // Make an AJAX request to send OTP
        var xhr = new XMLHttpRequest();
        xhr.open("POST", 'send.php', true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
                alert("OTP sent to " + email);
            }
        };
        // Send necessary data for OTP generation
        xhr.send("Alumni_name=" + encodeURIComponent(name) + "Alumni_email=" + encodeURIComponent(email) + "Recent_batch=" + encodeURIComponent(batch) + "Recent_course=" + encodeURIComponent(course));
    }
</script>
</body>
</html>