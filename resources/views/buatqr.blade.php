<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Undangan Toko Emas</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Cormorant+Garamond:wght@400;700&display=swap');

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Cormorant Garamond', serif;
            background: #f4f4f4;
            padding: 20px;
            color: #42231A;
            margin: 0;
            min-height: 100vh;
        }

        .container {
            max-width: 650px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5em;
            color: #b8860b;
            margin-bottom: 20px;
        }

        .description {
            font-size: 1.2em;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .nama-input {
            width: 100%;
            height: 100px;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1em;
            font-family: inherit;
            resize: vertical;
            transition: border-color 0.3s ease;
        }

        .nama-input:focus {
            outline: none;
            border-color: #b8860b;
        }

        .button-group {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            background: #b8860b;
            color: #fff;
            font-weight: 600;
            font-size: 1em;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 140px;
        }

        .btn:hover {
            background: #a5780a;
            transform: translateY(-2px);
        }

        .btn:active {
            transform: translateY(0);
        }

        .preview-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }

        .preview-container img {
            max-width: 100%;
            height: auto;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }

        .preview-container img:hover {
            transform: scale(1.05);
        }

        .hidden {
            display: none;
        }

        .loading {
            text-align: center;
            padding: 20px;
            color: #b8860b;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
                margin: 10px;
            }

            .title {
                font-size: 2em;
            }

            .button-group {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 100%;
                max-width: 300px;
            }
        }

    </style>
