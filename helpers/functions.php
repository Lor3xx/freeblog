<?php

function view($view, $data = [], $viewDir = 'app/Views/') {
    extract($data);
    ob_start();
    require $viewDir . $view . '.tpl.php';
    $content = ob_get_contents();
    ob_end_clean();
    return $content;

}

function setFlashMessage(string $message, string $type = 'info') {
    $_SESSION['message'] = $message;
    $_SESSION['messageType'] = $type;
    $_SESSION['success'] = $type === 'success';
}

function getUserData() {
    return $_SESSION['user'] ?? null;
}

function isUserLoggedIn() {
    return isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true;
}

function isAdmin() {
    $user = getUserData();
    return $user && isset($user['role_type']) && $user['role_type'] === 'admin';
}

function isEditor() {
    $user = getUserData();
    return $user && isset($user['role_type']) && $user['role_type'] === 'editor';
}

function canEditPost($postUserId) {
    $user = getUserData();
    return $user && ($user['id'] === $postUserId || isAdmin());
}

function canDeletePost($postUserId) {
    $user = getUserData();
    return $user && ($user['id'] === $postUserId || isAdmin());
}

function canDeleteComment($commentUserId) {
    $user = getUserData();
    return $user && ($user['id'] === $commentUserId || isAdmin() || isEditor());
}
