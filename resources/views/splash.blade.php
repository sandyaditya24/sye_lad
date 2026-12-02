<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SYE_LAD</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background-color: #EFE0E2;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            cursor: pointer;
        }

        .splash-screen-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 24px;
        }

        .splash-logo-card {
            width: 112px;
            height: 112px;
            background-color: #FFFFFF;
            border-radius: 22px;
            box-shadow: 0 8px 24px rgba(158, 76, 82, 0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-bottom: 18px;
        }

        .splash-logo-card img {
            width: 92px;
            height: 92px;
            object-fit: contain;
        }

        .splash-brand {
            font-size: 22px;
            font-weight: 800;
            color: #9E4C52;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .splash-tagline {
            font-size: 13px;
            color: #6E6668;
            margin-bottom: 18px;
        }

        .splash-loader-track {
            width: 120px;
            height: 3px;
            background-color: rgba(158, 76, 82, 0.2);
            border-radius: 999px;
            margin: 0 auto 12px;
            overflow: hidden;
        }

        .splash-loader-fill {
            height: 100%;
            width: 0%;
            background-color: #9E4C52;
            border-radius: 999px;
            transition: width 1.5s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .splash-hint {
            font-size: 11px;
            color: #8E8587;
        }
    </style>
</head>
<body @if(!request()->is('preview*')) onclick="keHalamanTujuan()" @endif>
    <div class="splash-screen-wrap">
        <div class="splash-logo-card">
            <img src="{{ asset('images/logo.png') }}"
                 onerror="this.src='https://placehold.co/92x92/9E4C52/ffffff?text=SYE_LAD'"
                 alt="Logo SYE_LAD">
        </div>
        <div class="splash-brand">SYE_LAD</div>
        <div class="splash-tagline">Segar, Sehat &amp; Lezat</div>
        <div class="splash-loader-track">
            <div class="splash-loader-fill" id="splashLoaderFill"></div>
        </div>
        <div class="splash-hint">Menyiapkan halaman... (klik untuk lewati)</div>
    </div>

    @if(!request()->is('preview*'))
    <script>
        const tujuanHalaman = "{{ $targetUrl ?? (\Illuminate\Support\Facades\Route::has('login') ? route('login') : url('/login')) }}";
        let sudahPindah = false;

        function keHalamanTujuan() {
            if (sudahPindah) return;
            sudahPindah = true;
            window.location.href = tujuanHalaman;
        }

        document.addEventListener('DOMContentLoaded', function () {
            const fill = document.getElementById('splashLoaderFill');
            requestAnimationFrame(function () {
                setTimeout(function () {
                    if (fill) fill.style.width = '100%';
                }, 60);
            });
            setTimeout(keHalamanTujuan, 1750);
        });
    </script>
    @endif
</body>
</html>
