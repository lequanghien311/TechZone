<!-- ══ FOOTER ══════════════════════════════════════════ -->
<footer id="site-footer">
  <div class="container">
    <div class="footer-grid">

      <!-- Brand column -->
      <div class="footer-brand">
        <div class="footer-logo">
          <div class="f-icon"><i class="fa-solid fa-bolt"></i></div>
          <div class="f-name">TechZone</div>
        </div>
        <p class="footer-desc">Siêu thị điện máy & công nghệ hàng đầu Việt Nam. Cam kết chính hãng 100%, giá tốt nhất, giao nhanh toàn quốc.</p>
        <div class="footer-contacts">
          <a href="tel:18001234"><i class="fa-solid fa-phone"></i> Hotline: <strong>1800 1234</strong> (Miễn phí)</a>
          <a href="mailto:hotro@techzone.vn"><i class="fa-solid fa-envelope"></i> hotro@techzone.vn</a>
          <a href="#"><i class="fa-solid fa-location-dot"></i> 123 Giải Phóng, Đống Đa, Hà Nội</a>
          <a href="#"><i class="fa-regular fa-clock"></i> T2 – CN: 8:00 – 22:00</a>
        </div>
      </div>

      <!-- Links 1 -->
      <div class="footer-col">
        <h4>Về TechZone</h4>
        <ul>
          <li><a href="#">Giới thiệu</a></li>
          <li><a href="#">Tuyển dụng</a></li>
          <li><a href="#">Tin tức công nghệ</a></li>
          <li><a href="#">Hệ thống cửa hàng</a></li>
          <li><a href="#">Quan hệ nhà đầu tư</a></li>
          <li><a href="#">Chính sách bảo mật</a></li>
        </ul>
      </div>

      <!-- Links 2 -->
      <div class="footer-col">
        <h4>Hỗ trợ khách hàng</h4>
        <ul>
          <li><a href="#">Tra cứu đơn hàng</a></li>
          <li><a href="#">Chính sách đổi trả</a></li>
          <li><a href="#">Chính sách bảo hành</a></li>
          <li><a href="#">Hướng dẫn mua hàng</a></li>
          <li><a href="#">Phương thức thanh toán</a></li>
          <li><a href="#">Câu hỏi thường gặp</a></li>
        </ul>
      </div>

      <!-- Links 3 -->
      <div class="footer-col">
        <h4>Dịch vụ</h4>
        <ul>
          <li><a href="#">Trả góp 0%</a></li>
          <li><a href="#">Thu cũ đổi mới</a></li>
          <li><a href="#">Dịch vụ sửa chữa</a></li>
          <li><a href="#">Giao hàng & Lắp đặt</a></li>
          <li><a href="#">Bảo hiểm thiết bị</a></li>
          <li><a href="#">Chương trình thành viên</a></li>
        </ul>
      </div>

      <!-- Social + App -->
      <div class="footer-col">
        <h4>Kết nối với chúng tôi</h4>
        <div class="footer-social">
          <a href="#" class="social-icon" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#" class="social-icon" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
          <a href="#" class="social-icon" aria-label="TikTok"><i class="fa-brands fa-tiktok"></i></a>
          <a href="#" class="social-icon" aria-label="Zalo"><i class="fa-solid fa-comment-dots"></i></a>
          <a href="#" class="social-icon" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
        </div>

        <div class="footer-app">
          <p>Tải app TechZone – Ưu đãi độc quyền</p>
          <a href="#" class="app-btn">
            <i class="fa-brands fa-apple"></i>
            <div><div style="font-size:.65rem;opacity:.7">Tải trên</div><div style="font-weight:700">App Store</div></div>
          </a>
          <a href="#" class="app-btn">
            <i class="fa-brands fa-google-play"></i>
            <div><div style="font-size:.65rem;opacity:.7">Tải trên</div><div style="font-weight:700">Google Play</div></div>
          </a>
        </div>
      </div>

    </div><!-- /footer-grid -->

    <!-- Payment methods -->
    <div style="padding:16px 0;border-top:1px solid rgba(255,255,255,.08);display:flex;align-items:center;gap:10px;flex-wrap:wrap">
      <span style="font-size:.82rem;color:rgba(255,255,255,.5);margin-right:4px">Chấp nhận thanh toán:</span>
      <?php
      $payments=[
        ['fa-brands fa-cc-visa','Visa'],
        ['fa-brands fa-cc-mastercard','Mastercard'],
        ['fa-brands fa-cc-jcb','JCB'],
        ['fa-solid fa-mobile-screen-button','MoMo'],
        ['fa-solid fa-building-columns','Internet Banking'],
        ['fa-solid fa-money-bill','Tiền mặt'],
        ['fa-solid fa-hand-holding-dollar','Trả góp'],
      ];
      foreach($payments as [$ico,$lbl]):?>
      <div title="<?=htmlspecialchars($lbl)?>" style="background:rgba(255,255,255,.1);border-radius:6px;padding:6px 10px;display:flex;align-items:center;gap:6px;font-size:.82rem;color:rgba(255,255,255,.7)">
        <i class="<?=$ico?>"></i><?=htmlspecialchars($lbl)?>
      </div>
      <?php endforeach; ?>
    </div>

  </div><!-- /container -->

  <!-- Footer bottom -->
  <div class="footer-bottom">
    <div class="container">
      <div class="footer-bottom-inner">
        <div>&copy; <?= date('Y') ?> TechZone. Giấy phép ĐKKD: 0123456789. MST: 0123456789.</div>
        <div class="certified">
          <span class="cert-badge">DMCA Protected</span>
          <span class="cert-badge">SSL Secured</span>
          <span class="cert-badge">ISO 27001</span>
        </div>
        <div class="footer-bottom-links">
          <a href="#">Điều khoản</a>
          <a href="#">Bảo mật</a>
          <a href="#">Cookie</a>
        </div>
      </div>
    </div>
  </div>
</footer>

<script src="script.js"></script>
</body>
</html>
