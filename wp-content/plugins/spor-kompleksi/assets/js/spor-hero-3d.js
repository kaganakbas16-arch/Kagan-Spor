/**
 * Kagan Spor Kompleksi - Cadde Sonu Lüks 3D Dış Cephe & Kapıdan İçeri Giriş Animasyonu (Three.js)
 * Cadde boyunca çevredeki binaların arasından ilerler, cadde sonundaki
 * beyaz ve altın sarısı mimarili Kagan Spor Kompleksi'nin açılan kapısından içeri girer
 * ve tam o anda animasyon biterek Hero fotoğrafı ile yazısı ortaya çıkar.
 */
(function () {
    'use strict';

    function initHero3DExterior() {
        var hero = document.getElementById('sporHeroBanner');
        var stage = document.getElementById('sporHero3dStage');
        var content = document.getElementById('sporHeroContent');
        var skipBtn = document.getElementById('sporHeroSkip3d');
        var replayBtn = document.getElementById('sporHeroReplay3d');

        if (!hero || !stage || !content) return;

        var revealed = false;
        var animId = null;
        var startTime = null;
        var DURATION = 4.5;

        function revealHeroContent() {
            if (revealed) return;
            revealed = true;
            stage.style.opacity = '0';
            stage.style.pointerEvents = 'none';
            content.style.opacity = '1';
            content.style.transform = 'translateY(0)';
            if (replayBtn) replayBtn.style.display = 'inline-flex';
            setTimeout(function () {
                if (revealed) stage.style.visibility = 'hidden';
            }, 650);
        }

        if (skipBtn) skipBtn.addEventListener('click', revealHeroContent);

        if (typeof THREE === 'undefined') {
            revealHeroContent();
            return;
        }

        var canvasWrap = document.getElementById('sporHero3dCanvas');
        if (!canvasWrap) {
            revealHeroContent();
            return;
        }

        var renderer;
        try {
            renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
        } catch (e) {
            revealHeroContent();
            return;
        }

        var w = hero.clientWidth || 960;
        var h = hero.clientHeight || 430;

        var scene = new THREE.Scene();
        scene.background = new THREE.Color(0xe2e8f0);
        scene.fog = new THREE.FogExp2(0xe2e8f0, 0.009);

        var camera = new THREE.PerspectiveCamera(46, w / h, 0.1, 240);
        camera.position.set(2.5, 4.8, 28);

        renderer.setSize(w, h);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        renderer.shadowMap.enabled = true;
        canvasWrap.innerHTML = '';
        canvasWrap.appendChild(renderer.domElement);

        // Aydınlık Altın Saat Işıklandırması
        var amb = new THREE.AmbientLight(0xffffff, 0.95);
        scene.add(amb);

        var sun = new THREE.DirectionalLight(0xfffbeb, 1.35);
        sun.position.set(26, 42, 32);
        sun.castShadow = true;
        scene.add(sun);

        var lobbyLight = new THREE.PointLight(0xfef08a, 2.8, 24);
        lobbyLight.position.set(0, 3.2, -13);
        scene.add(lobbyLight);

        // Malzemeler (Lüks Beyaz Mermer, Altın Sarısı Metal, Şeffaf Cam, Şehir Dokusu)
        var matWhite = new THREE.MeshStandardMaterial({ color: 0xffffff, roughness: 0.25, metalness: 0.08 });
        var matMarble = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.2, metalness: 0.12 });
        var matGold = new THREE.MeshStandardMaterial({ color: 0xd4af37, roughness: 0.2, metalness: 0.85, emissive: 0x713f12, emissiveIntensity: 0.18 });
        var matGoldBright = new THREE.MeshBasicMaterial({ color: 0xfef08a });
        var matGlass = new THREE.MeshStandardMaterial({ color: 0x38bdf8, roughness: 0.06, metalness: 0.85, transparent: true, opacity: 0.65 });
        var matDarkGlass = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.1, metalness: 0.88, transparent: true, opacity: 0.8 });
        var matRoad = new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.85 });
        var matSidewalk = new THREE.MeshStandardMaterial({ color: 0xf1f5f9, roughness: 0.55 });
        var matCity1 = new THREE.MeshStandardMaterial({ color: 0xcbd5e1, roughness: 0.6 });
        var matCity2 = new THREE.MeshStandardMaterial({ color: 0x94a3b8, roughness: 0.65 });
        var matTree = new THREE.MeshStandardMaterial({ color: 0x16a34a, roughness: 0.75 });
        var matTrunk = new THREE.MeshStandardMaterial({ color: 0x78350f, roughness: 0.9 });

        // Zemin & Cadde
        var ground = new THREE.Mesh(new THREE.PlaneGeometry(180, 180), new THREE.MeshStandardMaterial({ color: 0xdbeafe, roughness: 0.9 }));
        ground.rotation.x = -Math.PI / 2;
        scene.add(ground);

        var road = new THREE.Mesh(new THREE.BoxGeometry(10.5, 0.08, 75), matRoad);
        road.position.set(0, 0.04, 8);
        road.receiveShadow = true;
        scene.add(road);

        // Altın & Beyaz Yaya Geçidi + Orta Şerit
        for (var sz = -4; sz <= 32; sz += 4.5) {
            var stripe = new THREE.Mesh(new THREE.BoxGeometry(0.24, 0.02, 2.2), matGoldBright);
            stripe.position.set(0, 0.09, sz);
            scene.add(stripe);
        }
        for (var cx = -4; cx <= 4; cx += 1.3) {
            var cross = new THREE.Mesh(new THREE.BoxGeometry(0.65, 0.02, 2.0), matWhite);
            cross.position.set(cx, 0.09, -5.5);
            scene.add(cross);
        }

        // Kaldırımlar
        var swLeft = new THREE.Mesh(new THREE.BoxGeometry(5.5, 0.2, 75), matSidewalk);
        swLeft.position.set(-8, 0.1, 8);
        scene.add(swLeft);

        var swRight = new THREE.Mesh(new THREE.BoxGeometry(5.5, 0.2, 75), matSidewalk);
        swRight.position.set(8, 0.1, 8);
        scene.add(swRight);

        // Cadde Kenarı Şehir Binaları
        var sideBuildingSpecs = [
            { x: -17, z: 22, w: 9, h: 14, d: 10, mat: matCity1 },
            { x: -17, z: 8,  w: 9, h: 18, d: 10, mat: matCity2 },
            { x: -17, z: -6, w: 9, h: 12, d: 9,  mat: matCity1 },
            { x: 17,  z: 22, w: 9, h: 16, d: 10, mat: matCity2 },
            { x: 17,  z: 8,  w: 9, h: 13, d: 10, mat: matCity1 },
            { x: 17,  z: -6, w: 9, h: 19, d: 9,  mat: matCity2 },
            { x: -26, z: -24, w: 12, h: 22, d: 10, mat: matCity1 },
            { x: 26,  z: -24, w: 12, h: 20, d: 10, mat: matCity2 }
        ];

        sideBuildingSpecs.forEach(function (b) {
            var mesh = new THREE.Mesh(new THREE.BoxGeometry(b.w, b.h, b.d), b.mat);
            mesh.position.set(b.x, b.h / 2, b.z);
            mesh.castShadow = true;
            scene.add(mesh);

            var faceX = b.x < 0 ? b.x + b.w / 2 + 0.05 : b.x - b.w / 2 - 0.05;
            for (var wy = 3; wy < b.h - 1.5; wy += 2.6) {
                for (var wz = b.z - 2.6; wz <= b.z + 2.6; wz += 2.6) {
                    var win = new THREE.Mesh(new THREE.BoxGeometry(0.08, 1.2, 1.2), matGlass);
                    win.position.set(faceX, wy, wz);
                    scene.add(win);
                }
            }
        });

        // Sokak Lambaları & Ağaçlar
        [-2, 8, 18, 26].forEach(function (pz) {
            [-6.3, 6.3].forEach(function (px) {
                var pole = new THREE.Mesh(new THREE.CylinderGeometry(0.08, 0.1, 4.4, 8), matGold);
                pole.position.set(px, 2.2, pz);
                scene.add(pole);
                var bulb = new THREE.Mesh(new THREE.SphereGeometry(0.24, 10, 10), matGoldBright);
                bulb.position.set(px, 4.5, pz);
                scene.add(bulb);
            });
            [-8.8, 8.8].forEach(function (tx) {
                var trunk = new THREE.Mesh(new THREE.CylinderGeometry(0.16, 0.22, 1.6, 8), matTrunk);
                trunk.position.set(tx, 0.9, pz + 2.5);
                scene.add(trunk);
                var crown = new THREE.Mesh(new THREE.SphereGeometry(0.95, 10, 8), matTree);
                crown.position.set(tx, 2.2, pz + 2.5);
                scene.add(crown);
            });
        });

        // CADDE SONUNDAKİ LÜKS KAGAN SPOR KOMPLEKSİ (Z = -15)
        var complex = new THREE.Group();
        complex.position.set(0, 0, -15);

        // Mermer Meydan & 3 Geniş Basamak
        var plaza = new THREE.Mesh(new THREE.BoxGeometry(28, 0.4, 15), matMarble);
        plaza.position.set(0, 0.2, 2);
        complex.add(plaza);

        var step1 = new THREE.Mesh(new THREE.BoxGeometry(10, 0.16, 1.6), matWhite);
        step1.position.set(0, 0.48, 5.8);
        complex.add(step1);

        // Sol ve Sağ Beyaz Ana Cephe Blokları + Panoramik Cam Kuşakları
        var leftWall = new THREE.Mesh(new THREE.BoxGeometry(7.6, 8.2, 9.5), matWhite);
        leftWall.position.set(-6.4, 4.3, 0);
        complex.add(leftWall);

        var rightWall = new THREE.Mesh(new THREE.BoxGeometry(7.6, 8.2, 9.5), matWhite);
        rightWall.position.set(6.4, 4.3, 0);
        complex.add(rightWall);

        // Ön Panoramik Cam Paneller (Sol & Sağ)
        [-6.4, 6.4].forEach(function (gx) {
            var winPanel = new THREE.Mesh(new THREE.BoxGeometry(5.2, 5.4, 0.2), matGlass);
            winPanel.position.set(gx, 4.5, 4.78);
            complex.add(winPanel);
            // Altın dikey dekoratif çıtalar (fins)
            for (var fx = gx - 2.4; fx <= gx + 2.4; fx += 1.2) {
                var fin = new THREE.Mesh(new THREE.BoxGeometry(0.16, 7.8, 0.35), matGold);
                fin.position.set(fx, 4.3, 4.82);
                complex.add(fin);
            }
        });

        // Kapı Üstü Cam & Beyaz Atriyum Cephesi
        var topFacade = new THREE.Mesh(new THREE.BoxGeometry(5.6, 4.4, 9.5), matWhite);
        topFacade.position.set(0, 6.2, 0);
        complex.add(topFacade);

        var topAtriumGlass = new THREE.Mesh(new THREE.BoxGeometry(4.6, 3.2, 0.25), matGlass);
        topAtriumGlass.position.set(0, 6.1, 4.78);
        complex.add(topAtriumGlass);

        // Yan Kanatlar (Modern Teraslı Kanatlar)
        var wingL = new THREE.Mesh(new THREE.BoxGeometry(5.0, 6.0, 8.0), matMarble);
        wingL.position.set(-12.5, 3.2, 0.5);
        complex.add(wingL);

        var wingR = new THREE.Mesh(new THREE.BoxGeometry(5.0, 6.0, 8.0), matMarble);
        wingR.position.set(12.5, 3.2, 0.5);
        complex.add(wingR);

        // Altın Sarısı Çift Katlı Çatı Tacı & Pergola
        var roofTrim = new THREE.Mesh(new THREE.BoxGeometry(21.4, 0.65, 10.2), matGold);
        roofTrim.position.set(0, 8.6, 0);
        complex.add(roofTrim);

        var roofCrown = new THREE.Mesh(new THREE.BoxGeometry(11.0, 0.45, 5.0), matGold);
        roofCrown.position.set(0, 9.3, 2.2);
        complex.add(roofCrown);

        // Işıklı Altın Tabela (KAGAN SPOR)
        var signBoard = new THREE.Mesh(new THREE.BoxGeometry(8.8, 1.45, 0.5), matGold);
        signBoard.position.set(0, 9.8, 4.5);
        complex.add(signBoard);

        // Altın LED Şeritli Giriş Saçağı & İkiz Anıtsal Kolonlar
        var canopy = new THREE.Mesh(new THREE.BoxGeometry(8.2, 0.42, 3.6), matGold);
        canopy.position.set(0, 3.9, 5.6);
        complex.add(canopy);

        var canopyGlow = new THREE.Mesh(new THREE.BoxGeometry(7.6, 0.08, 3.0), matGoldBright);
        canopyGlow.position.set(0, 3.66, 5.6);
        complex.add(canopyGlow);

        [-3.4, 3.4].forEach(function (cx) {
            var pillar = new THREE.Mesh(new THREE.BoxGeometry(0.55, 8.4, 0.65), matGold);
            pillar.position.set(cx, 4.4, 4.85);
            complex.add(pillar);
        });

        // Saksılı Dekoratif Giriş Bitkileri & Altın Totemler
        [-4.5, 4.5].forEach(function (px) {
            var pot = new THREE.Mesh(new THREE.BoxGeometry(1.1, 0.8, 1.1), matGold);
            pot.position.set(px, 0.8, 6.2);
            complex.add(pot);
            var bush = new THREE.Mesh(new THREE.SphereGeometry(0.65, 10, 8), matTree);
            bush.position.set(px, 1.5, 6.2);
            complex.add(bush);
        });

        // Açılan Çift Camlı Altın Çerçeveli Giriş Kapıları
        var doorLeft = new THREE.Mesh(new THREE.BoxGeometry(2.5, 3.6, 0.16), matDarkGlass);
        doorLeft.position.set(-1.25, 2.0, 4.7);
        complex.add(doorLeft);

        var doorRight = new THREE.Mesh(new THREE.BoxGeometry(2.5, 3.6, 0.16), matDarkGlass);
        doorRight.position.set(1.25, 2.0, 4.7);
        complex.add(doorRight);

        // İçerideki Işıklı Altın & Beyaz Lobi
        var lobbyFloor = new THREE.Mesh(new THREE.BoxGeometry(11, 0.25, 10), matMarble);
        lobbyFloor.position.set(0, 0.3, 0);
        complex.add(lobbyFloor);

        var lobbyBack = new THREE.Mesh(new THREE.BoxGeometry(11, 6.5, 0.3), new THREE.MeshBasicMaterial({ color: 0xfefce8 }));
        lobbyBack.position.set(0, 3.4, -3.5);
        complex.add(lobbyBack);

        scene.add(complex);

        window.addEventListener('resize', function () {
            if (!hero || !renderer) return;
            var nw = hero.clientWidth || 960;
            var nh = hero.clientHeight || 430;
            camera.aspect = nw / nh;
            camera.updateProjectionMatrix();
            renderer.setSize(nw, nh);
        });

        function easeInOutCubic(x) {
            return x < 0.5 ? 4 * x * x * x : 1 - Math.pow(-2 * x + 2, 3) / 2;
        }

        function startAnimation() {
            revealed = false;
            stage.style.visibility = 'visible';
            stage.style.pointerEvents = 'auto';
            stage.style.opacity = '1';
            content.style.opacity = '0';
            content.style.transform = 'translateY(14px)';
            if (replayBtn) replayBtn.style.display = 'none';

            doorLeft.position.x = -1.25;
            doorRight.position.x = 1.25;
            startTime = performance.now();

            function tick(now) {
                if (revealed) return;
                var elapsed = (now - startTime) / 1000;
                var p = Math.min(elapsed / DURATION, 1);
                var ep = easeInOutCubic(p);

                camera.position.z = 26 - ep * 40.5;
                camera.position.x = (1 - ep) * 2.2 * Math.sin(p * Math.PI);
                camera.position.y = 4.6 - ep * 2.7;
                camera.lookAt(0, 2.5 - ep * 0.5, -18);

                if (p > 0.5) {
                    var dp = Math.min((p - 0.5) / 0.32, 1);
                    doorLeft.position.x = -1.25 - dp * 2.2;
                    doorRight.position.x = 1.25 + dp * 2.2;
                }

                renderer.render(scene, camera);

                if (p >= 1) {
                    revealHeroContent();
                } else {
                    animId = requestAnimationFrame(tick);
                }
            }

            if (animId) cancelAnimationFrame(animId);
            animId = requestAnimationFrame(tick);
        }

        if (replayBtn) {
            replayBtn.addEventListener('click', startAnimation);
        }

        startAnimation();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initHero3DExterior);
    } else {
        initHero3DExterior();
    }
})();
