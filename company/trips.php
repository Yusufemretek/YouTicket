<?php 
session_start(); 

$db = 'C:\wamp64\www\YouTicket\youTicket.db';
$dsn = "sqlite:$db";
$message = ''; 

if (!isset($_SESSION['company_id'])) {

    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $destination = trim($_POST['destination_city'] ?? '');
    $departure_city = trim($_POST['departure_city'] ?? '');
    $departure_datetime = trim($_POST['departure_datetime'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $capacity = trim($_POST['capacity'] ?? '');
    $company_id = $_SESSION['company_id']; 

    if (empty($destination) || empty($departure_city) || empty($departure_datetime) || empty($capacity) || empty($price)) {
        $message = "Hata: Lütfen tüm alanları doldurun.";
    } else {
        try {
            $pdo = new PDO($dsn);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "INSERT INTO Trips (destination_city, departure_city, arrival_time, price, capacity, company_id) 
                    VALUES (:destination_city, :departure_city, :arrival_time, :price, :capacity, :company_id)";
            
            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':destination_city' => $destination,
                ':departure_city' => $departure_city,
                ':arrival_time' => $departure_datetime,
                ':price' => $price,
                ':capacity' => $capacity,
                ':company_id' => $company_id
            ]);

            header("Location: companyDashboard.php");
            exit();

        } catch (PDOException $e) {
            $message = "Veritabanı Hatası: " . $e->getMessage();
        }
    }
}
?>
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

    <h1>Yeni Uçuş Seferi Ekle</h1>

    <?php if (!empty($message)): ?>
        <div class="message <?php echo strpos($message, 'Başarılı') !== false ? 'success' : 'error'; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label for="departure_city">Kalkış Yeri</label>
            <input type="text" id="departure_city" name="departure_city" required>
        </div>

        <div class="form-group">
            <label for="destination_city">Varış Yeri</label>
            <input type="text" id="destination_city" name="destination_city" required>
        </div>

        <div class="form-group">
            <label for="departure_datetime">Kalkış Tarih ve Saati:</label>
            <input type="datetime-local" id="departure_datetime" name="departure_datetime" required>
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
    </form>

</body>
</html>
