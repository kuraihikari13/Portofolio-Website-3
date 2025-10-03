<?php include "session_check.php"; 

function rupiah($angka){
										$hasil_rupiah = "Rp" . number_format($angka,2,',','.');
										return $hasil_rupiah;
									}

?>

<?php include "head.php"; ?>
 
  <body onload="startTime()">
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
                  <div class="quick-link-wrapper w-100 d-md-flex flex-md-wrap">
                
                    <ul class="quick-links ml-auto">
                     
                    </ul>
                  </div>
                </div>
              </div>
              <div class="col-md-12">
                <div class="page-header-toolbar">
                  <div class="sort-wrapper">
                     
                        <button type="button" class="btn btn-primary toolbar-item mr-3" data-toggle="modal" data-target="#formbarang">Tambah Stok Barang</button>
                          <button type="button" class="btn btn-primary toolbar-item mr-3 "  data-toggle="modal" data-target="#formbarangbaru">Tambah Barang Baru</button>
       
                             
                  </div>
                    
                </div>
              </div>
            </div>

<?php include "form_restock.php"; ?>

<?php include "form_new.php"; ?>
   
              <div class="row">
              <div class="col-md-12 grid-margin">
                <div class="card">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-lg-3 col-md-6">
                        <div class="d-flex">
                          <?php include "clock.php"; ?>
                          <div class="wrapper my-auto ml-auto ml-lg-4">
                            
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-6 mt-md-0 mt-4">
                        <div class="d-flex">
                          <div class="wrapper">
                              <h5 class="mb-0 font-weight-medium text-primary">Transaksi</h5>
                              <?php
								include "connect.php";
					  			
					  			$check = mysqli_query($con, "SELECT * FROM product_sales");
					  
					  			$check_num = mysqli_num_rows($check);
							 ?>
                            <h3 class="mb-0 font-weight-semibold">
                            	<?php echo $check_num; unset($check); unset($check_num); ?>
                            </h3>

                          </div>
                          <div class="wrapper my-auto ml-auto ml-lg-4">
                      
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-6 mt-md-0 mt-4">
                        <div class="d-flex">
                          <div class="wrapper">
                            <h5 class="mb-0 font-weight-medium text-primary">Pendapatan</h5>
                            <?php
							  
							  $check = mysqli_query($con, "SELECT * FROM sales_details");
							  
							  
							  $total = 0;
							  
					  		while($check_num = $check->fetch_array()){
								$check2 = mysqli_query($con, "SELECT * FROM product_details WHERE product_id = '".$check_num['product_id']."'");
								
								while ($check_num2 = $check2->fetch_array()){
								$total += $check_num["quantity"]*$check_num2['price'];
										} }
					  			
							  
							  ?>
                            
                            <h3 class="mb-0 font-weight-semibold"><?php echo rupiah($total); ?></h3>
                            <p class="mb-0 text-muted"></p>
                          </div>
                          <div class="wrapper my-auto ml-auto ml-lg-4">
                         
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-3 col-md-6 mt-md-0 mt-4">
                        <div class="d-flex">
                          <div class="wrapper">
                            <h5 class="mb-0 font-weight-medium text-primary">User</h5>
                            <?php
					  			$check = mysqli_query($con, "SELECT * FROM user_login");
					  
					  			$check_num = mysqli_num_rows($check);
							 ?>
                            <h3 class="mb-0 font-weight-semibold">
                            	<?php echo $check_num; unset($check); unset($check_num); ?>
                            </h3>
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
            
            <div class="row">
              <div class="col-md-12 grid-margin">
                <div class="card">
                  <div class="card-body">
                    <canvas id="mychart" height="100"></canvas>
                    <div class="mr-5" id="mixed-chart-legend"></div>
                  </div>
                </div>
              </div>
            
              
              <div class="col-md-12  grid-margin">
                <div class="row">
                       <div class="col-md-12 grid-margin">
                    <div class="card">
                      <div class="card-body">
                        <div class="d-flex justify-content-between">
                          <h4 class="card-title mb-0">Daftar Item</h4>
                          <a href="daftar_barang.php"><small>Show All</small></a>
                        </div>
                        <div class="table-responsive">
                          <table id="dtBasicExample" class="table table-striped table-bordered table-sm">
                            <thead class="text-center">
                              <tr>
                                <th>Jenis</th>
                                <th>Item</th>
                                <th>Stok</th>
                                <th>Tanggal Stok Terakhir</th>
                                <th>Harga</th>
                              </tr>
                            </thead>
                            <tbody class="text-center">
                             <?php
								include "connect.php";
			  					
			  					$query = mysqli_query($con, "SELECT * FROM product_details");
			  
			  					
			  
			  					while($row = $query->fetch_array())
								{
									$type_id = mysqli_query($con, "SELECT name FROM product_type WHERE type_id = '".$row['type_id']."'");
									$type_name = mysqli_fetch_array($type_id);
									$stock_query = mysqli_query($con, "SELECT * FROM product_stock WHERE product_id = '".$row['product_id']."'");
									$stock = mysqli_fetch_array($stock_query);
							
							?>
                              <tr>
                                <td><?php echo $type_name['name']; ?></td>
                                <td><?php echo $row['name']; ?></td>
                                <td><?php echo $stock['stock']; ?></td>
                                <td><?php echo date('d-m-Y H:i:s', strtotime($stock['update_date'])); ?></td>
                                <td><?php echo rupiah($row['price']); ?></td>
                              </tr>
                              <?php } ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                           
                   
                           
                  </div>
              
                  </div>   </div>
                  
                               
           
            
            </div>
     
                
                
                                 
            
            
          <!-- content-wrapper ends -->
          <!-- partial:partials/_footer.html -->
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
        <script> $(document).ready(function () {
              $('#dtBasicExample2').DataTable();
              $('.dataTables_length').addClass('bs-select');
            });

        </script> 
        <script type="text/javascript">
		
		var rupiah = document.getElementById('rupiah');
		rupiah.addEventListener('keyup', function(e){
			
			rupiah.value = formatRupiah(this.value);
		});
 
		
		function formatRupiah(angka, prefix){
			var number_string = angka.replace(/[^,\d]/g, '').toString(),
			split   		= number_string.split(','),
			sisa     		= split[0].length % 3,
			rupiah     		= split[0].substr(0, sisa),
			ribuan     		= split[0].substr(sisa).match(/\d{3}/gi);
 
			if(ribuan){
				separator = sisa ? '.' : '';
				rupiah += separator + ribuan.join('.');
			}
 
			rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
			return prefix == undefined ? rupiah : (rupiah ? + rupiah : '');
		}
	</script>
        <script>
      
                $(document).ready(function() {
                $('.js-example-basic-single').select2();
             
                      
                });

        </script>
       <?php include "chart_script.php"; ?>
       
    <script src="assets/js/shared/jquery.cookie.js" type="text/javascript"></script>
        <script src="assets/select2/dist/js/select2.min.js"></script>
        <script src="assets/chartjs/Chart.min.js"></script>
  </body>
</html>