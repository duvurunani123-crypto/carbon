<?php
include 'db.php';

$query = "SELECT * FROM industries ORDER BY FIELD(carbon_intensity_level, 'Extreme', 'Very High', 'High'), co2_emissions_tons DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Intensive Industries - Carbon Intensive Industries</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .navbar {
            background: #333;
            padding: 15px;
            color: white;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }
        .industry-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border-left: 5px solid;
        }
        .extreme { border-left-color: #ff0000; }
        .very-high { border-left-color: #ff6600; }
        .high { border-left-color: #ffcc00; }
        .level {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 5px;
            font-size: 0.9em;
            font-weight: bold;
        }
        .level-extreme { background: #ff0000; color: white; }
        .level-very-high { background: #ff6600; color: white; }
        .level-high { background: #ffcc00; color: #333; }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="intensive.php">Intensive Industries</a>
        <a href="industries.php">Industries</a>
        <a href="awareness.php">Awareness</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="logout.php" style="float:right">Logout</a>
        <?php else: ?>
            <a href="login.php" style="float:right">Login</a>
        <?php endif; ?>
    </div>
    
    <div class="container">
        <h1>Carbon Intensive Industries</h1>
        <p>These industries contribute the most to global carbon emissions</p>
        
        <?php while($industry = mysqli_fetch_assoc($result)): ?>
            <div class="industry-card <?php echo strtolower(str_replace(' ', '-', $industry['carbon_intensity_level'])); ?>">
                <h2><?php echo $industry['industry_name']; ?></h2>
                <span class="level level-<?php echo strtolower(str_replace(' ', '-', $industry['carbon_intensity_level'])); ?>">
                    <?php echo $industry['carbon_intensity_level']; ?> Intensity
                </span>
                <p><strong>Annual CO2 Emissions:</strong> <?php echo number_format($industry['co2_emissions_tons']); ?> tons</p>
                <p><strong>Description:</strong> <?php echo $industry['description']; ?></p>
                <p><strong>Mitigation Strategies:</strong> <?php echo $industry['mitigation_strategies']; ?></p>
            </div>
        <?php endwhile; ?>
    </div>
</body>
        </php>