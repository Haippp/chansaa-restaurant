<?php
require_once('../models/Menu.php');
require_once('../models/Category.php');
require_once('../models/Order.php');

$categories = Category::find_many();

$add_order = Order::create();
$add_order->table_number = $_GET['table_number'];
$add_order->save();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <title>Create Order</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css2?family=Unna:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <style>
        .unna-regular {
            font-family: "Unna", serif;
            font-weight: 400;, 
            font-style: normal;
        }

        .unna-bold {
            font-family: "Unna", serif;
            font-weight: 700;
            font-style: normal;
        }
    </style>
</head>
<body class="bg-white text-slate-800 flex justify-center">
    <div class="w-full max-w-5xl">
        <header>
            <?php include "./header.html" ?>
            <div class="w-full flex justify-center ">
                <div class="w-xl p-1 flex border border-salte-900 rounded-md">
                    <input type="text" placeholder="Enter text to search" class="bg-none" id="searchInput" class="w-full">
                    <label for="searchInput">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </label>
                </div>
            </div>
        </header>
        <main>
            <div id="search-container" class="grid grid-cols-4 gap-5 mt-5"></div>
            <div id="menu-default">
                <?php foreach ($categories as $category): ?>
                <h3 class="text-3xl unna-bold mt-5"><?= $category->category_name ?> </h3>
                <div class="border border-amber-400 w-10 mb-5"></div>
                <div class="grid grid-cols-4 gap-5">
                    <?php 
                        $menus = Menu::join('categories', array("menus.category_id", "=", "categories.category_id"))
                        ->where('category_id', $category->category_id)->find_many();
                        foreach ($menus as $menu):
                    ?>
                        <div class="p-8 flex justify-center flex-col rounded-lg border border-salte-900 hover:border-indigo-600">
                            <h5 class="text-md font-semibold"><?= $menu->menu_name ?></h1>
                            <p> Rp <?= number_format($menu->price, 0, ',', '.') ?></p>
                        </div>
                    <?php endforeach ?>
                </div>
                <?php endforeach ?>
            </div>
        </main>
    </div>
    <script>
        const searchInput = document.getElementById('searchInput')
        const menuContainer = document.getElementById('search-container')
        searchInput.addEventListener('keyup', function(){
            let keyword = this.value 
            if (keyword === '') {
                $('#menu-default').show()
                $('#search-container').hide()
                menuContainer.innerHTML = '';
                return
            }
            console.log(keyword)

            fetch('../api/search_menu.php?keyword=' + keyword).then(res => res.json())
            .then(data => {
                
                $('#menu-default').hide()
                $('#search-container').show()
                menuContainer.innerHTML = '';
                console.log(data)
                console.log()
                
                if(data.length === 0){
                    menuContainer.innerHTML = `<p> Menu didak ditemukan </p>`
                    return
                }

                menuContainer.innerHTML += `<div class="col-span-4">
                <h3 class="text-3xl unna-bold mt-5">Result</h3>
                <div class="border border-amber-400 w-10 mb-5"></div>
                </div>
                `

                data.forEach(menu => {
                    let price = menu.price.toLocaleString('id-ID', {style: 'currency', currency: 'IDR',minimumFractionDigits: 0})
                    menuContainer.innerHTML += `
                    <div class="p-8 flex justify-center flex-col rounded-lg border border-salte-900">
                        <h5 class="text-md font-semibold">${menu.name}</h1>
                        <p>${price}</p>
                    </div>
                    `
                });
            })
        })
    </script>
</body>
</html>