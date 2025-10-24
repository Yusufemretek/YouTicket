
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Sefer Düzenle - Yönetici Paneli</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>

        body { font-family: Arial, sans-serif; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
  
        .error { color: red; }
    </style>
</head>
<body>

    <h1>Sefer Düzenle (ID: <?= htmlspecialchars($trip_id ?? '') ?>)</h1>

    <?php if (isset($message) && $message): ?>
        <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($trip) && $trip): ?>
        <form method="POST" action="/company/trips/update">
            
            <input type="hidden" name="id" value="<?= htmlspecialchars($trip['id']) ?>">

            <div class="mb-3">
                <label for="departure_city" class="form-label">Kalkış Yeri</label>
                <input type="text" id="departure_city" name="departure_city" class="form-control" value="<?= htmlspecialchars($trip['departure_city']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="destination_city" class="form-label">Varış Yeri</label>
                <input type="text" id="destination_city" name="destination_city" class="form-control" value="<?= htmlspecialchars($trip['destination_city']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="arrival_time" class="form-label">Kalkış Tarih ve Saati:</label>
                <input type="datetime-local" id="arrival_time" name="arrival_time" class="form-control" value="<?= htmlspecialchars(str_replace(' ', 'T', $trip['arrival_time'])) ?>" required>
            </div>  

            <div class="mb-3">
                <label for="price" class="form-label">Bilet Fiyatı (TL):</label>
                <input type="number" id="price" name="price" class="form-control" step="0.01" value="<?= htmlspecialchars($trip['price']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="capacity" class="form-label">Kapasite</label>
                <input type="number" id="capacity" name="capacity" class="form-control" value="<?= htmlspecialchars($trip['capacity']) ?>" required>
            </div>  
            
            <button class="btn btn-primary" type="submit">Güncellemeyi Kaydet</button>
            <a href="/company/dashboard" class="btn btn-secondary" style="margin-left: 10px;">İptal</a>
        </form>
    <?php elseif (!isset($message) || !$message): ?>
         <div class="alert alert-info" role="alert">Sefer bilgileri yüklenemedi veya düzenleme yetkiniz yok. Lütfen kontrol ediniz.</div>
    <?php endif; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>