<nav class="sidebar sidebar-offcanvas" id="sidebar">
          <ul class="nav">
            <li class="nav-item nav-profile">
              <a href="#" class="nav-link">
                <div class="text-wrapper">
                  <p class="profile-name"><?php echo $_SESSION["name"] ?></p>
                  <p class="designation"><?php echo $_SESSION["email"] ?></p>
                </div>
              </a>
            </li>
            <li class="nav-item nav-category">Main Menu</li>
            <li class="nav-item">
              <a class="nav-link" href="index.php">
                <i class="menu-icon typcn typcn-document-text"></i>
                <span class="menu-title">Dashboard</span>
              </a>
            </li> <li class="nav-item">
              <a class="nav-link" href="daftar_barang.php">
                <i class="menu-icon typcn typcn-document-text"></i>
                <span class="menu-title">Daftar Item</span>
              </a>
            </li> <li class="nav-item">
              <a class="nav-link" href="daftar_user.php">
                <i class="menu-icon typcn typcn-document-text"></i>
                <span class="menu-title">Daftar User</span>
              </a>
            </li> <li class="nav-item">
              <a class="nav-link" href="daftar_pembelian.php">
                <i class="menu-icon typcn typcn-document-text"></i>
                <span class="menu-title">Daftar Pembelian</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="daftar_konfirmasi.php">
                <i class="menu-icon typcn typcn-document-text"></i>
                <span class="menu-title">Konfirmasi Pembelian</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="logout.php">
                <i class="menu-icon typcn typcn-document-text"></i>
                <span class="menu-title">Logout</span>
              </a>
            </li>
          </ul>
        </nav>