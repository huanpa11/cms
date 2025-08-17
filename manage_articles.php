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

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $data = [
            'authorId' => $_SESSION['user']['userId'],
            'article_title' => trim($_POST['article_title']),
            'article_full_text' => trim($_POST['article_full_text']),
            'article_display' => $_POST['article_display'],
            'article_order' => (int)$_POST['article_order']
        ];
        
        // Validate input
        if (empty($data['article_title']) || empty($data['article_full_text'])) {
            $error = "Title and content are required";
        } else {
            if ($articleObj->createArticle($data)) {
                $success = "Article created successfully";
            } else {
                $error = "Failed to create article";
            }
        }
    } elseif (isset($_POST['delete'])) {
        $articleId = (int)$_POST['articleId'];
        if ($articleObj->deleteArticle($articleId)) {
            $success = "Article deleted successfully";
        } else {
            $error = "Failed to delete article";
        }
    }
}

// Get articles based on user type
if ($_SESSION['user']['UserType'] == 'Author') {
    $articles = $articleObj->getArticlesByAuthor($_SESSION['user']['userId']);
} else {
    $articles = $articleObj->getAllArticles();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Articles</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h1, h2 { color: #333; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="number"], textarea, select { 
            width: 100%; 
            padding: 10px; 
            border: 1px solid #ddd; 
            border-radius: 4px; 
            box-sizing: border-box; 
        }
        textarea { height: 150px; resize: vertical; }
        input[type="submit"] { 
            background-color: #4CAF50; 
            color: white; 
            padding: 10px 15px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
        }
        input[type="submit"]:hover { background-color: #45a049; }
        .delete-btn { 
            background-color: #f44336; 
            color: white; 
            padding: 5px 10px; 
            border: none; 
            border-radius: 4px; 
            cursor: pointer; 
        }
        .delete-btn:hover { background-color: #d32f2f; }
        .error { color: red; margin-bottom: 15px; }
        .success { color: green; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f2f2f2; }
        .back-link { display: block; margin-top: 20px; }
        .actions { white-space: nowrap; }
        .actions a { margin-right: 10px; }
        .article-content { max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Manage Articles</h1>
        <?php if ($success) echo "<div class='success'>$success</div>"; ?>
        <?php if ($error) echo "<div class='error'>$error</div>"; ?>
        
        <h2>Add New Article</h2>
        <form method="post">
            <div class="form-group">
                <label for="article_title">Title:</label>
                <input type="text" id="article_title" name="article_title" required>
            </div>
            <div class="form-group">
                <label for="article_full_text">Content:</label>
                <textarea id="article_full_text" name="article_full_text" required></textarea>
            </div>
            <div class="form-group">
                <label for="article_display">Display:</label>
                <select id="article_display" name="article_display">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>
            <div class="form-group">
                <label for="article_order">Order:</label>
                <input type="number" id="article_order" name="article_order" value="0">
            </div>
            <div class="form-group">
                <input type="submit" name="add" value="Add Article">
            </div>
        </form>
        
        <h2>Existing Articles</h2>
        <?php if ($articles->num_rows > 0): ?>
        <table>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Created</th>
                <th>Display</th>
                <th>Order</th>
                <th>Actions</th>
            </tr>
            <?php while ($article = $articles->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($article['article_title']); ?></td>
                <td><?php echo htmlspecialchars($article['authorName'] ?? $_SESSION['user']['Full_Name']); ?></td>
                <td><?php echo date('Y-m-d H:i', strtotime($article['article_created_date'])); ?></td>
                <td><?php echo $article['article_display']; ?></td>
                <td><?php echo $article['article_order']; ?></td>
                <td class="actions">
                    <a href="update_article.php?articleId=<?php echo $article['articleId']; ?>">Edit</a>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="articleId" value="<?php echo $article['articleId']; ?>">
                        <input type="submit" name="delete" value="Delete" class="delete-btn" onclick="return confirm('Are you sure you want to delete this article?')">
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
        <?php else: ?>
        <p>No articles found</p>
        <?php endif; ?>
        
        <a href="<?php echo strtolower($_SESSION['user']['UserType']); ?>_dashboard.php" class="back-link">Back to Dashboard</a>
    </div>
</body>
</html>