<?php
include 'db.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user statistics
$user_id = $_SESSION['user_id'];
$total_tracked = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM user_emissions WHERE user_id=$user_id"))['count'];
$top_industry = mysqli_fetch_assoc(mysqli_query($conn, "SELECT i.industry_name, SUM(ue.emission_amount) as total FROM user_emissions ue JOIN industries i ON ue.industry_id = i.id WHERE ue.user_id=$user_id GROUP BY i.industry_name ORDER BY total DESC LIMIT 1"));
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Carbon Intensive Industries</title>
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
        .welcome-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .stat-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .stat-number {
            font-size: 2em;
            color: #667eea;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="intensive.php">Intensive Industries</a>
        <a href="industries.php">Industries</a>
        <a href="awareness.php">Awareness</a>
        <a href="logout.php" style="float:right">Logout</a>
    </div>
    
    <div class="container">
        <div class="welcome-card">
            <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
            <p>Track and monitor carbon emissions from intensive industries</p>
        </div>
        
        <div class="stats-grid">
            <div class="stat-box">
                <div class="stat-number"><?php echo $total_tracked; ?></div>
                <p>Emissions Tracked</p>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo $top_industry ? $top_industry['industry_name'] : 'N/A'; ?></div>
                <p>Top Industry Tracked</p>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo date('Y-m-d'); ?></div>
                <p>Last Active</p>
            </div>
        </div>
        
        <div class="welcome-card" style="margin-top: 20px;">
            <h3>Quick Actions</h3>
            <p>• View <a href="intensive.php">Carbon Intensive Industries</a> for detailed analysis</p>
            <p>• Check <a href="awareness.php">Awareness Articles</a> for sustainability tips</p>
            <p>• Track emissions data for different industries</p>
        </div>
    </div>
</body>
</php>