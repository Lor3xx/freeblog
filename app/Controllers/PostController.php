<?php
namespace App\Controllers;
use App\Models\Post;
use App\Models\Comment;
class PostController extends BaseController {

    protected Post $post;

    public function __construct(
        protected \PDO $conn
    ) {
        $this->post = new Post($conn);
    }

    private function redirectIfNotLoggedIn() {
        if (!isUserLoggedIn()) {
            setFlashMessage("You must be logged in to perform this action", 'error');
            header('Location: /auth/login');
            exit();
        }
    }

    public function getPosts() {
        $this->redirectIfNotLoggedIn();
        $posts = $this->post->all();
        $this->content = view('posts', ['posts' => $posts]);
    }

    public function show($postId) {
        $post = $this->post->findByPostId($postId);
        $comment = new Comment($this->conn);
        $comments = $comment->all($postId);
        if ($post) {
            $this->content = view('post', ['post' => $post, 'comments' => $comments]);
        }
    }

    public function create() {
        $this->redirectIfNotLoggedIn();
        $this->content = view('newpost');
    }

    public function save(?int $postId = null) {
        $this->redirectIfNotLoggedIn();
        if (!$postId) {
            $this->post->savePost($_SESSION['user_id'], $_POST);
        } else {
            $this->post->updatePost($_SESSION['user_id'], $postId, $_POST);
        }
        header('Location: /posts');
    }

    public function edit($postId) {
        $this->redirectIfNotLoggedIn();
        $post = $this->post->findByPostId($postId);
        if ($post) {
            $this->content = view('editpost', ['post' => $post]);
        }
    }

    public function delete($postId) {
        $this->redirectIfNotLoggedIn();
        $this->post->deletePost($postId);
        header('Location: /posts');
    }

    public function saveComment($postId) {
        $this->redirectIfNotLoggedIn();
        $comment = new Comment($this->conn);
        $comment->saveComment($postId, $_POST, $_SESSION['user_id']);
        header("Location: /posts/$postId");
    }

    public function deleteComment($commentId) {
        $this->redirectIfNotLoggedIn();
        $postId = $_POST['post_id'] ?? null;
        $comment = new Comment($this->conn);
        $comment->deleteComment($commentId);
        header("Location: /posts/$postId");
    }
}