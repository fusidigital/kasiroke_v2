<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Gudang</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: #0f172a;
            color: #fff;
            overflow: hidden;
        }
        .header {
            height: 96px;
            padding: 0 44px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: linear-gradient(90deg, #064e3b, #0f766e, #2563eb);
            box-shadow: 0 8px 28px rgba(0, 0, 0, .35);
        }
        .title {
            font-size: 40px;
            line-height: 1;
            font-weight: 900;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .subtitle {
            margin-top: 8px;
            font-size: 18px;
            color: #dbeafe;
        }
        .clock {
            text-align: right;
            font-size: 22px;
            font-weight: 700;
            color: #e0f2fe;
        }
        .countdown {
            margin-top: 8px;
            margin-left: auto;
            width: 62px;
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #facc15;
            color: #111827;
            font-size: 34px;
            font-weight: 900;
            animation: pulse 1s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(250, 204, 21, .7); }
            70% { transform: scale(1.06); box-shadow: 0 0 0 20px rgba(250, 204, 21, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(250, 204, 21, 0); }
        }
        .content {
            height: calc(100vh - 162px);
            padding: 24px 34px;
        }
        .grid {
            height: 100%;
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 20px;
        }
        .card {
            min-height: 100%;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: linear-gradient(180deg, #1e293b, #111827);
            border-radius: 22px;
            border: 3px solid rgba(34, 197, 94, .55);
            box-shadow: 0 14px 32px rgba(0, 0, 0, .35);
            opacity: 0;
            transform: translateY(34px) scale(.97);
            animation: cardIn .55s ease forwards;
        }
        @keyframes cardIn {
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .photo-wrap {
            height: 46%;
            min-height: 210px;
            padding: 16px;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .photo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }
        .info {
            flex: 1;
            padding: 18px 20px 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .sq-no {
            margin-bottom: 10px;
            padding: 7px 12px;
            display: inline-block;
            border-radius: 999px;
            background: rgba(59, 130, 246, .18);
            color: #bfdbfe;
            font-size: 17px;
            font-weight: 800;
        }
        .nama {
            font-size: 30px;
            line-height: 1.13;
            font-weight: 900;
            color: #f8fafc;
            word-break: break-word;
        }
        .kode {
            margin-top: 10px;
            font-size: 18px;
            font-weight: 800;
            color: #38bdf8;
            word-break: break-word;
        }
        .meta {
            margin-top: 18px;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 12px;
        }
        .label {
            font-size: 18px;
            color: #cbd5e1;
        }
        .qty {
            font-size: 58px;
            line-height: 1;
            font-weight: 900;
            color: #facc15;
        }
        .empty {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            font-size: 44px;
            font-weight: 900;
            color: #94a3b8;
        }
        .footer {
            height: 66px;
            display: flex;
            align-items: center;
            overflow: hidden;
            background: #020617;
            border-top: 4px solid #22c55e;
        }
        .running-text {
            padding-left: 100%;
            white-space: nowrap;
            font-size: 29px;
            font-weight: 900;
            color: #facc15;
            animation: runningText 28s linear infinite;
        }
        @keyframes runningText {
            from { transform: translateX(0); }
            to { transform: translateX(-100%); }
        }
    </style>
</head>
<body>
    <header class="header">
        <div>
            <div class="title">Display Persiapan Barang Gudang</div>
            <div class="subtitle">Nama barang dan foto diambil dari master produk</div>
        </div>
        <div class="clock">
            <div id="clockText">--:--:--</div>
            <div class="countdown" id="countdown">5</div>
        </div>
    </header>

    <main class="content">
        <div id="displayArea" class="grid"></div>
    </main>

    <footer class="footer">
        <div class="running-text">
            Siapkan barang sesuai daftar yang tampil • Fokus pada nama barang, foto, dan jumlah • Cocokkan kode barang sebelum diserahkan • Tampilan berganti otomatis setiap 5 detik
        </div>
    </footer>

    <script>
        var allData = [];
        var currentPage = 0;
        var countdown = 5;
        var perPage = 5;
        var displayArea = document.getElementById('displayArea');
        var countdownElement = document.getElementById('countdown');
        var clockText = document.getElementById('clockText');

        function escapeHtml(value) {
            return String(value === null || value === undefined ? '' : value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function valueOf(item, fields, fallback) {
            fallback = fallback === undefined ? '-' : fallback;
            for (var i = 0; i < fields.length; i++) {
                var field = fields[i];
                if (item[field] !== undefined && item[field] !== null && item[field] !== '') {
                    return item[field];
                }
            }
            return fallback;
        }

        function loadData() {
            fetch("<?= site_url('display_gudang/data') ?>?limit=100&_=" + Date.now(), { cache: 'no-store' })
                .then(function(response) { return response.json(); })
                .then(function(result) {
                    allData = result && result.status ? (result.data || []) : [];
                    if (currentPage >= Math.ceil(allData.length / perPage)) {
                        currentPage = 0;
                    }
                    renderPage();
                })
                .catch(function(error) {
                    console.error(error);
                    allData = [];
                    renderEmpty('Gagal mengambil data');
                });
        }

        function renderEmpty(message) {
            displayArea.className = 'empty';
            displayArea.innerHTML = escapeHtml(message);
        }

        function renderPage() {
            if (allData.length === 0) {
                renderEmpty('Belum ada barang yang harus disiapkan');
                return;
            }

            displayArea.className = 'grid';
            displayArea.innerHTML = '';

            var start = currentPage * perPage;
            var items = allData.slice(start, start + perPage);

            items.forEach(function(item, index) {
                var noSq = valueOf(item, ['SOANo', 'SqANo', 'SQANo', 'SqNo', 'SQNo', 'sq_no', 'no_sq', 'NoSQ', 'nomor_sq'], '');
                var kode = valueOf(item, ['kode_produk', 'pdano', 'PdANo', 'Pdano', 'BrgKode', 'KodeBarang', 'kode_barang', 'kode', 'KdBarang', 'DsqBrgKode']);
                var nama = valueOf(item, ['PdNm', 'PdNama', 'BrgNama', 'NamaBarang', 'nama_barang', 'nama', 'NmBarang', 'DsqBrgNama'], kode);
                var qty = valueOf(item, ['DSOQty', 'DSQQty', 'DsqQty', 'Qty', 'qty', 'jumlah', 'Jumlah', 'DQty'], '0');
                var foto = valueOf(item, ['foto_url'], '<?= site_url('assets/images/no_photo_produk.png') ?>');

                var card = document.createElement('div');
                card.className = 'card';
                card.style.animationDelay = (index * 0.12) + 's';
                card.innerHTML = '' +
                    '<div class="photo-wrap"><img src="' + escapeHtml(foto) + '" alt="' + escapeHtml(nama) + '" onerror="this.src=\'<?= site_url('assets/images/no_photo_produk.png') ?>\'"></div>' +
                    '<div class="info">' +
                        '<div>' +
                            (noSq ? '<div class="sq-no">SQ: ' + escapeHtml(noSq) + '</div>' : '') +
                            '<div class="nama">' + escapeHtml(nama) + '</div>' +
                            '<div class="kode">Kode: ' + escapeHtml(kode) + '</div>' +
                        '</div>' +
                        '<div class="meta">' +
                            '<div class="label">Jumlah disiapkan</div>' +
                            '<div class="qty">' + escapeHtml(qty) + '</div>' +
                        '</div>' +
                    '</div>';

                displayArea.appendChild(card);
            });
        }

        function nextPage() {
            var totalPage = Math.ceil(allData.length / perPage);
            if (totalPage <= 1) {
                loadData();
                return;
            }
            currentPage++;
            if (currentPage >= totalPage) {
                currentPage = 0;
                loadData();
            } else {
                renderPage();
            }
        }

        function updateClock() {
            var now = new Date();
            clockText.innerHTML = now.toLocaleTimeString('id-ID');
        }

        setInterval(function() {
            countdown--;
            countdownElement.innerHTML = countdown;
            if (countdown <= 0) {
                countdown = 5;
                countdownElement.innerHTML = countdown;
                nextPage();
            }
        }, 1000);

        setInterval(updateClock, 1000);
        setInterval(loadData, 30000);
        updateClock();
        loadData();
    </script>
</body>
</html>


