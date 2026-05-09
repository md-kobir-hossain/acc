<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Panel Registration</title>
    <link rel="icon" type="image/png" href="{{ asset('images/acc-club.jpg') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}"> 
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #7e8ba3 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><rect width="100" height="100" fill="none"/><path d="M0 0L50 50L0 100M50 0L100 50L50 100" stroke="rgba(255,255,255,0.03)" stroke-width="1"/></svg>');
            background-size: 100px 100px;
        }

        .form-container {
            background: white;
            border-radius: 12px;
            padding: 50px;
            width: 100%;
            max-width: 700px;
            position: relative;
            z-index: 10;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-height: 90vh;
            overflow-y: auto;
        }

        .form-header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 25px;
            border-bottom: 2px solid #e5e7eb;
        }

        .form-header h1 {
            color: #1e3a8a;
            font-size: 2em;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .form-header p {
            color: #6b7280;
            font-size: 0.95em;
            font-weight: 400;
        }

        .required-note {
            color: #dc2626;
            font-size: 0.875em;
            margin-bottom: 25px;
            padding: 12px;
            background: #fef2f2;
            border-left: 4px solid #dc2626;
            border-radius: 4px;
        }

        .form-group {
            margin-bottom: 28px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-weight: 600;
            font-size: 0.95em;
        }

        .form-group label .required {
            color: #dc2626;
            margin-left: 3px;
        }

        .form-group label .optional {
            color: #9ca3af;
            font-weight: 400;
            font-size: 0.85em;
            margin-left: 5px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-group input[type="text"],
        .form-group input[type="file"],
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #d1d5db;
            border-radius: 8px;
            font-size: 0.95em;
            color: #1f2937;
            background: #ffffff;
            transition: all 0.3s ease;
            outline: none;
            font-family: 'Inter', sans-serif;
        }

        .form-group select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23374151' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            padding-right: 45px;
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
            line-height: 1.6;
        }

        .form-group input[type="file"] {
            padding: 12px 16px;
            cursor: pointer;
            font-size: 0.9em;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #9ca3af;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-group input.error,
        .form-group textarea.error,
        .form-group select.error {
            border-color: #dc2626;
        }

        .form-group input.error:focus,
        .form-group textarea.error:focus,
        .form-group select.error:focus {
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        }

        .form-group input.valid,
        .form-group textarea.valid,
        .form-group select.valid {
            border-color: #059669;
        }

        .profile-picture-preview {
            width: 120px;
            height: 120px;
            border-radius: 8px;
            background-color: #f3f4f6;
            border: 2px solid #d1d5db;
            margin: 15px auto 0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .profile-picture-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        .profile-picture-preview .placeholder-icon {
            font-size: 3em;
            color: #9ca3af;
        }

        .file-info {
            margin-top: 8px;
            font-size: 0.85em;
            color: #6b7280;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            background: #1e3a8a;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 35px;
            letter-spacing: 0.3px;
        }

        .submit-btn:hover:not(:disabled) {
            background: #1e40af;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(30, 58, 138, 0.3);
        }

        .submit-btn:active:not(:disabled) {
            transform: translateY(0);
        }

        .submit-btn:disabled {
            background: #9ca3af;
            cursor: not-allowed;
        }

        .submit-btn.loading {
            position: relative;
            color: transparent;
        }

        .submit-btn.loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top: 3px solid white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            transform: translate(-50%, -50%);
        }

        @keyframes spin {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }

        .error-message {
            color: #dc2626;
            font-size: 0.85em;
            margin-top: 6px;
            display: none;
            font-weight: 500;
        }

        .error-message.active {
            display: block;
        }

        .error-message i {
            margin-right: 4px;
        }

        .success-message {
            background: #ecfdf5;
            border: 2px solid #059669;
            color: #065f46;
            padding: 16px 20px;
            border-radius: 8px;
            margin-top: 25px;
            text-align: center;
            display: none;
            font-weight: 500;
            font-size: 0.95em;
        }

        .success-message i {
            margin-right: 8px;
            color: #059669;
        }

        .progress-bar-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: rgba(209, 213, 219, 0.5);
            z-index: 1000;
        }

        .progress-bar {
            height: 100%;
            background: #2563eb;
            width: 0%;
            transition: width 0.3s ease;
        }

        .char-count {
            text-align: right;
            font-size: 0.8em;
            color: #6b7280;
            margin-top: 4px;
        }

        .char-count.warning {
            color: #dc2626;
        }

        .helper-text {
            font-size: 0.85em;
            color: #6b7280;
            margin-top: 6px;
            line-height: 1.4;
        }

        @media (max-width: 768px) {
            .form-container {
                padding: 30px 20px;
                margin: 10px;
            }
            
            .form-header h1 {
                font-size: 1.75em;
            }

            .form-group input[type="text"],
            .form-group input[type="file"],
            .form-group textarea,
            .form-group select {
                font-size: 16px; /* Prevent zoom on iOS */
            }
        }

        /* Custom scrollbar */
        .form-container::-webkit-scrollbar {
            width: 8px;
        }

        .form-container::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 4px;
        }

        .form-container::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .form-container::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>
