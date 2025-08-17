<!-- ========== Topbar Start ========== -->
<div class="navbar-custom">
  <div class="topbar container-fluid">
    <div class="d-flex align-items-center gap-1">
      <!-- Sidebar Menu Toggle Button -->
      <button class="mt-2 button-toggle-menu">
        <i class="ri-menu-line"></i>
      </button>

      <!-- Horizontal Menu Toggle Button -->
      <button
        class="navbar-toggle"
        data-bs-toggle="collapse"
        data-bs-target="#topnav-menu-content">
        <div class="lines">
          <span></span>
          <span></span>
          <span></span>
        </div>
      </button>

      <!-- Topbar Brand Logo -->
      <div class="logo-topbar">
        <!-- Logo light -->
        <a href="../index.php" class="logo-light">
          <span class="logo-lg">
            <img class="topbar-logo-img" src="assets/images/new-logo.jpg" alt="logo" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';" />
            <span class="logo-fallback" style="display: none; color: #fff; font-weight: bold;">LOGO</span>
          </span>
          <span class="logo-sm">
            <img class="topbar-logo-img-sm" src="assets/images/new-logo.jpg" alt="small logo" onerror="this.style.display='none';" />
          </span>
        </a>

        <!-- Logo Dark -->
        <a href="../index.php" class="logo-dark">
          <span class="logo-lg">
            <img class="topbar-logo-img" src="assets/images/new-logo.jpg" alt="dark logo" onerror="this.style.display='none';" />
          </span>
          <span class="logo-sm">
            <img class="topbar-logo-img-sm" src="assets/images/new-logo.jpg" alt="small logo" onerror="this.style.display='none';" />
          </span>
        </a>
      </div>

      <div class="page-title-right mt-4 d-none d-lg-block" style="position: absolute; right: 20px">
        <h4 class="welcome-text">
          <i class="ri-user-smile-line me-2"></i>Welcome Admin!
        </h4>
      </div>
    </div>
  </div>
</div>
<!-- ========== Topbar End ========== -->

<!-- ========== Left Sidebar Start ========== -->
<div class="leftside-menu enhanced-sidebar">
  <!-- Brand Logo Light -->
  <a href="../index.php" class="logo logo-light sidebar-logo-container">
    <span class="logo-lg">
      <img class="sidebar-logo-img" src="assets/images/new-logo.jpg" alt="logo" onerror="handleLogoError(this)" />
      <span class="logo-text-fallback" style="display: none;">Studio Manager</span>
    </span>
    <span class="logo-sm">
      <img class="sidebar-logo-img-sm" src="assets/images/new-logo.jpg" alt="small logo" onerror="this.style.display='none';" />
    </span>
  </a>

  <!-- Brand Logo Dark -->
  <a href="../index.php" class="logo logo-dark sidebar-logo-container">
    <span class="logo-lg">
      <img class="sidebar-logo-img" src="assets/images/new-logo.jpg" alt="dark logo" onerror="handleLogoError(this)" />
      <span class="logo-text-fallback" style="display: none;">Studio Manager</span>
    </span>
    <span class="logo-sm">
      <img class="sidebar-logo-img-sm" src="assets/images/new-logo.jpg" alt="small logo" onerror="this.style.display='none';" />
    </span>
  </a>

  <!-- Sidebar Navigation -->
  <div class="h-100 mt-4" id="leftside-menu-container" data-simplebar>
    <!--- Sidemenu -->
    <ul class="side-nav enhanced-nav">
      <li class="side-nav-title">
        <i class="ri-dashboard-line me-2"></i>Management Panel
      </li>

      <li class="side-nav-item">
        <a href="add-owner.php" class="side-nav-link enhanced-nav-link">
          <i class="ri-user-add-line nav-icon"></i>
          <span class="nav-text">Add Studio Owner</span>
          <div class="nav-hover-effect"></div>
        </a>
      </li>

      <li class="side-nav-item">
        <a href="add-studios.php" class="side-nav-link enhanced-nav-link">
          <i class="ri-building-2-line nav-icon"></i>
          <span class="nav-text">Add Studio Record</span>
          <div class="nav-hover-effect"></div>
        </a>
      </li>
      
      <li class="side-nav-item">
        <a href="view-all-studios.php" class="side-nav-link enhanced-nav-link">
          <i class="ri-building-line nav-icon"></i>
          <span class="nav-text">View All Studios</span>
          <div class="nav-hover-effect"></div>
        </a>
      </li>

      <li class="side-nav-item">
        <a href="view-all-bookings.php" class="side-nav-link enhanced-nav-link">
          <i class="ri-calendar-check-line nav-icon"></i>
          <span class="nav-text">View All Bookings</span>
          <div class="nav-hover-effect"></div>
        </a>
      </li>

      <li class="side-nav-item">
        <a href="view-reports.php" class="side-nav-link enhanced-nav-link">
          <i class="ri-file-chart-line nav-icon"></i>
          <span class="nav-text">View Reports</span>
          <div class="nav-hover-effect"></div>
        </a>
      </li>

      <li class="side-nav-item logout-item">
        <a href="logout.php" class="side-nav-link enhanced-nav-link logout-link">
          <i class="ri-logout-circle-line nav-icon"></i>
          <span class="nav-text">Logout</span>
          <div class="nav-hover-effect"></div>
        </a>
      </li>
    </ul>
    <!--- End Sidemenu -->

    <div class="clearfix"></div>
    
    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
      <div class="sidebar-footer-content">
        <small class="text-muted">
          <i class="ri-copyright-line me-1"></i>
          2024 Studio Manager
        </small>
      </div>
    </div>
  </div>
