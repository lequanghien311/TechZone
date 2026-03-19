<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('SITE_NAME', 'TechZone');
define('ADMIN_PASSWORD', 'techzone@2026');
define('DATA_DIR', __DIR__.'/data');
define('CUSTOM_PRODUCTS_FILE', DATA_DIR.'/custom_products.json');
define('PRODUCT_IMAGE_MAP_FILE', DATA_DIR.'/product_images.json');

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
if (!isset($_SESSION['user']))  $_SESSION['user']  = null;

/* ─── Helper Functions ─────────────────────────────── */
function fmt($n){ return number_format($n,0,',','.').'₫'; }
function pct($p,$o){ return $o>$p ? round((($o-$p)/$o)*100) : 0; }

function cart_count(){
    $c=0;
    foreach($_SESSION['cart'] as $i) $c+=$i['qty'];
    return $c;
}
function cart_total(){
    global $all_products;
    $t=0;
    foreach($_SESSION['cart'] as $id=>$i){
        $p=product_by_id($id);
        if($p) $t+=$p['price']*$i['qty'];
    }
    return $t;
}
function product_by_id($id){
    global $all_products;
    foreach($all_products as $p) if($p['id']==$id) return $p;
    return null;
}
function products_by_cat($cat,$lim=null){
    global $all_products;
    $r=array_values(array_filter($all_products,function($p) use ($cat){ return $p['cat']===$cat; }));
    return $lim ? array_slice($r,0,$lim) : $r;
}
function featured($lim=8){
    global $all_products;
    $r=array_values(array_filter($all_products,function($p){ return !empty($p['feat']); }));
    return array_slice($r,0,$lim);
}
function flash_sale($lim=6){
    global $all_products;
    $r=array_values(array_filter($all_products,function($p){ return !empty($p['flash']); }));
    return array_slice($r,0,$lim);
}
function auto_image_for_product($product){
    $name = strtolower((string)($product['name'] ?? ''));
    $cat  = strtolower((string)($product['cat'] ?? ''));
    $keywords = '';

    if ($cat==='dien-thoai') $keywords = 'smartphone,mobile,phone';
    elseif ($cat==='laptop') $keywords = 'laptop,notebook,computer';
    elseif ($cat==='may-tinh-bang') $keywords = 'tablet,ipad';
    elseif ($cat==='tivi') $keywords = 'tv,television,living-room';
    elseif ($cat==='tu-lanh') $keywords = 'refrigerator,fridge,kitchen';
    elseif ($cat==='may-giat') $keywords = 'washing-machine,laundry';
    elseif ($cat==='dieu-hoa') $keywords = 'air-conditioner,ac,home';
    elseif ($cat==='may-anh') $keywords = 'camera,photography';
    elseif ($cat==='tai-nghe') $keywords = 'headphones,earbuds,audio';
    elseif ($cat==='dong-ho') $keywords = 'smartwatch,watch,wrist';
    else $keywords = 'technology,gadget,electronics';

    if (strpos($name, 'iphone')!==false) $keywords = 'iphone,smartphone,apple';
    if (strpos($name, 'galaxy')!==false) $keywords = 'samsung,galaxy,smartphone';
    if (strpos($name, 'macbook')!==false) $keywords = 'macbook,laptop,apple';
    if (strpos($name, 'airpods')!==false) $keywords = 'airpods,earbuds,apple';

    return 'https://loremflickr.com/640/640/'.$keywords.'?lock='.(int)($product['id'] ?? 0);
}

/* ─── Cart POST handler ─────────────────────────────── */
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['cart_action'])){
    $act=(string)$_POST['cart_action'];
    $id =(int)($_POST['pid']??0);
    $qty=max(1,(int)($_POST['qty']??1));
    $ajax=!empty($_POST['ajax']);

    if($act==='add'){
        if(isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id]['qty']+=$qty;
        else $_SESSION['cart'][$id]=['qty'=>$qty];
    }
    if($act==='update'){
        if($qty<=0) unset($_SESSION['cart'][$id]);
        else $_SESSION['cart'][$id]['qty']=$qty;
    }
    if($act==='remove') unset($_SESSION['cart'][$id]);
    if($act==='clear_all') $_SESSION['cart']=[];

    if($ajax){
        header('Content-Type: application/json');
        echo json_encode(['count'=>cart_count(),'total'=>cart_total(),'fmt_total'=>fmt(cart_total())]);
        exit;
    }
    header('Location: cart.php'); exit;
}

