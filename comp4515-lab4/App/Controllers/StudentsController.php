<?php

namespace App\Controllers;

require_once('Controller.php');
require_once(__DIR__ . '/../Models/Students.php');


use App\Controllers\Controller;
use App\Models\Students;

class StudentsController extends Controller {
    public function index() {
        $this->render('students', [
            'students' => Students::all()
        ]);
    }
}

?>