<div class="modal fade" id="formbarang" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Tambah Stok</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
                    <form class="forms-sample" method="post" action="stock.php">
                      <div class="form-group">
                        <label >Nama Barang</label><p></p>
                          <select name="id" type="text" class=" js-example-basic-single form-group input-medium"  >
                                <option value="" disabled selected>Pilih barang yang akan ditambah stok</option>
								<?php
							  		include "connect.php";
							  
							  		$query = mysqli_query($con, "SELECT * FROM product_details");
							  
							  		while($row = $query->fetch_array()){
							  	?>
                         		<option value="<?php echo $row['product_id']; ?>"><?php echo $row['name']; ?></option>
                         		<?php } ?>
                          </select>
                      </div>
                      <div class="form-group">
                        <label>Jumlah</label>
                        <input name="stock" class="form-control" type="number">
                      </div>
            
                      <button type="submit" class="btn btn-success mr-2">Submit</button>
                      <button class="btn btn-light" data-dismiss="modal">Cancel</button>
                    </form>
           
      </div>
      
    </div>
  </div>
</div>     