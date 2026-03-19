<?php
require_once __DIR__.'/config.php';

$id = (int)($_GET['id'] ?? 0);
$p  = product_by_id($id);

if (!$p) {
    header('Location: products.php');
    exit;
}

$disc       = pct($p['price'], $p['old'] ?? 0);
$cat_name   = '';
foreach($categories as $c){ if($c['id']===$p['cat']){ $cat_name=$c['name']; break; } }

// Related products (same category, up to 4)
$related = array_values(array_filter($all_products, function($r) use ($p){ return $r['cat']===$p['cat'] && $r['id']!==$p['id']; }));
$related = array_slice($related, 0, 4);

// Fake reviews
$fake_reviews=[
    ['name'=>'Nguyễn Minh Tuấn','rate'=>5,'date'=>'12/03/2026','text'=>'Sản phẩm tuyệt vời, đúng mô tả. Giao hàng nhanh, đóng gói cẩn thận. Rất hài lòng!'],
    ['name'=>'Trần Thị Lan','rate'=>5,'date'=>'11/03/2026','text'=>'Mình rất ưng ý, chất lượng vượt kỳ vọng. Sẽ tiếp tục ủng hộ TechZone!'],
    ['name'=>'Phạm Văn Long','rate'=>4,'date'=>'09/03/2026','text'=>'Sản phẩm ổn, pin dùng lâu. Chỉ hơi tiếc đóng gói hơi đơn giản nhưng sản phẩm ok.'],
    ['name'=>'Lê Quỳnh Anh','rate'=>5,'date'=>'07/03/2026','text'=>'Mua lần này là lần thứ 3 tại TechZone, chưa bao giờ thất vọng. Hàng chính hãng, nhân viên tư vấn nhiệt tình.'],
];

$page_title = htmlspecialchars($p['name']).' – TechZone';
require_once __DIR__.'/header.php';
?>

