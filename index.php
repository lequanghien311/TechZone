<?php
$page_title = 'TechZone – Siêu thị điện máy & công nghệ';
require_once __DIR__.'/config.php';
require_once __DIR__.'/header.php';

$featured_products = featured(8);
$flash_products    = flash_sale(6);
?>

<!-- ══ HERO BANNER ════════════════════════════════════════ -->
<section id="hero">
  <div class="slides">

    <!-- Slide 1 – iPhone -->
    <div class="slide slide-1">
      <div class="slide-content">
        <div class="slide-badge">🔥 SIÊU HOT</div>
        <h2 class="slide-title">iPhone 15 Pro Max<br>Titanium Design</h2>
        <p class="slide-sub">Chip A17 Pro · Camera 48MP · Zoom 5x quang học</p>
        <div class="slide-price-old">Giá cũ: 34.990.000₫</div>
        <div class="slide-price">Chỉ 29.990.000₫</div>
        <a href="product-detail.php?id=1" class="btn-slide">
          <i class="fa-solid fa-bolt"></i> Mua ngay – Tiết kiệm 5 triệu
        </a>
      </div>
      <img class="slide-img" src="https://placehold.co/280x280/ffffff22/ffffff?text=📱" alt="iPhone 15 Pro Max">
    </div>

    <!-- Slide 2 – Laptop -->
    <div class="slide slide-2">
      <div class="slide-content">
        <div class="slide-badge" style="background:#ff7b00">💻 ĐẶC BIỆT</div>
        <h2 class="slide-title">MacBook Pro M3 Pro<br>Hiệu năng vượt trội</h2>
        <p class="slide-sub">Chip M3 Pro · 18GB RAM · 512GB SSD · Pin 22 giờ</p>
        <div class="slide-price-old">Giá cũ: 59.990.000₫</div>
        <div class="slide-price">Chỉ 54.990.000₫</div>
        <a href="product-detail.php?id=6" class="btn-slide">
          <i class="fa-solid fa-arrow-right"></i> Khám phá ngay
        </a>
      </div>
      <img class="slide-img" src="https://placehold.co/280x280/ffffff22/ffffff?text=💻" alt="MacBook Pro M3">
    </div>

    <!-- Slide 3 – TV -->
    <div class="slide slide-3">
      <div class="slide-content">
        <div class="slide-badge" style="background:#20c754">📺 GIÁ SỐC</div>
        <h2 class="slide-title">LG OLED C3 55"<br>Trải nghiệm điện ảnh</h2>
        <p class="slide-sub">OLED evo · 4K 120Hz · Dolby Vision IQ · AI Picture Pro</p>
        <div class="slide-price-old">Giá cũ: 28.000.000₫</div>
        <div class="slide-price">Chỉ 22.990.000₫</div>
        <a href="product-detail.php?id=12" class="btn-slide">
          <i class="fa-solid fa-tv"></i> Mua TV ngay
        </a>
      </div>
      <img class="slide-img" src="https://placehold.co/280x280/ffffff22/ffffff?text=📺" alt="LG OLED C3">
    </div>

  </div><!-- /slides -->

  <button class="hero-prev" aria-label="Trước"><i class="fa-solid fa-chevron-left"></i></button>
  <button class="hero-next" aria-label="Sau"><i class="fa-solid fa-chevron-right"></i></button>
  <div class="hero-dots">
    <div class="hero-dot active"></div>
    <div class="hero-dot"></div>
    <div class="hero-dot"></div>
  </div>
</section>

<!-- ══ CATEGORIES ════════════════════════════════════════ -->
<section id="categories">
  <div class="container">
    <div class="cat-grid">
      <?php foreach($categories as $cat): ?>
      <a href="products.php?cat=<?= urlencode($cat['id']) ?>" class="cat-item">
        <div class="cat-icon" style="background:<?= $cat['color'] ?>18;color:<?= $cat['color'] ?>">
          <i class="fa-solid <?= htmlspecialchars($cat['icon']) ?>"></i>
        </div>
        <div class="cat-name"><?= htmlspecialchars($cat['name']) ?></div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══ FLASH SALE ═════════════════════════════════════════ -->
