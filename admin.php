<?php
session_start();

?>



<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="./styles.css" rel="stylesheet">
    <title>سالن زیبایی رز</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>


<body>

<div class="m-2"><a href="/roze_beauty/logout.php" class="text-center">خروج<img src="/roze_beauty/public/logout.png" /></a></div>
    <div class="">
        <div class="overflow-x-auto rounded border border-gray-300 shadow-sm m-8">

            <table class="min-w-full divide-y-2 divide-gray-200">
                <thead class="ltr:text-left rtl:text-right">
                    <tr class="*:font-medium *:text-gray-900">
                        <th class="px-3 py-2 whitespace-nowrap">نام</th>
                        <th class="px-3 py-2 whitespace-nowrap">نام خانوادگی</th>
                        <th class="px-3 py-2 whitespace-nowrap">تلفن</th>
                        <th class="px-3 py-2 whitespace-nowrap">خدمات</th>
                        <th class="px-3 py-2 whitespace-nowrap">عملیات</th>
                        <th class="px-3 py-2 whitespace-nowrap">وضعیت</th>
                    </tr>
                </thead>

                <tbody id="tbody" class="divide-y divide-gray-100 bg-white"></tbody>
            </table>


        </div>




        <ul id="pagination" class="flex justify-center gap-1 text-gray-900 mt-4"> </ul>


        <!-- نمایش مودال قبل از حذف ردیف از دیتابیس -->

        <dialog id="deleteModal" class="m-auto rounded-xl p-0 shadow-2xl backdrop:bg-black/50">

            <div class="w-96 bg-white rounded-xl">

                <div class="p-6 text-center">

                    <div class="text-5xl mb-3">⚠️</div>

                    <h2 class="text-xl font-bold text-gray-800">
                        حذف نوبت
                    </h2>

                    <p class="mt-3 text-gray-600">
                        آیا از حذف این نوبت مطمئن هستید؟
                    </p>

                </div>

                <div class="flex justify-center gap-3 border-t p-4">

                    <button onclick="confirmDelete()"
                        class="px-5 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700">
                        حذف
                    </button>

                    <button onclick="closeDeleteModal()" class="px-5 py-2 rounded-lg bg-gray-200 hover:bg-gray-300">
                        انصراف
                    </button>

                </div>

            </div>

        </dialog>



    </div>












    <script src="/roze_beauty/js/add_turn.js"></script>
    <script src="/roze_beauty/js/pagination.js"></script>
 <script src="/roze_beauty/js/get_call.js"></script>
 <script src="/roze_beauty/js/sure_reserv.js"></script>
 <script src="/roze_beauty/js/modal.js"></script>



</body>

</html>