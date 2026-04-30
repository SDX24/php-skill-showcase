<?php

namespace App\Controllers;

require_once('Controller.php');
require_once(__DIR__ . '/../Models/Students.php');

use App\Controllers\Controller as Controller;
use App\Models\Students as Students;

class StudentsController extends Controller {
    public function index() {
        $this->render('students', ['students' => Students::all()]);
    }

    public function create() {
        $name = $_POST['name'] ?? null;
        $email = $_POST['email'] ?? null;
        if ($name && $email) {
            Students::create($name, $email);
        }
        header('Location: /lab5/students/all');
        exit();
    }

    public function update() {
        $id = $_POST['id'] ?? null;
        $name = $_POST['name'] ?? null;
        $email = $_POST['email'] ?? null;
        if ($id && $name && $email) {
            Students::update($name, $email, $id);
        }
        header('Location: /lab5/students/all');
        exit();
    }

    public function delete() {
        $id = $_POST['id'] ?? null;
        if ($id) {
            Students::delete($id);
        }
        header('Location: /lab5/students/all');
        exit();
    }
}

?>