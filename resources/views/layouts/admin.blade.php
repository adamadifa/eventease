<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Eventease</title>
    <link rel="icon" type="image/png" href="/images/eventease-logo.png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @yield('styles')
</head>
<body class="bg-white min-h-screen flex">
    @include('layouts.navigation')
    <main class="flex-1">
        @yield('content')
    </main>
    <script>
    // Animated background: moving dots and lines
    const canvas = document.getElementById('bg-anim');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        let w, h, dots;
        function resize() {
            w = canvas.width = window.innerWidth;
            h = canvas.height = window.innerHeight;
        }
        window.addEventListener('resize', resize);
        resize();
        function randomDot() {
            return {
                x: Math.random() * w,
                y: Math.random() * h,
                vx: (Math.random() - 0.5) * 0.7,
                vy: (Math.random() - 0.5) * 0.7
            };
        }
        dots = Array.from({length: 40}, randomDot);
        function animate() {
            ctx.clearRect(0, 0, w, h);
            // Draw lines
            for (let i = 0; i < dots.length; i++) {
                for (let j = i + 1; j < dots.length; j++) {
                    const a = dots[i], b = dots[j];
                    const dist = Math.hypot(a.x - b.x, a.y - b.y);
                    if (dist < 140) {
                        ctx.strokeStyle = 'rgba(0,255,255,0.08)';
                        ctx.lineWidth = 1;
                        ctx.beginPath();
                        ctx.moveTo(a.x, a.y);
                        ctx.lineTo(b.x, b.y);
                        ctx.stroke();
                    }
                }
            }
            // Draw dots
            for (const dot of dots) {
                ctx.beginPath();
                ctx.arc(dot.x, dot.y, 2.5, 0, Math.PI * 2);
                ctx.fillStyle = 'rgba(0,255,255,0.7)';
                ctx.shadowColor = '#00ffff';
                ctx.shadowBlur = 8;
                ctx.fill();
                ctx.shadowBlur = 0;
                dot.x += dot.vx;
                dot.y += dot.vy;
                if (dot.x < 0 || dot.x > w) dot.vx *= -1;
                if (dot.y < 0 || dot.y > h) dot.vy *= -1;
            }
            requestAnimationFrame(animate);
        }
        animate();
    }
    </script>
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@600;800&display=swap');
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fade-in 0.7s cubic-bezier(.4,0,.2,1) both; }
    .neon-box {
        box-shadow: 0 0 24px 2px #00ffff44, 0 0 0 2px #00ffff33 inset;
        border: 1.5px solid #00ffff99;
    }
    .neon-btn {
        box-shadow: 0 0 16px 2px #00ffff66, 0 0 0 2px #00ffff33 inset;
        border: 1.5px solid #00ffff99;
        text-shadow: 0 0 8px #00ffff99;
    }
    .drop-shadow-cyan {
        text-shadow: 0 0 8px #00ffff99, 0 0 2px #00ffff;
    }
    </style>
    @yield('scripts')
</body>
</html>
