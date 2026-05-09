<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Management System</title>
    <link rel="icon" type="image/png" href="{{ asset('images/acc-club.jpg') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #8b5cf6;
            --secondary: #3b82f6;
            --accent: #06b6d4;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #06b6d4;
            --dark: #0f172a;
            --darker: #020617;
            --card-bg: #1e293b;
            --surface: #334155;
            --text-primary: #f8fafc;
            --text-secondary: #cbd5e1;
            --text-muted: #94a3b8;
            --border: #475569;
            --glass: rgba(30, 41, 59, 0.8);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--darker);
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(139, 92, 246, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(59, 130, 246, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(6, 182, 212, 0.2) 0%, transparent 50%);
            min-height: 100vh;
            color: var(--text-primary);
            line-height: 1.6;
            position: relative;
            overflow-x: hidden;
        }

        /* Animated Background */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            opacity: 0.4;
        }

        .floating-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(40px);
            animation: float 20s infinite;
        }

        .orb-1 {
            width: 300px;
            height: 300px;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }

        .orb-2 {
            width: 200px;
            height: 200px;
            background: linear-gradient(45deg, var(--accent), var(--success));
            top: 60%;
            right: 10%;
            animation-delay: -10s;
        }

        .orb-3 {
            width: 250px;
            height: 250px;
            background: linear-gradient(45deg, var(--secondary), var(--accent));
            bottom: 20%;
            left: 50%;
            animation-delay: -5s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-30px) rotate(120deg); }
            66% { transform: translateY(20px) rotate(240deg); }
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
            position: relative;
            z-index: 1;
        }

        /* Header Styles */
        .header {
            text-align: center;
            margin-bottom: 60px;
            position: relative;
            padding: 40px 0;
        }

        .header h1 {
            font-size: 3rem;
            margin-bottom: 15px;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--secondary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: shimmer 3s ease-in-out infinite;
            text-shadow: 0 0 40px rgba(139, 92, 246, 0.3);
        }

        .header p {
            font-size: 1rem;
            color: var(--text-secondary);
            opacity: 0.9;
            margin-bottom: 30px;
        }

        .header-decoration {
            width: 200px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--secondary), var(--accent));
            margin: 0 auto;
            border-radius: 2px;
            position: relative;
            overflow: hidden;
        }

        .header-decoration::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            animation: shine 2s infinite;
        }

        @keyframes shimmer {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        @keyframes shine {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        /* Alert Styles */
        .alert {
            padding: 20px 25px;
            border-radius: 16px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(20px);
            border: 1px solid;
            animation: slideInDown 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        .alert::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, currentColor, transparent);
            animation: alertShine 2s infinite;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-30px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes alertShine {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(16, 185, 129, 0.05));
            border-color: var(--success);
            color: var(--success);
        }

        .alert-danger {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(239, 68, 68, 0.05));
            border-color: var(--danger);
            color: var(--danger);
        }

        .alert-icon {
            margin-right: 15px;
            font-size: 1.5rem;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .alert-content {
            flex: 1;
        }

        .alert-close {
            background: none;
            border: none;
            color: currentColor;
            font-size: 1.2rem;
            cursor: pointer;
            padding: 5px;
            border-radius: 50%;
            transition: all 0.3s ease;
            opacity: 0.7;
        }

        .alert-close:hover {
            opacity: 1;
            background: rgba(255, 255, 255, 0.1);
        }

        /* Glass Card Styles */
        .glass-card {
            background: var(--glass);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 
                0 8px 32px rgba(0, 0, 0, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .glass-card:hover {
            transform: translateY(-8px);
            box-shadow: 
                0 20px 60px rgba(0, 0, 0, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
        }

        .glass-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        }

        /* Compact Form Styles */
        .form-container {
            padding: 50px;
            margin-bottom: 40px;
        }

        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .form-header h2 {
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .form-group {
            position: relative;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            width: 100%;
            padding: 14px 18px;
            border: 1px solid var(--border);
            border-radius: 12px;
            font-size: 1rem;
            color: var(--text-primary);
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            position: relative;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 
                0 0 0 3px rgba(139, 92, 246, 0.3),
                0 8px 25px rgba(139, 92, 246, 0.2);
            background: rgba(30, 41, 59, 0.8);
        }

        .form-control::placeholder {
            color: var(--text-muted);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
            grid-column: 1 / -1;
        }

        /* File Upload Styles */
        .file-upload-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .file-upload-wrapper input[type="file"] {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            cursor: pointer;
            height: 100%;
            width: 100%;
        }

        .file-upload-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 14px 18px;
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.2), rgba(59, 130, 246, 0.2));
            border: 2px dashed var(--primary);
            border-radius: 12px;
            color: var(--primary);
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .file-upload-button:hover {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.3), rgba(59, 130, 246, 0.3));
            border-color: var(--secondary);
            transform: translateY(-2px);
        }

        .file-name {
            margin-top: 10px;
            font-size: 0.85rem;
            color: var(--text-muted);
            text-align: center;
        }

        /* Button Styles */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
            text-decoration: none;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(139, 92, 246, 0.4);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger), #dc2626);
            color: white;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
        }

        .btn-danger:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success), #059669);
            color: white;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .btn-success:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
        }

        .btn-info {
            background: linear-gradient(135deg, var(--info), var(--secondary));
            color: white;
            box-shadow: 0 4px 15px rgba(6, 182, 212, 0.3);
        }

        .btn-info:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(6, 182, 212, 0.4);
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 0.85rem;
        }

        .btn-block {
            display: flex;
            justify-content: center;
            width: 100%;
        }

        /* Course Grid */
        .courses-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .course-card {
            background: var(--glass);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .course-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            border-color: rgba(139, 92, 246, 0.3);
        }

        .course-image {
            height: 200px;
            width: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .course-card:hover .course-image {
            transform: scale(1.1);
        }

        .course-content {
            padding: 25px;
        }

        .course-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--text-primary);
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .course-dates {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        .course-date {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: rgba(139, 92, 246, 0.1);
            border-radius: 8px;
            border: 1px solid rgba(139, 92, 246, 0.2);
        }

        .course-description {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 25px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            line-height: 1.6;
        }

        .course-actions {
            display: flex;
            gap: 12px;
        }

        .course-actions .btn {
            flex: 1;
        }

        /* Modal Styles */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .modal.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background: var(--card-bg);
            border-radius: 20px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            transform: translateY(-50px) scale(0.9);
            transition: transform 0.3s ease;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .modal.active .modal-content {
            transform: translateY(0) scale(1);
        }

        .modal-header {
            padding: 25px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-primary);
            margin: 0;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-muted);
            transition: color 0.3s ease;
            padding: 5px;
            border-radius: 50%;
        }

        .modal-close:hover {
            color: var(--danger);
            background: rgba(239, 68, 68, 0.1);
        }

        .modal-body {
            padding: 25px;
        }

        .modal-footer {
            padding: 25px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: flex-end;
            gap: 15px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 30px;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: var(--text-secondary);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header h1 {
                font-size: 2.5rem;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .courses-grid {
                grid-template-columns: 1fr;
            }
            
            .course-actions {
                flex-direction: column;
            }
            
            .modal-footer {
                flex-direction: column-reverse;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 15px;
            }
            
            .form-container,
            .glass-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="animated-bg">
        <div class="floating-orb orb-1"></div>
        <div class="floating-orb orb-2"></div>
        <div class="floating-orb orb-3"></div>
    </div>

    <div class="container">
        <header class="header">
            <h1>Course Management System</h1>
            <p>Create, manage, and organize your courses with elegance</p>
            <div class="header-decoration"></div>
        </header>

        <!-- Laravel Session Messages -->
        @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <div class="alert-content">
                <strong>Success!</strong> {{ session('success') }}
            </div>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i>
            <div class="alert-content">
                <strong>Error!</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif

        <!-- Add Course Form -->
        <div class="glass-card form-container">
            <div class="form-header">
                <h2>Add New Course</h2>
                <p style="color: var(--text-muted); margin: 0;">Fill in the details to create a new course</p>
            </div>
            
            <form id="courseForm" action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label for="title">Course Title</label>
                        <input type="text" class="form-control" id="title" name="title" 
                               value="{{ old('title') }}" 
                               placeholder="Advanced Web Development" required>
                    </div>

                    <div class="form-group">
                        <label for="s_date">Start Date</label>
                        <input type="date" class="form-control" id="s_date" name="s_date" 
                               value="{{ old('s_date') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="e_date">End Date</label>
                        <input type="date" class="form-control" id="e_date" name="e_date" 
                               value="{{ old('e_date') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="week">Weeks</label>
                        <input type="number" class="form-control" id="week" name="week" 
                               value="{{ old('week') }}" min="1" placeholder="e.g., 12" required>
                    </div>

                    <div class="form-group">
                        <label for="image">Course Image (Max 2MB)</label>
                        <div class="file-upload-wrapper">
                            <input type="file" id="image" name="image" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" onchange="validateAndUpdateFileName(this)" required>
                            <div class="file-upload-button">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Upload Image</span>
                            </div>
                        </div>
                        <div class="file-name" id="fileName">No file chosen</div>
                        <div class="file-error" id="fileError" style="color: #dc3545; font-size: 0.875em; margin-top: 5px; display: none;"></div>
                    </div>

                    <div class="form-group" style="grid-column: 1 / -1;">
                        <label for="description">Course Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" 
                        placeholder="Provide a detailed description of the course..." required>{{ old('description') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="price">Price</label>
                        <input type="number" class="form-control" id="price" name="price" 
                               value="{{ old('price') }}" min="0" step="0.01" placeholder="99.99" required>
                    </div>

                </div>

                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-plus"></i>
                    <span>Launch Course</span>
                </button>
            </form>
        </div>

        <!-- Courses List -->
        <div class="glass-card">
            <div style="padding: 30px 30px 0;">
                <h2 style="font-size: 2rem; font-weight: 700; background: linear-gradient(135deg, var(--primary), var(--accent)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin: 0;">Your Courses</h2>
                <p style="color: var(--text-muted); margin-top: 5px;">Manage and organize your course collection</p>
            </div>
            
            <div style="padding: 0 30px 30px;">
                <div class="courses-grid" id="coursesGrid">
                    @if($courseData && $courseData->count() > 0)
                        @foreach($courseData as $courseItem)
                            <div class="course-card">
                                <img src="{{ asset( $courseItem->image) }}" alt="{{ $courseItem->title }}" class="course-image">
                                <div class="course-content">
                                    <h3 class="course-title">{{ $courseItem->title }}</h3>
                                    <div class="course-dates">
                                        <div class="course-date">
                                            <i class="far fa-calendar-alt"></i>
                                            <span>{{ date('M d, Y', strtotime($courseItem->s_date)) }}</span>
                                        </div>
                                        <div class="course-date">
                                            <i class="far fa-calendar-check"></i>
                                            <span>{{ date('M d, Y', strtotime($courseItem->e_date)) }}</span>
                                        </div>
                                    </div>
                                    <div class="course-meta">
                                        <div class="course-weeks">
                                            <i class="fas fa-clock"></i>
                                            <span>{{ $courseItem->week }} weeks</span>
                                        </div>
                                        <div class="course-price">
                                            <span>৳ {{ number_format((float)$courseItem->price, 2) }}</span>
                                        </div>
                                    </div>
                                    <p class="course-description">{{ $courseItem->description }}</p>
                                    <div class="course-actions">
                                        <button class="btn btn-info btn-sm" 
                                            onclick="openEditModal(
                                                {{ $courseItem->id }},
                                                '{{ addslashes($courseItem->title) }}',
                                                '{{ $courseItem->s_date }}',
                                                '{{ $courseItem->e_date }}',
                                                '{{ addslashes($courseItem->description) }}',
                                                '{{ $courseItem->image }}',
                                                {{ $courseItem->week ?? 'null' }},
                                                {{ $courseItem->price ?? 'null' }}
                                            )">
                                            <i class="fas fa-edit"></i>
                                            <span>Edit</span>
                                        </button>
                                        <button class="btn btn-danger btn-sm" onclick="openDeleteModal({{ $courseItem->id }}, '{{ addslashes($courseItem->title) }}')">
                                            <i class="fas fa-trash"></i>
                                            <span>Delete</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state" style="grid-column: 1 / -1;">
                            <i class="fas fa-book-open"></i>
                            <h3>No courses found</h3>
                            <p>Start by adding your first course using the form above</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Course Modal -->
    <div class="modal" id="editModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Edit Course</h3>
                <button class="modal-close" onclick="closeModal('editModal')" type="button">&times;</button>
            </div>
            <div class="modal-body">
                <form id="editCourseForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label for="edit_title">Course Title</label>
                        <input type="text" class="form-control" id="edit_title" name="title" required>
                    </div>

                    <div class="form-group">
                        <label for="edit_s_date">Start Date</label>
                        <input type="date" class="form-control" id="edit_s_date" name="s_date" required>
                    </div>

                    <div class="form-group">
                        <label for="edit_e_date">End Date</label>
                        <input type="date" class="form-control" id="edit_e_date" name="e_date" required>
                    </div>

                    <div class="form-group">
                        <label for="edit_week">Weeks</label>
                        <input type="number" class="form-control" id="edit_week" name="week" min="1" required>
                    </div>

                    <div class="form-group">
                        <label for="edit_price">Price</label>
                        <input type="number" class="form-control" id="edit_price" name="price" min="0" step="0.01" required>
                    </div>

                    <div class="form-group">
                        <label for="edit_description">Course Description</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="5" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="edit_image">Course Image (Max 2MB)</label>
                        <div class="file-upload-wrapper">
                            <input type="file" id="edit_image" name="image" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" onchange="validateAndUpdateEditFileName(this)">
                            <div class="file-upload-button">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Change Image</span>
                            </div>
                        </div>
                        <div class="file-name" id="editFileName">No file chosen</div>
                        <div class="file-error" id="editFileError" style="color: #dc3545; font-size: 0.875em; margin-top: 5px; display: none;"></div>
                        <div class="mt-2" id="currentImageContainer" style="display:none;">
                            <img id="currentImage" src="" alt="Current Course Image" style="max-width: 200px; max-height: 150px; border-radius: 8px;">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-info" onclick="closeModal('editModal')">Cancel</button>
                <button type="button" onclick="submitEditForm()" class="btn btn-primary">Save Changes</button>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal" id="deleteModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Confirm Deletion</h3>
                <button class="modal-close" onclick="closeModal('deleteModal')" type="button">&times;</button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete the course "<strong id="deleteCourseName"></strong>"?</p>
                <p style="color: #dc3545; font-size: 0.9em;">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-info" onclick="closeModal('deleteModal')">Cancel</button>
                <form id="deleteCourseForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Course</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Background overlay for modals -->
    <div class="modal-overlay" id="modalOverlay" onclick="closeAllModals()"></div>

<script>
    // Image validation constants
    const MAX_FILE_SIZE = 2 * 1024 * 1024; // 2MB in bytes
    const ALLOWED_TYPES = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];

    // Utility function to format file size
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    // Validate image file
    function validateImageFile(file, errorElementId) {
        const errorElement = document.getElementById(errorElementId);
        
        // Hide previous errors
        errorElement.style.display = 'none';
        errorElement.textContent = '';

        // Check if file exists
        if (!file) {
            return true; // No file selected is okay for edit form
        }

        // Check file type
        if (!ALLOWED_TYPES.includes(file.type.toLowerCase())) {
            errorElement.textContent = 'Invalid file type. Please select a JPEG, PNG, GIF, or WebP image.';
            errorElement.style.display = 'block';
            return false;
        }

        // Check file size
        if (file.size > MAX_FILE_SIZE) {
            errorElement.textContent = `File size (${formatFileSize(file.size)}) exceeds the maximum limit of 2MB.`;
            errorElement.style.display = 'block';
            return false;
        }

        return true;
    }

    // Show selected file name for Add form with validation
    function validateAndUpdateFileName(input) {
        const fileNameSpan = document.getElementById('fileName');
        const errorElement = document.getElementById('fileError');
        
        if (input.files && input.files.length > 0) {
            const file = input.files[0];
            
            if (validateImageFile(file, 'fileError')) {
                fileNameSpan.textContent = `${file.name} (${formatFileSize(file.size)})`;
                fileNameSpan.style.color = '#28a745';
            } else {
                fileNameSpan.textContent = 'No file chosen';
                fileNameSpan.style.color = '#dc3545';
                input.value = ''; // Clear the input
            }
        } else {
            fileNameSpan.textContent = 'No file chosen';
            fileNameSpan.style.color = '';
            errorElement.style.display = 'none';
        }
    }

    // Show selected file name for Edit form with validation
    function validateAndUpdateEditFileName(input) {
        const fileNameSpan = document.getElementById('editFileName');
        const errorElement = document.getElementById('editFileError');
        
        if (input.files && input.files.length > 0) {
            const file = input.files[0];
            
            if (validateImageFile(file, 'editFileError')) {
                fileNameSpan.textContent = `${file.name} (${formatFileSize(file.size)})`;
                fileNameSpan.style.color = '#28a745';
            } else {
                fileNameSpan.textContent = 'No file chosen';
                fileNameSpan.style.color = '#dc3545';
                input.value = ''; // Clear the input
                
                // Show current image info if available
                const currentImage = document.getElementById('currentImage');
                if (currentImage && currentImage.src) {
                    const imageName = currentImage.src.split('/').pop();
                    fileNameSpan.textContent = imageName ? `Current: ${imageName}` : 'No file chosen';
                    fileNameSpan.style.color = '';
                }
            }
        } else {
            const currentImage = document.getElementById('currentImage');
            if (currentImage && currentImage.src) {
                const imageName = currentImage.src.split('/').pop();
                fileNameSpan.textContent = imageName ? `Current: ${imageName}` : 'No file chosen';
            } else {
                fileNameSpan.textContent = 'No file chosen';
            }
            fileNameSpan.style.color = '';
            errorElement.style.display = 'none';
        }
    }

    // Close modal helper
    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        const overlay = document.getElementById('modalOverlay');
        
        if (modal) {
            modal.classList.remove('active');
        }
        if (overlay) {
            overlay.classList.remove('active');
        }
        
        // Reset form if it's the edit modal
        if (modalId === 'editModal') {
            const form = document.getElementById('editCourseForm');
            if (form) {
                form.reset();
                document.getElementById('editFileName').textContent = 'No file chosen';
                document.getElementById('currentImageContainer').style.display = 'none';
                document.getElementById('editFileError').style.display = 'none';
            }
        }
    }

    // Close all modals
    function closeAllModals() {
        closeModal('editModal');
        closeModal('deleteModal');
    }

    // Open edit modal & fill form fields dynamically
    function openEditModal(id, title, s_date, e_date, description, image, week, price) {
        const modal = document.getElementById('editModal');
        const overlay = document.getElementById('modalOverlay');
        const form = document.getElementById('editCourseForm');

        if (!modal || !form) {
            console.error('Edit modal or form not found');
            return;
        }

        try {
            // Set the form action URL dynamically for PUT
            form.action = "{{ url('updateCourse') }}/" + id;

            // Fill input values with proper validation
            document.getElementById('edit_title').value = title || '';
            document.getElementById('edit_s_date').value = s_date || '';
            document.getElementById('edit_e_date').value = e_date || '';
            document.getElementById('edit_description').value = description || '';
            document.getElementById('edit_week').value = week || '';
            document.getElementById('edit_price').value = price || '';

            // Handle current image display
            const currentImageContainer = document.getElementById('currentImageContainer');
            const currentImage = document.getElementById('currentImage');
            const editFileName = document.getElementById('editFileName');

            if (image && image.trim() !== '') {
                currentImage.src = "/images/" + image;
                currentImage.alt = "Current image for " + title;
                currentImageContainer.style.display = 'block';
                editFileName.textContent = "Current: " + image;
            } else {
                currentImageContainer.style.display = 'none';
                editFileName.textContent = 'No current image';
            }

            // Clear file input for new image selection
            document.getElementById('edit_image').value = '';

            // Show modal with overlay
            modal.classList.add('active');
            overlay.classList.add('active');
            
            // Focus on first input
            document.getElementById('edit_title').focus();

        } catch (error) {
            console.error('Error opening edit modal:', error);
            alert('Error opening edit form. Please try again.');
        }
    }

    // Submit edit form with validation
    function submitEditForm() {
        const form = document.getElementById('editCourseForm');
        
        if (!form) {
            console.error('Edit form not found');
            return;
        }

        // Basic client-side validation
        const title = document.getElementById('edit_title').value.trim();
        const startDate = document.getElementById('edit_s_date').value;
        const endDate = document.getElementById('edit_e_date').value;
        const description = document.getElementById('edit_description').value.trim();
        const week = document.getElementById('edit_week').value;
        const price = document.getElementById('edit_price').value;
        const imageInput = document.getElementById('edit_image');

        if (!title || !startDate || !endDate || !description || !week || !price) {
            alert('Please fill in all required fields.');
            return;
        }

        // Date validation
        if (new Date(startDate) >= new Date(endDate)) {
            alert('End date must be after start date.');
            return;
        }

        // Image validation for edit form (only if new image is selected)
        if (imageInput.files && imageInput.files.length > 0) {
            if (!validateImageFile(imageInput.files[0], 'editFileError')) {
                alert('Please fix the image upload error before submitting.');
                return;
            }
        }

        // Submit form
        form.submit();
    }

    // Open delete modal & set form action dynamically
    function openDeleteModal(id, title) {
        const modal = document.getElementById('deleteModal');
        const overlay = document.getElementById('modalOverlay');
        const form = document.getElementById('deleteCourseForm');
        const courseNameSpan = document.getElementById('deleteCourseName');

        if (!modal || !form) {
            console.error('Delete modal or form not found');
            return;
        }

        try {
            // Set form action
            form.action = "{{ url('deleteCourse') }}/" + id;
            
            // Show course name in confirmation
            if (courseNameSpan) {
                courseNameSpan.textContent = title || 'this course';
            }

            // Show modal with overlay
            modal.classList.add('active');
            overlay.classList.add('active');

        } catch (error) {
            console.error('Error opening delete modal:', error);
            alert('Error opening delete confirmation. Please try again.');
        }
    }

    // Form validation for add course form
    document.addEventListener('DOMContentLoaded', function() {
        const courseForm = document.getElementById('courseForm');
        
        if (courseForm) {
            courseForm.addEventListener('submit', function(e) {
                const startDate = document.getElementById('s_date').value;
                const endDate = document.getElementById('e_date').value;
                const imageInput = document.getElementById('image');
                
                // Date validation
                if (startDate && endDate && new Date(startDate) >= new Date(endDate)) {
                    e.preventDefault();
                    alert('End date must be after start date.');
                    return false;
                }
                
                // Image validation for add form
                if (imageInput.files && imageInput.files.length > 0) {
                    if (!validateImageFile(imageInput.files[0], 'fileError')) {
                        e.preventDefault();
                        alert('Please fix the image upload error before submitting.');
                        return false;
                    }
                }
            });
        }

        // Close modals with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeAllModals();
            }
        });
    });

    // Prevent modal from closing when clicking inside modal content
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal-content') || e.target.closest('.modal-content')) {
            e.stopPropagation();
        }
    });
</script>
</body>
</html>