/* ─── Data ──────────────────────────────────────────── */
$categories=[
    ['id'=>'dien-thoai',    'name'=>'Điện thoại',     'icon'=>'fa-mobile-screen', 'color'=>'#0068ff'],
    ['id'=>'laptop',        'name'=>'Laptop',          'icon'=>'fa-laptop',        'color'=>'#7c3aed'],
    ['id'=>'may-tinh-bang', 'name'=>'Máy tính bảng',  'icon'=>'fa-tablet-screen-button','color'=>'#0891b2'],
    ['id'=>'tivi',          'name'=>'Tivi',            'icon'=>'fa-tv',            'color'=>'#dc2626'],
    ['id'=>'tu-lanh',       'name'=>'Tủ lạnh',        'icon'=>'fa-temperature-low','color'=>'#0284c7'],
    ['id'=>'may-giat',      'name'=>'Máy giặt',       'icon'=>'fa-rotate',        'color'=>'#16a34a'],
    ['id'=>'dieu-hoa',      'name'=>'Điều hòa',       'icon'=>'fa-wind',          'color'=>'#0369a1'],
    ['id'=>'may-anh',       'name'=>'Máy ảnh',        'icon'=>'fa-camera',        'color'=>'#9d174d'],
    ['id'=>'tai-nghe',      'name'=>'Tai nghe',       'icon'=>'fa-headphones',    'color'=>'#6d28d9'],
    ['id'=>'dong-ho',       'name'=>'Đồng hồ',        'icon'=>'fa-clock',         'color'=>'#b45309'],
];

$brands=['Apple','Samsung','Sony','LG','Xiaomi','ASUS','Dell','HP','Lenovo','Canon','Daikin','Panasonic'];

