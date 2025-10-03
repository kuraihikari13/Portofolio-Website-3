<div class="wrapper">
                                <h5 class="mb-0 font-weight-medium text-primary">Tanggal</h5>
                            <h3 class="mb-0 font-weight-semibold" id="date-part"></h3>
                            <script>
								var today = new Date();

								var date = today.getDate()+'-'+(today.getMonth()+1)+'-'+today.getFullYear();
								
								document.getElementById("date-part").innerHTML = date;
							</script>
                          
                            <p class="mb-0 text-muted" id="time-part"></p>
                            <script>
								function startTime() {
								  const time = new Date();
								  let h = time.getHours();
								  let m = time.getMinutes();
								  let s = time.getSeconds();
								  m = checkTime(m);
								  s = checkTime(s);
								  document.getElementById('time-part').innerHTML =  h + ":" + m + ":" + s;
								  setTimeout(startTime, 1000);
								}

								function checkTime(i) {
								  if (i < 10) {i = "0" + i};  // add zero in front of numbers < 10
								  return i;
								}
							</script>
                          </div>