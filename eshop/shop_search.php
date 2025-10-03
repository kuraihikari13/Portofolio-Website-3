<div class="product-area most-popular section">
        <div class="container">
            <div class="row">
				<div class="col-12">
					<div class="section-title">
						<h2>Hasil Pencarian</h2>
					</div>
				</div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="owl-carousel popular-slider">
                    	<?php
							include "connect.php";
						
							$search = $_GET['search'];

							$product = mysqli_query($con, "SELECT * FROM product_details WHERE name LIKE '%".$search."%'");
										
							while($row = $product->fetch_array()){
						?>
						<!-- Start Single Product -->
						<div class="single-product">
							<div class="product-img">
								<a>
									<img class="default-img" src="../admin/src/img/<?php echo $row["images"]; ?>">
								</a>
								<div class="button-head">
									<div class="product-action">
										<a data-toggle="modal" data-target="#exampleModal<?php echo $row["product_id"]; ?>" title="Quick View" href="#"><i class=" ti-eye"></i><span>Beli</span></a>
									</div>
								</div>
							</div>
							<div class="product-content">
								<h3><a><?php echo $row["name"]; ?></a></h3>
								<div class="product-price">
									<span><?php echo rupiah($row["price"]); ?></span>
								</div>
							</div>
						</div>
						<?php } ?>
						<!-- End Single Product -->
						<!-- Start Single Product -->
						<!-- End Single Product -->
                    </div>
                </div>
            </div>
        </div>
    </div>