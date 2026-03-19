<?php
$page_title = 'Đăng nhập / Đăng ký – TechZone';
require_once __DIR__.'/config.php';

// Handle login
$login_error = '';
$register_error = '';
$register_success = false;

if($_SERVER['REQUEST_METHOD']==='POST'){
    if(isset($_POST['login_submit'])){
        $email     = trim($_POST['login_email']   ?? '');
        $password  = trim($_POST['login_password'] ?? '');

        // Demo: accept any non-empty credentials (replace with DB check in production)
        if($email && $password){
            if(filter_var($email, FILTER_VALIDATE_EMAIL)){
                $_SESSION['user'] = [
                    'name'  => explode('@', $email)[0],
                    'email' => $email,
                    'phone' => '0901 234 567',
                ];
                header('Location: index.php');
                exit;
            } else {
                $login_error = 'Email không hợp lệ.';
            }
        } else {
            $login_error = 'Vui lòng nhập đầy đủ email và mật khẩu.';
        }
    }

    if(isset($_POST['register_submit'])){
        $r_name     = trim($_POST['reg_name']      ?? '');
        $r_email    = trim($_POST['reg_email']     ?? '');
        $r_phone    = trim($_POST['reg_phone']     ?? '');
        $r_password = trim($_POST['reg_password']  ?? '');
        $r_confirm  = trim($_POST['reg_confirm']   ?? '');

        if(!$r_name || !$r_email || !$r_phone || !$r_password){
            $register_error = 'Vui lòng điền đầy đủ thông tin.';
        } elseif(!filter_var($r_email, FILTER_VALIDATE_EMAIL)){
            $register_error = 'Địa chỉ email không hợp lệ.';
        } elseif(strlen($r_password) < 6){
            $register_error = 'Mật khẩu phải có ít nhất 6 ký tự.';
        } elseif($r_password !== $r_confirm){
            $register_error = 'Mật khẩu xác nhận không khớp.';
        } else {
            // In production: save to DB with password_hash()
            $_SESSION['user'] = ['name'=>$r_name,'email'=>$r_email,'phone'=>$r_phone];
            $register_success = true;
            header('Location: index.php');
            exit;
        }
    }
}

// Logout
if(isset($_GET['logout'])){
    $_SESSION['user'] = null;
    session_destroy();
    header('Location: index.php');
    exit;
}

require_once __DIR__.'/header.php';

// Active tab
$active_tab = isset($_POST['register_submit']) || !empty($register_error) ? 'register' : 'login';
?>

