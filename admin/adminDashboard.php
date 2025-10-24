<?php
$admin_name = $_SESSION['admin_name'] ?? 'Admin'; 

$companys = $companys ?? []; 


?>
<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Paneli</title>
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
        <h4 class="text-center">Admin Paneli</h4>
        <hr class="text-white">
        <ul class="nav nav-pills flex-column">
            <li class="nav-item mb-2">
                <a class="nav-link" href="/admin/add-company">Firma Ekle</a> 
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link" href="/admin/add-user">Kullanıcı Ekle</a>
            </li>
            <li class="nav-item mt-auto">
                <a class="nav-link text-danger" href="/logout">Çıkış Yap</a>
            </li>
        </ul>
    </div>


    <div class="content">

        <nav class="navbar navbar-light bg-light mb-3">
            <span class="navbar-text">
                Hoşgeldin, <?= htmlspecialchars($admin_name) ?>
            </span>
        </nav>


        <h3>Otobüs Firmaları</h3>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Firma Adı</th>
                    <th>Logo</th>
                    <th>Şehir</th>
                    <th>Telefon</th>
                    <th>İşlemler</th> </tr>
            </thead>
            <tbody>
                <?php if (!empty($companys)): ?>
                    <?php foreach ($companys as $company): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($company['name'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($company['logo_path'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($company['city'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($company['phone'] ?? ''); ?></td>
                            <td>
                                <a href="/admin/update-company?id=<?php echo $company['id']; ?>" class="btn btn-sm btn-warning">
                                    Düzenle
                                </a>
                                <button onclick="deleteCompany(<?php echo $company['id']; ?>)" class="btn btn-sm btn-danger">Sil</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">Henüz kayıtlı firma yok.</td>
                    </tr>
                <?php endif; ?>
            </tbody>

        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/index.js"></script> </body>

</html>