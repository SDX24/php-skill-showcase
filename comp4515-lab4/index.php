<?php


require('App/Router.php');
require('App/Controllers/StudentsController.php');

use App\Router;
use App\Controllers\StudentsController;

$router = new Router();

$router->get('', new StudentsController(), 'index');
$router->get('students', new StudentsController(), 'index');

$router->dispatch();

?>