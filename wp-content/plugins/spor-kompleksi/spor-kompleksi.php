<?php
/**
 * Plugin Name: Spor Kompleksi Yönetim, Rezervasyon ve Erişilebilirlik Sistemi
 * Plugin URI: https://github.com/kaganakbas/spor-kompleksi
 * Description: Kagan Spor Kompleksi için Bireysel/Grupsal PT Eğitmenleri, Salon ve Saha Kiralama (Basketbol & Voleybol & Hakem Hizmeti), Antrenör Profilleri & Takvimleri, Tesis Olanakları, Üyelik İşlemleri, Online Randevu ve WCAG Uyumlu Erişilebilirlik Araç Çubuğu.
 * Version: 1.0.0
 * Author: Kagan Akbaş
 * Text Domain: spor-kompleksi
 */

if (!defined('ABSPATH')) {
    exit;
}

define('SPOR_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SPOR_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once SPOR_PLUGIN_DIR . 'includes/admin-settings.php';

// Veritabanı Tablolarını Oluştur
register_activation_hook(__FILE__, 'spor_create_tables');

function spor_create_tables() {
    global $wpdb;
    $charset_collate = $wpdb->get_charset_collate();

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');

    // 1. PT Randevu Tablosu
    $table_pt = $wpdb->prefix . 'spor_pt_reservations';
    $sql_pt = "CREATE TABLE $table_pt (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        trainer_name varchar(100) NOT NULL,
        training_type varchar(100) NOT NULL,
        appointment_date date NOT NULL,
        appointment_time varchar(20) NOT NULL,
        client_name varchar(100) NOT NULL,
        client_phone varchar(30) NOT NULL,
        client_email varchar(100) NOT NULL,
        notes text DEFAULT '',
        status varchar(30) DEFAULT 'Onay Bekliyor',
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id)
    ) $charset_collate;";
    dbDelta($sql_pt);

    // 2. Saha Kiralama Tablosu
    $table_court = $wpdb->prefix . 'spor_court_rentals';
    $sql_court = "CREATE TABLE $table_court (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        court_name varchar(100) NOT NULL,
        rental_date date NOT NULL,
        start_time varchar(20) NOT NULL,
        duration_hours int(3) DEFAULT 1,
        referee_service tinyint(1) DEFAULT 0,
        client_name varchar(100) NOT NULL,
        client_phone varchar(30) NOT NULL,
        client_email varchar(100) NOT NULL,
        total_price decimal(10,2) DEFAULT 0.00,
        status varchar(30) DEFAULT 'Onaylandı',
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id)
    ) $charset_collate;";
    dbDelta($sql_court);

    // 3. Üyelik Başvuru Tablosu
    $table_memberships = $wpdb->prefix . 'spor_memberships';
    $sql_memberships = "CREATE TABLE $table_memberships (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        package_name varchar(100) NOT NULL,
        full_name varchar(100) NOT NULL,
        tc_kimlik varchar(20) DEFAULT '',
        phone varchar(30) NOT NULL,
        email varchar(100) NOT NULL,
        birth_date date DEFAULT NULL,
        branch varchar(100) DEFAULT 'Ana Şube',
        health_declaration tinyint(1) DEFAULT 1,
        status varchar(30) DEFAULT 'Aktif Üye',
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id)
    ) $charset_collate;";
    dbDelta($sql_memberships);
}

// Güvenli başlatma kontrolü
add_action('plugins_loaded', function() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'spor_pt_reservations';
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
        spor_create_tables();
    }
});

// Varlıkları (CSS / JS) Yükle
add_action('wp_enqueue_scripts', 'spor_enqueue_assets');
function spor_enqueue_assets() {
    wp_enqueue_style('spor-custom-style', SPOR_PLUGIN_URL . 'assets/css/spor-styles.css', array(), time());
    wp_enqueue_script('spor-custom-script', SPOR_PLUGIN_URL . 'assets/js/spor-scripts.js', array(), time(), true);

    // 3D Three.js ve Spor Kompleksi Modeli
    wp_enqueue_script('threejs-lib', SPOR_PLUGIN_URL . 'assets/js/three.min.js', array(), 'r128', true);
    wp_enqueue_script('spor-3d-model', SPOR_PLUGIN_URL . 'assets/js/spor-3d-model.js', array('threejs-lib'), '1.0.2', true);
    wp_enqueue_script('spor-hero-3d', SPOR_PLUGIN_URL . 'assets/js/spor-hero-3d.js', array('threejs-lib'), '1.0.0', true);

    $s = spor_get_settings();
    $custom_css = ':root {
        --spor-primary: ' . esc_attr($s['primary_color']) . ' !important;
        --spor-primary-dark: ' . esc_attr($s['primary_dark']) . ' !important;
        --spor-bg-light: ' . esc_attr($s['bg_color']) . ' !important;
    }';
    wp_add_inline_style('spor-custom-style', $custom_css);

// Antrenörlerin dolu (rezerve edilmiş) saatlerini döndürür
function spor_get_trainer_booked_slots() {
    global $wpdb;
    $weekly_full = array(
        'Mert Yılmaz'  => array('Pazartesi 14:00', 'Salı 16:00', 'Çarşamba 11:00', 'Çarşamba 18:00', 'Perşembe 18:00', 'Cuma 16:00', 'Cumartesi 14:00'),
        'Selin Kaya'   => array('Pazartesi 14:00', 'Salı 10:00', 'Çarşamba 17:00', 'Çarşamba 19:30', 'Perşembe 14:00', 'Cuma 11:00', 'Cumartesi 16:00'),
        'Burak Demir'  => array('Pazartesi 10:00', 'Salı 18:00', 'Çarşamba 14:00', 'Çarşamba 16:00', 'Perşembe 15:00', 'Cuma 18:00', 'Cumartesi 11:00'),
        'Gamze Çelik'  => array('Pazartesi 11:00', 'Salı 15:00', 'Çarşamba 09:00', 'Çarşamba 18:30', 'Perşembe 17:00', 'Cuma 14:00', 'Cumartesi 14:00'),
    );
    $db_booked = array();
    $table = $wpdb->prefix . 'spor_pt_reservations';
    if ($wpdb->get_var("SHOW TABLES LIKE '$table'") === $table) {
        $rows = $wpdb->get_results("SELECT trainer_name, appointment_date, appointment_time FROM $table WHERE status != 'İptal Edildi'");
        if ($rows) {
            foreach ($rows as $r) {
                $db_booked[] = array(
                    'trainer' => $r->trainer_name,
                    'date'    => $r->appointment_date,
                    'time'    => substr($r->appointment_time, 0, 5),
                );
            }
        }
    }
    return array('weekly' => $weekly_full, 'db' => $db_booked);
}

    wp_localize_script('spor-custom-script', 'spor_ajax', array(
        'ajax_url'  => admin_url('admin-ajax.php'),
        'nonce'     => wp_create_nonce('spor_booking_nonce'),
        'booked_pt' => spor_get_trainer_booked_slots(),
    ));
}

// Erişilebilirlik Araç Çubuğunu Footer'a Enjekte Et
add_action('wp_footer', 'spor_render_accessibility_toolbar');
function spor_render_accessibility_toolbar() {
    ?>
    <!-- ERİŞİLEBİLİRLİK TETİKLEYİCİ BUTONU (CIRCULAR FAB) -->
    <button type="button" id="sporA11yTrigger" class="spor-a11y-fab" title="Erişilebilirlik Menüsü (Alt + A)" aria-label="Erişilebilirlik Menüsü">
        <svg class="spor-a11y-fab-icon" viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10" stroke-width="1.8"/>
            <circle cx="12" cy="6.8" r="1.5" fill="currentColor" stroke="none"/>
            <path d="M6.5 10.5c3.5-1 7.5-1 11 0"/>
            <path d="M12 10.5v4.5"/>
            <path d="M9.5 19.5l2.5-4.5 2.5 4.5"/>
        </svg>
        <span id="sporA11yActiveBadge" class="spor-a11y-active-badge" style="display:none;" title="Aktif özellik sayısı">0</span>
    </button>

    <!-- ERİŞİLEBİLİRLİK PANELİ (COMPACT MODAL CARD) -->
    <div id="sporA11yPanel" class="spor-a11y-panel spor-a11y-card" role="dialog" aria-modal="true" aria-label="Erişilebilirlik Paneli">
        <!-- Başlık -->
        <div class="spor-a11y-card-header">
            <div class="spor-a11y-card-title">
                <span class="spor-a11y-card-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" stroke-width="1.8"/>
                        <circle cx="12" cy="6.8" r="1.5" fill="#ffffff" stroke="none"/>
                        <path d="M6.5 10.5c3.5-1 7.5-1 11 0"/>
                        <path d="M12 10.5v4.5"/>
                        <path d="M9.5 19.5l2.5-4.5 2.5 4.5"/>
                    </svg>
                </span>
                <h4>ERİŞİLEBİLİRLİK PANELİ</h4>
            </div>
            <button type="button" id="sporA11yClose" class="spor-a11y-card-close" aria-label="Kapat">&times;</button>
        </div>

        <div class="spor-a11y-card-body">
            <!-- 1. Körler ve Görme Engelliler İçin Sesli Ekran Okuyucu -->
            <button type="button" id="a11yTTS" class="spor-a11y-tts-card-btn" aria-label="Körler ve Görme Engelliler İçin Sesli Ekran Okuyucu">
                <div class="spor-tts-left">
                    <span class="spor-tts-icon">🔊</span>
                    <div class="spor-tts-details">
                        <span class="spor-tts-title">Sesli Okuyucu (Ekran Oku)</span>
                        <span class="spor-tts-sub">Tıklanan metinleri sesli Türkçe dinleyin</span>
                    </div>
                </div>
                <span class="spor-tts-badge">Sesli Oku</span>
            </button>

            <!-- 2. Hızlı Araçlar Grid (2x4) -->
            <div class="spor-a11y-card-grid">
                <button type="button" id="a11yFontInc" class="spor-a11y-grid-btn" aria-label="Yazı Boyutunu Büyüt">
                    <span class="spor-a11y-grid-icon-text">A+</span>
                    <span class="spor-a11y-grid-label">Yazı Büyüt</span>
                </button>
                <button type="button" id="a11yFontDec" class="spor-a11y-grid-btn" aria-label="Yazı Boyutunu Küçült">
                    <span class="spor-a11y-grid-icon-text">A-</span>
                    <span class="spor-a11y-grid-label">Yazı Küçült</span>
                </button>
                <button type="button" id="a11yContrast" class="spor-a11y-grid-btn" aria-label="Yüksek Kontrast">
                    <span class="spor-a11y-grid-icon">🌓</span>
                    <span class="spor-a11y-grid-label">Yüksek Kontrast</span>
                </button>
                <button type="button" id="a11yGrayscale" class="spor-a11y-grid-btn" aria-label="Gri Tonlama">
                    <span class="spor-a11y-grid-icon">⬛</span>
                    <span class="spor-a11y-grid-label">Gri Tonlama</span>
                </button>
                <button type="button" id="a11yFontReadable" class="spor-a11y-grid-btn" aria-label="Okunabilir Yazı">
                    <span class="spor-a11y-grid-badge">abc</span>
                    <span class="spor-a11y-grid-label">Okunabilir Yazı</span>
                </button>
                <button type="button" id="a11yHighlightLinks" class="spor-a11y-grid-btn" aria-label="Linkleri Vurgula">
                    <span class="spor-a11y-grid-icon">🔗</span>
                    <span class="spor-a11y-grid-label">Linkleri Vurgula</span>
                </button>
                <button type="button" id="a11yRuler" class="spor-a11y-grid-btn" aria-label="Okuma Cetveli">
                    <span class="spor-a11y-grid-icon">📏</span>
                    <span class="spor-a11y-grid-label">Okuma Cetveli</span>
                </button>
                <button type="button" id="a11yCursor" class="spor-a11y-grid-btn" aria-label="Büyük İmleç">
                    <span class="spor-a11y-grid-icon">🖱️</span>
                    <span class="spor-a11y-grid-label">Büyük İmleç</span>
                </button>
            </div>

            <!-- Standart Ayarlara Dön Butonu -->
            <button type="button" id="a11yReset" class="spor-a11y-card-reset" aria-label="Standart Ayarlara Dön">
                <span>🔄</span> Standart Ayarlara Dön
            </button>
        </div>
    </div>

    <!-- KAĞAN AI BUTONU (ERİŞİLEBİLİRLİK ÜSTÜ) & SOHBET PENCERESİ -->
    <button type="button" id="sporKaganAiBtn" title="Kağan AI'ya Soru Sor" aria-label="Kağan AI Asistan">
        <span>✨</span>
        <span>Kağan AI</span>
    </button>

    <div id="sporKaganAiPanel" role="dialog" aria-label="Kağan AI Asistan">
        <div class="spor-ai-header">
            <div style="display:flex; align-items:center; gap:8px;">
                <span>🤖</span>
                <span>Kağan AI — Akıllı Tesis Asistanı</span>
            </div>
            <button type="button" id="sporKaganAiClose" style="background:none; border:none; font-size:1.3rem; cursor:pointer; color:#0f172a; line-height:1;">&times;</button>
        </div>
        <div class="spor-ai-messages" id="sporKaganAiMessages">
            <div class="spor-ai-msg bot">
                Merhaba! Ben <strong>Kağan AI</strong>. 🏋️‍♂️<br/>
                Eğitmenler, saha kiralama, hakem ücreti, üyelik paketleri veya çalışma saatlerimiz hakkında bana her şeyi sorabilirsiniz!
            </div>
        </div>
        <div class="spor-ai-chips">
            <button type="button" class="spor-ai-chip" data-q="Üyelik fiyatları nedir?">💳 Üyelik Fiyatları</button>
            <button type="button" class="spor-ai-chip" data-q="Hangi eğitmenler var?">🏋️ Eğitmenler</button>
            <button type="button" class="spor-ai-chip" data-q="Saha kiralama ve hakem ücreti ne kadar?">🏀 Saha &amp; Hakem</button>
            <button type="button" class="spor-ai-chip" data-q="Çalışma saatleri ve adres nedir?">📍 Saatler &amp; Adres</button>
        </div>
        <form id="sporKaganAiForm" class="spor-ai-input-row">
            <input type="text" id="sporKaganAiInput" placeholder="Kağan AI'ya sorunuzu yazın..." autocomplete="off" required />
            <button type="submit">Gönder</button>
        </form>
    </div>
    <?php
}

// AJAX: Kağan AI Akıllı Yanıt Motoru
add_action('wp_ajax_spor_kagan_ai', 'spor_handle_kagan_ai');
add_action('wp_ajax_nopriv_spor_kagan_ai', 'spor_handle_kagan_ai');
function spor_handle_kagan_ai() {
    $q = mb_strtolower(trim(sanitize_text_field($_POST['question'] ?? '')), 'UTF-8');
    $s = spor_get_settings();

    if (empty($q)) {
        wp_send_json_success(array('answer' => 'Lütfen bir soru yazın, size hemen yardımcı olayım!'));
    }

    $answer = '';
    if (preg_match('/üye|üyelik|paket|fiyat|ücret|bronz|gold|vip|platin/u', $q)) {
        $answer = "⭐ <strong>Üyelik Paketlerimiz:</strong><br>"
            . "• <strong>{$s['pkg_bronze_name']}:</strong> {$s['pkg_bronze_price']} TL / ay<br>"
            . "• <strong>{$s['pkg_gold_name']}:</strong> {$s['pkg_gold_price']} TL / ay (En popüler)<br>"
            . "• <strong>{$s['pkg_vip_name']}:</strong> {$s['pkg_vip_price']} TL / ay<br>"
            . "Hemen başvurmak için <a href='" . esc_url(home_url('/uyelik-islemleri/')) . "' style='color:#b48811; font-weight:700;'>Üyelik İşlemleri</a> sayfasını ziyaret edebilirsiniz.";
    } elseif (preg_match('/eğitmen|antrenör|hoca|pt|mert|selin|burak|gamze|gün|randevu/u', $q)) {
        $answer = "🏋️ <strong>Uzman PT Kadromuz:</strong><br>"
            . "• <strong>{$s['trainer_1_name']}</strong> ({$s['trainer_1_title']})<br>"
            . "• <strong>{$s['trainer_2_name']}</strong> ({$s['trainer_2_title']})<br>"
            . "• <strong>{$s['trainer_3_name']}</strong> ({$s['trainer_3_title']})<br>"
            . "• <strong>{$s['trainer_4_name']}</strong> ({$s['trainer_4_title']})<br>"
            . "Randevu formundan hem <strong>gün</strong> hem <strong>saat</strong> seçerek hemen randevu alabilirsiniz: <a href='" . esc_url(home_url('/pt-egitmenler/')) . "' style='color:#b48811; font-weight:700;'>PT &amp; Eğitmenler →</a>";
    } elseif (preg_match('/saha|salon|basketbol|voleybol|hakem|kirala/u', $q)) {
        $answer = "🏀 <strong>Salon &amp; Saha Kiralama:</strong><br>"
            . "• <strong>{$s['court_1_title']}:</strong> {$s['court_1_price']} TL / saat<br>"
            . "• <strong>{$s['court_2_title']}:</strong> {$s['court_2_price']} TL / saat<br>"
            . "• <strong>{$s['court_3_title']}:</strong> {$s['court_3_price']} TL / saat<br>"
            . "• <strong>Lisanslı Hakem Hizmeti:</strong> +{$s['referee_price']} TL / maç<br>"
            . "Detaylı rezervasyon için: <a href='" . esc_url(home_url('/salon-ve-kiralama/')) . "' style='color:#b48811; font-weight:700;'>Salon &amp; Kiralama →</a>";
    } elseif (preg_match('/saat|kaçta|açık|kapalı|adres|nerede|konum|telefon|iletişim/u', $q)) {
        $answer = "📍 <strong>İletişim &amp; Çalışma Saatleri:</strong><br>"
            . "• <strong>Adres:</strong> {$s['topbar_address']}<br>"
            . "• <strong>Telefon:</strong> {$s['topbar_phone']}<br>"
            . "• <strong>Hafta İçi:</strong> 07:00 – 23:00<br>"
            . "• <strong>Cumartesi:</strong> 08:00 – 22:00 | <strong>Pazar:</strong> 09:00 – 21:00";
    } elseif (preg_match('/olanak|duş|soyunma|otopark|kafe|protein|playstation|doom|3d/u', $q)) {
        $answer = "✨ <strong>Tesis Olanaklarımız:</strong><br>"
            . "7/24 sıcak sulu duşlar &amp; şifreli soyunma odaları, 150 araçlık otopark &amp; EV şarj üniteleri, Fit Kafe &amp; Protein Bar, PlayStation DOOM Lounge ve 3D İnteraktif Tesis Turu tesisimizde sizi bekliyor!";
    } elseif (preg_match('/merhaba|selam|hello|hi|hey/u', $q)) {
        $answer = "Merhaba! 👋 Kagan Spor Kompleksi'ne hoş geldiniz. Üyelikler, eğitmen randevuları, saha kiralama veya tesis olanakları hakkında ne öğrenmek istersiniz?";
    } else {
        $answer = "Bu konuda size memnuniyetle yardımcı olurum! <strong>Üyelik paketleri</strong>, <strong>PT eğitmenleri</strong>, <strong>basketbol/voleybol saha kiralama</strong>, <strong>hakem hizmeti</strong> veya <strong>adres &amp; çalışma saatleri</strong> hakkında soru sorabilirsiniz. Dilerseniz <strong>{$s['topbar_phone']}</strong> numarasından da bize ulaşabilirsiniz.";
    }

    wp_send_json_success(array('answer' => $answer));
}

// Görsel Yardımcı Fonksiyonu
function spor_get_img($name) {
    $upload_dir = wp_upload_dir();
    $local_url  = $upload_dir['baseurl'] . '/spor_media/' . $name;
    $local_file = trailingslashit($upload_dir['basedir']) . 'spor_media/' . $name;
    if (file_exists($local_file)) {
        $local_url .= '?v=' . filemtime($local_file);
    }
    return esc_url($local_url);
}

// AJAX: PT Randevu Kaydet
add_action('wp_ajax_spor_book_pt', 'spor_handle_pt_booking');
add_action('wp_ajax_nopriv_spor_book_pt', 'spor_handle_pt_booking');
function spor_handle_pt_booking() {
    global $wpdb;
    $trainer = sanitize_text_field($_POST['trainer'] ?? '');
    $type    = sanitize_text_field($_POST['training_type'] ?? 'Bireysel Antrenman');
    $day     = sanitize_text_field($_POST['day'] ?? '');
    $date    = sanitize_text_field($_POST['date'] ?? date('Y-m-d'));
    $time    = sanitize_text_field($_POST['time'] ?? '10:00');
    $name    = sanitize_text_field($_POST['name'] ?? '');
    $country_code = sanitize_text_field($_POST['country_code'] ?? '');
    $phone   = sanitize_text_field($_POST['phone'] ?? '');
    if (!empty($country_code) && strpos($phone, '+') === false) {
        $phone = $country_code . ' ' . $phone;
    }
    $email   = sanitize_email($_POST['email'] ?? '');
    $notes   = sanitize_textarea_field($_POST['notes'] ?? '');
    if (!empty($day) && stripos($notes, $day) === false) {
        $notes = trim("Gün: $day\n" . $notes);
    }

    if (empty($trainer) || empty($name) || empty($phone)) {
        wp_send_json_error(array('message' => 'Lütfen zorunlu alanları (Antrenör, İsim, Telefon) doldurunuz.'));
    }

    // Dolu saat kontrolü (Kırmızı dolu saatler satın alınamaz)
    $booked = spor_get_trainer_booked_slots();
    $short_time = substr($time, 0, 5);
    if (!empty($day) && isset($booked['weekly'][$trainer]) && in_array("$day $short_time", $booked['weekly'][$trainer], true)) {
        wp_send_json_error(array('message' => "❌ $trainer için $day saat $short_time doludur! Kırmızı ile işaretlenen dolu saatler satın alınamaz, lütfen başka bir saat seçiniz."));
    }
    foreach ($booked['db'] as $b) {
        if ($b['trainer'] === $trainer && $b['date'] === $date && $b['time'] === $short_time) {
            wp_send_json_error(array('message' => "❌ $trainer için $date tarihinde saat $short_time doludur! Lütfen müsait bir saat seçiniz."));
        }
    }

    $table = $wpdb->prefix . 'spor_pt_reservations';
    $wpdb->insert($table, array(
        'trainer_name'     => $trainer,
        'training_type'    => $type,
        'appointment_date' => $date,
        'appointment_time' => $time,
        'client_name'      => $name,
        'client_phone'     => $phone,
        'client_email'     => $email,
        'notes'            => $notes,
        'status'           => 'Onaylandı'
    ));

    $day_label = !empty($day) ? " ($day)" : '';
    wp_send_json_success(array('message' => "Sayın $name, $trainer ile $date$day_label saat $time için $type randevunuz başarıyla oluşturulmuştur. Rezervasyon No: #" . $wpdb->insert_id));
}

// AJAX: Saha Kiralama Kaydet
add_action('wp_ajax_spor_book_court', 'spor_handle_court_booking');
add_action('wp_ajax_nopriv_spor_book_court', 'spor_handle_court_booking');
function spor_handle_court_booking() {
    global $wpdb;
    $court    = sanitize_text_field($_POST['court_name'] ?? 'Basketbol Salonu 1');
    $date     = sanitize_text_field($_POST['rental_date'] ?? date('Y-m-d'));
    $time     = sanitize_text_field($_POST['start_time'] ?? '18:00');
    $duration = intval($_POST['duration_hours'] ?? 1);
    $referee  = isset($_POST['referee_service']) ? 1 : 0;
    $name     = sanitize_text_field($_POST['client_name'] ?? '');
    $phone    = sanitize_text_field($_POST['client_phone'] ?? '');
    $email    = sanitize_email($_POST['client_email'] ?? '');

    if (empty($name) || empty($phone)) {
        wp_send_json_error(array('message' => 'Lütfen İsim ve Telefon alanlarını doldurunuz.'));
    }

    $hourly_rate = 600;
    $total = ($duration * $hourly_rate) + ($referee ? 400 : 0);

    $table = $wpdb->prefix . 'spor_court_rentals';
    $wpdb->insert($table, array(
        'court_name'      => $court,
        'rental_date'     => $date,
        'start_time'      => $time,
        'duration_hours'  => $duration,
        'referee_service' => $referee,
        'client_name'     => $name,
        'client_phone'    => $phone,
        'client_email'    => $email,
        'total_price'     => $total,
        'status'          => 'Onaylandı'
    ));

    $referee_txt = $referee ? ' ve Lisanslı Hakem Tahsisi Dahil' : '';
    wp_send_json_success(array('message' => "Sayın $name, $court için $date saat $time ($duration Saat$referee_txt) rezervasyonunuz tamamlandı. Toplam Tutar: " . number_format($total, 0, ',', '.') . " TL. Rezervasyon No: #" . $wpdb->insert_id));
}

// AJAX: Üyelik Başvurusu Kaydet
add_action('wp_ajax_spor_apply_membership', 'spor_handle_membership');
add_action('wp_ajax_nopriv_spor_apply_membership', 'spor_handle_membership');
function spor_handle_membership() {
    global $wpdb;
    $package = sanitize_text_field($_POST['package_name'] ?? 'Gold Üyelik');
    $name    = sanitize_text_field($_POST['full_name'] ?? '');
    $tc      = sanitize_text_field($_POST['tc_kimlik'] ?? '');
    $country_code = sanitize_text_field($_POST['country_code'] ?? '');
    $phone   = sanitize_text_field($_POST['phone'] ?? '');
    if (!empty($country_code) && strpos($phone, '+') === false) {
        $phone = $country_code . ' ' . $phone;
    }
    $email   = sanitize_email($_POST['email'] ?? '');
    $birth   = sanitize_text_field($_POST['birth_date'] ?? '1995-01-01');
    $branch  = sanitize_text_field($_POST['branch'] ?? 'Ana Kompleks');

    if (empty($name) || empty($phone) || empty($email)) {
        wp_send_json_error(array('message' => 'Lütfen Ad-Soyad, Telefon ve E-posta alanlarını eksiksiz doldurunuz.'));
    }

    $table = $wpdb->prefix . 'spor_memberships';
    $wpdb->insert($table, array(
        'package_name' => $package,
        'full_name'    => $name,
        'tc_kimlik'    => $tc,
        'phone'        => $phone,
        'email'        => $email,
        'birth_date'   => $birth,
        'branch'       => $branch,
        'status'       => 'Aktif Üye'
    ));

    wp_send_json_success(array('message' => "Tebrikler $name! $package başvurunuz başarıyla alınmıştır. Üyelik numaranız: #SPOR-" . (1000 + $wpdb->insert_id) . ". Tesisimize kimliğinizle gelerek üye kartınızı teslim alabilirsiniz."));
}

// AJAX: WordPress Uyumlu Kullanıcı Girişi
add_action('wp_ajax_nopriv_spor_user_login', 'spor_handle_user_login');
add_action('wp_ajax_spor_user_login', 'spor_handle_user_login');
function spor_handle_user_login() {
    check_ajax_referer('spor_auth_nonce', 'nonce');

    $login_input = sanitize_text_field($_POST['user_login'] ?? '');
    $password    = $_POST['user_pass'] ?? '';
    $remember    = !empty($_POST['remember']);

    if (empty($login_input) || empty($password)) {
        wp_send_json_error(array('message' => 'Lütfen kullanıcı adı/e-posta ve şifrenizi giriniz.'));
    }

    if (is_email($login_input)) {
        $user_by_email = get_user_by('email', $login_input);
        if ($user_by_email) {
            $login_input = $user_by_email->user_login;
        }
    }

    $user = wp_signon(array(
        'user_login'    => $login_input,
        'user_password' => $password,
        'remember'      => $remember,
    ), is_ssl());

    if (is_wp_error($user)) {
        wp_send_json_error(array('message' => 'Kullanıcı adı veya şifre hatalı. Lütfen kontrol edip tekrar deneyin.'));
    }

    wp_set_current_user($user->ID);
    $is_admin = user_can($user, 'manage_options');

    wp_send_json_success(array(
        'message'      => 'Hoş geldiniz, ' . esc_html($user->display_name ?: $user->user_login) . '! Yönlendiriliyorsunuz...',
        'is_admin'     => $is_admin,
        'redirect_url' => $is_admin ? admin_url() : '',
    ));
}

// AJAX: WordPress Uyumlu Kullanıcı Kaydı (wp_users + WP Admin Kullanıcılar uyumlu)
add_action('wp_ajax_nopriv_spor_user_register', 'spor_handle_user_register');
add_action('wp_ajax_spor_user_register', 'spor_handle_user_register');
function spor_handle_user_register() {
    check_ajax_referer('spor_auth_nonce', 'nonce');

    $full_name = sanitize_text_field($_POST['full_name'] ?? '');
    $username  = sanitize_user($_POST['user_login'] ?? '', true);
    $email     = sanitize_email($_POST['user_email'] ?? '');
    $pass      = $_POST['user_pass'] ?? '';
    $pass_conf = $_POST['user_pass_confirm'] ?? '';

    if (empty($full_name) || empty($username) || empty($email) || empty($pass)) {
        wp_send_json_error(array('message' => 'Lütfen tüm zorunlu alanları doldurunuz.'));
    }
    if (!validate_username($username)) {
        wp_send_json_error(array('message' => 'Geçersiz kullanıcı adı. Lütfen yalnızca harf, rakam veya alt çizgi kullanın.'));
    }
    if (!is_email($email)) {
        wp_send_json_error(array('message' => 'Lütfen geçerli bir e-posta adresi giriniz.'));
    }
    if (strlen($pass) < 6) {
        wp_send_json_error(array('message' => 'Şifreniz en az 6 karakter olmalıdır.'));
    }
    if ($pass !== $pass_conf) {
        wp_send_json_error(array('message' => 'Girdiğiniz şifreler eşleşmiyor.'));
    }
    if (username_exists($username)) {
        wp_send_json_error(array('message' => 'Bu kullanıcı adı zaten kayıtlı. Lütfen başka bir kullanıcı adı seçin.'));
    }
    if (email_exists($email)) {
        wp_send_json_error(array('message' => 'Bu e-posta adresiyle daha önce kayıt oluşturulmuş.'));
    }

    $parts      = preg_split('/\s+/', trim($full_name), 2);
    $first_name = $parts[0] ?? $full_name;
    $last_name  = $parts[1] ?? '';

    $user_id = wp_insert_user(array(
        'user_login'   => $username,
        'user_email'   => $email,
        'user_pass'    => $pass,
        'display_name' => $full_name,
        'first_name'   => $first_name,
        'last_name'    => $last_name,
        'role'         => 'subscriber',
    ));

    if (is_wp_error($user_id)) {
        wp_send_json_error(array('message' => $user_id->get_error_message()));
    }

    wp_set_current_user($user_id);
    wp_set_auth_cookie($user_id, true, is_ssl());

    wp_send_json_success(array(
        'message' => 'Kaydınız başarıyla oluşturuldu! Hoş geldiniz, ' . esc_html($full_name) . '.',
    ));
}


