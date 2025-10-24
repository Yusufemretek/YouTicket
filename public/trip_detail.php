<?php


$trip_details = $trip_details ?? null;

$booked_seats = $booked_seats ?? []; 

$user_booked_seats = $user_booked_seats ?? []; 

if (empty($trip_details)) {
    http_response_code(404);
    echo "Sefer bulunamadı veya detaylar yüklenemedi.";
    exit;
}


$max_capacity = 30; 

function get_seat_status($seat_number, $booked, $user_booked) {
    if (in_array((int)$seat_number, $user_booked)) {
        return 'user-booked'; 
    }
    if (in_array((int)$seat_number, $booked)) {
        return 'booked'; 
    }
    return 'available'; 
}


?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sefer Detayları: <?= htmlspecialchars($trip_details['departure_city'] ?? 'Bilinmeyen') ?> - <?= htmlspecialchars($trip_details['arrival_city'] ?? 'Bilinmeyen') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .seat-map {
           
            display: grid;
            grid-template-columns: 1fr 0.2fr 1fr 1fr; 
            gap: 10px;
            max-width: 350px; 
            margin: 0 auto;
            border: 1px solid #ccc;
            padding: 15px;
            border-radius: 8px;
        }
        .seat, .seat-fixed {
            width: 50px;
            height: 50px;
            line-height: 50px;
            text-align: center;
            border-radius: 5px;
            font-weight: bold;
            border: 1px solid #ccc;
        }
        .seat {
            cursor: pointer;
        }
        .seat.available {
            background-color: #28a745; 
            color: white;
        }
        .seat.booked {
            background-color: #dc3545; 
            color: white;
            cursor: not-allowed;
            opacity: 0.8;
        }
        .seat.user-booked {
            background-color: #ffc107; 
            color: #343a40;
            cursor: not-allowed;
            border: 2px solid #000;
        }
        .seat.selected {
            background-color: #007bff;
        }
        .seat-fixed {
            background-color: transparent !important;
            border: none !important;
            color: #495057;
            font-size: 0.8rem;
        }
        .koridor-bosluk {
            
            visibility: hidden;
        }
    </style>
</head>