$all_products=[
/* ── Điện thoại ───────────────────────────────────── */
['id'=>1,'name'=>'iPhone 15 Pro Max 256GB','price'=>29990000,'old'=>34990000,'cat'=>'dien-thoai','brand'=>'Apple','rate'=>4.8,'rv'=>1243,'badge'=>'HOT','feat'=>true,'flash'=>true,
 'img'=>'https://placehold.co/320x320/1c1c1e/ffffff?text=iPhone+15+Pro',
 'specs'=>['Màn hình'=>'6.7" Super Retina XDR','Chip'=>'Apple A17 Pro','RAM'=>'8 GB','Bộ nhớ'=>'256 GB','Camera'=>'48MP+12MP+12MP','Pin'=>'4422 mAh','OS'=>'iOS 17'],
 'desc'=>'iPhone 15 Pro Max được trang bị chip A17 Pro đột phá, khung titanium siêu nhẹ và hệ thống camera chuyên nghiệp 48MP với zoom quang học 5x ấn tượng.'],

['id'=>2,'name'=>'Samsung Galaxy S24 Ultra 256GB','price'=>26990000,'old'=>31000000,'cat'=>'dien-thoai','brand'=>'Samsung','rate'=>4.7,'rv'=>867,'badge'=>'SALE','feat'=>true,'flash'=>true,
 'img'=>'https://placehold.co/320x320/1428A0/ffffff?text=S24+Ultra',
 'specs'=>['Màn hình'=>'6.8" Dynamic AMOLED 2X','Chip'=>'Snapdragon 8 Gen 3','RAM'=>'12 GB','Bộ nhớ'=>'256 GB','Camera'=>'200MP+50MP+12MP+10MP','Pin'=>'5000 mAh','OS'=>'Android 14'],
 'desc'=>'Samsung Galaxy S24 Ultra với S Pen tích hợp, AI Galaxy thông minh, camera 200MP và chip Snapdragon 8 Gen 3 mạnh mẽ nhất hiện nay.'],

['id'=>3,'name'=>'Xiaomi 14 Ultra 512GB','price'=>21990000,'old'=>24990000,'cat'=>'dien-thoai','brand'=>'Xiaomi','rate'=>4.6,'rv'=>534,'badge'=>'MỚI','feat'=>true,'flash'=>false,
 'img'=>'https://placehold.co/320x320/ff6900/ffffff?text=Xiaomi+14+Ultra',
 'specs'=>['Màn hình'=>'6.73" LTPO AMOLED 120Hz','Chip'=>'Snapdragon 8 Gen 3','RAM'=>'16 GB','Bộ nhớ'=>'512 GB','Camera'=>'50MP Leica+50MP+50MP','Pin'=>'5000 mAh','OS'=>'Android 14'],
 'desc'=>'Xiaomi 14 Ultra hợp tác cùng Leica, camera flagship đỉnh cao, thiết kế cao cấp cùng sạc nhanh 90W và không dây 80W.'],

['id'=>4,'name'=>'OPPO Find X7 Ultra 256GB','price'=>19490000,'old'=>22990000,'cat'=>'dien-thoai','brand'=>'OPPO','rate'=>4.5,'rv'=>321,'badge'=>'SALE','feat'=>false,'flash'=>true,
 'img'=>'https://placehold.co/320x320/111111/ffffff?text=Find+X7+Ultra',
 'specs'=>['Màn hình'=>'6.82" LTPO AMOLED','Chip'=>'Snapdragon 8 Gen 3','RAM'=>'12 GB','Bộ nhớ'=>'256 GB','Camera'=>'50MP Hasselblad x50MP+64MP','Pin'=>'5000 mAh','OS'=>'Android 14'],
 'desc'=>'OPPO Find X7 Ultra - Sự hợp tác độc quyền với Hasselblad cho trải nghiệm nhiếp ảnh chuyên nghiệp trên smartphone.'],

['id'=>5,'name'=>'Samsung Galaxy Z Fold 5 256GB','price'=>34990000,'old'=>41000000,'cat'=>'dien-thoai','brand'=>'Samsung','rate'=>4.6,'rv'=>289,'badge'=>'SALE','feat'=>true,'flash'=>false,
 'img'=>'https://placehold.co/320x320/222233/ffffff?text=Z+Fold+5',
 'specs'=>['Màn hình'=>'7.6" Dynamic AMOLED (gập)','Chip'=>'Snapdragon 8 Gen 2','RAM'=>'12 GB','Bộ nhớ'=>'256 GB','Camera'=>'50MP+12MP+10MP','Pin'=>'4400 mAh','OS'=>'Android 13'],
 'desc'=>'Samsung Galaxy Z Fold 5 - Smartphone gập cao cấp với thiết kế mỏng nhẹ hơn, bản lề Flex mới và màn hình Dynamic AMOLED.'],

/* ── Laptop ───────────────────────────────────────── */
['id'=>6,'name'=>'MacBook Pro 14" M3 Pro 512GB','price'=>54990000,'old'=>59990000,'cat'=>'laptop','brand'=>'Apple','rate'=>4.9,'rv'=>456,'badge'=>'HOT','feat'=>true,'flash'=>true,
 'img'=>'https://placehold.co/320x320/c8c8c8/111111?text=MacBook+Pro+M3',
 'specs'=>['Màn hình'=>'14.2" Liquid Retina XDR','Chip'=>'Apple M3 Pro','RAM'=>'18 GB','Bộ nhớ'=>'512 GB SSD','GPU'=>'18-core GPU','Pin'=>'22 giờ','OS'=>'macOS Sonoma'],
 'desc'=>'MacBook Pro M3 Pro - Hiệu năng đỉnh cao với chip M3 Pro, màn hình Liquid Retina XDR ProMotion và thời lượng pin vượt trội lên đến 22 giờ.'],

['id'=>7,'name'=>'ASUS ROG Zephyrus G14 2024','price'=>39990000,'old'=>44990000,'cat'=>'laptop','brand'=>'ASUS','rate'=>4.7,'rv'=>324,'badge'=>'SALE','feat'=>true,'flash'=>true,
 'img'=>'https://placehold.co/320x320/2d2d2d/ffffff?text=ROG+G14+2024',
 'specs'=>['Màn hình'=>'14" OLED 120Hz QHD+','CPU'=>'AMD Ryzen 9 8945HS','RAM'=>'32 GB DDR5','Bộ nhớ'=>'1 TB NVMe SSD','GPU'=>'RTX 4070 8GB','Pin'=>'73Wh','OS'=>'Windows 11'],
 'desc'=>'ASUS ROG Zephyrus G14 2024 - Laptop gaming mỏng nhẹ hàng đầu với màn hình OLED QHD và RTX 4070, hiệu năng vượt trội trong tầm tay.'],

['id'=>8,'name'=>'Dell XPS 15 9530 Core i9','price'=>49990000,'old'=>55000000,'cat'=>'laptop','brand'=>'Dell','rate'=>4.6,'rv'=>212,'badge'=>'SALE','feat'=>true,'flash'=>false,
 'img'=>'https://placehold.co/320x320/c0c0c0/111111?text=Dell+XPS+15',
 'specs'=>['Màn hình'=>'15.6" OLED Touch 3.5K','CPU'=>'Intel Core i9-13900H','RAM'=>'32 GB DDR5','Bộ nhớ'=>'1 TB SSD','GPU'=>'RTX 4070 8GB','Pin'=>'86Wh','OS'=>'Windows 11'],
 'desc'=>'Dell XPS 15 - Laptop cao cấp cho giới sáng tạo nội dung với màn hình OLED cảm ứng 3.5K và thiết kế nhôm tinh tế.'],

['id'=>9,'name'=>'Lenovo ThinkPad X1 Carbon Gen 12','price'=>42990000,'old'=>48000000,'cat'=>'laptop','brand'=>'Lenovo','rate'=>4.8,'rv'=>178,'badge'=>'MỚI','feat'=>false,'flash'=>false,
 'img'=>'https://placehold.co/320x320/1a1a1a/ffffff?text=ThinkPad+X1+C12',
 'specs'=>['Màn hình'=>'14" OLED 2.8K 120Hz','CPU'=>'Intel Core Ultra 7 165U','RAM'=>'32 GB LPDDR5','Bộ nhớ'=>'1 TB NVMe SSD','GPU'=>'Intel Arc Graphics','Trọng lượng'=>'1.12 kg','OS'=>'Windows 11 Pro'],
 'desc'=>'ThinkPad X1 Carbon Gen 12 - Laptop doanh nhân siêu nhẹ 1.12kg với bảo mật vân tay, IR face login và pin 15 giờ.'],

['id'=>10,'name'=>'HP OMEN 16 RTX 4080 2024','price'=>44990000,'old'=>52000000,'cat'=>'laptop','brand'=>'HP','rate'=>4.7,'rv'=>143,'badge'=>'HOT','feat'=>true,'flash'=>true,
 'img'=>'https://placehold.co/320x320/cc0000/ffffff?text=HP+OMEN+16',
 'specs'=>['Màn hình'=>'16.1" QHD 240Hz IPS','CPU'=>'Intel Core i9-14900HX','RAM'=>'32 GB DDR5','Bộ nhớ'=>'1 TB SSD','GPU'=>'RTX 4080 12GB','Pin'=>'83Wh','OS'=>'Windows 11'],
 'desc'=>'HP OMEN 16 - Laptop gaming hiệu năng cao với RTX 4080 12GB và màn hình QHD 240Hz cho trải nghiệm chơi game đỉnh cao.'],

/* ── Tivi ─────────────────────────────────────────── */
['id'=>11,'name'=>'Samsung 65" Neo QLED 4K QN85C','price'=>24990000,'old'=>32000000,'cat'=>'tivi','brand'=>'Samsung','rate'=>4.7,'rv'=>342,'badge'=>'SALE','feat'=>true,'flash'=>true,
 'img'=>'https://placehold.co/320x320/0c0c0c/ffffff?text=Samsung+65+Neo+QLED',
 'specs'=>['Kích thước'=>'65 inch','Công nghệ'=>'Neo QLED','Độ phân giải'=>'4K UHD','Tần số'=>'120 Hz','HDR'=>'HDR10+','Smart TV'=>'Tizen OS','Âm thanh'=>'60W Dolby Atmos'],
 'desc'=>'Samsung 65" Neo QLED 4K - Công nghệ Quantum Matrix và Neo Quantum Processor 4K tái tạo hình ảnh sắc nét, chân thực tuyệt đối.'],

['id'=>12,'name'=>'LG 55" OLED C3 4K 2023','price'=>22990000,'old'=>28000000,'cat'=>'tivi','brand'=>'LG','rate'=>4.9,'rv'=>567,'badge'=>'HOT','feat'=>true,'flash'=>true,
 'img'=>'https://placehold.co/320x320/1a1a1a/ff3300?text=LG+OLED+C3+55',
 'specs'=>['Kích thước'=>'55 inch','Công nghệ'=>'OLED evo','Độ phân giải'=>'4K UHD','Tần số'=>'120 Hz','HDR'=>'Dolby Vision IQ, HDR10','Smart TV'=>'webOS 23','Âm thanh'=>'40W Dolby Atmos'],
 'desc'=>'LG OLED C3 - TV OLED đỉnh cao với pixel tự phát sáng, đen tuyệt đối và màu sắc trung thực. Tích hợp AI Picture Pro.'],

['id'=>13,'name'=>'Sony 75" X95L Mini LED 4K','price'=>49990000,'old'=>62000000,'cat'=>'tivi','brand'=>'Sony','rate'=>4.8,'rv'=>234,'badge'=>'SALE','feat'=>true,'flash'=>false,
 'img'=>'https://placehold.co/320x320/0d0d0d/ffffff?text=Sony+75+X95L',
 'specs'=>['Kích thước'=>'75 inch','Công nghệ'=>'Mini LED Full Array','Độ phân giải'=>'4K UHD','Tần số'=>'120 Hz','HDR'=>'Dolby Vision, HDR10+','Smart TV'=>'Google TV','Âm thanh'=>'80W Dolby Atmos'],
 'desc'=>'Sony 75" X95L Mini LED - Kích thước 75 inch hoành tráng với công nghệ Mini LED XR và bộ xử lý Cognitive Processor XR.'],

/* ── Tủ lạnh ─────────────────────────────────────── */
['id'=>14,'name'=>'Samsung Side By Side 617L Inverter','price'=>19990000,'old'=>25000000,'cat'=>'tu-lanh','brand'=>'Samsung','rate'=>4.6,'rv'=>234,'badge'=>'SALE','feat'=>true,'flash'=>false,
 'img'=>'https://placehold.co/320x320/e8e8e8/333333?text=Samsung+617L+SBS',
 'specs'=>['Loại'=>'Side By Side','Dung tích'=>'617 lít','Công nghệ'=>'Inverter','Làm đá'=>'Tự động','Kết nối'=>'WiFi SmartThings','Màu'=>'Bạc','Điện năng'=>'383 kWh/năm'],
 'desc'=>'Samsung Side By Side 617L - Công nghệ SpaceMax tối ưu không gian, ngăn Family Hub thông minh và làm lạnh SpaceSense Pro.'],

['id'=>15,'name'=>'LG French Door 635L Inverter','price'=>22990000,'old'=>28000000,'cat'=>'tu-lanh','brand'=>'LG','rate'=>4.8,'rv'=>189,'badge'=>'HOT','feat'=>false,'flash'=>false,
 'img'=>'https://placehold.co/320x320/d4d4d4/111111?text=LG+635L+French+Door',
 'specs'=>['Loại'=>'French Door 4 cánh','Dung tích'=>'635 lít','Công nghệ'=>'Linear Inverter','Bảo quản'=>'Door Cooling+','Khử mùi'=>'Deodorizer','Màu'=>'Bạc Nhám','R'=>'R-600a'],
 'desc'=>'LG French Door 635L - Cửa sổ Door Cooling+ làm lạnh đồng đều toàn ngăn, tươi lâu hơn nhờ công nghệ Moist Balance Crisper.'],

/* ── Máy giặt ────────────────────────────────────── */
['id'=>16,'name'=>'Samsung AddWash Cửa Trước 10.5kg','price'=>9990000,'old'=>13000000,'cat'=>'may-giat','brand'=>'Samsung','rate'=>4.7,'rv'=>456,'badge'=>'SALE','feat'=>true,'flash'=>true,
 'img'=>'https://placehold.co/320x320/f5f5f5/333333?text=Samsung+AddWash',
 'specs'=>['Loại'=>'Cửa trước','Khối lượng'=>'10.5 kg','Công nghệ'=>'Inverter','Vắt'=>'1400 vòng/phút','Đặc biệt'=>'AddWash, AI Control','Kết nối'=>'WiFi SmartThings','Điện năng'=>'52 kWh/năm'],
 'desc'=>'Samsung AddWash 10.5kg - Tính năng AddWash thêm đồ giặt dễ dàng, AI tự động chọn chương trình tối ưu và Bubble Soak sạch sâu.'],

['id'=>17,'name'=>'LG FV1412H3B Cửa Trước 12kg','price'=>12490000,'old'=>15990000,'cat'=>'may-giat','brand'=>'LG','rate'=>4.8,'rv'=>321,'badge'=>'HOT','feat'=>false,'flash'=>false,
 'img'=>'https://placehold.co/320x320/e5e5e5/222222?text=LG+12kg+DD',
 'specs'=>['Loại'=>'Cửa trước','Khối lượng'=>'12 kg','Công nghệ'=>'TurboWash 360°','Vắt'=>'1400 vòng/phút','Đặc biệt'=>'AI DD, Steam+','Kết nối'=>'WiFi ThinQ','Điều hành'=>'-'],
 'desc'=>'LG 12kg TurboWash - Công nghệ AI DD học hành vi giặt để điều chỉnh tối ưu, TurboWash 360° sạch hoàn toàn chỉ 39 phút.'],

/* ── Điều hòa ────────────────────────────────────── */
['id'=>18,'name'=>'Daikin Inverter 1.5HP FTKB35XVMV','price'=>12990000,'old'=>16000000,'cat'=>'dieu-hoa','brand'=>'Daikin','rate'=>4.8,'rv'=>567,'badge'=>'SALE','feat'=>true,'flash'=>true,
 'img'=>'https://placehold.co/320x320/e8f4fd/0068ff?text=Daikin+1.5HP',
 'specs'=>['Công suất'=>'1.5 HP','Công nghệ'=>'Inverter','Diện tích'=>'15-20 m²','Gas'=>'R-32','CSPF'=>'4.61','Wifi'=>'Có','Lọc khí'=>'Streamer'],
 'desc'=>'Daikin FTKB35XVMV - Công nghệ lọc không khí Streamer độc quyền diệt khuẩn, tiết kiệm điện vượt trội đến 50% so với máy thường.'],

['id'=>19,'name'=>'Panasonic Inverter 2HP CU/CS-PU18XKH-8','price'=>17990000,'old'=>21000000,'cat'=>'dieu-hoa','brand'=>'Panasonic','rate'=>4.7,'rv'=>389,'badge'=>'HOT','feat'=>false,'flash'=>false,
 'img'=>'https://placehold.co/320x320/e0f0ff/003366?text=Panasonic+2HP',
 'specs'=>['Công suất'=>'2 HP','Công nghệ'=>'Inverter','Diện tích'=>'20-25 m²','Gas'=>'R-32','EER'=>'3.38','Wifi'=>'Có','Lọc khí'=>'nanoe™ X'],
 'desc'=>'Panasonic 2HP nanoe™ X - Công nghệ nanoe™ X ức chế vi khuẩn, virus và dị ứng nguyên, bảo vệ sức khỏe gia đình bạn.'],

/* ── Tai nghe ────────────────────────────────────── */
['id'=>20,'name'=>'Sony WH-1000XM5 Chống Ồn ANC','price'=>7490000,'old'=>9000000,'cat'=>'tai-nghe','brand'=>'Sony','rate'=>4.9,'rv'=>1089,'badge'=>'HOT','feat'=>true,'flash'=>true,
 'img'=>'https://placehold.co/320x320/1a1a1a/ffffff?text=Sony+WH-1000XM5',
 'specs'=>['Loại'=>'Over-ear','Bluetooth'=>'5.2','ANC'=>'AI Adaptive','Pin'=>'30 giờ','Sạc nhanh'=>'3 phút = 3 giờ','Codec'=>'LDAC, aptX','Phong cách'=>'Fold'],
 'desc'=>'Sony WH-1000XM5 - Tai nghe chống ồn hàng đầu thế giới với 8 mic, chip QN2e và LDAC Hi-Res Audio. Thiết kế fold gọn tiện mang theo.'],

['id'=>21,'name'=>'Apple AirPods Pro 2nd Gen USB-C','price'=>5990000,'old'=>6990000,'cat'=>'tai-nghe','brand'=>'Apple','rate'=>4.8,'rv'=>789,'badge'=>'SALE','feat'=>true,'flash'=>true,
 'img'=>'https://placehold.co/320x320/f5f5f7/1a1a1a?text=AirPods+Pro+2',
 'specs'=>['Loại'=>'In-ear True Wireless','Bluetooth'=>'5.3','ANC'=>'Adaptive','Pin'=>'6h (30h+hộp)','Chip'=>'Apple H2','Chống nước'=>'IPX4','Cổng sạc'=>'USB-C'],
 'desc'=>'AirPods Pro 2 USB-C - Chip H2 mới với ANC thích ứng, Transparency Mode nâng cao và Personalized Spatial Audio chính xác hơn.'],

['id'=>22,'name'=>'Samsung Galaxy Buds3 Pro','price'=>4490000,'old'=>5490000,'cat'=>'tai-nghe','brand'=>'Samsung','rate'=>4.6,'rv'=>432,'badge'=>'MỚI','feat'=>false,'flash'=>false,
 'img'=>'https://placehold.co/320x320/1428A0/ffffff?text=Galaxy+Buds3+Pro',
 'specs'=>['Loại'=>'In-ear True Wireless','Bluetooth'=>'5.4','ANC'=>'Intelligent ANC','Pin'=>'6h (30h+hộp)','Driver'=>'2-way coaxial','Sạc'=>'USB-C + Wireless','Chống nước'=>'IPX7'],
 'desc'=>'Samsung Galaxy Buds3 Pro - Thiết kế cánh gió mới, âm thanh 2-way coaxial với woofer và tweeter riêng biệt, ANC thích ứng thông minh.'],

/* ── Máy tính bảng ───────────────────────────────── */
['id'=>23,'name'=>'iPad Pro 13" M4 256GB WiFi + 5G','price'=>39990000,'old'=>44990000,'cat'=>'may-tinh-bang','brand'=>'Apple','rate'=>4.9,'rv'=>432,'badge'=>'HOT','feat'=>true,'flash'=>true,
 'img'=>'https://placehold.co/320x320/d4d4d4/1a1a1a?text=iPad+Pro+M4+13',
 'specs'=>['Màn hình'=>'13" Ultra Retina XDR OLED','Chip'=>'Apple M4','RAM'=>'8 GB','Bộ nhớ'=>'256 GB','Camera'=>'12 MP + 12 MP TrueDepth','Kết nối'=>'WiFi 6E, 5G, BT 5.3','Bút'=>'Apple Pencil Pro'],
 'desc'=>'iPad Pro M4 13" - Màn hình OLED tandem đầu tiên trên iPad, mỏng nhất từ trước đến nay (5.1mm) và mạnh hơn với chip M4.'],

['id'=>24,'name'=>'Samsung Galaxy Tab S9 Ultra 256GB','price'=>24990000,'old'=>28990000,'cat'=>'may-tinh-bang','brand'=>'Samsung','rate'=>4.8,'rv'=>267,'badge'=>'MỚI','feat'=>false,'flash'=>false,
 'img'=>'https://placehold.co/320x320/1a1a2e/ffffff?text=Tab+S9+Ultra',
 'specs'=>['Màn hình'=>'14.6" Dynamic AMOLED 2X 120Hz','Chip'=>'Snapdragon 8 Gen 2','RAM'=>'12 GB','Bộ nhớ'=>'256 GB','Camera'=>'13MP+8MP','S Pen'=>'Tích hợp','OS'=>'Android 13'],
 'desc'=>'Samsung Galaxy Tab S9 Ultra - Tablet cao cấp với màn hình siêu lớn 14.6" AMOLED, S Pen tích hợp và DeX Mode năng suất cao.'],

/* ── Máy ảnh ─────────────────────────────────────── */
['id'=>25,'name'=>'Sony Alpha A7 IV Body Only','price'=>52990000,'old'=>59000000,'cat'=>'may-anh','brand'=>'Sony','rate'=>4.9,'rv'=>234,'badge'=>'HOT','feat'=>true,'flash'=>false,
 'img'=>'https://placehold.co/320x320/2d2d2d/ffffff?text=Sony+A7+IV',
 'specs'=>['Cảm biến'=>'Full-Frame BSI-CMOS 33MP','Phase AF'=>'759 điểm','Tốc màn'=>'1/8000s','Video'=>'4K 60fps XAVC HS','IBIS'=>'5.5 stops','Pin'=>'NP-FZ100 ~610 ảnh','Màn hình'=>'3" tilting LCD'],
 'desc'=>'Sony A7 IV - Máy ảnh full-frame hybrid giá trị nhất với 33MP, AF thực thể AI và quay 4K 60fps 10-bit S-Cinetone chuyên nghiệp.'],

['id'=>26,'name'=>'Canon EOS R50 Kit 18-45mm','price'=>19990000,'old'=>23990000,'cat'=>'may-anh','brand'=>'Canon','rate'=>4.7,'rv'=>178,'badge'=>'SALE','feat'=>false,'flash'=>true,
 'img'=>'https://placehold.co/320x320/1a0000/ffffff?text=Canon+EOS+R50',
 'specs'=>['Cảm biến'=>'APS-C CMOS 24.2MP','Chip'=>'DIGIC X','AF'=>'Dual Pixel II','Video'=>'4K 30fps','Màn hình'=>'Flip touch 3"','Kết nối'=>'WiFi, Bluetooth','Trọng lượng'=>'375g'],
 'desc'=>'Canon EOS R50 - Mirrorless nhỏ gọn lý tưởng cho content creator, với Content Creator Kit và AF theo dõi chủ thể AI xuất sắc.'],

/* ── Đồng hồ ─────────────────────────────────────── */
['id'=>27,'name'=>'Apple Watch Series 9 GPS 45mm','price'=>10990000,'old'=>12990000,'cat'=>'dong-ho','brand'=>'Apple','rate'=>4.8,'rv'=>678,'badge'=>'HOT','feat'=>true,'flash'=>true,
 'img'=>'https://placehold.co/320x320/1a1a1a/ffffff?text=Apple+Watch+S9',
 'specs'=>['Kích thước'=>'45mm','Màn hình'=>'Always-On Retina LTPO3','Chip'=>'S9 SiP','Sức khỏe'=>'ECG, SpO2, Nhiệt độ','GPS'=>'L1 và L5','Chống nước'=>'50m WR','Pin'=>'18 giờ'],
 'desc'=>'Apple Watch Series 9 - Chip S9 mạnh gấp đôi S8, cử chỉ Double Tap tiện lợi không cần dùng tay và màn hình sáng gấp 2 lần.'],

['id'=>28,'name'=>'Samsung Galaxy Watch 6 Classic 47mm','price'=>8990000,'old'=>10990000,'cat'=>'dong-ho','brand'=>'Samsung','rate'=>4.7,'rv'=>345,'badge'=>'SALE','feat'=>false,'flash'=>false,
 'img'=>'https://placehold.co/320x320/222222/ffffff?text=Galaxy+Watch+6+Classic',
 'specs'=>['Kích thước'=>'47mm','Màn hình'=>'Super AMOLED 1.5"','Chip'=>'Exynos W930','Sức khỏe'=>'ECG, BIA phân tích cơ thể','Vòng quay'=>'Rotating Bezel','Chống nước'=>'5ATM+IP68','Pin'=>'44 giờ'],
 'desc'=>'Samsung Galaxy Watch 6 Classic - Vòng viền xoay vật lý biểu tượng trở lại, theo dõi sức khỏe toàn diện với BioActive Sensor.'],
];