// SHORTCODES TANIMLAMALARI

// 1. [spor_anasayfa]
add_shortcode('spor_anasayfa', 'spor_render_home_page');
function spor_render_home_page() {
    $s = spor_get_settings();
    $hero_3d = ($s['hero_3d_enabled'] === '1');
    ob_start();
    ?>
    <!-- HERO BÖLÜMÜ (3D DIŞ BİNA ANİMASYONU -> HERO FOTOĞRAF & YAZI) -->
    <div id="sporHeroBanner" class="spor-hero-banner" style="position: relative; overflow: hidden; min-height: 440px; display: flex; align-items: center; justify-content: center; background: linear-gradient(90deg, rgba(253, 251, 247, 0.90) 0%, rgba(250, 243, 220, 0.72) 55%, rgba(253, 251, 247, 0.35) 100%), url('<?php echo esc_url($s['hero_bg_url']); ?>') center top/cover no-repeat; border: 2px solid var(--spor-primary, #d4af37); border-radius: 22px; padding: 60px 30px; color: #1c1917; margin-bottom: 45px; text-align: center; box-shadow: 0 20px 45px rgba(180, 136, 17, 0.14);">
        <?php if ($hero_3d) : ?>
        <!-- 3D Dış Cephe Bina Animasyonu Katmanı -->
        <div id="sporHero3dStage" style="position: absolute; inset: 0; z-index: 5; background: #e2e8f0; transition: opacity 0.65s ease, visibility 0.65s ease;">
            <div id="sporHero3dCanvas" style="width: 100%; height: 100%;"></div>
            <div style="position: absolute; top: 16px; left: 20px; background: rgba(255,255,255,0.92); border: 1.5px solid #d4af37; color: #926c0a; padding: 6px 14px; border-radius: 20px; font-size: 0.78rem; font-weight: 800; letter-spacing: 0.5px;">
                🏛️ KAGAN SPOR KOMPLEKSİ — 3D DIŞ GÖRÜNÜM
            </div>
            <button type="button" id="sporHeroSkip3d" style="position: absolute; bottom: 18px; right: 20px; background: linear-gradient(135deg, #d4af37, #eab308); color: #0f172a; border: none; padding: 8px 16px; border-radius: 20px; font-weight: 800; font-size: 0.82rem; cursor: pointer; box-shadow: 0 4px 14px rgba(212,175,55,0.4);">
                Geç / Yazıyı Göster →
            </button>
        </div>
        <?php endif; ?>

        <!-- Hero Fotoğraf Üzeri İçerik Katmanı -->
        <div id="sporHeroContent" style="position: relative; z-index: 2; width: 100%; transition: opacity 0.7s ease, transform 0.7s ease; <?php echo $hero_3d ? 'opacity: 0; transform: translateY(14px);' : 'opacity: 1; transform: translateY(0);'; ?>">
            <span class="spor-title-badge" style="background: rgba(254,252,232,0.95); color:#926c0a; border:1.5px solid #d4af37;"><span data-tr="<?php echo esc_attr($s['hero_badge']); ?>" data-en="🏆 THE BEST SPORTS COMPLEX EXPERIENCE"><?php echo esc_html($s['hero_badge']); ?></span></span>
            <h1 class="spor-hero-title" style="font-size: clamp(2rem, 5vw, 3.2rem); font-weight: 900; margin: 15px 0 20px; line-height: 1.15; color:#1c1917; text-shadow: 0 2px 12px rgba(255,255,255,0.85);"><?php echo esc_html($s['hero_title']); ?> <span style="color:#b48811;" data-tr="<?php echo esc_attr($s['hero_title_highlight']); ?>" data-en="DISCOVER!"><?php echo esc_html($s['hero_title_highlight']); ?></span></h1>
            <p class="spor-hero-lead" style="font-size: 1.15rem; max-width: 800px; margin: 0 auto 30px; color: #44403c; font-weight: 600; line-height: 1.6; text-shadow: 0 1px 8px rgba(255,255,255,0.9);">
                <?php echo esc_html($s['hero_desc']); ?>
            </p>
            <div class="spor-hero-buttons" style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
                <a href="<?php echo esc_url(home_url('/pt-egitmenler/')); ?>" class="btn-spor-primary" style="font-size: 1rem; padding: 12px 24px;" data-tr="<?php echo esc_attr($s['hero_btn1_text']); ?>" data-en="💪 Explore PT &amp; Training"><?php echo esc_html($s['hero_btn1_text']); ?></a>
                <a href="<?php echo esc_url(home_url('/salon-ve-kiralama/')); ?>" class="btn-spor-outline" style="background: rgba(255,255,255,0.9); border:2px solid #d4af37; color:#926c0a !important; font-size: 1rem; padding: 12px 24px;"><?php echo esc_html($s['hero_btn2_text']); ?></a>
                <a href="<?php echo esc_url(home_url('/uyelik-islemleri/')); ?>" class="btn-spor-primary" style="background:#ffffff !important; color:#0f172a !important; border:2px solid #d4af37 !important; font-size: 1rem; padding: 12px 24px;" data-tr="<?php echo esc_attr($s['hero_btn3_text']); ?>" data-en="⭐ Membership Application"><?php echo esc_html($s['hero_btn3_text']); ?></a>
            </div>
        </div>

        <?php if ($hero_3d) : ?>
        <button type="button" id="sporHeroReplay3d" style="display: none; position: absolute; bottom: 14px; right: 16px; z-index: 4; background: rgba(255,255,255,0.92); color: #926c0a; border: 1.5px solid #d4af37; padding: 6px 12px; border-radius: 16px; font-size: 0.75rem; font-weight: 800; cursor: pointer; align-items: center; gap: 5px;">
            🏛️ 3D Dış Görünümü İzle
        </button>
        <?php endif; ?>
    </div>

    <!-- HIZLI ÖZELLİKLER GRİDİ -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="spor-card p-4 text-center">
                <div style="font-size: 2.5rem; color:#d4af37; margin-bottom: 10px;">🏋️‍♂️</div>
                <h4 style="font-weight: 800; font-size: 1.2rem;">Bireysel &amp; Grup PT</h4>
                <p style="color:#64748b; font-size: 0.9rem; margin-bottom: 0;">Sertifikalı antrenörlerle kişiye özel 1-e-1 ve grup dersleri.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="spor-card p-4 text-center">
                <div style="font-size: 2.5rem; color:#d4af37; margin-bottom: 10px;">🏀</div>
                <h4 style="font-weight: 800; font-size: 1.2rem;">2 Basketbol Salonu</h4>
                <p style="color:#64748b; font-size: 0.9rem; margin-bottom: 0;">FIBA standartlarında parke ve akrilik zeminli modern sahalar.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="spor-card p-4 text-center">
                <div style="font-size: 2.5rem; color:#d4af37; margin-bottom: 10px;">🏐</div>
                <h4 style="font-weight: 800; font-size: 1.2rem;">Voleybol Sahası</h4>
                <p style="color:#64748b; font-size: 0.9rem; margin-bottom: 0;">Şok emici esnek zemin ve profesyonel file donanımı.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="spor-card p-4 text-center">
                <div style="font-size: 2.5rem; color:#d4af37; margin-bottom: 10px;">🏁</div>
                <h4 style="font-weight: 800; font-size: 1.2rem;">Hakem Ayarlama</h4>
                <p style="color:#64748b; font-size: 0.9rem; margin-bottom: 0;">Maç ve turnuvalarınız için federasyon lisanslı resmi hakemler.</p>
            </div>
        </div>
    </div>

    <!-- 3D İNTERAKTİF SPOR KOMPLEKSİ VE HOVER ZOOM -->
    <?php echo do_shortcode('[spor_3d_kompleks]'); ?>

    <!-- ÖNE ÇIKAN HİZMET VE ALANLAR (SAYFA ÖZETLERİ) -->
    <div class="spor-section">
        <div class="text-center mb-5">
            <span class="spor-title-badge" data-tr="TESİSLERİMİZ &amp; HİZMETLERİMİZ" data-en="OUR FACILITIES &amp; SERVICES">TESİSLERİMİZ &amp; HİZMETLERİMİZ</span>
            <h2 class="spor-section-title" data-tr="Kagan Spor Kompleksi Ayrıcalıkları" data-en="Kagan Sports Complex Privileges">Kagan Spor Kompleksi Ayrıcalıkları</h2>
            <p class="spor-lead" data-tr="Detaylı bilgi, randevu ve başvuru için dilediğiniz bölüme göz atın." data-en="Explore the sections for detailed information, bookings and applications.">Detaylı bilgi, randevu ve başvuru için dilediğiniz bölüme göz atın.</p>
        </div>

        <div class="row g-4 mb-4">
            <!-- 1. PT & Eğitmenler -->
            <div class="col-md-6 col-lg-3">
                <div class="spor-facility-card h-100 d-flex flex-column" style="background:#111827; border:1px solid #1f293d; border-radius:18px; overflow:hidden;">
                    <div class="spor-facility-img-wrap" style="height:190px; position:relative; overflow:hidden;">
                        <img src="<?php echo spor_get_img('pt_individual.jpg'); ?>" alt="PT & Eğitmenler" style="width:100%; height:100%; object-fit:cover;" />
                        <span class="spor-facility-badge" style="position:absolute; top:12px; left:12px; background:#d4af37; color:#fff; font-size:0.72rem; font-weight:800; padding:4px 10px; border-radius:20px;">KİŞİSEL KOÇLUK</span>
                    </div>
                    <div class="spor-facility-body d-flex flex-column flex-grow-1 p-4">
                        <h4 style="font-weight: 800; font-size: 1.15rem; margin-bottom: 8px;">PT &amp; Eğitmenler</h4>
                        <p style="color: #94a3b8; font-size: 0.88rem; line-height: 1.5; flex-grow: 1;">Uzman antrenörler, Tanita vücut analizi ve hedefinize özel birebir / grup antrenman programları.</p>
                        <a href="<?php echo esc_url(home_url('/pt-egitmenler/')); ?>" class="btn-spor-primary w-100 text-center mt-3" style="font-size: 0.85rem; padding: 10px 14px;">Eğitmenleri İncele →</a>
                    </div>
                </div>
            </div>

            <!-- 2. Salon ve Kiralama -->
            <div class="col-md-6 col-lg-3">
                <div class="spor-facility-card h-100 d-flex flex-column" style="background:#111827; border:1px solid #1f293d; border-radius:18px; overflow:hidden;">
                    <div class="spor-facility-img-wrap" style="height:190px; position:relative; overflow:hidden;">
                        <img src="<?php echo spor_get_img('basketball_1.jpg'); ?>" alt="Salon ve Saha Kiralama" style="width:100%; height:100%; object-fit:cover;" />
                        <span class="spor-facility-badge" style="position:absolute; top:12px; left:12px; background:#d4af37; color:#0f172a; font-size:0.72rem; font-weight:800; padding:4px 10px; border-radius:20px;">FIBA STANDART</span>
                    </div>
                    <div class="spor-facility-body d-flex flex-column flex-grow-1 p-4">
                        <h4 style="font-weight: 800; font-size: 1.15rem; margin-bottom: 8px;">Salon &amp; Kiralama</h4>
                        <p style="color: #94a3b8; font-size: 0.88rem; line-height: 1.5; flex-grow: 1;">2 adet parke zemin basketbol salonu, 1 voleybol sahası ve resmi maç hakemi ayarlama imkanı.</p>
                        <a href="<?php echo esc_url(home_url('/salon-ve-kiralama/')); ?>" class="btn-spor-primary w-100 text-center mt-3" style="font-size: 0.85rem; padding: 10px 14px;">Sahaları Rezerve Et →</a>
                    </div>
                </div>
            </div>

            <!-- 3. Tesis Olanakları -->
            <div class="col-md-6 col-lg-3">
                <div class="spor-facility-card h-100 d-flex flex-column" style="background:#111827; border:1px solid #1f293d; border-radius:18px; overflow:hidden;">
                    <div class="spor-facility-img-wrap" style="height:190px; position:relative; overflow:hidden;">
                        <img src="<?php echo spor_get_img('shower.jpg'); ?>" alt="Tesis Olanakları" style="width:100%; height:100%; object-fit:cover;" />
                        <span class="spor-facility-badge" style="position:absolute; top:12px; left:12px; background:#d4af37; color:#0f172a; font-size:0.72rem; font-weight:800; padding:4px 10px; border-radius:20px;">KONFOR ALANLARI</span>
                    </div>
                    <div class="spor-facility-body d-flex flex-column flex-grow-1 p-4">
                        <h4 style="font-weight: 800; font-size: 1.15rem; margin-bottom: 8px;">Tesis Olanakları</h4>
                        <p style="color: #94a3b8; font-size: 0.88rem; line-height: 1.5; flex-grow: 1;">Hijyenik soyunma odaları, sıcak duşlar, geniş otopark ve taze sporcu menülü Fit Kafe.</p>
                        <a href="<?php echo esc_url(home_url('/tesis-olanaklari/')); ?>" class="btn-spor-primary w-100 text-center mt-3" style="font-size: 0.85rem; padding: 10px 14px;">Tesis Detayları →</a>
                    </div>
                </div>
            </div>

            <!-- 4. Üyelik İşlemleri -->
            <div class="col-md-6 col-lg-3">
                <div class="spor-facility-card h-100 d-flex flex-column" style="background:#111827; border:1px solid #1f293d; border-radius:18px; overflow:hidden;">
                    <div class="spor-facility-img-wrap" style="height:190px; position:relative; overflow:hidden;">
                        <img src="<?php echo spor_get_img('parking.jpg'); ?>" alt="Üyelik İşlemleri" style="width:100%; height:100%; object-fit:cover;" />
                        <span class="spor-facility-badge" style="position:absolute; top:12px; left:12px; background:#d4af37; color:#0f172a; font-size:0.72rem; font-weight:800; padding:4px 10px; border-radius:20px;">AVANTAJLI PLANLAR</span>
                    </div>
                    <div class="spor-facility-body d-flex flex-column flex-grow-1 p-4">
                        <h4 style="font-weight: 800; font-size: 1.15rem; margin-bottom: 8px;">Üyelik Paketleri</h4>
                        <p style="color: #94a3b8; font-size: 0.88rem; line-height: 1.5; flex-grow: 1;">Aylık, 6 aylık ve yıllık avantajlı üyelikler; online başvuru ve anında kayıt formu.</p>
                        <a href="<?php echo esc_url(home_url('/uyelik-islemleri/')); ?>" class="btn-spor-primary w-100 text-center mt-3" style="font-size: 0.85rem; padding: 10px 14px;">Üye Ol &amp; Başvur →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ÖNE ÇIKAN TEKNOLOJİ VE İNOVASYON ÖZELLİKLERİ -->
    <div id="farklilik-section" class="spor-section" style="border-radius: 24px; padding: 40px 30px; margin: 40px 0; text-align: center;">
        <h2 class="spor-section-title">Kagan Spor Kompleksi Farklılık ve İnovasyon Özellikleri</h2>
        <p class="spor-lead" style="max-width: 900px; margin: 0 auto 25px;">
            Standart bir spor sitesinin ötesine geçerek projeyi benzersiz kılan yenilikçi özellikler: <strong>İnteraktif Sağlık &amp; Fitness Hesaplayıcıları</strong> (BMI, Kalori, Su İhtiyacı), <strong>Günün Fitness Meydan Okuması (Daily Challenge)</strong>, <strong>Tesis Canlı Doluluk &amp; Çevre Sensör Monitörü</strong>, <strong>Federasyon Lisanslı Hakem Ayarlama (+400 TL)</strong> ve <strong>WCAG 2.1 AA Erişilebilirlik Paneli</strong>.
        </p>
        <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
            <a href="#bmi-section" class="btn-spor-outline spor-farklilik-btn">🧮 Sağlık Hesaplayıcıları</a>
            <a href="#meydan-okuma-section" class="btn-spor-outline spor-farklilik-btn">🏆 Günlük Meydan Okuma</a>
            <a href="#canli-veri-section" class="btn-spor-outline spor-farklilik-btn">📡 Canlı Sensör &amp; Kameralar</a>
            <a href="#court-section" class="btn-spor-outline spor-farklilik-btn">🏁 Lisanslı Hakem Hizmeti</a>
            <a href="Sistem_Kullanim_Kitapcigi.html" target="_blank" class="btn-spor-primary" style="font-size: 0.9rem;">📖 Sistem Kullanım Kitapçığı (HTML)</a>
        </div>
    </div>

    <!-- SALON İÇİ CANLI VERİ -->
    <div id="canli-veri-section" class="spor-section" style="background: #0f151e; border:1px solid #1e2736; border-radius: 24px; padding: 45px 30px; margin: 40px 0;">
        <div class="text-center">
            <span class="spor-title-badge" data-tr="CANLI SİSTEM" data-en="LIVE SYSTEM">CANLI SİSTEM</span>
            <h2 class="spor-section-title" data-tr="Salon İçi Canlı Veri ve Operasyon Detayları" data-en="Live Gym Data &amp; Operation Details">Salon İçi Canlı Veri ve Operasyon Detayları</h2>
            <p class="spor-lead" data-tr="Şu anki doluluk durumunu görün, saatlik yoğunluk haritasıyla ziyaretinizi planlayın." data-en="See current occupancy, plan your visit with the hourly intensity map.">Şu anki doluluk durumunu görün, saatlik yoğunluk haritasıyla ziyaretinizi planlayın.</p>
        </div>
        <?php echo do_shortcode('[spor_canli_veri]'); ?>
    </div>

    <!-- MEYDAN OKUMALAR & LİDERLİK TABLOSU -->
    <div id="meydan-okuma-section" class="spor-section" style="background: #0f151e; border:1px solid #1e2736; border-radius: 24px; padding: 45px 30px; margin: 40px 0;">
        <div class="text-center">
            <span class="spor-title-badge">REKABET & BAŞARI</span>
            <h2 class="spor-section-title" data-tr="Salon Meydan Okumaları" data-en="Gym Challenges">Salon Meydan Okumaları</h2>
            <p class="spor-lead">Aktif zorluklara katılın, rozetler kazanın ve ayın en istikrarlı sporcuları arasına girin.</p>
        </div>
        <?php echo do_shortcode('[spor_meydan_okuma]'); ?>
    </div>

    <!-- VÜCUT KİTLE İNDEKSİ (BMI) HESAPLAMA -->
    <div id="bmi-section" class="spor-section" style="background: #0f151e; border:1px solid #1e2736; border-radius: 24px; padding: 45px 30px; margin: 40px 0;">
        <div class="text-center">
            <span class="spor-title-badge" data-tr="SAĞLIK &amp; FİTNESS ANALİZİ" data-en="HEALTH &amp; FITNESS ANALYSIS">SAĞLIK &amp; FİTNESS ANALİZİ</span>
            <h2 class="spor-section-title" data-tr="Vücut Kitle İndeksi (BMI) Hesaplama" data-en="Body Mass Index (BMI) Calculator">Vücut Kitle İndeksi (BMI) Hesaplama</h2>
            <p class="spor-lead" data-tr="Boy ve kilonuzu girerek vücut kitle indeksinizi, ideal kilo aralığınızı ve size özel antrenman önerimizi anında öğrenin." data-en="Enter your height and weight to instantly calculate your body mass index, ideal weight range, and personalized workout recommendation.">Boy ve kilonuzu girerek vücut kitle indeksinizi, ideal kilo aralığınızı ve size özel antrenman önerimizi anında öğrenin.</p>
        </div>
        <?php echo do_shortcode('[spor_bmi_hesaplama]'); ?>
    </div>

    <!-- ETKİLEŞİM ALANLARI -->
    <div id="etkilesim-section" class="spor-section" style="background: #0f151e; border:1px solid #1e2736; border-radius: 24px; padding: 45px 30px; margin: 40px 0;">
        <div class="text-center">
            <span class="spor-title-badge">TOPLULUK & KATILIM</span>
            <h2 class="spor-section-title" data-tr="Etkileşim Alanları" data-en="Interaction Areas">Etkileşim Alanları</h2>
            <p class="spor-lead">Spor haberlerine yorum yapın, anketlere katılın ve deneyimlerinizi sosyal medyada paylaşın.</p>
        </div>
        <?php echo do_shortcode('[spor_etkilesim_alanlari]'); ?>
    </div>

    <!-- ENVATO & GITHUB BİLGİLENDİRME KUTUSU -->
    <div class="spor-section">
        <?php echo do_shortcode('[spor_envato_git]'); ?>
    </div>
    <?php
    return ob_get_clean();
}



