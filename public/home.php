<?php
$sehirler = [
    "Adana",
    "Adıyaman",
    "Afyonkarahisar",
    "Ağrı",
    "Amasya",
    "Ankara",
    "Antalya",
    "Artvin",
    "Aydın",
    "Balıkesir",
    "Bilecik",
    "Bingöl",
    "Bitlis",
    "Bolu",
    "Burdur",
    "Bursa",
    "Çanakkale",
    "Çankırı",
    "Çorum",
    "Denizli",
    "Diyarbakır",
    "Düzce",
    "Edirne",
    "Elazığ",
    "Erzincan",
    "Erzurum",
    "Eskişehir",
    "Gaziantep",
    "Giresun",
    "Gümüşhane",
    "Hakkâri",
    "Hatay",
    "Iğdır",
    "Isparta",
    "İstanbul",
    "İzmir",
    "Kahramanmaraş",
    "Karabük",
    "Karaman",
    "Kars",
    "Kastamonu",
    "Kayseri",
    "Kırıkkale",
    "Kırklareli",
    "Kırşehir",
    "Kilis",
    "Kocaeli",
    "Konya",
    "Kütahya",
    "Malatya",
    "Manisa",
    "Mardin",
    "Mersin",
    "Muğla",
    "Muş",
    "Nevşehir",
    "Niğde",
    "Ordu",
    "Osmaniye",
    "Rize",
    "Sakarya",
    "Samsun",
    "Siirt",
    "Sinop",
    "Sivas",
    "Şanlıurfa",
    "Şırnak",
    "Tekirdağ",
    "Tokat",
    "Trabzon",
    "Tunceli",
    "Uşak",
    "Van",
    "Yalova",
    "Yozgat",
    "Zonguldak",
    "Aksaray",
    "Bayburt",
    "Ardahan",
    "Bartın",
    "Batman"
];


function generateDatalistOptions($sehirListesi)
{
    $options = '';
    foreach ($sehirListesi as $sehir) {
        $options .= '<option value="' . htmlspecialchars($sehir) . '">';
    }
    return $options;
}

$datalist_options = generateDatalistOptions($sehirler);
$yarin_tarihi = date('Y-m-d', strtotime('+1 day'));
$is_logged_in = $is_logged_in ?? isset($_SESSION['user_id']);
$user_name = $_SESSION['user_name'] ?? 'Misafir';
$trips = $trips ?? []; 

?>
<!doctype html>
<html lang="tr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>YouTicket | Otobüs Bileti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>

        .hero-search {
            background-color: #e9ecef;
            padding: 4rem 2rem;
            margin-bottom: 2rem;
            border-radius: 0.5rem;
            text-align: center;
        }

        .card {
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold" href="/"><i class="bi bi-bus-front-fill"></i> YouTicket</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNavDropdown">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="/"><i class="bi bi-house-fill"></i> Anasayfa</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/sefer"><i class="bi bi-calendar-date-fill"></i> Tüm Seferler</a>
                        </li>

                        <?php if ($is_logged_in): ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-person-circle"></i> <?= htmlspecialchars($user_name) ?>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                                    <li><a class="dropdown-item" href="/profile">Profilim</a></li>
                                    <li><a class="dropdown-item" href="/add-money">Para Yükle</a></li>
                                    <li><a class="dropdown-item" href="profile/tickets">Biletlerim</a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="dropdown-item text-danger" href="/logout"><i class="bi bi-box-arrow-right"></i> Çıkış Yap</a></li>
                                </ul>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link" href="/company"><i class="bi bi-building-fill"></i> Kurumsal Giriş</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/login"><i class="bi bi-box-arrow-in-right"></i> Giriş Yap</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link btn btn-warning text-dark ms-lg-2" href="/register"><i class="bi bi-person-add"></i> Kayıt Ol</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container mt-4">

        <div class="hero-search">
            <h1 class="display-5 fw-bold text-primary mb-3">Hayalinizdeki Yolculuğa Bir Tıkla Ulaşın!</h1>
            <p class="lead text-muted mb-4">Türkiye'nin dört bir yanına en uygun otobüs biletlerini YouTicket'te bulabilirsiniz.</p>

            <datalist id="sehirler">
                <?= $datalist_options ?>
            </datalist>

            <form method="GET" action="/sefer/ara">
                <div class="row g-3 justify-content-center">

                    <div class="col-md-3">
                        <label for="kalkis" class="form-label visually-hidden">Nereden</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-geo-alt-fill"></i></span>
                            <input type="text" id="kalkis" name="kalkis" class="form-control form-control-lg"
                                placeholder="Nereden (Kalkış Şehri)" list="sehirler" required>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label for="varis" class="form-label visually-hidden">Nereye</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-pin-map-fill"></i></span>
                            <input type="text" id="varis" name="varis" class="form-control form-control-lg"
                                placeholder="Nereye (Varış Şehri)" list="sehirler" required>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <label for="tarih" class="form-label visually-hidden">Tarih</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-calendar-check-fill"></i></span>
                            <input type="date" id="tarih" name="tarih" class="form-control form-control-lg" value="<?= $yarin_tarihi ?>">
                        </div>
                    </div>

                    <div class="col-md-2 d-grid">
                        <button class="btn btn-danger btn-lg" type="submit"><i class="bi bi-search"></i> Bilet Bul</button>
                    </div>
                </div>
            </form>
        </div>
        <hr>

        <section class="my-5">
            <h2 class="text-center mb-4 text-secondary">🚌 Tüm Seferler</h2>
            <div class="row row-cols-1 row-cols-md-3 g-4">

                <?php if (!empty($trips)): ?>
                    <?php foreach ($trips as $trip): ?>
                        <div class="col">
                            <div class="card h-100 border-primary">
                                <div class="card-body">
                                    <h5 class="card-title text-primary"><i class="bi bi-bus-front-fill"></i> <?php echo htmlspecialchars($trip['departure_city'] ?? 'Bilinmeyen') . ' - ' . htmlspecialchars($trip['destination_city'] ?? 'Bilinmeyen'); ?></h5>
                                    <p class="card-text text-muted">Firma: <?php echo htmlspecialchars($trip['name'] ?? 'Bilinmiyor'); ?></p>
                                    <ul class="list-group list-group-flush mb-3">
                                        <li class="list-group-item">
                                            Kalkış Tarihi:
                                            <span class="fw-bold text-info">
                                                <?php echo date('d.m.Y', strtotime($trip['arrival_time'] ?? '')); ?>
                                            </span>
                                        </li>
                                        <li class="list-group-item">
                                            Kalkış Saati:
                                            <span class="fw-bold text-success">
                                                <?php echo date('H:i', strtotime($trip['arrival_time'] ?? '')); ?>
                                            </span>
                                        </li>
                                        <li class="list-group-item">Fiyat: <span class="fw-bold text-danger"><?php echo htmlspecialchars($trip['price'] ?? '0') . ' TL'; ?></span></li>
                                    </ul>
                                    <a href="/bilet/al?id=<?php echo htmlspecialchars($trip['id']); ?>" class="btn btn-outline-primary w-100">Bilet Al/Detay Gör</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center text-muted">
                        <p>Şu anda listelenecek fırsat seferi bulunmamaktadır.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; 2025 YouTicket | Tüm Hakları Saklıdır.</p>
            <small class="text-muted">Bootstrap 5 ile tasarlandı.</small>
        </div>
    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>