<?php
$page_title = 'Thanh toán – TechZone';
require_once __DIR__.'/config.php';

// Buy-now: inject single product into temp cart view
$buy_now_id = (int)($_GET['buy_now'] ?? 0);
$display_cart = [];

if($buy_now_id){
    $bp = product_by_id($buy_now_id);
    if($bp) $display_cart[] = ['product'=>$bp,'qty'=>1];
} else {
    foreach($_SESSION['cart'] as $pid=>$item){
        $p = product_by_id((int)$pid);
        if($p) $display_cart[] = ['product'=>$p,'qty'=>$item['qty']];
    }
}

if(empty($display_cart)){
    header('Location: cart.php');
    exit;
}

$subtotal = 0;
foreach($display_cart as $ci) $subtotal += $ci['product']['price'] * $ci['qty'];
$shipping = $subtotal >= 5000000 ? 0 : 30000;
$total    = $subtotal + $shipping;

// Handle order submission
$order_placed = false;
$order_code   = '';
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['place_order'])){
    // Validate required fields
    $name    = trim($_POST['full_name'] ?? '');
    $phone   = trim($_POST['phone']     ?? '');
    $address = trim($_POST['address']   ?? '');

    if($name && $phone && $address){
        $order_code = 'TZ'.date('ymd').strtoupper(substr(md5(uniqid()),0,6));
        // In a real app: save to DB, send email, clear cart
        $_SESSION['cart'] = [];
        $order_placed = true;
    }
}

require_once __DIR__.'/header.php';
?>