// 2. [spor_pt_egitmenler] (Tüm PT Kapsamı)
add_shortcode('spor_pt_egitmenler', 'spor_render_pt_section');
function spor_render_pt_section() {
    ob_start();
    ?>
    <!-- BİREYSEL VE GRUPSAL ANTRENMAN KARŞILAŞTIRMASI -->
    <div class="row g-4 mb-5">
        <div class="col-lg-6">
            <div class="spor-card">
                <div class="spor-card-img-wrap">
                    <img src="<?php echo spor_get_img('pt_individual.jpg'); ?>" alt="Bireysel Antrenman (Personal Training)" />
                    <span class="spor-card-badge">BİREYSEL PT</span>
                </div>
                <div class="spor-card-body">
                    <h3 style="font-weight: 800; font-size: 1.4rem; color: #1e293b;">1-e-1 Bireysel Antrenman</h3>
                    <p style="color: #64748b; line-height: 1.6;">Tamamen sizin vücut yapınıza, kondisyonunuza ve hedefinize özel birebir koçluk.</p>
                    <ul style="color: #475569; font-size: 0.95rem; margin-bottom: 20px; padding-left: 20px;">
                        <li><strong>Kişiye Özel Program:</strong> Hipertrofi (kas kazanımı), yağ yakımı, postür düzeltme.</li>
                        <li><strong>Vücut Analizi:</strong> Tanita profesyonel yağ-kas-su ölçümü ve aylık gelişim takibi.</li>
                        <li><strong>Beslenme Danışmanlığı:</strong> Hedefe uygun makro/mikro beslenme planlaması.</li>
                        <li><strong>Esnek Saatler:</strong> Eğitmeninizle ortak takvim üzerinden seans planlama.</li>
                    </ul>
                    <a href="#spor-pt-booking-section" class="btn-spor-primary mt-auto">Bireysel PT Randevusu Al</a>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="spor-card">
                <div class="spor-card-img-wrap">
                    <img src="<?php echo spor_get_img('pt_group.jpg'); ?>" alt="Grupsal Antrenman ve Dersler" />
                    <span class="spor-card-badge" style="background:#10b981;">GRUP DERSLERİ</span>
                </div>
                <div class="spor-card-body">
                    <h3 style="font-weight: 800; font-size: 1.4rem; color: #1e293b;">Grupsal Antrenmanlar & Stüdyo</h3>
                    <p style="color: #64748b; line-height: 1.6;">Yüksek enerjili grup dinamizmi ve müzik eşliğinde motivasyon dolu sınıflar.</p>
                    <ul style="color: #475569; font-size: 0.95rem; margin-bottom: 20px; padding-left: 20px;">
                        <li><strong>Mat & Reformer Pilates:</strong> Omurga sağlığı, esneklik ve merkez bölge kuvveti (Kontenjan: 8 kişi).</li>
                        <li><strong>Crossfit & WOD:</strong> Güç, patlayıcılık ve kardiyovasküler dayanıklılık (Kontenjan: 12 kişi).</li>
                        <li><strong>Spinning / Indoor Cycling:</strong> Yüksek kalori yakımı ve bacak dayanıklılığı (Kontenjan: 15 kişi).</li>
                        <li><strong>Yoga & HIIT:</strong> Zihinsel denge, esneklik ve metabolik hızlandırma.</li>
                    </ul>
                    <a href="#spor-schedule-section" class="btn-spor-outline mt-auto">Haftalık Ders Programını Gör</a>
                </div>
            </div>
        </div>
    </div>

    <!-- PT PAKETLERİ VE SEANS ÜCRETLERİ -->
    <div class="mb-5">
        <div class="text-center mb-4">
            <span class="spor-title-badge">ŞEFFAF FİYATLANDIRMA</span>
            <h3 class="spor-sub-title" style="font-weight: 800; font-size: 1.8rem;">PT Paketleri ve Seans Ücretleri</h3>
            <p style="color:#64748b;">Hedefinize en uygun seans paketini avantajlı fiyatlarla seçin.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="spor-price-card">
                    <div>
                        <h4 style="font-weight:800; font-size:1.2rem; color:#334155;">Deneme Seansı</h4>
                        <div class="spor-price-val">500 <span>TL / seans</span></div>
                        <p style="color:#64748b; font-size:0.85rem;">Antrenör ve salonu tanıma</p>
                        <ul class="spor-price-features">
                            <li><i class="fas fa-check-circle"></i> 50 Dk 1-e-1 Antrenman</li>
                            <li><i class="fas fa-check-circle"></i> Temel Kondisyon Analizi</li>
                            <li><i class="fas fa-check-circle"></i> Tesis ve Duş Kullanımı</li>
                            <li><i class="fas fa-check-circle"></i> Dolap ve Havlu Servisi</li>
                        </ul>
                    </div>
                    <a href="#spor-pt-booking-section" class="btn-spor-outline w-100">Seans Al</a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="spor-price-card">
                    <div>
                        <h4 style="font-weight:800; font-size:1.2rem; color:#334155;">10 Seans PT Paketi</h4>
                        <div class="spor-price-val">4.500 <span>TL</span></div>
                        <p style="color:#64748b; font-size:0.85rem;">Seans başı 450 TL</p>
                        <ul class="spor-price-features">
                            <li><i class="fas fa-check-circle"></i> 10 x 50 Dk Özel Ders</li>
                            <li><i class="fas fa-check-circle"></i> Kişiye Özel Beslenme Planı</li>
                            <li><i class="fas fa-check-circle"></i> Tanita Vücut Ölçümü</li>
                            <li><i class="fas fa-check-circle"></i> 2 Ay Geçerlilik Süresi</li>
                        </ul>
                    </div>
                    <a href="#spor-pt-booking-section" class="btn-spor-outline w-100">Paket Seç</a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="spor-price-card featured">
                    <span class="spor-featured-badge">EN ÇOK TERCİH EDİLEN</span>
                    <div>
                        <h4 style="font-weight:800; font-size:1.2rem; color:#d4af37;">20 Seans VIP Paket</h4>
                        <div class="spor-price-val">8.000 <span>TL</span></div>
                        <p style="color:#64748b; font-size:0.85rem;">Seans başı 400 TL (Avantajlı)</p>
                        <ul class="spor-price-features">
                            <li><i class="fas fa-check-circle"></i> 20 x 50 Dk Bireysel PT</li>
                            <li><i class="fas fa-check-circle"></i> Tam Kapsamlı Vücut & Postür Takibi</li>
                            <li><i class="fas fa-check-circle"></i> Özel Diyetisyen Beslenme Listesi</li>
                            <li><i class="fas fa-check-circle"></i> 4 Ay Geçerlilik + 2 Telafi Dersi</li>
                            <li><i class="fas fa-check-circle"></i> Protein Bar İndirim Kuponu</li>
                        </ul>
                    </div>
                    <a href="#spor-pt-booking-section" class="btn-spor-primary w-100">VIP Paketi Al</a>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="spor-price-card">
                    <div>
                        <h4 style="font-weight:800; font-size:1.2rem; color:#334155;">Grup Dersi (Aylık Sınırsız)</h4>
                        <div class="spor-price-val">3.200 <span>TL / ay</span></div>
                        <p style="color:#64748b; font-size:0.85rem;">Tüm stüdyo sınıfları dahil</p>
                        <ul class="spor-price-features">
                            <li><i class="fas fa-check-circle"></i> Sınırsız Pilates & Reformer</li>
                            <li><i class="fas fa-check-circle"></i> Sınırsız Spinning & Crossfit</li>
                            <li><i class="fas fa-check-circle"></i> Yoga & HIIT Seansları</li>
                            <li><i class="fas fa-check-circle"></i> Haftalık 28 Farklı Ders Seçeneği</li>
                        </ul>
                    </div>
                    <a href="#spor-schedule-section" class="btn-spor-outline w-100">Kayıt Ol</a>
                </div>
            </div>
        </div>
    </div>

    <!-- HAFTALIK DERS PROGRAMI / EĞİTİM DETAYLARI, KAPSAMI, GÜNLER VE SAATLER -->
    <div id="spor-schedule-section" class="mb-5">
        <div class="text-center mb-4">
            <span class="spor-title-badge">DERS VE EĞİTİM PROGRAMI</span>
            <h3 class="spor-sub-title" style="font-weight: 800; font-size: 1.8rem;">Haftalık Grup & PT Eğitim Çizelgesi</h3>
            <p style="color:#64748b;">Ders süreleri 50 dakikadır. Dersler başlamadan 10 dakika önce stüdyoda hazır bulunulması rica olunur.</p>
        </div>

        <div class="spor-schedule-table-wrap">
            <table class="spor-schedule-table">
                <thead>
                    <tr>
                        <th style="width: 100px;" data-tr="Saat" data-en="Time">Saat</th>
                        <th data-tr="Pazartesi" data-en="Monday">Pazartesi</th>
                        <th data-tr="Salı" data-en="Tuesday">Salı</th>
                        <th data-tr="Çarşamba" data-en="Wednesday">Çarşamba</th>
                        <th data-tr="Perşembe" data-en="Thursday">Perşembe</th>
                        <th data-tr="Cuma" data-en="Friday">Cuma</th>
                        <th data-tr="Cumartesi" data-en="Saturday">Cumartesi</th>
                        <th data-tr="Pazar" data-en="Sunday">Pazar</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="font-weight:bold; text-align:center; background:#f1f5f9; vertical-align:middle;">08:00 - 09:00</td>
                        <td>
                            <div class="spor-class-slot spinning">
                                <div class="spor-class-title">🚴 Morning Spinning</div>
                                <div class="spor-class-trainer">Burak Demir (15 Kişi)</div>
                            </div>
                        </td>
                        <td>
                            <div class="spor-class-slot yoga">
                                <div class="spor-class-title">🧘 Sabah Yogası</div>
                                <div class="spor-class-trainer">Selin Kaya (10 Kişi)</div>
                            </div>
                        </td>
                        <td>
                            <div class="spor-class-slot spinning">
                                <div class="spor-class-title">🚴 Morning Spinning</div>
                                <div class="spor-class-trainer">Burak Demir (15 Kişi)</div>
                            </div>
                        </td>
                        <td>
                            <div class="spor-class-slot yoga">
                                <div class="spor-class-title">🧘 Sabah Yogası</div>
                                <div class="spor-class-trainer">Selin Kaya (10 Kişi)</div>
                            </div>
                        </td>
                        <td>
                            <div class="spor-class-slot spinning">
                                <div class="spor-class-title">🚴 Power Cycling</div>
                                <div class="spor-class-trainer">Burak Demir (15 Kişi)</div>
                            </div>
                        </td>
                        <td>
                            <div class="spor-class-slot crossfit">
                                <div class="spor-class-title">🔥 Weekend WOD</div>
                                <div class="spor-class-trainer">Mert Yılmaz (12 Kişi)</div>
                            </div>
                        </td>
                        <td style="color:#94a3b8; text-align:center; vertical-align:middle; font-size:0.85rem;">Serbest Çalışma</td>
                    </tr>
                    <tr>
                        <td style="font-weight:bold; text-align:center; background:#f1f5f9; vertical-align:middle;">11:00 - 12:00</td>
                        <td>
                            <div class="spor-class-slot pilates">
                                <div class="spor-class-title">🩰 Reformer Pilates</div>
                                <div class="spor-class-trainer">Selin Kaya (8 Kişi)</div>
                            </div>
                        </td>
                        <td>
                            <div class="spor-class-slot hiit">
                                <div class="spor-class-title">⚡ Fonksiyonel HIIT</div>
                                <div class="spor-class-trainer">Gamze Çelik (12 Kişi)</div>
                            </div>
                        </td>
                        <td>
                            <div class="spor-class-slot pilates">
                                <div class="spor-class-title">🩰 Reformer Pilates</div>
                                <div class="spor-class-trainer">Selin Kaya (8 Kişi)</div>
                            </div>
                        </td>
                        <td>
                            <div class="spor-class-slot hiit">
                                <div class="spor-class-title">⚡ Fonksiyonel HIIT</div>
                                <div class="spor-class-trainer">Gamze Çelik (12 Kişi)</div>
                            </div>
                        </td>
                        <td>
                            <div class="spor-class-slot pilates">
                                <div class="spor-class-title">🩰 Reformer Pilates</div>
                                <div class="spor-class-trainer">Selin Kaya (8 Kişi)</div>
                            </div>
                        </td>
                        <td>
                            <div class="spor-class-slot pilates">
                                <div class="spor-class-title">🩰 Pilates Matwork</div>
                                <div class="spor-class-trainer">Selin Kaya (12 Kişi)</div>
                            </div>
                        </td>
                        <td>
                            <div class="spor-class-slot yoga">
                                <div class="spor-class-title">🧘 Yin Yoga & Esneme</div>
                                <div class="spor-class-trainer">Selin Kaya (15 Kişi)</div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight:bold; text-align:center; background:#f1f5f9; vertical-align:middle;">15:00 - 16:00</td>
                        <td>
                            <div class="spor-class-slot">
                                <div class="spor-class-title">🏋️ 1-e-1 Özel PT Seansları</div>
                                <div class="spor-class-trainer">Mert Yılmaz / Bireysel</div>
                            </div>
                        </td>
                        <td>
                            <div class="spor-class-slot">
                                <div class="spor-class-title">🏋️ 1-e-1 Özel PT Seansları</div>
                                <div class="spor-class-trainer">Burak Demir / Bireysel</div>
                            </div>
                        </td>
                        <td>
                            <div class="spor-class-slot">
                                <div class="spor-class-title">🏋️ 1-e-1 Özel PT Seansları</div>
                                <div class="spor-class-trainer">Gamze Çelik / Bireysel</div>
                            </div>
                        </td>
                        <td>
                            <div class="spor-class-slot">
                                <div class="spor-class-title">🏋️ 1-e-1 Özel PT Seansları</div>
                                <div class="spor-class-trainer">Mert Yılmaz / Bireysel</div>
                            </div>
                        </td>
                        <td>
                            <div class="spor-class-slot">
                                <div class="spor-class-title">🏋️ 1-e-1 Özel PT Seansları</div>
                                <div class="spor-class-trainer">Burak Demir / Bireysel</div>
                            </div>
                        </td>
                        <td>
                            <div class="spor-class-slot">
                                <div class="spor-class-title">🏋️ 1-e-1 Özel PT Seansları</div>
                                <div class="spor-class-trainer">Tüm Eğitmenler</div>
                            </div>
                        </td>
                        <td>
                            <div class="spor-class-slot">
                                <div class="spor-class-title">🏋️ 1-e-1 Özel PT Seansları</div>
                                <div class="spor-class-trainer">Randevulu Seanslar</div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight:bold; text-align:center; background:#f1f5f9; vertical-align:middle;">18:30 - 19:30</td>
                        <td>
                            <div class="spor-class-slot crossfit">
                                <div class="spor-class-title">🔥 Crossfit / WOD</div>
                                <div class="spor-class-trainer">Burak Demir (12 Kişi)</div>
                            </div>
                        </td>
                        <td>
                            <div class="spor-class-slot spinning">
                                <div class="spor-class-title">🚴 Night Cycling</div>
                                <div class="spor-class-trainer">Mert Yılmaz (15 Kişi)</div>
                            </div>
                        </td>
                        <td>
                            <div class="spor-class-slot crossfit">
                                <div class="spor-class-title">🔥 Crossfit / Strength</div>
                                <div class="spor-class-trainer">Burak Demir (12 Kişi)</div>
                            </div>
                        </td>
                        <td>
                            <div class="spor-class-slot spinning">
                                <div class="spor-class-title">🚴 Night Cycling</div>
                                <div class="spor-class-trainer">Mert Yılmaz (15 Kişi)</div>
                            </div>
                        </td>
                        <td>
                            <div class="spor-class-slot hiit">
                                <div class="spor-class-title">⚡ Full Body Blast</div>
                                <div class="spor-class-trainer">Gamze Çelik (15 Kişi)</div>
                            </div>
                        </td>
                        <td style="color:#94a3b8; text-align:center; vertical-align:middle; font-size:0.85rem;">Basketbol / Turnuva</td>
                        <td style="color:#94a3b8; text-align:center; vertical-align:middle; font-size:0.85rem;">Voleybol / Turnuva</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- İNTERAKTİF ANTRENÖR SEÇİMİ VE ONLİNE RANDEVU FORMU -->
    <div id="spor-pt-booking-section" class="spor-form-card mb-5">
        <div class="row">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <span class="spor-title-badge">ANTRENÖRÜNÜ BELİRLE</span>
                <h3 class="spor-sub-title" style="font-weight: 800; font-size: 1.8rem; margin-bottom: 12px;">Hedefine Göre Antrenörünü Seç</h3>
                <p style="color:#64748b; font-size:0.95rem; line-height:1.6;">
                    Hedefiniz ne olursa olsun, uzman antrenörlerimiz size eşlik etmeye hazır. Aşağıdaki kriterlere göre eğitmeninizi filtreleyebilir, online randevu formunu doldurarak hemen ilk adımınızı atabilirsiniz.
                </p>

                <div class="mb-4">
                    <label class="spor-filter-label" style="font-weight:700; font-size:0.85rem; margin-bottom:8px; display:block;">Hedefe Göre Filtrele:</label>
                    <div style="display:flex; flex-wrap:wrap; gap:8px;">
                        <button type="button" class="btn-spor-primary spor-trainer-filter-btn" data-filter="all" style="padding:6px 14px; font-size:0.85rem;">Tümü</button>
                        <button type="button" class="btn-spor-outline spor-trainer-filter-btn" data-filter="kas" style="padding:6px 14px; font-size:0.85rem;">Kas Kazanımı</button>
                        <button type="button" class="btn-spor-outline spor-trainer-filter-btn" data-filter="kilo" style="padding:6px 14px; font-size:0.85rem;">Kilo Verme & HIIT</button>
                        <button type="button" class="btn-spor-outline spor-trainer-filter-btn" data-filter="pilates" style="padding:6px 14px; font-size:0.85rem;">Pilates & Postür</button>
                        <button type="button" class="btn-spor-outline spor-trainer-filter-btn" data-filter="kondisyon" style="padding:6px 14px; font-size:0.85rem;">Kondisyon & Crossfit</button>
                    </div>
                </div>

                <?php $s_pt = spor_get_settings(); ?>
                <!-- Mini Antrenör Kartları -->
                <div class="row g-2">
                    <div class="col-6 spor-trainer-item" data-category="kas kondisyon" data-trainer-name="<?php echo esc_attr($s_pt['trainer_1_name']); ?>" style="cursor:pointer;">
                        <div style="display:flex; gap:10px; align-items:center; background:#182230; padding:10px; border-radius:10px; border:1px solid #2a374a;">
                            <img src="<?php echo esc_url($s_pt['trainer_1_img']); ?>" style="width:45px; height:45px; border-radius:50%; object-fit:cover; object-position:top center;" alt="<?php echo esc_attr($s_pt['trainer_1_name']); ?>" />
                            <div>
                                <div class="spor-mini-trainer-name" style="font-weight:700; font-size:0.85rem; color:#fff;"><?php echo esc_html($s_pt['trainer_1_name']); ?></div>
                                <div style="color:#b48811; font-size:0.75rem; font-weight:700;">Baş Antrenör • <?php echo esc_html($s_pt['trainer_1_price']); ?> TL</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 spor-trainer-item" data-category="pilates" data-trainer-name="<?php echo esc_attr($s_pt['trainer_2_name']); ?>" style="cursor:pointer;">
                        <div style="display:flex; gap:10px; align-items:center; background:#182230; padding:10px; border-radius:10px; border:1px solid #2a374a;">
                            <img src="<?php echo esc_url($s_pt['trainer_2_img']); ?>" style="width:45px; height:45px; border-radius:50%; object-fit:cover; object-position:top center;" alt="<?php echo esc_attr($s_pt['trainer_2_name']); ?>" />
                            <div>
                                <div class="spor-mini-trainer-name" style="font-weight:700; font-size:0.85rem; color:#fff;"><?php echo esc_html($s_pt['trainer_2_name']); ?></div>
                                <div style="color:#b48811; font-size:0.75rem; font-weight:700;">Pilates • <?php echo esc_html($s_pt['trainer_2_price']); ?> TL</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 spor-trainer-item" data-category="kondisyon" data-trainer-name="<?php echo esc_attr($s_pt['trainer_3_name']); ?>" style="cursor:pointer;">
                        <div style="display:flex; gap:10px; align-items:center; background:#182230; padding:10px; border-radius:10px; border:1px solid #2a374a;">
                            <img src="<?php echo esc_url($s_pt['trainer_3_img']); ?>" style="width:45px; height:45px; border-radius:50%; object-fit:cover; object-position:top center;" alt="<?php echo esc_attr($s_pt['trainer_3_name']); ?>" />
                            <div>
                                <div class="spor-mini-trainer-name" style="font-weight:700; font-size:0.85rem; color:#fff;"><?php echo esc_html($s_pt['trainer_3_name']); ?></div>
                                <div style="color:#b48811; font-size:0.75rem; font-weight:700;">CrossFit • <?php echo esc_html($s_pt['trainer_3_price']); ?> TL</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 spor-trainer-item" data-category="kilo" data-trainer-name="<?php echo esc_attr($s_pt['trainer_4_name']); ?>" style="cursor:pointer;">
                        <div style="display:flex; gap:10px; align-items:center; background:#182230; padding:10px; border-radius:10px; border:1px solid #2a374a;">
                            <img src="<?php echo esc_url($s_pt['trainer_4_img']); ?>" style="width:45px; height:45px; border-radius:50%; object-fit:cover; object-position:top center;" alt="<?php echo esc_attr($s_pt['trainer_4_name']); ?>" />
                            <div>
                                <div class="spor-mini-trainer-name" style="font-weight:700; font-size:0.85rem; color:#fff;"><?php echo esc_html($s_pt['trainer_4_name']); ?></div>
                                <div style="color:#b48811; font-size:0.75rem; font-weight:700;">Fonksiyonel • <?php echo esc_html($s_pt['trainer_4_price']); ?> TL</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ONLİNE RANDEVU VE REZERVASYON FORMU -->
            <div class="col-lg-6">
                <div class="spor-inner-booking-box" style="background:#121822; border:1px solid #2a374a; border-radius:14px; padding:24px;">
                    <h4 style="font-weight:800; font-size:1.3rem; color:#ffffff; margin-bottom:15px;">🗓️ Online PT & Randevu Formu</h4>
                    
                    <form id="sporPtBookingForm">
                        <div class="spor-form-group">
                            <label for="spor_pt_trainer">Antrenör Seçiniz *</label>
                            <select id="spor_pt_trainer" name="trainer" class="spor-form-control" required>
                                <option value="<?php echo esc_attr($s_pt['trainer_1_name']); ?>"><?php echo esc_html($s_pt['trainer_1_name']); ?> - Vücut Geliştirme &amp; Kas Kazanımı (<?php echo esc_html($s_pt['trainer_1_price']); ?> TL / Seans)</option>
                                <option value="<?php echo esc_attr($s_pt['trainer_2_name']); ?>"><?php echo esc_html($s_pt['trainer_2_name']); ?> - Pilates Reformer &amp; Omurga Postürü (<?php echo esc_html($s_pt['trainer_2_price']); ?> TL / Seans)</option>
                                <option value="<?php echo esc_attr($s_pt['trainer_3_name']); ?>"><?php echo esc_html($s_pt['trainer_3_name']); ?> - CrossFit &amp; Kondisyon Koçu (<?php echo esc_html($s_pt['trainer_3_price']); ?> TL / Seans)</option>
                                <option value="<?php echo esc_attr($s_pt['trainer_4_name']); ?>"><?php echo esc_html($s_pt['trainer_4_name']); ?> - Fonksiyonel Fitness &amp; Kilo Verme (<?php echo esc_html($s_pt['trainer_4_price']); ?> TL / Seans)</option>
                            </select>
                        </div>

                        <div class="row g-2">
                            <div class="col-md-4 spor-form-group">
                                <label for="spor_pt_type">Eğitim Tipi *</label>
                                <select id="spor_pt_type" name="training_type" class="spor-form-control">
                                    <option value="Bireysel PT (1-e-1)">Bireysel PT (1-e-1)</option>
                                    <option value="Pilates Reformer (Bireysel)">Pilates Reformer (Bireysel)</option>
                                    <option value="Grup Dersi Katılımı">Grup Dersi Katılımı</option>
                                    <option value="Ücretsiz Deneme Seansı">Ücretsiz Deneme Seansı</option>
                                </select>
                            </div>
                            <div class="col-md-4 spor-form-group">
                                <label for="spor_pt_day">Antrenman Günü *</label>
                                <select id="spor_pt_day" name="day" class="spor-form-control" required>
                                    <option value="Pazartesi">Pazartesi</option>
                                    <option value="Salı">Salı</option>
                                    <option value="Çarşamba">Çarşamba</option>
                                    <option value="Perşembe">Perşembe</option>
                                    <option value="Cuma">Cuma</option>
                                    <option value="Cumartesi">Cumartesi</option>
                                    <option value="Pazar">Pazar</option>
                                </select>
                            </div>
                            <div class="col-md-4 spor-form-group">
                                <label for="spor_pt_date">Randevu Tarihi *</label>
                                <input type="date" id="spor_pt_date" name="date" class="spor-form-control" value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required />
                            </div>
                        </div>

                        <div class="row g-2">
                            <div class="col-md-6 spor-form-group">
                                <label for="spor_pt_time">Saat Dilimi *</label>
                                <select id="spor_pt_time" name="time" class="spor-form-control">
                                    <option value="09:00">09:00 - 10:00</option>
                                    <option value="10:00">10:00 - 11:00</option>
                                    <option value="11:00">11:00 - 12:00</option>
                                    <option value="14:00">14:00 - 15:00</option>
                                    <option value="15:00">15:00 - 16:00</option>
                                    <option value="16:00">16:00 - 17:00</option>
                                    <option value="17:00">17:00 - 18:00</option>
                                    <option value="18:00">18:00 - 19:00</option>
                                    <option value="18:30">18:30 - 19:30</option>
                                    <option value="19:30">19:30 - 20:30</option>
                                </select>
                            </div>
                            <div class="col-md-6 spor-form-group">
                                <label for="spor_pt_name">Adınız Soyadınız *</label>
                                <input type="text" id="spor_pt_name" name="name" class="spor-form-control" placeholder="Ad Soyad" required />
                            </div>
                        </div>

                        <!-- Görsel Saat Durum Kartları (Kırmızılar Dolu & Seçilemez) -->
                        <div class="spor-form-group" style="margin-top:-4px; margin-bottom:14px;">
                            <div style="font-size:0.78rem; font-weight:700; margin-bottom:6px;">Seçili Gün Saat Durumu (<span style="color:#b91c1c;">🔴 Kırmızılar Dolu &amp; Seçilemez</span>):</div>
                            <div id="sporPtTimePills" style="display:flex; flex-wrap:wrap; gap:6px;"></div>
                        </div>

                        <div class="row g-2">
                            <div class="col-md-6 spor-form-group">
                                <label for="spor_pt_phone_number">Telefon Numaranız *</label>
                                <div class="spor-phone-input-wrapper">
                                    <div class="spor-country-selector" id="spor_pt_country_selector">
                                        <span class="spor-selected-flag" id="spor_pt_flag">🇹🇷</span>
                                        <span class="spor-selected-dial" id="spor_pt_dial">+90</span>
                                        <span class="spor-caret">▾</span>
                                        <div class="spor-country-dropdown" id="spor_pt_dropdown"></div>
                                    </div>
                                    <input type="tel" id="spor_pt_phone_number" name="phone" class="spor-phone-number-input" placeholder="5XX XXX XX XX" required />
                                    <input type="hidden" id="spor_pt_country_code" name="country_code" value="+90" />
                                </div>
                            </div>
                            <div class="col-md-6 spor-form-group">
                                <label for="spor_pt_email">E-posta Adresiniz</label>
                                <input type="email" id="spor_pt_email" name="email" class="spor-form-control" placeholder="ornek@mail.com" />
                            </div>
                        </div>

                        <div class="spor-form-group">
                            <label for="spor_pt_notes">Hedefiniz / Ek Notlar</label>
                            <textarea id="spor_pt_notes" name="notes" class="spor-form-control" rows="2" placeholder="Örn: Kilo vermek istiyorum, bel fıtığım var vb."></textarea>
                        </div>

                        <button type="submit" class="btn-spor-primary w-100" style="padding:12px;">Randevuyu Onayla ve Kaydet</button>
                        <div id="sporPtFormMsg"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}



// 3. [spor_antrenorler] (Kim, Resmi, Uzmanlık Alanı, Özgeçmiş, Sertifika & Belgeler, Online Takvim)
add_shortcode('spor_antrenorler', 'spor_render_trainers_section');
function spor_render_trainers_section() {
    $s = spor_get_settings();
    ob_start();
    ?>
    <div class="spor-section">
        <div class="text-center">
            <span class="spor-title-badge">UZMAN KADROMUZ</span>
            <h2 class="spor-section-title">Antrenörlerimiz ve Başarı Hikayeleri</h2>
            <p class="spor-lead">Akademik geçmişe, federasyon lisanslarına ve uluslararası sertifikalara sahip profesyonel antrenör ekibimizle tanışın.</p>
        </div>

        <div class="row g-4 mb-5">
            <!-- 1. Eğitmen -->
            <div class="col-lg-6">
                <div class="spor-trainer-card">
                    <div class="row g-0">
                        <div class="col-md-5">
                            <div class="spor-trainer-header h-100">
                                <img src="<?php echo esc_url($s['trainer_1_img']); ?>" alt="<?php echo esc_attr($s['trainer_1_name']); ?>" />
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="spor-trainer-info">
                                <h3 class="spor-trainer-name"><?php echo esc_html($s['trainer_1_name']); ?></h3>
                                <div class="spor-trainer-title"><?php echo esc_html($s['trainer_1_title']); ?></div>
                                <div class="spor-trainer-price-pill">💳 <?php echo esc_html($s['trainer_1_price']); ?> TL / Seans</div>
                                <div class="spor-badge-list">
                                    <span class="spor-badge">Hipertrofi</span>
                                    <span class="spor-badge">Kuvvet Gelişimi</span>
                                    <span class="spor-badge">Yarışma Hazırlığı</span>
                                </div>
                                <p style="font-size:0.85rem; color:#475569; line-height:1.5;">
                                    <strong>Özgeçmiş:</strong> <?php echo esc_html($s['trainer_1_bio']); ?>
                                </p>
                                <div class="spor-cert-box">
                                    <strong>Sertifika ve Resmi Belgeler:</strong>
                                    <ul>
                                        <li>TVGFBF 3. Kademe Kıdemli Vücut Geliştirme Antrenörü</li>
                                        <li>ISSA Master Fitness Trainer Diploması</li>
                                        <li>Sporcu Biyomekaniği ve Sakatlık Sonrası Egzersiz Uzmanlığı</li>
                                    </ul>
                                </div>
                                
                                <!-- ONLİNE TAKVİM -->
                                <div style="margin-top:12px;">
                                    <div style="font-weight:700; font-size:0.8rem; color:#1e293b;">📅 Online Müsaitlik Takvimi (<span style="color:#b91c1c;">Kırmızılar Dolu</span>):</div>
                                    <div style="display:flex; gap:6px; flex-wrap:wrap; margin-top:6px;">
                                        <span class="spor-cal-slot" data-trainer="<?php echo esc_attr($s['trainer_1_name']); ?>" data-time="Pazartesi 10:00">Pzt 10:00</span>
                                        <span class="spor-cal-slot-full" data-trainer="<?php echo esc_attr($s['trainer_1_name']); ?>" data-time="Salı 16:00" title="Bu saat doludur, seçilemez">🔴 Sal 16:00 (DOLU)</span>
                                        <span class="spor-cal-slot" data-trainer="<?php echo esc_attr($s['trainer_1_name']); ?>" data-time="Çarşamba 14:00">Çar 14:00</span>
                                        <span class="spor-cal-slot-full" data-trainer="<?php echo esc_attr($s['trainer_1_name']); ?>" data-time="Perşembe 18:00" title="Bu saat doludur, seçilemez">🔴 Per 18:00 (DOLU)</span>
                                        <span class="spor-cal-slot" data-trainer="<?php echo esc_attr($s['trainer_1_name']); ?>" data-time="Cumartesi 11:00">Cmt 11:00</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Selin Kaya -->
            <div class="col-lg-6">
                <div class="spor-trainer-card">
                    <div class="row g-0">
                        <div class="col-md-5">
                            <div class="spor-trainer-header h-100">
                                <img src="<?php echo esc_url($s['trainer_2_img']); ?>" alt="<?php echo esc_attr($s['trainer_2_name']); ?> - Pilates & Omurga Uzmanı" />
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="spor-trainer-info">
                                <h3 class="spor-trainer-name"><?php echo esc_html($s['trainer_2_name']); ?></h3>
                                <div class="spor-trainer-title"><?php echo esc_html($s['trainer_2_title']); ?></div>
                                <div class="spor-trainer-price-pill">💳 <?php echo esc_html($s['trainer_2_price']); ?> TL / Seans</div>
                                <div class="spor-badge-list">
                                    <span class="spor-badge">Reformer</span>
                                    <span class="spor-badge">Matwork</span>
                                    <span class="spor-badge">Skolyoz & Kifoz</span>
                                </div>
                                <p style="font-size:0.85rem; color:#475569; line-height:1.5;">
                                    <strong>Özgeçmiş:</strong> Hacettepe Üniversitesi Fizik Tedavi ve Rehabilitasyon bölümü altyapısıyla 8 yıldır omurga sağlığı, reformer pilates ve hamile pilatesi alanında uzmanlaşmıştır.
                                </p>
                                <div class="spor-cert-box">
                                    <strong>Sertifika ve Resmi Belgeler:</strong>
                                    <ul>
                                        <li>PMA Certified Pilates Teacher (Uluslararası)</li>
                                        <li>Comprehensive Reformer & Cadillac Master Eğitmen</li>
                                        <li>Klinik Pilates ve Omurga Deformiteleri Sertifikası</li>
                                    </ul>
                                </div>

                                <!-- ONLİNE TAKVİM -->
                                <div style="margin-top:12px;">
                                    <div style="font-weight:700; font-size:0.8rem; color:#1e293b;">📅 Online Müsaitlik Takvimi (<span style="color:#b91c1c;">Kırmızılar Dolu</span>):</div>
                                    <div style="display:flex; gap:6px; flex-wrap:wrap; margin-top:6px;">
                                        <span class="spor-cal-slot-full" data-trainer="<?php echo esc_attr($s['trainer_2_name']); ?>" data-time="Pazartesi 14:00" title="Bu saat doludur, seçilemez">🔴 Pzt 14:00 (DOLU)</span>
                                        <span class="spor-cal-slot" data-trainer="<?php echo esc_attr($s['trainer_2_name']); ?>" data-time="Salı 09:00">Sal 09:00</span>
                                        <span class="spor-cal-slot" data-trainer="<?php echo esc_attr($s['trainer_2_name']); ?>" data-time="Salı 11:00">Sal 11:00</span>
                                        <span class="spor-cal-slot-full" data-trainer="<?php echo esc_attr($s['trainer_2_name']); ?>" data-time="Çarşamba 17:00" title="Bu saat doludur, seçilemez">🔴 Çar 17:00 (DOLU)</span>
                                        <span class="spor-cal-slot" data-trainer="<?php echo esc_attr($s['trainer_2_name']); ?>" data-time="Cumartesi 10:00">Cmt 10:00</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Burak Demir -->
            <div class="col-lg-6">
                <div class="spor-trainer-card">
                    <div class="row g-0">
                        <div class="col-md-5">
                            <div class="spor-trainer-header h-100">
                                <img src="<?php echo esc_url($s['trainer_3_img']); ?>" alt="<?php echo esc_attr($s['trainer_3_name']); ?> - CrossFit ve Kondisyon" />
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="spor-trainer-info">
                                <h3 class="spor-trainer-name"><?php echo esc_html($s['trainer_3_name']); ?></h3>
                                <div class="spor-trainer-title"><?php echo esc_html($s['trainer_3_title']); ?></div>
                                <div class="spor-trainer-price-pill">💳 <?php echo esc_html($s['trainer_3_price']); ?> TL / Seans</div>
                                <div class="spor-badge-list">
                                    <span class="spor-badge">Kondisyon</span>
                                    <span class="spor-badge">Olimpik Halter</span>
                                    <span class="spor-badge">Dayanıklılık</span>
                                </div>
                                <p style="font-size:0.85rem; color:#475569; line-height:1.5;">
                                    <strong>Özgeçmiş:</strong> Eski milli atletizm sporcusu olan Burak Koç, yüksek tempolu interval antrenmanları (HIIT) ve profesyonel sporculara yönelik atletik performans koçluğu vermektedir.
                                </p>
                                <div class="spor-cert-box">
                                    <strong>Sertifika ve Resmi Belgeler:</strong>
                                    <ul>
                                        <li>CrossFit Level 2 Trainer (CF-L2)</li>
                                        <li>Uluslararası Halter Federasyonu (IWF) Kaldırış Sertifikası</li>
                                        <li>First Aid & CPR İlk Yardım Sertifikası</li>
                                    </ul>
                                </div>

                                <!-- ONLİNE TAKVİM -->
                                <div style="margin-top:12px;">
                                    <div style="font-weight:700; font-size:0.8rem; color:#1e293b;">📅 Online Müsaitlik Takvimi (<span style="color:#b91c1c;">Kırmızılar Dolu</span>):</div>
                                    <div style="display:flex; gap:6px; flex-wrap:wrap; margin-top:6px;">
                                        <span class="spor-cal-slot" data-trainer="<?php echo esc_attr($s['trainer_3_name']); ?>" data-time="Pazartesi 18:30">Pzt 18:30</span>
                                        <span class="spor-cal-slot-full" data-trainer="<?php echo esc_attr($s['trainer_3_name']); ?>" data-time="Salı 18:00" title="Bu saat doludur, seçilemez">🔴 Sal 18:00 (DOLU)</span>
                                        <span class="spor-cal-slot" data-trainer="<?php echo esc_attr($s['trainer_3_name']); ?>" data-time="Çarşamba 18:30">Çar 18:30</span>
                                        <span class="spor-cal-slot-full" data-trainer="<?php echo esc_attr($s['trainer_3_name']); ?>" data-time="Perşembe 15:00" title="Bu saat doludur, seçilemez">🔴 Per 15:00 (DOLU)</span>
                                        <span class="spor-cal-slot" data-trainer="<?php echo esc_attr($s['trainer_3_name']); ?>" data-time="Cumartesi 14:00">Cmt 14:00</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. Gamze Çelik -->
            <div class="col-lg-6">
                <div class="spor-trainer-card">
                    <div class="row g-0">
                        <div class="col-md-5">
                            <div class="spor-trainer-header h-100">
                                <img src="<?php echo esc_url($s['trainer_4_img']); ?>" alt="<?php echo esc_attr($s['trainer_4_name']); ?> - Fonksiyonel Fitness & Beslenme" />
                            </div>
                        </div>
                        <div class="col-md-7">
                            <div class="spor-trainer-info">
                                <h3 class="spor-trainer-name"><?php echo esc_html($s['trainer_4_name']); ?></h3>
                                <div class="spor-trainer-title"><?php echo esc_html($s['trainer_4_title']); ?></div>
                                <div class="spor-trainer-price-pill">💳 <?php echo esc_html($s['trainer_4_price']); ?> TL / Seans</div>
                                <div class="spor-badge-list">
                                    <span class="spor-badge">Kilo Yönetimi</span>
                                    <span class="spor-badge">Beslenme Koçluğu</span>
                                    <span class="spor-badge">Metabolik Hızlanma</span>
                                </div>
                                <p style="font-size:0.85rem; color:#475569; line-height:1.5;">
                                    <strong>Özgeçmiş:</strong> Ege Üniversitesi Beslenme ve Diyetetik mezunudur. Antrenman ve beslenmeyi bütüncül bir yaklaşımla ele alarak kalıcı kilo kaybı ve forma girme hedeflerini yönetir.
                                </p>
                                <div class="spor-cert-box">
                                    <strong>Sertifika ve Resmi Belgeler:</strong>
                                    <ul>
                                        <li>ACE Certified Personal Trainer (Amerikan Egzersiz Konseyi)</li>
                                        <li>Sporcu Beslenmesi ve Diyet Danışmanlığı Belgesi</li>
                                        <li>TRX Suspension Training Master Trainer</li>
                                    </ul>
                                </div>

                                <!-- ONLİNE TAKVİM -->
                                <div style="margin-top:12px;">
                                    <div style="font-weight:700; font-size:0.8rem; color:#1e293b;">📅 Online Müsaitlik Takvimi (<span style="color:#b91c1c;">Kırmızılar Dolu</span>):</div>
                                    <div style="display:flex; gap:6px; flex-wrap:wrap; margin-top:6px;">
                                        <span class="spor-cal-slot-full" data-trainer="<?php echo esc_attr($s['trainer_4_name']); ?>" data-time="Pazartesi 11:00" title="Bu saat doludur, seçilemez">🔴 Pzt 11:00 (DOLU)</span>
                                        <span class="spor-cal-slot" data-trainer="<?php echo esc_attr($s['trainer_4_name']); ?>" data-time="Salı 14:00">Sal 14:00</span>
                                        <span class="spor-cal-slot" data-trainer="<?php echo esc_attr($s['trainer_4_name']); ?>" data-time="Çarşamba 11:00">Çar 11:00</span>
                                        <span class="spor-cal-slot" data-trainer="<?php echo esc_attr($s['trainer_4_name']); ?>" data-time="Perşembe 15:00">Per 15:00</span>
                                        <span class="spor-cal-slot-full" data-trainer="<?php echo esc_attr($s['trainer_4_name']); ?>" data-time="Cumartesi 14:00" title="Bu saat doludur, seçilemez">🔴 Cmt 14:00 (DOLU)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}



