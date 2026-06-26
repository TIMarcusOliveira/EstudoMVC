<?php
    namespace App\Router;

    class Router{

        private array $rotas = [];

        // função de criação de rotas
        public function addRoute(string $verb, string $route, string $controller, string $method){
            $route = trim($route, "/");
            $routeExploded = explode("/", trim($route, "/")); 

            $this->rotas[$verb][$route]['controller'] = $controller;
            $this->rotas[$verb][$route]['method'] = $method;
            $this->rotas[$verb][$route]['parts'] = $routeExploded;            
        }


        private function matchRota(string $rota, string $verb){
            // tem a rota (q o user acessou) em partes
            $rotaExploded = explode("/", trim($rota, "/"));
            // tem a key (da lista de rotas validas) em partes
            foreach($this->rotas[$verb] as $key => $value){
                
                // GET = key -> users = value

                $listaExploded = $value['parts'];
                
                if(sizeof($listaExploded) == sizeof($rotaExploded)){
                    $match = true;
                    $params = [];
                    for($i = 0; $i < sizeof($listaExploded); $i++){
                        
                        if(str_starts_with($listaExploded[$i], "{") && str_ends_with($listaExploded[$i], "}")){
                            
                            $nameParam = str_replace(['{', '}'], ['', ''], $listaExploded[$i]); 
                            $params[$nameParam] = $rotaExploded[$i];

                        }elseif ($listaExploded[$i] != $rotaExploded[$i]){
                            $match = false;
                            break;
                        }

                    }
                    if($match){
                        return[
                                "controller" => $value['controller'],
                                "method" => $value['method'],
                                "params" => $params,
                            ];
                    }
                }
            }
            return null;
        }

        public function execute(){
            $rota = $_SERVER['REQUEST_URI'];
            $verb = $_SERVER['REQUEST_METHOD'];

            if(!isset($this->rotas[$verb])){
                http_response_code(405);
                die("Método inválido");
            }

            $match = $this->matchRota($rota, $verb);
            
            if($match == null){
                http_response_code(404);
                die("Rota inválida");
            }

            $params = $match['params'];
            // se for explode, as informações todas viram string, 
            // so funcionava pq ele só passa 1 param ate agr

            $controllerClass = $match['controller'];
            $controller = new $controllerClass();
            $method = $match['method'];
            
            if(empty($params)){
                $controller->$method();
            } else {
                $controller->$method($params);
            }
            
        }
    }

?>