<div class="modal fade" id="formbarangbaru" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Tambah Barang Baru</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
             
                    <form class="forms-sample" enctype="multipart/form-data" method="post" action="input_item.php">
                      <div class="form-group">
                        <label>Nama Item</label><p></p>
                     
                        <input type="text" name="name" class="form-control">
                      </div>
                      <div class="form-group">
                        <label>Kategori</label>
                  
                              <select class="form-control" name="type">
                               <?php
								  include "connect.php";
								  
								  $type = mysqli_query($con, "SELECT * FROM product_type");
								  
								  while($row = $type->fetch_array()){
								?>
								  <option><?php echo $row['name']; ?></option>
                                <?php } ?>
                              </select>
                         
                      </div>
                      <div class="form-group">
                        <label  >Harga</label>
                        <input id="rupiah" name="price" class="form-control">
                      </div> 
                        <div class="form-group">
                        <label  >Jumlah Stock</label>
                        <input class="form-control" type="number" name="stock">
                      </div>
                      <div class="form-group">
                        <label>Foto Barang</label>
                        <div class="input-group col-xs-12">
                          <input type="file" class="form-control file-upload-info" name="images" placeholder="Upload Image">
                        </div>
                      </div>
            
                      <button type="submit" class="btn btn-success mr-2">Submit</button>
                      <button class="btn btn-light" data-dismiss="modal">Cancel</button>
                    </form>
           
      </div>
      
    </div>
  </div>
</div>