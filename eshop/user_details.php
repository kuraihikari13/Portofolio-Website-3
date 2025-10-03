
		<?php 
			include "connect.php";
		
			$userid = $_SESSION['id'];
			
			$a = 0;
			$b = 0;
		
			$bq = mysqli_query($con, "SELECT * FROM product_sales WHERE user_id = '$userid'");
		
			while($buy = $bq->fetch_array()){
				$query = mysqli_query($con, "SELECT buy_details.*, sales_details.product_id, sales_details.quantity FROM sales_details, buy_details WHERE sales_details.sales_id = '".$buy['sales_id']."' AND buy_details.sales_id = '".$buy['sales_id']."'");
				$total = 0;
				$delivery = ''; $transfer = 0; $transfer_dest = 0; 
				$b++;
				
		?>
		<div class="shopping-cart section">
		
		<div class="container">
			<div class="row">
					<div class="col-12">
						<div class="section-title">
							<h2>Pembelian Ke - <?php echo $b; ?></h2>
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
										$query3 = mysqli_query($con, "SELECT buy_details.*, payment_details.transfer, payment_details.transfer_dest FROM sales_details, buy_details, payment_details WHERE sales_details.sales_id = '".$buy['sales_id']."' AND buy_details.sales_id = '".$buy['sales_id']."' AND payment_details.sales_id = '".$buy['sales_id']."' LIMIT 1");
										while($row3 = $query3->fetch_array()){
											$delivery = $row3['delivery'];
											$transfer = $row3['transfer']; $transfer_dest = $row3['transfer_dest'];
									?>
										<li> Pembeli <span><?php echo $row3['name']; ?> </span></li>
										<li> Email  <span> <?php echo $row3['email']; ?> </span>	</li>
										<li> Nomor Telepon  <span> <?php echo $row3['phone']; ?> </span>	</li>
										<li> Alamat  <span> <?php echo $row3['address']; ?> </span>	</li>
										<li> Kode Pos  <span> <?php echo $row3['postal']; ?> </span>	</li>
										<li> Tanggal Pembelian <span> <?php echo date('d-m-Y', strtotime($buy['buy_date'])); ?> </span>	</li>
										<li> Waktu Pembelian <span> <?php echo date('H:i:s', strtotime($buy['buy_time'])); ?> </span>	</li>
									<?php } ?>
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
									<?php if($transfer == 0){ ?>
									<ul>
										<li>Metode Pembayaran <span> Cash-On-Delivery</span></li>
									</ul>
									<?php } else if($transfer == 1){
											$cek = mysqli_query($con, "SELECT name FROM transfer where transfer_id = '$transfer_dest'");
											while($r = $cek->fetch_array()){
									?>
									<ul>
										<li>Metode Pembayaran <span> Transfer</span></li>
										<li>Media Transfer <span> <?php echo $r['name']; ?></span></li>
									</ul>
									<?php } } ?>
								</div>
							</div>
						</div>
					</div>
					
					<!--/ End Total Amount -->
				</div>
			</div>
		</div>
		
	</div>
	<?php  } ?>
	
	