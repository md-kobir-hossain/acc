<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update and Upload Event</title>
    <link rel="icon" type="image/png" href="{{ asset('images/acc-club.jpg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --cosmic-purple: #8a2be2;
            --neon-blue: #00f5ff;
            --starlight: #f0f8ff;
            --deep-space: #0f0526;
            --galaxy-pink: #ff00ff;
            --success-glow: #00ff88;
            --warning-glow: #ffaa00;
            --danger-glow: #ff4444;
        }
        
        body {
            font-family: 'Space Grotesk', sans-serif;
            background: linear-gradient(135deg, var(--deep-space), #1a0a38);
            color: var(--starlight);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Enhanced Alert System */
        .alert-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 400px;
        }

        .cosmic-alert {
            background: rgba(15, 5, 38, 0.95);
            border-radius: 15px;
            backdrop-filter: blur(20px);
            border: 1px solid;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            padding: 1rem 1.5rem;
            margin-bottom: 1rem;
            animation: slideInRight 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .cosmic-alert::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(180deg, var(--glow-color), transparent);
        }

        .cosmic-alert-success {
            --glow-color: var(--success-glow);
            border-color: rgba(0, 255, 136, 0.4);
            box-shadow: 0 8px 32px rgba(0, 255, 136, 0.2);
        }

        .cosmic-alert-warning {
            --glow-color: var(--warning-glow);
            border-color: rgba(255, 170, 0, 0.4);
            box-shadow: 0 8px 32px rgba(255, 170, 0, 0.2);
        }

        .cosmic-alert-danger {
            --glow-color: var(--danger-glow);
            border-color: rgba(255, 68, 68, 0.4);
            box-shadow: 0 8px 32px rgba(255, 68, 68, 0.2);
        }

        .cosmic-alert-info {
            --glow-color: var(--neon-blue);
            border-color: rgba(0, 245, 255, 0.4);
            box-shadow: 0 8px 32px rgba(0, 245, 255, 0.2);
        }

        .alert-icon {
            font-size: 1.2rem;
            margin-right: 0.5rem;
            color: var(--glow-color);
            filter: drop-shadow(0 0 8px var(--glow-color));
        }

        .alert-title {
            font-weight: 600;
            color: var(--glow-color);
            margin-bottom: 0.25rem;
        }

        .alert-message {
            color: var(--starlight);
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .alert-close {
            position: absolute;
            top: 0.75rem;
            right: 1rem;
            background: none;
            border: none;
            color: var(--starlight);
            font-size: 1.2rem;
            cursor: pointer;
            opacity: 0.7;
            transition: opacity 0.3s;
        }

        .alert-close:hover {
            opacity: 1;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }

        .cosmic-alert.removing {
            animation: slideOutRight 0.4s ease-in-out forwards;
        }

        /* Progress bar for auto-dismiss */
        .alert-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background: var(--glow-color);
            border-radius: 0 0 15px 15px;
            animation: progressBar var(--duration) linear;
        }

        @keyframes progressBar {
            from { width: 100%; }
            to { width: 0%; }
        }
        
        .cosmic-card {
            background: rgba(15, 5, 38, 0.7);
            border-radius: 20px;
            backdrop-filter: blur(16px);
            border: 1px solid rgba(138, 43, 226, 0.3);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            z-index: 1;
        }
        
        .cosmic-card:hover {
            transform: translateY(-5px) rotateX(5deg) rotateY(5deg) scale(1.03);
            box-shadow: 0 15px 45px rgba(138, 43, 226, 0.6),
                        0 0 30px rgba(0, 245, 255, 0.4);
            border-color: rgba(138, 43, 226, 0.6);
        }
        
        .upload-portal {
            border: 2px dashed rgba(138, 43, 226, 0.5);
            border-radius: 16px;
            padding: 0.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.4s;
            position: relative;
            overflow: hidden;
        }
        
        .upload-portal:hover {
            border-color: var(--neon-blue);
            background: rgba(0, 245, 255, 0.05);
            transform: scale(1.02);
            box-shadow: 0 0 20px rgba(0, 245, 255, 0.2);
        }
        
        .upload-icon {
            font-size: 2rem;
            background: linear-gradient(45deg, var(--cosmic-purple), var(--neon-blue));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 1rem;
            filter: drop-shadow(0 0 10px rgba(138, 43, 226, 0.5));
        }
        
        .btn-cosmic {
            background: linear-gradient(45deg, var(--cosmic-purple), var(--neon-blue));
            border: none;
            color: white;
            font-weight: 600;
            letter-spacing: 0.5px;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            position: relative;
            overflow: hidden;
            transition: all 0.4s;
            box-shadow: 0 4px 15px rgba(138, 43, 226, 0.4);
        }
        
        .btn-cosmic:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 25px rgba(138, 43, 226, 0.6),
                        0 0 15px rgba(0, 245, 255, 0.3);
        }
        
        .cosmic-img {
            height: 200px;
            object-fit: cover;
            object-position: center;
            width: 100%;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
            transition: transform 0.5s ease;
        }
        
        .cosmic-card:hover .cosmic-img {
            transform: scale(1.05);
        }
        
        .action-btn {
            min-width: 90px;
            border-radius: 50px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        
        .stars {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }
        
        .star {
            position: absolute;
            background: white;
            border-radius: 50%;
            animation: twinkle var(--duration) infinite ease-in-out;
        }
        
        @keyframes twinkle {
            0%, 100% { opacity: 0.2; }
            50% { opacity: 1; }
        }
        
        .cosmic-input {
            background: rgba(15, 5, 38, 0.5);
            border: 1px solid rgba(138, 43, 226, 0.3);
            color: white;
            border-radius: 12px;
            padding: 0.7rem 1rem;
            transition: all 0.3s;
            font-size: 0.9rem;
        }
        
        .cosmic-input:focus {
            background: rgba(15, 5, 38, 0.7);
            border-color: var(--neon-blue);
            box-shadow: 0 0 0 0.25rem rgba(0, 245, 255, 0.25);
            color: white;
        }
        
        .tag {
            display: inline-block;
            background: rgba(0, 245, 255, 0.15);
            color: var(--neon-blue);
            padding: 0.25rem 0.7rem;
            border-radius: 50px;
            font-size: 0.75rem;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
        }
        
        .compact-form .form-group {
            margin-bottom: 1rem;
        }
        
        .compact-form label {
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
        }
        
        .date-picker {
            position: relative;
        }
        
        .date-picker i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--neon-blue);
        }

        .cosmic-modal .modal-content {
            background: linear-gradient(135deg, var(--deep-space), #1a0a38);
            border: 1px solid rgba(138, 43, 226, 0.3);
            border-radius: 20px;
            backdrop-filter: blur(16px);
        }

        .cosmic-modal .modal-header {
            border-bottom: 1px solid rgba(138, 43, 226, 0.3);
        }

        .cosmic-modal .modal-footer {
            border-top: 1px solid rgba(138, 43, 226, 0.3);
        }

        .modal-title {
            background: linear-gradient(45deg, var(--cosmic-purple), var(--neon-blue), var(--galaxy-pink));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .description-text {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .white-placeholder::placeholder {
            color: white;
            opacity: 1;
        }
    </style>
</head>
<body>
    <!-- Alert Container -->
    <div class="alert-container" id="alertContainer"></div>

    <!-- Animated Stars Background -->
    <div class="stars" id="stars"></div>
    
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Header -->
                <div class="text-center mb-4">
                    <h1 class="display-5 fw-bold mb-2" style="background: linear-gradient(45deg, var(--cosmic-purple), var(--neon-blue), var(--galaxy-pink)); -webkit-background-clip: text; background-clip: text; color: transparent;">
                        Event Section
                    </h1>
                </div>
                
                <!-- Upload Section - Compact Form -->
                <div class="cosmic-card p-3 mb-4">
                    <h3 class="text-center mb-3" style="color: var(--neon-blue);">
                        <i class="fas fa-upload me-2"></i> Upload a New Event
                    </h3>
                    
                    <form action="editEvent" method="POST" enctype="multipart/form-data" class="compact-form">
                        @csrf
                        <!-- Drag and Drop Area -->
                        <label for="file-upload" class="upload-portal d-block mb-3">
                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <h5>Drop Files Here</h5>
                            <p class="text-muted small">or click to browse</p>
                            <input type="file" name="image" id="file-upload" class="file-input">
                        </label>
                        
                        <!-- Form Inputs -->
                        <div class="form-group mb-2">
                            <label for="title" class="form-label" style="color: var(--neon-blue);">
                                <i class="fas fa-heading me-1"></i>Title
                            </label>
                            <input type="text" name="title" class="form-control cosmic-input white-placeholder" id="title" placeholder="Enter title">
                        </div>
                        
                        <div class="form-group mb-2">
                            <label for="event-date" class="form-label" style="color: var(--neon-blue);">
                                <i class="fas fa-calendar-day me-1"></i>Event Date
                            </label>
                            <div class="date-picker">
                                <input type="date" name="date" class="form-control cosmic-input" id="event-date">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                        </div>
                        
                        <div class="form-group mb-2">
                            <label for="description" class="form-label" style="color: var(--neon-blue);">
                                <i class="fas fa-align-left me-1"></i>Description
                            </label>
                            <textarea class="form-control cosmic-input white-placeholder" name="description" id="description" rows="2" placeholder="Brief description"></textarea>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-cosmic btn-sm">
                                <i class="fas fa-rocket me-1"></i> Upload
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Content Cards Grid -->
            @if($data->isNotEmpty())
            <div class="row">
                @foreach($data as $item)
                <div class="col-md-4 mb-4">
                    <div class="cosmic-card">
                        <img src="{{ asset( $item->image) }}" class="cosmic-img" alt="Event image">
                        <div class="p-3">                        
                            <div class="mb-2 small">
                                <h5>{{ $item->title }}</h5>
                                <i class="fas fa-calendar-day me-1 text-primary"></i>
                                <span>{{ $item->date }}</span>
                            </div>
                            
                            <p class="small mb-3 description-text">{{ $item->description }}</p>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex">
                                    <button class="btn action-btn btn-outline-primary btn-sm me-2 edit-btn" 
                                            data-id="{{ $item->id }}"
                                            data-title="{{ $item->title }}"
                                            data-date="{{ $item->date }}"
                                            data-description="{{ $item->description }}"
                                            data-image="{{ asset('images/' . $item->image) }}">
                                        <i class="far fa-edit me-1"></i> Edit
                                    </button>
                                    <form action="{{ route('events.delete', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn action-btn btn-outline-danger btn-sm">
                                            <i class="far fa-trash-alt me-1"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-star fa-3x mb-3" style="color: var(--neon-blue);"></i>
                <h4 class="text-light">No Events Found</h4>
                <p class="text-muted">Create your first event using the upload form above</p>
            </div>
            @endif
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade cosmic-modal" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3 text-center">
                            <img id="editImagePreview" src="" class="cosmic-img mb-2" style="height: 150px; width: auto; border-radius: 10px;">
                            <input type="file" name="image" class="form-control cosmic-input" id="editImageInput">
                        </div>
                        <div class="form-group mb-3">
                            <label for="editTitle" class="form-label" style="color: var(--neon-blue);">
                                <i class="fas fa-heading me-1"></i>Title
                            </label>
                            <input type="text" name="title" class="form-control cosmic-input" id="editTitle">
                        </div>
                        <div class="form-group mb-3">
                            <label for="editDate" class="form-label" style="color: var(--neon-blue);">
                                <i class="fas fa-calendar-day me-1"></i>Event Date
                            </label>
                            <input type="date" name="date" class="form-control cosmic-input" id="editDate">
                        </div>
                        <div class="form-group mb-3">
                            <label for="editDescription" class="form-label" style="color: var(--neon-blue);">
                                <i class="fas fa-align-left me-1"></i>Description
                            </label>
                            <textarea name="description" class="form-control cosmic-input" id="editDescription" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-cosmic">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Cosmic Content Hub - Main JavaScript File
        document.addEventListener('DOMContentLoaded', function() {
            // =============================================
            // 1. ALERT SYSTEM IMPLEMENTATION
            // =============================================
            class CosmicAlerts {
                constructor() {
                    this.container = document.getElementById('alertContainer');
                    if (!this.container) {
                        console.error('Alert container not found! Creating one now.');
                        this.createAlertContainer();
                    }
                    this.alerts = [];
                }

                createAlertContainer() {
                    const container = document.createElement('div');
                    container.id = 'alertContainer';
                    container.className = 'alert-container';
                    document.body.prepend(container);
                    this.container = container;
                }

                show(type, title, message, duration = 5000) {
                    if (!this.container) {
                        console.error('Alert container still not available');
                        return null;
                    }
                    
                    const alertId = 'alert_' + Date.now();
                    const alert = this.createAlertElement(alertId, type, title, message, duration);
                    
                    this.container.appendChild(alert);
                    this.alerts.push({ id: alertId, element: alert, timeout: null });

                    // Auto dismiss
                    if (duration > 0) {
                        const timeoutId = setTimeout(() => {
                            this.hide(alertId);
                        }, duration);
                        
                        this.alerts.find(a => a.id === alertId).timeout = timeoutId;
                    }

                    return alertId;
                }

                createAlertElement(id, type, title, message, duration) {
                    const alert = document.createElement('div');
                    alert.id = id;
                    alert.className = `cosmic-alert cosmic-alert-${type}`;
                    
                    const iconMap = {
                        success: 'fas fa-check-circle',
                        warning: 'fas fa-exclamation-triangle',
                        danger: 'fas fa-times-circle',
                        info: 'fas fa-info-circle'
                    };

                    alert.innerHTML = `
                        <div class="d-flex align-items-start">
                            <i class="${iconMap[type]} alert-icon"></i>
                            <div class="flex-grow-1">
                                <div class="alert-title">${title}</div>
                                <div class="alert-message">${message}</div>
                            </div>
                        </div>
                        <button class="alert-close" data-alert-id="${id}">&times;</button>
                        ${duration > 0 ? `<div class="alert-progress" style="--duration: ${duration}ms;"></div>` : ''}
                    `;

                    // Add click handler for close button
                    alert.querySelector('.alert-close').addEventListener('click', (e) => {
                        this.hide(e.target.getAttribute('data-alert-id'));
                    });

                    return alert;
                }

                hide(alertId) {
                    const alertObj = this.alerts.find(a => a.id === alertId);
                    if (!alertObj) return;

                    // Clear timeout if exists
                    if (alertObj.timeout) {
                        clearTimeout(alertObj.timeout);
                    }

                    // Add removing animation
                    alertObj.element.classList.add('removing');
                    
                    // Remove after animation
                    setTimeout(() => {
                        if (alertObj.element.parentNode) {
                            alertObj.element.parentNode.removeChild(alertObj.element);
                        }
                        this.alerts = this.alerts.filter(a => a.id !== alertId);
                    }, 400);
                }

                hideAll() {
                    this.alerts.forEach(alert => {
                        this.hide(alert.id);
                    });
                }
            }

            // Initialize alert system and make it globally available
            window.cosmicAlerts = new CosmicAlerts();
            window.showAlert = function(type, title, message, duration = 5000) {
                return cosmicAlerts.show(type, title, message, duration);
            };

            // Test the alert system
            showAlert('info', 'System Ready', 'All systems are functioning properly!', 5000);

            // =============================================
            // 2. STARRY BACKGROUND ANIMATION
            // =============================================
            function createStars() {
                const starsContainer = document.getElementById('stars');
                if (!starsContainer) return;
                
                const starCount = 150;
                const colors = ['#ffffff', '#8a2be2', '#00f5ff', '#f0f8ff'];
                
                for (let i = 0; i < starCount; i++) {
                    const star = document.createElement('div');
                    star.classList.add('star');
                    
                    const size = Math.random() * 3;
                    const x = Math.random() * 100;
                    const y = Math.random() * 100;
                    const duration = 2 + Math.random() * 3;
                    const delay = Math.random() * 5;
                    const color = colors[Math.floor(Math.random() * colors.length)];
                    
                    star.style.width = `${size}px`;
                    star.style.height = `${size}px`;
                    star.style.left = `${x}%`;
                    star.style.top = `${y}%`;
                    star.style.backgroundColor = color;
                    star.style.setProperty('--duration', `${duration}s`);
                    star.style.animationDelay = `${delay}s`;
                    
                    starsContainer.appendChild(star);
                }
            }

            // =============================================
            // 3. FILE UPLOAD FUNCTIONALITY
            // =============================================
            function initUpload() {
                const uploadArea = document.querySelector('.upload-portal');
                const fileInput = document.getElementById('file-upload');
                
                if (!uploadArea || !fileInput) return;

                
                function preventDefaults(e) {
                    e.preventDefault();
                    e.stopPropagation();
                }
                
                // Highlight drop area when item is dragged over it
                ['dragenter', 'dragover'].forEach(eventName => {
                    uploadArea.addEventListener(eventName, highlight, false);
                });
                
                ['dragleave', 'drop'].forEach(eventName => {
                    uploadArea.addEventListener(eventName, unhighlight, false);
                });
                
                function highlight() {
                    uploadArea.style.borderColor = 'var(--galaxy-pink)';
                    uploadArea.style.background = 'rgba(255, 0, 255, 0.1)';
                }
                
                function unhighlight() {
                    uploadArea.style.borderColor = 'rgba(138, 43, 226, 0.5)';
                    uploadArea.style.background = 'transparent';
                }
                
                // Handle dropped files
                uploadArea.addEventListener('drop', handleDrop, false);
                
                function handleDrop(e) {
                    const dt = e.dataTransfer;
                    const files = dt.files;
                    
                    if (files.length) {
                        fileInput.files = files;
                        updateFileDisplay(files);
                    }
                }
                
                // Handle selected files
                fileInput.addEventListener('change', function() {
                    if (this.files.length) {
                        updateFileDisplay(this.files);
                    }
                });
                
                function updateFileDisplay(files) {
                    const uploadText = uploadArea.querySelector('h5');
                    const uploadSubtext = uploadArea.querySelector('p');
                    
                    if (files.length === 1) {
                        uploadText.textContent = files[0].name;
                        uploadSubtext.textContent = `${(files[0].size / 1024 / 1024).toFixed(2)} MB`;
                    } else {
                        uploadText.textContent = `${files.length} files selected`;
                        uploadSubtext.textContent = 'Ready for upload';
                    }
                    
                    // Show preview if it's an image
                    if (files[0].type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const preview = uploadArea.querySelector('.upload-preview') || 
                            document.createElement('img');
                            preview.src = e.target.result;
                            preview.className = 'upload-preview img-thumbnail mt-2';
                            preview.style.maxHeight = '100px';
                            preview.style.display = 'block';
                            
                            if (!uploadArea.querySelector('.upload-preview')) {
                                uploadArea.appendChild(preview);
                            }
                        };
                        reader.readAsDataURL(files[0]);
                    }
                }
            }

            // =============================================
            // 4. EDIT MODAL FUNCTIONALITY
            // =============================================
            function initEdit() {
                const editModalEl = document.getElementById('editModal');
                if (!editModalEl) return;
                
                const editModal = new bootstrap.Modal(editModalEl);
                const editButtons = document.querySelectorAll('.edit-btn');
                
                editButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const id = this.getAttribute('data-id');
                        const title = this.getAttribute('data-title');
                        const date = this.getAttribute('data-date');
                        const description = this.getAttribute('data-description');
                        const image = this.getAttribute('data-image');
                        
                        // Set form action URL
                        document.getElementById('editForm').action = `updateEvent/${id}`;
                        
                        // Populate form fields
                        document.getElementById('editTitle').value = title;
                        document.getElementById('editDate').value = date;
                        document.getElementById('editDescription').value = description;
                        document.getElementById('editImagePreview').src = image;
                        
                        // Show the modal
                        editModal.show();
                    });
                });

                // Handle image preview for edit form
                const editImageInput = document.getElementById('editImageInput');
                if (editImageInput) {
                    editImageInput.addEventListener('change', function(e) {
                        const file = e.target.files[0];
                        if (file && file.type.startsWith('image/')) {
                            const reader = new FileReader();
                            reader.onload = function(event) {
                                document.getElementById('editImagePreview').src = event.target.result;
                            };
                            reader.readAsDataURL(file);
                        }
                    });
                }
            }

            // =============================================
            // 5. FORM SUBMISSION HANDLING
            // =============================================
            function initFormSubmissions() {
    const uploadForm = document.querySelector('.compact-form');
    if (uploadForm) {
        uploadForm.addEventListener('submit', function(e) {
            if (!validateUploadForm(uploadForm)) {
                e.preventDefault();
                return;
            }
            showAlert('info', 'Uploading', 'Your content is being processed...', 3000);
        });
    }

    const editForm = document.getElementById('editForm');
    if (editForm) {
        editForm.addEventListener('submit', function(e) {
            if (!validateUploadForm(editForm)) {
                e.preventDefault();
                return;
            }
            showAlert('info', 'Saving Changes', 'Updating your event...', 3000);
        });
    }
}


            // =============================================
            // 6. INITIALIZE ALL COMPONENTS
            // =============================================
            createStars();
            initUpload();
            initEdit();
            initFormSubmissions();

            // =============================================
            // 7. LARAVEL SESSION ALERTS
            // =============================================
            @if(session('success'))
            showAlert('success', 'Success!', '{{ session('success') }}');
            @endif

            @if(session('upload_success'))
            showAlert('success', 'Upload Successful!', '{{ session('upload_success') }}');
            @endif

            @if(session('update_success'))
            showAlert('warning', 'Update Complete!', '{{ session('update_success') }}');
            @endif

            @if(session('delete_success'))
            showAlert('danger', 'Event Deleted!', '{{ session('delete_success') }}');
            @endif

            // =============================================
            // 8. ERROR HANDLING
            // =============================================
            window.addEventListener('error', function(e) {
                showAlert('danger', 'JavaScript Error', `An error occurred: ${e.message}`);
            });
        });
    </script>
