<?php
session_start(); // Gunakan session untuk melacak pengunjung

$stats_file = 'visitor_stats.json';
$today = date('Y-m-d');

// Jika file belum ada, buat default data
if (!file_exists($stats_file)) {
    $stats = [
        'last_date' => $today,
        'visits_today' => 0,
        'total_visits' => 0
    ];
} else {
    $stats = json_decode(file_get_contents($stats_file), true);

    // Reset hitungan harian jika hari berganti
    if ($stats['last_date'] != $today) {
        $stats['last_date'] = $today;
        $stats['visits_today'] = 0;
    }
}

// 🔒 Cek apakah pengunjung ini sudah dihitung hari ini
if (!isset($_SESSION['visited_today']) || $_SESSION['visited_today'] != $today) {
    $stats['visits_today'] += 1;
    $stats['total_visits'] += 1;

    // Tandai bahwa pengunjung ini sudah dihitung hari ini
    $_SESSION['visited_today'] = $today;

    // Simpan perubahan ke file
    file_put_contents($stats_file, json_encode($stats));
}

// Kirimkan respons JSON
header('Content-Type: application/json');
echo json_encode([
    'visits_today' => $stats['visits_today'],
    'total_visits' => $stats['total_visits']
]);
?>
