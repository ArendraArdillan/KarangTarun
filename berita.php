<?php
session_start();
include 'db_connect.php';
include 'function.php';
?>

<html>
<head>
<title>KATAR 06</title>
<link rel="icon" href="image/logo/logo.png" sizes="16x16">
<?php echo theme(); ?>
<script src="js/jquery.js"></script>
<script src="js/bootstrap.js"></script>
<script src="js/caption.js"></script>
<script src="js/modal.js"></script>
</head>
<body>
		<nav class="navbar navbar-default navbar-STATIC-top" role="navigation">
			  <div class="container">
					
					<ul class="nav navbar-nav nav-pills">
					  <li ><a href="index.php">Home</a></li>
					  <li><a href="profile.php">Profile</a></li>
					  <li><a href="crew.php">Crew</a></li>
					  <li><a href="gallery.php">Gallery</a></li>
					</ul>
					
					<div class="nav navbar-right">
					<?php echo check_index_form_login(); ?>
				</div>
				</div>
				
		</nav>

<div class="main">
	<div class="container">
	<div class="jumbotron">
			<div class="container">
					<div class="col-md-8">
						<h1>KATAR 06</h1>
						<p>Website Resmi Karang Taruna Utan Panjang 3, RW.06, Jakarta Pusat<br>
						Memberikan pelayanan yang memuaskan untuk warga RW.06<br>
						Untuk menciptakan lingkungan yang aktif , aman, & edukatif</p>
					</div>
						
					<?php echo check_index_kritik_saran(); ?>
			</div>
		</div>
		
		<div class="row">
		<div class="container">
			  <?php echo berita_detail($_GET['id']); ?>			
				
				</div></div>
	
	</div>
</div>
</body>
<!--Function Notifikasi-->
<?php
echo kritik_saran();
echo login();
echo share_berita();
?>
<div id="footer" style="height:auto;">
<div class="container">
<br>
<div class="panel panel-info">
<div class="panel-heading"><b>Team KATAR 06</b></div>
  <div class="panel-body">
   
   <div class="row">
  <?php echo view_crew_index_random(); ?>
</div>
   
   
  </div>
  <div class="panel-footer text-center"><a href="crew.php" style="color:white;">Lihat Lebih banyak crew KATAR 06</a></div>

</div>




<footer>
<p class="text-center">Template by Hafiizhekom</p>
</footer>
</div>
</div>
</html>