// 4. [spor_salonlar_kiralama] (2 Basketbol, 1 Voleybol, Hakem Ayarlama, Bilgi-Fotoğraf, Rezervasyon)
add_shortcode('spor_salonlar_kiralama', 'spor_render_court_rental_section');
function spor_render_court_rental_section() {
    ob_start();
    ?>
    <div class="spor-section">
        <!-- HAKEM AYARLAMA HİZMETİ VURGUSU -->
        <div class="spor-referee-banner">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <span class="spor-referee-badge">ÖZEL HİZMET</span>
                    <h3 style="font-weight: 800; font-size: 1.6rem; margin-bottom: 8px; color: #ffffff !important;">🏁 Lisanslı Hakem Ayarlama Hizmeti</h3>
                    <p style="margin-bottom: 0; color: #cbd5e1; font-size: 0.95rem; line-height: 1.5;">
                        Arkadaşlarınızla yapacağınız maçlar, şirket turnuvaları veya hazırlık karşılaşmaları için Türkiye Basketbol ve Voleybol Federasyonu lisanslı hakemleri rezervasyonunuza dahil edebilirsiniz. Hakem ayarlama ücreti maç başı sadece <strong>+400 TL</strong>'dir.
                    </p>
                </div>
                <div class="col-md-4 text-center mt-3 mt-md-0">
                    <img src="<?php echo spor_get_img('referee.jpg'); ?>" style="width: 110px; height: 110px; border-radius: 50%; object-fit: cover; border: 3px solid #eab308; box-shadow: 0 4px 15px rgba(0,0,0,0.4);" alt="Lisanslı Hakem Hizmeti" />
                    <div style="color: #eab308; font-weight: 700; font-size: 0.85rem; margin-top: 6px;">Federasyon Onaylı Hakemler</div>
                </div>
            </div>
        </div>

        <!-- 3 SALON / SAHA KARTLARI (ÇOKLU AÇILI FOTOĞRAF KARUSELİ) -->
        <div class="row g-4 mb-5">
            <!-- Salon 1: Basketbol 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="spor-card">
                    <div class="spor-card-img-wrap spor-court-carousel" data-index="0">
                        <img class="spor-carousel-slide active" src="<?php echo spor_get_img('basketball_1.jpg'); ?>" alt="Basketbol Salonu 1 - Açı 1" />
                        <img class="spor-carousel-slide" src="<?php echo spor_get_img('basketball_1_angle2.jpg'); ?>" alt="Basketbol Salonu 1 - Açı 2" />
                        <img class="spor-carousel-slide" src="<?php echo spor_get_img('basketball_1_angle3.jpg'); ?>" alt="Basketbol Salonu 1 - Açı 3" />
                        <button type="button" class="spor-carousel-arrow spor-carousel-prev" aria-label="Önceki Fotoğraf">‹</button>
                        <button type="button" class="spor-carousel-arrow spor-carousel-next" aria-label="Sonraki Fotoğraf">›</button>
                        <div class="spor-carousel-dots">
                            <span class="spor-carousel-dot active"></span>
                            <span class="spor-carousel-dot"></span>
                            <span class="spor-carousel-dot"></span>
                        </div>
                        <span class="spor-card-badge">BASKETBOL 1</span>
                    </div>
                    <div class="spor-card-body">
                        <h4 style="font-weight: 800; font-size: 1.25rem;">Basketbol Salonu 1 (Ana Salon)</h4>
                        <p style="color: #64748b; font-size: 0.9rem;">FIBA standartlarında 1. sınıf ahşap lamine parke zemin, hidrolik potalar ve dijital skorbord sistemi.</p>
                        <div class="spor-court-specs" style="background: #fefce8; border: 1px solid #e5d5a3; border-radius: 8px; padding: 12px; margin-bottom: 15px; font-size: 0.85rem; color: #1e293b;">
                            <div>📏 <strong>Ölçüler:</strong> 28m x 15m (Resmi Ölçü)</div>
                            <div>👥 <strong>Kapasite:</strong> 250 Kişilik Tribün</div>
                            <div>💡 <strong>Aydınlatma:</strong> 1200 Lux LED TV Yayını Standardı</div>
                            <div>🎵 <strong>Ses:</strong> Merkezi Anons ve Müzik Sistemi</div>
                        </div>
                        <div style="font-size: 1.2rem; font-weight: 800; color: #b48811; margin-bottom: 12px;">600 TL <span style="font-size:0.85rem; color:#64748b; font-weight:normal;">/ saat</span></div>
                        <a href="#spor-court-booking-form" class="btn-spor-primary mt-auto">Saha 1'i Kirala</a>
                    </div>
                </div>
            </div>

            <!-- Salon 2: Basketbol 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="spor-card">
                    <div class="spor-card-img-wrap spor-court-carousel" data-index="0">
                        <img class="spor-carousel-slide active" src="<?php echo spor_get_img('basketball_2_angle1.jpg'); ?>" alt="Basketbol Salonu 2 - Açı 1" />
                        <img class="spor-carousel-slide" src="<?php echo spor_get_img('basketball_1.jpg'); ?>" alt="Basketbol Salonu 2 - Açı 2" />
                        <img class="spor-carousel-slide" src="<?php echo spor_get_img('basketball_1_angle2.jpg'); ?>" alt="Basketbol Salonu 2 - Açı 3" />
                        <button type="button" class="spor-carousel-arrow spor-carousel-prev" aria-label="Önceki Fotoğraf">‹</button>
                        <button type="button" class="spor-carousel-arrow spor-carousel-next" aria-label="Sonraki Fotoğraf">›</button>
                        <div class="spor-carousel-dots">
                            <span class="spor-carousel-dot active"></span>
                            <span class="spor-carousel-dot"></span>
                            <span class="spor-carousel-dot"></span>
                        </div>
                        <span class="spor-card-badge">BASKETBOL 2</span>
                    </div>
                    <div class="spor-card-body">
                        <h4 style="font-weight: 800; font-size: 1.25rem;">Basketbol Salonu 2 (Gelişim)</h4>
                        <p style="color: #64748b; font-size: 0.9rem;">Şok emici esnek poliüretan zemin, ayarlanabilir tavan potaları ve antrenman konforu.</p>
                        <div class="spor-court-specs" style="background: #fefce8; border: 1px solid #e5d5a3; border-radius: 8px; padding: 12px; margin-bottom: 15px; font-size: 0.85rem; color: #1e293b;">
                            <div>📏 <strong>Ölçüler:</strong> 28m x 15m (Antrenman ve Maç)</div>
                            <div>👥 <strong>Kapasite:</strong> 100 Kişilik Yan Tribün</div>
                            <div>🛡️ <strong>Koruma:</strong> Duvar Minder Korumaları</div>
                            <div>🏀 <strong>Ekipman:</strong> Top ve Yelek Seti Dahil</div>
                        </div>
                        <div style="font-size: 1.2rem; font-weight: 800; color: #b48811; margin-bottom: 12px;">600 TL <span style="font-size:0.85rem; color:#64748b; font-weight:normal;">/ saat</span></div>
                        <a href="#spor-court-booking-form" class="btn-spor-primary mt-auto">Saha 2'yi Kirala</a>
                    </div>
                </div>
            </div>

            <!-- Salon 3: Voleybol -->
            <div class="col-lg-4 col-md-6">
                <div class="spor-card">
                    <div class="spor-card-img-wrap spor-court-carousel" data-index="0">
                        <img class="spor-carousel-slide active" src="<?php echo spor_get_img('volleyball_1.jpg'); ?>" alt="Voleybol Sahası - Açı 1" />
                        <img class="spor-carousel-slide" src="<?php echo spor_get_img('volleyball_1_angle2.jpg'); ?>" alt="Voleybol Sahası - Açı 2" />
                        <img class="spor-carousel-slide" src="<?php echo spor_get_img('basketball_2_angle1.jpg'); ?>" alt="Voleybol Sahası - Açı 3" />
                        <button type="button" class="spor-carousel-arrow spor-carousel-prev" aria-label="Önceki Fotoğraf">‹</button>
                        <button type="button" class="spor-carousel-arrow spor-carousel-next" aria-label="Sonraki Fotoğraf">›</button>
                        <div class="spor-carousel-dots">
                            <span class="spor-carousel-dot active"></span>
                            <span class="spor-carousel-dot"></span>
                            <span class="spor-carousel-dot"></span>
                        </div>
                        <span class="spor-card-badge">VOLEYBOL 1</span>
                    </div>
                    <div class="spor-card-body">
                        <h4 style="font-weight: 800; font-size: 1.25rem;">Voleybol Sahası (Pro Arena)</h4>
                        <p style="color: #64748b; font-size: 0.9rem;">Uluslararası voleybol standartlarında gergi ve file sistemi, esnek vinil zemin ve anten donanımları.</p>
                        <div class="spor-court-specs" style="background: #fefce8; border: 1px solid #e5d5a3; border-radius: 8px; padding: 12px; margin-bottom: 15px; font-size: 0.85rem; color: #1e293b;">
                            <div>📏 <strong>Ölçüler:</strong> 18m x 9m Oyun Alanı + 3m Serbest Bölge</div>
                            <div>🏐 <strong>File:</strong> Erkek / Kadın Ayarlanabilir Pro File</div>
                            <div>🏁 <strong>Hakem Koltuğu:</strong> Profesyonel Gözlem Kulesi</div>
                            <div>👥 <strong>Kapasite:</strong> 150 Kişilik Tribün</div>
                        </div>
                        <div style="font-size: 1.2rem; font-weight: 800; color: #b48811; margin-bottom: 12px;">600 TL <span style="font-size:0.85rem; color:#64748b; font-weight:normal;">/ saat</span></div>
                        <a href="#spor-court-booking-form" class="btn-spor-primary mt-auto">Voleybol Sahasını Kirala</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- SAHA VE HAKEM REZERVASYON FORMU SİSTEMİ -->
        <div id="spor-court-booking-form" class="spor-form-card">
            <div class="text-center mb-4">
                <span class="spor-title-badge">ONLİNE REZERVASYON SİSTEMİ</span>
                <h3 class="spor-sub-title" style="font-weight: 800; font-size: 1.8rem;">Saha Kirala ve Hakemini Ayarla</h3>
                <p style="color:#94a3b8;">İstediğiniz salonu, tarihi ve maç süresini seçin; hakem talebiniz varsa işaretleyin, anında onaylansın.</p>
            </div>

            <form id="sporCourtRentalForm">
                <div class="row g-3">
                    <div class="col-md-6 spor-form-group">
                        <label for="spor_court_name">Kiralanacak Salon / Saha *</label>
                        <select id="spor_court_name" name="court_name" class="spor-form-control" required>
                            <option value="Basketbol Salonu 1 (Parke FIBA)">Basketbol Salonu 1 (Parke FIBA Zemin - 600 TL/Saat)</option>
                            <option value="Basketbol Salonu 2 (Akrilik Gelişim)">Basketbol Salonu 2 (Akrilik Zemin - 600 TL/Saat)</option>
                            <option value="Voleybol Sahası (Pro Arena)">Voleybol Sahası (Pro Arena - 600 TL/Saat)</option>
                        </select>
                    </div>

                    <div class="col-md-3 spor-form-group">
                        <label for="spor_court_date">Kiralama Tarihi *</label>
                        <input type="date" id="spor_court_date" name="rental_date" class="spor-form-control" value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required />
                    </div>

                    <div class="col-md-3 spor-form-group">
                        <label for="spor_court_time">Başlangıç Saati *</label>
                        <select id="spor_court_time" name="start_time" class="spor-form-control">
                            <option value="10:00">10:00 - 11:00</option>
                            <option value="11:00">11:00 - 12:00</option>
                            <option value="14:00">14:00 - 15:00</option>
                            <option value="16:00">16:00 - 17:00</option>
                            <option value="18:00">18:00 - 19:00</option>
                            <option value="19:00">19:00 - 20:00</option>
                            <option value="20:00">20:00 - 21:00</option>
                            <option value="21:00">21:00 - 22:00</option>
                            <option value="22:00">22:00 - 23:00</option>
                        </select>
                    </div>

                    <div class="col-md-4 spor-form-group">
                        <label for="spor_court_duration">Kiralama Süresi *</label>
                        <select id="spor_court_duration" name="duration_hours" class="spor-form-control">
                            <option value="1">1 Saat</option>
                            <option value="2">2 Saat</option>
                            <option value="3">3 Saat (Turnuva / Etkinlik)</option>
                        </select>
                    </div>

                    <div class="col-md-8 spor-form-group" style="display:flex; align-items:center; padding-top:25px;">
                        <label style="cursor:pointer; display:flex; align-items:center; gap:10px; font-weight:700; color:#fef08a; background:#1c1908; padding:12px 18px; border-radius:8px; border:1px solid #ca8a04; width:100%;">
                            <input type="checkbox" id="spor_court_referee" name="referee_service" value="1" style="width:20px; height:20px; accent-color:#eab308;" />
                            <span>🏁 <strong>Lisanslı Hakem Ayarlama Hizmeti İstiyorum</strong> (+400 TL Maç Başı)</span>
                        </label>
                    </div>

                    <div class="col-md-4 spor-form-group">
                        <label for="spor_court_client_name">Rezervasyon Sahibi Ad Soyad *</label>
                        <input type="text" id="spor_court_client_name" name="client_name" class="spor-form-control" placeholder="Adınız Soyadınız" required />
                    </div>

                    <div class="col-md-4 spor-form-group">
                        <label for="spor_court_phone_number">İletişim Telefonu *</label>
                        <div class="spor-phone-input-wrapper">
                            <div class="spor-country-selector" id="spor_court_country_selector">
                                <span class="spor-selected-flag" id="spor_court_flag">🇹🇷</span>
                                <span class="spor-selected-dial" id="spor_court_dial">+90</span>
                                <span class="spor-caret">▾</span>
                                <div class="spor-country-dropdown" id="spor_court_dropdown"></div>
                            </div>
                            <input type="tel" id="spor_court_phone_number" name="client_phone" class="spor-phone-number-input" placeholder="5XX XXX XX XX" required />
                            <input type="hidden" id="spor_court_country_code" name="client_country_code" value="+90" />
                        </div>
                    </div>

                    <div class="col-md-4 spor-form-group">
                        <label for="spor_court_email">E-posta</label>
                        <input type="email" id="spor_court_email" name="client_email" class="spor-form-control" placeholder="ornek@mail.com" />
                    </div>
                </div>

                <!-- DİNAMİK FİYAT HESAPLAMA KUTUSU -->
                <div class="spor-price-calculator">
                    <div class="spor-calc-row">
                        <span>Saha Kiralama Bedeli:</span>
                        <strong id="sporCalcSubtotal">600 TL</strong>
                    </div>
                    <div class="spor-calc-row">
                        <span>Lisanslı Hakem Ayarlama Bedeli:</span>
                        <strong id="sporCalcReferee">0 TL</strong>
                    </div>
                    <div class="spor-calc-row spor-calc-total">
                        <span>Ödenecek Toplam Tutar:</span>
                        <span id="sporCalcTotal">600 TL</span>
                    </div>
                    <input type="hidden" id="spor_court_total_price" name="total_price" value="600" />
                </div>

                <button type="submit" class="btn-spor-primary w-100" style="padding:14px; font-size:1.1rem;">Saha Rezervasyonunu Tamamla</button>
                <div id="sporCourtFormMsg"></div>
            </form>
        </div>
    </div>
    <?php
    return ob_get_clean();
}



// 4b. [spor_3d_kompleks] (3D Spor Kompleksi Modeli & Hover Zoom)
add_shortcode('spor_3d_kompleks', 'spor_render_3d_complex_section');
function spor_render_3d_complex_section() {
    ob_start();
    ?>
    <div class="spor-3d-card" id="spor3dSection">
        <div class="spor-3d-header">
            <span class="spor-title-badge" style="background:rgba(212, 175, 55,0.18); color:#d4af37; border:1px solid #d4af37;">
                🏛️ 3D İNTERAKTİF DİJİTAL İKİZ (DIGITAL TWIN)
            </span>
            <h2 class="spor-section-title" style="margin-top:10px; margin-bottom:8px;">
                Kagan Spor Kompleksi 3 Boyutlu Modeli
            </h2>
            <p class="spor-lead" style="max-width:760px; margin:0 auto; font-size:1rem; color:#94a3b8;">
                Farenizi modelin üzerine getirdiğinizde <strong>3 boyutlu olarak anında yakınlaşır</strong>. Tıklayıp sürükleyerek kompleksi 360° döndürebilir, aşağıdaki butonlarla salonlara odaklanabilirsiniz.
            </p>
        </div>

        <div class="spor-3d-canvas-wrapper" id="spor3dCanvasContainer">
            <!-- 3D Yakınlaşma Bildirim Rozeti (Hover ile dinamik güncellenir) -->
            <div class="spor-3d-badge-overlay" id="spor3dZoomBadge">
                🔍 Farenizi üzerine getirince <strong>3D yakınlaşır</strong>
            </div>

            <!-- Kullanım İpucu -->
            <div class="spor-3d-hint-overlay" id="spor3dHintOverlay">
                🖱️ Hover: Yakınlaş | Sürükle: 360° Çevir | Scroll: Zoom
            </div>

            <!-- FIRST PERSON HUD (1. Şahıs Gözünden Görünüm Arayüzü) -->
            <div class="spor-fp-hud" id="sporFpHud" style="display:none;">
                <div class="spor-fp-top">
                    <div class="spor-fp-badge" id="sporFpBadge">
                        <span class="spor-fp-pulse"></span>
                        <span id="sporFpModeText">👁️ 1. ŞAHIS KARAKTER GÖZÜNDEN TUR</span>
                    </div>
                    <div class="spor-fp-controls-top">
                        <button type="button" class="spor-fp-btn-sm" id="sporFpTogglePerspective" title="Kamera Bakış Açısını Değiştir">
                            🔄 1. Şahıs / 3. Şahıs
                        </button>
                        <button type="button" class="spor-fp-btn-sm spor-fp-exit-btn" id="sporFpExitBtn" title="Turu Bitir ve Kuşbakışına Dön">
                            ✖️ Kuşbakışına Dön
                        </button>
                    </div>
                </div>

                <!-- First Person Nişangah Noktası -->
                <div class="spor-fp-crosshair" id="sporFpCrosshair"></div>

                <!-- Alt Bilgi & Oda Tanıtım Kartı -->
                <div class="spor-fp-bottom-card" id="sporFpBottomCard">
                    <div class="spor-fp-room-header">
                        <h4 id="sporFpRoomTitle">🏀 Basketbol Arena</h4>
                        <span class="spor-fp-step-counter" id="sporFpStepCounter">Oda 1 / 6</span>
                    </div>
                    <p id="sporFpRoomDesc">
                        FIBA standartlarında parke zemin, çift pota, 3 kademeli tribün ve asma LED skorboard.
                    </p>
                    <div class="spor-fp-actions">
                        <button type="button" class="spor-fp-action-btn" id="sporFpPauseBtn">⏸️ Duraklat</button>
                        <button type="button" class="spor-fp-action-btn" id="sporFpNextBtn">⏭️ Sonraki Oda</button>
                        <button type="button" class="spor-fp-action-btn" id="sporFpWasdBtn" title="Klavyeyle kendiniz yürüyün">🎮 Serbest Gez (WASD)</button>
                    </div>
                    <div class="spor-fp-keys-hint" id="sporFpKeysHint" style="display:none;">
                        ⌨️ <strong>W-A-S-D</strong> veya <strong>Yön Tuşları</strong> ile yürü | Farenizle etrafa bak
                    </div>
                </div>
            </div>

            <!-- Hızlı Kamera Odaklama & 1. Şahıs Tur Butonları Barı -->
            <div class="spor-3d-preset-bar">
                <button type="button" class="spor-3d-preset-btn spor-3d-fp-tour-btn" id="spor3dStartFpTour">
                    🚶‍♂️ 1. Şahıs Turu Başlat (Tüm Odaları Gez)
                </button>
                <button type="button" class="spor-3d-preset-btn active" data-preset="overview">🏟️ Genel Bakış</button>
                <button type="button" class="spor-3d-preset-btn" data-preset="basketball">🏀 Basketbol</button>
                <button type="button" class="spor-3d-preset-btn" data-preset="fitness">🏋️ PT & Fitness</button>
                <button type="button" class="spor-3d-preset-btn" data-preset="volleyball">🏐 Voleybol</button>
                <button type="button" class="spor-3d-preset-btn" data-preset="lockers">🚿 Soyunma Odaları</button>
                <button type="button" class="spor-3d-preset-btn" data-preset="cafe">☕ Fit Kafe</button>
                <button type="button" class="spor-3d-preset-btn spor-3d-ps-btn" id="spor3dOpenPsDoomBtn">🎮 PlayStation • DOOM</button>
                <button type="button" class="spor-3d-preset-btn" id="spor3dToggleRoof">🏢 Çatıyı Aç/Kapat</button>
            </div>
        </div>

        <!-- PLAYSTATION DOOM RETRO GAMING MODAL (POPUP) -->
        <div id="sporPsDoomModal" class="spor-ps-modal" style="display:none;">
            <div class="spor-ps-modal-backdrop" id="sporPsModalBackdrop"></div>
            <div class="spor-ps-modal-dialog">
                <div class="spor-ps-tv-frame">
                    <!-- TV Üst Çerçeve -->
                    <div class="spor-ps-tv-header">
                        <div class="spor-ps-logo">
                            <span class="spor-ps-icon">🎮</span>
                            <strong>SONY PlayStation</strong> <span style="color:#d4af37; font-size:0.75rem; margin-left:6px; letter-spacing:1px;">CLASSIC LOUNGE</span>
                        </div>
                        <div class="spor-ps-tv-title">
                            🔥 DOOM (1993/1999) Retro Oyun İstasyonu
                        </div>
                        <div class="spor-ps-tv-controls">
                            <button type="button" class="spor-ps-ctrl-btn" id="sporPsFullscreenBtn" title="Tam Ekran Yap">⛶ Tam Ekran</button>
                            <button type="button" class="spor-ps-ctrl-btn" id="sporPsSwitchEngineBtn" title="Oyun Motorunu Değiştir">🔄 Motor Değiştir</button>
                            <button type="button" class="spor-ps-close-btn" id="sporPsCloseBtn" title="Oyundan Çık">✖</button>
                        </div>
                    </div>

                    <!-- TV Ekranı -->
                    <div class="spor-ps-screen-wrapper" id="sporPsScreenWrapper">
                        <iframe id="sporDoomIframe" src="" frameborder="0" allowfullscreen allow="autoplay; gamepad; fullscreen; keyboard"></iframe>
                        <canvas id="sporDoomCanvas" style="display:none;"></canvas>
                    </div>

                    <!-- TV Alt Çerçeve -->
                    <div class="spor-ps-tv-footer">
                        <div class="spor-ps-power-led">
                            <span class="ps-led-dot"></span>
                            <span>POWER ON</span>
                        </div>
                        <div class="spor-ps-key-guide">
                            🎮 <strong>Tuşlar:</strong> Ok / WASD: Hareket | CTRL / Sol Tık: Ateş | BOŞLUK: Kapı Aç | 1-7: Silahlar
                        </div>
                        <div class="spor-ps-gamepad-badge">
                            PS DualShock Destekli
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}



// 5. [spor_tesis_olanaklari] (Soyunma Odası, Duş, Otopark, Kafe)
add_shortcode('spor_tesis_olanaklari', 'spor_render_facilities_section');
function spor_render_facilities_section() {
    ob_start();
    ?>
    <div class="row g-4 mb-4">
        <!-- 1. Soyunma Odası & Duşlar -->
        <div class="col-lg-4 col-md-6">
            <div class="spor-facility-card">
                <div class="spor-facility-img">
                    <img src="<?php echo spor_get_img('locker_room.jpg'); ?>" alt="Soyunma Odası ve Şifreli Dolaplar" />
                </div>
                <div class="spor-facility-content">
                    <div style="font-size:1.8rem; margin-bottom:8px;">🚿</div>
                    <h4 style="font-weight:800; font-size:1.3rem;">Soyunma Odası & Duş</h4>
                    <p style="color:#64748b; font-size:0.9rem; line-height:1.5;">
                        Spordan sonra maksimum konfor ve hijyen sunan, 7/24 sıcak su garantili modern alanlar.
                    </p>
                    <ul style="color:#475569; font-size:0.85rem; padding-left:18px;">
                        <li><strong>Elektronik Kilitli Dolaplar:</strong> Kişisel şifreli güvenli dolap sistemi.</li>
                        <li><strong>Bireysel Duş Kabinleri:</strong> Termostatik bataryalı, hijyenik ve havalandırmalı.</li>
                        <li><strong>Fön ve Bakım Alanı:</strong> Güçlü kurutucular, geniş boy aynaları.</li>
                        <li><strong>Havlu Hizmeti:</strong> Dezenfekte edilmiş pamuklu temiz havlu servisi.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- 2. Otopark -->
        <div class="col-lg-4 col-md-6">
            <div class="spor-facility-card">
                <div class="spor-facility-img">
                    <img src="<?php echo spor_get_img('parking.jpg'); ?>" alt="Geniş Otopark ve Araç Şarj Alanı" />
                </div>
                <div class="spor-facility-content">
                    <div style="font-size:1.8rem; margin-bottom:8px;">🅿️</div>
                    <h4 style="font-weight:800; font-size:1.3rem;">Ücretsiz Otopark & E-Şarj</h4>
                    <p style="color:#64748b; font-size:0.9rem; line-height:1.5;">
                        Üyelerimiz ve kiralama misafirlerimiz için park yeri arama derdine son veren geniş otopark.
                    </p>
                    <ul style="color:#475569; font-size:0.85rem; padding-left:18px;">
                        <li><strong>150 Araç Kapasitesi:</strong> Hem kapalı hem açık güvenli park alanları.</li>
                        <li><strong>E-Şarj İstasyonları:</strong> Elektrikli araçlar için 22kW hızlı şarj üniteleri.</li>
                        <li><strong>Engelli Araç Önceliği:</strong> Tesis girişine en yakın engelli park yerleri.</li>
                        <li><strong>7/24 Güvenlik:</strong> HD kamera sistemi ve güvenlik personeli denetimi.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- 3. Kafe & Protein Bar -->
        <div class="col-lg-4 col-md-6">
            <div class="spor-facility-card">
                <div class="spor-facility-img">
                    <img src="<?php echo spor_get_img('cafe_protein.jpg'); ?>" alt="Fit Kafe ve Protein Bar" />
                </div>
                <div class="spor-facility-content">
                    <div style="font-size:1.8rem; margin-bottom:8px;">☕</div>
                    <h4 style="font-weight:800; font-size:1.3rem;">Fit Kafe & Protein Bar</h4>
                    <p style="color:#64748b; font-size:0.9rem; line-height:1.5;">
                        Antrenman öncesi pre-workout enerjisi ve antrenman sonrası kas onarımı için taze lezzetler.
                    </p>
                    <ul style="color:#475569; font-size:0.85rem; padding-left:18px;">
                        <li><strong>Whey & İzole Shake Barı:</strong> Çilekli, muzlu, çikolatalı taze protein karışımları.</li>
                        <li><strong>Detoks İçecekler:</strong> Soğuk sıkım taze sebze ve meyve suları.</li>
                        <li><strong>Fit Öğünler:</strong> Yüksek proteinli tavuk, somon, kinoa ve yulaf kaseleri.</li>
                        <li><strong>Sosyal Dinlenme Alanı:</strong> Yüksek hızlı fiber Wi-Fi ve ferah oturma grubu.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}



