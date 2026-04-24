<?php

namespace Controllers;

class ErrorController {
    public function notFound() {
        loadPartial('head');
        loadPartial('navbar');
        
        include 'Views/error/404.view.php';
        
        loadPartial('footer');
    }

    public function forbidden() {
        loadPartial('head');
        loadPartial('navbar');
        
        include 'Views/error/403.view.php';
        
        loadPartial('footer');
    }
}