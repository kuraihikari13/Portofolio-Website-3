<div class="modal fade" id="exampleModal<?php echo $row2["product_id"]; ?>" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span class="ti-close" aria-hidden="true"></span></button>
                    </div>
                    <div class="modal-body">
                        <div class="row no-gutters">
                            <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                <!-- Product Slider -->
									<div class="product-gallery">
										<div class="quickview-slider-active">
											<div class="single-slider">
												<img src="../admin/src/img/<?php echo $row2["images"]; ?>">
											</div>
										</div>
									</div>
								<!-- End Product slider -->
                            </div>
                            <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                                <div class="quickview-content">
                                    <h2><?php echo $row2["name"]; ?></h2>
                                    <h3><?php echo rupiah($row2["price"]); ?></h3>
                                    <form method="post" action="cart_add.php">
                                    <input type="hidden" name="product" value="<?php echo $row2["product_id"]; ?>"></input>
                                    <input type="hidden" name="user" value="<?php echo $_SESSION["id"]; ?>"></input>
                                    <div class="quantity">
										<!-- Input Order -->
											<div class="input-group">
												<div class="button minus">
													<button type="button" class="btn btn-primary btn-number" disabled="disabled" data-type="minus" data-field="quant">
														<i class="ti-minus"></i>
													</button>
												</div>
												<input type="text" name="quant" class="input-number"  data-min="1" data-max="1000" value="1"></input>
												<div class="button plus">
													<button type="button" class="btn btn-primary btn-number" data-type="plus" data-field="quant">
														<i class="ti-plus"></i>
													</button>
												</div>
											</div>
										<!--/ End Input Order -->
									</div>
									<div class="add-to-cart">
										<button type="submit" class="btn">Tambahkan Ke Keranjang</button>
									</div>
                               	</form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </div>