<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notice Board</title>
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

        /* Alert System */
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
            margin-right: 0.75rem;
            font-size: 1.25rem;
            color: var(--glow-color);
        }

        .alert-title {
            font-weight: 600;
            margin-bottom: 0.25rem;
            color: var(--glow-color);
        }

        .alert-message {
            font-size: 0.875rem;
            opacity: 0.9;
        }

        .alert-close {
            background: none;
            border: none;
            color: var(--starlight);
            font-size: 1.5rem;
            cursor: pointer;
            opacity: 0.7;
            transition: opacity 0.3s;
            margin-left: 0.5rem;
        }

        .alert-close:hover {
            opacity: 1;
        }

        .alert-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background: var(--glow-color);
            animation: progress linear var(--duration);
            border-radius: 0 0 15px 15px;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes progress {
            from { width: 100%; }
            to { width: 0%; }
        }

        /* Notice Card Styles */
        .notice-card {
            background: rgba(15, 5, 38, 0.7);
            border-radius: 20px;
            backdrop-filter: blur(16px);
            border: 1px solid rgba(138, 43, 226, 0.3);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        .notice-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 45px rgba(138, 43, 226, 0.6),
                        0 0 30px rgba(0, 245, 255, 0.4);
            border-color: rgba(138, 43, 226, 0.6);
        }
        
        .btn-cosmic {
            background: linear-gradient(45deg, var(--cosmic-purple), var(--neon-blue));
            border: none;
            color: white;
            font-weight: 600;
            letter-spacing: 0.5px;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            transition: all 0.4s;
            box-shadow: 0 4px 15px rgba(138, 43, 226, 0.4);
        }
        
        .btn-cosmic:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 25px rgba(138, 43, 226, 0.6),
                        0 0 15px rgba(0, 245, 255, 0.3);
        }
        
        .cosmic-input {
            background: rgba(15, 5, 38, 0.5);
            border: 1px solid rgba(138, 43, 226, 0.3);
            color: white;
            border-radius: 12px;
            padding: 0.7rem 1rem;
            transition: all 0.3s;
        }
        
        .cosmic-input:focus {
            background: rgba(15, 5, 38, 0.7);
            border-color: var(--neon-blue);
            box-shadow: 0 0 0 0.25rem rgba(0, 245, 255, 0.25);
            color: white;
        }

        .cosmic-input.is-invalid {
            border-color: var(--danger-glow);
            box-shadow: 0 0 0 0.25rem rgba(255, 68, 68, 0.25);
        }

        .invalid-feedback {
            color: var(--danger-glow);
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }

        .word-counter {
            font-size: 0.75rem;
            text-align: right;
            margin-top: 0.25rem;
            opacity: 0.7;
        }

        .word-counter.warning {
            color: var(--warning-glow);
        }

        .word-counter.danger {
            color: var(--danger-glow);
        }
        
        /* Stars Background */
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
        
        /* Modal Styles */
        .cosmic-modal .modal-content {
            background: linear-gradient(135deg, var(--deep-space), #1a0a38);
            border: 1px solid rgba(138, 43, 226, 0.3);
            border-radius: 20px;
            backdrop-filter: blur(16px);
        }
        
        .notice-date {
            color: var(--neon-blue);
            font-size: 0.9rem;
        }
        
        .notice-priority {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .priority-high {
            background-color: rgba(255, 68, 68, 0.2);
            color: var(--danger-glow);
        }
        
        .priority-medium {
            background-color: rgba(255, 170, 0, 0.2);
            color: var(--warning-glow);
        }
        
        .priority-low {
            background-color: rgba(0, 245, 255, 0.2);
            color: var(--neon-blue);
        }

        /* Confirmation Modal */
        .confirmation-modal .modal-content {
            background: linear-gradient(135deg, var(--deep-space), #1a0a38);
            border: 1px solid rgba(255, 68, 68, 0.3);
            border-radius: 20px;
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
                        Notice Board
                    </h1>
                </div>
                
                <!-- Create Notice Form -->
                <div class="notice-card p-4 mb-4">
                    <h3 class="text-center mb-3" style="color: var(--neon-blue);">
                        <i class="fas fa-plus-circle me-2"></i> Create New Notice
                    </h3>
                    
                    <form action="editNotice" method="POST" class="compact-form" id="createNoticeForm" novalidate>
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="title" class="form-label" style="color: var(--neon-blue);">
                                        <i class="fas fa-heading me-1"></i> Title <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="title" class="form-control cosmic-input" id="title" 
                                           placeholder="Enter notice title" maxlength="100" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="form-group mb-3">
                                    <label for="date" class="form-label" style="color: var(--neon-blue);">
                                        <i class="fas fa-calendar-day me-1"></i> Date <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" name="date" class="form-control cosmic-input" id="date" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            
                            <div class="col-md-3">
                                <div class="form-group mb-3">
                                    <label for="priority" class="form-label" style="color: var(--neon-blue);">
                                        <i class="fas fa-exclamation-circle me-1"></i> Priority <span class="text-danger">*</span>
                                    </label>
                                    <select name="priority" class="form-control cosmic-input" id="priority" required>
                                        <option value="">Select Priority</option>
                                        <option value="high">High</option>
                                        <option value="medium" selected>Medium</option>
                                        <option value="low">Low</option>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="description" class="form-label" style="color: var(--neon-blue);">
                                <i class="fas fa-align-left me-1"></i> Description <span class="text-danger">*</span>
                            </label>
                            <textarea name="description" class="form-control cosmic-input" id="description" rows="3" 
                                      placeholder="Enter notice details (maximum 200 words)..." required></textarea>
                            <div class="word-counter" id="wordCounter">0 / 200 words</div>
                            <div class="invalid-feedback"></div>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-cosmic">
                                <i class="fas fa-paper-plane me-1"></i> Publish Notice
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Notices List -->
                @if($noticeData->isNotEmpty())
                <div class="row">
                    @foreach($noticeData as $notice)
                    <div class="col-md-6 mb-4">
                        <div class="notice-card p-4 h-100">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <span class="notice-priority priority-{{ $notice->priority }}">
                                        {{ ucfirst($notice->priority) }} Priority
                                    </span>
                                </div>
                                <div class="notice-date">
                                    <i class="fas fa-calendar-day me-1"></i>
                                    {{ \Carbon\Carbon::parse($notice->date)->format('M d, Y') }}
                                </div>
                            </div>
                            
                            <h4 class="mb-3">{{ $notice->title }}</h4>
                            <p class="mb-4">{{ $notice->description }}</p>
                            
                            <div class="d-flex justify-content-end">
                                <button class="btn btn-sm btn-outline-primary me-2 edit-notice" 
                                        data-id="{{ $notice->id }}"
                                        data-title="{{ $notice->title }}"
                                        data-date="{{ $notice->date }}"
                                        data-priority="{{ $notice->priority }}"
                                        data-description="{{ $notice->description }}">
                                    <i class="far fa-edit me-1"></i> Update
                                </button>
                                
                                <button type="button" class="btn btn-sm btn-outline-danger delete-notice" 
                                        data-id="{{ $notice->id }}" data-title="{{ $notice->title }}">
                                    <i class="far fa-trash-alt me-1"></i> Delete
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fas fa-bell-slash fa-3x mb-3" style="color: var(--neon-blue);"></i>
                    <h4 class="text-light">No Notices Found</h4>
                    <p class="text-muted">Create your first notice using the form above</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Edit Notice Modal -->
    <div class="modal fade cosmic-modal" id="editNoticeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Notice</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editNoticeForm" method="POST" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="form-group mb-3">
                            <label for="editTitle" class="form-label" style="color: var(--neon-blue);">
                                <i class="fas fa-heading me-1"></i> Title <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="title" class="form-control cosmic-input" id="editTitle" 
                                   maxlength="100" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="editDate" class="form-label" style="color: var(--neon-blue);">
                                        <i class="fas fa-calendar-day me-1"></i> Date <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" name="date" class="form-control cosmic-input" id="editDate" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="editPriority" class="form-label" style="color: var(--neon-blue);">
                                        <i class="fas fa-exclamation-circle me-1"></i> Priority <span class="text-danger">*</span>
                                    </label>
                                    <select name="priority" class="form-control cosmic-input" id="editPriority" required>
                                        <option value="">Select Priority</option>
                                        <option value="high">High</option>
                                        <option value="medium">Medium</option>
                                        <option value="low">Low</option>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label for="editDescription" class="form-label" style="color: var(--neon-blue);">
                                <i class="fas fa-align-left me-1"></i> Description <span class="text-danger">*</span>
                            </label>
                            <textarea name="description" class="form-control cosmic-input" id="editDescription" 
                                      rows="4" required></textarea>
                            <div class="word-counter" id="editWordCounter">0 / 200 words</div>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-cosmic">Update Notice</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade confirmation-modal" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>Confirm Delete
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <p>Are you sure you want to delete the notice:</p>
                    <strong id="deleteNoticeTitle" class="text-warning"></strong>
                    <p class="mt-2 text-muted">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-1"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
    // Initialize stars background
    function createStars() {
        const starsContainer = document.getElementById('stars');
        if (!starsContainer) return;
        
        const starCount = 100;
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

    // Word counter functionality
    function setupWordCounter(textareaId, counterId) {
        const textarea = document.getElementById(textareaId);
        const counter = document.getElementById(counterId);
        
        if (!textarea || !counter) return;

        textarea.addEventListener('input', function() {
            const text = this.value.trim();
            const words = text ? text.split(/\s+/).length : 0;
            const maxWords = 200;
            
            counter.textContent = `${words} / ${maxWords} words`;
            
            // Update counter color
            counter.classList.remove('warning', 'danger');
            if (words > maxWords * 0.8) {
                counter.classList.add('warning');
            }
            if (words > maxWords) {
                counter.classList.add('danger');
            }
        });
    }

    // Form validation for create form
    function validateCreateForm(form) {
        let isValid = true;
        const formData = new FormData(form);
        
        // Title validation
        const title = formData.get('title')?.trim();
        const titleInput = form.querySelector('[name="title"]');
        if (!title || title.length < 3) {
            showFieldError(titleInput, 'Title must be at least 3 characters long');
            isValid = false;
        } else if (title.length > 100) {
            showFieldError(titleInput, 'Title must not exceed 100 characters');
            isValid = false;
        } else {
            clearFieldError(titleInput);
        }

        // Date validation
        const date = formData.get('date');
        const dateInput = form.querySelector('[name="date"]');
        if (!date) {
            showFieldError(dateInput, 'Please select a date');
            isValid = false;
        } else {
            const selectedDate = new Date(date);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            
            if (selectedDate < today) {
                showFieldError(dateInput, 'Date cannot be in the past');
                isValid = false;
            } else {
                clearFieldError(dateInput);
            }
        }

        // Priority validation
        const priority = formData.get('priority');
        const priorityInput = form.querySelector('[name="priority"]');
        if (!priority) {
            showFieldError(priorityInput, 'Please select a priority level');
            isValid = false;
        } else {
            clearFieldError(priorityInput);
        }

        // Description validation
        const description = formData.get('description')?.trim();
        const descriptionInput = form.querySelector('[name="description"]');
        if (!description || description.length < 10) {
            showFieldError(descriptionInput, 'Description must be at least 10 characters long');
            isValid = false;
        } else {
            const words = description.split(/\s+/).length;
            if (words > 200) {
                showFieldError(descriptionInput, 'Description must not exceed 200 words');
                isValid = false;
            } else {
                clearFieldError(descriptionInput);
            }
        }

        return isValid;
    }

    // Form validation for edit form
    function validateEditForm(form) {
        let isValid = true;
        const formData = new FormData(form);
        const originalData = JSON.parse(form.dataset.original || '{}');
        let hasChanges = false;
        
        // Title validation (only if changed)
        const title = formData.get('title')?.trim();
        const titleInput = form.querySelector('[name="title"]');
        if (title !== originalData.title) {
            hasChanges = true;
            if (!title || title.length < 3) {
                showFieldError(titleInput, 'Title must be at least 3 characters long');
                isValid = false;
            } else if (title.length > 100) {
                showFieldError(titleInput, 'Title must not exceed 100 characters');
                isValid = false;
            } else {
                clearFieldError(titleInput);
            }
        }

        // Date validation (only if changed)
        const date = formData.get('date');
        const dateInput = form.querySelector('[name="date"]');
        if (date !== originalData.date) {
            hasChanges = true;
            if (!date) {
                showFieldError(dateInput, 'Please select a date');
                isValid = false;
            } else {
                const selectedDate = new Date(date);
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                
                if (selectedDate < today) {
                    showFieldError(dateInput, 'Date cannot be in the past');
                    isValid = false;
                } else {
                    clearFieldError(dateInput);
                }
            }
        }

        // Priority validation (only if changed)
        const priority = formData.get('priority');
        const priorityInput = form.querySelector('[name="priority"]');
        if (priority !== originalData.priority) {
            hasChanges = true;
            if (!priority) {
                showFieldError(priorityInput, 'Please select a priority level');
                isValid = false;
            } else {
                clearFieldError(priorityInput);
            }
        }

        // Description validation (only if changed)
        const description = formData.get('description')?.trim();
        const descriptionInput = form.querySelector('[name="description"]');
        if (description !== originalData.description) {
            hasChanges = true;
            if (!description || description.length < 10) {
                showFieldError(descriptionInput, 'Description must be at least 10 characters long');
                isValid = false;
            } else {
                const words = description.split(/\s+/).length;
                if (words > 200) {
                    showFieldError(descriptionInput, 'Description must not exceed 200 words');
                    isValid = false;
                } else {
                    clearFieldError(descriptionInput);
                }
            }
        }

        // Check if any changes were made
        if (!hasChanges) {
            showAlert('warning', 'No Changes', 'You haven\'t made any changes to the notice');
            isValid = false;
        }

        return isValid;
    }

    function showFieldError(input, message) {
        if (!input) return;
        input.classList.add('is-invalid');
        const feedback = input.parentNode.querySelector('.invalid-feedback');
        if (feedback) {
            feedback.textContent = message;
        }
    }

    function clearFieldError(input) {
        if (!input) return;
        input.classList.remove('is-invalid');
        const feedback = input.parentNode.querySelector('.invalid-feedback');
        if (feedback) {
            feedback.textContent = '';
        }
    }

    // Initialize modals
    const editModal = new bootstrap.Modal(document.getElementById('editNoticeModal'));
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
    
    // Edit notice functionality
    document.querySelectorAll('.edit-notice').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const title = this.getAttribute('data-title');
            const date = this.getAttribute('data-date');
            const priority = this.getAttribute('data-priority');
            const description = this.getAttribute('data-description');
            
            // Set form action
            const editForm = document.getElementById('editNoticeForm');
            editForm.action = `updateNotice/${id}`;
            
            // Store original data
            editForm.dataset.original = JSON.stringify({
                title: title,
                date: date,
                priority: priority,
                description: description
            });
            
            // Populate form fields
            document.getElementById('editTitle').value = title;
            document.getElementById('editDate').value = date;
            document.getElementById('editPriority').value = priority;
            document.getElementById('editDescription').value = description;
            
            // Update word counter
            const words = description.trim() ? description.trim().split(/\s+/).length : 0;
            document.getElementById('editWordCounter').textContent = `${words} / 200 words`;
            
            // Show modal
            editModal.show();
        });
    });

    // Delete notice functionality
    document.querySelectorAll('.delete-notice').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const title = this.getAttribute('data-title');
            
            document.getElementById('deleteNoticeTitle').textContent = title;
            document.getElementById('deleteForm').action = `deleteNotice/${id}`;
            
            deleteModal.show();
        });
    });

    // Form submissions
    document.getElementById('createNoticeForm').addEventListener('submit', function(e) {
        e.preventDefault();
        if (validateCreateForm(this)) {
            showAlert('info', 'Processing...', 'Creating your notice...');
            this.submit();
        }
    });

    document.getElementById('editNoticeForm').addEventListener('submit', function(e) {
        e.preventDefault();
        if (validateEditForm(this)) {
            showAlert('info', 'Processing...', 'Updating your notice...');
            this.submit();
        }
    });

    document.getElementById('deleteForm').addEventListener('submit', function(e) {
        showAlert('info', 'Processing...', 'Deleting notice...');
    });
    
    // Initialize components
    createStars();
    setupWordCounter('description', 'wordCounter');
    setupWordCounter('editDescription', 'editWordCounter');
    
    // Set default date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('date').value = today;
    
    // Session alerts (Laravel integration)
    @if(session('success'))
        setTimeout(() => showAlert('success', 'Success!', '{{ session('success') }}'), 500);
    @endif
    
    @if(session('error'))
        setTimeout(() => showAlert('danger', 'Error!', '{{ session('error') }}'), 500);
    @endif

    @if(session('updated'))
        setTimeout(() => showAlert('success', 'Updated!', 'Notice has been updated successfully'), 500);
    @endif

    @if(session('deleted'))
        setTimeout(() => showAlert('success', 'Deleted!', 'Notice has been deleted successfully'), 500);
    @endif

    @if($errors->any())
        setTimeout(() => {
            @foreach($errors->all() as $error)
                showAlert('danger', 'Validation Error', '{{ $error }}');
            @endforeach
        }, 500);
    @endif
});

