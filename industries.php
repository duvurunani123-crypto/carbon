<?php
include 'db.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$query = "SELECT * FROM industries ORDER BY co2_emissions_tons DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Industries Management - Carbon Intensive Industries</title>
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
        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #667eea;
            color: white;
        }
        tr:hover {
            background: #f5f5f5;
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
        <h1>Industries Database</h1>
        <p>Complete list of tracked carbon-intensive industries</p>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Industry Name</th>
                    <th>Carbon Level</th>
                    <th>CO2 Emissions (tons)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['industry_name']; ?></td>
                    <td><?php echo $row['carbon_intensity_level']; ?></td>
                    <td><?php echo number_format($row['co2_emissions_tons']); ?></td>
                    <td>
                        <a href="view_industry.php?id=<?php echo $row['id']; ?>">View</a>
                        <?php if($_SESSION['role'] == 'admin'): ?>
                            | <a href="edit_industry.php?id=<?php echo $row['id']; ?>">Edit</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
                        </php>