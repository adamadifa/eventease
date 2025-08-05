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
        <style>
            body, html {
                min-height: 100vh;
                background: #0a192f;
                margin: 0;
                padding: 0;
            }
            .guest-bg-canvas {
                position: fixed;
                inset: 0;
                width: 100vw;
                height: 100vh;
                z-index: 0;
                pointer-events: none;
            }
            .guest-logo-bar {
                position: fixed;
                top: 0;
                left: 0;
                width: 100vw;
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                padding: 1.5rem 2.5rem 0 2.5rem;
                z-index: 20;
                pointer-events: none;
            }
            .guest-logo-bar .logo {
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }
            .guest-logo-bar img {
                height: 2.7rem;
                object-fit: contain;
                pointer-events: auto;
                background: transparent;
            }
            .guest-logo-bar .eventease-text {
                color: #22d3ee;
                font-size: 1.5rem;
                font-weight: 800;
                letter-spacing: 0.15em;
                font-family: 'Orbitron', 'figtree', sans-serif;
                text-shadow: 0 0 8px #00ffff99, 0 0 2px #00ffff;
            }
            @media (max-width: 640px) {
                .guest-logo-bar {
                    padding: 0.7rem 1rem 0 1rem;
                }
                .guest-logo-bar img {
                    height: 1.5rem;
                }
                .guest-logo-bar .eventease-text {
                    font-size: 1rem;
                }
            }
            .guest-center-container {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 10;
                position: relative;
            }
            .guest-form-wrapper {
                width: 100%;
                max-width: 410px;
                background: rgba(10,25,47,0.85);
                border-radius: 1.25rem;
                box-shadow: 0 8px 32px 0 rgba(31,38,135,0.37), 0 0 0 2px #00ffff33 inset;
                padding: 2.5rem 2rem 2rem 2rem;
                margin: 2rem 1rem;
                z-index: 30;
                border: 1.5px solid #00ffff55;
                backdrop-filter: blur(6px);
            }
            @media (max-width: 480px) {
                .guest-form-wrapper {
                    padding: 1.2rem 0.5rem 1rem 0.5rem;
                    max-width: 98vw;
                }
            }
        </style>
    </head>
    <body>
        <!-- Full-page animated background -->
        <canvas id="bg-anim" class="guest-bg-canvas"></canvas>

        <!-- Top logo bar -->
        <div class="guest-logo-bar">
            <div class="logo">
                <img src="{{ asset('images/amaris-logo.png') }}" alt="Amaris Hotel">
            </div>
            <div class="logo">
                <img src="/images/eventease-logo.png" alt="Eventease">
                <span class="eventease-text">EVENTEASE</span>
            </div>
            </div>

        <!-- Centered slot content -->
        <div class="guest-center-container">
            <div class="guest-form-wrapper neon-glow">
                {{ $slot }}
            </div>
        </div>
        <script>
        // Futuristic animated background: neon dots, lines, parallax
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
                    vx: (Math.random() - 0.5) * 0.5,
                    vy: (Math.random() - 0.5) * 0.5,
                    r: 2 + Math.random() * 2,
                    glow: 8 + Math.random() * 10
                };
            }
            dots = Array.from({length: 38}, randomDot);
            function animate() {
                ctx.clearRect(0, 0, w, h);
                // Parallax effect
                let mx = 0, my = 0;
                document.onmousemove = e => {
                    mx = (e.clientX - w/2) * 0.01;
                    my = (e.clientY - h/2) * 0.01;
                };
                // Draw lines
                for (let i = 0; i < dots.length; i++) {
                    for (let j = i + 1; j < dots.length; j++) {
                        const a = dots[i], b = dots[j];
                        const dist = Math.hypot(a.x - b.x, a.y - b.y);
                        if (dist < 140) {
                            ctx.save();
                            ctx.strokeStyle = 'rgba(0,255,255,0.13)';
                            ctx.shadowColor = '#00fff7';
                            ctx.shadowBlur = 8;
                            ctx.lineWidth = 1.2;
                            ctx.beginPath();
                            ctx.moveTo(a.x + mx, a.y + my);
                            ctx.lineTo(b.x + mx, b.y + my);
                            ctx.stroke();
                            ctx.restore();
                        }
                    }
                }
                // Draw dots
                for (const dot of dots) {
                    ctx.save();
                    ctx.beginPath();
                    ctx.arc(dot.x + mx, dot.y + my, dot.r, 0, Math.PI * 2);
                    ctx.fillStyle = 'rgba(0,255,255,0.85)';
                    ctx.shadowColor = '#00fff7';
                    ctx.shadowBlur = dot.glow;
                    ctx.fill();
                    ctx.restore();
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
        .neon-glow {
            box-shadow: 0 0 32px 4px #00fff799, 0 0 0 2px #00fff733 inset, 0 0 8px 2px #00fff7cc;
            border: 2px solid #00fff7cc;
            animation: neon-border-flicker 2.5s infinite alternate;
        }
        @keyframes neon-border-flicker {
            0% { box-shadow: 0 0 32px 4px #00fff799, 0 0 0 2px #00fff733 inset, 0 0 8px 2px #00fff7cc; }
            60% { box-shadow: 0 0 36px 6px #00fff7cc, 0 0 0 2px #00fff799 inset, 0 0 12px 4px #00fff7cc; }
            100% { box-shadow: 0 0 24px 2px #00fff799, 0 0 0 2px #00fff733 inset, 0 0 4px 1px #00fff7cc; }
        }
        .neon-btn {
            box-shadow: 0 0 16px 2px #00fff766, 0 0 0 2px #00fff733 inset;
            border: 1.5px solid #00fff799;
            text-shadow: 0 0 8px #00fff799;
            transition: box-shadow 0.2s, background 0.2s, border 0.2s;
        }
        .neon-btn:hover, .neon-btn:focus {
            background: #00fff7cc !important;
            color: #0a192f !important;
            box-shadow: 0 0 32px 6px #00fff7cc, 0 0 0 2px #00fff799 inset;
            border: 1.5px solid #00fff7cc;
        }
        .guest-form-wrapper h2 {
            text-shadow: 0 0 12px #00fff7cc, 0 0 2px #00fff7;
            letter-spacing: 0.08em;
        }
        .guest-form-wrapper label {
            text-shadow: 0 0 4px #00fff799;
        }
        .guest-form-wrapper input {
            background: rgba(0,255,255,0.07) !important;
            color: #caffff !important;
            border-color: #00fff7cc !important;
            box-shadow: 0 0 8px #00fff733 inset;
        }
        .guest-form-wrapper input:focus {
            background: rgba(0,255,255,0.13) !important;
            border-color: #00fff7 !important;
            box-shadow: 0 0 16px #00fff799;
        }
        </style>
    </body>
</html>
