<?php
if (!defined('ABSPATH')) exit;

/**
 * Varsayılan site ayarlarını döndürür ve wp_options ile birleştirir.
 */
function spor_get_settings() {
    $upload_dir = wp_upload_dir();
    $media_base = trailingslashit($upload_dir['baseurl']) . 'spor_media/';

    $defaults = array(
        // Genel & Renkler (Altın Sarısı & Beyaz)
        'primary_color'        => '#d4af37',
        'primary_dark'         => '#b48811',
        'bg_color'             => '#ffffff',
        'default_theme'        => 'light',
        'topbar_phone'         => '0212 555 16 16 / 0543 999 11 22',
        'topbar_address'       => 'Kagan Spor Kompleksi - Osmangazi / Bursa',
        'topbar_news'          => 'Yeni Sezon Bireysel ve Grupsal PT Kayıtları Açıldı! Lisanslı Hakemli Saha Kiralama Aktif.',

        // Hero & 3D Dış Bina Animasyonu
        'hero_badge'           => '🏆 EN İYİ SPOR KOMPLEKSİ DENEYİMİ',
        'hero_title'           => 'GÜCÜNÜ VE SINIRLARINI',
        'hero_title_highlight' => 'KEŞFET!',
        'hero_desc'            => 'Kagan Spor Kompleksi; uzman PT kadrosu, modern basketbol ve voleybol salonları, lisanslı hakemli maç imkanı, hijyenik soyunma alanları ve sağlıklı protein barı ile hedeflerinize ulaşmanız için tasarlandı.',
        'hero_bg_url'          => $media_base . 'hero_bg.jpg',
        'hero_3d_enabled'      => '1',
        'hero_btn1_text'       => '💪 PT ve Eğitimleri İncele',
        'hero_btn2_text'       => '🏀 Saha Kiralama & Hakem',
        'hero_btn3_text'       => '⭐ Üyelik Başvurusu',

        // Eğitmenler
        'trainer_1_name'       => 'Mert Yılmaz',
        'trainer_1_title'      => 'Baş Antrenör & Vücut Geliştirme Uzmanı',
        'trainer_1_price'      => '650',
        'trainer_1_bio'        => 'Marmara Üniversitesi BESYO mezunudur. 11 yıllık profesyonel antrenörlük kariyerinde yüzlerce sporcuya kilo alma, kas kütlesi artırma ve postür iyileştirme koçluğu yapmıştır.',
        'trainer_1_img'        => $media_base . 'trainer_mert.jpg',

        'trainer_2_name'       => 'Selin Kaya',
        'trainer_2_title'      => 'Pilates Reformer & Postür Uzmanı',
        'trainer_2_price'      => '600',
        'trainer_2_bio'        => 'Hacettepe Üniversitesi Fizik Tedavi ve Rehabilitasyon bölümü altyapısıyla 8 yıldır omurga sağlığı, reformer pilates ve hamile pilatesi alanında uzmanlaşmıştır.',
        'trainer_2_img'        => $media_base . 'trainer_selin.jpg',

        'trainer_3_name'       => 'Burak Demir',
        'trainer_3_title'      => 'Kondisyoner & CrossFit L-2 Antrenörü',
        'trainer_3_price'      => '550',
        'trainer_3_bio'        => 'Eski milli atletizm sporcusu olan Burak Demir, yüksek tempolu interval antrenmanları (HIIT) ve profesyonel sporculara yönelik atletik performans koçluğu vermektedir.',
        'trainer_3_img'        => $media_base . 'trainer_burak.jpg',

        'trainer_4_name'       => 'Gamze Çelik',
        'trainer_4_title'      => 'Fonksiyonel Fitness & Sporcu Beslenmesi',
        'trainer_4_price'      => '550',
        'trainer_4_bio'        => 'Ege Üniversitesi Beslenme ve Diyetetik mezunudur. Antrenman ve beslenmeyi bütüncül bir yaklaşımla ele alarak kalıcı kilo kaybı ve forma girme hedeflerini yönetir.',
        'trainer_4_img'        => $media_base . 'trainer_gamze.jpg',

        // Sahalar & Hakem
        'court_1_title'        => 'Basketbol Salonu 1 (Ana Salon)',
        'court_1_price'        => '600',
        'court_2_title'        => 'Basketbol Salonu 2 (Gelişim)',
        'court_2_price'        => '600',
        'court_3_title'        => 'Voleybol Sahası (Pro Arena)',
        'court_3_price'        => '600',
        'referee_price'        => '400',

        // Üyelik Paketleri
        'pkg_bronze_name'      => 'Bronz Üyelik (Klasik)',
        'pkg_bronze_price'     => '1.250',
        'pkg_gold_name'        => 'Gold Üyelik (Tam Kapsam)',
        'pkg_gold_price'       => '2.200',
        'pkg_vip_name'         => 'Platinum VIP (Her Şey Dahil)',
        'pkg_vip_price'        => '3.800',
    );

    $saved = get_option('spor_site_settings', array());
    if (!is_array($saved)) $saved = array();
    $merged = wp_parse_args($saved, $defaults);

    $upload_dir = wp_upload_dir();
    $media_url  = trailingslashit($upload_dir['baseurl']) . 'spor_media/';
    $media_dir  = trailingslashit($upload_dir['basedir']) . 'spor_media/';
    foreach (array('trainer_1_img', 'trainer_2_img', 'trainer_3_img', 'trainer_4_img') as $t_key) {
        if (!empty($merged[$t_key]) && strpos($merged[$t_key], $media_url) === 0 && strpos($merged[$t_key], '?v=') === false) {
            $fname = basename(parse_url($merged[$t_key], PHP_URL_PATH));
            if ($fname && file_exists($media_dir . $fname)) {
                $merged[$t_key] .= '?v=' . filemtime($media_dir . $fname);
            }
        }
    }
    return $merged;
}

