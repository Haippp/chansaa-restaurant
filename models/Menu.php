<?php
require_once('../config/config.php');

class Menu extends Model
{
    public static $_table = 'menus';
    public static function all_menu(){
        return Model::factory(__CLASS__)
        ->join('categories', array("menus.category_id", "=", "categories.category_id"))
        ->find_many();
    }
}
