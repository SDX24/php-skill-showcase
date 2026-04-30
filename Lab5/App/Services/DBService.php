<?php

namespace App\Services;


class DBService {
    public static $connection = null;

    public static function connect($host, $database, $username = 'root', $password = 'root') {
        try {
            $dsn = "mysql:host=$host;dbname=$database;charset=UTF8";
            self::$connection = new \PDO($dsn, $username, $password);
            self::$connection->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
            return true;
        } catch (\PDOException $e) {
            error_log($e->getMessage());
            return false;
        }
    }

    public static function all($table) {
        $sql = "SELECT * FROM $table";
        $stmt = self::$connection->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public static function insert($table, $cols, $vals) {
        $colString = implode(",", $cols);
        $placeholders = rtrim(str_repeat('?,', count($cols)), ',');
        $sql = "INSERT INTO $table ($colString) VALUES ($placeholders)";
        $stmt = self::$connection->prepare($sql);
        return $stmt->execute($vals);
    }

    public static function update($table, $cols, $vals, $id) {
        $setString = '';
        foreach ($cols as $col) {
            $setString .= "$col = ?, ";
        }
        $setString = rtrim($setString, ', ');
        $sql = "UPDATE $table SET $setString WHERE id = ?";
        $stmt = self::$connection->prepare($sql);
        $vals[] = $id;
        return $stmt->execute($vals);
    }

    public static function delete($table, $id) {
        $sql = "DELETE FROM $table WHERE id = ?";
        $stmt = self::$connection->prepare($sql);
        return $stmt->execute([$id]);
    }
};

?>