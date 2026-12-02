<?php
// Load all strings
$extracted = json_decode(file_get_contents(__DIR__ . '/extracted_strings.json'), true);
$base = json_decode(file_get_contents(__DIR__ . '/translations_full.json'), true);

// Remove problematic single words that corrupt other words
$blacklisted = [
    've', 'TL', 'Saat', 'sn', 'kişi', 'Demir', 'Orta', 'Az', 'Çok', 'veya', 'ile', 'için', 'gün', 'tamamlandı'
];
foreach ($blacklisted as $b) {
    unset($base[$b]);
}

// Add clean, precise mappings for all UI phrases
$clean_map = [
    // Brand & Topbar
    'Kagan Spor Kompleksi' => 'Kagan Sports Complex',
    'KAGAN SPOR KOMPLEKSİ' => 'KAGAN SPORTS COMPLEX',
    'KAGAN SPOR KOMPLEKSİ - OSMANGAZİ / BURSA' => 'KAGAN SPORTS COMPLEX - OSMANGAZI / BURSA',
    'Kagan Spor Kompleksi - Osmangazi / Bursa' => 'Kagan Sports Complex - Osmangazi / Bursa',
    'NEWS :Yeni Sezon Bireysel ve Grupsal PT Kayitlari Acildi! Lisansli Hakemli Saha Kiralama Aktif.' => 'NEWS: New Season Individual & Group PT Registrations Open! Licensed Referee Court Rental Active.',
    'NEWS: Yeni Sezon Bireysel ve Grupsal PT Kayıtları Açıldı! Lisanslı Hakemli Saha Kiralama Aktif.' => 'NEWS: New Season Individual & Group PT Registrations Open! Licensed Referee Court Rental Active.',
    'Yeni Sezon Bireysel ve Grupsal PT Kayıtları Açıldı! Lisanslı Hakemli Saha Kiralama Aktif.' => 'New Season Individual & Group PT Registrations Open! Licensed Referee Court Rental Active.',
    'FOLLOW US :' => 'FOLLOW US :',
    'Aydınlık' => 'Light',
    'Karanlık' => 'Dark',

    // Navigation Menu
    'ANA SAYFA' => 'HOME',
    'Ana Sayfa' => 'Home',
    'PT & EĞİTMENLER' => 'PT & TRAINERS',
    'PT & Eğitmenler' => 'PT & Trainers',
    'ANTRENÖRLERİMİZ' => 'OUR TRAINERS',
    'Antrenörlerimiz' => 'Our Trainers',
    'SALON VE KİRALAMA' => 'COURTS & RENTALS',
    'Salon ve Kiralama' => 'Courts & Rentals',
    'TESİS OLANAKLARI' => 'FACILITIES',
    'Tesis Olanakları' => 'Facilities',
    'ÜYELİK İŞLEMLERİ' => 'MEMBERSHIP',
    'Üyelik İşlemleri' => 'Membership',
    'GITHUB & ENVATO' => 'GITHUB & ENVATO',
    'GitHub & Envato' => 'GitHub & Envato',
    'TESİS KAMERALARI' => 'GYM CAMERAS',
    'Tesis Kameraları' => 'Gym Cameras',

    // Hero Section
    '🏆 EN İYİ SPOR KOMPLEKSİ DENEYİMİ' => '🏆 THE BEST SPORTS COMPLEX EXPERIENCE',
    'GÜCÜNÜ VE SINIRLARINI KEŞFET!' => 'DISCOVER YOUR STRENGTH AND LIMITS!',
    'GÜCÜNÜ VE SINIRLARINI' => 'YOUR STRENGTH AND LIMITS',
    'KEŞFET!' => 'DISCOVER!',
    'Kagan Spor Kompleksi; uzman PT kadrosu, modern basketbol ve voleybol salonları, lisanslı hakemli maç imkanı, hijyenik soyunma alanları ve sağlıklı protein barı ile hedeflerinize ulaşmanız için tasarlandı.' => 'Kagan Sports Complex; designed to help you achieve your goals with expert PT staff, modern basketball and volleyball courts, licensed referee matches, hygienic changing rooms and a healthy protein bar.',
    '💪 PT ve Eğitimleri İncele' => '💪 Explore PT & Training',
    'PT ve Eğitimleri İncele' => 'Explore PT & Training',
    '🏀 Saha Kiralama & Hakem' => '🏀 Court Rental & Referee',
    'Saha Kiralama & Hakem' => 'Court Rental & Referee',
    '⭐ Üyelik Başvurusu' => '⭐ Membership Application',
    'Üyelik Başvurusu' => 'Membership Application',

    // 4 Quick Feature Cards
    'BİREYSEL & GRUP PT' => 'INDIVIDUAL & GROUP PT',
    'Bireysel & Grup PT' => 'Individual & Group PT',
    'Sertifikalı antrenörlerle kişiye özel 1-e-1 ve grup dersleri.' => 'Personalized 1-on-1 and group classes with certified trainers.',
    '2 BASKETBOL SALONU' => '2 BASKETBALL COURTS',
    '2 Basketbol Salonu' => '2 Basketball Courts',
    'FIBA standartlarında parke ve akrilik zeminli modern sahalar.' => 'Modern FIBA-standard parquet and acrylic-floored courts.',
    'VOLEYBOL SAHASI' => 'VOLLEYBALL COURT',
    'Voleybol Sahası' => 'Volleyball Court',
    'Şok emici esnek zemin ve profesyonel file donanımı.' => 'Shock-absorbing flexible floor and professional net equipment.',
    'HAKEM AYARLAMA' => 'REFEREE SERVICE',
    'Hakem Ayarlama' => 'Referee Service',
    'Maç ve turnuvalarınız için federasyon lisanslı resmi hakemler.' => 'Licensed federation referees for your matches and tournaments.',

    // Farklılık / İnovasyon Banner
    '⭐ ÖDEV DEĞERLENDİRME: FARKLILIK & İNOVATİF SİSTEMLER (15 PUAN)' => '⭐ PROJECT EVALUATION: INNOVATIVE FEATURES & DISTINCTION (15 POINTS)',
    'Kagan Spor Kompleksi Farklılık ve İnovasyon Özellikleri' => 'Kagan Sports Complex Distinction & Innovation Features',
    'Standart bir spor sitesinin ötesine geçerek projeyi benzersiz kılan yenilikçi özellikler: İnteraktif Sağlık & Fitness Hesaplayıcıları (BMI, Kalori, Su İhtiyacı), Günün Fitness Meydan Okuması (Daily Challenge), Tesis Canlı Doluluk & Çevre Sensör Monitörü, Federasyon Lisanslı Hakem Ayarlama (+400 TL) ve WCAG 2.1 AA Erişilebilirlik Paneli.' => 'Innovative features that set this project apart from standard sports sites: Interactive Health & Fitness Calculators (BMI, Calories, Water Needs), Daily Workout Challenge, Facility Live Occupancy & Environmental Sensor Monitor, Federation Licensed Referee Booking (+400 TL) and WCAG 2.1 AA Accessibility Panel.',
    '🧮 Sağlık Hesaplayıcıları' => '🧮 Health Calculators',
    'Sağlık Hesaplayıcıları' => 'Health Calculators',
    '🏆 Günlük Meydan Okuma' => '🏆 Daily Challenge',
    'Günlük Meydan Okuma' => 'Daily Challenge',
    '📡 Canlı Sensör & Kameralar' => '📡 Live Sensors & Cameras',
    'Canlı Sensör & Kameralar' => 'Live Sensors & Cameras',
    '🏁 Lisanslı Hakem Hizmeti' => '🏁 Licensed Referee Service',
    'Lisanslı Hakem Hizmeti' => 'Licensed Referee Service',
    '📖 Sistem Kullanım Kitapçığı (HTML)' => '📖 System User Manual (HTML)',
    'Sistem Kullanım Kitapçığı (HTML)' => 'System User Manual (HTML)',

    // PT Section
    'PT EĞİTMENLER & PROGRAMLAR' => 'PT TRAINERS & PROGRAMS',
    'Hedefinize Özel Antrenman Çözümleri' => 'Training Solutions Tailored to Your Goals',
    'Bireysel performans koçluğu veya motive edici grup dinamizmiyle antrenmanlarınızı bir üst seviyeye taşıyın.' => 'Take your training to the next level with individual performance coaching or motivating group dynamics.',
    'BİREYSEL PT' => 'INDIVIDUAL PT',
    'GRUP DERSLERİ' => 'GROUP CLASSES',
    '1-e-1 Bireysel Antrenman' => '1-on-1 Personal Training',
    'Tamamen sizin vücut yapınıza, kondisyonunuza ve hedefinize özel birebir koçluk.' => 'Completely personalized 1-on-1 coaching tailored to your body, fitness level, and goals.',
    'Kişiye Özel Program:' => 'Custom Program:',
    'Kişiye Özel Program' => 'Custom Program',
    'Hipertrofi (kas kazanımı), yağ yakımı, postür düzeltme.' => 'Hypertrophy (muscle gain), fat loss, posture correction.',
    'Vücut Analizi:' => 'Body Analysis:',
    'Vücut Analizi' => 'Body Analysis',
    'Tanita profesyonel yağ-kas-su ölçümü ve aylık gelişim takibi.' => 'Tanita professional fat-muscle-water analysis and monthly progress tracking.',
    'Beslenme Danışmanlığı:' => 'Nutrition Guidance:',
    'Beslenme Danışmanlığı' => 'Nutrition Guidance',
    'Hedefe uygun makro/mikro beslenme planlaması.' => 'Macro/micro nutrition planning tailored to your goals.',
    'Esnek Saatler:' => 'Flexible Hours:',
    'Esnek Saatler' => 'Flexible Hours',
    'Eğitmeninizle ortak takvim üzerinden seans planlama.' => 'Session scheduling via shared calendar with your trainer.',
    'Bireysel PT Randevusu Al' => 'Book Individual PT Session',
    'Grupsal Antrenmanlar & Stüdyo' => 'Group Training & Studio',
    'Yüksek enerjili grup dinamizmi ve müzik eşliğinde motivasyon dolu sınıflar.' => 'High-energy group dynamics and motivating classes with music.',
    'Mat & Reformer Pilates:' => 'Mat & Reformer Pilates:',
    'Omurga sağlığı, esneklik ve merkez bölge kuvveti (Kontenjan: 8 kişi).' => 'Spine health, flexibility and core strength (Capacity: 8 persons).',
    'Crossfit & WOD:' => 'Crossfit & WOD:',
    'Güç, patlayıcılık ve kardiyovasküler dayanıklılık (Kontenjan: 12 kişi).' => 'Strength, explosiveness and cardiovascular endurance (Capacity: 12 persons).',
    'Spinning / Indoor Cycling:' => 'Spinning / Indoor Cycling:',
    'Yüksek kalori yakımı ve bacak dayanıklılığı (Kontenjan: 15 kişi).' => 'High calorie burn and leg endurance (Capacity: 15 persons).',
    'Yoga & HIIT:' => 'Yoga & HIIT:',
    'Zihinsel denge, esneklik ve metabolik hızlandırma.' => 'Mental balance, flexibility and metabolic boost.',
    'Haftalık Ders Programını Gör' => 'View Weekly Class Schedule',

    // PT Pricing
    'ŞEFFAF FİYATLANDIRMA' => 'TRANSPARENT PRICING',
    'PT Paketleri ve Seans Ücretleri' => 'PT Packages & Session Fees',
    'Hedefinize en uygun seans paketini avantajlı fiyatlarla seçin.' => 'Choose the most suitable session package at great prices.',
    'Deneme Seansı' => 'Trial Session',
    'Antrenör ve salonu tanıma' => 'Meet the trainer and facility',
    '50 Dk 1-e-1 Antrenman' => '50 Min 1-on-1 Workout',
    'Temel Kondisyon Analizi' => 'Basic Conditioning Analysis',
    'Tesis ve Duş Kullanımı' => 'Facility & Shower Access',
    'Dolap ve Havlu Servisi' => 'Locker & Towel Service',
    'Seans Al' => 'Book Session',
    '10 Seans PT Paketi' => '10-Session PT Package',
    'Seans başı 450 TL' => '450 TL per session',
    '10 x 50 Dk Özel Ders' => '10 x 50 Min Private Sessions',
    'Kişiye Özel Beslenme Planı' => 'Custom Nutrition Plan',
    'Tanita Vücut Ölçümü' => 'Tanita Body Analysis',
    '2 Ay Geçerlilik Süresi' => '2 Months Validity',
    'Paket Seç' => 'Select Package',
    'EN ÇOK TERCİH EDİLEN' => 'MOST POPULAR',
    '20 Seans VIP Paket' => '20-Session VIP Package',
    'Seans başı 400 TL (Avantajlı)' => '400 TL per session (Best Value)',
    '20 x 50 Dk Bireysel PT' => '20 x 50 Min Individual PT',
    'Tam Kapsamlı Vücut & Postür Takibi' => 'Comprehensive Body & Posture Tracking',
    'Özel Diyetisyen Beslenme Listesi' => 'Special Dietitian Meal Plan',
    '4 Ay Geçerlilik + 2 Telafi Dersi' => '4 Months Validity + 2 Make-up Classes',
    'Protein Bar İndirim Kuponu' => 'Protein Bar Discount Coupon',
    'VIP Paketi Al' => 'Get VIP Package',
    'Grup Dersi (Aylık Sınırsız)' => 'Group Class (Monthly Unlimited)',
    'Tüm stüdyo sınıfları dahil' => 'All studio classes included',
    'Sınırsız Pilates & Reformer' => 'Unlimited Pilates & Reformer',
    'Sınırsız Spinning & Crossfit' => 'Unlimited Spinning & Crossfit',
    'Yoga & HIIT Seansları' => 'Yoga & HIIT Sessions',
    'Haftalık 28 Farklı Ders Seçeneği' => '28 Different Classes Weekly',
    'Kayıt Ol' => 'Register',

    // Weekly Schedule
    'DERS VE EĞİTİM PROGRAMI' => 'CLASS & TRAINING SCHEDULE',
    'Haftalık Grup & PT Eğitim Çizelgesi' => 'Weekly Group & PT Training Schedule',
    'Ders süreleri 50 dakikadır. Dersler başlamadan 10 dakika önce stüdyoda hazır bulunulması rica olunur.' => 'Classes are 50 minutes. Please arrive 10 minutes before class starts.',
    'Saat' => 'Time',
    'Pazartesi' => 'Monday',
    'Salı' => 'Tuesday',
    'Çarşamba' => 'Wednesday',
    'Perşembe' => 'Thursday',
    'Cuma' => 'Friday',
    'Cumartesi' => 'Saturday',
    'Pazar' => 'Sunday',
    'Morning Spinning' => 'Morning Spinning',
    'Sabah Yogası' => 'Morning Yoga',
    'Power Cycling' => 'Power Cycling',
    'Weekend WOD' => 'Weekend WOD',
    'Serbest Çalışma' => 'Free Workout',
    'Reformer Pilates' => 'Reformer Pilates',
    'Fonksiyonel HIIT' => 'Functional HIIT',
    'Pilates Matwork' => 'Pilates Matwork',
    'Yin Yoga & Esneme' => 'Yin Yoga & Stretch',
    '1-e-1 Özel PT Seansları' => '1-on-1 Private PT Sessions',
    'Night Cycling' => 'Night Cycling',
    'Crossfit / WOD' => 'Crossfit / WOD',
    'Crossfit / Strength' => 'Crossfit / Strength',
    'Full Body Blast' => 'Full Body Blast',
    'Basketbol / Turnuva' => 'Basketball / Tournament',
    'Voleybol / Turnuva' => 'Volleyball / Tournament',
    'Mert Yılmaz / Bireysel' => 'Mert Yılmaz / Individual',
    'Burak Demir / Bireysel' => 'Burak Demir / Individual',
    'Gamze Çelik / Bireysel' => 'Gamze Çelik / Individual',
    'Tüm Eğitmenler' => 'All Trainers',
    'Randevulu Seanslar' => 'By Appointment',
    '(15 Kişi)' => '(15 Persons)',
    '(12 Kişi)' => '(12 Persons)',
    '(10 Kişi)' => '(10 Persons)',
    '(8 Kişi)' => '(8 Persons)',

    // Trainer Select & Booking
    'ANTRENÖRÜNÜ BELİRLE' => 'CHOOSE YOUR TRAINER',
    'Hedefine Göre Antrenörünü Seç' => 'Choose Your Trainer by Goal',
    'Hedefiniz ne olursa olsun, uzman antrenörlerimiz size eşlik etmeye hazır. Aşağıdaki kriterlere göre eğitmeninizi filtreleyebilir, online randevu formunu doldurarak hemen ilk adımınızı atabilirsiniz.' => 'Whatever your goal, our expert trainers are ready to guide you. Filter your trainer according to the criteria below and take your first step by filling out the online booking form.',
    'Hedefe Göre Filtrele:' => 'Filter by Goal:',
    'Tümü' => 'All',
    'Kas Kazanımı' => 'Muscle Gain',
    'Kilo Verme & HIIT' => 'Weight Loss & HIIT',
    'Pilates & Postür' => 'Pilates & Posture',
    'Kondisyon & Crossfit' => 'Conditioning & Crossfit',
    'Baş Antrenör / Kas' => 'Head Trainer / Muscle',
    'CrossFit Koçu' => 'CrossFit Coach',
    'Fonksiyonel / Kilo' => 'Functional / Weight Loss',
    'Pilates / Postür' => 'Pilates / Posture',
    'ONLINE RANDEVU FORMU' => 'ONLINE BOOKING FORM',
    '🗓️ Online PT & Randevu Formu' => '🗓️ Online PT & Booking Form',
    'Bireysel PT ve Grup Dersi Randevusu' => 'Individual PT & Group Class Booking',
    'Antrenörünüzü ve uygun zamanınızı belirleyin, anında onay alalım.' => 'Select your trainer and suitable time, get instant confirmation.',
    'Antrenör Seçiniz *' => 'Select Trainer *',
    'Eğitim Tipi *' => 'Training Type *',
    'Bireysel PT (1-e-1)' => 'Individual PT (1-on-1)',
    'Pilates Reformer (Bireysel)' => 'Pilates Reformer (Individual)',
    'Grup Dersi Katılımı' => 'Group Class Participation',
    'Ücretsiz Deneme Seansı' => 'Free Trial Session',
    'Randevu Tarihi *' => 'Appointment Date *',
    'Saat Dilimi *' => 'Time Slot *',
    'Adınız Soyadınız *' => 'Full Name *',
    'Adınız Soyadınız' => 'Full Name',
    'Ad Soyad' => 'Full Name',
    'Telefon Numaranız *' => 'Phone Number *',
    'E-posta Adresiniz' => 'Email Address',
    'adiniz@eposta.com' => 'yourname@email.com',
    'Hedefiniz / Ek Notlar' => 'Your Goal / Additional Notes',
    'Kilo verme, kas kütlesi, sakatlık durumu vb...' => 'Weight loss, muscle hypertrophy, injury status etc...',
    'Randevuyu Onayla ve Kaydet' => 'Confirm and Save Appointment',

    // Trainers
    'UZMAN KADROMUZ' => 'OUR EXPERT TEAM',
    'Antrenörlerimiz ve Başarı Hikayeleri' => 'Our Trainers and Success Stories',
    'Akademik geçmişe, federasyon lisanslarına ve uluslararası sertifikalara sahip profesyonel antrenör ekibimizle tanışın.' => 'Meet our professional training team with academic backgrounds, federation licenses, and international certifications.',
    'Baş Antrenör & Vücut Geliştirme Uzmanı' => 'Head Trainer & Bodybuilding Specialist',
    'Hipertrofi' => 'Hypertrophy',
    'Kuvvet Gelişimi' => 'Strength Development',
    'Yarışma Hazırlığı' => 'Competition Prep',
    'Özgeçmiş:' => 'Biography:',
    'Marmara Üniversitesi BESYO mezunudur. 11 yıllık profesyonel antrenörlük kariyerinde yüzlerce sporcuya kilo alma, kas kütlesi artırma ve postür iyileştirme koçluğu yapmıştır.' => 'Graduated from Marmara University School of Physical Education and Sports. In his 11-year professional coaching career, he has coached hundreds of athletes in weight gain, muscle hypertrophy, and posture correction.',
    'Sertifika ve Resmi Belgeler:' => 'Certificates and Official Documents:',
    'TVGFBF 3. Kademe Kıdemli Vücut Geliştirme Antrenörü' => 'TVGFBF Level 3 Senior Bodybuilding Coach',
    'ISSA Master Fitness Trainer Diploması' => 'ISSA Master Fitness Trainer Diploma',
    'Sporcu Biyomekaniği ve Sakatlık Sonrası Egzersiz Uzmanlığı' => 'Athlete Biomechanics & Post-Injury Exercise Specialist',
    '📅 Online Müsaitlik Takvimi (Tıklayıp Randevu Alın):' => '📅 Online Availability Calendar (Click to Book):',
    '📅 Online Müsaitlik Takvimi:' => '📅 Online Availability Calendar:',
    'Pzt 10:00' => 'Mon 10:00',
    'Pzt 16:00' => 'Mon 16:00',
    'Çar 14:00' => 'Wed 14:00',
    'Cum 18:00' => 'Fri 18:00',
    'Cmt 11:00' => 'Sat 11:00',
    'Sal 09:00' => 'Tue 09:00',
    'Sal 11:00' => 'Tue 11:00',
    'Per 11:00' => 'Thu 11:00',
    'Per 17:00' => 'Thu 17:00',
    'Cmt 10:00' => 'Sat 10:00',
    'Pzt 18:30' => 'Mon 18:30',
    'Çar 18:30' => 'Wed 18:30',
    'Cum 15:00' => 'Fri 15:00',
    'Cmt 14:00' => 'Sat 14:00',
    'Sal 14:00' => 'Tue 14:00',
    'Çar 11:00' => 'Wed 11:00',
    'Per 15:00' => 'Thu 15:00',
    'Cum 18:30' => 'Fri 18:30',
    'Pilates Reformer & Postür Uzmanı' => 'Pilates Reformer & Posture Specialist',
    'Reformer' => 'Reformer',
    'Matwork' => 'Matwork',
    'Skolyoz & Kifoz' => 'Scoliosis & Kyphosis',
    'Hacettepe Üniversitesi Fizik Tedavi ve Rehabilitasyon bölümü altyapısıyla 8 yıldır omurga sağlığı, reformer pilates ve hamile pilatesi alanında uzmanlaşmıştır.' => 'With a background from Hacettepe University Physical Therapy and Rehabilitation, she has specialized in spine health, reformer pilates, and prenatal pilates for 8 years.',
    'PMA Certified Pilates Teacher (Uluslararası)' => 'PMA Certified Pilates Teacher (International)',
    'Comprehensive Reformer & Cadillac Master Eğitmen' => 'Comprehensive Reformer & Cadillac Master Instructor',
    'Klinik Pilates ve Omurga Deformiteleri Sertifikası' => 'Clinical Pilates & Spine Deformities Certificate',
    'Kondisyoner & Crossfit L-2 Antrenörü' => 'Conditioner & Crossfit L-2 Trainer',
    'Kondisyoner & CrossFit L-2 Antrenörü' => 'Conditioner & CrossFit L-2 Trainer',
    'WOD & Kondisyon' => 'WOD & Conditioning',
    'Olimpik Halter' => 'Olympic Weightlifting',
    'Kettlebell' => 'Kettlebell',
    'Ege Üniversitesi BESYO mezunudur. 7 yıldır fonksiyonel fitness, olimpiyat halter teknikleri ve yüksek yoğunluklu kondisyon eğitimleri vermektedir.' => 'Graduated from Ege University School of Physical Education and Sports. He has been providing functional fitness, Olympic weightlifting techniques, and high-intensity conditioning coaching for 7 years.',
    'Crossfit Level 2 Trainer Sertifikası' => 'Crossfit Level 2 Trainer Certificate',
    'CrossFit Level 2 Trainer (CF-L2)' => 'CrossFit Level 2 Trainer (CF-L2)',
    'USA Weightlifting (USAW) Antrenör Lisansı' => 'USA Weightlifting (USAW) Coach License',
    'Uluslararası Halter Federasyonu (IWF) Kaldırış Sertifikası' => 'International Weightlifting Federation (IWF) Lifting Certificate',
    'TFF Atletik Performans Antrenörlüğü Belgesi' => 'TFF Athletic Performance Coaching Certificate',
    'First Aid & CPR İlk Yardım Sertifikası' => 'First Aid & CPR Certification',
    'Fonksiyonel Fitness & Sporcu Beslenmesi' => 'Functional Fitness & Sports Nutrition',
    'Kilo Verme & HIIT' => 'Weight Loss & HIIT',
    'Beslenme & Diyet' => 'Nutrition & Diet',
    'Beslenme Koçluğu' => 'Nutrition Coaching',
    'Kilo Yönetimi' => 'Weight Management',
    'Metabolik Hızlanma' => 'Metabolic Boost',
    'Mobilite' => 'Mobility',
    'İstanbul Üniversitesi Beslenme ve Diyetetik mezunudur. Hem lisanslı diyetisyen hem de fitness antrenörü olarak danışanlarına bütüncül gelişim programları sunmaktadır.' => 'Graduated from Istanbul University Nutrition and Dietetics. As both a licensed dietitian and fitness trainer, she provides holistic transformation programs to her clients.',
    'Ege Üniversitesi Beslenme ve Diyetetik mezunudur. Antrenman ve beslenmeyi bütüncül bir yaklaşımla ele alarak kalıcı kilo kaybı ve forma girme hedeflerini yönetir.' => 'Graduated from Ege University Nutrition and Dietetics. Managing permanent weight loss and fitness goals with an integrated approach to exercise and diet.',
    'ACE Certified Personal Trainer' => 'ACE Certified Personal Trainer',
    'Türkiye Diyetisyenler Derneği Sporcu Diyetisyeni Lisansı' => 'Turkish Dietetic Association Sports Dietitian License',
    'Sporcu Beslenmesi ve Diyet Danışmanlığı Belgesi' => 'Sports Nutrition and Diet Consultation Certificate',
    'HIIT & Metabolik Kondisyon Eğitmenlik Sertifikası' => 'HIIT & Metabolic Conditioning Instructor Certificate',

    // Courts & Rentals
    'SALON & SAHA KİRALAMA' => 'COURTS & ARENA RENTAL',
    'Basketbol ve Voleybol Sahaları' => 'Basketball and Volleyball Courts',
    '2 adet profesyonel basketbol salonu, 1 adet uluslararası voleybol sahası ve isteğe bağlı lisanslı hakem ayarlama hizmeti!' => '2 professional basketball courts, 1 international volleyball court, and optional licensed referee service!',
    'ÖZEL HİZMET' => 'SPECIAL SERVICE',
    '🏁 Lisanslı Hakem Ayarlama Hizmeti' => '🏁 Licensed Referee Service',
    'Arkadaşlarınızla yapacağınız maçlar, şirket turnuvaları veya hazırlık karşılaşmaları için Türkiye Basketbol ve Voleybol Federasyonu lisanslı hakemleri rezervasyonunuza dahil edebilirsiniz. Hakem ayarlama ücreti maç başı sadece +400 TL\'dir.' => 'You can include licensed referees from Turkish Basketball and Volleyball Federations in your reservation for matches with friends, corporate tournaments, or friendly games. Referee service is only +400 TL per match.',
    'Federasyon Onaylı Hakemler' => 'Federation Certified Referees',
    'BASKETBOL 1' => 'BASKETBALL 1',
    'Basketbol Salonu 1 (Ana Salon)' => 'Basketball Court 1 (Main Arena)',
    'FIBA standartlarında 1. sınıf ahşap lamine parke zemin, hidrolik potalar ve dijital skorbord sistemi.' => 'FIBA standard 1st class wooden laminate parquet floor, hydraulic hoops, and digital scoreboard system.',
    'Ölçüler: 28m x 15m (Resmi Ölçü)' => 'Dimensions: 28m x 15m (Official Size)',
    'Kapasite: 250 Kişilik Tribün' => 'Capacity: 250 Spectators Stand',
    'Aydınlatma: 1200 Lux LED TV Yayını Standardı' => 'Lighting: 1200 Lux LED Broadcast Standard',
    'Ses: Merkezi Anons ve Müzik Sistemi' => 'Audio: Central PA and Music System',
    'Saha 1\'i Kirala' => 'Rent Court 1',
    'BASKETBOL 2' => 'BASKETBALL 2',
    'Basketbol Salonu 2 (Gelişim)' => 'Basketball Court 2 (Training)',
    'Şok emici esnek poliüretan zemin, ayarlanabilir tavan potaları ve antrenman konforu.' => 'Shock-absorbing flexible polyurethane floor, adjustable ceiling hoops, and training comfort.',
    'Ölçüler: 28m x 15m (Antrenman ve Maç)' => 'Dimensions: 28m x 15m (Training & Match)',
    'Kapasite: 100 Kişilik Yan Tribün' => 'Capacity: 100 Spectators Side Stand',
    'Koruma: Duvar Minder Korumaları' => 'Protection: Wall Safety Padding',
    'Ekipman: Top ve Yelek Seti Dahil' => 'Equipment: Ball and Bib Set Included',
    'Saha 2\'yi Kirala' => 'Rent Court 2',
    'VOLEYBOL 1' => 'VOLLEYBALL 1',
    'Voleybol Sahası (Pro Arena)' => 'Volleyball Court (Pro Arena)',
    'Uluslararası voleybol standartlarında gergi ve file sistemi, esnek vinil zemin ve anten donanımları.' => 'International volleyball standard tension and net system, flexible vinyl floor, and antennae.',
    'Ölçüler: 18m x 9m Oyun Alanı + 3m Serbest Bölge' => 'Dimensions: 18m x 9m Playing Area + 3m Free Zone',
    'File: Erkek / Kadın Ayarlanabilir Pro File' => 'Net: Men / Women Adjustable Pro Net',
    'Hakem Koltuğu: Profesyonel Gözlem Kulesi' => 'Referee Stand: Professional Observation Tower',
    'Kapasite: 150 Kişilik Tribün' => 'Capacity: 150 Spectators Stand',
    'Voleybol Sahasını Kirala' => 'Rent Volleyball Court',
    'ONLİNE REZERVASYON SİSTEMİ' => 'ONLINE BOOKING SYSTEM',
    'Saha Kirala ve Hakemini Ayarla' => 'Rent Court & Book Referee',
    'İstediğiniz salonu, tarihi ve maç süresini seçin; hakem talebiniz varsa işaretleyin, anında onaylansın.' => 'Select your preferred court, date and duration; check the referee request if needed, get instant confirmation.',
    'Kiralanacak Salon / Saha *' => 'Court / Arena to Rent *',
    'Basketbol Salonu 1 (Parke FIBA Zemin - 600 TL/Saat)' => 'Basketball Court 1 (Parquet FIBA Floor - 600 TL/Hour)',
    'Basketbol Salonu 2 (Akrilik Zemin - 600 TL/Saat)' => 'Basketball Court 2 (Acrylic Floor - 600 TL/Hour)',
    'Voleybol Sahası (Uluslararası Pro File - 600 TL/Saat)' => 'Volleyball Court (International Pro Net - 600 TL/Hour)',
    'Rezervasyon Tarihi *' => 'Booking Date *',
    'Başlangıç Saati *' => 'Start Time *',
    'Kiralama Süresi *' => 'Rental Duration *',
    '1 Saat (Standart Seans)' => '1 Hour (Standard Session)',
    '2 Saat (Maç & Turnuva)' => '2 Hours (Match & Tournament)',
    '3 Saat (Özel Etkinlik)' => '3 Hours (Special Event)',
    '4 Saat (Yarım Gün Etkinlik)' => '4 Hours (Half Day Event)',
    'Türkiye Basketbol/Voleybol Federasyonu Lisanslı Hakem İstiyorum (+400 TL)' => 'I Request a Licensed Federation Referee (+400 TL)',
    'Lisanslı Federasyon Hakemi Talep Ediyorum (+400 TL)' => 'I Request a Licensed Federation Referee (+400 TL)',
    'Toplam Tutar:' => 'Total Amount:',
    'Saha Kiralama Bedeli:' => 'Court Rental Fee:',
    'Lisanslı Hakem Bedeli:' => 'Licensed Referee Fee:',
    'Ödenecek Toplam Tutar:' => 'Total Amount to Pay:',
    'Rezervasyon Sahibi Adı Soyadı *' => 'Full Name *',
    'Rezervasyon Talebini Tamamla' => 'Complete Booking Request',
    'Saha Rezervasyonunu Tamamla' => 'Complete Court Reservation',

    // Facilities Section
    'KONFOR VE AYRICALIKLAR' => 'COMFORT & PRIVILEGES',
    'Tesis Olanakları' => 'Facility Amenities',
    'Spor deneyiminizi tamamlayan hijyenik soyunma odaları, sıcak duşlar, geniş otopark ve taze protein barı.' => 'Hygienic changing rooms, hot showers, spacious parking and a fresh protein bar to complete your sports experience.',
    'Soyunma Odası & Duş' => 'Locker Room & Showers',
    'Spordan sonra maksimum konfor ve hijyen sunan, 7/24 sıcak su garantili modern alanlar.' => 'Modern areas offering maximum comfort and hygiene after sports, with guaranteed 24/7 hot water.',
    'Elektronik Kilitli Dolaplar: Kişisel şifreli güvenli dolap sistemi.' => 'Electronic Lockers: Personal coded secure locker system.',
    'Bireysel Duş Kabinleri: Termostatik bataryalı, hijyenik ve havalandırmalı.' => 'Individual Shower Cabins: Thermostatic mixers, hygienic and ventilated.',
    'Fön ve Bakım Alanı: Güçlü kurutucular, geniş boy aynaları.' => 'Grooming & Blow-dry Area: High-power dryers, full-length mirrors.',
    'Havlu Hizmeti: Dezenfekte edilmiş pamuklu temiz havlu servisi.' => 'Towel Service: Sanitized clean cotton towel service.',
    'Ücretsiz Otopark & E-Şarj' => 'Free Parking & EV Charging',
    'Üyelerimiz ve kiralama misafirlerimiz için park yeri arama derdine son veren geniş otopark.' => 'Spacious parking ending the hassle of finding a spot for our members and rental guests.',
    '150 Araç Kapasitesi: Hem kapalı hem açık güvenli park alanları.' => '150 Vehicle Capacity: Both indoor and outdoor secure parking.',
    'E-Şarj İstasyonları: Elektrikli araçlar için 22kW hızlı şarj üniteleri.' => 'EV Charging Stations: 22kW fast charging stations for electric vehicles.',
    'Engelli Araç Önceliği: Tesis girişine en yakın engelli park yerleri.' => 'Accessible Parking Priority: Designated spots closest to facility entrance.',
    '7/24 Güvenlik: HD kamera sistemi ve güvenlik personeli denetimi.' => '24/7 Security: HD camera system and security personnel patrol.',
    'Fit Kafe & Protein Bar' => 'Fit Cafe & Protein Bar',
    'Antrenman öncesi pre-workout enerjisi ve antrenman sonrası kas onarımı için taze lezzetler.' => 'Fresh nutrition for pre-workout energy and post-workout muscle recovery.',
    'Whey & İzole Shake Barı: Çilekli, muzlu, çikolatalı taze protein karışımları.' => 'Whey & Isolate Shake Bar: Fresh strawberry, banana, chocolate protein shakes.',
    'Detoks İçecekler: Soğuk sıkım taze sebze ve meyve suları.' => 'Detox Drinks: Cold-pressed fresh vegetable and fruit juices.',
    'Fit Öğünler: Yüksek proteinli tavuk, somon, kinoa ve yulaf kaseleri.' => 'Fit Meals: High-protein chicken, salmon, quinoa, and oatmeal bowls.',
    'Sosyal Dinlenme Alanı: Yüksek hızlı fiber Wi-Fi ve ferah oturma grubu.' => 'Social Lounge Area: High-speed fiber Wi-Fi and comfortable seating.',

    // Memberships Section
    'ÜYELİK PAKETLERİ & KAYIT' => 'MEMBERSHIP PACKAGES & REGISTRATION',
    'Kagan Spor Ailesine Katılın' => 'Join the Kagan Sports Family',
    'İhtiyacınıza en uygun paketi seçin, formu doldurarak üyeliğinizi hemen başlatın.' => 'Choose the most suitable package and start your membership right away.',
    'Bronz Üyelik (Klasik)' => 'Bronze Membership (Classic)',
    'Fitness & Kardiyo Severler İçin' => 'For Fitness & Cardio Enthusiasts',
    'Tüm Fitness & Serbest Ağırlık Alanı' => 'All Fitness & Free Weight Areas',
    'Kardiyo Bölgesi ve Koşu Bantları' => 'Cardio Zone and Treadmills',
    'Soyunma Odası, Duş ve Dolap Kullanımı' => 'Locker Room, Shower and Locker Access',
    'Ücretsiz Otopark ve Wi-Fi' => 'Free Parking and Wi-Fi',
    'Grup Dersleri (Ekstra ücretli)' => 'Group Classes (Extra fee)',
    'Bronz Paketi Seç' => 'Select Bronze Package',
    'Gold Üyelik (Tam Kapsam)' => 'Gold Membership (All-Inclusive)',
    'Fitness + Sınırsız Grup Dersleri' => 'Fitness + Unlimited Group Classes',
    'Sınırsız Fitness & Kardiyo Kullanımı' => 'Unlimited Fitness & Cardio Access',
    'Sınırsız Spinning, Pilates ve Yoga Sınıfları' => 'Unlimited Spinning, Pilates and Yoga Classes',
    'Ayda 1 Kez Ücretsiz Bireysel PT Seansı' => '1 Free Individual PT Session per Month',
    'Aylık Tanita Vücut Analizi' => 'Monthly Tanita Body Composition Analysis',
    'Saha Kiralamalarında %20 İndirim' => '20% Discount on Court Rentals',
    'Gold Paketi Seç' => 'Select Gold Package',
    'Platinum VIP' => 'Platinum VIP',
    'Her Şey Dahil VIP Spor Deneyimi' => 'All-Inclusive VIP Sports Experience',
    'Sınırsız Fitness + Tüm Grup Dersleri' => 'Unlimited Fitness + All Group Classes',
    'Ayda 4 Seans Bireysel PT Koçluğu' => '4 Individual PT Sessions per Month',
    'Diyetisyen Beslenme Takip Programı' => 'Dietitian Nutrition Follow-up Program',
    'Kişisel Sabit VIP Dolap ve Havlu Servisi' => 'Dedicated Personal VIP Locker & Towel Service',
    'Kafe & Protein Barda %15 İndirim' => '15% Discount at Cafe & Protein Bar',
    'VIP Paketi Seç' => 'Select VIP Package',
    'ONLINE KAYIT FORMU' => 'ONLINE REGISTRATION FORM',
    'Üyelik Başvuru ve Kayıt İşlemleri' => 'Membership Application and Registration',
    'Formu doldurun, anında üyelik kaydınızı oluşturalım.' => 'Fill out the form, and we will create your membership immediately.',
    'Seçilen Üyelik Paketi *' => 'Selected Membership Package *',
    'Gold Üyelik (Tam Kapsam - 2.200 TL / ay)' => 'Gold Membership (All-Inclusive - 2,200 TL / mo)',
    'Bronz Üyelik (Klasik - 1.250 TL / ay)' => 'Bronze Membership (Classic - 1,250 TL / mo)',
    'Platinum VIP (Her Şey Dahil - 3.800 TL / ay)' => 'Platinum VIP (All-Inclusive - 3,800 TL / mo)',
    'Tercih Edilen Tesis / Şube *' => 'Preferred Facility / Branch *',
    'Kagan Spor Kompleksi (Ana Tesis)' => 'Kagan Sports Complex (Main Facility)',
    'T.C. Kimlik No *' => 'National ID Number *',
    '11 Haneli TC Kimlik No' => '11-Digit National ID No',
    'Doğum Tarihiniz *' => 'Date of Birth *',
    'Spor yapmama engel teşkil edecek kronik bir kalp/damar veya eklem rahatsızlığım olmadığını beyan eder, tesis kullanım kurallarını kabul ederim.' => 'I declare that I have no chronic cardiovascular or joint conditions preventing exercise and agree to facility rules.',
    'Üyelik Başvurusunu Tamamla' => 'Complete Membership Application',

    // Live Sensors & Data
    'CANLI SİSTEM' => 'LIVE SYSTEM',
    'Salon İçi Canlı Veri ve Operasyon Detayları' => 'Live Gym Data & Operation Details',
    'Şu anki doluluk durumunu görün, saatlik yoğunluk haritasıyla ziyaretinizi planlayın.' => 'See current occupancy, plan your visit with the hourly intensity map.',
    'Anlık Tesis Doluluk Oranları' => 'Live Facility Occupancy Rates',
    '📡 Şu An Salonumuzda' => '📡 Currently in Our Gym',
    'Ana Fitness Salonu' => 'Main Fitness Hall',
    'Stüdyo 1 (Pilates)' => 'Studio 1 (Pilates)',
    'Stüdyo 2 (Spinning)' => 'Studio 2 (Spinning)',
    'Basketbol Sahası 1' => 'Basketball Court 1',
    'Voleybol Sahası' => 'Volleyball Court',
    'Tesis Çevre Sensörleri' => 'Facility Environmental Sensors',
    'Ortam Sıcaklığı' => 'Ambient Temperature',
    'Nem Oranı' => 'Humidity Level',
    'Hava Kalitesi' => 'Air Quality',
    'Mükemmel' => 'Excellent',
    'Ortalama Ziyaret Süresi' => 'Avg. Visit Duration',
    'Saatlik Yoğunluk Haritası' => 'Hourly Intensity Map',
    'Sakin' => 'Quiet',
    'Normal' => 'Normal',
    'Yoğun' => 'Busy',
    'Çok Yoğun' => 'Peak',
    'Az Yoğun' => 'Moderate',
    'Tesis Güvenlik Kameraları Canlı Simülatörü' => 'Facility Security Cameras Live Simulator',
    'CANLI' => 'LIVE',
    'Basketbol Arena 1' => 'Basketball Arena 1',
    'Voleybol Pro Saha' => 'Volleyball Pro Court',
    'Fitness & Kardiyo' => 'Fitness & Cardio',
    'Stüdyo & Reformer' => 'Studio & Reformer',
    'Canlı  |  Otomatik güncelleme:' => 'Live  |  Auto update:',

    // Challenges Section
    'REKABET & BAŞARI' => 'COMPETITION & ACHIEVEMENT',
    'Salon Meydan Okumaları' => 'Gym Challenges',
    'Aktif zorluklara katılın, rozetler kazanın ve ayın en istikrarlı sporcuları arasına girin.' => 'Join active challenges, earn badges and rank among the most consistent athletes.',
    'Günün Fitness Meydan Okuması' => 'Today\'s Fitness Challenge',
    'Her gün gece yarısı yenilenir. Tamamla, rozetini kap!' => 'Refreshes every midnight. Complete and claim your badge!',
    'Kalan Süre:' => 'Time Remaining:',
    '50 Şınav (Push-up)' => '50 Push-ups',
    '3 Dakika Plank' => '3 Minutes Plank',
    '100 İp Atlama' => '100 Jump Ropes',
    'Tebrikler! Bugünün meydan okumasını başarıyla tamamladınız! 🏆' => 'Congratulations! You successfully completed today\'s challenge! 🏆',
    'Meydan Okumayı Tamamladım! 🏆' => 'I Completed the Challenge! 🏆',
    'Meydan Okumayı Tamamladım!' => 'I Completed the Challenge!',
    'Bugün Tamamlayan Sporcu Sayısı:' => 'Athletes Completed Today:',
    'Başarı Rozetleri' => 'Achievement Badges',
    'İlk Adım' => 'First Step',
    '7 Gün Serisi' => '7-Day Streak',
    'Demir İrade' => 'Iron Will',
    'Salon Efsanesi' => 'Gym Legend',
    'Ayın Liderlik Tablosu (En Çok Katılanlar)' => 'Monthly Leaderboard (Most Active)',
    '30 Günlük Bacak Meydan Okuması' => '30-Day Leg Challenge',
    'Squat, lunge ve leg press kombinasyonu ile 30 günde güçlü bacaklar!' => 'Strong legs in 30 days with squat, lunge, and leg press combination!',
    '10/30 gün tamamlandı' => '10/30 days completed',
    '🏅 Demir Bacak Rozeti' => '🏅 Iron Leg Badge',
    '19 gün kaldı' => '19 days left',
    'Meydan Okumaya Katıl 🚀' => 'Join Challenge 🚀',
    '30 Günlük Core & Karın Meydan Okuması' => '30-Day Core & Abs Challenge',
    'Her gün 10 dakika plank, crunch ve russian twist ile çelik karın kası!' => 'Steel abs with 10 mins of plank, crunch, and russian twists every day!',
    '5/30 gün tamamlandı' => '5/30 days completed',
    '⚡ Core Şampiyonu Rozeti' => '⚡ Core Champion Badge',
    '24 gün kaldı' => '24 days left',
    'Ayın En Çok Gelen Üyesi' => 'Most Frequent Member of the Month',
    'Bu ay haftada 4+ gün tesise gelen üyeler liderlik tablosuna girer!' => 'Members visiting 4+ days/week this month enter the leaderboard!',
    '24/30 gün tamamlandı' => '24/30 days completed',
    '👑 İstikrar Şampiyonu Rozeti' => '👑 Consistency Champion Badge',
    '4 gün kaldı' => '4 days left',
    '21 Günlük Üst Vücut Meydan Okuması' => '21-Day Upper Body Challenge',
    'Bench press, shoulder press ve pull-up serisiyle üst vücudu şekillendir!' => 'Shape upper body with bench press, shoulder press, and pull-up series!',
    '6/21 gün tamamlandı' => '6/21 days completed',
    '🔥 Demir Yumruk Rozeti' => '🔥 Iron Fist Badge',
    '14 gün kaldı' => '14 days left',
    '🏆 Ayın En İstikrarlı Üyeleri' => '🏆 Most Consistent Members of the Month',
    '28 gün devam' => '28-day streak',
    '25 gün devam' => '25-day streak',
    '23 gün devam' => '23-day streak',
    '21 gün devam' => '21-day streak',
    '19 gün devam' => '19-day streak',
    '17 gün devam' => '17-day streak',
    '15 gün devam' => '15-day streak',
    '1–9 gün' => '1–9 days',
    '10–14 gün' => '10–14 days',
    '15–19 gün' => '15–19 days',
    '20–24 gün' => '20–24 days',
    '25+ gün' => '25+ days',

    // Interaction Areas & News
    'TOPLULUK & KATILIM' => 'COMMUNITY & PARTICIPATION',
    'Etkileşim Alanları' => 'Interaction Areas',
    'Spor haberlerine yorum yapın, anketlere katılın ve deneyimlerinizi sosyal medyada paylaşın.' => 'Comment on sports news, participate in polls and share your experiences.',
    '📰 Son Spor ve Sağlık Haberleri' => '📰 Latest Sports & Health News',
    'Kagan Spor Kompleksi Yeni Basketbol Salonu Açılışı' => 'Kagan Sports Complex New Basketball Hall Grand Opening',
    'Modern FIBA standartlarında 2. basketbol salonumuz bu hafta sonu büyük bir törenle kapılarını açıyor. Üyelerimiz ücretsiz deneme maçına davetlidir.' => 'Our 2nd basketball hall at modern FIBA standards opens its doors this weekend with a grand ceremony. Members are invited to the free trial game.',
    'Reformer Pilates Stüdyosu Yenilendi & Yeni Ekipmanlar' => 'Reformer Pilates Studio Renovated & New Equipment',
    'Selin Kaya liderliğindeki pilates stüdyomuz 10 yeni Reformer ekipmanıyla donatıldı. Kontenjanlar sınırlıdır, hemen yer ayırtın.' => 'Our pilates studio led by Selin Kaya is now equipped with 10 new Reformers. Limited spots available, book now.',
    'Aralık Ayı CrossFit Turnuvası Kayıtları Başladı' => 'December CrossFit Tournament Registrations Open',
    'Burak Demir gözetiminde gerçekleşecek olan geleneksel kış turnuvası için kayıtlar başladı. Takımını kur, yarışmaya katıl!' => 'Registrations are open for the traditional winter tournament supervised by Burak Demir. Build your team, join the competition!',
    'Topluluk Anketi' => 'Community Poll',
    '🏆 Kagan Spor\'da en çok hangi aktiviteye katılıyorsunuz?' => 'Which activity do you participate in most at Kagan Sports?',
    'oy kullanıldı. Siz de seçiminizi yapın!' => 'votes cast. Make your choice!',
    '🏋️‍♂️ Bireysel PT Seansı' => '🏋️‍♂️ Individual PT Session',
    '🩰 Pilates & Reformer' => '🩰 Pilates & Reformer',
    '🏀 Basketbol / Voleybol' => '🏀 Basketball / Volleyball',
    '🔥 CrossFit / HIIT' => '🔥 CrossFit / HIIT',
    'Oyunuzu Kullanın' => 'Cast Your Vote',
    '🎉 Oyunuz kaydedildi! Katılımınız için teşekkürler.' => '🎉 Your vote has been recorded! Thank you for participating.',
    '↩ Seçimi Geri Al' => '↩ Reset Selection',
    'Bizi Sosyal Medyada Takip Edin' => 'Follow Us on Social Media',
    'Bizi Takip Edin' => 'Follow Us',
    'Yorumlar' => 'Comments',
    'Yorum Yap' => 'Comment',
    '💬 Yorum Yap' => '💬 Comment',
    '🔗 Kopyala' => '🔗 Copy',
    'Kopyala' => 'Copy',
    '✓ Kopyalandı!' => '✓ Copied!',
    'Paylaş' => 'Share',
    "X'te Paylaş" => 'Share on X',
    'WhatsApp' => 'WhatsApp',
    'Facebook' => 'Facebook',
    'Twitter' => 'Twitter',
    'Instagram' => 'Instagram',
    'YouTube' => 'YouTube',
    'Bu haber hakkında düşüncelerinizi paylaşın...' => 'Share your thoughts on this news...',
    'Adınız (isteğe bağlı)' => 'Your Name (optional)',
    'Adınız (İsteğe bağlı)' => 'Your Name (Optional)',
    'Yorumu Gönder' => 'Post Comment',

    // Calculators
    'İnteraktif Sağlık ve Fitness Hesaplayıcıları' => 'Interactive Health and Fitness Calculators',
    'İnteraktif Sağlık Hesaplayıcıları' => 'Interactive Health Calculators',
    'Vücut Kitle İndeksi (BMI)' => 'Body Mass Index (BMI)',
    'Günlük Kalori İhtiyacı' => 'Daily Calorie Needs',
    'Günlük Su İhtiyacı' => 'Daily Water Needs',
    'Boy (cm):' => 'Height (cm):',
    'Kilo (kg):' => 'Weight (kg):',
    'Cinsiyet:' => 'Gender:',
    'Erkek' => 'Male',
    'Kadın' => 'Female',
    'Yaş:' => 'Age:',
    'BMI Hesapla' => 'Calculate BMI',
    'Aktivite Seviyesi:' => 'Activity Level:',
    'Hareketsiz (Masa başı iş)' => 'Sedentary (Desk job)',
    'Hafif Aktif (Haftada 1-3 gün spor)' => 'Lightly Active (Sports 1-3 days/wk)',
    'Orta Aktif (Haftada 3-5 gün spor)' => 'Moderately Active (Sports 3-5 days/wk)',
    'Çok Aktif (Haftada 6-7 gün ağır spor)' => 'Very Active (Intense 6-7 days/wk)',
    'Hedef:' => 'Goal:',
    'Kilo Vermek' => 'Lose Weight',
    'Kilo Korumak' => 'Maintain Weight',
    'Kas Kazanmak (Kilo Almak)' => 'Build Muscle (Gain Weight)',
    'Kalori Hesapla' => 'Calculate Calories',
    'Günlük Egzersiz Süresi (Dakika):' => 'Daily Exercise Duration (Minutes):',
    'Su İhtiyacını Hesapla' => 'Calculate Water Needs',
    'Vücut Kitle İndeksiniz (BMI):' => 'Your Body Mass Index (BMI):',
    'Kategori:' => 'Category:',
    'İdeal Kilo Aralığınız:' => 'Your Ideal Weight Range:',
    'Zayıf' => 'Underweight',
    'Normal Kilolu' => 'Normal Weight',
    'Fazla Kilolu' => 'Overweight',
    '1. Derece Obez' => 'Class 1 Obese',
    '2. Derece Obez' => 'Class 2 Obese',
    '3. Derece Obez' => 'Class 3 Obese',
    'Günlük Kalori İhtiyacınız:' => 'Your Daily Calorie Requirement:',
    'Protein:' => 'Protein:',
    'Karbonhidrat:' => 'Carbohydrates:',
    'Yağ:' => 'Fat:',
    'Günlük Su İhtiyacınız:' => 'Your Daily Water Requirement:',
    'Litre/Gün' => 'Liters/Day',
    'Yaklaşık' => 'Approximately',
    'bardak (200ml)' => 'glasses (200ml)',

    // GitHub & Envato Section
    'ÖDEV VE PROJE BİLGİLERİ' => 'PROJECT & SUBMISSION INFO',
    'Envato Market & GitHub Deposu' => 'Envato Market & GitHub Repository',
    'Bu proje Kagan Spor Kompleksi Yönetim, Rezervasyon ve Erişilebilirlik Sistemi kapsamında geliştirilmiştir. Proje kaynak kodları, eklenti dosyaları, veritabanı şeması ve dışa aktarılmış WordPress XML verisi GitHub deposunda ve Envato standartlarına uygun formatta sunulmaktadır.' => 'This project was developed within the Kagan Sports Complex Management, Booking and Accessibility System. Source code, plugin files, database schema and exported WordPress XML data are provided in the GitHub repository and Envato-compliant format.',
    'GitHub Deposu (Ödev Kaynak Kodu)' => 'GitHub Repository (Source Code)',
    'Envato Market / ThemeForest Hesabı' => 'Envato Market / ThemeForest Account',
    '📋 Teslim ve Doğrulama Bilgileri' => '📋 Submission & Verification Info',
    'Öğrenci:' => 'Student:',
    'Proje:' => 'Project:',
    'Tema Altyapısı:' => 'Theme Foundation:',
    'Özel Eklenti:' => 'Custom Plugin:',
    'Erişilebilirlik:' => 'Accessibility:',
    'Kagan Spor Kompleksi Web Sitesi' => 'Kagan Sports Complex Website',
    'Sports League (Envato / WP Standart)' => 'Sports League (Envato / WP Standard)',
    'Spor Kompleksi Rezervasyon & A11y' => 'Sports Complex Booking & A11y',
    'WCAG 2.1 AA Standartları' => 'WCAG 2.1 AA Standards',

    // Accessibility Panel
    'Erişilebilirlik Paneli' => 'Accessibility Panel',
    'Web sitemizi rahatça deneyimlemek için görünüm ayarlarını özelleştirin.' => 'Customize display settings for a comfortable experience on our website.',
    'Yazı Büyüt' => 'Enlarge Text',
    'Yazı Küçült' => 'Reduce Text',
    'Yüksek Kontrast' => 'High Contrast',
    'Gri Tonlama' => 'Grayscale',
    'Okunabilir Yazı' => 'Readable Font',
    'Linkleri Vurgula' => 'Highlight Links',
    '🔄 Standart Ayarlara Dön' => '🔄 Reset to Default',

    // Footer & Widgets
    'Kagan Spor Kompleksi, modern sahaları, uzman antrenörleri ve zengin tesis olanakları ile sağlıklı ve dinamik bir yaşam için hizmetinizdedir.' => 'Kagan Sports Complex is at your service for a healthy and dynamic life with modern courts, expert trainers, and rich facility amenities.',
    'Hızlı Bağlantılar' => 'Quick Links',
    'Çalışma Saatleri' => 'Operating Hours',
    'Hafta İçi: 07:00 - 23:00' => 'Weekdays: 07:00 - 23:00',
    'Cumartesi: 08:00 - 22:00' => 'Saturday: 08:00 - 22:00',
    'Pazar: 09:00 - 21:00' => 'Sunday: 09:00 - 21:00',
    'Tüm hakları saklıdır.' => 'All rights reserved.',
    'Arama' => 'Search',
    'Search for:' => 'Search for:',
    'Arşiv' => 'Archives',
    'Site Bilgisi' => 'Site Info',
    'Oturum aç' => 'Log in',
    'Kategoriler' => 'Categories',
    'Kategori yok' => 'No categories',
    'Back to Top' => 'Back to Top'
];

