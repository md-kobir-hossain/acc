<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Gallery</title>
    <link rel="icon" type="image/png" href="{{ asset('images/acc-club.jpg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1a1a1a;
            --secondary-color: #2c3e50;
            --accent-color: #3498db;
            --text-primary: #2c3e50;
            --text-secondary: #7f8c8d;
            --background: #f8f9fa;
            --card-bg: #ffffff;
            --border-color: #e1e8ed;
            --shadow-sm: 0 2px 4px rgba(0, 0, 0, 0.04);
            --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 12px 24px rgba(0, 0, 0, 0.12);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--background);
            color: var(--text-primary);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Navbar Styles */
        .navbar {
            background: var(--card-bg);
            box-shadow: var(--shadow-md);
            border-bottom: 1px solid var(--border-color);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            transition: var(--transition);
        }

        .navbar.scrolled {
            box-shadow: var(--shadow-lg);
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
        }

        .navbar .container {
            margin: 0 auto;
            padding: 0 20px;
        }

        .navbar-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 0;
            max-width: 1400px;
            margin: 0 auto;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--text-primary);
            font-weight: 600;
            font-size: 18px;
            transition: var(--transition);
        }

        .navbar-brand:hover {
            color: var(--accent-color);
        }

        .navbar-brand img {
            width: 42px;
            height: 42px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid var(--border-color);
            transition: var(--transition);
        }

        .navbar-brand:hover img {
            border-color: var(--accent-color);
            transform: scale(1.05);
        }

        .page-indicator {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: #f8f9fa;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
        }

        .page-indicator i {
            color: var(--accent-color);
        }

        /* Header Section */
        .header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            padding: 80px 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
            margin-top: 74px;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="60" height="60" xmlns="http://www.w3.org/2000/svg"><rect width="1" height="1" fill="rgba(255,255,255,0.05)"/></svg>');
            opacity: 0.3;
        }

        .header-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .header h1 {
            font-size: 48px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 16px;
            letter-spacing: -0.5px;
        }

        .header p {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.85);
            font-weight: 400;
            max-width: 600px;
            margin: 0 auto;
        }

        .divider {
            width: 60px;
            height: 4px;
            background: var(--accent-color);
            margin: 20px auto;
            border-radius: 2px;
        }

        /* Container */
        .container {
            max-width: 1400px;
            margin: -40px auto 0;
            padding: 0 20px 80px;
            position: relative;
            z-index: 2;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            margin-top: 0;
        }

        /* Card Design */
        .card {
            background: var(--card-bg);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            border: 1px solid var(--border-color);
            opacity: 0;
            animation: fadeInUp 0.6s ease forwards;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
            border-color: var(--accent-color);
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

        .card:nth-child(1) { animation-delay: 0.05s; }
        .card:nth-child(2) { animation-delay: 0.1s; }
        .card:nth-child(3) { animation-delay: 0.15s; }
        .card:nth-child(4) { animation-delay: 0.2s; }
        .card:nth-child(5) { animation-delay: 0.25s; }
        .card:nth-child(6) { animation-delay: 0.3s; }

        /* Image Gallery */
        .image-gallery {
            position: relative;
            height: 320px;
            background: #f5f7fa;
            overflow: hidden;
        }

        .main-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s ease;
        }

        .card:hover .main-image {
            transform: scale(1.05);
        }

        /* Thumbnail Navigation */
        .thumbnail-nav {
            position: absolute;
            bottom: 16px;
            left: 16px;
            right: 16px;
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .thumbnail-wrapper {
            position: relative;
        }

        .thumbnail {
            width: 64px;
            height: 64px;
            border-radius: 8px;
            object-fit: cover;
            cursor: pointer;
            border: 3px solid rgba(255, 255, 255, 0.9);
            transition: var(--transition);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            opacity: 0.8;
        }

        .thumbnail:hover {
            opacity: 1;
            transform: translateY(-4px);
            border-color: #ffffff;
        }

        .thumbnail.active {
            opacity: 1;
            border-color: var(--accent-color);
            box-shadow: 0 4px 16px rgba(52, 152, 219, 0.4);
        }

        /* Card Content */
        .card-content {
            padding: 28px;
        }

        .card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .title {
            font-size: 20px;
            font-weight: 600;
            color: var(--text-primary);
            line-height: 1.4;
            margin-bottom: 12px;
            letter-spacing: -0.2px;
        }

        .meta-info {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .date-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--text-secondary);
            font-weight: 500;
            padding: 8px 14px;
            background: #f8f9fa;
            border-radius: 6px;
            border: 1px solid var(--border-color);
            width: fit-content;
        }

        .date-icon {
            width: 16px;
            height: 16px;
            color: var(--accent-color);
        }

        /* Image Counter */
        .image-counter {
            position: absolute;
            top: 16px;
            right: 16px;
            background: rgba(0, 0, 0, 0.75);
            backdrop-filter: blur(10px);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        /* Stats Bar */
        .stats-bar {
            display: flex;
            gap: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
            margin-top: 20px;
            align-items: center;
            justify-content: space-between;
        }

        .stats-info {
            display: flex;
            gap: 20px;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: var(--text-secondary);
        }

        .stat-icon {
            width: 18px;
            height: 18px;
            opacity: 0.6;
        }

        /* Delete Button */
        .delete-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background: #fff;
            color: #e74c3c;
            border: 1px solid #e74c3c;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
        }

        .delete-btn:hover {
            background: #e74c3c;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
        }

        .delete-btn:active {
            transform: translateY(0);
        }

        .delete-btn svg {
            width: 16px;
            height: 16px;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 24px;
            }
        }

        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 14px;
            }

            .navbar-brand img {
                width: 36px;
                height: 36px;
            }

            .page-indicator {
                font-size: 12px;
                padding: 6px 12px;
            }

            .page-indicator span {
                display: none;
            }

            .header {
                padding: 60px 20px;
                margin-top: 66px;
            }

            .header h1 {
                font-size: 36px;
            }

            .header p {
                font-size: 16px;
            }

            .container {
                margin-top: -30px;
                padding: 0 16px 60px;
            }

            .gallery-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .image-gallery {
                height: 280px;
            }

            .thumbnail {
                width: 52px;
                height: 52px;
            }

            .card-content {
                padding: 20px;
            }

            .title {
                font-size: 18px;
            }
        }

        @media (max-width: 480px) {
            .header h1 {
                font-size: 28px;
            }

            .thumbnail-nav {
                gap: 8px;
            }

            .thumbnail {
                width: 48px;
                height: 48px;
            }

            .stats-bar {
                flex-direction: column;
                gap: 12px;
                align-items: stretch;
            }

            .stats-info {
                flex-direction: column;
                gap: 12px;
            }

            .delete-btn {
                width: 100%;
                justify-content: center;
            }
        }

        /* Loading State */
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }

        /* Accessibility */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <div class="navbar-content">
                <a href="#" class="navbar-brand">
                    <img src="{{ url('images/acc-club.jpg') }}" alt="Accounting Wizard Logo">
                    Accounting Wizard Club
                </a>
                <div class="page-indicator">
                    <i class="fas fa-calendar-alt"></i>
                    <span>All Events</span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Header Section -->
    <header class="header">
        <div class="header-content">
            <h1>Timeless Moments</h1>
            <div class="divider"></div>
            <p>Wonderful Memories & Achievements — Beautifully Preserved by Our Club</p>
        </div>
    </header>

    <!-- Main Container -->
    <div class="container">
        <div class="gallery-grid">
            @foreach($data as $index => $item)
            @csrf
            <article class="card">
                <div class="image-gallery">
                    <!-- Image Counter -->
                    <div class="image-counter">
                        <span id="currentImg{{ $index }}">1</span> / 3
                    </div>

                    <!-- Main Image -->
                    <img src="{{ asset($item->image1) }}" 
                         alt="{{ $item->title }}" 
                         class="main-image" 
                         id="mainImg{{ $index }}"
                         loading="lazy">
                    
                    <!-- Thumbnail Navigation -->
                    <div class="thumbnail-nav">
                        <div class="thumbnail-wrapper">
                            <img src="{{ asset($item->image1) }}" 
                                 alt="View 1" 
                                 class="thumbnail active" 
                                 onclick="changeImage('{{ asset($item->image1) }}', {{ $index }}, 0)"
                                 role="button"
                                 tabindex="0"
                                 aria-label="Switch to image 1">
                        </div>
                        <div class="thumbnail-wrapper">
                            <img src="{{ asset($item->image2) }}" 
                                 alt="View 2" 
                                 class="thumbnail" 
                                 onclick="changeImage('{{ asset($item->image2) }}', {{ $index }}, 1)"
                                 role="button"
                                 tabindex="0"
                                 aria-label="Switch to image 2">
                        </div>
                        <div class="thumbnail-wrapper">
                            <img src="{{ asset($item->image3) }}" 
                                 alt="View 3" 
                                 class="thumbnail" 
                                 onclick="changeImage('{{ asset($item->image3) }}', {{ $index }}, 2)"
                                 role="button"
                                 tabindex="0"
                                 aria-label="Switch to image 3">
                        </div>
                    </div>
                </div>
                
                <div class="card-content">
                    <div class="card-header">
                        <h2 class="title">{{ $item->title }}</h2>
                    </div>
                    
                    <div class="meta-info">
                        <div class="date-badge">
                            <svg class="date-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            {{ $item->date }}
                        </div>
                    </div>

                    <div class="stats-bar">
                        <div class="stats-info">
                            <div class="stat-item">
                                <svg class="stat-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                3 Images
                            </div>
                            <div class="stat-item">
                                <svg class="stat-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                Gallery View
                            </div>
                        </div>
                        
                        <form action="{{ route('deleteEventPhoto', $item->id) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Are you sure you want to delete this event?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="delete-btn">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>



    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        function changeImage(imageSrc, cardIndex, thumbnailIndex) {
            const mainImg = document.getElementById('mainImg' + cardIndex);
            const card = document.querySelectorAll('.card')[cardIndex];
            const thumbnails = card.querySelectorAll('.thumbnail');
            const counter = document.getElementById('currentImg' + cardIndex);
            
            // Add loading state
            mainImg.style.opacity = '0.5';
            
            // Change image with smooth transition
            setTimeout(() => {
                mainImg.src = imageSrc;
                mainImg.style.opacity = '1';
                
                // Update counter
                counter.textContent = thumbnailIndex + 1;
                
                // Update active thumbnail
                thumbnails.forEach((thumb, index) => {
                    thumb.classList.toggle('active', index === thumbnailIndex);
                });
            }, 150);
        }

        // Keyboard navigation for thumbnails
        document.querySelectorAll('.thumbnail').forEach(thumb => {
            thumb.addEventListener('keypress', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    thumb.click();
                }
            });
        });

        // Lazy loading optimization
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src || img.src;
                        observer.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('.main-image').forEach(img => {
                imageObserver.observe(img);
            });
        }
    </script>
</body>
</html>