<!-- Top Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm" id="topNavbar">
  <div class="container-fluid">
    <!-- Mobile Menu Toggle -->
    <button class="navbar-toggler border-0 d-lg-none" type="button" onclick="toggleSidebar()">
      <i class="bi bi-list fs-4"></i>
    </button>

    <!-- Search Bar -->
    <div class="navbar-search d-none d-md-flex">
      <div class="search-container">
        <i class="bi bi-search search-icon"></i>
        <input type="text" class="form-control search-input" placeholder="Tìm kiếm...">
        <div class="search-suggestions" id="searchSuggestions">
          <!-- Search suggestions will be populated here -->
        </div>
      </div>
    </div>

    <!-- Right Side Navigation -->
    <div class="navbar-nav ms-auto d-flex flex-row align-items-center">
      <!-- Quick Actions -->
      <div class="nav-item dropdown me-3">
        <button class="btn btn-outline-primary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
          <i class="bi bi-plus-circle me-1"></i> Thêm mới
        </button>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="{{ route('sanpham.create') ?? '#' }}">
              <i class="bi bi-box me-2"></i>Sản phẩm
            </a></li>
          <li><a class="dropdown-item" href="/admin/danhmuc/create">
              <i class="bi bi-tags me-2"></i>Danh mục
            </a></li>
          <li><a class="dropdown-item" href="/admin/voucher/create">
              <i class="bi bi-ticket me-2"></i>Voucher
            </a></li>
          <li>
            <hr class="dropdown-divider">
          </li>
          <li><a class="dropdown-item" href="/admin/khachhang/create">
              <i class="bi bi-person-plus me-2"></i>Khách hàng
            </a></li>
        </ul>
      </div>

      <!-- Notifications -->
      <div class="nav-item dropdown me-3">
        <a class="nav-link position-relative" href="#" role="button" data-bs-toggle="dropdown">
          <i class="bi bi-bell fs-5"></i>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
            5
            <span class="visually-hidden">thông báo chưa đọc</span>
          </span>
        </a>
        <div class="dropdown-menu dropdown-menu-end notification-dropdown">
          <div class="dropdown-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Thông báo</h6>
            <small><a href="#" class="text-primary">Đánh dấu tất cả đã đọc</a></small>
          </div>
          <div class="dropdown-divider"></div>

          <a class="dropdown-item notification-item unread" href="#">
            <div class="notification-icon bg-primary">
              <i class="bi bi-cart-check text-white"></i>
            </div>
            <div class="notification-content">
              <div class="notification-title">Đơn hàng mới</div>
              <div class="notification-text">Có 3 đơn hàng mới cần xử lý</div>
              <div class="notification-time">5 phút trước</div>
            </div>
          </a>

          <a class="dropdown-item notification-item" href="#">
            <div class="notification-icon bg-warning">
              <i class="bi bi-exclamation-triangle text-white"></i>
            </div>
            <div class="notification-content">
              <div class="notification-title">Sản phẩm hết hàng</div>
              <div class="notification-text">iPhone 15 Pro sắp hết hàng</div>
              <div class="notification-time">1 giờ trước</div>
            </div>
          </a>

          <a class="dropdown-item notification-item" href="#">
            <div class="notification-icon bg-success">
              <i class="bi bi-person-check text-white"></i>
            </div>
            <div class="notification-content">
              <div class="notification-title">Khách hàng mới</div>
              <div class="notification-text">5 khách hàng mới đăng ký</div>
              <div class="notification-time">2 giờ trước</div>
            </div>
          </a>

          <div class="dropdown-divider"></div>
          <a class="dropdown-item text-center text-primary" href="/admin/messages">
            Xem tất cả tin nhắn
          </a>
        </div>
      </div>

      <!-- User Profile -->
      <div class="nav-item dropdown">
        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
          @auth
          <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=6366f1&color=fff"
            alt="Avatar" class="user-avatar me-2">
          <span class="user-name d-none d-lg-inline">{{ Auth::user()->name }}</span>
          @else
          <i class="bi bi-person-circle fs-4 me-2"></i>
          <span class="user-name d-none d-lg-inline">Guest</span>
          @endauth
        </a>
        <ul class="dropdown-menu dropdown-menu-end user-dropdown">
          @auth
          <li class="dropdown-header">
            <div class="user-info">
              <div class="user-name-header">{{ Auth::user()->name }}</div>
              <div class="user-email">{{ Auth::user()->email }}</div>
            </div>
          </li>
          <li>
            <hr class="dropdown-divider">
          </li>
          <li><a class="dropdown-item" href="/admin/profile">
              <i class="bi bi-person me-2"></i>Hồ sơ cá nhân
            </a></li>
          <li><a class="dropdown-item" href="/admin/settings">
              <i class="bi bi-gear me-2"></i>Cài đặt tài khoản
            </a></li>
          <li><a class="dropdown-item" href="/admin/activity">
              <i class="bi bi-clock-history me-2"></i>Lịch sử hoạt động
            </a></li>
          <li>
            <hr class="dropdown-divider">
          </li>
          <li><a class="dropdown-item" href="/" target="_blank">
              <i class="bi bi-box-arrow-up-right me-2"></i>Xem trang web
            </a></li>
          <li>
            <hr class="dropdown-divider">
          </li>
          <li>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
              @csrf
              <button class="dropdown-item text-danger" type="submit"
                onclick="return confirm('Bạn có chắc chắn muốn đăng xuất?')">
                <i class="bi bi-box-arrow-right me-2"></i>Đăng xuất
              </button>
            </form>
          </li>
          @else
          <li><a class="dropdown-item" href="{{ route('login') }}">
              <i class="bi bi-box-arrow-in-right me-2"></i>Đăng nhập
            </a></li>
          <li><a class="dropdown-item" href="{{ route('register') }}">
              <i class="bi bi-person-plus me-2"></i>Đăng ký
            </a></li>
          @endauth
        </ul>
      </div>
    </div>
  </div>
