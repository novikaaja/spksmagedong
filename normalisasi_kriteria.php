<?php

include '../includes/auth_check.php';
include '../config/database.php';

include '../includes/header.php';
include '../includes/sidebar.php';

$data = mysqli_query(
    $koneksi,
    "SELECT * FROM responden"
);

$total = mysqli_num_rows($data);

$cost_user = 0;
$cost_grading = 0;
$cost_feature = 0;

$user_grading = 0;
$user_feature = 0;

$grading_feature = 0;

while($r = mysqli_fetch_assoc($data)){
    $cost_user += $r['cost_user'];
    $cost_grading += $r['cost_grading'];
    $cost_feature += $r['cost_feature'];

    $user_grading += $r['user_grading'];
    $user_feature += $r['user_feature'];

    $grading_feature += $r['grading_feature'];
}

$total_div = $total > 0 ? $total : 1;

$cu = $cost_user / $total_div;
$cg = $cost_grading / $total_div;
$cf = $cost_feature / $total_div;

$ug = $user_grading / $total_div;
$uf = $user_feature / $total_div;

$gf = $grading_feature / $total_div;

$matriks = [
    [1, $cu, $cg, $cf],
    [1/$cu, 1, $ug, $uf],
    [1/$cg, 1/$ug, 1, $gf],
    [1/$cf, 1/$uf, 1/$gf, 1]
];

$col1 = $matriks[0][0] + $matriks[1][0] + $matriks[2][0] + $matriks[3][0];
$col2 = $matriks[0][1] + $matriks[1][1] + $matriks[2][1] + $matriks[3][1];
$col3 = $matriks[0][2] + $matriks[1][2] + $matriks[2][2] + $matriks[3][2];
$col4 = $matriks[0][3] + $matriks[1][3] + $matriks[2][3] + $matriks[3][3];

$normal = [];
for($i=0;$i<4;$i++){
    $normal[$i][0] = $matriks[$i][0] / ($col1 > 0 ? $col1 : 1);
    $normal[$i][1] = $matriks[$i][1] / ($col2 > 0 ? $col2 : 1);
    $normal[$i][2] = $matriks[$i][2] / ($col3 > 0 ? $col3 : 1);
    $normal[$i][3] = $matriks[$i][3] / ($col4 > 0 ? $col4 : 1);
}

$bobot = [];
for($i=0;$i<4;$i++){
    $bobot[$i] = ($normal[$i][0] + $normal[$i][1] + $normal[$i][2] + $normal[$i][3]) / 4;
}

$nama = ['Cost', 'User', 'Grading', 'Feature'];
$kode_c = ['C1', 'C2', 'C3', 'C4'];

?>

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="content p-6 md:p-8 bg-gray-50 min-h-screen w-full max-w-full space-y-8">

    <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-md">
        <h1 class="text-3xl font-black text-[#e21c80] flex items-center gap-3">
            <i class="fa-solid fa-chart-bar"></i> Normalisasi Kriteria
        </h1>
        <p class="text-sm text-gray-400 mt-1.5 font-medium">Hasil perhitungan nilai bobot prioritas kriteria akhir yang di-normalisasi menggunakan metode pembagian jumlah kolom.</p>
    </div>
    <br>
    <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-md">
        <div class="overflow-x-auto rounded-2xl border-2 border-gray-200 bg-white w-full">
            <table class="w-full text-base text-center border-collapse table-auto">
                <thead>
                    <tr class="bg-gray-800 text-white font-black text-xs uppercase tracking-wider">
                        <th class="p-5 text-left pl-8" style="width: 18%;">Kriteria</th>
                        <th class="p-5" style="width: 15%;">Cost (C1)</th>
                        <th class="p-5" style="width: 15%;">User (C2)</th>
                        <th class="p-5" style="width: 15%;">Grading (C3)</th>
                        <th class="p-5" style="width: 15%;">Feature (C4)</th>
                        <th class="p-5 bg-pink-600 text-white" style="width: 22%;">Bobot Prioritas</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-gray-100 font-normal text-gray-600">

                    <?php for($i=0;$i<4;$i++){ ?>
                        <tr class="hover:bg-pink-50/10 transition-colors">
                            <td class="p-5 text-left pl-8 font-extrabold text-gray-900 bg-gray-50/50">
                                <?= $nama[$i]; ?> <span class="text-[#e21c80] font-black ml-1">[<?= $kode_c[$i]; ?>]</span>
                            </td>
                            <td class="p-5 text-gray-900 font-normal"><?= round($normal[$i][0],4); ?></td>
                            <td class="p-5 text-gray-900 font-normal"><?= round($normal[$i][1],4); ?></td>
                            <td class="p-5 text-gray-900 font-normal"><?= round($normal[$i][2],4); ?></td>
                            <td class="p-5 text-gray-900 font-normal"><?= round($normal[$i][3],4); ?></td>
                            <td class="p-5 text-pink-600 font-black text-base bg-pink-50/20"><?= round($bobot[$i],4); ?></td>
                        </tr>
                    <?php } ?>

                </tbody>
            </table>
        </div>
    </div>

</div>

<?php
include '../includes/footer.php';
?>