<div class="modal fade" id="formhapuskategori" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">Tambah Stok</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
                    <form class="forms-sample" method="post" action="delete_type.php">
                      <div class="form-group">
                        <label >Nama Kategori</label><p></p>
                          <select name="id" type="text" class=" js-example-basic-single form-group input-medium"  >
                                <option value="" disabled selected>Pilih Kategori yang akan Dihapus</option>
								<?php
							  		include "connect.php";
							  
							  		$query = mysqli_query($con, "SELECT * FROM product_type");
							  
							  		while($row = $query->fetch_array()){
							  	?>
                         		<option value="<?php echo $row['type_id']; ?>"><?php echo $row['name']; ?></option>
                         		<?php } ?>
                          </select>
                      </div>
            
                      <button type="submit" class="btn btn-success mr-2">Hapus</button>
                      <button class="btn btn-light" data-dismiss="modal">Cancel</button>
                    </form>
           
      </div>
      
    </div>
  </div>
</div>     