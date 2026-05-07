<?php
include 'db.php';

// Increment view count
$query = "SELECT * FROM awareness_articles ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Awareness - Carbon Intensive Industries</title>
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
        .article-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .article-title {
            color: #667eea;
            margin-bottom: 10px;
        }
        .article-meta {
            color: #666;
            font-size: 0.9em;
            margin-bottom: 15px;
        }
        .category {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 3px 10px;
            border-radius: 5px;
            font-size: 0.8em;
        }
        .tips {
            background: #e8f5e9;
            border-left: 5px solid #4caf50;
            padding: 15px;
            margin-top: 20px;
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
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="logout.php" style="float:right">Logout</a>
        <?php else: ?>
            <a href="login.php" style="float:right">Login</a>
        <?php endif; ?>
    </div>
    
    <div class="container">
        <h1>Climate Awareness & Education</h1>
        <p>Learn about carbon emissions, climate change, and how you can make a difference</p>
        
        <?php while($article = mysqli_fetch_assoc($result)): ?>
            <div class="article-card">
                <span class="category"><?php echo $article['category']; ?></span>
                <h2 class="article-title"><?php echo $article['title']; ?></h2>
                <div class="article-meta">
                    By <?php echo $article['author']; ?> | 
                    <?php echo date('F j, Y', strtotime($article['created_at'])); ?> | 
                    Views: <?php echo $article['views']; ?>
                </div>
                <p><?php echo nl2br($article['content']); ?></p>
            </div>
        <?php endwhile; ?>
        
        <div class="tips">
            <h3>💡 Quick Carbon Reduction Tips</h3>
            <ul>
                <li>Switch to renewable energy sources</li>
                <li>Improve energy efficiency in operations</li>
                <li>Invest in carbon offset programs</li>
                <li>Adopt circular economy practices</li>
                <li>Use sustainable transportation</li>
            </ul>
        </div>
    </div>
</body>
        </php>