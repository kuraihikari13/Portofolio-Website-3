<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Dashboard</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="assets/vendors/iconfonts/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/vendors/iconfonts/ionicons/dist/css/ionicons.css">
    <link rel="stylesheet" href="assets/vendors/iconfonts/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.addons.css">
        <link rel="icon" href="assets/mdbs/img/mdb-favicon.ico" type="image/x-icon" />
      <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.11.2/css/all.css">
      <!-- MDBootstrap Datatables  -->
      <link href="assets/mdbs/css/addons/datatables.min.css" rel="stylesheet">
        <link rel="stylesheet" href="assets/mdbs/mdb.min.css">
    
    <!-- plugin css for this page -->
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <link rel="stylesheet" href="assets/css/shared/style.css">
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="assets/css/demo_1/style.css">
    <!-- End Layout styles -->
    <link rel="shortcut icon" href="assets/images/favicon.ico" />
  </head>
  <body>
    <div class="container-scroller">
      <!-- partial:partials/_navbar.html -->
      <nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
        <div class="text-center navbar-brand-wrapper d-flex align-items-top justify-content-center">
          <a class="navbar-brand brand-logo" href="index.html">
            <img src="assets/images/logo.svg" alt="logo" /> </a>
          <a class="navbar-brand brand-logo-mini" href="index.html">
            <img src="assets/images/logo-mini.svg" alt="logo" /> </a>
        </div>
        <div class="navbar-menu-wrapper d-flex align-items-center">
          <ul class="navbar-nav">
          </ul>
            
            <!-- FORM SEARCH-->
          <form class="search-form " action="#">
            <div class="form-group">
              <input type="search" class="form-control" placeholder="Search Here">
            </div>
          </form>
            
            <!-- MAIL and NOTFICATION-->
          <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
              <a class="nav-link count-indicator" id="messageDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                <i class="mdi mdi-bell-outline"></i>
                <span class="count">7</span>
              </a>
  
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link count-indicator" id="notificationDropdown" href="#" data-toggle="dropdown">
                <i class="mdi mdi-email-outline"></i>
                <span class="count bg-success">3</span>
              </a>
           
            </li>
              
              
            <li class="nav-item dropdown d-none d-xl-inline-block user-dropdown">
              <a class="nav-link dropdown-toggle" id="UserDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                <img class="img-xs rounded-circle" src="assets/images/faces/face8.jpg" alt="Profile image"> </a>
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
                <div class="dropdown-header text-center">
                  <img class="img-md rounded-circle" src="assets/images/faces/face8.jpg" alt="Profile image">
                  <p class="mb-1 mt-3 font-weight-semibold">ADMIN</p>
                  <p class="font-weight-light text-muted mb-0">admin@gmail.com</p>
                </div>
                <a class="dropdown-item">My Profile <span class="badge badge-pill badge-danger">1</span><i class="dropdown-item-icon ti-dashboard"></i></a>
                <a class="dropdown-item">Messages<i class="dropdown-item-icon ti-comment-alt"></i></a>
                <a class="dropdown-item">Activity<i class="dropdown-item-icon ti-location-arrow"></i></a>
                <a class="dropdown-item">FAQ<i class="dropdown-item-icon ti-help-alt"></i></a>
                <a class="dropdown-item">Sign Out<i class="dropdown-item-icon ti-power-off"></i></a>
              </div>
            </li>
          </ul>
          <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="mdi mdi-menu"></span>
          </button>
        </div>
      </nav>
      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial:partials/_sidebar.html -->
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
          <ul class="nav">
            <li class="nav-item nav-profile">
              <a href="#" class="nav-link">
                <div class="profile-image">
                  <img class="img-xs rounded-circle" src="assets/images/faces/face8.jpg" alt="profile image">
                  <div class="dot-indicator bg-success"></div>
                </div>
                <div class="text-wrapper">
                  <p class="profile-name">ADMIN</p>
                  <p class="designation">ADMIN</p>
                </div>
              </a>
            </li>
            <li class="nav-item nav-category">Main Menu</li>
            <li class="nav-item">
              <a class="nav-link" href="index.html">
                <i class="menu-icon typcn typcn-document-text"></i>
                <span class="menu-title">Dashboard</span>
              </a>
            </li> <li class="nav-item">
              <a class="nav-link" href="daftar_barang.html">
                <i class="menu-icon typcn typcn-document-text"></i>
                <span class="menu-title">Daftar Item</span>
              </a>
            </li> <li class="nav-item">
              <a class="nav-link" href="daftar_user.html">
                <i class="menu-icon typcn typcn-document-text"></i>
                <span class="menu-title">Daftar User</span>
              </a>
            </li> <li class="nav-item">
              <a class="nav-link" href="daftar_pembelian.html">
                <i class="menu-icon typcn typcn-document-text"></i>
                <span class="menu-title">Daftar Pembelian</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="index.html">
                <i class="menu-icon typcn typcn-document-text"></i>
                <span class="menu-title">Logout</span>
              </a>
            </li>
            
            
            
           
           
        
          </ul>
        </nav>
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <!-- Page Title Header Starts-->
            <div class="row page-title-header">
              <div class="col-12">
                <div class="page-header">
                  <h4 class="page-title">Detail User</h4>
       
                </div>
              </div>
              <div class="col-md-12">
                <div class="page-header-toolbar">
        

                    
              
                 
                </div>
              </div>
            </div>
              
                      <div class="row">
              <div class="col-md-12 grid-margin">
                <div class="card">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-lg-3 col-md-6">
                        <div class="d-flex">
                          <div class="wrapper">
                                <h5 class="mb-0 font-weight-medium text-primary">USER ID</h5>
                            <h3 class="mb-0 font-weight-semibold">NAMA USER</h3>
                          
                            <p class="mb-0 text-muted">EMAIL@blbla</p>
                          </div>
                          <div class="wrapper my-auto ml-auto ml-lg-4">
                            
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-6 mt-md-0 mt-4">
                        <div class="d-flex">
                          <div class="wrapper">
                              <h5 class="mb-0 font-weight-medium text-primary">Total Transaksi</h5>
                            <h3 class="mb-0 font-weight-semibold">15,236</h3>
                            <p class="mb-0 text-muted">+138.97(+0.54%)</p>
                          </div>
                          <div class="wrapper my-auto ml-auto ml-lg-4">
                      
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-6 mt-md-0 mt-4">
                        <div class="d-flex">
                          <div class="wrapper">
                            <h5 class="mb-0 font-weight-medium text-primary">Total Barang Dibeli</h5>
                            <h3 class="mb-0 font-weight-semibold">7,688</h3>
                            <p class="mb-0 text-muted">+57.62(+0.76%)</p>
                          </div>
                          <div class="wrapper my-auto ml-auto ml-lg-4">
                         
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-6 mt-md-0 mt-4">
                        <div class="d-flex">
                          <div class="wrapper">
                            <h5 class="mb-0 font-weight-medium text-primary">Total Spend</h5>
                            <h3 class="mb-0 font-weight-semibold">1,553</h3>
                            <p class="mb-0 text-muted">+138.97(+0.54%)</p>
                          </div>
                          <div class="wrapper my-auto ml-auto ml-lg-4">
                          
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
              
            <!-- Page Title Header Ends-->
         
                    <div class="card ">
                      <div class="card-body">
                        <div class="d-flex justify-content-between">
                          <h4 class="card-title mb-0">NAMA USER</h4>
                        
                        </div>
                        <p>Email@blabla </p>
                        <p></p>
                        <div class="table-responsive">
                          <table id="dtBasicExample" class="table table-striped table-bordered dt-responsive nowrap">
                            <thead class="text-center">
                             <tr>
                                <th>ID Item</th>
                                <th>Item</th>
                                <th>Jenis</th>
                                <th>Jumlah</th>
                                <th>Harga</th>
                                <th>Tanggal Pembelian</th>
                              </tr>
                            </thead>
                            <tbody class="text-center">
                              <tr>
                                <td>INV-87239</td>
                                <td><div class="m-2"><img src="assets/images/product_images/ball.jpeg"/></div><p><small class="font-weight-medium">NAMA BARANG</small></p></td>
                                <td>JENIS</td>
                                <td>1</td>
                                <td>Rp.500.000</td>
                                <td>tanggal</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                           
                   
                           
                  </div>
              
                  </div>  
           
            
            </div>
     
                
                
             
                </div>
   
        
            
            
            
          <!-- content-wrapper ends -->
          <!-- partial:partials/_footer.html -->
          <footer class="footer">
            <div class="container-fluid clearfix">
             
            </div>
          </footer>
          <!-- partial -->
  
      <!-- page-body-wrapper ends -->
  
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="assets/vendors/js/vendor.bundle.base.js"></script>
    <script src="assets/vendors/js/vendor.bundle.addons.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page-->
    <!-- End plugin js for this page-->
    <!-- inject:js -->
    <script src="assets/js/shared/off-canvas.js"></script>
    <script src="assets/js/shared/misc.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page-->
    <script src="assets/js/demo_1/dashboard.js"></script>
    <script type="text/javascript" src="assets/mdbs/js/addons/datatables.min.js"></script>
      <script> $(document).ready(function () {
              $('#dtBasicExample').DataTable();
              $('.dataTables_length').addClass('bs-select');
            });

        </script> 
      
    <script src="assets/js/shared/jquery.cookie.js" type="text/javascript"></script>
  </body>
</html>