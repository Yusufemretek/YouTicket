<?php


$tickets = $tickets ?? [];
$message = $message ?? ($_GET['message'] ?? null);
$last_ticket_id = $_GET['last_ticket_id'] ?? null; 



?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Biletlerim</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .highlight-seat {
            
            background-color: #ffc107; 
            color: #343a40; 
            padding: 2px 8px;
            border-radius: 4px;
            font-weight: bold;
            display: inline-block;
        }
    </style>
</head>
<body class="bg-light">
    
    <main class="container mt-5">
        <a href="/profile" class="btn btn-sm btn-secondary mb-4"><i class="bi bi-arrow-left"></i> Profile Dön</a>
        <h1 class="mb-4"><i class="bi bi-ticket-perforated-fill"></i> Biletlerim</h1>

        <?php if ($message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($message) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Kapat"></button>
            </div>
        <?php endif; ?>

        <?php if (empty($tickets)): ?>
            <div class="alert alert-info">Henüz satın alınmış biletiniz bulunmamaktadır.</div>
        <?php else: ?>
            
            <div class="list-group">
                <?php foreach ($tickets as $ticket): 
                    
                    $ticket_id = $ticket['ticket_id'] ?? $ticket['id'] ?? 0;
                    
                    
                    $is_last_purchase = (int)$ticket_id === (int)$last_ticket_id;

                   
                    $departure_time_str = $ticket['arrival_time'] ?? null; 
                    $can_cancel = false;
                    $kalan_saat = 0;
                    
                    $is_confirmed = ($ticket['status'] ?? 'confirmed') === 'confirmed';

                    if ($departure_time_str) {
                        $departure_timestamp = strtotime($departure_time_str);
                        $current_timestamp = time();
                        $kalan_saniye = $departure_timestamp - $current_timestamp;
                        $kalan_saat = $kalan_saniye / 3600; 
                        
                       
                        if ($kalan_saat > 4 && $is_confirmed) {
                            $can_cancel = true;
                        }
                    }
                    
                    $durum_class = $can_cancel ? 'btn-danger' : 'btn-secondary disabled';
                ?>
                    <div class="list-group-item list-group-item-action mb-3 shadow-sm rounded <?= $is_last_purchase ? 'border-warning border-3' : '' ?>">
                        <div class="d-flex justify-content-between align-items-center">
                            
                            <div>
                                <h5 class="mb-1 text-primary">
                                    <?= htmlspecialchars($ticket['departure_city'] ?? 'N/A') ?> &rarr; 
                                    <?= htmlspecialchars($ticket['destination_city'] ?? 'N/A') ?>
                                </h5>
                                <small class="text-muted">
                                    Firma: <?= htmlspecialchars($ticket['name'] ?? 'Bilinmiyor') ?> | 
                                    Kalkış: <?= date('d/m H:i', strtotime($ticket['arrival_time'] ?? '')) ?>
                                    
                                    <?php if (!$is_confirmed): ?>
                                        <span class="badge bg-danger ms-2">İPTAL EDİLDİ</span>
                                    <?php elseif ($kalan_saat > 0 && $kalan_saat <= 4): ?>
                                        <span class="text-danger fw-bold ms-2">(Kalkışa Az Kaldı: <?= floor($kalan_saat) ?> saat)</span>
                                    <?php endif; ?>
                                </small>
                            </div>
                            
                            <div class="text-end d-flex align-items-center">
                                <div class="me-3">
                                    <span class="d-block fs-5 fw-bold text-danger"><?= number_format($ticket['total_price'] ?? 0, 2) ?> TL</span>
                                    <span class="d-block small text-success">
                                        Koltuklar:
                                        <?php 
                                        if (!empty($ticket['seats'])):
                                            foreach ($ticket['seats'] as $seat):
                                                $vurgu_class = $is_last_purchase ? 'highlight-seat' : 'badge bg-primary';
                                        ?>
                                            <span class="<?= $vurgu_class ?>"><?= htmlspecialchars($seat) ?></span>
                                        <?php 
                                            endforeach;
                                        endif;
                                        ?>
                                    </span>
                                </div>

                                <form method="POST" action="/bilet/iptal" onsubmit="return confirm('Bu bileti iptal etmek istediğinizden emin misiniz? Toplam <?= number_format($ticket['total_price'] ?? 0, 2) ?> TL iade edilecektir.');">
                                    <input type="hidden" name="ticket_id" value="<?= htmlspecialchars($ticket_id) ?>"> 
                                    <button type="submit" 
                                            class="btn btn-sm <?= $durum_class ?>" 
                                            <?= $can_cancel ? '' : 'disabled' ?>
                                            title="<?= $can_cancel ? 'İptal edilebilir' : 'Kalkışa 4 saatten az kaldığı veya iptal edildiği için işlem yapılamaz.' ?>">
                                        <i class="bi bi-trash"></i> İptal Et
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>