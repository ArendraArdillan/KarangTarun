<?php
session_start();
include 'db_connect.php';
include 'function.php';
echo kunci();
if((empty($_SESSION['username'])) OR ($_SESSION['jabatan']!="anggota")){
	echo "<meta http-equiv='refresh' content='0;url=index.php'>"; exit();
}
$sql="SELECT * FROM user WHERE username = '".$_SESSION['username']."'";
$command=mysql_query($sql);
while($userr=mysql_fetch_array($command)){
	$id_user=$userr['id'];
}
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
<script>
$('#post a').click(function (e) {
  e.preventDefault()
  $(this).tab('show')
})
</script>
</head>
<body>
<?php echo edit_crew_anggota(); ?>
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
					
					<ul class="nav navbar-right">
					<?php echo check_index_form_login(); ?>
				</ul>
				</div>
				
		</nav>

<div class="main">
	<div class="container">
	
	<div class="row">
	
		<div class="container">
		<div class="thumbnail">
			<div class="container-fluid">
					<div class="col-md-4">
					
					<div class="row">
						<div class="panel panel-primary">
											<div class="panel-body">
											<?php echo user_image(); ?>
												</div>
										</div>
										</div>
										
										<div class="row">
										<div class="panel panel-primary">
										<div class="panel-heading"><strong>Biodata</strong><button data-toggle="modal" data-target="#editcrew<?php echo $id_user; ?>" type="button" class="btn btn-default pull-right">
  <span class="glyphicon glyphicon-pencil" aria-hidden="true"></span>
</button></div>
											<div class="panel-body" style="padding:0px;">
												<table class="table table-striped">
												<tbody>
													<?php echo user_profile(); ?>
													</tbody>
												</table>
											</div>
										</div>
									</div>
					</div>
					<div class="col-md-8">
					<div>

  <!-- Nav tabs -->
  <ul class="nav nav-tabs nav-justified" role="tablist">
    <li role="presentation" class="active"><a href="#post" aria-controls="post" role="tab" data-toggle="tab" style="color:black;">Post</a></li>
    <li role="presentation"><a href="#acara" aria-controls="acara" role="tab" data-toggle="tab" style="color:black;">Acara</a></li>
    <li role="presentation"><a href="#rapat" aria-controls="rapat" role="tab" data-toggle="tab" style="color:black;">Rapat</a></li>

  <!-- Tab panes -->
  <div class="tab-content">
    <div role="tabpanel" class="tab-pane active" id="post">
		<table class="table">
			<tr><th>Judul</th><th>Date Posted</th><th>Author</th></tr>
			<?php echo post_anggota(); ?>
		</table>
	</div>
	
    <div role="tabpanel" class="tab-pane" id="acara">
	<table class="table">
			<tr><th>Nama Acara</th><th>Waktu</th><th>Tempat</th></tr>
			<?php echo acara_anggota(); ?>
		</table>
	</div>
	
    <div role="tabpanel" class="tab-pane" id="rapat">
	<table class="table">
			<tr><th>Nama Rapat</th><th>Waktu</th><th>Tempat</th></tr>
			<?php echo rapat_anggota(); ?>
		</table>
	</div>
  </div>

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
echo modal_edit_crew();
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