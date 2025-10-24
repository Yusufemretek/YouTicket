<?php

?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Kullanıcı Ekle</title>
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Yeni Kullanıcı Ekle</h4>
                </div>
                <div class="card-body">
                    
                    <?php if (isset($hata_mesaji) && $hata_mesaji): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($hata_mesaji); ?></div>
                    <?php endif; ?>
                    
                    <?php if (isset($basari_mesaji) && $basari_mesaji): ?>
                        <div class="alert alert-success"><?php echo htmlspecialchars($basari_mesaji); ?></div>
                    <?php endif; ?>

                    <form action="/admin/add-user" method="POST">
                        
                        <div class="mb-3">
                            <label for="full_name" class="form-label">Adı - Soyadı</label>
                            <input type="text" class="form-control" id="full_name" name="full_name" required>
                        </div>

                        <div class="mb-3">
                            <label for="company" class="form-label">Firma Adı</label>
                            <select class="form-select" id="company" name="company_id" required>
                                
                                <option value="">-- Şirket Seçiniz --</option>
                                
                                <?php 

                                if (isset($bus_company) && is_array($bus_company)) {
                                    foreach ($bus_company as $id => $name):
                                ?>
                                        <option value="<?php echo htmlspecialchars($id); ?>">
                                            <?php echo htmlspecialchars($name); ?>
                                        </option>
                                <?php 
                                    endforeach; 
                                }
                                ?>
                                
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">E-posta Adresi</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                            <div id="emailHelp" class="form-text">Kullanıcının geçerli bir e-posta adresi olmalıdır.</div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Şifre</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        
                        <?php if (isset($token)): ?>
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($token); ?>">
                        <?php endif; ?>
                        
                        <button type="submit" class="btn btn-success mt-3">Kullanıcıyı Kaydet</button>
                        <a href="/admin/dashboard" class="btn btn-secondary mt-3">İptal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>