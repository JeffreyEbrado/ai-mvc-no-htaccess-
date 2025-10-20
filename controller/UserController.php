<?php
class UserController {

    public function home() {
        require __DIR__ . '/../view/home.php';
    }

    public function about() {
        require __DIR__ . '/../view/about.php';
    }

    public function register() {
        require __DIR__ . '/../view/register.php';
    }
}
?>
