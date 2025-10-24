
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yeni Kupon Ekle ve Listele</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .container { max-width: 900px; } 
    </style>
</head>
<body>

<div class="container">
    <h1 class="mb-4">Yeni Kupon Ekle</h1>
    
    <?php if (isset($message) && $message): ?>
        <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/company/coupons/add" class="mb-5"> 
        
        <div class="mb-3">
            <label for="code" class="form-label">Kupon Kodu (Örn: YAZ25)</label>
            <input type="text" id="code" name="code" class="form-control" required maxlength="50">
        </div>

        <div class="mb-3">
            <label for="discount" class="form-label">İndirim Oranı (%)</label>
            <input type="number" id="discount" name="discount" class="form-control" step="0.01" min="1" max="100" required>
        </div>

        <div class="mb-3">
            <label for="usage_limit" class="form-label">Kullanım Limiti (Toplam)</label>
            <input type="number" id="usage_limit" name="usage_limit" class="form-control" min="1" required>
        </div>  

        <div class="mb-3">
            <label for="expire_date" class="form-label">Son Kullanma Tarihi</label>
            <input type="date" id="expire_date" name="expire_date" class="form-control" required>
        </div>  
        
        <button class="btn btn-success" type="submit">Kuponu Kaydet</button>
        <a href="/company/dashboard" class="btn btn-secondary" style="margin-left: 10px;">İptal</a>
    </form>
    
    <hr>
    <h2 class="mb-3">Aktif Kuponlarım</h2>

    <?php if (isset($coupons) && !empty($coupons)): ?>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Kupon Kodu</th>
                    <th>İndirim (%)</th>
                    <th>Kullanım Limiti</th>
                    <th>Son Kullanma Tarihi</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($coupons as $coupon): ?>
                    <tr>
                        <td><?= htmlspecialchars($coupon['code']) ?></td>
                        <td><?= htmlspecialchars(number_format($coupon['discount'], 2)) ?></td>
                        <td><?= htmlspecialchars($coupon['usage_limit']) ?></td>
                        <td><?= htmlspecialchars($coupon['expire_date']) ?></td>
                        <td>
                            <a href="/company/coupons/update?code=<?= $coupon['code'] ?>" class="btn btn-sm btn-warning">Düzenle</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info" role="alert">
            Şirketinize ait aktif kupon bulunmamaktadır.
        </div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>