<?php
require_once('../models/User.php');

class User extends Model
{
    public static $_tabel = 'users';
    public static function isCorrect($username, $password){
        return Model::factory(__CLASS__)
        ->where('username', $username)
        ->where('password', $password);
    }
}