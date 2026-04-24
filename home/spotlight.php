<?php
// Start of PHP section
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alumni Stories</title>
    <link rel="stylesheet" href="home.css">

    <style>
        /* General Styles */
        body {
            font-family: 'Helvetica', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f0f0;
            color: #333;
        }

        
        /* Alumni Stories Section */
        .stories {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-evenly;
            margin: 30px auto;
            max-width: 1200px;
        }

        .alumni-story {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
            margin: 20px;
            overflow: hidden;
            width: 320px;
            height: 500px; 
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .alumni-story:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
        }

        .alumni-story img {
            width: 100%;
            height: 240px;
            object-fit: cover;
        }

        .story-content {
            padding: 20px;
            background-color: #ecf0f1;
        }

        .story-content h2 {
            margin-top: 0;
            font-size: 1.6em;
            color: #2980b9;
        }

        .story-content p {
            margin: 10px 0;
            color: #7f8c8d;
            line-height: 1.6;
        }

        .story-content p:first-of-type {
            font-weight: bold;
            color: #34495e;
        }

        /* Footer */
        footer {
            background-color: #2c3e50;
            color: #ecf0f1;
            text-align: center;
            padding: 20px 0;
            margin-top: 30px;
            border-top: 5px solid #2980b9;
        }

        footer p {
            margin: 0;
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>
    <?php include 'nav.php'; ?>
        
        <h1><center>Alumni Spotlight</center></h1>
        <p><center>Celebrating the success and achievements of our esteemed alumni</center></p>
    

    <section class="stories">
        <!-- Alumni Story 1 -->
        <article class="alumni-story">
            <img src="pic1.jpg" alt="Alumni 1 Photo">
            <div class="story-content">
                <h2>John Doe</h2>
                <p>Class of 2015 | Software Engineer at TechCorp</p>
                <p>John has made remarkable strides in the field of artificial intelligence, leading major projects that revolutionized the tech industry.</p>
            </div>
        </article>

        <!-- Alumni Story 2 -->
        <article class="alumni-story">
            <img src="pic2.jpeg" alt="Alumni 2 Photo">
            <div class="story-content">
                <h2>Jane Smith</h2>
                <p>Class of 2010 | Founder of GreenWorld</p>
                <p>Jane founded GreenWorld, a leading eco-startup dedicated to sustainability. Her work has helped reduce plastic waste worldwide.</p>
            </div>
        </article>

        <!-- Alumni Story 3 -->
        <article class="alumni-story">
            <img src="pic3.jpeg" alt="Alumni 3 Photo">
            <div class="story-content">
                <h2>Michael Lee</h2>
                <p>Class of 2018 | Data Scientist at AnalyticsPro</p>
                <p>Michael has excelled in big data and analytics, helping companies harness data-driven insights to improve decision-making.</p>
            </div>
        </article>

        <!-- Alumni Story 4 (placeholder image) -->
        <article class="alumni-story">
            <img src="pic4.jpeg" alt="Alumni 4 Photo">
            <div class="story-content">
                <h2>Sara Khan</h2>
                <p>Class of 2012 | Director at HealthFirst Foundation</p>
                <p>Sara leads initiatives to improve healthcare access in underprivileged communities, making a lasting impact in public health.</p>
            </div>
        </article>

        <!-- Alumni Story 5 (placeholder image) -->
        <article class="alumni-story">
            <img src="pic5.jpeg" alt="Alumni 5 Photo">
            <div class="story-content">
                <h2>David Garcia</h2>
                <p>Class of 2016 | CEO at InnovateTech</p>
                <p>David's startup, InnovateTech, focuses on creating innovative solutions in renewable energy, contributing to a sustainable future.</p>
            </div>
        </article>
        <!-- Alumni Story 6 (placeholder image) -->
        <article class="alumni-story">
            <img src="pic6.jpeg" alt="Alumni 6 Photo">
            <div class="story-content">
                <h2>Emily Rogers</h2>
                <p>Class of 2011 | Senior Architect at BuildDesig</p>
                <p>Emily has been involved in designing sustainable, eco-friendly buildings, making her mark in the green architecture industry.</p>
            </div>
        </article>

    <footer>
        <p>&copy; 2024 Alumni Management System | All Rights Reserved</p>
    </footer>
</body>
</html>
<?php
// end of PHP section
?>
