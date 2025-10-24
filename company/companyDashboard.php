
<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Firma Paneli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
        }

        .sidebar {
            min-width: 220px;
            background-color: #343a40;
            color: white;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
        }

        .sidebar a:hover {
            background-color: #495057;
            color: white;
        }

        .content {
            flex: 1;
            padding: 20px;
        }
    </style>
</head>

<body>
    <div class="sidebar d-flex flex-column p-3">
        <h4 class="text-center">Firma Paneli</h4>
        <hr class="text-white">
        <ul class="nav nav-pills flex-column">
            <li class="nav-item mb-2">
                <a class="nav-link" href="/company/trips/add">Sefer Ekle</a>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link" href="/company/coupons/add">Kupon Ekle</a>
            </li>
            <li class="nav-item mt-auto">
                <a class="nav-link text-danger" href="/logout">Çıkış Yap</a>
            </li>
        </ul>
    </div>

    <div class="content">

        <nav class="navbar navbar-light bg-light mb-3">
            <span class="navbar-text">
                Hoşgeldin, <?= htmlspecialchars($admin_name ?? 'Firma Yetkilisi') ?>
            </span>
        </nav>

        <h3>Seferlerim</h3>

        <?php if (isset($error_message) && $error_message): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
        <?php endif; ?>

        <?php if (!empty($trips)): ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kalkış</th>
                        <th>Varış</th>
                        <th>Kalkış Saati</th>
                        <th>Fiyat (₺)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($trips as $trip): ?>
                        <tr>
                            <td><?= htmlspecialchars($trip['id']) ?></td>
                            <td><?= htmlspecialchars($trip['departure_city']) ?></td>
                            <td><?= htmlspecialchars($trip['destination_city']) ?></td>
                            <td><?= htmlspecialchars($trip['arrival_time']) ?></td>
                            <td><?= htmlspecialchars(number_format($trip['price'], 2)) ?></td>
                            <td>
                                <a href="/company/trips/update?id=<?php echo $trip['id']; ?>" class="btn btn-sm btn-warning">
                                    Düzenle
                                </a>
                                <a href="/company/trips/delete?id=<?= $trip['id'] ?>"
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Bu seferi kalıcı olarak silmek istediğinizden emin misiniz?');">
                                    Sil
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">Henüz bir sefer eklemediniz.</div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>