<?php
// Include the database connection file
include '../database/db.php';

// Fetch announcements from the database
$query = "SELECT * FROM announcements ORDER BY created_date DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcements - News Style</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef4fa;
            margin: 0;
            padding: 0;
        }

        #nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background-color: rgb(44, 84, 242);
            padding: 10px;
            display: flex;
            justify-content: center;
            z-index: 1000;
        }

        #nav a {
            text-decoration: none;
            color: white;
            margin: 0 15px;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        #nav a:hover {
            background-color: rgb(255, 255, 96);
            color: darkslateblue;
        }

        .container {
            max-width: 1200px;
            margin: 100px auto 50px;
            padding: 20px;
        }

        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .news-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .news-card img {
            width: 100%;
            object-fit: cover;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .news-card img.small {
            height: 200px;
        }

        .news-card img.medium {
            height: 300px;
        }

        .news-card img.large {
            height: 400px;
        }

        .news-card img:hover {
            transform: scale(1.05);
            box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.2);
        }

        .news-content {
            padding: 15px;
        }

        .news-content h2 {
            color: darkblue;
            margin: 10px 0;
            font-size: 1.2rem;
        }

        .news-content p {
            margin: 5px 0;
            color: #555;
        }

        .news-content .meta {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 10px;
        }

        footer {
            background-color: rgb(44, 84, 242);
            color: white;
            text-align: center;
            padding: 10px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <div id="nav">
        <a href="#">Home</a>
        <a href="#">Announcements</a>
        <a href="#">Contact</a>
    </div>

    <!-- Announcements Section -->
    <div class="container">
        <h1>Latest Announcements</h1>
        <div class="news-grid">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="news-card">
                        <!-- Display announcement image -->
                        <?php if (!empty($row['img'])): ?>
                            <img 
                                src="data:image/jpeg;base64,<?php echo base64_encode($row['img']); ?>" 
                                alt="Announcement Image" 
                                class="<?php echo array_rand(['small' => 1, 'medium' => 1, 'large' => 1], 1); ?>"
                            >
                        <?php else: ?>
                            <img 
                                src="https://via.placeholder.com/300x200" 
                                alt="Default Image" 
                                class="<?php echo array_rand(['small' => 1, 'medium' => 1, 'large' => 1], 1); ?>"
                            >
                        <?php endif; ?>

                        <!-- Announcement details -->
                        <div class="news-content">
                            <h2><?php echo htmlspecialchars($row['title']); ?></h2>
                            <p class="meta">Posted on <?php echo date("F j, Y", strtotime($row['created_date'])); ?> by <?php echo htmlspecialchars($row['created_by']); ?></p>
                            <p><?php echo nl2br(htmlspecialchars(substr($row['content'], 0, 150))); ?>...</p>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No announcements available at the moment.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        &copy; 2024 Barangay Management System. All rights reserved.
    </footer>

    <script>
        // Randomly assign image sizes (small, medium, large)
        document.querySelectorAll('.news-card img').forEach(img => {
            const sizes = ['small', 'medium', 'large'];
            const randomSize = sizes[Math.floor(Math.random() * sizes.length)];
            img.classList.add(randomSize);
        });
    </script>
</body>
</html>
