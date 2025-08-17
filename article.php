<?php
class Article {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    public function createArticle($data) {
        $stmt = $this->conn->prepare("INSERT INTO articles (authorId, article_title, article_full_text, article_display, article_order) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isssi", 
            $data['authorId'], 
            $data['article_title'], 
            $data['article_full_text'], 
            $data['article_display'], 
            $data['article_order']
        );
        return $stmt->execute();
    }
    
    public function getRecentArticles($limit = 6) {
        $stmt = $this->conn->prepare("SELECT a.*, u.Full_Name as authorName FROM articles a JOIN users u ON a.authorId = u.userId WHERE a.article_display = 'yes' ORDER BY a.article_created_date DESC LIMIT ?");
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        return $stmt->get_result();
    }
    
    public function getArticlesByAuthor($authorId) {
        $stmt = $this->conn->prepare("SELECT * FROM articles WHERE authorId = ? ORDER BY article_created_date DESC");
        $stmt->bind_param("i", $authorId);
        $stmt->execute();
        return $stmt->get_result();
    }
    
    public function getAllArticles() {
        $stmt = $this->conn->prepare("SELECT a.*, u.Full_Name as authorName FROM articles a JOIN users u ON a.authorId = u.userId ORDER BY a.article_created_date DESC");
        $stmt->execute();
        return $stmt->get_result();
    }
    
    public function getArticleById($articleId) {
        $stmt = $this->conn->prepare("SELECT * FROM articles WHERE articleId = ?");
        $stmt->bind_param("i", $articleId);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function updateArticle($articleId, $data) {
        $stmt = $this->conn->prepare("UPDATE articles SET article_title=?, article_full_text=?, article_display=?, article_order=? WHERE articleId=?");
        $stmt->bind_param("sssii", 
            $data['article_title'], 
            $data['article_full_text'], 
            $data['article_display'], 
            $data['article_order'], 
            $articleId
        );
        return $stmt->execute();
    }
    
    public function deleteArticle($articleId) {
        $stmt = $this->conn->prepare("DELETE FROM articles WHERE articleId = ?");
        $stmt->bind_param("i", $articleId);
        return $stmt->execute();
    }
}
?>