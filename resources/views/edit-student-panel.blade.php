<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Leadership Panel | Accounting Wizard Club</title>
    <link rel="icon" type="image/png" href="{{ asset('images/acc-club.jpg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;600;700&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">


        <style>
        :root {
            --primary-navy: #1a2332;
            --secondary-navy: #2c3e50;
            --accent-gold: #c9a961;
            --accent-blue: #4a90e2;
            --light-gray: #f8f9fa;
            --medium-gray: #e9ecef;
            --text-dark: #2d3748;
            --text-light: #718096;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(to bottom, #f8f9fa 0%, #e9ecef 100%);
            color: var(--text-dark);
            line-height: 1.7;
            overflow-x: hidden;
        }

        /* Professional Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(20px) saturate(180%);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.05);
            padding: 1.2rem 0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .navbar.scrolled {
            padding: 0.8rem 0;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.08);
        }

        .navbar-brand {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 700;
            font-size: 1.6rem;
            color: var(--primary-navy) !important;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .navbar-brand:hover {
            color: var(--accent-gold) !important;
        }

        .navbar-brand img {
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 2px solid var(--accent-gold);
        }

        .navbar-brand:hover img {
            box-shadow: 0 6px 20px rgba(201, 169, 97, 0.3);
            transform: scale(1.05);
        }

        /* Hero Section */
        .hero-section {
            padding: 140px 0 100px;
            background: linear-gradient(135deg, var(--primary-navy) 0%, var(--secondary-navy) 100%);
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="grid" width="100" height="100" patternUnits="userSpaceOnUse"><path d="M 100 0 L 0 0 0 100" fill="none" stroke="rgba(255,255,255,0.03)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            opacity: 0.5;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            animation: fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-subtitle {
            font-size: 0.95rem;
            color: var(--accent-gold);
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: 600;
            margin-bottom: 20px;
            animation: fadeIn 1s ease-out 0.3s both;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 4.5rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 25px;
            letter-spacing: 1px;
            animation: fadeInUp 1s ease-out 0.5s both;
        }

        .hero-description {
            font-size: 1.25rem;
            color: rgba(255, 255, 255, 0.85);
            max-width: 700px;
            margin: 0 auto 40px;
            font-weight: 300;
            line-height: 1.8;
            animation: fadeInUp 1s ease-out 0.7s both;
        }

        .hero-accent-line {
            width: 80px;
            height: 3px;
            background: var(--accent-gold);
            margin: 0 auto 30px;
            animation: expandWidth 1.5s ease-out 0.9s both;
        }

        @keyframes expandWidth {
            from { width: 0; }
            to { width: 80px; }
        }

        /* Section Headers */
        .section-wrapper {
            padding: 80px 0;
        }

        .section-header {
            text-align: center;
            margin-bottom: 70px;
            position: relative;
        }

        .section-label {
            font-size: 0.85rem;
            color: var(--accent-blue);
            text-transform: uppercase;
            letter-spacing: 2.5px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3rem;
            font-weight: 700;
            color: var(--primary-navy);
            margin-bottom: 20px;
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: var(--accent-gold);
        }

        .section-description {
            font-size: 1.1rem;
            color: var(--text-light);
            max-width: 600px;
            margin: 30px auto 0;
        }

        /* Wing Section Styling */
        .wing-section {
            background: var(--white);
            border-radius: 24px;
            padding: 60px 40px;
            margin-bottom: 60px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }

        .wing-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, var(--accent-gold), var(--accent-blue));
        }

        .wing-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .wing-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-navy);
            margin-bottom: 15px;
        }

        .wing-divider {
            width: 100px;
            height: 3px;
            background: var(--accent-gold);
            margin: 0 auto;
        }

        /* Leader Card - Prominent Display */
        .leader-container {
            margin-bottom: 60px;
        }

        .leader-label {
            font-size: 0.9rem;
            color: var(--accent-blue);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 30px;
        }

        .leader-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            max-width: 400px;
            margin: 0 auto;
            border: 2px solid var(--accent-gold);
            position: relative;
        }

        .leader-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
        }

        /* Member Cards - Grid Display */
        .members-container {
            margin-top: 40px;
        }

        .members-label {
            font-size: 0.9rem;
            color: var(--accent-blue);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 30px;
        }

        .member-card {
            background: var(--white);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            margin-bottom: 30px;
            opacity: 0;
            transform: translateY(40px);
            border: 1px solid rgba(0, 0, 0, 0.05);
            position: relative;
        }

        .member-card.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .member-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
            border-color: var(--accent-blue);
        }

        .card-image-container {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, var(--primary-navy) 0%, var(--secondary-navy) 100%);
        }

        .card-image-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent 0%, rgba(26, 35, 50, 0.4) 100%);
            z-index: 2;
            transition: all 0.5s ease;
        }

        .member-card:hover .card-image-container::before,
        .leader-card:hover .card-image-container::before {
            background: linear-gradient(to bottom, transparent 0%, rgba(26, 35, 50, 0.6) 100%);
        }

        .card-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: all 0.7s cubic-bezier(0.4, 0, 0.2, 1);
            display: block;
        }

        .member-card:hover .card-image,
        .leader-card:hover .card-image {
            transform: scale(1.08);
        }

        .role-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--accent-gold);
            color: var(--white);
            padding: 8px 18px;
            border-radius: 6px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            z-index: 3;
            box-shadow: 0 4px 15px rgba(201, 169, 97, 0.3);
        }

        .leader-badge {
            background: linear-gradient(135deg, var(--accent-gold), #d4af6a);
            padding: 10px 22px;
            font-size: 0.75rem;
        }

        /* Card Action Buttons */
        .card-actions {
            position: absolute;
            top: 15px;
            left: 15px;
            display: flex;
            gap: 8px;
            z-index: 3;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .member-card:hover .card-actions,
        .leader-card:hover .card-actions {
            opacity: 1;
        }

        .card-action-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .card-action-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        .btn-edit {
            background: #4a90e2;
            color: white;
        }

        .btn-edit:hover {
            background: #357abd;
        }

        .btn-delete {
            background: #e74c3c;
            color: white;
        }

        .btn-delete:hover {
            background: #c0392b;
        }

        .card-content {
            padding: 20px 20px;
            position: relative;
        }

        .card-content::before {
            content: '';
            position: absolute;
            top: 0;
            left: 20px;
            right: 20px;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--accent-gold), transparent);
        }

        .member-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary-navy);
            margin-bottom: 5px;
            line-height: 1.3;
        }

        .member-position {
            font-size: 0.75rem;
            color: var(--accent-blue);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0;
        }

        /* Social Links */
        .social-links {
            display: flex;
            gap: 10px;
            padding-top: 15px;
            border-top: 1px solid var(--medium-gray);
            margin-top: 15px;
        }

        .social-link {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 8px;
            background: var(--light-gray);
            color: var(--text-dark);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 0.9rem;
            border: 1px solid transparent;
        }

        .social-link:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
        }

        .social-link.facebook:hover {
            background: #1877f2;
            color: white;
            border-color: #1877f2;
        }

        .social-link.instagram:hover {
            background: linear-gradient(135deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
            color: white;
        }

        .social-link.linkedin:hover {
            background: #0077b5;
            color: white;
            border-color: #0077b5;
        }

        /* Executive Section (President/VP) */
        .executive-card {
            max-width: 350px;
            margin: 0 auto 40px;
        }

        .executive-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--accent-gold);
            color: var(--white);
            padding: 8px 18px;
            border-radius: 6px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            z-index: 3;
            box-shadow: 0 4px 15px rgba(201, 169, 97, 0.3);
        }

        /* Action Buttons */
        .action-buttons {
            position: fixed;
            bottom: 40px;
            right: 40px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .action-btn {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            background: var(--white);
            color: var(--primary-navy);
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .action-btn:hover {
            transform: translateY(-5px) scale(1.1);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            background: var(--accent-gold);
            color: white;
        }

        .action-btn.primary {
            background: var(--accent-gold);
            color: white;
        }

        .action-btn.primary:hover {
            background: #b8935a;
        }

        .scroll-top {
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .scroll-top.visible {
            opacity: 1;
            visibility: visible;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 120px 40px;
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            margin: 60px 0;
        }

        .empty-state-icon {
            font-size: 5rem;
            color: var(--medium-gray);
            margin-bottom: 30px;
            opacity: 0.5;
        }

        .empty-state-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            color: var(--primary-navy);
            margin-bottom: 15px;
        }

        .empty-state-text {
            font-size: 1.1rem;
            color: var(--text-light);
        }

        /* Loading Animation */
        .page-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary-navy) 0%, var(--secondary-navy) 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        .page-loader.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loader-logo {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            margin-bottom: 30px;
            animation: float 2s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .loader-spinner {
            width: 50px;
            height: 50px;
            border: 3px solid rgba(255, 255, 255, 0.2);
            border-top-color: var(--accent-gold);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .loader-text {
            margin-top: 25px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.95rem;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .hero-title {
                font-size: 3rem;
            }

            .section-title {
                font-size: 2.5rem;
            }

            .wing-name {
                font-size: 2rem;
            }
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 100px 0 60px;
            }

            .hero-title {
                font-size: 2.5rem;
            }

            .hero-description {
                font-size: 1.1rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .wing-section {
                padding: 40px 20px;
            }

            .card-image {
                height: 200px;
            }

            .member-name {
                font-size: 1.1rem;
            }

            .action-buttons {
                bottom: 20px;
                right: 20px;
            }

            .action-btn {
                width: 50px;
                height: 50px;
                font-size: 1rem;
            }

            .card-actions {
                opacity: 1;
            }
        }

        /* Print Styles */
        @media print {
            body {
                background: white;
            }

            .navbar,
            .action-buttons,
            .page-loader,
            .card-actions {
                display: none !important;
            }

            .member-card,
            .executive-card,
            .leader-card {
                page-break-inside: avoid;
                box-shadow: none;
                border: 1px solid #ddd;
                margin-bottom: 30px;
            }

            .hero-section {
                padding: 40px 0;
                background: var(--primary-navy) !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 12px;
        }

        ::-webkit-scrollbar-track {
            background: var(--light-gray);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--accent-gold);
            border-radius: 6px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #b8935a;
        }
    </style>
</head>

<body data-time-period="{{ $timePeriod ?? 'current' }}">
    <!-- Page Loader -->
    <div class="page-loader" id="pageLoader">
        <img src="{{ asset('images/acc-club.jpg') }}" alt="Logo" class="loader-logo">
        <div class="loader-spinner"></div>
        <div class="loader-text">Loading Excellence</div>
    </div>

    <!-- Professional Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('images/acc-club.jpg') }}" alt="Accounting Wizard Club" width="50" height="50" class="me-3">
                <span>Accounting Wizard Club</span>
            </a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <div class="hero-subtitle">Academic Excellence • Professional Leadership</div>
                <h1 class="hero-title">Current Student Panel</h1>
                <div class="hero-accent-line"></div>
                <p class="hero-description">
                    Meet the leadership and core team members of Accounting Wizard
                </p>
            </div>
        </div>
    </section>

    {{-- PRESIDENT --}}
    @if($president)
    <section class="section-wrapper">
        <div class="container">
            <div class="section-header">
                <div class="section-label">Executive Leadership</div>
                <h2 class="section-title">President</h2>
                <p class="section-description">
                    Leading our organization with vision, integrity, and dedication to excellence
                </p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8">
                    <div class="executive-card member-card visible" 
                         data-member-id="{{ $president->id }}" 
                         data-member-type="admin"
                         data-timeperiod="{{ $president->timeperiod ?? $timePeriod }}">
                        <div class="card-actions">
                            <button class="card-action-btn btn-edit" onclick="editMember({{ $president->id }})" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="card-action-btn btn-delete" onclick="deleteMember({{ $president->id }}, 'president')" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        <div class="card-image-container">
                            <img src="{{ asset($president->image ?? 'images/default-avatar.png') }}" class="card-image" alt="{{ $president->name }}">
                            <div class="executive-badge">President</div>
                        </div>
                        <div class="card-content">
                            <h3 class="member-name">{{ $president->name }}</h3>
                            <div class="member-position">{{ $president->role }}</div>
                            <div class="social-links">
                                @if($president->facebook)
                                <a href="{{ $president->facebook }}" class="social-link facebook" title="Facebook" aria-label="Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                @endif
                                @if($president->instagram)
                                <a href="{{ $president->instagram }}" class="social-link instagram" title="Instagram" aria-label="Instagram">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                @endif
                                @if($president->linkedin)
                                <a href="{{ $president->linkedin }}" class="social-link linkedin" title="LinkedIn" aria-label="LinkedIn">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- VICE PRESIDENT --}}
    @if($vicePresident)
    <section class="section-wrapper" style="padding-top: 0;">
        <div class="container">
            <div class="section-header">
                <div class="section-label">Executive Leadership</div>
                <h2 class="section-title">Vice President</h2>
                <p class="section-description">
                    Supporting our mission and driving strategic initiatives forward
                </p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8">
                    <div class="executive-card member-card visible" 
                         data-member-id="{{ $vicePresident->id }}" 
                         data-member-type="admin"
                         data-timeperiod="{{ $vicePresident->timeperiod ?? $timePeriod }}">
                        <div class="card-actions">
                            <button class="card-action-btn btn-edit" onclick="editMember({{ $vicePresident->id }})" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="card-action-btn btn-delete" onclick="deleteMember({{ $vicePresident->id }}, 'vice-president')" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        <div class="card-image-container">
                            <img src="{{ asset($vicePresident->image ?? 'images/default-avatar.png') }}" class="card-image" alt="{{ $vicePresident->name }}">
                            <div class="executive-badge">Vice President</div>
                        </div>
                        <div class="card-content">
                            <h3 class="member-name">{{ $vicePresident->name }}</h3>
                            <div class="member-position">{{ $vicePresident->role }}</div>
                            <div class="social-links">
                                @if($vicePresident->facebook)
                                <a href="{{ $vicePresident->facebook }}" class="social-link facebook" title="Facebook" aria-label="Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                @endif
                                @if($vicePresident->instagram)
                                <a href="{{ $vicePresident->instagram }}" class="social-link instagram" title="Instagram" aria-label="Instagram">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                @endif
                                @if($vicePresident->linkedin)
                                <a href="{{ $vicePresident->linkedin }}" class="social-link linkedin" title="LinkedIn" aria-label="LinkedIn">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- OTHER OFFICERS --}}
    @if($treasurer || $generalSecretary || $jointGeneralSecretary)
    <section class="section-wrapper" style="padding-top: 0;">
        <div class="container">
            <div class="section-header">
                <div class="section-label">Our Leadership Team</div>
                <h2 class="section-title">Core Officers</h2>
                <p class="section-description">
                    Experienced professionals dedicated to member success and organizational excellence
                </p>
            </div>

            <div class="row justify-content-center">
                @if($treasurer)
                <div class="col-lg-4 col-md-6">
                    <div class="member-card" 
                         data-member-id="{{ $treasurer->id }}" 
                         data-member-type="admin"
                         data-timeperiod="{{ $treasurer->timeperiod ?? $timePeriod }}">
                        <div class="card-actions">
                            <button class="card-action-btn btn-edit" onclick="editMember({{ $treasurer->id }})" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="card-action-btn btn-delete" onclick="deleteMember({{ $treasurer->id }}, 'treasurer')" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        <div class="card-image-container">
                            <img src="{{ asset($treasurer->image ?? 'images/default-avatar.png') }}" class="card-image" alt="{{ $treasurer->name }}">
                            <div class="role-badge">Treasurer</div>
                        </div>
                        <div class="card-content">
                            <h3 class="member-name">{{ $treasurer->name }}</h3>
                            <div class="member-position">{{ $treasurer->role }}</div>
                            <div class="social-links">
                                @if($treasurer->facebook)
                                <a href="{{ $treasurer->facebook }}" class="social-link facebook" title="Facebook" aria-label="Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                @endif
                                @if($treasurer->instagram)
                                <a href="{{ $treasurer->instagram }}" class="social-link instagram" title="Instagram" aria-label="Instagram">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                @endif
                                @if($treasurer->linkedin)
                                <a href="{{ $treasurer->linkedin }}" class="social-link linkedin" title="LinkedIn" aria-label="LinkedIn">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @if($generalSecretary)
                <div class="col-lg-4 col-md-6">
                    <div class="member-card" 
                         data-member-id="{{ $generalSecretary->id }}" 
                         data-member-type="admin"
                         data-timeperiod="{{ $generalSecretary->timeperiod ?? $timePeriod }}">
                        <div class="card-actions">
                            <button class="card-action-btn btn-edit" onclick="editMember({{ $generalSecretary->id }})" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="card-action-btn btn-delete" onclick="deleteMember({{ $generalSecretary->id }}, 'general-secretary')" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        <div class="card-image-container">
                            <img src="{{ asset($generalSecretary->image ?? 'images/default-avatar.png') }}" class="card-image" alt="{{ $generalSecretary->name }}">
                            <div class="role-badge">General Secretary</div>
                        </div>
                        <div class="card-content">
                            <h3 class="member-name">{{ $generalSecretary->name }}</h3>
                            <div class="member-position">{{ $generalSecretary->role }}</div>
                            <div class="social-links">
                                @if($generalSecretary->facebook)
                                <a href="{{ $generalSecretary->facebook }}" class="social-link facebook" title="Facebook" aria-label="Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                @endif
                                @if($generalSecretary->instagram)
                                <a href="{{ $generalSecretary->instagram }}" class="social-link instagram" title="Instagram" aria-label="Instagram">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                @endif
                                @if($generalSecretary->linkedin)
                                <a href="{{ $generalSecretary->linkedin }}" class="social-link linkedin" title="LinkedIn" aria-label="LinkedIn">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @if($jointGeneralSecretary)
                <div class="col-lg-4 col-md-6">
                    <div class="member-card" 
                         data-member-id="{{ $jointGeneralSecretary->id }}" 
                         data-member-type="admin"
                         data-timeperiod="{{ $jointGeneralSecretary->timeperiod ?? $timePeriod }}">
                        <div class="card-actions">
                            <button class="card-action-btn btn-edit" onclick="editMember({{ $jointGeneralSecretary->id }})" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="card-action-btn btn-delete" onclick="deleteMember({{ $jointGeneralSecretary->id }}, 'joint-secretary')" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        <div class="card-image-container">
                            <img src="{{ asset($jointGeneralSecretary->image ?? 'images/default-avatar.png') }}" class="card-image" alt="{{ $jointGeneralSecretary->name }}">
                            <div class="role-badge">Joint Secretary</div>
                        </div>
                        <div class="card-content">
                            <h3 class="member-name">{{ $jointGeneralSecretary->name }}</h3>
                            <div class="member-position">{{ $jointGeneralSecretary->role }}</div>
                            <div class="social-links">
                                @if($jointGeneralSecretary->facebook)
                                <a href="{{ $jointGeneralSecretary->facebook }}" class="social-link facebook" title="Facebook" aria-label="Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                @endif
                                @if($jointGeneralSecretary->instagram)
                                <a href="{{ $jointGeneralSecretary->instagram }}" class="social-link instagram" title="Instagram" aria-label="Instagram">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                @endif
                                @if($jointGeneralSecretary->linkedin)
                                <a href="{{ $jointGeneralSecretary->linkedin }}" class="social-link linkedin" title="LinkedIn" aria-label="LinkedIn">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>
    @endif

    {{-- ORGANIZING WING --}}
    @if($OrganizingWingLeader || ($OrganizingWingMember && $OrganizingWingMember->count() > 0))
    <section class="section-wrapper" style="padding-top: 0;">
        <div class="container">
            <div class="wing-section">
                <div class="wing-header">
                    <h2 class="wing-name">Organizing Wing</h2>
                    <div class="wing-divider"></div>
                </div>

                @if($OrganizingWingLeader)
                <div class="leader-container">
                    <div class="leader-label">Team Leader</div>
                    <div class="leader-card member-card visible" 
                         data-member-id="{{ $OrganizingWingLeader->id }}" 
                         data-member-type="wing"
                         data-timeperiod="{{ $OrganizingWingLeader->timeperiod ?? $timePeriod }}">
                        <div class="card-actions">
                            <button class="card-action-btn btn-edit" onclick="editMember({{ $OrganizingWingLeader->id }})" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="card-action-btn btn-delete" onclick="deleteMember({{ $OrganizingWingLeader->id }}, 'wing-leader')" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        <div class="card-image-container">
                            <img src="{{ asset($OrganizingWingLeader->image ?? 'images/default-avatar.png') }}" class="card-image" alt="{{ $OrganizingWingLeader->name }}">
                            <div class="role-badge leader-badge">Team Leader</div>
                        </div>
                        <div class="card-content">
                            <h3 class="member-name">{{ $OrganizingWingLeader->name }}</h3>
                            <div class="member-position">{{ $OrganizingWingLeader->role }}</div>
                            <div class="social-links">
                                @if($OrganizingWingLeader->facebook)
                                <a href="{{ $OrganizingWingLeader->facebook }}" class="social-link facebook" title="Facebook" aria-label="Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                @endif
                                @if($OrganizingWingLeader->instagram)
                                <a href="{{ $OrganizingWingLeader->instagram }}" class="social-link instagram" title="Instagram" aria-label="Instagram">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                @endif
                                @if($OrganizingWingLeader->linkedin)
                                <a href="{{ $OrganizingWingLeader->linkedin }}" class="social-link linkedin" title="LinkedIn" aria-label="LinkedIn">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @if($OrganizingWingMember && $OrganizingWingMember->count() > 0)
                <div class="members-container">
                    <div class="members-label">Team Members</div>
                    <div class="row justify-content-center">
                        @foreach($OrganizingWingMember as $index => $member)
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="member-card" 
                                 data-member-id="{{ $member->id }}" 
                                 data-member-type="wing"
                                 data-timeperiod="{{ $member->timeperiod ?? $timePeriod }}">
                                <div class="card-actions">
                                    <button class="card-action-btn btn-edit" onclick="editMember({{ $member->id }})" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="card-action-btn btn-delete" onclick="deleteMember({{ $member->id }}, 'wing-member')" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                <div class="card-image-container">
                                    <img src="{{ asset($member->image ?? 'images/default-avatar.png') }}" class="card-image" alt="{{ $member->name }}">
                                    <div class="role-badge">Member</div>
                                </div>
                                <div class="card-content">
                                    <h3 class="member-name">{{ $member->name }}</h3>
                                    <div class="member-position">{{ $member->role }}</div>
                                    <div class="social-links">
                                        @if($member->facebook)
                                        <a href="{{ $member->facebook }}" class="social-link facebook" title="Facebook" aria-label="Facebook">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                        @endif
                                        @if($member->instagram)
                                        <a href="{{ $member->instagram }}" class="social-link instagram" title="Instagram" aria-label="Instagram">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                        @endif
                                        @if($member->linkedin)
                                        <a href="{{ $member->linkedin }}" class="social-link linkedin" title="LinkedIn" aria-label="LinkedIn">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>
    @endif


    {{-- ============================================================ --}}
{{-- PR WING --}}
{{-- ============================================================ --}}
@if($PRWingLeader || ($PRWingMember && $PRWingMember->count() > 0))
<section class="section-wrapper" style="padding-top: 0;">
    <div class="container">
        <div class="wing-section">
            <div class="wing-header">
                <h2 class="wing-name">Public Relationship Wing</h2>
                <div class="wing-divider"></div>
            </div>

            @if($PRWingLeader)
            <div class="leader-container">
                <div class="leader-label">Team Leader</div>
                <div class="leader-card member-card visible"
                     data-member-id="{{ $PRWingLeader->id }}"
                     data-member-type="wing"
                     data-timeperiod="{{ $PRWingLeader->timeperiod ?? $timePeriod }}">
                    <div class="card-actions">
                        <button class="card-action-btn btn-edit" onclick="editMember({{ $PRWingLeader->id }})" title="Edit"><i class="fas fa-edit"></i></button>
                        <button class="card-action-btn btn-delete" onclick="deleteMember({{ $PRWingLeader->id }}, 'wing-leader')" title="Delete"><i class="fas fa-trash"></i></button>
                    </div>
                    <div class="card-image-container">
                        <img src="{{ asset($PRWingLeader->image ?? 'images/default-avatar.png') }}" class="card-image" alt="{{ $PRWingLeader->name }}">
                        <div class="role-badge leader-badge">Team Leader</div>
                    </div>
                    <div class="card-content">
                        <h3 class="member-name">{{ $PRWingLeader->name }}</h3>
                        <div class="member-position">{{ $PRWingLeader->role }}</div>
                        <div class="social-links">
                            @if($PRWingLeader->facebook)<a href="{{ $PRWingLeader->facebook }}" class="social-link facebook" title="Facebook" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>@endif
                            @if($PRWingLeader->instagram)<a href="{{ $PRWingLeader->instagram }}" class="social-link instagram" title="Instagram" aria-label="Instagram"><i class="fab fa-instagram"></i></a>@endif
                            @if($PRWingLeader->linkedin)<a href="{{ $PRWingLeader->linkedin }}" class="social-link linkedin" title="LinkedIn" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>@endif
                        </div>
                    </div>
                </div>
            </div>
            @endif

            @if($PRWingMember && $PRWingMember->count() > 0)
            <div class="members-container">
                <div class="members-label">Team Members</div>
                <div class="row justify-content-center">
                    @foreach($PRWingMember as $member)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="member-card"
                             data-member-id="{{ $member->id }}"
                             data-member-type="wing"
                             data-timeperiod="{{ $member->timeperiod ?? $timePeriod }}">
                            <div class="card-actions">
                                <button class="card-action-btn btn-edit" onclick="editMember({{ $member->id }})" title="Edit"><i class="fas fa-edit"></i></button>
                                <button class="card-action-btn btn-delete" onclick="deleteMember({{ $member->id }}, 'wing-member')" title="Delete"><i class="fas fa-trash"></i></button>
                            </div>
                            <div class="card-image-container">
                                <img src="{{ asset($member->image ?? 'images/default-avatar.png') }}" class="card-image" alt="{{ $member->name }}">
                                <div class="role-badge">Member</div>
                            </div>
                            <div class="card-content">
                                <h3 class="member-name">{{ $member->name }}</h3>
                                <div class="member-position">{{ $member->role }}</div>
                                <div class="social-links">
                                    @if($member->facebook)<a href="{{ $member->facebook }}" class="social-link facebook" title="Facebook" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>@endif
                                    @if($member->instagram)<a href="{{ $member->instagram }}" class="social-link instagram" title="Instagram" aria-label="Instagram"><i class="fab fa-instagram"></i></a>@endif
                                    @if($member->linkedin)<a href="{{ $member->linkedin }}" class="social-link linkedin" title="LinkedIn" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>@endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
