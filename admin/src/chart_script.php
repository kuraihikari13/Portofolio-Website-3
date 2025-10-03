 <script>
		  $.getJSON("http://localhost/job_02/admin/src/chart.php", function(data) {
			  var name = [];
			  var stock = [];
			  var sold = [];
			  
			  $(data).each(function(i){
				  name.push(data[i].name);
				  stock.push(data[i].stock);
				  sold.push(data[i].sold);
			  });
		  
		
			var ctx = document.getElementById('mychart').getContext('2d');
			
			var mychart = new Chart(ctx, {
				type : 'bar',
				data: {
				labels: name,
				datasets: [{
					label: "Stok Barang",
					backgroundColor: '#5D62B4',
					borderColor: '#5D62B4',
					borderWidth: 2,
					data: stock
				},
				{
					label: "Barang Terjual",
					backgroundColor: '#54C3BE',
					borderColor: '#54C3BE',
					borderWidth: 2,
					data: sold
			}
			]
			},
			options: {
				responsive: true,
				title: {
				  display: true,
				  text: 'Grafik Stok Barang dan Barang Terjual'
				},
				scales: {
				  xAxes: [{
					display: true,
					ticks: {
					  fontColor: '#212229',
					  min: 0,
					  maxRotation: 0,
						autoSkip: false,
					  maxTicksLimit: 10
					},
					gridLines: {
					  display: false,
					  drawBorder: false,
					  color: 'transparent',
					  zeroLineColor: '#eeeeee'
					}
				  }],
				  yAxes: [{
					display: true,
					scaleLabel: {
					  display: true,
					  labelString: 'Jumlah Barang',
					  fontSize: 12,
					  lineHeight: 2
					},
					ticks: {
					  fontColor: '#212229',
					  display: true,
					  autoSkip: false,
					  maxRotation: 0,
					  stepSize: 25,
					  min: 0,
					  max: 250
					},
					gridLines: {
					  drawBorder: false
					}
				  }]
				}
				
			  }				
			});
			  });
			
		  </script>