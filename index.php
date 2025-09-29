<?php
// ---- SAMPLE MOVIES (replace with DB later) ----
$movies = [
    ["title" => "All the Devils Are Here 2025", "quality" => "WebRip", "poster" => "https://m.media-amazon.com/images/I/51zUbui+gbL._AC_.jpg"],
    ["title" => "Ruth And Boaz 2025", "quality" => "WebRip", "poster" => "https://m.media-amazon.com/images/I/71j8damPo5L._AC_SY679_.jpg"],
    ["title" => "French Lover 2025", "quality" => "WebRip", "poster" => "https://m.media-amazon.com/images/I/81ExhpBEbHL._AC_SY679_.jpg"],
    ["title" => "Dhadak 2 – 2025", "quality" => "WebRip", "poster" => "https://m.media-amazon.com/images/I/81v6uDqCiYL._AC_SY679_.jpg"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>🎬 Premium Movies Hub</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      background: linear-gradient(135deg, #0f0f0f 0%, #1a1a2e 50%, #0f0f0f 100%);
      color: #fff;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      min-height: 100vh;
      line-height: 1.6;
    }
    
    /* Desktop Header Style */
    header {
      background: linear-gradient(135deg, #1e1e2e 0%, #2a2a3e 100%);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(255, 46, 99, 0.15);
      padding: 16px 30px;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
    }
    
    .desktop-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      max-width: 1500px;
      margin: 0 auto;
      gap: 40px;
    }
    
    .desktop-logo {
      font-size: 28px;
      font-weight: bold;
      background: linear-gradient(45deg, #ff2e63, #ff6b9d, #ff2e63);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-size: 200% 200%;
      animation: gradientShift 3s ease infinite;
      white-space: nowrap;
      text-shadow: 0 0 30px rgba(255, 46, 99, 0.3);
    }
    
    @keyframes gradientShift {
      0%, 100% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
    }
    
    /* Desktop Navigation Menu - Enhanced */
    .desktop-nav {
      display: flex;
      align-items: center;
      gap: 8px;
      flex: 1;
      justify-content: center;
      background: rgba(255, 255, 255, 0.05);
      padding: 8px;
      border-radius: 20px;
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .nav-item {
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      gap: 4px;
      color: rgba(255, 255, 255, 0.8);
      text-decoration: none;
      padding: 12px 16px;
      border-radius: 14px;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      font-size: 13px;
      font-weight: 500;
      position: relative;
      min-width: 80px;
      text-align: center;
    }
    
    .nav-item::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(135deg, rgba(255, 46, 99, 0.1), rgba(255, 107, 157, 0.1));
      border-radius: 14px;
      opacity: 0;
      transition: all 0.4s ease;
      z-index: -1;
    }
    
    .nav-item:hover::before {
      opacity: 1;
      transform: scale(1.05);
    }
    
    .nav-item:hover {
      color: #fff;
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(255, 46, 99, 0.2);
    }
    
    .nav-item.active {
      background: linear-gradient(135deg, rgba(255, 46, 99, 0.15), rgba(255, 107, 157, 0.15));
      color: #ff6b9d;
      box-shadow: 0 4px 15px rgba(255, 46, 99, 0.3);
      border: 1px solid rgba(255, 46, 99, 0.2);
    }
    
    .nav-item.active::before {
      opacity: 0;
    }
    
    .nav-icon {
      font-size: 20px;
      margin-bottom: 2px;
      transition: all 0.3s ease;
    }
    
    .nav-item:hover .nav-icon {
      transform: scale(1.2);
    }
    
    .nav-text {
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 0.5px;
    }
    
    /* Desktop Search - Enhanced */
    .desktop-search-container {
      display: flex;
      align-items: center;
      gap: 10px;
      background: rgba(255, 255, 255, 0.05);
      padding: 6px;
      border-radius: 25px;
      border: 1px solid rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
    }
    
    .desktop-search-input {
      width: 280px;
      padding: 12px 18px;
      border: none;
      border-radius: 20px;
      background: transparent;
      color: #fff;
      font-size: 14px;
      transition: all 0.3s ease;
    }
    
    .desktop-search-input:focus {
      outline: none;
      background: rgba(255, 255, 255, 0.1);
    }
    
    .desktop-search-input::placeholder {
      color: rgba(255, 255, 255, 0.5);
    }
    
    .desktop-search-btn {
      background: linear-gradient(135deg, #ff2e63, #ff6b9d);
      border: none;
      border-radius: 50%;
      width: 44px;
      height: 44px;
      color: white;
      font-size: 16px;
      cursor: pointer;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 15px rgba(255, 46, 99, 0.3);
    }
    
    .desktop-search-btn:hover {
      transform: scale(1.1) rotate(5deg);
      box-shadow: 0 8px 25px rgba(255, 46, 99, 0.4);
    }
    
    .desktop-search-btn:active {
      transform: scale(0.95);
    }
    
    /* Mobile Header Style - COMPLETELY HIDDEN on Desktop */
    .mobile-header {
      display: none !important;
    }
    
    .header-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 10px;
    }
    
    .menu-btn {
      background: none;
      border: none;
      color: #fff;
      font-size: 20px;
      cursor: pointer;
      padding: 5px;
      border-radius: 4px;
      transition: all 0.3s ease;
    }
    
    .menu-btn:hover {
      background: rgba(255, 255, 255, 0.1);
    }
    
    .mobile-logo {
      background: linear-gradient(45deg, #ff2e63, #ff6b9d);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      font-size: 20px;
      font-weight: bold;
      text-decoration: none;
    }
    
    .search-icon-btn {
      background: none;
      border: none;
      color: #fff;
      font-size: 20px;
      cursor: pointer;
      padding: 5px;
      border-radius: 4px;
      transition: all 0.3s ease;
    }
    
    .search-icon-btn:hover {
      background: rgba(255, 255, 255, 0.1);
    }
    
    /* Mobile Search Bar - HIDDEN on Desktop */
    .mobile-search-container {
      display: none !important;
    }
    
    .mobile-search-container.active {
      display: block !important;
      animation: slideDown 0.3s ease;
    }
    
    @keyframes slideDown {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .mobile-search-input {
      width: 100%;
      padding: 10px 15px;
      border: 2px solid transparent;
      border-radius: 25px;
      background: rgba(255, 255, 255, 0.1);
      color: #fff;
      font-size: 14px;
      transition: all 0.3s ease;
    }
    
    .mobile-search-input:focus {
      outline: none;
      border-color: #ff2e63;
      background: rgba(255, 255, 255, 0.15);
      box-shadow: 0 4px 15px rgba(255, 46, 99, 0.2);
    }
    
    .mobile-search-input::placeholder {
      color: rgba(255, 255, 255, 0.6);
    }
    
    /* Mobile Menu - HIDDEN on Desktop */
    .mobile-menu {
      display: none !important;
    }
    
    .mobile-menu.active {
      display: block !important;
      animation: slideDown 0.3s ease;
      background: rgba(30, 30, 46, 0.95);
      border-top: 1px solid rgba(255, 46, 99, 0.2);
      padding: 15px 0;
      margin-top: 10px;
    }
    
    .menu-item {
      display: block;
      color: #fff;
      text-decoration: none;
      padding: 10px 20px;
      transition: all 0.3s ease;
      border-left: 3px solid transparent;
    }
    
    .menu-item:hover {
      background: rgba(255, 46, 99, 0.1);
      border-left-color: #ff2e63;
    }
    
    /* Section Title - Enhanced */
    .section-title {
      background: linear-gradient(135deg, #ff2e63, #ff6b9d);
      color: white;
      display: inline-block;
      padding: 14px 24px;
      border-radius: 18px;
      margin: 30px 30px 25px;
      font-weight: bold;
      font-size: 20px;
      box-shadow: 0 8px 25px rgba(255, 46, 99, 0.3);
      position: relative;
    }
    
    .section-title::before {
      content: '';
      position: absolute;
      top: -2px;
      left: -2px;
      right: -2px;
      bottom: -2px;
      background: linear-gradient(135deg, #ff2e63, #ff6b9d, #ff2e63);
      border-radius: 20px;
      z-index: -1;
      opacity: 0.5;
      filter: blur(4px);
    }
    
    /* Movie Grid */
    .movie-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
      gap: 20px;
      padding: 0 20px 40px;
      max-width: 1400px;
      margin: 0 auto;
    }
    
    /* Movie Cards */
    .movie {
      background: linear-gradient(145deg, #1e1e2e, #2a2a3e);
      border-radius: 15px;
      overflow: hidden;
      position: relative;
      transition: all 0.4s ease;
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
      cursor: pointer;
    }
    
    .movie:hover {
      transform: translateY(-8px) scale(1.02);
      box-shadow: 0 15px 35px rgba(255, 46, 99, 0.2);
      border-color: rgba(255, 46, 99, 0.3);
    }
    
    .movie img {
      width: 100%;
      height: 280px;
      object-fit: cover;
      transition: all 0.4s ease;
    }
    
    .movie:hover img {
      transform: scale(1.05);
    }
    
    /* Movie Title Overlay */
    .movie-title-overlay {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;
      background: linear-gradient(transparent, rgba(0,0,0,0.8));
      padding: 30px 15px 15px;
      text-align: center;
    }
    
    .movie-title-overlay h3 {
      color: #fff;
      font-size: 21px;
      font-weight: 600;
      line-height: 1.3;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.8);
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      margin: 0;
    }
    
    /* Quality Badge */
    .badge {
      position: absolute;
      top: 10px;
      right: 10px;
      background: linear-gradient(45deg, #00ff88, #00cc6a);
      color: #000;
      font-size: 11px;
      padding: 4px 8px;
      border-radius: 8px;
      font-weight: bold;
      box-shadow: 0 2px 8px rgba(0, 255, 136, 0.3);
      z-index: 2;
    }
    
    /* Mobile Responsive - ONLY show mobile elements on mobile */
    @media (max-width: 1024px) {
      .desktop-nav {
        gap: 4px;
        padding: 6px;
      }
      
      .nav-item {
        padding: 10px 12px;
        min-width: 70px;
      }
      
      .nav-text {
        font-size: 11px;
      }
      
      .desktop-search-input {
        width: 220px;
      }
    }
    
    @media (max-width: 968px) {
      header {
        padding: 10px 15px;
      }
      
      /* Hide Desktop Header, Show Mobile Header */
      .desktop-header {
        display: none !important;
      }
      
      .mobile-header {
        display: block !important;
      }
      
      /* Enable mobile search and menu functionality */
      .mobile-search-container {
        display: none;
      }
      
      .mobile-search-container.active {
        display: block !important;
      }
      
      .mobile-menu {
        display: none;
      }
      
      .mobile-menu.active {
        display: block !important;
        background: rgba(30, 30, 46, 0.95);
        border-top: 1px solid rgba(255, 46, 99, 0.2);
        padding: 15px 0;
        margin-top: 10px;
      }
      
      .section-title {
        font-size: 14px;
        padding: 8px 12px;
        margin: 15px 15px 12px;
      }
      
      .movie-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
        padding: 0 15px 30px;
      }
      
      .movie img {
        height: 240px;
      }
      
      .movie-title-overlay h3 {
        font-size: 16px;
      }
      
      .movie-title-overlay {
        padding: 20px 12px 12px;
      }
    }
    
    @media (max-width: 480px) {
      .movie-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        padding: 0 12px 25px;
      }
      
      .movie img {
        height: 220px;
      }
      
      .movie-title-overlay h3 {
        font-size: 14px;
      }
      
      .movie-title-overlay {
        padding: 15px 10px 10px;
      }
    }
  </style>
</head>
<body>
  <header>
    <!-- Desktop Header with Enhanced Navigation -->
    <div class="desktop-header">
      <div class="desktop-logo">🎬 Premium Movies</div>
      
      <nav class="desktop-nav">
        <a href="#" class="nav-item active">
          <span class="nav-icon">🏠</span>
          <span class="nav-text">Home</span>
        </a>
        <a href="#" class="nav-item">
          <span class="nav-icon">🎬</span>
          <span class="nav-text">Movies</span>
        </a>
        <a href="#" class="nav-item">
          <span class="nav-icon">📺</span>
          <span class="nav-text">TV Series</span>
        </a>
        <a href="#" class="nav-item">
          <span class="nav-icon">🔥</span>
          <span class="nav-text">Trending</span>
        </a>
        <a href="#" class="nav-item">
          <span class="nav-icon">⭐</span>
          <span class="nav-text">Top Rated</span>
        </a>
        <a href="#" class="nav-item">
          <span class="nav-icon">📱</span>
          <span class="nav-text">Categories</span>
        </a>
      </nav>
      
      <form method="GET" class="desktop-search-container">
        <input type="text" name="search" class="desktop-search-input" placeholder="Search movies, series...">
        <button type="submit" class="desktop-search-btn">🔍</button>
      </form>
    </div>
    
    <!-- Mobile Header -->
    <div class="mobile-header">
      <div class="header-top">
        <button class="menu-btn" onclick="toggleMenu()">☰</button>
        <a href="#" class="mobile-logo">🎬 Premium Movies</a>
        <button class="search-icon-btn" onclick="toggleSearch()">🔍</button>
      </div>
      
      <div class="mobile-search-container" id="searchContainer">
        <input type="text" class="mobile-search-input" placeholder="Search movies and series..." id="searchInput">
      </div>
      
      <div class="mobile-menu" id="mobileMenu">
        <a href="#" class="menu-item">🏠 Home</a>
        <a href="#" class="menu-item">🎬 Movies</a>
        <a href="#" class="menu-item">📺 TV Series</a>
        <a href="#" class="menu-item">🔥 Trending</a>
        <a href="#" class="menu-item">⭐ Top Rated</a>
        <a href="#" class="menu-item">📱 Categories</a>
      </div>
    </div>
  </header>

  <div class="section-title">✨ Latest Movies & Series</div>
  
  <div class="movie-grid">
    <?php foreach($movies as $movie): ?>
      <div class="movie">
        <span class="badge"><?= htmlspecialchars($movie['quality']) ?></span>
        <img src="<?= $movie['poster'] ?>" alt="<?= htmlspecialchars($movie['title']) ?>" loading="lazy">
        <div class="movie-title-overlay">
          <h3><?= htmlspecialchars($movie['title']) ?></h3>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <script>
    function toggleMenu() {
      // Only work on mobile
      if (window.innerWidth <= 968) {
        const menu = document.getElementById('mobileMenu');
        const search = document.getElementById('searchContainer');
        
        menu.classList.toggle('active');
        
        // Close search if menu opens
        if (menu.classList.contains('active')) {
          search.classList.remove('active');
        }
      }
    }
    
    function toggleSearch() {
      // Only work on mobile
      if (window.innerWidth <= 968) {
        const search = document.getElementById('searchContainer');
        const menu = document.getElementById('mobileMenu');
        const searchInput = document.getElementById('searchInput');
        
        search.classList.toggle('active');
        
        // Close menu if search opens
        if (search.classList.contains('active')) {
          menu.classList.remove('active');
          searchInput.focus();
        }
      }
    }
    
    // Close menus when clicking outside (mobile only)
    document.addEventListener('click', function(e) {
      if (window.innerWidth <= 968) {
        const menu = document.getElementById('mobileMenu');
        const search = document.getElementById('searchContainer');
        const menuBtn = document.querySelector('.menu-btn');
        const searchBtn = document.querySelector('.search-icon-btn');
        
        if (!menu.contains(e.target) && !menuBtn.contains(e.target)) {
          menu.classList.remove('active');
        }
        
        if (!search.contains(e.target) && !searchBtn.contains(e.target)) {
          search.classList.remove('active');
        }
      }
    });
    
    // Movie card clicks
    document.addEventListener('DOMContentLoaded', function() {
      document.querySelectorAll('.movie').forEach(card => {
        card.addEventListener('click', function(e) {
          console.log('Movie clicked:', this.querySelector('h3').textContent);
        });
      });
    });
  </script>
</body>
</html>