</nav>

<style>
  /* Navbar Styles */
  .navbar {
    position: fixed;
    top: 0;
    left: var(--sidebar-width);
    right: 0;
    height: var(--navbar-height);
    z-index: 999;
    transition: left 0.3s ease;
    border-bottom: 1px solid var(--border-color);
  }

  /* Search */
  .navbar-search {
    flex: 1;
    max-width: 400px;
    margin: 0 2rem;
  }

  .search-container {
    position: relative;
  }

  .search-input {
    padding-left: 2.5rem;
    border: 1px solid var(--border-color);
    border-radius: 25px;
    background: #f8fafc;
    transition: all 0.3s ease;
  }

  .search-input:focus {
    background: white;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    border-color: var(--primary-color);
  }

  .search-icon {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-light);
    z-index: 10;
  }

  .search-suggestions {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    display: none;
    z-index: 1000;
  }

  /* User Avatar */
  .user-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    object-fit: cover;
  }

  /* Dropdown Styles */
  .dropdown-menu {
    border: 1px solid var(--border-color);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    border-radius: 8px;
    padding: 0.5rem 0;
  }

  .dropdown-header {
    padding: 0.75rem 1rem;
    font-weight: 600;
    color: var(--text-dark);
  }

  .dropdown-item {
    padding: 0.5rem 1rem;
    transition: background-color 0.2s ease;
  }

  .dropdown-item:hover {
    background-color: #f8fafc;
  }

  /* Notification Dropdown */
  .notification-dropdown {
    width: 350px;
    max-height: 400px;
    overflow-y: auto;
  }

  .notification-item {
    display: flex;
    align-items: flex-start;
    padding: 1rem;
    border-bottom: 1px solid #f1f5f9;
    text-decoration: none;
    color: inherit;
  }

  .notification-item:hover {
    background-color: #f8fafc;
  }

  .notification-item.unread {
    background-color: #f0f9ff;
  }

  .notification-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 0.75rem;
    flex-shrink: 0;
  }

  .notification-content {
    flex: 1;
  }

  .notification-title {
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 0.25rem;
  }

  .notification-text {
    font-size: 0.8rem;
    color: var(--text-light);
    margin-bottom: 0.25rem;
  }

  .notification-time {
    font-size: 0.75rem;
    color: var(--text-light);
  }

  /* Message Dropdown */
  .message-dropdown {
    width: 300px;
    max-height: 400px;
    overflow-y: auto;
  }

  .message-item {
    display: flex;
    align-items: center;
    padding: 1rem;
    border-bottom: 1px solid #f1f5f9;
    text-decoration: none;
    color: inherit;
  }

  .message-item:hover {
    background-color: #f8fafc;
  }

  .message-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    margin-right: 0.75rem;
    flex-shrink: 0;
  }

  .message-content {
    flex: 1;
  }

  .message-name {
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 0.25rem;
  }

  .message-text {
    font-size: 0.8rem;
    color: var(--text-light);
    margin-bottom: 0.25rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .message-time {
    font-size: 0.75rem;
    color: var(--text-light);
  }

  /* User Dropdown */
  .user-dropdown {
    width: 250px;
  }

  .user-info {
    text-align: center;
  }

  .user-name-header {
    font-weight: 600;
    color: var(--text-dark);
  }

  .user-email {
    font-size: 0.8rem;
    color: var(--text-light);
  }

  /* Badge styles */
  .badge {
    font-size: 0.7rem;
  }

  /* Responsive */
  @media (max-width: 768px) {
    .navbar {
      left: 0;
    }

    .navbar-search {
      display: none !important;
    }

    .user-name {
      display: none !important;
    }

    .notification-dropdown,
    .message-dropdown {
      width: 280px;
    }
  }

  /* Dark mode support */
  @media (prefers-color-scheme: dark) {
    .navbar {
      background: #1e293b !important;
      border-color: #334155;
    }

    .search-input {
      background: #334155;
      border-color: #475569;
      color: white;
    }

    .dropdown-menu {
      background: #1e293b;
      border-color: #334155;
    }

    .dropdown-item {
      color: #e2e8f0;
    }

    .dropdown-item:hover {
      background-color: #334155;
    }
  }
</style>

<script>
  // Search functionality
  document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('.search-input');
    const searchSuggestions = document.querySelector('.search-suggestions');

    if (searchInput) {
      searchInput.addEventListener('input', function() {
        const query = this.value.trim();
        if (query.length >= 2) {
          // Show suggestions (you can implement AJAX search here)
          showSearchSuggestions(query);
        } else {
          hideSearchSuggestions();
        }
      });

      searchInput.addEventListener('focus', function() {
        if (this.value.trim().length >= 2) {
          showSearchSuggestions(this.value.trim());
        }
      });

      document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !searchSuggestions.contains(e.target)) {
          hideSearchSuggestions();
        }
      });
    }
  });

  function showSearchSuggestions(query) {
    const suggestions = document.getElementById('searchSuggestions');
    // Mock suggestions - replace with actual search results
    const mockResults = [{
        type: 'product',
        title: 'iPhone 15 Pro',
        url: '/admin/sanpham/1'
      },
      {
        type: 'customer',
        title: 'Nguyễn Văn A',
        url: '/admin/khachhang/1'
      },
      {
        type: 'order',
        title: 'Đơn hàng #12345',
        url: '/admin/donhang/12345'
      }
    ];

    let html = '';
    mockResults.forEach(item => {
      html += `
            <a href="${item.url}" class="dropdown-item d-flex align-items-center">
                <i class="bi bi-${getIconByType(item.type)} me-2"></i>
                <span>${item.title}</span>
            </a>
        `;
    });

    suggestions.innerHTML = html;
    suggestions.style.display = 'block';
  }

  function hideSearchSuggestions() {
    const suggestions = document.getElementById('searchSuggestions');
    suggestions.style.display = 'none';
  }

  function getIconByType(type) {
    const icons = {
      'product': 'box',
      'customer': 'person',
      'order': 'cart',
      'category': 'tags'
    };
    return icons[type] || 'search';
  }
