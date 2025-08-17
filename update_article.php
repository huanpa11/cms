<?php
session_start();
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['UserType'], ['Administrator', 'Author'])) {
    header("Location: index.php");
    exit();
}

require_once 'connection.php';
require_once 'Article.php';

$articleObj = new Article($conn);
$success = '';
$error = '';

// Get article ID from URL
$articleId = isset($_GET['articleId']) ? (int)$_GET['articleId'] : 0;
if ($articleId <= 0) {
    header("Location: manage_articles.php");
    exit();
}

// Get article data
$article = $articleObj->getArticleById($articleId);
if (!$article) {
    header("Location: manage_articles.php");
    exit();
}

// Check if current user can edit this article
if ($_SESSION['user']['UserType'] == 'Author' && $article['authorId'] != $_SESSION['user']['userId']) {
    header("Location: manage_articles.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = [
        'article_title' => trim($_POST['article_title']),
        'article_full_text' => trim($_POST['article_full_text']),
        'article_display' => $_POST['article_display'],
        'article_order' => (int)$_POST['article_order']
    ];
    
    // Validate input
    if (empty($data['article_title']) || empty($data['article_full_text'])) {
        $error = "Title and content are required";
    } else {
        if ($articleObj->updateArticle($articleId, $data)) {
            $success = "Article updated successfully";
            // Refresh article data
            $article = $articleObj->getArticleById($articleId);
        } else {
            $error = "Failed to update article";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Article</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1 { color: #333; text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"], textarea, select { 
            width: 100%; 
            padding: 10px; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
            box-sizing: border-box; 
        }
        textarea { height: 200px; resize: vertical; }
        input[type="submit"] { 
            background-color: #4CAF50; 
            color: white; 
            padding: 10px 15px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
            width: 100%; 
        }
        input[type="submit"]:hover { background-color: #45a049; }
        .error { color: red; margin-bottom: 15px; }
        .success { color: green; margin-bottom: 15px; }
        .back-link { display: block; margin-top: 20px; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Update Article</h1>
        <?php if ($success) echo "<div class='success'>$success</div>"; ?>
        <?php if ($error) echo "<div class='error'>$error</div>"; ?>
        
        <form method="post">
            <div class="form-group">
                <label for="article_title">Title:</label>
                <input type="text" id="article_title" name="article_title" value="<?php echo htmlspecialchars($article['article_title']); ?>" required>
            </div>
            <div class="form-group">
                <label for="article_full_text">Content:</label>
                <textarea id="article_full_text" name="article_full_text" required><?php echo htmlspecialchars($article['article_full_text']); ?></textarea>
            </div>
            <div class="form-group">
                <label for="article_display">Display:</label>
                <select id="article_display" name="article_display">
                    <option value="yes" <?php echo $article['article_display'] == 'yes' ? 'selected' : ''; ?>>Yes</option>
                    <option value="no" <?php echo $article['article_display'] == 'no' ? 'selected' : ''; ?>>No</option>
                </select>
            </div>
            <div class="form-group">
                <label for="article_order">Order:</label>
                <input type="number" id="article_order" name="article_order" value="<?php echo $article['article_order']; ?>">
            </div>
            <div class="form-group">
                <input type="submit" value="Update Article">
            </div>
        </form>
        
        <a href="manage_articles.php" class="back-link">Back to Manage Articles</a>
    </div>
</body>
</html>