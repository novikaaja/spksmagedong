<?php

include '../includes/auth_check.php';
include '../config/database.php'; // Pastikan koneksi disertakan untuk berjaga-jaga
include '../includes/header.php';
include '../includes/sidebar.php';

?>

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="content p-6 md:p-8 bg-gray-50 min-h-screen w-full max-w-full space-y-8">

    <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-md">
        <h1 class="text-3xl font-black text-[#e21c80] flex items-center gap-3">
            <i class="fa-solid fa-folder-tree"></i> Matriks Alternatif
        </h1>
        <p class="text-sm text-gray-400 mt-1.5 font-medium">Matriks nilai perbandingan berpasangan antar aplikasi LMS/Alternatif berdasarkan bobot kriteria tertentu.</p>
    </div>
    <br>
    <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-md">
        <div class="overflow-x-auto rounded-2xl border-2 border-gray-200 bg-white w-full">
            <table class="w-full text-base text-center border-collapse table-auto">
                <thead>
                    <tr class="bg-gray-800 text-white font-black text-xs uppercase tracking-wider">
                        <th class="p-5 text-left pl-8" style="width: 20%;">Alternatif</th>
                        <th class="p-5" style="width: 15%;">Moodle (A1)</th>
                        <th class="p-5" style="width: 15%;">A-Tutor (A2)</th>
                        <th class="p-5" style="width: 15%;">Dokeos (A3)</th>
                        <th class="p-5 bg-gray-900/20" style="width: 15%;">Jumlah</th>
                        <th class="p-5 bg-pink-600 text-white" style="width: 20%;">Prioritas</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-gray-100 font-normal text-gray-600">

                    <tr class="hover:bg-pink-50/10 transition-colors">
                        <td class="p-5 text-left pl-8 font-extrabold text-gray-900 bg-gray-50/50">Moodle <span class="text-[#e21c80] font-black ml-1">[A1]</span></td>
                        <td class="p-5 text-gray-400 font-normal bg-gray-50/30">1</td>
                        <td class="p-5 text-gray-900 font-normal">3</td>
                        <td class="p-5 text-gray-900 font-normal">5</td>
                        <td class="p-5 text-gray-900 font-normal bg-gray-50/30">9</td>
                        <td class="p-5 text-pink-600 font-black text-base bg-pink-50/20">0.633</td>
                    </tr>

                    <tr class="hover:bg-pink-50/10 transition-colors">
                        <td class="p-5 text-left pl-8 font-extrabold text-gray-900 bg-gray-50/50">A-Tutor <span class="text-[#e21c80] font-black ml-1">[A2]</span></td>
                        <td class="p-5 text-gray-900 font-normal">0.333</td>
                        <td class="p-5 text-gray-400 font-normal bg-gray-50/30">1</td>
                        <td class="p-5 text-gray-900 font-normal">3</td>
                        <td class="p-5 text-gray-900 font-normal bg-gray-50/30">4.333</td>
                        <td class="p-5 text-pink-600 font-black text-base bg-pink-50/20">0.260</td>
                    </tr>

                    <tr class="hover:bg-pink-50/10 transition-colors">
                        <td class="p-5 text-left pl-8 font-extrabold text-gray-900 bg-gray-50/50">Dokeos <span class="text-[#e21c80] font-black ml-1">[A3]</span></td>
                        <td class="p-5 text-gray-900 font-normal">0.200</td>
                        <td class="p-5 text-gray-900 font-normal">0.333</td>
                        <td class="p-5 text-gray-400 font-normal bg-gray-50/30">1</td>
                        <td class="p-5 text-gray-900 font-normal bg-gray-50/30">1.533</td>
                        <td class="p-5 text-pink-600 font-black text-base bg-pink-50/20">0.106</td>
                    </tr>

                </tbody>
            </table>
        </div>
    </div>

</div>

<?php
include '../includes/footer.php';
?>