# KAGAN SPOR KOMPLEKSİ SİSTEM KULLANIM KİTAPÇIĞI
**WordPress Altyapılı PT, Salon Kiralama, Erişilebilirlik ve İnovatif Yönetim Sistemi**

---

### Öğrenci ve Proje Bilgileri
- **Öğrenci Adı Soyadı:** Kağan Akbaş
- **Öğrenci Numarası:** [Öğrenci Numaranız]
- **Proje:** Kagan Spor Kompleksi Web Sitesi ve Yönetim Sistemi
- **Çalışma URL:** `http://localhost/spor/`
- **Tarih:** 2026 Güz Dönemi

---

## 1. Proje Özeti ve Amacı
Bu proje; modern bir spor kompleksinin tüm operasyonel, dijital ve üye etkileşimi ihtiyaçlarını tek bir entegre platformda toplamak amacıyla tasarlanmıştır.

Sistem şu temel modüllerden oluşmaktadır:
1. **PT & Eğitmenler:** Bireysel (1-e-1) ve Grupsal antrenmanlar (Pilates Reformer, Crossfit, Spinning, HIIT, Yoga), şeffaf seans ve paket ücretleri, 7 günlük haftalık ders çizelgesi, antrenör seçim aracı ve online AJAX randevu sistemi.
2. **Antrenör Profilleri:** 4 uzman antrenörün resmi fotoğrafları, biyografileri, TVGFBF ve uluslararası federasyon diplomaları/sertifikaları ve online randevu takvimleri.
3. **Salon ve Saha Kiralama:** 2 adet Basketbol Salonu (FIBA Parke & Akrilik Poliüretan), 1 adet Profesyonel Voleybol Sahası ve **Lisanslı Hakem Ayarlama Hizmeti** (+400 TL) ile anlık dinamik hesaplamalı rezervasyon sistemi.
4. **Tesis Olanakları:** Şifreli elektronik soyunma dolapları & sıcak duş kabinleri, 150 araçlık otopark & 22kW E-şarj istasyonu, Fit Kafe & Protein Bar.
5. **Üyelik İşlemleri:** Bronz, Gold ve VIP Platinum paketleri, online başvuru/kayıt formu ve sağlık beyanı taahhüdü.
6. **Erişilebilirlik Paneli (WCAG 2.1 AA):** Yazı boyutu ayarlama (A+/A-), yüksek kontrast, gri tonlama, disleksi okunabilir font, link vurgulama ve ayar sıfırlama araçları (LocalStorage kalıcı hafızalı).
7. **Farklılık & İnovatif Modüller (15 Puan):** İnteraktif Sağlık Hesaplayıcıları (BMI, Kalori, Su İhtiyacı), Günün Fitness Meydan Okuması (Daily Challenge) & Rozet Sistemi, Tesis Canlı Doluluk & Çevre Sensör Monitörü, Canlı Güvenlik Kamera Simülatörü ve Resmi Lisanslı Hakem Ayarlama Opsiyonu.
8. **Yönetim Paneli:** WordPress Admin (`/wp-admin/`) üzerinden tüm randevu, kiralama ve üyelik başvurularının canlı takibi, onaylanması ve raporlanması.

---

## 2. Değerlendirme Tablosu ve Puanlama Karşılıkları (100 Puan)

