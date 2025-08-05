@php
    $isAdminDomain = request()->getHost() === 'admin.eventease.amarishoteltasikmalaya.com';
@endphp
@if($isAdminDomain)
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventease</title>
    <link rel="icon" type="image/png" href="/images/eventease-logo.png">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;800&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        html, body {
            min-height: 100vh;
            height: 100%;
            width: 100vw;
            margin: 0;
            padding: 0;
            background: #16222A;
            background: url('/images/login.png') no-repeat center center fixed, linear-gradient(120deg, #16222A 0%, #274046 100%);
            background-size: cover;
            font-family: 'Inter', 'Orbitron', Arial, sans-serif;
            overflow-x: hidden;
        }
        .bg-anim-canvas {
            position: fixed;
            top: 0; left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 0;
            pointer-events: none;
        }
        .top-logos {
            position: absolute;
            top: 0px;
            left: 0;
            width: 100vw;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 60px;
            z-index: 2;
        }
        .logo-amaris {
            height: 90px;
            width: auto;
        }
        .logo-eventease {
            height: 200px;
            width: auto;
            filter: brightness(2) grayscale(1);
        }
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 1;
        }
        .glass-card {
            background: rgba(23, 37, 56, 0.72);
            border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            border: 2px solid #4de3ff55;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 2.8rem 2.5rem 2.2rem 2.5rem;
            max-width: 420px;
            width: 100%;
            text-align: center;
            color: #aef6ff;
            position: relative;
            overflow: hidden;
        }
        /* Neon animated border */
        .glass-card::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 20px;
            padding: 2px;
            background: conic-gradient(
                from 0deg,
                #4de3ff, #1ec8e7, #4de3ff, #1ec8e7, #4de3ff
            );
            z-index: 2;
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask-composite: exclude;
            -webkit-mask-composite: xor;
            animation: border-rotate 3.5s linear infinite;
        }
        @keyframes border-rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .glass-card > * { position: relative; z-index: 3; }
        .glass-card h2 {
            font-family: 'Orbitron', 'Inter', Arial, sans-serif;
            color: #aef6ff;
            font-size: 2.2rem;
            font-weight: 600;
            margin-bottom: 2.2rem;
            margin-top: 0.5rem;
            letter-spacing: 1px;
            text-shadow: 0 0 16px #4de3ff, 0 0 32px #1ec8e7;
            animation: glow-pulse 2.5s infinite alternate;
        }
        @keyframes glow-pulse {
            0% { text-shadow: 0 0 16px #4de3ff, 0 0 32px #1ec8e7; }
            100% { text-shadow: 0 0 32px #4de3ff, 0 0 64px #1ec8e7; }
        }
        .form-label {
            display: block;
            text-align: left;
            color: #aef6ff;
            font-size: 1.08rem;
            margin-bottom: 0.4rem;
            font-weight: 500;
        }
        .glass-input {
            width: 100%;
            padding: 0.75rem 1rem;
            margin-bottom: 1.5rem;
            border-radius: 8px;
            border: 1.5px solid #4de3ff99;
            background: rgba(16, 32, 48, 0.7);
            color: #1a2633;
            font-size: 1.08rem;
            outline: none;
            box-shadow: 0 0 8px #4de3ff22;
            transition: border 0.2s, box-shadow 0.2s;
        }
        .glass-input:focus {
            border: 2px solid #4de3ff;
            box-shadow: 0 0 16px #4de3ff99;
        }
        .glass-btn {
            width: 100%;
            padding: 0.85rem 1rem;
            border-radius: 8px;
            background: linear-gradient(90deg, #4de3ff 0%, #1ec8e7 100%);
            color: #18304a;
            font-weight: 700;
            font-size: 1.15rem;
            border: none;
            box-shadow: 0 0 16px 2px #4de3ff33, 0 0 0 2px #4de3ff22 inset;
            cursor: pointer;
            margin-bottom: 1rem;
            transition: background 0.2s, color 0.2s, box-shadow 0.2s;
            position: relative;
            overflow: hidden;
        }
        .glass-btn::after {
            content: '';
            position: absolute;
            left: -75%;
            top: 0;
            width: 50%;
            height: 100%;
            background: linear-gradient(120deg, rgba(255,255,255,0.25) 0%, rgba(255,255,255,0) 100%);
            transform: skewX(-20deg);
            transition: left 0.4s;
        }
        .glass-btn:hover::after {
            left: 120%;
            transition: left 0.4s;
        }
        .glass-btn:hover {
            background: linear-gradient(90deg, #7ffcff 0%, #4de3ff 100%);
            color: #0a223f;
            box-shadow: 0 0 32px 4px #4de3ff99;
        }
        @media (max-width: 600px) {
            .glass-card { padding: 1.5rem 0.7rem; }
            .top-logos { padding: 0 12px; }
            .logo-amaris { height: 48px; }
            .logo-eventease { height: 100px; }
        }
        .forgot-link {
            color: #4de3ff;
            font-size: 1rem;
            font-weight: 500;
            text-decoration: none;
            transition: color 0.2s, text-shadow 0.2s;
        }
        .forgot-link:hover {
            color: #aef6ff;
            text-shadow: 0 0 8px #4de3ff, 0 0 2px #1ec8e7;
        }
    </style>
</head>
<body>
    <canvas class="bg-anim-canvas" id="bg-anim-canvas"></canvas>
    <div class="top-logos">
        <img src="/images/amaris-logo.png" alt="amaris logo" class="logo-amaris">
        <img src="/images/eventease-logo.png" alt="EVENTEASE logo" class="logo-eventease">
    </div>
    <div class="login-container">
        <form method="POST" action="{{ route('login') }}" class="glass-card">
            <h2>EVENTEASE</h2>
            @csrf
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" class="glass-input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
            @error('email')
                <div style="color:#ff4d4f; font-size:0.95rem; margin-bottom:0.5rem;">{{ $message }}</div>
            @enderror
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" class="glass-input @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
            @error('password')
                <div style="color:#ff4d4f; font-size:0.95rem; margin-bottom:0.5rem;">{{ $message }}</div>
            @enderror
            @if (Route::has('password.request'))
            <div style="text-align:right; margin-top:-1.1rem; margin-bottom:1.2rem;">
                <a href="{{ route('password.request') }}" class="forgot-link">Forgot Password?</a>
            </div>
            @endif
            <button type="submit" class="glass-btn">Log In</button>
        </form>
    </div>
    <script>
    // Futuristic animated background: moving particles and lines
    const canvas = document.getElementById('bg-anim-canvas');
    const ctx = canvas.getContext('2d');
    let w = window.innerWidth;
    let h = window.innerHeight;
    function resizeCanvas() {
        w = window.innerWidth;
        h = window.innerHeight;
        canvas.width = w;
        canvas.height = h;
    }
    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);
    // Particle system
    const particles = Array.from({length: 36}, () => ({
        x: Math.random() * w,
        y: Math.random() * h,
        vx: (Math.random() - 0.5) * 0.7,
        vy: (Math.random() - 0.5) * 0.7,
        r: 1.5 + Math.random() * 1.5
    }));
    function drawParticles() {
        ctx.clearRect(0, 0, w, h);
        // Draw lines
        for(let i=0;i<particles.length;i++){
            for(let j=i+1;j<particles.length;j++){
                let a = particles[i], b = particles[j];
                let dist = Math.hypot(a.x-b.x, a.y-b.y);
                if(dist < 160) {
                    ctx.save();
                    ctx.strokeStyle = `rgba(77,227,255,${0.10 - dist/160*0.09})`;
                    ctx.lineWidth = 1;
                    ctx.beginPath();
                    ctx.moveTo(a.x, a.y);
                    ctx.lineTo(b.x, b.y);
                    ctx.shadowColor = '#4de3ff';
                    ctx.shadowBlur = 8;
                    ctx.stroke();
                    ctx.restore();
                }
            }
        }
        // Draw particles
        for(let p of particles){
            ctx.save();
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.r, 0, 2*Math.PI);
            ctx.fillStyle = '#4de3ff';
            ctx.shadowColor = '#4de3ff';
            ctx.shadowBlur = 16;
            ctx.fill();
            ctx.restore();
        }
    }
    function animateParticles() {
        for(let p of particles){
            p.x += p.vx;
            p.y += p.vy;
            if(p.x < 0 || p.x > w) p.vx *= -1;
            if(p.y < 0 || p.y > h) p.vy *= -1;
        }
        drawParticles();
        requestAnimationFrame(animateParticles);
    }
    animateParticles();
    </script>
</body>
</html>
@else
@extends('layouts.admin-login')
@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div>
            <img class="mx-auto h-12 w-auto" src="/images/amaris-logo2.png" alt="Amaris Hotel Logo">
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                Admin Login
            </h2>
        </div>
        <form class="mt-8 space-y-6" method="POST" action="{{ route('login') }}">
            @csrf
            <div class="rounded-md shadow-sm -space-y-px">
                <div>
                    <label for="email" class="sr-only">Email address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-red-500 focus:border-red-500 focus:z-10 sm:text-sm @error('email') border-red-500 @enderror" placeholder="Email address" value="{{ old('email') }}">
                </div>
                <div>
                    <label for="password" class="sr-only">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-red-500 focus:border-red-500 focus:z-10 sm:text-sm @error('password') border-red-500 @enderror" placeholder="Password">
                </div>
            </div>

            @error('email')
                <div class="text-red-500 text-sm text-center">{{ $message }}</div>
            @enderror
            @error('password')
                <div class="text-red-500 text-sm text-center">{{ $message }}</div>
            @enderror

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded" {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember" class="ml-2 block text-sm text-gray-900">
                        Remember me
                    </label>
                </div>

                @if (Route::has('password.request'))
                    <div class="text-sm">
                        <a href="{{ route('password.request') }}" class="font-medium text-red-600 hover:text-red-500">
                            Forgot your password?
                        </a>
                    </div>
                @endif
            </div>

            <div>
                <button type="submit" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                    Sign in
                </button>
            </div>

            <div class="text-center">
                <p class="text-sm text-gray-600">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="font-medium text-red-600 hover:text-red-500">
                        Register
                    </a>
                </p>
            </div>
        </form>
    </div>
</div>
@endsection
@endif
