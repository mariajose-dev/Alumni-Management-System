<?php
include 'dbconnection.php'; // Include your database connection

// Initialize variables to hold search parameters
$batch_id = isset($_GET['Batch_id']) ? $_GET['Batch_id'] : '';
$department_id = isset($_GET['Dept_id']) ? $_GET['Dept_id'] : '';
$course_id = isset($_GET['Course_id']) ? $_GET['Course_id'] : '';
$job_title_id = isset($_GET['Job_title_id']) ? $_GET['Job_title_id'] : '';

// Initialize results array
$results = [];

if ($_SERVER['REQUEST_METHOD'] == 'GET' && (!empty($batch_id) || !empty($department_id) || !empty($course_id) || !empty($job_title_id))) {
    // Build the SQL query based on the selected filters
    $query = "SELECT 
                ap.Photo, 
                a.Alumni_name, 
                a.Alumni_email, 
                b.Batch_name, 
                d.Dept_name, 
                c.Course_name, 
                jt.Job_title_name 
              FROM 
                tbl_alumni a
              JOIN 
                tbl_al_profile ap ON a.Alumni_id = ap.Alumni_id
              JOIN 
                tbl_batch b ON b.Batch_id = a.Batch_id
              JOIN 
                tbl_course c ON c.Course_id = a.Course_id
              JOIN 
                tbl_department d ON d.Dept_id = c.Dept_id
              JOIN 
                tbl_job_title jt ON jt.Job_title_id = ap.Job_title_id
              WHERE 1=1";

    $conditions = [];
    if ($batch_id) {
        $conditions[] = "a.Batch_id = ?";
    }
    if ($department_id) {
        $conditions[] = "c.Dept_id = ?";
    }
    if ($course_id) {
        $conditions[] = "a.Course_id = ?";
    }
    if ($job_title_id) {
        $conditions[] = "jt.Job_title_id = ?";
    }

    if (!empty($conditions)) {
        $query .= " AND " . implode(' AND ', $conditions);
    }

    $stmt = $conn->prepare($query);

    // Bind parameters dynamically based on the conditions
    $types = '';
    $params = [];
    if ($batch_id) {
        $types .= 'i';
        $params[] = $batch_id;
    }
    if ($department_id) {
        $types .= 'i';
        $params[] = $department_id;
    }
    if ($course_id) {
        $types .= 'i';
        $params[] = $course_id;
    }
    if ($job_title_id) {
        $types .= 'i';
        $params[] = $job_title_id;
    }

    // Bind the parameters
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();

    // Fetch results into the array
    while ($row = $result->fetch_assoc()) {
        $results[] = $row;
    }

    $stmt->close();
}

// Fetch dropdown data for the form
$batches = $conn->query("SELECT * FROM tbl_batch where status=1");
$departments = $conn->query("SELECT * FROM tbl_department WHERE Dept_name != 'Other' and status=1");
$courses = $conn->query("SELECT * FROM tbl_course where status=1");
$job_titles = $conn->query("SELECT * FROM tbl_job_title where status=1");

$conn->close(); // Close the database connection
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Alumni</title>
    <style>
    
    .form-container {
    max-width: 600px;
    margin: 0 auto;
    padding: 20px;
    background-color: #f9f9f9;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.form-group {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 15px;
}

.form-group .form-item {
    flex: 1 1 calc(50% - 10px);
    min-width: 200px;
}