<body>

<div class="progress-bar-container">
    <div class="progress-bar" id="progressBar"></div>
</div>

<div class="form-container">
    <div class="form-header">
        <h1>Faculty Panel Registration</h1>
        <p>Please complete the form below to register for the faculty panel</p>
    </div>

    <div class="required-note">
        <i class="fas fa-info-circle"></i> Fields marked with <span style="color: #dc2626;">*</span> are required
    </div>
    
    <form id="facultyForm" action="{{ route('uploadTeacherPanel') }}" method="POST" enctype="multipart/form-data">
        @csrf 
        <div class="error-message" id="formGeneralError"></div>

        <div class="form-group">
            <label for="timeperiod">
                Academic Session / Time Period<span class="required">*</span>
            </label>
            <div class="input-wrapper">
                <input 
                    type="text" 
                    id="timeperiod" 
                    name="timeperiod" 
                    placeholder="e.g., 2023-2024, Spring 2024, Fall 2023-2024"
                    maxlength="50"
                    required>
            </div>
            <div class="helper-text">Enter the academic session or time period for this role</div>
            <div class="error-message" id="timeperiodError"></div>
        </div>

        <div class="form-group">
            <label for="name">
                Full Name<span class="required">*</span>
            </label>
            <div class="input-wrapper">
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    placeholder="Enter your full name as per official records"
                    maxlength="100"
                    required>
            </div>
            <div class="helper-text">Please enter your complete name (First Name, Middle Name, Last Name)</div>
            <div class="error-message" id="nameError"></div>
        </div>

        <div class="form-group">
            <label for="image">
                Profile Photograph<span class="required">*</span>
            </label>
            <div class="input-wrapper">
                <input 
                    type="file" 
                    id="image" 
                    name="image" 
                    accept="image/jpeg,image/jpg,image/png,image/webp"
                    required>
            </div>
            <div class="file-info">
                <i class="fas fa-info-circle"></i> Accepted formats: JPEG, PNG, WEBP | Maximum size: 2MB | Recommended: Professional headshot with neutral background
            </div>
            <div class="profile-picture-preview" id="profilePicturePreview">
                <span class="placeholder-icon"><i class="fas fa-user"></i></span>
                <img id="previewImage" src="#" alt="Profile Picture Preview">
            </div>
            <div class="error-message" id="imageError"></div>
        </div>

        <div class="form-group">
            <label for="role_on_club">
                Role in Club/Organization<span class="required">*</span>
            </label>
            <div class="input-wrapper">
                <select id="role_on_club" name="role_on_club" required>
                    <option value="">-- Select Role --</option>
                    <option value="Advisor">Advisor</option>
                    <option value="Faculty Advisor">Faculty Advisor</option>
                    <option value="Mentor">Mentor</option>
                    <option value="Coordinator">Coordinator</option>
                    <option value="Supervisor">Supervisor</option>
                    <option value="Moderator">Moderator</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="error-message" id="role_on_clubError"></div>
        </div>

        <div class="form-group" id="customRoleGroup" style="display: none;">
            <label for="custom_role_on_club">
                Specify Your Role<span class="required">*</span>
            </label>
            <div class="input-wrapper">
                <input 
                    type="text" 
                    id="custom_role_on_club" 
                    name="custom_role_on_club" 
                    placeholder="Enter your specific role"
                    maxlength="100">
            </div>
            <div class="error-message" id="custom_role_on_clubError"></div>
        </div>

        <div class="form-group">
            <label for="department">
                Department<span class="required">*</span>
            </label>
            <div class="input-wrapper">
                <input 
                    type="text" 
                    id="department" 
                    name="department" 
                    placeholder="e.g., Computer Science, Electrical Engineering, Business Administration"
                    maxlength="100"
                    required>
            </div>
            <div class="helper-text">Enter your academic department or faculty</div>
            <div class="error-message" id="departmentError"></div>
        </div>

        <div class="form-group">
            <label for="role_on_dept">
                Academic Position/Designation<span class="required">*</span>
            </label>
            <div class="input-wrapper">
                <select id="role_on_dept" name="role_on_dept" required>
                    <option value="">-- Select Position --</option>
                    <option value="Professor">Professor</option>
                    <option value="Associate Professor">Associate Professor</option>
                    <option value="Assistant Professor">Assistant Professor</option>
                    <option value="Lecturer">Lecturer</option>
                    <option value="Senior Lecturer">Senior Lecturer</option>
                    <option value="Adjunct Professor">Adjunct Professor</option>
                    <option value="Visiting Faculty">Visiting Faculty</option>
                    <option value="Department Head">Department Head</option>
                    <option value="Dean">Dean</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="error-message" id="role_on_deptError"></div>
        </div>

        <div class="form-group" id="customDeptRoleGroup" style="display: none;">
            <label for="custom_role_on_dept">
                Specify Your Position<span class="required">*</span>
            </label>
            <div class="input-wrapper">
                <input 
                    type="text" 
                    id="custom_role_on_dept" 
                    name="custom_role_on_dept" 
                    placeholder="Enter your specific position"
                    maxlength="100">
            </div>
            <div class="error-message" id="custom_role_on_deptError"></div>
        </div>

        <div class="form-group">
            <label for="message">
                Message to Students<span class="optional">(Optional)</span>
            </label>
            <div class="input-wrapper">
                <textarea 
                    id="message" 
                    name="message" 
                    placeholder="Share your thoughts, guidance, or words of encouragement for students..."
                    maxlength="1000"></textarea>
            </div>
            <div class="char-count">
                <span id="charCount">0</span> / 1000 characters
            </div>
            <div class="error-message" id="messageError"></div>
        </div>

        <button type="submit" class="submit-btn" id="submitBtn">
            Submit Registration
        </button>
        
        <div class="success-message" id="successMessage">
            <i class="fas fa-check-circle"></i>
            Your faculty profile has been successfully submitted for review. Thank you for your registration.
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
    const MAX_IMAGE_SIZE = 2 * 1024 * 1024; // 2MB
    const ALLOWED_IMAGE_TYPES = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
    const form = document.getElementById('facultyForm');
    const progressBar = document.getElementById('progressBar');
    const imageInput = document.getElementById('image');
    const previewImage = document.getElementById('previewImage');
    const placeholderIcon = document.querySelector('.placeholder-icon');
    const successMessage = document.getElementById('successMessage');
    const submitBtn = document.getElementById('submitBtn');
    const messageTextarea = document.getElementById('message');
    const charCount = document.getElementById('charCount');
    const roleOnClubSelect = document.getElementById('role_on_club');
    const customRoleGroup = document.getElementById('customRoleGroup');
    const customRoleInput = document.getElementById('custom_role_on_club');
    const roleOnDeptSelect = document.getElementById('role_on_dept');
    const customDeptRoleGroup = document.getElementById('customDeptRoleGroup');
    const customDeptRoleInput = document.getElementById('custom_role_on_dept');

    // Character counter for message
    messageTextarea.addEventListener('input', function() {
        const count = this.value.length;
        charCount.textContent = count;
        
        if (count > 950) {
            charCount.parentElement.classList.add('warning');
        } else {
            charCount.parentElement.classList.remove('warning');
        }
    });

    // Show custom role input when "Other" is selected
    roleOnClubSelect.addEventListener('change', function() {
        if (this.value === 'Other') {
            customRoleGroup.style.display = 'block';
            customRoleInput.required = true;
        } else {
            customRoleGroup.style.display = 'none';
            customRoleInput.required = false;
            customRoleInput.value = '';
            hideError('custom_role_on_clubError');
        }
    });

    roleOnDeptSelect.addEventListener('change', function() {
        if (this.value === 'Other') {
            customDeptRoleGroup.style.display = 'block';
            customDeptRoleInput.required = true;
        } else {
            customDeptRoleGroup.style.display = 'none';
            customDeptRoleInput.required = false;
            customDeptRoleInput.value = '';
            hideError('custom_role_on_deptError');
        }
    });

    // Image preview and validation
    imageInput.addEventListener('change', function(event) {
        const file = event.target.files[0];

        if (file) {
            // Validate image type
            if (!ALLOWED_IMAGE_TYPES.includes(file.type)) {
                showSweetAlert('Invalid File Type', 'Please upload a valid image file (JPEG, PNG, or WEBP)', 'error');
                showError('imageError', 'Only JPEG, PNG, and WEBP formats are accepted');
                this.value = '';
                resetPreview();
                this.classList.add('error');
                return;
            }

            // Validate image size
            if (file.size > MAX_IMAGE_SIZE) {
                showSweetAlert('File Too Large', 'Image size must not exceed 2MB. Please compress or choose a smaller image.', 'error');
                showError('imageError', 'Image size must be less than 2MB');
                this.value = '';
                resetPreview();
                this.classList.add('error');
                return;
            }

            // Show preview
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewImage.style.display = 'block';
                placeholderIcon.style.display = 'none';
                hideError('imageError');
                imageInput.classList.remove('error');
                imageInput.classList.add('valid');
            }
            reader.readAsDataURL(file);
        } else {
            resetPreview();
        }

        updateProgress();
    });

    function resetPreview() {
        previewImage.style.display = 'none';
        placeholderIcon.style.display = 'inline';
    }

    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();

        // Clear all previous errors
        document.querySelectorAll('.error-message').forEach(el => {
            el.textContent = '';
            el.classList.remove('active');
        });
        document.querySelectorAll('input, textarea, select').forEach(el => {
            el.classList.remove('error');
        });

        if (validateForm()) {
            submitBtn.disabled = true;
            submitBtn.classList.add('loading');

            const formData = new FormData(form);

            // Handle custom roles
            if (roleOnClubSelect.value === 'Other' && customRoleInput.value.trim()) {
                formData.set('role_on_club', customRoleInput.value.trim());
            }
            if (roleOnDeptSelect.value === 'Other' && customDeptRoleInput.value.trim()) {
                formData.set('role_on_dept', customDeptRoleInput.value.trim());
            }

            fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(errorData => {
                            throw new Error(JSON.stringify(errorData));
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    showSweetAlert('Success', 'Your faculty profile has been successfully submitted for review.', 'success');
                    successMessage.style.display = 'block';
                    submitBtn.classList.remove('loading');
                    submitBtn.disabled = false;

                    // Reset form after 3 seconds
                    setTimeout(function() {
                        form.reset();
                        resetPreview();
                        customRoleGroup.style.display = 'none';
                        customDeptRoleGroup.style.display = 'none';
                        successMessage.style.display = 'none';
                        charCount.textContent = '0';
                        document.querySelectorAll('.error-message').forEach(el => {
                            el.textContent = '';
                            el.classList.remove('active');
                        });
                        document.querySelectorAll('input, textarea, select').forEach(el => {
                            el.classList.remove('valid', 'error');
                        });
                        progressBar.style.width = '0%';
                    }, 3000);
                })
                .catch(error => {
                    console.error('Fetch Error:', error);
                    submitBtn.classList.remove('loading');
                    submitBtn.disabled = false;

                    try {
                        const errorDetails = JSON.parse(error.message);
                        if (errorDetails.errors) {
                            let firstError = null;
                            for (const field in errorDetails.errors) {
                                const errorId = field + 'Error';
                                const inputElement = document.getElementById(field);
                                showError(errorId, errorDetails.errors[field][0]);
                                if (inputElement) {
                                    inputElement.classList.add('error');
                                    if (!firstError) firstError = inputElement;
                                }
                            }
                            showSweetAlert('Validation Error', 'Please correct the highlighted fields and try again.', 'error');
                            if (firstError) {
                                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }
                        } else {
                            showSweetAlert('Error', errorDetails.message || 'An error occurred while submitting the form.', 'error');
                        }
                    } catch (parseError) {
                        showSweetAlert('Error', 'An unexpected error occurred. Please try again later.', 'error');
                    }
                });
        }
    });

    // Real-time validation
    form.querySelectorAll('input, textarea, select').forEach(input => {
        input.addEventListener('input', function() {
            const errorId = this.id + 'Error';
            if (this.id !== 'image') {
                hideError(errorId);
                validateField(this);
            }
            updateProgress();
        });

        input.addEventListener('blur', function() {
            validateField(this);
        });
    });

    function validateField(field) {
        const errorId = field.id + 'Error';
        let isValid = true;

        // Skip validation for optional fields if empty
        if (!field.required && field.value.trim() === '') {
            field.classList.remove('error', 'valid');
            return true;
        }

        // Required field validation
        if (field.required && field.value.trim() === '') {
            showError(errorId, 'This field is required');
            field.classList.add('error');
            field.classList.remove('valid');
            return false;
        }

        // Name validation
        if (field.id === 'name') {
            const namePattern = /^[a-zA-Z\s.'-]+$/;
            if (!namePattern.test(field.value.trim())) {
                showError(errorId, 'Please enter a valid name (letters, spaces, and basic punctuation only)');
                field.classList.add('error');
                field.classList.remove('valid');
                return false;
            }
            if (field.value.trim().length < 3) {
                showError(errorId, 'Name must be at least 3 characters long');
                field.classList.add('error');
                field.classList.remove('valid');
                return false;
            }
        }

        // Time period validation
        if (field.id === 'timeperiod') {
            if (field.value.trim().length < 4) {
                showError(errorId, 'Please enter a valid time period');
                field.classList.add('error');
                field.classList.remove('valid');
                return false;
            }
        }

        // Department validation
        if (field.id === 'department') {
            if (field.value.trim().length < 2) {
                showError(errorId, 'Please enter a valid department name');
                field.classList.add('error');
                field.classList.remove('valid');
                return false;
            }
        }

        // Custom role validation
        if ((field.id === 'custom_role_on_club' || field.id === 'custom_role_on_dept') && field.required) {
            if (field.value.trim().length < 2) {
                showError(errorId, 'Please specify your role');
                field.classList.add('error');
                field.classList.remove('valid');
                return false;
            }
        }

        // Select validation
        if (field.tagName === 'SELECT' && field.required) {
            if (field.value === '') {
                showError(errorId, 'Please select an option');
                field.classList.add('error');
                field.classList.remove('valid');
                return false;
            }
        }

        hideError(errorId);
        field.classList.remove('error');
        field.classList.add('valid');
        return true;
    }

    function validateForm() {
        let isValid = true;
        hideError('formGeneralError');

        // Validate all required fields
        const requiredFields = ['timeperiod', 'name', 'image', 'role_on_club', 'department', 'role_on_dept'];
        
        requiredFields.forEach(fieldId => {
            const input = document.getElementById(fieldId);
            if (!input) return;

            if (input.type === 'file') {
                if (!input.files.length) {
                    showError(`${fieldId}Error`, 'Profile photograph is required');
                    input.classList.add('error');
                    isValid = false;
                }
            } else if (input.tagName === 'SELECT') {
                if (input.value === '') {
                    showError(`${fieldId}Error`, 'Please select an option');
                    input.classList.add('error');
                    isValid = false;
                }
            } else {
                if (!validateField(input)) {
                    isValid = false;
                }
            }
        });

        // Validate custom roles if "Other" is selected
        if (roleOnClubSelect.value === 'Other') {
            if (!validateField(customRoleInput)) {
                isValid = false;
            }
        }

        if (roleOnDeptSelect.value === 'Other') {
            if (!validateField(customDeptRoleInput)) {
                isValid = false;
            }
        }

        // Validate image
        if (imageInput.files.length) {
            const file = imageInput.files[0];
            
            if (!ALLOWED_IMAGE_TYPES.includes(file.type)) {
                showError('imageError', 'Only JPEG, PNG, and WEBP formats are accepted');
                imageInput.classList.add('error');
                isValid = false;
            }
            
            if (file.size > MAX_IMAGE_SIZE) {
                showError('imageError', 'Image size must be less than 2MB');
                imageInput.classList.add('error');
                isValid = false;
            }
        }

        if (!isValid) {
            showSweetAlert('Validation Error', 'Please fill in all required fields correctly before submitting.', 'error');
            showError('formGeneralError', 'Please correct the errors in the form');
            
            // Scroll to first error
            const firstError = document.querySelector('.error');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        return isValid;
    }

    function updateProgress() {
        const inputs = Array.from(form.querySelectorAll('input[required], select[required], textarea'));
        const totalInputs = inputs.length;
        let filledCount = 0;

        inputs.forEach(input => {
            if (input.type === 'file') {
                if (input.files.length > 0) filledCount++;
            } else if (input.tagName === 'SELECT') {
                if (input.value !== '') filledCount++;
            } else {
                if (input.value.trim() !== '') filledCount++;
            }
        });

        const progress = (filledCount / totalInputs) * 100;
        progressBar.style.width = progress + '%';
    }

    function showError(id, message) {
        const errorElement = document.getElementById(id);
        if (errorElement) {
            errorElement.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
            errorElement.classList.add('active');
        }
    }

    function hideError(id) {
        const errorElement = document.getElementById(id);
        if (errorElement) {
            errorElement.textContent = '';
            errorElement.classList.remove('active');
        }
    }

    function showSweetAlert(title, text, icon) {
        Swal.fire({
            title: title,
            text: text,
            icon: icon,
            confirmButtonColor: '#1e3a8a',
            confirmButtonText: 'OK',
            customClass: {
                confirmButton: 'swal-button'
            }
        });
    }

    // Initial progress update
    updateProgress();
});
</script>
</body>
</html>