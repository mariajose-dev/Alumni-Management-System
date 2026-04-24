<!-- nav.php -->
<html>
<head>
    <style>
 body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }
        * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

        /* Navigation bar styling */
        nav {
            background-color: #333;
            overflow: hidden;
            top: 12.6%;
        }

        nav ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
        }

        nav ul li {
            float: left;
        }

        nav ul li a {
            display: block;
            color: white;
            text-align: center;
            padding: 14px 20px;
            text-decoration: none;
        }

        nav ul li a:hover {
            background-color: #575757;
        }

        /* Ensure the dropdown menu is always above other elements */
.dropdown-content {
    display: none;
    position: absolute;
    background-color: #f9f9f9;
    min-width: 160px;
    box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.1);
    z-index: 9999; /* Set a high z-index to keep the dropdown on top */
}

/* Dropdown links */
.dropdown-content a {
    color: black;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
}

.dropdown-content a:hover {
    background-color: #f1f1f1;
}

/* Show the dropdown on hover */
.dropdown:hover .dropdown-content {
    display: block;
}

/* Navigation bar styling */
nav {
    background-color: #333;
    overflow: visible; /* Ensure the dropdown is not hidden by overflow */
    z-index: 9999; /* Ensure the nav bar itself is above the background */
}

/* Optional: Setting for the container where your background image is */
.container {
    /*position: relative; /* Ensure relative positioning for correct layering */
    z-index: 1;
}

    </style>
</head>
<body>

<nav>
    <ul>
        <li><a href="homep.php">Home</a></li>
        <li><a href="neww.php">Departments</a></li>
        <li><a href="stories.php">Alumni Spotlight</a></li>
        <li><a href="executivedisplay.php">Executive Committee</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="contact new.php">Contact Us</a></li>
        <li class="dropdown">
            <a href="javascript:void(0)">Login</a>
            <div class="dropdown-content">
                <a href="javascript:void(0)" onclick="redirectUser('STAFF')">Staff Login</a>
                <a href="javascript:void(0)" onclick="redirectUser('ALUMNI')">Alumni Login/Signup</a>
            </div>
        </li>
    </ul>
</nav>

<script>
    // Redirect function based on the user type
    function redirectUser(userType) {
        if (userType === 'STAFF') {
            window.location.href = "../home/stafflogin.php"; // Redirect to staff login
        } else if (userType === 'ALUMNI') {
            window.location.href = "../home/alumnilogin.php"; // Redirect to alumni login
        }
    }
</script>
</body>
</html>
