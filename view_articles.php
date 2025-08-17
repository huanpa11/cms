<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

require_once 'connection.php';
require_once 'Article.php';

$articleObj = new Article($conn);
$articles = $articleObj->getRecentArticles();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Articles</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 1000px; margin: 0 auto; background: white; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { color: #333; }
        .article { margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #ddd; }
        .article:last-child { border-bottom: none; }
        .article-title { font-size: 24px; margin-bottom: 10px; color: #2c3e50; }
        .article-meta { font-size: 14px; color: #7f8c8d; margin-bottom: 15px; }
        .article-content { line-height: 1.6; }
        .back-link { display: block; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Recent Articles</h1>
        
        <?php if ($articles->num_rows > 0): ?>
            <?php while ($article = $articles->fetch_assoc()): ?>
            <div class="article">
                <h2 class="article-title"><?php echo htmlspecialchars($article['article_title']); ?></h2>
                <div class="article-meta">
                    By <?php echo htmlspecialchars($article['authorName']); ?> on <?php echo date('F j, Y, g:i a', strtotime($article['article_created_date'])); ?>
                </div>
                <div class="article-content">
                    <?php echo nl2br(htmlspecialchars(substr($article['article_full_text'], 0, 500))); ?>
                    <?php if (strlen($article['article_full_text']) > 500): ?>
                        ... <a href="#">Read more</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No articles found</p>
        <?php endif; ?>
        
        <a href="<?php echo strtolower($_SESSION['user']['UserType']); ?>_dashboard.php" class="back-link">Back to Dashboard</a>
    </div>
</body>
</html>