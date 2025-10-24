
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yeni Sefer Ekle - Yönetici Paneli</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="datetime-local"], input[type="number"] { width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 10px 15px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #218838; }
        .message { margin-top: 20px; padding: 10px; border-radius: 4px; }
        .success { background-color: #d4edda; color: #155724; border-color: #c3e6cb; }
        .error { background-color: #f8d7da; color: #721c24; border-color: #f5c6cb; }
    </style>
</head>
<body>

    <h1>Yeni Sefer Ekle</h1>

    <?php 

    if (isset($message) && !empty($message)): 
    ?>
        <div class="message <?php echo strpos($message, 'Başarılı') !== false ? 'success' : 'error'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/company/trips/add">
        <div class="form-group">
            <label for="departure_city">Kalkış Yeri</label>
            <input type="text" id="departure_city" name="departure_city" required>
        </div>

        <div class="form-group">
            <label for="destination_city">Varış Yeri</label>
            <input type="text" id="destination_city" name="destination_city" required>
        </div>

        <div class="form-group">
            <label for="arrival_time">Kalkış Tarih ve Saati:</label>
            <input type="datetime-local" id="arrival_time" name="arrival_time" required>
        </div>  

        <div class="form-group">
            <label for="price">Bilet Fiyatı (TL):</label>
            <input type="number" id="price" name="price" step="0.01" required>
        </div>

        <div class="form-group">
            <label for="capacity">Kapasite</label>
            <input type="number" id="capacity" name="capacity" required>
        </div>  

        <button type="submit">Seferi Ekle</button>
        <a href="/company/dashboard" style="margin-left: 10px; color: #007bff; text-decoration: none;">İptal</a>
    </form>

</body>
</html>