@endif


{{-- ============================================================ --}}
{{-- IT WING --}}
{{-- ============================================================ --}}
@if($ITWingLeader || ($ITWingMember && $ITWingMember->count() > 0))
<section class="section-wrapper" style="padding-top: 0;">
    <div class="container">
        <div class="wing-section">
            <div class="wing-header">
                <h2 class="wing-name">IT Wing</h2>
                <div class="wing-divider"></div>
            </div>

            @if($ITWingLeader)
            <div class="leader-container">
                <div class="leader-label">Team Leader</div>
                <div class="leader-card member-card visible"
                     data-member-id="{{ $ITWingLeader->id }}"
                     data-member-type="wing"
                     data-timeperiod="{{ $ITWingLeader->timeperiod ?? $timePeriod }}">
                    <div class="card-actions">
                        <button class="card-action-btn btn-edit" onclick="editMember({{ $ITWingLeader->id }})" title="Edit"><i class="fas fa-edit"></i></button>
                        <button class="card-action-btn btn-delete" onclick="deleteMember({{ $ITWingLeader->id }}, 'wing-leader')" title="Delete"><i class="fas fa-trash"></i></button>
                    </div>
                    <div class="card-image-container">
                        <img src="{{ asset($ITWingLeader->image ?? 'images/default-avatar.png') }}" class="card-image" alt="{{ $ITWingLeader->name }}">
                        <div class="role-badge leader-badge">Team Leader</div>
                    </div>
                    <div class="card-content">
                        <h3 class="member-name">{{ $ITWingLeader->name }}</h3>
                        <div class="member-position">{{ $ITWingLeader->role }}</div>
                        <div class="social-links">
                            @if($ITWingLeader->facebook)<a href="{{ $ITWingLeader->facebook }}" class="social-link facebook" title="Facebook" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>@endif
                            @if($ITWingLeader->instagram)<a href="{{ $ITWingLeader->instagram }}" class="social-link instagram" title="Instagram" aria-label="Instagram"><i class="fab fa-instagram"></i></a>@endif
                            @if($ITWingLeader->linkedin)<a href="{{ $ITWingLeader->linkedin }}" class="social-link linkedin" title="LinkedIn" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>@endif
                        </div>
                    </div>
                </div>
            </div>
            @endif

            @if($ITWingMember && $ITWingMember->count() > 0)
            <div class="members-container">
                <div class="members-label">Team Members</div>
                <div class="row justify-content-center">
                    @foreach($ITWingMember as $member)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="member-card"
                             data-member-id="{{ $member->id }}"
                             data-member-type="wing"
                             data-timeperiod="{{ $member->timeperiod ?? $timePeriod }}">
                            <div class="card-actions">
                                <button class="card-action-btn btn-edit" onclick="editMember({{ $member->id }})" title="Edit"><i class="fas fa-edit"></i></button>
                                <button class="card-action-btn btn-delete" onclick="deleteMember({{ $member->id }}, 'wing-member')" title="Delete"><i class="fas fa-trash"></i></button>
                            </div>
                            <div class="card-image-container">
                                <img src="{{ asset($member->image ?? 'images/default-avatar.png') }}" class="card-image" alt="{{ $member->name }}">
                                <div class="role-badge">Member</div>
                            </div>
                            <div class="card-content">
                                <h3 class="member-name">{{ $member->name }}</h3>
                                <div class="member-position">{{ $member->role }}</div>
                                <div class="social-links">
                                    @if($member->facebook)<a href="{{ $member->facebook }}" class="social-link facebook" title="Facebook" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>@endif
                                    @if($member->instagram)<a href="{{ $member->instagram }}" class="social-link instagram" title="Instagram" aria-label="Instagram"><i class="fab fa-instagram"></i></a>@endif
                                    @if($member->linkedin)<a href="{{ $member->linkedin }}" class="social-link linkedin" title="LinkedIn" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>@endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
