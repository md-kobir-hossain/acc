<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
  <meta http-equiv="Pragma" content="no-cache" />
  <meta http-equiv="Expires" content="0" />

<title>Admin House</title>
<link rel="icon" type="image/png" href="{{ asset('images/acc-club.jpg') }}">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(135deg, #f0f4ff, #e2e8f0);
      min-height: 100vh;
    }

    .admin-section {
      max-width: 1000px;
      margin: auto;
      padding: 4rem 1rem;
    }

    .section-title {
      font-size: 2.8rem;
      font-weight: bold;
      text-align: center;
      margin-bottom: 3rem;
      color: #0d6efd;
    }

    .card-style {
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      border: none;
      border-radius: 16px;
    }

    .card-style:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    .card-body button {
      width: 100%;
      font-size: 1.1rem;
    }
    /*----------------- log-out button------------------*/
    .wonderful-button {
      /* Button Styling */
      background: linear-gradient(135deg, #FF6B6B 0%, #EE4B2B 100%); /* Red gradient */
      color: white;
      border: none;
      border-radius: 50px; /* More rounded, pill shape */
      padding: 15px 35px;
      font-size: 1.5rem;
      font-weight: 700;
      cursor: pointer;
      outline: none;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
      transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1); /* Smooth transition for all properties */
      position: relative;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px; /* Space between text and icon */
      text-decoration: none; /* Remove underline for anchor tag if used as button */
    }

    /* Hover Effects */
    .wonderful-button:hover {
      background: linear-gradient(135deg, #EE4B2B 0%, #FF6B6B 100%); /* Reverse red gradient on hover */
      transform: translateY(-5px) scale(1.05); /* Lift and slightly enlarge */
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
    }

    /* Active (Click) Effects */
    .wonderful-button:active {
      transform: translateY(0) scale(1); /* Press down */
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    /* Pseudo-element for shimmer effect */
    .wonderful-button::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: rgba(255, 255, 255, 0.3); /* White shimmer */
      transform: skewX(-30deg);
      transition: left 0.6s ease-in-out;
    }

    .wonderful-button:hover::before {
      left: 100%; /* Move shimmer across button */
    }

    /* Optional: Icon Styling (using a simple emoji for demonstration) */
    .wonderful-button .icon {
      font-size: 1.8rem; /* Slightly larger icon */
      line-height: 1;
      display: inline-block;
      vertical-align: middle;
    }
  </style>
</head>
@include('navbar')
<body>
  <div class="admin-section">
  <div class="alert alert-warning text-center mt-4 shadow-sm rounded ">
    <h5 class="mb-0  fw-semibold">🔒 Please logout when your work is done!</h5>
  </div>
    <h1 class="section-title">🛠️ Admin House</h1>

    <div class="row g-4">
      <div class="col-md-6 col-lg-4">
        <div class="card card-style shadow-sm">
          <div class="card-body text-center">
            <i class="fas fa-camera-retro fa-2x mb-3 text-primary"></i>
            <h5 class="card-title mb-3">Group Photo</h5>
            <a href="{{ route('editGroupPhoto') }}"><button class="btn btn-outline-primary">Update Group Photo</button></a>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card card-style shadow-sm">
          <div class="card-body text-center">
            <i class="fas fa-calendar-alt fa-2x mb-3 text-success"></i>
            <h5 class="card-title mb-3">Event</h5>
            <a href="{{ route('choiceEventOrEventPhoto') }}"><button class="btn btn-outline-dark">Update Event</button></a>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card card-style shadow-sm">
          <div class="card-body text-center">
            <i class="fas fa-users fa-2x mb-3 text-info"></i>
            <h5 class="card-title mb-3">About Club</h5>
            <a href="{{ route('editAboutData') }}">
              <button class="btn btn-outline-info">Update About Club</button>
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card card-style shadow-sm">
          <div class="card-body text-center">
            <i class="fas fa-bell fa-2x mb-3 text-warning"></i>
            <h5 class="card-title mb-3">Notice</h5>
            <a href="{{ route('editNotice') }}">
              <button class="btn btn-outline-warning">Update Notice</button>
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card card-style shadow-sm">
          <div class="card-body text-center">
            <i class="fas fa-book fa-2x mb-3 text-secondary"></i>
            <h5 class="card-title mb-3">Courses</h5>
            <a href="{{ route('editCourse') }}">
              <button class="btn btn-outline-secondary">Update Courses</button>
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card card-style shadow-sm">
          <div class="card-body text-center">
            <i class="fas fa-chalkboard-teacher fa-2x mb-3 text-danger"></i>
            <h5 class="card-title mb-3">Teachers Panel</h5>
            <a href="{{ route('uploadTeacherPanel') }}">
              <button class="btn btn-outline-danger">Upload New Teachers Panel</button>
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card card-style shadow-sm">
          <div class="card-body text-center">
            <i class="fas fa-chalkboard-teacher fa-2x mb-3 text-danger"></i>
            <h5 class="card-title mb-3">All Teachers Panel</h5>
            <a href="{{ route('editTeacherPanel') }}">
              <button class="btn btn-outline-danger">Update Teachers panel</button>
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card card-style shadow-sm">
          <div class="card-body text-center">
            <i class="fas fa-user-graduate fa-2x mb-3 text-dark"></i>
            <h5 class="card-title mb-3">Students Panel</h5>
            <a href="{{ route('choiceAdminOrWing') }}">
            <button class="btn btn-outline-dark">Upload New Students Panel</button>
            </a>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card card-style shadow-sm">
          <div class="card-body text-center">
            <i class="fas fa-user-friends fa-2x mb-3 text-dark"></i>
            <h5 class="card-title mb-3">All Students Panel</h5>
@if($latestTimePeriod)
                <a href="{{ route('editCurrentPanel', ['timePeriod' => $latestTimePeriod]) }}">
            <button class="btn btn-outline-dark">Update Students Panel</button>
            </a>
@else
    <button class="btn btn-outline-dark">No student panel right now</button>
@endif

          </div>
        </div>
      </div>

    </div>
  </div>

  <div class="logout-button">
    <div class="d-flex justify-content-center align-items-center mb-3">
      <button class="wonderful-button" onclick="window.location.href='{{ route('home') }}'" >
        <span class="icon">✨</span>Log-out!.
      </button>
    </div>
  </div>



  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
