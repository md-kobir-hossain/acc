<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Portal - Secure Login</title>
  <link rel="icon" type="image/png" href="{{ asset('images/acc-club.jpg') }}">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <style>
    :root {
      --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
      --card-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
      --input-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
      --hover-transform: translateY(-2px);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1rem;
      position: relative;
      overflow-x: hidden;
    }

    /* Animated background elements */
    .bg-animation {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 0;
    }

    .floating-shape {
      position: absolute;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.1);
      animation: float 6s ease-in-out infinite;
    }

    .shape-1 {
      width: 80px;
      height: 80px;
      top: 20%;
      left: 10%;
      animation-delay: 0s;
    }

    .shape-2 {
      width: 120px;
      height: 120px;
      top: 60%;
      right: 15%;
      animation-delay: 2s;
    }

    .shape-3 {
      width: 60px;
      height: 60px;
      bottom: 20%;
      left: 20%;
      animation-delay: 4s;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-20px) rotate(180deg); }
    }

    .login-container {
      position: relative;
      z-index: 1;
      width: 100%;
      max-width: 450px;
    }

    .card {
      border: none;
      border-radius: 24px;
      box-shadow: var(--card-shadow);
      padding: 3rem 2.5rem;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: var(--primary-gradient);
    }

    .card:hover {
      transform: var(--hover-transform);
      box-shadow: 0 25px 80px rgba(0, 0, 0, 0.15);
    }

    .logo-section {
      text-align: center;
      margin-bottom: 2.5rem;
    }

    .logo-icon {
      width: 64px;
      height: 64px;
      background: var(--primary-gradient);
      border-radius: 16px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1rem;
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
      transition: all 0.3s ease;
    }

    .logo-icon:hover {
      transform: scale(1.05) rotate(5deg);
    }

    .logo-icon i {
      font-size: 28px;
      color: white;
    }

    .card-title {
      font-size: 2rem;
      font-weight: 700;
      background: var(--primary-gradient);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 0.5rem;
    }

    .card-subtitle {
      color: #64748b;
      font-weight: 400;
      font-size: 0.95rem;
    }

    .form-floating {
      margin-bottom: 1.5rem;
      position: relative;
    }

    .form-control {
      border: 2px solid #e2e8f0;
      border-radius: 12px;
      padding: 1rem 1rem 1rem 3rem;
      font-size: 1rem;
      transition: all 0.3s ease;
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(10px);
    }

    .form-control:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
      background: white;
    }

    .input-icon {
      position: absolute;
      left: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: #94a3b8;
      font-size: 1.1rem;
      z-index: 5;
      transition: color 0.3s ease;
    }

    .form-control:focus + .input-icon {
      color: #667eea;
    }

    .form-floating > label {
      left: 3rem;
      color: #64748b;
      font-weight: 500;
    }

    .password-toggle {
      position: absolute;
      right: 1rem;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: #94a3b8;
      cursor: pointer;
      font-size: 1.1rem;
      z-index: 5;
    }

    .password-toggle:hover {
      color: #667eea;
    }

    .form-check {
      margin-bottom: 2rem;
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }

    .form-check-input {
      width: 1.2rem;
      height: 1.2rem;
      border-radius: 6px;
      border: 2px solid #e2e8f0;
    }

    .form-check-input:checked {
      background-color: #667eea;
      border-color: #667eea;
    }

    .form-check-label {
      font-weight: 500;
      color: #475569;
      cursor: pointer;
    }

    .btn-primary {
      width: 100%;
      border: none;
      border-radius: 12px;
      padding: 1rem;
      font-weight: 600;
      font-size: 1.05rem;
      background: var(--primary-gradient);
      color: white;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .btn-primary::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s;
    }

    .btn-primary:hover::before {
      left: 100%;
    }

    .btn-primary:hover {
      transform: var(--hover-transform);
      box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
    }

    .btn-primary:active {
      transform: translateY(0);
    }

    .divider {
      display: flex;
      align-items: center;
      margin: 2rem 0;
      color: #94a3b8;
      font-size: 0.9rem;
    }

    .divider::before,
    .divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: #e2e8f0;
    }

    .divider span {
      padding: 0 1rem;
      background: white;
    }

    .footer-links {
      text-align: center;
      margin-top: 2rem;
    }

    .footer-links a {
      color: #667eea;
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s ease;
      display: inline-block;
      margin: 0.25rem 0;
    }

    .footer-links a:hover {
      color: #5a67d8;
      transform: translateY(-1px);
    }

    .footer-links p {
      margin: 0.5rem 0;
      color: #64748b;
    }

    /* Loading animation */
    .btn-loading {
      position: relative;
      color: transparent !important;
    }

    .btn-loading::after {
      content: '';
      position: absolute;
      width: 20px;
      height: 20px;
      top: 50%;
      left: 50%;
      margin-left: -10px;
      margin-top: -10px;
      border: 2px solid transparent;
      border-top: 2px solid white;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    /* Responsive adjustments */
    @media (max-width: 576px) {
      .card {
        padding: 2rem 1.5rem;
        margin: 1rem;
      }
      
      .card-title {
        font-size: 1.75rem;
      }
    }

    /* Success message animation */
    .success-message {
      background: linear-gradient(135deg, #10b981, #059669);
      color: white;
      padding: 1rem;
      border-radius: 12px;
      margin-bottom: 1.5rem;
      text-align: center;
      font-weight: 500;
      transform: translateY(-10px);
      opacity: 0;
      animation: slideIn 0.5s ease forwards;
    }

    @keyframes slideIn {
      to {
        transform: translateY(0);
        opacity: 1;
      }
    }
  </style>
</head>
<body>
  <!-- Animated background -->
  <div class="bg-animation">
    <div class="floating-shape shape-1"></div>
    <div class="floating-shape shape-2"></div>
    <div class="floating-shape shape-3"></div>
  </div>

  <div class="login-container">
    <div class="card">
      <div class="logo-section text-center mb-4">
        <div class="logo-icon mb-2">
          <i class="bi bi-shield-lock fs-1"></i>
        </div>
        <h1 class="card-title">Reset Your Password</h1>
      </div>

      <form id="loginForm" action="{{ route('resetPassword') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        @if($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <div class="form-floating mb-3 position-relative">
          <input type="email" name="email" class="form-control ps-5" id="email" placeholder="name@example.com" required />
          <i class="bi bi-envelope input-icon"></i>
          <label for="email">Email address</label>
        </div>


        <div class="form-floating mb-3 position-relative">
          <input type="password" name="password" class="form-control ps-5" id="password" placeholder="Password" required />
            <i class="bi bi-lock input-icon"></i>
          <button type="button" class="password-toggle" id="passwordToggle">
            <i class="bi bi-eye"></i>
          </button>
          <label for="password">New Password</label>
        </div>

        <div class="form-floating mb-3 position-relative">
          <input type="password" name="password_confirmation" class="form-control ps-5" id="password" placeholder="Password" required />
          <i class="bi bi-lock input-icon"></i>
          <button type="button" class="password-toggle" id="passwordToggle">
            <i class="bi bi-eye"></i>
          </button>
          <label for="password_confirmation">Retype New Password</label>
        </div>


        <button type="submit" class="btn btn-primary w-100" id="loginBtn">
          <i class="bi bi-box-arrow-in-right me-2"></i>
          Submit
        </button>
      </form>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



  <script>
    // Toggle password visibility
    const passwordToggle = document.getElementById('passwordToggle');
    const passwordInput = document.getElementById('password');

    passwordToggle.addEventListener('click', function () {
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);
      this.querySelector('i').classList.toggle('bi-eye');
      this.querySelector('i').classList.toggle('bi-eye-slash');
    });

    // Animate card on load
    window.addEventListener('load', () => {
      const card = document.querySelector('.card');
      card.style.opacity = '0';
      card.style.transform = 'translateY(20px) scale(0.95)';

      setTimeout(() => {
        card.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
        card.style.opacity = '1';
        card.style.transform = 'translateY(0) scale(1)';
      }, 100);
    });
  </script>
</body>

</html>
