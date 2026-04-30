<?php

namespace App\Models;

require_once(__DIR__ . '/../Services/DBService.php');

use App\Services\DBService as DBService;

class Students {


    public static function all() {
        if (DBService::connect('localhost', 'comp4515')) {
            return DBService::all('students');
        }
        return [];
    }


    public static function create($name, $email) {
        if (DBService::connect('localhost', 'comp4515')) {
            return DBService::insert('students', ['name', 'email'], [$name, $email]);
        }
        return false;
    }


    public static function update($name, $email, $id) {
        if (DBService::connect('localhost', 'comp4515')) {
            return DBService::update('students', ['name', 'email'], [$name, $email], $id);
        }
        return false;
    }
    

    public static function delete($id) {
        if (DBService::connect('localhost', 'comp4515')) {
            return DBService::delete('students', $id);
        }
        return false;
    }
}

?>