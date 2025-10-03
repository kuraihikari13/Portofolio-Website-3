<div class="product-area section">
            <div class="container">
				<div class="row">
					<div class="col-12">
						<div class="section-title">
							<h2>Paling Banyak Dicari</h2>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-12">
						<div class="product-info">
							<div class="nav-main">
								<!-- Tab Nav -->
								<ul class="nav nav-tabs" id="myTab" role="tablist">
								<?php
									include "connect.php";

									$type = mysqli_query($con, "SELECT * FROM product_type");

									while($row = $type->fetch_array()){
										$text = str_replace(' ', '', $row['name']);
								?>
									<li class="nav-item"><a class="nav-link" data-toggle="tab" href="#<?php echo $text; ?>" role="tab"><?php echo $row['name']; ?></a></li>
								<?php } ?>
								</ul>
								<!--/ End Tab Nav -->
							</div>
							<div class="tab-content" id="myTabContent">
								<!-- Start Single Tab -->
								<?php
								
									$type = mysqli_query($con, "SELECT * FROM product_type");

									while($row = $type->fetch_array()){
										$text = str_replace(' ', '', $row['name']);
								?>
								<div class="tab-pane fade show active" id="<?php echo $text; ?>" role="tabpanel">
									<div class="tab-single">
										<div class="row">
										<?php
										
										$product = mysqli_query($con, "SELECT * FROM product_details WHERE type_id = '".$row['type_id']."'");
										
										while($row2 = $product->fetch_array()){
											
										
										?>
											<div class="col-xl-3 col-lg-4 col-md-4 col-12">
												<div class="single-product">
													<div class="product-img">
														<img class="default-img" src="../admin/src/img/<?php echo $row2["images"]; ?>">
														<?php 
															include "payment_check.php"; 
															if($check == 0){
														
														?>
														<div class="button-head">
															<div class="product-action">
																<a data-toggle="modal" data-target="#exampleModal<?php echo $row2["product_id"]; ?>" title="Quick View" href="#"><i class=" ti-eye"></i><span>Beli</span></a>
															</div>
														</div>
														<?php } ?>
													</div>
													<div class="product-content">
														<h3><a><?php echo $row2["name"]; ?></a></h3>
														<div class="product-price">
															<span><?php echo rupiah($row2["price"]); ?></span>
														</div>
													</div>
												</div>
											</div>
											<?php include "item_modal.php"; ?>
											<?php } ?>
										</div>
									</div>
								</div>
								<?php } ?>
								<!--/ End Single Tab -->
							</div>
						</div>
					</div>
				</div>
            </div>
    </div>