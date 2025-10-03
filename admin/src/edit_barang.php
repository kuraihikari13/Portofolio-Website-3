<div class="modal fade" id="formbarang<?php echo $row['product_id']; ?>" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Edit Detail Barang</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
		  <form class="forms-sample" enctype="multipart/form-data" method="post" action="edit_details.php">
                      <div class="form-group">
                        <label >Nama Item</label>
						 <input value="<?php echo $row['product_id'];?>" type="hidden" name="id"></input>
                       	<input value="<?php echo $row['images']; ?>"  type="hidden" name="img"></input>
                        <input name="name" class="form-control" value="<?php echo $row['name']; ?>">
                      </div> 
                      <div class="form-group">
                        <label>Kategori</label>
                              <select name="type" class="form-control">
                                <?php
								  
								  $type = mysqli_query($con, "SELECT * FROM product_type");
								  
								  while($row2 = $type->fetch_array()){
									  if($row2['name'] == $type_name['name']){
								?>
								  <option selected><?php echo $row2['name']; ?></option>
                                <?php } else { ?>
                                <option><?php echo $row2['name']; ?></option>
                                <?php } } ?>
                              </select>
                      </div>
                      <div class="form-group">
                        <label >Harga</label>
                        <input class="form-control" name="price" value="<?php echo $row['price']; ?>">
                      </div> 
                        <div class="form-group">
                        <label  >Jumlah Stok</label>
                        <input class="form-control" type="number" name="stock" value="<?php echo $stock['stock']; ?>">
                      </div>
                      <div class="form-group">
                        <label>File upload</label>
                        <div class="input-group col-xs-12">
                          <input type="file" name="images" class="form-control file-upload-info">
                        </div>
                      </div>
            
                      <button type="submit" class="btn btn-success mr-2">Submit</button>
                      <button class="btn btn-light" data-dismiss="modal">Cancel</button>
                    </form>
           
      </div>
      
    </div>
  </div>
</div>