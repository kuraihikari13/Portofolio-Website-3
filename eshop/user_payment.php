
		<?php 
			include "connect.php";

			$file = "user_cred.json";
			$usercred = file_get_contents($file);
			$userdata = json_decode($usercred, true);
		
			$userid = $_SESSION['id'];
				
		?>
		<div class="shopping-cart section">
		
		<div class="container">
			<div class="row">
					<div class="col-12">
						<div class="section-title">
							<h2>Menunggu Konfirmasi Pembayaran</h2>
						</div>
					</div>
				<div class="col-12">
					<!-- Shopping Summery -->
					<table class="table shopping-summery">
						<thead>
							<tr class="main-hading">
								<th>PRODUK</th>
								<th>NAMA</th>
								<th class="text-center">HARGA</th>
								<th class="text-center">JUMLAH</th>
								<th class="text-center">TOTAL HARGA</th>
							</tr>
						</thead>
						<tbody>
						<?php
							$query = mysqli_query($con, "SELECT * FROM cart WHERE user_id = '$userid'");
							$a = 0; $total = 0;
							while($row = $query->fetch_array()){
								$query2 = mysqli_query($con, "SELECT * FROM product_details WHERE product_id = '".$row['product_id']."'");

								while($row2 = $query2->fetch_array()){
									$total += $row["quantity"]*$row2['price']; 
								
						?>
							<tr>
								<td class="image" data-title="No"><img src="../admin/src/img/<?php echo $row2["images"]?>"></td>
								<td class="product-des" data-title="Description">
									<p class="product-name"><a><?php echo $row2["name"]; ?></a></p>
								</td>
								<td class="price" data-title="Price"><span><?php echo rupiah($row2["price"]); ?> </span></td>
								<td class="price" data-title="Price"><span><?php echo $row["quantity"]; ?></span><span> pc(s)</span></td>
								<td class="total-amount" data-title="Total"><span><?php echo rupiah($row["quantity"]*$row2['price']); ?></span></td>
							</tr>
							<?php  } } ?>
						</tbody>
					</table>
					<!--/ End Shopping Summery -->
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<!-- Total Amount -->
					<div class="total-amount">
						<div class="row">
							<div class="col-lg-8 col-md-5 col-12">
								<div class="right">
									<ul>
									<?php
										$payment = 0;
										foreach ($userdata as $row) {
											if($row['user_id'] == $userid){
											$delivery = $row['delivery'];
											$transfer = $row['transfer'];
									?>
										<li> Pembeli <span><?php echo $row['name']; ?> </span></li>
										<li> Email  <span> <?php echo $row['email']; ?> </span>	</li>
										<li> Nomor Telepon  <span> <?php echo $row['phone']; ?> </span>	</li>
										<li> Alamat  <span> <?php echo $row['address']; ?> </span>	</li>
										<li> Kode Pos  <span> <?php echo $row['postal']; ?> </span>	</li>
									<?php } } ?>
									</ul>
								</div>
							</div>
							<?php
							
								if($delivery == 'Reguler')
									$a = 15000;
								else if ($delivery == 'Express')
									$a = 25000;
								
							?>
							<div class="col-lg-4 col-md-7 col-12">
								<div class="right">
									<ul>
										<li>Total Belanja<span><?php echo rupiah($total); ?></span></li>
										<li>Jenis Pengiriman<span><?php echo $delivery; ?></span></li>
										<li>Biaya Pengiriman<span><?php echo rupiah($a); ?></span></li>
										<li class="last">Total Keseluruhan<span><?php echo rupiah($total+$a); ?></span></li>
									</ul>
								</div>
							</div>
						</div>
					</div>
					
					<!--/ End Total Amount -->
				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<!-- Total Amount -->
					<div class="total-amount">
						<div class="row">
							<div class="col-lg-8 col-md-5 col-12">
								<div class="right">
									<ul>
									<?php
										$cek = mysqli_query($con, "SELECT * FROM transfer where transfer_id = '$transfer'");
											while($r = $cek->fetch_array()){
									?>
										<li> Metode Pembayaran <span>Transfer </span></li>
										<li> Media Pembayaran  <span> <?php echo $r['name']; ?> </span>	</li>
										<li> Nomor Akun  <span> <?php echo $r['account']; ?> </span>	</li>
										<li> Nama Pemilik Akun  <span> <?php echo $r['acc_name']; ?> </span>	</li>
									<?php } ?>
									</ul>
								</div>
							</div>
							
							<?php include "buy_cred_check.php"; if($buy_chk == 0){ ?>
							<div class="col-lg-4 col-md-7 col-12">
								<form method="post" enctype="multipart/form-data" action="buy_confirm.php">
								<div class="right">
									<div class="single-widget">
										<h2>Upload</h2>
										<div class="content">
											<div class="content">
											<ul>
												<li>Silahkan upload foto bukti pembayaran Anda</li>
											</ul>
											</div>
										</div>
									</div>
									<div class="form-group">
										<input type="file" name="image" placeholder="" required="required">
									</div>
									<div class="single-widget get-button">
										<div class="content">
											<div class="button">
											<input type="hidden" name="userid" value="<?php echo $userid; ?>">
												<button type="submit" class="btn">Konfirmasi Pembayaran</button>
											</div>
										</div>
									</div>
									</form>
									<div class="single-widget get-button">
										<div class="content">
											<div class="button">
											<form method="post" action="cancel_cart.php">
											<input type="hidden" name="userid" value="<?php echo $userid; ?>">
												<button type="submit" class="btn">Batalkan Belanja</button>
											</form>
											</div>
										</div>
									</div>
								</div>
								
							</div>
							<?php } else if($buy_chk == 1) { ?>
							<div class="col-lg-4 col-md-7 col-12">
								<div class="right">
									<div class="single-widget">
										<h2>Upload</h2>
										<div class="content">
											<div class="content">
											<ul>
												<li>Anda telah meng-upload foto bukti pembayaran.</li>
												<li>Silahkan tunggu konfirmasi.</li>
											</ul>
											</div>
										</div>
									</div>
								
								</div>
							</div>
							<?php } ?>
							
						</div>
					</div>
					
					<!--/ End Total Amount -->
				</div>
			</div>
		</div>
		
	</div>
	
	
	