@endif


{{-- ============================================================ --}}
{{-- R&D WING --}}
{{-- ============================================================ --}}
@if($RDWingLeader || ($RDWingMember && $RDWingMember->count() > 0))
<section class="section-wrapper" style="padding-top: 0;">
    <div class="container">
        <div class="wing-section">
            <div class="wing-header">
                <h2 class="wing-name">Research & Development Wing</h2>
                <div class="wing-divider"></div>
            </div>

            @if($RDWingLeader)
            <div class="leader-container">
                <div class="leader-label">Team Leader</div>
                <div class="leader-card member-card visible"
                     data-member-id="{{ $RDWingLeader->id }}"
                     data-member-type="wing"
                     data-timeperiod="{{ $RDWingLeader->timeperiod ?? $timePeriod }}">
                    <div class="card-actions">
                        <button class="card-action-btn btn-edit" onclick="editMember({{ $RDWingLeader->id }})" title="Edit"><i class="fas fa-edit"></i></button>
                        <button class="card-action-btn btn-delete" onclick="deleteMember({{ $RDWingLeader->id }}, 'wing-leader')" title="Delete"><i class="fas fa-trash"></i></button>
                    </div>
                    <div class="card-image-container">
                        <img src="{{ asset($RDWingLeader->image ?? 'images/default-avatar.png') }}" class="card-image" alt="{{ $RDWingLeader->name }}">
                        <div class="role-badge leader-badge">Team Leader</div>
                    </div>
                    <div class="card-content">
                        <h3 class="member-name">{{ $RDWingLeader->name }}</h3>
                        <div class="member-position">{{ $RDWingLeader->role }}</div>
                        <div class="social-links">
                            @if($RDWingLeader->facebook)<a href="{{ $RDWingLeader->facebook }}" class="social-link facebook" title="Facebook" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>@endif
                            @if($RDWingLeader->instagram)<a href="{{ $RDWingLeader->instagram }}" class="social-link instagram" title="Instagram" aria-label="Instagram"><i class="fab fa-instagram"></i></a>@endif
                            @if($RDWingLeader->linkedin)<a href="{{ $RDWingLeader->linkedin }}" class="social-link linkedin" title="LinkedIn" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>@endif
                        </div>
                    </div>
                </div>
            </div>
            @endif

            @if($RDWingMember && $RDWingMember->count() > 0)
            <div class="members-container">
                <div class="members-label">Team Members</div>
                <div class="row justify-content-center">
                    @foreach($RDWingMember as $member)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="member-card"
                             data-member-id="{{ $member->id }}"
                             data-member-type="wing"
                             data-timeperiod="{{ $member->timeperiod ?? $timePeriod }}">
                            <div class="card-actions">
                                <button class="card-action-btn btn-edit" onclick="editMember({{ $member->id }})" title="Edit"><i class="fas fa-edit"></i></button>
                                <button class="card-action-btn btn-delete" onclick="deleteMember({{ $member->id }}, 'wing-member')" title="Delete"><i class="fas fa-trash"></i></button>
                            </div>
                            <div class="card-image-container">
                                <img src="{{ asset($member->image ?? 'images/default-avatar.png') }}" class="card-image" alt="{{ $member->name }}">
                                <div class="role-badge">Member</div>
                            </div>
                            <div class="card-content">
                                <h3 class="member-name">{{ $member->name }}</h3>
                                <div class="member-position">{{ $member->role }}</div>
                                <div class="social-links">
                                    @if($member->facebook)<a href="{{ $member->facebook }}" class="social-link facebook" title="Facebook" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>@endif
                                    @if($member->instagram)<a href="{{ $member->instagram }}" class="social-link instagram" title="Instagram" aria-label="Instagram"><i class="fab fa-instagram"></i></a>@endif
                                    @if($member->linkedin)<a href="{{ $member->linkedin }}" class="social-link linkedin" title="LinkedIn" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>@endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
