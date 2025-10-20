<?php
class MainController {

    public function handleRequest() {
        $requestURL = explode("/", trim($_SERVER['REQUEST_URI'], "/"));

        // Example URLs:
        //  localhost/index.php
        //  localhost/index.php/about
        //  localhost/index.php/registerPage

        // Check if index.php exists in the URL
        $indexPosition = array_search("index.php", $requestURL);

        if ($indexPosition !== false) {
            // Get the next part of the URL after index.php
            $next = $requestURL[$indexPosition + 1] ?? "";

            require_once __DIR__ . '/UserController.php';
            $userController = new UserController();

            switch ($next) {
                case "":             

                case "home":
                    $userController->home();
                    break;

                case "about":
                    $userController->about();
                    break;

                case "register":
                    $userController->register();
                    break;

                default:
                    http_response_code(404);
                    echo "<h1>404 Not Found</h1>";
                    break;
            }

        } else {
            // Default route (e.g. just localhost/)
            $this->home();
        }
    }

   
}
?>
