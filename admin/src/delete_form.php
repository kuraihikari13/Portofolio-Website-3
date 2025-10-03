              <div class="modal" id="modaldelete<?php echo $row['product_id']; ?>" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Peringatan!</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p>Apa Anda yakin ingin menghapus barang ini?</p>
      </div>
      <div class="modal-footer">
        <a type="button" class="btn btn-success" href="delete_item.php?id=<?php echo $row['product_id']; ?>"> YA </a>
        <button type="button" class="btn btn-danger" data-dismiss="modal">TIDAK</button>
      </div>
    </div>
  </div>
</div>