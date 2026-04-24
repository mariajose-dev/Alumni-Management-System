<?php
// Include database connection
require_once 'dbconnection.php'; 

$query = "SELECT 
    IFNULL(a.Alumni_name, s.Staff_name) AS name, 
    GROUP_CONCAT(DISTINCT cp.CommitteePos_name ORDER BY cp.CommitteePos_name ASC SEPARATOR ', ') AS committee_positions,
    b.Batch_name,  -- Fetch Batch_name only if executive is alumni
    CASE 
        WHEN a.Alumni_id IS NOT NULL THEN al_profile.Photo -- Alumni photo
        ELSE s.Staff_photo -- Staff photo
    END AS photo,
    CASE 
        WHEN a.Alumni_id IS NOT NULL THEN 1 -- Alumni first
        ELSE 2 -- Staff later
    END AS executive_type
FROM 
    tbl_executive e
LEFT JOIN 
    tbl_alumni a ON e.Alumni_id = a.Alumni_id
LEFT JOIN 
    tbl_batch b ON a.Batch_id = b.Batch_id -- Join with tbl_batch using Batch_id from tbl_alumni
LEFT JOIN 
    tbl_al_profile al_profile ON a.Alumni_id = al_profile.Alumni_id
LEFT JOIN 
    tbl_staff s ON e.Staff_id = s.Staff_id
JOIN 
    tbl_committee_pos cp ON e.CommitteePos_id = cp.CommitteePos_id
WHERE 
    e.status = 1
    AND (s.Staff_id IS NULL OR s.Staff_id != 1) -- Exclude admin by Staff_id
    AND (cp.CommitteePos_id != 8) -- Optionally exclude by CommitteePos_id
GROUP BY 
    name, b.Batch_name, executive_type
ORDER BY 
    executive_type, name"; //-- Optionally exclude by CommitteePos_id


$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Executive Committee Members</title>
    <link rel="stylesheet" href="home.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f4;
            color: #333;
        }
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #007bff;
            font-size: 36px;
        }
        .executive-list {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .executive-card {
            background-color: #f9f9f9;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 1px 6px rgba(0, 0, 0, 0.1);
            flex: 1 1 300px;
            margin: 10px;  /* Add margin to create spacing between cards */
            max-width: 300px;
            transition: transform 0.3s ease;
        }
        .executive-card:hover {
            transform: scale(1.05);
        }
        .executive-name {
            font-size: 22px;
            font-weight: bold;
            color: #007bff;
        }
        .batch-name, .committee-pos {
            font-size: 16px;
            margin-top: 5px;
            color: #555;
        }
        .executive-photo {
            width: 200px;
            height: 300px;
            /*border-radius: 50%;*/
            object-fit: fill;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>
<?php include 'nav.php'; ?>
    <div class="container">
        <h1>Executive Committee Members</h1>
        <div class="executive-list">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="executive-card">
                        <!-- Display photo -->
                        <?php if (!empty($row['photo'])): ?>
                            <img src="data:image/jpeg;base64,<?php echo htmlspecialchars($row['photo']); ?>" alt="Photo of <?php echo htmlspecialchars($row['name']); ?>" class="executive-photo">
                    <?php else: ?>
                        <img src="default-photo.jpg" alt="Default Photo" class="executive-photo">
                    <?php endif; ?>

                    <div class="executive-name"><?php echo htmlspecialchars($row['name']); ?></div>
                    <!-- Only display "Batch" if the Batch_name is not null (i.e., the executive is alumni) -->
                    <?php if (!empty($row['Batch_name'])): ?>
                        <div class="batch-name">Batch: <?php echo htmlspecialchars($row['Batch_name']); ?></div>
                    <?php endif; ?>
                    <div class="committee-pos"><?php echo htmlspecialchars($row['committee_positions']); ?></div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    <br>
    <br>

<footer>
    &copy; KGM College All Rights Are Reserved
</footer>
</body>
</html>
