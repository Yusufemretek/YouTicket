<?php


$user_data = $user_data ?? [];
$add_money_message = $add_money_message ?? null;
$add_money_error = $add_money_error ?? null;
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bakiye Yükle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">
    
    <main class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <a href="/profile" class="btn btn-sm btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Profile Dön</a>
                <h1 class="mb-4">Bakiye Yükleme</h1>

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Mevcut Bakiyeniz</h5>
                    </div>
                    <div class="card-body text-center">
                        <p class="display-4 fw-bold text-success">
                            <?= number_format($user_data['balance'] ?? 0, 2) ?> TL
                        </p>
                    </div>
                </div>
                
                <?php if ($add_money_message): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($add_money_message) ?></div>
                <?php endif; ?>
                <?php if ($add_money_error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($add_money_error) ?></div>
                <?php endif; ?>

                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5>Kredi Kartı ile Yükleme (Simülasyon)</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="add-money">

                            <div class="mb-3">
                                <label for="balance" class="form-label">Yüklenecek Miktar (TL)</label>
                                <input type="number" id="balance" name="balance" class="form-control form-control-lg" min="1" max="5000" required>
                                <div class="form-text">Maksimum tek seferlik yükleme 5000 TL'dir.</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="card_number" class="form-label">Kart Numarası</label>
                                <div class="input-group">
                                    <input type="text" id="card_number" name="card_number" class="form-control form-control-lg" placeholder="XXXX XXXX XXXX XXXX" required maxlength="19">
                                    <span class="input-group-text" id="card_type_display">
                                        <i class="bi bi-credit-card-fill"></i> Kart Tipi
                                    </span>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="expiry" class="form-label">Son Kullanma Tarihi (AA/YY)</label>
                                    <input type="text" id="expiry" class="form-control" placeholder="AA/YY" required maxlength="5">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="cvv" class="form-label">CVV</label>
                                    <input type="text" id="cvv" class="form-control" required maxlength="4">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success btn-lg w-100"><i class="bi bi-wallet2"></i> Bakiyeye Yükle</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cardNumberInput = document.getElementById('card_number');
            const cardTypeDisplay = document.getElementById('card_type_display');

            
            function detectCardType(number) {
                
                if (/^4[0-9]{12}(?:[0-9]{3})?$/.test(number)) {
                    return { type: 'Visa', icon: 'bi-credit-card-2-front-fill', color: 'primary' };
                }
                
                if (/^5[1-5][0-9]{14}|^(222[1-9]|2[3-6]\d{2}|27[0-1]\d|2720)[0-9]{12}$/.test(number)) {
                    return { type: 'Mastercard', icon: 'bi-credit-card-fill', color: 'warning' };
                }
                return { type: 'Bilinmiyor', icon: 'bi-credit-card', color: 'secondary' };
            }

            cardNumberInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\s/g, ''); 
                let formattedValue = value.replace(/(\d{4})/g, '$1 ').trim(); 
                e.target.value = formattedValue;
                
                const rawNumber = value.substring(0, 16); 
                const cardInfo = detectCardType(rawNumber);

                
                cardTypeDisplay.className = `input-group-text text-${cardInfo.color}`;
                cardTypeDisplay.innerHTML = `<i class="bi ${cardInfo.icon} me-1"></i> ${cardInfo.type}`;
            });
            
            
            cardTypeDisplay.className = `input-group-text text-secondary`;
            cardTypeDisplay.innerHTML = `<i class="bi bi-credit-card me-1"></i> Kart Tipi`;
        });
    </script>
</body>
</html>