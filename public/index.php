<?php
$uri = explode("/", $_SERVER['REQUEST_URI']);

if ($uri[2] === "users") {
    require_once "../controllers/UserController.php";
}
