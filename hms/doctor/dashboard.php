<?php
session_start();
error_reporting(0);
include('include/config.php');
include('include/checklogin.php');
check_login();

?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<title>Doctor  | Inicio</title>
		
		<link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
		<link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.min.css">
		<link rel="stylesheet" href="vendor/fontawesome/css/font-awesome.min.css">
		<link rel="stylesheet" href="vendor/themify-icons/themify-icons.min.css">
		<link href="vendor/animate.css/animate.min.css" rel="stylesheet" media="screen">
		<link href="vendor/perfect-scrollbar/perfect-scrollbar.min.css" rel="stylesheet" media="screen">
		<link href="vendor/switchery/switchery.min.css" rel="stylesheet" media="screen">
		<link href="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" media="screen">
		<link href="vendor/select2/select2.min.css" rel="stylesheet" media="screen">
		<link href="vendor/bootstrap-datepicker/bootstrap-datepicker3.standalone.min.css" rel="stylesheet" media="screen">
		<link href="vendor/bootstrap-timepicker/bootstrap-timepicker.min.css" rel="stylesheet" media="screen">
		<link rel="stylesheet" href="assets/css/styles.css">
		<link rel="stylesheet" href="assets/css/plugins.css">
		<link rel="stylesheet" href="assets/css/themes/theme-1.css" id="skin_color" />


	</head>
	<body>
		<div id="app">		
<?php include('include/sidebar.php');?>
			<div class="app-content">
				
						<?php include('include/header.php');?>
						
				<!-- end: TOP NAVBAR -->
				<div class="main-content" >
					<div class="wrap-content container" id="container">
						<!-- start: PAGE TITLE -->
						<section id="page-title">
							<div class="row">
								<div class="col-sm-8">
									<h1 class="mainTitle">Doctor | Inicio</h1>
																	</div>
								<ol class="breadcrumb">
									<li>
										<span>Usuarios</span>
									</li>
									<li class="active">
										<span>Inicio</span>
									</li>
								</ol>
							</div>
						</section>
						<!-- end: PAGE TITLE -->
						<!-- start: BASIC EXAMPLE -->
							<div class="container-fluid container-fullw bg-white">
							<div class="row">
								<div class="col-sm-4">
									<div class="panel panel-white no-radius text-center">
										<div class="panel-body">
											<span class="fa-stack fa-2x"> <i class="fa fa-square fa-stack-2x text-primary"></i> <i class="fa fa-smile-o fa-stack-1x fa-inverse"></i> </span>
											<h2 class="StepTitle">Mi Perfil</h2>
											
											<p class="links cl-effect-1">
												<a href="edit-profile.php">
													Actualizacion de Perfil
												</a>
											</p>
										</div>
									</div>
								</div>

									<div class="container-fluid container-fullw bg-white" style="margin-top:20px;">
										<div class="row">
											<div class="col-md-12">
												<h4>Mis Citas - Últimos días</h4>
												<div class="form-inline" style="margin-bottom:10px;">
													<label style="margin-right:8px;">Desde:</label>
													<input type="date" id="docStart" class="form-control" style="margin-right:6px;">
													<label style="margin-right:8px;">Hasta:</label>
													<input type="date" id="docEnd" class="form-control" style="margin-right:6px;">
													<button id="reloadDoctorChart" class="btn btn-default">Actualizar</button>
												</div>
												<div style="height:300px;">
													<canvas id="doctorAppointmentsChart"></canvas>
												</div>
											</div>
										</div>
									</div>
								<div class="col-sm-4">
									<div class="panel panel-white no-radius text-center">
										<div class="panel-body">
											<span class="fa-stack fa-2x"> <i class="fa fa-square fa-stack-2x text-primary"></i> <i class="fa fa-paperclip fa-stack-1x fa-inverse"></i> </span>
											<h2 class="StepTitle">Mi cita </h2>
										
											<p class="cl-effect-1">
												<a href="appointment-history.php">
													Ver Historial de Cita
												</a>
											</p>
										</div>
									</div>
								</div>
								
							</div>
						</div>
			
					
					
						
						
					
						<!-- end: SELECT BOXES -->
						
					</div>
				</div>
			</div>
			<!-- start: FOOTER -->
	<?php include('include/footer.php');?>
			<!-- end: FOOTER -->
		
			<!-- start: SETTINGS -->
	<?php include('include/setting.php');?>
			
			<!-- end: SETTINGS -->
		</div>
		<!-- start: MAIN JAVASCRIPTS -->
		<script src="vendor/jquery/jquery.min.js"></script>
		<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
		<script src="vendor/modernizr/modernizr.js"></script>
		<script src="vendor/jquery-cookie/jquery.cookie.js"></script>
		<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
		<script src="vendor/switchery/switchery.min.js"></script>
		<!-- end: MAIN JAVASCRIPTS -->
		<!-- start: JAVASCRIPTS REQUIRED FOR THIS PAGE ONLY -->
		<script src="vendor/maskedinput/jquery.maskedinput.min.js"></script>
		<script src="vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>
		<script src="vendor/autosize/autosize.min.js"></script>
		<script src="vendor/selectFx/classie.js"></script>
		<script src="vendor/selectFx/selectFx.js"></script>
		<script src="vendor/select2/select2.min.js"></script>
		<script src="vendor/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
		<script src="vendor/bootstrap-timepicker/bootstrap-timepicker.min.js"></script>
		<!-- end: JAVASCRIPTS REQUIRED FOR THIS PAGE ONLY -->
		<!-- start: CLIP-TWO JAVASCRIPTS -->
		<script src="assets/js/main.js"></script>
		<!-- start: JavaScript Event Handlers for this page -->
		<script src="assets/js/form-elements.js"></script>
		<script>
			jQuery(document).ready(function() {
				Main.init();
				FormElements.init();
			});
		</script>
		<!-- end: JavaScript Event Handlers for this page -->
		<!-- end: CLIP-TWO JAVASCRIPTS -->
		<!-- Chart.js -->
		<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
		<script>
		jQuery(document).ready(function(){
			var doctorChart = null;
			function loadDoctorChart(start, end){
				var params = [];
				params.push('type=days');
				if(start) params.push('start='+encodeURIComponent(start));
				if(end) params.push('end='+encodeURIComponent(end));
				// pass logged-in doctor id from PHP session if available
				var doctorId = <?php echo isset($_SESSION['id'])? (int)$_SESSION['id'] : 0; ?>;
				if(doctorId) params.push('doctorId='+doctorId);
				var url = 'chart-data.php?'+params.join('&');
				fetch(url).then(function(r){ return r.json(); }).then(function(json){
					var ctx = document.getElementById('doctorAppointmentsChart').getContext('2d');
					if(doctorChart) doctorChart.destroy();
					doctorChart = new Chart(ctx, {type:'bar', data:{labels:json.labels||[], datasets:[{label:'Citas', data:json.data||[], backgroundColor:'rgba(75,192,192,0.6)'}]}, options:{responsive:true, maintainAspectRatio:false}});
				}).catch(function(e){ console.error('doctor chart', e); });
			}
			loadDoctorChart();
			jQuery('#reloadDoctorChart').on('click', function(){ loadDoctorChart(jQuery('#docStart').val(), jQuery('#docEnd').val()); });
		});
		</script>
	</body>
</html>