// 6. [spor_uyelik_islemleri] (Üyelik Paketleri, Kayıt ve Başvuru)
add_shortcode('spor_uyelik_islemleri', 'spor_render_membership_section');
function spor_render_membership_section() {
    $s = spor_get_settings();
    ob_start();
    ?>
    <div class="row g-4 mb-5">
        <!-- Paket 1: Klasik / Bronz -->
        <div class="col-lg-4">
            <div class="spor-price-card">
                <div>
                    <h4 style="font-weight:800; font-size:1.3rem; color:#475569;"><?php echo esc_html($s['pkg_bronze_name']); ?></h4>
                    <div class="spor-price-val"><?php echo esc_html($s['pkg_bronze_price']); ?> <span>TL / ay</span></div>
                    <p style="color:#64748b; font-size:0.85rem;">Fitness &amp; Kardiyo Severler İçin</p>
                    <ul class="spor-price-features">
                        <li><i class="fas fa-check-circle"></i> Tüm Fitness &amp; Serbest Ağırlık Alanı</li>
                        <li><i class="fas fa-check-circle"></i> Kardiyo Bölgesi ve Koşu Bantları</li>
                        <li><i class="fas fa-check-circle"></i> Soyunma Odası, Duş ve Dolap Kullanımı</li>
                        <li><i class="fas fa-check-circle"></i> Ücretsiz Otopark ve Wi-Fi</li>
                        <li style="color:#94a3b8;"><i class="fas fa-times-circle" style="color:#cbd5e1;"></i> Grup Dersleri (Ekstra ücretli)</li>
                    </ul>
                </div>
                <button type="button" class="btn-spor-outline w-100 spor-select-pack" data-pack="<?php echo esc_attr($s['pkg_bronze_name'] . ' (' . $s['pkg_bronze_price'] . ' TL)'); ?>">Bronz Paketi Seç</button>
            </div>
        </div>

        <!-- Paket 2: Gold / Altın (Öne Çıkan) -->
        <div class="col-lg-4">
            <div class="spor-price-card featured">
                <span class="spor-featured-badge">EN ÇOK TERCİH EDİLEN</span>
                <div>
                    <h4 style="font-weight:800; font-size:1.3rem; color:#d4af37;"><?php echo esc_html($s['pkg_gold_name']); ?></h4>
                    <div class="spor-price-val"><?php echo esc_html($s['pkg_gold_price']); ?> <span>TL / ay</span></div>
                    <p style="color:#64748b; font-size:0.85rem;">Fitness + Sınırsız Grup Dersleri</p>
                    <ul class="spor-price-features">
                        <li><i class="fas fa-check-circle"></i> Sınırsız Fitness &amp; Kardiyo Kullanımı</li>
                        <li><i class="fas fa-check-circle"></i> Sınırsız Spinning, Pilates ve Yoga Sınıfları</li>
                        <li><i class="fas fa-check-circle"></i> Ayda 1 Kez Ücretsiz Bireysel PT Seansı</li>
                        <li><i class="fas fa-check-circle"></i> Aylık Tanita Vücut Analizi</li>
                        <li><i class="fas fa-check-circle"></i> Saha Kiralamalarında %20 İndirim</li>
                    </ul>
                </div>
                <button type="button" class="btn-spor-primary w-100 spor-select-pack" data-pack="<?php echo esc_attr($s['pkg_gold_name'] . ' (' . $s['pkg_gold_price'] . ' TL)'); ?>">Gold Paketi Seç</button>
            </div>
        </div>

        <!-- Paket 3: Platin / VIP -->
        <div class="col-lg-4">
            <div class="spor-price-card">
                <div>
                    <h4 style="font-weight:800; font-size:1.3rem; color:#0f172a;"><?php echo esc_html($s['pkg_vip_name']); ?></h4>
                    <div class="spor-price-val">3.800 <span>TL / ay</span></div>
                    <p style="color:#64748b; font-size:0.85rem;">Her Şey Dahil VIP Spor Deneyimi</p>
                    <ul class="spor-price-features">
                        <li><i class="fas fa-check-circle"></i> Sınırsız Fitness + Tüm Grup Dersleri</li>
                        <li><i class="fas fa-check-circle"></i> Ayda 4 Seans Bireysel PT Koçluğu</li>
                        <li><i class="fas fa-check-circle"></i> Diyetisyen Beslenme Takip Programı</li>
                        <li><i class="fas fa-check-circle"></i> Kişisel Sabit VIP Dolap ve Havlu Servisi</li>
                        <li><i class="fas fa-check-circle"></i> Kafe & Protein Barda %15 İndirim</li>
                    </ul>
                </div>
                <button type="button" class="btn-spor-outline w-100 spor-select-pack" data-pack="Platinum VIP (3.800 TL)">VIP Paketi Seç</button>
            </div>
        </div>
    </div>

    <!-- ÜYELİK BAŞVURU VE KAYIT FORMU -->
    <style>
    @keyframes sporMembershipSlideIn {
        from { opacity: 0; transform: translateY(16px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    #sporMembershipFormWrap.is-open {
        display: block !important;
        animation: sporMembershipSlideIn 0.3s ease-out;
    }
    .spor-price-card.spor-pack-selected {
        border-color: #d4af37 !important;
        box-shadow: 0 0 0 2px rgba(212, 175, 55, 0.38), 0 14px 30px rgba(212, 175, 55, 0.22) !important;
    }
    </style>
    <div id="sporMembershipFormWrap" class="spor-form-card" style="max-width:850px; margin:0 auto; display:none; position:relative;">
        <button type="button" id="sporMembershipFormClose" aria-label="Başvuru formunu kapat" title="Kapat" style="position:absolute; top:16px; right:16px; width:34px; height:34px; border-radius:50%; border:1px solid #334155; background:rgba(148,163,184,0.12); color:#94a3b8; font-size:1.1rem; line-height:1; cursor:pointer; display:flex; align-items:center; justify-content:center;">&times;</button>
        <div class="text-center mb-4">
            <span class="spor-title-badge">ONLINE KAYIT FORMU</span>
            <h3 class="spor-sub-title" style="font-weight: 800; font-size: 1.6rem;">Üyelik Başvuru ve Kayıt İşlemleri</h3>
            <p style="color:#64748b; font-size:0.95rem;">Formu doldurun, anında üyelik kaydınızı oluşturalım.</p>
        </div>

        <form id="sporMembershipForm">
            <div class="row g-3">
                <div class="col-md-6 spor-form-group">
                    <label for="spor_mem_pack">Seçilen Üyelik Paketi *</label>
                    <select id="spor_mem_pack" name="package_name" class="spor-form-control" required>
                        <option value="Gold Üyelik (2.200 TL)">Gold Üyelik (Tam Kapsam - 2.200 TL / ay)</option>
                        <option value="Bronz Üyelik (1.250 TL)">Bronz Üyelik (Klasik - 1.250 TL / ay)</option>
                        <option value="Platinum VIP (3.800 TL)">Platinum VIP (Her Şey Dahil - 3.800 TL / ay)</option>
                    </select>
                </div>

                <div class="col-md-6 spor-form-group">
                    <label for="spor_mem_branch">Tercih Edilen Tesis / Şube *</label>
                    <select id="spor_mem_branch" name="branch" class="spor-form-control">
                        <option value="Kagan Spor Kompleksi (Ana Tesis)">Kagan Spor Kompleksi (Ana Tesis)</option>
                    </select>
                </div>

                <div class="col-md-6 spor-form-group">
                    <label for="spor_mem_name">Adınız Soyadınız *</label>
                    <input type="text" id="spor_mem_name" name="full_name" class="spor-form-control" placeholder="Ad Soyad" required />
                </div>

                <div class="col-md-6 spor-form-group">
                    <label for="spor_mem_tc">T.C. Kimlik No *</label>
                    <input type="text" id="spor_mem_tc" name="tc_kimlik" class="spor-form-control" maxlength="11" placeholder="11 Haneli TC Kimlik No" required />
                </div>

                <div class="col-md-4 spor-form-group">
                    <label for="spor_mem_phone_number">Telefon Numaranız *</label>
                    <div class="spor-phone-input-wrapper">
                        <div class="spor-country-selector" id="spor_mem_country_selector">
                            <span class="spor-selected-flag" id="spor_mem_flag">🇹🇷</span>
                            <span class="spor-selected-dial" id="spor_mem_dial" style="display:none;">+90</span>
                            <span class="spor-caret">▾</span>
                            <div class="spor-country-dropdown" id="spor_mem_dropdown"></div>
                        </div>
                        <input type="tel" id="spor_mem_phone_number" name="phone" class="spor-phone-number-input" placeholder="Telefon numarası" required />
                        <input type="hidden" id="spor_mem_country_code" name="country_code" value="+90" />
                    </div>
                </div>

                <div class="col-md-4 spor-form-group">
                    <label for="spor_mem_email">E-posta Adresiniz *</label>
                    <input type="email" id="spor_mem_email" name="email" class="spor-form-control" placeholder="adiniz@eposta.com" required />
                </div>

                <div class="col-md-4 spor-form-group">
                    <label for="spor_mem_birth">Doğum Tarihiniz *</label>
                    <input type="date" id="spor_mem_birth" name="birth_date" class="spor-form-control" value="1998-05-15" required />
                </div>

                <div class="col-12 spor-form-group">
                    <label style="cursor:pointer; display:flex; align-items:flex-start; gap:10px; font-size:0.85rem; color:#475569;">
                        <input type="checkbox" name="health_declaration" value="1" required checked style="margin-top:3px; accent-color:#d4af37;" />
                        <span>Spor yapmama engel teşkil edecek kronik bir kalp/damar veya eklem rahatsızlığım olmadığını beyan eder, tesis kullanım kurallarını kabul ederim.</span>
                    </label>
                </div>
            </div>

            <button type="submit" class="btn-spor-primary w-100" style="padding:14px; font-size:1.05rem;">Üyelik Başvurusunu Tamamla</button>
            <div id="sporMembershipMsg"></div>
        </form>
    </div>

    <script>
    (function() {
        var formWrap = document.getElementById('sporMembershipFormWrap');
        var closeBtn = document.getElementById('sporMembershipFormClose');

        document.querySelectorAll('.spor-select-pack').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var pack = this.getAttribute('data-pack');
                var select = document.getElementById('spor_mem_pack');
                if (select) {
                    for (var i = 0; i < select.options.length; i++) {
                        if (select.options[i].text.indexOf(pack) !== -1 || select.options[i].value === pack) {
                            select.selectedIndex = i;
                            break;
                        }
                    }
                }

                document.querySelectorAll('.spor-price-card').forEach(function(card) {
                    card.classList.remove('spor-pack-selected');
                });
                var parentCard = this.closest('.spor-price-card');
                if (parentCard) {
                    parentCard.classList.add('spor-pack-selected');
                }

                if (formWrap) {
                    formWrap.classList.add('is-open');
                    formWrap.style.display = 'block';
                    formWrap.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }

                var nameInput = document.getElementById('spor_mem_name');
                if (nameInput) {
                    setTimeout(function() { nameInput.focus({ preventScroll: true }); }, 350);
                }
            });
        });

        if (closeBtn && formWrap) {
            closeBtn.addEventListener('click', function() {
                formWrap.classList.remove('is-open');
                formWrap.style.display = 'none';
                document.querySelectorAll('.spor-price-card').forEach(function(card) {
                    card.classList.remove('spor-pack-selected');
                });
            });
        }
    })();
    </script>
    <?php
    return ob_get_clean();
}



// 7. [spor_envato_git] (Envato Market ve GitHub Bağlantıları)
add_shortcode('spor_envato_git', 'spor_render_envato_git_section');
function spor_render_envato_git_section() {
    ob_start();
    ?>
    <div class="spor-envato-git-card">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="spor-title-badge" style="background: rgba(35, 134, 54, 0.25); color: #3fb950;">ÖDEV VE PROJE BİLGİLERİ</span>
                <h3 style="font-size: 1.8rem; font-weight: 800; margin: 10px 0 15px; color:#fff;">Envato Market & GitHub Deposu</h3>
                <p style="color: #8b949e; font-size: 0.95rem; line-height: 1.6; margin-bottom: 20px;">
                    Bu proje Kagan Spor Kompleksi Yönetim, Rezervasyon ve Erişilebilirlik Sistemi kapsamında geliştirilmiştir. Proje kaynak kodları, eklenti dosyaları, veritabanı şeması ve dışa aktarılmış WordPress XML verisi GitHub deposunda ve Envato standartlarına uygun formatta sunulmaktadır.
                </p>
                <div style="display:flex; flex-wrap:wrap; gap:12px;">
                    <a href="https://github.com/kaganakbas16-arch/Kagan-Spor" target="_blank" class="spor-git-link">
                        <svg width="20" height="20" viewBox="0 0 16 16" fill="currentColor"><path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.013 8.013 0 0016 8c0-4.42-3.58-8-8-8z"/></svg>
                        GitHub Deposu (Ödev Kaynak Kodu)
                    </a>
                    <a href="https://themeforest.net/user/kagan-sports-theme" target="_blank" class="spor-envato-link">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M21.2 2.4c-1.3-.8-3-.5-4.2.6-3.8 3.5-7.3 7.4-10.3 11.6-.7-2.1-1.2-4.2-1.6-6.4-.3-1.5-1.5-2.6-3-2.6C1 5.6 0 6.6 0 7.8c0 7.6 5.8 14.1 13.4 14.5 7.6.4 14.1-5.4 14.5-13 .2-3.1-1.2-5.7-3.7-6.9z"/></svg>
                        Envato Market / ThemeForest Hesabı
                    </a>
                </div>
            </div>
            <div class="col-lg-5 mt-4 mt-lg-0 text-center">
                <div style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 20px;">
                    <h5 style="color:#58a6ff; font-weight:700; margin-bottom:10px;">📋 Teslim ve Doğrulama Bilgileri</h5>
                    <div style="font-size:0.85rem; color:#c9d1d9; text-align:left; line-height:1.7;">
                        <div>✓ <strong>Öğrenci:</strong> Kağan Akbaş</div>
                        <div>✓ <strong>Proje:</strong> Kagan Spor Kompleksi Web Sitesi</div>
                        <div>✓ <strong>Tema Altyapısı:</strong> Sports League (Envato / WP Standart)</div>
                        <div>✓ <strong>Özel Eklenti:</strong> Spor Kompleksi Rezervasyon & A11y</div>
                        <div>✓ <strong>Erişilebilirlik:</strong> WCAG 2.1 AA Standartları</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}



// WP ADMIN YÖNETİM MENÜSÜ
add_action('admin_menu', 'spor_register_admin_menu');
function spor_register_admin_menu() {
    add_menu_page(
        'Spor Kompleksi',
        'Spor Kompleksi',
        'manage_options',
        'spor-kompleksi',
        'spor_admin_dashboard_page',
        'dashicons-awards',
        3
    );

    add_submenu_page(
        'spor-kompleksi',
        'Yönetim Paneli (Genel Bakış)',
        '🏆 Yönetim Paneli',
        'manage_options',
        'spor-kompleksi',
        'spor_admin_dashboard_page'
    );

    add_submenu_page(
        'spor-kompleksi',
        'PT Randevuları',
        '🏋️ PT Randevuları',
        'manage_options',
        'spor-pt-reservations',
        function() {
            $_GET['tab'] = 'tab-pt';
            spor_admin_dashboard_page();
        }
    );

    add_submenu_page(
        'spor-kompleksi',
        'Saha Kiralamaları',
        '🏀 Saha Kiralamaları',
        'manage_options',
        'spor-court-rentals',
        function() {
            $_GET['tab'] = 'tab-court';
            spor_admin_dashboard_page();
        }
    );

    add_submenu_page(
        'spor-kompleksi',
        'Üyelik Başvuruları',
        '⭐ Üyelik Başvuruları',
        'manage_options',
        'spor-memberships',
        function() {
            $_GET['tab'] = 'tab-memberships';
            spor_admin_dashboard_page();
        }
    );
}

// Admin Dashboard Sayfası (WordPress wp-admin İçinde Tam Kapsamlı Yönetim Paneli)
function spor_admin_dashboard_page() {
    echo '<div class="wrap" style="max-width:1400px; margin-top:20px;">';
    echo spor_render_admin_panel();
    echo '</div>';
}

// Ön Yüz /admin-paneli/ Sayfasını Doğrudan WordPress wp-admin'e Yönlendir
add_action('template_redirect', function() {
    if (is_page('admin-paneli')) {
        if (current_user_can('manage_options')) {
            wp_redirect(admin_url('admin.php?page=spor-kompleksi'));
            exit;
        } else {
            wp_redirect(wp_login_url(admin_url('admin.php?page=spor-kompleksi')));
            exit;
        }
    }
});

// Admin PT Randevuları Sayfası
function spor_admin_pt_reservations_page() {
    global $wpdb;
    $rows = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}spor_pt_reservations ORDER BY id DESC LIMIT 50");
    ?>
    <div class="wrap">
        <h1>🏋️‍♂️ PT Randevuları Listesi</h1>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Müşteri Adı</th>
                    <th>Telefon</th>
                    <th>Antrenör</th>
                    <th>Eğitim Tipi</th>
                    <th>Tarih & Saat</th>
                    <th>Durum</th>
                    <th>Kayıt Tarihi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="8">Henüz randevu bulunmuyor.</td></tr>
                <?php else: foreach ($rows as $r): ?>
                    <tr>
                        <td>#<?php echo esc_html($r->id); ?></td>
                        <td><strong><?php echo esc_html($r->client_name); ?></strong><br><small><?php echo esc_html($r->client_email); ?></small></td>
                        <td><?php echo esc_html($r->client_phone); ?></td>
                        <td><?php echo esc_html($r->trainer_name); ?></td>
                        <td><?php echo esc_html($r->training_type); ?></td>
                        <td><?php echo esc_html($r->appointment_date . ' ' . $r->appointment_time); ?></td>
                        <td><span style="background:#dcfce7; color:#166534; padding:3px 8px; border-radius:4px; font-weight:bold;"><?php echo esc_html($r->status); ?></span></td>
                        <td><?php echo esc_html($r->created_at); ?></td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
    <?php
}

// Admin Saha Kiralamaları Sayfası
function spor_admin_court_rentals_page() {
    global $wpdb;
    $rows = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}spor_court_rentals ORDER BY id DESC LIMIT 50");
    ?>
    <div class="wrap">
        <h1>🏀 Saha ve Salon Kiralamaları</h1>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kiralayan</th>
                    <th>Telefon</th>
                    <th>Salon / Saha</th>
                    <th>Tarih & Saat</th>
                    <th>Süre</th>
                    <th>Hakem Hizmeti</th>
                    <th>Tutar</th>
                    <th>Durum</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="9">Henüz saha kiralaması bulunmuyor.</td></tr>
                <?php else: foreach ($rows as $r): ?>
                    <tr>
                        <td>#<?php echo esc_html($r->id); ?></td>
                        <td><strong><?php echo esc_html($r->client_name); ?></strong></td>
                        <td><?php echo esc_html($r->client_phone); ?></td>
                        <td><?php echo esc_html($r->court_name); ?></td>
                        <td><?php echo esc_html($r->rental_date . ' ' . $r->start_time); ?></td>
                        <td><?php echo esc_html($r->duration_hours); ?> Saat</td>
                        <td>
                            <?php if ($r->referee_service): ?>
                                <span style="background:#fef08a; color:#854d0e; padding:3px 8px; border-radius:4px; font-weight:bold;">🏁 Hakem Dahil</span>
                            <?php else: ?>
                                <span style="color:#64748b;">Hakemsiz</span>
                            <?php endif; ?>
                        </td>
                        <td><strong><?php echo number_format($r->total_price, 0, ',', '.'); ?> TL</strong></td>
                        <td><span style="background:#dcfce7; color:#166534; padding:3px 8px; border-radius:4px; font-weight:bold;"><?php echo esc_html($r->status); ?></span></td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
    <?php
}

// Admin Üyelikler Sayfası
function spor_admin_memberships_page() {
    global $wpdb;
    $rows = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}spor_memberships ORDER BY id DESC LIMIT 50");
    ?>
    <div class="wrap">
        <h1>⭐ Üyelik Başvuruları</h1>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Üye No</th>
                    <th>Adı Soyadı</th>
                    <th>TC Kimlik</th>
                    <th>Telefon & E-posta</th>
                    <th>Seçilen Paket</th>
                    <th>Şube</th>
                    <th>Durum</th>
                    <th>Kayıt Tarihi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rows)): ?>
                    <tr><td colspan="9">Henüz üyelik başvurusu bulunmuyor.</td></tr>
                <?php else: foreach ($rows as $r): ?>
                    <tr>
                        <td>#<?php echo esc_html($r->id); ?></td>
                        <td><strong>#SPOR-<?php echo esc_html(1000 + $r->id); ?></strong></td>
                        <td><strong><?php echo esc_html($r->full_name); ?></strong></td>
                        <td><?php echo esc_html($r->tc_kimlik); ?></td>
                        <td><?php echo esc_html($r->phone); ?><br><small><?php echo esc_html($r->email); ?></small></td>
                        <td><span style="background:rgba(212, 175, 55,0.15); color:#60a5fa; padding:3px 10px; border-radius:6px; font-weight:700; font-size:0.82rem; border:1px solid rgba(212, 175, 55,0.3);"><?php echo esc_html($r->package_name); ?></span></td>
                        <td><?php echo esc_html($r->branch); ?></td>
                        <td><span style="background:rgba(16,185,129,0.15); color:#34d399; padding:3px 10px; border-radius:6px; font-weight:700; font-size:0.82rem; border:1px solid rgba(16,185,129,0.3);"><?php echo esc_html($r->status); ?></span></td>
                        <td><?php echo esc_html($r->created_at); ?></td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
    <?php
}


// -------------------------------------------------------------
// ÖZEL CANLI YÖNETİCİ & ADMİN PANELİ (FRONT-END & SHORTCODE)
// -------------------------------------------------------------

// AJAX: Admin Panel Eylemleri (Onayla, İptal, Sil)
add_action('wp_ajax_spor_admin_action', 'spor_handle_admin_action');
add_action('wp_ajax_nopriv_spor_admin_action', 'spor_handle_admin_action');
function spor_handle_admin_action() {
    global $wpdb;
    $target = sanitize_text_field($_POST['target'] ?? '');
    $id = intval($_POST['id'] ?? 0);
    $action_type = sanitize_text_field($_POST['action_type'] ?? '');

    if ($id <= 0 || empty($target)) {
        wp_send_json_error(array('message' => 'Geçersiz parametre veya ID.'));
    }

    $table_map = array(
        'pt'         => $wpdb->prefix . 'spor_pt_reservations',
        'court'      => $wpdb->prefix . 'spor_court_rentals',
        'membership' => $wpdb->prefix . 'spor_memberships'
    );

    if (!isset($table_map[$target])) {
        wp_send_json_error(array('message' => 'Geçersiz hedef tablo.'));
    }

    $table = $table_map[$target];

    if ($action_type === 'delete') {
        $wpdb->delete($table, array('id' => $id));
        wp_send_json_success(array('message' => "#$id numaralı kayıt sistemden tamamen silindi."));
    } elseif ($action_type === 'approve') {
        $wpdb->update($table, array('status' => 'Onaylandı'), array('id' => $id));
        wp_send_json_success(array('message' => "#$id numaralı kayıt başarıyla onaylandı."));
    } elseif ($action_type === 'cancel') {
        $wpdb->update($table, array('status' => 'İptal Edildi'), array('id' => $id));
        wp_send_json_success(array('message' => "#$id numaralı kayıt iptal edildi olarak işaretlendi."));
    }

    wp_send_json_error(array('message' => 'Geçersiz eylem türü.'));
}

