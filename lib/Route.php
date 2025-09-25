<?php
namespace lib;

class Route{
    private static $routes = [];
    private static $URL_BASE = "/ejercicioPracticoEvaluado/public/";

    public static function get($url, $callback){
        self::$routes["GET"][self::$URL_BASE.$url] = $callback;
    }

    public static function post($url, $callback){
        self::$routes["POST"][self::$URL_BASE.$url] = $callback;
    }

    

    public static function dispatch(){
        $uri = $_SERVER["REQUEST_URI"];
    
        $method = $_SERVER["REQUEST_METHOD"];
        //echo "Url".$uri."<br>";
        //var_dump(self::$routes);
        foreach(self::$routes[$method] as $url=>$funcion){
            if(strpos($url, ":")!==false){
                $url = preg_replace("#:[a-zA-Z]+#","([a-zA-Z]+)",$url);
                //echo $url;
                //return;
            }


            if(preg_match("#^$url$#",$uri, $matches)){
                $params = array_slice($matches,1);
                //echo json_encode($params);
                //$conten = $funcion(...$params);

                if(is_callable($funcion)){
                    $conten = $funcion(...$params);
                }
                if(is_array(value: $funcion)){
                    $controlador = new $funcion[0];
                    $conten = $controlador->{$funcion[1]}($params);
                    return;
                }


                if(is_array(value: $conten) || is_object(value: $conten)){
                    header("Content-Type: application/json");
                    echo json_encode(value: $conten);
                }
                return;
            }
        }
        echo "404";
    }



}
?>