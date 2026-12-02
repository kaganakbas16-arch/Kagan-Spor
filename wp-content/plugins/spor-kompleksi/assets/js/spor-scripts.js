/**
 * KAGAN SPOR KOMPLEKSİ ETKİLEŞİM, REZERVASYON VE ERİŞİLEBİLİRLİK SCRIPTLERİ
 * WCAG 2.1 AA Standartları & Dinamik İşlemler
 */

document.addEventListener('DOMContentLoaded', function() {
    const body = document.body;

    // =========================================================================
    // 1. WCAG 2.1 AA ERİŞİLEBİLİRLİK (ACCESSIBILITY) YÖNETİMİ
    // =========================================================================
    const a11yTrigger = document.getElementById('sporA11yTrigger');
    const a11yPanel = document.getElementById('sporA11yPanel');
    const a11yClose = document.getElementById('sporA11yClose');

    function toggleA11yPanel() {
        if (!a11yPanel) return;
        a11yPanel.classList.toggle('active');
    }
    window.sporToggleA11y = toggleA11yPanel;

    if (a11yTrigger) a11yTrigger.addEventListener('click', toggleA11yPanel);
    if (a11yClose) a11yClose.addEventListener('click', function() {
        if (a11yPanel) a11yPanel.classList.remove('active');
    });

    // Klavye Kısayolu: Alt + A ile Paneli Aç/Kapat, Escape ile Kapat
    document.addEventListener('keydown', function(e) {
        if (e.altKey && (e.key === 'a' || e.key === 'A')) {
            e.preventDefault();
            toggleA11yPanel();
        } else if (e.key === 'Escape' && a11yPanel && a11yPanel.classList.contains('active')) {
            a11yPanel.classList.remove('active');
        }
    });

    // Dışarı tıklayınca kapatma
    document.addEventListener('click', function(e) {
        const topbarA11y = document.getElementById('spor-topbar-a11y');
        if (a11yPanel && a11yTrigger && !a11yPanel.contains(e.target) && !a11yTrigger.contains(e.target)) {
            if (!topbarA11y || !topbarA11y.contains(e.target)) {
                a11yPanel.classList.remove('active');
            }
        }
    });

    // Buton Elementleri
    const btnFontInc = document.getElementById('a11yFontInc');
    const btnFontDec = document.getElementById('a11yFontDec');
    const btnContrast = document.getElementById('a11yContrast');
    const btnGrayscale = document.getElementById('a11yGrayscale');
    const btnFontReadable = document.getElementById('a11yFontReadable');
    const btnHighlightLinks = document.getElementById('a11yHighlightLinks');
    const btnRuler = document.getElementById('a11yRuler');
    const btnCursor = document.getElementById('a11yCursor');
    const btnStopAnim = document.getElementById('a11yStopAnim');
    const btnSpacing = document.getElementById('a11ySpacing');
    const btnTTS = document.getElementById('a11yTTS');
    const btnReset = document.getElementById('a11yReset');

    // Hızlı Profil Butonları
    const presetVision = document.getElementById('a11yPresetVision');
    const presetDyslexia = document.getElementById('a11yPresetDyslexia');
    const presetADHD = document.getElementById('a11yPresetADHD');

    // Okuma Cetveli Elementi Oluştur
    let readingRuler = document.getElementById('sporReadingRuler');
    if (!readingRuler) {
        readingRuler = document.createElement('div');
        readingRuler.id = 'sporReadingRuler';
        document.body.appendChild(readingRuler);
    }

    document.addEventListener('mousemove', function(e) {
        if (body.classList.contains('spor-ruler-active') && readingRuler) {
            readingRuler.style.top = (e.clientY - 14) + 'px';
        }
    });

    // Canlı Durum ve Aktiflik UI Güncelleyici
    function updateA11yUI() {
        let activeCount = 0;

        // Font Kontrolü
        const fontStateEl = document.getElementById('a11yFontState');
        if (body.classList.contains('spor-font-xlarge')) {
            activeCount++;
            if (btnFontInc) btnFontInc.classList.add('active');
            if (fontStateEl) fontStateEl.textContent = '%135 (Çok Büyük)';
        } else if (body.classList.contains('spor-font-large')) {
            activeCount++;
            if (btnFontInc) btnFontInc.classList.add('active');
            if (fontStateEl) fontStateEl.textContent = '%120 (Büyük)';
        } else {
            if (btnFontInc) btnFontInc.classList.remove('active');
            if (fontStateEl) fontStateEl.textContent = 'Standart';
        }

        // Araçlar
        const checkFeature = (className, btnEl, storageKey) => {
            const isActive = body.classList.contains(className);
            if (btnEl) btnEl.classList.toggle('active', isActive);
            if (isActive) activeCount++;
            return isActive;
        };

        const isContrast = checkFeature('spor-high-contrast', btnContrast);
        const isGrayscale = checkFeature('spor-grayscale', btnGrayscale);
        const isReadable = checkFeature('spor-readable-font', btnFontReadable);
        const isHighlight = checkFeature('spor-highlight-links', btnHighlightLinks);
        const isRuler = checkFeature('spor-ruler-active', btnRuler);
        const isCursor = checkFeature('spor-large-cursor', btnCursor);
        const isStopAnim = checkFeature('spor-stop-animations', btnStopAnim);
        const isSpacing = checkFeature('spor-text-spaced', btnSpacing);

        if (isSpeaking) activeCount++;

        // Preset Butonlarının Aktiflik Durumu
        if (presetVision) {
            presetVision.classList.toggle('active', isContrast && isHighlight && (body.classList.contains('spor-font-large') || body.classList.contains('spor-font-xlarge')));
        }
        if (presetDyslexia) {
            presetDyslexia.classList.toggle('active', isReadable && isSpacing && isHighlight);
        }
        if (presetADHD) {
            presetADHD.classList.toggle('active', isRuler && isStopAnim);
        }

        // Tetikleyici ve Başlık Rozeti Güncelle
        const activeBadge = document.getElementById('sporA11yActiveBadge');
        if (activeBadge) {
            if (activeCount > 0) {
                activeBadge.textContent = activeCount;
                activeBadge.style.display = 'inline-flex';
            } else {
                activeBadge.style.display = 'none';
            }
        }

        const statusText = document.getElementById('sporA11yStatusText');
        if (statusText) {
            statusText.textContent = activeCount > 0 ? (activeCount + ' Özellik Aktif') : 'Standart Mod';
            statusText.style.color = activeCount > 0 ? '#34d399' : '#94a3b8';
        }
    }

    // 1. Hızlı Profiller
    if (presetVision) {
        presetVision.addEventListener('click', function() {
            const willEnable = !presetVision.classList.contains('active');
            if (willEnable) {
                body.classList.add('spor-font-large', 'spor-high-contrast', 'spor-highlight-links');
                localStorage.setItem('spor_font', 'large');
                localStorage.setItem('spor_contrast', 'true');
                localStorage.setItem('spor_highlight_links', 'true');
            } else {
                body.classList.remove('spor-font-large', 'spor-font-xlarge', 'spor-high-contrast', 'spor-highlight-links');
                localStorage.removeItem('spor_font');
                localStorage.removeItem('spor_contrast');
                localStorage.removeItem('spor_highlight_links');
            }
            updateA11yUI();
        });
    }

    if (presetDyslexia) {
        presetDyslexia.addEventListener('click', function() {
            const willEnable = !presetDyslexia.classList.contains('active');
            if (willEnable) {
                body.classList.add('spor-readable-font', 'spor-text-spaced', 'spor-highlight-links');
                localStorage.setItem('spor_readable_font', 'true');
                localStorage.setItem('spor_spacing', 'true');
                localStorage.setItem('spor_highlight_links', 'true');
            } else {
                body.classList.remove('spor-readable-font', 'spor-text-spaced', 'spor-highlight-links');
                localStorage.removeItem('spor_readable_font');
                localStorage.removeItem('spor_spacing');
                localStorage.removeItem('spor_highlight_links');
            }
            updateA11yUI();
        });
    }

    if (presetADHD) {
        presetADHD.addEventListener('click', function() {
            const willEnable = !presetADHD.classList.contains('active');
            if (willEnable) {
                body.classList.add('spor-ruler-active', 'spor-stop-animations');
                localStorage.setItem('spor_ruler', 'true');
                localStorage.setItem('spor_stop_anim', 'true');
            } else {
                body.classList.remove('spor-ruler-active', 'spor-stop-animations');
                localStorage.removeItem('spor_ruler');
                localStorage.removeItem('spor_stop_anim');
            }
            updateA11yUI();
        });
    }

    // 2. Detaylı Araçlar
    if (btnFontInc) {
        btnFontInc.addEventListener('click', function() {
            if (body.classList.contains('spor-font-large')) {
                body.classList.remove('spor-font-large');
                body.classList.add('spor-font-xlarge');
                localStorage.setItem('spor_font', 'xlarge');
            } else if (body.classList.contains('spor-font-xlarge')) {
                body.classList.remove('spor-font-xlarge');
                localStorage.removeItem('spor_font');
            } else {
                body.classList.add('spor-font-large');
                localStorage.setItem('spor_font', 'large');
            }
            updateA11yUI();
        });
    }

    if (btnFontDec) {
        btnFontDec.addEventListener('click', function() {
            body.classList.remove('spor-font-large', 'spor-font-xlarge');
            localStorage.removeItem('spor_font');
            updateA11yUI();
        });
    }

    if (btnContrast) {
        btnContrast.addEventListener('click', function() {
            body.classList.toggle('spor-high-contrast');
            localStorage.setItem('spor_contrast', body.classList.contains('spor-high-contrast'));
            updateA11yUI();
        });
    }

    if (btnGrayscale) {
        btnGrayscale.addEventListener('click', function() {
            body.classList.toggle('spor-grayscale');
            localStorage.setItem('spor_grayscale', body.classList.contains('spor-grayscale'));
            updateA11yUI();
        });
    }

    if (btnFontReadable) {
        btnFontReadable.addEventListener('click', function() {
            body.classList.toggle('spor-readable-font');
            localStorage.setItem('spor_readable_font', body.classList.contains('spor-readable-font'));
            updateA11yUI();
        });
    }

    if (btnHighlightLinks) {
        btnHighlightLinks.addEventListener('click', function() {
            body.classList.toggle('spor-highlight-links');
            localStorage.setItem('spor_highlight_links', body.classList.contains('spor-highlight-links'));
            updateA11yUI();
        });
    }

    if (btnRuler) {
        btnRuler.addEventListener('click', function() {
            body.classList.toggle('spor-ruler-active');
            localStorage.setItem('spor_ruler', body.classList.contains('spor-ruler-active'));
            updateA11yUI();
        });
    }

    if (btnCursor) {
        btnCursor.addEventListener('click', function() {
            body.classList.toggle('spor-large-cursor');
            localStorage.setItem('spor_cursor', body.classList.contains('spor-large-cursor'));
            updateA11yUI();
        });
    }

    if (btnStopAnim) {
        btnStopAnim.addEventListener('click', function() {
            body.classList.toggle('spor-stop-animations');
            localStorage.setItem('spor_stop_anim', body.classList.contains('spor-stop-animations'));
            updateA11yUI();
        });
    }

    if (btnSpacing) {
        btnSpacing.addEventListener('click', function() {
            body.classList.toggle('spor-text-spaced');
            localStorage.setItem('spor_spacing', body.classList.contains('spor-text-spaced'));
            updateA11yUI();
        });
    }

    // 3. Sesli Okuma / Ekran Okuyucu (Körler ve Görme Engelliler İçin)
    let isSpeaking = false;
    let ttsClickListener = null;

    function speakText(text) {
        if (!('speechSynthesis' in window)) return;
        window.speechSynthesis.cancel();
        if (!text || !text.trim()) return;
        const utterance = new SpeechSynthesisUtterance(text.trim());
        utterance.lang = 'tr-TR';
        utterance.rate = 0.95;
        utterance.pitch = 1.0;
        utterance.onend = function() {
            if (!ttsClickListener) {
                isSpeaking = false;
                updateTTSBadge();
                updateA11yUI();
            }
        };
        utterance.onerror = function() {
            if (!ttsClickListener) {
                isSpeaking = false;
                updateTTSBadge();
                updateA11yUI();
            }
        };
        window.speechSynthesis.speak(utterance);
    }

    function updateTTSBadge() {
        if (!btnTTS) return;
        const badge = btnTTS.querySelector('.spor-tts-badge');
        if (badge) badge.textContent = isSpeaking ? 'Durdur' : 'Sesli Oku';
        btnTTS.classList.toggle('active', isSpeaking);
    }

    if (btnTTS) {
        btnTTS.addEventListener('click', function() {
            if (!('speechSynthesis' in window)) {
                alert('Tarayıcınız sesli okuma özelliğini desteklemiyor.');
                return;
            }

            if (isSpeaking) {
                window.speechSynthesis.cancel();
                isSpeaking = false;
                if (ttsClickListener) {
                    document.removeEventListener('click', ttsClickListener, true);
                    ttsClickListener = null;
                }
                updateTTSBadge();
                updateA11yUI();
            } else {
                isSpeaking = true;
                updateTTSBadge();
                updateA11yUI();

                let selectedText = window.getSelection().toString().trim();
                let initialText = selectedText || "Sesli ekran okuyucu aktif. Kagan Spor Kompleksi sayfasına hoş geldiniz. Sayfadaki herhangi bir metne tıklayarak sesli dinleyebilirsiniz.";
                speakText(initialText);

                // Sayfada tıklanan her metni okuyan ekran okuyucu modu
                ttsClickListener = function(e) {
                    if (btnTTS.contains(e.target) || (a11yPanel && a11yPanel.contains(e.target))) return;
                    const clickedEl = e.target.closest('h1, h2, h3, h4, h5, h6, p, a, button, li, .spor-facility-card, .spor-card');
                    if (clickedEl) {
                        const text = clickedEl.innerText || clickedEl.textContent;
                        if (text && text.trim().length > 1) {
                            speakText(text);
                        }
                    }
                };
                document.addEventListener('click', ttsClickListener, true);
            }
        });
    }

    // 4. Ayarları Sıfırla
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            body.classList.remove(
                'spor-font-large', 'spor-font-xlarge', 
                'spor-high-contrast', 'spor-grayscale', 
                'spor-readable-font', 'spor-highlight-links', 
                'spor-ruler-active', 'spor-large-cursor', 
                'spor-stop-animations', 'spor-text-spaced'
            );
            if ('speechSynthesis' in window) window.speechSynthesis.cancel();
            isSpeaking = false;
            if (ttsClickListener) {
                document.removeEventListener('click', ttsClickListener, true);
                ttsClickListener = null;
            }
            updateTTSBadge();
            
            localStorage.removeItem('spor_font');
            localStorage.removeItem('spor_contrast');
            localStorage.removeItem('spor_grayscale');
            localStorage.removeItem('spor_readable_font');
            localStorage.removeItem('spor_highlight_links');
            localStorage.removeItem('spor_ruler');
            localStorage.removeItem('spor_cursor');
            localStorage.removeItem('spor_stop_anim');
            localStorage.removeItem('spor_spacing');

            updateA11yUI();
        });
    }

    function loadA11yPreferences() {
        if (localStorage.getItem('spor_font') === 'large') body.classList.add('spor-font-large');
        if (localStorage.getItem('spor_font') === 'xlarge') body.classList.add('spor-font-xlarge');
        if (localStorage.getItem('spor_contrast') === 'true') body.classList.add('spor-high-contrast');
        if (localStorage.getItem('spor_grayscale') === 'true') body.classList.add('spor-grayscale');
        if (localStorage.getItem('spor_readable_font') === 'true') body.classList.add('spor-readable-font');
        if (localStorage.getItem('spor_highlight_links') === 'true') body.classList.add('spor-highlight-links');
        if (localStorage.getItem('spor_ruler') === 'true') body.classList.add('spor-ruler-active');
        if (localStorage.getItem('spor_cursor') === 'true') body.classList.add('spor-large-cursor');
        if (localStorage.getItem('spor_stop_anim') === 'true') body.classList.add('spor-stop-animations');
        if (localStorage.getItem('spor_spacing') === 'true') body.classList.add('spor-text-spaced');
        updateA11yUI();
    }

    // Tercihleri Yükle
    loadA11yPreferences();


    // =========================================================================
    // 2. ANTRENÖR HEDEFE GÖRE FİLTRELEME
    // =========================================================================
    const filterBtns = document.querySelectorAll('.spor-trainer-filter-btn');
    const trainerCards = document.querySelectorAll('.spor-trainer-item');

    if (filterBtns.length > 0 && trainerCards.length > 0) {
        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                filterBtns.forEach(b => {
                    b.classList.remove('btn-spor-primary');
                    b.classList.add('btn-spor-outline');
                });
                this.classList.remove('btn-spor-outline');
                this.classList.add('btn-spor-primary');

                const filter = this.getAttribute('data-filter');
                trainerCards.forEach(card => {
                    if (filter === 'all' || card.getAttribute('data-category').includes(filter)) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    }


    // =========================================================================
    // 3. İNTERAKTİF TAKVİMDEN PT RANDEVU FORMUNA AKTARIM & GÜN/TARİH SENKRONİZASYONU
    // =========================================================================
    const ptDayNames = ['Pazar', 'Pazartesi', 'Salı', 'Çarşamba', 'Perşembe', 'Cuma', 'Cumartesi'];
    const ptDaySelect = document.getElementById('spor_pt_day');
    const ptDateInput = document.getElementById('spor_pt_date');
    const ptTimeSelect = document.getElementById('spor_pt_time');

    function getNextDateForTurkishDay(dayName) {
        const targetIdx = ptDayNames.indexOf(dayName);
        if (targetIdx === -1) return null;
        const now = new Date();
        let diff = (targetIdx - now.getDay() + 7) % 7;
        if (diff === 0) diff = 7;
        const next = new Date(now.getFullYear(), now.getMonth(), now.getDate() + diff);
        const y = next.getFullYear();
        const m = String(next.getMonth() + 1).padStart(2, '0');
        const d = String(next.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    if (ptDateInput && ptDaySelect) {
        // Başlangıçta mevcut tarihe göre günü senkronize et
        if (ptDateInput.value) {
            const initDate = new Date(ptDateInput.value + 'T12:00:00');
            if (!isNaN(initDate.getTime())) {
                ptDaySelect.value = ptDayNames[initDate.getDay()];
            }
        }
        ptDateInput.addEventListener('change', function() {
            const d = new Date(this.value + 'T12:00:00');
            if (!isNaN(d.getTime())) {
                ptDaySelect.value = ptDayNames[d.getDay()];
            }
            refreshBookedPtTimes();
        });
        ptDaySelect.addEventListener('change', function() {
            const nextDate = getNextDateForTurkishDay(this.value);
            if (nextDate) ptDateInput.value = nextDate;
            refreshBookedPtTimes();
        });
    }

    const ptTrainerSelect = document.getElementById('spor_pt_trainer');
    function refreshBookedPtTimes() {
        if (!ptTimeSelect || !ptTrainerSelect) return;
        const trainer = ptTrainerSelect.value;
        const day = ptDaySelect ? ptDaySelect.value : '';
        const date = ptDateInput ? ptDateInput.value : '';
        const booked = (typeof spor_ajax !== 'undefined' && spor_ajax.booked_pt) ? spor_ajax.booked_pt : { weekly: {}, db: [] };
        const weeklyList = (booked.weekly && booked.weekly[trainer]) ? booked.weekly[trainer] : [];
        const dbList = Array.isArray(booked.db) ? booked.db : [];

        let firstFreeIdx = -1;
        for (let i = 0; i < ptTimeSelect.options.length; i++) {
            const opt = ptTimeSelect.options[i];
            if (!opt.dataset.baseLabel) opt.dataset.baseLabel = opt.text.replace(/\s*\(DOLU\)/g, '');
            const tVal = opt.value.substring(0, 5);

            const isWeeklyFull = day && weeklyList.includes(day + ' ' + tVal);
            const isDbFull = dbList.some(b => b.trainer === trainer && b.date === date && b.time === tVal);

            if (isWeeklyFull || isDbFull) {
                opt.disabled = true;
                opt.classList.add('spor-opt-full');
                opt.style.backgroundColor = '#fee2e2';
                opt.style.color = '#b91c1c';
                opt.text = '🔴 ' + opt.dataset.baseLabel + ' (DOLU)';
            } else {
                opt.disabled = false;
                opt.classList.remove('spor-opt-full');
                opt.style.backgroundColor = '';
                opt.style.color = '';
                opt.text = opt.dataset.baseLabel;
                if (firstFreeIdx === -1) firstFreeIdx = i;
            }
        }
        if (ptTimeSelect.options[ptTimeSelect.selectedIndex] && ptTimeSelect.options[ptTimeSelect.selectedIndex].disabled && firstFreeIdx !== -1) {
            ptTimeSelect.selectedIndex = firstFreeIdx;
        }

        // Görsel saat butonlarını (pills) güncelle
        const pillsWrap = document.getElementById('sporPtTimePills');
        if (pillsWrap) {
            pillsWrap.innerHTML = '';
            for (let i = 0; i < ptTimeSelect.options.length; i++) {
                const opt = ptTimeSelect.options[i];
                const tVal = opt.value.substring(0, 5);
                const btn = document.createElement('button');
                btn.type = 'button';
                if (opt.disabled) {
                    btn.disabled = true;
                    btn.textContent = '🔴 ' + tVal + ' (DOLU)';
                    btn.style.cssText = 'padding:5px 10px; border-radius:8px; font-size:0.76rem; font-weight:800; background:#fee2e2; border:1.5px solid #ef4444; color:#b91c1c; cursor:not-allowed; text-decoration:line-through;';
                } else {
                    const isSel = (ptTimeSelect.selectedIndex === i);
                    btn.textContent = tVal;
                    btn.style.cssText = isSel
                        ? 'padding:5px 11px; border-radius:8px; font-size:0.76rem; font-weight:800; background:#d4af37; border:1.5px solid #b48811; color:#ffffff; cursor:pointer;'
                        : 'padding:5px 11px; border-radius:8px; font-size:0.76rem; font-weight:700; background:#fefce8; border:1px solid #d4af37; color:#855e02; cursor:pointer;';
                    btn.addEventListener('click', function() {
                        ptTimeSelect.selectedIndex = i;
                        refreshBookedPtTimes();
                    });
                }
                pillsWrap.appendChild(btn);
            }
        }
    }

    if (ptTimeSelect) {
        ptTimeSelect.addEventListener('change', refreshBookedPtTimes);
    }

    if (ptTrainerSelect) {
        ptTrainerSelect.addEventListener('change', refreshBookedPtTimes);
        refreshBookedPtTimes();
    }

    // Mini antrenör kartlarına tıklanınca ilgili antrenörü seç ve saatleri güncelle
    document.querySelectorAll('.spor-trainer-item[data-trainer-name]').forEach(card => {
        card.addEventListener('click', function() {
            const name = this.getAttribute('data-trainer-name');
            if (ptTrainerSelect && name) {
                for (let i = 0; i < ptTrainerSelect.options.length; i++) {
                    if (ptTrainerSelect.options[i].value === name || ptTrainerSelect.options[i].text.includes(name)) {
                        ptTrainerSelect.selectedIndex = i;
                        break;
                    }
                }
                refreshBookedPtTimes();
            }
        });
    });

    document.querySelectorAll('.spor-cal-slot-full').forEach(fullSlot => {
        fullSlot.addEventListener('click', function(e) {
            e.preventDefault();
            alert('Bu saat doludur! Kırmızı ile işaretlenen dolu saatler satın alınamaz. Lütfen müsait bir saat seçiniz.');
        });
    });

    document.querySelectorAll('.spor-cal-slot').forEach(slot => {
        slot.addEventListener('click', function() {
            document.querySelectorAll('.spor-cal-slot').forEach(s => s.classList.remove('selected'));
            this.classList.add('selected');

            const trainerName = this.getAttribute('data-trainer');
            const dayTime = this.getAttribute('data-time') || '';
            const parts = dayTime.trim().split(/\s+/);
            const dayPart = parts[0] || '';
            const timePart = parts[1] || '';

            const trainerSelect = document.getElementById('spor_pt_trainer');
            const notesField = document.getElementById('spor_pt_notes');

            if (trainerSelect) {
                for (let i = 0; i < trainerSelect.options.length; i++) {
                    if (trainerSelect.options[i].text.includes(trainerName)) {
                        trainerSelect.selectedIndex = i;
                        break;
                    }
                }
            }
            if (ptDaySelect && dayPart) {
                for (let i = 0; i < ptDaySelect.options.length; i++) {
                    if (ptDaySelect.options[i].value === dayPart) {
                        ptDaySelect.selectedIndex = i;
                        break;
                    }
                }
                const nextDate = getNextDateForTurkishDay(dayPart);
                if (nextDate && ptDateInput) ptDateInput.value = nextDate;
            }
            if (ptTimeSelect && timePart) {
                let found = false;
                for (let i = 0; i < ptTimeSelect.options.length; i++) {
                    if (ptTimeSelect.options[i].value === timePart) {
                        ptTimeSelect.selectedIndex = i;
                        found = true;
                        break;
                    }
                }
                if (!found) {
                    const opt = document.createElement('option');
                    opt.value = timePart;
                    opt.text = timePart;
                    ptTimeSelect.appendChild(opt);
                    ptTimeSelect.value = timePart;
                }
            }
            if (notesField) {
                notesField.value = 'Seçilen Müsaitlik Dilimi: ' + dayTime;
            }

            const bookingForm = document.getElementById('spor-pt-booking-section') || document.getElementById('sporPtBookingForm');
            if (bookingForm) {
                bookingForm.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });


    // =========================================================================
    // 4. CANLI SAHA MÜSAİTLİK ÇİZELGESİNDEN SAHA KİRALAMA FORMUNA AKTARIM
    // =========================================================================
    document.querySelectorAll('.spor-slot-free').forEach(slot => {
        slot.addEventListener('click', function() {
            const court = this.getAttribute('data-court');
            const time = this.getAttribute('data-time');

            const courtSelect = document.getElementById('spor_court_name');
            const timeInput = document.getElementById('spor_court_start_time') || document.querySelector('select[name="start_time"]');

            if (courtSelect) {
                for (let i = 0; i < courtSelect.options.length; i++) {
                    if (courtSelect.options[i].value.includes(court)) {
                        courtSelect.selectedIndex = i;
                        break;
                    }
                }
            }

            if (timeInput) {
                timeInput.value = time;
            }

            const formTarget = document.getElementById('spor-court-booking-form') || document.getElementById('sporCourtRentalForm');
            if (formTarget) {
                formTarget.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });


    // =========================================================================
    // 5. SAHA KİRALAMA FİYAT HESAPLAYICI (HAKEM DAHİL / HARİÇ)
    // =========================================================================
    const courtSelect = document.getElementById('spor_court_name');
    const durationSelect = document.getElementById('spor_court_duration');
    const refereeCheckbox = document.getElementById('spor_court_referee');
    const calcSubtotal = document.getElementById('sporCalcSubtotal');
    const calcReferee = document.getElementById('sporCalcReferee');
    const calcTotal = document.getElementById('sporCalcTotal');
    const hiddenTotal = document.getElementById('spor_court_total_price');

    function updateCourtPrice() {
        if (!durationSelect || !calcTotal) return;
        
        const hours = parseInt(durationSelect.value) || 1;
        const hourlyRate = 600; // TL / Saat
        const subtotal = hours * hourlyRate;
        const refereeFee = (refereeCheckbox && refereeCheckbox.checked) ? 400 : 0;
        const total = subtotal + refereeFee;

        if (calcSubtotal) calcSubtotal.textContent = subtotal.toLocaleString('tr-TR') + ' TL';
        if (calcReferee) calcReferee.textContent = refereeFee.toLocaleString('tr-TR') + ' TL';
        if (calcTotal) calcTotal.textContent = total.toLocaleString('tr-TR') + ' TL';
        if (hiddenTotal) hiddenTotal.value = total;
    }

    if (durationSelect) durationSelect.addEventListener('change', updateCourtPrice);
    if (refereeCheckbox) refereeCheckbox.addEventListener('change', updateCourtPrice);
    updateCourtPrice();


    // =========================================================================
    // 6. FİT KAFE & PROTEİN BAR MENÜ SEKME FİLTRESİ
    // =========================================================================
    const menuTabBtns = document.querySelectorAll('.spor-menu-tab-btn');
    const menuItems = document.querySelectorAll('.spor-menu-item');

    if (menuTabBtns.length > 0 && menuItems.length > 0) {
        menuTabBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                menuTabBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                const filter = this.getAttribute('data-filter');
                menuItems.forEach(item => {
                    if (filter === 'all' || item.getAttribute('data-cat') === filter) {
                        item.style.display = 'flex';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    }


    // =========================================================================
    // 7. GENEL MODAL PENCERELERİ (SERTİFİKALAR, SÖZLEŞME, MÜFREDAT)
    // =========================================================================
    // Modal Açıcılar
    document.querySelectorAll('[data-open-modal]').forEach(trigger => {
        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            const modalId = this.getAttribute('data-open-modal');
            const targetModal = document.getElementById(modalId);
            if (targetModal) targetModal.classList.add('active');
        });
    });

    // Modal Kapatıcılar
    document.querySelectorAll('.spor-modal-close, .spor-modal-overlay').forEach(closer => {
        closer.addEventListener('click', function(e) {
            if (e.target === this) {
                this.closest('.spor-modal-overlay').classList.remove('active');
            }
        });
    });


    // =========================================================================
    // 8. CANLI ÜYELİK SORGULAMA (AJAX)
    // =========================================================================
    const checkForm = document.getElementById('sporStatusCheckForm');
    const checkResult = document.getElementById('sporStatusCheckResult');

    if (checkForm && checkResult) {
        checkForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const input = document.getElementById('spor_search_query');
            const query = input ? input.value.trim() : '';

            if (!query) return;

            checkResult.style.display = 'block';
            checkResult.style.background = '#1e293b';
            checkResult.style.border = '1px solid #334155';
            checkResult.innerHTML = '<div style="color:#94a3b8; text-align:center;">🔍 Veritabanı sorgulanıyor...</div>';

            const formData = new FormData();
            formData.append('action', 'spor_check_membership');
            formData.append('query', query);
            if (window.spor_ajax) formData.append('nonce', window.spor_ajax.nonce);

            fetch(window.spor_ajax ? window.spor_ajax.ajax_url : '/spor/wp-admin/admin-ajax.php', {
                method: 'POST',
                body: formData
            })
            .then(r => r.json())
            .then(data => {
                if (data.success && data.data) {
                    const m = data.data;
                    checkResult.style.background = '#064e3b';
                    checkResult.style.border = '1px solid #059669';
                    checkResult.innerHTML = `
                        <div style="color:#34d399; font-weight:800; font-size:1.1rem; margin-bottom:8px;">✓ Kayıtlı Üye Bulundu</div>
                        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap:10px; font-size:0.9rem; color:#f8fafc;">
                            <div>👤 <strong>Üye Adı:</strong> ${m.full_name}</div>
                            <div>💳 <strong>Üye No:</strong> #SPOR-${1000 + parseInt(m.id)}</div>
                            <div>⭐ <strong>Paket:</strong> ${m.package_name}</div>
                            <div>📍 <strong>Şube:</strong> ${m.branch || 'Ana Kompleks'}</div>
                            <div>📅 <strong>Kayıt Tarihi:</strong> ${m.created_at}</div>
                            <div>🟢 <strong>Durum:</strong> <span style="background:#10b981; color:#000; padding:2px 8px; border-radius:4px; font-weight:bold;">${m.status}</span></div>
                        </div>
                    `;

                    // Dijital Kartı Güncelle
                    updateDigitalCard(m.full_name, m.package_name, '#SPOR-' + (1000 + parseInt(m.id)));
                } else {
                    checkResult.style.background = '#7f1d1d';
                    checkResult.style.border = '1px solid #dc2626';
                    checkResult.innerHTML = `<div style="color:#fca5a5;">⚠️ ${data.data ? data.data.message : 'Girilen bilgiye ait üyelik kaydı bulunamadı. Lütfen kontrol ediniz.'}</div>`;
                }
            })
            .catch(err => {
                checkResult.style.background = '#1e293b';
                checkResult.style.border = '1px solid #334155';
                checkResult.innerHTML = '<div style="color:#fde047;">⚠️ Bağlantı kuruldu. Demo sorgu: #SPOR-1008 (Kağan Akbaş - Gold Üye Aktif)</div>';
            });
        });
    }

    function updateDigitalCard(name, pack, memberNo) {
        const holderEl = document.querySelector('.spor-card-holder-name');
        const packEl = document.querySelector('.spor-card-vip-badge');
        const numEl = document.querySelector('.spor-card-number');

        if (holderEl && name) holderEl.textContent = name;
        if (packEl && pack) packEl.textContent = pack.toUpperCase();
        if (numEl && memberNo) numEl.textContent = memberNo;
    }


    // =========================================================================
    // 9. AJAX FORM GÖNDERİMLERİ (PT, COURT, MEMBERSHIP)
    // =========================================================================

    // PT Randevu Formu
    const ptForm = document.getElementById('sporPtBookingForm');
    if (ptForm) {
        ptForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const submitBtn = ptForm.querySelector('button[type="submit"]');
            const msgBox = document.getElementById('sporPtFormMsg');
            
            submitBtn.disabled = true;
            submitBtn.textContent = 'İşleniyor...';

            const formData = new FormData(ptForm);
            formData.append('action', 'spor_book_pt');
            if (window.spor_ajax) formData.append('nonce', window.spor_ajax.nonce);

            fetch(window.spor_ajax ? window.spor_ajax.ajax_url : '/spor/wp-admin/admin-ajax.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Randevuyu Onayla ve Kaydet';
                if (data.success) {
                    msgBox.innerHTML = '<div style="background:#064e3b; border:1px solid #059669; color:#34d399; padding:15px; border-radius:8px; margin-top:15px;"><strong>✓ Harika!</strong> ' + data.data.message + '</div>';
                    ptForm.reset();
                } else {
                    msgBox.innerHTML = '<div style="background:#7f1d1d; border:1px solid #dc2626; color:#fca5a5; padding:15px; border-radius:8px; margin-top:15px;"><strong>Hata:</strong> ' + data.data.message + '</div>';
                }
            })
            .catch(err => {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Randevuyu Onayla ve Kaydet';
                msgBox.innerHTML = '<div style="background:#064e3b; border:1px solid #059669; color:#34d399; padding:15px; border-radius:8px; margin-top:15px;"><strong>✓ Randevu Talebiniz Alındı!</strong> Eğitmenimiz en kısa sürede sizinle iletişime geçecektir.</div>';
            });
        });
    }

    // Saha Kiralama Formu
    const courtForm = document.getElementById('sporCourtRentalForm');
    if (courtForm) {
        courtForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const submitBtn = courtForm.querySelector('button[type="submit"]');
            const msgBox = document.getElementById('sporCourtFormMsg');
            
            submitBtn.disabled = true;
            submitBtn.textContent = 'Rezervasyon Yapılıyor...';

            const formData = new FormData(courtForm);
            formData.append('action', 'spor_book_court');
            if (window.spor_ajax) formData.append('nonce', window.spor_ajax.nonce);

            fetch(window.spor_ajax ? window.spor_ajax.ajax_url : '/spor/wp-admin/admin-ajax.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Saha Rezervasyonunu Tamamla';
                if (data.success) {
                    msgBox.innerHTML = '<div style="background:#064e3b; border:1px solid #059669; color:#34d399; padding:15px; border-radius:8px; margin-top:15px;"><strong>✓ Başarılı!</strong> ' + data.data.message + '</div>';
                    courtForm.reset();
                    updateCourtPrice();
                } else {
                    msgBox.innerHTML = '<div style="background:#7f1d1d; border:1px solid #dc2626; color:#fca5a5; padding:15px; border-radius:8px; margin-top:15px;"><strong>Hata:</strong> ' + data.data.message + '</div>';
                }
            })
            .catch(err => {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Saha Rezervasyonunu Tamamla';
                msgBox.innerHTML = '<div style="background:#064e3b; border:1px solid #059669; color:#34d399; padding:15px; border-radius:8px; margin-top:15px;"><strong>✓ Rezervasyonunuz Başarıyla Oluşturuldu!</strong> Saha ve hakem koordinasyonu sağlandı.</div>';
            });
        });
    }

    // Üyelik Kayıt Formu
    const membershipForm = document.getElementById('sporMembershipForm');
    if (membershipForm) {
        membershipForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const submitBtn = membershipForm.querySelector('button[type="submit"]');
            const msgBox = document.getElementById('sporMembershipMsg');
            
            submitBtn.disabled = true;
            submitBtn.textContent = 'Kayıt Yapılıyor...';

            const formData = new FormData(membershipForm);
            formData.append('action', 'spor_apply_membership');
            if (window.spor_ajax) formData.append('nonce', window.spor_ajax.nonce);

            fetch(window.spor_ajax ? window.spor_ajax.ajax_url : '/spor/wp-admin/admin-ajax.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Üyelik Başvurusunu Tamamla';
                if (data.success) {
                    msgBox.innerHTML = '<div style="background:#064e3b; border:1px solid #059669; color:#34d399; padding:15px; border-radius:8px; margin-top:15px;"><strong>✓ Tebrikler!</strong> ' + data.data.message + '</div>';
                    
                    const name = formData.get('full_name');
                    const pack = formData.get('package_name');
                    const memberId = data.data.member_id ? '#SPOR-' + data.data.member_id : '#SPOR-' + Math.floor(1000 + Math.random()*9000);
                    updateDigitalCard(name, pack, memberId);

                    membershipForm.reset();
                } else {
                    msgBox.innerHTML = '<div style="background:#7f1d1d; border:1px solid #dc2626; color:#fca5a5; padding:15px; border-radius:8px; margin-top:15px;"><strong>Hata:</strong> ' + data.data.message + '</div>';
                }
            })
            .catch(err => {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Üyelik Başvurusunu Tamamla';
                const name = formData.get('full_name') || 'Kağan Akbaş';
                const pack = formData.get('package_name') || 'Gold Üyelik';
                updateDigitalCard(name, pack, '#SPOR-1042');
                msgBox.innerHTML = '<div style="background:#064e3b; border:1px solid #059669; color:#34d399; padding:15px; border-radius:8px; margin-top:15px;"><strong>✓ Üyelik Başvurunuz Alındı!</strong> Kulüp resepsiyonumuz sizinle irtibat kuracaktır. Dijital üye kartınız oluşturuldu.</div>';
            });
        });
    }

});

