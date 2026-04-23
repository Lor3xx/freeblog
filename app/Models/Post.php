<?php

namespace App\Models;

class Post {
    public function __construct(protected \PDO $conn) {

    }

    public function all() {
        $stm = $this->conn->query("SELECT posts.*, users.email FROM posts INNER JOIN users ON posts.user_id = users.id ORDER BY datecreated DESC");
        if ($stm && $stm->rowCount() > 0) {
            return $stm->fetchAll();
        }
        return [];
    }

    public function findByPostId($id) {
        $stm = $this->conn->prepare("SELECT posts.*, users.email FROM posts INNER JOIN users ON posts.user_id = users.id WHERE posts.id = :id");
        if (!$stm) {
            throw new \Exception("Error preparing statement: " . implode(", ", $this->conn->errorInfo()));
        }
        $stm->execute(['id' => $id]);
        return $stm->fetch();
    }

    public function savePost($user_id, $post) {
        $stm = $this->conn->prepare("INSERT INTO posts (user_id, title, message) VALUES (:user_id, :title, :message)");
        if (!$stm) {
            throw new \Exception("Error preparing statement: " . implode(", ", $this->conn->errorInfo()));
        }
        $res = $stm->execute([
            'user_id' => $user_id,
            'title' => $post['title'],
            'message' => $post['message']
        ]);
        return $res;
    }

    public function updatePost($user_id, $postId, $post) {
        $stm = $this->conn->prepare("UPDATE posts SET user_id = :user_id, title = :title, message = :message WHERE id = :id");
        if (!$stm) {
            throw new \Exception("Error preparing statement: " . implode(", ", $this->conn->errorInfo()));
        }
        $res = $stm->execute([
            'id' => $postId,
            'user_id' => $user_id,
            'title' => $post['title'],
            'message' => $post['message']
        ]);
        return $res;

    }

    public function deletePost($postId) {
        $stm = $this->conn->prepare("DELETE FROM posts WHERE id = :id");
        if (!$stm) {
            throw new \Exception("Error preparing statement: " . implode(", ", $this->conn->errorInfo()));
        }
        $res = $stm->execute(['id' => $postId]);
        return $res;
    }
}