<body class="bg-light">
    <div class="container mt-5">
        <div class="row">
            <div class="col-12 mb-4">
                <a href="/" class="btn btn-sm btn-secondary"><i class="bi bi-arrow-left"></i> Geri Dön</a>
            </div>
        </div>
        
        <h1 class="mb-4">Sefer Detayları ve Koltuk Seçimi</h1>

        <div class="row">
            
            <div class="col-md-5">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <?= htmlspecialchars($trip_details['departure_city'] ?? '') ?> 
                            <i class="bi bi-arrow-right-short"></i> 
                            <?= htmlspecialchars($trip_details['destination_city'] ?? '') ?>
                        </h4>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>Firma:</strong> 
                            <span><?= htmlspecialchars($trip_details['company_name'] ?? 'Bilinmiyor') ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>Tarih:</strong> 
                            <span><?= date('d/m/Y', strtotime($trip_details['arrival_time'] ?? '')) ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>Kalkış Saati:</strong> 
                            <span class="fw-bold text-success"><?= date('H:i', strtotime($trip_details['arrival_time'] ?? '')) ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between bg-warning bg-opacity-10">
                            <strong>Fiyat:</strong> 
                            <span class="fw-bold fs-5 text-danger"><?= number_format($trip_details['price'] ?? 0, 2) ?> TL</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5>Koltuk Seçimi (2+1 Düzen)</h5>
                        <small class="text-muted">Yeşil: Boş, Kırmızı: Başkasına Ait, Sarı: **Size Ait**</small>
                    </div>
                    <div class="card-body text-center">
                        <form id="purchaseForm" method="POST" action="/bilet/onayla"> 
                            
                            <?php if (isset($_GET['error'])): ?>
                                <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                                    <?= htmlspecialchars($_GET['error']) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Kapat"></button>
                                </div>
                            <?php endif; ?>
                            
                            <input type="hidden" name="trip_id" value="<?= htmlspecialchars($trip_details['id'] ?? '') ?>">
                            <input type="hidden" name="selected_seats" id="selectedSeatsInput">
                            
                            <div class="mb-4 text-start">
                                <label for="coupon_code" class="form-label fw-bold">Kupon Kodu (Opsiyonel)</label>
                                <div class="input-group">
                                    <input type="text" name="code" id="code" class="form-control" placeholder="KUPON GİRİNİZ">
                                    </div>
                                <small id="discount_info" class="text-secondary mt-1 d-block">
                                    Kupon indirimleri ödeme onayı sırasında uygulanır.
                                </small>
                            </div>
                            <div class="seat-map mb-4">
                                
                                <div class="seat-fixed">Şoför</div>
                                <div class="koridor-bosluk"></div> 
                                <div class="seat-fixed">KAPI</div>
                                <div class="seat-fixed"></div> 
                                
                                <?php 
                                    $i = 1;
                                    while ($i <= $max_capacity): 
                                        
                                       
                                        $status_class = get_seat_status($i, $booked_seats, $user_booked_seats);
                                        $is_selectable = $status_class === 'available' ? '' : 'disabled';
                                        
                                        echo '<div class="seat ' . $status_class . '" data-seat-number="' . $i . '" ' . $is_selectable . '>' . $i++ . '</div>';
                                        
                                       
                                        echo '<div class="koridor-bosluk"></div>';
                                        
                                        
                                        $status_class = get_seat_status($i, $booked_seats, $user_booked_seats);
                                        $is_selectable = $status_class === 'available' ? '' : 'disabled';
                                        echo '<div class="seat ' . $status_class . '" data-seat-number="' . $i . '" ' . $is_selectable . '>' . $i++ . '</div>';
                                        
                                        
                                        if ($i <= $max_capacity) {
                                            $status_class = get_seat_status($i, $booked_seats, $user_booked_seats);
                                            $is_selectable = $status_class === 'available' ? '' : 'disabled';
                                            echo '<div class="seat ' . $status_class . '" data-seat-number="' . $i . '" ' . $is_selectable . '>' . $i++ . '</div>';
                                        } else {
                                            echo '<div class="seat-fixed"></div>'; 
                                        }
                                        
                                    endwhile;
                                ?>
                            </div>
                            
                            <p class="mt-3">Seçilen Koltuklar: <span id="selectedSeatsDisplay" class="fw-bold text-primary">Yok</span></p>

                            <button type="submit" id="purchaseButton" class="btn btn-success btn-lg w-100 mt-3" disabled>
                                Seçilen Koltukları Satın Al (0 TL)
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            const allSeats = document.querySelectorAll('.seat'); 
            const selectedSeatsInput = document.getElementById('selectedSeatsInput');
            const selectedSeatsDisplay = document.getElementById('selectedSeatsDisplay');
            const purchaseButton = document.getElementById('purchaseButton');
            
            const seatPrice = parseFloat('<?= $trip_details['price'] ?? 0 ?>'); 
            let selectedSeats = [];

            function updateDisplay() {
                selectedSeatsDisplay.textContent = selectedSeats.length > 0 ? selectedSeats.join(', ') : 'Yok';
                const subTotal = selectedSeats.length * seatPrice;
                
                
                purchaseButton.textContent = `Seçilen Koltukları Satın Al (${subTotal.toFixed(2)} TL)`;
                purchaseButton.disabled = selectedSeats.length === 0;
                selectedSeatsInput.value = selectedSeats.join(',');
            }
            
           
            allSeats.forEach(seat => {
                if (seat.classList.contains('available')) {
                    seat.addEventListener('click', function() {
                        const seatNumber = this.getAttribute('data-seat-number');
                        const index = selectedSeats.indexOf(seatNumber);

                        if (index > -1) {
                            selectedSeats.splice(index, 1);
                            this.classList.remove('selected');
                        } else {
                            selectedSeats.push(seatNumber);
                            this.classList.add('selected');
                        }
                        selectedSeats.sort((a, b) => a - b); 
                        updateDisplay();
                    });
                }
            });

            updateDisplay(); 
        });
    </script>
</body>
</html>