/* ─── Runtime data extension (admin) ───────────────── */
if (!is_dir(DATA_DIR)) @mkdir(DATA_DIR, 0777, true);
if (!file_exists(CUSTOM_PRODUCTS_FILE)) @file_put_contents(CUSTOM_PRODUCTS_FILE, json_encode([], JSON_UNESCAPED_UNICODE));
if (!file_exists(PRODUCT_IMAGE_MAP_FILE)) @file_put_contents(PRODUCT_IMAGE_MAP_FILE, json_encode(new stdClass(), JSON_UNESCAPED_UNICODE));

$custom_products_raw = @file_get_contents(CUSTOM_PRODUCTS_FILE);
$custom_products = json_decode((string)$custom_products_raw, true);
if (is_array($custom_products)) {
    foreach ($custom_products as $cp) {
        if (!is_array($cp)) continue;
        if (!isset($cp['id'])) continue;
        $all_products[] = $cp;
        if (!in_array($cp['brand'], $brands, true)) $brands[] = $cp['brand'];
    }
}

$img_map_raw = @file_get_contents(PRODUCT_IMAGE_MAP_FILE);
$img_map = json_decode((string)$img_map_raw, true);
if (!is_array($img_map)) $img_map = [];

foreach($all_products as &$prod){
    $pid = (string)$prod['id'];
    if (!isset($prod['stock'])) $prod['stock'] = 20;
    if (!empty($img_map[$pid])) {
        $prod['img'] = $img_map[$pid];
    } elseif (strpos((string)$prod['img'], 'placehold.co') !== false) {
        $prod['img'] = auto_image_for_product($prod);
    }
}
unset($prod);
?>
