<?php

$message = $message ?? null;
$success = $success ?? false;
$token = $token ?? ''; 
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Firma Ekle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h3 class="mb-4 text-center">Otobüs Firması Ekle</h3>

                    <?php if ($message): ?>
                        <div class="alert alert-<?php echo $success ? 'success' : 'danger'; ?>" role="alert">
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="/admin/add-company"> 
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token); ?>">

                        <div class="mb-3">
                            <label for="name" class="form-label">Firma Adı</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Firma Adı Giriniz" required>
                        </div>

                        <div class="mb-3">
                            <label for="logo_path" class="form-label">Logo URL</label>
                            <input type="url" class="form-control" id="logo_path" name="logo_path" placeholder="Logo Url" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Telefon Numarası</label>
                            <input type="text" class="form-control" id="phone" name="phone" placeholder="Telefon Numarası Giriniz" required>
                        </div>
                        <div class="mb-3">
                            <label for="city" class="form-label">Şehir</label>
                            <input type="text" class="form-control" id="city" name="city" placeholder="Şehir Adı Giriniz" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Kayıt Et</button>
                    </form>
                    
                    <div class="mt-3 text-center">
                        <a href="/admin/dashboard">Geri dön</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>