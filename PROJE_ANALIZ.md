# 🎿 SkiHub – Proje Analiz Belgesi

> **Oluşturulma:** 18 Nisan 2026  
> **Geliştirici:** Berkay Güner / Nodistry.com  
> **Müşteri Sitesi:** kayakhocam.com  
> **Bütçe:** $1.500 USD (anahtar teslim, çalışır sistemde)  
> **Süre:** 7–10 iş günü

---

## 📌 Proje Özeti

Müşteri, **kayakhocam.com** sitesi üzerinden kayak eğitmeni (hoca) ve kayak dersi/ekipman kiralama isteyen müşterileri otomatik olarak eşleştiren, komisyon bazlı gelir modeline dayalı bir sistem istemektedir.

Hedef:
- Lead toplamak **değil**, kullanıcıyı **aksiyona götürmek**
- Instagram DM → AI konuşma → siteye/WhatsApp'a yönlendirme → **satış**

---

## 🧩 3 Ana Modül

---

### 1️⃣ BOT & LEAD SİSTEMİ ($600)

#### 1.1 Instagram DM Otomasyonu
- **Çoklu hesap desteği:** Aynı anda 10–15 Instagram hesabı (VPS üzerinde)
- **Günlük mesaj limitleri:**
  - Yeni hesaplar: 10–15 DM/gün
  - Eski/oturmuş hesaplar: 30–50 DM/gün
- **Mesaj varyasyonları:** Aynı mesajın birden fazla versiyonu → ban riskini azaltma
- **Hedef kitle:** Kayak dersi almak isteyen potansiyel müşteriler (Instagram yorumları, postlar, hashtagler, TikTok/forum niyeti olan kullanıcılar)

#### 1.2 AI Konuşma Sistemi (Dönüşüm Odaklı)
Klasik bot değil, **konuşmayı satışa götüren akıllı sistem:**

```
Adım 1: DM gönderilir (kişiselleştirilmiş açılış mesajı)
Adım 2: Kullanıcı yanıt verirse AI devreye girer
  → Seviye sor: "Başlangıç / Orta / İleri seviye misiniz?"
  → Tarih sor: "Ne zaman düşünüyorsunuz?"
  → Kişi sayısı sor: "Kaç kişilik ders olacak?"
Adım 3: Bilgiler alındıktan sonra:
  → "Sana uygun hocayı seçtim!" mesajı (dinamik, kişiselleştirilmiş)
Adım 4: Yönlendirme:
  → kayakhocam.com linki
  → veya WhatsApp numarası
```

#### 1.3 Hoca Tarama & Toplama (Hoca Havuzu)
- **Kaynaklar:** Instagram, LinkedIn, Google Maps
- **Arama terimleri:** "kayak eğitmeni", "ski instructor", "Uludağ/Palandöken kayak hocası"
- **Çekilen veriler:**
  - Profil bilgisi (isim, bio)
  - Telefon / DM linki
  - Lokasyon
- **Çıktı:** CRM'de "Hoca Havuzu" oluşur

#### 1.4 CRM Paneli
| Özellik | Detay |
|---|---|
| **Statüler** | DM Atıldı → Konuşuluyor → Siteye Yönlendirildi → WhatsApp'a Geçti |
| **Etiketleme** | Başlangıç Seviye / Orta / İleri Seviye |
| **Export** | Tüm konuşma ve kullanıcı verisi dışa aktarılabilir (CSV/Excel) |
| **Metrikler** | Kaç hoca bulundu, kaç DM atıldı, kaç cevap geldi, kaç müşteriye dönüştü |

---

### 2️⃣ GROWTH PARTNER SİSTEMİ ($600)

#### 2.1 Referral Sistemi
- Her partner için **benzersiz ID/link** üretimi
- Yönlendirme takibi (hangi linkten kaç müşteri geldi)

#### 2.2 Komisyon Mantığı (MVP)
- Basit komisyon hesaplama (MVP seviyesinde)
- İleri geliştirmede detaylandırılacak

#### 2.3 Partner Paneli
- Kazanç görüntüleme
- Yönlendirilen kullanıcı sayısı

#### 2.4 Admin Paneli
- Genel istatistikler
- Partner yönetimi

---

### 3️⃣ DİL ENTEGRASYONU ($300)

- **Türkçe, İngilizce, Almanca** desteği
- Arayüz + temel içerik çevirileri
- (Almanca eklenmesi muhtemelen yabancı kayakçı segmentini hedeflediği için)

---

## 🔌 Teknik Mimari Gereksinimleri (KRİTİK)

Müşteri, sistemi **ileride mobil uygulamaya bağlamayı** planlamaktadır. Bu nedenle mimari şu şekilde kurulmalıdır:

