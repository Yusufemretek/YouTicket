<?php
$message = $message ?? '';
$success = $success ?? false;
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Giriş Yap</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">


<div class="card shadow p-4" style="width: 400px;">
  <h3 class="text-center mb-4">Giriş Yap</h3>

  <?php if (!empty($message) && !$success): ?>
    <div class="alert alert-danger" role="alert">
        <?= htmlspecialchars($message) ?>
    </div>
  <?php endif; ?>

  <form method="POST" action="/login">       <div class="mb-3">
          <label for="email" class="form-label">E-posta</label>
          <input type="email" class="form-control" id="email" name="email" required>
      </div>
      <div class="mb-3">
          <label for="password" class="form-label">Şifre</label>
          <input type="password" class="form-control" id="password" name="password" required>
      </div>
      <button type="submit" name="login" class="btn btn-primary w-100">Giriş Yap</button>
  </form>
</div>


<div class="modal fade" id="resultModal" tabindex="-1" aria-labelledby="resultModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header <?= $success ? 'bg-success text-white' : 'bg-danger text-white' ?>">
        <h5 class="modal-title" id="resultModalLabel">
          <?= $success ? 'Başarılı' : 'Hata' ?>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
      </div>
      <div class="modal-body">
        <?= htmlspecialchars($message) ?>
      </div>
      <div class="modal-footer">
        <?php if ($success): ?>
                    <a href="/" class="btn btn-success">Ana Sayfaya Git</a>
        <?php endif; ?>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kapat</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php if (!empty($message) && !$success): ?>
<script>
  const modal = new bootstrap.Modal(document.getElementById('resultModal'));
  modal.show();
</script>
<?php endif; ?>

</body>
</html>