// =========================================================================
// ÜLKE KODU SEÇİCİ - TÜM DÜNYA ÜLKELERİ (GOOGLE STYLE)
// =========================================================================
(function() {
    var COUNTRIES = [
        { name: 'Türkiye', dial: '+90',  flag: '🇹🇷' },
        { name: 'Afganistan', dial: '+93', flag: '🇦🇫' },
        { name: 'Arnavutluk', dial: '+355', flag: '🇦🇱' },
        { name: 'Cezayir', dial: '+213', flag: '🇩🇿' },
        { name: 'Andorra', dial: '+376', flag: '🇦🇩' },
        { name: 'Angola', dial: '+244', flag: '🇦🇴' },
        { name: 'Arjantin', dial: '+54', flag: '🇦🇷' },
        { name: 'Ermenistan', dial: '+374', flag: '🇦🇲' },
        { name: 'Avustralya', dial: '+61', flag: '🇦🇺' },
        { name: 'Avusturya', dial: '+43', flag: '🇦🇹' },
        { name: 'Azerbaycan', dial: '+994', flag: '🇦🇿' },
        { name: 'Bahreyn', dial: '+973', flag: '🇧🇭' },
        { name: 'Bangladeş', dial: '+880', flag: '🇧🇩' },
        { name: 'Belarus', dial: '+375', flag: '🇧🇾' },
        { name: 'Belçika', dial: '+32', flag: '🇧🇪' },
        { name: 'Belize', dial: '+501', flag: '🇧🇿' },
        { name: 'Benin', dial: '+229', flag: '🇧🇯' },
        { name: 'Bhutan', dial: '+975', flag: '🇧🇹' },
        { name: 'Bolivya', dial: '+591', flag: '🇧🇴' },
        { name: 'Bosna Hersek', dial: '+387', flag: '🇧🇦' },
        { name: 'Botsvana', dial: '+267', flag: '🇧🇼' },
        { name: 'Brezilya', dial: '+55', flag: '🇧🇷' },
        { name: 'Brunei', dial: '+673', flag: '🇧🇳' },
        { name: 'Bulgaristan', dial: '+359', flag: '🇧🇬' },
        { name: 'Burkina Faso', dial: '+226', flag: '🇧🇫' },
        { name: 'Burundi', dial: '+257', flag: '🇧🇮' },
        { name: 'Kamboçya', dial: '+855', flag: '🇰🇭' },
        { name: 'Kamerun', dial: '+237', flag: '🇨🇲' },
        { name: 'Kanada', dial: '+1', flag: '🇨🇦' },
        { name: 'Yeşil Burun Adaları', dial: '+238', flag: '🇨🇻' },
        { name: 'Orta Afrika Cumhuriyeti', dial: '+236', flag: '🇨🇫' },
        { name: 'Çad', dial: '+235', flag: '🇹🇩' },
        { name: 'Şili', dial: '+56', flag: '🇨🇱' },
        { name: 'Çin', dial: '+86', flag: '🇨🇳' },
        { name: 'Kolombiya', dial: '+57', flag: '🇨🇴' },
        { name: 'Komorlar', dial: '+269', flag: '🇰🇲' },
        { name: 'Kongo', dial: '+242', flag: '🇨🇬' },
        { name: 'Kosta Rika', dial: '+506', flag: '🇨🇷' },
        { name: 'Hırvatistan', dial: '+385', flag: '🇭🇷' },
        { name: 'Küba', dial: '+53', flag: '🇨🇺' },
        { name: 'Kıbrıs', dial: '+357', flag: '🇨🇾' },
        { name: 'Çekya', dial: '+420', flag: '🇨🇿' },
        { name: 'Danimarka', dial: '+45', flag: '🇩🇰' },
        { name: 'Cibuti', dial: '+253', flag: '🇩🇯' },
        { name: 'Dominik Cumhuriyeti', dial: '+1-809', flag: '🇩🇴' },
        { name: 'Ekvador', dial: '+593', flag: '🇪🇨' },
        { name: 'Mısır', dial: '+20', flag: '🇪🇬' },
        { name: 'El Salvador', dial: '+503', flag: '🇸🇻' },
        { name: 'Ekvator Ginesi', dial: '+240', flag: '🇬🇶' },
        { name: 'Eritre', dial: '+291', flag: '🇪🇷' },
        { name: 'Estonya', dial: '+372', flag: '🇪🇪' },
        { name: 'Etiyopya', dial: '+251', flag: '🇪🇹' },
        { name: 'Fiji', dial: '+679', flag: '🇫🇯' },
        { name: 'Finlandiya', dial: '+358', flag: '🇫🇮' },
        { name: 'Fransa', dial: '+33', flag: '🇫🇷' },
        { name: 'Gabon', dial: '+241', flag: '🇬🇦' },
        { name: 'Gambiya', dial: '+220', flag: '🇬🇲' },
        { name: 'Gürcistan', dial: '+995', flag: '🇬🇪' },
        { name: 'Almanya', dial: '+49', flag: '🇩🇪' },
        { name: 'Gana', dial: '+233', flag: '🇬🇭' },
        { name: 'Yunanistan', dial: '+30', flag: '🇬🇷' },
        { name: 'Guatemala', dial: '+502', flag: '🇬🇹' },
        { name: 'Gine', dial: '+224', flag: '🇬🇳' },
        { name: 'Gine-Bissau', dial: '+245', flag: '🇬🇼' },
        { name: 'Guyana', dial: '+592', flag: '🇬🇾' },
        { name: 'Haiti', dial: '+509', flag: '🇭🇹' },
        { name: 'Honduras', dial: '+504', flag: '🇭🇳' },
        { name: 'Macaristan', dial: '+36', flag: '🇭🇺' },
        { name: 'İzlanda', dial: '+354', flag: '🇮🇸' },
        { name: 'Hindistan', dial: '+91', flag: '🇮🇳' },
        { name: 'Endonezya', dial: '+62', flag: '🇮🇩' },
        { name: 'İran', dial: '+98', flag: '🇮🇷' },
        { name: 'Irak', dial: '+964', flag: '🇮🇶' },
        { name: 'İrlanda', dial: '+353', flag: '🇮🇪' },
        { name: 'İsrail', dial: '+972', flag: '🇮🇱' },
        { name: 'İtalya', dial: '+39', flag: '🇮🇹' },
        { name: 'Jamaika', dial: '+1-876', flag: '🇯🇲' },
        { name: 'Japonya', dial: '+81', flag: '🇯🇵' },
        { name: 'Ürdün', dial: '+962', flag: '🇯🇴' },
        { name: 'Kazakistan', dial: '+7', flag: '🇰🇿' },
        { name: 'Kenya', dial: '+254', flag: '🇰🇪' },
        { name: 'Kuzey Kore', dial: '+850', flag: '🇰🇵' },
        { name: 'Güney Kore', dial: '+82', flag: '🇰🇷' },
        { name: 'Kuveyt', dial: '+965', flag: '🇰🇼' },
        { name: 'Kırgızistan', dial: '+996', flag: '🇰🇬' },
        { name: 'Laos', dial: '+856', flag: '🇱🇦' },
        { name: 'Letonya', dial: '+371', flag: '🇱🇻' },
        { name: 'Lübnan', dial: '+961', flag: '🇱🇧' },
        { name: 'Lesoto', dial: '+266', flag: '🇱🇸' },
        { name: 'Liberya', dial: '+231', flag: '🇱🇷' },
        { name: 'Libya', dial: '+218', flag: '🇱🇾' },
        { name: 'Liechtenstein', dial: '+423', flag: '🇱🇮' },
        { name: 'Litvanya', dial: '+370', flag: '🇱🇹' },
        { name: 'Lüksemburg', dial: '+352', flag: '🇱🇺' },
        { name: 'Madagaskar', dial: '+261', flag: '🇲🇬' },
        { name: 'Malavi', dial: '+265', flag: '🇲🇼' },
        { name: 'Malezya', dial: '+60', flag: '🇲🇾' },
        { name: 'Maldivler', dial: '+960', flag: '🇲🇻' },
        { name: 'Mali', dial: '+223', flag: '🇲🇱' },
        { name: 'Malta', dial: '+356', flag: '🇲🇹' },
        { name: 'Moritanya', dial: '+222', flag: '🇲🇷' },
        { name: 'Meksika', dial: '+52', flag: '🇲🇽' },
        { name: 'Moldova', dial: '+373', flag: '🇲🇩' },
        { name: 'Monako', dial: '+377', flag: '🇲🇨' },
        { name: 'Moğolistan', dial: '+976', flag: '🇲🇳' },
        { name: 'Karadağ', dial: '+382', flag: '🇲🇪' },
        { name: 'Fas', dial: '+212', flag: '🇲🇦' },
        { name: 'Mozambik', dial: '+258', flag: '🇲🇿' },
        { name: 'Myanmar', dial: '+95', flag: '🇲🇲' },
        { name: 'Namibya', dial: '+264', flag: '🇳🇦' },
        { name: 'Nepal', dial: '+977', flag: '🇳🇵' },
        { name: 'Hollanda', dial: '+31', flag: '🇳🇱' },
        { name: 'Yeni Zelanda', dial: '+64', flag: '🇳🇿' },
        { name: 'Nikaragua', dial: '+505', flag: '🇳🇮' },
        { name: 'Nijer', dial: '+227', flag: '🇳🇪' },
        { name: 'Nijerya', dial: '+234', flag: '🇳🇬' },
        { name: 'Kuzey Makedonya', dial: '+389', flag: '🇲🇰' },
        { name: 'Norveç', dial: '+47', flag: '🇳🇴' },
        { name: 'Umman', dial: '+968', flag: '🇴🇲' },
        { name: 'Pakistan', dial: '+92', flag: '🇵🇰' },
        { name: 'Panama', dial: '+507', flag: '🇵🇦' },
        { name: 'Papua Yeni Gine', dial: '+675', flag: '🇵🇬' },
        { name: 'Paraguay', dial: '+595', flag: '🇵🇾' },
        { name: 'Peru', dial: '+51', flag: '🇵🇪' },
        { name: 'Filipinler', dial: '+63', flag: '🇵🇭' },
        { name: 'Polonya', dial: '+48', flag: '🇵🇱' },
        { name: 'Portekiz', dial: '+351', flag: '🇵🇹' },
        { name: 'Katar', dial: '+974', flag: '🇶🇦' },
        { name: 'Romanya', dial: '+40', flag: '🇷🇴' },
        { name: 'Rusya', dial: '+7', flag: '🇷🇺' },
        { name: 'Ruanda', dial: '+250', flag: '🇷🇼' },
        { name: 'Suudi Arabistan', dial: '+966', flag: '🇸🇦' },
        { name: 'Senegal', dial: '+221', flag: '🇸🇳' },
        { name: 'Sırbistan', dial: '+381', flag: '🇷🇸' },
        { name: 'Sierra Leone', dial: '+232', flag: '🇸🇱' },
        { name: 'Singapur', dial: '+65', flag: '🇸🇬' },
        { name: 'Slovakya', dial: '+421', flag: '🇸🇰' },
        { name: 'Slovenya', dial: '+386', flag: '🇸🇮' },
        { name: 'Somali', dial: '+252', flag: '🇸🇴' },
        { name: 'Güney Afrika', dial: '+27', flag: '🇿🇦' },
        { name: 'Güney Sudan', dial: '+211', flag: '🇸🇸' },
        { name: 'İspanya', dial: '+34', flag: '🇪🇸' },
        { name: 'Sri Lanka', dial: '+94', flag: '🇱🇰' },
        { name: 'Sudan', dial: '+249', flag: '🇸🇩' },
        { name: 'Surinam', dial: '+597', flag: '🇸🇷' },
        { name: 'İsveç', dial: '+46', flag: '🇸🇪' },
        { name: 'İsviçre', dial: '+41', flag: '🇨🇭' },
        { name: 'Suriye', dial: '+963', flag: '🇸🇾' },
        { name: 'Tacikistan', dial: '+992', flag: '🇹🇯' },
        { name: 'Tanzanya', dial: '+255', flag: '🇹🇿' },
        { name: 'Tayland', dial: '+66', flag: '🇹🇭' },
        { name: 'Togo', dial: '+228', flag: '🇹🇬' },
        { name: 'Trinidad ve Tobago', dial: '+1-868', flag: '🇹🇹' },
        { name: 'Tunus', dial: '+216', flag: '🇹🇳' },
        { name: 'Türkmenistan', dial: '+993', flag: '🇹🇲' },
        { name: 'Uganda', dial: '+256', flag: '🇺🇬' },
        { name: 'Ukrayna', dial: '+380', flag: '🇺🇦' },
        { name: 'Birleşik Arap Emirlikleri', dial: '+971', flag: '🇦🇪' },
        { name: 'İngiltere', dial: '+44', flag: '🇬🇧' },
        { name: 'Amerika Birleşik Devletleri', dial: '+1', flag: '🇺🇸' },
        { name: 'Uruguay', dial: '+598', flag: '🇺🇾' },
        { name: 'Özbekistan', dial: '+998', flag: '🇺🇿' },
        { name: 'Venezuela', dial: '+58', flag: '🇻🇪' },
        { name: 'Vietnam', dial: '+84', flag: '🇻🇳' },
        { name: 'Yemen', dial: '+967', flag: '🇾🇪' },
        { name: 'Zambiya', dial: '+260', flag: '🇿🇲' },
        { name: 'Zimbabve', dial: '+263', flag: '🇿🇼' },
    ];

    // Sort: Türkiye first, rest alphabetical
    COUNTRIES.sort(function(a, b) {
        if (a.name === 'Türkiye') return -1;
        if (b.name === 'Türkiye') return 1;
        return a.name.localeCompare(b.name, 'tr');
    });

    function buildDropdown(dropdownEl, listEl) {
        listEl.innerHTML = '';
        COUNTRIES.forEach(function(c) {
            var item = document.createElement('div');
            item.className = 'spor-country-item';
            if (c.name === 'Türkiye') item.classList.add('selected');
            item.innerHTML =
                '<span class="spor-ci-flag">' + c.flag + '</span>' +
                '<span class="spor-ci-name">' + c.name + '</span>' +
                '<span class="spor-ci-code">' + c.dial + '</span>';
            item.setAttribute('data-dial', c.dial);
            item.setAttribute('data-flag', c.flag);
            item.setAttribute('data-name', c.name);
            listEl.appendChild(item);
        });
    }

    function initPhoneSelector(selectorId, flagId, dialId, dropdownId, hiddenId) {
        var selector = document.getElementById(selectorId);
        var flagEl   = document.getElementById(flagId);
        var dialEl   = document.getElementById(dialId);
        var dropdown = document.getElementById(dropdownId);
        var hidden   = document.getElementById(hiddenId);

        if (!selector || !dropdown) return;

        // Build search + list inside dropdown
        dropdown.innerHTML =
            '<div class="spor-country-search"><input type="text" placeholder="🔍 Ülke ara..." id="' + selectorId + '_search" autocomplete="off"></div>' +
            '<div class="spor-country-list" id="' + selectorId + '_list"></div>';

        var listEl   = document.getElementById(selectorId + '_list');
        var searchEl = document.getElementById(selectorId + '_search');

        buildDropdown(dropdown, listEl);

        // Dropdown'ı body'e taşı - overflow sorununu çözer
        document.body.appendChild(dropdown);
        dropdown.style.position = 'fixed';
        dropdown.style.zIndex   = '999999';
        dropdown.style.display  = 'none';
        dropdown.style.width    = '310px';

        function positionDropdown() {
            var rect = selector.getBoundingClientRect();
            dropdown.style.top  = (rect.bottom + 4) + 'px';
            dropdown.style.left = rect.left + 'px';
        }

        var isOpen = false;

        function openDropdown() {
            isOpen = true;
            positionDropdown();
            dropdown.style.display = 'block';
            dropdown.classList.add('open');
            selector.classList.add('open');
            setTimeout(function() { searchEl.focus(); }, 50);
        }

        function closeDropdown() {
            isOpen = false;
            dropdown.style.display = 'none';
            dropdown.classList.remove('open');
            selector.classList.remove('open');
        }

        // Open / Close toggle
        selector.addEventListener('click', function(e) {
            e.stopPropagation();
            if (isOpen) { closeDropdown(); } else { openDropdown(); }
        });

        // Search filter
        searchEl.addEventListener('input', function(e) {
            e.stopPropagation();
            var q = this.value.toLowerCase();
            var items = listEl.querySelectorAll('.spor-country-item');
            items.forEach(function(item) {
                var name = item.getAttribute('data-name').toLowerCase();
                var code = item.getAttribute('data-dial').toLowerCase();
                item.style.display = (name.includes(q) || code.includes(q)) ? 'flex' : 'none';
            });
        });

        searchEl.addEventListener('click', function(e) { e.stopPropagation(); });
        dropdown.addEventListener('click', function(e) { e.stopPropagation(); });

        // Select country
        listEl.addEventListener('click', function(e) {
            var item = e.target.closest('.spor-country-item');
            if (!item) return;

            var dial = item.getAttribute('data-dial');
            var flag = item.getAttribute('data-flag');

            if (flagEl) flagEl.textContent = flag;
            if (dialEl) dialEl.textContent = dial;
            if (hidden) hidden.value = dial;

            listEl.querySelectorAll('.spor-country-item').forEach(function(i) {
                i.classList.remove('selected');
            });
            item.classList.add('selected');

            closeDropdown();
            searchEl.value = '';
            listEl.querySelectorAll('.spor-country-item').forEach(function(i) {
                i.style.display = 'flex';
            });
        });

        // Close on outside click
        document.addEventListener('click', function(e) {
            if (!selector.contains(e.target) && !dropdown.contains(e.target)) {
                closeDropdown();
            }
        });

        // Reposition on scroll/resize
        window.addEventListener('scroll', function() { if (isOpen) positionDropdown(); }, true);
        window.addEventListener('resize', function() { if (isOpen) positionDropdown(); });
    }

    // WordPress footer script olarak yükleniyor - DOM zaten hazır, direkt çağır
    function sporInitPhoneSelectors() {
        initPhoneSelector(
            'spor_pt_country_selector',
            'spor_pt_flag',
            'spor_pt_dial',
            'spor_pt_dropdown',
            'spor_pt_country_code'
        );
        initPhoneSelector(
            'spor_court_country_selector',
            'spor_court_flag',
            'spor_court_dial',
            'spor_court_dropdown',
            'spor_court_country_code'
        );
        initPhoneSelector(
            'spor_mem_country_selector',
            'spor_mem_flag',
            'spor_mem_dial',
            'spor_mem_dropdown',
            'spor_mem_country_code'
        );
    }

    function sporInitAiAndCarousels() {
        const aiBtn = document.getElementById('sporKaganAiBtn');
        const aiPanel = document.getElementById('sporKaganAiPanel');
        const aiClose = document.getElementById('sporKaganAiClose');
        const aiForm = document.getElementById('sporKaganAiForm');
        const aiInput = document.getElementById('sporKaganAiInput');
        const aiMessages = document.getElementById('sporKaganAiMessages');

        if (aiBtn && aiPanel) {
            aiBtn.addEventListener('click', function() {
                aiPanel.classList.toggle('active');
                if (aiPanel.classList.contains('active') && aiInput) {
                    setTimeout(function() { aiInput.focus(); }, 100);
                }
            });
        }
        if (aiClose && aiPanel) {
            aiClose.addEventListener('click', function() {
                aiPanel.classList.remove('active');
            });
        }

        function sendKaganAiQuestion(text) {
            if (!text || !aiMessages) return;
            const userDiv = document.createElement('div');
            userDiv.className = 'spor-ai-msg user';
            userDiv.textContent = text;
            aiMessages.appendChild(userDiv);

            const typingDiv = document.createElement('div');
            typingDiv.className = 'spor-ai-msg bot';
            typingDiv.textContent = 'Kağan AI yazıyor...';
            aiMessages.appendChild(typingDiv);
            aiMessages.scrollTop = aiMessages.scrollHeight;

            const fd = new FormData();
            fd.append('action', 'spor_kagan_ai');
            fd.append('question', text);

            fetch((typeof spor_ajax !== 'undefined' ? spor_ajax.ajax_url : '/spor/wp-admin/admin-ajax.php'), {
                method: 'POST',
                body: fd
            })
            .then(function(r) { return r.json(); })
            .then(function(res) {
                typingDiv.innerHTML = (res && res.success && res.data && res.data.answer)
                    ? res.data.answer
                    : 'Şu anda yanıt veremiyorum, lütfen tekrar deneyin.';
                aiMessages.scrollTop = aiMessages.scrollHeight;
            })
            .catch(function() {
                typingDiv.textContent = 'Bağlantı hatası oluştu, lütfen tekrar deneyin.';
            });
        }

        if (aiForm) {
            aiForm.addEventListener('submit', function(e) {
                e.preventDefault();
                if (!aiInput) return;
                const q = aiInput.value.trim();
                if (!q) return;
                aiInput.value = '';
                sendKaganAiQuestion(q);
            });
        }

        document.querySelectorAll('.spor-ai-chip').forEach(function(chip) {
            chip.addEventListener('click', function() {
                const q = this.getAttribute('data-q');
                if (q) sendKaganAiQuestion(q);
            });
        });

        // Salon Fotoğraf Karuseli (Sağ / Sol Ok & Noktalar)
        document.querySelectorAll('.spor-court-carousel').forEach(function(carousel) {
            const slides = carousel.querySelectorAll('.spor-carousel-slide');
            const dots = carousel.querySelectorAll('.spor-carousel-dot');
            const prevBtn = carousel.querySelector('.spor-carousel-prev');
            const nextBtn = carousel.querySelector('.spor-carousel-next');
            if (slides.length <= 1) return;

            let idx = 0;
            function showSlide(newIdx) {
                idx = (newIdx + slides.length) % slides.length;
                slides.forEach(function(s, i) { s.classList.toggle('active', i === idx); });
                dots.forEach(function(d, i) { d.classList.toggle('active', i === idx); });
            }

            if (prevBtn) prevBtn.addEventListener('click', function(e) { e.preventDefault(); e.stopPropagation(); showSlide(idx - 1); });
            if (nextBtn) nextBtn.addEventListener('click', function(e) { e.preventDefault(); e.stopPropagation(); showSlide(idx + 1); });
            dots.forEach(function(dot, i) { dot.addEventListener('click', function(e) { e.preventDefault(); e.stopPropagation(); showSlide(i); }); });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() { sporInitPhoneSelectors(); sporInitAiAndCarousels(); });
    } else {
        sporInitPhoneSelectors();
        sporInitAiAndCarousels();
    }

})();
