<html>
<head>
    <title>Alumni Profile Setup Form</title>
    <style>
        .form-container {
            width: 50%;
            margin: 100px auto;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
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
        button[type='submit']:hover {
            background-color: #007BFF;
        }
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
        input[type="text"], input[type="tel"], select {
            width: 100%;
            padding: 8px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[type="file"] {
            margin-bottom: 20px;
        }

        .error {
            color: red;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>


<div class="form-container">
<h2><center>Alumni Profile Setup Form</center></h2>
<form action="store_profile.php" method="post" enctype="multipart/form-data">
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
    <!-- Alumni ID will come from the previous page -->
    <input type="hidden" name="Alumni_id" value="<?php echo $_GET['Alumni_id']; ?>">

    <!-- Job Title -->
    <label for="job_title">Job Title</label>
    <select name="Job_title_id" id="Job_title_id" required>
        <option value="">Select Job Title</option>
        <?php
        // Fetch job titles from tbl_job_title (PHP part)
        include('dbconnection.php');
        $sql = "SELECT Job_title_id, Job_title_name FROM tbl_job_title";
        $result = $conn->query($sql);
        while ($r = mysqli_fetch_array($result)) { 
            ?>
                <option value="<?php echo $r['Job_title_id']; ?>"> <?php echo $r['Job_title_name'];?></option>
            <?php } mysqli_close($conn);?>
        </select>

    <!-- Company Name -->
    <label for="Company_name">Company Name</label>
    <input type="text" id="Company_name" name="Company_name" required>

    <!-- Photo -->
    <label for="Photo">Photo</label>
    <input type="file" id="Photo" name="Photo" accept="image/*" required>

    <!-- Phone Number -->
    <label for="Phone_no">Phone Number</label>
    <input type="tel" id="Phone_no" name="Phone_no" pattern="[0-9]{10}" required maxlength="10" placeholder="10-digit phone number">

    <!-- Submit Button -->
    <input type="submit" value="Submit">
</form>
</div>

</body>
</html>
