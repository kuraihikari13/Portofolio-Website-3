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
        
 <div class="col-md-12">
                <div class="page-header-toolbar">
        

                  
        

                    
              
                  <div class="sort-wrapper">
                     
                     
         

                             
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
                          <h4 class="card-title mb-0">Daftar User</h4>
                        
                        </div>
                        <div class="table-responsive">
                          <table id="dtBasicExample" class="table table-striped table-bordered dt-responsive nowrap">
                            <thead class="text-center">
                              <tr>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Total Pembelian</th>
                                <th>Total Spending</th>
                              </tr>
                            </thead>
                            <tbody class="text-center">
                             <?php
								
								include "connect.php";
								
								$user = mysqli_query($con, "SELECT * FROM user_login");
								
								while($check = $user->fetch_array()){
								
								?>
                              <tr>
                                <td><?php echo $check['name']; ?></td>
                                <td><?php echo $check['email']; ?></td>
                               <?php 
                               	$bq = mysqli_query($con, "SELECT * FROM product_sales WHERE user_id = '".$check['user_id']."'");
									
									$buyq = 0;
									$total = 0;

									while($buy = $bq->fetch_array()){
										$query = mysqli_query($con, "SELECT * FROM sales_details WHERE sales_id = '".$buy['sales_id']."'");
										$buyq += 1;
											
										while($row = $query->fetch_array()){
											$query2 = mysqli_query($con, "SELECT * FROM product_details WHERE product_id = '".$row['product_id']."'");
											while($row2 = $query2->fetch_array()){
												$total += $row["quantity"]*$row2["price"];
											}
										}
									}
												
										
							?>
                                <td><?php echo $buyq; ?></td>
                                <td><?php echo rupiah($total); ?></td>
                              </tr>
                              <?php } ?>
                              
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