<section id="flash-sale">
  <div class="container">
    <div class="flash-head">
      <div class="flash-title">
        <span class="flash-icon">⚡</span>
        FLASH SALE
        <span style="font-weight:400;font-size:.85rem;margin-left:8px">Kết thúc sau</span>
      </div>
      <div class="countdown">
        <div class="cd-num" id="cd-h" data-total="12600">03</div>
        <div class="cd-sep">:</div>
        <div class="cd-num" id="cd-m">30</div>
        <div class="cd-sep">:</div>
        <div class="cd-num" id="cd-s">00</div>
      </div>
      <a href="products.php?flash=1" class="view-all" style="color:#fff;font-size:.85rem">
        Xem tất cả <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>
    <div class="flash-body">
      <div class="flash-grid">
        <?php foreach($flash_products as $p): $disc=pct($p['price'],$p['old']); ?>
        <a href="product-detail.php?id=<?=$p['id']?>" class="product-card" style="text-decoration:none">
          <div class="card-img">
            <img src="<?=htmlspecialchars($p['img'])?>" alt="<?=htmlspecialchars($p['name'])?>" loading="lazy">
            <?php if($disc>0): ?>
            <div class="pct-badge">-<?=$disc?>%</div>
            <?php endif; ?>
            <div class="card-actions" onclick="event.preventDefault()">
              <button class="btn-wishlist" data-pid="<?=$p['id']?>" title="Yêu thích">
                <i class="fa-regular fa-heart"></i>
              </button>
            </div>
          </div>
          <div class="card-body">
            <div class="card-name"><?=htmlspecialchars($p['name'])?></div>
            <div class="card-price-row">
              <div class="card-price"><?=fmt($p['price'])?></div>
              <?php if(!empty($p['old'])&&$p['old']>$p['price']): ?>
              <div class="card-old"><?=fmt($p['old'])?></div>
              <?php endif; ?>
            </div>
            <!-- flash sale progress bar -->
            <div style="margin-top:4px">
              <div style="height:5px;background:#ffe0d0;border-radius:3px;overflow:hidden">
                <div style="height:100%;background:linear-gradient(90deg,#ff4713,#ff7b00);border-radius:3px;width:<?=rand(35,80)?>%"></div>
              </div>
              <div style="font-size:.72rem;color:#ff4713;margin-top:2px">Đã bán <?=rand(30,80)?>%</div>
            </div>
          </div>
          <div class="card-footer">
            <button class="btn-cart" data-add-cart="<?=$p['id']?>" onclick="event.preventDefault();this.closest('[data-add-cart]')&&void 0">
              <i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ
            </button>
          </div>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ══ FEATURED PRODUCTS ═══════════════════════════════════ -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <div class="section-title">🏆 Sản phẩm nổi bật</div>
      <a href="products.php" class="view-all">Xem tất cả <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <div class="product-grid">
      <?php foreach($featured_products as $p): $disc=pct($p['price'],$p['old']); ?>
      <a href="product-detail.php?id=<?=$p['id']?>" class="product-card" style="text-decoration:none">
        <div class="card-img">
          <img src="<?=htmlspecialchars($p['img'])?>" alt="<?=htmlspecialchars($p['name'])?>" loading="lazy">
          <?php if(!empty($p['badge'])): ?>
          <div class="card-badge <?=strtolower($p['badge'])?>"><?=htmlspecialchars($p['badge'])?></div>
          <?php endif; ?>
          <?php if($disc>0): ?><div class="pct-badge">-<?=$disc?>%</div><?php endif; ?>
          <div class="card-actions" onclick="event.preventDefault()">
            <button class="btn-wishlist" data-pid="<?=$p['id']?>" title="Yêu thích"><i class="fa-regular fa-heart"></i></button>
          </div>
        </div>
        <div class="card-body">
          <div style="font-size:.75rem;color:var(--text-muted);margin-bottom:2px"><?=htmlspecialchars($p['brand'])?></div>
          <div class="card-name"><?=htmlspecialchars($p['name'])?></div>
          <div class="card-rating">
            <span class="stars"><?=str_repeat('★',floor($p['rate'])).($p['rate']-floor($p['rate'])>=.5?'½':'')?></span>
            <?=$p['rate']?> (<?=number_format($p['rv'])?> đánh giá)
          </div>
          <div class="card-price-row">
            <div class="card-price"><?=fmt($p['price'])?></div>
            <?php if(!empty($p['old'])&&$p['old']>$p['price']): ?>
            <div class="card-old"><?=fmt($p['old'])?></div>
            <?php endif; ?>
          </div>
        </div>
        <div class="card-footer">
          <button class="btn-cart" data-add-cart="<?=$p['id']?>">
            <i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ
          </button>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══ BANNER ADS ══════════════════════════════════════════ -->
<div class="container">
  <div class="banner-row">
    <a href="products.php?cat=dien-thoai" class="banner-item banner-1" style="text-decoration:none">
      <div class="banner-text">
        <div class="pre">Bộ sưu tập 2024</div>
        <h3>Điện thoại<br>Flagship</h3>
        <div class="price">Từ 15.990.000₫</div>
        <div class="banner-btn">Khám phá ngay →</div>
      </div>
      <img class="banner-img" src="https://placehold.co/180x180/ffffff11/ffffff?text=📱" alt="Điện thoại">
    </a>
    <a href="products.php?cat=laptop" class="banner-item banner-2" style="text-decoration:none">
      <div class="banner-text">
        <div class="pre">Trả góp 0% — 12 tháng</div>
        <h3>Laptop<br>Gaming & Văn phòng</h3>
        <div class="price">Từ 12.990.000₫</div>
        <div class="banner-btn">Mua ngay →</div>
      </div>
      <img class="banner-img" src="https://placehold.co/180x180/ffffff11/ffffff?text=💻" alt="Laptop">
    </a>
  </div>