.form-group select {
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

.search-button {
    display: block;
    width: 100%;
    padding: 10px;
    background-color: #007bff;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    font-weight: bold;
    text-align: center;
    text-decoration: none;
}

.search-button:hover {
    background-color: #0056b3;
}

button {
        width: 10%;
        padding: 12px;
        background-color: #007bff;
        color: white;
        border: none;
        border-radius: 4px;
        font-size: 16px;
        cursor: pointer;
        transition: background-color 0.3s;
        font-weight: bold;
    }


    table {
        width: 90%;
        border-collapse: collapse;
        margin: 40px 0;
        margin-left: 70px;
    }

    th, td {
        padding: 12px;
        border-bottom: 1px solid #ccc;
        text-align: left;
        font-size: 16px;
    }

    th {
        background-color: #007bff;
        color: white;
    }

    td {
        color: #555;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    @media (max-width: 768px) {
        form {
            padding: 15px;
        }

        select, button {
            font-size: 14px;
        }

        table {
            font-size: 14px;
        }

        td img {
            height: 40px;
            width: 40px;
        }
    }

    body {
        font-family: Arial, sans-serif;
        background-color: #caf0f8;
        margin: 0;
        padding: 0;
    }
    h2,p,label{
        margin-left: 70px;
    }
    select {
        width: 35%;
        padding: 10px;
        margin-bottom: 20px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 16px;
        color: #333;
        background-color: #f9f9f9;
    }

    input[type="submit"] {
    width: 30%; /* Increased width for better input field size */
    padding: 12px; /* Increased padding for a more substantial feel */
    margin-bottom: 20px; /* More spacing below input fields */
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 18px; /* Increased font size for input fields */
}

input[type="submit"] {
    background-color: #007BFF; /* Bright blue background */
    color: white; /* White text */
    border: none; /* No border */
    cursor: pointer; /* Pointer cursor on hover */
    padding: 12px 20px; /* Increased padding for a larger button */
    font-size: 16px; /* Increased font size for the button */
    border-radius: 4px; /* Rounded corners */
    transition: background-color 0.3s ease; /* Smooth transition for hover effect */
    
}

input[type="submit"]:hover {
    background-color: #0056b3; /* Darker blue on hover */
}

.staffdashbtn a{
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
            margin-top: 40px; /* Adds space above the button to push it down */
            margin-left: 40px;
            display: inline-block; /* Ensures the margin-top applies correctly */
        }




    </style>
</head>
<body>
<div class="staffdashbtn">
<a href="staffdashboard.php">Go to Staff Dashboard</a>
</div>
    <h1><center>Search Alumni</center></h1>
    <form action="" method="GET">
        <label for="batch">Batch:</label>
        <select name="Batch_id" id="batch">
            <option value="">Select Batch</option>
            <?php while ($row = $batches->fetch_assoc()) : ?>
                <option value="<?= $row['Batch_id'] ?>" <?= ($batch_id == $row['Batch_id']) ? 'selected' : '' ?>>
                    <?= $row['Batch_name'] ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="department">Department:</label>
        <select name="Dept_id" id="department">
            <option value="">Select Department</option>
            <?php while ($row = $departments->fetch_assoc()) : ?>
                <option value="<?= $row['Dept_id'] ?>" <?= ($department_id == $row['Dept_id']) ? 'selected' : '' ?>>
                    <?= $row['Dept_name'] ?>
                </option>
            <?php endwhile; ?>
        </select>
        <br>
        <label for="course">Course:</label>
        <select name="Course_id" id="course">
            <option value="">Select Course</option>
            <?php while ($row = $courses->fetch_assoc()) : ?>
                <option value="<?= $row['Course_id'] ?>" <?= ($course_id == $row['Course_id']) ? 'selected' : '' ?>>
                    <?= $row['Course_name'] ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="job_title">Job Title:</label>
        <select name="Job_title_id" id="job_title">
            <option value="">Select Job Title</option>
            <?php while ($row = $job_titles->fetch_assoc()) : ?>
                <option value="<?= $row['Job_title_id'] ?>" <?= ($job_title_id == $row['Job_title_id']) ? 'selected' : '' ?>>
                    <?= $row['Job_title_name'] ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit">Search</button>
    </form>

    <?php if (!empty($results)) : ?>
    <h2>Search Results Are</h2>
    <table>
        <tr>
            <th>Photo</th>
            <th>Alumni Name</th>
            <th>Alumni Email</th>
            <?php if ($batch_id) : ?>
                <th>Batch</th>
            <?php endif; ?>
            <?php if ($department_id) : ?>
                <th>Department</th>
            <?php endif; ?>
            <?php if ($course_id) : ?>
                <th>Course</th>
            <?php endif; ?>
            <?php if ($job_title_id) : ?>
                <th>Job Title</th>
            <?php endif; ?>
        </tr>
        <?php foreach ($results as $row) : ?>
            <tr>
                <td><img src="data:image/jpeg;base64,<?php echo $row['Photo']; ?>" alt="Profile Picture" width="100"></td>
                <td><?= htmlspecialchars($row['Alumni_name']) ?></td>
                <td><?= htmlspecialchars($row['Alumni_email']) ?></td>
                <?php if ($batch_id) : ?>
                    <td><?= htmlspecialchars($row['Batch_name']) ?></td>
                <?php endif; ?>
                <?php if ($department_id) : ?>
                    <td><?= htmlspecialchars($row['Dept_name']) ?></td>
                <?php endif; ?>
                <?php if ($course_id) : ?>
                    <td><?= htmlspecialchars($row['Course_name']) ?></td>
                <?php endif; ?>
                <?php if ($job_title_id) : ?>
                    <td><?= htmlspecialchars($row['Job_title_name']) ?></td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </table>
<?php elseif ($_SERVER['REQUEST_METHOD'] == 'GET') : ?>
    <p>No results found.</p>
<?php endif; ?>
<br><br>

</body>
</html>