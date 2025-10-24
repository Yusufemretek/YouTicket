<?php

session_start(); 


function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf_token'];
}


function email_exists($pdo, $email)
{
    $sql = 'SELECT 1 FROM "User" WHERE email = :email LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':email' => $email]);
    return (bool) $stmt->fetchColumn();
}
function getUserBookedSeats(\PDO $pdo, int $user_id, int $trip_id): array {
    $sql = "SELECT 
                bs.seat_number 
            FROM 
                Booked_Seats bs
            JOIN 
                Tickets t ON bs.ticket_id = t.id
            WHERE 
                t.trip_id = :trip_id AND t.user_id = :user_id";
                
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':trip_id' => $trip_id,
        ':user_id' => $user_id
    ]);
    

    return array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
}
function getCouponDetails(\PDO $pdo, string $code): ?array {

    $sql = "SELECT * FROM Coupons WHERE code = :code AND usage_limit > 0 AND expire_date > DATE('now') LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':code' => $code]);
    return $stmt->fetch(\PDO::FETCH_ASSOC);
}


function checkUserCouponUsage(\PDO $pdo, int $coupon_id, int $user_id): void {
    $sql = "SELECT id FROM User_Coupons WHERE coupon_id = :coupon_id AND user_id = :user_id LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':coupon_id' => $coupon_id, ':user_id' => $user_id]);

    if ($stmt->fetch()) {
        throw new \Exception("Bu kuponu daha önce kullandınız.");
    }
}


function markCouponUsed(\PDO $pdo, int $coupon_id, int $user_id): void {
    $purchase_date = date('Y-m-d H:i:s');

    $insert_sql = "INSERT INTO User_Coupons (coupon_id, user_id, created_at) VALUES (:coupon_id, :user_id, :created_at)";
    $stmt_insert = $pdo->prepare($insert_sql);
    $stmt_insert->execute([
        ':coupon_id' => $coupon_id, 
        ':user_id' => $user_id, 
        ':created_at' => $purchase_date
    ]);

    $update_sql = "UPDATE Coupons SET usage_limit = usage_limit - 1 WHERE id = :coupon_id AND usage_limit > 0";
    $stmt_update = $pdo->prepare($update_sql);
    $stmt_update->execute([':coupon_id' => $coupon_id]);

}
function getAllTrips(\PDO $pdo): array {

    $sql = "SELECT 
                t.*, 
                bc.name AS name
            FROM 
                Trips t
            JOIN 
                Bus_Company bc ON t.company_id = bc.id
            WHERE 
                t.arrival_time >= DATE('now')
            ORDER BY 
                t.arrival_time ASC
            LIMIT 6"; 
                
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
}
function getTripDetailsById(\PDO $pdo, int $trip_id): ?array
{
    $sql = "SELECT 
                t.*, 
                bc.name AS company_name
            FROM 
                Trips t
            JOIN 
                Bus_Company bc ON t.company_id = bc.id
            WHERE 
                t.id = :id 
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $trip_id]);
    $trip = $stmt->fetch(\PDO::FETCH_ASSOC);

    return $trip ?: null;
}
function cancelTicket(\PDO $pdo, int $ticket_id, int $user_id, float $total_price): void {
    

    $pdo->beginTransaction();

    try {

        $update_ticket_sql = "UPDATE Tickets SET status = 'cancelled' WHERE id = :ticket_id AND user_id = :user_id AND status = 'confirmed'";
        $stmt_ticket = $pdo->prepare($update_ticket_sql);
        $stmt_ticket->execute([':ticket_id' => $ticket_id, ':user_id' => $user_id]);

        if ($stmt_ticket->rowCount() === 0) {
             $pdo->rollBack();
             throw new \Exception("Bilet bulunamadı, size ait değil veya zaten iptal edilmiş.");
        }

        $update_balance_sql = "UPDATE User SET balance = balance + :total_price WHERE id = :user_id";
        $stmt_balance = $pdo->prepare($update_balance_sql);
        $stmt_balance->execute([
            ':total_price' => $total_price,
            ':user_id' => $user_id
        ]);

        $delete_seats_sql = "DELETE FROM Booked_Seats WHERE ticket_id = :ticket_id";
        $stmt_delete = $pdo->prepare($delete_seats_sql);
        $stmt_delete->execute([':ticket_id' => $ticket_id]);

        $pdo->commit(); 

    } catch (\Exception $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $e;
    }
}
function searchTrips(\PDO $pdo, string $kalkis, string $varis, string $tarih): array
{
    $sql = "SELECT 
                t.*, 
                bc.name AS name
            FROM 
                Trip t
            JOIN 
                Bus_Company bc ON t.company_id = bc.id
            WHERE 
                t.departure_city = :kalkis AND 
                t.destination_city = :varis AND

                DATE(t.arrival_time) = :tarih 
            ORDER BY 
                t.arrival_time ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':kalkis' => $kalkis,
        ':varis'  => $varis,
        ':tarih'  => $tarih
    ]);

    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
}



