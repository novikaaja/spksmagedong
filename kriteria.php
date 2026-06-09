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

$cost_user_avg = $cost_user / $total_div;
$cost_grading_avg = $cost_grading / $total_div;
$cost_feature_avg = $cost_feature / $total_div;

$user_grading_avg = $user_grading / $total_div;
$user_feature_avg = $user_feature / $total_div;

$grading_feature_avg = $grading_feature / $total_div;

?>

<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="content p-6 md:p-8 bg-gray-50 min-h-screen w-full max-w-full space-y-8">

    <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-md">
        <h1 class="text-3xl font-black text-[#e21c80] flex items-center gap-3">
            <i class="fa-solid fa-table-cells"></i> Matriks Kriteria AHP
        </h1>
        <p class="text-sm text-gray-400 mt-1.5 font-medium">Nilai rata-rata matriks perbandingan berpasangan antar kriteria utama yang dikompilasi dari seluruh responden.</p>
    </div>
    <br>
    <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-md">
        <div class="overflow-x-auto rounded-2xl border-2 border-gray-200 bg-white w-full">
            <table class="w-full text-base text-center border-collapse table-auto">
                <thead>
                    <tr class="bg-gray-800 text-white font-black text-xs uppercase tracking-wider">
                        <th class="p-5 text-left pl-8" style="width: 20%;">Kriteria</th>
                        <th class="p-5" style="width: 20%;">Cost (C1)</th>
                        <th class="p-5" style="width: 20%;">User (C2)</th>
                        <th class="p-5" style="width: 20%;">Grading (C3)</th>
                        <th class="p-5" style="width: 20%;">Feature (C4)</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-gray-100 font-normal text-gray-600">

                    <tr class="hover:bg-pink-50/10 transition-colors">
                        <td class="p-5 text-left pl-8 font-extrabold text-gray-900 bg-gray-50/50">Cost <span class="text-[#e21c80] font-black ml-1">[C1]</span></td>
                        <td class="p-5 text-gray-400 font-normal bg-pink-50/5">1</td>
                        <td class="p-5 text-gray-900 font-normal"><?= round($cost_user_avg,3); ?></td>
                        <td class="p-5 text-gray-900 font-normal"><?= round($cost_grading_avg,3); ?></td>
                        <td class="p-5 text-gray-900 font-normal"><?= round($cost_feature_avg,3); ?></td>
                    </tr>

                    <tr class="hover:bg-pink-50/10 transition-colors">
                        <td class="p-5 text-left pl-8 font-extrabold text-gray-900 bg-gray-50/50">User <span class="text-[#e21c80] font-black ml-1">[C2]</span></td>
                        <td class="p-5 text-gray-900 font-normal"><?= round(1/$cost_user_avg,3); ?></td>
                        <td class="p-5 text-gray-400 font-normal bg-pink-50/5">1</td>
                        <td class="p-5 text-gray-900 font-normal"><?= round($user_grading_avg,3); ?></td>
                        <td class="p-5 text-gray-900 font-normal"><?= round($user_feature_avg,3); ?></td>
                    </tr>

                    <tr class="hover:bg-pink-50/10 transition-colors">
                        <td class="p-5 text-left pl-8 font-extrabold text-gray-900 bg-gray-50/50">Grading <span class="text-[#e21c80] font-black ml-1">[C3]</span></td>
                        <td class="p-5 text-gray-900 font-normal"><?= round(1/$cost_grading_avg,3); ?></td>
                        <td class="p-5 text-gray-900 font-normal"><?= round(1/$user_grading_avg,3); ?></td>
                        <td class="p-5 text-gray-400 font-normal bg-pink-50/5">1</td>
                        <td class="p-5 text-gray-900 font-normal"><?= round($grading_feature_avg,3); ?></td>
                    </tr>

                    <tr class="hover:bg-pink-50/10 transition-colors">
                        <td class="p-5 text-left pl-8 font-extrabold text-gray-900 bg-gray-50/50">Feature <span class="text-[#e21c80] font-black ml-1">[C4]</span></td>
                        <td class="p-5 text-gray-900 font-normal"><?= round(1/$cost_feature_avg,3); ?></td>
                        <td class="p-5 text-gray-900 font-normal"><?= round(1/$user_feature_avg,3); ?></td>
                        <td class="p-5 text-gray-900 font-normal"><?= round(1/$grading_feature_avg,3); ?></td>
                        <td class="p-5 text-gray-400 font-normal bg-pink-50/5">1</td>
                    </tr>

                </tbody>
            </table>
        </div>
    </div>

</div>

<?php
include '../includes/footer.php';
?>