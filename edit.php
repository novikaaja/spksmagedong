<?php

include '../includes/auth_check.php';
include '../config/database.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query(
        $koneksi,
        "SELECT * FROM responden WHERE id='$id'"
    )
);

if(isset($_POST['update'])){
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $cost_user = floatval($_POST['cost_user']);
    $cost_grading = floatval($_POST['cost_grading']);
    $cost_feature = floatval($_POST['cost_feature']);
    $user_grading = floatval($_POST['user_grading']);
    $user_feature = floatval($_POST['user_feature']);
    $grading_feature = floatval($_POST['grading_feature']);

    mysqli_query(
        $koneksi,
        "UPDATE responden SET
        nama='$nama',
        cost_user='$cost_user',
        cost_grading='$cost_grading',
        cost_feature='$cost_feature',
        user_grading='$user_grading',
        user_feature='$user_feature',
        grading_feature='$grading_feature'
        WHERE id='$id'"
    );

    header("Location:index.php");
    exit;
}

include '../includes/header.php';
include '../includes/sidebar.php';

?>

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="content p-6 md:p-8 bg-gray-50 min-h-screen w-full max-w-full space-y-8">
    <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-lg">
        
        <div class="border-b pb-6 mb-8">
            <h1 class="text-3xl font-black text-[#e21c80] flex items-center gap-3">
                <i class="fa-solid fa-user-pen"></i> Edit Responden
            </h1>
            <p class="text-sm text-gray-400 mt-2">Ubah nama responden atau sesuaikan kembali nilai matriks perbandingan berpasangan yang diisi.</p>
        </div>
        
        <form method="POST" class="space-y-10">
            <div class="space-y-3">
                <label class="block text-base font-extrabold text-gray-800 tracking-wide">Nama Responden</label>
                <input type="text" name="nama" value="<?= $data['nama']; ?>" required placeholder="Masukkan nama responden" class="w-full p-4 border-2 border-gray-300 rounded-xl text-base font-normal focus:outline-none focus:ring-2 focus:ring-[#e21c80] transition-all shadow-sm bg-white text-gray-800">
            </div>

            <div class="border-t border-gray-200 pt-8 space-y-6">
                <div>
                    <h3 class="text-lg font-black text-pink-600 uppercase tracking-wider">Nilai Kuisioner Perbandingan</h3>
                    <p class="text-sm text-gray-400 mt-1">Masukkan angka skala Saaty (AHP) hasil penilaian responden pada kolom nilai di bawah ini:</p>
                </div>
                
                <div class="overflow-x-auto rounded-2xl border-2 border-gray-200 shadow-md bg-white w-full">
                    <table class="w-full text-base text-left border-collapse table-auto">
                        <thead>
                            <tr class="bg-gray-800 text-white font-black text-sm uppercase tracking-wider">
                                <th class="p-5 pl-8" style="width: 30%;">Kriteria Utama</th>
                                <th class="p-5 text-center" style="width: 10%;">Arah</th>
                                <th class="p-5" style="width: 30%;">Kriteria Pembanding</th>
                                <th class="p-5 pl-8" style="width: 30%;">Nilai Input (Desimal)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-2 divide-gray-100 font-normal text-gray-700">
                            
                            <tr class="hover:bg-pink-50/10 transition-colors">
                                <td class="p-5 pl-8 font-bold text-gray-800">Cost</td>
                                <td class="p-5 text-center text-gray-400"><i class="fa-solid fa-right-left text-xs bg-gray-100 p-2.5 rounded-full"></i></td>
                                <td class="p-5 font-bold text-gray-800">User</td>
                                <td class="p-5 pl-8">
                                    <input type="number" step="0.001" name="cost_user" value="<?= $data['cost_user']; ?>" required class="w-full max-w-xs p-3 border-2 border-gray-300 rounded-xl text-sm font-normal text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#e21c80]">
                                </td>
                            </tr>

                            <tr class="hover:bg-pink-50/10 transition-colors">
                                <td class="p-5 pl-8 font-bold text-gray-800">Cost</td>
                                <td class="p-5 text-center text-gray-400"><i class="fa-solid fa-right-left text-xs bg-gray-100 p-2.5 rounded-full"></i></td>
                                <td class="p-5 font-bold text-gray-800">Grading</td>
                                <td class="p-5 pl-8">
                                    <input type="number" step="0.001" name="cost_grading" value="<?= $data['cost_grading']; ?>" required class="w-full max-w-xs p-3 border-2 border-gray-300 rounded-xl text-sm font-normal text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#e21c80]">
                                </td>
                            </tr>

                            <tr class="hover:bg-pink-50/10 transition-colors">
                                <td class="p-5 pl-8 font-bold text-gray-800">Cost</td>
                                <td class="p-5 text-center text-gray-400"><i class="fa-solid fa-right-left text-xs bg-gray-100 p-2.5 rounded-full"></i></td>
                                <td class="p-5 font-bold text-gray-800">Feature</td>
                                <td class="p-5 pl-8">
                                    <input type="number" step="0.001" name="cost_feature" value="<?= $data['cost_feature']; ?>" required class="w-full max-w-xs p-3 border-2 border-gray-300 rounded-xl text-sm font-normal text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#e21c80]">
                                </td>
                            </tr>

                            <tr class="hover:bg-pink-50/10 transition-colors">
                                <td class="p-5 pl-8 font-bold text-gray-800">User</td>
                                <td class="p-5 text-center text-gray-400"><i class="fa-solid fa-right-left text-xs bg-gray-100 p-2.5 rounded-full"></i></td>
                                <td class="p-5 font-bold text-gray-800">Grading</td>
                                <td class="p-5 pl-8">
                                    <input type="number" step="0.001" name="user_grading" value="<?= $data['user_grading']; ?>" required class="w-full max-w-xs p-3 border-2 border-gray-300 rounded-xl text-sm font-normal text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#e21c80]">
                                </td>
                            </tr>

                            <tr class="hover:bg-pink-50/10 transition-colors">
                                <td class="p-5 pl-8 font-bold text-gray-800">User</td>
                                <td class="p-5 text-center text-gray-400"><i class="fa-solid fa-right-left text-xs bg-gray-100 p-2.5 rounded-full"></i></td>
                                <td class="p-5 font-bold text-gray-800">Feature</td>
                                <td class="p-5 pl-8">
                                    <input type="number" step="0.001" name="user_feature" value="<?= $data['user_feature']; ?>" required class="w-full max-w-xs p-3 border-2 border-gray-300 rounded-xl text-sm font-normal text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#e21c80]">
                                </td>
                            </tr>

                            <tr class="hover:bg-pink-50/10 transition-colors">
                                <td class="p-5 pl-8 font-bold text-gray-800">Grading</td>
                                <td class="p-5 text-center text-gray-400"><i class="fa-solid fa-right-left text-xs bg-gray-100 p-2.5 rounded-full"></i></td>
                                <td class="p-5 font-bold text-gray-800">Feature</td>
                                <td class="p-5 pl-8">
                                    <input type="number" step="0.001" name="grading_feature" value="<?= $data['grading_feature']; ?>" required class="w-full max-w-xs p-3 border-2 border-gray-300 rounded-xl text-sm font-normal text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#e21c80]">
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>
            </div>

            <div class="flex justify-end items-center gap-4 pt-8 border-t-2 border-gray-100">
                <a href="index.php" class="px-6 py-3.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-sm font-black transition-all border shadow-sm">
                    Kembali
                </a>
                <button type="submit" name="update" class="px-7 py-3.5 bg-[#e21c80] text-white rounded-xl text-sm font-black shadow-lg hover:bg-pink-700 hover:scale-[1.01] active:scale-[0.99] transition-all flex items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-floppy-disk"></i> Update Data Responden
                </button>
            </div>
        </form>
    </div>
</div>

<?php
include '../includes/footer.php';
?>