@endif


{{-- ============================================================ --}}
{{-- SPORTS & ACTIVITIES WING --}}
{{-- ============================================================ --}}
@if($SAWingLeader || ($SAWingMember && $SAWingMember->count() > 0))
<section class="section-wrapper" style="padding-top: 0;">
    <div class="container">
        <div class="wing-section">
            <div class="wing-header">
                <h2 class="wing-name">Sports & Activities Wing</h2>
                <div class="wing-divider"></div>
            </div>

            @if($SAWingLeader)
            <div class="leader-container">
                <div class="leader-label">Team Leader</div>
                <div class="leader-card member-card visible"
                     data-member-id="{{ $SAWingLeader->id }}"
                     data-member-type="wing"
                     data-timeperiod="{{ $SAWingLeader->timeperiod ?? $timePeriod }}">
                    <div class="card-actions">
                        <button class="card-action-btn btn-edit" onclick="editMember({{ $SAWingLeader->id }})" title="Edit"><i class="fas fa-edit"></i></button>
                        <button class="card-action-btn btn-delete" onclick="deleteMember({{ $SAWingLeader->id }}, 'wing-leader')" title="Delete"><i class="fas fa-trash"></i></button>
                    </div>
                    <div class="card-image-container">
                        <img src="{{ asset($SAWingLeader->image ?? 'images/default-avatar.png') }}" class="card-image" alt="{{ $SAWingLeader->name }}">
                        <div class="role-badge leader-badge">Team Leader</div>
                    </div>
                    <div class="card-content">
                        <h3 class="member-name">{{ $SAWingLeader->name }}</h3>
                        <div class="member-position">{{ $SAWingLeader->role }}</div>
                        <div class="social-links">
                            @if($SAWingLeader->facebook)<a href="{{ $SAWingLeader->facebook }}" class="social-link facebook" title="Facebook" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>@endif
                            @if($SAWingLeader->instagram)<a href="{{ $SAWingLeader->instagram }}" class="social-link instagram" title="Instagram" aria-label="Instagram"><i class="fab fa-instagram"></i></a>@endif
                            @if($SAWingLeader->linkedin)<a href="{{ $SAWingLeader->linkedin }}" class="social-link linkedin" title="LinkedIn" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>@endif
                        </div>
                    </div>
                </div>
            </div>
            @endif

            @if($SAWingMember && $SAWingMember->count() > 0)
            <div class="members-container">
                <div class="members-label">Team Members</div>
                <div class="row justify-content-center">
                    @foreach($SAWingMember as $member)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="member-card"
                             data-member-id="{{ $member->id }}"
                             data-member-type="wing"
                             data-timeperiod="{{ $member->timeperiod ?? $timePeriod }}">
                            <div class="card-actions">
                                <button class="card-action-btn btn-edit" onclick="editMember({{ $member->id }})" title="Edit"><i class="fas fa-edit"></i></button>
                                <button class="card-action-btn btn-delete" onclick="deleteMember({{ $member->id }}, 'wing-member')" title="Delete"><i class="fas fa-trash"></i></button>
                            </div>
                            <div class="card-image-container">
                                <img src="{{ asset($member->image ?? 'images/default-avatar.png') }}" class="card-image" alt="{{ $member->name }}">
                                <div class="role-badge">Member</div>
                            </div>
                            <div class="card-content">
                                <h3 class="member-name">{{ $member->name }}</h3>
                                <div class="member-position">{{ $member->role }}</div>
                                <div class="social-links">
                                    @if($member->facebook)<a href="{{ $member->facebook }}" class="social-link facebook" title="Facebook" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>@endif
                                    @if($member->instagram)<a href="{{ $member->instagram }}" class="social-link instagram" title="Instagram" aria-label="Instagram"><i class="fab fa-instagram"></i></a>@endif
                                    @if($member->linkedin)<a href="{{ $member->linkedin }}" class="social-link linkedin" title="LinkedIn" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>@endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
