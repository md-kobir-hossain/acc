<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Professional Upload Panel</title>
    <link rel="icon" type="image/png" href="{{ asset('images/acc-club.jpg') }}">
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');
* {
    box-sizing: border-box;
}
body {
    margin: 0;
    height: 100vh;
    background: radial-gradient(circle at top left, #1e293b, #020617);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Inter', sans-serif;
    color: #e5e7eb;
}
/* Glass Card */
.panel {
    position: relative;
    width: 420px;
    padding: 45px 40px;
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(18px);
    border-radius: 18px;
    box-shadow:
        0 30px 60px rgba(0, 0, 0, 0.55),
        inset 0 1px 0 rgba(255, 255, 255, 0.15);
    animation: panelFade 1.2s ease forwards;
}
/* Back Button */
.back-btn {
    position: absolute;
    top: 18px;
    left: 18px;
    padding: 8px 14px;
    font-size: 13px;
    color: #c7d2fe;
    text-decoration: none;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(8px);
    transition: all 0.3s ease;
}
.back-btn:hover {
    color: #fff;
    background: rgba(99, 102, 241, 0.35);
    transform: translateX(-3px);
}
/* Title */
.panel h1 {
    margin: 0 0 30px;
    text-align: center;
    font-size: 22px;
    font-weight: 600;
    letter-spacing: 0.4px;
    color: #f8fafc;
}
/* Buttons */
.action-btn {
    position: relative;
    display: block;
    width: 100%;
    margin: 18px 0;
    padding: 16px;
    text-align: center;
    text-decoration: none;
    font-size: 15px;
    font-weight: 500;
    border-radius: 14px;
    color: #fff;
    background: linear-gradient(135deg, #6366f1, #3b82f6);
    overflow: hidden;
    box-shadow:
        0 10px 25px rgba(99, 102, 241, 0.35);
    transition: transform 0.35s ease, box-shadow 0.35s ease;
}
/* Secondary button */
.action-btn.secondary {
    background: linear-gradient(135deg, #10b981, #22c55e);
    box-shadow:
        0 10px 25px rgba(34, 197, 94, 0.35);
}
/* Danger button */
.action-btn.danger {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    box-shadow:
        0 10px 25px rgba(239, 68, 68, 0.35);
}
/* Glow sweep */
.action-btn::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        120deg,
        transparent,
        rgba(255,255,255,0.35),
        transparent
    );
    transform: translateX(-100%);
    transition: transform 0.6s ease;
}
.action-btn:hover::before {
    transform: translateX(100%);
}
.action-btn:hover {
    transform: translateY(-4px);
    box-shadow:
        0 18px 40px rgba(0, 0, 0, 0.55);
}
.action-btn:active {
    transform: scale(0.97);
}
/* Icon spacing */
.action-btn i {
    margin-right: 8px;
}
/* Entrance animation */
@keyframes panelFade {
    from {
        opacity: 0;
        transform: translateY(25px) scale(0.97);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}
</style>
</head>
<body>
<div class="panel">
    <a href="{{route('admin-house')}}" class="back-btn">← Back</a>
    <h1>Go for Event action</h1>
    <a href="{{route('editEvent')}}" class="action-btn">
        Upload New Event
    </a>
    <a href="{{route('eventPhoto.store')}}" class="action-btn secondary">
        Upload New Event Photo
    </a>
    <a href="{{route('editEventPhoto')}}" class="action-btn danger">
        <i class="fa-solid fa-trash"></i> Edit Event Photo
    </a>
</div>
</body>
</html>