function getTripPriceById(\PDO $pdo, int $trip_id): float
{
    $sql = "SELECT price FROM Trips WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $trip_id]);
    return (float) $stmt->fetchColumn(); 
}
function getUserTickets(\PDO $pdo, int $user_id): array {
    $sql = "SELECT 
                t.id AS id, 
                t.total_price, 
                t.created_at, 
                t.status,
                

                tr.departure_city, 
                tr.destination_city, 
                tr.arrival_time AS arrival_time, 
                
                bc.name AS name,
                GROUP_CONCAT(bs.seat_number) AS seat_number
            FROM 
                Tickets t
            JOIN 
                Trips tr ON t.trip_id = tr.id
            JOIN 
                Bus_Company bc ON tr.company_id = bc.id
            LEFT JOIN
                Booked_Seats bs ON bs.ticket_id = t.id
            WHERE 
                t.user_id = :user_id
            GROUP BY 
                t.id, tr.id, bc.id
            ORDER BY 
                t.created_at DESC";
                
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':user_id' => $user_id]);
    $tickets = $stmt->fetchAll(\PDO::FETCH_ASSOC);
    
  
    foreach ($tickets as &$ticket) {

       $ticket['seats'] = array_filter(explode(',', $ticket['seat_number'] ?? ''));
        sort($ticket['seats']); 
        unset($ticket['seat_number']);
    }
    return $tickets;
}
function addBalance(\PDO $pdo, int $user_id, float $amount): void
{
    if ($amount <= 0) {
        throw new \Exception("Yüklenecek miktar pozitif olmalıdır.");
    }

    $sql = "UPDATE User SET balance = balance + :balance WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':balance' => $amount,
        ':id' => $user_id
    ]);
}

function getUserProfileById(\PDO $pdo, int $user_id): ?array
{

    $sql = "SELECT id, full_name, email, balance FROM User WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $user_id]);
    $user = $stmt->fetch(\PDO::FETCH_ASSOC);
    return $user ?: null;
}
function updateProfile(\PDO $pdo, int $user_id, string $full_name, ?string $password_hash = null): void
{

    if ($password_hash) {
        $sql = "UPDATE User SET full_name = :full_name, password = :password_hash WHERE id = :user_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':full_name' => $full_name,
            ':password_hash' => $password_hash,
            ':user_id' => $user_id
        ]);
    } else {
        // Parola değiştirilmiyorsa
        $sql = "UPDATE User SET full_name = :full_name WHERE id = :user_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':full_name' => $full_name,
            ':user_id' => $user_id
        ]);
    }
}
function getUserBalance(\PDO $pdo, int $user_id): float
{
    $sql = "SELECT balance FROM User WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $user_id]);
    return (float) $stmt->fetchColumn();
}
function getBookedSeatsByTripId(\PDO $pdo, int $trip_id): array
{

    $sql = "SELECT 
                bs.seat_number 
            FROM 
                Booked_Seats bs
            JOIN 
                Tickets t ON bs.ticket_id = t.id
            WHERE 
                t.trip_id = :trip_id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':trip_id' => $trip_id]);

    return array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
}

function purchaseTickets(\PDO $pdo, int $user_id, int $trip_id, array $seats, float $total_price): int
{ 

    $pdo->beginTransaction();
    $purchase_date = date('Y-m-d H:i:s');

    try {

        $booked_seats = getBookedSeatsByTripId($pdo, $trip_id);

        foreach ($seats as $seat_number_str) {
            $seat_number = (int)$seat_number_str;
            if (in_array($seat_number, $booked_seats)) {
                $pdo->rollBack();
                throw new \Exception("Koltuk numarası {$seat_number} az önce satıldı.");
            }
        }


        $update_balance_sql = "UPDATE User SET balance = balance - :total_price WHERE id = :user_id";
        $stmt_balance = $pdo->prepare($update_balance_sql);
        $stmt_balance->execute([
            ':total_price' => $total_price,
            ':user_id' => $user_id
        ]);


        $ticket_sql = "INSERT INTO Tickets (user_id, trip_id, status, total_price, created_at) 
                       VALUES (:user_id, :trip_id, 'confirmed', :total_price, :created_at)";
        $stmt_ticket = $pdo->prepare($ticket_sql);
        $stmt_ticket->execute([
            ':user_id' => $user_id,
            ':trip_id' => $trip_id,
            ':total_price' => $total_price,
            ':created_at' => $purchase_date
        ]);

        $ticket_id = $pdo->lastInsertId();

        $booked_seat_sql = "INSERT INTO Booked_Seats (ticket_id, seat_number, created_at) 
                            VALUES (:ticket_id, :seat_number, :created_at)";
        $stmt_booked = $pdo->prepare($booked_seat_sql);

        foreach ($seats as $seat_number_str) {
            $stmt_booked->execute([
                ':ticket_id' => $ticket_id,
                ':seat_number' => (int)$seat_number_str,
                ':created_at' => $purchase_date
            ]);
        }

        $pdo->commit();

        return (int)$ticket_id; 

    } catch (\Exception $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}
function insert_user($pdo, $name, $email, $password)
{
    $sql = 'INSERT INTO "User" (full_name, email, role, password, company_id, balance, created_at)
             VALUES (:full_name, :email, :role, :password, :company_id, :balance, :created_at)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':full_name'  => $name,
        ':email'      => $email,
        ':role'       => 'user',
        ':password'   => $password,
        ':company_id' => null,
        ':balance'    => 0.0,
        ':created_at' => date(format: 'Y-m-d H:i:s')
    ]);
}