| Gereklilik | Açıklama |
|---|---|
| **API Tabanlı** | Tüm fonksiyonlar REST API / Webhook ile dış sistemlere açık olacak |
| **Modüler yapı** | Her servis bağımsız çalışabilir olacak |
| **Genişletilebilir** | Yeni özellikler kolayca eklenebilir |
| **Mobil uyumlu veri yapısı** | Kullanıcı, sipariş, komisyon verileri mobil uygulama ile senkron |
| **Bağımsız servis mantığı** | Mikroservis yaklaşımı veya modüler monolith |

**Veri modelleri:**
- `Kullanıcı` (lead/müşteri)
- `Hoca` (eğitmen havuzu)
- `Sipariş` (rezervasyon)
- `Komisyon` (partner kazanç)
- `Konuşma` (DM geçmişi)

---

## 🔄 MVP Öncelikli Akış (En Kritik)

```
[Instagram] 
    ↓ DM atılır (kişiselleştirilmiş)
[Kullanıcı yanıt verir]
    ↓ AI konuşma başlar
[Seviye / Tarih / Kişi Sayısı alınır]
    ↓ "Sana uygun hocayı seçtim!" mesajı
[Yönlendirme]
    ├─→ kayakhocam.com (rezervasyon formu)
    └─→ WhatsApp
[Satış / Komisyon]
```

---

## 🏔️ Ekipman Kiralama (Son Dakika Eklendi!)

> ⚠️ Müşteri 18 Nisan'da ekledi: "Kayak hocası ve **ekipman satışı** sadece hoca pazarı değil. Ekipman kiralayıp hoca istemeyen de çok kişi var."

Bu demek oluyor ki CRM ve yönlendirme sistemi **iki senaryoyu** kapsayacak:
1. **Hoca + Ders** isteyenler
2. **Sadece Ekipman Kiralama** isteyenler

AI konuşmadaki soru akışı buna göre dallanacak.

---

## ⚠️ Riskler & Notlar

| Risk | Açıklama |
|---|---|
| **Instagram Ban Riski** | Platform politikalarına aykırı olabilir. Çoklu hesap + mesaj varyasyonu + günlük limitlerle minimize edilir ama sıfır risk değildir. |
| **MVP Kapsam Sınırı** | Bu sistem MVP'dir. İleri geliştirmeler (Faz 2-3) ayrıca konuşulacak. |
| **Kaynak Kod** | Müşteri, kayakhocam.com kaynak kodlarını paylaşacak (FTP bilgileri verildi) |
| **Ekipman Modülü** | Son anda eklendi, kapsama dahil edilmeli mi ayrıca netleştirilmeli |

### FTP / Panel Erişim Bilgileri
| Alan | Değer |
|---|---|
| **Site** | kayakhocam.com |
| **Panel** | kayakhocam.com:2222 |
| **Şifre** | Ky3!dEfDx (FTP ve panel aynı) |

---

## 📅 Faz Planı

### Faz 1 – MVP (7 iş günü)
- [ ] Hoca tarama (Instagram ağırlıklı) → Hoca havuzu
- [ ] DM otomasyon motoru (çoklu hesap, limitli)
- [ ] Basit AI konuşma akışı (seviye/tarih/kişi → yönlendirme)
- [ ] CRM paneli (statüler, etiketler, export)
- [ ] kayakhocam.com entegrasyonu (yönlendirme linkleri)
- [ ] WhatsApp yönlendirme

### Faz 2 (Sonraki Aşama)
- [ ] AI konuşma geliştirme
- [ ] Müşteri bulma sistemi (TikTok, forum, Google)
- [ ] WhatsApp bot entegrasyonu

### Faz 3 (İleri Geliştirme)
- [ ] Gelişmiş panel & raporlama
- [ ] Otomasyon + optimizasyon
- [ ] Mobil uygulama API bağlantısı

---

## 💰 Ödeme Şartları

- **Ödeme yapılmaz** → sistem çalışır şekilde teslim edilmeden
- Tüm kodlar, paneller ve erişimler proje sahibine ait
- Tam yetki devri yapılacak

---

## ❓ Açık Kalan Sorular (Netleştirilmesi Gerekenler)

1. **Ekipman kiralama modülü** MVP'ye dahil mi? Ayrı bir faz mı?
2. Kayakhocam.com mevcut teknik altyapısı nedir? (WordPress, custom PHP vb.)
3. AI konuşma için hangi model kullanılacak? (OpenAI GPT, yerel model vb.)
4. Partner sistemi MVP'de aktif mi yoksa Faz 2'ye mi alınsın?
5. Dil entegrasyonu sadece panel mi, yoksa DM mesajları da çok dilli mi olacak?

---

*Bu belge WhatsApp konuşma transkriptleri analiz edilerek oluşturulmuştur. Son güncelleme: 18 Nisan 2026*
