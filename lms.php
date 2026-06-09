<?php

include '../includes/auth_check.php';
include '../config/database.php';

include '../includes/header.php';
include '../includes/sidebar.php';

?>

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="content p-6 md:p-10 bg-gray-50 min-h-screen w-full max-w-full space-y-10">

   <div class="border-b border-gray-200 pb-6 text-center md:text-left">
        <h1 class="text-3xl font-black tracking-tight text-[#e21c80] flex flex-col md:flex-row items-center justify-center md:justify-start gap-3">
            <span class="text-4xl"><i class="fa-solid fa-graduation-cap"></i></span> Fitur Pembelajaran Online
        </h1>
        <p class="text-base text-gray-500 mt-2 font-normal">Silakan pilih ragam fitur aktivitas pembelajaran online di bawah ini.</p>
    </div>
    <br>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] flex flex-col items-center justify-between h-56 text-center transition-all hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] hover:-translate-y-1">
            <div class="space-y-2 w-full">
                <h3 class="text-2xl font-black text-gray-900 tracking-tight">SPADA</h3>
                <p class="text-sm text-gray-500 font-normal leading-relaxed">Akses modul pembelajaran dan materi digital kelas.</p>
            </div>
            <div class="w-full pt-4">
                <a href="spada_materi.php" class="block w-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm py-3 rounded-xl transition-all shadow-sm text-center no-underline cursor-pointer">
                    Buka
                </a>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] flex flex-col items-center justify-between h-56 text-center transition-all hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] hover:-translate-y-1">
            <div class="space-y-2 w-full">
                <h3 class="text-2xl font-black text-gray-900 tracking-tight">Forum</h3>
                <p class="text-sm text-gray-500 font-normal leading-relaxed">Ruang diskusi interaktif bersama guru dan siswa.</p>
            </div>
            <div class="w-full pt-4">
                <a href="forum_diskusi.php" class="block w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm py-3 rounded-xl transition-all shadow-sm text-center no-underline cursor-pointer">
                    Buka
                </a>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] flex flex-col items-center justify-between h-56 text-center transition-all hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] hover:-translate-y-1">
            <div class="space-y-2 w-full">
                <h3 class="text-2xl font-black text-gray-900 tracking-tight">Quiz</h3>
                <p class="text-sm text-gray-500 font-normal leading-relaxed">Evaluasi pemahaman dengan latihan soal online.</p>
            </div>
            <div class="w-full pt-4">
                <a href="quiz_list.php" class="block w-full bg-amber-500 hover:bg-amber-600 text-white font-bold text-sm py-3 rounded-xl transition-all shadow-sm text-center no-underline cursor-pointer">
                    Kerjakan
                </a>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] flex flex-col items-center justify-between h-56 text-center transition-all hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] hover:-translate-y-1">
            <div class="space-y-2 w-full">
                <h3 class="text-2xl font-black text-gray-900 tracking-tight">Tugas</h3>
                <p class="text-sm text-gray-500 font-normal leading-relaxed">Pengumpulan tugas dan pengecekan nilai berkala.</p>
            </div>
            <div class="w-full pt-4">
                <a href="tugas_grading.php" class="block w-full bg-rose-600 hover:bg-rose-700 text-white font-bold text-sm py-3 rounded-xl transition-all shadow-sm text-center no-underline cursor-pointer">
                    Masuk
                </a>
            </div>
        </div>

    </div>
</div>

<?php
include '../includes/footer.php';
?>