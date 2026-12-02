/**
 * Kagan Spor Kompleksi - 3D İnteraktif Tesis, First-Person Tur & PlayStation DOOM (1999) Retro Oyun Modeli (Three.js WebGL)
 * 
 * ÖZELLİKLER:
 * 1. 3D PLAYSTATION & DOOM OYUN KÖŞESİ (LOUNGE):
 *    - Fit Kafe yanında PlayStation oyun masası, büyük kavisli oyuncu ekranı, PlayStation konsolu, 2 adet DualShock gamepad ve oyuncu koltuğu
 *    - Konsola, ekrana veya üzerindeki 3D holograma tıklandığında PlayStation açılış sesi (Web Audio API) çalar ve tam oynanabilir DOOM (1993/1999) açılır!
 *    - İki güçlü motor seçeneği: Orijinal WebAssembly DOOM + Tam Çevrimdışı Yerel 3D Raycaster DOOM Motoru
 * 2. FIRST-PERSON (1. ŞAHIS) KARAKTER & TÜM ODALARI DOLAŞAN OTOMATİK TUR:
 *    - 3D modellenmiş sporcu/antrenör karakteri (Kagan Spor forması, şapka, spor ayakkabılar)
 *    - Karakterin gözünden (First-Person Eyes, y: 1.68m) tüm odaları adım adım gezen sinematik tur
 *    - Gezilen Alanlar: Turnikeler & Fuaye, PlayStation DOOM Lounge, Fit Kafe, PT & Fitness Kardiyo, Bench Press, Dambıllar, Soyunma Odaları, Duşlar, Basketbol Arena, Skorboard, Tribünler, Voleybol Sahası ve Hakem Kulesi
 * 3. FIRST-PERSON HUD & SERBEST GEZİNTİ (WASD & Ok Tuşları + Mouse)
 * 4. 3D HOVER ZOOM (Mouse üzerine gelince 2 kat derin yakınlaşma)
 * 5. MİMARİ KESİT ÇATISI (X-Ray / Akıllı Çatı Açma-Kapatma)
 */