</script>="/admin/thongbao">
Xem tất cả thông báo
</a>
</div>
</div>

<!-- Messages -->
<!-- Messages -->
<div class="nav-item dropdown me-3">
  <a class="nav-link position-relative" href="#" role="button" data-bs-toggle="dropdown">
    <i class="bi bi-chat-dots fs-5"></i>
    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">
      2
      <span class="visually-hidden">tin nhắn chưa đọc</span>
    </span>
  </a>
  <div class="dropdown-menu dropdown-menu-end message-dropdown">
    <div class="dropdown-header d-flex justify-content-between align-items-center">
      <h6 class="mb-0">Tin nhắn</h6>
      <small><a href="#" class="text-primary">Đánh dấu tất cả đã đọc</a></small>
    </div>
    <div class="dropdown-divider"></div>

    <a class="dropdown-item message-item unread" href="#">
      <img src="https://ui-avatars.com/api/?name=Nguyen+Van+A&background=6366f1&color=fff"
        alt="Avatar" class="message-avatar">
      <div class="message-content">
        <div class="message-name">Nguyễn Văn A</div>
        <div class="message-text">Khi nào có hàng iPhone 15?</div>
        <div class="message-time">10 phút trước</div>
      </div>
    </a>

    <a class="dropdown-item message-item unread" href="#">
      <img src="https://ui-avatars.com/api/?name=Tran+Thi+B&background=ef4444&color=fff"
        alt="Avatar" class="message-avatar">
      <div class="message-content">
        <div class="message-name">Trần Thị B</div>
        <div class="message-text">Đơn hàng của tôi thế nào rồi?</div>
        <div class="message-time">1 giờ trước</div>
      </div>
    </a>

    <a class="dropdown-item message-item" href="#">
      <img src="https://ui-avatars.com/api/?name=Le+Van+C&background=10b981&color=fff"
        alt="Avatar" class="message-avatar">
      <div class="message-content">
        <div class="message-name">Lê Văn C</div>
        <div class="message-text">Cảm ơn shop đã hỗ trợ!</div>
        <div class="message-time">3 giờ trước</div>
      </div>
    </a>

    <div class="dropdown-divider"></div>
    <a class="dropdown-item text-center text-primary" href="/admin/tinnhan">
      Xem tất cả tin nhắn
    </a>
  </div>
