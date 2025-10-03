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

            </div>

              
            <!-- Page Title Header Ends-->
         
                    <div class="card">
                      <div class="card-body">
                        <div class="d-flex justify-content-between">
                          <h4 class="card-title mb-0">Daftar Pembayaran Melalui Transfer</h4><br>
                        
                        </div>
                        <div class="table-responsive">
                          <table id="dtBasicExample" class="table table-striped table-bordered dt-responsive nowrap">
                            <thead class="text-center">
                              <tr>
                                <th>Pembeli</th>
                                <th>Total Belanja</th>
                                <th>Pengiriman</th>
                                <th>Media Transfer</th>
                                <th>Bukti Pembayaran</th>
                                <th>Konfirmasi</th>
                                <th>Hapus</th>
                              </tr>
                            </thead>
                            <tbody class="text-center">
                             <?php
								
								include "connect.php";
								
								$file1 = "../../eshop/user_cred.json";
								$usercred1 = file_get_contents($file1);
								$userdata1 = json_decode($usercred1, true);
								
								$file2 = "../../eshop/buy_cred.json";
								$usercred2 = file_get_contents($file2);
								$userdata2 = json_decode($usercred2, true);
								
								$type_chk = mysqli_query($con, "SELECT * FROM transfer");
								
								foreach($userdata2 as $row2){
								
								foreach($userdata1 as $row1){
									if($row2['user_id'] == $row1['user_id']){
									$user_id = $row1['user_id'];
									$type_id = $row1['transfer'];
									$type_chk = mysqli_query($con, "SELECT * FROM transfer WHERE transfer_id = '$type_id'");
									$type = ''; $total = 0;
									$images = ''; $delivery = 0;
									
									$images = $row2['images'];
										
									if($row1['delivery'] == 'Reguler'){
										$delivery = 15000;
									} else if($row1['delivery'] == 'Express'){
										$delivery = 25000;
									}
						

									while($chk = $type_chk->fetch_array()){
										$type = $chk['name'];
									}
									
									$cart_chk = mysqli_query($con, "SELECT * FROM cart WHERE user_id = '$user_id'");
									while($cart = $cart_chk->fetch_array()){
										$price_chk = mysqli_query($con, "SELECT * FROM product_details WHERE product_id = '".$cart['product_id']."'");
										while($price = $price_chk->fetch_array()){
											$total += $cart['quantity'] * $price['price'];
										}
									}
									
							?>
                              <tr>
                                <td><?php echo $row1['name']; ?><p><small class="font-weight-medium"><?php echo $row1['email']; ?></small></p></td>
                                <td><?php echo rupiah($total); ?></td>
                                <td><?php echo $row1['delivery']; ?><p><small class="font-weight-medium"><?php echo rupiah($delivery); ?></small></p></td>
                                <td><?php echo $type; ?></td>
                                <td><div class="m-2"><a target="_blank" href="<?php echo "img_transfer/".$images; ?>"><img src="<?php echo "img_transfer/".$images; ?>"/></a></div></td>
                                <td><a class='btn btn-icons btn-inverse-success' data-toggle='modal' href='#cartconfirm<?php echo $user_id; ?>'>
                                <i class='mdi mdi-check'></i>
                                    </a>
                                </td> <td><a class='btn btn-icons btn-inverse-danger' data-toggle='modal' href='#cartdelete<?php echo $user_id; ?>'>
                                <i class='mdi mdi-delete'></i>
                                    </a>
                                  </td>
                                
                              </tr>
                              <?php include "cart_confirm.php"; ?>
                              <?php include "delete_cart.php"; ?>
                              <?php } } } ?>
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