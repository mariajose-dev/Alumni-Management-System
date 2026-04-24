<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            position: relative;
            background-color: #caf0f8;
        }

        .report-form-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 300px;
            text-align: center;
        }

        .report-form-container h2 {
            margin-bottom: 20px;
            color: #333;
        }

        label {
            display: block;
            margin-top: 10px;
            font-size: 14px;
            color: #555;
        }

        select, button {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        select:focus, button:focus {
            border-color: #007bff;
            outline: none;
        }

        button {
            background-color: #3f3f4e;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .navigation {
            position: absolute;
            top: 20px;
            left:20px;
        }

        .admindashbtn {
            position: absolute;
            left: 20px;
        }
        input[type="submit"] {
    background-color: #007BFF; /* Bright blue background */
    color: white; /* White text */
    border: none; /* No border */
    cursor: pointer; /* Pointer cursor on hover */
    font-weight: bold;
    /* Adjust these properties to change the button size */
    padding: 10px 15px; /* Reduced padding */
    font-size: 14px; /* Smaller font size */
    border-radius: 4px; /* Less rounded corners */  
}

    </style>
</head>
<body>

    <nav class="navigation">
        <div class="admindashbtn"><form action="dash.php" method="get">
    <input type="submit" value="Go to Admin Dashboard"></input>
</form></div><br>
    </nav>

    <div class="report-form-container">
        <h2>Generate Report</h2>
        <form method="POST" action="generate_report.php">
            <label for="reportType">Select Report Type:</label>
            <select name="reportType" id="reportType" required>
                <option value="alumni_report">Alumni Report</option>
                <option value="event_report">Event Report</option>
                <option value="course_report">Course Report</option>
                <option value="batch_report">Batch Report</option>
                <option value="announce_report">Announcement Report</option>
            </select>
            
            <button type="submit">Generate PDF</button>
        </form>
    </div>
</body>
</html>