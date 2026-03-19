<?php require_once __DIR__.'/config.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($page_title ?? SITE_NAME) ?></title>
<meta name="description" content="TechZone – Siêu thị điện máy trực tuyến. Giá tốt nhất, giao hàng nhanh, bảo hành chính hãng.">
<link rel="stylesheet" href="styles.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">
</head>
<body>
<div id="toast-container"></div>
<div class="overlay" id="nav-overlay"></div>

<!-- ══ HEADER ═══════════════════════════════════════════ -->
<header id="site-header">
  <div class="container">
    <div class="header-top">

      <!-- Logo -->
      <a href="index.php" class="logo">
        <div class="logo-icon">
          <svg viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="2" y="2" width="11" height="11" rx="2.5" fill="#0068ff"/>
            <rect x="15" y="2" width="11" height="11" rx="2.5" fill="#ff4713"/>
            <rect x="2" y="15" width="11" height="11" rx="2.5" fill="#20c754"/>
            <rect x="15" y="15" width="11" height="11" rx="2.5" fill="#ffc107"/>
          </svg>
        </div>
        <div class="logo-text">
          <div class="brand">TechZone</div>
          <div class="tagline">Điện máy – Công nghệ</div>
        </div>
      </a>

      <!-- Search -->
      <form class="search-wrap" method="GET" action="products.php">
        <input type="text" name="q" id="search-input"
               placeholder="Tìm kiếm sản phẩm, thương hiệu..."
               value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"
               autocomplete="off">
        <button type="submit" aria-label="Tìm kiếm">
          <i class="fa-solid fa-magnifying-glass"></i>
        </button>
      </form>

      <!-- Hotline -->
      <div class="h-hotline">
        <div>Hotline</div>
        <div class="num">1800 1234</div>
      </div>

      <!-- Actions -->
      <div class="header-actions">
        <a href="admin.php" class="h-btn" title="Quản trị">
          <i class="fa-solid fa-chart-line"></i>
          <span>Admin</span>
        </a>
        <a href="login.php" class="h-btn">
          <i class="fa-regular fa-user"></i>
          <span><?= $_SESSION['user'] ? htmlspecialchars($_SESSION['user']['name']) : 'Đăng nhập' ?></span>
        </a>
        <a href="cart.php" class="h-btn">
          <i class="fa-solid fa-cart-shopping"></i>
          <span>Giỏ hàng</span>
          <?php $cc=cart_count(); ?>
          <span class="cart-badge" id="cart-count" <?= $cc===0?'style="display:none"':'' ?>><?= $cc ?></span>
        </a>
      </div>

    </div>
  </div>
</header>

<!-- ══ NAVIGATION ════════════════════════════════════════ -->
<nav id="site-nav">
  <div class="container" style="position:relative">
    <button class="nav-toggle" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
    <ul class="nav-list">
      <li class="nav-item">
        <a class="nav-link" href="products.php?cat=dien-thoai" data-dropdown>
          <i class="fa-solid fa-mobile-screen"></i> Điện thoại
          <i class="fa-solid fa-angle-down" style="font-size:.7rem;margin-left:auto"></i>
        </a>
        <div class="nav-dropdown">
          <a href="products.php?cat=dien-thoai&brand=Apple"><i class="fa-brands fa-apple" style="width:18px"></i> Apple</a>
          <a href="products.php?cat=dien-thoai&brand=Samsung"><i class="fa-solid fa-mobile" style="width:18px"></i> Samsung</a>
          <a href="products.php?cat=dien-thoai&brand=Xiaomi"><i class="fa-solid fa-mobile" style="width:18px"></i> Xiaomi</a>
          <a href="products.php?cat=dien-thoai&brand=OPPO"><i class="fa-solid fa-mobile" style="width:18px"></i> OPPO</a>
          <a href="products.php?cat=dien-thoai"><i class="fa-solid fa-list" style="width:18px"></i> Xem tất cả</a>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="products.php?cat=laptop" data-dropdown>
          <i class="fa-solid fa-laptop"></i> Laptop
          <i class="fa-solid fa-angle-down" style="font-size:.7rem;margin-left:auto"></i>
        </a>
        <div class="nav-dropdown">
          <a href="products.php?cat=laptop&brand=Apple"><i class="fa-brands fa-apple" style="width:18px"></i> MacBook</a>
          <a href="products.php?cat=laptop&brand=ASUS"><i class="fa-solid fa-gamepad" style="width:18px"></i> ASUS Gaming</a>
          <a href="products.php?cat=laptop&brand=Dell"><i class="fa-solid fa-laptop" style="width:18px"></i> Dell</a>
          <a href="products.php?cat=laptop&brand=Lenovo"><i class="fa-solid fa-laptop" style="width:18px"></i> Lenovo</a>
          <a href="products.php?cat=laptop"><i class="fa-solid fa-list" style="width:18px"></i> Xem tất cả</a>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="products.php?cat=tivi">
          <i class="fa-solid fa-tv"></i> Tivi
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="products.php?cat=tu-lanh">
          <i class="fa-solid fa-temperature-low"></i> Tủ lạnh
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="products.php?cat=may-giat">
          <i class="fa-solid fa-rotate"></i> Máy giặt
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="products.php?cat=dieu-hoa">
          <i class="fa-solid fa-wind"></i> Điều hòa
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="products.php?cat=tai-nghe">
          <i class="fa-solid fa-headphones"></i> Tai nghe
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="products.php?cat=may-anh">
          <i class="fa-solid fa-camera"></i> Máy ảnh
        </a>
      </li>
      <li class="nav-item" style="margin-left:auto">
        <a class="nav-link" href="products.php?flash=1" style="color:#ffd700;font-weight:700">
          <i class="fa-solid fa-bolt"></i> Flash Sale
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#" style="color:#90ee90">
          <i class="fa-solid fa-shield-halved"></i> Bảo hành
        </a>
      </li>
    </ul>
  </div>
</nav>