(function () {
    'use strict';

    function init3DComplex() {
        const container = document.getElementById('spor3dCanvasContainer');
        if (!container) return;

        const width = container.clientWidth || 960;
        const height = container.clientHeight || 560;

        // 1. SAHNE, KAMERA, RENDERER
        const scene = new THREE.Scene();
        scene.background = new THREE.Color(0x0a0f16);
        scene.fog = new THREE.FogExp2(0x0a0f16, 0.008);

        const camera = new THREE.PerspectiveCamera(45, width / height, 0.1, 1000);

        const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: false });
        renderer.setSize(width, height);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        renderer.shadowMap.enabled = true;
        renderer.shadowMap.type = THREE.PCFSoftShadowMap;
        container.appendChild(renderer.domElement);

        // 2. IŞIKLANDIRMA
        const ambientLight = new THREE.AmbientLight(0xdbeafe, 0.75);
        scene.add(ambientLight);

        const sunLight = new THREE.DirectionalLight(0xfff7ed, 1.15);
        sunLight.position.set(38, 55, 28);
        sunLight.castShadow = true;
        sunLight.shadow.mapSize.width = 2048;
        sunLight.shadow.mapSize.height = 2048;
        sunLight.shadow.camera.near = 0.5;
        sunLight.shadow.camera.far = 160;
        const d = 40;
        sunLight.shadow.camera.left = -d;
        sunLight.shadow.camera.right = d;
        sunLight.shadow.camera.top = d;
        sunLight.shadow.camera.bottom = -d;
        scene.add(sunLight);

        // İç Mekan Işıkları
        const interiorLightBball = new THREE.PointLight(0xffedd5, 1.4, 38);
        interiorLightBball.position.set(-12, 7.5, -10);
        scene.add(interiorLightBball);

        const interiorLightFitness = new THREE.PointLight(0x38bdf8, 1.4, 38);
        interiorLightFitness.position.set(15.5, 7.5, -10);
        scene.add(interiorLightFitness);

        const interiorLightVolley = new THREE.PointLight(0xfde047, 1.2, 32);
        interiorLightVolley.position.set(-12, 6.5, 5);
        scene.add(interiorLightVolley);

        const interiorLightLocker = new THREE.PointLight(0xa7f3d0, 1.1, 30);
        interiorLightLocker.position.set(3, 6, -12);
        scene.add(interiorLightLocker);

        const interiorLightFoyer = new THREE.PointLight(0xffffff, 1.2, 30);
        interiorLightFoyer.position.set(3, 6, 6);
        scene.add(interiorLightFoyer);

        // PlayStation Köşesi Neon Mavi Spot Işığı
        const psBlueLight = new THREE.PointLight(0x0284c7, 1.8, 14);
        psBlueLight.position.set(8.5, 3.2, 3.5);
        scene.add(psBlueLight);

        // 3. MATERYAL HAVUZU
        const matBase = new THREE.MeshStandardMaterial({ color: 0x111822, roughness: 0.85 });
        const matWallOuter = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.6 });
        const matWallInner = new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.7 });
        const matWallAccent = new THREE.MeshStandardMaterial({ color: 0xff5722, roughness: 0.4 });
        const matGrass = new THREE.MeshStandardMaterial({ color: 0x1a3821, roughness: 0.9 });
        const matTrack = new THREE.MeshStandardMaterial({ color: 0xb91c1c, roughness: 0.75 });
        const matRoad = new THREE.MeshStandardMaterial({ color: 0x1f2937, roughness: 0.8 });
        const matGymFloor = new THREE.MeshStandardMaterial({ color: 0x171f2a, roughness: 0.85 });
        const matTileFloor = new THREE.MeshStandardMaterial({ color: 0x273549, roughness: 0.4 });
        const matMetalChrome = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, metalness: 0.85, roughness: 0.15 });
        const matMetalDark = new THREE.MeshStandardMaterial({ color: 0x334155, metalness: 0.7, roughness: 0.3 });
        const matGlass = new THREE.MeshPhysicalMaterial({
            color: 0x38bdf8,
            transparent: true,
            opacity: 0.38,
            roughness: 0.1,
            metalness: 0.1,
            transmission: 0.7,
            ior: 1.5
        });

        // 4. KANVAS TEKSTÜRLERİ
        function createParquetTexture() {
            const cv = document.createElement('canvas');
            cv.width = 1024; cv.height = 1024;
            const c = cv.getContext('2d');
            c.fillStyle = '#b45309'; c.fillRect(0, 0, 1024, 1024);
            c.fillStyle = '#d97706';
            for (let y = 0; y < 1024; y += 32) {
                if ((y / 32) % 2 === 0) c.fillRect(0, y, 1024, 16);
            }
            c.strokeStyle = '#92400e'; c.lineWidth = 2;
            for (let y = 0; y < 1024; y += 32) {
                c.beginPath(); c.moveTo(0, y); c.lineTo(1024, y); c.stroke();
            }
            c.strokeStyle = '#ffffff'; c.lineWidth = 14;
            c.strokeRect(40, 40, 944, 944);
            c.beginPath(); c.moveTo(512, 40); c.lineTo(512, 984); c.stroke();
            c.beginPath(); c.arc(512, 512, 120, 0, Math.PI * 2); c.stroke();
            c.beginPath(); c.arc(100, 512, 280, -Math.PI / 2.3, Math.PI / 2.3); c.stroke();
            c.beginPath(); c.arc(924, 512, 280, Math.PI - Math.PI / 2.3, Math.PI + Math.PI / 2.3); c.stroke();
            c.fillStyle = 'rgba(255, 87, 34, 0.45)';
            c.fillRect(40, 362, 220, 300); c.fillRect(764, 362, 220, 300);
            c.strokeRect(40, 362, 220, 300); c.strokeRect(764, 362, 220, 300);
            return new THREE.CanvasTexture(cv);
        }

        const matParquet = new THREE.MeshStandardMaterial({
            map: createParquetTexture(),
            roughness: 0.35,
            metalness: 0.1
        });

        function createVolleyTexture() {
            const cv = document.createElement('canvas');
            cv.width = 512; cv.height = 512;
            const c = cv.getContext('2d');
            c.fillStyle = '#0284c7'; c.fillRect(0, 0, 512, 512);
            c.fillStyle = '#f97316'; c.fillRect(40, 40, 432, 432);
            c.strokeStyle = '#ffffff'; c.lineWidth = 10;
            c.strokeRect(40, 40, 432, 432);
            c.beginPath();
            c.moveTo(256, 40); c.lineTo(256, 472);
            c.moveTo(184, 40); c.lineTo(184, 472);
            c.moveTo(328, 40); c.lineTo(328, 472);
            c.stroke();
            return new THREE.CanvasTexture(cv);
        }

        const matVolleyFloor = new THREE.MeshStandardMaterial({
            map: createVolleyTexture(),
            roughness: 0.4
        });

        // 5. MİMARİ GRUP
        const complexGroup = new THREE.Group();
        scene.add(complexGroup);

        // A. Taban ve Açık Alanlar
        const baseMesh = new THREE.Mesh(new THREE.BoxGeometry(60, 1.5, 46), matBase);
        baseMesh.position.y = -0.75;
        baseMesh.receiveShadow = true;
        complexGroup.add(baseMesh);

        const grassMesh = new THREE.Mesh(new THREE.BoxGeometry(22, 0.1, 16), matGrass);
        grassMesh.position.set(-15, 0.06, 12);
        grassMesh.receiveShadow = true;
        complexGroup.add(grassMesh);

        const trackMesh = new THREE.Mesh(new THREE.RingGeometry(6, 9.5, 32), matTrack);
        trackMesh.rotation.x = -Math.PI / 2;
        trackMesh.position.set(-15, 0.08, 12);
        complexGroup.add(trackMesh);

        const parkingMesh = new THREE.Mesh(new THREE.BoxGeometry(16, 0.1, 9), matRoad);
        parkingMesh.position.set(15, 0.08, 14);
        complexGroup.add(parkingMesh);

        // B. Bina Dış ve İç Bölme Duvarları
        const buildingGroup = new THREE.Group();
        complexGroup.add(buildingGroup);

        const buildingFloor = new THREE.Mesh(new THREE.BoxGeometry(44, 0.2, 30), matGymFloor);
        buildingFloor.position.set(0, 0.1, -4);
        buildingFloor.receiveShadow = true;
        buildingGroup.add(buildingFloor);

        function createWall(w, h, d, x, y, z, mat) {
            const m = new THREE.Mesh(new THREE.BoxGeometry(w, h, d), mat || matWallOuter);
            m.position.set(x, y, z);
            m.castShadow = true;
            m.receiveShadow = true;
            buildingGroup.add(m);
            return m;
        }

        // Dış Duvarlar
        createWall(44.5, 7.5, 0.8, 0, 3.75, -19); // Arka
        createWall(0.8, 7.5, 30, -22, 3.75, -4);  // Sol
        createWall(0.8, 7.5, 30, 22, 3.75, -4);   // Sağ
        createWall(14, 2.5, 0.8, -15, 1.25, 11);  // Ön Sol
        createWall(14, 2.5, 0.8, 15, 1.25, 11);   // Ön Sağ
        const frontGlass = new THREE.Mesh(new THREE.BoxGeometry(16, 6, 0.3), matGlass);
        frontGlass.position.set(0, 3.5, 11);
        buildingGroup.add(frontGlass);

        // İç Bölme Duvarları (Açık Geçiş Kapıları):
        createWall(9, 4.5, 0.5, -18.5, 2.25, -1, matWallInner);
        createWall(2.5, 1.5, 0.5, -12.5, 3.75, -1, matWallInner); // Basketbol Kapısı
        createWall(10, 4.5, 0.5, -5.5, 2.25, -1, matWallInner);
        createWall(2.5, 1.5, 0.5, 3.0, 3.75, -1, matWallInner);   // Soyunma Odası Kapısı
        createWall(7, 4.5, 0.5, 8.5, 2.25, -1, matWallInner);
        createWall(2.5, 1.5, 0.5, 15.5, 3.75, -1, matWallInner);  // Fitness Kapısı
        createWall(4, 4.5, 0.5, 20.0, 2.25, -1, matWallInner);

        createWall(0.5, 5.5, 8, -3, 2.75, -15, matWallInner);
        createWall(0.5, 1.5, 3, -3, 4.75, -8, matWallInner);
        createWall(0.5, 5.5, 5, -3, 2.75, -3.5, matWallInner);

        createWall(0.5, 5.5, 8, 9, 2.75, -15, matWallInner);
        createWall(0.5, 1.5, 3, 9, 4.75, -8, matWallInner);
        createWall(0.5, 5.5, 5, 9, 2.75, -3.5, matWallInner);

        // ============================================================
        // 6. İÇ MEKAN DONANIMLARI
        // ============================================================

        // --- BASKETBOL SALONU ---
        const bballCourtMesh = new THREE.Mesh(new THREE.BoxGeometry(17, 0.12, 16), matParquet);
        bballCourtMesh.position.set(-12.5, 0.22, -10);
        bballCourtMesh.receiveShadow = true;
        buildingGroup.add(bballCourtMesh);

        function createDetailedHoop(x, z, rotY) {
            const hoop = new THREE.Group();
            const base = new THREE.Mesh(new THREE.BoxGeometry(0.8, 0.4, 0.8), matWallAccent);
            base.position.y = 0.2;
            const pole = new THREE.Mesh(new THREE.CylinderGeometry(0.09, 0.12, 3.6), matMetalChrome);
            pole.position.set(0, 1.8, 0); pole.rotation.z = 0.08;
            hoop.add(base, pole);

            const board = new THREE.Mesh(
                new THREE.BoxGeometry(1.8, 1.1, 0.06),
                new THREE.MeshPhysicalMaterial({ color: 0xffffff, transparent: true, opacity: 0.75, roughness: 0.1 })
            );
            board.position.set(0, 3.1, 0.55);
            const innerBox = new THREE.Mesh(new THREE.BoxGeometry(0.6, 0.45, 0.08), matWallAccent);
            innerBox.position.set(0, 3.0, 0.55);
            hoop.add(board, innerBox);

            const ring = new THREE.Mesh(new THREE.TorusGeometry(0.32, 0.035, 10, 20), matWallAccent);
            ring.rotation.x = Math.PI / 2; ring.position.set(0, 2.85, 0.95);
            const net = new THREE.Mesh(
                new THREE.CylinderGeometry(0.3, 0.18, 0.45, 12, 1, true),
                new THREE.MeshBasicMaterial({ color: 0xffffff, wireframe: true })
            );
            net.position.set(0, 2.62, 0.95);
            hoop.add(ring, net);
            hoop.position.set(x, 0, z); hoop.rotation.y = rotY;
            return hoop;
        }

        buildingGroup.add(createDetailedHoop(-12.5, -17.2, 0));
        buildingGroup.add(createDetailedHoop(-12.5, -2.8, Math.PI));

        function createBleachers(x, z) {
            const bl = new THREE.Group();
            for (let i = 0; i < 3; i++) {
                const step = new THREE.Mesh(
                    new THREE.BoxGeometry(0.8, 0.5 * (i + 1), 14),
                    new THREE.MeshStandardMaterial({ color: 0x1e3a8a, roughness: 0.5 })
                );
                step.position.set(-i * 0.8, (0.5 * (i + 1)) / 2, 0);
                bl.add(step);
            }
            bl.position.set(x, 0.2, z);
            return bl;
        }
        buildingGroup.add(createBleachers(-21.2, -10));

        const sbCv = document.createElement('canvas');
        sbCv.width = 512; sbCv.height = 256;
        const sbc = sbCv.getContext('2d');
        sbc.fillStyle = '#020617'; sbc.fillRect(0, 0, 512, 256);
        sbc.fillStyle = '#ef4444'; sbc.font = 'bold 50px Arial'; sbc.textAlign = 'center';
        sbc.fillText('KAGAN SPOR : 88', 256, 75);
        sbc.fillStyle = '#38bdf8'; sbc.fillText('MISAFIR : 82', 256, 145);
        sbc.fillStyle = '#eab308'; sbc.font = '34px Arial';
        sbc.fillText('ÇEYREK: 4  |  01:24', 256, 215);
        const scoreboard = new THREE.Mesh(
            new THREE.BoxGeometry(4, 2, 1.8),
            new THREE.MeshStandardMaterial({ map: new THREE.CanvasTexture(sbCv), emissive: 0x222222 })
        );
        scoreboard.position.set(-12.5, 6.2, -10);
        buildingGroup.add(scoreboard);

        const ballRack = new THREE.Group();
        const rackFrame = new THREE.Mesh(new THREE.BoxGeometry(0.9, 1.1, 1.6), matMetalChrome);
        ballRack.add(rackFrame);
        for (let bx = -0.25; bx <= 0.25; bx += 0.5) {
            for (let bz = -0.5; bz <= 0.5; bz += 0.5) {
                const ball = new THREE.Mesh(new THREE.SphereGeometry(0.18, 12, 12), new THREE.MeshStandardMaterial({ color: 0xe65100, roughness: 0.6 }));
                ball.position.set(bx, 0.4, bz);
                ballRack.add(ball);
            }
        }
        ballRack.position.set(-4.5, 0.5, -3.2);
        buildingGroup.add(ballRack);

        // --- FITNESS & PT STÜDYOSU ---
        const gymFloorMesh = new THREE.Mesh(new THREE.BoxGeometry(12, 0.12, 16), matGymFloor);
        gymFloorMesh.position.set(15.5, 0.22, -10);
        gymFloorMesh.receiveShadow = true;
        buildingGroup.add(gymFloorMesh);

        function createBenchPress(x, z) {
            const bp = new THREE.Group();
            const pad = new THREE.Mesh(new THREE.BoxGeometry(1.6, 0.18, 0.5), matWallAccent);
            pad.position.set(0, 0.45, 0);
            const legs = new THREE.Mesh(new THREE.BoxGeometry(1.4, 0.45, 0.4), matMetalDark);
            legs.position.set(0, 0.22, 0);
            const rackL = new THREE.Mesh(new THREE.CylinderGeometry(0.04, 0.04, 1.2), matMetalChrome);
            rackL.position.set(-0.7, 0.6, 0.35);
            const rackR = rackL.clone(); rackR.position.x = 0.7;
            const bar = new THREE.Mesh(new THREE.CylinderGeometry(0.03, 0.03, 2.2), matMetalChrome);
            bar.rotation.z = Math.PI / 2; bar.position.set(0, 1.15, 0.35);
            const p1 = new THREE.Mesh(new THREE.CylinderGeometry(0.28, 0.28, 0.08), matWallAccent);
            p1.rotation.z = Math.PI / 2; p1.position.set(-0.95, 1.15, 0.35);
            const p2 = p1.clone(); p2.position.x = 0.95;
            bp.add(pad, legs, rackL, rackR, bar, p1, p2);
            bp.position.set(x, 0.2, z);
            return bp;
        }
        buildingGroup.add(createBenchPress(18, -15));
        buildingGroup.add(createBenchPress(18, -12));

        const squatRack = new THREE.Group();
        const sqFrame = new THREE.Mesh(new THREE.BoxGeometry(1.4, 2.4, 1.4), new THREE.MeshStandardMaterial({ color: 0xff5722, roughness: 0.3 }));
        sqFrame.position.y = 1.2;
        const sqBar = new THREE.Mesh(new THREE.CylinderGeometry(0.03, 0.03, 2.0), matMetalChrome);
        sqBar.rotation.z = Math.PI / 2; sqBar.position.set(0, 1.6, 0);
        squatRack.add(sqFrame, sqBar);
        squatRack.position.set(13, 0.2, -15);
        buildingGroup.add(squatRack);

        const dbRack = new THREE.Group();
        const dbTable = new THREE.Mesh(new THREE.BoxGeometry(0.6, 0.8, 4.5), matMetalDark);
        dbTable.position.set(0, 0.4, 0);
        dbRack.add(dbTable);
        for (let dz = -1.8; dz <= 1.8; dz += 0.5) {
            const db = new THREE.Mesh(new THREE.CylinderGeometry(0.07, 0.07, 0.35), matMetalChrome);
            db.rotation.x = Math.PI / 2; db.position.set(0, 0.85, dz);
            const wL = new THREE.Mesh(new THREE.CylinderGeometry(0.12, 0.12, 0.06), matMetalDark);
            wL.rotation.x = Math.PI / 2; wL.position.set(0, 0.85, dz - 0.15);
            const wR = wL.clone(); wR.position.z = dz + 0.15;
            dbRack.add(db, wL, wR);
        }
        dbRack.position.set(21, 0.2, -8.5);
        buildingGroup.add(dbRack);

        function createTreadmill(x, z) {
            const tm = new THREE.Group();
            const base = new THREE.Mesh(new THREE.BoxGeometry(0.8, 0.2, 1.8), new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.4 }));
            base.position.y = 0.1;
            const belt = new THREE.Mesh(new THREE.BoxGeometry(0.6, 0.05, 1.6), new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.9 }));
            belt.position.y = 0.21;
            const postL = new THREE.Mesh(new THREE.CylinderGeometry(0.03, 0.03, 1.1), matMetalChrome);
            postL.position.set(-0.35, 0.65, 0.7);
            const postR = postL.clone(); postR.position.x = 0.35;
            const consoleBox = new THREE.Mesh(new THREE.BoxGeometry(0.7, 0.3, 0.2), new THREE.MeshStandardMaterial({ color: 0x0284c7, emissive: 0x0284c7, emissiveIntensity: 0.4 }));
            consoleBox.position.set(0, 1.15, 0.7); consoleBox.rotation.x = -0.3;
            tm.add(base, belt, postL, postR, consoleBox);
            tm.position.set(x, 0.2, z);
            return tm;
        }
        buildingGroup.add(createTreadmill(12, -4.5));
        buildingGroup.add(createTreadmill(14, -4.5));
        buildingGroup.add(createTreadmill(16, -4.5));

        const mat1 = new THREE.Mesh(new THREE.BoxGeometry(1.6, 0.02, 0.8), new THREE.MeshStandardMaterial({ color: 0x10b981 }));
        mat1.position.set(13.5, 0.23, -8);
        const mat2 = new THREE.Mesh(new THREE.BoxGeometry(1.6, 0.02, 0.8), new THREE.MeshStandardMaterial({ color: 0x6366f1 }));
        mat2.position.set(16, 0.23, -8);
        buildingGroup.add(mat1, mat2);

        // --- VOLEYBOL SAHASI ---
        const volleyFloorMesh = new THREE.Mesh(new THREE.BoxGeometry(16, 0.12, 10), matVolleyFloor);
        volleyFloorMesh.position.set(-12, 0.22, 5);
        buildingGroup.add(volleyFloorMesh);

        const vNetGroup = new THREE.Group();
        const vPost1 = new THREE.Mesh(new THREE.CylinderGeometry(0.06, 0.06, 2.2), matMetalChrome);
        vPost1.position.set(-4.5, 1.1, 0);
        const vPost2 = vPost1.clone(); vPost2.position.x = 4.5;
        const vNetMesh = new THREE.Mesh(
            new THREE.BoxGeometry(9, 0.85, 0.04),
            new THREE.MeshStandardMaterial({ color: 0xffffff, transparent: true, opacity: 0.75 })
        );
        vNetMesh.position.set(0, 1.6, 0);
        vNetGroup.add(vPost1, vPost2, vNetMesh);

        const refStand = new THREE.Group();
        const refLadder = new THREE.Mesh(new THREE.CylinderGeometry(0.04, 0.04, 2.4), matWallAccent);
        refLadder.position.set(-4.9, 1.2, 0);
        const refSeat = new THREE.Mesh(new THREE.BoxGeometry(0.6, 0.5, 0.6), new THREE.MeshStandardMaterial({ color: 0xffffff }));
        refSeat.position.set(-4.9, 2.3, 0);
        refStand.add(refLadder, refSeat);
        vNetGroup.add(refStand);
        vNetGroup.position.set(-12, 0.2, 5);
        buildingGroup.add(vNetGroup);

        // --- SOYUNMA ODALARI & DUŞLAR ---
        const lockerArea = new THREE.Group();
        const lockerFloor = new THREE.Mesh(new THREE.BoxGeometry(10, 0.12, 16), matTileFloor);
        lockerFloor.position.set(3, 0.22, -10);
        lockerArea.add(lockerFloor);

        function createLockerRow(x, z, rotY) {
            const lr = new THREE.Group();
            for (let i = 0; i < 6; i++) {
                const locker = new THREE.Mesh(
                    new THREE.BoxGeometry(0.8, 2.6, 0.7),
                    new THREE.MeshStandardMaterial({ color: (i % 2 === 0) ? 0x0284c7 : 0x1e293b, metalness: 0.5, roughness: 0.3 })
                );
                locker.position.set(i * 0.82, 1.3, 0);
                lr.add(locker);
            }
            lr.position.set(x, 0.2, z);
            lr.rotation.y = rotY;
            return lr;
        }
        lockerArea.add(createLockerRow(0.5, -18, 0));
        lockerArea.add(createLockerRow(0.5, -14, 0));

        const bench = new THREE.Mesh(new THREE.BoxGeometry(4.5, 0.45, 0.5), new THREE.MeshStandardMaterial({ color: 0xd97706, roughness: 0.4 }));
        bench.position.set(2.5, 0.45, -16);
        lockerArea.add(bench);

        for (let si = 0; si < 3; si++) {
            const showerGlass = new THREE.Mesh(new THREE.BoxGeometry(0.08, 2.4, 1.4), matGlass);
            showerGlass.position.set(7.5, 1.4, -17 + si * 1.6);
            const showerHead = new THREE.Mesh(new THREE.CylinderGeometry(0.12, 0.12, 0.05), matMetalChrome);
            showerHead.position.set(7.2, 2.2, -17 + si * 1.6);
            lockerArea.add(showerGlass, showerHead);
        }
        buildingGroup.add(lockerArea);

        // --- GİRİŞ FUAYESİ & TURNİKELER ---
        const foyer = new THREE.Group();
        const desk = new THREE.Mesh(
            new THREE.CylinderGeometry(2.4, 2.4, 1.1, 16, 1, false, 0, Math.PI),
            new THREE.MeshStandardMaterial({ color: 0xff5722, roughness: 0.3 })
        );
        desk.rotation.y = -Math.PI / 2; desk.position.set(3, 0.75, 4);
        const monitor = new THREE.Mesh(new THREE.BoxGeometry(0.8, 0.5, 0.1), new THREE.MeshStandardMaterial({ color: 0x0284c7, emissive: 0x0284c7, emissiveIntensity: 0.5 }));
        monitor.position.set(3, 1.5, 3.8);
        foyer.add(desk, monitor);

        function createTurnstile(x, z) {
            const ts = new THREE.Group();
            const body = new THREE.Mesh(new THREE.BoxGeometry(0.35, 1.05, 0.9), matMetalChrome);
            body.position.y = 0.55;
            const glassFlap = new THREE.Mesh(new THREE.BoxGeometry(0.4, 0.7, 0.06), new THREE.MeshBasicMaterial({ color: 0x10b981, transparent: true, opacity: 0.8 }));
            glassFlap.position.set(0.35, 0.65, 0);
            ts.add(body, glassFlap);
            ts.position.set(x, 0.2, z);
            return ts;
        }
        foyer.add(createTurnstile(1, 9));
        foyer.add(createTurnstile(2.5, 9));
        foyer.add(createTurnstile(4, 9));
        buildingGroup.add(foyer);

        // --- FİT KAFE & PROTEIN BAR ---
        const cafeGroup = new THREE.Group();
        const barCounter = new THREE.Mesh(new THREE.BoxGeometry(6.5, 1.1, 1.2), new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.4 }));
        barCounter.position.set(15.5, 0.75, 5);
        const barTop = new THREE.Mesh(new THREE.BoxGeometry(6.8, 0.1, 1.4), new THREE.MeshStandardMaterial({ color: 0xff5722, roughness: 0.2 }));
        barTop.position.set(15.5, 1.35, 5);
        cafeGroup.add(barCounter, barTop);

        for (let bx = 13.2; bx <= 17.8; bx += 1.5) {
            const stool = new THREE.Group();
            const sPole = new THREE.Mesh(new THREE.CylinderGeometry(0.04, 0.04, 0.8), matMetalChrome);
            sPole.position.y = 0.4;
            const sSeat = new THREE.Mesh(new THREE.CylinderGeometry(0.28, 0.28, 0.08), matWallAccent);
            sSeat.position.y = 0.82;
            stool.add(sPole, sSeat);
            stool.position.set(bx, 0.2, 6.2);
            cafeGroup.add(stool);
        }

        const shelf = new THREE.Mesh(new THREE.BoxGeometry(5.5, 0.08, 0.4), matMetalChrome);
        shelf.position.set(15.5, 2.2, 3.2);
        cafeGroup.add(shelf);
        const pColors = [0xef4444, 0x3b82f6, 0x10b981, 0xf59e0b, 0x8b5cf6];
        pColors.forEach((col, idx) => {
            const tub = new THREE.Mesh(new THREE.CylinderGeometry(0.16, 0.16, 0.45, 12), new THREE.MeshStandardMaterial({ color: col }));
            tub.position.set(13.6 + idx * 0.9, 2.45, 3.2);
            cafeGroup.add(tub);
        });
        buildingGroup.add(cafeGroup);

        // ============================================================
        // 7. 3D PLAYSTATION & DOOM (1999) RETRO OYUN KÖŞESİ (LOUNGE)
        // ============================================================
        const psLoungeGroup = new THREE.Group();
        buildingGroup.add(psLoungeGroup);

        // Tıklanabilir nesneler listesi (Raycasting için)
        const interactivePsObjects = [];

        // A. Oyuncu Masası / TV Standı (x: 8.5, z: 3.5)
        const psDesk = new THREE.Mesh(
            new THREE.BoxGeometry(3.2, 0.85, 1.4),
            new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.3, metalness: 0.2 })
        );
        psDesk.position.set(8.5, 0.45, 3.5);
        psDesk.castShadow = true;
        psLoungeGroup.add(psDesk);
        interactivePsObjects.push(psDesk);

        // B. Büyük Kavisli Gaming TV Ekranı
        // Ekran Tekstürü: Ateşli DOOM Logosu + PlayStation Markası
        const doomCv = document.createElement('canvas');
        doomCv.width = 1024; doomCv.height = 576;
        const dctx = doomCv.getContext('2d');

        function updateDoomScreenTexture(animTime) {
            dctx.fillStyle = '#0a0000';
            dctx.fillRect(0, 0, 1024, 576);

            // Arka plan lav & cehennem alevi gradyanı
            const grad = dctx.createRadialGradient(512, 288, 50, 512, 288, 500);
            grad.addColorStop(0, '#7f1d1d');
            grad.addColorStop(0.5, '#450a0a');
            grad.addColorStop(1, '#050202');
            dctx.fillStyle = grad;
            dctx.fillRect(0, 0, 1024, 576);

            // Retro Tarama Çizgileri (Scanlines)
            dctx.fillStyle = 'rgba(0, 0, 0, 0.25)';
            for (let y = 0; y < 576; y += 4) {
                dctx.fillRect(0, y, 1024, 2);
            }

            // SONY PlayStation Üst Başlık
            dctx.fillStyle = '#38bdf8';
            dctx.font = 'bold 32px "Courier New", monospace';
            dctx.textAlign = 'center';
            dctx.fillText('★ SONY PlayStation (PSX 1999) ★', 512, 85);

            // DOOM İkonik Başlığı (Ateşli & 3D Kabartmalı)
            dctx.fillStyle = '#eab308';
            dctx.font = '900 130px Impact, Arial Black, sans-serif';
            dctx.shadowColor = '#ef4444';
            dctx.shadowBlur = 35;
            dctx.fillText('DOOM', 512, 260);
            dctx.shadowBlur = 0;

            dctx.strokeStyle = '#000000';
            dctx.lineWidth = 6;
            dctx.strokeText('DOOM', 512, 260);

            // Alt Yazı: TIKLA VE OYNA
            const blink = Math.sin(animTime * 5) > 0;
            if (blink) {
                dctx.fillStyle = '#ffffff';
                dctx.font = 'bold 42px "Courier New", monospace';
                dctx.fillText('▶ [ BURAYA TIKLA & OYNA ] ◀', 512, 380);
            }

            dctx.fillStyle = '#94a3b8';
            dctx.font = '24px Arial, sans-serif';
            dctx.fillText('Kagan Spor Kompleksi Retro Lounge', 512, 450);
            dctx.fillStyle = '#ff5722';
            dctx.fillText('Klavye (WASD/Ok) ve Gamepad Destekli', 512, 495);
        }

        updateDoomScreenTexture(0);
        const doomScreenTex = new THREE.CanvasTexture(doomCv);

        // TV Gövdesi
        const tvFrame = new THREE.Mesh(
            new THREE.BoxGeometry(2.6, 1.5, 0.12),
            new THREE.MeshStandardMaterial({ color: 0x020617, roughness: 0.2, metalness: 0.8 })
        );
        tvFrame.position.set(8.5, 1.85, 3.1);
        psLoungeGroup.add(tvFrame);
        interactivePsObjects.push(tvFrame);

        // TV Ekran Camı / Matrisi
        const tvScreen = new THREE.Mesh(
            new THREE.PlaneGeometry(2.45, 1.38),
            new THREE.MeshStandardMaterial({
                map: doomScreenTex,
                emissive: 0x331111,
                roughness: 0.1,
                metalness: 0.1
            })
        );
        tvScreen.position.set(8.5, 1.85, 3.17);
        psLoungeGroup.add(tvScreen);
        interactivePsObjects.push(tvScreen);

        // C. SONY PLAYSTATION KONSOLU
        const psConsoleGroup = new THREE.Group();
        // Konsol Gövdesi (Klasik PS Gri / Koyu Grafit)
        const psBody = new THREE.Mesh(
            new THREE.BoxGeometry(0.85, 0.16, 0.65),
            new THREE.MeshStandardMaterial({ color: 0x94a3b8, roughness: 0.4, metalness: 0.1 })
        );
        psBody.position.y = 0.08;
        psConsoleGroup.add(psBody);

        // Dairesel CD Kapağı
        const psDiscCover = new THREE.Mesh(
            new THREE.CylinderGeometry(0.24, 0.24, 0.02, 24),
            new THREE.MeshStandardMaterial({ color: 0x64748b, roughness: 0.5 })
        );
        psDiscCover.position.set(0, 0.17, -0.05);
        psConsoleGroup.add(psDiscCover);

        // Güç ve Reset Butonları
        const psPwrBtn = new THREE.Mesh(new THREE.CylinderGeometry(0.04, 0.04, 0.03, 16), new THREE.MeshStandardMaterial({ color: 0x334155 }));
        psPwrBtn.position.set(-0.3, 0.17, 0.18);
        const psOpenBtn = new THREE.Mesh(new THREE.CylinderGeometry(0.04, 0.04, 0.03, 16), new THREE.MeshStandardMaterial({ color: 0x334155 }));
        psOpenBtn.position.set(0.3, 0.17, 0.18);
        psConsoleGroup.add(psPwrBtn, psOpenBtn);

        // Ön Panel Mavi Işık / LED Barı
        const psLed = new THREE.Mesh(new THREE.BoxGeometry(0.3, 0.03, 0.03), new THREE.MeshBasicMaterial({ color: 0x38bdf8 }));
        psLed.position.set(0, 0.08, 0.33);
        psConsoleGroup.add(psLed);

        psConsoleGroup.position.set(8.5, 0.88, 3.75);
        psLoungeGroup.add(psConsoleGroup);
        interactivePsObjects.push(psBody, psDiscCover);

        // D. İKİ ADET PLAYSTATION DUALSHOCK CONTROLLER
        function createPsController(x, z, rotY) {
            const ctrl = new THREE.Group();
            // Kumanda Gövdesi
            const ctrlBody = new THREE.Mesh(new THREE.BoxGeometry(0.32, 0.07, 0.22), new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.4 }));
            ctrl.add(ctrlBody);

            // Sol ve Sağ Tutma Kolları
            const gripL = new THREE.Mesh(new THREE.CylinderGeometry(0.05, 0.04, 0.25), new THREE.MeshStandardMaterial({ color: 0x0f172a }));
            gripL.rotation.z = 0.4; gripL.position.set(-0.16, -0.03, 0.04);
            const gripR = gripL.clone(); gripR.rotation.z = -0.4; gripR.position.x = 0.16;
            ctrl.add(gripL, gripR);

            // D-Pad & 4 Renkli Eylem Tuşları (△ ◯ ✕ ▢)
            const dpad = new THREE.Mesh(new THREE.BoxGeometry(0.07, 0.03, 0.07), new THREE.MeshStandardMaterial({ color: 0x000000 }));
            dpad.position.set(-0.09, 0.04, -0.02);
            const actionBtns = new THREE.Mesh(new THREE.BoxGeometry(0.07, 0.03, 0.07), new THREE.MeshStandardMaterial({ color: 0x000000 }));
            actionBtns.position.set(0.09, 0.04, -0.02);
            ctrl.add(dpad, actionBtns);

            // İkiz Analog Thumbsticks
            const stickL = new THREE.Mesh(new THREE.CylinderGeometry(0.028, 0.028, 0.04), new THREE.MeshStandardMaterial({ color: 0x0284c7 }));
            stickL.position.set(-0.045, 0.05, 0.04);
            const stickR = stickL.clone(); stickR.position.x = 0.045;
            ctrl.add(stickL, stickR);

            ctrl.position.set(x, 0.91, z);
            ctrl.rotation.y = rotY;
            return ctrl;
        }

        const ctrl1 = createPsController(7.5, 3.8, 0.25);
        const ctrl2 = createPsController(9.5, 3.8, -0.2);
        psLoungeGroup.add(ctrl1, ctrl2);
        interactivePsObjects.push(ctrl1, ctrl2);

        // E. OYUNCU PUFU / KOLTUĞU (TV'nin karşısında)
        const psCouch = new THREE.Group();
        const seat = new THREE.Mesh(new THREE.BoxGeometry(1.6, 0.45, 1.2), new THREE.MeshStandardMaterial({ color: 0x0369a1, roughness: 0.6 }));
        seat.position.y = 0.22;
        const back = new THREE.Mesh(new THREE.BoxGeometry(1.6, 0.7, 0.35), new THREE.MeshStandardMaterial({ color: 0x0284c7, roughness: 0.5 }));
        back.position.set(0, 0.55, 0.45);
        psCouch.add(seat, back);
        psCouch.position.set(8.5, 0.2, 5.4);
        psLoungeGroup.add(psCouch);

        // F. HAVADA YÜZEN 3D ANİMASYONLU ETİKET (DOOM 1999 TIKLA)
        const psBadgeGroup = new THREE.Group();
        const psBadgeMesh = new THREE.Mesh(
            new THREE.BoxGeometry(2.2, 0.45, 0.08),
            new THREE.MeshStandardMaterial({ color: 0x7f1d1d, emissive: 0x450a0a })
        );
        const psBadgeCv = document.createElement('canvas');
        psBadgeCv.width = 512; psBadgeCv.height = 128;
        const pbctx = psBadgeCv.getContext('2d');
        pbctx.fillStyle = '#7f1d1d'; pbctx.fillRect(0, 0, 512, 128);
        pbctx.strokeStyle = '#ff5722'; pbctx.lineWidth = 8; pbctx.strokeRect(4, 4, 504, 120);
        pbctx.fillStyle = '#ffffff'; pbctx.font = 'bold 44px Arial, sans-serif'; pbctx.textAlign = 'center';
        pbctx.fillText('🎮 PLAYSTATION • DOOM', 256, 55);
        pbctx.fillStyle = '#fde047'; pbctx.font = 'bold 30px "Courier New", monospace';
        pbctx.fillText('⚡ TIKLA VE OYNA ⚡', 256, 100);
        psBadgeMesh.material.map = new THREE.CanvasTexture(psBadgeCv);

        psBadgeGroup.add(psBadgeMesh);
        psBadgeGroup.position.set(8.5, 3.1, 3.1);
        psLoungeGroup.add(psBadgeGroup);
        interactivePsObjects.push(psBadgeMesh);

        // ============================================================
        // 8. ÇATI KESİTİ & BİNA TABELASI
        // ============================================================
        const roofGroup = new THREE.Group();
        complexGroup.add(roofGroup);

        const mainRoofGeo = new THREE.CylinderGeometry(15, 15, 45, 32, 1, false, 0, Math.PI);
        const mainRoofMesh = new THREE.Mesh(mainRoofGeo, new THREE.MeshStandardMaterial({
            color: 0xf1f5f9,
            roughness: 0.3,
            metalness: 0.3,
            side: THREE.DoubleSide
        }));
        mainRoofMesh.rotation.z = Math.PI / 2;
        mainRoofMesh.rotation.y = Math.PI / 2;
        mainRoofMesh.position.set(0, 8.5, -4);
        mainRoofMesh.scale.set(0.7, 0.35, 1);
        mainRoofMesh.castShadow = true;
        roofGroup.add(mainRoofMesh);

        const roofTrim = new THREE.Mesh(new THREE.BoxGeometry(44.5, 0.35, 0.5), matWallAccent);
        roofTrim.position.set(0, 8.6, 6.2);
        roofGroup.add(roofTrim);

        const signCanvas = document.createElement('canvas');
        signCanvas.width = 1024; signCanvas.height = 256;
        const sctx = signCanvas.getContext('2d');
        sctx.fillStyle = '#0f172a'; sctx.fillRect(0, 0, 1024, 256);
        sctx.lineWidth = 10; sctx.strokeStyle = '#ff5722'; sctx.strokeRect(10, 10, 1004, 236);
        sctx.font = 'bold 74px "Bebas Neue", Arial, sans-serif';
        sctx.fillStyle = '#ffffff'; sctx.textAlign = 'center';
        sctx.fillText('🏆 KAGAN SPOR KOMPLEKSİ', 512, 115);
        sctx.font = 'bold 36px Arial, sans-serif';
        sctx.fillStyle = '#ff5722';
        sctx.fillText('BASKETBOL • PT & FITNESS • VOLEYBOL • FIT KAFE • PS LOUNGE', 512, 185);

        const signMesh = new THREE.Mesh(
            new THREE.BoxGeometry(16, 3.2, 0.3),
            new THREE.MeshStandardMaterial({ map: new THREE.CanvasTexture(signCanvas), emissive: 0x111111 })
        );
        signMesh.position.set(0, 10.5, 6);
        roofGroup.add(signMesh);

        let isRoofOpen = false;
        let roofTargetY = 0;
        let roofTargetOpacity = 1.0;

        function toggleRoof(open) {
            isRoofOpen = (typeof open === 'boolean') ? open : !isRoofOpen;
            roofTargetY = isRoofOpen ? 22 : 0;
            roofTargetOpacity = isRoofOpen ? 0.05 : 1.0;

            const roofBtn = document.getElementById('spor3dToggleRoof');
            if (roofBtn) {
                if (isRoofOpen) {
                    roofBtn.innerHTML = '🏢 Çatıyı Kapat (Dış Mimari)';
                    roofBtn.classList.add('active');
                } else {
                    roofBtn.innerHTML = '🏢 Çatıyı Aç/Kapat';
                    roofBtn.classList.remove('active');
                }
            }
        }

        // ============================================================
        // 9. 3D FIRST-PERSON KARAKTER MODELİ
        // ============================================================
        const fpCharacter = new THREE.Group();
        complexGroup.add(fpCharacter);

        const matSkin = new THREE.MeshStandardMaterial({ color: 0xfbcfe8, roughness: 0.7 });
        const matJersey = new THREE.MeshStandardMaterial({ color: 0xff5722, roughness: 0.4 });
        const matShorts = new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.6 });
        const matShoes = new THREE.MeshStandardMaterial({ color: 0xffffff, roughness: 0.2 });
        const matCap = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.4 });

        const torso = new THREE.Mesh(new THREE.BoxGeometry(0.5, 0.65, 0.28), matJersey);
        torso.position.y = 1.15; torso.castShadow = true;
        fpCharacter.add(torso);

        const numCv = document.createElement('canvas');
        numCv.width = 128; numCv.height = 128;
        const nctx = numCv.getContext('2d');
        nctx.fillStyle = '#ff5722'; nctx.fillRect(0, 0, 128, 128);
        nctx.fillStyle = '#ffffff'; nctx.font = 'bold 70px Arial'; nctx.textAlign = 'center';
        nctx.fillText('10', 64, 90);
        const numMesh = new THREE.Mesh(new THREE.PlaneGeometry(0.24, 0.24), new THREE.MeshBasicMaterial({ map: new THREE.CanvasTexture(numCv) }));
        numMesh.position.set(0, 1.2, 0.145);
        fpCharacter.add(numMesh);

        const headGroup = new THREE.Group();
        headGroup.position.set(0, 1.62, 0);
        const headMesh = new THREE.Mesh(new THREE.SphereGeometry(0.18, 16, 16), matSkin);
        headGroup.add(headMesh);

        const capCrown = new THREE.Mesh(new THREE.SphereGeometry(0.19, 16, 16, 0, Math.PI * 2, 0, Math.PI / 2), matCap);
        capCrown.position.y = 0.04;
        const capVisor = new THREE.Mesh(new THREE.BoxGeometry(0.22, 0.03, 0.16), matCap);
        capVisor.position.set(0, 0.08, 0.18); capVisor.rotation.x = -0.12;
        headGroup.add(capCrown, capVisor);
        fpCharacter.add(headGroup);

        const armGroupL = new THREE.Group();
        armGroupL.position.set(-0.32, 1.4, 0);
        const armMeshL = new THREE.Mesh(new THREE.CylinderGeometry(0.06, 0.05, 0.55), matSkin);
        armMeshL.position.y = -0.25;
        armGroupL.add(armMeshL);
        fpCharacter.add(armGroupL);

        const armGroupR = new THREE.Group();
        armGroupR.position.set(0.32, 1.4, 0);
        const armMeshR = new THREE.Mesh(new THREE.CylinderGeometry(0.06, 0.05, 0.55), matSkin);
        armMeshR.position.y = -0.25;
        armGroupR.add(armMeshR);
        fpCharacter.add(armGroupR);

        const pelvis = new THREE.Mesh(new THREE.BoxGeometry(0.48, 0.22, 0.26), matShorts);
        pelvis.position.y = 0.75;
        fpCharacter.add(pelvis);

        const legGroupL = new THREE.Group();
        legGroupL.position.set(-0.16, 0.7, 0);
        const legMeshL = new THREE.Mesh(new THREE.CylinderGeometry(0.07, 0.06, 0.65), matSkin);
        legMeshL.position.y = -0.32;
        const shoeL = new THREE.Mesh(new THREE.BoxGeometry(0.15, 0.12, 0.3), matShoes);
        shoeL.position.set(0, -0.62, 0.06);
        legGroupL.add(legMeshL, shoeL);
        fpCharacter.add(legGroupL);

        const legGroupR = new THREE.Group();
        legGroupR.position.set(0.16, 0.7, 0);
        const legMeshR = new THREE.Mesh(new THREE.CylinderGeometry(0.07, 0.06, 0.65), matSkin);
        legMeshR.position.y = -0.32;
        const shoeR = new THREE.Mesh(new THREE.BoxGeometry(0.15, 0.12, 0.3), matShoes);
        shoeR.position.set(0, -0.62, 0.06);
        legGroupR.add(legMeshR, shoeR);
        fpCharacter.add(legGroupR);

        fpCharacter.position.set(2.5, 0.2, 9.8);
        fpCharacter.rotation.y = Math.PI;

        // ============================================================
        // 10. FIRST-PERSON ROTA TANIMI (PLAYSTATION DURAĞI DAHİL)
        // ============================================================
        const tourWaypoints = [
            {
                name: "Giriş Fuayesi & Elektronik Turnikeler",
                title: "🏛️ Giriş Fuayesi & Elektronik Turnikeler",
                desc: "Kagan Spor Kompleksi ana girişindeyiz. QR/Kart okutmalı akıllı turnikelerden geçip resepsiyon ve danışma alanına ulaşıyoruz.",
                x: 2.5, z: 8.5,
                look: { x: 2.5, y: 1.5, z: 3.5 },
                pause: 2.5
            },
            {
                name: "PlayStation & DOOM (1999) Gaming Lounge",
                title: "🎮 PlayStation & DOOM (1999) Retro Oyun Köşesi",
                desc: "Sporcularımız ve üyelerimiz için PlayStation oyun istasyonu! Konsola veya ekrana tıklayarak efsanevi DOOM oyununu hemen oynayabilirsiniz.",
                x: 8.5, z: 6.0,
                look: { x: 8.5, y: 1.85, z: 3.1 },
                pause: 3.5
            },
            {
                name: "Fit Kafe & Protein Bar",
                title: "☕ Fit Kafe & Protein Bar",
                desc: "Antrenman öncesi pre-workout ve sonrası whey protein shakeler, vitamin barı, soğuk sıkım taze meyve suları ve dinlenme tabureleri.",
                x: 14.0, z: 5.5,
                look: { x: 15.5, y: 2.2, z: 3.2 },
                pause: 3.0
            },
            {
                name: "PT & Fitness - Kardiyo Parkuru",
                title: "🏃 PT & Fitness - Kardiyo Parkuru",
                desc: "Darbe emici kauçuk zemin üzerindeki dijital ekranlı koşu bantları ve panoramik dış manzaralı kardiyo istasyonları.",
                x: 14.0, z: -4.5,
                look: { x: 13.0, y: 1.3, z: -4.5 },
                pause: 2.8
            },
            {
                name: "PT & Fitness - Serbest Ağırlık & Bench Press",
                title: "🏋️ PT & Fitness - Serbest Ağırlık & Squat Kafesi",
                desc: "Olimpik halter barları, ayarlanabilir profesyonel bench press istasyonları ve ağır antrenmanlar için güvenlik kilitli squat kafesi.",
                x: 16.5, z: -13.0,
                look: { x: 18.0, y: 1.2, z: -14.0 },
                pause: 3.0
            },
            {
                name: "PT & Fitness - Dambıl İstasyonu & Matlar",
                title: "💪 PT & Fitness - Dambıl İstasyonu & Esneme",
                desc: "2.5 kg'dan 40 kg'a kadar çift kademeli krom dambıl standı, core antrenman matları ve kettlebell serbest alanımız.",
                x: 18.5, z: -8.0,
                look: { x: 21.0, y: 1.1, z: -8.5 },
                pause: 2.8
            },
            {
                name: "Soyunma Odaları & Şifreli Dolaplar",
                title: "🔒 Soyunma Odaları & Şifreli Dolaplar",
                desc: "Kişiye özel elektronik şifreli geniş çelik dolaplar, konforlu ahşap soyunma bankları ve ferah havalandırmalı ortam.",
                x: 3.0, z: -14.0,
                look: { x: 1.5, y: 1.4, z: -16.0 },
                pause: 2.8
            },
            {
                name: "Duş Alanları & Hijyen Kabinleri",
                title: "🚿 Duş Alanları & Hijyen Kabinleri",
                desc: "Buzlu cam separatörler, krom masaj başlıklı duş bataryaları ve 7/24 kesintisiz sıcak su ile maksimum hijyen.",
                x: 5.5, z: -16.0,
                look: { x: 7.5, y: 1.8, z: -16.0 },
                pause: 2.8
            },
            {
                name: "Basketbol Arena - Saha Girişi",
                title: "🏀 Basketbol Arena - Saha Girişi",
                desc: "Büyük salona adım atıyoruz: FIBA onaylı vernikli ahşap parke zemin, darbe emici elastik alt yapı ve resmi saha çizgileri.",
                x: -8.0, z: -8.0,
                look: { x: -12.5, y: 1.5, z: -10.0 },
                pause: 2.5
            },
            {
                name: "Basketbol Arena - Orta Saha & LED Skorboard",
                title: "🏆 Basketbol Arena - Orta Saha & Asma Skorboard",
                desc: "Tavana asılı 4 yönlü dijital LED skorboard (Kagan Spor: 88 - Misafir: 82). Canlı maçlar ve turnuvalar için profesyonel atmosfer.",
                x: -12.5, z: -10.0,
                look: { x: -12.5, y: 6.2, z: -10.0 },
                pause: 3.5
            },
            {
                name: "Basketbol Arena - Pota ve Seyirci Tribünleri",
                title: "🎯 Pota Altı & 3 Kademeli Tribünler",
                desc: "Kırılmaz temperli cam panya, yaylı profesyonel smaç çemberi ve taraftarlar için 3 kademeli mavi tribün koltukları.",
                x: -12.5, z: -14.5,
                look: { x: -21.0, y: 2.2, z: -10.0 },
                pause: 3.0
            },
            {
                name: "Voleybol Sahası - Resmi Turnuva Filesi",
                title: "🏐 Voleybol Sahası - Resmi Turnuva Filesi",
                desc: "Esnek kaymaz zemin kaplaması, FIVB standartlarında gergi sistemli file, yan antenler ve hücum çizgileri.",
                x: -11.0, z: 4.5,
                look: { x: -12.0, y: 1.8, z: 6.5 },
                pause: 3.0
            },
            {
                name: "Voleybol Sahası - Resmi Hakem Kulesi",
                title: "⚖️ Resmi Hakem Kulesi & Saha Denetimi",
                desc: "Uluslararası standartlarda yüksek hakem sandalyesi ve saha içi teknik yönetim masası.",
                x: -15.5, z: 5.0,
                look: { x: -16.9, y: 2.3, z: 5.0 },
                pause: 2.8
            },
            {
                name: "Ana Girişe Dönüş - Tur Tamamlandı",
                title: "🎉 Kagan Spor Kompleksi Turu Tamamlandı!",
                desc: "Tüm odaları karakterin gözünden gezdiniz. 'PlayStation • DOOM' butonu ile oyuna başlayabilir veya WASD ile serbestçe gezebilirsiniz.",
                x: 2.5, z: 9.0,
                look: { x: 2.5, y: 1.5, z: 4.0 },
                pause: 4.0
            }
        ];

        let appMode = 0; // 0: Orbit, 1: FP Tour, 2: FP Free
        let isFirstPersonView = true;
        let currentWaypointIndex = 0;
        let waypointWaitTimer = 0;
        let isTourPaused = false;

        const keys = { w: false, a: false, s: false, d: false };
        let fpEuler = new THREE.Euler(0, Math.PI, 0, 'YXZ');
        let walkCycle = 0;
        let isWalking = false;

        // ============================================================
        // 11. PLAYSTATION VE DOOM MODAL ENTEGRASYONU
        // ============================================================
        const psModal = document.getElementById('sporPsDoomModal');
        const psModalBackdrop = document.getElementById('sporPsModalBackdrop');
        const psCloseBtn = document.getElementById('sporPsCloseBtn');
        const psFullscreenBtn = document.getElementById('sporPsFullscreenBtn');
        const psSwitchEngineBtn = document.getElementById('sporPsSwitchEngineBtn');
        const doomIframe = document.getElementById('sporDoomIframe');
        const doomCanvas = document.getElementById('sporDoomCanvas');
        const openPsDoomBtn = document.getElementById('spor3dOpenPsDoomBtn');

        // Doom Motor Linkleri
        const doomEngines = [
            { name: "JoeHeyming Web DOOM (WASM)", url: "https://joeheyming.github.io/doom/", isIframe: true },
            { name: "DOS.Zone Shareware DOOM", url: "https://dos.zone/player/?bundleUrl=https%3A%2F%2Fcdn.dos.zone%2Fcustom%2Fdos%2Fdoom.jsdos&anonymous=1", isIframe: true },
            { name: "Yerel Çevrimdışı Canvas DOOM", url: "", isIframe: false }
        ];
        let currentEngineIndex = 0;

        // Retro PlayStation Açılış Akoru (Web Audio API)
        function playPlayStationStartupChime() {
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;
                const actx = new AudioCtx();

                // Derin Bas Katmanı (PlayStation Bass Swell)
                const bassOsc = actx.createOscillator();
                const bassGain = actx.createGain();
                bassOsc.type = 'sawtooth';
                bassOsc.frequency.setValueAtTime(65.4, actx.currentTime); // C2
                bassGain.gain.setValueAtTime(0.01, actx.currentTime);
                bassGain.gain.exponentialRampToValueAtTime(0.35, actx.currentTime + 1.2);
                bassGain.gain.exponentialRampToValueAtTime(0.001, actx.currentTime + 3.8);
                bassOsc.connect(bassGain);
                bassGain.connect(actx.destination);
                bassOsc.start();
                bassOsc.stop(actx.currentTime + 4.0);

                // Parlak Çan / Shimmer Akoru
                const notes = [261.63, 329.63, 392.00, 523.25]; // C4, E4, G4, C5
                notes.forEach((freq, idx) => {
                    const osc = actx.createOscillator();
                    const g = actx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(freq, actx.currentTime + 0.4);
                    g.gain.setValueAtTime(0.01, actx.currentTime + 0.4);
                    g.gain.exponentialRampToValueAtTime(0.18, actx.currentTime + 0.8 + idx * 0.1);
                    g.gain.exponentialRampToValueAtTime(0.001, actx.currentTime + 3.5);
                    osc.connect(g);
                    g.connect(actx.destination);
                    osc.start(actx.currentTime + 0.4);
                    osc.stop(actx.currentTime + 3.6);
                });
            } catch (e) {
                // AudioContext engelliyse sessizce devam
            }
        }

        // PlayStation DOOM Modalı Aç
        function openPsDoomModal() {
            if (!psModal) return;
            playPlayStationStartupChime();
            psModal.style.display = 'flex';
            loadCurrentDoomEngine();
        }

        function closePsDoomModal() {
            if (!psModal) return;
            psModal.style.display = 'none';
            if (doomIframe) doomIframe.src = '';
            if (canvasDoomAnimId) {
                cancelAnimationFrame(canvasDoomAnimId);
                canvasDoomAnimId = null;
            }
        }

        function loadCurrentDoomEngine() {
            const engine = doomEngines[currentEngineIndex];
            if (engine.isIframe) {
                if (doomCanvas) doomCanvas.style.display = 'none';
                if (doomIframe) {
                    doomIframe.style.display = 'block';
                    if (doomIframe.src !== engine.url) {
                        doomIframe.src = engine.url;
                    }
                }
            } else {
                if (doomIframe) {
                    doomIframe.src = '';
                    doomIframe.style.display = 'none';
                }
                if (doomCanvas) {
                    doomCanvas.style.display = 'block';
                    startOfflineCanvasDoom();
                }
            }
            if (psSwitchEngineBtn) {
                psSwitchEngineBtn.textContent = '🔄 Motor: ' + (currentEngineIndex === 0 ? 'WASM DOOM' : (currentEngineIndex === 1 ? 'DOS.Zone' : 'Çevrimdışı'));
            }
        }

        if (psSwitchEngineBtn) {
            psSwitchEngineBtn.addEventListener('click', function () {
                currentEngineIndex = (currentEngineIndex + 1) % doomEngines.length;
                loadCurrentDoomEngine();
            });
        }

        if (psCloseBtn) psCloseBtn.addEventListener('click', closePsDoomModal);
        if (psModalBackdrop) psModalBackdrop.addEventListener('click', closePsDoomModal);
        if (openPsDoomBtn) openPsDoomBtn.addEventListener('click', openPsDoomModal);

        if (psFullscreenBtn) {
            psFullscreenBtn.addEventListener('click', function () {
                const screenWrapper = document.getElementById('sporPsScreenWrapper');
                if (!screenWrapper) return;
                if (!document.fullscreenElement) {
                    screenWrapper.requestFullscreen().catch(() => {});
                } else {
                    document.exitFullscreen().catch(() => {});
                }
            });
        }

        // ============================================================
        // 12. ÇEVRİMDİŞİ YEREL 3D CANVAS DOOM MOTORU (RAYCASTER)
        // ============================================================
        let canvasDoomAnimId = null;
        function startOfflineCanvasDoom() {
            if (!doomCanvas) return;
            const cv = doomCanvas;
            const ctx = cv.getContext('2d');
            cv.width = 640;
            cv.height = 400;

            const map = [
                [1,1,1,1,1,1,1,1,1,1,1,1],
                [1,0,0,0,0,0,1,0,0,0,0,1],
                [1,0,2,2,0,0,1,0,3,3,0,1],
                [1,0,2,0,0,0,0,0,0,3,0,1],
                [1,0,0,0,0,0,0,0,0,0,0,1],
                [1,0,0,0,1,1,1,0,0,0,0,1],
                [1,0,3,0,1,0,1,0,2,0,0,1],
                [1,0,3,0,0,0,0,0,2,0,0,1],
                [1,0,0,0,0,0,0,0,0,0,0,1],
                [1,1,1,1,1,1,1,1,1,1,1,1]
            ];
            const mapW = 12, mapH = 10;

            let playerX = 2.5, playerY = 4.5, playerAngle = 0;
            let playerHealth = 100, playerArmor = 50, playerAmmo = 50;
            let isShooting = false, shootTimer = 0;
            const doomKeys = {};

            function onDoomKeyDown(e) {
                if (cv.style.display === 'none') return;
                doomKeys[e.key.toLowerCase()] = true;
                if (e.key === ' ' || e.key === 'Control') {
                    isShooting = true;
                    shootTimer = 10;
                    if (playerAmmo > 0) playerAmmo--;
                }
            }
            function onDoomKeyUp(e) {
                doomKeys[e.key.toLowerCase()] = false;
            }
            window.addEventListener('keydown', onDoomKeyDown);
            window.addEventListener('keyup', onDoomKeyUp);

            cv.addEventListener('mousedown', function () {
                isShooting = true;
                shootTimer = 10;
                if (playerAmmo > 0) playerAmmo--;
            });

            function renderDoomFrame() {
                if (cv.style.display === 'none') {
                    window.removeEventListener('keydown', onDoomKeyDown);
                    window.removeEventListener('keyup', onDoomKeyUp);
                    return;
                }

                // Oyuncu Hareketi
                const rotSpeed = 0.045;
                const moveSpeed = 0.06;
                if (doomKeys['arrowleft'] || doomKeys['a']) playerAngle -= rotSpeed;
                if (doomKeys['arrowright'] || doomKeys['d']) playerAngle += rotSpeed;

                let dx = Math.cos(playerAngle) * moveSpeed;
                let dy = Math.sin(playerAngle) * moveSpeed;
                if (doomKeys['arrowup'] || doomKeys['w']) {
                    if (map[Math.floor(playerY)][Math.floor(playerX + dx * 2)] === 0) playerX += dx;
                    if (map[Math.floor(playerY + dy * 2)][Math.floor(playerX)] === 0) playerY += dy;
                }
                if (doomKeys['arrowdown'] || doomKeys['s']) {
                    if (map[Math.floor(playerY)][Math.floor(playerX - dx * 2)] === 0) playerX -= dx;
                    if (map[Math.floor(playerY - dy * 2)][Math.floor(playerX)] === 0) playerY -= dy;
                }

                // Tavan ve Zemin (Doom Koyu Gri / Kahve Tonları)
                ctx.fillStyle = '#1e1b18';
                ctx.fillRect(0, 0, cv.width, cv.height / 2);
                ctx.fillStyle = '#38332d';
                ctx.fillRect(0, cv.height / 2, cv.width, cv.height / 2);

                // Raycasting (Duvarları Çiz)
                const numRays = 160;
                const fov = Math.PI / 3;
                const colW = cv.width / numRays;

                for (let i = 0; i < numRays; i++) {
                    const rayAngle = playerAngle - fov / 2 + (i / numRays) * fov;
                    let distance = 0;
                    let hitWall = 0;
                    const cosA = Math.cos(rayAngle);
                    const sinA = Math.sin(rayAngle);

                    while (!hitWall && distance < 16) {
                        distance += 0.05;
                        const checkX = Math.floor(playerX + cosA * distance);
                        const checkY = Math.floor(playerY + sinA * distance);

                        if (checkX < 0 || checkX >= mapW || checkY < 0 || checkY >= mapH) {
                            hitWall = 1;
                        } else if (map[checkY][checkX] > 0) {
                            hitWall = map[checkY][checkX];
                        }
                    }

                    // Balıkgözü düzeltmesi
                    const correctedDist = distance * Math.cos(rayAngle - playerAngle);
                    const wallH = Math.min(cv.height, (cv.height / correctedDist) * 1.1);

                    // Duvar Renkleri (Doom Taş / Metal / Kan Rengi)
                    let baseColor = hitWall === 1 ? [140, 110, 80] : (hitWall === 2 ? [180, 50, 40] : [70, 90, 120]);
                    const shade = Math.max(0.15, Math.min(1.0, 1 - correctedDist / 12));
                    ctx.fillStyle = `rgb(${Math.floor(baseColor[0]*shade)}, ${Math.floor(baseColor[1]*shade)}, ${Math.floor(baseColor[2]*shade)})`;
                    ctx.fillRect(i * colW, (cv.height - wallH) / 2, colW + 1, wallH);
                }

                // DOOM Shotgun (Ekran Alt Ortası)
                if (shootTimer > 0) shootTimer--;
                const gunY = cv.height - 110 + (shootTimer > 5 ? 15 : 0);
                const gunX = cv.width / 2;

                // Namlu Ateşi (Muzzle Flash)
                if (shootTimer > 5) {
                    ctx.fillStyle = '#fde047';
                    ctx.beginPath();
                    ctx.arc(gunX, gunY - 25, 30, 0, Math.PI * 2);
                    ctx.fill();
                    ctx.fillStyle = '#ef4444';
                    ctx.beginPath();
                    ctx.arc(gunX, gunY - 25, 18, 0, Math.PI * 2);
                    ctx.fill();
                }

                // Çift Namlulu Pompalı Tüfek
                ctx.fillStyle = '#1e293b';
                ctx.fillRect(gunX - 22, gunY, 18, 110);
                ctx.fillRect(gunX + 4, gunY, 18, 110);
                ctx.fillStyle = '#475569';
                ctx.fillRect(gunX - 20, gunY + 2, 14, 108);
                ctx.fillRect(gunX + 6, gunY + 2, 14, 108);
                ctx.fillStyle = '#92400e';
                ctx.fillRect(gunX - 16, gunY + 70, 32, 40);

                // DOOM Klasik Alt Gösterge Paneli (Status Bar)
                ctx.fillStyle = '#0f172a';
                ctx.fillRect(0, cv.height - 42, cv.width, 42);
                ctx.strokeStyle = '#334155'; ctx.lineWidth = 2;
                ctx.strokeRect(0, cv.height - 42, cv.width, 42);

                ctx.fillStyle = '#ef4444'; ctx.font = 'bold 15px "Courier New", monospace';
                ctx.fillText(`AMMO: ${playerAmmo}`, 25, cv.height - 16);

                ctx.fillStyle = '#38bdf8';
                ctx.fillText(`HEALTH: ${playerHealth}%`, 140, cv.height - 16);

                // Doomguy Yüz İkonu (Basit piksel portresi)
                ctx.fillStyle = '#fbcfe8';
                ctx.fillRect(290, cv.height - 36, 30, 30);
                ctx.fillStyle = '#1e293b';
                ctx.fillRect(294, cv.height - 28, 6, 6);
                ctx.fillRect(310, cv.height - 28, 6, 6);
                ctx.fillStyle = '#dc2626';
                ctx.fillRect(298, cv.height - 16, 14, 4);

                ctx.fillStyle = '#10b981';
                ctx.fillText(`ARMOR: ${playerArmor}%`, 350, cv.height - 16);

                ctx.fillStyle = '#f59e0b';
                ctx.fillText(`E1M1: HANGAR`, 490, cv.height - 16);

                canvasDoomAnimId = requestAnimationFrame(renderDoomFrame);
            }

            renderDoomFrame();
        }

        // ============================================================
        // 13. FIRST PERSON HUD & DİĞER BUTON DİNLEYİCİLERİ
        // ============================================================
        const fpHud = document.getElementById('sporFpHud');
        const fpRoomTitle = document.getElementById('sporFpRoomTitle');
        const fpRoomDesc = document.getElementById('sporFpRoomDesc');
        const fpStepCounter = document.getElementById('sporFpStepCounter');
        const fpPauseBtn = document.getElementById('sporFpPauseBtn');
        const fpNextBtn = document.getElementById('sporFpNextBtn');
        const fpWasdBtn = document.getElementById('sporFpWasdBtn');
        const fpKeysHint = document.getElementById('sporFpKeysHint');
        const fpTogglePerspBtn = document.getElementById('sporFpTogglePerspective');
        const fpExitBtn = document.getElementById('sporFpExitBtn');
        const startTourBtn = document.getElementById('spor3dStartFpTour');
        const zoomBadge = document.getElementById('spor3dZoomBadge');
        const hintOverlay = document.getElementById('spor3dHintOverlay');

        function startFirstPersonTour() {
            appMode = 1;
            isTourPaused = false;
            currentWaypointIndex = 0;
            waypointWaitTimer = 0;
            toggleRoof(true);

            fpCharacter.position.set(tourWaypoints[0].x, 0.2, tourWaypoints[0].z);
            updateHudInfo();

            if (fpHud) fpHud.style.display = 'flex';
            if (zoomBadge) zoomBadge.style.display = 'none';
            if (hintOverlay) hintOverlay.style.display = 'none';
            if (fpKeysHint) fpKeysHint.style.display = 'none';
            if (fpWasdBtn) fpWasdBtn.classList.remove('active');
            if (fpPauseBtn) fpPauseBtn.textContent = '⏸️ Duraklat';

            document.querySelectorAll('.spor-3d-preset-btn').forEach(b => b.classList.remove('active'));
            if (startTourBtn) startTourBtn.classList.add('active');
        }

        function exitFirstPerson() {
            appMode = 0;
            toggleRoof(false);

            if (fpHud) fpHud.style.display = 'none';
            if (zoomBadge) zoomBadge.style.display = 'block';
            if (hintOverlay) hintOverlay.style.display = 'block';
            if (startTourBtn) startTourBtn.classList.remove('active');

            const ovBtn = document.querySelector('.spor-3d-preset-btn[data-preset="overview"]');
            if (ovBtn) ovBtn.classList.add('active');

            panTarget.set(0, 3, -3);
            targetDistance = DEFAULT_DIST;
            targetAzimuth = Math.PI / 3.8;
            targetPolar = Math.PI / 3.2;
        }

        function updateHudInfo() {
            const wp = tourWaypoints[currentWaypointIndex];
            if (!wp) return;
            if (fpRoomTitle) fpRoomTitle.textContent = wp.title;
            if (fpRoomDesc) fpRoomDesc.textContent = wp.desc;
            if (fpStepCounter) fpStepCounter.textContent = 'Durak ' + (currentWaypointIndex + 1) + ' / ' + tourWaypoints.length;
        }

        if (startTourBtn) startTourBtn.addEventListener('click', startFirstPersonTour);
        if (fpExitBtn) fpExitBtn.addEventListener('click', exitFirstPerson);

        if (fpPauseBtn) {
            fpPauseBtn.addEventListener('click', function () {
                isTourPaused = !isTourPaused;
                this.textContent = isTourPaused ? '▶️ Devam Et' : '⏸️ Duraklat';
            });
        }

        if (fpNextBtn) {
            fpNextBtn.addEventListener('click', function () {
                currentWaypointIndex = (currentWaypointIndex + 1) % tourWaypoints.length;
                waypointWaitTimer = 0;
                updateHudInfo();
            });
        }

        if (fpWasdBtn) {
            fpWasdBtn.addEventListener('click', function () {
                if (appMode === 2) {
                    appMode = 1;
                    this.classList.remove('active');
                    if (fpKeysHint) fpKeysHint.style.display = 'none';
                } else {
                    appMode = 2;
                    this.classList.add('active');
                    if (fpKeysHint) fpKeysHint.style.display = 'block';
                }
            });
        }

        if (fpTogglePerspBtn) {
            fpTogglePerspBtn.addEventListener('click', function () {
                isFirstPersonView = !isFirstPersonView;
                this.innerHTML = isFirstPersonView ? '🔄 1. Şahıs (Göz)' : '🔄 3. Şahıs (Omuz)';
            });
        }

        window.addEventListener('keydown', function (e) {
            if (appMode === 0) return;
            const k = e.key.toLowerCase();
            if (k === 'w' || k === 'arrowup') keys.w = true;
            if (k === 's' || k === 'arrowdown') keys.s = true;
            if (k === 'a' || k === 'arrowleft') keys.a = true;
            if (k === 'd' || k === 'arrowright') keys.d = true;

            if (appMode === 1 && (keys.w || keys.s || keys.a || keys.d)) {
                appMode = 2;
                if (fpWasdBtn) fpWasdBtn.classList.add('active');
                if (fpKeysHint) fpKeysHint.style.display = 'block';
            }
        });

        window.addEventListener('keyup', function (e) {
            const k = e.key.toLowerCase();
            if (k === 'w' || k === 'arrowup') keys.w = false;
            if (k === 's' || k === 'arrowdown') keys.s = false;
            if (k === 'a' || k === 'arrowleft') keys.a = false;
            if (k === 'd' || k === 'arrowright') keys.d = false;
        });

        // ============================================================
        // 14. 3D RAYCASTING & TIKLAMA (PLAYSTATION OYUNU AÇMA)
        // ============================================================
        const raycaster = new THREE.Raycaster();
        const mouseVec = new THREE.Vector2();

        container.addEventListener('click', function (e) {
            const rect = container.getBoundingClientRect();
            mouseVec.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
            mouseVec.y = -(((e.clientY - rect.top) / rect.height) * 2 - 1);

            raycaster.setFromCamera(mouseVec, camera);
            const intersects = raycaster.intersectObjects(interactivePsObjects, true);

            if (intersects.length > 0) {
                // PlayStation'a tıklandı!
                openPsDoomModal();
            }
        });

        // ============================================================
        // 15. FARE ETKİLEŞİMİ & 3D HOVER ZOOM
        // ============================================================
        let isHovered = false;
        let isMouseDown = false;
        let targetAzimuth = Math.PI / 3.8;
        let currentAzimuth = targetAzimuth;
        let targetPolar = Math.PI / 3.2;
        let currentPolar = targetPolar;

        const DEFAULT_DIST = 48.0;
        const HOVER_DIST   = 23.0;
        let targetDistance = DEFAULT_DIST;
        let currentDistance = DEFAULT_DIST;

        let panTarget = new THREE.Vector3(0, 3, -3);
        let currentPan = panTarget.clone();

        let normMouseX = 0, normMouseY = 0;
        let prevMouseX = 0, prevMouseY = 0;

        container.addEventListener('mouseenter', function () {
            if (appMode !== 0) return;
            isHovered = true;
            targetDistance = HOVER_DIST;
            if (zoomBadge) {
                zoomBadge.innerHTML = '⚡ <strong>3D Yakınlaştırma Aktif</strong> (Hover Zoom)';
                zoomBadge.style.background = 'rgba(255, 87, 34, 0.92)';
                zoomBadge.style.color = '#fff';
            }
        });

        container.addEventListener('mouseleave', function () {
            if (appMode !== 0) return;
            isHovered = false;
            isMouseDown = false;
            targetDistance = DEFAULT_DIST;
            normMouseX = 0;
            normMouseY = 0;
            if (zoomBadge) {
                zoomBadge.innerHTML = '🔍 Farenizi üzerine getirince <strong>3D yakınlaşır</strong>';
                zoomBadge.style.background = 'rgba(15, 23, 42, 0.85)';
                zoomBadge.style.color = '#cbd5e1';
            }
        });

        container.addEventListener('mousedown', function (e) {
            isMouseDown = true;
            prevMouseX = e.clientX;
            prevMouseY = e.clientY;
        });

        window.addEventListener('mouseup', function () {
            isMouseDown = false;
        });

        container.addEventListener('mousemove', function (e) {
            const rect = container.getBoundingClientRect();
            normMouseX = ((e.clientX - rect.left) / rect.width) * 2 - 1;
            normMouseY = -(((e.clientY - rect.top) / rect.height) * 2 - 1);

            // Hover ile PlayStation üzerinde el simgesi (pointer) göster
            if (appMode === 0 || appMode === 1) {
                raycaster.setFromCamera(new THREE.Vector2(normMouseX, normMouseY), camera);
                const hits = raycaster.intersectObjects(interactivePsObjects, true);
                if (hits.length > 0) {
                    container.style.cursor = 'pointer';
                    if (zoomBadge && appMode === 0) {
                        zoomBadge.innerHTML = '🎮 <strong>PlayStation DOOM:</strong> Oynamak için Tıkla!';
                        zoomBadge.style.background = 'rgba(2, 132, 199, 0.95)';
                    }
                } else {
                    container.style.cursor = isMouseDown ? 'grabbing' : 'grab';
                    if (zoomBadge && appMode === 0 && isHovered) {
                        zoomBadge.innerHTML = '⚡ <strong>3D Yakınlaştırma Aktif</strong> (Hover Zoom)';
                        zoomBadge.style.background = 'rgba(255, 87, 34, 0.92)';
                    }
                }
            }

            if (isMouseDown) {
                const deltaX = e.clientX - prevMouseX;
                const deltaY = e.clientY - prevMouseY;

                if (appMode === 0) {
                    targetAzimuth -= deltaX * 0.007;
                    targetPolar -= deltaY * 0.005;
                    targetPolar = Math.max(0.12, Math.min(Math.PI / 2.05, targetPolar));
                } else {
                    fpEuler.y -= deltaX * 0.005;
                    fpEuler.x -= deltaY * 0.004;
                    fpEuler.x = Math.max(-Math.PI / 2.6, Math.min(Math.PI / 2.6, fpEuler.x));
                    fpCharacter.rotation.y = fpEuler.y;
                }
            }
            prevMouseX = e.clientX;
            prevMouseY = e.clientY;
        });

        container.addEventListener('wheel', function (e) {
            if (appMode !== 0) return;
            e.preventDefault();
            targetDistance += e.deltaY * 0.035;
            targetDistance = Math.max(8, Math.min(70, targetDistance));
        }, { passive: false });

        const roofToggleBtn = document.getElementById('spor3dToggleRoof');
        if (roofToggleBtn) {
            roofToggleBtn.addEventListener('click', function () {
                toggleRoof();
            });
        }

        const focusButtons = document.querySelectorAll('.spor-3d-preset-btn');
        focusButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                if (this.id === 'spor3dStartFpTour' || this.id === 'spor3dToggleRoof' || this.id === 'spor3dOpenPsDoomBtn') return;

                if (appMode !== 0) {
                    exitFirstPerson();
                }

                focusButtons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                const preset = this.getAttribute('data-preset');

                if (preset === 'overview') {
                    panTarget.set(0, 3, -3);
                    targetDistance = isHovered ? HOVER_DIST : DEFAULT_DIST;
                    targetAzimuth = Math.PI / 3.8;
                    targetPolar = Math.PI / 3.2;
                    toggleRoof(false);
                } else if (preset === 'basketball') {
                    panTarget.set(-12.5, 2.5, -10);
                    targetDistance = 14;
                    targetAzimuth = Math.PI / 2.6;
                    targetPolar = Math.PI / 3.8;
                    toggleRoof(true);
                } else if (preset === 'fitness') {
                    panTarget.set(15.5, 2.5, -10);
                    targetDistance = 12.5;
                    targetAzimuth = Math.PI / 1.5;
                    targetPolar = Math.PI / 3.6;
                    toggleRoof(true);
                } else if (preset === 'volleyball') {
                    panTarget.set(-12, 2.0, 5);
                    targetDistance = 13.5;
                    targetAzimuth = Math.PI / 3;
                    targetPolar = Math.PI / 3.9;
                    toggleRoof(true);
                } else if (preset === 'lockers') {
                    panTarget.set(3, 2.0, -14);
                    targetDistance = 11.5;
                    targetAzimuth = Math.PI / 2;
                    targetPolar = Math.PI / 4.2;
                    toggleRoof(true);
                } else if (preset === 'cafe') {
                    panTarget.set(12, 2.0, 5);
                    targetDistance = 13;
                    targetAzimuth = Math.PI / 4.5;
                    targetPolar = Math.PI / 3.5;
                    toggleRoof(true);
                }
            });
        });

        window.addEventListener('resize', function () {
            const w = container.clientWidth;
            const h = container.clientHeight || 560;
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h);
        });

        // ============================================================
        // 16. ANİMASYON & RENDER LOOP
        // ============================================================
        const clock = new THREE.Clock();
        const lookCurrent = new THREE.Vector3(0, 1.5, 0);

        function animate() {
            requestAnimationFrame(animate);

            const delta = Math.min(clock.getDelta(), 0.1);
            const time = clock.getElapsedTime();

            // DOOM TV Ekranını ve Yüzen Etiketi Canlandır
            updateDoomScreenTexture(time);
            doomScreenTex.needsUpdate = true;
            psBadgeGroup.position.y = 3.1 + Math.sin(time * 3) * 0.08;
            psBadgeGroup.rotation.y = Math.sin(time * 1.5) * 0.1;

            // A. MOD 0: KUŞBAKIŞI ORBİT GÖRÜNÜMÜ & HOVER
            if (appMode === 0) {
                headGroup.visible = true;

                if (!isHovered && !isMouseDown) {
                    targetAzimuth += 0.0018;
                }

                let effAzimuth = targetAzimuth;
                let effPolar = targetPolar;
                if (isHovered && !isMouseDown) {
                    effAzimuth += normMouseX * 0.16;
                    effPolar -= normMouseY * 0.11;
                    effPolar = Math.max(0.12, Math.min(Math.PI / 2.05, effPolar));
                }

                currentAzimuth += (effAzimuth - currentAzimuth) * 0.08;
                currentPolar += (effPolar - currentPolar) * 0.08;
                currentDistance += (targetDistance - currentDistance) * 0.07;
                currentPan.lerp(panTarget, 0.08);

                camera.position.x = currentPan.x + currentDistance * Math.sin(currentPolar) * Math.sin(currentAzimuth);
                camera.position.y = currentPan.y + currentDistance * Math.cos(currentPolar);
                camera.position.z = currentPan.z + currentDistance * Math.sin(currentPolar) * Math.cos(currentAzimuth);
                camera.lookAt(currentPan);
            }

            // B. MOD 1: FIRST-PERSON OTOMATİK ODA TURU
            else if (appMode === 1) {
                const wp = tourWaypoints[currentWaypointIndex];
                const dx = wp.x - fpCharacter.position.x;
                const dz = wp.z - fpCharacter.position.z;
                const distToWp = Math.sqrt(dx * dx + dz * dz);

                if (distToWp > 0.35 && !isTourPaused) {
                    isWalking = true;
                    const speed = 3.6;
                    const moveStep = Math.min(distToWp, speed * delta);
                    fpCharacter.position.x += (dx / distToWp) * moveStep;
                    fpCharacter.position.z += (dz / distToWp) * moveStep;

                    const moveAngle = Math.atan2(dx, dz);
                    fpCharacter.rotation.y += (moveAngle - fpCharacter.rotation.y) * 0.15;
                    fpEuler.y = fpCharacter.rotation.y;
                    fpEuler.x = 0;

                    lookCurrent.lerp(new THREE.Vector3(
                        fpCharacter.position.x + Math.sin(fpCharacter.rotation.y) * 6,
                        1.65,
                        fpCharacter.position.z + Math.cos(fpCharacter.rotation.y) * 6
                    ), 0.1);
                } else {
                    isWalking = false;
                    if (!isTourPaused) {
                        waypointWaitTimer += delta;
                        if (waypointWaitTimer >= wp.pause) {
                            currentWaypointIndex = (currentWaypointIndex + 1) % tourWaypoints.length;
                            waypointWaitTimer = 0;
                            updateHudInfo();
                        }
                    }

                    if (wp.look) {
                        lookCurrent.lerp(new THREE.Vector3(wp.look.x, wp.look.y, wp.look.z), 0.05);
                        const headAngle = Math.atan2(wp.look.x - fpCharacter.position.x, wp.look.z - fpCharacter.position.z);
                        fpCharacter.rotation.y += (headAngle - fpCharacter.rotation.y) * 0.05;
                    }
                }

                if (isFirstPersonView) {
                    headGroup.visible = false;
                    const headBobY = isWalking ? Math.sin(walkCycle * 2) * 0.045 : 0;
                    const headBobX = isWalking ? Math.cos(walkCycle) * 0.02 : 0;

                    camera.position.set(
                        fpCharacter.position.x + headBobX,
                        1.68 + headBobY,
                        fpCharacter.position.z
                    );
                    camera.lookAt(lookCurrent);
                } else {
                    headGroup.visible = true;
                    const camOffset = new THREE.Vector3(
                        -Math.sin(fpCharacter.rotation.y) * 3.5,
                        2.4,
                        -Math.cos(fpCharacter.rotation.y) * 3.5
                    );
                    camera.position.copy(fpCharacter.position).add(camOffset);
                    camera.lookAt(fpCharacter.position.x, 1.5, fpCharacter.position.z);
                }
            }

            // C. MOD 2: SERBEST WASD GEZİNTİSİ
            else if (appMode === 2) {
                const moveSpeed = 4.2;
                let moveZ = 0, moveX = 0;
                if (keys.w) moveZ += 1;
                if (keys.s) moveZ -= 1;
                if (keys.a) moveX += 1;
                if (keys.d) moveX -= 1;

                isWalking = (moveZ !== 0 || moveX !== 0);

                if (isWalking) {
                    const forward = new THREE.Vector3(Math.sin(fpEuler.y), 0, Math.cos(fpEuler.y));
                    const right = new THREE.Vector3(Math.cos(fpEuler.y), 0, -Math.sin(fpEuler.y));

                    const moveDir = forward.multiplyScalar(moveZ).add(right.multiplyScalar(moveX)).normalize();
                    fpCharacter.position.addScaledVector(moveDir, moveSpeed * delta);

                    fpCharacter.position.x = Math.max(-20, Math.min(20, fpCharacter.position.x));
                    fpCharacter.position.z = Math.max(-17.5, Math.min(10, fpCharacter.position.z));
                }

                if (isFirstPersonView) {
                    headGroup.visible = false;
                    const headBobY = isWalking ? Math.sin(walkCycle * 2) * 0.045 : 0;
                    camera.position.set(fpCharacter.position.x, 1.68 + headBobY, fpCharacter.position.z);

                    const lookDir = new THREE.Vector3(
                        Math.sin(fpEuler.y) * Math.cos(fpEuler.x),
                        Math.sin(fpEuler.x),
                        Math.cos(fpEuler.y) * Math.cos(fpEuler.x)
                    );
                    camera.lookAt(camera.position.clone().add(lookDir));
                } else {
                    headGroup.visible = true;
                    const camOffset = new THREE.Vector3(
                        -Math.sin(fpEuler.y) * 3.2,
                        2.2,
                        -Math.cos(fpEuler.y) * 3.2
                    );
                    camera.position.copy(fpCharacter.position).add(camOffset);
                    camera.lookAt(fpCharacter.position.x, 1.5, fpCharacter.position.z);
                }
            }

            // KARAKTER KOL & BACAK ANİMASYONU
            if (isWalking) {
                walkCycle += delta * 8.5;
                const swing = Math.sin(walkCycle);
                legGroupL.rotation.x = swing * 0.6;
                legGroupR.rotation.x = -swing * 0.6;
                armGroupL.rotation.x = -swing * 0.5;
                armGroupR.rotation.x = swing * 0.5;
                torso.position.y = 1.15 + Math.sin(walkCycle * 2) * 0.03;
            } else {
                legGroupL.rotation.x *= 0.85;
                legGroupR.rotation.x *= 0.85;
                armGroupL.rotation.x *= 0.85;
                armGroupR.rotation.x *= 0.85;
                torso.position.y += (1.15 - torso.position.y) * 0.15;
            }

            // Çatı Animasyonu
            roofGroup.position.y += (roofTargetY - roofGroup.position.y) * 0.08;
            mainRoofMesh.material.opacity += (roofTargetOpacity - mainRoofMesh.material.opacity) * 0.08;
            mainRoofMesh.material.transparent = (roofTargetOpacity < 0.99);

            renderer.render(scene, camera);
        }

        animate();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init3DComplex);
    } else {
        init3DComplex();
    }
})();
