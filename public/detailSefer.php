<?php

$search_results = $search_results ?? [];
$search_error = $search_error ?? null;
$kalkis = $_GET['kalkis'] ?? 'Bilinmeyen';
$varis = $_GET['varis'] ?? 'Bilinmeyen';
$tarih = $_GET['tarih'] ?? date('Y-m-d');


$is_logged_in = isset($_SESSION['user_id']); 
$user_name = $_SESSION['user_name'] ?? 'Misafir';
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Arama Sonuçları: <?= htmlspecialchars($kalkis) ?> &rarr; <?= htmlspecialchars($varis) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .trip-item:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
            transform: translateY(-2px);
            transition: all 0.2s;
        }
    </style>
</head>

<body>
    <main class="container mt-5">

        <h2 class="mb-2">
            <i class="bi bi-search text-primary"></i> 
            Sefer Sonuçları
        </h2>
        <p class="text-muted fs-5 mb-4">
            <?= htmlspecialchars($kalkis) ?> &rarr; <?= htmlspecialchars($varis) ?> İçin, 
            <span class="fw-bold text-success"><?= date('d.m.Y', strtotime($tarih)) ?></span> Tarihli Seferler
        </p>
        <hr>

        <?php if ($search_error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($search_error) ?></div>
        <?php endif; ?>

        <?php if (empty($search_results)): ?>
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle-fill"></i> Seçilen kriterlere uygun hiçbir sefer bulunamadı.
            </div>
        <?php else: ?>
            
            <div class="row row-cols-1 g-3">
                
                <?php foreach ($search_results as $trip): ?>
                    <div class="col">
                        <div class="card trip-item shadow-sm">
                            <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center p-3 p-md-4">
                                
                                <div class="col-md-5 mb-3 mb-md-0">
                                    <span class="badge bg-secondary mb-1"><?= htmlspecialchars($trip['name'] ?? 'Bilinmiyor') ?></span>
                                    <h5 class="mb-1 fw-bold">
                                        <?= htmlspecialchars(date('H:i', strtotime($trip['arrival_time'] ?? ''))) ?> Kalkış
                                        
                                    </h5>
                                    <small class="text-muted">
                                        <?= htmlspecialchars($trip['departure_city'] ?? 'N/A') ?> &rarr; <?= htmlspecialchars($trip['destination_city'] ?? 'N/A') ?>
                                    </small>
                                </div>
                                
                                <div class="col-md-3 text-md-center mb-3 mb-md-0">
                                    <div class="fw-semibold"><?= htmlspecialchars(date('H:i', strtotime($trip['arrival_time'] ?? ''))) ?> Saat</div>
                                    <small class="text-success"><i class="bi bi-wifi"></i> Wi-Fi Mevcut</small>
                                </div>
                                
                                <div class="col-md-3 text-end">
                                    <div class="fs-3 fw-bold text-danger mb-1"><?= number_format($trip['price'] ?? 0, 2) ?> TL</div>
                                    
                                    <a href="/bilet/al?id=<?= htmlspecialchars($trip['id']) ?>" class="btn btn-success btn-lg w-100">
                                        Bilet Al
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        
        <div class="mt-5 text-center">
             <a href="/" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Yeni Arama Yap</a>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>