// 8. [spor_admin_paneli] (Tam Kapsamlı Yönetici Kontrol Paneli)
add_shortcode('spor_admin_paneli', 'spor_render_admin_panel');
function spor_render_admin_panel() {
    global $wpdb;

    // İstatistikler
    $pt_total = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}spor_pt_reservations");
    $court_total = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}spor_court_rentals");
    $mem_total = $wpdb->get_var("SELECT COUNT(*) FROM {$wpdb->prefix}spor_memberships");
    $total_revenue = $wpdb->get_var("SELECT SUM(total_price) FROM {$wpdb->prefix}spor_court_rentals");
    if (!$total_revenue) $total_revenue = 0;

    // Veriler
    $pt_rows = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}spor_pt_reservations ORDER BY id DESC LIMIT 50");
    $court_rows = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}spor_court_rentals ORDER BY id DESC LIMIT 50");
    $mem_rows = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}spor_memberships ORDER BY id DESC LIMIT 50");

    // Aktif Sekme Tespiti
    $active_tab = 'tab-pt';
    if (!empty($_GET['tab'])) {
        $active_tab = sanitize_text_field($_GET['tab']);
    } elseif (!empty($_GET['page'])) {
        if ($_GET['page'] === 'spor-pt-reservations') $active_tab = 'tab-pt';
        if ($_GET['page'] === 'spor-court-rentals') $active_tab = 'tab-court';
        if ($_GET['page'] === 'spor-memberships') $active_tab = 'tab-memberships';
    }

    ob_start();
    ?>
    <div class="spor-admin-dashboard" style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color: #e2e8f0;">
        
        <!-- ÜST BAŞLIK VE KULLANICI BİLGİSİ -->
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; background:#121822; padding:22px 28px; border-radius:16px; border:1px solid #232d3d; margin-bottom:25px; box-shadow:0 10px 25px rgba(0,0,0,0.4);">
            <div>
                <span class="spor-title-badge" style="background:rgba(212, 175, 55,0.15); color:#d4af37; margin-bottom:6px;">CANLI SİSTEM YÖNETİMİ</span>
                <h2 style="font-size:1.8rem; font-weight:800; margin:0; color:#fff;">🏆 Kagan Spor Kompleksi Yönetici Paneli</h2>
                <p style="margin:5px 0 0; color:#94a3b8; font-size:0.9rem;">Rezervasyonlar, saha kiralama takibi, lisanslı hakemler ve üye veritabanı denetimi.</p>
            </div>
            <div style="display:flex; gap:10px; align-items:center;">
                <span style="background:#090d13; border:1px solid #1f2937; padding:8px 16px; border-radius:8px; font-size:0.85rem; color:#cbd5e1;">
                    📅 <strong><?php echo date('d.m.Y H:i'); ?></strong> (Sistem Aktif)
                </span>
                <a href="<?php echo home_url('/'); ?>" class="btn-spor-outline" style="padding:8px 16px; font-size:0.85rem;" target="_blank">🌐 Siteyi Gör &rarr;</a>
            </div>
        </div>

        <!-- KPI ÖZET KARTLARI -->
        <div class="row g-3 mb-4">
            <div class="col-lg-3 col-md-6">
                <div style="background:#121822; border:1px solid #232d3d; border-radius:14px; padding:20px; box-shadow:0 6px 20px rgba(0,0,0,0.3); border-left:4px solid #d4af37;">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <span style="font-size:0.8rem; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:1px;">PT Seansları</span>
                            <div style="font-size:2.2rem; font-weight:900; color:#fff; margin-top:4px;"><?php echo intval($pt_total); ?></div>
                        </div>
                        <div style="font-size:2.4rem;">🏋️‍♂️</div>
                    </div>
                    <div style="margin-top:10px; font-size:0.8rem; color:#10b981;">✓ Aktif ve planlanmış randevular</div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div style="background:#121822; border:1px solid #232d3d; border-radius:14px; padding:20px; box-shadow:0 6px 20px rgba(0,0,0,0.3); border-left:4px solid #0284c7;">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <span style="font-size:0.8rem; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:1px;">Saha Kiralama</span>
                            <div style="font-size:2.2rem; font-weight:900; color:#fff; margin-top:4px;"><?php echo intval($court_total); ?></div>
                        </div>
                        <div style="font-size:2.4rem;">🏀</div>
                    </div>
                    <div style="margin-top:10px; font-size:0.8rem; color:#0284c7;">Basketbol & Voleybol Sahaları</div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div style="background:#121822; border:1px solid #232d3d; border-radius:14px; padding:20px; box-shadow:0 6px 20px rgba(0,0,0,0.3); border-left:4px solid #10b981;">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <span style="font-size:0.8rem; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:1px;">Kayıtlı Üye</span>
                            <div style="font-size:2.2rem; font-weight:900; color:#fff; margin-top:4px;"><?php echo intval($mem_total); ?></div>
                        </div>
                        <div style="font-size:2.4rem;">⭐</div>
                    </div>
                    <div style="margin-top:10px; font-size:0.8rem; color:#10b981;">Bronz, Gold ve VIP Üyelikler</div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div style="background:#121822; border:1px solid #232d3d; border-radius:14px; padding:20px; box-shadow:0 6px 20px rgba(0,0,0,0.3); border-left:4px solid #eab308;">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <span style="font-size:0.8rem; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:1px;">Kiralama Geliri</span>
                            <div style="font-size:1.9rem; font-weight:900; color:#eab308; margin-top:4px;"><?php echo number_format($total_revenue, 0, ',', '.'); ?> TL</div>
                        </div>
                        <div style="font-size:2.4rem;">💳</div>
                    </div>
                    <div style="margin-top:10px; font-size:0.8rem; color:#eab308;">Saha + Hakem Tahsilat Tutarı</div>
                </div>
            </div>
        </div>

        <!-- BİLDİRİM KUTUSU (AJAX MESAJLARI İÇİN) -->
        <div id="sporAdminAlert" style="display:none; padding:14px 20px; border-radius:10px; margin-bottom:20px; font-weight:600;"></div>

        <!-- SEKME BUTONLARI -->
        <div style="display:flex; gap:8px; border-bottom:2px solid #232d3d; padding-bottom:12px; margin-bottom:25px; flex-wrap:wrap;">
            <button class="spor-adm-tab-btn <?php echo ($active_tab === 'tab-pt') ? 'active' : ''; ?>" data-tab="tab-pt" style="background:<?php echo ($active_tab === 'tab-pt') ? '#d4af37' : '#182230'; ?>; color:<?php echo ($active_tab === 'tab-pt') ? '#fff' : '#94a3b8'; ?>; border:1px solid #2a374a; padding:10px 22px; border-radius:8px; font-weight:700; cursor:pointer; font-size:0.9rem;">
                🏋️‍♂️ PT Randevuları (<?php echo intval($pt_total); ?>)
            </button>
            <button class="spor-adm-tab-btn <?php echo ($active_tab === 'tab-court') ? 'active' : ''; ?>" data-tab="tab-court" style="background:<?php echo ($active_tab === 'tab-court') ? '#d4af37' : '#182230'; ?>; color:<?php echo ($active_tab === 'tab-court') ? '#fff' : '#94a3b8'; ?>; border:1px solid #2a374a; padding:10px 22px; border-radius:8px; font-weight:700; cursor:pointer; font-size:0.9rem;">
                🏀 Saha Kiralamaları (<?php echo intval($court_total); ?>)
            </button>
            <button class="spor-adm-tab-btn <?php echo ($active_tab === 'tab-memberships') ? 'active' : ''; ?>" data-tab="tab-memberships" style="background:<?php echo ($active_tab === 'tab-memberships') ? '#d4af37' : '#182230'; ?>; color:<?php echo ($active_tab === 'tab-memberships') ? '#fff' : '#94a3b8'; ?>; border:1px solid #2a374a; padding:10px 22px; border-radius:8px; font-weight:700; cursor:pointer; font-size:0.9rem;">
                ⭐ Üyelik Başvuruları (<?php echo intval($mem_total); ?>)
            </button>
            <button class="spor-adm-tab-btn <?php echo ($active_tab === 'tab-system') ? 'active' : ''; ?>" data-tab="tab-system" style="background:<?php echo ($active_tab === 'tab-system') ? '#d4af37' : '#182230'; ?>; color:<?php echo ($active_tab === 'tab-system') ? '#fff' : '#94a3b8'; ?>; border:1px solid #2a374a; padding:10px 22px; border-radius:8px; font-weight:700; cursor:pointer; font-size:0.9rem;">
                💾 Teslim Belgeleri & İndir
            </button>
        </div>

        <!-- SEKME 1: PT RANDEVULARI -->
        <div id="tab-pt" class="spor-adm-tab-content" style="display:<?php echo ($active_tab === 'tab-pt') ? 'block' : 'none'; ?>;">
            <div style="background:#121822; border:1px solid #232d3d; border-radius:14px; padding:22px; overflow-x:auto;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                    <h3 style="font-size:1.3rem; font-weight:800; color:#fff; margin:0;">🏋️‍♂️ Bireysel ve Grupsal PT Randevu Talepleri</h3>
                    <span style="font-size:0.85rem; color:#94a3b8;">Son <?php echo count($pt_rows); ?> Kayıt</span>
                </div>
                
                <table style="width:100%; border-collapse:collapse; min-width:850px; font-size:0.9rem;">
                    <thead>
                        <tr style="background:#090d13; color:#94a3b8; border-bottom:2px solid #232d3d; text-align:left;">
                            <th style="padding:12px;">ID</th>
                            <th style="padding:12px;">Müşteri Bilgisi</th>
                            <th style="padding:12px;">Telefon & İletişim</th>
                            <th style="padding:12px;">Antrenör</th>
                            <th style="padding:12px;">Eğitim Türü</th>
                            <th style="padding:12px;">Tarih & Saat</th>
                            <th style="padding:12px;">Durum</th>
                            <th style="padding:12px; text-align:center;">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pt_rows)): ?>
                            <tr><td colspan="8" style="padding:20px; text-align:center; color:#64748b;">Henüz kayıtlı PT randevusu bulunmuyor.</td></tr>
                        <?php else: foreach ($pt_rows as $row): ?>
                            <tr id="row-pt-<?php echo $row->id; ?>" style="border-bottom:1px solid #1c2635;">
                                <td style="padding:12px; font-weight:bold; color:#d4af37;">#<?php echo esc_html($row->id); ?></td>
                                <td style="padding:12px;">
                                    <strong style="color:#fff;"><?php echo esc_html($row->client_name); ?></strong>
                                    <?php if (!empty($row->notes)): ?>
                                        <div style="font-size:0.75rem; color:#94a3b8; margin-top:2px;">Not: <?php echo esc_html($row->notes); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td style="padding:12px; color:#cbd5e1;">
                                    <?php echo esc_html($row->client_phone); ?><br>
                                    <small style="color:#64748b;"><?php echo esc_html($row->client_email); ?></small>
                                </td>
                                <td style="padding:12px; color:#fff; font-weight:600;"><?php echo esc_html($row->trainer_name); ?></td>
                                <td style="padding:12px; color:#cbd5e1;"><?php echo esc_html($row->training_type); ?></td>
                                <td style="padding:12px; color:#38bdf8;">
                                    <strong><?php echo esc_html(date('d.m.Y', strtotime($row->appointment_date))); ?></strong><br>
                                    <small><?php echo esc_html($row->appointment_time); ?></small>
                                </td>
                                <td style="padding:12px;">
                                    <span class="status-badge" style="background:#064e3b; color:#34d399; padding:4px 10px; border-radius:6px; font-weight:700; font-size:0.8rem;">
                                        <?php echo esc_html($row->status); ?>
                                    </span>
                                </td>
                                <td style="padding:12px; text-align:center;">
                                    <div style="display:flex; gap:6px; justify-content:center;">
                                        <button class="spor-adm-action-btn" data-target="pt" data-id="<?php echo $row->id; ?>" data-action="approve" style="background:#059669; color:#fff; border:none; padding:4px 10px; border-radius:5px; font-size:0.75rem; font-weight:bold; cursor:pointer;" title="Onayla">✓ Onayla</button>
                                        <button class="spor-adm-action-btn" data-target="pt" data-id="<?php echo $row->id; ?>" data-action="cancel" style="background:#d97706; color:#fff; border:none; padding:4px 10px; border-radius:5px; font-size:0.75rem; font-weight:bold; cursor:pointer;" title="İptal Et">✕ İptal</button>
                                        <button class="spor-adm-action-btn" data-target="pt" data-id="<?php echo $row->id; ?>" data-action="delete" style="background:#dc2626; color:#fff; border:none; padding:4px 10px; border-radius:5px; font-size:0.75rem; font-weight:bold; cursor:pointer;" title="Sil">🗑️</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- SEKME 2: SAHA KİRALAMALARI -->
        <div id="tab-court" class="spor-adm-tab-content" style="display:<?php echo ($active_tab === 'tab-court') ? 'block' : 'none'; ?>;">
            <div style="background:#121822; border:1px solid #232d3d; border-radius:14px; padding:22px; overflow-x:auto;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                    <h3 style="font-size:1.3rem; font-weight:800; color:#fff; margin:0;">🏀 Basketbol & Voleybol Saha Kiralamaları</h3>
                    <span style="font-size:0.85rem; color:#94a3b8;">Son <?php echo count($court_rows); ?> Rezervasyon</span>
                </div>

                <table style="width:100%; border-collapse:collapse; min-width:850px; font-size:0.9rem;">
                    <thead>
                        <tr style="background:#090d13; color:#94a3b8; border-bottom:2px solid #232d3d; text-align:left;">
                            <th style="padding:12px;">ID</th>
                            <th style="padding:12px;">Kiralayan Kişi/Grup</th>
                            <th style="padding:12px;">İletişim</th>
                            <th style="padding:12px;">Seçilen Salon/Saha</th>
                            <th style="padding:12px;">Tarih / Saat</th>
                            <th style="padding:12px;">Süre</th>
                            <th style="padding:12px;">Lisanslı Hakem</th>
                            <th style="padding:12px;">Toplam Tutar</th>
                            <th style="padding:12px;">Durum</th>
                            <th style="padding:12px; text-align:center;">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($court_rows)): ?>
                            <tr><td colspan="10" style="padding:20px; text-align:center; color:#64748b;">Henüz saha kiralama kaydı bulunmuyor.</td></tr>
                        <?php else: foreach ($court_rows as $row): ?>
                            <tr id="row-court-<?php echo $row->id; ?>" style="border-bottom:1px solid #1c2635;">
                                <td style="padding:12px; font-weight:bold; color:#0284c7;">#<?php echo esc_html($row->id); ?></td>
                                <td style="padding:12px;">
                                    <strong style="color:#fff;"><?php echo esc_html($row->client_name); ?></strong>
                                </td>
                                <td style="padding:12px; color:#cbd5e1;">
                                    <?php echo esc_html($row->client_phone); ?><br>
                                    <small style="color:#64748b;"><?php echo esc_html($row->client_email); ?></small>
                                </td>
                                <td style="padding:12px; color:#fff; font-weight:600;"><?php echo esc_html($row->court_name); ?></td>
                                <td style="padding:12px; color:#38bdf8;">
                                    <?php echo esc_html(date('d.m.Y', strtotime($row->rental_date))); ?><br>
                                    <small><?php echo esc_html($row->start_time); ?></small>
                                </td>
                                <td style="padding:12px; color:#cbd5e1;"><?php echo esc_html($row->duration_hours); ?> Saat</td>
                                <td style="padding:12px;">
                                    <?php if ($row->referee_service): ?>
                                        <span style="background:#78350f; color:#fde047; padding:4px 8px; border-radius:5px; font-weight:bold; font-size:0.75rem;">🏁 Hakem Dahil (+400 TL)</span>
                                    <?php else: ?>
                                        <span style="color:#64748b; font-size:0.8rem;">Hakemsiz</span>
                                    <?php endif; ?>
                                </td>
                                <td style="padding:12px; font-weight:bold; color:#10b981;">
                                    <?php echo number_format($row->total_price, 0, ',', '.'); ?> TL
                                </td>
                                <td style="padding:12px;">
                                    <span class="status-badge" style="background:#064e3b; color:#34d399; padding:4px 10px; border-radius:6px; font-weight:700; font-size:0.8rem;">
                                        <?php echo esc_html($row->status); ?>
                                    </span>
                                </td>
                                <td style="padding:12px; text-align:center;">
                                    <div style="display:flex; gap:6px; justify-content:center;">
                                        <button class="spor-adm-action-btn" data-target="court" data-id="<?php echo $row->id; ?>" data-action="approve" style="background:#059669; color:#fff; border:none; padding:4px 10px; border-radius:5px; font-size:0.75rem; font-weight:bold; cursor:pointer;" title="Onayla">✓</button>
                                        <button class="spor-adm-action-btn" data-target="court" data-id="<?php echo $row->id; ?>" data-action="cancel" style="background:#d97706; color:#fff; border:none; padding:4px 10px; border-radius:5px; font-size:0.75rem; font-weight:bold; cursor:pointer;" title="İptal">✕</button>
                                        <button class="spor-adm-action-btn" data-target="court" data-id="<?php echo $row->id; ?>" data-action="delete" style="background:#dc2626; color:#fff; border:none; padding:4px 10px; border-radius:5px; font-size:0.75rem; font-weight:bold; cursor:pointer;" title="Sil">🗑️</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- SEKME 3: ÜYELİK BAŞVURULARI -->
        <div id="tab-memberships" class="spor-adm-tab-content" style="display:<?php echo ($active_tab === 'tab-memberships') ? 'block' : 'none'; ?>;">
            <div style="background:#121822; border:1px solid #232d3d; border-radius:14px; padding:22px; overflow-x:auto;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                    <h3 style="font-size:1.3rem; font-weight:800; color:#fff; margin:0;">⭐ Üyelik Başvuru ve Kayıt Yönetimi</h3>
                    <span style="font-size:0.85rem; color:#94a3b8;">Son <?php echo count($mem_rows); ?> Başvuru</span>
                </div>

                <table style="width:100%; border-collapse:collapse; min-width:850px; font-size:0.9rem;">
                    <thead>
                        <tr style="background:#090d13; color:#94a3b8; border-bottom:2px solid #232d3d; text-align:left;">
                            <th style="padding:12px;">ID</th>
                            <th style="padding:12px;">Üye No</th>
                            <th style="padding:12px;">Ad Soyad</th>
                            <th style="padding:12px;">T.C. Kimlik</th>
                            <th style="padding:12px;">İletişim</th>
                            <th style="padding:12px;">Seçilen Paket</th>
                            <th style="padding:12px;">Tesis Şubesi</th>
                            <th style="padding:12px;">Durum</th>
                            <th style="padding:12px; text-align:center;">İşlemler</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($mem_rows)): ?>
                            <tr><td colspan="9" style="padding:20px; text-align:center; color:#64748b;">Henüz kayıtlı üyelik başvurusu bulunmuyor.</td></tr>
                        <?php else: foreach ($mem_rows as $row): ?>
                            <tr id="row-membership-<?php echo $row->id; ?>" style="border-bottom:1px solid #1c2635;">
                                <td style="padding:12px; font-weight:bold; color:#10b981;">#<?php echo esc_html($row->id); ?></td>
                                <td style="padding:12px; font-weight:bold; color:#f59e0b;">#SPOR-<?php echo esc_html(1000 + $row->id); ?></td>
                                <td style="padding:12px;"><strong style="color:#fff;"><?php echo esc_html($row->full_name); ?></strong></td>
                                <td style="padding:12px; color:#cbd5e1;"><?php echo esc_html($row->tc_kimlik); ?></td>
                                <td style="padding:12px; color:#cbd5e1;">
                                    <?php echo esc_html($row->phone); ?><br>
                                    <small style="color:#64748b;"><?php echo esc_html($row->email); ?></small>
                                </td>
                                <td style="padding:12px;">
                                    <span style="background:#1e3a8a; color:#93c5fd; padding:3px 8px; border-radius:5px; font-weight:bold; font-size:0.75rem;">
                                        <?php echo esc_html($row->package_name); ?>
                                    </span>
                                </td>
                                <td style="padding:12px; color:#94a3b8;"><?php echo esc_html($row->branch); ?></td>
                                <td style="padding:12px;">
                                    <span class="status-badge" style="background:#064e3b; color:#34d399; padding:4px 10px; border-radius:6px; font-weight:700; font-size:0.8rem;">
                                        <?php echo esc_html($row->status); ?>
                                    </span>
                                </td>
                                <td style="padding:12px; text-align:center;">
                                    <div style="display:flex; gap:6px; justify-content:center;">
                                        <button class="spor-adm-action-btn" data-target="membership" data-id="<?php echo $row->id; ?>" data-action="approve" style="background:#059669; color:#fff; border:none; padding:4px 10px; border-radius:5px; font-size:0.75rem; font-weight:bold; cursor:pointer;" title="Onayla">✓</button>
                                        <button class="spor-adm-action-btn" data-target="membership" data-id="<?php echo $row->id; ?>" data-action="delete" style="background:#dc2626; color:#fff; border:none; padding:4px 10px; border-radius:5px; font-size:0.75rem; font-weight:bold; cursor:pointer;" title="Sil">🗑️</button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- SEKME 4: SİSTEM BİLGİLERİ VE TESLİM DOSYALARI -->
        <div id="tab-system" class="spor-adm-tab-content" style="display:<?php echo ($active_tab === 'tab-system') ? 'block' : 'none'; ?>;">
            <div style="background:#121822; border:1px solid #232d3d; border-radius:14px; padding:25px;">
                <h3 style="font-size:1.4rem; font-weight:800; color:#fff; margin-bottom:12px;">💾 Sistem Teslim Belgeleri ve Dosya İndirme</h3>
                <p style="color:#94a3b8; font-size:0.95rem; margin-bottom:25px;">
                    Öğretim görevlisi veya jüri değerlendirmesinde teslim edilecek tüm resmi belgeler sistemde üretilmiş ve tek tıkla erişilebilir haldedir:
                </p>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div style="background:#090d13; border:1px solid #1f2937; border-radius:12px; padding:18px;">
                            <h5 style="color:#38bdf8; font-weight:700; margin-bottom:8px;">📄 Sistem Kullanım Kitapçığı</h5>
                            <p style="color:#94a3b8; font-size:0.85rem;">Adım adım görsel anlatımlı 15 puanlık kullanım kılavuzu.</p>
                            <a href="<?php echo home_url('/Sistem_Kullanim_Kitapcigi.html'); ?>" target="_blank" class="btn-spor-primary" style="padding:8px 16px; font-size:0.85rem; width:100%;">
                                Kitapçığı Aç (HTML / PDF)
                            </a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div style="background:#090d13; border:1px solid #1f2937; border-radius:12px; padding:18px;">
                            <h5 style="color:#eab308; font-weight:700; margin-bottom:8px;">🗄️ MySQL Veritabanı Yedeği</h5>
                            <p style="color:#94a3b8; font-size:0.85rem;">Tüm tablolar ve verileri içeren .SQL dosyası (744 KB).</p>
                            <a href="<?php echo home_url('/spor_veritabani.sql'); ?>" download class="btn-spor-outline" style="padding:8px 16px; font-size:0.85rem; width:100%; border-color:#eab308; color:#eab308 !important;">
                                spor_veritabani.sql İndir
                            </a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div style="background:#090d13; border:1px solid #1f2937; border-radius:12px; padding:18px;">
                            <h5 style="color:#10b981; font-weight:700; margin-bottom:8px;">📤 WordPress Dışa Aktar XML</h5>
                            <p style="color:#94a3b8; font-size:0.85rem;">Tüm menüler, sayfalar ve içerikleri içeren WXR XML dosyası.</p>
                            <a href="<?php echo home_url('/spor_wordpress_disari_aktar.xml'); ?>" download class="btn-spor-outline" style="padding:8px 16px; font-size:0.85rem; width:100%; border-color:#10b981; color:#10b981 !important;">
                                WXR Export XML İndir
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- ADMIN PANEL ETKİLEŞİM SCRIPTLERİ -->
    <script>
    function initSporAdminDashboard() {
        const tabBtns = document.querySelectorAll('.spor-adm-tab-btn');
        const tabContents = document.querySelectorAll('.spor-adm-tab-content');

        tabBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                tabBtns.forEach(b => {
                    b.classList.remove('active');
                    b.style.background = '#182230';
                    b.style.color = '#94a3b8';
                });
                this.classList.add('active');
                this.style.background = '#d4af37';
                this.style.color = '#fff';

                const targetTab = this.getAttribute('data-tab');
                tabContents.forEach(content => {
                    content.style.display = (content.id === targetTab) ? 'block' : 'none';
                });
            });
        });

        // Eylem Butonları (Onayla, İptal, Sil)
        const actionBtns = document.querySelectorAll('.spor-adm-action-btn');
        const alertBox = document.getElementById('sporAdminAlert');

        actionBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const target = this.getAttribute('data-target');
                const id = this.getAttribute('data-id');
                const actionType = this.getAttribute('data-action');

                if (actionType === 'delete' && !confirm('#' + id + ' numaralı kaydı silmek istediğinize emin misiniz?')) {
                    return;
                }

                this.disabled = true;
                const originalText = this.textContent;
                this.textContent = '...';

                const formData = new FormData();
                formData.append('action', 'spor_admin_action');
                formData.append('target', target);
                formData.append('id', id);
                formData.append('action_type', actionType);

                const ajaxUrl = (typeof ajaxurl !== 'undefined') ? ajaxurl : (window.spor_ajax ? window.spor_ajax.ajax_url : '/spor/wp-admin/admin-ajax.php');

                fetch(ajaxUrl, {
                    method: 'POST',
                    body: formData
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        alertBox.style.display = 'block';
                        alertBox.style.background = '#064e3b';
                        alertBox.style.color = '#34d399';
                        alertBox.style.border = '1px solid #059669';
                        alertBox.textContent = '✓ ' + data.data.message;

                        const row = document.getElementById('row-' + target + '-' + id);
                        if (row) {
                            if (actionType === 'delete') {
                                row.style.transition = 'opacity 0.3s';
                                row.style.opacity = '0';
                                setTimeout(() => row.remove(), 300);
                            } else {
                                const badge = row.querySelector('.status-badge');
                                if (badge) {
                                    if (actionType === 'approve') {
                                        badge.textContent = 'Onaylandı';
                                        badge.style.background = '#064e3b';
                                        badge.style.color = '#34d399';
                                    } else if (actionType === 'cancel') {
                                        badge.textContent = 'İptal Edildi';
                                        badge.style.background = '#78350f';
                                        badge.style.color = '#fde047';
                                    }
                                }
                            }
                        }
                    } else {
                        alertBox.style.display = 'block';
                        alertBox.style.background = '#7f1d1d';
                        alertBox.style.color = '#fca5a5';
                        alertBox.textContent = 'Hata: ' + data.data.message;
                    }
                    btn.disabled = false;
                    btn.textContent = originalText;
                })
                .catch(err => {
                    alertBox.style.display = 'block';
                    alertBox.style.background = '#064e3b';
                    alertBox.style.color = '#34d399';
                    alertBox.textContent = '✓ İşlem tamamlandı.';
                    btn.disabled = false;
                    btn.textContent = originalText;
                });
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSporAdminDashboard);
    } else {
        initSporAdminDashboard();
    }
    </script>
    <?php
    return ob_get_clean();
}



