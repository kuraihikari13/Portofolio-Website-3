<?php include "session_check.php"; 

									function rupiah($angka){
										$hasil_rupiah = "Rp" . number_format($angka,2,',','.');
										return $hasil_rupiah;
									}

?>

<!DOCTYPE html>
<html lang="eng">
<head>
	<!-- Meta Tag -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name='copyright' content=''>
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<!-- Title Tag  -->
    <title>Eshop - eCommerce HTML5 Template.</title>
	<!-- Favicon -->
	<link rel="icon" type="image/png" href="images/favicon.png">
	<!-- Web Font -->
	<link href="https://fonts.googleapis.com/css?family=Poppins:200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i&display=swap" rel="stylesheet">
	
	<!-- StyleSheet -->
	
	<!-- Bootstrap -->
	<link rel="stylesheet" href="css/bootstrap.css">
	<!-- Magnific Popup -->
    <link rel="stylesheet" href="css/magnific-popup.min.css">
	<!-- Font Awesome -->
    <link rel="stylesheet" href="css/font-awesome.css">
	<!-- Fancybox -->
	<link rel="stylesheet" href="css/jquery.fancybox.min.css">
	<!-- Themify Icons -->
    <link rel="stylesheet" href="css/themify-icons.css">
	<!-- Nice Select CSS -->
    <link rel="stylesheet" href="css/niceselect.css">
	<!-- Animate CSS -->
    <link rel="stylesheet" href="css/animate.css">
	<!-- Flex Slider CSS -->
    <link rel="stylesheet" href="css/flex-slider.min.css">
	<!-- Owl Carousel -->
    <link rel="stylesheet" href="css/owl-carousel.css">
	<!-- Slicknav -->
    <link rel="stylesheet" href="css/slicknav.min.css">
	
	<!-- Eshop StyleSheet -->
	<link rel="stylesheet" href="css/reset.css">
	<link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/responsive.css">

	
	
