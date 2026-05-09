<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update and Upload Event</title>
    <link rel="icon" type="image/png" href="{{ asset('images/acc-club.jpg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">  
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        min-height: 100vh;
    }

    /* Main content spacer for demo */
    .content-spacer {
        flex: 1;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .demo-content {
        text-align: center;
        color: #1a2332;
    }

    /* Footer Styles */
    .footer {
        background: linear-gradient(135deg, #1a2332 0%, #2c3e50 50%, #1a2332 100%);
        color: #ffffff;
        padding: 4rem 0 0 0;
        position: relative;
        overflow: hidden;
    }

    .footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #b90404ff 0%, #0ff9f5ff, #d4af37);
        background-size: 200% 100%;
        animation: gradientMove 3s linear infinite;
    }

    @keyframes gradientMove {
        0% {
            background-position: 0% 0%;
        }

        100% {
            background-position: 200% 0%;
        }
    }

    .footer-main {
        padding-bottom: 3rem;
    }

    .footer h5 {
        color: #d4af37;
        font-weight: 700;
        font-size: 1.2rem;
        margin-bottom: 1.5rem;
        position: relative;
        padding-bottom: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .footer h5::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, #d4af37, #f4c430);
        border-radius: 2px;
    }

    /* Quick Links */
    .quick-links {
        list-style: none;
        padding: 0;
    }

    .quick-links li {
        margin-bottom: 0.75rem;
    }

    .quick-links li a {
        color: rgba(255, 255, 255, 0.85);
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        font-size: 0.95rem;
    }

    .quick-links li a i {
        margin-right: 10px;
        width: 20px;
        transition: all 0.3s ease;
        color: #d4af37;
    }

    .quick-links li a:hover {
        color: #d4af37;
        transform: translateX(5px);
    }

    .quick-links li a:hover i {
        transform: scale(1.2);
        color: #f4c430;
    }

    /* Login Button */
    .login-btn{
        text-decoration: none;
        color: #bcc3d0;
    }
    /*
    .login-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(135deg, #37cfd4ff 0%, #f4c430 100%);
        color: #1a2332;
        padding: 6px 16px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 700;
        margin-top: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
        border: 2px solid transparent;
    }

    .login-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 25px rgba(212, 175, 55, 0.5);
        color: #1a2332;
        border-color: rgba(255, 255, 255, 0.3);
        background: linear-gradient(135deg, #f4c430 0%, #37d4c9ff 100%);
    }
*/
    /* Contact Info */
    .contact-box {
        background: rgba(255, 255, 255, 0.05);
        padding: 2rem;
        border-radius: 15px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(212, 175, 55, 0.2);
        height: 80%;
        transition: all 0.3s ease;
    }

    .contact-box:hover {
        border-color: rgba(212, 175, 55, 0.4);
        background: rgba(255, 255, 255, 0.08);
    }

    .contact-item {
        display: flex;
        align-items: center;
        margin-bottom: 1.2rem;
        padding: 0.75rem;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .contact-item:hover {
        background: rgba(212, 175, 55, 0.1);
        transform: translateX(5px);
    }

    .contact-item i {
        color: #d4af37;
        margin-right: 15px;
        font-size: 1.2rem;
        width: 25px;
        text-align: center;
    }

    .contact-item span {
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.95rem;
    }

    /* Social Links */
    .social-links {
        display: flex;
        gap: 1rem;
        margin-top: 1.5rem;
        flex-wrap: wrap;
    }

    .social-link {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.05);
        color: #d4af37;
        text-decoration: none;
        transition: all 0.3s ease;
        border: 2px solid rgba(212, 175, 55, 0.3);
        font-size: 1.1rem;
    }

    .social-link:hover {
        background: linear-gradient(135deg, #d4af37 0%, #f4c430 100%);
        color: #1a2332;
        transform: translateY(-5px) rotate(360deg);
        box-shadow: 0 5px 20px rgba(212, 175, 55, 0.4);
        border-color: transparent;
    }

    /* About Section */
    .about-box {
        background: rgba(255, 255, 255, 0.05);
        padding: 2rem;
        border-radius: 15px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(212, 175, 55, 0.2);
        height: 75%;
        transition: all 0.3s ease;
    }

    .about-box:hover {
        border-color: rgba(212, 175, 55, 0.4);
        background: rgba(255, 255, 255, 0.08);
    }

    .about-box p {
        color: rgba(255, 255, 255, 0.85);
        line-height: 1.8;
        font-size: 0.95rem;
    }

    /* Footer Bottom */
    .footer-bottom {
        background: rgba(0, 0, 0, 0.3);
        padding: 1.5rem 0;
        border-top: 1px solid rgba(212, 175, 55, 0.2);
    }

    .footer-bottom-content {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
    }

    .copyright,
    .made-with,
    .developer-info {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.9rem;
    }

    .heartbeat {
        display: inline-block;
        color: #d4af37;
        animation: heartbeat 1.5s ease-in-out infinite;
    }

    @keyframes heartbeat {

        0%,
        100% {
            transform: scale(1);
        }

        10%,
        30% {
            transform: scale(1.2);
        }

        20%,
        40% {
            transform: scale(1);
        }
    }

    .developer-info a {
        color: #d4af37;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .developer-info a:hover {
        color: #f4c430;
        text-decoration: underline;
    }

    /* Professional Badge */
    .professional-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(212, 175, 55, 0.1);
        color: #d4af37;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-top: 1rem;
        border: 1px solid rgba(212, 175, 55, 0.3);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .footer {
            padding: 3rem 0 0 0;
        }

        .footer h5 {
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }

        .contact-box,
        .about-box {
            margin-bottom: 2rem;
        }

        .login-btn {
            width: 100%;
            justify-content: center;
        }

        .footer-bottom-content {
            flex-direction: column;
            text-align: center;
            gap: 0.75rem;
        }

        .social-links {
            justify-content: center;
        }

        .back-to-top {
            bottom: 20px;
            right: 20px;
            width: 45px;
            height: 45px;
        }
    }

    @media (max-width: 576px) {
        .footer h5::after {
            left: 50%;
            transform: translateX(-50%);
        }

        .contact-item {
            font-size: 0.85rem;
        }

        .about-box p {
            font-size: 0.9rem;
        }
    }
    </style>
</head>

<body>



    <!-- Footer -->
    <footer class="footer">
        <div class="footer-main">
            <div class="container">
                <div class="row g-4">
                    <!-- Quick Links Column -->
                    <div class="col-lg-3 col-md-6">
                        <h5><i class="fas fa-link me-2"></i>Quick Links</h5>
                        <ul class="quick-links">
                            <li><a href="/#scrollspyHeading1"><i class="fas fa-home"></i>Home</a></li>
                            <li><a href="/#scrollspyHeading2"><i class="fas fa-calendar-alt"></i>Events</a></li>
                            <li><a href="/#scrollspyHeading3"><i class="fas fa-info-circle"></i>About</a></li>
                            <li><a href="/#scrollspyHeading4"><i class="fas fa-bell"></i>Notices</a></li>
                            <li><a href="/#scrollspyHeading5"><i class="fas fa-book"></i>Courses</a></li>
                            <li><a href="/#scrollspyHeading6"><i class="fas fa-cog"></i>Admin Panel</a></li>
                        </ul>
                        <a href="{{ route('log-in') }}" class="login-btn">
                            <i class="fas fa-user-shield"></i>
                            Admin Login
                        </a>
                    </div>

                    <!-- Contact Information Column -->
                    <div class="col-lg-4 col-md-6">
                        <h5><i class="fas fa-address-book me-2"></i>Contact Us</h5>
                        <div class="contact-box">
                            <div class="contact-item">
                                <i class="fas fa-envelope"></i>
                                <span>awclub.acc@gmail.com</span>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-phone"></i>
                                <span>+880 123 456 7890</span>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Kishoreganj, Dhaka, Bangladesh</span>
                            </div>
                            <div class="social-links">
                                <a href="https://www.facebook.com/profile.php?id=61572333756640" class="social-link"
                                    title="Facebook" target="_blank" rel="noopener noreferrer">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="social-link" title="Twitter" target="_blank"
                                    rel="noopener noreferrer">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="social-link" title="LinkedIn" target="_blank"
                                    rel="noopener noreferrer">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                <a href="#" class="social-link" title="Instagram" target="_blank"
                                    rel="noopener noreferrer">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- About Column -->
                    <div class="col-lg-5 col-md-12">
                        <h5><i class="fas fa-building me-2"></i>About Accounting Wizard</h5>
                        <div class="about-box">
                            <p>
                                Accounting Wizard is a premier platform dedicated to empowering students and
                                professionals
                                with comprehensive accounting knowledge and practical skills. We provide cutting-edge
                                courses,
                                real-world training, and innovative solutions to help you excel in the dynamic field of
                                accounting.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="container">
                <div class="footer-bottom-content">
                    <div class="copyright">
                        <i class="far fa-copyright"></i> 2025 Accounting Wizard. All rights reserved.
                    </div>
                    <div class="developer-info">
                        Developed by <a href="{{ route('developer-information') }}" target="_blank">Developer Information</a>
                    </div>
                    <div class="made-with">
                        Crafted in Bangladesh
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script>
    // Back to Top Button Functionality
    const backToTopButton = document.getElementById('backToTop');

    function scrollToTop() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    // Show/Hide Back to Top Button
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTopButton.classList.add('visible');
        } else {
            backToTopButton.classList.remove('visible');
        }
    });

    // Bounce animation for demo arrow
    const style = document.createElement('style');
    style.textContent = `
            @keyframes bounce {
                0%, 20%, 50%, 80%, 100% {
                    transform: translateY(0);
                }
                40% {
                    transform: translateY(-20px);
                }
                60% {
                    transform: translateY(-10px);
                }
            }
        `;
    document.head.appendChild(style);
    </script>
</body>

</html>