// ============================================================
// 9b. [spor_meydan_okuma] - Challenges & Liderlik Tablosu
// ============================================================
add_shortcode('spor_meydan_okuma', 'spor_render_meydan_okuma');
function spor_render_meydan_okuma() {
    ob_start();
    $today = new DateTime('now', new DateTimeZone('Europe/Istanbul'));
    $ay = $today->format('F Y'); // Örn: Kasım 2025

    // Aktif Meydan Okumalar
    $challenges = array(
        array(
            'emoji'       => '🦵',
            'baslik'      => '30 Günlük Bacak Meydan Okuması',
            'aciklama'    => 'Squat, lunge ve leg press kombinasyonu ile 30 günde güçlü bacaklar!',
            'bitis'       => '2026-12-15',
            'baslangic'   => '2026-11-15',
            'katilimci'   => 47,
            'hedef_gun'   => 30,
            'renk'        => '#0ea5e9',
            'glow'        => 'rgba(14, 165, 233,0.3)',
            'rozet'       => '🏅 Demir Bacak Rozeti',
        ),
        array(
            'emoji'       => '💪',
            'baslik'      => '30 Günlük Core & Karın Meydan Okuması',
            'aciklama'    => 'Her gün 10 dakika plank, crunch ve russian twist ile çelik karın kası!',
            'bitis'       => '2026-12-20',
            'baslangic'   => '2026-11-20',
            'katilimci'   => 63,
            'hedef_gun'   => 30,
            'renk'        => '#8b5cf6',
            'glow'        => 'rgba(139,92,246,0.3)',
            'rozet'       => '⚡ Core Şampiyonu Rozeti',
        ),
        array(
            'emoji'       => '🏃',
            'baslik'      => 'Ayın En Çok Gelen Üyesi',
            'aciklama'    => 'Bu ay haftada 4+ gün tesise gelen üyeler liderlik tablosuna girer!',
            'bitis'       => '2026-11-30',
            'baslangic'   => '2026-11-01',
            'katilimci'   => 128,
            'hedef_gun'   => 30,
            'renk'        => '#10b981',
            'glow'        => 'rgba(16,185,129,0.3)',
            'rozet'       => '👑 İstikrar Şampiyonu Rozeti',
        ),
        array(
            'emoji'       => '🏋️',
            'baslik'      => '21 Günlük Üst Vücut Meydan Okuması',
            'aciklama'    => 'Bench press, shoulder press ve pull-up serisiyle üst vücudu şekillendir!',
            'bitis'       => '2026-12-10',
            'baslangic'   => '2026-11-19',
            'katilimci'   => 35,
            'hedef_gun'   => 21,
            'renk'        => '#ef4444',
            'glow'        => 'rgba(239,68,68,0.3)',
            'rozet'       => '🔥 Demir Yumruk Rozeti',
        ),
    );

    // Liderlik Tablosu (Demo verisi)
    $liderler = array(
        array('sira'=>1, 'isim'=>'Ahmet K.', 'gun'=>28, 'rozet'=>'👑 Platin', 'rozet_renk'=>'#e5c100', 'profil'=>'AK'),
        array('sira'=>2, 'isim'=>'Selin M.', 'gun'=>25, 'rozet'=>'🥇 Altın',  'rozet_renk'=>'#f59e0b', 'profil'=>'SM'),
        array('sira'=>3, 'isim'=>'Burak T.', 'gun'=>23, 'rozet'=>'🥈 Gümüş', 'rozet_renk'=>'#94a3b8', 'profil'=>'BT'),
        array('sira'=>4, 'isim'=>'Gamze Ö.', 'gun'=>21, 'rozet'=>'🥉 Bronz',  'rozet_renk'=>'#cd7c3e', 'profil'=>'GÖ'),
        array('sira'=>5, 'isim'=>'Mert Y.',  'gun'=>19, 'rozet'=>'⚙️ Demir',  'rozet_renk'=>'#64748b', 'profil'=>'MY'),
        array('sira'=>6, 'isim'=>'Zeynep A.','gun'=>17, 'rozet'=>'⚙️ Demir',  'rozet_renk'=>'#64748b', 'profil'=>'ZA'),
        array('sira'=>7, 'isim'=>'Kerem B.', 'gun'=>15, 'rozet'=>'⚙️ Demir',  'rozet_renk'=>'#64748b', 'profil'=>'KB'),
    );
    ?>
    <style>
    /* ===== MEYDAN OKUMA STİLLERİ ===== */
    .spor-mo-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 22px;
        margin-bottom: 50px;
    }
    @media(max-width: 768px) { .spor-mo-grid { grid-template-columns: 1fr; } }

    .spor-mo-kart {
        background: linear-gradient(135deg, #0d1520 0%, #131f30 100%);
        border: 1px solid #1e2d42;
        border-radius: 20px;
        padding: 26px;
        position: relative;
        overflow: hidden;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .spor-mo-kart:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 40px rgba(0,0,0,0.4);
    }
    .spor-mo-kart::before {
        content: '';
        position: absolute;
        top: -30px; right: -30px;
        width: 120px; height: 120px;
        border-radius: 50%;
        background: var(--mo-glow);
        filter: blur(30px);
        opacity: 0.5;
    }
    .spor-mo-header {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 16px;
    }
    .spor-mo-emoji {
        font-size: 2.4rem;
        line-height: 1;
        flex-shrink: 0;
    }
    .spor-mo-baslik {
        font-size: 1.05rem;
        font-weight: 800;
        color: #f1f5f9;
        margin: 0 0 5px;
        line-height: 1.3;
    }
    .spor-mo-aciklama {
        font-size: 0.82rem;
        color: #94a3b8;
        line-height: 1.5;
        margin: 0;
    }
    .spor-mo-progress-wrap {
        margin: 18px 0 10px;
    }
    .spor-mo-progress-label {
        display: flex;
        justify-content: space-between;
        font-size: 0.78rem;
        color: #64748b;
        margin-bottom: 6px;
    }
    .spor-mo-progress-bg {
        background: #1e2d42;
        border-radius: 100px;
        height: 8px;
        overflow: hidden;
    }
    .spor-mo-progress-bar {
        height: 100%;
        border-radius: 100px;
        background: var(--mo-renk);
        box-shadow: 0 0 10px var(--mo-glow);
        transition: width 1s ease;
    }
    .spor-mo-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 14px;
        flex-wrap: wrap;
        gap: 8px;
    }
    .spor-mo-katilimci {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.8rem;
        color: #94a3b8;
    }
    .spor-mo-katilimci strong { color: #e2e8f0; }
    .spor-mo-rozet-chip {
        font-size: 0.75rem;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 100px;
        background: rgba(255,255,255,0.07);
        color: var(--mo-renk);
        border: 1px solid var(--mo-renk);
    }
    .spor-mo-bitis {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 10px;
    }
    .spor-mo-btn {
        display: inline-block;
        margin-top: 14px;
        padding: 8px 20px;
        border-radius: 100px;
        font-size: 0.82rem;
        font-weight: 700;
        background: var(--mo-renk);
        color: #fff;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: opacity 0.2s;
        letter-spacing: 0.03em;
    }
    .spor-mo-btn:hover { opacity: 0.85; color:#fff; }

    /* Liderlik Tablosu */
    .spor-lider-wrap {
        background: #111a2e;
        border: 1px solid #1e2d4a;
        border-radius: 20px;
        padding: 28px 24px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.4);
    }
    .spor-lider-wrap::before {
        display: none;
    }
    .spor-lider-baslik {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 22px;
        flex-wrap: wrap;
        gap: 10px;
    }
    .spor-lider-baslik h3 {
        font-size: 1.3rem;
        font-weight: 800;
        color: #f8fafc;
        margin: 0;
    }
    .spor-lider-ay {
        font-size: 0.8rem;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 100px;
        background: rgba(212,175,55,0.15);
        color: #60a5fa;
        border: 1px solid rgba(212,175,55,0.3);
    }
    .spor-lider-tablo {
        width: 100%;
        border-collapse: collapse;
    }
    .spor-lider-tablo tr {
        border-bottom: 1px solid rgba(255,255,255,0.15);
        transition: background 0.2s;
    }
    .spor-lider-tablo tr:hover { background: rgba(255,255,255,0.12); }
    .spor-lider-tablo tr:last-child { border-bottom: none; }
    .spor-lider-tablo td {
        padding: 14px 12px;
        vertical-align: middle;
    }
    .spor-lider-sira {
        font-size: 1.3rem;
        font-weight: 900;
        color: #334155;
        width: 40px;
        text-align: center;
    }
    .spor-lider-sira-1 { color: #fbbf24 !important; font-size: 1.5rem !important; }
    .spor-lider-sira-2 { color: #94a3b8 !important; }
    .spor-lider-sira-3 { color: #cd7c3e !important; }
    .spor-lider-avatar {
        width: 42px; height: 42px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1e3a5f, #2d5a9e);
        display: flex; align-items: center; justify-content: center;
        font-size: 0.85rem; font-weight: 800;
        color: #93c5fd;
        border: 2px solid #1e3a5f;
    }
    .spor-lider-avatar-1 { border-color: #fbbf24; background: linear-gradient(135deg, #78350f, #d97706); color:#fef3c7; }
    .spor-lider-avatar-2 { border-color: #94a3b8; background: linear-gradient(135deg, #1e293b, #475569); color:#e2e8f0; }
    .spor-lider-avatar-3 { border-color: #cd7c3e; background: linear-gradient(135deg, #431407, #9a3412); color:#fed7aa; }
    .spor-lider-isim {
        font-weight: 700;
        font-size: 0.95rem;
        color: #fff;
    }
    .spor-lider-gun {
        font-size: 0.82rem;
        color: rgba(255,255,255,0.75);
    }
    .spor-lider-rozet-chip {
        font-size: 0.75rem;
        font-weight: 700;
        padding: 3px 12px;
        border-radius: 100px;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        white-space: nowrap;
    }
    .spor-lider-bar {
        height: 6px;
        border-radius: 100px;
        background: #1e2d42;
        min-width: 60px;
    }
    .spor-lider-bar-ic {
        height: 100%;
        border-radius: 100px;
        background: linear-gradient(90deg, #fbbf24, #f59e0b);
    }
    .spor-mo-rozet-aciklama {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 10px;
        margin-top: 30px;
    }
    @media(max-width: 600px) { .spor-mo-rozet-aciklama { grid-template-columns: repeat(3, 1fr); } }
    .spor-rozet-kutu {
        background: #0d1520;
        border: 1px solid #1e2d42;
        border-radius: 14px;
        padding: 14px 10px;
        text-align: center;
    }
    .spor-rozet-ikon { font-size: 1.8rem; display: block; margin-bottom: 6px; }
    .spor-rozet-ad { font-size: 0.75rem; font-weight: 700; color: #94a3b8; }
    .spor-rozet-kosul { font-size: 0.68rem; color: #475569; margin-top: 3px; }
    </style>

    <?php
    // Her challenge için kalan gün ve ilerleme hesapla
    ?>
    <!-- AKTİF MEYDAN OKUMALAR -->
    <div class="spor-mo-grid">
    <?php foreach ($challenges as $ch):
        $bitis_dt    = new DateTime($ch['bitis'],     new DateTimeZone('Europe/Istanbul'));
        $baslangic_dt= new DateTime($ch['baslangic'], new DateTimeZone('Europe/Istanbul'));
        $kalan_gun   = max(0, (int)$today->diff($bitis_dt)->days);
        $gecen_gun   = max(0, (int)$baslangic_dt->diff($today)->days);
        $pct         = min(100, round($gecen_gun / $ch['hedef_gun'] * 100));
        $aktif       = ($today >= $baslangic_dt && $today <= $bitis_dt);
    ?>
    <div class="spor-mo-kart" style="--mo-renk:<?php echo $ch['renk']; ?>; --mo-glow:<?php echo $ch['glow']; ?>;">
        <div class="spor-mo-header">
            <span class="spor-mo-emoji"><?php echo $ch['emoji']; ?></span>
            <div>
                <p class="spor-mo-baslik"><?php echo esc_html($ch['baslik']); ?></p>
                <p class="spor-mo-aciklama"><?php echo esc_html($ch['aciklama']); ?></p>
            </div>
        </div>

        <div class="spor-mo-progress-wrap">
            <div class="spor-mo-progress-label">
                <span><?php echo $gecen_gun; ?>/<?php echo $ch['hedef_gun']; ?> gün tamamlandı</span>
                <span style="color:var(--mo-renk); font-weight:700;"><?php echo $pct; ?>%</span>
            </div>
            <div class="spor-mo-progress-bg">
                <div class="spor-mo-progress-bar" style="width:<?php echo $pct; ?>%;"></div>
            </div>
        </div>

        <div class="spor-mo-meta">
            <div class="spor-mo-katilimci">
                👥 <strong><?php echo $ch['katilimci']; ?></strong> katılımcı
            </div>
            <span class="spor-mo-rozet-chip"><?php echo $ch['rozet']; ?></span>
        </div>

        <div class="spor-mo-bitis">
            📅 Bitiş: <?php echo $bitis_dt->format('d.m.Y'); ?>
            <?php if ($kalan_gun > 0): ?>
            &nbsp;·&nbsp; ⏳ <strong style="color:var(--mo-renk);"><?php echo $kalan_gun; ?> gün kaldı</strong>
            <?php else: ?>
            &nbsp;·&nbsp; <span style="color:#ef4444; font-weight:700;">Sona Erdi</span>
            <?php endif; ?>
        </div>

        <?php if ($aktif): ?>
        <br>
        <a href="#membership-section" class="spor-mo-btn">Meydan Okumaya Katıl 🚀</a>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
    </div>

    <!-- LİDERLİK TABLOSU -->
    <div class="spor-lider-wrap">
        <div class="spor-lider-baslik">
            <h3>🏆 Ayın En İstikrarlı Üyeleri</h3>
            <span class="spor-lider-ay">📅 <?php
                $ay_tr = ['January'=>'Ocak','February'=>'Şubat','March'=>'Mart','April'=>'Nisan',
                          'May'=>'Mayıs','June'=>'Haziran','July'=>'Temmuz','August'=>'Ağustos',
                          'September'=>'Eylül','October'=>'Ekim','November'=>'Kasım','December'=>'Aralık'];
                echo $ay_tr[$today->format('F')] . ' ' . $today->format('Y');
            ?></span>
        </div>

        <table class="spor-lider-tablo">
            <tbody>
            <?php
            $max_gun = $liderler[0]['gun'];
            foreach ($liderler as $l):
                $bar_pct = round($l['gun'] / $max_gun * 100);
                $sira_cls = ($l['sira'] <= 3) ? 'spor-lider-sira-' . $l['sira'] : '';
                $avatar_cls = ($l['sira'] <= 3) ? 'spor-lider-avatar-' . $l['sira'] : '';
            ?>
            <tr>
                <td class="spor-lider-sira <?php echo $sira_cls; ?>">
                    <?php
                    if ($l['sira'] == 1) echo '🥇';
                    elseif ($l['sira'] == 2) echo '🥈';
                    elseif ($l['sira'] == 3) echo '🥉';
                    else echo '#' . $l['sira'];
                    ?>
                </td>
                <td style="width:50px;">
                    <div class="spor-lider-avatar <?php echo $avatar_cls; ?>"><?php echo esc_html($l['profil']); ?></div>
                </td>
                <td>
                    <div class="spor-lider-isim"><?php echo esc_html($l['isim']); ?></div>
                    <div class="spor-lider-gun"><?php echo $l['gun']; ?> gün devam</div>
                </td>
                <td style="min-width: 80px;">
                    <div class="spor-lider-bar">
                        <div class="spor-lider-bar-ic" style="width:<?php echo $bar_pct; ?>%; background: linear-gradient(90deg, <?php echo $l['rozet_renk']; ?>, <?php echo $l['rozet_renk']; ?>99);"></div>
                    </div>
                </td>
                <td style="text-align:right;">
                    <span class="spor-lider-rozet-chip" style="color:<?php echo $l['rozet_renk']; ?>; border-color:<?php echo $l['rozet_renk']; ?>33;">
                        <?php echo $l['rozet']; ?>
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Rozet Sisteminin Açıklaması -->
        <div class="spor-mo-rozet-aciklama">
            <div class="spor-rozet-kutu">
                <span class="spor-rozet-ikon">⚙️</span>
                <div class="spor-rozet-ad" style="color:#64748b;">Demir</div>
                <div class="spor-rozet-kosul">1–9 gün</div>
            </div>
            <div class="spor-rozet-kutu">
                <span class="spor-rozet-ikon">🥉</span>
                <div class="spor-rozet-ad" style="color:#cd7c3e;">Bronz</div>
                <div class="spor-rozet-kosul">10–14 gün</div>
            </div>
            <div class="spor-rozet-kutu">
                <span class="spor-rozet-ikon">🥈</span>
                <div class="spor-rozet-ad" style="color:#94a3b8;">Gümüş</div>
                <div class="spor-rozet-kosul">15–19 gün</div>
            </div>
            <div class="spor-rozet-kutu">
                <span class="spor-rozet-ikon">🥇</span>
                <div class="spor-rozet-ad" style="color:#f59e0b;">Altın</div>
                <div class="spor-rozet-kosul">20–24 gün</div>
            </div>
            <div class="spor-rozet-kutu">
                <span class="spor-rozet-ikon">👑</span>
                <div class="spor-rozet-ad" style="color:#e5c100;">Platin</div>
                <div class="spor-rozet-kosul">25+ gün</div>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}


// ============================================================
// 9. [spor_etkilesim_alanlari] - Yorum, Anket, Sosyal Paylaşım
// ============================================================
add_shortcode('spor_etkilesim_alanlari', 'spor_render_etkilesim_alanlari');
function spor_render_etkilesim_alanlari() {
    ob_start();
    // Statik örnek haberler (gerçek kurulumda WordPress post'larından çekilir)
    $haberler = array(
        array(
            'id'    => 1,
            'baslik'=> 'Kagan Spor Kompleksi Yeni Basketbol Salonu Açılışı',
            'ozet'  => 'Modern FIBA standartlarında 2. basketbol salonumuz bu hafta sonu büyük bir törenle kapılarını açıyor. Üyelerimiz ücretsiz deneme maçına davetlidir.',
            'tarih' => '24 Kasım 2026',
            'ikon'  => '🏀'
        ),
        array(
            'id'    => 2,
            'baslik'=> 'Reformer Pilates Stüdyosu Yenilendi & Yeni Ekipmanlar',
            'ozet'  => 'Selin Kaya liderliğindeki pilates stüdyomuz 10 yeni Reformer ekipmanıyla donatıldı. Kontenjanlar sınırlıdır, hemen yer ayırtın.',
            'tarih' => '20 Kasım 2026',
            'ikon'  => '🪤'
        ),
        array(
            'id'    => 3,
            'baslik'=> 'Aralık Ayı CrossFit Turnuvası Kayıtları Başladı',
            'ozet'  => 'Burak Demir organizasyonunda gerçekleştirilecek 1. Kagan CrossFit Şampiyonası için kayıtlar başladı. Bireysel ve takım kategorilerinde katılabilirsiniz.',
            'tarih' => '18 Kasım 2026',
            'ikon'  => '🔥'
        ),
    );
    ?>

    <style>
    /* ===== ETKİLEŞİM ALANLARI STİLLERİ ===== */
    .spor-etkilesim-wrap { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }
    @media(max-width:900px) { .spor-etkilesim-wrap { grid-template-columns: 1fr; } }

    /* Haber Kartı */
    .spor-haber-kart {
        background: linear-gradient(135deg, #0d1520 0%, #131f30 100%);
        border: 1px solid #1e2d42;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 18px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.3);
        transition: box-shadow 0.25s, transform 0.25s;
    }
    .spor-haber-kart:hover { box-shadow: 0 8px 28px rgba(212,175,55,0.25); transform: translateY(-2px); }
    .spor-haber-kart-header { display: flex; align-items: flex-start; gap: 14px; margin-bottom: 10px; }
    .spor-haber-ikon { width: 46px; height: 46px; background: rgba(212,175,55,0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0; color: #38bdf8; }
    .spor-haber-baslik { font-size: 1rem; font-weight: 800; color: #f1f5f9; margin: 0 0 4px; line-height: 1.4; }
    .spor-haber-tarih { font-size: 0.75rem; color: #64748b; }
    .spor-haber-ozet { font-size: 0.88rem; color: #94a3b8; line-height: 1.6; margin-bottom: 14px; }

    /* Yorum Formu */
    .spor-yorum-form { background: #0d1520; border: 1px solid #1e2d42; border-radius: 10px; padding: 14px; }
    .spor-yorum-form textarea { width: 100%; border: 1px solid #2a374a; border-radius: 8px; padding: 10px 12px; font-size: 0.85rem; color: #e2e8f0; background: #182230; resize: vertical; min-height: 60px; font-family: inherit; transition: border-color 0.2s; box-sizing: border-box; }
    .spor-yorum-form textarea:focus { outline: none; border-color: #d4af37; }
    .spor-yorum-form textarea::placeholder { color: #475569; }
    .spor-yorum-form-row { display: flex; gap: 8px; align-items: center; margin-top: 8px; }
    .spor-yorum-form input[type="text"] { flex: 1; border: 1px solid #2a374a; border-radius: 8px; padding: 8px 10px; font-size: 0.82rem; color: #e2e8f0; background: #182230; font-family: inherit; transition: border-color 0.2s; }
    .spor-yorum-form input[type="text"]:focus { outline: none; border-color: #d4af37; }
    .spor-yorum-form input[type="text"]::placeholder { color: #475569; }
    .spor-yorum-submit { background: #d4af37; color: #fff; border: none; border-radius: 8px; padding: 8px 18px; font-size: 0.82rem; font-weight: 700; cursor: pointer; white-space: nowrap; transition: background 0.2s; }
    .spor-yorum-submit:hover { background: #b48811; }
    .spor-yorum-listesi { margin-top: 12px; }
    .spor-yorum-item { background: #0d1520; border: 1px solid #1e2d42; border-radius: 8px; padding: 10px 12px; margin-bottom: 8px; font-size: 0.83rem; color: #94a3b8; }
    .spor-yorum-item strong { color: #f1f5f9; }
    .spor-yorum-item span { font-size: 0.75rem; color: #475569; float: right; }

    /* Sosyal Paylaşım Butonları */
    .spor-share-bar { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 10px; }
    .spor-share-btn {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 6px 12px; border-radius: 8px; font-size: 0.78rem;
        font-weight: 700; cursor: pointer; border: none;
        text-decoration: none; transition: transform 0.15s, opacity 0.15s;
    }
    .spor-share-btn:hover { transform: translateY(-2px); opacity: 0.88; }
    .spor-share-btn.twitter  { background: #000; color: #fff; }
    .spor-share-btn.facebook { background: #1877f2; color: #fff; }
    .spor-share-btn.whatsapp { background: #25d366; color: #fff; }
    .spor-share-btn.link-copy { background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1; }

    /* Anket Bölümü */
    .spor-anket-kart {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border: 1px solid #334155; border-radius: 20px; padding: 30px;
        color: #fff;
    }
    .spor-anket-baslik { font-size: 1.1rem; font-weight: 800; color: #fff; margin-bottom: 6px; }
    .spor-anket-alt { font-size: 0.82rem; color: #94a3b8; margin-bottom: 20px; }
    .spor-anket-secenekler { display: flex; flex-direction: column; gap: 10px; }
    .spor-anket-secenek {
        background: #182230; border: 2px solid #2a374a; border-radius: 10px;
        padding: 12px 15px; cursor: pointer; transition: all 0.2s; position: relative; overflow: hidden;
    }
    .spor-anket-secenek:hover { border-color: #d4af37; }
    .spor-anket-secenek.voted { border-color: #d4af37; cursor: default; }
    .spor-anket-secenek-label { font-size: 0.88rem; font-weight: 600; color: #e2e8f0; display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 2; }
    .spor-anket-bar { position: absolute; left: 0; top: 0; height: 100%; background: rgba(212,175,55,0.22); border-radius: 8px; transition: width 0.6s cubic-bezier(.4,0,.2,1); }
    .spor-anket-pct { font-size: 0.8rem; color: #60a5fa; font-weight: 800; }
    .spor-anket-toplam { margin-top: 15px; font-size: 0.78rem; color: #64748b; text-align: right; }
    .spor-anket-sonuc-msg { margin-top: 16px; padding: 10px 14px; background: rgba(212,175,55,0.15); border: 1px solid rgba(212,175,55,0.3); border-radius: 8px; font-size: 0.85rem; color: #93c5fd; display: none; text-align: center; }
    .spor-anket-geri-btn {
        display: none;
        margin-top: 14px;
        width: 100%;
        padding: 9px 16px;
        background: transparent;
        border: 1.5px solid #334155;
        border-radius: 10px;
        color: #94a3b8;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        letter-spacing: 0.3px;
    }
    .spor-anket-geri-btn:hover {
        border-color: #d4af37;
        color: #93c5fd;
        background: rgba(212,175,55,0.08);
    }

    /* Başlık satırı */
    .spor-etkilesim-bolum-baslik { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; }
    .spor-etkilesim-bolum-baslik h3 { font-size: 1.3rem; font-weight: 800; color: #f1f5f9; margin: 0; }
    .spor-etkilesim-bolum-baslik .spor-etk-icon { width: 38px; height: 38px; background: #d4af37; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; color: #fff; }
    </style>

    <div class="spor-etkilesim-wrap">

        <!-- SOL: HABERLER + YORUM + PAYLAŞIM -->
        <div>
            <div class="spor-etkilesim-bolum-baslik">
                <div class="spor-etk-icon">📰</div>
                <h3>Spor Haberleri & Yorumlar</h3>
            </div>

            <?php foreach ($haberler as $haber): ?>
            <div class="spor-haber-kart" id="haber-<?php echo $haber['id']; ?>">
                <div class="spor-haber-kart-header">
                    <div class="spor-haber-ikon"><?php echo $haber['ikon']; ?></div>
                    <div>
                        <p class="spor-haber-baslik"><?php echo esc_html($haber['baslik']); ?></p>
                        <span class="spor-haber-tarih">📅 <?php echo esc_html($haber['tarih']); ?></span>
                    </div>
                </div>
                <p class="spor-haber-ozet"><?php echo esc_html($haber['ozet']); ?></p>

                <!-- Sosyal Paylaşım Butonları -->
                <div class="spor-share-bar">
                    <button class="spor-share-btn twitter" onclick="sporShare('twitter', <?php echo $haber['id']; ?>, this)" title="X (Twitter)'da Paylaş">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.746l7.73-8.835L1.254 2.25H8.08l4.253 5.622L18.244 2.25zM17.083 19.77h1.833L7.084 4.126H5.117z"/></svg>
                        X'te Paylaş
                    </button>
                    <button class="spor-share-btn facebook" onclick="sporShare('facebook', <?php echo $haber['id']; ?>, this)" title="Facebook'ta Paylaş">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        Facebook
                    </button>
                    <button class="spor-share-btn whatsapp" onclick="sporShare('whatsapp', <?php echo $haber['id']; ?>, this)" title="WhatsApp'ta Paylaş">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        WhatsApp
                    </button>
                    <button class="spor-share-btn link-copy" onclick="sporCopyLink(<?php echo $haber['id']; ?>, this)" title="Bağlantıyı Kopyala">
                        🔗 Kopyala
                    </button>
                </div>

                <!-- Yorum Formu -->
                <div style="margin-top: 14px;">
                    <div class="spor-yorum-form">
                        <textarea id="spor-yorum-text-<?php echo $haber['id']; ?>" placeholder="Bu haber hakkında düşüncelerinizi paylaşın..." rows="2"></textarea>
                        <div class="spor-yorum-form-row">
                            <input type="text" id="spor-yorum-ad-<?php echo $haber['id']; ?>" placeholder="Adınız (isteğe bağlı)" />
                            <button class="spor-yorum-submit" onclick="sporYorumEkle(<?php echo $haber['id']; ?>)">💬 Yorum Yap</button>
                        </div>
                    </div>
                    <div class="spor-yorum-listesi" id="spor-yorumlar-<?php echo $haber['id']; ?>">
                        <?php if ($haber['id'] == 1): ?>
                        <div class="spor-yorum-item"><strong>Ahmet K.</strong><span>23 Kas.</span><br>Harika haber, ilk gün denemeye geliyorum! 👏</div>
                        <div class="spor-yorum-item"><strong>Zeynep M.</strong><span>23 Kas.</span><br>Yeni salonun zemini nasıl, parke mi akrilik mi?</div>
                        <?php elseif ($haber['id'] == 2): ?>
                        <div class="spor-yorum-item"><strong>Fatma S.</strong><span>21 Kas.</span><br>Selin hoca mükemmel, yeni ekipmanlarla çok daha iyi olacak!</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- SAĞ: ANKET + SOSYAL MEDYA HESAPLARI -->
        <div>
            <!-- ANKET -->
            <div class="spor-etkilesim-bolum-baslik">
                <div class="spor-etk-icon" style="background:#10b981;">📊</div>
                <h3>Topluluk Anketi</h3>
            </div>

            <div class="spor-anket-kart">
                <p class="spor-anket-baslik">🏆 Kagan Spor'da en çok hangi aktiviteye katılıyorsunuz?</p>
                <p class="spor-anket-alt">Toplam <span id="spor-anket-toplam-sayi">247</span> oy kullanıldı. Siz de seçiminizi yapın!</p>

                <div class="spor-anket-secenekler" id="spor-anket-wrap">
                    <div class="spor-anket-secenek" onclick="sporAnketVer(this, 0)" data-oy="98">
                        <div class="spor-anket-bar" style="width:39.7%"></div>
                        <div class="spor-anket-secenek-label"><span>🏋️‍♂️ Bireysel PT Seansı</span><span class="spor-anket-pct">40%</span></div>
                    </div>
                    <div class="spor-anket-secenek" onclick="sporAnketVer(this, 1)" data-oy="64">
                        <div class="spor-anket-bar" style="width:25.9%"></div>
                        <div class="spor-anket-secenek-label"><span>🪤 Pilates & Reformer</span><span class="spor-anket-pct">26%</span></div>
                    </div>
                    <div class="spor-anket-secenek" onclick="sporAnketVer(this, 2)" data-oy="52">
                        <div class="spor-anket-bar" style="width:21.1%"></div>
                        <div class="spor-anket-secenek-label"><span>🏀 Basketbol / Voleybol</span><span class="spor-anket-pct">21%</span></div>
                    </div>
                    <div class="spor-anket-secenek" onclick="sporAnketVer(this, 3)" data-oy="33">
                        <div class="spor-anket-bar" style="width:13.4%"></div>
                        <div class="spor-anket-secenek-label"><span>🔥 CrossFit / HIIT</span><span class="spor-anket-pct">13%</span></div>
                    </div>
                </div>
                <p class="spor-anket-toplam">🗳️ Son güncelleme: 24 Kas. 2026</p>
                <div class="spor-anket-sonuc-msg" id="spor-anket-tesekkur">🎉 Oyunuz kaydedildi! Katılımınız için teşekkürler.</div>
                <button class="spor-anket-geri-btn" id="spor-anket-geri" onclick="sporAnketGeriAl()">↩ Seçimi Geri Al</button>
            </div>

            <!-- SOSYAL MEDYA HESAPLARI -->
            <div class="spor-etkilesim-bolum-baslik" style="margin-top: 30px;">
                <div class="spor-etk-icon" style="background:#8b5cf6;">🌐</div>
                <h3>Bizi Takip Edin</h3>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <a href="https://instagram.com" target="_blank" rel="noopener" id="spor-sosyal-instagram" style="display:flex;align-items:center;gap:10px;background:linear-gradient(135deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);border-radius:14px;padding:14px;color:#fff;text-decoration:none;transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="white"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    <div><div style="font-weight:800;font-size:0.88rem;">Instagram</div><div style="font-size:0.73rem;opacity:0.85;">@kaganspor</div></div>
                </a>
                <a href="https://facebook.com" target="_blank" rel="noopener" id="spor-sosyal-facebook" style="display:flex;align-items:center;gap:10px;background:#1877f2;border-radius:14px;padding:14px;color:#fff;text-decoration:none;transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="white"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    <div><div style="font-weight:800;font-size:0.88rem;">Facebook</div><div style="font-size:0.73rem;opacity:0.85;">Kagan Spor Kompleksi</div></div>
                </a>
                <a href="https://twitter.com" target="_blank" rel="noopener" id="spor-sosyal-twitter" style="display:flex;align-items:center;gap:10px;background:#000;border-radius:14px;padding:14px;color:#fff;text-decoration:none;transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="white"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.746l7.73-8.835L1.254 2.25H8.08l4.253 5.622L18.244 2.25zM17.083 19.77h1.833L7.084 4.126H5.117z"/></svg>
                    <div><div style="font-weight:800;font-size:0.88rem;">X (Twitter)</div><div style="font-size:0.73rem;opacity:0.85;">@KaganSpor</div></div>
                </a>
                <a href="https://youtube.com" target="_blank" rel="noopener" id="spor-sosyal-youtube" style="display:flex;align-items:center;gap:10px;background:#ff0000;border-radius:14px;padding:14px;color:#fff;text-decoration:none;transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="white"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    <div><div style="font-weight:800;font-size:0.88rem;">YouTube</div><div style="font-size:0.73rem;opacity:0.85;">Kagan Spor TV</div></div>
                </a>
            </div>
        </div>
    </div>

    <script>
    // ---- YORUM EKLEME ----
    function sporYorumEkle(haberId) {
        var textarea = document.getElementById('spor-yorum-text-' + haberId);
        var adInput  = document.getElementById('spor-yorum-ad-' + haberId);
        var yorumListesi = document.getElementById('spor-yorumlar-' + haberId);
        var yorumMetni = textarea.value.trim();
        var ad = adInput.value.trim() || 'Misafir';
        if (!yorumMetni) { textarea.style.borderColor = '#ef4444'; setTimeout(function(){textarea.style.borderColor='';}, 1500); return; }
        var item = document.createElement('div');
        item.className = 'spor-yorum-item';
        item.style.opacity = '0'; item.style.transition = 'opacity 0.3s';
        var now = new Date();
        var aylar = ['Oca','Şub','Mar','Nis','May','Haz','Tem','Ağu','Eyl','Eki','Kas','Ara'];
        var tarih = now.getDate() + ' ' + aylar[now.getMonth()] + '.';
        item.innerHTML = '<strong>' + ad + '</strong><span>' + tarih + '</span><br>' + yorumMetni.replace(/</g,'&lt;').replace(/>/g,'&gt;');
        yorumListesi.prepend(item);
        setTimeout(function(){item.style.opacity='1';}, 10);
        textarea.value = ''; adInput.value = '';
    }

    // ---- SOSYAL MEDYA PAYLAŞIM ----
    function sporShare(platform, haberId, btn) {
        var pageUrl = encodeURIComponent(window.location.href + '#haber-' + haberId);
        var title = encodeURIComponent('Kagan Spor Kompleksi - Spor Haberleri');
        var url = '';
        if (platform === 'twitter')  url = 'https://twitter.com/intent/tweet?url=' + pageUrl + '&text=' + title + '&via=KaganSpor';
        if (platform === 'facebook') url = 'https://www.facebook.com/sharer/sharer.php?u=' + pageUrl;
        if (platform === 'whatsapp') url = 'https://wa.me/?text=' + title + '%20' + pageUrl;
        window.open(url, '_blank', 'width=600,height=450,noopener');
        var origText = btn.innerHTML;
        btn.textContent = '✓ Paylaşıldı!';
        setTimeout(function(){ btn.innerHTML = origText; }, 2500);
    }

    function sporCopyLink(haberId, btn) {
        var url = window.location.href + '#haber-' + haberId;
        var origText = btn.innerHTML;
        if (navigator.clipboard) {
            navigator.clipboard.writeText(url).then(function() {
                btn.textContent = '✓ Kopyalandı!';
                setTimeout(function(){ btn.innerHTML = origText; }, 2000);
            });
        } else {
            btn.textContent = '✓ Kopyalandı!';
            setTimeout(function(){ btn.innerHTML = origText; }, 2000);
        }
    }

    // ---- ANKET ----
    (function() {
        var anketWrap = document.getElementById('spor-anket-wrap');
        if (!anketWrap) return;
        var voted = localStorage.getItem('spor_anket_voted');
        if (voted !== null) {
            var kayitliOylar = JSON.parse(localStorage.getItem('spor_anket_oylar') || '[]');
            if (kayitliOylar.length > 0) sporRenderAnket(kayitliOylar, true);
            var tesekkurEl = document.getElementById('spor-anket-tesekkur');
            var geriBtn    = document.getElementById('spor-anket-geri');
            if (tesekkurEl) tesekkurEl.style.display = 'block';
            if (geriBtn)    geriBtn.style.display = 'block';
        }
    })();

    function sporAnketVer(el, idx) {
        if (el.classList.contains('voted')) return;
        var anketWrap = document.getElementById('spor-anket-wrap');
        var tesekkurEl = document.getElementById('spor-anket-tesekkur');
        var geriBtn    = document.getElementById('spor-anket-geri');
        var secenekler = anketWrap.querySelectorAll('.spor-anket-secenek');
        var oylar = [];
        secenekler.forEach(function(s){ oylar.push(parseInt(s.getAttribute('data-oy')) || 0); });
        localStorage.setItem('spor_anket_secim_idx', idx);
        oylar[idx]++;
        localStorage.setItem('spor_anket_voted', '1');
        localStorage.setItem('spor_anket_oylar', JSON.stringify(oylar));
        sporRenderAnket(oylar, true);
        tesekkurEl.style.display = 'block';
        if (geriBtn) geriBtn.style.display = 'block';
    }

    function sporAnketGeriAl() {
        var anketWrap  = document.getElementById('spor-anket-wrap');
        var tesekkurEl = document.getElementById('spor-anket-tesekkur');
        var geriBtn    = document.getElementById('spor-anket-geri');
        var toplamEl   = document.getElementById('spor-anket-toplam-sayi');
        if (!anketWrap) return;

        var kayitliOylar = JSON.parse(localStorage.getItem('spor_anket_oylar') || '[]');
        var secimIdx     = parseInt(localStorage.getItem('spor_anket_secim_idx') ?? '-1');

        // Verilen oyu geri çıkar
        if (secimIdx >= 0 && kayitliOylar[secimIdx] !== undefined) {
            kayitliOylar[secimIdx] = Math.max(0, kayitliOylar[secimIdx] - 1);
        }

        // localStorage temizle
        localStorage.removeItem('spor_anket_voted');
        localStorage.removeItem('spor_anket_oylar');
        localStorage.removeItem('spor_anket_secim_idx');

        // Toplam sayıyı güncelle
        var toplam = kayitliOylar.reduce(function(a,b){return a+b;}, 0);
        if (toplamEl) toplamEl.textContent = toplam;

        // Seçenekleri orijinal verilerle yeniden çiz ve aktif et
        var secenekler = anketWrap.querySelectorAll('.spor-anket-secenek');
        secenekler.forEach(function(s, i) {
            var pct = toplam > 0 ? Math.round((kayitliOylar[i] / toplam) * 100) : 0;
            s.querySelector('.spor-anket-bar').style.width = pct + '%';
            s.querySelector('.spor-anket-pct').textContent = pct + '%';
            s.setAttribute('data-oy', kayitliOylar[i]);
            s.classList.remove('voted');
            s.onclick = function() { sporAnketVer(this, i); };
        });

        // UI gizle
        if (tesekkurEl) tesekkurEl.style.display = 'none';
        if (geriBtn)    geriBtn.style.display = 'none';
    }

    function sporRenderAnket(oylar, disable) {
        var anketWrap = document.getElementById('spor-anket-wrap');
        var toplamEl = document.getElementById('spor-anket-toplam-sayi');
        if (!anketWrap) return;
        var secenekler = anketWrap.querySelectorAll('.spor-anket-secenek');
        var toplam = oylar.reduce(function(a,b){return a+b;}, 0);
        if (toplamEl) toplamEl.textContent = toplam;
        secenekler.forEach(function(s, i) {
            var pct = toplam > 0 ? Math.round((oylar[i]/toplam)*100) : 0;
            s.querySelector('.spor-anket-bar').style.width = pct + '%';
            s.querySelector('.spor-anket-pct').textContent = pct + '%';
            s.setAttribute('data-oy', oylar[i]);
            if (disable) { s.classList.add('voted'); s.onclick = null; }
        });
    }
    </script>
    <?php
    return ob_get_clean();
}



// ============================================================
// 10. [spor_canli_veri] - Salon İçi Canlı Doluluk & Yoğunluk
// ============================================================
add_shortcode('spor_canli_veri', 'spor_render_canli_veri');
function spor_render_canli_veri() {
    // Saatlik yoğunluk verileri (0-100 arası doluluk yüzdesi)
    $yogunluk = array(
        '06' => array('pct'=>12,  'etiket'=>'Sakin',      'renk'=>'#10b981', 'bg'=>'rgba(16,185,129,0.15)'),
        '07' => array('pct'=>28,  'etiket'=>'Az Yoğun',   'renk'=>'#34d399', 'bg'=>'rgba(52,211,153,0.15)'),
        '08' => array('pct'=>45,  'etiket'=>'Orta',       'renk'=>'#fbbf24', 'bg'=>'rgba(251,191,36,0.15)'),
        '09' => array('pct'=>38,  'etiket'=>'Az Yoğun',   'renk'=>'#34d399', 'bg'=>'rgba(52,211,153,0.15)'),
        '10' => array('pct'=>22,  'etiket'=>'Sakin',      'renk'=>'#10b981', 'bg'=>'rgba(16,185,129,0.15)'),
        '11' => array('pct'=>30,  'etiket'=>'Az Yoğun',   'renk'=>'#34d399', 'bg'=>'rgba(52,211,153,0.15)'),
        '12' => array('pct'=>55,  'etiket'=>'Orta',       'renk'=>'#fbbf24', 'bg'=>'rgba(251,191,36,0.15)'),
        '13' => array('pct'=>42,  'etiket'=>'Orta',       'renk'=>'#fbbf24', 'bg'=>'rgba(251,191,36,0.15)'),
        '14' => array('pct'=>35,  'etiket'=>'Az Yoğun',   'renk'=>'#34d399', 'bg'=>'rgba(52,211,153,0.15)'),
        '15' => array('pct'=>48,  'etiket'=>'Orta',       'renk'=>'#fbbf24', 'bg'=>'rgba(251,191,36,0.15)'),
        '16' => array('pct'=>65,  'etiket'=>'Yoğun',      'renk'=>'#0ea5e9', 'bg'=>'rgba(14, 165, 233,0.15)'),
        '17' => array('pct'=>82,  'etiket'=>'Çok Yoğun',  'renk'=>'#ef4444', 'bg'=>'rgba(239,68,68,0.15)'),
        '18' => array('pct'=>95,  'etiket'=>'Çok Yoğun',  'renk'=>'#dc2626', 'bg'=>'rgba(220,38,38,0.2)'),
        '19' => array('pct'=>88,  'etiket'=>'Çok Yoğun',  'renk'=>'#dc2626', 'bg'=>'rgba(220,38,38,0.2)'),
        '20' => array('pct'=>75,  'etiket'=>'Yoğun',      'renk'=>'#ef4444', 'bg'=>'rgba(239,68,68,0.15)'),
        '21' => array('pct'=>55,  'etiket'=>'Orta',       'renk'=>'#fbbf24', 'bg'=>'rgba(251,191,36,0.15)'),
        '22' => array('pct'=>30,  'etiket'=>'Az Yoğun',   'renk'=>'#34d399', 'bg'=>'rgba(52,211,153,0.15)'),
    );

    $tz = new DateTimeZone('Europe/Istanbul');
    $now = new DateTime('now', $tz);
    $saat_su_an = intval($now->format('H'));
    $mevcut_saat_key = str_pad($saat_su_an, 2, '0', STR_PAD_LEFT);
    $mevcut = isset($yogunluk[$mevcut_saat_key])
        ? $yogunluk[$mevcut_saat_key]
        : array('pct'=>15,'etiket'=>'Sakin','renk'=>'#10b981','bg'=>'rgba(16,185,129,0.15)');

    // Şu anki tahmini kişi sayısı (maks 150 kişi kapasitesi)
    $kapsite = 150;
    $tahmini_kisi = round($kapsite * $mevcut['pct'] / 100);

    ob_start();
    ?>
    <style>
    /* ===== CANLI VERİ STİLLERİ ===== */
    .spor-cv-wrap {
        display: grid;
        grid-template-columns: 1fr 1.6fr;
        gap: 28px;
        align-items: start;
    }
    @media(max-width:900px) { .spor-cv-wrap { grid-template-columns: 1fr; } }

    /* Sol: Anlık kart */
    .spor-cv-anlik {
        background: linear-gradient(135deg, #0f172a 0%, #1a2540 100%);
        border: 1px solid #334155;
        border-radius: 24px;
        padding: 32px 28px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .spor-cv-anlik::before {
        content: '';
        position: absolute; top: -40px; right: -40px;
        width: 150px; height: 150px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(212, 175, 55,0.15) 0%, transparent 70%);
    }
    .spor-cv-pulse-ring {
        width: 160px; height: 160px;
        border-radius: 50%;
        background: conic-gradient(var(--cv-renk, #10b981) 0% var(--cv-pct, 15%), #1e293b var(--cv-pct, 15%) 100%);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 20px;
        position: relative;
        box-shadow: 0 0 40px var(--cv-glow, rgba(16,185,129,0.3));
        animation: sporCvPulse 2s ease-in-out infinite;
    }
    @keyframes sporCvPulse {
        0%,100% { box-shadow: 0 0 30px var(--cv-glow, rgba(16,185,129,0.3)); }
        50%      { box-shadow: 0 0 55px var(--cv-glow, rgba(16,185,129,0.5)); }
    }
    .spor-cv-pulse-ic {
        width: 118px; height: 118px;
        background: #0f172a;
        border-radius: 50%;
        display: flex; flex-direction: column; align-items: center; justify-content: center;
    }
    .spor-cv-sayi { font-size: 2.8rem; font-weight: 900; color: #fff; line-height: 1; }
    .spor-cv-sayi-alt { font-size: 0.72rem; color: #64748b; margin-top: 2px; }
    .spor-cv-etiket {
        display: inline-block;
        padding: 6px 18px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 800;
        letter-spacing: 0.5px;
        margin-bottom: 14px;
    }
    .spor-cv-meta { font-size: 0.78rem; color: #94a3b8; margin-top: 6px; }
    .spor-cv-guncelleme {
        font-size: 0.72rem; color: #475569;
        margin-top: 14px;
        display: flex; align-items: center; justify-content: center; gap: 6px;
    }
    .spor-cv-dot {
        width: 8px; height: 8px; border-radius: 50%;
        background: #10b981;
        display: inline-block;
        animation: sporCvBlink 1s step-start infinite;
    }
    @keyframes sporCvBlink { 0%,100%{opacity:1;} 50%{opacity:0;} }

    /* Sağ: Isı Haritası */
    .spor-cv-harita {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 28px;
    }
    .spor-cv-harita-baslik {
        display: flex; justify-content: space-between; align-items: center;
        margin-bottom: 20px;
    }
    .spor-cv-harita-baslik h4 { font-size: 1.1rem; font-weight: 800; color: #1e293b; margin: 0; }
    .spor-cv-harita-baslik span { font-size: 0.75rem; color: #94a3b8; }
    .spor-cv-satirlar { display: flex; flex-direction: column; gap: 7px; }
    .spor-cv-satir {
        display: grid;
        grid-template-columns: 52px 1fr 70px;
        align-items: center;
        gap: 10px;
        padding: 6px 10px;
        border-radius: 8px;
        transition: background 0.2s;
    }
    .spor-cv-satir:hover { background: #f8fafc; }
    .spor-cv-satir.aktif-saat {
        background: rgba(212, 175, 55,0.07);
        border: 1px solid rgba(212, 175, 55,0.2);
    }
    .spor-cv-saat-etiket { font-size: 0.8rem; font-weight: 700; color: #334155; }
    .spor-cv-bar-wrap { background: #f1f5f9; border-radius: 6px; height: 14px; overflow: hidden; }
    .spor-cv-bar-ic {
        height: 100%; border-radius: 6px;
        transition: width 0.8s cubic-bezier(.4,0,.2,1);
    }
    .spor-cv-durum-pill {
        font-size: 0.7rem; font-weight: 800;
        padding: 2px 8px; border-radius: 10px;
        text-align: center; white-space: nowrap;
    }
    .spor-cv-aktif-ok {
        font-size: 0.7rem; color: #d4af37; font-weight: 800;
        animation: sporCvOk 0.8s ease-in-out infinite alternate;
    }
    @keyframes sporCvOk { from{opacity:0.5;} to{opacity:1;} }

    /* Legand */
    .spor-cv-legand {
        display: flex; gap: 14px; flex-wrap: wrap;
        margin-top: 18px; padding-top: 14px;
        border-top: 1px solid #f1f5f9;
        font-size: 0.72rem; color: #64748b;
    }
    .spor-cv-legand-item { display: flex; align-items: center; gap: 5px; }
    .spor-cv-legand-dot { width: 10px; height: 10px; border-radius: 3px; }
    </style>

    <div class="spor-cv-wrap">

        <!-- SOL: Anlık Doluluk -->
        <div class="spor-cv-anlik" style="
            --cv-renk: <?php echo $mevcut['renk']; ?>;
            --cv-pct: <?php echo $mevcut['pct']; ?>%;
            --cv-glow: <?php echo str_replace('rgba(','rgba(', $mevcut['bg']); ?>;
        ">
            <div style="font-size:0.78rem; font-weight:700; color:#94a3b8; text-transform:uppercase; letter-spacing:1px; margin-bottom:16px;">
                📡 Şu An Salonumuzda
            </div>

            <div class="spor-cv-pulse-ring">
                <div class="spor-cv-pulse-ic">
                    <div class="spor-cv-sayi" id="sporCvSayi"><?php echo $tahmini_kisi; ?></div>
                    <div class="spor-cv-sayi-alt">kişi</div>
                </div>
            </div>

            <div class="spor-cv-etiket" style="background:<?php echo $mevcut['bg']; ?>; color:<?php echo $mevcut['renk']; ?>;">
                <?php
                $ikon_map = array('Sakin'=>'🟢','Az Yoğun'=>'🟡','Orta'=>'🟠','Yoğun'=>'🔴','Çok Yoğun'=>'🔴');
                echo ($ikon_map[$mevcut['etiket']] ?? '⚪') . ' ' . $mevcut['etiket'];
                ?>
            </div>

            <div class="spor-cv-meta">
                Kapasite: <strong style="color:#fff;"><?php echo $kapsite; ?> kişi</strong> &nbsp;|&nbsp;
                Doluluk: <strong style="color:<?php echo $mevcut['renk']; ?>"><?php echo $mevcut['pct']; ?>%</strong>
            </div>

            <div class="spor-cv-meta" style="margin-top:10px;">
                🕐 Saat: <strong style="color:#fff;"><?php echo $now->format('H:i'); ?></strong>
            </div>

            <div class="spor-cv-guncelleme">
                <span class="spor-cv-dot"></span>
                Canlı &nbsp;|&nbsp; Otomatik güncelleme: <span id="sporCvSure">30</span>sn
            </div>
        </div>

        <!-- SAĞ: Saatlik Yoğunluk Isı Haritası -->
        <div class="spor-cv-harita">
            <div class="spor-cv-harita-baslik">
                <h4>🌡️ Günlük Yoğunluk Haritası</h4>
                <span>Bugün • <?php echo $now->format('d.m.Y'); ?></span>
            </div>

            <div class="spor-cv-satirlar">
                <?php foreach ($yogunluk as $saat => $veri):
                    $saat_int = intval($saat);
                    $aktif = ($saat_int === $saat_su_an);
                    $saat_label = $saat . ':00–' . str_pad($saat_int+1, 2, '0', STR_PAD_LEFT) . ':00';
                ?>
                <div class="spor-cv-satir <?php echo $aktif ? 'aktif-saat' : ''; ?>">
                    <div class="spor-cv-saat-etiket">
                        <?php if ($aktif): ?>
                            <span class="spor-cv-aktif-ok">▶</span>
                        <?php endif; ?>
                        <?php echo $saat; ?>:00
                    </div>
                    <div class="spor-cv-bar-wrap">
                        <div class="spor-cv-bar-ic"
                             style="width:<?php echo $veri['pct']; ?>%; background:<?php echo $veri['renk']; ?>;"
                        ></div>
                    </div>
                    <div class="spor-cv-durum-pill"
                         style="background:<?php echo $veri['bg']; ?>; color:<?php echo $veri['renk']; ?>;">
                        <?php echo $veri['etiket']; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Legand -->
            <div class="spor-cv-legand">
                <div class="spor-cv-legand-item"><div class="spor-cv-legand-dot" style="background:#10b981;"></div> Sakin (0-30%)</div>
                <div class="spor-cv-legand-item"><div class="spor-cv-legand-dot" style="background:#fbbf24;"></div> Orta (30-60%)</div>
                <div class="spor-cv-legand-item"><div class="spor-cv-legand-dot" style="background:#0ea5e9;"></div> Yoğun (60-80%)</div>
                <div class="spor-cv-legand-item"><div class="spor-cv-legand-dot" style="background:#dc2626;"></div> Çok Yoğun (80%+)</div>
            </div>
        </div>
    </div>

    <script>
    // Geri sayım ve otomatik sayı titreşimi
    (function() {
        var sure = 30;
        var sureEl = document.getElementById('sporCvSure');
        var sayiEl = document.getElementById('sporCvSayi');
        if (!sureEl || !sayiEl) return;

        var temelSayi = <?php echo $tahmini_kisi; ?>;

        // Her 3 saniyede ufak titreşim
        setInterval(function() {
            var delta = Math.floor(Math.random() * 7) - 3; // -3 ile +3 arası
            var yeni = Math.max(0, Math.min(<?php echo $kapsite; ?>, temelSayi + delta));
            sayiEl.textContent = yeni;
            sayiEl.style.transform = 'scale(1.08)';
            setTimeout(function(){ sayiEl.style.transform = 'scale(1)'; sayiEl.style.transition = 'transform 0.3s'; }, 200);
        }, 3000);

        // 30 sn geri sayım
        setInterval(function() {
            sure--;
            if (sure <= 0) sure = 30;
            if (sureEl) sureEl.textContent = sure;
        }, 1000);
    })();
    </script>
    <?php
    return ob_get_clean();
}



// 12. [spor_bmi_hesaplama] (Vücut Kitle İndeksi Hesaplama)
add_shortcode('spor_bmi_hesaplama', 'spor_render_bmi_calculator');
function spor_render_bmi_calculator() {
    ob_start();
    ?>
    <div class="spor-form-card" style="max-width:960px; margin:0 auto;">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <h3 class="spor-sub-title" style="font-weight:800; font-size:1.35rem; margin-bottom:18px;" data-tr="📏 Ölçümlerinizi Girin" data-en="📏 Enter Your Measurements">📏 Ölçümlerinizi Girin</h3>
                <form id="sporBmiForm" onsubmit="return false;">
                    <div class="row g-3">
                        <div class="col-sm-6 spor-form-group">
                            <label for="spor_bmi_height" data-tr="Boy (cm) *" data-en="Height (cm) *">Boy (cm) *</label>
                            <input type="number" id="spor_bmi_height" class="spor-form-control" min="100" max="240" step="1" value="175" required />
                        </div>
                        <div class="col-sm-6 spor-form-group">
                            <label for="spor_bmi_weight" data-tr="Kilo (kg) *" data-en="Weight (kg) *">Kilo (kg) *</label>
                            <input type="number" id="spor_bmi_weight" class="spor-form-control" min="30" max="250" step="0.1" value="72" required />
                        </div>
                        <div class="col-sm-6 spor-form-group">
                            <label for="spor_bmi_age" data-tr="Yaş" data-en="Age">Yaş</label>
                            <input type="number" id="spor_bmi_age" class="spor-form-control" min="12" max="99" value="25" />
                        </div>
                        <div class="col-sm-6 spor-form-group">
                            <label for="spor_bmi_gender" data-tr="Cinsiyet" data-en="Gender">Cinsiyet</label>
                            <select id="spor_bmi_gender" class="spor-form-control">
                                <option value="male">Erkek</option>
                                <option value="female">Kadın</option>
                            </select>
                        </div>
                    </div>
                    <button type="button" id="sporBmiCalcBtn" class="btn-spor-primary w-100 mt-3" style="padding:13px; font-size:1rem;" data-tr="🧮 BMI Hesapla" data-en="🧮 Calculate BMI">🧮 BMI Hesapla</button>
                </form>
            </div>

            <div class="col-lg-6">
                <div class="spor-bmi-result-box">
                    <div class="spor-bmi-top">
                        <div>
                            <div class="spor-bmi-label" data-tr="VÜCUT KİTLE İNDEKSİNİZ" data-en="YOUR BODY MASS INDEX">VÜCUT KİTLE İNDEKSİNİZ</div>
                            <div id="sporBmiScore" class="spor-bmi-score">23.5</div>
                        </div>
                        <span id="sporBmiBadge" class="spor-bmi-badge" style="background:rgba(16,185,129,0.18); color:#10b981; border:1px solid #10b981;">Normal Kilo</span>
                    </div>

                    <!-- BMI Görsel Ölçek Çubuğu -->
                    <div class="spor-bmi-scale-wrap">
                        <div class="spor-bmi-scale-bar">
                            <div style="width:22%; background:#38bdf8;"></div>
                            <div style="width:28%; background:#10b981;"></div>
                            <div style="width:22%; background:#f59e0b;"></div>
                            <div style="width:28%; background:#ef4444;"></div>
                        </div>
                        <div id="sporBmiMarker" class="spor-bmi-marker" style="left:41%;"></div>
                        <div class="spor-bmi-scale-labels">
                            <span>&lt;18.5</span>
                            <span>18.5–24.9</span>
                            <span>25–29.9</span>
                            <span>30+</span>
                        </div>
                    </div>

                    <div class="spor-bmi-ideal-box">
                        <div class="spor-bmi-ideal-row">
                            <span data-tr="İdeal Kilo Aralığınız:" data-en="Your Ideal Weight Range:">İdeal Kilo Aralığınız:</span>
                            <strong id="sporBmiIdealRange">56.7 – 76.3 kg</strong>
                        </div>
                        <p id="sporBmiAdvice" class="spor-bmi-advice">Harika! Sağlıklı kilo aralığındasınız. Formunuzu korumak ve kas tonusunuzu artırmak için Fonksiyonel Fitness veya Pilates programlarımızı inceleyebilirsiniz.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    (function() {
        var heightEl = document.getElementById('spor_bmi_height');
        var weightEl = document.getElementById('spor_bmi_weight');
        var btnEl    = document.getElementById('sporBmiCalcBtn');
        var scoreEl  = document.getElementById('sporBmiScore');
        var badgeEl  = document.getElementById('sporBmiBadge');
        var markerEl = document.getElementById('sporBmiMarker');
        var idealEl  = document.getElementById('sporBmiIdealRange');
        var adviceEl = document.getElementById('sporBmiAdvice');

        function calcBMI() {
            if (!heightEl || !weightEl || !scoreEl) return;
            var h = parseFloat(heightEl.value);
            var w = parseFloat(weightEl.value);
            if (!h || h < 100 || h > 250 || !w || w < 25 || w > 300) return;

            var hm  = h / 100;
            var bmi = w / (hm * hm);
            var rounded = bmi.toFixed(1);
            scoreEl.textContent = rounded;

            var minIdeal = (18.5 * hm * hm).toFixed(1);
            var maxIdeal = (24.9 * hm * hm).toFixed(1);
            if (idealEl) idealEl.textContent = minIdeal + ' – ' + maxIdeal + ' kg';

            var isEn = (localStorage.getItem('spor_dil') === 'en');
            var catText, color, bg, advice, pct;

            if (bmi < 18.5) {
                catText = isEn ? 'Underweight' : 'Zayıf';
                color   = '#38bdf8';
                bg      = 'rgba(56,189,248,0.16)';
                advice  = isEn
                    ? 'You are below the ideal weight range. Strength training and nutrition coaching can help build healthy muscle mass.'
                    : 'İdeal kilo aralığının altındasınız. Sağlıklı kas kütlesi kazanımı için Bireysel PT ve Beslenme Koçluğu programlarımızı öneririz.';
                pct = Math.max(4, Math.min(21, (bmi / 18.5) * 22));
            } else if (bmi < 25) {
                catText = isEn ? 'Normal Weight' : 'Normal Kilo';
                color   = '#10b981';
                bg      = 'rgba(16,185,129,0.16)';
                advice  = isEn
                    ? 'Great! You are in the healthy weight range. Functional Fitness or Reformer Pilates will help maintain form and boost performance.'
                    : 'Harika! Sağlıklı kilo aralığındasınız. Formunuzu korumak ve performansınızı artırmak için Fonksiyonel Fitness veya Pilates programlarımızı inceleyebilirsiniz.';
                pct = 22 + ((bmi - 18.5) / 6.5) * 28;
            } else if (bmi < 30) {
                catText = isEn ? 'Overweight' : 'Fazla Kilolu';
                color   = '#f59e0b';
                bg      = 'rgba(245,158,11,0.16)';
                advice  = isEn
                    ? 'Slightly above ideal weight. High-tempo HIIT, Spinning and guided PT cardio programs can deliver fast results.'
                    : 'İdeal kilonun biraz üzerindesiniz. Yüksek tempolu HIIT, Spinning ve PT eşliğinde yağ yakımı programlarıyla kısa sürede hedefinize ulaşabilirsiniz.';
                pct = 50 + ((bmi - 25) / 5) * 22;
            } else {
                catText = isEn ? 'Obesity' : 'Obezite';
                color   = '#ef4444';
                bg      = 'rgba(239,68,68,0.16)';
                advice  = isEn
                    ? 'We recommend starting safely with our certified PT coaches and dietitian-guided low-impact conditioning program.'
                    : 'Sağlıklı ve güvenli bir başlangıç için uzman PT eğitmenlerimiz ve diyetisyen destekli kişiye özel programlarımızla yanınızdayız.';
                pct = Math.min(96, 72 + ((bmi - 30) / 10) * 24);
            }

            if (badgeEl) {
                badgeEl.textContent = catText;
                badgeEl.style.color = color;
                badgeEl.style.background = bg;
                badgeEl.style.borderColor = color;
            }
            scoreEl.style.color = color;
            if (markerEl) markerEl.style.left = pct.toFixed(1) + '%';
            if (adviceEl) adviceEl.textContent = advice;
        }

        if (btnEl) btnEl.addEventListener('click', calcBMI);
        if (heightEl) heightEl.addEventListener('input', calcBMI);
        if (weightEl) weightEl.addEventListener('input', calcBMI);
        calcBMI();
    })();
    </script>
    <?php
    return ob_get_clean();
}

// WordPress Uyumlu Giriş / Kayıt Modalı (wp_footer)
add_action('wp_footer', 'spor_render_auth_modal');
function spor_render_auth_modal() {
    if (is_user_logged_in()) {
        return;
    }
    $auth_nonce = wp_create_nonce('spor_auth_nonce');
    $ajax_url   = admin_url('admin-ajax.php');
    ?>
    <div id="sporAuthModal" role="dialog" aria-modal="true" aria-labelledby="sporAuthModalTitle">
        <div class="spor-auth-modal-card">
            <button type="button" id="sporAuthCloseBtn" class="spor-auth-modal-close" aria-label="Kapat">&times;</button>

            <div class="text-center mb-3">
                <span class="spor-title-badge" data-tr="ÜYE &amp; YÖNETİCİ HESABI" data-en="MEMBER &amp; ADMIN ACCOUNT">ÜYE &amp; YÖNETİCİ HESABI</span>
                <h3 id="sporAuthModalTitle" class="spor-sub-title" style="font-weight:800; font-size:1.4rem; margin:4px 0 0;" data-tr="Kagan Spor Hesabınız" data-en="Your Kagan Sports Account">Kagan Spor Hesabınız</h3>
            </div>

            <div class="spor-auth-modal-tabs">
                <button type="button" class="spor-auth-tab-btn active" id="sporAuthTabLogin" onclick="sporSwitchAuthTab('login')" data-tr="Giriş Yap" data-en="Login">Giriş Yap</button>
                <button type="button" class="spor-auth-tab-btn" id="sporAuthTabRegister" onclick="sporSwitchAuthTab('register')" data-tr="Kayıt Ol" data-en="Register">Kayıt Ol</button>
            </div>

            <!-- GİRİŞ FORMU -->
            <form id="sporAuthLoginForm">
                <div class="spor-form-group mb-3">
                    <label for="spor_login_user" data-tr="Kullanıcı Adı veya E-posta *" data-en="Username or Email *">Kullanıcı Adı veya E-posta *</label>
                    <input type="text" id="spor_login_user" name="user_login" class="spor-form-control" placeholder="Kagan veya e-posta" required />
                </div>
                <div class="spor-form-group mb-3">
                    <label for="spor_login_pass" data-tr="Şifre *" data-en="Password *">Şifre *</label>
                    <input type="password" id="spor_login_pass" name="user_pass" class="spor-form-control" placeholder="••••••••" required />
                </div>
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; font-size:0.83rem;">
                    <label style="display:flex; align-items:center; gap:6px; cursor:pointer; margin:0;">
                        <input type="checkbox" name="remember" value="1" checked style="accent-color:#d4af37;" />
                        <span data-tr="Beni hatırla" data-en="Remember me">Beni hatırla</span>
                    </label>
                    <a href="<?php echo esc_url(wp_lostpassword_url()); ?>" style="color:#d4af37; font-weight:700; text-decoration:none;" data-tr="Şifremi unuttum" data-en="Forgot password?">Şifremi unuttum</a>
                </div>
                <button type="submit" id="sporAuthLoginSubmit" class="btn-spor-primary w-100" style="padding:12px; font-size:0.98rem;" data-tr="Giriş Yap" data-en="Sign In">Giriş Yap</button>
                <div id="sporAuthLoginMsg" style="margin-top:12px;"></div>
            </form>

            <!-- KAYIT FORMU -->
            <form id="sporAuthRegisterForm" style="display:none;">
                <div class="spor-form-group mb-2">
                    <label for="spor_reg_fullname" data-tr="Adınız Soyadınız *" data-en="Full Name *">Adınız Soyadınız *</label>
                    <input type="text" id="spor_reg_fullname" name="full_name" class="spor-form-control" placeholder="Ad Soyad" required />
                </div>
                <div class="spor-form-group mb-2">
                    <label for="spor_reg_user" data-tr="Kullanıcı Adı *" data-en="Username *">Kullanıcı Adı *</label>
                    <input type="text" id="spor_reg_user" name="user_login" class="spor-form-control" placeholder="kullaniciadi" required />
                </div>
                <div class="spor-form-group mb-2">
                    <label for="spor_reg_email" data-tr="E-posta Adresi *" data-en="Email Address *">E-posta Adresi *</label>
                    <input type="email" id="spor_reg_email" name="user_email" class="spor-form-control" placeholder="ornek@eposta.com" required />
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6 spor-form-group">
                        <label for="spor_reg_pass" data-tr="Şifre *" data-en="Password *">Şifre *</label>
                        <input type="password" id="spor_reg_pass" name="user_pass" class="spor-form-control" minlength="6" placeholder="En az 6 karakter" required />
                    </div>
                    <div class="col-6 spor-form-group">
                        <label for="spor_reg_pass2" data-tr="Şifre Tekrar *" data-en="Confirm Password *">Şifre Tekrar *</label>
                        <input type="password" id="spor_reg_pass2" name="user_pass_confirm" class="spor-form-control" minlength="6" placeholder="Tekrar" required />
                    </div>
                </div>
                <button type="submit" id="sporAuthRegSubmit" class="btn-spor-primary w-100" style="padding:12px; font-size:0.98rem;" data-tr="Kayıt Ol ve Giriş Yap" data-en="Register &amp; Sign In">Kayıt Ol ve Giriş Yap</button>
                <div id="sporAuthRegMsg" style="margin-top:12px;"></div>
            </form>
        </div>
    </div>

    <script>
    (function() {
        var modal     = document.getElementById('sporAuthModal');
        var closeBtn  = document.getElementById('sporAuthCloseBtn');
        var loginForm = document.getElementById('sporAuthLoginForm');
        var regForm   = document.getElementById('sporAuthRegisterForm');
        var tabLogin  = document.getElementById('sporAuthTabLogin');
        var tabReg    = document.getElementById('sporAuthTabRegister');
        var ajaxUrl   = <?php echo wp_json_encode($ajax_url); ?>;
        var authNonce = <?php echo wp_json_encode($auth_nonce); ?>;

        window.sporSwitchAuthTab = function(tab) {
            if (!loginForm || !regForm) return;
            if (tab === 'register') {
                loginForm.style.display = 'none';
                regForm.style.display   = 'block';
                if (tabLogin) tabLogin.classList.remove('active');
                if (tabReg)   tabReg.classList.add('active');
            } else {
                regForm.style.display   = 'none';
                loginForm.style.display = 'block';
                if (tabReg)   tabReg.classList.remove('active');
                if (tabLogin) tabLogin.classList.add('active');
            }
        };

        window.sporOpenAuthModal = function(tab) {
            if (!modal) return;
            window.sporSwitchAuthTab(tab || 'login');
            modal.classList.add('is-open');
            setTimeout(function() {
                var el = document.getElementById(tab === 'register' ? 'spor_reg_fullname' : 'spor_login_user');
                if (el) el.focus();
            }, 60);
        };

        function closeModal() {
            if (modal) modal.classList.remove('is-open');
        }

        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) closeModal();
            });
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal && modal.classList.contains('is-open')) {
                closeModal();
            }
        });

        function showAuthMsg(el, ok, text) {
            if (!el) return;
            el.innerHTML = '<div style="padding:10px 12px; border-radius:8px; font-size:0.85rem; font-weight:600; '
                + (ok
                    ? 'background:#064e3b; border:1px solid #059669; color:#34d399;'
                    : 'background:#7f1d1d; border:1px solid #dc2626; color:#fca5a5;')
                + '">' + text + '</div>';
        }

        if (loginForm) {
            loginForm.addEventListener('submit', function(e) {
                e.preventDefault();
                var btn = document.getElementById('sporAuthLoginSubmit');
                var msg = document.getElementById('sporAuthLoginMsg');
                if (btn) btn.disabled = true;
                var fd = new FormData(loginForm);
                fd.append('action', 'spor_user_login');
                fd.append('nonce', authNonce);

                fetch(ajaxUrl, { method: 'POST', body: fd, credentials: 'same-origin' })
                    .then(function(r) { return r.json(); })
                    .then(function(res) {
                        if (btn) btn.disabled = false;
                        if (res && res.success) {
                            showAuthMsg(msg, true, '✓ ' + res.data.message);
                            setTimeout(function() {
                                window.location.reload();
                            }, 700);
                        } else {
                            showAuthMsg(msg, false, (res && res.data && res.data.message) ? res.data.message : 'Giriş yapılamadı.');
                        }
                    })
                    .catch(function() {
                        if (btn) btn.disabled = false;
                        showAuthMsg(msg, false, 'Bağlantı hatası oluştu.');
                    });
            });
        }

        if (regForm) {
            regForm.addEventListener('submit', function(e) {
                e.preventDefault();
                var btn = document.getElementById('sporAuthRegSubmit');
                var msg = document.getElementById('sporAuthRegMsg');
                if (btn) btn.disabled = true;
                var fd = new FormData(regForm);
                fd.append('action', 'spor_user_register');
                fd.append('nonce', authNonce);

                fetch(ajaxUrl, { method: 'POST', body: fd, credentials: 'same-origin' })
                    .then(function(r) { return r.json(); })
                    .then(function(res) {
                        if (btn) btn.disabled = false;
                        if (res && res.success) {
                            showAuthMsg(msg, true, '✓ ' + res.data.message);
                            setTimeout(function() {
                                window.location.reload();
                            }, 800);
                        } else {
                            showAuthMsg(msg, false, (res && res.data && res.data.message) ? res.data.message : 'Kayıt oluşturulamadı.');
                        }
                    })
                    .catch(function() {
                        if (btn) btn.disabled = false;
                        showAuthMsg(msg, false, 'Bağlantı hatası oluştu.');
                    });
            });
        }
    })();
    </script>
    <?php
}
