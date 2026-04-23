<?php

namespace App\Models;

class Comment {
    public function __construct(protected \PDO $conn) {

    }

    private function redirectIfNotLoggedIn() {
        if (!isUserLoggedIn()) {
            setFlashMessage("You must be logged in to perform this action", 'error');
            header('Location: /auth/login');
            exit();
        }
    }

    public function all($postId) {
        $stm = $this->conn->prepare("SELECT postscomments.*, users.email FROM postscomments INNER JOIN users ON postscomments.user_id = users.id WHERE post_id = :post_id ORDER BY datecreated DESC");
        if ($stm) {
            $stm->execute(['post_id' => $postId]);
            return $stm->fetchAll();
        }
        return [];
    }

    public function findByCommentId($id) {
        $stm = $this->conn->prepare("SELECT postscomments.*, users.email FROM postscomments INNER JOIN users ON postscomments.user_id = users.id WHERE postscomments.id = :id");
        if (!$stm) {
            throw new \Exception("Error preparing statement: " . implode(", ", $this->conn->errorInfo()));
        }
        $stm->execute(['id' => $id]);
        return $stm->fetch();
    }

    public function saveComment($postId, $comment, $userId) {
        $this->redirectIfNotLoggedIn();
        $stm = $this->conn->prepare("INSERT INTO postscomments (user_id, post_id, comment) VALUES (:user_id, :post_id, :comment)");
        if (!$stm) {
            throw new \Exception("Error preparing statement: " . implode(", ", $this->conn->errorInfo()));
        }
        $res = $stm->execute([
            'user_id' => $userId,
            'post_id' => $postId,
            'comment' => $comment['comment']
        ]);
        return $res;
    }

    public function deleteComment($commentId) {
        $this->redirectIfNotLoggedIn();
        $stm = $this->conn->prepare("DELETE FROM postscomments WHERE id = :id");
        if (!$stm) {
            throw new \Exception("Error preparing statement: " . implode(", ", $this->conn->errorInfo()));
        }
        $res = $stm->execute(['id' => $commentId]);
        return $res;
    }
}