<div class="container">
  <div class="breadcrumb" style="padding:14px 0">
    <a href="index.php">Trang chủ</a><span>/</span>
    <a href="cart.php">Giỏ hàng</a><span>/</span>
    <span>Thanh toán</span>
  </div>

  <?php if($order_placed): ?>
  <!-- ── SUCCESS ──────────────────────────────────────── -->
  <div class="success-page" style="min-height:unset;padding:40px 0">
    <div class="success-box" style="max-width:560px;margin:0 auto">
      <div class="success-icon">✅</div>
      <h2>Đặt hàng thành công!</h2>
      <p>Cảm ơn bạn đã tin tưởng <strong>TechZone</strong>. Đơn hàng của bạn đang được xử lý.</p>
      <div class="order-code">Mã đơn hàng: <?=htmlspecialchars($order_code)?></div>
      <p style="font-size:.88rem">Chúng tôi sẽ liên hệ xác nhận sớm nhất có thể.<br>Theo dõi đơn hàng tại <strong>Tài khoản &gt; Lịch sử mua hàng</strong>.</p>
      <div style="display:flex;gap:12px;margin-top:24px;justify-content:center;flex-wrap:wrap">
        <a href="index.php" style="padding:12px 24px;background:var(--primary);color:#fff;border-radius:8px;font-weight:700;text-decoration:none">
          <i class="fa-solid fa-house"></i> Về trang chủ
        </a>
        <a href="products.php" style="padding:12px 24px;background:var(--bg);color:var(--text);border-radius:8px;font-weight:700;text-decoration:none">
          <i class="fa-solid fa-store"></i> Tiếp tục mua sắm
        </a>
      </div>
    </div>
  </div>

  <?php else: ?>
  <!-- ── CHECKOUT FORM ────────────────────────────────── -->
  <h2 style="font-size:1.4rem;font-weight:800;margin-bottom:20px">
    <i class="fa-solid fa-lock" style="color:var(--primary)"></i> Thanh toán an toàn
  </h2>

  <form method="POST" action="checkout.php<?=$buy_now_id?"?buy_now=$buy_now_id":''?>" id="checkout-form">
    <input type="hidden" name="place_order" value="1">
    <div class="checkout-layout">

      <!-- ── LEFT: FORM ──────────────────────────────── -->
      <div class="checkout-form">

        <!-- Shipping info -->
        <div class="checkout-section">
          <h3><i class="fa-solid fa-location-dot"></i> Thông tin giao hàng</h3>
          <div class="form-row">
            <div class="form-group">
              <label>Họ và tên <span style="color:var(--red)">*</span></label>
              <input type="text" name="full_name" placeholder="Nguyễn Văn A" required
                     value="<?=htmlspecialchars($_SESSION['user']['name'] ?? '')?>">
            </div>
            <div class="form-group">
              <label>Số điện thoại <span style="color:var(--red)">*</span></label>
              <input type="tel" name="phone" placeholder="0901 234 567" required pattern="[0-9]{10,11}"
                     value="<?=htmlspecialchars($_SESSION['user']['phone'] ?? '')?>">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Email</label>
              <input type="email" name="email" placeholder="email@example.com"
                     value="<?=htmlspecialchars($_SESSION['user']['email'] ?? '')?>">
            </div>
            <div class="form-group">
              <label>Tỉnh / Thành phố <span style="color:var(--red)">*</span></label>
              <select name="city" required>
                <option value="">-- Chọn tỉnh/thành --</option>
                <?php
                $cities=['Hà Nội','TP. Hồ Chí Minh','Đà Nẵng','Hải Phòng','Cần Thơ','Bình Dương',
                         'Đồng Nai','Khánh Hòa','Thừa Thiên Huế','Quảng Ninh','Nghệ An','Thanh Hóa',
                         'Bắc Ninh','Thái Nguyên','Nam Định','Hà Tĩnh','Vĩnh Phúc','Long An','Tiền Giang',
                         'Lâm Đồng','Bình Thuận'];
                foreach($cities as $c): ?>
                <option value="<?=htmlspecialchars($c)?>"><?=htmlspecialchars($c)?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="form-row form-full" style="grid-template-columns:1fr">
            <div class="form-group">
              <label>Địa chỉ cụ thể <span style="color:var(--red)">*</span></label>
              <input type="text" name="address" placeholder="Số nhà, tên đường, phường/xã, quận/huyện" required>
            </div>
          </div>
          <div class="form-group">
            <label>Ghi chú đơn hàng</label>
            <textarea name="note" placeholder="Ghi chú cho người giao hàng (không bắt buộc)..."></textarea>
          </div>

          <!-- Shipping method -->
          <h4 style="font-size:.9rem;font-weight:700;margin:16px 0 10px;color:var(--text-muted)">Phương thức vận chuyển</h4>
          <div class="payment-options">
            <label class="payment-opt">
              <input type="radio" name="shipping_method" value="standard" checked>
              <div class="payment-opt-icon"><i class="fa-solid fa-truck"></i></div>
              <div>
                <div class="payment-opt-text">Giao hàng tiêu chuẩn (1-3 ngày)</div>
                <div style="font-size:.78rem;color:var(--text-muted)">
                  <?=$shipping===0?'<span style="color:var(--green)">Miễn phí</span>':fmt($shipping)?>
                </div>
              </div>
            </label>
            <label class="payment-opt">
              <input type="radio" name="shipping_method" value="express">
              <div class="payment-opt-icon" style="color:var(--orange)"><i class="fa-solid fa-rocket"></i></div>
              <div>
                <div class="payment-opt-text">Giao hàng nhanh (trong 2 giờ)</div>
                <div style="font-size:.78rem;color:var(--text-muted)"><?=fmt(50000)?></div>
              </div>
            </label>
            <label class="payment-opt">
              <input type="radio" name="shipping_method" value="pickup">
              <div class="payment-opt-icon" style="color:var(--green)"><i class="fa-solid fa-store"></i></div>
              <div>
                <div class="payment-opt-text">Nhận tại cửa hàng</div>
                <div style="font-size:.78rem;color:var(--text-muted)">Miễn phí – 123 Giải Phóng, Hà Nội</div>
              </div>
            </label>
          </div>
        </div>

        <!-- Payment method -->
        <div class="checkout-section">
          <h3><i class="fa-solid fa-credit-card"></i> Phương thức thanh toán</h3>
          <div class="payment-options">
            <label class="payment-opt">
              <input type="radio" name="payment" value="cod" checked>
              <div class="payment-opt-icon"><i class="fa-solid fa-money-bill-wave"></i></div>
              <div>
                <div class="payment-opt-text">Thanh toán khi nhận hàng (COD)</div>
                <div style="font-size:.78rem;color:var(--text-muted)">Trả tiền mặt hoặc thẻ máy POS khi nhận hàng</div>
              </div>
            </label>
            <label class="payment-opt">
              <input type="radio" name="payment" value="bank">
              <div class="payment-opt-icon"><i class="fa-solid fa-building-columns"></i></div>
              <div>
                <div class="payment-opt-text">Chuyển khoản ngân hàng</div>
                <div style="font-size:.78rem;color:var(--text-muted)">Vietcombank · Techcombank · MB Bank · VPBank</div>
              </div>
            </label>
            <label class="payment-opt">
              <input type="radio" name="payment" value="momo">
              <div class="payment-opt-icon" style="color:#ae2070"><i class="fa-solid fa-mobile-screen-button"></i></div>
              <div>
                <div class="payment-opt-text">Ví MoMo</div>
                <div style="font-size:.78rem;color:var(--text-muted)">Thanh toán nhanh qua QR Code</div>
              </div>
            </label>
            <label class="payment-opt">
              <input type="radio" name="payment" value="installment">
              <div class="payment-opt-icon" style="color:var(--orange)"><i class="fa-solid fa-hand-holding-dollar"></i></div>
              <div>
                <div class="payment-opt-text">Trả góp 0% qua thẻ tín dụng</div>
                <div style="font-size:.78rem;color:var(--text-muted)">Visa · Mastercard · JCB – 12/24/36 tháng</div>
              </div>
            </label>
          </div>
        </div>

        <!-- Place order button -->
        <div style="background:var(--primary-light);border-radius:var(--radius);padding:14px 18px;margin-bottom:16px;font-size:.85rem;color:var(--primary)">
          <i class="fa-solid fa-shield-halved"></i>
          Thông tin của bạn được mã hóa SSL 256-bit và bảo mật hoàn toàn.
        </div>
        <button type="submit" class="btn-place-order">
          <i class="fa-solid fa-lock"></i>
          Đặt hàng – <?=fmt($total)?>
        </button>
        <p style="text-align:center;font-size:.78rem;color:var(--text-muted);margin-top:10px">
          Bằng cách đặt hàng, bạn đồng ý với
          <a href="#" style="color:var(--primary)">Điều khoản dịch vụ</a> và
          <a href="#" style="color:var(--primary)">Chính sách bảo mật</a> của TechZone.
        </p>
      </div><!-- /checkout-form -->

      <!-- ── RIGHT: ORDER ITEMS ──────────────────────── -->
      <div class="checkout-items">
        <div style="font-size:1rem;font-weight:700;margin-bottom:16px">
          <i class="fa-solid fa-bag-shopping" style="color:var(--primary)"></i>
          Đơn hàng (<?=count($display_cart)?> sản phẩm)
        </div>

        <?php foreach($display_cart as $ci):
          $p=$ci['product']; $q=$ci['qty'];
        ?>
        <div class="oi-item">
          <div class="oi-img"><img src="<?=htmlspecialchars($p['img'])?>" alt="<?=htmlspecialchars($p['name'])?>"></div>
          <div style="flex:1">
            <div class="oi-name"><?=htmlspecialchars($p['name'])?></div>
            <div class="oi-qty">x<?=$q?></div>
          </div>
          <div class="oi-price"><?=fmt($p['price']*$q)?></div>
        </div>
        <?php endforeach; ?>

        <div style="margin-top:14px;padding-top:14px;border-top:2px solid var(--border)">
          <div class="summary-row"><span>Tạm tính</span><span><?=fmt($subtotal)?></span></div>
          <div class="summary-row">
            <span>Vận chuyển</span>
            <span><?=$shipping===0?'<span style="color:var(--green)">Miễn phí</span>':fmt($shipping)?></span>
          </div>
          <div class="summary-row total"><span>Tổng cộng</span><span><?=fmt($total)?></span></div>
        </div>

        <div style="margin-top:16px;display:flex;flex-direction:column;gap:8px">
          <div style="display:flex;align-items:center;gap:8px;font-size:.82rem;color:var(--text-muted)">
            <i class="fa-solid fa-check-circle" style="color:var(--green)"></i> Hàng chính hãng 100%
          </div>
          <div style="display:flex;align-items:center;gap:8px;font-size:.82rem;color:var(--text-muted)">
            <i class="fa-solid fa-check-circle" style="color:var(--green)"></i> Đổi trả trong 30 ngày
          </div>
          <div style="display:flex;align-items:center;gap:8px;font-size:.82rem;color:var(--text-muted)">
            <i class="fa-solid fa-check-circle" style="color:var(--green)"></i> Bảo hành tại trung tâm
          </div>
        </div>
      </div><!-- /checkout-items -->

    </div><!-- /checkout-layout -->
  </form>
  <?php endif; ?>
</div><!-- /container -->

<script>
document.getElementById('checkout-form')?.addEventListener('submit', function(e){
  const req = ['full_name','phone','address','city'];
  for(const name of req){
    const el = this.querySelector(`[name="${name}"]`);
    if(el && !el.value.trim()){
      e.preventDefault();
      el.focus();
      el.style.borderColor = 'var(--red)';
      showToast('Vui lòng điền đầy đủ thông tin bắt buộc!', 'error');
      return;
    }
  }
});
</script>

<?php require_once __DIR__.'/footer.php'; ?>
