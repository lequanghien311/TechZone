<?php
$page_title = 'Admin Dashboard – TechZone';
require_once __DIR__.'/config.php';

$admin_message = '';
$admin_error = '';

if (isset($_GET['logout'])) {
    $_SESSION['is_admin'] = false;
    header('Location: admin.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['admin_login'])) {
    $pwd = trim($_POST['admin_password'] ?? '');
    if ($pwd === ADMIN_PASSWORD) {
        $_SESSION['is_admin'] = true;
        header('Location: admin.php');
        exit;
    }
    $admin_error = 'Mật khẩu admin không đúng.';
}

$is_admin = !empty($_SESSION['is_admin']);

if ($is_admin && $_SERVER['REQUEST_METHOD']==='POST') {
    if (isset($_POST['add_product'])) {
        $name  = trim($_POST['name'] ?? '');
        $brand = trim($_POST['brand'] ?? '');
        $cat   = trim($_POST['cat'] ?? '');
        $price = (int)($_POST['price'] ?? 0);
        $old   = (int)($_POST['old'] ?? 0);
        $img   = trim($_POST['img'] ?? '');
        $desc  = trim($_POST['desc'] ?? '');
        $badge = trim($_POST['badge'] ?? '');

        if ($name==='' || $brand==='' || $cat==='' || $price<=0) {
            $admin_error = 'Vui lòng nhập đầy đủ tên, hãng, danh mục và giá.';
        } else {
            $specs = [];
            $spec_lines = preg_split('/\r\n|\r|\n/', (string)($_POST['specs'] ?? ''));
            foreach($spec_lines as $line){
                $line = trim($line);
                if ($line==='') continue;
                $parts = explode(':', $line, 2);
                if (count($parts)===2) {
                    $specs[trim($parts[0])] = trim($parts[1]);
                }
            }

            $max_id = 0;
            foreach($all_products as $p){ if ((int)$p['id'] > $max_id) $max_id = (int)$p['id']; }
            $new_id = $max_id + 1;

            if ($img==='') {
                $img = auto_image_for_product(['id'=>$new_id,'cat'=>$cat,'name'=>$name]);
            }

            $new_product = [
                'id'    => $new_id,
                'name'  => $name,
                'price' => $price,
                'old'   => $old > 0 ? $old : $price,
                'cat'   => $cat,
                'brand' => $brand,
                'rate'  => 5,
                'rv'    => 0,
                'badge' => $badge !== '' ? $badge : 'MỚI',
                'feat'  => !empty($_POST['feat']),
                'flash' => !empty($_POST['flash']),
                'img'   => $img,
                'stock' => max(1, (int)($_POST['stock'] ?? 20)),
                'specs' => !empty($specs) ? $specs : ['Bảo hành'=>'12 tháng','Xuất xứ'=>'Chính hãng'],
                'desc'  => $desc !== '' ? $desc : ($name.' chính hãng, bảo hành đầy đủ tại TechZone.'),
            ];

            $raw = @file_get_contents(CUSTOM_PRODUCTS_FILE);
            $custom = json_decode((string)$raw, true);
            if (!is_array($custom)) $custom = [];
            $custom[] = $new_product;
            $saved = @file_put_contents(CUSTOM_PRODUCTS_FILE, json_encode($custom, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));

            if ($saved!==false) {
                $admin_message = 'Đã thêm sản phẩm mới: '.$name;
                $all_products[] = $new_product;
            } else {
                $admin_error = 'Không thể lưu sản phẩm vào dữ liệu.';
            }
        }
    }

    if (isset($_POST['delete_product'])) {
        $delete_id = (int)($_POST['delete_id'] ?? 0);
        $raw = @file_get_contents(CUSTOM_PRODUCTS_FILE);
        $custom = json_decode((string)$raw, true);
        if (!is_array($custom)) $custom = [];
        $before = count($custom);
        $custom = array_values(array_filter($custom, function($p) use ($delete_id){ return (int)$p['id'] !== $delete_id; }));
        @file_put_contents(CUSTOM_PRODUCTS_FILE, json_encode($custom, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
        if ($before !== count($custom)) {
            $admin_message = 'Đã xóa sản phẩm custom ID #'.$delete_id;
            $all_products = array_values(array_filter($all_products, function($p) use ($delete_id){ return (int)$p['id'] !== $delete_id; }));
        }
    }

    if (isset($_POST['update_image'])) {
        $pid = (string)(int)($_POST['img_pid'] ?? 0);
        $url = trim($_POST['img_url'] ?? '');
        if ($pid==='0' || $url==='') {
            $admin_error = 'Thiếu ID hoặc URL ảnh.';
        } else {
            $raw = @file_get_contents(PRODUCT_IMAGE_MAP_FILE);
            $map = json_decode((string)$raw, true);
            if (!is_array($map)) $map = [];
            $map[$pid] = $url;
            @file_put_contents(PRODUCT_IMAGE_MAP_FILE, json_encode($map, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
            $admin_message = 'Đã cập nhật ảnh sản phẩm ID #'.$pid;
            foreach($all_products as &$p){ if ((string)$p['id']===$pid) $p['img'] = $url; }
            unset($p);
        }
    }
}

$total_products = count($all_products);
$total_brands = count(array_unique(array_map(function($p){ return $p['brand']; }, $all_products)));
$total_categories = count(array_unique(array_map(function($p){ return $p['cat']; }, $all_products)));
$avg_rating = 0;
if ($total_products>0) {
    $avg_rating = array_sum(array_map(function($p){ return (float)$p['rate']; }, $all_products)) / $total_products;
}
$catalog_value = array_sum(array_map(function($p){ return (int)$p['price']; }, $all_products));

$cat_stats = [];
foreach($all_products as $p){
    $cid = $p['cat'];
    if (!isset($cat_stats[$cid])) $cat_stats[$cid] = 0;
    $cat_stats[$cid]++;
}
arsort($cat_stats);

$top_products = $all_products;
usort($top_products, function($a,$b){ return ((float)$b['rate']) <=> ((float)$a['rate']); });
$top_products = array_slice($top_products, 0, 8);

$custom_raw = @file_get_contents(CUSTOM_PRODUCTS_FILE);
$custom_products = json_decode((string)$custom_raw, true);
if (!is_array($custom_products)) $custom_products = [];

require_once __DIR__.'/header.php';
?>

<div class="container" style="padding:20px 0 32px">
  <div class="breadcrumb">
    <a href="index.php">Trang chủ</a><span>/</span><span>Admin Dashboard</span>
  </div>

  <?php if (!$is_admin): ?>
  <div style="max-width:420px;margin:24px auto;background:#fff;border-radius:14px;box-shadow:var(--shadow);padding:24px">
    <h2 style="font-size:1.2rem;font-weight:800;margin-bottom:8px"><i class="fa-solid fa-lock" style="color:var(--primary)"></i> Admin Login</h2>
    <p style="font-size:.88rem;color:var(--text-muted);margin-bottom:14px">Nhập mật khẩu để truy cập trang quản trị TechZone.</p>
    <?php if($admin_error): ?>
      <div style="background:#fee2e2;color:var(--red);padding:10px 12px;border-radius:8px;font-size:.85rem;margin-bottom:12px"><?=htmlspecialchars($admin_error)?></div>
    <?php endif; ?>
    <form method="POST">
      <input type="password" name="admin_password" placeholder="Mật khẩu admin" style="width:100%;height:42px;border:1px solid var(--border);border-radius:8px;padding:0 12px;margin-bottom:10px">
      <button type="submit" name="admin_login" style="width:100%;height:42px;background:var(--primary);color:#fff;border-radius:8px;font-weight:700">Đăng nhập quản trị</button>
    </form>
    <div style="margin-top:10px;font-size:.78rem;color:var(--text-muted)">Mật khẩu mặc định: <strong>techzone@2026</strong> (đổi trong file config).</div>
  </div>
  <?php else: ?>

  <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:16px">
    <div>
      <h1 style="font-size:1.4rem;font-weight:800">TechZone Admin Dashboard</h1>
      <div style="font-size:.85rem;color:var(--text-muted)">Quản lý sản phẩm, ảnh, và thống kê hiệu suất danh mục.</div>
    </div>
    <a href="admin.php?logout=1" style="padding:10px 14px;background:#111827;color:#fff;border-radius:8px;font-size:.85rem;font-weight:600;text-decoration:none"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất</a>
  </div>

  <?php if($admin_message): ?><div style="background:#dcfce7;color:#166534;padding:10px 12px;border-radius:8px;font-size:.85rem;margin-bottom:12px"><?=htmlspecialchars($admin_message)?></div><?php endif; ?>
  <?php if($admin_error): ?><div style="background:#fee2e2;color:#991b1b;padding:10px 12px;border-radius:8px;font-size:.85rem;margin-bottom:12px"><?=htmlspecialchars($admin_error)?></div><?php endif; ?>

  <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:12px;margin-bottom:20px">
    <div style="background:#fff;border-radius:12px;padding:14px;box-shadow:var(--shadow-sm)"><div style="font-size:.78rem;color:var(--text-muted)">Tổng sản phẩm</div><div style="font-size:1.2rem;font-weight:800"><?=$total_products?></div></div>
    <div style="background:#fff;border-radius:12px;padding:14px;box-shadow:var(--shadow-sm)"><div style="font-size:.78rem;color:var(--text-muted)">Danh mục</div><div style="font-size:1.2rem;font-weight:800"><?=$total_categories?></div></div>
    <div style="background:#fff;border-radius:12px;padding:14px;box-shadow:var(--shadow-sm)"><div style="font-size:.78rem;color:var(--text-muted)">Thương hiệu</div><div style="font-size:1.2rem;font-weight:800"><?=$total_brands?></div></div>
    <div style="background:#fff;border-radius:12px;padding:14px;box-shadow:var(--shadow-sm)"><div style="font-size:.78rem;color:var(--text-muted)">Điểm rating TB</div><div style="font-size:1.2rem;font-weight:800"><?=number_format($avg_rating,2)?></div></div>
    <div style="background:#fff;border-radius:12px;padding:14px;box-shadow:var(--shadow-sm)"><div style="font-size:.78rem;color:var(--text-muted)">Giá trị catalog</div><div style="font-size:1.2rem;font-weight:800"><?=fmt($catalog_value)?></div></div>
  </div>

  <div style="display:grid;grid-template-columns:1.3fr .9fr;gap:18px">
    <div style="background:#fff;border-radius:14px;padding:18px;box-shadow:var(--shadow-sm)">
      <h3 style="font-size:1rem;font-weight:800;margin-bottom:10px"><i class="fa-solid fa-plus" style="color:var(--primary)"></i> Thêm sản phẩm mới</h3>
      <form method="POST" style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
        <input name="name" placeholder="Tên sản phẩm" style="grid-column:1/-1;height:40px;border:1px solid var(--border);border-radius:8px;padding:0 10px" required>
        <input name="brand" placeholder="Thương hiệu" style="height:40px;border:1px solid var(--border);border-radius:8px;padding:0 10px" required>
        <select name="cat" style="height:40px;border:1px solid var(--border);border-radius:8px;padding:0 10px" required>
          <option value="">-- Chọn danh mục --</option>
          <?php foreach($categories as $c): ?><option value="<?=htmlspecialchars($c['id'])?>"><?=htmlspecialchars($c['name'])?></option><?php endforeach; ?>
        </select>
        <input type="number" name="price" placeholder="Giá bán" style="height:40px;border:1px solid var(--border);border-radius:8px;padding:0 10px" required>
        <input type="number" name="old" placeholder="Giá niêm yết" style="height:40px;border:1px solid var(--border);border-radius:8px;padding:0 10px">
        <input type="number" name="stock" placeholder="Tồn kho" value="20" style="height:40px;border:1px solid var(--border);border-radius:8px;padding:0 10px">
        <input name="badge" placeholder="Badge (HOT/SALE/MỚI)" style="height:40px;border:1px solid var(--border);border-radius:8px;padding:0 10px">
        <input name="img" placeholder="URL ảnh (để trống = tự sinh ảnh theo danh mục)" style="grid-column:1/-1;height:40px;border:1px solid var(--border);border-radius:8px;padding:0 10px">
        <textarea name="specs" placeholder="Thông số (mỗi dòng theo dạng: Tên: Giá trị)&#10;Ví dụ: Màn hình: 6.7 inch" style="grid-column:1/-1;height:92px;border:1px solid var(--border);border-radius:8px;padding:10px"></textarea>
        <textarea name="desc" placeholder="Mô tả sản phẩm" style="grid-column:1/-1;height:70px;border:1px solid var(--border);border-radius:8px;padding:10px"></textarea>
        <label style="font-size:.83rem"><input type="checkbox" name="feat" style="accent-color:var(--primary)"> Sản phẩm nổi bật</label>
        <label style="font-size:.83rem"><input type="checkbox" name="flash" style="accent-color:var(--primary)"> Flash sale</label>
        <button type="submit" name="add_product" style="grid-column:1/-1;height:42px;background:var(--primary);color:#fff;border-radius:8px;font-weight:700">Thêm sản phẩm</button>
      </form>
    </div>

    <div style="background:#fff;border-radius:14px;padding:18px;box-shadow:var(--shadow-sm)">
      <h3 style="font-size:1rem;font-weight:800;margin-bottom:10px"><i class="fa-solid fa-chart-column" style="color:var(--primary)"></i> Top danh mục</h3>
      <?php foreach($cat_stats as $cid=>$count):
        $cat_label = $cid;
        foreach($categories as $c){ if($c['id']===$cid){ $cat_label=$c['name']; break; } }
        $ratio = $total_products>0 ? round(($count/$total_products)*100) : 0;
      ?>
      <div style="margin-bottom:10px">
        <div style="display:flex;justify-content:space-between;font-size:.82rem"><span><?=htmlspecialchars($cat_label)?></span><strong><?=$count?> sp</strong></div>
        <div style="height:7px;background:#eef2ff;border-radius:4px;overflow:hidden;margin-top:4px"><div style="height:100%;background:linear-gradient(90deg,var(--primary),#60a5fa);width:<?=$ratio?>%"></div></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div style="margin-top:18px;background:#fff;border-radius:14px;padding:18px;box-shadow:var(--shadow-sm)">
    <h3 style="font-size:1rem;font-weight:800;margin-bottom:10px"><i class="fa-solid fa-image" style="color:var(--primary)"></i> Cập nhật ảnh sản phẩm chính xác</h3>
    <p style="font-size:.82rem;color:var(--text-muted);margin-bottom:10px">Dán URL ảnh chuẩn theo model (ưu tiên CDN chính hãng). Hệ thống sẽ ghi đè ảnh ngay toàn website theo ID sản phẩm.</p>
    <form method="POST" style="display:grid;grid-template-columns:120px 1fr 170px;gap:8px;margin-bottom:12px">
      <input name="img_pid" type="number" placeholder="ID" style="height:40px;border:1px solid var(--border);border-radius:8px;padding:0 10px" required>
      <input name="img_url" placeholder="https://..." style="height:40px;border:1px solid var(--border);border-radius:8px;padding:0 10px" required>
      <button type="submit" name="update_image" style="height:40px;background:#111827;color:#fff;border-radius:8px;font-weight:700">Lưu ảnh</button>
    </form>

    <div style="max-height:320px;overflow:auto;border:1px solid var(--border);border-radius:10px">
      <table style="width:100%;border-collapse:collapse;font-size:.82rem">
        <thead style="background:#f8fafc;position:sticky;top:0">
          <tr><th style="text-align:left;padding:8px">ID</th><th style="text-align:left;padding:8px">Tên</th><th style="text-align:left;padding:8px">Ảnh hiện tại</th><th style="text-align:left;padding:8px">Tìm nhanh</th></tr>
        </thead>
        <tbody>
          <?php foreach($all_products as $p): ?>
          <tr style="border-top:1px solid var(--border)">
            <td style="padding:8px">#<?=$p['id']?></td>
            <td style="padding:8px"><?=htmlspecialchars($p['name'])?></td>
            <td style="padding:8px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:380px"><a href="<?=htmlspecialchars($p['img'])?>" target="_blank" style="color:var(--primary)"><?=htmlspecialchars($p['img'])?></a></td>
            <td style="padding:8px"><a target="_blank" href="https://www.google.com/search?tbm=isch&q=<?=urlencode($p['name'].' official product image')?>" style="color:var(--primary)">Mở tìm ảnh</a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div style="margin-top:18px;background:#fff;border-radius:14px;padding:18px;box-shadow:var(--shadow-sm)">
    <h3 style="font-size:1rem;font-weight:800;margin-bottom:10px"><i class="fa-solid fa-warehouse" style="color:var(--primary)"></i> Sản phẩm custom đã thêm</h3>
    <?php if(empty($custom_products)): ?>
      <div style="font-size:.85rem;color:var(--text-muted)">Chưa có sản phẩm custom.</div>
    <?php else: ?>
      <div style="overflow:auto;border:1px solid var(--border);border-radius:10px">
        <table style="width:100%;border-collapse:collapse;font-size:.84rem">
          <thead style="background:#f8fafc"><tr><th style="padding:9px;text-align:left">ID</th><th style="padding:9px;text-align:left">Tên</th><th style="padding:9px;text-align:left">Giá</th><th style="padding:9px;text-align:left">Danh mục</th><th style="padding:9px"></th></tr></thead>
          <tbody>
            <?php foreach($custom_products as $cp): ?>
            <tr style="border-top:1px solid var(--border)">
              <td style="padding:9px">#<?=htmlspecialchars((string)$cp['id'])?></td>
              <td style="padding:9px"><?=htmlspecialchars($cp['name'])?></td>
              <td style="padding:9px"><?=fmt((int)$cp['price'])?></td>
              <td style="padding:9px"><?=htmlspecialchars($cp['cat'])?></td>
              <td style="padding:9px;text-align:right">
                <form method="POST" onsubmit="return confirm('Xóa sản phẩm custom này?');">
                  <input type="hidden" name="delete_id" value="<?=htmlspecialchars((string)$cp['id'])?>">
                  <button type="submit" name="delete_product" style="padding:6px 10px;background:#ef4444;color:#fff;border-radius:6px;font-size:.78rem">Xóa</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

  <div style="margin-top:18px;background:#fff;border-radius:14px;padding:18px;box-shadow:var(--shadow-sm)">
    <h3 style="font-size:1rem;font-weight:800;margin-bottom:10px"><i class="fa-solid fa-star" style="color:var(--primary)"></i> Top sản phẩm rating cao</h3>
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px">
      <?php foreach($top_products as $tp): ?>
      <a href="product-detail.php?id=<?=$tp['id']?>" style="display:block;border:1px solid var(--border);border-radius:10px;padding:10px;text-decoration:none;color:inherit">
        <div style="height:100px;border-radius:8px;overflow:hidden;background:#f8fafc;margin-bottom:8px"><img src="<?=htmlspecialchars($tp['img'])?>" alt="" style="width:100%;height:100%;object-fit:cover"></div>
        <div style="font-size:.8rem;font-weight:600;line-height:1.35;height:34px;overflow:hidden"><?=htmlspecialchars($tp['name'])?></div>
        <div style="font-size:.78rem;color:var(--text-muted)"><?=htmlspecialchars($tp['brand'])?> · ⭐ <?=number_format((float)$tp['rate'],1)?></div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>

  <?php endif; ?>
</div>

<?php require_once __DIR__.'/footer.php'; ?>
