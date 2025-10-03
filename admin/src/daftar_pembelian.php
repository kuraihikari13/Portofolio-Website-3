<?php include "session_check.php"; 

function rupiah($angka){
										$hasil_rupiah = "Rp" . number_format($angka,2,',','.');
										return $hasil_rupiah;
									}

?>

<?php include "head.php"; ?>
 
  <body>
    <div class="container-scroller">
      <!-- partial:partials/_navbar.html -->

      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial:partials/_sidebar.html -->
       <?php include "sidebar.php"; ?>
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <!-- Page Title Header Starts-->
            <div class="row page-title-header">
              <div class="col-12">
                <div class="page-header">
                  <h4 class="page-title">Dashboard</h4>
                  
                </div>
              </div>
               <div class="col-md-12">
                <div class="page-header-toolbar">
        

                    
              
                  <div class="sort-wrapper">
        
         
                    <div class="dropdown toolbar-item float-right">
                      <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownexport" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Export</button>
                      <div class="dropdown-menu" aria-labelledby="dropdownexport">
                        <a class="dropdown-item" href="export.php?p=h" target="_blank">Data Harian</a>
                        <a class="dropdown-item" href="export.php?p=m" target="_blank">Data Mingguan</a>
                        <a class="dropdown-item" href="export.php?p=b" target="_blank">Data Bulanan</a>
                      </div>
                    </div>
                             
                  </div>
                    
                </div>
              </div>
            </div>

              
            <!-- Page Title Header Ends-->
         
                    <div class="card">
                      <div class="card-body">
                        <div class="d-flex justify-content-between">
                          <h4 class="card-title mb-0">Daftar Pembelian</h4>
                        
                        </div>
                        <div class="table-responsive">
                          <table id="dtBasicExample" class="table table-striped table-bordered dt-responsive nowrap">
                            <thead class="text-center">
                              <tr>
                                <th>Item</th>
                                <th>Jenis</th>
                                <th>Pembeli</th>
                                <th>Jumlah</th>
                                <th>Harga</th>
                                <th>Tanggal dan Waktu Pembelian</th>
                              </tr>
                            </thead>
                            <tbody class="text-center">
                             <?php
								
								include "connect.php";
								
								$cek1 = mysqli_query($con, "SELECT * FROM product_sales");
								
								while($recek1 = $cek1->fetch_array()){
									$cek2 = mysqli_query($con, "SELECT * FROM sales_details WHERE sales_id = '".$recek1['sales_id']."'");
									$cekuser = mysqli_query($con, "SELECT * FROM user_login WHERE user_id = '".$recek1['user_id']."'");
									while($cekuserr = $cekuser->fetch_array()){
									while($recek2 = $cek2->fetch_array()){
										$cek3 = mysqli_query($con, "SELECT * FROM product_details WHERE product_id = '".$recek2['product_id']."'");
										while($recek3 = $cek3->fetch_array()){
											$cek4 = mysqli_query($con, "SELECT name FROM product_type WHERE type_id = '".$recek3['type_id']."'");
											$recek4 = mysqli_fetch_array($cek4);
											$type = $recek4['name']
												
								
								?>
                              <tr>
                                <td><div class="m-2"><p><small class="font-weight-medium"><?php echo $recek3["name"]; ?></small></p></td>
                                <td><?php echo $type; ?></td>
                                <td><?php echo $cekuserr['name']; ?><p><small class="font-weight-medium"><?php echo $cekuserr['email']; ?></small></td>
                                <td><?php echo $recek2['quantity']; ?></td>
                                <td><?php echo $recek3['price']; ?></td>
                                <td><?php echo date('d-m-Y', strtotime($recek1['buy_date']))." ".date('H:i:s', strtotime($recek1['buy_time'])); ?></td>
                              </tr>
                              <?php } } }  } ?>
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
        </div>
        <!-- main-panel ends -->
      </div>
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