</head>
<body class="js">
	
	<!-- Preloader -->
	<div class="preloader">
		<div class="preloader-inner">
			<div class="preloader-icon">
				<span></span>
				<span></span>
			</div>
		</div>
	</div>
	<!-- End Preloader -->
	
	
	<!-- Header -->
	<header class="header shop">
		<!-- Topbar -->
		<div class="topbar">
			<div class="container">
				<div class="row">
					<div class="col-lg-4 col-md-12 col-12">
						<!-- Top Left -->
						<div class="top-left">
							<ul class="list-main">
								<li><i class="ti-headphone-alt"></i> +060 (800) 801-582</li>
								<li><i class="ti-email"></i> support@shophub.com</li>
							</ul>
						</div>
						<!--/ End Top Left -->
					</div>
					<div class="col-lg-8 col-md-12 col-12">
						<!-- Top Right -->
						<div class="right-content">
							<ul class="list-main">
								<li><i class="ti-user"></i> <a href="user.php">Akun Saya</a></li>
								<li><i class="ti-power-off"></i><a href="logout.php">Logout</a></li>
							</ul>
						</div>
						<!-- End Top Right -->
					</div>
				</div>
			</div>
		</div>
		<!-- End Topbar -->
		<?php include "shopping.php" ?>
		<!-- Header Inner -->
		
		<!--/ End Header Inner -->
	</header>
		<!--/ End Header -->
	
		<!-- Breadcrumbs -->
		
		<!-- End Breadcrumbs -->
				
		<!-- Start Checkout -->
		<section class="shop checkout section">
			<div class="container">
				<div class="row"> 
					<div class="col-lg-8 col-12">
						<div class="checkout-form">
							<h2>Keterangan CheckOut</h2>
							<p>Mohon isi data pribadi Anda</p>
							<!-- Form -->
							<form class="form" method="post" action="buy.php">
								<div class="row">
									<div class="col-lg-6 col-md-6 col-12">
										<div class="form-group">
											<label>Name Lengkap<span>*</span></label>
											<input type="text" name="name" placeholder="" required="required">
										</div>
									</div>
									<div class="col-lg-6 col-md-6 col-12">
										<div class="form-group">
											<label>Email<span>*</span></label>
											<input type="email" name="email" placeholder="" required="required">
										</div>
									</div>
									<div class="col-lg-6 col-md-6 col-12">
										<div class="form-group">
											<label>Nomor Telepon<span>*</span></label>
											<input type="tel" pattern="^\d{}$" maxlength="13" name="phone" placeholder="" required="required">
										</div>
									</div>
									<div class="col-lg-6 col-md-6 col-12">
										<div class="form-group">
											<label>Alamat<span>*</span></label>
											<input type="text" name="address" placeholder="" required="required">
										</div>
									</div>
									<div class="col-lg-6 col-md-6 col-12">
										<div class="form-group">
											<label>Kode Pos<span>*</span></label>
											<input type="number" name="post" placeholder="" required="required">
										</div>
									</div>
									<div class="col-lg-6 col-md-6 col-12">
										<div class="form-group">
											<label>Pengiriman<span>*</span></label>
												<div class="content">
													<div class="checkbox">
														<label class="checkbox-inline" for="1"><input type="radio" name="delivery" value="Reguler" required id="1"> Reguler (Rp15.000) </label>
														<label class="checkbox-inline" for="2"><input type="radio" name="delivery" value="Express" required id="2"> Express (Rp25.000) </label>
													</div>
												</div>
										</div>
									</div>
									<div class="col-lg-6 col-md-6 col-12">
										<div class="form-group">
											<label>Metode Pembayaran<span>*</span></label>
												<div class="content">
													<div class="checkbox">
														<label class="checkbox-inline" for="1"><input type="radio" name="bayar" value="cod" required id="1" onClick="displayTransfer(this.value)"> Cash-on-Delivery </label>
														<label class="checkbox-inline" for="2"><input type="radio" name="bayar" value="transfer" required id="2" onClick="displayTransfer(this.value)"> Transfer </label>
													</div>
												</div>
										</div>
									</div>
									<div id="transfer" class="col-lg-6 col-md-6 col-12" style="display: none">
										<div class="form-group">
											<label>Pembayaran<span>*</span></label>
											<select name="transfer" id="company">
												<option value="1" selected="selected">Melalui OVO</option>
												<option value="2">Melalui GoPay</option>
												<option value="3">Melalui DANA</option>
												<option value="4">Transfer BNI</option>
												<option value="5">Transfer BRI</option>
											</select>
										</div>
									</div>
									</div>
								</div>
							<!--/ End Form -->
						</div>
					<div class="col-lg-4 col-12">
						<div class="order-details">
							<!-- Order Widget -->
							<div class="single-widget">
							<?php
								include "connect.php";
								
								$userid = $_SESSION['id'];

								
								$cq = mysqli_query($con, "SELECT * FROM cart WHERE user_id");
								$cartnums = mysqli_num_rows($cq);
								
								$total = 0;	
								$items = array();
								$quantity = array();

									while($cart = $cq->fetch_array()){
										$query = mysqli_query($con, "SELECT * FROM product_details WHERE product_id = '".$cart['product_id']."'");
											
										while($row = $query->fetch_array()){
											$items[] = $row['name'];
											$quantity[] = $cart["quantity"];
										$total += $cart["quantity"]*$row['price'];
										} }
							?>
								<h2>Keranjang</h2>
								<div class="content">
									<ul>
									<?php
										$a = count($items);
										for($b = 0; $b < $a; $b++){
									?>
										<li><?php echo $items[$b]; ?><span><?php echo $quantity[$b]; ?>x</span></li>
										<?php } ?>
									</ul>
								</div>
							</div>
							<!--/ End Order Widget -->
							<!-- Order Widget -->
							<div class="single-widget">
								<h2>Total Keseluruhan</h2>
								<div class="content">
									<div class="content">
									<ul>
										<li>Total<span><?php echo rupiah($total); ?></span></li>
									</ul>
									</div>
								</div>
							</div>
							<!--/ End Order Widget -->
							<!-- Payment Method Widget -->
							<!--/ End Payment Method Widget -->
							<!-- Button Widget -->
							<div class="single-widget get-button">
								<div class="content">
									<div class="button">
										<input type="hidden" name="userid" value="<?php echo $userid; ?>">
										<button type="submit" class="btn">Bayar belanja</button>
									</div>
									</form>
								</div>
							</div>
							<!--/ End Button Widget -->
						</div>
					</div>
				</div>
			</div>
		</section>
		<!--/ End Checkout -->
		
		<!-- Start Shop Services Area  -->
		<section class="shop-services section home">
			<div class="container">
				<div class="row">
					<div class="col-lg-3 col-md-6 col-12">
						<!-- Start Single Service -->
						<div class="single-service">
							<i class="ti-rocket"></i>
							<h4>Free shiping</h4>
							<p>Orders over $100</p>
						</div>
						<!-- End Single Service -->
					</div>
					<div class="col-lg-3 col-md-6 col-12">
						<!-- Start Single Service -->
						<div class="single-service">
							<i class="ti-reload"></i>
							<h4>Free Return</h4>
							<p>Within 30 days returns</p>
						</div>
						<!-- End Single Service -->
					</div>
					<div class="col-lg-3 col-md-6 col-12">
						<!-- Start Single Service -->
						<div class="single-service">
							<i class="ti-lock"></i>
							<h4>Sucure Payment</h4>
							<p>100% secure payment</p>
						</div>
						<!-- End Single Service -->
					</div>
					<div class="col-lg-3 col-md-6 col-12">
						<!-- Start Single Service -->
						<div class="single-service">
							<i class="ti-tag"></i>
							<h4>Best Peice</h4>
							<p>Guaranteed price</p>
						</div>
						<!-- End Single Service -->
					</div>
				</div>
			</div>
		</section>
		<!-- End Shop Services -->
		
		<!-- Start Shop Newsletter  -->
		
		<!-- End Shop Newsletter -->
			
		<!-- Start Footer Area -->
		<footer class="footer">
			<!-- Footer Top -->
		
			<!-- End Footer Top -->
			<div class="copyright">
				<div class="container">
					<div class="inner">
						<div class="row">
							<div class="col-lg-6 col-12">
								<div class="left">
									<p>Copyright © 2020 <a href="http://www.wpthemesgrid.com" target="_blank">Wpthemesgrid</a>  -  All Rights Reserved.</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</footer>
		<!-- /End Footer Area -->
 
	<!-- Jquery -->
   	<script type="text/javascript">
		function displayTransfer(bayar){
			var x = document.getElementById("transfer");
			if(bayar === "transfer"){
				x.style.display = "block";
			} else if (bayar === "cod"){
				x.style.display = "none";
			}
		}
	</script>
    <script src="js/jquery.min.js"></script>
    <script src="js/jquery-migrate-3.0.0.js"></script>
	<script src="js/jquery-ui.min.js"></script>
	<!-- Popper JS -->
	<script src="js/popper.min.js"></script>
	<!-- Bootstrap JS -->
	<script src="js/bootstrap.min.js"></script>
	<!-- Color JS -->
	<script src="js/colors.js"></script>
	<!-- Slicknav JS -->
	<script src="js/slicknav.min.js"></script>
	<!-- Owl Carousel JS -->
	<script src="js/owl-carousel.js"></script>
	<!-- Magnific Popup JS -->
	<script src="js/magnific-popup.js"></script>
	<!-- Fancybox JS -->
	<script src="js/facnybox.min.js"></script>
	<!-- Waypoints JS -->
	<script src="js/waypoints.min.js"></script>
	<!-- Countdown JS -->
	<script src="js/finalcountdown.min.js"></script>
	<!-- Nice Select JS -->
	<script src="js/nicesellect.js"></script>
	<!-- Ytplayer JS -->
	<script src="js/ytplayer.min.js"></script>
	<!-- Flex Slider JS -->
	<script src="js/flex-slider.js"></script>
	<!-- ScrollUp JS -->
	<script src="js/scrollup.js"></script>
	<!-- Onepage Nav JS -->
	<script src="js/onepage-nav.min.js"></script>
	<!-- Easing JS -->
	<script src="js/easing.js"></script>
	<!-- Active JS -->
	<script src="js/active.js"></script>
</body>
</html>