</div>
<!-- ========== Left Sidebar End ========== -->

<style>
/* Enhanced Sidebar Styling */
.enhanced-sidebar {
  background: linear-gradient(180deg, #1a1d47 0%, #14153c 100%);
  box-shadow: 2px 0 10px rgba(0, 0, 0, 0.15);
  border-right: 1px solid rgba(255, 255, 255, 0.1);
}

/* Simple Logo Styling */
.sidebar-logo-container {
  padding: 1.5rem 1rem;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 0;
  transition: all 0.3s ease;
}

.sidebar-logo-img {
  max-height: 45px;
  width: auto;
  max-width: 100%;
  transition: all 0.3s ease;
}

.sidebar-logo-img:hover {
  transform: scale(1.05);
  filter: brightness(1.1);
}

.sidebar-logo-img-sm {
  max-height: 35px;
  width: auto;
}

.logo-text-fallback {
  color: #fff;
  font-size: 1.2rem;
  font-weight: 600;
  text-decoration: none;
  background: linear-gradient(45deg, #667eea, #764ba2);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

/* Topbar Logo Styling */
.topbar-logo-img {
  max-height: 35px;
  width: auto;
}

.topbar-logo-img-sm {
  max-height: 30px;
  width: auto;
}

.logo-fallback {
  font-size: 1rem;
  font-weight: 600;
}

.welcome-text {
  color: #495057;
  font-weight: 500;
  margin: 0;
  display: flex;
  align-items: center;
}

/* Enhanced Navigation */
.enhanced-nav {
  padding: 0;
}

.side-nav-title {
  color: rgba(255, 255, 255, 0.8);
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 1px;
  padding: 1.5rem 1.5rem 0.5rem;
  margin-bottom: 0.5rem;
  display: flex;
  align-items: center;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  margin-bottom: 1rem;
}

.side-nav-item {
  margin-bottom: 0.25rem;
}

.enhanced-nav-link {
  display: flex;
  align-items: center;
  padding: 0.875rem 1.5rem;
  color: rgba(255, 255, 255, 0.85);
  text-decoration: none;
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
  border-radius: 0 25px 25px 0;
  margin-right: 1rem;
}

.enhanced-nav-link:hover {
  color: #fff;
  background: linear-gradient(135deg, rgba(102, 126, 234, 0.2), rgba(118, 75, 162, 0.2));
  transform: translateX(5px);
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.enhanced-nav-link.active {
  background: linear-gradient(135deg, #667eea, #764ba2);
  color: #fff;
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.nav-icon {
  font-size: 1.1rem;
  margin-right: 0.875rem;
  width: 20px;
  text-align: center;
  transition: all 0.3s ease;
}

.enhanced-nav-link:hover .nav-icon {
  transform: scale(1.1);
}

.nav-text {
  font-size: 0.875rem;
  font-weight: 500;
}

.nav-hover-effect {
  position: absolute;
  top: 0;
  left: 0;
  width: 0;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
  transition: all 0.5s ease;
  z-index: -1;
}

.enhanced-nav-link:hover .nav-hover-effect {
  width: 100%;
}

/* Logout Special Styling */
.logout-item {
  margin-top: auto;
  padding-top: 1rem;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.logout-link {
  background: rgba(220, 53, 69, 0.1);
  border-left: 3px solid transparent;
}

.logout-link:hover {
  background: linear-gradient(135deg, rgba(220, 53, 69, 0.2), rgba(220, 53, 69, 0.3));
  border-left-color: #dc3545;
  color: #fff;
}

/* Sidebar Footer */
.sidebar-footer {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  padding: 1rem 1.5rem;
  background: rgba(0, 0, 0, 0.2);
  border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.sidebar-footer-content {
  text-align: center;
}

/* Responsive Design */
@media (max-width: 768px) {
  .sidebar-logo-img {
    max-height: 50px;
  }
  
  .enhanced-nav-link {
    padding: 0.75rem 1rem;
    margin-right: 0.5rem;
  }
  
  .nav-text {
    font-size: 0.8rem;
  }
  
  .page-title-right {
    display: none !important;
  }
}

/* Active Link Detection */
.enhanced-nav-link[href*="add-owner"]:hover,
.enhanced-nav-link[href*="add-studios"]:hover,
.enhanced-nav-link[href*="view-all-studios"]:hover,
.enhanced-nav-link[href*="view-all-bookings"]:hover,
.enhanced-nav-link[href*="view-reports"]:hover {
  background: linear-gradient(135deg, rgba(102, 126, 234, 0.3), rgba(118, 75, 162, 0.3));
}

/* Logo Loading Animation */
@keyframes logoFadeIn {
  from {
    opacity: 0;
    transform: scale(0.8);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

.sidebar-logo-img,
.topbar-logo-img {
  animation: logoFadeIn 0.5s ease-out;
}

/* Smooth Transitions */
* {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
</style>

<script>
// JavaScript for logo error handling and active link detection
function handleLogoError(img) {
  console.warn('Logo image failed to load:', img.src);
  img.style.display = 'none';
  const fallback = img.nextElementSibling;
  if (fallback && fallback.classList.contains('logo-text-fallback')) {
    fallback.style.display = 'block';
  }
}

// Set active navigation link based on current page
document.addEventListener('DOMContentLoaded', function() {
  const currentPage = window.location.pathname.split('/').pop();
  const navLinks = document.querySelectorAll('.enhanced-nav-link');
  
  navLinks.forEach(link => {
    const href = link.getAttribute('href');
    if (href && href.includes(currentPage)) {
      link.classList.add('active');
    }
  });
  
  // Debug logo loading
  const logoImages = document.querySelectorAll('.sidebar-logo-img, .topbar-logo-img');
  logoImages.forEach(img => {
    img.onload = function() {
      console.log('Logo loaded successfully:', this.src);
    };
    img.onerror = function() {
      console.error('Failed to load logo:', this.src);
      handleLogoError(this);
    };
  });
});
</script>