<?php
require_once __DIR__.'/config.php';

/* ── Filters from GET ───────────────────────────────── */
$q     = trim($_GET['q']     ?? '');
$cat   = trim($_GET['cat']   ?? '');
$brand = trim($_GET['brand'] ?? '');
$sort  = trim($_GET['sort']  ?? 'default');
$flash = !empty($_GET['flash']);
$min   = (int)($_GET['min']  ?? 0);
$max   = (int)($_GET['max']  ?? 0);
$rate  = (int)($_GET['rate'] ?? 0);

/* ── Filter products ────────────────────────────────── */
$filtered = $all_products;

if ($flash)  $filtered = array_filter($filtered, function($p){ return !empty($p['flash']); });
if ($cat)    $filtered = array_filter($filtered, function($p) use ($cat){ return $p['cat'] === $cat; });
if ($brand)  $filtered = array_filter($filtered, function($p) use ($brand){ return strtolower($p['brand']) === strtolower($brand); });
if ($q)      $filtered = array_filter($filtered, function($p) use ($q){ return stripos($p['name'],$q) !== false || stripos($p['brand'],$q) !== false; });
if ($min>0)  $filtered = array_filter($filtered, function($p) use ($min){ return $p['price'] >= $min; });
if ($max>0)  $filtered = array_filter($filtered, function($p) use ($max){ return $p['price'] <= $max; });
if ($rate>0) $filtered = array_filter($filtered, function($p) use ($rate){ return (float)$p['rate'] >= $rate; });

/* ── Sort ───────────────────────────────────────────── */
$filtered = array_values($filtered);
switch($sort){
  case 'price_asc':  usort($filtered, function($a,$b){ return $a['price']-$b['price']; }); break;
  case 'price_desc': usort($filtered, function($a,$b){ return $b['price']-$a['price']; }); break;
  case 'rating':     usort($filtered, function($a,$b){ return $b['rate']<=>$a['rate']; }); break;
  case 'discount':   usort($filtered, function($a,$b){ return pct($b['price'],$b['old']??0)<=>pct($a['price'],$a['old']??0); }); break;
}

/* ── Pagination ─────────────────────────────────────── */
$per_page   = 12;
$total      = count($filtered);
$total_pages= max(1, (int)ceil($total / $per_page));
$cur_page   = max(1, min($total_pages, (int)($_GET['page'] ?? 1)));
$paged      = array_slice($filtered, ($cur_page-1)*$per_page, $per_page);

/* ── Active category name ───────────────────────────── */
$cat_name = 'Tất cả sản phẩm';
foreach($categories as $c){ if($c['id']===$cat){ $cat_name=$c['name']; break; } }

$page_title = ($cat_name!=='Tất cả sản phẩm'?$cat_name.' – ':'').( $q?"\"$q\" – ":'').'TechZone';

require_once __DIR__.'/header.php';

/* ── Helpers ────────────────────────────────────────── */
function active_url_param($key,$val){
    $p=$_GET; $p[$key]=$val; unset($p['page']);
    return 'products.php?'.http_build_query($p);
}
?>

<!-- ══ PAGE BAND ══════════════════════════════════════════ -->
<div class="page-band">
  <div class="container">
    <div class="breadcrumb">
      <a href="index.php">Trang chủ</a>
      <span>/</span>
      <?php if($cat): ?>
      <a href="products.php">Sản phẩm</a><span>/</span>
      <span><?=htmlspecialchars($cat_name)?></span>
      <?php elseif($q): ?>
      <span>Kết quả tìm kiếm: "<?=htmlspecialchars($q)?>"</span>
      <?php else: ?>
      <span>Tất cả sản phẩm</span>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- ══ MAIN LAYOUT ════════════════════════════════════════ -->