</div>

<!-- Dark Mode Toggle -->
<div class="nav-item me-3">
  <button class="nav-link btn btn-link" id="darkModeToggle">
    <i class="bi bi-moon fs-5"></i>
  </button>
</div>

<!-- Fullscreen Toggle -->
<div class="nav-item me-3 d-none d-md-block">
  <button class="nav-link btn btn-link" id="fullscreenToggle">
    <i class="bi bi-fullscreen fs-5"></i>
  </button>
</div>
</div>
</div>
</nav>

<!-- Additional Styles -->
<style>
  /* Dark Mode Toggle */
  #darkModeToggle {
    color: var(--text-color);
    transition: all 0.3s ease;
  }

  /* Fullscreen Toggle */
  #fullscreenToggle {
    color: var(--text-color);
  }

  /* Message Item */
  .message-item.unread {
    background-color: #f0f9ff;
  }

  .message-item.unread .message-name {
    font-weight: 700;
  }

  /* Animation for notifications */
  @keyframes pulse {
    0% {
      transform: scale(1);
    }

    50% {
      transform: scale(1.1);
    }

    100% {
      transform: scale(1);
    }
  }

  .badge.bg-danger {
    animation: pulse 1.5s infinite;
  }
</style>

<!-- Additional JavaScript -->
<script>
  // Dark Mode Toggle
  document.getElementById('darkModeToggle').addEventListener('click', function() {
    const html = document.documentElement;
    const isDark = html.getAttribute('data-bs-theme') === 'dark';

    if (isDark) {
      html.removeAttribute('data-bs-theme');
      localStorage.setItem('theme', 'light');
      this.innerHTML = '<i class="bi bi-moon fs-5"></i>';
    } else {
      html.setAttribute('data-bs-theme', 'dark');
      localStorage.setItem('theme', 'dark');
      this.innerHTML = '<i class="bi bi-sun fs-5"></i>';
    }
  });

  // Check for saved theme preference
  if (localStorage.getItem('theme') === 'dark' ||
    (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
    document.documentElement.setAttribute('data-bs-theme', 'dark');
    document.getElementById('darkModeToggle').innerHTML = '<i class="bi bi-sun fs-5"></i>';
  }

  // Fullscreen Toggle
  document.getElementById('fullscreenToggle').addEventListener('click', function() {
    if (!document.fullscreenElement) {
      document.documentElement.requestFullscreen().catch(err => {
        console.error(`Error attempting to enable fullscreen: ${err.message}`);
      });
      this.innerHTML = '<i class="bi bi-fullscreen-exit fs-5"></i>';
    } else {
      if (document.exitFullscreen) {
        document.exitFullscreen();
        this.innerHTML = '<i class="bi bi-fullscreen fs-5"></i>';
      }
    }
  });

  // Update fullscreen icon when exiting via other methods
  document.addEventListener('fullscreenchange', function() {
    const fullscreenBtn = document.getElementById('fullscreenToggle');
    if (!document.fullscreenElement) {
      fullscreenBtn.innerHTML = '<i class="bi bi-fullscreen fs-5"></i>';
    }
  });

  // Mark notifications as read
  document.querySelectorAll('.notification-item, .message-item').forEach(item => {
    item.addEventListener('click', function() {
      this.classList.remove('unread');
      // Here you would typically send an AJAX request to mark the notification as read
    });
  });
</script>