<?php
    namespace App\Controllers;

    class BaseController {

        protected function render(string $view, array $data){
            $path =  __DIR__ . "/../Views/" . $view . ".php";
            
            if (!file_exists($path)) {
                http_response_code(404);
                die("Página não encontrada: " . $view);
            }
            extract($data);
            require $path;
            // require pq é essencial

        }
    }

?>