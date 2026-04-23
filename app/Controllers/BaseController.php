<?php
namespace App\Controllers;

abstract class BaseController {
    protected string $content;
    protected string $layout = 'layout/index.tpl.php';

    public function display() {
        require $this->layout;
    }

    public function setContent(string $content) {
        $this->content = $content;
    }

    public function getContent() {
        return $this->content;
    }
}