</head>
<body>
    <div class="container">
        <h1 class="title">Generator Kartu Undangan Spesial</h1>
        <p class="description">Masukkan nama-nama yang akan Anda undang (dipisahkan dengan koma).</p>

        <div class="input-group">
            <textarea id="nama" class="nama-input" placeholder="Contoh: Budi, Siti, Andi"></textarea>
        </div>

        <div class="button-group">
            <button id="btn-preview" class="btn">Preview Kartu</button>
            <button id="btn-download" class="btn">Download Semua</button>
        </div>

        <div id="preview" class="preview-container"></div>
    </div>

    <canvas id="canvas" class="hidden" width="900" height="600"></canvas>

    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.1/build/qrcode.min.js"></script>
    <script>
        // Konfigurasi
        const CONFIG = {
            baseUrl: 'https://emas.tokomumtaza.com/absensi/'
            , logoUrl: 'logotokomas.png'
            , canvasWidth: 900
            , canvasHeight: 600
            , logoSize: 120
            , qrSize: 250
            , colors: {
                primary: '#b8860b'
                , dark: '#42231A'
                , light: '#F0C27B'
                , white: '#FFFFFF'
            }
        };

        // DOM Elements
        const elements = {
            namaInput: document.getElementById('nama')
            , canvas: document.getElementById('canvas')
            , preview: document.getElementById('preview')
            , btnPreview: document.getElementById('btn-preview')
            , btnDownload: document.getElementById('btn-download')
        };

        // Canvas context
        const ctx = elements.canvas.getContext('2d');

        /**
         * Memuat gambar dengan error handling
         */
        function loadImage(src) {
            return new Promise((resolve) => {
                const img = new Image();
                img.onload = () => resolve(img);
                img.onerror = () => {
                    console.error(`Gagal memuat gambar: ${src}`);
                    resolve(null);
                };
                img.src = src;
            });
        }

        /**
         * Membuat QR Code
         */
        function createQRCode(url) {
            return QRCode.toDataURL(url, {
                width: CONFIG.qrSize
                , margin: 2
                , color: {
                    dark: '#000000', // Hitam untuk QR Code
                    light: '#FFFFFF' // Putih untuk background QR Code
                }
            }).then(dataUrl => loadImage(dataUrl));
        }

        /**
         * Menggambar latar belakang putih dengan nuansa emas
         */
        function drawBackground() {
            // Background putih
            ctx.fillStyle = "#FFFFFF";
            ctx.fillRect(0, 0, CONFIG.canvasWidth, CONFIG.canvasHeight);

            // Overlay gradien emas transparan
            const gradient = ctx.createRadialGradient(
                CONFIG.canvasWidth / 2, CONFIG.canvasHeight / 2, 0
                , CONFIG.canvasWidth / 2, CONFIG.canvasHeight / 2, CONFIG.canvasWidth / 2
            );
            gradient.addColorStop(0, "rgba(255, 215, 0, 0.1)");
            gradient.addColorStop(0.5, "rgba(255, 215, 0, 0.05)");
            gradient.addColorStop(1, "rgba(255, 215, 0, 0.02)");
            ctx.fillStyle = gradient;
            ctx.fillRect(0, 0, CONFIG.canvasWidth, CONFIG.canvasHeight);
        }

        /**
         * Menggambar bingkai dekoratif emas
         */
        function drawBorder() {
            // Bingkai luar emas
            ctx.strokeStyle = "#FFD700";
            ctx.lineWidth = 8;
            ctx.strokeRect(20, 20, CONFIG.canvasWidth - 40, CONFIG.canvasHeight - 40);

            // Bingkai dalam emas tipis
            ctx.strokeStyle = "#DAA520";
            ctx.lineWidth = 3;
            ctx.strokeRect(35, 35, CONFIG.canvasWidth - 70, CONFIG.canvasHeight - 70);

            // Corner decorations
            const cornerSize = 30;
            ctx.fillStyle = "#FFD700";

            // Top-left corner
            ctx.fillRect(20, 20, cornerSize, 8);
            ctx.fillRect(20, 20, 8, cornerSize);

            // Top-right corner
            ctx.fillRect(CONFIG.canvasWidth - 50, 20, cornerSize, 8);
            ctx.fillRect(CONFIG.canvasWidth - 28, 20, 8, cornerSize);

            // Bottom-left corner
            ctx.fillRect(20, CONFIG.canvasHeight - 28, cornerSize, 8);
            ctx.fillRect(20, CONFIG.canvasHeight - 50, 8, cornerSize);

            // Bottom-right corner
            ctx.fillRect(CONFIG.canvasWidth - 50, CONFIG.canvasHeight - 28, cornerSize, 8);
            ctx.fillRect(CONFIG.canvasWidth - 28, CONFIG.canvasHeight - 50, 8, cornerSize);
        }

        /**
         * Menggambar logo dengan efek emas
         */
        function drawLogo(logoImg) {
            const logoX = (CONFIG.canvasWidth / 2) - (CONFIG.logoSize / 2);
            const logoY = 60;

            // Shadow untuk logo
            ctx.shadowColor = "rgba(255, 215, 0, 0.3)";
            ctx.shadowBlur = 15;
            ctx.shadowOffsetX = 0;
            ctx.shadowOffsetY = 5;

            // Filter emas untuk logo
            ctx.filter = 'sepia(1) saturate(2) hue-rotate(45deg) brightness(1.2)';
            ctx.drawImage(logoImg, logoX, logoY, CONFIG.logoSize, CONFIG.logoSize);

            // Reset filter dan shadow
            ctx.filter = 'none';
            ctx.shadowColor = "transparent";
            ctx.shadowBlur = 0;
            ctx.shadowOffsetX = 0;
            ctx.shadowOffsetY = 0;
        }

        /**
         * Menggambar teks utama dengan nuansa emas
         */
        function drawMainText() {
            let currentY = 200;

            // Judul utama dengan gradient emas
            const gradient = ctx.createLinearGradient(0, currentY - 30, 0, currentY + 30);
            gradient.addColorStop(0, "#FFD700");
            gradient.addColorStop(0.5, "#DAA520");
            gradient.addColorStop(1, "#B8860B");

            ctx.fillStyle = gradient;
            ctx.shadowColor = "rgba(255, 215, 0, 0.3)";
            ctx.shadowBlur = 8;
            ctx.shadowOffsetX = 2;
            ctx.shadowOffsetY = 2;

            ctx.font = "bold 48px 'Playfair Display'";
            ctx.textAlign = "center";
            ctx.fillText("Anniversary Dinar Mumtaza", CONFIG.canvasWidth / 2, currentY);
            currentY += 60;

            // Garis dekoratif
            ctx.strokeStyle = "#FFD700";
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.moveTo(CONFIG.canvasWidth / 2 - 100, currentY);
            ctx.lineTo(CONFIG.canvasWidth / 2 + 100, currentY);
            ctx.stroke();
            currentY += 40;

            // Tanggal acara
            ctx.fillStyle = "#B8860B";
            ctx.shadowColor = "rgba(0, 0, 0, 0.1)";
            ctx.shadowBlur = 3;
            ctx.shadowOffsetX = 1;
            ctx.shadowOffsetY = 1;

            ctx.font = "bold 32px 'Playfair Display'";
            ctx.fillText("28 Oktober 2024", CONFIG.canvasWidth / 2, currentY);
            currentY += 50;

            // Subtitle
            ctx.fillStyle = "#8B7355";
            ctx.shadowColor = "transparent";
            ctx.shadowBlur = 0;
            ctx.shadowOffsetX = 0;
            ctx.shadowOffsetY = 0;

            ctx.font = "italic 20px 'Cormorant Garamond'";
            // ctx.fillText("Undangan Eksklusif", CONFIG.canvasWidth / 2, currentY);
        }

        /**
         * Menggambar elemen dekoratif eksklusif
         */
        function drawDecorativeElements() {
            // Ornamen di sudut-sudut
            ctx.fillStyle = "#FFD700";
            ctx.font = "24px 'Playfair Display'";
            ctx.textAlign = "center";

            // Simbol dekoratif di setiap sudut
            const symbols = ["✦", "✧", "✩", "✪"];
            const positions = [{
                    x: 80
                    , y: 80
                }, // Top-left
                {
                    x: CONFIG.canvasWidth - 80
                    , y: 80
                }, // Top-right
                {
                    x: 80
                    , y: CONFIG.canvasHeight - 80
                }, // Bottom-left
                {
                    x: CONFIG.canvasWidth - 80
                    , y: CONFIG.canvasHeight - 80
                } // Bottom-right
            ];

            positions.forEach((pos, index) => {
                ctx.shadowColor = "rgba(255, 215, 0, 0.3)";
                ctx.shadowBlur = 5;
                ctx.fillText(symbols[index], pos.x, pos.y);
                ctx.shadowColor = "transparent";
                ctx.shadowBlur = 0;
            });

            // Garis dekoratif di sisi kiri dan kanan
            ctx.strokeStyle = "#FFD700";
            ctx.lineWidth = 1;

            // Garis vertikal kiri
            ctx.beginPath();
            ctx.moveTo(60, 120);
            ctx.lineTo(60, CONFIG.canvasHeight - 120);
            ctx.stroke();

            // Garis vertikal kanan
            ctx.beginPath();
            ctx.moveTo(CONFIG.canvasWidth - 60, 120);
            ctx.lineTo(CONFIG.canvasWidth - 60, CONFIG.canvasHeight - 120);
            ctx.stroke();
        }

        /**
         * Menggambar QR Code dengan bingkai emas
         */
        function drawQRCode(qrImg) {
            const qrSize = 200;
            const qrX = (CONFIG.canvasWidth / 2) - (qrSize / 2);
            const qrY = 380;

            // Bingkai emas untuk QR Code
            ctx.fillStyle = "#FFD700";
            ctx.fillRect(qrX - 15, qrY - 15, qrSize + 30, qrSize + 30);

            // Background putih untuk QR Code
            ctx.fillStyle = "#FFFFFF";
            ctx.fillRect(qrX - 10, qrY - 10, qrSize + 20, qrSize + 20);

            // QR Code
            ctx.drawImage(qrImg, qrX, qrY, qrSize, qrSize);

            // Teks di bawah QR Code
            ctx.fillStyle = "#8B7355";
            ctx.font = "16px 'Cormorant Garamond'";
            ctx.textAlign = "center";
            ctx.fillText("Scan untuk konfirmasi kehadiran", CONFIG.canvasWidth / 2, qrY + qrSize + 30);
        }

        /**
         * Menampilkan loading state
         */
        function showLoading() {
            elements.preview.innerHTML = '<div class="loading">Memproses kartu...</div>';
        }

        /**
         * Menghapus loading state
         */
        function hideLoading() {
            const loading = elements.preview.querySelector('.loading');
            if (loading) {
                loading.remove();
            }
        }

        /**
         * Memvalidasi input nama
         */
        function validateInput() {
            const namaList = elements.namaInput.value
                .split(",")
                .map(n => n.trim())
                .filter(n => n.length > 0);

            if (namaList.length === 0) {
                alert("Isi minimal satu nama");
                return null;
            }

            return namaList;
        }

        /**
         * Menghasilkan kartu undangan
         */
        async function generateCard(nama, isDownload = false) {
            try {
                const url = CONFIG.baseUrl + encodeURIComponent(nama);

                // Memuat logo dan QR code secara bersamaan
                const [logoImg, qrImg] = await Promise.all([
                    loadImage(CONFIG.logoUrl)
                    , createQRCode(url)
                ]);

                if (!logoImg) {
                    alert("Proses dibatalkan karena gagal memuat logo. Cek konsol browser untuk detailnya.");
                    return;
                }

                // Menggambar elemen-elemen kartu
                drawBackground();
                drawBorder();
                drawLogo(logoImg);
                drawMainText();
                drawDecorativeElements();
                drawQRCode(qrImg);

                // Menyimpan atau menampilkan hasil
                const dataUrl = elements.canvas.toDataURL("image/jpeg", 0.95);

                if (isDownload) {
                    const link = document.createElement('a');
                    link.href = dataUrl;
                    link.download = `Undangan_${nama.replace(/\s+/g, "_")}.jpg`;
                    link.click();
                } else {
                    const img = document.createElement('img');
                    img.src = dataUrl;
                    img.alt = `Kartu undangan untuk ${nama}`;
                    elements.preview.appendChild(img);
                }
            } catch (error) {
                console.error('Error generating card:', error);
                alert('Terjadi kesalahan saat membuat kartu. Silakan coba lagi.');
            }
        }

        /**
         * Event handler untuk preview
         */
        async function handlePreview() {
            const namaList = validateInput();
            if (!namaList) return;

            elements.preview.innerHTML = "";
            showLoading();

            try {
                for (const nama of namaList) {
                    await generateCard(nama, false);
                }
            } finally {
                hideLoading();
            }
        }

        /**
         * Event handler untuk download
         */
        async function handleDownload() {
            const namaList = validateInput();
            if (!namaList) return;

            try {
                for (const nama of namaList) {
                    await generateCard(nama, true);
                }
            } catch (error) {
                console.error('Error downloading cards:', error);
                alert('Terjadi kesalahan saat mengunduh kartu. Silakan coba lagi.');
            }
        }

        // Event listeners
        elements.btnPreview.addEventListener('click', handlePreview);
        elements.btnDownload.addEventListener('click', handleDownload);

        // Enter key untuk preview
        elements.namaInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && e.ctrlKey) {
                handlePreview();
            }
        });

    </script>
</body>
</html>

