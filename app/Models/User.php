<?php

namespace App\Models;

class User {
    public function __construct(protected \PDO $conn) {

    }

    public function getUserByEmail($email) {
        $stm = $this->conn->prepare("SELECT * FROM users WHERE email = :email");
        if (!$stm) {
            throw new \Exception("Error preparing statement: " . implode(", ", $this->conn->errorInfo()));
        }
        $stm->execute(['email' => $email]);
        $user = $stm->fetch();
        return $user;
    }

    public function getUserById($id) {
        $stm = $this->conn->prepare("SELECT * FROM users WHERE id = :id");
        if (!$stm) {
            throw new \Exception("Error preparing statement: " . implode(", ", $this->conn->errorInfo()));
        }
        $stm->execute(['id' => $id]);
        return $stm->fetch();
    }

    public function createUser($userData) {
        $hashedPassword = password_hash($userData['password'], PASSWORD_DEFAULT);
        $stm = $this->conn->prepare("INSERT INTO users (username, email, fiscalcode, age, password, roletype) VALUES (:username, :email, :fiscalcode, :age, :password, :roletype)");
        if (!$stm) {
            throw new \Exception("Error preparing statement: " . implode(", ", $this->conn->errorInfo()));
        }
        return $stm->execute([
            'username' => $userData['username'],
            'email' => $userData['email'],
            'fiscalcode' => $userData['fiscalcode'],
            'age' => $userData['age'],
            'password' => $hashedPassword,
            'roletype' => $userData['roletype']
        ]);
    }

}