<?php

require_once 'src/controllers/SecurityController.php';
require_once 'src/controllers/DashboardController.php';

// TODO Controllery -> singleton

class Routing {

    public static $routes = [
        "login" => [
            "controller" => "SecurityController",
            "action" => "login"
        ],
        "register" => [
            "controller" => "SecurityController",
            "action" => "register"
        ],
        "dashboard" => [
            "controller" => "DashboardController",
            "action" => "index"
        ],
        "search-cards" => [
            "controller" => "DashboardController",
            "action" => "search"
        ]

        ];
    
    public static function run(string $path){

        switch($path){
            case 'login':
            case 'register':
            case 'dashboard':
            case 'search-cards':
                
                $controller = self::$routes[$path]['controller'];
                $action = self::$routes[$path]['action'];

                $id=0;

                $controllerObj = new $controller;
                $controllerObj->$action();
                break;
            default:
                include 'public/views/404.html';
                break;
        }

    }
}