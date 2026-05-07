<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carbon Intensive Industries - Home</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .navbar {
            background: rgba(0,0,0,0.8);
            padding: 1rem;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            margin: 0 5px;
            border-radius: 5px;
            transition: 0.3s;
        }
        .navbar a:hover {
            background: rgba(255,255,255,0.2);
        }
        .container {
            max-width: 1200px;
            margin: 80px auto 0;
            padding: 20px;
        }
        .hero {
            text-align: center;
            color: white;
            padding: 60px 20px;
        }
        .hero h1 {
            font-size: 3em;
            margin-bottom: 20px;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 40px;
        }
        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .stat-card h3 {
            color: #667eea;
            font-size: 2em;
        }
        .btn {
            background: #667eea;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }
        .btn:hover {
            background: #764ba2;
        }
        footer {
            background: rgba(0,0,0,0.8);
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="index.php">Home</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="intensive.php">Intensive Industries</a>
            <a href="industries.php">Industries</a>
            <a href="awareness.php">Awareness</a>
            <a href="logout.php" style="float:right">Logout (<?php echo $_SESSION['username']; ?>)</a>
        <?php else: ?>
            <a href="login.php" style="float:right">Login</a>
            <a href="register.php" style="float:right">Register</a>
        <?php endif; ?>
    </div>

    <div class="container">
        <div class="hero">
            <h1>Carbon Intensive Industries</h1>
            <p>Tracking and reducing carbon emissions from the world's most polluting industries</p>
            <?php if(!isset($_SESSION['user_id'])): ?>
                <a href="register.php" class="btn">Get Started Today</a>
            <?php else: ?>
                <a href="dashboard.php" class="btn">Go to Dashboard</a>
            <?php endif; ?>
        </div>

        <div class="stats">
            <?php
            $industry_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM industries"))['count'];
            $total_emissions = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(co2_emissions_tons) as total FROM industries"))['total'];
            ?>
            <div class="stat-card">
                <h3><?php echo $industry_count; ?></h3>
                <p>Major Industries Tracked</p>
            </div>
            <div class="stat-card">
                <h3><?php echo number_format($total_emissions); ?></h3>
                <p>Million Tons CO2/year</p>
            </div>
            <div class="stat-card">
                <h3>40%</h3>
                <p>of Global Emissions</p>
            </div>
        </div>
    </div>
    <footer>
        <p>&copy; 2024 Carbon Intensive Industries | Working Towards a Sustainable Future</p>
    </footer>
</body>
            </php>