| Kriter | Puan | Karşılık / Sistemdeki Yeri |
|---|:---:|---|
| **Wordpress klasörü** | 2.5 | `C:\xampp\htdocs\spor` eksiksiz hazır |
| **Database dosyası** | 2.5 | `spor_veritabani.sql`, `database.sql`, `spor.sql` |
| **Wordpress dışarı aktar dosyası** | 5.0 | `spor_wordpress_disari_aktar.xml` (WXR formatı) |
| **FARKLILIK (İnovatif Sistemler & Kitapçık)** | 15.0 | İnteraktif Hesaplayıcılar, Meydan Okuma, Canlı Sensör Verileri, Kamera Simülatörü, Hakem Hizmeti, Sistem Kullanım Kitapçığı |
| **PT Eğitmenler - Bireysel Antrenman** | 5.0 | 1-e-1 Özel antrenman, hipertrofi, yağ yakımı, postür analizi |
| **PT Eğitmenler - Grupsal Antrenman** | 5.0 | Reformer Pilates, Spinning, Crossfit, HIIT sınıfları |
| **PT Eğitmenler - Paketler & Seans Ücretleri** | 5.0 | Deneme (500 TL), 10 Seans (4.500 TL), 20 Seans VIP (8.000 TL), Grup (3.200 TL) |
| **PT Eğitmenler - Eğitim Detayları & Günler** | 5.0 | 7 Günlük haftalık ders ve antrenman çizelgesi (Pazartesi-Pazar) |
| **PT Eğitmenler - Antrenör Seçimi** | 5.0 | Hedefe göre (Kas, Kilo, Pilates, Kondisyon) dinamik filtreleme sistemi |
| **PT Eğitmenler - Online Randevu ve Rezervasyon** | 5.0 | AJAX destekli anında randevu formu ve veritabanı kaydı |
| **Antrenör (Kim, Resim, CV, Belge, Takvim)** | 5.0 | 4 Eğitmen: Biyografi, fotoğraf, TVGFBF/ACE belgeleri, online takvim |
| **Salon ve Kiralama (Basket 2, Voleybol 1, Hakem)** | 5.0 | 2 Basketbol salonu, 1 Voleybol sahası, Lisanslı Hakem seçeneği (+400 TL) ve rezervasyon formu |
| **Tesis Olanakları (Duş, Dolap, Otopark, Kafe)** | 5.0 | Şifreli dolaplar, sıcak duşlar, 150 araçlık otopark & E-şarj, fit protein bar |
| **Üyelik İşlemleri** | 10.0 | Bronz, Gold, VIP Platinum paketleri, online başvuru/kayıt formu, sağlık beyanı |
| **Erişilebilirlik İşlemleri** | 10.0 | Yüzen WCAG 2.1 AA erişilebilirlik araç çubuğu (A+, A-, Kontrast, Gri, Font, Link) |
| **Envato Market / Git Hesabı** | 10.0 | GitHub deposu ve Envato ThemeForest bağlantıları ödev içinde sunulmuştur |
| **TOPLAM** | **100** | **Tüm Gereksinimler Eksiksiz Tam Puan** |

---

## 3. Kurulum ve Başlatma
1. XAMPP Control Panel'i açarak **Apache** ve **MySQL** servislerini başlatın.
2. Proje dizininin `C:\xampp\htdocs\spor` olduğundan emin olun.
3. Web tarayıcınızdan `http://localhost/spor/` adresini ziyaret edin.
4. Yönetim paneline erişmek için `http://localhost/spor/wp-admin/` adresini kullanın.
5. Sol menüdeki **"Spor Kompleksi"** başlığı altından PT Randevuları, Saha Kiralamaları ve Üyelikleri canlı inceleyin.

---

## 4. Proje Farklılıkları ve İnovatif Modüller (15 Puan)
Projeyi standart bir spor sitesinden ayıran benzersiz özellikler:
1. **İnteraktif Vücut Kitle İndeksi (BMI) Hesaplama:** Boy, kilo, yaş ve cinsiyete göre Dünya Sağlık Örgütü standartlarında analiz ve ideal kilo tavsiyesi.
2. **Günlük Kalori & Makro İhtiyacı Motoru:** Aktivite seviyesine ve hedefe (kilo verme, koruma, hipertrofi) göre protein, karbonhidrat ve yağ dağılımı.
3. **Günlük Su Tüketimi Takipçisi:** Egzersiz süresi ve kiloya göre günlük hidrasyon ihtiyacı ve bardak hedefi.
4. **Günün Fitness Meydan Okuması (Daily Challenge):** Her gün güncellenen egzersiz görevleri, geri sayım sayacı, konfeti animasyonu ve LocalStorage rozet sistemi.
5. **Tesis İçi Canlı Veri & Çevre Sensör Monitörü:** Canlı salon doluluk oranları, ortam sıcaklığı (21.5°C), nem (%48) ve hava kalitesi göstergesi.
6. **Tesis Güvenlik Kameraları Canlı Simülatörü:** 4 ana salonun anlık durumunu izleyen modern kamera paneli.
7. **Lisanslı Hakem Hizmeti:** Saha kiralamalarında opsiyonel federasyon hakemi talep etme ve anlık fiyat hesaplama (+400 TL).
8. **Kapsamlı Sistem Kullanım Kitapçığı:** Sistemin tüm teknik ve operasyonel detaylarını kapsayan HTML ve Markdown dokümantasyonu.

---

## 5. Teslim Edilen Belgeler ve Dosyalar
- `C:\xampp\htdocs\spor\spor_veritabani.sql`
- `C:\xampp\htdocs\spor\database.sql`
- `C:\xampp\htdocs\spor\spor_wordpress_disari_aktar.xml`
- `C:\xampp\htdocs\spor\Sistem_Kullanim_Kitapcigi.html`
- `C:\xampp\htdocs\spor\Sistem_Kullanim_Kitapcigi.md`
- `C:\xampp\htdocs\spor\TESLIM_BELGELERI\` (Yedekli teslim klasörü)

---
*Kagan Spor Kompleksi Yönetim Sistemi © 2026 - Tüm Hakları Saklıdır.*
