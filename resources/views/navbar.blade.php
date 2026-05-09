    <link rel="stylesheet" href="{{ url('CSS/navbar.css') }}">


<nav id="navbar-example2" class="navbar navbar-expand-lg px-3 mb-3 fixed-top custom-navbar">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="#">
      <img src="images/acc-club.jpg" alt="Accounting Wizard Logo"
           width="40" height="40"
           class="d-inline-block align-text-top me-2 logo-img">
      Accounting Wizard Club
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav" aria-controls="navbarNav" 
            aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="nav nav-pills ms-auto align-items-center">

        <li class="nav-item">
          <a class="nav-link" href="#scrollspyHeading1">HOME</a>
        </li>

        <!-- EVENT DROPDOWN -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle bg-transparent"
             href="#" data-bs-toggle="dropdown" aria-expanded="false">
            EVENT
          </a>
          <ul class="dropdown-menu">
            <li>
              <a class="dropdown-item text-dark" href="#scrollspyHeading2">EVENT</a>
            </li>
            <li>
              <a class="dropdown-item text-dark" href="{{ route('showAllEventPhoto') }}">GALLERY</a>
            </li>
          </ul>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#scrollspyHeading3">ABOUT</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#scrollspyHeading4">NOTICE</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#scrollspyHeading5">COURSES</a>
        </li>

        <!-- EXECUTIVE BOARD DROPDOWN -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle bg-transparent"
             href="#" data-bs-toggle="dropdown" aria-expanded="false">
            EXECUTIVE BOARD
          </a>

          <ul class="dropdown-menu">

            <li class="dropdown-submenu">
              <a class="dropdown-item dropdown-toggle text-dark" href="#" 
                 data-bs-toggle="dropdown" aria-expanded="false">
                FACULTY MEMBER
              </a>
              <ul class="dropdown-menu">
    <li><a class="dropdown-item text-dark" href="{{ route('teacherCurrentPanel') }}">CURRENT FACULTY MEMBER</a></li>
    <li><a class="dropdown-item text-dark" href="{{ route('teacherPreviousPanel') }}">FORMER FACULTY MEMBER</a></li>
              </ul>
            </li>

            <li class="dropdown-submenu">
              <a class="dropdown-item dropdown-toggle text-dark" href="#"
                 data-bs-toggle="dropdown" aria-expanded="false">
                EXECUTIVE TEAM
              </a>
              <ul class="dropdown-menu">
                <li>    @if($latestTimePeriod)
        <a class="dropdown-item text-dark" href="{{ route('studentCurrentPanel', ['timePeriod' => $latestTimePeriod]) }}">
            CURRENT EXECUTIVE TEAM
        </a>
    @else
        <p>No panel available</p>
    @endif</li>
                <li><a class="dropdown-item text-dark"href="{{ route('studentPreviousPanel') }}">FORMER EXECUTIVE TEAM</a></li>
              </ul>
            </li>

          </ul>
        </li>

      </ul>
    </div>
  </div>
</nav>

<script>
// Enhanced mobile submenu functionality
document.addEventListener('DOMContentLoaded', function() {
  if (window.innerWidth <= 991.98) {
    const submenuToggles = document.querySelectorAll('.dropdown-submenu > .dropdown-toggle');
    
    submenuToggles.forEach(toggle => {
      toggle.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const parent = this.closest('.dropdown-submenu');
        const wasOpen = parent.classList.contains('show');
        
        // Close all other submenus
        document.querySelectorAll('.dropdown-submenu').forEach(item => {
          item.classList.remove('show');
        });
        
        // Toggle current submenu
        if (!wasOpen) {
          parent.classList.add('show');
        }
      });
    });
  }
});
</script>