</body>
<script>
function validateUploadForm(form) {
    const imageInput = form.querySelector('input[name="image"]');
    const titleInput = form.querySelector('input[name="title"]');
    const dateInput = form.querySelector('input[name="date"]');
    const descInput = form.querySelector('textarea[name="description"]');

    let valid = true;
    let messages = [];

    // 1. Validate title
    if (!titleInput.value.trim()) {
        messages.push("Title is required.");
        valid = false;
    }

    // 2. Validate date
    if (!dateInput.value.trim()) {
        messages.push("Event date is required.");
        valid = false;
    }

    // 3. Validate description
    const descText = descInput.value.trim();
    if (!descText) {
        messages.push("Description is required.");
        valid = false;
    } else {
        const wordCount = descText.split(/\s+/).length;
        if (wordCount > 200) {
            messages.push(`Description should not exceed 200 words. You wrote ${wordCount}.`);
            valid = false;
        }
    }

    // 4. Validate image (if present)
    if (imageInput && imageInput.files.length > 0) {
        const file = imageInput.files[0];
        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

        if (!allowedTypes.includes(file.type)) {
            messages.push("Only JPG, PNG, or WEBP images are allowed.");
            valid = false;
        }

        const maxSize = 2 * 1024 * 1024; // 2MB
        if (file.size > maxSize) {
            messages.push("Image size must be under 2 MB.");
            valid = false;
        }
    }

    // Show error messages if any
    if (!valid) {
        messages.forEach(msg => showAlert('danger', 'Validation Error', msg));
    }

    return valid;
}
</script>

</html>