@endif


{{-- ============================================================ --}}
{{-- MEDIA & OUTREACH WING --}}
{{-- ============================================================ --}}
@if($MOWingLeader || ($MOWingMember && $MOWingMember->count() > 0))
<section class="section-wrapper" style="padding-top: 0;">
    <div class="container">
        <div class="wing-section">
            <div class="wing-header">
                <h2 class="wing-name">Media & Outreach Wing</h2>
                <div class="wing-divider"></div>
            </div>

            @if($MOWingLeader)
            <div class="leader-container">
                <div class="leader-label">Team Leader</div>
                <div class="leader-card member-card visible"
                     data-member-id="{{ $MOWingLeader->id }}"
                     data-member-type="wing"
                     data-timeperiod="{{ $MOWingLeader->timeperiod ?? $timePeriod }}">
                    <div class="card-actions">
                        <button class="card-action-btn btn-edit" onclick="editMember({{ $MOWingLeader->id }})" title="Edit"><i class="fas fa-edit"></i></button>
                        <button class="card-action-btn btn-delete" onclick="deleteMember({{ $MOWingLeader->id }}, 'wing-leader')" title="Delete"><i class="fas fa-trash"></i></button>
                    </div>
                    <div class="card-image-container">
                        <img src="{{ asset($MOWingLeader->image ?? 'images/default-avatar.png') }}" class="card-image" alt="{{ $MOWingLeader->name }}">
                        <div class="role-badge leader-badge">Team Leader</div>
                    </div>
                    <div class="card-content">
                        <h3 class="member-name">{{ $MOWingLeader->name }}</h3>
                        <div class="member-position">{{ $MOWingLeader->role }}</div>
                        <div class="social-links">
                            @if($MOWingLeader->facebook)<a href="{{ $MOWingLeader->facebook }}" class="social-link facebook" title="Facebook" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>@endif
                            @if($MOWingLeader->instagram)<a href="{{ $MOWingLeader->instagram }}" class="social-link instagram" title="Instagram" aria-label="Instagram"><i class="fab fa-instagram"></i></a>@endif
                            @if($MOWingLeader->linkedin)<a href="{{ $MOWingLeader->linkedin }}" class="social-link linkedin" title="LinkedIn" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>@endif
                        </div>
                    </div>
                </div>
            </div>
            @endif

            @if($MOWingMember && $MOWingMember->count() > 0)
            <div class="members-container">
                <div class="members-label">Team Members</div>
                <div class="row justify-content-center">
                    @foreach($MOWingMember as $member)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="member-card"
                             data-member-id="{{ $member->id }}"
                             data-member-type="wing"
                             data-timeperiod="{{ $member->timeperiod ?? $timePeriod }}">
                            <div class="card-actions">
                                <button class="card-action-btn btn-edit" onclick="editMember({{ $member->id }})" title="Edit"><i class="fas fa-edit"></i></button>
                                <button class="card-action-btn btn-delete" onclick="deleteMember({{ $member->id }}, 'wing-member')" title="Delete"><i class="fas fa-trash"></i></button>
                            </div>
                            <div class="card-image-container">
                                <img src="{{ asset($member->image ?? 'images/default-avatar.png') }}" class="card-image" alt="{{ $member->name }}">
                                <div class="role-badge">Member</div>
                            </div>
                            <div class="card-content">
                                <h3 class="member-name">{{ $member->name }}</h3>
                                <div class="member-position">{{ $member->role }}</div>
                                <div class="social-links">
                                    @if($member->facebook)<a href="{{ $member->facebook }}" class="social-link facebook" title="Facebook" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>@endif
                                    @if($member->instagram)<a href="{{ $member->instagram }}" class="social-link instagram" title="Instagram" aria-label="Instagram"><i class="fab fa-instagram"></i></a>@endif
                                    @if($member->linkedin)<a href="{{ $member->linkedin }}" class="social-link linkedin" title="LinkedIn" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>@endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
