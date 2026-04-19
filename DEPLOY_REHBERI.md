# 🎿 SkiHub – Deploy Rehberi

## Proje Yapısı

```
SkiHub/
├── api/                    → Shared hosting'e yükle (/public_html/api/)
│   ├── .htaccess
│   ├── index.php           → Front controller
│   ├── config/
│   │   ├── app.php
│   │   └── database.php
│   ├── auth/
│   │   ├── JwtHelper.php
│   │   └── AuthController.php
│   ├── middleware/
│   │   ├── cors.php
│   │   └── router.php
│   ├── models/
│   ├── v1/
│   │   ├── leads/
│   │   ├── instructors/
│   │   ├── conversations/
│   │   ├── accounts/
│   │   ├── partners/
│   │   ├── stats/
│   │   └── webhook/
│   └── database/
│       └── schema.sql
├── panel/                  → Shared hosting'e yükle (/public_html/panel/)
│   ├── index.html
│   ├── style.css
│   └── app.js
├── bot/                    → VPS'e koy, çalıştır
│   ├── main.py
│   ├── config.py
│   ├── ai_conversation.py
│   ├── dm_sender.py
│   ├── account_manager.py
│   ├── scraper.py
│   ├── api_client.py
│   ├── requirements.txt
│   └── .env.example → .env (doldur)
├── setup.php               → Sadece kurulumda kullan, sonra SİL
└── PROJE_ANALIZ.md
```

---

## 🚀 Adım Adım Kurulum

### ADIM 1: MySQL Veritabanı Oluştur

DirectAdmin paneline gir (kayakhocam.com:2222):
1. **MySQL Management** → **Create Database**
2. DB Adı: `skihub` → Tam adı: `kayakh_skihub` olacak
3. Kullanıcı oluştur, şifre belirle
4. `api/database/schema.sql` dosyasını phpMyAdmin'e import et

### ADIM 2: API Dosyalarını Yükle

FTP ile bağlan:
- **Host:** kayakhocam.com
- **Kullanıcı:** kayakh
- **Şifre:** Ky3!dEfDx
- **Port:** 21

`api/` klasörünü → `/public_html/api/` olarak yükle

### ADIM 3: Config Güncelle

`api/config/database.php` dosyasını düzenle:
```php
'dbname'   => 'kayakh_skihub',   // Gerçek DB adı
'username' => 'kayakh_skihub',   // DB kullanıcısı
'password' => 'SIFREN',
```

`api/config/app.php` dosyasını düzenle:
```php
'jwt_secret'         => 'BURAYA_RANDOM_64_KARAKTER_YAZ',
'whatsapp_number'    => '+905XXXXXXXXX',
'bot_webhook_secret' => 'BURAYA_BOT_SECRET_YAZ',
```

### ADIM 4: Admin Şifresi Oluştur

`setup.php`'yi sunucuya yükle, tarayıcıdan çalıştır:
```
https://kayakhocam.com/setup.php
```
Sonra **setup.php'yi sunucudan sil!**

### ADIM 5: Panel Dosyalarını Yükle

`panel/` klasörünü → `/public_html/panel/` olarak yükle

`panel/app.js` içindeki API_BASE_URL'yi kontrol et:
```javascript
const API_BASE = 'https://kayakhocam.com/api/v1';
```

### ADIM 6: Panele Giriş Yap

```
https://kayakhocam.com/panel/
```
- E-posta: `admin@kayakhocam.com`
- Şifre: `setup.php`'de belirlediğin şifre

---

### ADIM 7: Bot Kurulumu (VPS)

```bash
# VPS'te:
git clone ... skihub-bot
cd skihub-bot/bot

# Python kurulum
python -m venv venv
source venv/bin/activate  # Linux/Mac
pip install -r requirements.txt

# Config
cp .env.example .env
nano .env  # API URL, OpenAI key, WhatsApp numarası vs. doldur

# Başlat
python main.py

# Arka planda çalıştır (screen veya systemd)
screen -S skihub-bot python main.py
```

---

## 🔐 Güvenlik Kontrol Listesi

- [ ] `setup.php` sunucudan silindi
- [ ] `jwt_secret` güçlü ve unique
- [ ] `bot_webhook_secret` güçlü ve unique
- [ ] DB şifresi güçlü
- [ ] `.env` dosyası `.gitignore`'a eklendi
- [ ] SSL/HTTPS aktif (kayakhocam.com için Let's Encrypt)

---

## 📡 API Endpoint Referansı

| Method | URL | Açıklama |
|--------|-----|----------|
| POST | `/auth/login` | Giriş yap |
| GET | `/leads` | Lead listesi |
| POST | `/leads` | Yeni lead |
| PUT | `/leads/{id}/status` | Statü güncelle |
| POST | `/leads/{id}/tags` | Etiket ekle |
| GET | `/instructors` | Hoca listesi |
| GET | `/accounts` | IG hesapları |
| GET | `/partners` | Partner listesi |
| GET | `/stats` | Dashboard istatistikleri |
| GET | `/export` | CSV dışa aktar |
| POST | `/webhook/dm` | Bot: DM bildir |
| POST | `/webhook/conversation` | Bot: Konuşma güncelle |
| POST | `/webhook/scrape` | Bot: Toplu import |