<!-- ══ AUTH PAGE ══════════════════════════════════════════ -->
<div class="auth-page">
  <div class="auth-box">

    <!-- Header -->
    <div class="auth-header">
      <div class="logo-auth">
        <i class="fa-solid fa-bolt"></i> TechZone
      </div>
      <p>Siêu thị điện máy & công nghệ hàng đầu</p>
    </div>

    <!-- Tabs -->
    <div class="auth-tabs">
      <div class="auth-tab <?=$active_tab==='login'?'active':''?>" data-form="form-login">
        <i class="fa-solid fa-right-to-bracket"></i> Đăng nhập
      </div>
      <div class="auth-tab <?=$active_tab==='register'?'active':''?>" data-form="form-register">
        <i class="fa-solid fa-user-plus"></i> Đăng ký
      </div>
    </div>

    <!-- ── LOGIN FORM ────────────────────────────────── -->
    <form method="POST" class="auth-form <?=$active_tab==='login'?'active':''?>" id="form-login">
      <?php if($login_error): ?>
      <div style="background:#fee2e2;color:var(--red);border-radius:8px;padding:10px 14px;font-size:.88rem;margin-bottom:14px;display:flex;gap:8px">
        <i class="fa-solid fa-circle-exclamation"></i> <?=htmlspecialchars($login_error)?>
      </div>
      <?php endif; ?>

      <div class="form-group">
        <label>Email</label>
        <input type="email" name="login_email" placeholder="email@example.com" autocomplete="email" required
               value="<?=htmlspecialchars($_POST['login_email']??'')?>">
      </div>
      <div class="form-group" style="position:relative">
        <label>Mật khẩu</label>
        <input type="password" name="login_password" id="pwd-login" placeholder="Nhập mật khẩu" autocomplete="current-password" required>
        <button type="button" onclick="togglePwd('pwd-login',this)"
                style="position:absolute;right:12px;bottom:11px;color:var(--text-muted);font-size:.9rem">
          <i class="fa-regular fa-eye"></i>
        </button>
      </div>
      <a href="#" class="forgot-link">Quên mật khẩu?</a>

      <button type="submit" name="login_submit" class="auth-submit">
        <i class="fa-solid fa-right-to-bracket"></i> Đăng nhập
      </button>

      <div class="auth-divider">hoặc đăng nhập bằng</div>

      <button type="button" class="social-btn" onclick="showToast('Tính năng đang phát triển 🚀')">
        <svg width="18" height="18" viewBox="0 0 48 48"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>
        Đăng nhập với Google
      </button>
      <button type="button" class="social-btn" onclick="showToast('Tính năng đang phát triển 🚀')">
        <i class="fa-brands fa-facebook" style="color:#1877f2;font-size:1.1rem"></i>
        Đăng nhập với Facebook
      </button>
    </form>

    <!-- ── REGISTER FORM ─────────────────────────────── -->
    <form method="POST" class="auth-form <?=$active_tab==='register'?'active':''?>" id="form-register">
      <?php if($register_error): ?>
      <div style="background:#fee2e2;color:var(--red);border-radius:8px;padding:10px 14px;font-size:.88rem;margin-bottom:14px;display:flex;gap:8px">
        <i class="fa-solid fa-circle-exclamation"></i> <?=htmlspecialchars($register_error)?>
      </div>
      <?php endif; ?>

      <div class="form-group">
        <label>Họ và tên <span style="color:var(--red)">*</span></label>
        <input type="text" name="reg_name" placeholder="Nguyễn Văn A" required
               value="<?=htmlspecialchars($_POST['reg_name']??'')?>">
      </div>
      <div class="form-group">
        <label>Email <span style="color:var(--red)">*</span></label>
        <input type="email" name="reg_email" placeholder="email@example.com" required
               value="<?=htmlspecialchars($_POST['reg_email']??'')?>">
      </div>
      <div class="form-group">
        <label>Số điện thoại <span style="color:var(--red)">*</span></label>
        <input type="tel" name="reg_phone" placeholder="0901 234 567" required pattern="[0-9]{10,11}"
               value="<?=htmlspecialchars($_POST['reg_phone']??'')?>">
      </div>
      <div class="form-group" style="position:relative">
        <label>Mật khẩu <span style="color:var(--red)">*</span></label>
        <input type="password" name="reg_password" id="pwd-reg" placeholder="Tối thiểu 6 ký tự" required autocomplete="new-password">
        <button type="button" onclick="togglePwd('pwd-reg',this)"
                style="position:absolute;right:12px;bottom:11px;color:var(--text-muted);font-size:.9rem">
          <i class="fa-regular fa-eye"></i>
        </button>
      </div>
      <div class="form-group">
        <label>Xác nhận mật khẩu <span style="color:var(--red)">*</span></label>
        <input type="password" name="reg_confirm" placeholder="Nhập lại mật khẩu" required autocomplete="new-password">
      </div>
      <div style="display:flex;align-items:flex-start;gap:8px;font-size:.83rem;color:var(--text-muted);margin-bottom:4px">
        <input type="checkbox" required style="margin-top:2px;accent-color:var(--primary)">
        <span>Tôi đồng ý với <a href="#" style="color:var(--primary)">Điều khoản dịch vụ</a> và <a href="#" style="color:var(--primary)">Chính sách bảo mật</a> của TechZone.</span>
      </div>
      <button type="submit" name="register_submit" class="auth-submit">
        <i class="fa-solid fa-user-plus"></i> Tạo tài khoản
      </button>
    </form>

    <!-- Benefits -->
    <div style="padding:16px 24px;background:var(--bg);border-top:1px solid var(--border);display:flex;justify-content:center;gap:20px;flex-wrap:wrap">
      <?php foreach(['🎁 Voucher 200K','🚚 Freeship','💎 Tích điểm','🔒 Bảo mật'] as $b): ?>
      <div style="font-size:.75rem;color:var(--text-muted)"><?=htmlspecialchars($b)?></div>
      <?php endforeach; ?>
    </div>

  </div><!-- /auth-box -->
</div><!-- /auth-page -->

<script>
function togglePwd(id, btn){
  const inp = document.getElementById(id);
  const icon = btn.querySelector('i');
  if(inp.type === 'password'){
    inp.type = 'text';
    icon.className = 'fa-regular fa-eye-slash';
  } else {
    inp.type = 'password';
    icon.className = 'fa-regular fa-eye';
  }
}
</script>

<?php require_once __DIR__.'/footer.php'; ?>
