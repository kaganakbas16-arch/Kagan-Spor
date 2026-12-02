<?php
/**
 * The Header for our theme.
 * @package Sports League
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width">
  <?php wp_head(); ?>
  <style id="spor-tema-stili">
    /* ===== SİYAH ARKA PLAN + ŞİMŞEK LOGOLAR ===== */
    html, body {
        background: #000000 !important;
        color: #e2e8f0;
    }
    #spor-simsek-bg {
        position: fixed;
        inset: 0;
        z-index: 0;
        pointer-events: none;
        overflow: hidden;
    }
    #spor-simsek-bg::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse at 20% 50%, rgba(255,87,0,0.06) 0%, transparent 60%),
            radial-gradient(ellipse at 80% 20%, rgba(255,200,0,0.05) 0%, transparent 55%),
            radial-gradient(ellipse at 60% 80%, rgba(255,50,50,0.04) 0%, transparent 60%);
    }
    .spor-simsek-logo {
        position: absolute;
        opacity: 0;
        animation: simsekFloat linear infinite;
    }
    @keyframes simsekFloat {
        0%   { opacity: 0;    transform: translateY(0px) scale(1) rotate(var(--rot)); }
        10%  { opacity: var(--max-op); }
        45%  { opacity: var(--max-op); }
        55%  { opacity: 0;    transform: translateY(-30px) scale(1.05) rotate(calc(var(--rot) + 5deg)); }
        56%  { opacity: 0;    transform: translateY(0px) scale(1) rotate(var(--rot)); }
        100% { opacity: 0;    transform: translateY(0px) scale(1) rotate(var(--rot)); }
    }
    @keyframes simsekPulse {
        0%, 100% { filter: drop-shadow(0 0 6px var(--glow-color)) drop-shadow(0 0 18px var(--glow-color)); }
        50%       { filter: drop-shadow(0 0 14px var(--glow-color)) drop-shadow(0 0 40px var(--glow-color)); }
    }

    /* İçerik elemanları z-index ile öne çıksın */
    #page, .wrapper, #content, .site, header.header-box,
    .topbar, .middle-header, main, .container, .row,
    #canli-veri-section, #meydan-okuma-section, #etkilesim-section {
        position: relative;
        z-index: 1;
    }

    /* ===== MODERN GÜN / GECE (DARK / LIGHT) TEMA TOGGLE ===== */
    #spor-tema-toggle.spor-theme-toggle {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 58px;
        min-width: 58px;
        height: 30px;
        flex-shrink: 0;
        padding: 0;
        border-radius: 9999px;
        border: 1.5px solid rgba(255, 255, 255, 0.22);
        background: linear-gradient(135deg, #090e17 0%, #151d2a 60%, #1e293b 100%);
        cursor: pointer;
        overflow: hidden;
        vertical-align: middle;
        margin-left: 8px;
        outline: none !important;
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.5), 0 2px 8px rgba(0, 0, 0, 0.3);
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        box-sizing: border-box;
        -webkit-tap-highlight-color: transparent;
    }
    #spor-tema-toggle.spor-theme-toggle:hover {
        border-color: rgba(255, 255, 255, 0.5);
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.5), 0 0 14px rgba(129, 140, 248, 0.35);
        transform: translateY(-1px) scale(1.04);
    }
    #spor-tema-toggle.spor-theme-toggle:focus {
        outline: none !important;
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.5), 0 0 0 2px rgba(129, 140, 248, 0.5) !important;
    }
    #spor-tema-toggle.spor-theme-toggle:focus-visible {
        outline: none !important;
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.5), 0 0 0 2.5px #6366f1 !important;
    }
    #spor-tema-toggle.spor-theme-toggle:active {
        transform: scale(0.96);
    }

    .spor-toggle-track {
        position: relative;
        width: 100%;
        height: 100%;
        display: block;
        border-radius: inherit;
    }

    /* Gece Yıldızları */
    .spor-toggle-stars {
        position: absolute;
        inset: 0;
        pointer-events: none;
        opacity: 1;
        transition: opacity 0.35s ease, transform 0.35s ease;
    }
    .spor-star {
        position: absolute;
        background: #ffffff;
        border-radius: 50%;
        box-shadow: 0 0 4px #ffffff, 0 0 7px rgba(255,255,255,0.8);
        transition: all 0.3s ease;
    }
    .spor-star-1 { width: 3px; height: 3px; top: 6px; right: 11px; opacity: 0.95; }
    .spor-star-2 { width: 2px; height: 2px; top: 17px; right: 18px; opacity: 0.75; }
    .spor-star-3 { width: 2.5px; height: 2.5px; top: 8px; right: 23px; opacity: 0.85; }

    /* Gündüz Bulutları */
    .spor-toggle-clouds {
        position: absolute;
        inset: 0;
        pointer-events: none;
        opacity: 0;
        transform: translateY(4px);
        transition: opacity 0.35s ease, transform 0.35s ease;
    }
    .spor-cloud {
        position: absolute;
        background: rgba(255, 255, 255, 0.92);
        border-radius: 999px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .spor-cloud-1 {
        width: 13px;
        height: 6px;
        bottom: 5px;
        left: 7px;
    }
    .spor-cloud-2 {
        width: 9px;
        height: 4.5px;
        bottom: 10px;
        left: 15px;
        opacity: 0.85;
    }

    /* Kayan Başlık / Düğme (Knob) */
    .spor-toggle-knob {
        position: absolute;
        top: 2.5px;
        left: 3px;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border: 1px solid rgba(255, 255, 255, 0.25);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.5), inset 0 1px 1px rgba(255, 255, 255, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1), background 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease;
        z-index: 2;
    }

    /* SVG İkonlar */
    .spor-knob-icon {
        width: 13px;
        height: 13px;
        position: absolute;
        transition: opacity 0.25s ease, transform 0.35s ease;
    }
    .spor-icon-moon {
        color: #facc15;
        fill: #facc15;
        opacity: 1;
        transform: rotate(0deg) scale(1);
        filter: drop-shadow(0 0 3px rgba(250, 204, 21, 0.6));
    }
    .spor-icon-sun {
        color: #d97706;
        fill: #fbbf24;
        opacity: 0;
        transform: rotate(-90deg) scale(0.5);
        filter: drop-shadow(0 0 3px rgba(251, 191, 36, 0.8));
    }

    /* ===== AYDINLIK MOD AÇIKKEN TEMA TOGGLE STİLLERİ ===== */
    body.spor-light-mode #spor-tema-toggle.spor-theme-toggle {
        background: linear-gradient(135deg, #ca8a04 0%, #eab308 60%, #93c5fd 100%) !important;
        border-color: rgba(234, 179, 8, 0.7) !important;
        box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.12), 0 3px 12px rgba(234, 179, 8, 0.4) !important;
    }
    body.spor-light-mode #spor-tema-toggle.spor-theme-toggle:focus {
        outline: none !important;
        box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.12), 0 0 0 2px rgba(234, 179, 8, 0.6) !important;
    }
    body.spor-light-mode #spor-tema-toggle.spor-theme-toggle:focus-visible {
        outline: none !important;
        box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.12), 0 0 0 2.5px #0ea5e9 !important;
    }
    body.spor-light-mode .spor-toggle-stars {
        opacity: 0;
        transform: translateY(-4px);
    }
    body.spor-light-mode .spor-toggle-clouds {
        opacity: 1;
        transform: translateY(0);
    }
    body.spor-light-mode .spor-toggle-knob {
        transform: translateX(30px);
        background: linear-gradient(135deg, #fef08a 0%, #f59e0b 100%);
        border-color: rgba(251, 191, 36, 0.9);
        box-shadow: 0 0 10px rgba(245, 158, 11, 0.75), 0 2px 6px rgba(0, 0, 0, 0.2);
    }
    body.spor-light-mode .spor-icon-moon {
        opacity: 0;
        transform: rotate(90deg) scale(0.5);
    }
    body.spor-light-mode .spor-icon-sun {
        opacity: 1;
        transform: rotate(0deg) scale(1);
    }

    /* ===================================================================
       AYDINLIK MOD - TAM KAPSAMLI OVERRIDES
       =================================================================== */

    /* 1. GENEL ARKA PLAN & YAZI */
    body.spor-light-mode {
        background: #f4f6f9 !important;
        color: #1e293b !important;
    }
    body.spor-light-mode #spor-simsek-bg { display: none !important; }

    /* 2. HEADER & NAVİGASYON */
    body.spor-light-mode .header-box,
    body.spor-light-mode #header,
    body.spor-light-mode .middle-header {
        background: #ffffff !important;
        border-bottom: 1px solid #e2e8f0 !important;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06) !important;
    }
    body.spor-light-mode .topbar {
        background: #1e293b !important;
        border-bottom: 1px solid #334155 !important;
    }
    body.spor-light-mode .site-title a { color: #1e293b !important; }
    body.spor-light-mode .primary-navigation a,
    body.spor-light-mode .main-menu-navigation a { color: #1e293b !important; }
    body.spor-light-mode .primary-navigation a:hover,
    body.spor-light-mode .main-menu-navigation a:hover { color: #d4af37 !important; }

    /* 3. GENEL İÇERİK ALANLARI */
    body.spor-light-mode body,
    body.spor-light-mode .content_box,
    body.spor-light-mode .background-img-skin,
    body.spor-light-mode .main-wrapper,
    body.spor-light-mode #skip_content {
        background: #f8fafc !important;
        color: #1e293b !important;
    }
    body.spor-light-mode .spor-section { color: #1e293b !important; }
    body.spor-light-mode .spor-section-title { color: #0f172a !important; }
    body.spor-light-mode .spor-lead { color: #64748b !important; }
    body.spor-light-mode .spor-title-badge {
        background: rgba(37,99,235,0.08) !important;
        color: #d4af37 !important;
    }

    /* 4. BÖLÜM CONTAINER'LARI */
    body.spor-light-mode #canli-veri-section,
    body.spor-light-mode #meydan-okuma-section,
    body.spor-light-mode #etkilesim-section {
        background: #ffffff !important;
        border-color: #e2e8f0 !important;
        box-shadow: 0 2px 12px rgba(0,0,0,0.05) !important;
    }

    /* 5. KARTLAR (spor-card, trainer, form, facility, price) */
    body.spor-light-mode .spor-card,
    body.spor-light-mode .spor-trainer-card,
    body.spor-light-mode .spor-form-card,
    body.spor-light-mode .spor-facility-card,
    body.spor-light-mode .spor-price-card {
        background: #ffffff !important;
        border-color: #e2e8f0 !important;
        color: #1e293b !important;
        box-shadow: 0 4px 16px rgba(0,0,0,0.07) !important;
    }
    body.spor-light-mode .spor-card h3, body.spor-light-mode .spor-card h4,
    body.spor-light-mode .spor-trainer-name,
    body.spor-light-mode .spor-facility-content h4,
    body.spor-light-mode .spor-price-card h4,
    body.spor-light-mode .spor-price-val { color: #0f172a !important; }
    body.spor-light-mode .spor-card p, body.spor-light-mode .spor-trainer-info p,
    body.spor-light-mode .spor-facility-content p { color: #64748b !important; }
    body.spor-light-mode .spor-card ul li, body.spor-light-mode .spor-facility-content ul li,
    body.spor-light-mode .spor-price-features li { color: #475569 !important; border-bottom-color: #f1f5f9 !important; }
    body.spor-light-mode .spor-trainer-title { color: #d4af37 !important; }

    /* 6. ROZETLER & SERTİFİKALAR */
    body.spor-light-mode .spor-badge {
        background: #f1f5f9 !important;
        color: #475569 !important;
    }
    body.spor-light-mode .spor-cert-box {
        background: #f8fafc !important;
        border-left-color: #d4af37 !important;
        color: #334155 !important;
    }
    body.spor-light-mode .spor-rozet-kutu { background: #f8fafc !important; border-color: #e2e8f0 !important; }

    /* 7. FORMLAR */
    body.spor-light-mode .spor-form-control {
        background: #ffffff !important;
        border-color: #cbd5e1 !important;
        color: #1e293b !important;
    }
    body.spor-light-mode .spor-form-group label { color: #334155 !important; }
    body.spor-light-mode .spor-price-calculator {
        background: #f8fafc !important;
        border-color: #cbd5e1 !important;
    }
    body.spor-light-mode .spor-calc-row { color: #475569 !important; }
    body.spor-light-mode .spor-calc-total { border-top-color: #e2e8f0 !important; color: #d4af37 !important; }
    body.spor-light-mode .spor-yorum-form {
        background: #f1f5f9 !important; border-color: #e2e8f0 !important;
    }
    body.spor-light-mode .spor-yorum-form textarea,
    body.spor-light-mode .spor-yorum-form input[type="text"] {
        background: #ffffff !important; border-color: #cbd5e1 !important; color: #334155 !important;
    }
    body.spor-light-mode .spor-yorum-item {
        background: #ffffff !important; border-color: #e2e8f0 !important; color: #475569 !important;
    }
    body.spor-light-mode .spor-yorum-item strong { color: #1e293b !important; }

    /* 8. DERS PROGRAMI / ÇİZELGE */
    body.spor-light-mode .spor-schedule-table-wrap {
        background: #ffffff !important;
        border-color: #e2e8f0 !important;
        box-shadow: 0 4px 16px rgba(0,0,0,0.05) !important;
    }
    body.spor-light-mode .spor-schedule-table th {
        background: #1e293b !important; color: #fff !important;
    }
    body.spor-light-mode .spor-schedule-table td {
        background: #fafafa !important; border-color: #e2e8f0 !important; color: #475569 !important;
    }
    body.spor-light-mode .spor-class-slot {
        background: #ffffff !important;
        box-shadow: 0 2px 6px rgba(0,0,0,0.06) !important;
    }
    body.spor-light-mode .spor-class-title { color: #1e293b !important; }
    body.spor-light-mode .spor-class-trainer { color: #64748b !important; }

    /* 9. SAHA MÜSAİTLİK / COURT GRİD */
    body.spor-light-mode .spor-court-grid-wrap,
    body.spor-light-mode .spor-status-checker-card {
        background: #ffffff !important;
        border-color: #e2e8f0 !important;
        box-shadow: 0 4px 16px rgba(0,0,0,0.06) !important;
        color: #1e293b !important;
    }
    body.spor-light-mode .spor-court-timetable th {
        background: #f1f5f9 !important; color: #0f172a !important;
    }
    body.spor-light-mode .spor-court-timetable td { color: #475569 !important; }
    body.spor-light-mode .spor-status-checker-input {
        background: #f8fafc !important;
        border-color: #cbd5e1 !important;
        color: #1e293b !important;
    }

    /* 10. MENSİ KARTLARI (FIT KAFE) */
    body.spor-light-mode .spor-menu-tab-btn {
        background: #f1f5f9 !important;
        color: #64748b !important;
        border-color: #e2e8f0 !important;
    }
    body.spor-light-mode .spor-menu-tab-btn.active,
    body.spor-light-mode .spor-menu-tab-btn:hover {
        background: #d4af37 !important; color: #fff !important; border-color: #d4af37 !important;
    }
    body.spor-light-mode .spor-menu-item {
        background: #ffffff !important;
        border-color: #e2e8f0 !important;
    }
    body.spor-light-mode .spor-menu-item-info h5 { color: #0f172a !important; }
    body.spor-light-mode .spor-menu-item-info p { color: #64748b !important; }
    body.spor-light-mode .spor-menu-macro {
        background: #f1f5f9 !important; color: #475569 !important;
    }

    /* 11. MÜFREDAт KARTLARI */
    body.spor-light-mode .spor-curriculum-card {
        background: #ffffff !important;
        border-color: #e2e8f0 !important;
        box-shadow: 0 4px 16px rgba(0,0,0,0.05) !important;
    }
    body.spor-light-mode .spor-curriculum-title { color: #0f172a !important; }
    body.spor-light-mode .spor-curriculum-header { border-bottom-color: #f1f5f9 !important; }
    body.spor-light-mode .spor-curriculum-box {
        background: #f8fafc !important;
        border-color: #e2e8f0 !important;
    }
    body.spor-light-mode .spor-curriculum-box strong { color: #0ea5e9 !important; }

    /* 12. TAKVİM GÜNLERİ */
    body.spor-light-mode .spor-cal-day {
        background: #f8fafc !important;
        border-color: #e2e8f0 !important;
    }
    body.spor-light-mode .spor-cal-day-name { color: #1e293b !important; }
    body.spor-light-mode .spor-cal-slot {
        background: #e0f2fe !important;
        color: #0369a1 !important;
    }

    /* 13. ÜYELIK KARTI (DİJİTAL KART) */
    body.spor-light-mode .spor-digital-card {
        background: linear-gradient(135deg, #1e293b 0%, #334155 50%, #1e293b 100%) !important;
    }

    /* 14. MODALLER */
    body.spor-light-mode .spor-modal-window {
        background: #ffffff !important;
        border-color: #e2e8f0 !important;
        color: #1e293b !important;
    }
    body.spor-light-mode .spor-modal-close {
        background: #f1f5f9 !important; color: #64748b !important;
    }
    body.spor-light-mode .spor-certificate-card {
        background: #f8fafc !important;
        border-color: #eab308 !important;
    }

    /* 15. GLOBAL TOPBAR (topbar bildirim çubuğu) */
    body.spor-light-mode .spor-global-topbar {
        background: #f1f5f9 !important;
        border-bottom-color: #e2e8f0 !important;
        color: #334155 !important;
    }

    /* 16. FOOTER */
    body.spor-light-mode footer,
    body.spor-light-mode .spor-global-footer,
    body.spor-light-mode .copyright-wrapper {
        background: #1e293b !important;
        border-top-color: #334155 !important;
        color: #94a3b8 !important;
    }
    body.spor-light-mode .spor-footer-col h4 { color: #f8fafc !important; }
    body.spor-light-mode .spor-footer-col ul li a { color: #94a3b8 !important; }
    body.spor-light-mode .spor-footer-col ul li a:hover { color: #d4af37 !important; }
    body.spor-light-mode .spor-footer-bottom { border-top-color: #334155 !important; }
    body.spor-light-mode .footer-block h3.widget-title { color: #ffffff !important; }

    /* 17. ANKET */
    body.spor-light-mode .spor-anket-kart {
        background: linear-gradient(135deg, #e8edf3 0%, #d1dae6 100%) !important;
        border-color: #cbd5e1 !important;
        color: #1e293b !important;
    }
    body.spor-light-mode .spor-anket-baslik { color: #1e293b !important; }
    body.spor-light-mode .spor-anket-alt { color: #475569 !important; }
    body.spor-light-mode .spor-anket-secenek {
        background: #ffffff !important; border-color: #cbd5e1 !important;
    }
    body.spor-light-mode .spor-anket-secenek-label { color: #1e293b !important; }
    body.spor-light-mode .spor-anket-toplam { color: #64748b !important; }
    body.spor-light-mode .spor-anket-geri-btn { border-color: #cbd5e1 !important; color: #64748b !important; }
    body.spor-light-mode .spor-anket-geri-btn:hover { border-color: #d4af37 !important; color: #d4af37 !important; }

    /* 18. MO / LIDERLIK / CHALLENGE KARTLARI */
    body.spor-light-mode .spor-mo-kart {
        background: #ffffff !important; border-color: #e2e8f0 !important; color: #1e293b !important;
    }
    body.spor-light-mode .spor-mo-baslik,
    body.spor-light-mode .spor-mo-aciklama { color: #334155 !important; }

    /* LİDERLİK KARTI - MAT KOYU */
    .spor-lider-wrap {
        background: #111a2e !important;
        border: 1px solid #1e2d4a !important;
        box-shadow: 0 10px 30px rgba(0,0,0,0.4) !important;
    }
    .spor-lider-isim { color: #f8fafc !important; }
    .spor-lider-gun  { color: #94a3b8 !important; }
    body.spor-light-mode .spor-lider-wrap {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06) !important;
    }
    body.spor-light-mode .spor-lider-isim { color: #1e293b !important; }
    body.spor-light-mode .spor-lider-gun  { color: #64748b !important; }

    /* 19. CANLI VERİ */
    body.spor-light-mode .spor-cv-anlik {
        background: linear-gradient(135deg, #e8edf3 0%, #d1dae6 100%) !important;
        border-color: #cbd5e1 !important;
    }
    body.spor-light-mode .spor-cv-sayi { color: #1e293b !important; }

    /* 20. HABERLER */
    body.spor-light-mode .spor-haber-kart {
        background: #ffffff !important; border-color: #e2e8f0 !important;
    }
    body.spor-light-mode .spor-haber-baslik { color: #1e293b !important; }
    body.spor-light-mode .spor-haber-ozet { color: #64748b !important; }
    body.spor-light-mode .spor-haber-tarih { color: #94a3b8 !important; }

    /* 21. ETKİLEŞİM & PAYLAŞIM */
    body.spor-light-mode .spor-etkilesim-bolum-baslik h3 { color: #1e293b !important; }
    body.spor-light-mode .spor-share-btn.link-copy {
        background: #e2e8f0 !important;
        border-color: #cbd5e1 !important;
        color: #334155 !important;
    }



    /* ===== TOPBAR ERİŞİLEBİLİRLİK BUTONU ===== */
    #spor-topbar-a11y.spor-topbar-a11y-btn {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        padding: 5px 12px !important;
        height: 30px !important;
        border-radius: 20px !important;
        border: 1.5px solid rgba(212, 175, 55, 0.45) !important;
        background: rgba(212, 175, 55, 0.18) !important;
        color: #ffffff !important;
        font-size: 0.75rem !important;
        font-weight: 700 !important;
        cursor: pointer !important;
        transition: all 0.25s ease !important;
        vertical-align: middle !important;
        margin-left: 8px !important;
        white-space: nowrap !important;
        outline: none !important;
        box-shadow: 0 1px 4px rgba(0,0,0,0.2) !important;
        flex-shrink: 0 !important;
        line-height: 1 !important;
    }
    #spor-topbar-a11y.spor-topbar-a11y-btn:hover {
        background: #d4af37 !important;
        border-color: #eab308 !important;
        color: #ffffff !important;
        transform: translateY(-1px) scale(1.03) !important;
        box-shadow: 0 3px 10px rgba(212, 175, 55, 0.45) !important;
    }
    #spor-topbar-a11y.spor-topbar-a11y-btn .spor-topbar-a11y-icon {
        font-size: 0.95rem !important;
        line-height: 1 !important;
    }
    body.spor-light-mode #spor-topbar-a11y.spor-topbar-a11y-btn {
        background: rgba(212, 175, 55, 0.22) !important;
        border-color: rgba(250, 204, 21, 0.5) !important;
        color: #ffffff !important;
    }

    /* ===== DİL SEÇİCİ (TR | EN) ===== */
    #spor-dil-toggle {
        display: inline-flex !important;
        align-items: center !important;
        gap: 2px !important;
        padding: 3px !important;
        border-radius: 20px !important;
        border: 1.5px solid rgba(255,255,255,0.2) !important;
        background: rgba(15, 23, 42, 0.6) !important;
        overflow: hidden !important;
        vertical-align: middle !important;
        margin-left: 10px !important;
        font-size: 0.75rem !important;
        flex-shrink: 0 !important;
        white-space: nowrap !important;
        box-shadow: 0 2px 6px rgba(0,0,0,0.25) !important;
    }
    .spor-dil-btn {
        padding: 4px 10px !important;
        cursor: pointer !important;
        color: #94a3b8 !important;
        background: transparent !important;
        border: none !important;
        font-size: 0.75rem !important;
        font-weight: 700 !important;
        letter-spacing: 0.5px !important;
        transition: all 0.2s ease !important;
        line-height: 1.2 !important;
        border-radius: 14px !important;
    }
    .spor-dil-btn:focus { outline: none !important; }
    .spor-dil-btn:hover {
        color: #ffffff !important;
    }
    .spor-dil-btn.aktif {
        background: #d4af37 !important;
        color: #ffffff !important;
        font-weight: 800 !important;
        box-shadow: 0 1px 4px rgba(212, 175, 55, 0.4) !important;
    }
    .spor-dil-sep {
        color: rgba(255,255,255,0.25) !important;
        font-size: 0.7rem !important;
        pointer-events: none !important;
        user-select: none !important;
        margin: 0 -1px !important;
    }
    body.spor-light-mode #spor-dil-toggle {
        border-color: #cbd5e1 !important;
        background: #e2e8f0 !important;
        box-shadow: inset 0 1px 2px rgba(0,0,0,0.06) !important;
    }
    body.spor-light-mode .spor-dil-btn {
        color: #475569 !important;
    }
    body.spor-light-mode .spor-dil-btn:hover {
        color: #0f172a !important;
    }
    body.spor-light-mode .spor-dil-btn.aktif {
        background: #d4af37 !important;
        color: #ffffff !important;
        font-weight: 800 !important;
        box-shadow: 0 2px 6px rgba(212, 175, 55, 0.35) !important;
    }
    body.spor-light-mode .spor-dil-sep {
        color: #94a3b8 !important;
    }
    /* ===== ERİŞİLEBİLİRLİK FAB BUTONU & KOMPAKT KART ===== */
    .spor-a11y-fab,
    .spor-a11y-trigger {
        position: fixed !important;
        bottom: 25px !important;
        right: 25px !important;
        z-index: 999999 !important;
        width: 52px !important;
        height: 52px !important;
        min-width: 52px !important;
        min-height: 52px !important;
        max-width: 52px !important;
        max-height: 52px !important;
        border-radius: 50% !important;
        background: linear-gradient(135deg, #b48811 0%, #d4af37 100%) !important;
        color: #ffffff !important;
        border: 2.5px solid #ffffff !important;
        box-shadow: 0 8px 24px rgba(212, 175, 55, 0.45), 0 2px 6px rgba(0,0,0,0.15) !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 0 !important;
        margin: 0 !important;
        cursor: pointer !important;
        transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease !important;
        outline: none !important;
        user-select: none !important;
    }
    .spor-a11y-fab:hover,
    .spor-a11y-trigger:hover {
        transform: scale(1.08) translateY(-2px) !important;
        box-shadow: 0 12px 30px rgba(212, 175, 55, 0.6), 0 4px 10px rgba(0,0,0,0.2) !important;
    }
    .spor-a11y-fab:active,
    .spor-a11y-trigger:active {
        transform: scale(0.95) !important;
    }
    .spor-a11y-fab-icon {
        width: 26px !important;
        height: 26px !important;
        display: block !important;
        color: #ffffff !important;
        fill: currentColor !important;
    }
    .spor-a11y-active-badge {
        position: absolute !important;
        top: -4px !important;
        right: -4px !important;
        background: #10b981 !important;
        color: #ffffff !important;
        font-size: 0.68rem !important;
        font-weight: 800 !important;
        border-radius: 10px !important;
        min-width: 18px !important;
        height: 18px !important;
        padding: 0 4px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        border: 2px solid #ffffff !important;
        box-shadow: 0 2px 5px rgba(0,0,0,0.25) !important;
    }

    /* Erişilebilirlik Paneli (Kompakt Kart - Ekranı Asla Kaplamaz) */
    .spor-a11y-panel.spor-a11y-card,
    .spor-a11y-panel,
    .spor-a11y-card {
        position: fixed !important;
        bottom: 90px !important;
        right: 25px !important;
        width: 320px !important;
        max-width: calc(100vw - 32px) !important;
        max-height: 490px !important;
        background: #ffffff !important;
        border-radius: 20px !important;
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.28), 0 0 0 1px rgba(0, 0, 0, 0.06) !important;
        border: 1px solid #e2e8f0 !important;
        z-index: 999999 !important;
        display: none !important;
        flex-direction: column !important;
        overflow: hidden !important;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
        box-sizing: border-box !important;
    }
    .spor-a11y-panel.active,
    .spor-a11y-card.active {
        display: flex !important;
        animation: a11yCardFadeIn 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
    }
    @keyframes a11yCardFadeIn {
        from { opacity: 0; transform: translateY(12px) scale(0.96); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }
    .spor-a11y-card-header {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        padding: 16px 18px 12px 18px !important;
        border-bottom: 1px solid #f1f5f9 !important;
        background: #ffffff !important;
    }
    .spor-a11y-card-title {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
    }
    .spor-a11y-card-icon {
        width: 28px !important;
        height: 28px !important;
        background: #d4af37 !important;
        color: #ffffff !important;
        border-radius: 8px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 16px !important;
        box-shadow: 0 2px 6px rgba(212, 175, 55, 0.3) !important;
    }
    .spor-a11y-card-title h4 {
        margin: 0 !important;
        font-size: 0.92rem !important;
        font-weight: 800 !important;
        color: #0f172a !important;
        letter-spacing: 0.4px !important;
    }
    .spor-a11y-card-close {
        background: none !important;
        border: none !important;
        font-size: 1.4rem !important;
        color: #94a3b8 !important;
        cursor: pointer !important;
        padding: 0 4px !important;
        line-height: 1 !important;
        transition: color 0.2s ease !important;
    }
    .spor-a11y-card-close:hover {
        color: #ef4444 !important;
    }
    .spor-a11y-card-body {
        padding: 12px 16px 16px 16px !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 10px !important;
        background: #ffffff !important;
    }
    /* Sesli Okuyucu / Ekran Okuyucu Butonu */
    .spor-a11y-tts-card-btn {
        width: 100% !important;
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%) !important;
        border: 1.5px solid #86efac !important;
        border-radius: 12px !important;
        padding: 8px 12px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 8px !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        outline: none !important;
        text-align: left !important;
        user-select: none !important;
        box-shadow: 0 2px 6px rgba(16, 185, 129, 0.08) !important;
    }
    .spor-a11y-tts-card-btn:hover {
        background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%) !important;
        border-color: #22c55e !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.16) !important;
    }
    .spor-a11y-tts-card-btn.active {
        background: linear-gradient(135deg, #059669 0%, #047857 100%) !important;
        border-color: #047857 !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.35) !important;
    }
    .spor-tts-left {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
    }
    .spor-tts-icon {
        font-size: 1.35rem !important;
        line-height: 1 !important;
    }
    .spor-tts-details {
        display: flex !important;
        flex-direction: column !important;
        gap: 1px !important;
    }
    .spor-tts-title {
        font-size: 0.8rem !important;
        font-weight: 800 !important;
        color: #065f46 !important;
        line-height: 1.2 !important;
    }
    .spor-a11y-tts-card-btn.active .spor-tts-title {
        color: #ffffff !important;
    }
    .spor-tts-sub {
        font-size: 0.67rem !important;
        color: #047857 !important;
        line-height: 1.2 !important;
    }
    .spor-a11y-tts-card-btn.active .spor-tts-sub {
        color: #d1fae5 !important;
    }
    .spor-tts-badge {
        background: #059669 !important;
        color: #ffffff !important;
        font-size: 0.68rem !important;
        font-weight: 800 !important;
        padding: 3px 8px !important;
        border-radius: 20px !important;
        letter-spacing: 0.3px !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
    }
    .spor-a11y-tts-card-btn.active .spor-tts-badge {
        background: #ffffff !important;
        color: #dc2626 !important;
        font-weight: 900 !important;
    }
    .spor-a11y-card-grid {
        display: grid !important;
        grid-template-columns: 1fr 1fr !important;
        gap: 8px !important;
    }
    .spor-a11y-grid-btn {
        background: #f8fafc !important;
        border: 1.5px solid #e2e8f0 !important;
        border-radius: 10px !important;
        padding: 8px 6px !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 4px !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        outline: none !important;
        text-decoration: none !important;
        user-select: none !important;
        min-height: 50px !important;
    }
    .spor-a11y-grid-btn:hover {
        background: #fefce8 !important;
        border-color: #93c5fd !important;
        transform: translateY(-1px) !important;
    }
    .spor-a11y-grid-btn.active {
        background: #fefce8 !important;
        border-color: #d4af37 !important;
        box-shadow: 0 0 0 1.5px #d4af37 !important;
    }
    .spor-a11y-grid-icon-text {
        font-size: 1.15rem !important;
        font-weight: 800 !important;
        color: #0f172a !important;
        line-height: 1 !important;
    }
    .spor-a11y-grid-icon {
        font-size: 1.15rem !important;
        line-height: 1 !important;
    }
    .spor-a11y-grid-badge {
        background: #d4af37 !important;
        color: #ffffff !important;
        font-size: 0.68rem !important;
        font-weight: 800 !important;
        padding: 2px 5px !important;
        border-radius: 4px !important;
        line-height: 1 !important;
    }
    .spor-a11y-grid-label {
        font-size: 0.72rem !important;
        font-weight: 700 !important;
        color: #1e293b !important;
        text-align: center !important;
        line-height: 1.15 !important;
    }
    .spor-a11y-grid-btn.active .spor-a11y-grid-label {
        color: #b48811 !important;
        font-weight: 800 !important;
    }
    .spor-a11y-card-reset {
        width: 100% !important;
        padding: 10px !important;
        background: #fff5f5 !important;
        border: 1.5px solid #fed7d7 !important;
        border-radius: 12px !important;
        color: #e53e3e !important;
        font-size: 0.82rem !important;
        font-weight: 800 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        outline: none !important;
    }
    .spor-a11y-card-reset:hover {
        background: #fee2e2 !important;
        border-color: #fca5a5 !important;
        color: #c53030 !important;
        transform: translateY(-1px) !important;
    }
    @media (max-width: 480px) {
        .spor-a11y-fab, .spor-a11y-trigger {
            bottom: 18px !important;
            right: 18px !important;
            width: 48px !important;
            height: 48px !important;
            min-width: 48px !important;
            min-height: 48px !important;
        }
        .spor-a11y-panel.spor-a11y-card,
        .spor-a11y-card {
            bottom: 78px !important;
            right: 16px !important;
            width: calc(100vw - 32px) !important;
        }
        #scrollbutton {
            bottom: 74px !important;
            right: 18px !important;
            width: 42px !important;
            height: 42px !important;
        }
    }

    /* ===== YUKARI ÇIK (SCROLL BUTTON) - KAĞAN AI VE ERİŞİLEBİLİRLİK ÜSTÜ ===== */
    #scrollbutton {
        position: fixed !important;
        bottom: 152px !important;
        right: 28px !important;
        z-index: 99998 !important;
        width: 46px !important;
        height: 46px !important;
        border-radius: 50% !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        background: #111827 !important;
        border: 2px solid #d4af37 !important;
        color: #d4af37 !important;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25) !important;
        font-size: 18px !important;
        cursor: pointer !important;
        transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
        text-decoration: none !important;
        padding: 0 !important;
        outline: none !important;
    }
    body.spor-light-mode #scrollbutton {
        background: #ffffff !important;
        border-color: #d4af37 !important;
        color: #b48811 !important;
        box-shadow: 0 6px 18px rgba(212, 175, 55, 0.28) !important;
    }
    body.spor-light-mode #scrollbutton i {
        color: #b48811 !important;
    }
    #scrollbutton i {
        margin: 0 !important;
        color: #ca8a04 !important;
        transition: color 0.2s ease, transform 0.2s ease !important;
    }
    #scrollbutton:hover {
        background: #d4af37 !important;
        border-color: #d4af37 !important;
        color: #ffffff !important;
        transform: translateY(-3px) scale(1.06) !important;
        box-shadow: 0 10px 25px rgba(212, 175, 55, 0.45) !important;
    }
    #scrollbutton:hover i {
        color: #ffffff !important;
        transform: translateY(-2px) !important;
    }
    body.spor-light-mode #scrollbutton {
        background: #ffffff !important;
        border: 2px solid #cbd5e1 !important;
        color: #0f172a !important;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.12) !important;
    }
    body.spor-light-mode #scrollbutton i {
        color: #0f172a !important;
    }
    body.spor-light-mode #scrollbutton:hover {
        background: #d4af37 !important;
        border-color: #d4af37 !important;
        color: #ffffff !important;
    }
    body.spor-light-mode #scrollbutton:hover i {
        color: #ffffff !important;
    }

    /* ===== ÖZEL RENK PALETİ GELİŞTİRMELERİ (DARK & LIGHT) ===== */
    /* Koyu Tema: Obsidian & Athletic Cobalt (Göz Yormayan Mat Renkler) */
    body:not(.spor-light-mode) {
        background: #090d16 !important;
    }
    body:not(.spor-light-mode) .spor-card,
    body:not(.spor-light-mode) .spor-facility-card,
    body:not(.spor-light-mode) .spor-trainer-card,
    body:not(.spor-light-mode) .spor-price-card {
        background: #111a2e !important;
        border: 1px solid #1e2d4a !important;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.35) !important;
    }
    body:not(.spor-light-mode) .spor-card:hover,
    body:not(.spor-light-mode) .spor-facility-card:hover {
        border-color: rgba(234, 179, 8, 0.45) !important;
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.5), 0 0 20px rgba(234, 179, 8, 0.12) !important;
    }
    body:not(.spor-light-mode) .spor-title-badge {
        background: rgba(212, 175, 55, 0.15) !important;
        color: #eab308 !important;
        border: 1px solid rgba(212, 175, 55, 0.35) !important;
    }

    /* Liderlik Tablosu Göz Yormayan Koyu & Açık Tema */
    .spor-lider-wrap {
        background: #111a2e !important;
        border: 1px solid #1e2d4a !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4) !important;
    }
    .spor-lider-wrap::before {
        display: none !important;
    }
    .spor-lider-baslik h3 {
        color: #f8fafc !important;
        text-shadow: none !important;
    }
    body.spor-light-mode .spor-lider-wrap {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05) !important;
    }
    body.spor-light-mode .spor-lider-baslik h3 {
        color: #0f172a !important;
    }
    body.spor-light-mode .spor-lider-tablo tr {
        border-bottom-color: #f1f5f9 !important;
    }

    /* Açık Tema: Alpine Studio Porcelain & Cobalt */
    body.spor-light-mode {
        background: #f8fafc !important;
    }
    body.spor-light-mode .spor-card,
    body.spor-light-mode .spor-facility-card,
    body.spor-light-mode .spor-trainer-card,
    body.spor-light-mode .spor-price-card {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.06), 0 1px 3px rgba(0, 0, 0, 0.04) !important;
    }
    body.spor-light-mode .spor-card:hover,
    body.spor-light-mode .spor-facility-card:hover {
        border-color: #cbd5e1 !important;
        box-shadow: 0 12px 30px -4px rgba(15, 23, 42, 0.12) !important;
        transform: translateY(-3px) !important;
    }
    body.spor-light-mode .spor-title-badge {
        background: #fefce8 !important;
        color: #b48811 !important;
        border: 1px solid #fde68a !important;
    }

    /* ===================================================================
       KAPSAMLI RESPONSIVE DESIGN (MOBİL & TABLET DÜZENLEMELERİ)
       =================================================================== */
    html, body {
        overflow-x: hidden !important;
        max-width: 100vw !important;
        box-sizing: border-box !important;
    }
    *, *::before, *::after {
        box-sizing: border-box !important;
    }
    img {
        max-width: 100% !important;
        height: auto !important;
    }

    /* Tablet & Mobil Breakpoints */
    @media (max-width: 991px) {
        .topbar {
            padding: 8px 12px !important;
        }
        .topbar .row {
            flex-direction: column !important;
            gap: 10px !important;
            align-items: center !important;
            text-align: center !important;
        }
        .topbar-info, .topbar-social, .topbar [class*="col-"] {
            width: 100% !important;
            justify-content: center !important;
            display: flex !important;
            flex-wrap: wrap !important;
            gap: 10px !important;
            text-align: center !important;
        }
        .middle-header .row {
            align-items: center !important;
            gap: 12px !important;
        }
        .spor-facility-card {
            margin-bottom: 20px !important;
        }
    }

    @media (max-width: 768px) {
        .container {
            padding-left: 16px !important;
            padding-right: 16px !important;
        }
        .spor-section {
            padding: 30px 16px !important;
            margin: 25px 0 !important;
            border-radius: 16px !important;
        }
        .spor-section-title {
            font-size: 1.6rem !important;
            line-height: 1.25 !important;
        }
        .spor-lead {
            font-size: 0.95rem !important;
            margin-bottom: 20px !important;
        }
        .spor-hero-banner {
            padding: 35px 16px !important;
            border-radius: 14px !important;
            margin-bottom: 25px !important;
        }
        .spor-hero-title {
            font-size: 1.85rem !important;
            line-height: 1.25 !important;
        }
        .spor-hero-lead {
            font-size: 0.95rem !important;
            margin-bottom: 20px !important;
        }
        .spor-hero-buttons {
            flex-direction: column !important;
            width: 100% !important;
            gap: 10px !important;
        }
        .spor-hero-buttons a {
            width: 100% !important;
            text-align: center !important;
            padding: 12px 18px !important;
            display: block !important;
        }
        /* 3D Model Bölümü */
        #spor-3d-model-section, .spor-3d-model-wrap {
            padding: 16px 12px !important;
            border-radius: 16px !important;
        }
        #spor-3d-canvas-container, .spor-3d-canvas-wrapper {
            height: 280px !important;
            min-height: 280px !important;
        }
        .spor-3d-controls, .spor-3d-nav {
            flex-wrap: wrap !important;
            gap: 6px !important;
            justify-content: center !important;
            margin-top: 10px !important;
        }
        .spor-3d-controls button, .spor-3d-btn {
            font-size: 0.75rem !important;
            padding: 6px 10px !important;
        }
        /* Tablolar ve Liderlik */
        .spor-lider-tablo, .spor-schedule-table {
            display: block !important;
            width: 100% !important;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch !important;
        }
        .spor-lider-wrap {
            padding: 20px 14px !important;
        }
        .spor-lider-baslik {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 8px !important;
        }
        /* Etkileşim Grid */
        .spor-etkilesim-wrap {
            grid-template-columns: 1fr !important;
            gap: 20px !important;
        }
        .spor-cv-grid {
            grid-template-columns: 1fr !important;
        }
    }

    @media (max-width: 480px) {
        .spor-a11y-fab, .spor-a11y-trigger {
            bottom: 16px !important;
            right: 16px !important;
            width: 44px !important;
            height: 44px !important;
            min-width: 44px !important;
            min-height: 44px !important;
        }
        #scrollbutton {
            bottom: 68px !important;
            right: 18px !important;
            width: 40px !important;
            height: 40px !important;
        }
        .spor-a11y-panel.spor-a11y-card,
        .spor-a11y-card {
            bottom: 68px !important;
            left: 10px !important;
            right: 10px !important;
            width: auto !important;
            max-width: calc(100vw - 20px) !important;
            padding: 12px 14px !important;
        }
        .spor-a11y-card-grid {
            gap: 6px !important;
        }
        .spor-a11y-grid-btn {
            min-height: 46px !important;
            padding: 6px 4px !important;
        }
    }
  
    /* ALTIN SARISI & ŞAMPANYA FİLDİŞİ LÜKS GÜNDÜZ TEMASI (GECE MODUNDA SİYAH) */
    :root {
        --first-theme-color: #d4af37 !important;
        --second-theme-color: #b48811 !important;
    }
    body.spor-light-mode {
        background: linear-gradient(180deg, #fdfbf7 0%, #f8f2e2 100%) !important;
        background-color: #fdfbf7 !important;
        color: #44403c !important;
    }
    body.spor-light-mode p,
    body.spor-light-mode li,
    body.spor-light-mode label,
    body.spor-light-mode td,
    body.spor-light-mode th {
        color: #44403c !important;
    }
    body.spor-light-mode h1,
    body.spor-light-mode h2,
    body.spor-light-mode h3,
    body.spor-light-mode h4,
    body.spor-light-mode h5 {
        color: #1c1917 !important;
    }
    body.spor-light-mode .topbar {
        background: #faf3dc !important;
        border-bottom: 1px solid #e6d298 !important;
        color: #57534e !important;
    }
    body.spor-light-mode .topbar a,
    body.spor-light-mode .topbar span {
        color: #57534e !important;
    }
    body.spor-light-mode .outer-social-icon,
    body.spor-light-mode .main-header {
        background: transparent !important;
        background-color: transparent !important;
    }
    body.spor-light-mode .outer-social-icon::after {
        display: none !important;
    }
    body.spor-light-mode .social-icon {
        display: flex !important;
        align-items: center !important;
        gap: 6px !important;
        white-space: nowrap !important;
    }
    body.spor-light-mode .social-icon i {
        color: #57534e !important;
        margin-left: 0 !important;
        padding: 4px !important;
    }
    body.spor-light-mode .social-icon i:hover {
        color: #b48811 !important;
    }
    body.spor-light-mode .middle-header,
    body.spor-light-mode .header-box,
    body.spor-light-mode #header {
        background: #ffffff !important;
        border-bottom: 2px solid #d4af37 !important;
    }
    body.spor-light-mode .site-title a,
    body.spor-light-mode .primary-navigation ul li a {
        color: #1c1917 !important;
    }
    body.spor-light-mode .primary-navigation ul li.current-menu-item > a,
    body.spor-light-mode .primary-navigation ul li a:hover {
        color: #b48811 !important;
    }
    body.spor-light-mode .spor-section,
    body.spor-light-mode .spor-card,
    body.spor-light-mode .spor-facility-card,
    body.spor-light-mode .spor-trainer-card,
    body.spor-light-mode .spor-price-card {
        background: #ffffff !important;
        border: 1.5px solid #e6d298 !important;
        color: #44403c !important;
        box-shadow: 0 8px 24px rgba(180, 136, 17, 0.08) !important;
    }
    body.spor-light-mode .spor-facility-body h4,
    body.spor-light-mode .spor-card h4,
    body.spor-light-mode .spor-section-title {
        color: #1c1917 !important;
    }
    body.spor-light-mode footer,
    body.spor-light-mode aside#sidebar-footer,
    body.spor-light-mode .footer,
    body.spor-light-mode .copyright-wrapper {
        background: #faf3dc !important;
        color: #44403c !important;
        border-top: 2px solid #d4af37 !important;
    }
    body.spor-light-mode footer h3.widget-title,
    body.spor-light-mode aside#sidebar-footer h3.widget-title {
        color: #1c1917 !important;
    }
    body.spor-light-mode footer a,
    body.spor-light-mode aside#sidebar-footer a,
    body.spor-light-mode .copyright-wrapper p,
    body.spor-light-mode .copyright-wrapper a,
    body.spor-light-mode .footer-wp li,
    body.spor-light-mode .footer-wp a {
        color: #44403c !important;
    }
    body.spor-light-mode footer a:hover,
    body.spor-light-mode aside#sidebar-footer a:hover {
        color: #b48811 !important;
    }
    body.spor-light-mode .footer-wp input[type="submit"],
    body.spor-light-mode .footer-wp .search-submit {
        background: linear-gradient(135deg, #d4af37 0%, #b48811 100%) !important;
        color: #ffffff !important;
        border-color: #926c0a !important;
    }
    body.spor-light-mode .btn-spor-primary {
        background: linear-gradient(135deg, #d4af37 0%, #b48811 100%) !important;
        color: #ffffff !important;
        border-color: #926c0a !important;
        box-shadow: 0 4px 14px rgba(180, 136, 17, 0.28) !important;
    }
    body.spor-light-mode .spor-a11y-fab,
    body.spor-light-mode .spor-a11y-trigger {
        background: linear-gradient(135deg, #d4af37 0%, #b48811 100%) !important;
        color: #ffffff !important;
        border-color: #ffffff !important;
    }
    body.spor-light-mode .spor-a11y-fab-icon {
        color: #ffffff !important;
    }

    /* KUTULAR & FORMLAR: TEMİZ FİLDİŞİ / BEYAZ ZEMİN + ALTIN ÇERÇEVE */
    body.spor-light-mode .spor-card-body > div[style*="background"],
    body.spor-light-mode .spor-trainer-item > div,
    body.spor-light-mode .spor-form-card,
    body.spor-light-mode .spor-referee-banner,
    body.spor-light-mode #farklilik-section,
    body.spor-light-mode .spor-3d-card,
    body.spor-light-mode .spor-cert-box,
    body.spor-light-mode .spor-global-topbar,
    body.spor-light-mode .spor-envato-git-card,
    body.spor-light-mode .spor-envato-git-card .col-lg-5 > div,
    body.spor-light-mode .spor-cv-anlik,
    body.spor-light-mode .spor-cv-saat-wrap,
    body.spor-light-mode .spor-cv-sensor-kart {
        background: #fffdf7 !important;
        background-image: none !important;
        border: 1.5px solid #e6d298 !important;
        color: #44403c !important;
        box-shadow: 0 6px 20px rgba(180, 136, 17, 0.08) !important;
    }
    body.spor-light-mode .spor-cv-pulse-ring {
        background: conic-gradient(var(--cv-renk, #d4af37) 0% var(--cv-pct, 15%), #f3ead3 var(--cv-pct, 15%) 100%) !important;
    }
    body.spor-light-mode .spor-cv-pulse-ic {
        background: #ffffff !important;
        border: 1.5px solid #e6d298 !important;
    }
    body.spor-light-mode .spor-cv-sayi {
        color: #1c1917 !important;
    }
    body.spor-light-mode .spor-cv-sayi-alt,
    body.spor-light-mode .spor-cv-anlik div,
    body.spor-light-mode .spor-cv-anlik strong,
    body.spor-light-mode .spor-envato-git-card div,
    body.spor-light-mode .spor-envato-git-card h3,
    body.spor-light-mode .spor-envato-git-card h5,
    body.spor-light-mode .spor-envato-git-card p {
        color: #44403c !important;
    }
    body.spor-light-mode .spor-envato-git-card h3 {
        color: #1c1917 !important;
    }
    body.spor-light-mode .spor-card-body > div[style*="background"] *,
    body.spor-light-mode .spor-trainer-item > div div,
    body.spor-light-mode .spor-referee-banner p,
    body.spor-light-mode #farklilik-section p,
    body.spor-light-mode .spor-form-card label,
    body.spor-light-mode .spor-3d-card p {
        color: #44403c !important;
    }
    body.spor-light-mode .spor-referee-banner h3,
    body.spor-light-mode #farklilik-section h2,
    body.spor-light-mode .spor-form-card h3,
    body.spor-light-mode .spor-form-card h4,
    body.spor-light-mode .spor-3d-card h2,
    body.spor-light-mode .spor-3d-card h3 {
        color: #1c1917 !important;
    }
    body.spor-light-mode .spor-3d-card {
        background: #faf6ec !important;
        border: 2px solid #d4af37 !important;
    }
    body.spor-light-mode .spor-form-control,
    body.spor-light-mode .spor-phone-input-wrapper {
        background: #ffffff !important;
        border: 1.5px solid #e6d298 !important;
        color: #1c1917 !important;
    }
    body.spor-light-mode .spor-phone-number-input {
        color: #1c1917 !important;
    }
    body.spor-light-mode .spor-cal-slot {
        background: #fefce8 !important;
        border: 1px solid #d4af37 !important;
        color: #855e02 !important;
    }
    body.spor-light-mode .spor-cal-slot:hover,
    body.spor-light-mode .spor-cal-slot.selected {
        background: #d4af37 !important;
        color: #ffffff !important;
    }
    .spor-cal-slot-full {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 800;
        background: #fee2e2 !important;
        border: 1.5px solid #ef4444 !important;
        color: #b91c1c !important;
        cursor: not-allowed !important;
        opacity: 0.92;
        user-select: none;
        text-decoration: line-through;
    }
    .spor-trainer-price-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, #d4af37 0%, #b48811 100%);
        color: #ffffff !important;
        font-size: 0.85rem;
        font-weight: 800;
        padding: 5px 12px;
        border-radius: 20px;
        margin: 6px 0 10px;
        box-shadow: 0 3px 10px rgba(180, 136, 17, 0.25);
    }
    #spor_pt_time option:disabled,
    #spor_pt_time option.spor-opt-full {
        background: #fee2e2 !important;
        color: #b91c1c !important;
        font-weight: 800 !important;
    }
    body.spor-light-mode .spor-hero-banner {
        background-color: #fdfbf7 !important;
        border: 2px solid #d4af37 !important;
    }
    body.spor-light-mode .spor-title-badge,
    body.spor-light-mode .spor-referee-badge,
    body.spor-light-mode .spor-card-badge,
    body.spor-light-mode .spor-facility-badge {
        background: #fefce8 !important;
        color: #926c0a !important;
        border: 1px solid #d4af37 !important;
    }

    /* ===== KAĞAN AI BUTONU (ERİŞİLEBİLİRLİK ÜSTÜNDE) & SOHBET PENCERESİ ===== */
    #sporKaganAiBtn {
        position: fixed !important;
        bottom: 88px !important;
        right: 25px !important;
        z-index: 999999 !important;
        height: 46px !important;
        padding: 0 14px !important;
        border-radius: 24px !important;
        background: linear-gradient(135deg, #d4af37 0%, #eab308 100%) !important;
        color: #0f172a !important;
        border: 2px solid #ffffff !important;
        box-shadow: 0 8px 24px rgba(212, 175, 55, 0.45), 0 2px 6px rgba(0,0,0,0.15) !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        font-weight: 800 !important;
        font-size: 0.82rem !important;
        cursor: pointer !important;
        transition: transform 0.25s ease, box-shadow 0.25s ease !important;
    }
    #sporKaganAiBtn:hover {
        transform: scale(1.06) translateY(-2px) !important;
        box-shadow: 0 12px 28px rgba(212, 175, 55, 0.6) !important;
    }
    #sporKaganAiPanel {
        position: fixed !important;
        bottom: 146px !important;
        right: 25px !important;
        width: 350px !important;
        max-width: calc(100vw - 32px) !important;
        height: 460px !important;
        max-height: calc(100vh - 180px) !important;
        background: #ffffff !important;
        border: 2px solid #d4af37 !important;
        border-radius: 20px !important;
        box-shadow: 0 20px 50px rgba(0,0,0,0.22) !important;
        z-index: 999999 !important;
        display: none !important;
        flex-direction: column !important;
        overflow: hidden !important;
    }
    #sporKaganAiPanel.active {
        display: flex !important;
        animation: a11yCardFadeIn 0.25s ease !important;
    }
    body:not(.spor-light-mode) #sporKaganAiPanel {
        background: #111827 !important;
        color: #f8fafc !important;
    }
    .spor-ai-header {
        background: linear-gradient(135deg, #d4af37 0%, #eab308 100%);
        color: #0f172a;
        padding: 13px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-weight: 800;
    }
    .spor-ai-messages {
        flex: 1;
        overflow-y: auto;
        padding: 14px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        font-size: 0.86rem;
    }
    .spor-ai-msg {
        max-width: 85%;
        padding: 9px 13px;
        border-radius: 14px;
        line-height: 1.45;
    }
    .spor-ai-msg.bot {
        align-self: flex-start;
        background: #fefce8;
        border: 1px solid #e5d5a3;
        color: #1e293b;
    }
    body:not(.spor-light-mode) .spor-ai-msg.bot {
        background: #1e293b;
        border-color: #334155;
        color: #f8fafc;
    }
    .spor-ai-msg.user {
        align-self: flex-end;
        background: #d4af37;
        color: #0f172a;
        font-weight: 600;
    }
    .spor-ai-chips {
        padding: 6px 12px;
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        border-top: 1px solid #f1f5f9;
    }
    .spor-ai-chip {
        background: #fefce8;
        border: 1px solid #d4af37;
        color: #78350f;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 4px 9px;
        border-radius: 12px;
        cursor: pointer;
    }
    .spor-ai-input-row {
        display: flex;
        gap: 8px;
        padding: 10px 12px;
        border-top: 1px solid #e2e8f0;
    }
    .spor-ai-input-row input {
        flex: 1;
        border: 1.5px solid #e5d5a3;
        border-radius: 10px;
        padding: 8px 10px;
        font-size: 0.85rem;
        outline: none;
    }
    .spor-ai-input-row button {
        background: #d4af37;
        color: #0f172a;
        border: none;
        border-radius: 10px;
        padding: 8px 14px;
        font-weight: 800;
        cursor: pointer;
    }

    /* ===== SALON FOTOĞRAF KARUSELİ (HOVER + SAĞ/SOL OK) ===== */
    .spor-court-carousel {
        position: relative;
        width: 100%;
        height: 220px;
        overflow: hidden;
    }
    .spor-court-carousel img.spor-carousel-slide {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0;
        transition: opacity 0.35s ease;
    }
    .spor-court-carousel img.spor-carousel-slide.active {
        opacity: 1;
    }
    .spor-carousel-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 4;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.92);
        border: 1.5px solid #d4af37;
        color: #0f172a;
        font-size: 16px;
        font-weight: 900;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        opacity: 0;
        transition: opacity 0.25s ease, background 0.2s ease, transform 0.2s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    .spor-court-carousel:hover .spor-carousel-arrow {
        opacity: 1;
    }
    .spor-carousel-arrow:hover {
        background: #d4af37;
        color: #0f172a;
        transform: translateY(-50%) scale(1.08);
    }
    .spor-carousel-prev { left: 10px; }
    .spor-carousel-next { right: 10px; }
    .spor-carousel-dots {
        position: absolute;
        bottom: 10px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 4;
        display: flex;
        gap: 6px;
        background: rgba(15,23,42,0.45);
        padding: 4px 8px;
        border-radius: 12px;
    }
    .spor-carousel-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: rgba(255,255,255,0.5);
        cursor: pointer;
        transition: background 0.2s ease, transform 0.2s ease;
    }
    .spor-carousel-dot.active {
        background: #facc15;
        transform: scale(1.2);
    }

    /* GECE MODU HERO KONTRASTI */
    body:not(.spor-light-mode) .spor-hero-banner {
        background-color: #0b0f17 !important;
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.5) !important;
    }
    body:not(.spor-light-mode) .spor-hero-banner::after {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(9, 13, 22, 0.72);
        z-index: 1;
        pointer-events: none;
    }
    body:not(.spor-light-mode) .spor-hero-title {
        color: #ffffff !important;
        text-shadow: 0 2px 12px rgba(0,0,0,0.6) !important;
    }
    body:not(.spor-light-mode) .spor-hero-lead {
        color: #e2e8f0 !important;
        text-shadow: none !important;
    }

    /* ===== MASAÜSTÜ MENÜ BAŞLIKLARI TEK SATIR (YAN YANA) ===== */
    @media screen and (min-width: 1001px) {
        .middle-header .row {
            align-items: center;
        }
        .middle-header .logo {
            margin: 12px 0;
        }
        .middle-header .logo .site-title {
            white-space: nowrap;
            margin-bottom: 0;
        }
        .middle-header .primary-navigation ul.mobile_nav {
            display: flex;
            flex-wrap: nowrap;
            align-items: center;
            justify-content: flex-end;
            gap: 4px;
        }
        .middle-header .primary-navigation ul.mobile_nav > li {
            display: inline-flex;
            align-items: center;
            flex: 0 0 auto;
        }
        .middle-header .primary-navigation ul.mobile_nav > li > a {
            white-space: nowrap;
            padding: 8px 12px;
            font-size: 15px;
        }
    }
    @media screen and (min-width: 1001px) and (max-width: 1199px) {
        .middle-header .logo .site-title {
            font-size: 19px;
        }
        .middle-header .primary-navigation ul.mobile_nav > li > a {
            padding: 8px 6px;
            font-size: 13px;
            letter-spacing: 0.4px;
        }
    }
    @media screen and (min-width: 1200px) and (max-width: 1399px) {
        .middle-header .logo .site-title {
            font-size: 22px;
        }
        .middle-header .primary-navigation ul.mobile_nav > li > a {
            padding: 8px 9px;
            font-size: 14.5px;
            letter-spacing: 0.5px;
        }
    }

    /* ===== KOYU & AYDINLIK TEMA KONTRAST DÜZELTMELERİ ===== */
    body:not(.spor-light-mode) .content_box > h1,
    body:not(.spor-light-mode) .content_box > h2,
    body:not(.spor-light-mode) .content_box > h3,
    body:not(.spor-light-mode) main#skip_content h1:not(.spor-hero-title),
    body:not(.spor-light-mode) main#skip_content .page-title,
    body:not(.spor-light-mode) main#skip_content .entry-title,
    body:not(.spor-light-mode) main#skip_content .main-wrapper > h1,
    body:not(.spor-light-mode) main#skip_content .main-wrapper > h2,
    body:not(.spor-light-mode) .new-text > h1,
    body:not(.spor-light-mode) .new-text > h2,
    body:not(.spor-light-mode) .new-text > h3,
    body:not(.spor-light-mode) .spor-facility-body h4,
    body:not(.spor-light-mode) .spor-trainer-card h3,
    body:not(.spor-light-mode) .spor-trainer-card h4,
    body:not(.spor-light-mode) .mainbox h2,
    body:not(.spor-light-mode) .mainbox h2 a,
    body:not(.spor-light-mode) #sidebar h3.widget-title,
    body:not(.spor-light-mode) .spor-sub-title,
    body:not(.spor-light-mode) .spor-inner-booking-box h4,
    body:not(.spor-light-mode) .spor-mini-trainer-name {
        color: #f8fafc !important;
    }
    body:not(.spor-light-mode) .new-text > p,
    body:not(.spor-light-mode) .content_box > p {
        color: #cbd5e1 !important;
    }

    body.spor-light-mode .content_box > h1,
    body.spor-light-mode .content_box > h2,
    body.spor-light-mode .content_box > h3,
    body.spor-light-mode main#skip_content h1:not(.spor-hero-title),
    body.spor-light-mode main#skip_content .page-title,
    body.spor-light-mode main#skip_content .entry-title,
    body.spor-light-mode main#skip_content .main-wrapper > h1,
    body.spor-light-mode main#skip_content .main-wrapper > h2,
    body.spor-light-mode .new-text > h1,
    body.spor-light-mode .new-text > h2,
    body.spor-light-mode .new-text > h3,
    body.spor-light-mode .spor-facility-body h4,
    body.spor-light-mode .spor-trainer-card h3,
    body.spor-light-mode .spor-trainer-card h4,
    body.spor-light-mode .mainbox h2,
    body.spor-light-mode .mainbox h2 a,
    body.spor-light-mode #sidebar h3.widget-title,
    body.spor-light-mode .spor-sub-title,
    body.spor-light-mode .spor-inner-booking-box h4,
    body.spor-light-mode .spor-mini-trainer-name {
        color: #1c1917 !important;
    }
    body.spor-light-mode .new-text > p,
    body.spor-light-mode .content_box > p {
        color: #44403c !important;
    }
    body.spor-light-mode .spor-filter-label {
        color: #44403c !important;
    }
    body.spor-light-mode .spor-inner-booking-box {
        background: #fffdf7 !important;
        border: 1.5px solid #e6d298 !important;
    }
    body.spor-light-mode .spor-court-specs {
        background: #fefce8 !important;
        border: 1px solid #e5d5a3 !important;
        color: #1e293b !important;
    }
    body.spor-light-mode .spor-farklilik-btn {
        border-color: #d4af37 !important;
        color: #926c0a !important;
        background: #fffdf7 !important;
    }
    body.spor-light-mode .spor-farklilik-btn:hover {
        background: #d4af37 !important;
        color: #ffffff !important;
    }
    body.spor-light-mode #bmi-section {
        background: #ffffff !important;
        border-color: #e6d298 !important;
    }
    body.spor-light-mode .spor-bmi-result-box {
        background: #fffdf7 !important;
        border: 1.5px solid #e6d298 !important;
    }
    body.spor-light-mode .spor-bmi-ideal-box {
        background: #ffffff !important;
        border: 1px solid #e6d298 !important;
    }
    body.spor-light-mode .spor-bmi-label,
    body.spor-light-mode .spor-bmi-scale-labels,
    body.spor-light-mode .spor-bmi-advice {
        color: #57534e !important;
    }
    body.spor-light-mode .spor-bmi-ideal-row {
        color: #44403c !important;
    }
    body.spor-light-mode .spor-bmi-ideal-row strong {
        color: #1c1917 !important;
    }
    body.spor-light-mode .spor-bmi-marker {
        border-color: #ffffff !important;
        box-shadow: 0 0 0 1.5px #1c1917 !important;
    }

    /* ===== TOPBAR KULLANICI GİRİŞ / KAYIT (WORDPRESS UYUMLU) ===== */
    .spor-auth-topbar {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-left: 8px;
        flex-shrink: 0;
        white-space: nowrap;
    }
    .spor-auth-btn,
    .spor-auth-user-pill {
        display: inline-flex !important;
        align-items: center !important;
        gap: 5px !important;
        height: 30px !important;
        padding: 0 11px !important;
        border-radius: 20px !important;
        font-size: 0.74rem !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        text-decoration: none !important;
        cursor: pointer !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
        transition: all 0.2s ease !important;
    }
    .spor-auth-login-btn {
        background: rgba(255, 255, 255, 0.08) !important;
        border: 1.5px solid rgba(255, 255, 255, 0.22) !important;
        color: #ffffff !important;
    }
    .spor-auth-login-btn:hover {
        border-color: #d4af37 !important;
        color: #facc15 !important;
    }
    .spor-auth-reg-btn,
    .spor-auth-admin-btn {
        background: linear-gradient(135deg, #d4af37 0%, #b48811 100%) !important;
        border: 1.5px solid #d4af37 !important;
        color: #ffffff !important;
    }
    .spor-auth-reg-btn:hover,
    .spor-auth-admin-btn:hover {
        filter: brightness(1.08);
        transform: translateY(-1px);
    }
    .spor-auth-user-pill {
        background: rgba(212, 175, 55, 0.16) !important;
        border: 1.5px solid rgba(212, 175, 55, 0.45) !important;
        color: #facc15 !important;
        cursor: default !important;
    }
    .spor-auth-logout-btn {
        background: rgba(239, 68, 68, 0.16) !important;
        border: 1.5px solid rgba(239, 68, 68, 0.45) !important;
        color: #fca5a5 !important;
    }
    .spor-auth-logout-btn:hover {
        background: #dc2626 !important;
        border-color: #dc2626 !important;
        color: #ffffff !important;
    }
    body.spor-light-mode .spor-auth-login-btn {
        background: #f1f5f9 !important;
        border-color: #cbd5e1 !important;
        color: #1c1917 !important;
    }
    body.spor-light-mode .spor-auth-login-btn:hover {
        border-color: #d4af37 !important;
        color: #926c0a !important;
    }
    body.spor-light-mode .spor-auth-user-pill {
        background: #fefce8 !important;
        border-color: #d4af37 !important;
        color: #926c0a !important;
    }
    body.spor-light-mode .spor-auth-logout-btn {
        background: #fef2f2 !important;
        border-color: #fecaca !important;
        color: #b91c1c !important;
    }

    /* Modal Giriş / Kayıt Penceresi */
    #sporAuthModal {
        position: fixed;
        inset: 0;
        z-index: 9999999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(2, 6, 23, 0.76);
        backdrop-filter: blur(4px);
    }
    #sporAuthModal.is-open {
        display: flex;
    }
    .spor-auth-modal-card {
        width: 100%;
        max-width: 440px;
        background: #111827;
        border: 1.5px solid #2a374a;
        border-radius: 20px;
        padding: 26px;
        color: #f8fafc;
        position: relative;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55);
    }
    body.spor-light-mode .spor-auth-modal-card {
        background: #ffffff;
        border-color: #e6d298;
        color: #1c1917;
    }
    .spor-auth-modal-close {
        position: absolute;
        top: 14px;
        right: 14px;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: 1px solid #334155;
        background: rgba(148, 163, 184, 0.14);
        color: #94a3b8;
        font-size: 1.2rem;
        line-height: 1;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .spor-auth-modal-tabs {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        background: rgba(15, 23, 42, 0.55);
        padding: 5px;
        border-radius: 12px;
        margin-bottom: 18px;
    }
    body.spor-light-mode .spor-auth-modal-tabs {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }
    .spor-auth-tab-btn {
        border: none;
        background: transparent;
        color: #94a3b8;
        font-weight: 700;
        font-size: 0.9rem;
        padding: 9px 12px;
        border-radius: 9px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .spor-auth-tab-btn.active {
        background: linear-gradient(135deg, #d4af37 0%, #b48811 100%);
        color: #ffffff;
    }
    body.spor-light-mode .spor-auth-modal-card label {
        color: #44403c !important;
    }

</style>
</head>
<body <?php body_class(); ?>>
  <?php if ( function_exists( 'wp_body_open' ) ) {
    wp_body_open();
  } else {
    do_action( 'wp_body_open' );
  } ?>

  <!-- ŞİMŞEK ENERJİ ARKA PLAN -->
  <div id="spor-simsek-bg" aria-hidden="true">
    <!-- Lightning bolt SVGs will be injected by JS below -->
  </div>
  <script>
  (function(){
    var container = document.getElementById('spor-simsek-bg');
    if (!container) return;

    // Şimşek bolt SVG path
    var boltPath = 'M13 2L3 14h8l-2 10 12-16h-8z';
    // Top SVG (daha büyük, farklı)
    var boltPath2 = 'M11.5 1L2 14h7.5L7 23l14-14h-8z';

    var configs = [
      { x:  5, y: 10, size: 48, rot: -15, maxOp: 0.12, dur: 9,  delay: 0,   color: '#d4af37', glow: 'rgba(212,175,55,0.55)', path: boltPath  },
      { x: 18, y: 70, size: 36, rot:  10, maxOp: 0.10, dur: 12, delay: 2,   color: '#facc15', glow: 'rgba(250,204,21,0.55)', path: boltPath2 },
      { x: 32, y: 25, size: 56, rot: -8,  maxOp: 0.09, dur: 15, delay: 1,   color: '#eab308', glow: 'rgba(234,179,8,0.6)',   path: boltPath  },
      { x: 50, y: 60, size: 42, rot:  20, maxOp: 0.11, dur: 10, delay: 4,   color: '#d4af37', glow: 'rgba(212,175,55,0.5)',  path: boltPath2 },
      { x: 65, y: 15, size: 64, rot: -12, maxOp: 0.08, dur: 13, delay: 3,   color: '#facc15', glow: 'rgba(250,204,21,0.45)', path: boltPath  },
      { x: 78, y: 80, size: 40, rot:  5,  maxOp: 0.13, dur: 11, delay: 5,   color: '#fde047', glow: 'rgba(253,224,71,0.55)', path: boltPath2 },
      { x: 88, y: 40, size: 52, rot: -20, maxOp: 0.10, dur: 14, delay: 6,   color: '#d4af37', glow: 'rgba(212,175,55,0.55)', path: boltPath  },
      { x: 92, y: 10, size: 32, rot:  15, maxOp: 0.07, dur: 16, delay: 7,   color: '#eab308', glow: 'rgba(234,179,8,0.45)',  path: boltPath2 },
      { x: 42, y: 85, size: 60, rot: -6,  maxOp: 0.09, dur: 18, delay: 1.5, color: '#d4af37', glow: 'rgba(212,175,55,0.45)', path: boltPath  },
      { x: 25, y: 50, size: 44, rot:  18, maxOp: 0.08, dur: 20, delay: 8,   color: '#facc15', glow: 'rgba(250,204,21,0.4)',  path: boltPath2 },
      { x: 72, y: 55, size: 50, rot: -3,  maxOp: 0.11, dur: 17, delay: 9,   color: '#eab308', glow: 'rgba(234,179,8,0.5)',   path: boltPath  },
      { x: 55, y: 5,  size: 38, rot:  25, maxOp: 0.08, dur: 11, delay: 10,  color: '#d4af37', glow: 'rgba(212,175,55,0.45)', path: boltPath2 },
    ];

    configs.forEach(function(c) {
      var el = document.createElement('div');
      el.className = 'spor-simsek-logo';
      el.style.left   = c.x + '%';
      el.style.top    = c.y + '%';
      el.style.setProperty('--rot',      c.rot + 'deg');
      el.style.setProperty('--max-op',   c.maxOp);
      el.style.setProperty('--glow-color', c.glow);
      el.style.animationDuration  = c.dur + 's';
      el.style.animationDelay     = c.delay + 's';

      var ns = 'http://www.w3.org/2000/svg';
      var svg = document.createElementNS(ns, 'svg');
      svg.setAttribute('viewBox', '0 0 24 24');
      svg.setAttribute('width',  c.size);
      svg.setAttribute('height', c.size);
      svg.style.filter = 'drop-shadow(0 0 8px ' + c.glow + ') drop-shadow(0 0 24px ' + c.glow + ')';
      svg.style.animation = 'simsekPulse ' + (c.dur * 0.6) + 's ease-in-out infinite ' + c.delay + 's';
      svg.style.setProperty('--glow-color', c.glow);
      var path = document.createElementNS(ns, 'path');
      path.setAttribute('d', c.path);
      path.setAttribute('fill', c.color);
      svg.appendChild(path);
      el.appendChild(svg);
      container.appendChild(el);
    });
  })();
  </script>
  <?php if(get_theme_mod('sports_league_preloader',false) != '' || get_theme_mod( 'sports_league_display_preloader',false) != ''){ ?>
    <div class="frame w-100 h-100">
      <div class="loader">
        <div class="dot-1"></div>
        <div class="dot-2"></div>
        <div class="dot-3"></div>
      </div>
    </div>
  <?php }?>
  <header role="banner" class="header-box">
    <a class="screen-reader-text skip-link" href="#skip_content"><?php esc_html_e( 'Skip to content', 'sports-league' ); ?></a>

  <div id="header">
    <?php if( get_theme_mod('sports_league_show_topbar',true) != ''){ ?>
      <div class="topbar">
        <div class="container">
          <div class="row"> 
            <div class="col-lg col-md-7 col-12 align-self-center text-contents">
              <?php if(get_theme_mod('sports_league_get_tickets') != '' || get_theme_mod('sports_league_get_tickets_url') != ''){ ?>
                  <a href="<?php echo esc_url(get_theme_mod('sports_league_get_tickets_url')) ?>" class="ticket-text me-3"><?php echo esc_html(get_theme_mod('sports_league_get_tickets',''));?><span class="screen-reader-text"><?php echo esc_html(get_theme_mod('sports_league_get_tickets')) ?></span></a>
              <?php }?>
              <?php if(get_theme_mod('sports_league_track_delivery') != '' || get_theme_mod('sports_league_track_delivery_url') != ''){ ?>
                  <a href="<?php echo esc_url(get_theme_mod('sports_league_track_delivery_url')) ?>" class="me-3 delivery-text"><?php echo esc_html(get_theme_mod('sports_league_track_delivery',''));?><span class="screen-reader-text"><?php echo esc_html(get_theme_mod('sports_league_track_delivery')) ?></span></a>
              <?php }?>
              <?php if(get_theme_mod('sports_league_news_text') != ''){ ?>
                  <a class="me-3"><?php echo esc_html('NEWS :', 'sports-league'); ?><?php echo esc_html(get_theme_mod('sports_league_news_text',''));?><span class="screen-reader-text"><?php echo esc_html(get_theme_mod('sports_league_news_text')) ?></span></a>
              <?php }?>
            </div>  
            <div class="col-lg-auto col-md-5 col-12 align-self-center text-center" style="display:flex;align-items:center;justify-content:flex-end;gap:8px;flex-wrap:wrap;">   
                <?php if( get_theme_mod('sports_league_facebook_url') != '' || get_theme_mod( 'sports_league_twitter_url') != '' || get_theme_mod( 'sports_league_instagram_url') != '' || get_theme_mod( 'sports_league_pinterest_url') != ''){ ?>
                  <div class="outer-social-icon ">
                    <?php if (get_theme_mod('sports_league_show_icons', true)){ ?>  
                      <div class="social-icon">
                        <?php if(get_theme_mod('sports_league_facebook_url') != ''){ ?>
                          <a target="_blank" href="<?php echo esc_url(get_theme_mod('sports_league_facebook_url')); ?>"><?php echo esc_html('FOLLOW US :', 'sports-league'); ?><i class="<?php echo esc_attr(get_theme_mod('sports_league_facebook_icon','fab fa-facebook-f')); ?>"></i><span class="screen-reader-text"><?php echo esc_html('Facebook', 'sports-league'); ?></span></a>
                        <?php }?>
                        <?php if(get_theme_mod('sports_league_twitter_url') != ''){ ?>
                          <a target="_blank" href="<?php echo esc_url(get_theme_mod('sports_league_twitter_url')); ?>"><i class="<?php echo esc_attr(get_theme_mod('sports_league_twitter_icon','fab fa-twitter')); ?>"></i><span class="screen-reader-text"><?php echo esc_html('Twitter', 'sports-league'); ?></span></a>
                        <?php }?>
                        <?php if(get_theme_mod('sports_league_instagram_url') != ''){ ?>
                          <a target="_blank" href="<?php echo esc_url(get_theme_mod('sports_league_instagram_url')); ?>"><i class="<?php echo esc_attr(get_theme_mod('sports_league_instagram_icon','fab fa-instagram')); ?>"></i><span class="screen-reader-text"><?php echo esc_html('Instagram', 'sports-league'); ?></span></a>
                        <?php }?>
                        <?php if(get_theme_mod('sports_league_pinterest_url') != ''){ ?>
                          <a target="_blank" href="<?php echo esc_url(get_theme_mod('sports_league_pinterest_url')); ?>"><i class="<?php echo esc_attr(get_theme_mod('sports_league_pinterest_icon','fab fa-pinterest-p')); ?>"></i><span class="screen-reader-text"><?php echo esc_html('Pinterest', 'sports-league'); ?></span></a>
                        <?php }?>
                      </div>
                    <?php }?>  
                  </div>
                <?php } ?>

                <!-- TOPBAR ERİŞİLEBİLİRLİK BUTONU -->
                <button id="spor-topbar-a11y" class="spor-topbar-a11y-btn" onclick="if(window.sporToggleA11y) sporToggleA11y(); else { var t = document.getElementById('sporA11yTrigger'); if(t) t.click(); }" type="button" title="Erişilebilirlik Menüsü (Alt + A)" aria-label="Erişilebilirlik Menüsü">
                    <span class="spor-topbar-a11y-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align: -2px;">
                            <circle cx="12" cy="12" r="10" stroke-width="1.8"/>
                            <circle cx="12" cy="6.8" r="1.5" fill="currentColor" stroke="none"/>
                            <path d="M6.5 10.5c3.5-1 7.5-1 11 0"/>
                            <path d="M12 10.5v4.5"/>
                            <path d="M9.5 19.5l2.5-4.5 2.5 4.5"/>
                        </svg>
                    </span>
                    <span class="spor-topbar-a11y-text">Erişilebilirlik</span>
                </button>

                <!-- MODERN KARANLIK / AYDINLIK MOD TOGGLE -->
                <button id="spor-tema-toggle" class="spor-theme-toggle" onclick="sporTemaToggle()" type="button" role="switch" aria-checked="false" title="Tema Değiştir (Karanlık / Aydınlık)" aria-label="Tema Değiştir (Karanlık / Aydınlık)">
                    <span class="spor-toggle-track">
                        <!-- Gece Modu: Işıldayan Yıldızlar -->
                        <span class="spor-toggle-stars" aria-hidden="true">
                            <span class="spor-star spor-star-1"></span>
                            <span class="spor-star spor-star-2"></span>
                            <span class="spor-star spor-star-3"></span>
                        </span>
                        <!-- Gündüz Modu: Yumuşak Bulutlar -->
                        <span class="spor-toggle-clouds" aria-hidden="true">
                            <span class="spor-cloud spor-cloud-1"></span>
                            <span class="spor-cloud spor-cloud-2"></span>
                        </span>
                        <!-- Kayan Başlık (Knob) ve SVG İkonlar -->
                        <span class="spor-toggle-knob">
                            <!-- Hilal Ay İkonu -->
                            <svg class="spor-knob-icon spor-icon-moon" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                            </svg>
                            <!-- Güneş İkonu -->
                            <svg class="spor-knob-icon spor-icon-sun" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="4"></circle>
                                <line x1="12" y1="2" x2="12" y2="4"></line>
                                <line x1="12" y1="20" x2="12" y2="22"></line>
                                <line x1="4.93" y1="4.93" x2="6.34" y2="6.34"></line>
                                <line x1="17.66" y1="17.66" x2="19.07" y2="19.07"></line>
                                <line x1="2" y1="12" x2="4" y2="12"></line>
                                <line x1="20" y1="12" x2="22" y2="12"></line>
                                <line x1="4.93" y1="19.07" x2="6.34" y2="17.66"></line>
                                <line x1="17.66" y1="6.34" x2="19.07" y2="4.93"></line>
                            </svg>
                        </span>
                    </span>
                    <span id="spor-tema-ikon" style="display:none;" aria-hidden="true">🌙</span>
                    <span id="spor-tema-yazi" class="screen-reader-text" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;">Aydınlık</span>
                </button>

                <!-- TR / EN DİL TOGGLE -->
                <div id="spor-dil-toggle" role="group" aria-label="Dil seçici">
                    <button class="spor-dil-btn aktif" id="spor-dil-tr" onclick="sporDilSec('tr')" aria-label="Türkçe">TR</button>
                    <span class="spor-dil-sep">|</span>
                    <button class="spor-dil-btn" id="spor-dil-en" onclick="sporDilSec('en')" aria-label="English">EN</button>
                </div>

                <!-- KULLANICI GİRİŞ / KAYIT (WORDPRESS UYUMLU) -->
                <div id="spor-auth-topbar" class="spor-auth-topbar">
                    <?php if ( is_user_logged_in() ) :
                        $spor_cur_user = wp_get_current_user();
                        $spor_display  = ! empty( $spor_cur_user->display_name ) ? $spor_cur_user->display_name : $spor_cur_user->user_login;
                    ?>
                        <span class="spor-auth-user-pill" title="<?php echo esc_attr( $spor_cur_user->user_email ); ?>">
                            <span aria-hidden="true">👤</span>
                            <span><?php echo esc_html( $spor_display ); ?></span>
                        </span>
                        <?php if ( current_user_can( 'manage_options' ) ) : ?>
                            <a href="<?php echo esc_url( admin_url() ); ?>" class="spor-auth-btn spor-auth-admin-btn" title="WordPress Admin Paneli" data-tr="⚙️ Admin" data-en="⚙️ Admin">⚙️ Admin</a>
                        <?php endif; ?>
                        <a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>" class="spor-auth-btn spor-auth-logout-btn" title="Çıkış Yap" data-tr="Çıkış" data-en="Logout">Çıkış</a>
                    <?php else : ?>
                        <button type="button" class="spor-auth-btn spor-auth-login-btn" onclick="if(window.sporOpenAuthModal){ sporOpenAuthModal('login'); } else { window.location.href='<?php echo esc_url( wp_login_url( home_url( '/' ) ) ); ?>'; }" data-tr="👤 Giriş" data-en="👤 Login">👤 Giriş</button>
                        <button type="button" class="spor-auth-btn spor-auth-reg-btn" onclick="if(window.sporOpenAuthModal){ sporOpenAuthModal('register'); } else { window.location.href='<?php echo esc_url( wp_registration_url() ); ?>'; }" data-tr="Kayıt Ol" data-en="Register">Kayıt Ol</button>
                    <?php endif; ?>
                </div>

                <script>
                /* ===== TEMA TOGGLE ===== */
                (function(){
                    var mod = localStorage.getItem('spor_tema') || 'light';
                    if (mod === 'light') {
                        document.documentElement.classList.add('spor-light-mode-html');
                        document.addEventListener('DOMContentLoaded', function(){
                            document.body.classList.add('spor-light-mode');
                            var toggle = document.getElementById('spor-tema-toggle');
                            var ikon = document.getElementById('spor-tema-ikon');
                            var yazi = document.getElementById('spor-tema-yazi');
                            if(toggle) toggle.setAttribute('aria-checked', 'true');
                            if(ikon) ikon.textContent = '☀️';
                            if(yazi) yazi.textContent = sporDilMetin('light_label');
                        });
                    }
                })();
                function sporTemaToggle() {
                    var body = document.body;
                    var toggle = document.getElementById('spor-tema-toggle');
                    var ikon = document.getElementById('spor-tema-ikon');
                    var yazi = document.getElementById('spor-tema-yazi');
                    if (body.classList.contains('spor-light-mode')) {
                        body.classList.remove('spor-light-mode');
                        localStorage.setItem('spor_tema', 'dark');
                        if(toggle) {
                            toggle.setAttribute('aria-checked', 'false');
                            toggle.setAttribute('title', 'Aydınlık moda geç');
                        }
                        if(ikon) ikon.textContent = '🌙';
                        if(yazi) yazi.textContent = sporDilMetin('dark_label');
                    } else {
                        body.classList.add('spor-light-mode');
                        localStorage.setItem('spor_tema', 'light');
                        if(toggle) {
                            toggle.setAttribute('aria-checked', 'true');
                            toggle.setAttribute('title', 'Karanlık moda geç');
                        }
                        if(ikon) ikon.textContent = '☀️';
                        if(yazi) yazi.textContent = sporDilMetin('light_label');
                    }
                }
                </script>
                <script src="<?php echo esc_url(get_template_directory_uri() . '/spor-translations.js?v=' . filemtime(get_template_directory() . '/spor-translations.js')); ?>"></script>
            </div>
          </div>
        </div>
      </div>
    <?php }?>
  </div>
    <!-- Middle Header -->
  <div class="middle-header">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-auto col-md-8 col-8 align-self-center">
          <div class="logo">
            <div class="row">
              <div class="<?php if( get_theme_mod( 'sports_league_site_logo_inline') != '') { ?>col-lg-5 col-md-5 col-5<?php } else { ?>col-lg-12 col-md-12 <?php } ?>">
                <?php if ( has_custom_logo() ) : ?>
                  <div class="site-logo"><?php the_custom_logo(); ?></div>
                <?php endif; ?>
              </div>
              <div class="<?php if( get_theme_mod( 'sports_league_site_logo_inline') != '') { ?>col-lg-7 col-md-7 col-7 site-logo-inline"<?php } else { ?>col-lg-12 col-md-12 <?php } ?>">
                <?php $blog_info = get_bloginfo( 'name' ); ?>
                <?php if ( ! empty( $blog_info ) ) : ?>
                  <?php if( get_theme_mod('sports_league_site_title_enable',true) != ''){ ?>
                    <?php if ( is_front_page() && is_home() ) : ?>
                      <h1 class="site-title pb-0"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
                    <?php else : ?>
                      <p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
                    <?php endif; ?>
                  <?php }?>
                <?php endif; ?>
                <?php
                $description = get_bloginfo( 'description', 'display' );
                if ( $description || is_customize_preview() ) : ?>
                  <?php if( get_theme_mod('sports_league_site_tagline_enable',false) != ''){ ?>
                    <p class="site-description"><?php echo esc_html($description); ?></p>
                  <?php }?>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
        <!-- menus -->
        <div class="col-lg col-md-4 col-4 align-self-center text-end py-2">
          <div class="<?php if( get_theme_mod( 'sports_league_display_search', true) == true ) ?>align-self-center">
              <div class="toggle-menu responsive-menu text-end">
                <button role="tab" onclick="sports_league_menu_open()" class="mobiletoggle"><i class="<?php echo esc_attr(get_theme_mod('sports_league_responsive_menu_open_icon','fas fa-bars')); ?>"></i><?php echo esc_html( get_theme_mod('sports_league_open_menu_label')); ?><span class="screen-reader-text"><?php esc_html_e('Open Menu','sports-league'); ?></span>
                </button>
              </div>
              <div id="navbar-header" class="menu-brand primary-nav">
                <nav id="site-navigation" class="primary-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'sports-league' ); ?>">
                  <?php
                    wp_nav_menu( array(
                      'theme_location' => 'primary',
                      'container_class' => 'main-menu-navigation clearfix' ,
                      'menu_class' => 'main-menu-navigation clearfix',
                      'items_wrap' => '<ul id="%1$s" class="%2$s mobile_nav m-0 ps-0">%3$s</ul>',
                      'fallback_cb' => 'wp_page_menu',
                    ) );
                  ?>
                </nav>
                <a href="javascript:void(0)" class="closebtn responsive-menu" onclick="sports_league_menu_close()"><?php echo esc_html( get_theme_mod('sports_league_close_menu_label')); ?><i class="<?php echo esc_attr(get_theme_mod('sports_league_responsive_menu_close_icon','fas fa-times')); ?>"></i><span class="screen-reader-text"><?php esc_html_e('Close Menu','sports-league'); ?></span></a>
              </div>
          </div>
        </div>
        <!-- Search -->
        <?php if( get_theme_mod( 'sports_league_display_search', true) == true ) { ?>
          <div class="col-lg-auto col-md-2 col-4 align-self-center text-center">
            <div class="main-search d-inline-block">
              <span><a href="#"><i class="<?php echo esc_attr(get_theme_mod('sports_league_slider_search_icon','fas fa-search')); ?>"></i></a></span>
            </div>
            <div class="searchform_page w-100 h-100">
              <div class="close w-100 text-end me-lg-4 me-3"><a href="#maincontent"><i class="fa fa-times"></i></a></div>
              <div class="search_input">
                <?php get_search_form(); ?>
              </div>
            </div>
          </div>
        <?php }?>
        <!-- myaccount -->
        <?php if(class_exists('woocommerce')){ ?>
          <div class="col-lg-auto col-md-2 col-4 align-self-center account-icon text-center">
              <div class="my-account">
                 <a href="<?php echo esc_url( get_permalink( get_option('woocommerce_myaccount_page_id') ) ); ?>" class="myaccount-link"><i class="fas fa-user"></i><span class="screen-reader-text"><?php esc_html_e( 'My Account','sports-league' );?></span></a>
              </div>
          </div>
        <?php }?>
        <!-- Cart Button -->
        <?php if( get_theme_mod( 'sports_league_display_cart', true) == true ) { ?>
          <div class="col-lg-auto col-md-3 col-6 align-self-center text-center cart-btn">
            <div class="cart-button">
              <a href="<?php if(function_exists('wc_get_cart_url')){ echo esc_url(wc_get_cart_url()); } ?>">
                <i class="fas fa-shopping-bag"></i>
                 <?php if(class_exists('woocommerce')){ ?>
                 <span class="items-text"><?php echo esc_html (wp_kses_data( WC()->cart->get_cart_contents_count() ) );?>
                <?php esc_html_e('ITEMS','sports-league'); ?></span>
                 <?php } ?></a>
            </div>
          </div>
        <?php }?>
      </div>
    </div>
  </div>

  <!-- notice text -->
  <div class="container position-relative notice-text">
    <div class="notice-section">
     <?php if(get_theme_mod('sports_league_notice_section_text') != '') {?>
       <p class="mb-0"><span><?php echo esc_html(' ', 'sports-league'); ?></span><?php echo esc_html(get_theme_mod('sports_league_notice_section_text')); ?><?php echo esc_html(get_theme_mod('sports_league_notice_section_btn_text')); ?><span class="screen-reader-text"><?php echo esc_html(get_theme_mod('sports_league_notice_section_btn_text')); ?></span></p>
      <?php }?>
    </div> 
  </div>
  </header>
