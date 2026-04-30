<?php

require_once('App/Router.php');
require_once('App/Controllers/StudentsController.php');

use App\Router as Router;
use App\Controllers\StudentsController as StudentsController;


$router = new Router();

$router->get('students/all', new StudentsController, 'index');
$router->post('students/create', new StudentsController, 'create');
$router->post('students/update', new StudentsController, 'update');
$router->post('students/delete', new StudentsController, 'delete');

$router->dispatch();

?>