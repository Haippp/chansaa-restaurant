<?php
require_once('../models/Order.php');

$order_id = $_GET['id'] ?? '';
$detail_order = Order::select_many(
    'orders.order_id', 'table_number', 'menu_name', 
    'price', 'quantity', 'subtotal', 'total_price'
    )->join('order_details', array('orders.order_id', '=', 'order_details.order_id'))
    ->join('menus', array('order_details.menu_id', '=', 'menus.menu_id'))
    ->where('order_details.order_id', $order_id)->find_many();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Order</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Unna:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <style>
        .unna-regular {
            font-family: "Unna", serif;
            font-weight: 400;
            font-style: normal;
        }

        .unna-bold {
            font-family: "Unna", serif;
            font-weight: 700;
            font-style: normal;
        }
    </style>
</head>
<body class="flex justify-center items-center min-h-screen">
    <div class="border border-salte-800 px-8 pb-8">
        <img class="w-[150px] mx-auto" src="../asset/img/chansaa-restaurant.png" alt="">
        <p>Order id : <b><?= $detail_order[1]->order_id ?></b></p>
        <p class="mb-6"> Table Number : <b><?= $detail_order[1]->table_number ?></b></p>
        <table cellpadding="10">
            <tr class="border-b border-salte-800">
                <th>Menu Name</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Total</th>
            </tr>
            <?php foreach ($detail_order as $d): ?>
            <tr class="border-b border-salte-800">
                <td><?= $d->menu_name ?></td>
                <td>Rp <?= number_format($d->price, 0, ',', '.') ?></td>
                <td><?= $d->quantity ?></td>
                <td>Rp <?= number_format($d->subtotal, 0, ',', '.') ?></td>
            </tr>
            <?php endforeach ?>
        </table>
        <div class="flex justify-between mx-2 mt-8">
            <p>Total</p>
            <b>Rp <?= number_format($detail_order[1]->total_price, 0, ',', '.') ?></b>
        </div>
    </div>
    <div class="inset-0 fixed flex justify-center items-center">
        <div class="w-full relative flex justify-between mx-5">
            <?= "<a href=?id=".($order_id - 1).">" ?>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                    <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm-4.28 9.22a.75.75 0 0 0 0 1.06l3 3a.75.75 0 1 0 1.06-1.06l-1.72-1.72h5.69a.75.75 0 0 0 0-1.5h-5.69l1.72-1.72a.75.75 0 0 0-1.06-1.06l-3 3Z" clip-rule="evenodd" />
                </svg>
            </a>
            <?= "<a href=?id=".($order_id + 1).">" ?>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                    <path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm4.28 10.28a.75.75 0 0 0 0-1.06l-3-3a.75.75 0 1 0-1.06 1.06l1.72 1.72H8.25a.75.75 0 0 0 0 1.5h5.69l-1.72 1.72a.75.75 0 1 0 1.06 1.06l3-3Z" clip-rule="evenodd" />
                </svg>
            </a>
        </div>
    </div>
    <script>
        function updateURLParams(key = "kunci", value = "isi") {
            const url = new URL(window.location.href)
            console.log(url)
            const searchParams = url.searchParams
            console.log(searchParams)
            searchParams.set(key, value)
        }
    </script>
</body>
</html>
