<?php

$user_data = $user_data ?? [];
?>
<!doctype html>
<html lang="tr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profilim</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">

    <main class="container mt-5">
        <h1 class="mb-4"><i class="bi bi-person-circle"></i> Profil Bilgilerim</h1>

        <div class="row">

            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Mevcut Bakiye</h5>
                    </div>
                    <div class="card-body text-center">
                        <p class="display-4 fw-bold text-success">
                            <?= number_format($user_data['balance'] ?? 0, 2) ?> TL
                        </p>
                    </div>
                </div>

                <?php if ($profile_message): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($profile_message) ?></div>
                <?php endif; ?>
                <?php if ($profile_error): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($profile_error) ?></div>
                <?php endif; ?>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5>Bilgileri Güncelle</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="/profile">

                            <div class="mb-3">
                                <label for="email" class="form-label">E-posta Adresi</label>
                                <input type="email" id="email" class="form-control"
                                    value="<?= htmlspecialchars($user_data['email'] ?? '') ?>" readonly disabled>
                                <div class="form-text">E-posta adresi güvenlik nedeniyle değiştirilemez.</div>
                            </div>

                            <div class="mb-3">
                                <label for="full_name" class="form-label">Ad Soyad</label>
                                <input type="text" id="full_name" name="full_name" class="form-control"
                                    value="<?= htmlspecialchars($user_data['full_name'] ?? '') ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Yeni Şifre (Değiştirmek istemiyorsanız boş bırakın)</label>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Yeni parolanızı girin">
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-save"></i> Bilgileri Kaydet</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>