<div class="container">
  <!-- Breadcrumb -->
  <div class="breadcrumb" style="padding:14px 0">
    <a href="index.php">Trang chủ</a><span>/</span>
    <a href="products.php?cat=<?=urlencode($p['cat'])?>"><?=htmlspecialchars($cat_name)?></a><span>/</span>
    <span><?=htmlspecialchars($p['name'])?></span>
  </div>

  <!-- ── DETAIL LAYOUT ──────────────────────────────── -->
  <div class="detail-layout">

    <!-- Gallery -->
    <div class="detail-gallery">
      <div class="main-img">
        <img id="main-product-img" src="<?=htmlspecialchars($p['img'])?>" alt="<?=htmlspecialchars($p['name'])?>">
      </div>
      <!-- Thumbnails (same image, demo) -->
      <div class="thumb-row">
        <?php for($i=0;$i<4;$i++): ?>
        <div class="thumb <?=$i===0?'active':''?>">
          <img src="<?=htmlspecialchars($p['img'])?>" alt="Thumbnail <?=$i+1?>">
        </div>
        <?php endfor; ?>
      </div>
      <!-- Badges row -->
      <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:16px">
        <div style="display:flex;align-items:center;gap:6px;background:var(--primary-light);border-radius:8px;padding:8px 12px;font-size:.82rem;color:var(--primary)">
          <i class="fa-solid fa-shield-halved"></i> Bảo hành chính hãng 12 tháng
        </div>
        <div style="display:flex;align-items:center;gap:6px;background:#f0fdf4;border-radius:8px;padding:8px 12px;font-size:.82rem;color:var(--green)">
          <i class="fa-solid fa-rotate-left"></i> Đổi trả 30 ngày
        </div>
        <div style="display:flex;align-items:center;gap:6px;background:#fff7ed;border-radius:8px;padding:8px 12px;font-size:.82rem;color:var(--orange)">
          <i class="fa-solid fa-truck-fast"></i> Giao hàng toàn quốc
        </div>
      </div>
    </div>

    <!-- Info -->
    <div class="detail-info">
      <div class="detail-brand">
        <i class="fa-solid fa-tag"></i> <?=htmlspecialchars($p['brand'])?>
         &nbsp;|&nbsp; <?=htmlspecialchars($cat_name)?>
         <?php if(!empty($p['badge'])): ?>
         &nbsp;<span class="card-badge <?=strtolower($p['badge'])?>" style="position:static;display:inline-block"><?=htmlspecialchars($p['badge'])?></span>
         <?php endif; ?>
      </div>

      <h1 class="detail-name"><?=htmlspecialchars($p['name'])?></h1>

      <div class="detail-rating">
        <span class="stars" style="font-size:1rem;color:var(--yellow)">
          <?=str_repeat('★',floor($p['rate']))?><?=($p['rate']-floor($p['rate']))>=.5?'½':''?>
        </span>
        <strong><?=$p['rate']?>/5</strong>
        <span>(<?=number_format($p['rv'])?> đánh giá)</span>
        <span style="border-left:1px solid var(--border);padding-left:10px">
          Đã bán: <?=number_format(rand(500,5000))?>
        </span>
        <span style="color:var(--green)"><i class="fa-solid fa-circle" style="font-size:.5rem"></i> Còn <?=$p['stock']?> sản phẩm</span>
      </div>

      <!-- Price box -->
      <div class="detail-price-box">
        <div class="detail-price-row">
          <div class="detail-price"><?=fmt($p['price'])?></div>
          <?php if(!empty($p['old'])&&$p['old']>$p['price']): ?>
          <div class="detail-old"><?=fmt($p['old'])?></div>
          <div class="detail-save">-<?=$disc?>%</div>
          <?php endif; ?>
        </div>
        <?php if(!empty($p['old'])&&$p['old']>$p['price']): ?>
        <div style="font-size:.82rem;color:var(--green);margin-top:6px">
          <i class="fa-solid fa-circle-check"></i>
          Tiết kiệm: <strong><?=fmt($p['old']-$p['price'])?></strong>
        </div>
        <?php endif; ?>
      </div>

      <!-- Qty & CTA -->
      <form method="POST" action="config.php" style="margin-top:4px">
        <input type="hidden" name="cart_action" value="add">
        <input type="hidden" name="pid" value="<?=$p['id']?>">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px">
          <span style="font-size:.88rem;color:var(--text-muted)">Số lượng:</span>
          <div class="qty-control">
            <button type="button" class="qty-btn" data-dir="down">−</button>
            <input class="qty-input" type="number" name="qty" id="detail-qty" value="1" min="1" max="<?=$p['stock']?>">
            <button type="button" class="qty-btn" data-dir="up">+</button>
          </div>
        </div>
        <div class="detail-actions">
          <button type="submit" class="btn-addcart" name="cart_action" value="add">
            <i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ
          </button>
          <a href="checkout.php?buy_now=<?=$p['id']?>" class="btn-buy" style="text-align:center">
            <i class="fa-solid fa-bolt"></i> Mua ngay
          </a>
        </div>
      </form>

      <!-- Features -->
      <div class="detail-features">
        <div class="feature-item"><i class="fa-solid fa-shield-halved"></i> Bảo hành chính hãng <?=isset($p['specs']['Bảo hành'])?htmlspecialchars($p['specs']['Bảo hành']):'12 tháng'?></div>
        <div class="feature-item"><i class="fa-solid fa-truck-fast"></i> Giao hàng nhanh 2 giờ nội thành, 1-3 ngày toàn quốc</div>
        <div class="feature-item"><i class="fa-solid fa-rotate-left"></i> Đổi trả miễn phí trong 30 ngày nếu lỗi nhà sản xuất</div>
        <div class="feature-item"><i class="fa-solid fa-hand-holding-dollar"></i> Trả góp 0% lãi suất, từ 12–36 tháng</div>
        <div class="feature-item"><i class="fa-solid fa-headset"></i> Hỗ trợ 24/7 – Hotline 1800 1234 miễn phí</div>
      </div>

      <!-- Social share -->
      <div style="margin-top:18px;display:flex;align-items:center;gap:10px;flex-wrap:wrap;font-size:.85rem;color:var(--text-muted)">
        <span>Chia sẻ:</span>
        <a href="#" style="width:32px;height:32px;border-radius:50%;background:#1877f2;color:#fff;display:flex;align-items:center;justify-content:center;font-size:.85rem"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="#" style="width:32px;height:32px;border-radius:50%;background:#ff0033;color:#fff;display:flex;align-items:center;justify-content:center;font-size:.85rem"><i class="fa-brands fa-tiktok"></i></a>
        <a href="#" style="width:32px;height:32px;border-radius:50%;background:#25d366;color:#fff;display:flex;align-items:center;justify-content:center;font-size:.85rem"><i class="fa-brands fa-whatsapp"></i></a>
        <a href="#" style="color:var(--primary);margin-left:8px"><i class="fa-regular fa-copy"></i> Sao chép link</a>
      </div>
    </div><!-- /detail-info -->

  </div><!-- /detail-layout -->

  <!-- ── TABS ──────────────────────────────────────────── -->
  <div class="detail-tabs">
    <div class="tab-list">
      <button class="tab-btn active" data-tab="tab-desc">Mô tả sản phẩm</button>
      <button class="tab-btn" data-tab="tab-spec">Thông số kỹ thuật</button>
      <button class="tab-btn" data-tab="tab-reviews">Đánh giá (<?=$p['rv']?>)</button>
    </div>

    <!-- Description -->
    <div class="tab-content active" id="tab-desc">
      <div style="background:#fff;border-radius:var(--radius-lg);padding:28px;box-shadow:var(--shadow-sm)">
        <h3 style="font-size:1.15rem;font-weight:700;margin-bottom:14px"><?=htmlspecialchars($p['name'])?></h3>
        <p style="color:var(--text-muted);line-height:1.8;font-size:.95rem;margin-bottom:16px"><?=htmlspecialchars($p['desc'])?></p>

        <?php if(!empty($p['specs'])): ?>
        <h4 style="font-size:1rem;font-weight:700;margin-bottom:10px">Điểm nổi bật</h4>
        <ul style="list-style:none;display:grid;grid-template-columns:repeat(2,1fr);gap:8px">
          <?php foreach($p['specs'] as $k=>$v): ?>
          <li style="display:flex;gap:8px;font-size:.88rem;align-items:flex-start;color:var(--text-muted)">
            <i class="fa-solid fa-check-circle" style="color:var(--green);margin-top:2px;flex-shrink:0"></i>
            <span><strong style="color:var(--text)"><?=htmlspecialchars($k)?>:</strong> <?=htmlspecialchars($v)?></span>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php endif; ?>
      </div>
    </div>

    <!-- Specs table -->
    <div class="tab-content" id="tab-spec">
      <div style="background:#fff;border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow-sm)">
        <table class="spec-table" style="width:100%">
          <thead>
            <tr style="background:var(--primary);color:#fff">
              <td colspan="2" style="padding:14px 16px;font-weight:700;font-size:.95rem">Thông số kỹ thuật – <?=htmlspecialchars($p['name'])?></td>
            </tr>
          </thead>
          <tbody>
            <?php if(!empty($p['specs'])):
              foreach($p['specs'] as $k=>$v): ?>
            <tr>
              <td><?=htmlspecialchars($k)?></td>
              <td style="font-weight:500;color:var(--text)"><?=htmlspecialchars($v)?></td>
            </tr>
            <?php endforeach; endif; ?>
            <tr><td>Thương hiệu</td><td style="font-weight:500"><?=htmlspecialchars($p['brand'])?></td></tr>
            <tr><td>Xuất xứ</td><td style="font-weight:500">Chính hãng <?=htmlspecialchars($p['brand'])?> Việt Nam</td></tr>
            <tr><td>Bảo hành</td><td style="font-weight:500">12 tháng tại TTBH</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Reviews -->
    <div class="tab-content" id="tab-reviews">
      <div style="background:#fff;border-radius:var(--radius-lg);padding:24px;box-shadow:var(--shadow-sm)">
        <div class="review-summary">
          <div>
            <div class="review-big"><?=$p['rate']?></div>
            <div style="color:var(--yellow);font-size:1.3rem;margin:4px 0">★★★★<?=($p['rate']>=4.5?'★':'☆')?></div>
            <div style="font-size:.82rem;color:var(--text-muted)"><?=number_format($p['rv'])?> đánh giá</div>
          </div>
          <div style="flex:1">
            <?php foreach([5,4,3,2,1] as $st):
              $count=[5=>70,4=>20,3=>7,2=>2,1=>1][$st];
            ?>
            <div class="review-bar">
              <span style="width:10px;text-align:right;color:var(--text-muted);font-size:.82rem"><?=$st?></span>
              <span style="color:var(--yellow);font-size:.75rem">★</span>
              <div class="bar-track"><div class="bar-fill" style="width:<?=$count?>%"></div></div>
              <span style="font-size:.78rem;color:var(--text-muted);min-width:30px"><?=$count?>%</span>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Write review form -->
        <div style="border:2px dashed var(--border);border-radius:var(--radius);padding:18px;margin-bottom:20px">
          <div style="font-weight:700;margin-bottom:12px">✍️ Viết đánh giá của bạn</div>
          <div style="display:flex;gap:6px;margin-bottom:12px;font-size:1.4rem;cursor:pointer" id="star-picker">
            <span data-star="1" style="color:var(--border)">★</span>
            <span data-star="2" style="color:var(--border)">★</span>
            <span data-star="3" style="color:var(--border)">★</span>
            <span data-star="4" style="color:var(--border)">★</span>
            <span data-star="5" style="color:var(--border)">★</span>
          </div>
          <textarea placeholder="Nhập đánh giá của bạn..." style="width:100%;height:80px;border:1px solid var(--border);border-radius:8px;padding:10px;font-size:.9rem;resize:none"></textarea>
          <button onclick="showToast('Cảm ơn bạn đã đánh giá! ⭐')"
                  style="margin-top:10px;padding:10px 24px;background:var(--primary);color:#fff;border-radius:8px;font-weight:600;font-size:.9rem">
            Gửi đánh giá
          </button>
        </div>

        <!-- Reviews list -->
        <?php foreach($fake_reviews as $rv): ?>
        <div class="review-card">
          <div style="display:flex;align-items:center;gap:6px">
            <div style="width:36px;height:36px;border-radius:50%;background:var(--primary);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.9rem">
              <?=mb_substr($rv['name'],0,1,'UTF-8')?>
            </div>
            <div>
              <span class="reviewer"><?=htmlspecialchars($rv['name'])?></span>
              <span class="review-date"><?=htmlspecialchars($rv['date'])?></span>
            </div>
            <div style="margin-left:auto;color:var(--yellow);font-size:.9rem"><?=str_repeat('★',$rv['rate'])?></div>
          </div>
          <p class="review-text"><?=htmlspecialchars($rv['text'])?></p>
          <div style="display:flex;gap:12px;margin-top:8px">
            <button onclick="showToast('Đã đánh dấu hữu ích!')" style="font-size:.78rem;color:var(--text-muted);display:flex;align-items:center;gap:4px">
              <i class="fa-regular fa-thumbs-up"></i> Hữu ích (<?=rand(2,18)?>)
            </button>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div><!-- /tab-reviews -->

  </div><!-- /detail-tabs -->

  <!-- ── RELATED PRODUCTS ───────────────────────────────── -->
  <?php if(!empty($related)): ?>
  <section class="section">
    <div class="section-head">
      <div class="section-title">🔗 Sản phẩm cùng danh mục</div>
      <a href="products.php?cat=<?=urlencode($p['cat'])?>" class="view-all">Xem thêm <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <div class="product-grid">
      <?php foreach($related as $rp): $rd=pct($rp['price'],$rp['old']??0); ?>
      <a href="product-detail.php?id=<?=$rp['id']?>" class="product-card" style="text-decoration:none">
        <div class="card-img">
          <img src="<?=htmlspecialchars($rp['img'])?>" alt="<?=htmlspecialchars($rp['name'])?>" loading="lazy">
          <?php if(!empty($rp['badge'])): ?><div class="card-badge <?=strtolower($rp['badge'])?>"><?=htmlspecialchars($rp['badge'])?></div><?php endif; ?>
          <?php if($rd>0): ?><div class="pct-badge">-<?=$rd?>%</div><?php endif; ?>
        </div>
        <div class="card-body">
          <div class="card-name"><?=htmlspecialchars($rp['name'])?></div>
          <div class="card-price-row">
            <div class="card-price"><?=fmt($rp['price'])?></div>
            <?php if(!empty($rp['old'])&&$rp['old']>$rp['price']): ?>
            <div class="card-old"><?=fmt($rp['old'])?></div>
            <?php endif; ?>
          </div>
        </div>
        <div class="card-footer">
          <button class="btn-cart" data-add-cart="<?=$rp['id']?>"><i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ</button>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

</div><!-- /container -->

<script>
// Star picker
const picker=document.getElementById('star-picker');
if(picker){
  const stars=[...picker.querySelectorAll('span')];
  stars.forEach((s,i)=>{
    s.addEventListener('click',()=>{
      stars.forEach((ss,j)=>ss.style.color=j<=i?'var(--yellow)':'var(--border)');
    });
    s.addEventListener('mouseenter',()=>{
      stars.forEach((ss,j)=>ss.style.color=j<=i?'var(--yellow)':'var(--border)');
    });
  });
  picker.addEventListener('mouseleave',()=>{});
}
</script>

<?php require_once __DIR__.'/footer.php'; ?>
