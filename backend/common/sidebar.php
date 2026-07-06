      <?php
function activeMenu($page){
    return (strpos($_SERVER['PHP_SELF'], $page) !== false) ? 'active' : '';
}
?>
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
          <!--begin::Sidebar Brand-->
          <div class="sidebar-brand">
              <!--begin::Brand Link-->
              <a href="<?= BACKEND_BASE_URL; ?>dashboard.php" class="brand-link">
                  <!--begin::Brand Image-->
                  <img src="<?= BACKEND_BASE_URL; ?>assets/images/bms.jpeg" alt="AdminLTE Logo"
                      class="brand-image opacity-75 shadow" />
                  <!--end::Brand Image-->
                  <!--begin::Brand Text-->
                  <span class="brand-text fw-light">E Commerce Site</span>
                  <!--end::Brand Text-->
              </a>
              <!--end::Brand Link-->
          </div>
          <!--end::Sidebar Brand-->
          <!--begin::Sidebar Wrapper-->
          <div class="sidebar-wrapper">
              <nav class="mt-2">
                  <!--begin::Sidebar Menu-->
                  <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu"
                      data-accordion="false">
                      <li class="nav-item ">
                          <!-- <a href="<?= BACKEND_BASE_URL; ?>dashboard.php" class="nav-link active"> -->
                          <a href="<?= BACKEND_BASE_URL; ?>dashboard.php"
                              class="nav-link <?= activeMenu('dashboard.php'); ?>">
                              <i class="nav-icon bi bi-speedometer"></i>
                              <p>
                                  Dashboard
                              </p>
                          </a>
                      </li>
                  </ul>
                  <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu"
                      data-accordion="false">

                      <!-- Master Dropdown -->
                      <!-- <li class="nav-item has-treeview"> -->
                      <li class="nav-item menu-open">

                          <a href="#" class="nav-link active">
                              <i class="nav-arrow bi bi-chevron-right"></i>
                              <i class="nav-icon bi bi-ui-checks-grid"></i>

                              <p>Masters</p>
                          </a>

                          <!-- Dropdown Items -->
                          <ul class="nav nav-treeview">

                              <li class="nav-item">
                                  <!-- <a href="<?= BACKEND_BASE_URL; ?>category/index.php" class="nav-link"> -->
                                  <a href="<?= BACKEND_BASE_URL; ?>category/index.php"
                                      class="nav-link <?= activeMenu('category'); ?>">
                                      <i class="bi bi-circle"></i>
                                      <p>Category</p>
                                  </a>
                              </li>

                              <li class="nav-item">
                                  <a href="<?= BACKEND_BASE_URL; ?>brand/index.php"
                                      class="nav-link <?= activeMenu('brand');?>">
                                      <i class="bi bi-circle"></i>
                                      <p>Brand</p>
                                  </a>
                              </li>

                          </ul>

                      </li>

                  </ul>
                  <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu"
                      data-accordion="false">
                      <li class="nav-item ">
                          <a href="<?= BACKEND_BASE_URL; ?>products/index.php"
                              class="nav-link <?= activeMenu('products'); ?>">
                              <i class="nav-icon bi bi-box-seam"></i>
                              <p>
                                  Products
                              </p>
                          </a>
                      </li>
                  </ul>

                  <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu"
                      data-accordion="false">

                      <!-- Master Dropdown -->
                      <!-- <li class="nav-item has-treeview"> -->
                      <li class="nav-item menu-open">

                          <a href="#" class="nav-link active">
                              <i class="nav-arrow bi bi-chevron-right"></i>
                              <i class="bi bi-exclamation-triangle"></i>

                              <p>Report</p>
                          </a>

                          <!-- Dropdown Items -->
                          <ul class="nav nav-treeview">

                              <li class="nav-item">
                                  <a href="<?= BACKEND_BASE_URL; ?>users/index.php"
                                      class="nav-link <?= activeMenu('users'); ?>">
                                      <i class="bi bi-circle"></i>
                                      <p>Users</p>
                                  </a>
                              </li>

                              <li class="nav-item">
                                  <a href="<?= BACKEND_BASE_URL; ?>/orders.php"
                                      class="nav-link <?= activeMenu('orders'); ?>">
                                      <i class="bi bi-circle"></i>
                                      <p>Orders</p>
                                  </a>
                                  <a href="<?= BACKEND_BASE_URL; ?>/contact_messages.php"
                                      class="nav-link <?= activeMenu('contact_messages'); ?>">
                                      <i class="bi bi-circle"></i>
                                      <p>Contact Messages</p>
                                  </a>
                              </li>


                          </ul>
                      <li class="nav-item">
                          <a href="<?= BACKEND_BASE_URL; ?>blog/index.php" class="nav-link <?= activeMenu('blog'); ?>">
                              <i class="bi bi-newspaper"></i>
                              <p>Blogs</p>
                          </a>
                      </li>

                      </li>

                  </ul>

                  <!--end::Sidebar Menu-->
              </nav>
          </div>
          <!--end::Sidebar Wrapper-->
      </aside>