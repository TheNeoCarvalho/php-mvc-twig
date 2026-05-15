<?php
namespace src\models;
use \core\Model;

class User extends Model {
    
    public static function findById($id) {
        return self::select()->where('id', '=', $id)->get();
    }

    public static function findByEmail($email) {
        return self::select()->where('email', '=', $email)->get();
    }

    public static function getAll() {
        return self::select()->get();
    }

    public static function create($data) {
        return self::insert($data)->execute();
    }

    public static function updateUser($id, $data) {
        return self::update($data)->where('id', '=', $id)->execute();
    }

    public static function deleteUser($id) {
        return self::delete()->where('id', '=', $id)->execute();
    }
}
