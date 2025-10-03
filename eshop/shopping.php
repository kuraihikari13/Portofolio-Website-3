<div class="middle-inner">
			<div class="container">
				<div class="row">
					<div class="col-lg-2 col-md-2 col-12">
						<!-- Logo -->
						<div class="logo">
							<a href="index.php"><img src="images/logo.png" alt="logo"></a>
						</div>
						<!--/ End Logo -->
						<div class="mobile-nav"></div>
						
					</div>
					<div class="col-lg-8 col-md-7 col-12">
					<div class="col-lg-8 col-md-7 col-12">
						<div class="search-bar-top">
							<div class="search-bar">
								<form action="index.php" method="get">
									<input name="search" placeholder="Cari Barang" type="search">
									<button type="submit" class="btnn"><i class="ti-search"></i></button>
								</form>
							</div>
						</div>
					</div>
					</div>
					<?php 
						include "payment_check.php";
						if($check == 0){
					?>
					<div class="col-lg-2 col-md-3 col-12">
						<div class="right-bar">
							<!-- Search Form -->
							
							<div class="single-bar shopping">
							<?php
								include "connect.php";
								
								$userid = $_SESSION['id'];
								
								$cq = mysqli_query($con, "SELECT * FROM cart WHERE user_id = '".$userid."'");
								$cartnums = mysqli_num_rows($cq);
								
								$total = 0;
								
								if($cartnums == 0) {
							?>
								<a href="#" class="single-icon"><i class="ti-bag"></i><span class="total-count">0</span></a>
							<?php } else { ?>
							<a href="#" class="single-icon"><i class="ti-bag"></i><span class="total-count"><?php echo $cartnums; ?></span></a>
							<?php } ?>
								<!-- Shopping Item -->
								<div class="shopping-item">
									<div class="dropdown-cart-header">
										<span><?php echo $cartnums; ?> Item(s)</span>
										<a href="cart.php">Lihat Keranjang</a>
									</div>
									<ul class="shopping-list">
									<?php
										while($cart = $cq->fetch_array()){
											$query = mysqli_query($con, "SELECT * FROM product_details WHERE product_id = '".$cart['product_id']."'");
											
											while($row3 = $query->fetch_array()){
												$total += ($row3['price'])*$cart['quantity'];
									?>
										<li>
											<a href="delete_cart.php?id=<?php echo $row3['product_id']; ?>" class="remove" title="Hapus Dari Keranjang"><i class="fa fa-remove"></i></a>
											<h4><a><?php echo $row3['name']; ?></a></h4>
											<p class="quantity"><?php echo $cart['quantity']; ?>x - <span class="amount"><?php echo rupiah($row3['price']); ?></span></p>
										</li>
									<?php } } ?>
									</ul>
									<div class="bottom">
										<div class="total">
											<span>Total</span>
											<span class="total-amount"><?php echo rupiah($total); ?></span>
										</div>
										<a href="checkout.php" class="btn animate">Checkout</a>
									</div>
								</div>
								<!--/ End Shopping Item -->
							</div>
						</div>
					</div>
					<?php } ?>
				</div>
			</div>
		</div>