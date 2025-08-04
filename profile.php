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
					<div class=" navbar-header">
					<a class="navbar-brand" href="">
					<img src="image/logo/logo.png" alt="brand" height="20">
					</a>
					</div>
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
	
	<div class="row">
	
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
		</div>
		</div>
		
		<div class="row">
		<div class="container">
		
			<div class="row">
			<div class="container">
				<div class="panel panel-primary">
				  <div class="panel-heading"><h3 class="panel-title">Motto</h3></div>
				  <div class="panel-body" style="color:white;">
					<p>TERAMPIL  BERKARYA, BERPRESTASI DAN MANDIRI</p>
				  </div>
				  </div>
				  </div>
		</div>
		
			<div class="row">
			<div class="container">
			<div class="panel panel-primary">
			  <div class="panel-heading"><h3 class="panel-title">Visi</h3></div>
			  <div class="panel-body" style="color:white;">
				<p>Mewujudkan Generasi Pemuda Yang Mandiri, Tangguh, Berakhlak Dan Berkualitas</p>
			  </div>
			  </div>
			</div>
			</div>
			
			<div class="row">
			<div class="container">
				<div class="panel panel-primary">
				  <div class="panel-heading"><h3 class="panel-title">Misi</h3></div>
				  <div class="panel-body" style="color:white;">
					<ul>
						<li>Membangun dan meningkatkan ekonomi produktif</li>
						<li>Kepedulian terhadap lingkungan sosial masyarakat</li>
						<li>Menggalang kemitraan dengan berbagai pihak yang berkompeten dalam masalah  pemuda dan sosial kemasyarakatan</li>
						<li>Mewujudkan kerukunan dan persatuan antar pemuda se RW 06</li>
						<li>Mengangkat nilai-nilai seni dan budaya</li>
						<li>Tanggap terhadap bencana alam..</li>
						<li>Ramah kepada Warga</li>
						<li>Mau Bekerja Keras</li>
					</ul>
				  </div>
				  </div>
				  </div>
		</div>
			
		</div>
		</div>
				
				<div class="row">
				<div class="container">
				<div class="col-md-6">
				<div class="thumbnail">
				<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d495.84039790953193!2d106.85397536481285!3d-6.167811016428564!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5a115555537%3A0x516be072bdac2777!2sIndomaret+Utan+Panjang+III!5e0!3m2!1sid!2sid!4v1432632470873" width="100%" frameborder="0" style="border:0"></iframe> 
				</div>
				</div>
				
				<div class="col-md-6">
				<div class="thumbnail">
				<iframe src="https://www.google.com/maps/embed?pb=!1m0!3m2!1sid!2sid!4v1432632547715!6m8!1m7!1sXZz8-28rpuhBOo99lwQ_PQ!2m2!1d-6.168018!2d106.853952!3f3.2635584428048645!4f-2.473279339240065!5f0.7820865974627469" width="100%" frameborder="0" style="border:0"></iframe>
				</div>
				</div>
				</div>
				</div>
				
		  

	</div>
</div>

<!--Function Notifikasi-->
<?php
echo kritik_saran();
echo login();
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
</body>
</html>