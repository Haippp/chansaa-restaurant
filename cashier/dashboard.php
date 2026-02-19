<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Unna:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <title>Cashier</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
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
<body class="bg-white text-slate-800 min-h-screen flex justify-center items-center">
    <div class="w-full max-w-5xl unna-regular">
        <?php include "./header.html" ?>
        <main class="mt-6">
            <section class="justify-center">
                <h3 class="border-b text-5xl unna-bold pb-5 text-center border-neutral-500">Manage Orders</h3>
            </section>
            <section class="grid grid-cols-2 gap-10 mt-10">
                <div class="w-full h-[300px] flex flex-col justify-center items-center p-10 rounded-xl border border-neutral-500 transition-transform duration-500 hover:translate-y-[-5px]">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="0.8" stroke="currentColor" class="size-24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                    </svg>
                    <h3 class="text-2xl font-semibold">Review Orders</h3>
                    <p class=" mt-3 mx-10">Monitor order status, verify details, and ensure each request is handled accurately.</p>
                    <a class=" font-semibold mt-3 underline" href="menu.php">View Orders →</a>
                </div>
                <div class="w-full h-[300px] flex flex-col justify-center items-center p-10 rounded-xl border border-neutral-500 transition-transform duration-500 hover:translate-y-[-5px]">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="0.8" stroke="currentColor" class="size-24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                    </svg>
                    <h3 class="text-2xl font-semibold ">Create New Order</h3>
                    <p class=" mt-3 mx-10">Add new orders quickly and streamline your service workflow.</p>
                    <button class=" font-semibold mt-3 underline" onclick="openModal()">Create Order →</button>
                </div>
            </section>
        </main>
    </div>
    <div class="fixed inset-0 bg-black/20 backdrop-blur-sm z-50 flex justify-center items-center hidden" id="confirm-table">
        <div class="w-full max-w-md bg-white relative flex flex-col justify-center p-5 rounded-xl gap-5">
            <button onclick="closeModal()" class="ml-auto">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 hover:stroke-red-500">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </button>
            <h2 class="text-3xl unna-bold text-center">Confirm Number Table</h2>
            <form action="menu.php" method="get" class="flex flex-col justify-center gap-5">
                <input type="number" class="border rounded-lg p-2 focus:outline-indigo-600 text-center" placeholder="Enter table number" name="table_number" id="table_number">
                <button class="bg-indigo-600 py-3 rounded-lg text-white font-semibold" type="submit">Confirm</button>
            </form>
        </div>
    </div>
    <script>
        function closeModal() {
            $("#table_number").val('')
            $("#confirm-table").addClass('hidden')
            
        }
        
        function openModal(){
            $("#confirm-table").removeClass('hidden')
        }
    </script>
</body>
</html>