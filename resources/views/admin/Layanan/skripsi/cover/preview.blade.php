<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Preview Cover Skripsi - {{ $item['pengarang'] }}</title>
    <style>
        :root {
            --cover-bg: #ffffff;
            --text: #000000;
            --cover-width: 540px;
            --cover-height: 763.7px;
            --mm: 2.57143px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Inter", "Segoe UI", Arial, sans-serif;
            background: #eef2f0;
            color: #1f2937;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            padding: 18px 28px;
            background: #ffffff;
            border-bottom: 1px solid #dfe7e3;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .topbar h1 {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
        }

        .topbar p {
            margin: 4px 0 0;
            font-size: 13px;
            color: #6b7280;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 8px;
            border: 1px solid transparent;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all .15s ease;
        }

        .btn-light {
            background: #f3f4f6;
            color: #374151;
            border-color: #e5e7eb;
        }

        .btn-light:hover {
            background: #e5e7eb;
        }

        .btn-success {
            background: #0f9d58;
            color: #ffffff;
        }

        .btn-success:hover {
            background: #0b8047;
        }

        .preview-area {
            padding: 32px 24px 56px;
            overflow-x: auto;
        }

        .covers-row {
            display: flex;
            align-items: flex-start;
            justify-content: center;
            gap: 26px;
            min-width: max-content;
            margin: 0 auto;
        }

        .cover-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .cover-label {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: #4b5563;
            background: #ffffff;
            padding: 6px 12px;
            border-radius: 999px;
            border: 1px solid #dfe7e3;
        }

        .cover-label span {
            font-weight: 500;
            letter-spacing: 0;
            text-transform: none;
            color: #6b7280;
        }

        .cover {
            background: var(--cover-bg);
            color: var(--text);
            font-family: "Times New Roman", Times, serif;
            box-shadow: 0 18px 40px rgba(11, 61, 43, .18);
            border: 1px solid #e2e8e5;
            overflow: hidden;
        }

        .cover-front,
        .cover-back {
            width: var(--cover-width);
            height: var(--cover-height);
        }

        .cover-front {
            position: relative;
            text-align: center;
        }

        .cover-front .front-top {
            position: absolute;
            top: calc(30 * var(--mm));
            left: calc(40 * var(--mm));
            right: calc(30 * var(--mm));
            bottom: calc(50% + 23.3396 * var(--mm));
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .cover-front .judul {
            margin: 0;
            font-size: 15px;
            line-height: 1.3;
            font-weight: 700;
            text-transform: uppercase;
            max-width: 100%;
            word-break: break-word;
        }

        .cover-front .skripsi {
            margin: auto 0;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: .06em;
            white-space: nowrap;
        }

        .cover-front .logo {
            position: absolute;
            left: calc(110 * var(--mm));
            top: 50%;
            transform: translate(-50%, -50%);
            width: calc(48 * var(--mm));
            height: auto;
            margin: 0;
        }

        .cover-front .author {
            position: absolute;
            left: calc(40 * var(--mm));
            right: calc(30 * var(--mm));
            top: calc(180.84 * var(--mm));
            text-align: center;
        }

        .cover-front .oleh {
            font-size: 13px;
            line-height: 1.4;
        }

        .cover-front .nama {
            margin-top: 6px;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.35;
            text-decoration: underline;
            text-transform: uppercase;
        }

        .cover-front .npm {
            margin-top: 4px;
            font-size: 13px;
            font-weight: 700;
        }

        .cover-front .identitas {
            position: absolute;
            left: calc(40 * var(--mm));
            right: calc(30 * var(--mm));
            bottom: calc(40 * var(--mm));
            font-size: 13px;
            font-weight: 700;
            line-height: 1.45;
            text-transform: uppercase;
        }

        .cover-spine {
            width: calc(var(--cover-width) * 30 / 210);
            height: var(--cover-height);
            position: relative;
        }

        .spine-text {
            position: absolute;
            left: 50%;
            writing-mode: vertical-rl;
            text-orientation: mixed;
            white-space: nowrap;
            font-size: 13px;
            font-weight: 700;
            line-height: 1;
            color: var(--text);
        }

        .spine-name {
            top: 8%;
            transform: translateX(-50%);
        }

        .spine-npm {
            top: 50%;
            transform: translate(-50%, -50%);
        }

        .spine-year {
            bottom: 8%;
            transform: translateX(-50%);
        }

        .cover-back {
            background: var(--cover-bg);
        }

        @media (max-width: 992px) {
            :root {
                --cover-width: 340px;
                --cover-height: 480.9px;
                --mm: 1.61905px;
            }

            .cover-front .judul { font-size: 10px; }
            .cover-front .skripsi { font-size: 13px; }
            .cover-front .oleh,
            .cover-front .nama,
            .cover-front .npm,
            .cover-front .identitas,
            .spine-text { font-size: 9px; }
            .covers-row { gap: 14px; }
        }
    </style>
</head>
<body>
    <div class="topbar">
        <div>
            <h1>Preview Cover Skripsi</h1>
            <p>{{ $item['pengarang'] }} &middot; {{ $item['nim'] }} &middot; {{ $item['prodi'] }}</p>
        </div>
        <div class="actions">
            <a href="{{ route('skripsi.cover.index') }}" class="btn btn-light">&larr; Kembali</a>
            <a href="{{ route('skripsi.cover.pdf', ['source' => $item['source'], 'id' => $item['id']]) }}" class="btn btn-success">
                Export PDF
            </a>
        </div>
    </div>

    <div class="preview-area">
        <div class="covers-row">
            <!-- Cover Depan -->
            <div class="cover-wrap">
                <div class="cover-label">Cover Depan</div>
                <div class="cover cover-front">
                    <div class="front-top">
                        <h1 class="judul">{{ mb_strtoupper($item['judul']) }}</h1>
                        <div class="skripsi">S K R I P S I</div>
                    </div>
                    <img src="{{ asset('images/logo-ibrahimy.jpg') }}" alt="Logo Universitas Ibrahimy" class="logo">
                    <div class="author">
                        <div class="oleh">Oleh:</div>
                        <div class="nama">{{ mb_strtoupper($item['pengarang']) }}</div>
                        <div class="npm">NPM: {{ $item['nim'] }}</div>
                    </div>
                    <div class="identitas">
                        <div>PROGRAM STUDI {{ mb_strtoupper($item['prodi'] !== '-' ? $item['prodi'] : '-') }}</div>
                        <div>FAKULTAS {{ mb_strtoupper($item['fakultas'] !== '-' && $item['fakultas'] !== '' ? $item['fakultas'] : '-') }}</div>
                        <div>UNIVERSITAS IBRAHIMY</div>
                        <div>SUKOREJO - SITUBONDO</div>
                        <div>{{ mb_strtoupper((string) $item['lulusan']) }}</div>
                    </div>
                </div>
            </div>

            <!-- Cover Pinggir -->
            <div class="cover-wrap">
                <div class="cover-label">Cover Pinggir <span>(30 mm)</span></div>
                <div class="cover cover-spine">
                    <div class="spine-text spine-name">{{ mb_strtoupper($item['pengarang']) }}</div>
                    <div class="spine-text spine-npm">{{ $item['nim'] }}</div>
                    <div class="spine-text spine-year">{{ $item['lulusan'] }}</div>
                </div>
            </div>

            <!-- Cover Belakang -->
            <div class="cover-wrap">
                <div class="cover-label">Cover Belakang <span>(kosong)</span></div>
                <div class="cover cover-back"></div>
            </div>
        </div>
    </div>
</body>
</html>
