<!-- ================= VANILLA CSS MOBILE BOTTOM FLOATING DOCK ================= -->
<?php $currentPage = $activePage ?? 'home'; ?>
<div class="mobile-bottom-dock" id="bottom-dock">
  
  <a href="<?= url('/') ?>" class="bottom-dock-btn <?= $currentPage === 'home' ? 'active' : '' ?>" id="bnav-home">
    <i class="fa-solid fa-utensils"></i>
    <span>Menu Stand</span>
  </a>

  <a href="<?= url('/#vouchers-quick-list') ?>" class="bottom-dock-btn" id="bnav-promo">
    <i class="fa-solid fa-ticket"></i>
    <span>Promo</span>
  </a>

  <a href="<?= url('favorit') ?>" class="bottom-dock-btn position-relative <?= $currentPage === 'favorit' ? 'active' : '' ?>" id="bnav-wishlist">
    <i class="fa-solid fa-heart <?= $currentPage === 'favorit' ? 'text-white' : 'text-danger' ?>"></i>
    <span>Favorit</span>
    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="bnav-wishlist-badge" style="display: none; font-size: 9px;">0</span>
  </a>

  <button type="button" class="bottom-dock-btn position-relative" id="bnav-cart" data-ui-toggle="offcanvas" data-ui-target="#cart-drawer">
    <i class="fa-solid fa-cart-shopping text-primary"></i>
    <span>Keranjang</span>
    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary" id="bnav-cart-badge" style="font-size: 9px;">0</span>
  </button>

</div>
