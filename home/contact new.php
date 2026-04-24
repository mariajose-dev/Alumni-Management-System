<?php
// Start of PHP section
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
    <link rel="stylesheet" href="home.css">

    <style>
        /* General styling */
        * {
        margin: 0;
        padding: 0;
        }

        html,body {
            font-family: Arial, sans-serif;
            height: 100%;
            background-color: #f4f4f4;
            overflow: hidden;
        }

        /* Container styling */
        .container {
            display: absolute;
            justify-content: center;
            align-items: center;
            background-color: #f4f4f4;
            margin-top: 100px;
        }


        /* Left contact info section */
        .info {
            background-color: #194a72;
            color: white;
            padding: 40px;
            width: 300px;
            border-radius: 8px 8px 8px 8px;
            margin-left: 600px;
        }

        .info h2 {
            color: white;
        }

        .info p {
            margin: 10px 0;
        }
.lo{
    right:30%;
}


    </style>
</head>
<body>
<?php include 'header.php'; ?>
<?php include 'nav.php'; ?>

<div class="container">
    <div class="info">
        <h2>Contact Info</h2>
        <p><strong>Address:</strong></p>
        <p>P.O. Irinjalakuda North, 680125</p>
        <p><strong>Office:</strong> 0480 2825258</p>
        <p><strong>Principal:</strong> 0480 2820005</p>
        <p><strong>Gents' Hostel:</strong> 0480 2820257</p>
        <p><strong>Ladies' Hostel:</strong> 0480 2831426</p>
        <p><strong>Email:</strong> office@kgcollegeijk.edu.in</p>
    </div>

    <br><br><br><br><br>
    <footer class="lo">
    &copy; KGM College All Rights Are Reserved
</footer>
</div>

</body>
</html>
<?php
// End of PHP section
?>
