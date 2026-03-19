<?php
$page_title = 'Giỏ hàng – TechZone';
require_once __DIR__.'/config.php';
require_once __DIR__.'/header.php';

$cart_items = [];
foreach($_SESSION['cart'] as $pid => $item){
    $p = product_by_id((int)$pid);
    if($p) $cart_items[] = ['product'=>$p,'qty'=>$item['qty']];
}
$subtotal   = cart_total();
$shipping   = $subtotal >= 5000000 ? 0 : 30000;  // Free shipping above 5M
$discount   = 0; // coupon
$total      = $subtotal + $shipping - $discount;
?>

<div class="container">
  <!-- Breadcrumb -->
  <div class="breadcrumb" style="padding:14px 0">
    <a href="index.php">Trang chủ</a><span>/</span>
    <span>Giỏ hàng</span>
  </div>

  <h2 style="font-size:1.4rem;font-weight:800;margin-bottom:20px">
    <i class="fa-solid fa-cart-shopping" style="color:var(--primary)"></i>
    Giỏ hàng của bạn
    <span style="font-size:1rem;font-weight:500;color:var(--text-muted)">(<?=cart_count()?> sản phẩm)</span>
  </h2>

  <?php if(empty($cart_items)): ?>
  <!-- Empty cart -->
  <div style="background:#fff;border-radius:var(--radius-lg);padding:60px 20px;text-align:center;box-shadow:var(--shadow-sm)">
    <i class="fa-solid fa-cart-shopping" style="font-size:4rem;color:var(--border);display:block;margin-bottom:20px"></i>
    <h3 style="margin-bottom:8px">Giỏ hàng trống</h3>
    <p style="color:var(--text-muted);font-size:.95rem;margin-bottom:24px">Bạn chưa có sản phẩm nào trong giỏ. Khám phá ngay nhé!</p>
    <a href="products.php" style="display:inline-flex;align-items:center;gap:8px;background:var(--primary);color:#fff;padding:12px 28px;border-radius:10px;font-weight:700;font-size:.95rem;text-decoration:none;transition:var(--transition)">
      <i class="fa-solid fa-store"></i> Tiếp tục mua sắm
    </a>
  </div>

  <?php else: ?>
  <div class="cart-layout">

    <!-- ── CART ITEMS ──────────────────────────────── -->
    <div>
      <div class="cart-table">
        <div class="cart-table-head">
          <div>Sản phẩm</div>
          <div style="text-align:center">Đơn giá</div>
          <div style="text-align:center">Số lượng</div>
          <div style="text-align:right">Thành tiền</div>
          <div></div>
        </div>

        <?php foreach($cart_items as $ci):
          $p   = $ci['product'];
          $qty = $ci['qty'];
          $sub = $p['price'] * $qty;
        ?>
        <div class="cart-item">
          <!-- Name + img -->
          <div class="cart-item-info">
            <a href="product-detail.php?id=<?=$p['id']?>">
              <div class="cart-item-img">
                <img src="<?=htmlspecialchars($p['img'])?>" alt="<?=htmlspecialchars($p['name'])?>">
              </div>
            </a>
            <div>
              <a href="product-detail.php?id=<?=$p['id']?>" style="text-decoration:none">
                <div class="cart-item-name"><?=htmlspecialchars($p['name'])?></div>
              </a>
              <div class="cart-item-brand"><?=htmlspecialchars($p['brand'])?></div>
              <?php if(!empty($p['old'])&&$p['old']>$p['price']): ?>
              <div style="font-size:.75rem;color:var(--green);margin-top:3px">
                Tiết kiệm <?=fmt($p['old']-$p['price'])?>
              </div>
              <?php endif; ?>
            </div>
          </div>

          <!-- Unit price -->
          <div style="text-align:center">
            <div class="cart-price"><?=fmt($p['price'])?></div>
            <?php if(!empty($p['old'])&&$p['old']>$p['price']): ?>
            <div style="font-size:.75rem;color:var(--text-muted);text-decoration:line-through"><?=fmt($p['old'])?></div>
            <?php endif; ?>
          </div>

          <!-- Qty -->
          <div style="display:flex;justify-content:center">
            <form method="POST" action="config.php">
              <input type="hidden" name="cart_action" value="update">
              <input type="hidden" name="pid" value="<?=$p['id']?>">
              <div class="qty-control">
                <button type="button" class="qty-btn" data-dir="down">−</button>
                <input class="qty-input" type="number" name="qty" value="<?=$qty?>" min="1" max="99">
                <button type="button" class="qty-btn" data-dir="up">+</button>
              </div>
            </form>
          </div>

          <!-- Subtotal -->
          <div class="cart-total-item" style="text-align:right"><?=fmt($sub)?></div>

          <!-- Remove -->
          <div>
            <form method="POST" action="config.php">
              <input type="hidden" name="cart_action" value="remove">
              <input type="hidden" name="pid" value="<?=$p['id']?>">
              <button type="submit" class="btn-remove" title="Xóa">
                <i class="fa-solid fa-xmark"></i>
              </button>
            </form>
          </div>
        </div><!-- /cart-item -->
        <?php endforeach; ?>
      </div><!-- /cart-table -->

      <!-- Continue shopping -->
      <div style="margin-top:14px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
        <a href="products.php" style="display:inline-flex;align-items:center;gap:6px;color:var(--primary);font-weight:600;font-size:.9rem;text-decoration:none">
          <i class="fa-solid fa-arrow-left"></i> Tiếp tục mua sắm
        </a>
        <form method="POST" action="config.php">
          <input type="hidden" name="cart_action" value="clear_all">
          <button type="button" onclick="if(confirm('Xóa tất cả giỏ hàng?')){this.form.submit()}"
                  style="color:var(--red);font-size:.88rem;display:flex;align-items:center;gap:5px">
            <i class="fa-solid fa-trash"></i> Xóa tất cả
          </button>
        </form>
      </div>

      <!-- Gifts / promo info -->
      <div style="background:#fff7ed;border-left:4px solid var(--orange);border-radius:8px;padding:12px 16px;margin-top:14px;font-size:.88rem;display:flex;align-items:center;gap:8px">
        <i class="fa-solid fa-gift" style="color:var(--orange);font-size:1.1rem"></i>
        Bạn được <strong>Miễn phí vận chuyển</strong> cho đơn hàng trên 5.000.000₫!
        <?php if($subtotal<5000000): ?>
        <span style="color:var(--accent)">Còn thiếu <strong><?=fmt(5000000-$subtotal)?></strong> để freeship.</span>
        <?php else: ?>
        <span style="color:var(--green)"><i class="fa-solid fa-check-circle"></i> Đơn hàng đủ điều kiện freeship!</span>
        <?php endif; ?>
      </div>
    </div><!-- /left col -->

    <!-- ── ORDER SUMMARY ────────────────────────────── -->
    <div class="order-summary">
      <div class="summary-title"><i class="fa-solid fa-receipt" style="color:var(--primary)"></i> Tóm tắt đơn hàng</div>

      <div class="summary-row">
        <span>Tạm tính (<?=cart_count()?> sản phẩm)</span>
        <span><?=fmt($subtotal)?></span>
      </div>
      <div class="summary-row">
        <span>Phí vận chuyển</span>
        <span><?=$shipping===0?'<span style="color:var(--green)">Miễn phí</span>':fmt($shipping)?></span>
      </div>
      <?php if($discount>0): ?>
      <div class="summary-row" style="color:var(--green)">
        <span>Giảm giá coupon</span>
        <span>-<?=fmt($discount)?></span>
      </div>
      <?php endif; ?>
      <div class="summary-row total">
        <span>Tổng cộng</span>
        <span><?=fmt($total)?></span>
      </div>
      <div style="font-size:.78rem;color:var(--text-muted);margin-top:4px;text-align:right">(Đã bao gồm VAT)</div>

      <!-- Coupon -->
      <div style="margin:16px 0;padding:14px;background:var(--bg);border-radius:var(--radius)">
        <div style="font-size:.85rem;font-weight:600;margin-bottom:8px"><i class="fa-solid fa-tag" style="color:var(--primary)"></i> Mã giảm giá</div>
        <div class="coupon-row">
          <input type="text" class="coupon-input" placeholder="Nhập mã coupon" id="coupon-inp">
          <button class="btn-coupon" onclick="applyCoupon()">Áp dụng</button>
        </div>
        <div style="font-size:.75rem;color:var(--text-muted);margin-top:6px">
          Thử: <code>TECH200</code> (giảm 200.000₫) · <code>VIP10</code> (giảm 10%)
        </div>
      </div>

      <!-- Payment methods preview -->
      <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:14px">
        <?php foreach(['💳 Thẻ ngân hàng','📱 MoMo','🏦 Chuyển khoản','💵 Tiền mặt'] as $pm): ?>
        <div style="background:var(--bg);border-radius:6px;padding:5px 10px;font-size:.75rem"><?=htmlspecialchars($pm)?></div>
        <?php endforeach; ?>
      </div>

      <a href="checkout.php" class="btn-checkout">
        <i class="fa-solid fa-lock"></i> Tiến hành thanh toán
      </a>

      <!-- Security badges -->
      <div style="display:flex;justify-content:center;gap:12px;margin-top:14px;flex-wrap:wrap">
        <div style="font-size:.72rem;color:var(--text-muted);display:flex;align-items:center;gap:4px">
          <i class="fa-solid fa-shield-halved" style="color:var(--green)"></i> SSL Secure
        </div>
        <div style="font-size:.72rem;color:var(--text-muted);display:flex;align-items:center;gap:4px">
          <i class="fa-solid fa-lock" style="color:var(--primary)"></i> Thanh toán an toàn
        </div>
        <div style="font-size:.72rem;color:var(--text-muted);display:flex;align-items:center;gap:4px">
          <i class="fa-solid fa-rotate-left" style="color:var(--orange)"></i> Đổi trả 30 ngày
        </div>
      </div>
    </div><!-- /order-summary -->

  </div><!-- /cart-layout -->
  <?php endif; ?>

  <!-- ── YOU MAY ALSO LIKE ──────────────────────────────── -->
  <section class="section" style="margin-top:24px">
    <div class="section-head">
      <div class="section-title">💡 Có thể bạn cũng thích</div>
      <a href="products.php" class="view-all">Xem thêm <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <div class="product-grid">
      <?php foreach(featured(4) as $p): $disc=pct($p['price'],$p['old']??0); ?>
      <a href="product-detail.php?id=<?=$p['id']?>" class="product-card" style="text-decoration:none">
        <div class="card-img">
          <img src="<?=htmlspecialchars($p['img'])?>" alt="<?=htmlspecialchars($p['name'])?>" loading="lazy">
          <?php if($disc>0): ?><div class="pct-badge">-<?=$disc?>%</div><?php endif; ?>
        </div>
        <div class="card-body">
          <div class="card-name"><?=htmlspecialchars($p['name'])?></div>
          <div class="card-price-row">
            <div class="card-price"><?=fmt($p['price'])?></div>
            <?php if(!empty($p['old'])&&$p['old']>$p['price']): ?>
            <div class="card-old"><?=fmt($p['old'])?></div>
            <?php endif; ?>
          </div>
        </div>
        <div class="card-footer">
          <button class="btn-cart" data-add-cart="<?=$p['id']?>"><i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ</button>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </section>

</div><!-- /container -->

<script>
function applyCoupon(){
  const code = document.getElementById('coupon-inp')?.value?.toUpperCase().trim();
  if(code==='TECH200') showToast('Áp dụng mã TECH200 – Giảm 200.000₫! 🎉');
  else if(code==='VIP10') showToast('Áp dụng mã VIP10 – Giảm 10%! 🎉');
  else showToast('Mã giảm giá không hợp lệ hoặc đã hết hạn', 'error');
}
</script>

<?php require_once __DIR__.'/footer.php'; ?>