@endif


{{-- ============================================================ --}}
{{-- EDITORIAL WING --}}
{{-- ============================================================ --}}
@if($EditingWingLeader || ($EditingWingMember && $EditingWingMember->count() > 0))
<section class="section-wrapper" style="padding-top: 0;">
    <div class="container">
        <div class="wing-section">
            <div class="wing-header">
                <h2 class="wing-name">Editorial Wing</h2>
                <div class="wing-divider"></div>
            </div>

            @if($EditingWingLeader)
            <div class="leader-container">
                <div class="leader-label">Team Leader</div>
                <div class="leader-card member-card visible"
                     data-member-id="{{ $EditingWingLeader->id }}"
                     data-member-type="wing"
                     data-timeperiod="{{ $EditingWingLeader->timeperiod ?? $timePeriod }}">
                    <div class="card-actions">
                        <button class="card-action-btn btn-edit" onclick="editMember({{ $EditingWingLeader->id }})" title="Edit"><i class="fas fa-edit"></i></button>
                        <button class="card-action-btn btn-delete" onclick="deleteMember({{ $EditingWingLeader->id }}, 'wing-leader')" title="Delete"><i class="fas fa-trash"></i></button>
                    </div>
                    <div class="card-image-container">
                        <img src="{{ asset($EditingWingLeader->image ?? 'images/default-avatar.png') }}" class="card-image" alt="{{ $EditingWingLeader->name }}">
                        <div class="role-badge leader-badge">Team Leader</div>
                    </div>
                    <div class="card-content">
                        <h3 class="member-name">{{ $EditingWingLeader->name }}</h3>
                        <div class="member-position">{{ $EditingWingLeader->role }}</div>
                        <div class="social-links">
                            @if($EditingWingLeader->facebook)<a href="{{ $EditingWingLeader->facebook }}" class="social-link facebook" title="Facebook" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>@endif
                            @if($EditingWingLeader->instagram)<a href="{{ $EditingWingLeader->instagram }}" class="social-link instagram" title="Instagram" aria-label="Instagram"><i class="fab fa-instagram"></i></a>@endif
                            @if($EditingWingLeader->linkedin)<a href="{{ $EditingWingLeader->linkedin }}" class="social-link linkedin" title="LinkedIn" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>@endif
                        </div>
                    </div>
                </div>
            </div>
            @endif

            @if($EditingWingMember && $EditingWingMember->count() > 0)
            <div class="members-container">
                <div class="members-label">Team Members</div>
                <div class="row justify-content-center">
                    @foreach($EditingWingMember as $member)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="member-card"
                             data-member-id="{{ $member->id }}"
                             data-member-type="wing"
                             data-timeperiod="{{ $member->timeperiod ?? $timePeriod }}">
                            <div class="card-actions">
                                <button class="card-action-btn btn-edit" onclick="editMember({{ $member->id }})" title="Edit"><i class="fas fa-edit"></i></button>
                                <button class="card-action-btn btn-delete" onclick="deleteMember({{ $member->id }}, 'wing-member')" title="Delete"><i class="fas fa-trash"></i></button>
                            </div>
                            <div class="card-image-container">
                                <img src="{{ asset($member->image ?? 'images/default-avatar.png') }}" class="card-image" alt="{{ $member->name }}">
                                <div class="role-badge">Member</div>
                            </div>
                            <div class="card-content">
                                <h3 class="member-name">{{ $member->name }}</h3>
                                <div class="member-position">{{ $member->role }}</div>
                                <div class="social-links">
                                    @if($member->facebook)<a href="{{ $member->facebook }}" class="social-link facebook" title="Facebook" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>@endif
                                    @if($member->instagram)<a href="{{ $member->instagram }}" class="social-link instagram" title="Instagram" aria-label="Instagram"><i class="fab fa-instagram"></i></a>@endif
                                    @if($member->linkedin)<a href="{{ $member->linkedin }}" class="social-link linkedin" title="LinkedIn" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>@endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
