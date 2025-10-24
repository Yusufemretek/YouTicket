<?php 
$db = 'C:\wamp64\www\YouTicket\youTicket.db';
$dsn = "sqlite:$db";
try{
$pdo = new PDO($dsn);
$id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM Bus_Company WHERE id = ?");
$stmt->execute([$id]);
$company = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name  = trim($_POST['name'] ?? '');
        $logo_path = trim($_POST['logo_path'] ?? '');
        $phone =trim($_POST['phone'] ?? '');
        $city=trim($_POST['city'] ?? '');

    if ($name === '' || $logo_path === '') {
        $error = "Lütfen tüm alanları doldurun.";
    } else {
        $stmt = $pdo->prepare("UPDATE Bus_Company SET name = ?, logo_path = ?, phone = ?, city = ? WHERE id = ?");
        $stmt->execute([$name, $logo_path,$phone,$city,$id]);
        $success = "Firma bilgileri başarıyla güncellendi!";
        
        // Güncel veriyi yeniden çekelim
        $stmt = $pdo->prepare("SELECT * FROM Bus_Company WHERE id = ?");
        $stmt->execute([$id]);
        $company = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }
}catch(\PDOException $e){
    echo "Veritabanı hatası: " . htmlspecialchars($e->getMessage());
}


?>


<!doctype html>
<html lang="tr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Firma Düzenle</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="card shadow-sm">
        <div class="card-body p-4">
          <h3 class="mb-4 text-center">Firma Bilgilerini Düzenle</h3>

          <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
          <?php elseif (!empty($success)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
          <?php endif; ?>

          <form method="POST">
            <div class="mb-3">
              <label for="name" class="form-label">Firma Adı</label>
              <input 
                type="text" 
                class="form-control" 
                id="name" 
                name="name" 
                value="<?php echo htmlspecialchars($company['name']); ?>" 
                required>
            </div>

            <div class="mb-3">
              <label for="logo_path" class="form-label">Logo URL</label>
              <input 
                type="text" 
                class="form-control" 
                id="logo_path" 
                name="logo_path" 
                value="<?php echo htmlspecialchars($company['logo_path']); ?>" 
                required>
            </div>
            <div class="mb-3">
              <label for="phone" class="form-label">Telefon Numarası</label>
              <input 
                type="text" 
                class="form-control" 
                id="phone" 
                name="phone" 
                value="<?php echo htmlspecialchars($company['phone']); ?>" 
                required>
            </div>
            <div class="mb-3">
              <label for="city" class="form-label">Şehir</label>
              <input 
                type="text" 
                class="form-control" 
                id="city" 
                name="city" 
                value="<?php echo htmlspecialchars($company['city']); ?>" 
                required>
            </div>

            <div class="text-center">
              <button type="submit" class="btn btn-primary">Kaydet</button>
              <a href="adminDashboard.php" class="btn btn-secondary">Geri Dön</a>
            </div>
          </form>

          <hr>

          <div class="text-center">
            <h6>Mevcut Logo</h6>
            <img src="<?php echo htmlspecialchars($company['logo_path']); ?>" alt="Logo" class="img-fluid mt-2" style="max-height: 120px;">
          </div>

        </div>
      </div>

    </div>
  </div>
</div>

</body>
</html>