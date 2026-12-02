<?php
$dict = json_decode(file_get_contents(__DIR__ . '/translations_full.json'), true);

$json = json_encode($dict, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);

$js = <<<JS
/**
 * Kagan Spor Kompleksi - Kapsamlı Çift Dilli (TR / EN) Çeviri Motoru
 * Dil seçimi "EN" yapıldığında sayfadaki TÜM metinler, menüler, formlar,
 * kartlar, seçenekler ve uyarılar anında İngilizceye çevrilir.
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

    function cevirMetin(metin) {
        if (!metin || typeof metin !== 'string') return metin;
        var sonuc = metin;
        var keys = window.SPOR_TRANSLATION_KEYS;
        var dict = window.SPOR_TRANSLATIONS;
        for (var i = 0; i < keys.length; i++) {
            var tr = keys[i];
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

                    // Alt elemanları tara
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

    // DOM hazır olduğunda dili uygula
    function initDil() {
        var kayitliDil = localStorage.getItem('spor_dil') || 'tr';
        window.sporDilUygula(kayitliDil);

        // Dinamik DOM güncellemeleri için hafif MutationObserver
        var debounceTimer = null;
        var observer = new MutationObserver(function(mutations) {
            if (isTranslating) return;
            var cur = localStorage.getItem('spor_dil') || 'tr';
            if (cur === 'en') {
                if (debounceTimer) clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function() {
                    window.sporDilUygula('en');
                }, 100);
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
echo "spor-translations.js created successfully! Size: " . strlen($js) . " bytes\n";
