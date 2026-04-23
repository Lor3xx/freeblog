<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', '1');
require_once 'config/app.config.php';
require_once 'helpers/functions.php';

/*
require_once 'core/Router.php';
require_once 'DB/DbPdo.php';
require_once 'DB/DbFactory.php';
require_once 'app/Controllers/BaseController.php';
require_once 'app/Controllers/PostController.php';
require_once 'app/Controllers/LoginController.php';
require_once 'app/Models/Post.php';
require_once 'app/Models/Comment.php';
require_once 'app/Models/User.php';
*/

function loadClass($className) {
    //echo $className . "<br>";

    $filename1 = str_replace(['App','Controllers','Models','Core', 'DB'], ['app', 'Controllers', 'Models', 'core', 'DB'], $className) . '.php';
    $filename1 = str_replace('\\', '/', $filename1);
    //echo "Trying to load $filename1<br>";
    $filename2 = str_replace(['App\Core', 'App\DB'], ['core', 'DB'], $className) . '.php';
    $filename2 = str_replace('\\', '/', $filename2);
    //echo "Trying to load $filename2<br>";

    if (file_exists($filename1)) {
        require_once $filename1;
    } elseif (file_exists($filename2)) {
        require_once $filename2;
    } else {
        throw new \Exception("Class $className not found in $filename1 or $filename2");
    }
}

spl_autoload_register('loadClass');