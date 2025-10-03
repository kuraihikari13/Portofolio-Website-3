<?php include "session_check.php"; ?>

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
                  <h4 class="page-title">Daftar Item</h4>
                  
                </div>
              </div>
              <div class="col-md-12">
                <div class="page-header-toolbar">
                  <div class="sort-wrapper">             
                  </div>
                </div>
              </div>
            </div>
        
                      
                <!-- FORM -->
 <?php include "form_new.php"; ?>
            
                <!-- FORM -->
<?php include "form_type.php" ?>

<?php include "form_delete.php" ?>

            <!-- Page Title Header Ends-->
         
                    <div class="card ">
                      <div class="card-body">
                        <div class="d-flex justify-content-between">
                          <h4 class="card-title mb-0">Daftar Barang</h4>
                        
                        </div>
                        <p>Keterangan Barang dan Jumlah Stok</p>
                         <div class="sort-wrapper">
                     
                        <button type="button" class="btn btn-primary toolbar-item mr-3 p-3" data-toggle="modal" data-target="#formbarangbaru">Tambah Barang Baru</button>
						
						<button type="button" class="btn btn-primary toolbar-item mr-3 p-3 "  data-toggle="modal" data-target="#formhapuskategori">Hapus Kategori Barang</button>
                 

                          <button type="button" class="btn btn-primary toolbar-item mr-3 p-3 "  data-toggle="modal" data-target="#formkategoribaru">Tambah Kategori Barang Baru</button>
      
                  </div>
                        <div class="table-responsive">
                          <table id="dtBasicExample" class="table table-striped table-bordered dt-responsive nowrap">
                            <thead class="text-center">
                              <tr>
                                <th>Item</th>
                                <th>Jenis</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Tanggal Stok Terakhir</th>
                                <th>Edit</th>
                                <th>Hapus </th>
                              </tr>
                            </thead>
                            <tbody class="text-center">
							<?php
								include "connect.php";
			  					
			  					$query = mysqli_query($con, "SELECT * FROM product_details");
			  
			  					function rupiah($angka){
										$hasil_rupiah = "Rp" . number_format($angka,2,',','.');
										return $hasil_rupiah;
									}
			  
			  					while($row = $query->fetch_array())
								{
							
							?>
                              <tr>
                                <td><div class="m-2"><img src="<?php echo "img/".$row['images']; ?>"/></div><p><small class="font-weight-medium"><?php echo $row['name']; ?></small></p></td>
                                <?php
									$type_id = mysqli_query($con, "SELECT name FROM product_type WHERE type_id = '".$row['type_id']."'");
									$type_name = mysqli_fetch_array($type_id);
								?>
                                <td><?php echo $type_name['name']; ?></td>
                                <?php
									$stock_query = mysqli_query($con, "SELECT * FROM product_stock WHERE product_id = '".$row['product_id']."'");
									$stock = mysqli_fetch_array($stock_query);
								?>
                                <td><?php echo rupiah($row['price']); ?></td>
                                <td><?php echo $stock['stock']; ?></td>
                                <td><?php echo date('d-m-Y H:i:s', strtotime($stock['update_date'])); ?></td>
                                <td><a class='btn btn-icons btn-inverse-success' data-toggle='modal' href='#formbarang<?php echo $row['product_id']; ?>'>
                                <i class='mdi mdi-pencil'></i>
                                    </a>
                                </td> <td><a class='btn btn-icons btn-inverse-danger' data-toggle='modal' href='#modaldelete<?php echo $row['product_id']; ?>'>
                                <i class='mdi mdi-delete'></i>
                                    </a>
                                  </td>
                              </tr>
                              
                              <?php include "edit_barang.php"; ?>
                              <?php include "delete_form.php"; ?>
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
    <script src="https://code.jquery.com/jquery-3.1.1.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
  </body>
</html>