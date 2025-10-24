# YouTicket Projesi

YouTicket, bilet yönetimi için geliştirilmiş bir web uygulamasıdır.  
Backend PHP, frontend HTML/JavaScript/Bootstrap ile hazırlanmıştır ve SQLite veritabanı kullanmaktadır. Docker ile container ortamında çalıştırılabilir.

---

## Admin Paneli

Admin paneline aşağıdaki bilgilerle giriş yapabilirsiniz:

- **URL:** `/admin`  
- **Email:** `admin@gmail.com`  
- **Şifre:** `123456`

> Lütfen şifreyi güvenli bir şekilde saklayın ve üretim ortamında değiştirmeyi unutmayın.

---

## Kurulum

1. Projeyi klonlayın:  
```bash
git clone https://github.com/Yusufemretek/YouTicket.git


Docker ve Docker Compose kullanarak container’ları başlatın:

docker-compose up -d


Tarayıcıdan http://localhost:8080 adresine giderek uygulamayı kullanabilirsiniz.