@endif
    <!-- Action Buttons -->
    <div class="action-buttons">
        <button class="action-btn scroll-top" id="scrollTopBtn" title="Back to Top" aria-label="Scroll to top">
            <i class="fas fa-arrow-up"></i>
        </button>
        <button class="action-btn primary" onclick="window.print()" title="Print Panel" aria-label="Print page">
            <i class="fas fa-print"></i>
        </button>
    </div>

    <!-- Edit Member Modal -->
    <div class="modal fade" id="editMemberModal" tabindex="-1" aria-labelledby="editMemberModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-navy) 0%, var(--secondary-navy) 100%); color: white;">
                    <h5 class="modal-title" id="editMemberModalLabel">
                        <i class="fas fa-user-edit me-2"></i>Edit Member Details
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editMemberForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body" style="padding: 30px;">
                        <input type="hidden" id="edit_member_id" name="member_id">
                        
                        <!-- Image Preview Section -->
                        <div class="text-center mb-4">
                            <div class="position-relative d-inline-block">
                                <img id="edit_member_image_preview" src="" alt="Member Image" 
                                     style="width: 150px; height: 150px; object-fit: cover; border-radius: 12px; border: 3px solid var(--accent-gold); box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                                <label for="edit_member_image" class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle" 
                                       style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.2);">
                                    <i class="fas fa-camera"></i>
                                </label>
                            </div>
                        </div>

                        <!-- Image Upload -->
                        <div class="mb-4">
                            <label for="edit_member_image" class="form-label fw-semibold">
                                <i class="fas fa-image me-2 text-primary"></i>Profile Image
                            </label>
                            <input type="file" class="form-control" id="edit_member_image" name="image" accept="image/*">
                            <small class="text-muted">Accepted formats: JPG, PNG, GIF (Max: 2MB)</small>
                        </div>

                        <!-- Name -->
                        <div class="mb-4">
                            <label for="edit_member_name" class="form-label fw-semibold">
                                <i class="fas fa-user me-2 text-primary"></i>Full Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="edit_member_name" name="name" required 
                                   placeholder="Enter full name" style="padding: 12px;">
                        </div>

                        <!-- Role - Auto-populated -->
                        <div class="mb-4">
                            <label for="edit_member_role" class="form-label fw-semibold">
                                <i class="fas fa-briefcase me-2 text-primary"></i>Role/Position
                            </label>
                            <input type="text" class="form-control" id="edit_member_role" name="role" 
                                   placeholder="e.g., President, Team Leader" style="padding: 12px;">
                        </div>

                        <!-- Time Period - Auto-populated -->
                        <div class="mb-4">
                            <label for="edit_member_timeperiod" class="form-label fw-semibold">
                                <i class="fas fa-calendar-alt me-2 text-primary"></i>Time Period
                            </label>
                            <input type="text" class="form-control" id="edit_member_timeperiod" name="timeperiod" 
                                   placeholder="e.g., 2024-25" style="padding: 12px;">
                        </div>

                        <!-- Social Links Section -->
                        <div class="border-top pt-4 mt-4">
                            <h6 class="mb-3 fw-semibold text-primary">
                                <i class="fas fa-share-alt me-2"></i>Social Media Links
                            </h6>
                            
                            <!-- Facebook -->
                            <div class="mb-3">
                                <label for="edit_member_facebook" class="form-label">
                                    <i class="fab fa-facebook text-primary me-2"></i>Facebook
                                </label>
                                <input type="url" class="form-control" id="edit_member_facebook" name="facebook" 
                                       placeholder="https://facebook.com/username" style="padding: 12px;">
                            </div>

                            <!-- Instagram -->
                            <div class="mb-3">
                                <label for="edit_member_instagram" class="form-label">
                                    <i class="fab fa-instagram text-danger me-2"></i>Instagram
                                </label>
                                <input type="url" class="form-control" id="edit_member_instagram" name="instagram" 
                                       placeholder="https://instagram.com/username" style="padding: 12px;">
                            </div>

                            <!-- LinkedIn -->
                            <div class="mb-3">
                                <label for="edit_member_linkedin" class="form-label">
                                    <i class="fab fa-linkedin text-info me-2"></i>LinkedIn
                                </label>
                                <input type="url" class="form-control" id="edit_member_linkedin" name="linkedin" 
                                       placeholder="https://linkedin.com/in/username" style="padding: 12px;">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="background-color: #f8f9fa; padding: 20px;">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="padding: 10px 25px;">
                            <i class="fas fa-times me-2"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-primary" style="background: var(--accent-gold); border: none; padding: 10px 25px;">
                            <i class="fas fa-save me-2"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Get time period from body data attribute
        const timePeriod = document.body.getAttribute('data-time-period') || 'current';

        // Page Loader
        window.addEventListener('load', function() {
            setTimeout(() => {
                document.getElementById('pageLoader').classList.add('hidden');
            }, 1200);
        });

        // Smooth Scroll Animation Observer
        const observerOptions = {
            threshold: 0.2,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.classList.add('visible');
                    }, index * 100);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.member-card:not(.visible)').forEach(card => {
            observer.observe(card);
        });

        // Navbar Scroll Effect
        const navbar = document.getElementById('mainNavbar');

        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;

            if (currentScroll > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }

            // Scroll to top button
            const scrollTopBtn = document.getElementById('scrollTopBtn');
            if (currentScroll > 500) {
                scrollTopBtn.classList.add('visible');
            } else {
                scrollTopBtn.classList.remove('visible');
            }
        });

        // Scroll to Top
        document.getElementById('scrollTopBtn').addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Smooth Internal Links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const offsetTop = target.offsetTop - 80;
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Enhanced Card Interactions
        document.querySelectorAll('.member-card, .leader-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.zIndex = '10';
            });

            card.addEventListener('mouseleave', function() {
                this.style.zIndex = '1';
            });
        });

        // Print Event Listener
        window.addEventListener('beforeprint', () => {
            document.querySelectorAll('.member-card').forEach(card => {
                card.classList.add('visible');
            });
        });

        // Edit Member Function - UPDATED WITH AUTO-POPULATE for timeperiod
        function editMember(memberId) {
            // Find the member card
            const card = document.querySelector(`[data-member-id="${memberId}"]`);
            
            if (!card) {
                console.error('Member card not found');
                return;
            }
            
            // Extract member data from the card
            const name = card.querySelector('.member-name')?.textContent || '';
            const role = card.querySelector('.member-position')?.textContent || '';
            const image = card.querySelector('.card-image')?.src || '';
            const facebook = card.querySelector('.social-link.facebook')?.href || '';
            const instagram = card.querySelector('.social-link.instagram')?.href || '';
            const linkedin = card.querySelector('.social-link.linkedin')?.href || '';
            
            // Get timeperiod from data attribute if available, otherwise from timePeriod
            const timeperiodValue = card.getAttribute('data-timeperiod') || timePeriod;
            
            // Get member type from card's data attribute
            const memberType = card.getAttribute('data-member-type') || 'wing';
            
            // Populate modal fields
            document.getElementById('edit_member_id').value = memberId;
            document.getElementById('edit_member_name').value = name;
            document.getElementById('edit_member_role').value = role; // ✅ Auto-populated
            document.getElementById('edit_member_timeperiod').value = timeperiodValue; // ✅ Auto-populated
            document.getElementById('edit_member_image_preview').src = image;
            document.getElementById('edit_member_facebook').value = facebook;
            document.getElementById('edit_member_instagram').value = instagram;
            document.getElementById('edit_member_linkedin').value = linkedin;
            
            // Set form action URL based on member type
            // Admin members (President, VP, etc.) use /updateAdminPanel/{id}
            // Wing members use /update/{id}
            const form = document.getElementById('editMemberForm');
            if (memberType === 'admin') {
                form.action = `/updateAdminPanel/${memberId}`;
            } else {
                form.action = `/update/${memberId}`;
            }
            
            // Show the modal
            const modal = new bootstrap.Modal(document.getElementById('editMemberModal'));
            modal.show();
        }

        // Image Preview on File Select
        document.getElementById('edit_member_image')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.getElementById('edit_member_image_preview').src = event.target.result;
                };
                reader.readAsDataURL(file);
            }
        });

        // Form Submission - FIXED
        document.getElementById('editMemberForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const memberId = document.getElementById('edit_member_id').value;
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Saving...';
            
            // Submit form using fetch
            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Close modal
                    bootstrap.Modal.getInstance(document.getElementById('editMemberModal')).hide();
                    
                    // Show success message
                    alert('Member updated successfully!');
                    
                    // Reload page to show updated data
                    window.location.reload();
                } else {
                    alert('Error updating member: ' + (data.message || 'Unknown error'));
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while updating the member.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            });
        });

        // Delete Member Function
        function deleteMember(memberId, memberRole) {
            // Confirm deletion
            if (confirm('Are you sure you want to delete this member?')) {
                // Get the card element
                const card = document.querySelector(`[data-member-id="${memberId}"]`);
                
                // Add deletion animation
                if (card) {
                    card.style.opacity = '0';
                    card.style.transform = 'scale(0.8)';
                }
                
                // Determine which route to use based on member role
                let deleteUrl;
                
                // Check if it's a main admin panel member (President, VP, Treasurer, etc.)
                const adminRoles = ['president', 'vice-president', 'treasurer', 'general-secretary', 'joint-secretary'];
                
                if (adminRoles.includes(memberRole)) {
                    // Use deleteAdminPanel route for main officers
                    deleteUrl = `/deleteAdminPanel/${memberId}`;
                } else {
                    // Use deleteWingMember route for wing leaders and members
                    deleteUrl = `/deleteWingMember/${memberId}`;
                }
                
                // Create a form for DELETE request
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = deleteUrl;
                
                // Add CSRF token
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                if (csrfToken) {
                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = csrfToken.content;
                    form.appendChild(csrfInput);
                }
                
                // Add method spoofing for DELETE
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                form.appendChild(methodInput);
                
                // Submit the form
                document.body.appendChild(form);
                
                setTimeout(() => {
                    form.submit();
                }, 300);
            }
        }
    </script>
</body>

</html>