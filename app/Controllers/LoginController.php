<?php
namespace App\Controllers;
use App\Models\User;

class LoginController extends BaseController {

    protected User $user;

    public function __construct(
        protected \PDO $conn
    ) {
        $this->user = new User($conn);
    }

    private function generateToken() {
        $token = bin2hex(random_bytes(32));
        $_SESSION['csrf_token'] = $token;
        return $token;
    }

    public function showLogin() {
        $token = $this->generateToken();
        $this->content = view('login', ['token' => $token]);
    }

    public function showSignup() {
        $this->content = view('signup');
    }

    private function verifyLogin($email, $password) {
        $userCheck = $this->user->getUserByEmail($email);
        if (!$userCheck || !password_verify($password, $userCheck->password)) {
            throw new \Exception("Invalid email or password");
        }
        $_SESSION['user_id'] = $userCheck->id;
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user'] = [
            'id' => $userCheck->id,
            'username' => $userCheck->username,
            'email' => $userCheck->email,
            'role_type' => $userCheck->roletype
        ];
    }

    public function login() {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            throw new \Exception("Invalid CSRF token");
        }
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        try {
            $this->verifyLogin($email, $password);
            setFlashMessage("Login successful!", 'success');
            header('Location: /');
            exit();
        } catch (\Exception $e) {
            // Handle login error (e.g., show error message)
            setFlashMessage($e->getMessage(), 'error');
            header('Location: /auth/login');
            exit();
        }
        
    }

    private function verifyRegisterData($userData) {
        if ($this->user->getUserByEmail($userData['email'])) {
            throw new \Exception("Email already in use");
        }
        if (empty($userData['username']) || empty($userData['email']) || empty($userData['password'])) {
            throw new \Exception("Username, email, and password are required");
        }
        if (!filter_var($userData['email'], FILTER_VALIDATE_EMAIL)) {
            throw new \Exception("Invalid email format");
        }
        if (strlen($userData['password']) < 3) {
            throw new \Exception("Password must be at least 3 characters long");
        }
    }

    public function signup() {
        $userData = [
            'username' => $_POST['username'] ?? '',
            'email' => $_POST['email'] ?? '',
            'fiscalcode' => $_POST['fiscalcode'] ?? '',
            'age' => $_POST['age'] ?? '',
            'password' => $_POST['password'] ?? '',
            'roletype' => $_POST['roletype'] ?? ''
        ];
        try {
            $this->verifyRegisterData($userData);
        } catch (\Exception $e) {
            setFlashMessage($e->getMessage(), 'error');
            header('Location: /auth/signup');
            exit();
        }
        try {
            $this->user->createUser($userData);
            setFlashMessage("Signup successful!", 'success');
            header('Location: /auth/login');
            exit();
        } catch (\PDOException $e) {
            if ($e->errorInfo[1] == 1062) {
                setFlashMessage("Fiscal code already in use", 'error');
            } else {
                setFlashMessage("An error occurred during registration", 'error');
            }
            header('Location: /auth/signup');
            exit();
        }
    }

    public function logout() {
        session_unset();
        session_destroy();
        setFlashMessage("Logged out successfully!", 'success');
        header('Location: /auth/login');
        exit();
    }
}