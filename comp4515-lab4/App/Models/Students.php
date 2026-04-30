<?php

namespace App\Models;

class Students {


    public static function all() {
        return [
            [
                'id' => 1,
                'name' => 'John Smith',
                'email' => 'john.smith@example.com'
            ],
            [
                'id' => 2,
                'name' => 'Sarah Johnson',
                'email' => 'sarah.j@example.com'
            ],
            [
                'id' => 3,
                'name' => 'Mike Chen',
                'email' => 'mchen@example.com'
            ]
        ];
    }
}

?>

