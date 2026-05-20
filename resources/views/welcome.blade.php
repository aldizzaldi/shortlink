<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Shortlink</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f5f5f4;
            color: #1c1c1a;
            min-height: 100vh;
            padding: 2rem 1rem;
        }

        .container {
            max-width: 640px;
            margin: 0 auto;
        }

        h1 {
            font-size: 22px;
            font-weight: 500;
            margin-bottom: 4px;
        }

        .subtitle {
            font-size: 14px;
            color: #6b6b67;
            margin-bottom: 2rem;
        }

        .card {
            background: #fff;
            border: 0.5px solid #d9d7ce;
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 1rem;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #3d3d3a;
            margin-bottom: 6px;
        }

        input[type="text"], input[type="url"] {
            width: 100%;
            padding: 9px 12px;
            font-size: 14px;
            border: 0.5px solid #d9d7ce;
            border-radius: 8px;
            background: #fafaf9;
            color: #1c1c1a;
            outline: none;
            margin-bottom: 12px;
            transition: border-color .15s;
        }

        input[type="text"]:focus, input[type="url"]:focus {
            border-color: #888780;
            background: #fff;
        }

        .utm-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 12px;
        }

        .utm-toggle {
            font-size: 13px;
            color: #6b6b67;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 14px;
            user-select: none;
            width: fit-content;
        }

        .utm-toggle svg {
            transition: transform .2s;
        }

        .utm-toggle.open svg {
            transform: rotate(180deg);
        }

        .utm-section {
            display: none;
            border-top: 0.5px solid #e8e6df;
            padding-top: 14px;
            margin-top: 2px;
        }

        .utm-section.open {
            display: block;
        }

        .btn-primary {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            font-weight: 500;
            background: #1c1c1a;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: opacity .15s;
        }

        .btn-primary:hover { opacity: 0.85; }
        .btn-primary:disabled { opacity: 0.4; cursor: not-allowed; }

        .result-card {
            background: #fff;
            border: 0.5px solid #d9d7ce;
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 1rem;
            display: none;
        }

        .result-card.visible { display: block; }

        .result-label {
            font-size: 12px;
            color: #6b6b67;
            margin-bottom: 6px;
        }

        .result-url-row {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f5f5f4;
            border: 0.5px solid #d9d7ce;
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 10px;
        }

        .result-url {
            flex: 1;
            font-size: 14px;
            font-weight: 500;
            color: #185FA5;
            word-break: break-all;
            text-decoration: none;
        }

        .result-url:hover { text-decoration: underline; }

        .btn-copy {
            flex-shrink: 0;
            padding: 6px 12px;
            font-size: 13px;
            font-weight: 500;
            background: transparent;
            border: 0.5px solid #d9d7ce;
            border-radius: 6px;
            cursor: pointer;
            color: #3d3d3a;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: background .15s;
        }

        .btn-copy:hover { background: #f5f5f4; }
        .btn-copy.copied { color: #3B6D11; border-color: #97C459; background: #EAF3DE; }

        .destination-preview {
            font-size: 12px;
            color: #6b6b67;
            word-break: break-all;
            line-height: 1.5;
        }

        .destination-preview span {
            color: #3B6D11;
            font-weight: 500;
        }

        .error-msg {
            font-size: 13px;
            color: #A32D2D;
            background: #FCEBEB;
            border: 0.5px solid #F09595;
            border-radius: 8px;
            padding: 10px 12px;
            margin-top: 10px;
            display: none;
        }

        .error-msg.visible { display: block; }

        .history-section { margin-top: 2rem; }

        .history-title {
            font-size: 14px;
            font-weight: 500;
            color: #3d3d3a;
            margin-bottom: 10px;
        }

        .history-item {
            background: #fff;
            border: 0.5px solid #d9d7ce;
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .history-code {
            font-size: 13px;
            font-weight: 500;
            color: #185FA5;
            min-width: 80px;
            cursor: pointer;
            text-decoration: none;
        }

        .history-code:hover { text-decoration: underline; }

        .history-dest {
            flex: 1;
            font-size: 12px;
            color: #6b6b67;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .history-clicks {
            font-size: 12px;
            color: #888780;
            white-space: nowrap;
        }

        .btn-copy-sm {
            flex-shrink: 0;
            padding: 4px 10px;
            font-size: 12px;
            background: transparent;
            border: 0.5px solid #d9d7ce;
            border-radius: 6px;
            cursor: pointer;
            color: #3d3d3a;
            display: flex;
            align-items: center;
            gap: 4px;
            transition: background .15s;
        }

        .btn-copy-sm:hover { background: #f5f5f4; }
        .btn-copy-sm.copied { color: #3B6D11; border-color: #97C459; background: #EAF3DE; }

        .empty-history {
            font-size: 13px;
            color: #888780;
            text-align: center;
            padding: 1.5rem;
        }

        @media (max-width: 480px) {
            .utm-grid { grid-template-columns: 1fr; gap: 0; }
        }
    </style>
</head>
<body>
<div class="container">

    <h1>Shortlink</h1>
    <p class="subtitle">Buat short link dengan UTM tracking</p>

    <div class="card">
        <label for="destination_url">URL tujuan</label>
        <input type="url" id="destination_url" placeholder="https://app.kamu.com/halaman" autocomplete="off">

        <label for="custom_code">Custom code <span style="font-weight:400;color:#888780">(opsional)</span></label>
        <input type="text" id="custom_code" placeholder="contoh: promo-juni" autocomplete="off">

        <div class="utm-toggle" id="utm-toggle" onclick="toggleUtm()">
            <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                <path d="M3 5L7 9L11 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Parameter UTM
        </div>

        <div class="utm-section" id="utm-section">
            <div class="utm-grid">
                <div>
                    <label for="utm_source">utm_source</label>
                    <input type="text" id="utm_source" placeholder="instagram">
                </div>
                <div>
                    <label for="utm_medium">utm_medium</label>
                    <input type="text" id="utm_medium" placeholder="bio">
                </div>
                <div>
                    <label for="utm_campaign">utm_campaign</label>
                    <input type="text" id="utm_campaign" placeholder="promo-juni">
                </div>
                <div>
                    <label for="utm_content">utm_content</label>
                    <input type="text" id="utm_content" placeholder="banner-atas">
                </div>
            </div>
            <label for="utm_term">utm_term</label>
            <input type="text" id="utm_term" placeholder="keyword">
        </div>

        <button class="btn-primary" id="btn-create" onclick="createLink()">Buat shortlink</button>
        <div class="error-msg" id="error-msg"></div>
    </div>

    <div class="result-card" id="result-card">
        <div class="result-label">Short link kamu</div>
        <div class="result-url-row">
            <a class="result-url" id="result-url" href="#" target="_blank"></a>
            <button class="btn-copy" id="btn-copy-result" onclick="copyUrl('result-url', 'btn-copy-result')">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                </svg>
                Copy
            </button>
        </div>
        <div class="destination-preview" id="destination-preview"></div>
    </div>

    <div class="history-section">
        <div class="history-title">Semua link</div>
        <div id="history-list"><div class="empty-history">Belum ada link</div></div>
    </div>

</div>

<script>
    const BASE = window.location.origin;
    const CSRF = document.querySelector('meta[name="csrf-token"]').content;

    function toggleUtm() {
        const toggle = document.getElementById('utm-toggle');
        const section = document.getElementById('utm-section');
        toggle.classList.toggle('open');
        section.classList.toggle('open');
    }

    async function createLink() {
        const url = document.getElementById('destination_url').value.trim();
        const errEl = document.getElementById('error-msg');

        errEl.classList.remove('visible');

        if (!url) {
            showError('URL tujuan wajib diisi.');
            return;
        }

        const btn = document.getElementById('btn-create');
        btn.disabled = true;
        btn.textContent = 'Memproses...';

        const payload = {
            destination_url: url,
            custom_code:     document.getElementById('custom_code').value.trim() || undefined,
            utm_source:      document.getElementById('utm_source').value.trim() || undefined,
            utm_medium:      document.getElementById('utm_medium').value.trim() || undefined,
            utm_campaign:    document.getElementById('utm_campaign').value.trim() || undefined,
            utm_content:     document.getElementById('utm_content').value.trim() || undefined,
            utm_term:        document.getElementById('utm_term').value.trim() || undefined,
        };

        Object.keys(payload).forEach(k => payload[k] === undefined && delete payload[k]);

        try {
            const res = await fetch('/api/links', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                },
                body: JSON.stringify(payload),
            });

            const data = await res.json();

            if (!res.ok) {
                const msg = data.message || (data.errors ? Object.values(data.errors).flat().join(' ') : 'Terjadi kesalahan.');
                showError(msg);
                return;
            }

            showResult(data.short_url, url, payload);
            loadHistory();
            clearForm();

        } catch (e) {
            showError('Gagal menghubungi server. Pastikan Laravel sudah berjalan.');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Buat shortlink';
        }
    }

    function showResult(shortUrl, destUrl, payload) {
        const card = document.getElementById('result-card');
        const urlEl = document.getElementById('result-url');
        const prevEl = document.getElementById('destination-preview');

        urlEl.href = shortUrl;
        urlEl.textContent = shortUrl;

        const utmParts = ['utm_source','utm_medium','utm_campaign','utm_content','utm_term']
            .filter(k => payload[k])
            .map(k => `<span>${k}=${payload[k]}</span>`)
            .join(' &middot; ');

        prevEl.innerHTML = `→ ${destUrl}${utmParts ? '<br>' + utmParts : ''}`;

        card.classList.add('visible');
        card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

        document.getElementById('btn-copy-result').classList.remove('copied');
        document.getElementById('btn-copy-result').innerHTML = `
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
            </svg> Copy`;
    }

    function copyUrl(linkId, btnId) {
        const text = document.getElementById(linkId).textContent;
        navigator.clipboard.writeText(text).then(() => {
            const btn = document.getElementById(btnId);
            btn.classList.add('copied');
            btn.innerHTML = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Tersalin!`;
            setTimeout(() => {
                btn.classList.remove('copied');
                btn.innerHTML = `<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg> Copy`;
            }, 2000);
        });
    }

    function copyText(text, btn) {
        navigator.clipboard.writeText(text).then(() => {
            btn.classList.add('copied');
            btn.innerHTML = `<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Tersalin`;
            setTimeout(() => {
                btn.classList.remove('copied');
                btn.innerHTML = `<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg> Copy`;
            }, 2000);
        });
    }

    function showError(msg) {
        const el = document.getElementById('error-msg');
        el.textContent = msg;
        el.classList.add('visible');
    }

    function clearForm() {
        ['destination_url','custom_code','utm_source','utm_medium','utm_campaign','utm_content','utm_term']
            .forEach(id => { document.getElementById(id).value = ''; });
    }

    async function loadHistory() {
        try {
            const res = await fetch('/api/links');
            const data = await res.json();
            const list = document.getElementById('history-list');

            if (!data.length) {
                list.innerHTML = '<div class="empty-history">Belum ada link</div>';
                return;
            }

            list.innerHTML = data.slice().reverse().map(item => {
                const shortUrl = BASE + '/' + item.code;
                return `
                <div class="history-item">
                    <a class="history-code" href="${shortUrl}" target="_blank">${shortUrl}</a>
                    <span class="history-dest">${item.destination_url}</span>
                    <span class="history-clicks">${item.clicks} klik</span>
                    <button class="btn-copy-sm" onclick="copyText('${shortUrl}', this)">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                        </svg>
                        Copy
                    </button>
                </div>`;
            }).join('');

        } catch (e) {
            console.error('Gagal load history:', e);
        }
    }

    loadHistory();
</script>
</body>
</html>