<div class="container">
  <div class="page-layout">

    <!-- ── SIDEBAR FILTERS ──────────────────────────── -->
    <aside class="sidebar">
      <div class="sidebar-title"><i class="fa-solid fa-sliders" style="color:var(--primary)"></i> Bộ lọc tìm kiếm</div>

      <form id="filter-form" method="GET" action="products.php">
        <?php if($q): ?><input type="hidden" name="q" value="<?=htmlspecialchars($q)?>"> <?php endif; ?>

        <!-- Categories -->
        <div class="filter-group">
          <h4>Danh mục</h4>
          <?php foreach($categories as $c): ?>
          <label class="filter-option">
            <input type="radio" name="cat" value="<?=htmlspecialchars($c['id'])?>" <?=$cat===$c['id']?'checked':''?>>
            <i class="fa-solid <?=htmlspecialchars($c['icon'])?>" style="color:<?=htmlspecialchars($c['color'])?>;width:16px"></i>
            <?=htmlspecialchars($c['name'])?>
          </label>
          <?php endforeach; ?>
          <label class="filter-option">
            <input type="radio" name="cat" value="" <?=$cat===''?'checked':''?>> Tất cả
          </label>
        </div>

        <!-- Brands -->
        <div class="filter-group">
          <h4>Thương hiệu</h4>
          <?php foreach($brands as $b): ?>
          <label class="filter-option">
            <input type="checkbox" name="brand" value="<?=htmlspecialchars($b)?>"
                   <?=strtolower($brand)===strtolower($b)?'checked':''?>>
            <?=htmlspecialchars($b)?>
          </label>
          <?php endforeach; ?>
        </div>

        <!-- Price range -->
        <div class="filter-group">
          <h4>Khoảng giá</h4>
          <div class="price-inputs">
            <input type="number" name="min" placeholder="Từ (₫)" value="<?=$min?:''?>" min="0" step="500000">
            <span style="color:var(--text-muted)">–</span>
            <input type="number" name="max" placeholder="Đến (₫)" value="<?=$max?:''?>" min="0" step="500000">
          </div>
          <!-- Quick price buttons -->
          <div style="display:flex;flex-wrap:wrap;gap:6px;margin-top:8px">
            <?php
            $ranges=[
              ['Dưới 5tr','0','5000000'],
              ['5-15tr','5000000','15000000'],
              ['15-30tr','15000000','30000000'],
              ['Trên 30tr','30000000','0'],
            ];
            foreach($ranges as [$lbl,$mn,$mx]):
              $active=($min==(int)$mn&&$max==(int)$mx);
            ?>
            <a href="products.php?<?=http_build_query(array_merge($_GET,['min'=>$mn,'max'=>$mx,'page'=>1]))?>"
               style="font-size:.75rem;padding:4px 10px;border-radius:20px;border:1px solid var(--border);<?=$active?'background:var(--primary);color:#fff;border-color:var(--primary)':'color:var(--text-muted)'?>;text-decoration:none">
               <?=htmlspecialchars($lbl)?>
            </a>
            <?php endforeach; ?>
          </div>
          <button type="submit" class="btn-apply"><i class="fa-solid fa-filter"></i> Áp dụng bộ lọc</button>
        </div>

        <!-- Rating filter -->
        <div class="filter-group">
          <h4>Đánh giá</h4>
          <?php foreach([5,4,3] as $stars): ?>
          <label class="filter-option">
            <input type="radio" name="rate" value="<?=$stars?>" <?=(($_GET['rate']??'')==$stars?'checked':'')?>  >
            <span style="color:var(--yellow)"><?=str_repeat('★',$stars)?></span>
            <?php if($stars<5): ?><span style="color:var(--text-muted)">trở lên</span><?php endif; ?>
          </label>
          <?php endforeach; ?>
        </div>

      </form><!-- /filter-form -->

      <!-- Promo box -->
      <div style="background:linear-gradient(120deg,var(--primary),var(--primary-dark));border-radius:10px;padding:14px;color:#fff;margin-top:8px">
        <div style="font-weight:700;margin-bottom:4px;font-size:.9rem">🎁 Trả góp 0%</div>
        <div style="font-size:.78rem;opacity:.85;line-height:1.5">Mua ngay, trả sau từ 12–36 tháng với lãi suất 0%</div>
      </div>
    </aside>

    <!-- ── PRODUCTS AREA ─────────────────────────────── -->
    <main class="products-area">

      <!-- Sort bar -->
      <div class="sort-bar">
        <span>Sắp xếp:</span>
        <button class="sort-btn <?=$sort==='default'?'active':''?>" data-sort="default">Phổ biến</button>
        <button class="sort-btn <?=$sort==='price_asc'?'active':''?>" data-sort="price_asc">Giá thấp</button>
        <button class="sort-btn <?=$sort==='price_desc'?'active':''?>" data-sort="price_desc">Giá cao</button>
        <button class="sort-btn <?=$sort==='rating'?'active':''?>" data-sort="rating">Đánh giá</button>
        <button class="sort-btn <?=$sort==='discount'?'active':''?>" data-sort="discount">Giảm nhiều</button>
        <select id="sort-select" class="sort-select">
          <option value="">-- Kiểu hiển thị --</option>
          <option value="default">Mặc định</option>
          <option value="price_asc">Giá: Thấp → Cao</option>
          <option value="price_desc">Giá: Cao → Thấp</option>
          <option value="rating">Đánh giá cao nhất</option>
        </select>
        <span style="margin-left:auto;font-size:.83rem;color:var(--text-muted)">
          Hiển thị <strong><?=(($cur_page-1)*$per_page)+1?></strong>–<strong><?=min($cur_page*$per_page,$total)?></strong>
          trong <strong><?=$total?></strong> sản phẩm
        </span>
      </div>

      <!-- Product grid -->
      <?php if(empty($paged)): ?>
      <div style="background:#fff;border-radius:14px;padding:60px;text-align:center;box-shadow:var(--shadow-sm)">
        <i class="fa-solid fa-magnifying-glass" style="font-size:3rem;color:var(--border);display:block;margin-bottom:16px"></i>
        <h3 style="margin-bottom:8px">Không tìm thấy sản phẩm</h3>
        <p style="color:var(--text-muted);font-size:.93rem">Thử thay đổi bộ lọc hoặc tìm kiếm với từ khóa khác</p>
        <a href="products.php" style="display:inline-block;margin-top:20px;padding:10px 24px;background:var(--primary);color:#fff;border-radius:8px;font-weight:600;text-decoration:none">Xem tất cả sản phẩm</a>
      </div>
      <?php else: ?>
      <div class="product-grid">
        <?php foreach($paged as $p): $disc=pct($p['price'],$p['old']??0); ?>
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
            <div style="font-size:.73rem;color:var(--primary);font-weight:600;margin-bottom:2px"><?=htmlspecialchars($p['brand'])?></div>
            <div class="card-name"><?=htmlspecialchars($p['name'])?></div>
            <div class="card-rating">
              <span class="stars">★★★★<?=($p['rate']>=4.5?'★':'☆')?></span>
              <?=$p['rate']?> <span>(<?=number_format($p['rv'])?>)</span>
            </div>
            <div class="card-price-row">
              <div class="card-price"><?=fmt($p['price'])?></div>
              <?php if(!empty($p['old'])&&$p['old']>$p['price']): ?>
              <div class="card-old"><?=fmt($p['old'])?></div>
              <?php endif; ?>
            </div>
            <div style="font-size:.75rem;color:var(--green);margin-top:2px">
              <i class="fa-solid fa-truck-fast"></i> Giao hàng nhanh
            </div>
          </div>
          <div class="card-footer">
            <button class="btn-cart" data-add-cart="<?=$p['id']?>">
              <i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ
            </button>
          </div>
        </a>
        <?php endforeach; ?>
      </div><!-- /product-grid -->

      <!-- Pagination -->
      <?php if($total_pages>1): ?>
      <div class="pagination">
        <?php if($cur_page>1): ?>
        <a href="<?=active_url_param('page',$cur_page-1)?>" class="page-btn">
          <i class="fa-solid fa-chevron-left"></i>
        </a>
        <?php endif; ?>

        <?php for($i=max(1,$cur_page-2);$i<=min($total_pages,$cur_page+4);$i++): ?>
        <a href="<?=active_url_param('page',$i)?>" class="page-btn <?=$i===$cur_page?'active':''?>"><?=$i?></a>
        <?php endfor; ?>

        <?php if($cur_page<$total_pages): ?>
        <a href="<?=active_url_param('page',$cur_page+1)?>" class="page-btn">
          <i class="fa-solid fa-chevron-right"></i>
        </a>
        <?php endif; ?>
      </div>
      <?php endif; ?>

      <?php endif; /* empty check */ ?>

    </main><!-- /products-area -->

  </div><!-- /page-layout -->
</div><!-- /container -->

<?php require_once __DIR__.'/footer.php'; ?>