// Alert system
function showAlert(type, title, message, duration = 5000) {
    const container = document.getElementById('alertContainer');
    if (!container) return;
    
    const alert = document.createElement('div');
    alert.className = `cosmic-alert cosmic-alert-${type}`;
    alert.innerHTML = `
        <div class="d-flex align-items-start">
            <i class="fas ${getIcon(type)} alert-icon"></i>
            <div class="flex-grow-1">
                <div class="alert-title">${title}</div>
                <div class="alert-message">${message}</div>
            </div>
            <button class="alert-close">&times;</button>
        </div>
        <div class="alert-progress" style="--duration: ${duration}ms;"></div>
    `;
    
    container.appendChild(alert);
    
    // Auto dismiss
    const timeout = setTimeout(() => {
        if (alert.parentNode) {
            alert.style.animation = 'slideOutRight 0.4s ease-in-out forwards';
            setTimeout(() => alert.remove(), 400);
        }
    }, duration);
    
    // Manual dismiss
    alert.querySelector('.alert-close').addEventListener('click', () => {
        clearTimeout(timeout);
        alert.style.animation = 'slideOutRight 0.4s ease-in-out forwards';
        setTimeout(() => alert.remove(), 400);
    });
    
    function getIcon(type) {
        const icons = {
            'success': 'fa-check-circle',
            'danger': 'fa-times-circle',
            'warning': 'fa-exclamation-triangle',
            'info': 'fa-info-circle'
        };
        return icons[type] || 'fa-info-circle';
    }
}

// Add slide out animation
const style = document.createElement('style');
style.textContent = `
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);
</script>
</body>
</html>