$final_dict = array_merge($base, $clean_map);

// Sort keys by descending length
uksort($final_dict, function($a, $b) {
    return mb_strlen($b) - mb_strlen($a);
});

echo "Final clean translation terms: " . count($final_dict) . "\n";
file_put_contents(__DIR__ . '/translations_clean.json', json_encode($final_dict, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

// Now compile the new spor-translations.js
$json = json_encode($final_dict, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);

$js = <<<JS
/**
 * Kagan Spor Kompleksi - Mükemmel Çift Dilli (TR / EN) Çeviri Motoru
 * TR | EN butonuna basıldığında tüm içerik, menü, form, kart ve detaylar
 * kelime bozulması olmadan kusursuz İngilizceye çevrilir.
 */
(function() {
    window.SPOR_TRANSLATIONS = $json;
    window.SPOR_TRANSLATION_KEYS = Object.keys(window.SPOR_TRANSLATIONS);

    window.sporDilMetin = function(key) {
        var dil = localStorage.getItem('spor_dil') || 'tr';
        var sozluk = {
            tr: { dark_label: 'Aydınlık', light_label: 'Karanlık' },
            en: { dark_label: 'Light',    light_label: 'Dark'      }
        };
        return (sozluk[dil] && sozluk[dil][key]) ? sozluk[dil][key] : (sozluk['tr'][key] || key);
    };

    var isTranslating = false;

    // Özel kelime sınırı kaçış fonksiyonu
    function escapeRegExp(string) {
        return string.replace(/[.*+?^${}()|[\\]\\\\]/g, '\\\\$&');
    }

    function cevirMetin(metin) {
        if (!metin || typeof metin !== 'string') return metin;
        var trimmed = metin.trim();
        var dict = window.SPOR_TRANSLATIONS;

        // 1. Aşama: Tam eşleşme (en hızlı ve %100 temiz)
        if (dict[trimmed]) {
            var leadWs = metin.match(/^\\s*/)[0];
            var trailWs = metin.match(/\\s*$/)[0];
            return leadWs + dict[trimmed] + trailWs;
        }

        // 2. Aşama: Cümle içi eşleşmeler (uzun anahtarlardan başlayarak)
        var sonuc = metin;
        var keys = window.SPOR_TRANSLATION_KEYS;
        for (var i = 0; i < keys.length; i++) {
            var tr = keys[i];
            if (tr.length < 3) continue; // 1-2 harfli kelimeleri atla (bozulmaları önler)
            if (sonuc.indexOf(tr) !== -1) {
                sonuc = sonuc.split(tr).join(dict[tr]);
            }
        }
        return sonuc;
    }

    function sporMetinCevir(dil) {
        if (isTranslating) return;
        isTranslating = true;
        try {
            // Sayfa başlığı (<title>)
            if (dil === 'en') {
                if (!document._sporOrijinalTitle) document._sporOrijinalTitle = document.title;
                document.title = 'Kagan Sports Complex – Expert PT, Professional Court Rental & Facilities';
            } else if (document._sporOrijinalTitle) {
                document.title = document._sporOrijinalTitle;
            }

            function gez(el) {
                if (!el) return;
                if (el.id === 'spor-dil-toggle' || (el.classList && el.classList.contains('spor-dil-btn'))) return;

                if (el.nodeType === 3) {
                    var val = el.textContent;
                    if (!el._sporOrijinal) {
                        el._sporOrijinal = val;
                    }
                    if (dil === 'en') {
                        var cevrilmis = cevirMetin(el._sporOrijinal);
                        if (cevrilmis !== el.textContent) {
                            el.textContent = cevrilmis;
                        }
                    } else {
                        if (el._sporOrijinal && el.textContent !== el._sporOrijinal) {
                            el.textContent = el._sporOrijinal;
                        }
                    }
                    return;
                }

                if (el.nodeType === 1) {
                    var tag = el.tagName;
                    if (tag === 'SCRIPT' || tag === 'STYLE' || tag === 'NOSCRIPT') return;

                    // Placeholder çevirisi
                    if ((tag === 'INPUT' || tag === 'TEXTAREA') && el.placeholder) {
                        if (!el._sporOrijinalPH) el._sporOrijinalPH = el.placeholder;
                        el.placeholder = dil === 'en' ? cevirMetin(el._sporOrijinalPH) : el._sporOrijinalPH;
                    }

                    // Button/Submit value çevirisi
                    if (tag === 'INPUT' && (el.type === 'submit' || el.type === 'button') && el.value) {
                        if (!el._sporOrijinalVal) el._sporOrijinalVal = el.value;
                        el.value = dil === 'en' ? cevirMetin(el._sporOrijinalVal) : el._sporOrijinalVal;
                    }

                    // Option tag çevirisi
                    if (tag === 'OPTION') {
                        if (!el._sporOrijinal) el._sporOrijinal = el.textContent;
                        el.textContent = dil === 'en' ? cevirMetin(el._sporOrijinal) : el._sporOrijinal;
                        return;
                    }

                    // data-tr / data-en attribute olan elementler
                    if (el.hasAttribute('data-tr') && el.hasAttribute('data-en')) {
                        var attrText = dil === 'en' ? el.getAttribute('data-en') : el.getAttribute('data-tr');
                        if (tag === 'INPUT' || tag === 'TEXTAREA') {
                            el.setAttribute('placeholder', attrText);
                        } else {
                            el.textContent = attrText;
                        }
                    }

                    var cocuklar = el.childNodes;
                    for (var c = 0; c < cocuklar.length; c++) {
                        gez(cocuklar[c]);
                    }
                }
            }

            gez(document.body);
        } finally {
            isTranslating = false;
        }
    }

    window.sporDilUygula = function(dil) {
        if (dil !== 'en' && dil !== 'tr') dil = 'tr';
        sporMetinCevir(dil);

        // Tema toggle etiketi güncelle
        var yazi = document.getElementById('spor-tema-yazi');
        if (yazi) {
            var mod = document.body && document.body.classList.contains('spor-light-mode') ? 'light' : 'dark';
            yazi.textContent = mod === 'light'
                ? (dil === 'en' ? 'Dark' : 'Karanlık')
                : (dil === 'en' ? 'Light' : 'Aydınlık');
        }

        // Dil butonlarının aktiflik durumu
        var trBtn = document.getElementById('spor-dil-tr');
        var enBtn = document.getElementById('spor-dil-en');
        if (trBtn) trBtn.classList.toggle('aktif', dil === 'tr');
        if (enBtn) enBtn.classList.toggle('aktif', dil === 'en');

        document.documentElement.setAttribute('lang', dil === 'en' ? 'en' : 'tr');
    };

    window.sporDilSec = function(dil) {
        localStorage.setItem('spor_dil', dil);
        window.sporDilUygula(dil);
    };

    function initDil() {
        var kayitliDil = localStorage.getItem('spor_dil') || 'tr';
        window.sporDilUygula(kayitliDil);

        var debounceTimer = null;
        var observer = new MutationObserver(function(mutations) {
            if (isTranslating) return;
            var cur = localStorage.getItem('spor_dil') || 'tr';
            if (cur === 'en') {
                if (debounceTimer) clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function() {
                    window.sporDilUygula('en');
                }, 120);
            }
        });

        if (document.body) {
            observer.observe(document.body, { childList: true, subtree: true });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initDil);
    } else {
        initDil();
    }
})();
JS;

file_put_contents(__DIR__ . '/wp-content/themes/sports-league/spor-translations.js', $js);
echo "spor-translations.js compiled cleanly! Length: " . strlen($js) . " bytes\n";
