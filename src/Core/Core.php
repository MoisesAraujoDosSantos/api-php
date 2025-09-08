<?php

namespace App\Core;

use App\Http\Request;
use App\Http\Response;


class Core {
    public static function dispatch( array $routes)
    {
        
        $prefixController = 'App\\Controllers\\';
        
        $routeFound = false;
        
        $url = $_SERVER['REQUEST_URI']; //funciona
        if($url[0] !== "/"){
            $url = '/' . $url;
        } 
        $url !== '/' && $url = rtrim($url, '/');
   

        foreach ($routes as $route) {
            $pattern = '#^'. preg_replace('/{id}/', '([\w-]+)', $route['path']) .'$#';

            if($_SERVER['REQUEST_METHOD'] !== $route['method']){
                continue;
            }
         
            if (preg_match($pattern, $url, $matches)) {
                
                array_shift($matches);
          

                $routeFound = true;

                if ($route['method'] !== Request::method()) {
                    Response::json([
                        'error'   => true,
                        'success' => false,
                        'message' => 'Sorry, method not allowed.'
                    ], 405);
                    return;
                }
                
                [$controller, $action] = explode('@', $route['action']);

                $controller = $prefixController . $controller;
                $extendController = new $controller();
                $extendController->$action(new Request, new Response, $matches);
            
            }
        }
        if(!$routeFound) {
            $controller = $prefixController . 'NotFoundController';
            $extendController = new $controller();
            $extendController->index(new Request, new Response);
        }

    }
}