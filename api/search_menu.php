<?php
require_once('../models/Menu.php');
header('Content-Type: application/json');

$keyword = $_GET['keyword'] ?? '';
if($keyword){
    $menus = Menu::where_like('menu_name', "%$keyword%")->findMany();
    $data = [];
    
    foreach ($menus as $menu) {
        $data[] = [
            'name' => $menu->menu_name,
            'price' => $menu->price
        ];
    }
    
    echo json_encode($data);
} else echo json_encode(["error" => "Tolong masukkan keyword"]);