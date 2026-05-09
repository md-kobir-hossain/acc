<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Executive Team Management</title>
    <link rel="icon" type="image/png" href="{{ asset('images/acc-club.jpg') }}">
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        min-height: 100vh;
        padding: 20px;
        color: #333;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 24px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        overflow: hidden;
        animation: slideUp 0.8s ease-out;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .header {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        padding: 40px;
        text-align: center;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .header-back-btn {
        position: absolute;
        left: 40px;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255, 255, 255, 0.3);
        color: white;
        padding: 12px 24px;
        border-radius: 50px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        z-index: 10;
    }

    .header-back-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateY(-50%) translateX(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .header-back-btn:active {
        transform: translateY(-50%) translateX(-2px);
    }

    .header::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        animation: shimmer 3s infinite;
    }

    @keyframes shimmer {
        0% {
            left: -100%;
        }

        100% {
            left: 100%;
        }
    }

    .header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 10px;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    .header p {
        font-size: 1.1rem;
        opacity: 0.9;
    }

    .form-container {
        padding: 40px;
    }

    .executive-card {
        background: white;
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .executive-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }

    .executive-card:hover::before {
        transform: scaleX(1);
    }

    .card-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .role-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 18px;
    }

    .president {
        background: linear-gradient(135deg, #667eea, #764ba2);
    }

    .vice-president {
        background: linear-gradient(135deg, #f093fb, #f5576c);
    }

    .treasurer {
        background: linear-gradient(135deg, #4facfe, #00f2fe);
    }

    .general-secretary {
        background: linear-gradient(135deg, #fa709a, #fee140);
    }

    .joint-general-secretary {
        background: linear-gradient(135deg, #30cfd0, #330867);
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }

    .form-group {
        position: relative;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #4a5568;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-input {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 16px;
        transition: all 0.3s ease;
        background: #f8fafc;
        color: #2d3748;
    }

    .form-input:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        transform: translateY(-2px);
    }

    .form-input:hover {
        border-color: #cbd5e0;
    }

    .file-input-wrapper {
        position: relative;
        overflow: hidden;
        display: inline-block;
        width: 100%;
    }

    .file-input {
        position: absolute;
        left: -9999px;
    }

    .file-input-label {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 15px 20px;
        background: linear-gradient(135deg, #f7fafc, #edf2f7);
        border: 2px dashed #cbd5e0;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        color: #4a5568;
        font-weight: 500;
    }

    .file-input-label:hover {
        background: linear-gradient(135deg, #edf2f7, #e2e8f0);
        border-color: #667eea;
        transform: translateY(-2px);
    }

    .social-links {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }

    .social-input {
        position: relative;
    }

    .social-input::before {
        content: attr(data-platform);
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 20px;
        z-index: 2;
        color: #718096;
    }

    .social-input .form-input {
        padding-left: 50px;
    }

    .submit-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 18px 40px;
        border-radius: 50px;
        font-size: 18px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: block;
        margin: 40px auto 0;
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
    }

    .submit-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
    }

    .submit-btn:hover::before {
        left: 100%;
    }

    .submit-btn:active {
        transform: translateY(-1px);
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .social-links {
            grid-template-columns: 1fr;
        }

        .header h1 {
            font-size: 2rem;
        }

        .container {
            margin: 10px;
            border-radius: 16px;
        }

        .role-buttons {
            grid-template-columns: 1fr !important;
        }

        .header-back-btn {
            position: static;
            transform: none;
            margin: 0 auto 20px;
            display: inline-flex;
        }

        .header-back-btn:hover {
            transform: translateX(-5px);
        }

        .header {
            padding: 30px 20px;
        }
    }

    .floating-elements {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: -1;
    }

    .floating-circle {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        animation: float 6s ease-in-out infinite;
    }

    .floating-circle:nth-child(1) {
        width: 80px;
        height: 80px;
        top: 20%;
        left: 10%;
        animation-delay: 0s;
    }

    .floating-circle:nth-child(2) {
        width: 120px;
        height: 120px;
        top: 60%;
        right: 10%;
        animation-delay: 2s;
    }

    .floating-circle:nth-child(3) {
        width: 60px;
        height: 60px;
        bottom: 20%;
        left: 20%;
        animation-delay: 4s;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-20px);
        }
    }

    .error-message {
        color: #f56565;
        font-size: 0.875rem;
        margin-top: 5px;
        display: none;
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .file-size-info {
        font-size: 0.75rem;
        color: #718096;
        margin-top: 5px;
    }

    /* Role Button Styles */
    .role-buttons {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .role-btn {
        background: white;
        border: 2px solid #e2e8f0;
        padding: 20px;
        border-radius: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .role-btn:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        border-color: #667eea;
    }

    .role-btn.active {
        border-color: #667eea;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
    }

    .role-btn-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        margin: 0 auto 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: white;
    }

    .role-btn-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 5px;
    }

    .role-btn-subtitle {
        font-size: 0.85rem;
        color: #718096;
    }

    /* Hide forms by default */
    .role-form {
        display: none;
        animation: slideIn 0.5s ease-out;
    }

    .role-form.active {
        display: block;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .close-form-btn {
        background: linear-gradient(135deg, #f56565, #c53030);
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 25px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 20px;
        display: inline-block;
    }

    .close-form-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(245, 101, 101, 0.4);
    }

    .back-btn {
        background: linear-gradient(135deg, #718096, #4a5568);
        color: white;
        border: none;
        padding: 18px 40px;
        border-radius: 50px;
        font-size: 18px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-block;
        margin: 40px 20px 0 0;
        box-shadow: 0 8px 25px rgba(113, 128, 150, 0.3);
        position: relative;
        overflow: hidden;
    }

    .back-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }

    .back-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(113, 128, 150, 0.4);
    }

    .back-btn:hover::before {
        left: 100%;
    }

    .back-btn:active {
        transform: translateY(-1px);
    }

    .form-buttons {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 20px;
        margin-top: 40px;
    }

    @media (max-width: 768px) {
        .form-buttons {
            flex-direction: column;
        }

        .back-btn,
        .submit-btn {
            width: 100%;
            margin: 10px 0;
        }
    }
    </style>
</head>

<body>
    <div class="floating-elements">
        <div class="floating-circle"></div>
        <div class="floating-circle"></div>
        <div class="floating-circle"></div>
    </div>

    <div class="container">
        <div class="header">
            <button onclick="location.href='{{ route('choiceAdminOrWing') }}'" class="header-back-btn">
                ← Back
            </button>

            <h1>Executive Team Management</h1>
            <p>Configure your organization's leadership team with professional profiles</p>
        </div>

        <div class="form-container">
            <!-- Role Selection Buttons -->
            <div class="executive-card">
                <div class="card-title">
                    <div class="role-icon" style="background: linear-gradient(135deg, #a8edea, #fed6e3);">👥</div>
                    Add Executive Members
                </div>
                <div class="role-buttons">
                    <div class="role-btn" onclick="toggleForm('president')">
                        <div class="role-btn-icon president">P</div>
                        <div class="role-btn-title">President</div>
                        <div class="role-btn-subtitle">Chief Executive</div>
                    </div>
                    <div class="role-btn" onclick="toggleForm('vice-president')">
                        <div class="role-btn-icon vice-president">VP</div>
                        <div class="role-btn-title">Vice President</div>
                        <div class="role-btn-subtitle">Deputy Leader</div>
                    </div>
                    <div class="role-btn" onclick="toggleForm('treasurer')">
                        <div class="role-btn-icon treasurer">T</div>
                        <div class="role-btn-title">Treasurer</div>
                        <div class="role-btn-subtitle">Financial Officer</div>
                    </div>
                    <div class="role-btn" onclick="toggleForm('general-secretary')">
                        <div class="role-btn-icon general-secretary">GS</div>
                        <div class="role-btn-title">General Secretary</div>
                        <div class="role-btn-subtitle">Administrative Head</div>
                    </div>
                    <div class="role-btn" onclick="toggleForm('joint-general-secretary')">
                        <div class="role-btn-icon joint-general-secretary">JGS</div>
                        <div class="role-btn-title">Joint General Secretary</div>
                        <div class="role-btn-subtitle">Assistant Secretary</div>
                    </div>
                </div>
            </div>

            <!-- President Form -->
            <div id="president-form" class="role-form">
                <form action="{{ route('uploadStudentPanel') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="executive-card">
                        <div class="card-title">
                            <div class="role-icon president">P</div>
                            President Information
                        </div>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="president-session">Session Period</label>
                                <input type="text" name="timeperiod" id="president-session" class="form-input"
                                    placeholder="e.g., 2024-25" required>
                                <div class="error-message" id="error-president-session"></div>
                            </div>
                            <div class="form-group">
                                <label for="president-name">Full Name</label>
                                <input type="text" name="name" id="president-name" class="form-input"
                                    placeholder="Enter full name" required>
                                <div class="error-message" id="error-president-name"></div>
                            </div>
                            <div class="form-group">
                                <label for="president-role">Position</label>
                                <select class="form-input" id="president-role" name="role" required>
                                    <option value="President">President</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="president-image">Profile Image</label>
                                <div class="file-input-wrapper">
                                    <input type="file" name="image" id="president-image" class="file-input"
                                        accept="image/*" required>
                                    <label for="president-image" class="file-input-label">
                                        📸 Choose Profile Photo
                                    </label>
                                </div>
                                <div class="file-size-info">Maximum file size: 2MB (Required)</div>
                                <div class="error-message" id="error-president-image"></div>
                            </div>
                        </div>
                        <div class="form-group" style="margin-top: 20px;">
                            <label>Social Media Links</label>
                            <div class="social-links">
                                <div class="social-input" data-platform="📘">
                                    <input type="url" name="facebook" id="president-facebook" class="form-input"
                                        placeholder="Facebook URL">
                                </div>
                                <div class="social-input" data-platform="📷">
                                    <input type="url" name="instagram" id="president-instagram" class="form-input"
                                        placeholder="Instagram URL">
                                </div>
                                <div class="social-input" data-platform="💼">
                                    <input type="url" name="linkedin" id="president-linkedin" class="form-input"
                                        placeholder="LinkedIn URL">
                                </div>
                            </div>
                        </div>
                        <div class="form-buttons">
                            <button type="button" class="back-btn" onclick="toggleForm('president')">
                                ← Back to Role Selection
                            </button>
                            <button type="submit" class="submit-btn">Save President</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Vice President Form -->
            <div id="vice-president-form" class="role-form">
                <form action="{{ route('uploadStudentPanel') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="executive-card">
                        <div class="card-title">
                            <div class="role-icon vice-president">VP</div>
                            Vice President Information
                        </div>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="vp-session">Session Period</label>
                                <input type="text" name="timeperiod" id="vp-session" class="form-input"
                                    placeholder="e.g., 2024-25" required>
                            </div>
                            <div class="form-group">
                                <label for="vp-name">Full Name</label>
                                <input type="text" name="name" id="vp-name" class="form-input"
                                    placeholder="Enter full name" required>
                            </div>
                            <div class="form-group">
                                <label for="vp-role">Position</label>
                                <select class="form-input" id="vp-role" name="role" required>
                                    <option value="Vice President">Vice President</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="vp-image">Profile Image</label>
                                <div class="file-input-wrapper">
                                    <input type="file" name="image" id="vp-image" class="file-input" accept="image/*"
                                        required>
                                    <label for="vp-image" class="file-input-label">
                                        📸 Choose Profile Photo
                                    </label>
                                </div>
                                <div class="file-size-info">Maximum file size: 2MB (Required)</div>
                            </div>
                        </div>
                        <div class="form-group" style="margin-top: 20px;">
                            <label>Social Media Links</label>
                            <div class="social-links">
                                <div class="social-input" data-platform="📘">
                                    <input type="url" name="facebook" id="vp-facebook" class="form-input"
                                        placeholder="Facebook URL">
                                </div>
                                <div class="social-input" data-platform="📷">
                                    <input type="url" name="instagram" id="vp-instagram" class="form-input"
                                        placeholder="Instagram URL">
                                </div>
                                <div class="social-input" data-platform="💼">
                                    <input type="url" name="linkedin" id="vp-linkedin" class="form-input"
                                        placeholder="LinkedIn URL">
                                </div>
                            </div>
                        </div>
                        <div class="form-buttons">
                            <button type="button" class="back-btn" onclick="toggleForm('vice-president')">
                                ← Back to Role Selection
                            </button>
                            <button type="submit" class="submit-btn">Save Vice President</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Treasurer Form -->
            <div id="treasurer-form" class="role-form">
                <form action="{{ route('uploadStudentPanel') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="executive-card">
                        <div class="card-title">
                            <div class="role-icon treasurer">T</div>
                            Treasurer Information
                        </div>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="treasurer-session">Session Period</label>
                                <input type="text" name="timeperiod" id="treasurer-session" class="form-input"
                                    placeholder="e.g., 2024-25" required>
                            </div>
                            <div class="form-group">
                                <label for="treasurer-name">Full Name</label>
                                <input type="text" name="name" id="treasurer-name" class="form-input"
                                    placeholder="Enter full name" required>
                            </div>
                            <div class="form-group">
                                <label for="treasurer-role">Position</label>
                                <select class="form-input" id="treasurer-role" name="role" required>
                                    <option value="Treasurer">Treasurer</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="treasurer-image">Profile Image</label>
                                <div class="file-input-wrapper">
                                    <input type="file" name="image" id="treasurer-image" class="file-input"
                                        accept="image/*" required>
                                    <label for="treasurer-image" class="file-input-label">
                                        📸 Choose Profile Photo
                                    </label>
                                </div>
                                <div class="file-size-info">Maximum file size: 2MB (Required)</div>
                            </div>
                        </div>
                        <div class="form-group" style="margin-top: 20px;">
                            <label>Social Media Links</label>
                            <div class="social-links">
                                <div class="social-input" data-platform="📘">
                                    <input type="url" name="facebook" id="treasurer-facebook" class="form-input"
                                        placeholder="Facebook URL">
                                </div>
                                <div class="social-input" data-platform="📷">
                                    <input type="url" name="instagram" id="treasurer-instagram" class="form-input"
                                        placeholder="Instagram URL">
                                </div>
                                <div class="social-input" data-platform="💼">
                                    <input type="url" name="linkedin" id="treasurer-linkedin" class="form-input"
                                        placeholder="LinkedIn URL">
                                </div>
                            </div>
                        </div>
                        <div class="form-buttons">
                            <button type="button" class="back-btn" onclick="toggleForm('treasurer')">
                                ← Back to Role Selection
                            </button>
                            <button type="submit" class="submit-btn">Save Treasurer</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- General Secretary Form -->
            <div id="general-secretary-form" class="role-form">
                <form action="{{ route('uploadStudentPanel') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="executive-card">
                        <div class="card-title">
                            <div class="role-icon general-secretary">GS</div>
                            General Secretary Information
                        </div>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="gs-session">Session Period</label>
                                <input type="text" name="timeperiod" id="gs-session" class="form-input"
                                    placeholder="e.g., 2024-25" required>
                            </div>
                            <div class="form-group">
                                <label for="gs-name">Full Name</label>
                                <input type="text" name="name" id="gs-name" class="form-input"
                                    placeholder="Enter full name" required>
                            </div>
                            <div class="form-group">
                                <label for="gs-role">Position</label>
                                <select class="form-input" id="gs-role" name="role" required>
                                    <option value="General Secretary">General Secretary</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="gs-image">Profile Image</label>
                                <div class="file-input-wrapper">
                                    <input type="file" name="image" id="gs-image" class="file-input" accept="image/*"
                                        required>
                                    <label for="gs-image" class="file-input-label">
                                        📸 Choose Profile Photo
                                    </label>
                                </div>
                                <div class="file-size-info">Maximum file size: 2MB (Required)</div>
                            </div>
                        </div>
                        <div class="form-group" style="margin-top: 20px;">
                            <label>Social Media Links</label>
                            <div class="social-links">
                                <div class="social-input" data-platform="📘">
                                    <input type="url" name="facebook" id="gs-facebook" class="form-input"
                                        placeholder="Facebook URL">
                                </div>
                                <div class="social-input" data-platform="📷">
                                    <input type="url" name="instagram" id="gs-instagram" class="form-input"
                                        placeholder="Instagram URL">
                                </div>
                                <div class="social-input" data-platform="💼">
                                    <input type="url" name="linkedin" id="gs-linkedin" class="form-input"
                                        placeholder="LinkedIn URL">
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="submit-btn">Save General Secretary</button>
                        <button type="button" class="close-form-btn" onclick="toggleForm('general-secretary')">Close
                            Form</button>
                    </div>
                </form>
            </div>

            <!-- Joint General Secretary Form -->
            <div id="joint-general-secretary-form" class="role-form">
                <form action="{{ route('uploadStudentPanel') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="executive-card">
                        <div class="card-title">
                            <div class="role-icon joint-general-secretary">JGS</div>
                            Joint General Secretary Information
                        </div>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="jgs-session">Session Period</label>
                                <input type="text" name="timeperiod" id="jgs-session" class="form-input"
                                    placeholder="e.g., 2024-25" required>
                            </div>
                            <div class="form-group">
                                <label for="jgs-name">Full Name</label>
                                <input type="text" name="name" id="jgs-name" class="form-input"
                                    placeholder="Enter full name" required>
                            </div>
                            <div class="form-group">
                                <label for="jgs-role">Position</label>
                                <select class="form-input" id="jgs-role" name="role" required>
                                    <option value="Joint General Secretary">Joint General Secretary</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="jgs-image">Profile Image</label>
                                <div class="file-input-wrapper">
                                    <input type="file" name="image" id="jgs-image" class="file-input" accept="image/*"
                                        required>
                                    <label for="jgs-image" class="file-input-label">
                                        📸 Choose Profile Photo
                                    </label>
                                </div>
                                <div class="file-size-info">Maximum file size: 2MB (Required)</div>
                            </div>
                        </div>
                        <div class="form-group" style="margin-top: 20px;">
                            <label>Social Media Links</label>
                            <div class="social-links">
                                <div class="social-input" data-platform="📘">
                                    <input type="url" name="facebook" id="jgs-facebook" class="form-input"
                                        placeholder="Facebook URL">
                                </div>
                                <div class="social-input" data-platform="📷">
                                    <input type="url" name="instagram" id="jgs-instagram" class="form-input"
                                        placeholder="Instagram URL">
                                </div>
                                <div class="social-input" data-platform="💼">
                                    <input type="url" name="linkedin" id="jgs-linkedin" class="form-input"
                                        placeholder="LinkedIn URL">
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="submit-btn">Save Joint General Secretary</button>
                        <button type="button" class="close-form-btn"
                            onclick="toggleForm('joint-general-secretary')">Close Form</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    // Toggle form visibility
    function toggleForm(role) {
        const formId = role + '-form';
        const form = document.getElementById(formId);
        const allForms = document.querySelectorAll('.role-form');
        const allButtons = document.querySelectorAll('.role-btn');

        // Close all other forms
        allForms.forEach(f => {
            if (f.id !== formId) {
                f.classList.remove('active');
            }
        });

        // Remove active state from all buttons
        allButtons.forEach(btn => btn.classList.remove('active'));

        // Toggle current form
        if (form.classList.contains('active')) {
            form.classList.remove('active');
        } else {
            form.classList.add('active');

            // Add active state to clicked button
            event.target.closest('.role-btn').classList.add('active');
            // Scroll to form
            setTimeout(() => {
                form.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            }, 100);
        }
    }

    // File size validation function
    function validateFileSize(input, maxSizeMB = 2) {
        const file = input.files[0];
        const errorElement = document.getElementById(`error-${input.id}`);
        const label = input.nextElementSibling;

        if (file) {
            const fileSizeMB = file.size / (1024 * 1024);

            if (fileSizeMB > maxSizeMB) {
                // Show error
                if (errorElement) {
                    errorElement.textContent =
                        `File size (${fileSizeMB.toFixed(2)}MB) exceeds the 2MB limit. Please choose a smaller image.`;
                    errorElement.style.display = 'block';
                }

                // Reset file input
                input.value = '';
                label.innerHTML = '📸 Choose Profile Photo';
                label.style.background = 'linear-gradient(135deg, #f7fafc, #edf2f7)';
                label.style.color = '#4a5568';
                label.style.borderColor = '#f56565';
                label.style.background = 'linear-gradient(135deg, #fed7d7, #feb2b2)';

                return false;
            } else {
                // Hide error and show success
                if (errorElement) {
                    errorElement.style.display = 'none';
                }
                label.innerHTML = `✅ ${file.name} (${fileSizeMB.toFixed(2)}MB)`;
                label.style.background = 'linear-gradient(135deg, #48bb78, #38a169)';
                label.style.color = 'white';
                label.style.borderColor = '#48bb78';

                return true;
            }
        }
        return true;
    }

    // Add interactive file upload feedback with validation
    document.querySelectorAll('.file-input').forEach(input => {
        input.addEventListener('change', function() {
            validateFileSize(this);
        });
    });

    // Add form validation feedback
    document.querySelectorAll('.form-input').forEach(input => {
        input.addEventListener('blur', function() {
            if (this.required && !this.value) {
                this.style.borderColor = '#f56565';
                this.style.boxShadow = '0 0 0 3px rgba(245, 101, 101, 0.1)';
            } else if (this.value) {
                this.style.borderColor = '#48bb78';
                this.style.boxShadow = '0 0 0 3px rgba(72, 187, 120, 0.1)';
            }
        });
    });

    // Form submission validation for all forms
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            let isValid = true;

            // Validate all file inputs in this form
            this.querySelectorAll('.file-input').forEach(input => {
                if (input.files.length > 0) {
                    if (!validateFileSize(input)) {
                        isValid = false;
                    }
                }
            });

            // Validate required fields in this form
            this.querySelectorAll('.form-input[required]').forEach(input => {
                if (!input.value.trim()) {
                    input.style.borderColor = '#f56565';
                    input.style.boxShadow = '0 0 0 3px rgba(245, 101, 101, 0.1)';
                    isValid = false;
                }
            });

            if (!isValid) {
                e.preventDefault();
                // Scroll to first error
                const firstError = this.querySelector('.error-message[style*="block"]') ||
                    this.querySelector('.form-input[style*="#f56565"]');
                if (firstError) {
                    firstError.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }

                // Reset submit button
                const submitBtn = this.querySelector('.submit-btn');
                if (submitBtn) {
                    submitBtn.innerHTML = submitBtn.innerHTML.replace(
                        '<span style="display: inline-block; animation: spin 1s linear infinite;">⏳</span> Processing...',
                        submitBtn.dataset.originalText || 'Save');
                }

                return false;
            }
        });
    });

    // Smooth scroll animation for form submission
    document.querySelectorAll('.submit-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const form = this.closest('form');
            if (form && form.checkValidity()) {
                this.dataset.originalText = this.innerHTML;
                this.innerHTML =
                    '<span style="display: inline-block; animation: spin 1s linear infinite;">⏳</span> Processing...';
            }
        });
    });

    // Add CSS for spin animation
    const style = document.createElement('style');
    style.textContent = `
            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
        `;
    document.head.appendChild(style);
    </script>
</body>

</html>