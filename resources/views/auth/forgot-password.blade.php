@extends('layouts.admin-login')

@section('head')
    <link rel="icon" type="image/png" href="/images/eventease-logo.png">
@endsection

@section('content')
<canvas class="bg-anim-canvas" id="bg-anim-canvas"></canvas>
<div class="top-logos">
    <img src="/images/amaris-logo.png" alt="amaris logo" class="logo-amaris">
    <img src="/images/eventease-logo.png" alt="EVENTEASE logo" class="logo-eventease">
    </div>
<div class="login-container">
    <form method="POST" action="{{ route('password.email') }}" class="glass-card">
        <h2>Forgot Password</h2>
        @csrf
        <label for="email" class="form-label">Email</label>
        <input id="email" type="email" class="glass-input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autofocus>
        @error('email')
            <div style="color:#ff4d4f; font-size:0.95rem; margin-bottom:0.5rem;">{{ $message }}</div>
        @enderror
        <button type="submit" class="glass-btn">Send Password Reset Link</button>
        @if (session('status'))
            <div style="color:#4de3ff; margin-top:1rem;">{{ session('status') }}</div>
        @endif
    </form>
</div>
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
        color: #aef6ff;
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
</style>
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
@endsection