/**
 * wp-admin alt menüsü: Site İçerik & Renk Ayarları
 */
add_action('admin_menu', function() {
    add_submenu_page(
        'spor-kompleksi',
        'Site İçerik & Renk Ayarları',
        '⚙️ Site İçerik & Renkler',
        'manage_options',
        'spor-site-ayarlari',
        'spor_render_admin_settings_page'
    );
}, 20);

add_action('admin_enqueue_scripts', function($hook) {
    if (strpos((string)$hook, 'spor-site-ayarlari') !== false) {
        wp_enqueue_media();
    }
});

/**
 * wp-admin Site Ayarları Sayfası
 */
function spor_render_admin_settings_page() {
    if (!current_user_can('manage_options')) return;

    $notice = '';
    if (isset($_POST['spor_reset_settings']) && check_admin_referer('spor_settings_nonce')) {
        delete_option('spor_site_settings');
        $notice = '<div class="notice notice-warning is-dismissible"><p>🔄 Tüm site ayarları varsayılan Altın Sarısı &amp; Beyaz değerlere sıfırlandı.</p></div>';
    } elseif (isset($_POST['spor_save_settings']) && check_admin_referer('spor_settings_nonce')) {
        $current = spor_get_settings();
        $new = array();
        $textarea_keys = array('hero_desc', 'trainer_1_bio', 'trainer_2_bio', 'trainer_3_bio', 'trainer_4_bio');
        $url_keys = array('hero_bg_url', 'trainer_1_img', 'trainer_2_img', 'trainer_3_img', 'trainer_4_img');
        $color_keys = array('primary_color', 'primary_dark', 'bg_color');

        foreach ($current as $key => $val) {
            if ($key === 'hero_3d_enabled') {
                $new[$key] = isset($_POST[$key]) ? '1' : '0';
            } elseif (isset($_POST[$key])) {
                if (in_array($key, $textarea_keys, true)) {
                    $new[$key] = sanitize_textarea_field(wp_unslash($_POST[$key]));
                } elseif (in_array($key, $url_keys, true)) {
                    $new[$key] = esc_url_raw(wp_unslash($_POST[$key]));
                } elseif (in_array($key, $color_keys, true)) {
                    $c = sanitize_hex_color(wp_unslash($_POST[$key]));
                    $new[$key] = $c ? $c : $val;
                } else {
                    $new[$key] = sanitize_text_field(wp_unslash($_POST[$key]));
                }
            } else {
                $new[$key] = $val;
            }
        }
        update_option('spor_site_settings', $new);

        // Tema topbar modlarını da senkronize et
        set_theme_mod('sports_league_get_tickets', $new['topbar_phone']);
        set_theme_mod('sports_league_track_delivery', $new['topbar_address']);
        set_theme_mod('sports_league_news_text', $new['topbar_news']);

        $notice = '<div class="notice notice-success is-dismissible"><p>✅ Tüm site içerikleri, fotoğraflar ve renk ayarları başarıyla kaydedildi! <a href="' . esc_url(home_url('/')) . '" target="_blank">Siteyi Görüntüle →</a></p></div>';
    }

    $s = spor_get_settings();
    ?>
    <div class="wrap" style="max-width:1100px; margin-top:20px;">
        <h1 style="font-weight:800; display:flex; align-items:center; gap:10px;">
            <span>⚙️</span> Kagan Spor Kompleksi — Site İçerik &amp; Renk Yönetimi
        </h1>
        <p style="color:#64748b;">Buradan sitedeki tüm başlıkları, fotoğrafları, eğitmen bilgilerini, saha/üyelik fiyatlarını ve ana renkleri (Altın Sarısı &amp; Beyaz) doğrudan düzenleyebilirsiniz.</p>
        <?php echo $notice; ?>

        <form method="post" action="">
            <?php wp_nonce_field('spor_settings_nonce'); ?>

            <style>
                .spor-adm-card { background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:22px; margin-bottom:20px; box-shadow:0 2px 8px rgba(0,0,0,0.04); }
                .spor-adm-card h2 { margin-top:0; padding-bottom:10px; border-bottom:2px solid #d4af37; font-size:1.15rem; color:#0f172a; }
                .spor-adm-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:16px; }
                .spor-adm-field label { display:block; font-weight:700; margin-bottom:5px; color:#334155; font-size:0.9rem; }
                .spor-adm-field input[type="text"],
                .spor-adm-field input[type="url"],
                .spor-adm-field select,
                .spor-adm-field textarea { width:100%; padding:8px 10px; border:1px solid #cbd5e1; border-radius:8px; }
                .spor-media-row { display:flex; gap:8px; align-items:center; }
            </style>

            <!-- 1. GENEL & RENK AYARLARI -->
            <div class="spor-adm-card">
                <h2>🎨 Genel Bilgiler &amp; Ana Renk Paleti (Altın Sarısı &amp; Beyaz)</h2>
                <div class="spor-adm-grid">
                    <div class="spor-adm-field">
                        <label>Ana Renk (Altın Sarısı)</label>
                        <input type="color" name="primary_color" value="<?php echo esc_attr($s['primary_color']); ?>" style="height:40px; width:100px; cursor:pointer;" />
                    </div>
                    <div class="spor-adm-field">
                        <label>Koyu Altın / Vurgu Rengi</label>
                        <input type="color" name="primary_dark" value="<?php echo esc_attr($s['primary_dark']); ?>" style="height:40px; width:100px; cursor:pointer;" />
                    </div>
                    <div class="spor-adm-field">
                        <label>Ana Arka Plan Rengi (Beyaz)</label>
                        <input type="color" name="bg_color" value="<?php echo esc_attr($s['bg_color']); ?>" style="height:40px; width:100px; cursor:pointer;" />
                    </div>
                    <div class="spor-adm-field">
                        <label>Varsayılan Tema Modu</label>
                        <select name="default_theme">
                            <option value="light" <?php selected($s['default_theme'], 'light'); ?>>Aydınlık (Altın Sarısı &amp; Beyaz)</option>
                            <option value="dark" <?php selected($s['default_theme'], 'dark'); ?>>Karanlık (Gece &amp; Altın Sarısı)</option>
                        </select>
                    </div>
                    <div class="spor-adm-field">
                        <label>Üst Bar Telefon</label>
                        <input type="text" name="topbar_phone" value="<?php echo esc_attr($s['topbar_phone']); ?>" />
                    </div>
                    <div class="spor-adm-field">
                        <label>Üst Bar Adres</label>
                        <input type="text" name="topbar_address" value="<?php echo esc_attr($s['topbar_address']); ?>" />
                    </div>
                </div>
                <div class="spor-adm-field" style="margin-top:14px;">
                    <label>Üst Bar Duyuru / Haber Bandı</label>
                    <input type="text" name="topbar_news" value="<?php echo esc_attr($s['topbar_news']); ?>" />
                </div>
            </div>

            <!-- 2. HERO & 3D DIŞ BİNA ANİMASYONU -->
            <div class="spor-adm-card">
                <h2>🏛️ Ana Sayfa Hero &amp; 3D Dış Bina Animasyonu</h2>
                <div class="spor-adm-grid">
                    <div class="spor-adm-field">
                        <label>Hero Rozet Metni</label>
                        <input type="text" name="hero_badge" value="<?php echo esc_attr($s['hero_badge']); ?>" />
                    </div>
                    <div class="spor-adm-field">
                        <label>Hero Ana Başlık</label>
                        <input type="text" name="hero_title" value="<?php echo esc_attr($s['hero_title']); ?>" />
                    </div>
                    <div class="spor-adm-field">
                        <label>Hero Vurgulu Kelime</label>
                        <input type="text" name="hero_title_highlight" value="<?php echo esc_attr($s['hero_title_highlight']); ?>" />
                    </div>
                    <div class="spor-adm-field">
                        <label>3D Dış Bina Giriş Animasyonu</label>
                        <label style="font-weight:normal; display:flex; align-items:center; gap:8px; margin-top:8px;">
                            <input type="checkbox" name="hero_3d_enabled" value="1" <?php checked($s['hero_3d_enabled'], '1'); ?> />
                            Aktif (Önce 3D dış cephe gösterilir, ardından hero fotoğraf ve yazısı gelir)
                        </label>
                    </div>
                </div>
                <div class="spor-adm-field" style="margin-top:14px;">
                    <label>Hero Açıklama Metni</label>
                    <textarea name="hero_desc" rows="2"><?php echo esc_textarea($s['hero_desc']); ?></textarea>
                </div>
                <div class="spor-adm-field" style="margin-top:14px;">
                    <label>Hero Arka Plan Fotoğrafı URL</label>
                    <div class="spor-media-row">
                        <input type="url" id="hero_bg_url" name="hero_bg_url" value="<?php echo esc_attr($s['hero_bg_url']); ?>" />
                        <button type="button" class="button spor-media-btn" data-target="hero_bg_url">Görsel Seç</button>
                    </div>
                </div>
                <div class="spor-adm-grid" style="margin-top:14px;">
                    <div class="spor-adm-field"><label>Buton 1 Metni</label><input type="text" name="hero_btn1_text" value="<?php echo esc_attr($s['hero_btn1_text']); ?>" /></div>
                    <div class="spor-adm-field"><label>Buton 2 Metni</label><input type="text" name="hero_btn2_text" value="<?php echo esc_attr($s['hero_btn2_text']); ?>" /></div>
                    <div class="spor-adm-field"><label>Buton 3 Metni</label><input type="text" name="hero_btn3_text" value="<?php echo esc_attr($s['hero_btn3_text']); ?>" /></div>
                </div>
            </div>

            <!-- 3. EĞİTMENLER -->
            <div class="spor-adm-card">
                <h2>🏋️ Eğitmen Kadrosu Düzenleme</h2>
                <div class="spor-adm-grid">
                    <?php for ($i = 1; $i <= 4; $i++) : ?>
                    <div style="border:1px solid #e2e8f0; border-radius:10px; padding:14px; background:#fafafa;">
                        <h3 style="margin-top:0; font-size:1rem;">Eğitmen <?php echo $i; ?></h3>
                        <div class="spor-adm-field"><label>Ad Soyad</label><input type="text" name="trainer_<?php echo $i; ?>_name" value="<?php echo esc_attr($s["trainer_{$i}_name"]); ?>" /></div>
                        <div class="spor-adm-field" style="margin-top:8px;"><label>Ünvan</label><input type="text" name="trainer_<?php echo $i; ?>_title" value="<?php echo esc_attr($s["trainer_{$i}_title"]); ?>" /></div>
                        <div class="spor-adm-field" style="margin-top:8px;"><label>Seans Ücreti (TL)</label><input type="text" name="trainer_<?php echo $i; ?>_price" value="<?php echo esc_attr($s["trainer_{$i}_price"]); ?>" /></div>
                        <div class="spor-adm-field" style="margin-top:8px;"><label>Özgeçmiş</label><textarea name="trainer_<?php echo $i; ?>_bio" rows="3"><?php echo esc_textarea($s["trainer_{$i}_bio"]); ?></textarea></div>
                        <div class="spor-adm-field" style="margin-top:8px;">
                            <label>Fotoğraf URL</label>
                            <div class="spor-media-row">
                                <input type="url" id="trainer_<?php echo $i; ?>_img" name="trainer_<?php echo $i; ?>_img" value="<?php echo esc_attr($s["trainer_{$i}_img"]); ?>" />
                                <button type="button" class="button spor-media-btn" data-target="trainer_<?php echo $i; ?>_img">Seç</button>
                            </div>
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>

            <!-- 4. SAHALAR & ÜYELİK PAKETLERİ -->
            <div class="spor-adm-card">
                <h2>🏀 Sahalar &amp; ⭐ Üyelik Paketleri Fiyatları</h2>
                <div class="spor-adm-grid">
                    <div class="spor-adm-field"><label>Basketbol 1 Adı</label><input type="text" name="court_1_title" value="<?php echo esc_attr($s['court_1_title']); ?>" /></div>
                    <div class="spor-adm-field"><label>Basketbol 1 Saatlik Ücret (TL)</label><input type="text" name="court_1_price" value="<?php echo esc_attr($s['court_1_price']); ?>" /></div>
                    <div class="spor-adm-field"><label>Basketbol 2 Adı</label><input type="text" name="court_2_title" value="<?php echo esc_attr($s['court_2_title']); ?>" /></div>
                    <div class="spor-adm-field"><label>Basketbol 2 Saatlik Ücret (TL)</label><input type="text" name="court_2_price" value="<?php echo esc_attr($s['court_2_price']); ?>" /></div>
                    <div class="spor-adm-field"><label>Voleybol Adı</label><input type="text" name="court_3_title" value="<?php echo esc_attr($s['court_3_title']); ?>" /></div>
                    <div class="spor-adm-field"><label>Voleybol Saatlik Ücret (TL)</label><input type="text" name="court_3_price" value="<?php echo esc_attr($s['court_3_price']); ?>" /></div>
                    <div class="spor-adm-field"><label>Lisanslı Hakem Ücreti (+TL)</label><input type="text" name="referee_price" value="<?php echo esc_attr($s['referee_price']); ?>" /></div>
                </div>
                <hr style="margin:18px 0;" />
                <div class="spor-adm-grid">
                    <div class="spor-adm-field"><label>Bronz Paket Adı</label><input type="text" name="pkg_bronze_name" value="<?php echo esc_attr($s['pkg_bronze_name']); ?>" /></div>
                    <div class="spor-adm-field"><label>Bronz Aylık Fiyat (TL)</label><input type="text" name="pkg_bronze_price" value="<?php echo esc_attr($s['pkg_bronze_price']); ?>" /></div>
                    <div class="spor-adm-field"><label>Gold Paket Adı</label><input type="text" name="pkg_gold_name" value="<?php echo esc_attr($s['pkg_gold_name']); ?>" /></div>
                    <div class="spor-adm-field"><label>Gold Aylık Fiyat (TL)</label><input type="text" name="pkg_gold_price" value="<?php echo esc_attr($s['pkg_gold_price']); ?>" /></div>
                    <div class="spor-adm-field"><label>VIP Paket Adı</label><input type="text" name="pkg_vip_name" value="<?php echo esc_attr($s['pkg_vip_name']); ?>" /></div>
                    <div class="spor-adm-field"><label>VIP Aylık Fiyat (TL)</label><input type="text" name="pkg_vip_price" value="<?php echo esc_attr($s['pkg_vip_price']); ?>" /></div>
                </div>
            </div>

            <div style="display:flex; gap:12px; align-items:center;">
                <button type="submit" name="spor_save_settings" class="button button-primary button-hero" style="background:#d4af37; border-color:#b48811; color:#0f172a; font-weight:800;">
                    💾 Tüm Değişiklikleri Kaydet
                </button>
                <button type="submit" name="spor_reset_settings" class="button button-secondary" onclick="return confirm('Tüm ayarları varsayılana sıfırlamak istediğinize emin misiniz?');">
                    🔄 Varsayılana Sıfırla
                </button>
            </div>
        </form>
    </div>
    <script>
    jQuery(document).ready(function($){
        $('.spor-media-btn').on('click', function(e){
            e.preventDefault();
            var targetId = $(this).data('target');
            var frame = wp.media({ title: 'Fotoğraf Seç', button: { text: 'Bu Fotoğrafı Kullan' }, multiple: false });
            frame.on('select', function(){
                var attachment = frame.state().get('selection').first().toJSON();
                $('#' + targetId).val(attachment.url);
            });
            frame.open();
        });
    });
    </script>
    <?php
}