</div>

<!-- ══ SMART HOME / ĐIỆN GIA DỤNG ════════════════════════ -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <div class="section-title">🏠 Điện gia dụng thông minh</div>
      <a href="products.php?cat=tu-lanh" class="view-all">Xem thêm <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <div class="product-grid">
      <?php
      $appliances = array_merge(
        products_by_cat('tu-lanh', 2),
        products_by_cat('may-giat', 2)
      );
      foreach($appliances as $p): $disc=pct($p['price'],$p['old']); ?>
      <a href="product-detail.php?id=<?=$p['id']?>" class="product-card" style="text-decoration:none">
        <div class="card-img">
          <img src="<?=htmlspecialchars($p['img'])?>" alt="<?=htmlspecialchars($p['name'])?>" loading="lazy">
          <?php if(!empty($p['badge'])): ?>
          <div class="card-badge <?=strtolower($p['badge'])?>"><?=htmlspecialchars($p['badge'])?></div>
          <?php endif; ?>
          <?php if($disc>0): ?><div class="pct-badge">-<?=$disc?>%</div><?php endif; ?>
        </div>
        <div class="card-body">
          <div style="font-size:.75rem;color:var(--text-muted);margin-bottom:2px"><?=htmlspecialchars($p['brand'])?></div>
          <div class="card-name"><?=htmlspecialchars($p['name'])?></div>
          <div class="card-price-row">
            <div class="card-price"><?=fmt($p['price'])?></div>
            <?php if(!empty($p['old'])&&$p['old']>$p['price']): ?>
            <div class="card-old"><?=fmt($p['old'])?></div>
            <?php endif; ?>
          </div>
        </div>
        <div class="card-footer">
          <button class="btn-cart" data-add-cart="<?=$p['id']?>">
            <i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ
          </button>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══ BRANDS ════════════════════════════════════════════ -->
<section id="brands">
  <div class="container">
    <div class="section-head">
      <div class="section-title">🏷️ Thương hiệu nổi tiếng</div>
    </div>
    <div class="brands-grid">
      <?php foreach($brands as $b): ?>
      <a href="products.php?brand=<?=urlencode($b)?>" class="brand-card"><?=htmlspecialchars($b)?></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══ WHY TECHZONE ════════════════════════════════════════ -->
<section class="section">
  <div class="container">
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px">
      <?php
      $perks=[
        ['fa-truck-fast','Giao hàng nhanh','Giao trong 2 giờ nội thành, toàn quốc 1-3 ngày'],
        ['fa-shield-halved','Bảo hành chính hãng','100% sản phẩm chính hãng, bảo hành tại TTBH'],
        ['fa-rotate-left','Đổi trả 30 ngày','Đổi trả miễn phí trong 30 ngày nếu lỗi'],
        ['fa-headset','Hỗ trợ 24/7','Tổng đài 1800 1234 miễn phí, phục vụ 24/7'],
      ];
      foreach($perks as [$icon,$title,$desc]): ?>
      <div style="background:#fff;border-radius:14px;padding:20px;text-align:center;box-shadow:var(--shadow-sm)">
        <div style="width:54px;height:54px;background:var(--primary-light);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;color:var(--primary);font-size:1.3rem">
          <i class="fa-solid <?=$icon?>"></i>
        </div>
        <div style="font-weight:700;margin-bottom:6px;font-size:.95rem"><?=htmlspecialchars($title)?></div>
        <div style="font-size:.82rem;color:var(--text-muted);line-height:1.5"><?=htmlspecialchars($desc)?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══ NEWSLETTER ══════════════════════════════════════════ -->
<section style="padding:32px 0;background:linear-gradient(120deg,var(--primary),var(--primary-dark));margin-top:8px">
  <div class="container" style="text-align:center">
    <h3 style="color:#fff;font-size:1.3rem;font-weight:800;margin-bottom:6px">Đăng ký nhận ưu đãi độc quyền</h3>
    <p style="color:rgba(255,255,255,.75);font-size:.9rem;margin-bottom:20px">Nhận ngay voucher 200.000₫ khi đăng ký email</p>
    <form style="display:flex;max-width:440px;margin:0 auto;gap:8px" onsubmit="event.preventDefault();showToast('Đăng ký thành công! Kiểm tra email của bạn 🎉')">
      <input type="email" placeholder="Nhập địa chỉ email của bạn..."
             style="flex:1;height:48px;border-radius:10px;border:none;padding:0 16px;font-size:.93rem">
      <button type="submit"
              style="height:48px;padding:0 24px;background:#ff4713;color:#fff;border-radius:10px;font-size:.93rem;font-weight:700;white-space:nowrap;border:none;cursor:pointer;transition:var(--transition)">
        Đăng ký ngay
      </button>
    </form>
  </div>
</section>

<?php require_once __DIR__.'/footer.php'; ?>
