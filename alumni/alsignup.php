<html>
<head>
    <title>Alumni Information Form</title>
    <link rel="stylesheet" type="text/css" href="alstyle.css">
    <style>
        body {
            background-color: #caf0f8;
        }
        .form-container {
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
        button[type='submit']:hover {
            background-color: #007BFF;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Alumni Information</h2>
    <form name="alumniForm" action="sendfromform.php" method="POST" onsubmit="return validateForm()">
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
            <label for="Batch_id">Batch Name:</label>
            <select id="batch_id" name="Batch_id" required>
                <option value="">Select batch</option>
                <?php
                    include('dbconnection.php');
                    $batches=mysqli_query($conn, "select * from tbl_batch");
                    while ($b = mysqli_fetch_array($batches)) { 
                ?>
                    <option value="<?php echo $b['Batch_id']; ?>"> <?php echo $b['Batch_name']; ?></option>
                <?php } mysqli_close($conn);?> 
            </select>
        </div>
        <div class="form-group">
            <label for="Course_id">Course Name:</label>
            <select id="course_id" name="Course_id" required>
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
            <button type="submit" class="btn" name="submit">Submit</button>
        </div>
    </form>
</div>

<script>
    function validateForm() {
        var name = document.getElementById("Alumni_name").value;
        var email = document.getElementById("Alumni_email").value;


        var nameError = document.getElementById("nameError");
        var emailError = document.getElementById("emailError");
       

        nameError.textContent = "";
        emailError.textContent = "";
        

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

        

        return valid;
    }
</script>
</body>
</html>