function addBusCompany($pdo, $name, $logo_path, $phone, $city)
{
    $sql = 'INSERT INTO "Bus_Company" (name,logo_path,phone,city,created_at) VALUES (:name, :logo_path, :phone, :city, :created_at)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $name,
        ':logo_path' => $logo_path,
        ':phone' => $phone,
        ':city' => $city,
        ':created_at' => date('Y-m-d H:i:s')
    ]);
}
function name($pdo, $name)
{
    $sql = 'SELECT 1 FROM "Bus_company" WHERE name = :name LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':name' => $name]);
    return (bool) $stmt->fetchColumn();
}
function getBusCompany(\PDO $pdo): array
{
    $sql = "SELECT * FROM Bus_Company";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
}

$route = trim($_GET['route'] ?? '', '/');


$db = '/var/www/ticket.db';
$dsn = "sqlite:$db";
$pdo = new \PDO($dsn);

try {
    $pdo = new \PDO($dsn);
    $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
} catch (\PDOException $e) {
    http_response_code(500);
    die("Sistem Hatası: Veritabanına bağlanılamıyor.");
}


switch ($route) {
    case '':
    case 'home':
        $trips = [];

        try {
            $trips = getAllTrips($pdo); 
        } catch (\PDOException $e) {
            error_log("DB Error in home: " . $e->getMessage());
        }

        $is_logged_in = isset($_SESSION['user_id']);

        require __DIR__ . '/home.php';
        break;
    case 'login':
        $message = '';
        $success = false;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $sql = "SELECT * FROM User WHERE email = :email LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(\PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_role'] = $user['role'] ?? 'user';

                header('Location: /');
                exit;
            } else {
                $message = "E-posta veya şifre hatalı";
            }
        }

        require __DIR__ . '/login.php';
        break;

    case 'admin/add-company':

        if (!isset($_SESSION['admin_id'])) {
            header('Location: /admin');
            exit;
        }

        $message = null;
        $success = false;
        $token = csrf_token(); 

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                if (empty($_POST['csrf_token']) || !hash_equals(csrf_token(), $_POST['csrf_token'])) {
                    unset($_SESSION['csrf_token']);
                    throw new \Exception('Geçersiz istek (CSRF doğrulaması başarısız).');
                }

                $name      = trim($_POST['name'] ?? '');
                $logo_path = trim($_POST['logo_path'] ?? '');
                $phone     = trim($_POST['phone'] ?? '');
                $city      = trim($_POST['city'] ?? '');

                if (empty($name) || empty($logo_path) || empty($phone) || empty($city)) {
                    throw new \Exception('Lütfen tüm alanları doldurun.');
                }
                if (!filter_var($logo_path, FILTER_VALIDATE_URL)) {
                    throw new \Exception('Geçerli bir Logo URL adresi giriniz.');
                }

                if (name($pdo, $name)) { 
                    throw new \Exception('Bu Firma zaten kayıtlı.');
                }


                addBusCompany($pdo, $name, $logo_path, $phone, $city); 


                header('Location: /admin/dashboard?success=Firma başarıyla eklendi.');
                exit;
            }
        } catch (\PDOException $e) {
            $message = "Veritabanı hatası: " . htmlspecialchars($e->getMessage());
        } catch (\Exception $e) {
            $message = htmlspecialchars($e->getMessage());
        }

        require __DIR__ . '/../admin/busCompany.php'; 
        break;

    case 'register':
        $message = null;
        $success = false;

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                if (empty($_POST['csrf_token']) || !hash_equals(csrf_token(), $_POST['csrf_token'])) {

                    unset($_SESSION['csrf_token']);
                    throw new Exception('Geçersiz istek (CSRF doğrulaması başarısız). Lütfen sayfayı yenileyin.');
                }

                $name  = trim($_POST['name'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $plain = $_POST['password'] ?? '';


                if (empty($name) || empty($email) || empty($plain)) {
                    throw new Exception('Lütfen tüm alanları doldurun.');
                }
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    throw new Exception('Geçerli bir e-posta girin.');
                }
                if (email_exists($pdo, $email)) {
                    throw new Exception('Bu e-posta zaten kayıtlı.');
                }

                $hash = password_hash($plain, PASSWORD_DEFAULT);
                insert_user($pdo, $name, $email, $hash);


                header('Location: /register?success=1');
                exit;
            }


            if (isset($_GET['success'])) {
                $message = "Kayıt başarılı! Giriş yapabilirsiniz.";
                $success = true;

                unset($_SESSION['csrf_token']);
            }
        } catch (\PDOException $e) {
            $message = "Veritabanı hatası: Kayıt başarısız. " . $e->getMessage();
        } catch (\Exception $e) {
            $message = htmlspecialchars($e->getMessage());
        }


        $token = csrf_token();

        require __DIR__ . '/register.php';
        break;



    case 'admin':
        $message = ''; 

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            $sql = "SELECT * FROM User WHERE email = :email LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(\PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_name'] = $user['full_name'];

                header('Location: /admin/dashboard');
                exit;
            } else {
                $message = "E-posta veya şifre hatalı";
            }
        }

        require __DIR__ . '/../admin/adminPanel.php';
        break;


    case 'admin/dashboard':

        if (!isset($_SESSION['admin_id'])) {
            header('Location: /admin');
            exit;
        }

        $companys = [];
        $admin_name = $_SESSION['admin_name'] ?? 'Yönetici';


        try {

            $companys = getBusCompany($pdo);
        } catch (\PDOException $e) {

            error_log("DB Error in admin/dashboard: " . $e->getMessage());
        }


        require __DIR__ . '/../admin/adminDashboard.php';
        break;
    case 'admin/add-user':

        if (!isset($_SESSION['admin_id'])) {
            header('Location: /admin');
            exit;
        }

        $hata_mesaji = '';
        $basari_mesaji = '';
        $bus_company = [];



        try {

            $stmt = $pdo->query('SELECT id, name FROM Bus_Company ORDER BY name');
            $bus_company = $stmt->fetchAll(\PDO::FETCH_KEY_PAIR);

            if ($_SERVER["REQUEST_METHOD"] == "POST") {

                $full_name  = trim($_POST['full_name'] ?? '');
                $email      = trim($_POST['email'] ?? '');
                $password   = $_POST['password'] ?? '';
                $company_id = trim($_POST['company_id'] ?? ''); 

                if (empty($full_name) || empty($email) || empty($password) || $company_id === "") {
                    $hata_mesaji = "HATA: Lütfen tüm alanları doldurun ve bir şirket seçin.";
                } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $hata_mesaji = "HATA: Geçerli bir e-posta adresi girin.";
                } elseif (email_exists($pdo, $email)) {
                    $hata_mesaji = "HATA: Bu e-posta adresi zaten kayıtlı.";
                } else {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $sql = 'INSERT INTO "User" (full_name, email, password, role, company_id, balance, created_at) 
                        VALUES (:full_name, :email, :password, :role, :company_id, :balance, :created_at)';

                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([
                        ':full_name'    => $full_name,
                        ':email'        => $email,
                        ':password'     => $hashed_password,
                        ':role'         => 'company_admin',
                        ':company_id'   => $company_id, 
                        ':balance'      => 0.0,
                        ':created_at'   => date('Y-m-d H:i:s')
                    ]);

                    header("Location: /admin/dashboard?success=1"); 
                    exit;
                }
            }

            if (isset($_GET['success']) && $_GET['success'] === '1') { 
                $basari_mesaji = "Kullanıcı başarıyla eklendi!";
            }
        } catch (\PDOException $e) {
            $hata_mesaji = "Veritabanı hatası: " . htmlspecialchars($e->getMessage());
        } catch (\Exception $e) {
            $hata_mesaji = htmlspecialchars($e->getMessage());
        }
        require __DIR__ . '/../admin/addUser.php'; 
        break;
    case 'logout':
    case 'admin/logout': 
       
        $_SESSION = array(); 
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }
        session_destroy(); 
       
        header('Location: /login'); 
        exit;

    case 'company':
        $message = null;
        $success = false;

        if (isset($_SESSION['company_id'])) {
            header('Location: /company/dashboard'); 
            exit;
        }

        try {
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
                $email = $_POST['email'] ?? '';
                $password = $_POST['password'] ?? '';

                $sql = "SELECT id, full_name, password, company_id, role 
                        FROM User 
                        WHERE email = :email AND role = 'company_admin' 
                        LIMIT 1";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([':email' => $email]);
                $user = $stmt->fetch(\PDO::FETCH_ASSOC);

                if ($user && password_verify($password, $user['password'])) {

                    $_SESSION['company_id'] = $user['company_id'];
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['full_name'];
                    $_SESSION['user_role'] = $user['role']; 

                    $success = true;

                    header('Location: /company/dashboard');
                    exit;
                } else {
                    $message = "HATA: E-posta veya şifre hatalı. Yetkili kullanıcı olduğunuzdan emin olun.";
                }
            }
        } catch (\PDOException $e) {
            $message = "Veritabanı bağlantı hatası: " . htmlspecialchars($e->getMessage());
        }


        require __DIR__ . '/../company/companyPanel.php'; 
        break;
    case 'company/dashboard':
        
        if (!isset($_SESSION['company_id']) || !$_SESSION['company_id']) {
            header('Location: /company'); 
            exit;
        }

        $current_company_id = $_SESSION['company_id'];
        
        $admin_name = $_SESSION['user_name'] ?? 'Firma Yetkilisi';
        $error_message = null;
        $success_message = null; 
        $trips = [];

        
        if (isset($_GET['success'])) {
            $success_message = htmlspecialchars($_GET['success']);
        }

        try {
            $stmt = $pdo->prepare("
            SELECT id, departure_city, destination_city, arrival_time, price 
            FROM Trips 
            WHERE company_id = :company_id
            ORDER BY arrival_time ASC
        ");
            $stmt->execute([':company_id' => $current_company_id]);
            $trips = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Firma Dashboard DB Hatası: " . $e->getMessage());
            $error_message = "Veritabanı bağlantısında veya seferleri çekerken bir sorun oluştu.";
        }

        require __DIR__ . '/../company/companyDashboard.php';
        break;

    case 'company/trips/add':

        if (!isset($_SESSION['company_id']) || !$_SESSION['company_id']) {
            header('Location: /company');
            exit;
        }

        $message = '';
        $pdo_db_path = '/var/www/ticket.db'; 


        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $destination = trim($_POST['destination_city'] ?? '');
            $departure_city = trim($_POST['departure_city'] ?? '');
            $arrival_time = trim($_POST['arrival_time'] ?? '');
            $price = trim($_POST['price'] ?? '');
            $capacity = trim($_POST['capacity'] ?? '');
            $company_id = $_SESSION['company_id'];


            if (empty($destination) || empty($departure_city) || empty($arrival_time) || empty($capacity) || empty($price)) {
                $message = "Hata: Lütfen tüm alanları doldurun.";
            } else if (!is_numeric($price) || !is_numeric($capacity) || $price <= 0 || $capacity <= 0) {
                $message = "Hata: Fiyat ve Kapasite geçerli pozitif sayılar olmalıdır.";
            } else {
                try {

                    $sql = "INSERT INTO Trips (company_id,destination_city, arrival_time, departure_city, price, capacity,created_date) 
                        VALUES (:company_id,:destination_city, :arrival_time, :departure_city, :price, :capacity, :created_date)";

                    $stmt = $pdo->prepare($sql);

                    $stmt->execute([
                        ':company_id' => $company_id,
                        ':destination_city' => $destination,
                        ':arrival_time' => $arrival_time,
                        ':departure_city' => $departure_city,
                        ':price' => $price,
                        ':capacity' => $capacity,
                        ':created_date' => date('Y-m-d H:i:s')
                    ]);

                    header("Location: /company/dashboard");
                    exit();
                } catch (\PDOException $e) {
                    error_log("Sefer Ekleme Hatası: " . $e->getMessage());
                    $message = "Veritabanı Hatası: Sefer eklenemedi.";
                }
            }
        }

        require __DIR__ . '/../company/addTrips.php';
        break;

    case 'company/trips/delete':
        if (!isset($_SESSION['company_id']) || !$_SESSION['company_id']) {
            header('Location: /company'); 
            exit;
        }

        $trip_id = (int)($_GET['id'] ?? 0);
        $company_id = $_SESSION['company_id'];
        $message_key = 'dashboard_message';

        if ($trip_id === 0) {
            $_SESSION[$message_key] = ['type' => 'error', 'text' => "Hata: Silinecek sefer ID'si belirtilmedi."];
            header("Location: /company/dashboard");
            exit();
        }

        try {

            $sql = "DELETE FROM Trips WHERE id = :id AND company_id = :company_id";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':id'               => $trip_id,
                ':company_id'       => (int)$company_id
            ]);

            if ($stmt->rowCount() > 0) {
                $_SESSION[$message_key] = ['type' => 'success', 'text' => "Sefer başarıyla silindi."];
            } else {
                $_SESSION[$message_key] = ['type' => 'error', 'text' => "Hata: Sefer bulunamadı veya silme yetkiniz yok."];
            }
        } catch (\PDOException $e) {
            error_log("Sefer Silme DB Hatası: " . $e->getMessage());
            $_SESSION[$message_key] = ['type' => 'error', 'text' => "Veritabanı hatası: Sefer silinirken bir sorun oluştu."];
        }

        header("Location: /company/dashboard");
        exit();

    case 'company/trips/update':

        if (!isset($_SESSION['company_id']) || !$_SESSION['company_id']) {
            header('Location: /company');
            exit;
        }

        $message = null;
        $trip = null;
        $trip_id = ($_REQUEST['id'] ?? 0);
        $company_id = $_SESSION['company_id'];

        if ($trip_id === 0) {
            $message = "Hata: Düzenlenecek sefer ID'si belirtilmedi.";
            require __DIR__ . '/company/tripUpdate.php';
            break;
        }

        try {
            if ($_SERVER["REQUEST_METHOD"] == "POST") {

                $destination = trim($_POST['destination_city'] ?? '');
                $departure_city = trim($_POST['departure_city'] ?? '');
                $arrival_time = trim($_POST['arrival_time'] ?? '');
                $price = trim($_POST['price'] ?? '');
                $capacity = trim($_POST['capacity'] ?? '');

                if (empty($destination) || empty($departure_city) || empty($arrival_time) || empty($capacity) || empty($price)) {
                    $message = "Hata: Lütfen tüm alanları doldurun.";
                } else if (!is_numeric($price) || !is_numeric($capacity) || $price <= 0 || $capacity <= 0) {
                    $message = "Hata: Fiyat ve Kapasite geçerli pozitif sayılar olmalıdır.";
                } else {

                    $sql = "UPDATE Trips SET 
                            destination_city = :destination, 
                            departure_city = :departure, 
                            arrival_time = :arrival_time, 
                            price = :price, 
                            capacity = :capacity
                        WHERE id = :id AND company_id = :company_id"; 
                    $stmt = $pdo->prepare($sql);

                    $stmt->execute([
                        ':id'               => $trip_id,
                        ':company_id'       => $company_id,
                        ':destination'      => $destination,
                        ':departure'        => $departure_city,
                        ':arrival_time'     => $arrival_time,
                        ':price'            => $price,
                        ':capacity'         => $capacity
                    ]);

                    header("Location: /company/dashboard?success=Sefer başarıyla güncellendi.");
                    exit();
                }
            }

            $stmt = $pdo->prepare("
            SELECT id, destination_city, departure_city, arrival_time, price, capacity 
            FROM Trips 
            WHERE id = :id AND company_id = :company_id
        ");
            $stmt->execute([
                ':id' => $trip_id,
                ':company_id' => $company_id
            ]);
            $trip = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$trip) {
                $message = "Hata: Sefer bulunamadı veya düzenleme yetkiniz yok.";
            }
        } catch (\PDOException $e) {
            error_log("Sefer Güncelleme DB Hatası: " . $e->getMessage());
            $message = "Veritabanı hatası: İşlem tamamlanamadı.";
        }


        require __DIR__ . '/../company/tripUpdate.php';
        break;
    case 'company/coupons/add':
 
        if (!isset($_SESSION['company_id']) || !$_SESSION['company_id']) {
            header('Location: /company'); 
            exit;
        }

        $message = '';
        $company_id = $_SESSION['company_id'];

   
        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $code = trim($_POST['code'] ?? '');
            $discount = trim($_POST['discount'] ?? '');
            $usage_limit = trim($_POST['usage_limit'] ?? '');
            $expire_date = trim($_POST['expire_date'] ?? '');

   
            if (empty($code) || empty($discount) || empty($usage_limit) || empty($expire_date)) {
                $message = "Hata: Lütfen tüm alanları doldurun.";
            } elseif (!is_numeric($discount) || $discount <= 0 || $discount > 100) {
                $message = "Hata: İndirim oranı (discount) 1 ile 100 arasında bir sayı olmalıdır.";
            } elseif (!is_numeric($usage_limit) || (int)$usage_limit < 1) {
                $message = "Hata: Kullanım sınırı (usage limit) pozitif bir tamsayı olmalıdır.";
            } else {
                try {
    
                    $check_sql = "SELECT COUNT(*) FROM Coupons WHERE code = :code";
                    $check_stmt = $pdo->prepare($check_sql);
                    $check_stmt->execute([':code' => $code]);
                    if ($check_stmt->fetchColumn() > 0) {
                        $message = "Hata: Bu kupon kodu zaten kullanımda. Lütfen farklı bir kod deneyin.";
                    } else {

                        $sql = "INSERT INTO Coupons (code, discount, company_id, usage_limit, expire_date, created_at) 
                            VALUES (:code, :discount, :company_id, :usage_limit, :expire_date, :created_at)";

                        $stmt = $pdo->prepare($sql);

                        $stmt->execute([
                            ':code'         => $code,
                            ':discount'     => $discount,
                            ':company_id'   => $company_id,
                            ':usage_limit'  => $usage_limit,
                            ':expire_date'  => $expire_date,
                            ':created_at' => date('Y-m-d H:i:s')
                        ]);


                        header("Location: /company/dashboard?success=Yeni kupon ('{$code}') başarıyla eklendi.");
                        exit();
                    }
                } catch (\PDOException $e) {
                    error_log("Kupon Ekleme Hatası: " . $e->getMessage());
                    $message = "Veritabanı Hatası: Kupon eklenirken bir sorun oluştu.";
                }
            }
        }
        $coupons = [];

        try {

            $sql_list = "SELECT code, discount, usage_limit, expire_date FROM Coupons WHERE company_id = :company_id ORDER BY created_at DESC";
            $stmt_list = $pdo->prepare($sql_list);
            $stmt_list->execute([':company_id' => (int)$company_id]);
            $coupons = $stmt_list->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Kupon Listeleme Hatası: " . $e->getMessage());

            if (empty($message)) {
                $message = "Hata: Kupon listesi yüklenemedi.";
            }
        }
        require __DIR__ . '/../company/companyCouponsAdd.php';
        break;
 
    case 'bilet/al':

        
        $trip_id = (int) ($_GET['id'] ?? 0); 
        $user_id = (int) $_SESSION['user_id'];
        $trip_details = null; 
        
        $booked_seats = [];        
        $user_booked_seats = [];    
        if ($trip_id === 0) {
            header('Location: /'); 
            exit;
        }

        try {
            
            $trip_details = getTripDetailsById($pdo, $trip_id); 

            $booked_seats = getBookedSeatsByTripId($pdo, $trip_id);

            $user_booked_seats = getUserBookedSeats($pdo, $user_id, $trip_id); 
  

        } catch (\PDOException $e) {
            
        }

        require __DIR__ . '/trip_detail.php'; 
        break;
    case 'bilet/iptal':
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $user_id = (int) $_SESSION['user_id'];
        $message = "İptal işlemi başarısız."; 

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ticket_id = (int) ($_POST['ticket_id'] ?? 0);

            if ($ticket_id === 0) {
                 $message = "Geçersiz bilet numarası.";
            } else {
                try {

                    $sql_price = "SELECT total_price, trip_id, status FROM Tickets WHERE id = :id AND user_id = :user_id";
                    $stmt_price = $pdo->prepare($sql_price);
                    $stmt_price->execute([':id' => $ticket_id, ':user_id' => $user_id]);
                    $ticket_info = $stmt_price->fetch(PDO::FETCH_ASSOC);

                    if (!$ticket_info || $ticket_info['status'] !== 'confirmed') {
                         throw new \Exception("Bilet bulunamadı veya iptal edilemez durumda.");
                    }

                    $trip_details = getTripDetailsById($pdo, $ticket_info['trip_id']);
                    $departure_timestamp = strtotime($trip_details['arrival_time'] ?? null);
                    $kalan_saat = ($departure_timestamp - time()) / 3600;

                    if ($kalan_saat <= 4) {
                         throw new \Exception("Kalkışa 4 saatten az kaldığı için iptal edilemez.");
                    }

                    cancelTicket($pdo, $ticket_id, $user_id, $ticket_info['total_price']);
                    
                    $message = "Bilet başarıyla iptal edildi. " . number_format($ticket_info['total_price'], 2) . " TL bakiyenize iade edildi.";
                    
                } catch (\Exception $e) {
                    $message = htmlspecialchars($e->getMessage());
                }
            }
        }

        header("Location: /profile/tickets?message=" . urlencode($message));
        exit;
    case 'sefer/ara':


        $kalkis = trim($_GET['kalkis'] ?? '');
        $varis  = trim($_GET['varis'] ?? '');
        $tarih  = trim($_GET['tarih'] ?? '');
        $search_results = [];
        $search_error = null;


        if (empty($kalkis) || empty($varis) || empty($tarih)) {

            $search_error = "Lütfen kalkış, varış yeri ve tarihi seçin.";
        } elseif ($kalkis === $varis) {
            $search_error = "Kalkış ve varış şehirleri aynı olamaz.";
        } else {

            try {

                $search_results = searchTrips($pdo, $kalkis, $varis, $tarih);

                if (empty($search_results)) {
                    $search_error = "Seçilen kriterlere uygun sefer bulunamadı.";
                }
            } catch (\PDOException $e) {

                $search_error = "Sefer arama sırasında bir veritabanı hatası oluştu.";
                error_log("Search DB Error: " . $e->getMessage());
            } catch (\Exception $e) {
                $search_error = "Geçersiz arama parametresi.";
            }
        }


        require __DIR__ . '/detailSefer.php';
        break;
    case 'bilet/onayla':
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $user_id = (int) $_SESSION['user_id'];
            $trip_id = (int) ($_POST['trip_id'] ?? 0);

            $selected_seats_string = $_POST['selected_seats'] ?? '';
            $selected_seats = array_map('intval', explode(',', $selected_seats_string));
            $selected_seats = array_filter($selected_seats); 
            
            $coupon_code = trim($_POST['code'] ?? '');
            $discount_percentage = 0.0;
            $coupon_id = 0;
            
            if ($trip_id === 0 || empty($selected_seats)) { 
                $message = "Hata: Sefer veya koltuk seçimi eksik.";
                header("Location: /bilet/al?id={$trip_id}&error=" . urlencode($message)); 
                exit;
            }
            
            try {

                if (!empty($coupon_code)) {

                    
                    $coupon_details = getCouponDetails($pdo, $coupon_code);
                    
                    if (!$coupon_details) {
                        throw new \Exception("Kupon kodu geçersiz, süresi dolmuş veya kullanım limiti kalmamıştır.");
                    }

                    checkUserCouponUsage($pdo, (int)$coupon_details['id'], $user_id); 


                    $trip_company_id = getTripDetailsById($pdo, $trip_id); 
                    if ($coupon_details['company_id']) {
                        if ((int)$coupon_details['company_id'] !== $trip_company_id) {
                            throw new \Exception("Bu kupon bu firmada geçerli değildir.");
                        }
                    }

                    $discount_percentage = (float)$coupon_details['discount'];
                    $coupon_id = (int)$coupon_details['id'];
                }



                $unit_price = getTripPriceById($pdo, $trip_id);
                $sub_total = count($selected_seats) * $unit_price;
                

                $total_price = $sub_total;
                if ($discount_percentage > 0) {
                    $total_price = $sub_total * (1 - ($discount_percentage / 100));
                }
                
                $user_balance = getUserBalance($pdo, $user_id); 
                if ($user_balance < $total_price) {
                     throw new \Exception("Yetersiz bakiye! ({$total_price} TL gerekli)");
                }

                $ticket_id = purchaseTickets($pdo, $user_id, $trip_id, $selected_seats, $total_price);

                if ($coupon_id > 0) {
                    markCouponUsed($pdo, $coupon_id, $user_id); 
                }

                $message = "🎉 Bilet(ler) başarıyla satın alındı! İndirim: %" . number_format($discount_percentage, 0);
                header("Location: /profile/tickets?message=" . urlencode($message) . "&last_ticket_id=" . $ticket_id);
                exit;

            } catch (\Exception $e) {
                $message = htmlspecialchars($e->getMessage());
                header("Location: /bilet/al?id={$trip_id}&error=" . urlencode($message));
                exit;
            }
        } 

        header('Location: /');
        exit;
    case 'profile':

        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $user_id = (int) $_SESSION['user_id'];
        $user_data = getUserProfileById($pdo, $user_id); 
        $profile_message = null;
        $profile_error = null;


        if ($_SERVER['REQUEST_METHOD'] === 'POST') {


            $full_name = trim($_POST['full_name'] ?? '');
            $password = $_POST['password'] ?? '';
            $password_hash = null;

            if (empty($full_name)) {
                $profile_error = "Ad Soyad alanı boş bırakılamaz.";
            } else {
                try {

                    if (!empty($password)) {
                        $password_hash = password_hash($password, PASSWORD_DEFAULT);
                    }


                    updateProfile($pdo, $user_id, $full_name, $password_hash);


                    $_SESSION['user_name'] = $full_name;

                    $profile_message = "Profiliniz başarıyla güncellendi.";

                    $user_data = getUserProfileById($pdo, $user_id);
                } catch (\PDOException $e) {
                    error_log("Profile Update DB Error: " . $e->getMessage());
                    $profile_error = "Veritabanı hatası: Profil güncellenemedi.";
                }
            }
        }


        require __DIR__ . '/profile.php';
        break;
    case 'add-money':

        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $user_id = (int) $_SESSION['user_id'];
        $add_money_message = null;
        $add_money_error = null;
        $user_data = getUserProfileById($pdo, $user_id); 

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $amount = (float) ($_POST['balance'] ?? 0);
            $card_number = trim($_POST['card_number'] ?? '');

            if ($amount <= 0 || empty($card_number)) {
                $add_money_error = "Lütfen geçerli bir miktar ve kart numarası girin.";
            } elseif ($amount > 100000) {
                $add_money_error = "Tek seferde maksimum 10000 TL yüklenebilir.";
            } else {
                try {

                    addBalance($pdo, $user_id, $amount);

                    $add_money_message = number_format($amount, 2) . " TL başarıyla bakiyenize eklendi!";


                    $user_data = getUserProfileById($pdo, $user_id);
                } catch (\Exception $e) {
                    error_log("Add Balance DB Error: " . $e->getMessage());
                    $add_money_error = "Yükleme sırasında bir hata oluştu.";
                }
            }
        }

        require __DIR__ . '/add_money.php';
        break;
    case 'profile/tickets':

        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }

        $user_id = (int) $_SESSION['user_id'];
        $message = $_GET['message'] ?? null; 
        $last_ticket_id = $_GET['last_ticket_id'] ?? null; 

        $tickets = [];

        try {

            $tickets = getUserTickets($pdo, $user_id);
        } catch (\PDOException $e) {
            $message = "Biletler yüklenirken veritabanı hatası oluştu.";
            error_log("Tickets Load DB Error: " . $e->getMessage());
        }

        require __DIR__ . '/tickets.php';
        break;
    default:
        http_response_code(404);
        echo "Sayfa bulunamadı";
        break;
}
