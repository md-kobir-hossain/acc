<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit About Section</title>
    <link rel="icon" type="image/png" href="{{ asset('images/acc-club.jpg') }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            line-height: 1.6;
        }

        .editAboutData {
            background: linear-gradient(135deg, #0f1419 0%, #1a202c 25%, #2d3748 50%, #1a202c 75%, #0f1419 100%);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 2.5rem;
            max-width: 700px;
            width: 100%;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5), 
                        0 15px 35px rgba(0, 0, 0, 0.3),
                        inset 0 1px 0 rgba(255, 255, 255, 0.08),
                        inset 0 0 20px rgba(59, 130, 246, 0.03);
            border: 1px solid rgba(75, 85, 99, 0.4);
            position: relative;
            overflow: hidden;
        }

       .editAboutData::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #ff0000, #800000, #ff4500, #b22222);
            background-size: 300% 100%;
            animation: borderFlow 5s linear infinite;
        }

        .editAboutData::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 20%, rgba(59, 130, 246, 0.05) 0%, transparent 50%),
                        radial-gradient(circle at 80% 80%, rgba(139, 92, 246, 0.03) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
        }

        @keyframes borderFlow {
            0% { background-position: 0% 0; }
            100% { background-position: 300% 0; }
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid rgba(75, 85, 99, 0.3);
            position: relative;
            z-index: 1;
        }

        .form-title {
            font-size: 2rem;
            font-weight: 700;
            color: #f9fafb;
            margin-bottom: 0.5rem;
            letter-spacing: -0.025em;
        }

        .form-subtitle {
            color: #9ca3af;
            font-size: 1rem;
            font-weight: 400;
        }

        .input-group {
            margin-bottom: 1.75rem;
            position: relative;
            z-index: 1;
        }

        .input-wrapper {
            position: relative;
            border-radius: 8px;
            border: 2px solid #4b5563;
            background: #374151;
            transition: all 0.2s ease-in-out;
        }

        .input-wrapper:focus-within {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }

        .floating-label {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 1rem;
            font-weight: 500;
            pointer-events: none;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 2;
            background: linear-gradient(135deg, #0f1419 0%, #1a202c 25%, #2d3748 50%, #1a202c 75%, #0f1419 100%);
            padding: 0 4px;
        }

        .form-input {
            width: 100%;
            padding: 16px;
            background: transparent;
            border: none;
            outline: none;
            font-size: 1rem;
            font-weight: 400;
            color: #f9fafb;
            font-family: inherit;
            position: relative;
            z-index: 1;
        }

        .form-input::placeholder {
            color: transparent;
        }

        .input-wrapper:focus-within .floating-label,
        .form-input:focus + .floating-label,
        .form-input:not(:placeholder-shown) + .floating-label {
            top: -12px;
            font-size: 0.875rem;
            color: #3b82f6;
            font-weight: 600;
        }

        .description-input {
            min-height: 120px;
            resize: vertical;
            padding-top: 20px;
            font-family: inherit;
        }

        .word-count {
            font-size: 0.875rem;
            color: #9ca3af;
            text-align: right;
            margin-top: 8px;
            font-weight: 500;
        }

        .word-count.warning {
            color: #ef4444;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            background: #3b82f6;
            border: none;
            border-radius: 8px;
            color: #ffffff;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            margin-top: 1rem;
            position: relative;
            overflow: hidden;
        }

        .submit-btn:hover {
            background: #2563eb;
            transform: translateY(-1px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3), 
                        0 4px 6px -2px rgba(0, 0, 0, 0.2);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .submit-btn:disabled {
            background: #9ca3af;
            cursor: not-allowed;
            transform: none;
        }

        .smart-alert {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #064e3b;
            color: #d1fae5;
            border: 1px solid #065f46;
            border-radius: 8px;
            padding: 16px 20px;
            margin-bottom: 24px;
            font-family: inherit;
            animation: slideIn 0.3s ease-out;
            position: relative;
        }

        .success-alert .icon {
            font-size: 18px;
            margin-right: 12px;
            color: #10b981;
            font-weight: 600;
        }

        .success-alert .message {
            flex-grow: 1;
            font-size: 0.9375rem;
            font-weight: 500;
        }

        .success-alert .close-btn {
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            color: #d1fae5;
            margin-left: 12px;
            transition: opacity 0.2s ease;
            padding: 4px;
        }

        .success-alert .close-btn:hover {
            opacity: 0.7;
        }

        @keyframes slideIn {
            from {
                transform: translateY(-10px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @media (max-width: 640px) {
            .editAboutData {
                padding: 1.5rem;
                margin: 1rem;
            }
            
            .form-title {
                font-size: 1.75rem;
            }
        }

        /* Loading state */
        .submit-btn.loading {
            background: #6b7280;
            pointer-events: none;
        }

        .submit-btn.success {
            background: #059669;
        }

        /* Focus indicators for accessibility */
        .submit-btn:focus {
            outline: 2px solid #3b82f6;
            outline-offset: 2px;
        }

        .form-input:focus {
            outline: none;
        }

        /* Professional input styles */
        .form-input:invalid:not(:focus):not(:placeholder-shown) + .floating-label {
            color: #dc2626;
        }

        .input-wrapper:has(.form-input:invalid:not(:focus):not(:placeholder-shown)) {
            border-color: #dc2626;
        }
    </style>
</head>
<body>

@if(session('success'))
    <div class="smart-alert success-alert">
        <span class="icon">✓</span>
        <span class="message">{{ session('success') }}</span>
        <span class="close-btn" onclick="this.parentElement.style.display='none';">&times;</span>
    </div>
@endif

    <div class="editAboutData">
        <div class="form-header">
            <h1 class="form-title">Edit About Section</h1>
            <p class="form-subtitle">Update your organization's information</p>
        </div>
        
        @if($aboutData)
            <form id="profileForm" method="POST" action="{{ route('about.update', $aboutData->id) }}">
                @csrf
                @method('PUT')

                <div class="input-group">
                    <div class="input-wrapper">
                        <input type="text" id="title" name="title" class="form-input" placeholder="Enter your title" value="{{ $aboutData->title }}" required>
                        <label for="title" class="floating-label">Title</label>
                    </div>
                </div>
                
                <div class="input-group">
                    <div class="input-wrapper">
                        <textarea id="description" name="description" class="form-input description-input" placeholder="Tell us about your organization" required>{{ $aboutData->description }}</textarea>
                        <label for="description" class="floating-label mt-0">Description</label>
                    </div>
                    <div class="word-count" id="wordCount">Words: 0 / 500</div>
                </div>
                
                <button type="submit" class="submit-btn" id="submitBtn">
                    Save Changes
                </button>
            </form>
        @endif
    </div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('profileForm');
    const submitBtn = document.getElementById('submitBtn');
    const description = document.getElementById('description');
    const wordCountDisplay = document.getElementById('wordCount');

    // Word count functionality
    function updateWordCount() {
        const text = description.value.trim();
        const words = text.split(/\s+/).filter(word => word.length > 0);
        const count = words.length;

        wordCountDisplay.textContent = `Words: ${count} / 500`;

        if (count > 500) {
            wordCountDisplay.classList.add('warning');
            submitBtn.disabled = true;
        } else {
            wordCountDisplay.classList.remove('warning');
            submitBtn.disabled = false;
        }

        return count;
    }

    // Live update as user types
    description.addEventListener('input', updateWordCount);

    // Form submission handling
    form.addEventListener('submit', function (e) {
        const wordCount = updateWordCount();
        if (wordCount > 500) {
            e.preventDefault();
            alert('Description cannot exceed 500 words. Please reduce the content.');
            return;
        }

        // Loading state
        submitBtn.classList.add('loading');
        submitBtn.textContent = 'Saving...';
        submitBtn.disabled = true;

        // Simulate processing time for better UX
        setTimeout(() => {
            submitBtn.classList.remove('loading');
            submitBtn.classList.add('success');
            submitBtn.textContent = '✓ Saved Successfully';
        }, 800);
    });

    // Enhanced input interactions
    const inputs = document.querySelectorAll('.form-input');
    inputs.forEach(input => {
        // Add subtle focus animations
        input.addEventListener('focus', function () {
            this.closest('.input-wrapper').style.transform = 'translateY(-1px)';
        });

        input.addEventListener('blur', function () {
            this.closest('.input-wrapper').style.transform = 'translateY(0)';
        });
    });

    // Initialize word count on page load
    updateWordCount();

    // Auto-hide success alert after 5 seconds
    const successAlert = document.querySelector('.success-alert');
    if (successAlert) {
        setTimeout(() => {
            successAlert.style.opacity = '0';
            setTimeout(() => {
                successAlert.style.display = 'none';
            }, 300);
        }, 5000);
    }
});
</script>

</body>
</html>