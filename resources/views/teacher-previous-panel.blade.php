<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Panel</title>
    <link rel="icon" type="image/png" href="{{ asset('images/acc-club.jpg') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&family=Lato:wght@300;400;700&family=Crimson+Pro:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<style>
    :root {
        --primary-deep: #0f172a;
        --primary-navy: #1e293b;
        --accent-gold: #d4af37;
        --accent-gold-light: #f4e4b8;
        --accent-bronze: #cd7f32;
        --text-primary: #0f172a;
        --text-secondary: #475569;
        --text-muted: #64748b;
        --text-light: #94a3b8;
        --border-elegant: #cbd5e1;
        --background-cream: #fdfbf7;
        --background-white: #ffffff;
        --shadow-soft: 0 2px 8px rgba(15, 23, 42, 0.04);
        --shadow-medium: 0 8px 24px rgba(15, 23, 42, 0.08);
        --shadow-strong: 0 16px 48px rgba(15, 23, 42, 0.12);
        --shadow-elegant: 0 20px 60px rgba(15, 23, 42, 0.15);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        min-height: 100vh;
        font-family: 'Lato', sans-serif;
        background: linear-gradient(135deg, #fdfbf7 0%, #f8f9fa 100%);
        background-attachment: fixed;
        color: var(--text-primary);
        padding-top: 90px;
        position: relative;
    }

    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: 
            radial-gradient(circle at 20% 20%, rgba(212, 175, 55, 0.03) 0%, transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(15, 23, 42, 0.02) 0%, transparent 50%);
        pointer-events: none;
        z-index: 0;
    }

    /* ==================== */
    /* Navbar - Sophisticated */
    /* ==================== */
    #main-navbar {
        background: linear-gradient(135deg, var(--primary-deep) 0%, var(--primary-navy) 100%);
        box-shadow: var(--shadow-medium);
        border-bottom: 2px solid var(--accent-gold);
        backdrop-filter: blur(10px);
        z-index: 1000;
    }

    .navbar-brand {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        color: white !important;
        font-size: 1.4rem;
        letter-spacing: 1px;
        transition: all 0.3s ease;
    }

    .navbar-brand:hover {
        color: var(--accent-gold-light) !important;
    }

    .navbar-brand img {
        border-radius: 10px;
        border: 2px solid var(--accent-gold);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);
    }

    .navbar-brand:hover img {
        border-color: var(--accent-gold-light);
        transform: scale(1.08) rotate(-2deg);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.5);
    }

    .page-title {
        background: rgba(255, 255, 255, 0.95);
        padding: 14px 28px;
        border-radius: 10px;
        box-shadow: var(--shadow-soft);
        border: 1px solid var(--accent-gold-light);
    }

    .page-title h1 {
        font-family: 'Playfair Display', serif;
        background: linear-gradient(135deg, var(--primary-deep) 0%, var(--accent-bronze) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* ==================== */
    /* Main Container */
    /* ==================== */
    .main-container {
        max-width: 1450px;
        margin: 50px auto;
        padding: 0 30px;
        position: relative;
        z-index: 1;
        animation: fadeInUp 0.8s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .session-badge {
        display: inline-block;
        background: linear-gradient(135deg, var(--primary-deep) 0%, var(--primary-navy) 100%);
        color: white;
        padding: 16px 48px;
        border-radius: 60px;
        font-weight: 600;
        font-size: 1.15rem;
        letter-spacing: 1px;
        box-shadow: var(--shadow-medium);
        margin-bottom: 50px;
        border: 2px solid var(--accent-gold);
        position: relative;
        overflow: hidden;
        animation: slideInDown 0.6s ease-out;
    }

    .session-badge::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
        transition: left 0.5s;
    }

    .session-badge:hover::before {
        left: 100%;
    }

    @keyframes slideInDown {
        from {
            opacity: 0;
            transform: translateY(-40px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ==================== */
    /* Section Heading */
    /* ==================== */
    .section-heading {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--text-primary);
        text-align: center;
        margin-bottom: 60px;
        position: relative;
        padding-bottom: 25px;
        animation: fadeIn 0.8s ease-out 0.2s both;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .section-heading::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 120px;
        height: 4px;
        background: linear-gradient(90deg, transparent, var(--accent-gold), transparent);
        border-radius: 4px;
    }

    .section-heading::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 8px;
        height: 8px;
        background: var(--accent-gold);
        border-radius: 50%;
        box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.2);
    }

    /* ==================== */
    /* Faculty Card - Premium Design */
    /* ==================== */
    .faculty-card {
        background: var(--background-white);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: var(--shadow-elegant);
        border: 1px solid var(--border-elegant);
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        margin-bottom: 40px;
        position: relative;
        animation: scaleIn 0.8s ease-out 0.3s both;
    }

    @keyframes scaleIn {
        from {
            opacity: 0;
            transform: scale(0.95);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .faculty-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, var(--accent-gold) 0%, var(--accent-bronze) 50%, var(--accent-gold) 100%);
        z-index: 10;
    }

    .faculty-card:hover {
        box-shadow: var(--shadow-elegant), 0 0 0 1px var(--accent-gold-light);
        transform: translateY(-8px);
    }

    .faculty-layout {
        display: grid;
        grid-template-columns: 480px 1fr;
        min-height: 500px;
    }

    /* ==================== */
    /* Left Side - Elegant Image Section */
    /* ==================== */
    .faculty-left-section {
        display: flex;
        flex-direction: column;
        background: linear-gradient(180deg, #f8f9fa 0%, #ffffff 100%);
        border-right: 1px solid var(--border-elegant);
        position: relative;
    }

    .faculty-left-section::before {
        content: '';
        position: absolute;
        top: 0;
        right: -1px;
        width: 1px;
        height: 100%;
        background: linear-gradient(180deg, transparent 0%, var(--accent-gold) 50%, transparent 100%);
        opacity: 0.5;
    }

    .faculty-image-container {
        flex: 1;
        background: 
            linear-gradient(135deg, rgba(15, 23, 42, 0.02) 0%, transparent 50%),
            radial-gradient(ellipse at top, rgba(212, 175, 55, 0.08) 0%, transparent 70%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 35px 35px 25px 35px;
        position: relative;
        overflow: hidden;
    }

    .faculty-image-container::before {
        content: '';
        position: absolute;
        top: 30px;
        left: 30px;
        right: 30px;
        bottom: 30px;
        border: 2px solid var(--accent-gold-light);
        border-radius: 16px;
        opacity: 0.4;
        pointer-events: none;
    }

    .faculty-image-container::after {
        content: '';
        position: absolute;
        top: 20px;
        right: 20px;
        width: 100px;
        height: 100px;
        background: radial-gradient(circle, var(--accent-gold) 0%, transparent 70%);
        opacity: 0.08;
        pointer-events: none;
    }

    .faculty-photo {
        max-width: 100%;
        max-height: 340px;
        object-fit: contain;
        border-radius: 16px;
        position: relative;
        z-index: 2;
        filter: drop-shadow(0 12px 32px rgba(15, 23, 42, 0.15));
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .faculty-card:hover .faculty-photo {
        transform: scale(1.03);
        filter: drop-shadow(0 16px 48px rgba(15, 23, 42, 0.2));
    }

    .faculty-info-bottom {
        background: var(--background-white);
        padding: 25px 25px;
        border-top: 1px solid var(--border-elegant);
        position: relative;
    }

    .faculty-info-bottom::before {
        content: '';
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 3px;
        background: var(--accent-gold);
    }

    .faculty-name {
        font-family: 'Playfair Display', serif;
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 18px;
        text-align: center;
        padding-bottom: 15px;
        border-bottom: 1px solid var(--border-elegant);
        letter-spacing: 0.5px;
    }

    .info-row {
        display: flex;
        align-items: flex-start;
        margin-bottom: 12px;
        gap: 12px;
        padding: 8px;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .info-row:hover {
        background: var(--background-cream);
        transform: translateX(4px);
    }

    .info-icon {
        width: 38px;
        height: 38px;
        background: linear-gradient(135deg, var(--primary-deep) 0%, var(--primary-navy) 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--accent-gold);
        font-size: 0.95rem;
        flex-shrink: 0;
        box-shadow: var(--shadow-soft);
        transition: all 0.3s ease;
        position: relative;
    }

    .info-icon::after {
        content: '';
        position: absolute;
        top: -2px;
        right: -2px;
        width: 8px;
        height: 8px;
        background: var(--accent-gold);
        border-radius: 50%;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .info-row:hover .info-icon {
        transform: rotate(10deg) scale(1.1);
        box-shadow: var(--shadow-medium);
    }

    .info-row:hover .info-icon::after {
        opacity: 1;
    }

    .info-content {
        flex: 1;
        padding-top: 2px;
    }

    .info-label {
        font-size: 0.7rem;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 1.2px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .info-value {
        font-size: 0.95rem;
        color: var(--text-primary);
        font-weight: 600;
        line-height: 1.5;
        font-family: 'Crimson Pro', serif;
    }

    /* ==================== */
    /* Right Side - Elegant Message */
    /* ==================== */
    .faculty-right-section {
        padding: 35px 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: var(--background-white);
        position: relative;
    }

    .faculty-right-section::before {
        content: '';
        position: absolute;
        top: 40px;
        right: 40px;
        width: 150px;
        height: 150px;
        background: radial-gradient(circle, var(--accent-gold) 0%, transparent 70%);
        opacity: 0.04;
        pointer-events: none;
    }

    .message-header {
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 25px;
        padding-bottom: 20px;
        border-bottom: 2px solid var(--background-cream);
        position: relative;
    }

    .message-header::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 80px;
        height: 2px;
        background: var(--accent-gold);
    }

    .message-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, var(--primary-deep) 0%, var(--primary-navy) 100%);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--accent-gold);
        font-size: 1.3rem;
        flex-shrink: 0;
        box-shadow: var(--shadow-medium);
        transition: all 0.4s ease;
        position: relative;
    }

    .message-icon::before {
        content: '';
        position: absolute;
        inset: -4px;
        border-radius: 16px;
        background: linear-gradient(135deg, var(--accent-gold), var(--accent-bronze));
        opacity: 0;
        transition: opacity 0.4s ease;
        z-index: -1;
    }

    .faculty-card:hover .message-icon::before {
        opacity: 0.15;
    }

    .message-icon:hover {
        transform: scale(1.08) rotate(5deg);
    }

    .message-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
        letter-spacing: 0.5px;
    }

    .message-content {
        font-family: 'Crimson Pro', serif;
        font-size: 1.05rem;
        line-height: 1.8;
        color: var(--text-secondary);
        text-align: justify;
        padding: 30px 30px;
        background: 
            linear-gradient(135deg, var(--background-cream) 0%, #ffffff 100%);
        border-radius: 16px;
        border-left: 4px solid var(--accent-gold);
        position: relative;
        flex: 1;
        box-shadow: inset 0 2px 8px rgba(15, 23, 42, 0.03);
    }

    .message-content::before {
        content: '"';
        font-size: 6rem;
        font-family: 'Playfair Display', serif;
        color: var(--accent-gold);
        opacity: 0.12;
        position: absolute;
        top: 20px;
        left: 25px;
        line-height: 1;
        font-weight: 700;
    }

    .message-content::after {
        content: '';
        position: absolute;
        bottom: 20px;
        right: 25px;
        width: 40px;
        height: 40px;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><text y="80" font-size="100" opacity="0.12" fill="%23d4af37">"</text></svg>');
        background-size: contain;
        transform: rotate(180deg);
    }

    .message-text {
        position: relative;
        z-index: 1;
        padding-left: 25px;
    }

    .message-author {
        margin-top: 20px;
        text-align: right;
        font-style: italic;
        color: var(--text-muted);
        font-size: 0.95rem;
        font-weight: 500;
        font-family: 'Crimson Pro', serif;
        position: relative;
        padding-right: 10px;
    }

    .message-author::before {
        content: '';
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 3px;
        height: 60%;
        background: var(--accent-gold);
        border-radius: 3px;
    }

    /* ==================== */
    /* No Data State - Elegant */
    /* ==================== */
    .no-data-container {
        min-height: 60vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .no-data-card {
        background: var(--background-white);
        border-radius: 20px;
        padding: 70px 50px;
        text-align: center;
        box-shadow: var(--shadow-strong);
        max-width: 550px;
        border: 1px solid var(--border-elegant);
        position: relative;
    }

    .no-data-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 4px;
        background: linear-gradient(90deg, transparent, var(--accent-gold), transparent);
    }

    .no-data-icon {
        width: 90px;
        height: 90px;
        background: linear-gradient(135deg, var(--background-cream) 0%, #f8f9fa 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
        color: var(--accent-gold);
        font-size: 2.8rem;
        border: 2px solid var(--accent-gold-light);
    }

    .no-data-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 15px;
    }

    .no-data-text {
        font-size: 1.05rem;
        color: var(--text-secondary);
        line-height: 1.8;
        font-family: 'Crimson Pro', serif;
    }

    /* ==================== */
    /* Responsive Design */
    /* ==================== */
    @media (max-width: 1200px) {
        .faculty-layout {
            grid-template-columns: 420px 1fr;
        }

        .faculty-right-section {
            padding: 40px 35px;
        }

        .section-heading {
            font-size: 2.2rem;
        }
    }

    @media (max-width: 992px) {
        .faculty-layout {
            grid-template-columns: 1fr;
        }

        .faculty-left-section {
            border-right: none;
            border-bottom: 1px solid var(--border-elegant);
        }

        .faculty-left-section::before {
            width: 100%;
            height: 1px;
            top: auto;
            bottom: -1px;
            right: 0;
            background: linear-gradient(90deg, transparent 0%, var(--accent-gold) 50%, transparent 100%);
        }

        .faculty-image-container {
            min-height: 450px;
        }

        .faculty-right-section {
            padding: 45px 35px;
        }

        .section-heading {
            font-size: 2rem;
        }
    }

    @media (max-width: 768px) {
        body {
            padding-top: 75px;
        }

        .main-container {
            margin: 35px auto;
            padding: 0 20px;
        }

        .session-badge {
            font-size: 1rem;
            padding: 14px 32px;
        }

        .section-heading {
            font-size: 1.75rem;
            margin-bottom: 45px;
        }

        .faculty-image-container {
            min-height: 400px;
            padding: 40px 30px 25px 30px;
        }

        .faculty-photo {
            max-height: 360px;
        }

        .faculty-info-bottom {
            padding: 30px 25px;
        }

        .faculty-name {
            font-size: 1.5rem;
        }

        .faculty-right-section {
            padding: 35px 30px;
        }

        .message-title {
            font-size: 1.5rem;
        }

        .message-content {
            font-size: 1.05rem;
            padding: 35px 28px;
        }

        .no-data-card {
            padding: 50px 35px;
        }
    }

    @media (max-width: 576px) {
        .navbar-brand {
            font-size: 1.1rem;
        }

        .page-title h1 {
            font-size: 0.95rem !important;
        }

        .session-badge {
            font-size: 0.95rem;
            padding: 12px 28px;
        }

        .section-heading {
            font-size: 1.5rem;
        }

        .faculty-image-container {
            min-height: 350px;
            padding: 30px 20px 20px 20px;
        }

        .faculty-photo {
            max-height: 320px;
        }

        .faculty-info-bottom {
            padding: 25px 20px;
        }

        .faculty-name {
            font-size: 1.35rem;
            margin-bottom: 20px;
        }

        .info-row {
            margin-bottom: 12px;
            padding: 10px;
        }

        .info-icon {
            width: 38px;
            height: 38px;
            font-size: 0.9rem;
        }

        .info-value {
            font-size: 0.95rem;
        }

        .faculty-right-section {
            padding: 30px 25px;
        }

        .message-icon {
            width: 50px;
            height: 50px;
            font-size: 1.3rem;
        }

        .message-title {
            font-size: 1.3rem;
        }

        .message-content {
            padding: 30px 24px;
            font-size: 1rem;
        }

        .message-text {
            padding-left: 25px;
        }

        .message-author {
            font-size: 0.95rem;
        }
    }

    /* Print Styles */
    @media print {
        body {
            padding-top: 0;
            background: white;
        }

        body::before {
            display: none;
        }

        #main-navbar {
            display: none;
        }

        .faculty-card {
            box-shadow: none;
            border: 1px solid #ddd;
            page-break-inside: avoid;
        }

        .faculty-layout {
            grid-template-columns: 380px 1fr;
        }
    }
</style>

<body>
    <!-- Navbar -->
    <nav id="main-navbar" class="navbar navbar-expand-lg px-3 fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('images/acc-club.jpg') }}" alt="Organization Logo" width="48" height="48" class="me-3">
                <span>Accounting Wizard</span>
            </a>
            <div class="page-title">
                <h1 class="h5 fw-bold mb-0">Faculty Panel</h1>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-container">
        @if($item && $item->count() > 0)
        @foreach($item as $teacher)
            <!-- Academic Session Badge -->
            <div class="text-center">
                <span class="session-badge">
                    <i class="fas fa-calendar-alt me-2"></i>
                    Academic Session: {{ $teacher->timeperiod}}
                </span>
            </div>

            <!-- Section Heading -->
            <h2 class="section-heading">{{ $teacher->role_on_club }}</h2>

            <!-- Faculty Card -->
            <div class="faculty-card">
                <div class="faculty-layout">
                    
                    <!-- Left Side - Image with Info at Bottom -->
                    <div class="faculty-left-section">
                        <!-- Image Container -->
                        <div class="faculty-image-container">
                            <img src="{{ asset($teacher->image) }}" 
                                 alt="{{ $teacher->name }}" 
                                 class="faculty-photo">
                        </div>

                        <!-- Info at Bottom -->
                        <div class="faculty-info-bottom">
                            <h3 class="faculty-name">{{ $teacher->name }}</h3>
                            
                            <!-- Role in Club -->
                            <div class="info-row">
                                <div class="info-icon">
                                    <i class="fas fa-crown"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Role in Organization</div>
                                    <div class="info-value">{{ $teacher->role_on_club }}</div>
                                </div>
                            </div>

                            <!-- Academic Position -->
                            <div class="info-row">
                                <div class="info-icon">
                                    <i class="fas fa-user-graduate"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Academic Position</div>
                                    <div class="info-value">{{ $teacher->role_on_dept }}</div>
                                </div>
                            </div>

                            <!-- Department -->
                            <div class="info-row">
                                <div class="info-icon">
                                    <i class="fas fa-university"></i>
                                </div>
                                <div class="info-content">
                                    <div class="info-label">Department</div>
                                    <div class="info-value">{{ $teacher->department }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Side - Message -->
                    @if($teacher->message)
                        <div class="faculty-right-section">
                            <div class="message-header">
                                <div class="message-icon">
                                    <i class="fas fa-quote-left"></i>
                                </div>
                                <h4 class="message-title">Message to Students</h4>
                            </div>
                            <div class="message-content">
                                <div class="message-text">
                                    {{ $teacher->message }}
                                </div>
                            </div>
                            <div class="message-author">
                                {{ $teacher->name }}, {{ $teacher->role_on_dept }}
                            </div>
                        </div>
                    @endif

                </div>
            </div>
@endforeach
        @else
            <!-- No Data State -->
            <div class="no-data-container">
                <div class="no-data-card">
                    <div class="no-data-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h3 class="no-data-title">No Faculty Information Available</h3>
                    <p class="no-data-text">
                        Faculty panel information is currently not available. 
                        Please check back later for updates.
                    </p>
                </div>
            </div>
        @endif
    </div>

    @include('footer')
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>    
</html>