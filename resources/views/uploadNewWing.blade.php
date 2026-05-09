<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Wing Management</title>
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
            max-width: 1400px;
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

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .form-container {
            padding: 40px;
        }

        .wing-card {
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

        .wing-card::before {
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

        .wing-card:hover::before {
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

        .wing-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 20px;
        }

        .organizing { background: linear-gradient(135deg, #667eea, #764ba2); }
        .public-relation { background: linear-gradient(135deg, #f093fb, #f5576c); }
        .it { background: linear-gradient(135deg, #4facfe, #00f2fe); }
        .rd { background: linear-gradient(135deg, #fa709a, #fee140); }
        .sports { background: linear-gradient(135deg, #30cfd0, #330867); }
        .media { background: linear-gradient(135deg, #a8edea, #fed6e3); }
        .editorial { background: linear-gradient(135deg, #ffecd2, #fcb69f); }

        .wing-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .wing-btn {
            background: white;
            border: 2px solid #e2e8f0;
            padding: 25px;
            border-radius: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .wing-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            border-color: #667eea;
        }

        .wing-btn.active {
            border-color: #667eea;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
        }

        .wing-btn-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            color: white;
        }

        .wing-btn-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
        }

        .wing-btn-subtitle {
            font-size: 0.9rem;
            color: #718096;
        }

        .role-tabs {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 0;
        }

        .role-tab {
            padding: 15px 30px;
            background: transparent;
            border: none;
            color: #718096;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            position: relative;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
        }

        .role-tab:hover {
            color: #667eea;
        }

        .role-tab.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }

        .role-tab::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 3px;
            background: #667eea;
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .role-tab.active::after {
            transform: scaleX(1);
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
            display: inline-block;
            margin: 20px 20px 0 0;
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
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
        }

        .submit-btn:hover::before {
            left: 100%;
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
            margin: 20px 0 0 0;
            box-shadow: 0 8px 25px rgba(113, 128, 150, 0.3);
        }

        .back-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(113, 128, 150, 0.4);
        }

        .form-buttons {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 30px;
        }

        .wing-form {
            display: none;
            animation: slideIn 0.5s ease-out;
        }

        .wing-form.active {
            display: block;
        }

        .role-section {
            display: none;
        }

        .role-section.active {
            display: block;
            animation: fadeIn 0.4s ease-out;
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

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .error-message {
            color: #f56565;
            font-size: 0.875rem;
            margin-top: 5px;
            display: none;
            animation: fadeIn 0.3s ease;
        }

        .file-size-info {
            font-size: 0.75rem;
            color: #718096;
            margin-top: 5px;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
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

            .wing-buttons {
                grid-template-columns: 1fr;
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

            .form-buttons {
                flex-direction: column;
            }

            .back-btn, .submit-btn {
                width: 100%;
                margin: 10px 0;
            }

            .role-tabs {
                flex-direction: column;
                gap: 10px;
            }

            .role-tab {
                border-bottom: none;
                border-left: 3px solid transparent;
                text-align: left;
                padding: 12px 20px;
            }

            .role-tab.active {
                border-bottom: none;
                border-left-color: #667eea;
                background: rgba(102, 126, 234, 0.1);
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
            <button onclick="window.history.back()" class="header-back-btn">
                ← Back
            </button>
            <h1>Team Wing Management</h1>
            <p>Manage team leaders and members across all organizational wings</p>
        </div>

        <div class="form-container">
            <!-- Wing Selection Buttons -->
            <div class="wing-card">
                <div class="card-title">
                    <div class="wing-icon" style="background: linear-gradient(135deg, #a8edea, #fed6e3);">🎯</div>
                    Select Wing to Manage
                </div>
                <div class="wing-buttons">
                    <div class="wing-btn" onclick="showWingForm('organizing')">
                        <div class="wing-btn-icon organizing">📋</div>
                        <div class="wing-btn-title">Organizing Wing</div>
                        <div class="wing-btn-subtitle">Event Management</div>
                    </div>
                    <div class="wing-btn" onclick="showWingForm('public-relation')">
                        <div class="wing-btn-icon public-relation">🤝</div>
                        <div class="wing-btn-title">Public Relationship Wing</div>
                        <div class="wing-btn-subtitle">External Relations</div>
                    </div>
                    <div class="wing-btn" onclick="showWingForm('it')">
                        <div class="wing-btn-icon it">💻</div>
                        <div class="wing-btn-title">IT Wing</div>
                        <div class="wing-btn-subtitle">Technology & Systems</div>
                    </div>
                    <div class="wing-btn" onclick="showWingForm('rd')">
                        <div class="wing-btn-icon rd">🔬</div>
                        <div class="wing-btn-title">R & D Wing</div>
                        <div class="wing-btn-subtitle">Research & Development</div>
                    </div>
                    <div class="wing-btn" onclick="showWingForm('sports')">
                        <div class="wing-btn-icon sports">⚽</div>
                        <div class="wing-btn-title">Sports & Activities Wing</div>
                        <div class="wing-btn-subtitle">Sports Management</div>
                    </div>
                    <div class="wing-btn" onclick="showWingForm('media')">
                        <div class="wing-btn-icon media">📱</div>
                        <div class="wing-btn-title">Media & Outreach Wing</div>
                        <div class="wing-btn-subtitle">Communications</div>
                    </div>
                    <div class="wing-btn" onclick="showWingForm('editorial')">
                        <div class="wing-btn-icon editorial">✍️</div>
                        <div class="wing-btn-title">Editorial Wing</div>
                        <div class="wing-btn-subtitle">Content & Publications</div>
                    </div>
                </div>
            </div>

            <!-- Organizing Wing Form -->
            <div id="organizing-form" class="wing-form">
                <div class="wing-card">
                    <div class="card-title">
                        <div class="wing-icon organizing">📋</div>
                        Organizing Wing Team
                    </div>

                    <!-- Role Tabs -->
                    <div class="role-tabs">
                        <button class="role-tab active" onclick="switchRole('organizing', 'leader')">Team Leader</button>
                        <button class="role-tab" onclick="switchRole('organizing', 'member')">Team Member</button>
                    </div>

                    <!-- Team Leader Form -->
                    <div id="organizing-leader" class="role-section active">
                        <form action="{{ route('uploadWingMember') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="org-leader-session">Session Period</label>
                                    <input type="text" name="timeperiod" id="org-leader-session" class="form-input" placeholder="e.g., 2024-25" required>
                                </div>
                                <div class="form-group">
                                    <label for="org-leader-name">Full Name</label>
                                    <input type="text" name="name" id="org-leader-name" class="form-input" placeholder="Enter full name" required>
                                </div>
                                <div class="form-group">
                                    <label for="org-leader-role">Position</label>
                                    <select class="form-input" id="org-leader-role" name="role" required>
                                        <option value="Team Leader - Organizing Wing">Team Leader - Organizing Wing</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="org-leader-image">Profile Image</label>
                                    <div class="file-input-wrapper">
                                        <input type="file" name="image" id="org-leader-image" class="file-input" accept="image/*" required>
                                        <label for="org-leader-image" class="file-input-label">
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
                                        <input type="url" name="facebook" id="org-leader-facebook" class="form-input" placeholder="Facebook URL">
                                    </div>
                                    <div class="social-input" data-platform="📷">
                                        <input type="url" name="instagram" id="org-leader-instagram" class="form-input" placeholder="Instagram URL">
                                    </div>
                                    <div class="social-input" data-platform="💼">
                                        <input type="url" name="linkedin" id="org-leader-linkedin" class="form-input" placeholder="LinkedIn URL">
                                    </div>
                                </div>
                            </div>
                            <div class="form-buttons">
                                <button type="button" class="back-btn" onclick="hideWingForm('organizing')">
                                    ← Back to Wings
                                </button>
                                <button type="submit" class="submit-btn">Save Team Leader</button>
                            </div>
                        </form>
                    </div>

                    <!-- Team Member Form -->
                    <div id="organizing-member" class="role-section">
                        <form action="{{ route('uploadWingMember') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="org-member-session">Session Period</label>
                                    <input type="text" name="timeperiod" id="org-member-session" class="form-input" placeholder="e.g., 2024-25" required>
                                </div>
                                <div class="form-group">
                                    <label for="org-member-name">Full Name</label>
                                    <input type="text" name="name" id="org-member-name" class="form-input" placeholder="Enter full name" required>
                                </div>
                                <div class="form-group">
                                    <label for="org-member-role">Position</label>
                                    <select class="form-input" id="org-member-role" name="role" required>
                                        <option value="Team Member - Organizing Wing">Team Member - Organizing Wing</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="org-member-image">Profile Image</label>
                                    <div class="file-input-wrapper">
                                        <input type="file" name="image" id="org-member-image" class="file-input" accept="image/*" required>
                                        <label for="org-member-image" class="file-input-label">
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
                                        <input type="url" name="facebook" id="org-member-facebook" class="form-input" placeholder="Facebook URL">
                                    </div>
                                    <div class="social-input" data-platform="📷">
                                        <input type="url" name="instagram" id="org-member-instagram" class="form-input" placeholder="Instagram URL">
                                    </div>
                                    <div class="social-input" data-platform="💼">
                                        <input type="url" name="linkedin" id="org-member-linkedin" class="form-input" placeholder="LinkedIn URL">
                                    </div>
                                </div>
                            </div>
                            <div class="form-buttons">
                                <button type="button" class="back-btn" onclick="hideWingForm('organizing')">
                                    ← Back to Wings
                                </button>
                                <button type="submit" class="submit-btn">Save Team Member</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Public Relationship Wing Form -->
            <div id="public-relation-form" class="wing-form">
                <div class="wing-card">
                    <div class="card-title">
                        <div class="wing-icon public-relation">🤝</div>
                        Public Relationship Wing Team
                    </div>

                    <div class="role-tabs">
                        <button class="role-tab active" onclick="switchRole('public-relation', 'leader')">Team Leader</button>
                        <button class="role-tab" onclick="switchRole('public-relation', 'member')">Team Member</button>
                    </div>

                    <div id="public-relation-leader" class="role-section active">
                        <form action="{{ route('uploadWingMember') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="pr-leader-session">Session Period</label>
                                    <input type="text" name="timeperiod" id="pr-leader-session" class="form-input" placeholder="e.g., 2024-25" required>
                                </div>
                                <div class="form-group">
                                    <label for="pr-leader-name">Full Name</label>
                                    <input type="text" name="name" id="pr-leader-name" class="form-input" placeholder="Enter full name" required>
                                </div>
                                <div class="form-group">
                                    <label for="pr-leader-role">Position</label>
                                    <select class="form-input" id="pr-leader-role" name="role" required>
                                        <option value="Team Leader - Public Relationship Wing">Team Leader - Public Relationship Wing</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="pr-leader-image">Profile Image</label>
                                    <div class="file-input-wrapper">
                                        <input type="file" name="image" id="pr-leader-image" class="file-input" accept="image/*" required>
                                        <label for="pr-leader-image" class="file-input-label">📸 Choose Profile Photo</label>
                                    </div>
                                    <div class="file-size-info">Maximum file size: 2MB (Required)</div>
                                </div>
                            </div>
                            <div class="form-group" style="margin-top: 20px;">
                                <label>Social Media Links</label>
                                <div class="social-links">
                                    <div class="social-input" data-platform="📘">
                                        <input type="url" name="facebook" class="form-input" placeholder="Facebook URL">
                                    </div>
                                    <div class="social-input" data-platform="📷">
                                        <input type="url" name="instagram" class="form-input" placeholder="Instagram URL">
                                    </div>
                                    <div class="social-input" data-platform="💼">
                                        <input type="url" name="linkedin" class="form-input" placeholder="LinkedIn URL">
                                    </div>
                                </div>
                            </div>
                            <div class="form-buttons">
                                <button type="button" class="back-btn" onclick="hideWingForm('public-relation')">← Back to Wings</button>
                                <button type="submit" class="submit-btn">Save Team Leader</button>
                            </div>
                        </form>
                    </div>

                    <div id="public-relation-member" class="role-section">
                        <form action="{{ route('uploadWingMember') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="pr-member-session">Session Period</label>
                                    <input type="text" name="timeperiod" id="pr-member-session" class="form-input" placeholder="e.g., 2024-25" required>
                                </div>
                                <div class="form-group">
                                    <label for="pr-member-name">Full Name</label>
                                    <input type="text" name="name" id="pr-member-name" class="form-input" placeholder="Enter full name" required>
                                </div>
                                <div class="form-group">
                                    <label for="pr-member-role">Position</label>
                                    <select class="form-input" id="pr-member-role" name="role" required>
                                        <option value="Team Member - Public Relationship Wing">Team Member - Public Relationship Wing</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="pr-member-image">Profile Image</label>
                                    <div class="file-input-wrapper">
                                        <input type="file" name="image" id="pr-member-image" class="file-input" accept="image/*" required>
                                        <label for="pr-member-image" class="file-input-label">📸 Choose Profile Photo</label>
                                    </div>
                                    <div class="file-size-info">Maximum file size: 2MB (Required)</div>
                                </div>
                            </div>
                            <div class="form-group" style="margin-top: 20px;">
                                <label>Social Media Links</label>
                                <div class="social-links">
                                    <div class="social-input" data-platform="📘">
                                        <input type="url" name="facebook" class="form-input" placeholder="Facebook URL">
                                    </div>
                                    <div class="social-input" data-platform="📷">
                                        <input type="url" name="instagram" class="form-input" placeholder="Instagram URL">
                                    </div>
                                    <div class="social-input" data-platform="💼">
                                        <input type="url" name="linkedin" class="form-input" placeholder="LinkedIn URL">
                                    </div>
                                </div>
                            </div>
                            <div class="form-buttons">
                                <button type="button" class="back-btn" onclick="hideWingForm('public-relation')">← Back to Wings</button>
                                <button type="submit" class="submit-btn">Save Team Member</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- IT Wing Form -->
            <div id="it-form" class="wing-form">
                <div class="wing-card">
                    <div class="card-title">
                        <div class="wing-icon it">💻</div>
                        IT Wing Team
                    </div>

                    <div class="role-tabs">
                        <button class="role-tab active" onclick="switchRole('it', 'leader')">Team Leader</button>
                        <button class="role-tab" onclick="switchRole('it', 'member')">Team Member</button>
                    </div>

                    <div id="it-leader" class="role-section active">
                        <form action="{{ route('uploadWingMember') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="it-leader-session">Session Period</label>
                                    <input type="text" name="timeperiod" id="it-leader-session" class="form-input" placeholder="e.g., 2024-25" required>
                                </div>
                                <div class="form-group">
                                    <label for="it-leader-name">Full Name</label>
                                    <input type="text" name="name" id="it-leader-name" class="form-input" placeholder="Enter full name" required>
                                </div>
                                <div class="form-group">
                                    <label for="it-leader-role">Position</label>
                                    <select class="form-input" id="it-leader-role" name="role" required>
                                        <option value="Team Leader - IT Wing">Team Leader - IT Wing</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="it-leader-image">Profile Image</label>
                                    <div class="file-input-wrapper">
                                        <input type="file" name="image" id="it-leader-image" class="file-input" accept="image/*" required>
                                        <label for="it-leader-image" class="file-input-label">📸 Choose Profile Photo</label>
                                    </div>
                                    <div class="file-size-info">Maximum file size: 2MB (Required)</div>
                                </div>
                            </div>
                            <div class="form-group" style="margin-top: 20px;">
                                <label>Social Media Links</label>
                                <div class="social-links">
                                    <div class="social-input" data-platform="📘">
                                        <input type="url" name="facebook" class="form-input" placeholder="Facebook URL">
                                    </div>
                                    <div class="social-input" data-platform="📷">
                                        <input type="url" name="instagram" class="form-input" placeholder="Instagram URL">
                                    </div>
                                    <div class="social-input" data-platform="💼">
                                        <input type="url" name="linkedin" class="form-input" placeholder="LinkedIn URL">
                                    </div>
                                </div>
                            </div>
                            <div class="form-buttons">
                                <button type="button" class="back-btn" onclick="hideWingForm('it')">← Back to Wings</button>
                                <button type="submit" class="submit-btn">Save Team Leader</button>
                            </div>
                        </form>
                    </div>

                    <div id="it-member" class="role-section">
                        <form action="{{ route('uploadWingMember') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="it-member-session">Session Period</label>
                                    <input type="text" name="timeperiod" id="it-member-session" class="form-input" placeholder="e.g., 2024-25" required>
                                </div>
                                <div class="form-group">
                                    <label for="it-member-name">Full Name</label>
                                    <input type="text" name="name" id="it-member-name" class="form-input" placeholder="Enter full name" required>
                                </div>
                                <div class="form-group">
                                    <label for="it-member-role">Position</label>
                                    <select class="form-input" id="it-member-role" name="role" required>
                                        <option value="Team Member - IT Wing">Team Member - IT Wing</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="it-member-image">Profile Image</label>
                                    <div class="file-input-wrapper">
                                        <input type="file" name="image" id="it-member-image" class="file-input" accept="image/*" required>
                                        <label for="it-member-image" class="file-input-label">📸 Choose Profile Photo</label>
                                    </div>
                                    <div class="file-size-info">Maximum file size: 2MB (Required)</div>
                                </div>
                            </div>
                            <div class="form-group" style="margin-top: 20px;">
                                <label>Social Media Links</label>
                                <div class="social-links">
                                    <div class="social-input" data-platform="📘">
                                        <input type="url" name="facebook" class="form-input" placeholder="Facebook URL">
                                    </div>
                                    <div class="social-input" data-platform="📷">
                                        <input type="url" name="instagram" class="form-input" placeholder="Instagram URL">
                                    </div>
                                    <div class="social-input" data-platform="💼">
                                        <input type="url" name="linkedin" class="form-input" placeholder="LinkedIn URL">
                                    </div>
                                </div>
                            </div>
                            <div class="form-buttons">
                                <button type="button" class="back-btn" onclick="hideWingForm('it')">← Back to Wings</button>
                                <button type="submit" class="submit-btn">Save Team Member</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- R & D Wing Form -->
            <div id="rd-form" class="wing-form">
                <div class="wing-card">
                    <div class="card-title">
                        <div class="wing-icon rd">🔬</div>
                        R & D Wing Team
                    </div>

                    <div class="role-tabs">
                        <button class="role-tab active" onclick="switchRole('rd', 'leader')">Team Leader</button>
                        <button class="role-tab" onclick="switchRole('rd', 'member')">Team Member</button>
                    </div>

                    <div id="rd-leader" class="role-section active">
                        <form action="{{ route('uploadWingMember') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="rd-leader-session">Session Period</label>
                                    <input type="text" name="timeperiod" id="rd-leader-session" class="form-input" placeholder="e.g., 2024-25" required>
                                </div>
                                <div class="form-group">
                                    <label for="rd-leader-name">Full Name</label>
                                    <input type="text" name="name" id="rd-leader-name" class="form-input" placeholder="Enter full name" required>
                                </div>
                                <div class="form-group">
                                    <label for="rd-leader-role">Position</label>
                                    <select class="form-input" id="rd-leader-role" name="role" required>
                                        <option value="Team Leader - R & D Wing">Team Leader - R & D Wing</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="rd-leader-image">Profile Image</label>
                                    <div class="file-input-wrapper">
                                        <input type="file" name="image" id="rd-leader-image" class="file-input" accept="image/*" required>
                                        <label for="rd-leader-image" class="file-input-label">📸 Choose Profile Photo</label>
                                    </div>
                                    <div class="file-size-info">Maximum file size: 2MB (Required)</div>
                                </div>
                            </div>
                            <div class="form-group" style="margin-top: 20px;">
                                <label>Social Media Links</label>
                                <div class="social-links">
                                    <div class="social-input" data-platform="📘">
                                        <input type="url" name="facebook" class="form-input" placeholder="Facebook URL">
                                    </div>
                                    <div class="social-input" data-platform="📷">
                                        <input type="url" name="instagram" class="form-input" placeholder="Instagram URL">
                                    </div>
                                    <div class="social-input" data-platform="💼">
                                        <input type="url" name="linkedin" class="form-input" placeholder="LinkedIn URL">
                                    </div>
                                </div>
                            </div>
                            <div class="form-buttons">
                                <button type="button" class="back-btn" onclick="hideWingForm('rd')">← Back to Wings</button>
                                <button type="submit" class="submit-btn">Save Team Leader</button>
                            </div>
                        </form>
                    </div>

                    <div id="rd-member" class="role-section">
                        <form action="{{ route('uploadWingMember') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="rd-member-session">Session Period</label>
                                    <input type="text" name="timeperiod" id="rd-member-session" class="form-input" placeholder="e.g., 2024-25" required>
                                </div>
                                <div class="form-group">
                                    <label for="rd-member-name">Full Name</label>
                                    <input type="text" name="name" id="rd-member-name" class="form-input" placeholder="Enter full name" required>
                                </div>
                                <div class="form-group">
                                    <label for="rd-member-role">Position</label>
                                    <select class="form-input" id="rd-member-role" name="role" required>
                                        <option value="Team Member - R & D Wing">Team Member - R & D Wing</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="rd-member-image">Profile Image</label>
                                    <div class="file-input-wrapper">
                                        <input type="file" name="image" id="rd-member-image" class="file-input" accept="image/*" required>
                                        <label for="rd-member-image" class="file-input-label">📸 Choose Profile Photo</label>
                                    </div>
                                    <div class="file-size-info">Maximum file size: 2MB (Required)</div>
                                </div>
                            </div>
                            <div class="form-group" style="margin-top: 20px;">
                                <label>Social Media Links</label>
                                <div class="social-links">
                                    <div class="social-input" data-platform="📘">
                                        <input type="url" name="facebook" class="form-input" placeholder="Facebook URL">
                                    </div>
                                    <div class="social-input" data-platform="📷">
                                        <input type="url" name="instagram" class="form-input" placeholder="Instagram URL">
                                    </div>
                                    <div class="social-input" data-platform="💼">
                                        <input type="url" name="linkedin" class="form-input" placeholder="LinkedIn URL">
                                    </div>
                                </div>
                            </div>
                            <div class="form-buttons">
                                <button type="button" class="back-btn" onclick="hideWingForm('rd')">← Back to Wings</button>
                                <button type="submit" class="submit-btn">Save Team Member</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sports & Activities Wing Form -->
            <div id="sports-form" class="wing-form">
                <div class="wing-card">
                    <div class="card-title">
                        <div class="wing-icon sports">⚽</div>
                        Sports & Activities Wing Team
                    </div>

                    <div class="role-tabs">
                        <button class="role-tab active" onclick="switchRole('sports', 'leader')">Team Leader</button>
                        <button class="role-tab" onclick="switchRole('sports', 'member')">Team Member</button>
                    </div>

                    <div id="sports-leader" class="role-section active">
                        <form action="{{ route('uploadWingMember') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="sports-leader-session">Session Period</label>
                                    <input type="text" name="timeperiod" id="sports-leader-session" class="form-input" placeholder="e.g., 2024-25" required>
                                </div>
                                <div class="form-group">
                                    <label for="sports-leader-name">Full Name</label>
                                    <input type="text" name="name" id="sports-leader-name" class="form-input" placeholder="Enter full name" required>
                                </div>
                                <div class="form-group">
                                    <label for="sports-leader-role">Position</label>
                                    <select class="form-input" id="sports-leader-role" name="role" required>
                                        <option value="Team Leader - Sports & Activities Wing">Team Leader - Sports & Activities Wing</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="sports-leader-image">Profile Image</label>
                                    <div class="file-input-wrapper">
                                        <input type="file" name="image" id="sports-leader-image" class="file-input" accept="image/*" required>
                                        <label for="sports-leader-image" class="file-input-label">📸 Choose Profile Photo</label>
                                    </div>
                                    <div class="file-size-info">Maximum file size: 2MB (Required)</div>
                                </div>
                            </div>
                            <div class="form-group" style="margin-top: 20px;">
                                <label>Social Media Links</label>
                                <div class="social-links">
                                    <div class="social-input" data-platform="📘">
                                        <input type="url" name="facebook" class="form-input" placeholder="Facebook URL">
                                    </div>
                                    <div class="social-input" data-platform="📷">
                                        <input type="url" name="instagram" class="form-input" placeholder="Instagram URL">
                                    </div>
                                    <div class="social-input" data-platform="💼">
                                        <input type="url" name="linkedin" class="form-input" placeholder="LinkedIn URL">
                                    </div>
                                </div>
                            </div>
                            <div class="form-buttons">
                                <button type="button" class="back-btn" onclick="hideWingForm('sports')">← Back to Wings</button>
                                <button type="submit" class="submit-btn">Save Team Leader</button>
                            </div>
                        </form>
                    </div>

                    <div id="sports-member" class="role-section">
                        <form action="{{ route('uploadWingMember') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="sports-member-session">Session Period</label>
                                    <input type="text" name="timeperiod" id="sports-member-session" class="form-input" placeholder="e.g., 2024-25" required>
                                </div>
                                <div class="form-group">
                                    <label for="sports-member-name">Full Name</label>
                                    <input type="text" name="name" id="sports-member-name" class="form-input" placeholder="Enter full name" required>
                                </div>
                                <div class="form-group">
                                    <label for="sports-member-role">Position</label>
                                    <select class="form-input" id="sports-member-role" name="role" required>
                                        <option value="Team Member - Sports & Activities Wing">Team Member - Sports & Activities Wing</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="sports-member-image">Profile Image</label>
                                    <div class="file-input-wrapper">
                                        <input type="file" name="image" id="sports-member-image" class="file-input" accept="image/*" required>
                                        <label for="sports-member-image" class="file-input-label">📸 Choose Profile Photo</label>
                                    </div>
                                    <div class="file-size-info">Maximum file size: 2MB (Required)</div>
                                </div>
                            </div>
                            <div class="form-group" style="margin-top: 20px;">
                                <label>Social Media Links</label>
                                <div class="social-links">
                                    <div class="social-input" data-platform="📘">
                                        <input type="url" name="facebook" class="form-input" placeholder="Facebook URL">
                                    </div>
                                    <div class="social-input" data-platform="📷">
                                        <input type="url" name="instagram" class="form-input" placeholder="Instagram URL">
                                    </div>
                                    <div class="social-input" data-platform="💼">
                                        <input type="url" name="linkedin" class="form-input" placeholder="LinkedIn URL">
                                    </div>
                                </div>
                            </div>
                            <div class="form-buttons">
                                <button type="button" class="back-btn" onclick="hideWingForm('sports')">← Back to Wings</button>
                                <button type="submit" class="submit-btn">Save Team Member</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Media & Outreach Wing Form -->
            <div id="media-form" class="wing-form">
                <div class="wing-card">
                    <div class="card-title">
                        <div class="wing-icon media">📱</div>
                        Media & Outreach Wing Team
                    </div>

                    <div class="role-tabs">
                        <button class="role-tab active" onclick="switchRole('media', 'leader')">Team Leader</button>
                        <button class="role-tab" onclick="switchRole('media', 'member')">Team Member</button>
                    </div>

                    <div id="media-leader" class="role-section active">
                        <form action="{{ route('uploadWingMember') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="media-leader-session">Session Period</label>
                                    <input type="text" name="timeperiod" id="media-leader-session" class="form-input" placeholder="e.g., 2024-25" required>
                                </div>
                                <div class="form-group">
                                    <label for="media-leader-name">Full Name</label>
                                    <input type="text" name="name" id="media-leader-name" class="form-input" placeholder="Enter full name" required>
                                </div>
                                <div class="form-group">
                                    <label for="media-leader-role">Position</label>
                                    <select class="form-input" id="media-leader-role" name="role" required>
                                        <option value="Team Leader - Media & Outreach Wing">Team Leader - Media & Outreach Wing</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="media-leader-image">Profile Image</label>
                                    <div class="file-input-wrapper">
                                        <input type="file" name="image" id="media-leader-image" class="file-input" accept="image/*" required>
                                        <label for="media-leader-image" class="file-input-label">📸 Choose Profile Photo</label>
                                    </div>
                                    <div class="file-size-info">Maximum file size: 2MB (Required)</div>
                                </div>
                            </div>
                            <div class="form-group" style="margin-top: 20px;">
                                <label>Social Media Links</label>
                                <div class="social-links">
                                    <div class="social-input" data-platform="📘">
                                        <input type="url" name="facebook" class="form-input" placeholder="Facebook URL">
                                    </div>
                                    <div class="social-input" data-platform="📷">
                                        <input type="url" name="instagram" class="form-input" placeholder="Instagram URL">
                                    </div>
                                    <div class="social-input" data-platform="💼">
                                        <input type="url" name="linkedin" class="form-input" placeholder="LinkedIn URL">
                                    </div>
                                </div>
                            </div>
                            <div class="form-buttons">
                                <button type="button" class="back-btn" onclick="hideWingForm('media')">← Back to Wings</button>
                                <button type="submit" class="submit-btn">Save Team Leader</button>
                            </div>
                        </form>
                    </div>

                    <div id="media-member" class="role-section">
                        <form action="{{ route('uploadWingMember') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="media-member-session">Session Period</label>
                                    <input type="text" name="timeperiod" id="media-member-session" class="form-input" placeholder="e.g., 2024-25" required>
                                </div>
                                <div class="form-group">
                                    <label for="media-member-name">Full Name</label>
                                    <input type="text" name="name" id="media-member-name" class="form-input" placeholder="Enter full name" required>
                                </div>
                                <div class="form-group">
                                    <label for="media-member-role">Position</label>
                                    <select class="form-input" id="media-member-role" name="role" required>
                                        <option value="Team Member - Media & Outreach Wing">Team Member - Media & Outreach Wing</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="media-member-image">Profile Image</label>
                                    <div class="file-input-wrapper">
                                        <input type="file" name="image" id="media-member-image" class="file-input" accept="image/*" required>
                                        <label for="media-member-image" class="file-input-label">📸 Choose Profile Photo</label>
                                    </div>
                                    <div class="file-size-info">Maximum file size: 2MB (Required)</div>
                                </div>
                            </div>
                            <div class="form-group" style="margin-top: 20px;">
                                <label>Social Media Links</label>
                                <div class="social-links">
                                    <div class="social-input" data-platform="📘">
                                        <input type="url" name="facebook" class="form-input" placeholder="Facebook URL">
                                    </div>
                                    <div class="social-input" data-platform="📷">
                                        <input type="url" name="instagram" class="form-input" placeholder="Instagram URL">
                                    </div>
                                    <div class="social-input" data-platform="💼">
                                        <input type="url" name="linkedin" class="form-input" placeholder="LinkedIn URL">
                                    </div>
                                </div>
                            </div>
                            <div class="form-buttons">
                                <button type="button" class="back-btn" onclick="hideWingForm('media')">← Back to Wings</button>
                                <button type="submit" class="submit-btn">Save Team Member</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Editorial Wing Form -->
            <div id="editorial-form" class="wing-form">
                <div class="wing-card">
                    <div class="card-title">
                        <div class="wing-icon editorial">✍️</div>
                        Editorial Wing Team
                    </div>

                    <div class="role-tabs">
                        <button class="role-tab active" onclick="switchRole('editorial', 'leader')">Team Leader</button>
                        <button class="role-tab" onclick="switchRole('editorial', 'member')">Team Member</button>
                    </div>

                    <div id="editorial-leader" class="role-section active">
                        <form action="{{ route('uploadWingMember') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="editorial-leader-session">Session Period</label>
                                    <input type="text" name="timeperiod" id="editorial-leader-session" class="form-input" placeholder="e.g., 2024-25" required>
                                </div>
                                <div class="form-group">
                                    <label for="editorial-leader-name">Full Name</label>
                                    <input type="text" name="name" id="editorial-leader-name" class="form-input" placeholder="Enter full name" required>
                                </div>
                                <div class="form-group">
                                    <label for="editorial-leader-role">Position</label>
                                    <select class="form-input" id="editorial-leader-role" name="role" required>
                                        <option value="Team Leader - Editorial Wing">Team Leader - Editorial Wing</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="editorial-leader-image">Profile Image</label>
                                    <div class="file-input-wrapper">
                                        <input type="file" name="image" id="editorial-leader-image" class="file-input" accept="image/*" required>
                                        <label for="editorial-leader-image" class="file-input-label">📸 Choose Profile Photo</label>
                                    </div>
                                    <div class="file-size-info">Maximum file size: 2MB (Required)</div>
                                </div>
                            </div>
                            <div class="form-group" style="margin-top: 20px;">
                                <label>Social Media Links</label>
                                <div class="social-links">
                                    <div class="social-input" data-platform="📘">
                                        <input type="url" name="facebook" class="form-input" placeholder="Facebook URL">
                                    </div>
                                    <div class="social-input" data-platform="📷">
                                        <input type="url" name="instagram" class="form-input" placeholder="Instagram URL">
                                    </div>
                                    <div class="social-input" data-platform="💼">
                                        <input type="url" name="linkedin" class="form-input" placeholder="LinkedIn URL">
                                    </div>
                                </div>
                            </div>
                            <div class="form-buttons">
                                <button type="button" class="back-btn" onclick="hideWingForm('editorial')">← Back to Wings</button>
                                <button type="submit" class="submit-btn">Save Team Leader</button>
                            </div>
                        </form>
                    </div>

                    <div id="editorial-member" class="role-section">
                        <form action="{{ route('uploadWingMember') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="editorial-member-session">Session Period</label>
                                    <input type="text" name="timeperiod" id="editorial-member-session" class="form-input" placeholder="e.g., 2024-25" required>
                                </div>
                                <div class="form-group">
                                    <label for="editorial-member-name">Full Name</label>
                                    <input type="text" name="name" id="editorial-member-name" class="form-input" placeholder="Enter full name" required>
                                </div>
                                <div class="form-group">
                                    <label for="editorial-member-role">Position</label>
                                    <select class="form-input" id="editorial-member-role" name="role" required>
                                        <option value="Team Member - Editorial Wing">Team Member - Editorial Wing</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="editorial-member-image">Profile Image</label>
                                    <div class="file-input-wrapper">
                                        <input type="file" name="image" id="editorial-member-image" class="file-input" accept="image/*" required>
                                        <label for="editorial-member-image" class="file-input-label">📸 Choose Profile Photo</label>
                                    </div>
                                    <div class="file-size-info">Maximum file size: 2MB (Required)</div>
                                </div>
                            </div>
                            <div class="form-group" style="margin-top: 20px;">
                                <label>Social Media Links</label>
                                <div class="social-links">
                                    <div class="social-input" data-platform="📘">
                                        <input type="url" name="facebook" class="form-input" placeholder="Facebook URL">
                                    </div>
                                    <div class="social-input" data-platform="📷">
                                        <input type="url" name="instagram" class="form-input" placeholder="Instagram URL">
                                    </div>
                                    <div class="social-input" data-platform="💼">
                                        <input type="url" name="linkedin" class="form-input" placeholder="LinkedIn URL">
                                    </div>
                                </div>
                            </div>
                            <div class="form-buttons">
                                <button type="button" class="back-btn" onclick="hideWingForm('editorial')">← Back to Wings</button>
                                <button type="submit" class="submit-btn">Save Team Member</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Show wing form
        function showWingForm(wing) {
            // Hide all wing forms
            document.querySelectorAll('.wing-form').forEach(form => {
                form.classList.remove('active');
            });

            // Remove active state from all buttons
            document.querySelectorAll('.wing-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            // Show selected wing form
            const wingForm = document.getElementById(wing + '-form');
            if (wingForm) {
                wingForm.classList.add('active');
                event.target.closest('.wing-btn').classList.add('active');
                
                // Scroll to form
                setTimeout(() => {
                    wingForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }, 100);
            }
        }

        // Hide wing form
        function hideWingForm(wing) {
            const wingForm = document.getElementById(wing + '-form');
            if (wingForm) {
                wingForm.classList.remove('active');
            }

            // Remove active state from button
            document.querySelectorAll('.wing-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            // Scroll to wing selection
            document.querySelector('.wing-buttons').scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        // Switch between Team Leader and Team Member
        function switchRole(wing, role) {
            const wingId = wing;
            
            // Remove active from all tabs in this wing
            const tabs = document.querySelectorAll(`#${wingId}-form .role-tab`);
            tabs.forEach(tab => tab.classList.remove('active'));
            
            // Hide all role sections in this wing
            const sections = document.querySelectorAll(`#${wingId}-form .role-section`);
            sections.forEach(section => section.classList.remove('active'));
            
            // Activate clicked tab
            event.target.classList.add('active');
            
            // Show selected role section
            const roleSection = document.getElementById(`${wingId}-${role}`);
            if (roleSection) {
                roleSection.classList.add('active');
            }
        }

        // File size validation
        function validateFileSize(input, maxSizeMB = 2) {
            const file = input.files[0];
            const label = input.nextElementSibling;
            
            if (file) {
                const fileSizeMB = file.size / (1024 * 1024);
                
                if (fileSizeMB > maxSizeMB) {
                    alert(`File size (${fileSizeMB.toFixed(2)}MB) exceeds the 2MB limit.`);
                    input.value = '';
                    label.innerHTML = '📸 Choose Profile Photo';
                    return false;
                } else {
                    label.innerHTML = `✅ ${file.name} (${fileSizeMB.toFixed(2)}MB)`;
                    label.style.background = 'linear-gradient(135deg, #48bb78, #38a169)';
                    label.style.color = 'white';
                    label.style.borderColor = '#48bb78';
                    return true;
                }
            }
            return true;
        }

        // Add file upload feedback
        document.querySelectorAll('.file-input').forEach(input => {
            input.addEventListener('change', function() {
                validateFileSize(this);
            });
        });

        // Form validation feedback
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('blur', function() {
                if (this.required && !this.value) {
                    this.style.borderColor = '#f56565';
                } else if (this.value) {
                    this.style.borderColor = '#48bb78';
                }
            });
        });

        // Form submission
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const fileInput = this.querySelector('.file-input');
                if (fileInput && fileInput.files.length > 0) {
                    if (!validateFileSize(fileInput)) {
                        e.preventDefault();
                        return false;
                    }
                }
            });
        });
    </script>
</body>
</html>