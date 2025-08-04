<?php
/*Umum*/


function crew(){
if(isset($_GET['id_user'])){
$sql="SELECT * FROM user WHERE id = ".$_GET['id']." ORDER BY crew";
$command=mysql_query($sql);
while($crew=mysql_fetch_array($command)){
echo "<div class='media col-md-6'>
  <div class='pull-left'>
    <a href='#'>
      <img style='width:90px;height:120;' class='media-object' src='".$crew['foto']."' alt='...'>
    </a>
  </div>
  <div class='media-body'>
    <h4 class='media-heading'>".$crew['nama']."</h4>
    ".$crew['nama']." dengan username ".$crew['username']." adalah seorang ".$crew['crew']." pada KATAR 06. ".$crew['nama']." berperan sebagai ".$crew['jabatan']." dalam website ini.
  </div>
</div>";
}
}else{
$sql="SELECT * FROM user ORDER BY crew";
$command=mysql_query($sql);
while($crew=mysql_fetch_array($command)){
echo "<div class='media col-md-6'>
  <div class='pull-left'>
    <a href='#'>
      <img style='width:90px;height:120;' class='media-object' src='".$crew['foto']."' alt='...'>
    </a>
  </div>
  <div class='media-body'>
    <h4 class='media-heading'>".$crew['nama']."</h4>
    ".$crew['nama']." dengan username ".$crew['username']." adalah seorang ".$crew['crew']." pada KATAR 06. ".$crew['nama']." berperan sebagai ".$crew['jabatan']." dalam website ini.
  </div>
</div>";
}
}
}

function slide_banner(){
	$cek=1;
	$sql="SELECT * FROM slide ORDER BY id";
	$command=mysql_query($sql);
	while($slide=mysql_fetch_array($command)){
		if($cek==1){
			$cek=$cek+1;
			echo " <div class='item active'>
      <a href='".$slide['link']."'><img src='image/slide/".$slide['gambar']."' alt='...'></a>
    </div>";
		}else{
			$cek=$cek+1;
			echo "<div class='item'>
      <a href='".$slide['link']."'><img src='image/slide/".$slide['gambar']."' alt='...'></a>
    </div>";
		}
	}
}

function slide_banner_edit(){
	$actual_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
	$sql="SELECT * FROM slide ORDER BY id ASC";
	$command=mysql_query($sql);
	while($slide=mysql_fetch_array($command)){
			echo "<div class='thumbnail'>
			<div class='container-fluid'>
			<div class='row'>
			<img src='../image/slide/".$slide['gambar']."' alt='...' class='img-thumbnail center-block'>
	  </div>
	  <div class='container-fluid'>
	  <div class='row'>
	  <div class='btn-group btn-group-justified' role='group' aria-label='...'>
  
  
  <div class='btn-group' role='group'>
    <a href='".$actual_link."?key=delslide&id=".$slide['id']."' class='btn btn-default' role='button'>Delete</a>
  </div>
  <div class='btn-group' role='group'>
    <button type='button' class='btn btn-default' data-toggle='modal' data-target='#slide".$slide['id']."'>Change</button>
  </div>
  </div>
  </div>
  </div>
  </div>
    </div>";
		}
}

function modal_slide_banner_edit(){
	$actual_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
	$sql="SELECT * FROM slide ORDER BY id ASC";
	$command=mysql_query($sql);
	while($slide=mysql_fetch_array($command)){
		echo "<div class='modal fade' id='slide".$slide['id']."' tabindex='0'>
  <div class='modal-dialog'>
    <div class='modal-content'>
	<form action='".$actual_link."' method='POST' enctype='multipart/form-data'>
      <div class='modal-header'>
        <button type='button' class='close' data-dismiss='modal' aria-label='Close'><span aria-hidden='true'>&times;</span></button>
        <h4 class='modal-title'>Change Image Slide</h4>
      </div>
      <div class='modal-body'>
	  <div class='form-group'>
	  <label>Upload Image</label>
	  <input type='file' name='image_slide'>
	  <p class='text-muted'>* Kosongkan jika tidak ingin mengganti gambar</p>
	  </div>
	  <div class='form-group'>
	  <label>Link</label>
	  <input class='form-control' type='text' name='link_slide' placeholder='Link' value='".$slide['link']."' >
	  </div>
	  <input type='hidden' name='id_slide' value='".$slide['id']."'></div>
		<div class='modal-footer'>
		<button type='submit' class='btn btn-primary' name='slide' value='Upload'>Upload</button>
      </div>
	  </form>
      </div>
    </div>
  </div>
</div>";
}
}


		

function list_album_gallery(){
	$cek_list="none";
	$sql="SELECT * FROM gallery ORDER BY kategori";
	$command=mysql_query($sql);
	while($list=mysql_fetch_array($command)){
		if($cek_list!=$list['kategori']){
			$cek_list=$list['kategori'];
			$cat=convert_kalimat($list['kategori']);
			echo "<li><a href='gallery.php?cat=$cat'>".$list['kategori']."</a></li>";
		}
	}
}
function image_gallery(){
	if(isset($_GET['cat'])){
	$cat=convert_kalimat_reverse($_GET['cat']);
	$sql="SELECT * FROM gallery WHERE kategori = '$cat' ORDER BY id";
	$command=mysql_query($sql);
	while($image=mysql_fetch_array($command)){
		echo "<div class='col-md-3'>
				<div class='thumbnail' id='gallery'>
					<div class='caption text-center' id='caption'>
					<p>".substr($image['keterangan'],0,120)."</p>
					<p class='text-center'><a href='#' type='button' data-toggle='modal' data-target='#image".$image['id']."' class='btn btn-primary btn-xs'>View</a></p>
					</div>
				  <img src='image/gallery/".$image['gambar']."' alt='...'>
				</div></div>";
		}
	}
}

function image_gallery_admin(){
	if(isset($_GET['cat'])){
	$cat=convert_kalimat_reverse($_GET['cat']);
	$sql="SELECT * FROM gallery WHERE kategori = '$cat' ORDER BY id";
	$command=mysql_query($sql);
	while($image=mysql_fetch_array($command)){
		echo "<div class='col-md-3'>
				<div class='thumbnail' id='gallery'>
					<div class='caption text-center' id='caption'>
					<p>".substr($image['keterangan'],0,120)."</p>
					<p class='text-center'><a href='#' type='button' data-toggle='modal' data-target='#image".$image['id']."' class='btn btn-primary btn-xs'>View</a></p>
					</div>
				  <img src='../image/gallery/".$image['gambar']."' alt='...'>
				</div></div>";
		}
	}
}

function umur($birthday){
$count_birth=substr_replace($birthday, '', 4, 1);
$count_birth=substr_replace($bithday, '', 7, 1);
$count_day=substr_replace(date('YYYY-mm-dd'), '', 4, 1);
$count_day=substr_replace(date('YYYY-mm-dd'), '', 7, 1);
$umur=$count_day-$count_birth;
if(strlen($umur)==5){
return substr($umur, 0, 1);
}else if(strlen($umur)==6){
return substr($umur,0, 2);
}else if(substr($umur)==7){
return substr($umur, 0, 3);
}
}

function modal_image_gallery(){
if(isset($_GET['cat'])){
	$cat=convert_kalimat_reverse($_GET['cat']);
	$sql="SELECT * FROM gallery WHERE kategori = '$cat' ORDER BY id";
	$command=mysql_query($sql);
	while($image=mysql_fetch_array($command)){
		echo "<div class='modal fade' id='image".$image['id']."' tabindex='-1'>
  <div class='modal-dialog'>
    <div class='modal-content'>
      <div class='modal-body'>
		<img src='image/gallery/".$image['gambar']."' alt='".$image['gambar']."' style='width:100%;'>
        <div class='caption text-left' style='margin-top:10px;'>
  <p>".$image['keterangan']."<em> -Diupload tanggal ".tgl_detail($image['tanggal_upload'])."</p>			
		</div>
      </div>
    </div>
  </div>
</div>";
		}
	}
}

function modal_image_gallery_admin(){
if(isset($_GET['cat'])){
	$actual_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
	$cat=convert_kalimat_reverse($_GET['cat']);
	$sql="SELECT * FROM gallery WHERE kategori = '$cat' ORDER BY id";
	$command=mysql_query($sql);
	while($image=mysql_fetch_array($command)){
		echo "<div class='modal fade' id='image".$image['id']."' tabindex='-1'>
  <div class='modal-dialog'>
    <div class='modal-content'>
    <div class='modal-content'>
      <div class='modal-body'>
		<img src='../image/gallery/".$image['gambar']."' alt='".$image['gambar']."' style='width:100%;'>
        <div class='caption text-left' style='margin-top:10px;'>
  <p>".$image['keterangan']."<em> -Diupload tanggal ".tgl_detail($image['tanggal_upload'])."</p>			
		</div></div>
		<div class='modal-footer'>
        <a href='#' type='button' data-toggle='modal' data-target='#edit".$image['id']."' class='btn btn-default'>Edit</a>
        <a href='".$actual_link."&key=delimage&id=".$image['id']."' type='button' class='btn btn-danger'>Delete</a>
      </div>
      </div>
    </div>
  </div>
</div>";
		}
	}
}

function modal_edit_image(){
	if(isset($_GET['cat'])){
		$actual_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
		$cat=convert_kalimat_reverse($_GET['cat']);
	$sql="SELECT * FROM gallery WHERE kategori = '$cat' ORDER BY id";
	$command=mysql_query($sql);
	while($image=mysql_fetch_array($command)){
		echo "<div class='modal fade' id='edit".$image['id']."' tabindex='0'>
  <div class='modal-dialog'>
    <div class='modal-content'>
	<form action='".$actual_link."' method='POST'>
      <div class='modal-header'>
        <button type='button' class='close' data-dismiss='modal' aria-label='Close'><span aria-hidden='true'>&times;</span></button>
        <h4 class='modal-title'>Edit</h4>
      </div>
      <div class='modal-body'>
	  <textarea class='form-control' rows='3' name='edit'>".$image['keterangan']."</textarea>
		<input type='hidden' name='id' value='".$image['id']."'>
		</div>
		<div class='modal-footer'>
		<button type='submit' class='btn btn-primary' name='edit_save' value='Save'>Save</button>
      </div>
	  </form>
      </div>
    </div>
  </div>
</div>";
	}
}
}

function modal_edit_crew(){
		$actual_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
	$sql="SELECT * FROM user ORDER BY id";
	$command=mysql_query($sql);
	while($crew=mysql_fetch_array($command)){
		echo "<div class='modal fade' id='editcrew".$crew['id']."' tabindex='0'>
  <div class='modal-dialog'>
    <div class='modal-content'>
	<form action='".$actual_link."' method='POST' enctype='multipart/form-data'>
      <div class='modal-header'>
        <button type='button' class='close' data-dismiss='modal' aria-label='Close'><span aria-hidden='true'>&times;</span></button>
        <h4 class='modal-title'>Edit</h4>
      </div>
      <div class='modal-body'>
	  <div class='form-group'><label>Nama</label>
								<input type='text' class='form-control' placeholder='Nama' name='nama_anggota' value='".$crew['nama']."' required>
								</div>
								<div class='form-group'>
								<label>Username</label>
								<input type='text' class='form-control' id='disabledInput' placeholder='Username' name='username_anggota' value='".$crew['username']."' disabled>
								</div>
								<div class='form-group'>
								<label>Password</label>
								<input type='password' class='form-control' placeholder='Password' name='password_anggota' value='".$crew['password']."' required>
								</div>
								<div class='form-group'>
								<label>Password Lagi</label>
								<input type='password' class='form-control' placeholder='Ulangi Password' name='ulangi_password_anggota' value='".$crew['password']."' required>
								</div>
								<div class='form-group'>
								<label>Foto</label>
								<input type='file' name='foto_anggota'>
								*Biarkan kosong jika tidak ingin memperbarui gambar
								</div>
								<div class='form-group'>
								<label>Sebagai</label>
								<select required class='form-control' name='sebagai_anggota' >
								<option value='' disabled selected>Sebagai</option> 
								<option value='admin' ";if($crew['jabatan']=="admin"){echo "selected='selected'";} echo ">Admin</option>
								<option value='anggota' ";if($crew['jabatan']=="anggota"){echo "selected='selected'";} echo ">Anggota</option>
								<option value='staff' ";if($crew['jabatan']=="staff"){echo "selected='selected'";} echo ">Staff</option>
								</select>
								</div>
								
								<div class='form-group'>
								<label>Jabatan</label>
								<select required class='form-control' name='jabatan_anggota' >
								<option value='' disabled selected>Jabatan</option> 
								<option value='Anggota'"; if($crew['crew']=="Anggota"){echo "selected='selected'";} echo ">Anggota</option>
								<option value='Bendahara' "; if($crew['crew']=="Bendahara"){echo "selected='selected'";} echo ">Bendahara</option>
								<option value='Sekretaris' "; if($crew['crew']=="Sekretaris"){echo "selected='selected'";} echo ">Sekretaris</option>
								<option value='Risma' "; if($crew['crew']=="Risma"){echo "selected='selected'";} echo ">Seksi Humas</option>
								<option value='Seksi Olahraga' "; if($crew['crew']=="Seksi Olahraga"){echo "selected='selected'";} echo ">Seksi Olahraga</option>
								<option value='Seksi Humas' "; if($crew['crew']=="Seksi Humas"){echo "selected='selected'";} echo ">Seksi Humas</option>
								<option value='Seksi Dokumentasi' "; if($crew['crew']=="Seksi Dokumentasi"){echo "selected='selected'";} echo ">Seksi Dokumentasi</option>
								<option value='Seksi Keamanan'"; if($crew['crew']=="Seksi Keamanan"){echo "selected='selected'";} echo ">Seksi Keamanan</option>
								</select>
								</div>
		<input type='hidden' name='id' value='".$crew['id']."'>
		</div>
		<div class='modal-footer'>
		<button type='submit' class='btn btn-primary' name='edit_crew' value='Save'>Save</button>
      </div>
	  </form>
      </div>
    </div>
  </div>
</div>";
	}

}

function modal_foto_crew(){
	$sql="SELECT * FROM user ORDER BY id";
	$command=mysql_query($sql);
	while($image=mysql_fetch_array($command)){
		echo "<div class='modal fade' id='fotocrew".$image['id']."' tabindex='0'>
  <div class='modal-dialog'>
    <div class='modal-content'>
      <div class='modal-header'>
        <button type='button' class='close' data-dismiss='modal' aria-label='Close'><span aria-hidden='true'>&times;</span></button>
        <h4 class='modal-title'>Foto ".$image['nama']."</h4>
      </div>
      <div class='modal-body'>
	 <img src='../".$image['foto']."' style='width:100%;'>
        
		</div>
		<div class='modal-footer'>
		<button type='submit' class='btn btn-primary' name='edit_save' value='Save'>Save</button>
      </div>
      </div>
    </div>
  </div>
</div>";
	
}
}

function edit_gallery(){
	if(isset($_POST['edit_save'])){
		$id=$_POST['id'];
		$text=$_POST['edit'];
		$sql="UPDATE gallery SET keterangan = '".$text."' WHERE id = ".$id."";
		if(mysql_query($sql)){
			echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil Mengedit</div>";
		} else{
			echo "<div class='alert alert-danger' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Gagal Mengedit</div>";
		}
	}
}

function edit_crew_admin(){
	if(isset($_POST['edit_crew'])){
		$id=$_POST['id'];
		$nama=$_POST['nama_anggota'];
		$password=$_POST['password_anggota'];
		$password2=$_POST['ulangi_password_anggota'];
		$sebagai=$_POST['sebagai_anggota'];
		$jabatan=$_POST['jabatan_anggota'];
		
		if($password==$password2){
			if(!empty($_FILES['foto_anggota']['name'])){
				$target_dir="../foto/";
	$picture_name=$_FILES['foto_anggota']['name'];
	$picture_size =$_FILES['foto_anggota']['size'];
	$picture_tmp =$_FILES['foto_anggota']['tmp_name'];
	$picture_type=$_FILES['foto_anggota']['type'];
	$type=".".pathinfo($_FILES['foto_anggota']['name'],PATHINFO_EXTENSION)."";
				if ($picture_type == "image/jpeg" || 
					$picture_type == "image/png"  ||
					$picture_type == "image/gif"  ||
					$picture_type == "image/jpg" 
					){
	
	$name=$username;
	$upload_gambar=$target_dir."".$name."".$type."";
	
		if(move_uploaded_file($picture_tmp, $upload_gambar)){
				$sql="UPDATE user SET nama='$nama', password='$password', jabatan='$sebagai', crew='$jabatan', foto='foto/".$name."".$type."' WHERE id='$id'";
				if(mysql_query($sql)){
					echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>".$upload_gambar."</div>";
				}
		}
		}
		else{echo "<div class='alert alert-danger' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Foto harus berektensi jpeg/jpg/gif/png </div>";}
}else{
	
	$sql="UPDATE user SET nama='$nama', password='$password', jabatan='$sebagai', crew='$jabatan' WHERE id='$id'";
	if(mysql_query($sql)){echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil</div>";}
		}
		}else{
		echo "<div class='alert alert-danger' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Password Tidak Sama</div>";
	}
}
}

function edit_crew_anggota(){
	if(isset($_POST['edit_crew'])){
		$id=$_POST['id'];
		$nama=$_POST['nama_anggota'];
		$password=$_POST['password_anggota'];
		$password2=$_POST['ulangi_password_anggota'];
		$sebagai=$_POST['sebagai_anggota'];
		$jabatan=$_POST['jabatan_anggota'];
		
		if($password==$password2){
			if(!empty($_FILES['foto_anggota']['name'])){
				$target_dir="foto/";
	$picture_name=$_FILES['foto_anggota']['name'];
	$picture_size =$_FILES['foto_anggota']['size'];
	$picture_tmp =$_FILES['foto_anggota']['tmp_name'];
	$picture_type=$_FILES['foto_anggota']['type'];
	$type=".".pathinfo($_FILES['foto_anggota']['name'],PATHINFO_EXTENSION)."";
				if ($picture_type == "image/jpeg" || 
					$picture_type == "image/png"  ||
					$picture_type == "image/gif"  ||
					$picture_type == "image/jpg" 
					){
	
	$name=$username;
	$upload_gambar=$target_dir."".$name."".$type."";
	
		if(move_uploaded_file($picture_tmp, $upload_gambar)){
				$sql="UPDATE user SET nama='$nama', password='$password', jabatan='$sebagai', crew='$jabatan', foto='foto/".$name."".$type."' WHERE id='$id'";
				if(mysql_query($sql)){
					echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>".$upload_gambar."</div>";
				}
		}
		}
		else{echo "<div class='alert alert-danger' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Foto harus berektensi jpeg/jpg/gif/png </div>";}
}else{
	
	$sql="UPDATE user SET nama='$nama', password='$password', jabatan='$sebagai', crew='$jabatan' WHERE id='$id'";
	if(mysql_query($sql)){echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil</div>";}
		}
		}else{
		echo "<div class='alert alert-danger' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Password Tidak Sama</div>";
	}
}
}

function upload_slide_image(){
	if(isset($_POST['slide'])){
	if(!empty($_FILES['image_slide']['name'])){
		$name=$_POST['id_slide'];
		$link=$_POST['link_slide'];
				$target_dir="../image/slide/";
	$picture_name=$_FILES['image_slide']['name'];
	$picture_size =$_FILES['image_slide']['size'];
	$picture_tmp =$_FILES['image_slide']['tmp_name'];
	$picture_type=$_FILES['image_slide']['type'];
	$type=".".pathinfo($_FILES['image_slide']['name'],PATHINFO_EXTENSION)."";
				if ($picture_type == "image/jpeg" || 
					$picture_type == "image/png"  ||
					$picture_type == "image/gif"  ||
					$picture_type == "image/jpg" 
					){
	
	
	$upload_gambar=$target_dir."".$name."".$type."";
	
		if(move_uploaded_file($picture_tmp, $upload_gambar)){
				$sql="UPDATE slide SET gambar='".$name."".$type."', link='".$link."' WHERE id='$name'";
				if(mysql_query($sql)){
					echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil</div>";
				}
		}
		}
		else{echo "<div class='alert alert-danger' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Foto harus berektensi jpeg/jpg/gif/png </div>";}
}else{
	$name=$_POST['id_slide'];
	$link=$_POST['link_slide'];
	$sql2="UPDATE slide SET link='".$link."' WHERE id='$name'";
				if(mysql_query($sql2)){
					echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil Mengedit</div>";
				}
}
}else if(isset($_POST['addslide'])){
	
	if(!empty($_FILES['image_slide']['name'])){
		$link=$_POST['link_slide'];
				$target_dir="../image/slide/";
	$picture_name=$_FILES['image_slide']['name'];
	$picture_size =$_FILES['image_slide']['size'];
	$picture_tmp =$_FILES['image_slide']['tmp_name'];
	$picture_type=$_FILES['image_slide']['type'];
	$type=".".pathinfo($_FILES['image_slide']['name'],PATHINFO_EXTENSION)."";
				if ($picture_type == "image/jpeg" || 
					$picture_type == "image/png"  ||
					$picture_type == "image/gif"  ||
					$picture_type == "image/jpg" 
					){
	
	$sqll="SELECT * FROM slide ORDER BY id DESC LIMIT 1";
	$commandd=mysql_query($sqll);
	while($nama=mysql_fetch_array($commandd)){
		$name=$nama['id']+1;
	}
	$upload_gambar=$target_dir."".$name."".$type."";
	
		if(move_uploaded_file($picture_tmp, $upload_gambar)){
				$sql="INSERT INTO slide (gambar, link) VALUES('".$name."".$type."', '$link')";
				if(mysql_query($sql)){
					echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil Menambah Slide</div>";
				}
		}
	
		}
		else{echo "<div class='alert alert-danger' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Foto harus berektensi jpeg/jpg/gif/png </div>";}
}
}
}


function view_crew_index_random(){
	
		$sql="SELECT * FROM user ORDER BY RAND() LIMIT 6";
		$command=mysql_query($sql);
		While($crew=mysql_fetch_array($command)){
		echo "<div class='col-xs-4 col-md-2'>
			<a href='#' class='thumbnail'>
			  <img src='".$crew['foto']."' alt='".$crew['username']."' id='crew'>
			</a>
			<div class='text-center'>
			<h3 style='color:white;'>".$crew['nama']."</h3>
			</div>
		  </div>";
		}
}

function option_kategori_image(){
	$cek="none";
	$sql="SELECT kategori FROM gallery ORDER BY kategori";
	$command=mysql_query($sql);
	while($option=mysql_fetch_array($command)){
		if($cek!=$option['kategori']){
			$cek=$option['kategori'];
		echo "<option>".$option['kategori']."</option>";
		}
		
			
	}
}

function berita_detail($id){
	$sql="SELECT * FROM berita WHERE id = $id";
	$command=mysql_query($sql);
	while($berita=mysql_fetch_array($command)){
		$tgl=tgl_detail($berita['date_posted']);
		$link="http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
		echo "<div class='page-header'>
  <h1>".$berita['judul']."</h1>
</div>
		  
			<p>".$berita['isi']."</p>
		  
		  <div class='thumbnail' style='color:white;'>Diposkan oleh ".$berita['author']." pada tanggal $tgl<div class='pull-right'>
		  <a type='button' class='btn-circle-micro pull-right' href='http://www.facebook.com/share.php?u=$link' target='_blank'>
		  <img class='sosmed' src='image/logo/facebook32.png'>
		  </a>
		  <a type='button' class='btn-circle-micro pull-right' href='http://twitter.com/share?text=$link' target='_blank'>
		  <img class='sosmed' src='image/logo/twitter32.png'>
		  </a>
		  <a type='button' class='btn-circle-micro pull-right' href='https://plusone.google.com/_/+1/confirm?url=$link' target='_blank'>
		  <img class='sosmed' src='image/logo/googleplus32.png'>
		  </a>
		  </div></div>
		  </div>";
}
}

function berita_detail_admin($id){
	$sql="SELECT * FROM berita WHERE id = $id";
	$command=mysql_query($sql);
	while($berita=mysql_fetch_array($command)){
		$sql2="SELECT * FROM acara WHERE nama_acara ='".$berita['judul']."'";
		$query2=mysql_query($sql2);
		if($acara=mysql_fetch_array($query2)){
		$tgl=tgl_detail($berita['date_posted']);
		$link="http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
		echo "<div class='row pull-right'>
			<a class='btn btn-primary'>Print</a>
			<a class='btn btn-primary'>Lihat</a>
			</div><br><br><div class='row'><table class='table'>
			<tr><td>Nama Acara</td><td>".$berita['judul']."</td></tr>
			<tr><td>Waktu</td><td>".$acara['waktu']."</td></tr>
			<tr><td>Tempat</td><td>".$acara['tempat']."</td></tr>
			</table></div>";
		}
}
}

function berita(){
	$sql="SELECT * FROM berita ORDER BY date_posted DESC LIMIT 6";
	$command=mysql_query($sql);
	while($berita=mysql_fetch_array($command)){
		$view=substr($berita['isi'], 0, 100);
		$tgl=tgl_detail($berita['date_posted']);
		
		echo "<div class='col-md-4'>
				<small><span class='g 	lyphicon glyphicon-info-sign'></span> $tgl</small>
					<div class='thumbnail'>
					  <div class='caption'>
						<h3 style='color:white;'>".$berita['judul']."</h3>
						<p style='color:white;'>$view</p>
						<p><a href='berita.php?id=".$berita['id']."' class='btn btn-default' role='button'>Readmore</a> <a data-toggle='modal' data-target='#berita".$berita['id']."' class='btn btn-default' role='button'>Share</a></p>
					  </div>
					</div>
					</div>";
	}
}
function share_berita(){
$sql="SELECT * FROM berita ORDER BY date_posted DESC LIMIT 6";
	$command=mysql_query($sql);
	while($berita=mysql_fetch_array($command)){
		$view=substr($berita['isi'], 0, 100);
		$link="http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
		echo "<div class='modal fade' id='berita".$berita['id']."' tabindex='-1'>
  <div class='modal-dialog'>
    <div class='modal-content'>
      <div class='modal-header'>
        <button type='button' class='close' data-dismiss='modal' aria-label='Close'><span aria-hidden='true'>&times;</span></button>
        <h4 class='modal-title'>Share</h4>
      </div>
      <div class='modal-body'>
        <ul class='nav nav-pills nav-stacked'>
		  <li><a href='http://www.facebook.com/share.php?u=".$link."'>Facebook</a></li>
		</ul>
      </div>
    </div>
  </div>
</div>";
	}
}

function upload_picture(){
	
	if(isset($_POST['gambar'])){
		if((!empty($_POST['kategori_new'])) XOR (!empty($_POST['kategori_option']))){
			if(!empty($_FILES['foto']['tmp_name'])){
				if(empty($_POST['kategori_new'])){
					$kategori=$_POST['kategori_option'];
				}else{
					$kategori=$_POST['kategori_new'];
				}
		foreach($_FILES['foto']['tmp_name'] as $key => $tmp_name) {
			$error=0;
			$date=date('Y-m-d');
	$target_dir="../image/gallery/";
	$picture_name=$_FILES['foto']['name'][$key];
	$picture_size =$_FILES['foto']['size'][$key];
	$picture_tmp =$_FILES['foto']['tmp_name'][$key];
	$picture_type=$_FILES['foto']['type'][$key];
	$type=".".pathinfo($_FILES['foto']['name'][$key],PATHINFO_EXTENSION)."";
	$name=basename($_FILES['foto']['name'][$key], $type);
															if (
																$picture_type == "image/jpeg" || 
																$picture_type == "image/png"  ||
																$picture_type == "image/gif"  ||
																$picture_type == "image/jpg" 
																){
																	
		$sql="SELECT * FROM gallery";
		$command=mysql_query($sql);
		$c=1;
		while($foto=mysql_fetch_array($command)){
			$cek_ext_name_parent=substr($foto['gambar'], -4);
			$name_parent=basename($foto['gambar'], $cek_ext_name_parent);
			while($name==$name_parent){
				$checkin=substr($name, -1);
				if(
				($checkin=="1") ||
				($checkin=="2") ||
				($checkin=="3") ||
				($checkin=="4") ||
				($checkin=="5") ||
				($checkin=="6") ||
				($checkin=="7") ||
				($checkin=="8") ||
				($checkin=="9") ||
				($checkin=="0")
				){ 
					$name=substr_replace($name, $c, -1, 1);
					$c=$c+1;
				}else{
				$name=$name."_".$c."";
				}	
				}
		}
		
		$upload_gambar=$target_dir."".$name."".$type."";
		if(move_uploaded_file($picture_tmp, $upload_gambar)){
			$sqll="INSERT INTO gallery (gambar, kategori, tanggal_upload) VALUES ('".$name."".$type."', '".$kategori."', '$date')";
			$commandd=mysql_query($sqll);
			echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil Upload  Gambar!</div>";
			$modal_ket[]=$name."".$type."";
		}else{
			$error=$error+1;
			echo "<div class='alert alert-danger' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Gagal Upload!</div>";
		}
		
	}else{
		echo "<div class='alert alert-danger' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Gambar harus PNG/JPEG/JPG. Ada gambar yang bukan PNG/JPEG/JPG</div>";
		break;
	}
		
}
					
			}else{
				echo "<div class='alert alert-danger' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Harus ada yang diupload!</div>";
		
			}
		}else{
			echo "<div class='alert alert-danger' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Kategori salah!</div>";
		}
		
		if(!empty($modal_ket)){
			$actual_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
		
			echo "<div class='modal fade' id='automodal' tabindex='-1'>
  <div class='modal-dialog'>
    <div class='modal-content'>
	  <form method='POST' action='".$actual_link."'> 
      <div class='modal-header'>
        <h4 class='modal-title'>Tambahkan Keterangan</h4>
      </div>
      <div class='modal-body'>
	  <div class='container-fluid'>
	  <div class='row'>";
		foreach ($modal_ket as $ket){
			echo "<div class='col-md-4'>
			<div class='thumbnail' style='background:white;'>
			<div class='form-group'>
				<img id='ket_gambar' src='../image/gallery/".$ket."' alt='".$ket."' style='width:100%;'>
				</div>
				<div class='form-group' style='margin-bottom:0px;'>
				<textarea id='ket' name='ket[]' style='width:100%;height:100px;' rows='12' class='form-control'  required>
</textarea>
</div>
<input type='hidden' name='gmbr[]' value='$ket'>
</div>
				</div>";
		}
		echo "</div>
    </div>
	
  </div>
   <div class='modal-footer'>
    <input type='submit' class='btn btn-primary' name='ket_submit' value='Save Changes'>
	</div>
	</form>
   </div>
</div>
</div>";
		}
	}
}

function update_ket(){
if(isset($_POST['ket_submit'])){
$gmbr=$_POST['gmbr'];
foreach($_POST['ket'] as $index => $keterangan){
$sqlket="UPDATE gallery SET keterangan = '$keterangan' WHERE gambar= '".$gmbr[$index]."'";
if(mysql_query($sqlket)){
echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil menambahkan keterangan</div>";
}
}
}
}

function option_tahun(){
	$tahun=date('Y');
	for($a=2012;$tahun>=$a;$a++){
		echo "<option value=".$a.">".$a."</option>";
	}
	}
	
function convert_kalimat($string){
	$kalimat=strtolower($string);
	$char=strlen($kalimat);
		for($a=0;$a<=$char;$a++){
			if(substr($kalimat, $a, 1)==" "){
				$kalimat=substr_replace($kalimat, '_', $a, 1);
			}
		}
	
	return $kalimat;
}
function convert_kalimat_reverse($string){
	$kalimat=strtoupper($string);
		$char=strlen($kalimat);
		for($a=0;$a<=$char;$a++){
			if(substr($kalimat, $a, 1)=="_"){
				$kalimat=substr_replace($kalimat, ' ', $a, 1);
			}
	}

return $kalimat;
}
function usernametoname($username){
	$sql="SELECT * FROM user WHERE username = '$username'";
	$command=mysql_query($sql);
	while($nama=mysql_fetch_array($command)){
		$call=$nama['nama'];
	}
	return $call;
}
function usernametocrew($username){
	$sql="SELECT * FROM user WHERE username = '$username'";
	$command=mysql_query($sql);
	while($nama=mysql_fetch_array($command)){
		$call=$nama['crew'];
	}
	return $call;
}
function jam($time){
	$jam=substr($time, 0, 2);
	$menit=substr($time, 3, 2);
	return $jam.":".$menit."";
}
function tgl_angka($date){
$tahun=substr($date, 0, 4);
$bulan=substr($date, 5, 2);
$tanggal=substr($date, 8, 2);
return $tanggal."/".$bulan."/".$tahun."";
}
function tgl_detail($date){
$tahun=substr($date, 0, 4);
$bulan=bulan(substr($date, 5, 2));
$tanggal=substr($date, 8, 2);
return $tanggal." ".$bulan." ".$tahun."";
}
function bulan($tgl){
	$bulan=$tgl;
	switch ($bulan) {
		case "01":
			$bulan = "Januari";
			break;
		case "02":
			$bulan = "Febuari";
			break;
		case "03":
			$bulan = "Maret";
			break;
		case "04":
			$bulan = "April";
			break;
		case "05":
			$bulan = "Mei";
			break;
		case "06":
			$bulan = "Juni";
			break;
		case "07":
			$bulan = "Juli";
			break;
		case "08":
			$bulan = "Agustus";
			break;
		case "09":
			$bulan = "September";
			break;
		case "10":
			$bulan = "Oktober";
			break;
		case "11":
			$bulan = "November";
			break;
		case "12":
			$bulan = "Desember";
			break;
		default:
			echo "Error Bulan!!";echo "<meta http-equiv='refresh' content='1;url=index.php'>";	

			
	}
	return $bulan;
}
function kunci(){
	if(isset($_GET['key'])){
		if($_GET['key']=="out"){echo logout();}
		else if(($_GET['key']=="delnotiffeedback") AND (isset($_GET['id']))){$sql="UPDATE saran_kritik SET cek=1 WHERE id ='".$_GET['id']."'";mysql_query($sql);}
		else if(($_GET['key']=="delnotifpesan") AND (isset($_GET['id']))){$sql="UPDATE pesan SET cek=1 WHERE id ='".$_GET['id']."'";mysql_query($sql);}
		else if(($_GET['key']=="delarsip") AND (isset($_GET['id']))){$sql="DELETE FROM arsip WHERE id ='".$_GET['id']."'";if(mysql_query($sql)){echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil Menghapus</div>";}else{echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Gagal Menghapus</div>";}}
		else if(($_GET['key']=="delacara") AND (isset($_GET['id']))){$sql="DELETE FROM acara WHERE id ='".$_GET['id']."'";
																	$sql2="DELETE FROM berita WHERE parent_id ='".$_GET['id']."' AND parent_type = 'Acara'";
																	$sql3="DELETE FROM arsip WHERE parent_id ='".$_GET['id']."' AND parent_type = 'Acara'";
																	if(mysql_query($sql) AND mysql_query($sql2) AND mysql_query($sql3)){echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil Menghapus</div>";}else{echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Gagal Menghapus</div>";}}
		else if(($_GET['key']=="delrapat") AND (isset($_GET['id']))){$sql="DELETE FROM rapat WHERE id ='".$_GET['id']."'";
																	$sql2="DELETE FROM berita WHERE parent_id ='".$_GET['id']."' AND parent_type = 'Rapat'";
																	$sql3="DELETE FROM arsip WHERE parent_id ='".$_GET['id']."' AND parent_type = 'Rapat'";
																	if(mysql_query($sql) AND mysql_query($sql2) AND mysql_query($sql3)){echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil Menghapus</div>";}else{echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Gagal Menghapus</div>";}}
		else if(($_GET['key']=="delpost") AND (isset($_GET['id']))){$sql="DELETE FROM berita WHERE id ='".$_GET['id']."'";if(mysql_query($sql)){echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil Menghapus</div>";}else{echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Gagal Menghapus</div>";}}
		else if(($_GET['key']=="delcrew") AND (isset($_GET['id']))){$sql="DELETE FROM user WHERE id ='".$_GET['id']."'";if(mysql_query($sql)){echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil Menghapus</div>";}else{echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Gagal Menghapus</div>";}}
		else if(($_GET['key']=="delimage") AND (isset($_GET['id']))){$sql="DELETE FROM gallery WHERE id ='".$_GET['id']."'";if(mysql_query($sql)){echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil Menghapus</div>";}else{echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Gagal Menghapus</div>";}}
		else if(($_GET['key']=="deldanadetail") AND (isset($_GET['id'])) AND (isset($_GET['date']))){$sql0="DELETE FROM dana_".$_GET['date']." WHERE id ='".$_GET['id']."'";if(mysql_query($sql0)){echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil Menghapus</div>";}else{echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Gagal Menghapus</div>";}}
		else if(($_GET['key']=="deldonasidetail") AND (isset($_GET['id'])) AND (isset($_GET['date']))){$sql0="DELETE FROM donasi_".$_GET['date']." WHERE id ='".$_GET['id']."'";if(mysql_query($sql0)){echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil Menghapus</div>";}else{echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Gagal Menghapus</div>";}}
		else if(($_GET['key']=="delslide") AND (isset($_GET['id']))){$sql="DELETE FROM slide WHERE id ='".$_GET['id']."'";if(mysql_query($sql)){echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil Menghapus</div>";}else{echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Gagal Menghapus</div>";}}
		else if(($_GET['key']=="notifclear") AND (isset($_GET['id']))){notifclear($_GET['id']);}
		else if($_GET['key']=="notifclearall"){notifclearall();}
		else if($_GET['key']=="pesanclearall"){pesanclearall();}
		else if($_GET['key']=="feedbackclearall"){feedbackclearall();}
	}
}
function logout(){
	session_destroy();
	setcookie("jabatan","admin",time()-3600);
	setcookie("username", $_SESSION['username'], time()-3600);
		echo "<meta http-equiv='refresh' content='1;url=index.php'>";
}
function notifclearall(){
	$sql="UPDATE pemberitahuan SET cek = 1 WHERE cek = 0";
			mysql_query($sql);
}
function notifclear($id){
	$sql="UPDATE pemberitahuan SET cek = 1 WHERE id = $id";
			mysql_query($sql);
}
function pesanclearall(){
	$sql="UPDATE pesan SET cek = 1 WHERE kepada = '".$_SESSION['username']."'";
			mysql_query($sql);
}
function feedbackclearall(){
	$sql="UPDATE saran_kritik SET cek = 1 WHERE kepada = '".$_SESSION['jabatan']."'";
			mysql_query($sql);
}

function cek_jabatan(){
$sql="SELECT * FROM user WHERE username = '".$_SESSION['username']."'";	
$command=mysql_query($sql);
if($data=mysql_fetch_array($command)){
	if($data['jabatan']=="admin"){return 1;}
	if($data['jabatan']=="staff"){return 2;}
	if($data['jabatan']=="anggota"){return 0;}
	}
}

function get_menu($data, $parent = 0) {
	static $i = 1;
	$tab = str_repeat("\t\t", $i);
	if (isset($data[$parent])) {
		$html = "\n$tab<ul>";
		$i++;
		foreach ($data[$parent] as $v) {
			$child = get_menu($data, $v->id);
			$html .= "\n\t$tab<li>";
			$html .= '<a href="'.$v->url.'">'.$v->title.'</a>';
			if ($child) {
				$i--;
				$html .= $child;
				$html .= "\n\t$tab";
			}
			$html .= '</li>';
		}
		$html .= "\n$tab</ul>";
		return $html;
	} else {
		return false;
	}
}
function save_log(){
	if(isset($_SESSION['username'])){
		return 1;
	}else{return 0;}
}

function kritik_saran(){
	if(isset($_POST['saran'])){
		if((empty($_POST['nama'])) OR (empty($_POST['email'])) OR (empty($_POST['isi'])) OR (empty($_POST['tujuan']))){
			echo "<div class='alert alert-danger' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Tidak boleh ada yang kosong!</div>";
		}else{
		$date_send=date('Y-m-d');
		$time_send=date('H:i');
		
			$sql="INSERT INTO saran_kritik (nama, kepada, dari, isi, date_send, time_send) VALUES ('".$_POST['nama']."','".$_POST['tujuan']."','".$_POST['email']."','".$_POST['isi']."', '$date_send', '$time_send')";
			if(mysql_query($sql)){
				echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Terkirim, Terima kasih!</div>";
			}
		}
	}
}
function login(){
	if(isset($_POST['login'])){
	if(!empty($_POST['username'])){
	if(!empty($_POST['password'])){
		$username=$_POST['username'];
		$password=$_POST['password'];

		

		$query = "SELECT * FROM user WHERE username = '$username'";
		$hasil = mysql_query($query);
		$data=mysql_fetch_array($hasil);
		$jumlah=mysql_num_rows($hasil);


		$id_user=$data['id'];
		$nama_user=$data['nama'];

		if($jumlah == 0)
		 {
		echo "<div class='alert alert-danger' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Username tidak terdaftar!</div>";
		 }
		 else
		{
		if ($data['password'] == $password)
		{	
			
			$_SESSION['username']=$username;
			$_SESSION['jabatan']=$data['jabatan'];
			setcookie("username_cookies",$username,time()+3600);
			if(($data['jabatan']=="admin") OR ($data['jabatan']=="staff")){
				echo "<meta http-equiv='refresh' content='0;url=admin/index.php'>";
			}
		}

		else
		{
		echo "<div class='alert alert-danger' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Password anda salah!</div>";
		}
}
	}else{
		echo "<div class='alert alert-danger' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Password tidak boleh kosong!</div>";
	}
}else{
	echo "<div class='alert alert-danger' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Username tidak boleh kosong!</div>";
}
}
}

function check_index_form_login(){
	if(save_log()==0){
		echo "<form class='nav navbar-form' method='post' action='index.php'>
					<input type='text' placeholder='Username' name='username'>
					<input type='password' placeholder='Password' name='password'>
					<div class='btn-group'>
					<input value='Login' name='login' type='submit' class='btn btn-default'>
					</div>
					</form>";
	}else{
		if(cek_jabatan()==0){$link = 'user.php';}else{$link = 'admin/index.php';}
		echo "<li class='dropdown'>
                    <a style='color:white;background-color:transparent;' href='#' class='dropdown-toggle' data-toggle='dropdown'><span class='glyphicon glyphicon-cog'></span> <b class='caret'></b></a>
                    <ul class='dropdown-menu'>
                        <li>
                            <a href='".$link."'><span class='glyphicon glyphicon-wrench' aria-hidden='true'></span> Panel</a>
                        </li>
                        <li class='divider'></li>
                        <li>
                            <a href='pesan.php'><span class='glyphicon glyphicon-envelope' aria-hidden='true'></span> Pesan</a>
                        </li>
						<li class='divider'></li>
						
						<li>
                            <a href='index.php?key=out'><span class='glyphicon glyphicon-off' aria-hidden='true'></span> Log Out</a>
                        </li>
                    </ul>";
	}
}
function check_index_col_md_kritik_saran(){
	if(save_log()==0){
		echo "col-md-8";
	}else{
		echo "col-md-12";
	}
}
function check_index_kritik_saran(){
	if(save_log()==0){
		echo "<div class='col-md-4'>
						<div class='panel panel-default'>
							<div class='panel-body'>
								<form method='post'>
								<div class='form-group' method='post' action='index.php'>
								<input type='nama' name='nama' class='form-control' placeholder='Nama Lengkap' maxlength='20'></div>
								<div class='form-group'>
								<input type='email' name='email' class='form-control' placeholder='E-Mail'></div>
								<div class='form-group'><select required class='form-control' name='tujuan'>
								<option value='' disabled selected>Kepada</option>
								<option value='admin'>Web Developer</option>
								<option value='staff'>Staff Karang Taruna</option>
								</select></div>
								<div class='form-group'>
								<textarea placeholder='Masukan Saran & Kritik' style='color:black;width:100%;' name='isi' ></textarea></div>
								<input type='submit' class='btn btn-default' value='Submit' name='saran'>
								</form>
							</div>
						</div>
					</div>";
	}
}


/*admin*/

function jumlah_feedback(){
$sql="SELECT * FROM saran_kritik";
$command=mysql_query($sql);
return mysql_num_rows($command);
}
function jumlah_post(){
$sql="SELECT * FROM berita";
$command=mysql_query($sql);
return mysql_num_rows($command);
}
function jumlah_picture(){
$sql="SELECT * FROM gallery";
$command=mysql_query($sql);
return mysql_num_rows($command);
}
function jumlah_dokumen(){
$sql="SELECT * FROM arsip";
$command=mysql_query($sql);
return mysql_num_rows($command);
}
function jumlah_crew(){
	$sql="SELECT * FROM user";
	$command=mysql_query($sql);
	return mysql_num_rows($command);
}

function post_admin_dashboard(){
$sql="SELECT * FROM berita WHERE cek = 0 ORDER BY date_posted DESC";
$command=mysql_query($sql);
while($post=mysql_fetch_array($command)){
echo "<tr><td>".$post['judul']."</td><td>".$post['date_posted']."</td></tr>";
}
}


function rapat_admin_dashboard(){
$sql="SELECT * FROM rapat ORDER BY waktu DESC";
$command=mysql_query($sql);
while($rapat=mysql_fetch_array($command)){
	$id_rapat=$rapat['id'];
	 date_default_timezone_set("Asia/Bangkok");
	if($rapat['waktu']>date("Y-m-d H:i:s")){
		echo "<tr><td><a href='rapat.php' style='color:white;'>".$rapat['topik']."</a></td><td>".tgl_detail($rapat['waktu'])."</td><td>-</td></tr>";
	}else{
	$sqll="SELECT * FROM absen_rapat_$id_rapat WHERE kehadiran = 0";
	$commandd=mysql_query($sqll);
	$rows=mysql_num_rows($commandd);
echo "<tr><td>".$rapat['topik']."</td><td>".tgl_detail($rapat['waktu'])."</td><td>".$rows."</td></tr>";
}
}
}
function acara_admin_dashboard(){
$sql="SELECT * FROM acara ORDER BY waktu DESC";
$command=mysql_query($sql);
while($acara=mysql_fetch_array($command)){
	$id_acara=$acara['id'];
	 date_default_timezone_set("Asia/Bangkok");
	if($acara['waktu']>date("Y-m-d H:i:s")){
		echo "<tr><td><a href='acara.php' style='color:white;'>".$acara['nama_acara']."</a></td><td>".tgl_angka($acara['waktu'])."</td><td>-</td></tr>";
	}else{
	$sqll="SELECT * FROM absen_acara_$id_acara WHERE kehadiran = 0";
	$commandd=mysql_query($sqll);
	$rows=mysql_num_rows($commandd);
echo "<tr><td>".$acara['nama_acara']."</td><td>".tgl_detail($acara['waktu'])."</td><td>".$rows."</td></tr>";
}
}
}



function feedback_kritik_saran_nav_admin(){
$sql="SELECT * FROM saran_kritik WHERE kepada = 'admin' AND cek = 0 ORDER BY date_send DESC";
$command=mysql_query($sql);
$row=mysql_num_rows($command);
if(mysql_num_rows($command)==0){
	echo "<li class='message-footer'>
                            <a>Tidak ada Feedback baru</a>
                        </li>";
}else{
while($feedback=mysql_fetch_array($command)){
	echo "<li class='message-preview'>
                            <a href='feedback-detail.php?key=delnotiffeedback&id=".$feedback['id']."&lmt=5&limit=5&with=".$feedback['dari']."'>
                                <div class='media'>
                                    <div class='media-body'>
                                        <h5 class='media-heading'><strong>".$feedback['dari']."</strong>
                                        </h5>
                                        <p class='small text-muted'><span class='glyphicon glyphicon-time' aria-hidden='true'></span> ".tgl_detail($feedback['date_send']).", ".jam($feedback['time_send'])."</p>
                                        <p>".substr($feedback['isi'], 0, 25)."</p>
                                    </div>
                                </div>
                            </a>
                        </li>";
}
echo "<li class='message-footer'><a href='index.php?key=feedbackclearall'>Tidak ada Feedback</a></li>";
}
}
function feedback_kritik_saran_counter(){
	$sql="SELECT * FROM saran_kritik WHERE kepada = 'admin' AND cek = 0 ORDER BY date_send DESC";
$command=mysql_query($sql);
	$counter=mysql_num_rows($command);
	if($counter>0){
		echo "<span class='badge'>".$counter."</span>";
	}
}
function chat_pesan_nav_admin(){
	$actual_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
	$username=$_SESSION['username'];
$sql="SELECT * FROM pesan WHERE kepada = '$username' AND cek = 0 ORDER BY date_send DESC";
$command=mysql_query($sql);

if(mysql_num_rows($command)==0){
	echo "<li class='message-footer'>
                            <a>Tidak ada pesan baru</a>
                        </li>";
}else{
	while($pesan=mysql_fetch_array($command)){
	$sqll="SELECT * FROM user WHERE username = '".$pesan['dari']."'";
	$commandd=mysql_query($sqll);
	$user=mysql_fetch_array($commandd);
echo "<li class='message-preview'>
                            <a href='pesan-detail.php?key=delnotifpesan&id=".$pesan['id']."&with=".$pesan['dari']."&limit=5&lmt=5'>
                                <div class='media'>
                                    <span class='pull-left'>
                                        <img class='media-object' src='../".$user['foto']."' id='chat-foto'>
                                    </span>
                                    <div class='media-body'>
                                        <h5 class='media-heading'><strong>".$user['nama']."</strong>
                                        </h5>
                                        <p class='small text-muted'><span class='glyphicon glyphicon-time' aria-hidden='true'></span> ".tgl_detail($pesan['date_send']).", ".jam($pesan['time_send'])."</p>
                                        <p>".substr($pesan['isi'], 0, 25)."</p>
                                    </div>
                                </div>
                            </a>
                        </li>";
}
echo "<li class='message-footer'>
                            <a href='".$actual_link."?key=pesanclearall'>Clear All</a>
                        </li>";
}

}
function chat_pesan_counter(){
	$username=$_SESSION['username'];
$sql="SELECT * FROM pesan WHERE kepada = '$username' AND cek = 0 ORDER BY date_send DESC";
$command=mysql_query($sql);
$counter=mysql_num_rows($command);
	if($counter>0){
		echo "<span class='badge'>".$counter."</span>";
	}
}
function pemberitahuan_nav_admin(){
	$username=$_SESSION['username'];
$sql="SELECT * FROM pemberitahuan WHERE cek = 0 ORDER BY date DESC";
$command=mysql_query($sql);
if(mysql_num_rows($command)==0){
	echo "<li class='message-footer'>
                            <a>Tidak ada Pemberitahuan baru</a>
                        </li>";
}else{
while($pemberitahuan=mysql_fetch_array($command)){
	echo "<li class='message-preview'>
                            <a href='".$pemberitahuan['url']."&key=notifclear&id=".$pemberitahuan['id']."'>
                                    <div class='media-body'>
                                        ".$pemberitahuan['isi']."<br><span class='text-muted'>".$pemberitahuan['date']."</span>
                                    </div>
                            </a>
                        </li>";
}
echo "<li>
                            <a href='index.php?key=notifclearall'>Tandai telah dicek semua</a>
                        </li>";
}
}
function pemberitahuan_counter(){
	$username=$_SESSION['username'];
$sql="SELECT * FROM pemberitahuan WHERE cek = 0 ORDER BY date DESC";
$command=mysql_query($sql);
$counter=mysql_num_rows($command);
	if($counter>0){
		echo "<span class='badge'>".$counter."</span>";
	}
}


function pesan_admin_dashboard(){
$cek="none";
$sql="SELECT * FROM pesan WHERE to = 'admin' ORDER BY from DESC";
$command=mysql_query($sql);
while($dari=mysql_fetch_array($command)){
	if($dari['from']!=$cek){
		$cek=$dari['from'];
		$sqll="SELECT * FROM pesan WHERE from = '".$dari['from']."' AND to = 'admin' ORDER BY date_send DESC";
		$commandd=mysql_query($sqll);
			if($pesan=mysql_fetch_array($command)){
			echo "Dari ".$pesan['from']." Berisi ".$pesan['isi']." Dikirim tanggal ".$pesan['date_send']."";
			}
	}
}
}

function add_post(){
	if(isset($_POST['berita'])){
		if(isset($_POST['post'])){
		$judul=$_POST['judul_post'];
		$isi=$_POST['post'];
		$date_posted=date('Y-m-d');
		$author=$_SESSION['username'];
		$sql="INSERT INTO berita (judul, date_posted, isi, author) VALUES ('$judul', '$date_posted', '$isi', '$author')";
		if(mysql_query($sql)){
				echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Post berhasil ditambahkan</div>";
		}
		}
	}
}

function add_dana(){
	if(isset($_POST['add_laporan_dana'])){
		$jenis=$_POST['jenis_laporan'];
		$perihal=$_POST['perihal_dana'];
		$sejumlah=$_POST['jumlah_dana'];
		$tanggal_pembayaran=$_POST['date_pembayaran'];
		$bln_pembayaran=substr($tanggal_pembayaran,5,2);
		$tahun_pembayaran=substr($tanggal_pembayaran,0,4);
		$date_now=date('Y-m-d');
		$bln_now=substr(date('Y-m-d'),5,2);
		$tahun_now=substr(date('Y-m-d'),8,2);
		
		$sql="SHOW TABLES";
		$command=mysql_query($sql);
		$row=mysql_num_rows($command);
		$count=0;
		while($tables=mysql_fetch_row($command)){
			$kalimat_satu=substr($tables[0],0,4);
				if($kalimat_satu=="dana"){
					$panjang_kata=strlen($tables[0]);
					if($panjang_kata>4){						
					
						$check_kata=$panjang_kata-10;
						$upper=strtoupper(substr(substr($tables[0],5,$check_kata),0,1));
						$kalimat_dua=$upper."".substr($tables[0],6,$check_kata-1)."";
						if($kalimat_dua==bulan($bln_pembayaran)){
							$kalimat_tiga=substr($tables[0],-4);
							if($kalimat_tiga==$tahun_pembayaran){
								$tabel=$kalimat_satu."_".substr($tables[0],5,$check_kata)."_".$kalimat_tiga."";
								$insertsql="INSERT INTO $tabel (perihal, jenis, jumlah, tanggal_pembayaran, date_posted) VALUES ('$perihal', '$jenis', '$sejumlah', '$tanggal_pembayaran', '$date_now')";
								if(mysql_query($insertsql)){
									echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Laporan Dana berhasil disimpan</div>"; 
								}
							}else{$count=$count+1;}
						
						}else{$count=$count+1;}
					}else{$count=$count+1;}
				}
				else{$count=$count+1;}
			}
		if(($count==mysql_num_rows($command))){
			$kalimat_dua_baru=strtolower(bulan($bln_pembayaran));
			$nama_table_baru="dana_".$kalimat_dua_baru."_".$tahun_pembayaran."";
			$createsql="CREATE TABLE $nama_table_baru LIKE dana_januari_2015";
			$insertnewsql="INSERT INTO $nama_table_baru (perihal, jenis, jumlah, tanggal_pembayaran, date_posted) VALUES ('$perihal', '$jenis', '$sejumlah', '$tanggal_pembayaran', '$date_now')";
			$insertlaporandana="INSERT INTO dana (bulan, tahun) VALUES ('$bln_pembayaran', '$tahun_pembayaran')";
			if((mysql_query($createsql)) AND (mysql_query($insertnewsql)) AND (mysql_query($insertlaporandana))){
			echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Laporan Dana berhasil disimpan</div>"; 	
			}
		}
	}
	
}


function add_donasi(){
	if(isset($_POST['add_laporan_donasi'])){
		$dari=$_POST['dari_donasi'];
		$jumlah=$_POST['jumlah_donasi'];
		$perihal=$_POST['perihal_donasi'];
		$tanggal_donasi=$_POST['date_donasi'];
		
		$bulan_pembayaran=substr($tanggal_donasi,5,2);
		$tahun_pembayaran=substr($tanggal_donasi,0,4);
		
		$sql="SHOW TABLES";
		$command=mysql_query($sql);
		$row=mysql_num_rows($command);
		$count=0;
		while($tables=mysql_fetch_row($command)){
			if(substr($tables[0],0,6)=="donasi"){
				if(strlen($tables[0])>6){
					if(ucwords(substr($tables[0],7,strlen($tables[0])-12))==bulan($bulan_pembayaran)){
						echo $tables[0];
						if(substr($tables[0],-4)==$tahun_pembayaran){
							$table_current="donasi_".ucwords(substr($tables[0],7,strlen($tables[0])-12))."_".substr($tables[0],-4);
							$insertsql="INSERT INTO ".$table_current." (dari, perihal, jumlah, tanggal_donasi) VALUES ('$dari', '$perihal', '$jumlah', '$tanggal_donasi')";
							If(mysql_query($insertsql)){
								$cek_sql="SELECT * FROM dana WHERE bulan = ".$bulan_pembayaran." AND tahun = ".$tahun_pembayaran."";
								$command_cek=mysql_query($cek_sql);
								
								if(mysql_num_rows($command_cek) > 0){
									$table_current="donasi_".strtolower(substr($tables[0],7,strlen($tables[0])-12))."_".substr($tables[0],-4);
									$table_current_dana="dana_".strtolower(substr($tables[0],7,strlen($tables[0])-12))."_".substr($tables[0],-4);
									$cek_total_donasi="SELECT * FROM ".$table_current."";
									$command_total_donasi=mysql_query($cek_total_donasi);
									$total=0;
									while($total_donasi=mysql_fetch_array($command_total_donasi)){
										$total=$total+$total_donasi['jumlah'];
									}
									$table_current_dana="dana_".strtolower(substr($tables[0],7,strlen($tables[0])-12))."_".substr($tables[0],-4);
									$cek_donasi_in_dana="SELECT * FROM ".$table_current_dana." WHERE perihal = 'Donasi ".bulan($bulan_pembayaran)." ".$tahun_pembayaran."'";
									
									$command_donasi_in_dana=mysql_query($cek_donasi_in_dana);
									if((mysql_num_rows($command_donasi_in_dana)) > 0){
										
											$update_dana_cek_sql="UPDATE ".$table_current_dana." SET jumlah = ".$total." WHERE perihal = 'Donasi ".bulan($bulan_pembayaran)." ".$tahun_pembayaran."'";
											if(mysql_query($update_dana_cek_sql)){
												echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Laporan Dana berhasil disimpan</div>"; 
											}
									}else{
											$insert_dana_cek_sql="INSERT INTO ".$table_current_dana." (perihal, jenis, jumlah, tanggal_pembayaran, date_posted) VALUES ('Donasi ".bulan($bulan_pembayaran)." ".$tahun_pembayaran."', 'Masuk', '".$total."', '".$tahun_pembayaran."/".$bulan_pembayaran."/01', '".date("Y-m-d")."'";
											if(mysql_query($insert_dana_cek_sql)){
												echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Laporan Dana berhasil disimpan</div>"; 
							
											}
									}
									
									
								}
							
							}
						}else{$count=$count+1;}
					}else{$count=$count+1;}
				}else{$count=$count+1;}
			}{$count=$count+1;}
		}
		
		if($count=mysql_num_rows($command)){
			$cek_dana_tersedia="SELECT * FROM dana WHERE bulan = '".$bulan_pembayaran."' AND tahun = '".$tahun_pembayaran."'";
			$command_cek_dana_tersedia=mysql_query($cek_dana_tersedia);
			if(mysql_num_rows($command_cek_dana_tersedia) > 0){
				$kalimat_dua_baru=strtolower(bulan($bulan_pembayaran));
			$nama_table_baru="donasi_".$kalimat_dua_baru."_".$tahun_pembayaran."";
			$createsql="CREATE TABLE $nama_table_baru LIKE donasi_januari_2015";
			if(mysql_query($createsql)){
				$insertnewsql="INSERT INTO $nama_table_baru (dari, jumlah, perihal, tanggal_donasi) VALUES ('$dari', '$jumlah', '$perihal', '$tanggal_donasi')";
				$insertlaporandonasi="INSERT INTO donasi (bulan, tahun) VALUES ('$bulan_pembayaran', '$tahun_pembayaran')";
				echo $nama_table_baru;
				
				if((mysql_query($insertnewsql)) AND (mysql_query($insertlaporandonasi))){
					$cek_dana_total="SELECT * FROM $nama_table_baru";
					$command_cek_dana_total=mysql_query($cek_dana_total);
					$danatot=0;
					while($dana_total=mysql_fetch_array($command_cek_dana_total)){
						$danatot=$danatot+$dana_total['jumlah'];
					}
					
					$insert_donasi_to_dana="INSERT INTO dana_".bulan($bulan_pembayaran)."_".$tahun_pembayaran." (perihal, jenis, jumlah, tanggal_pembayaran, date_posted) VALUES ('Donasi ".bulan($bulan_pembayaran)." ".$tahun_pembayaran."', 'Masuk', '".$danatot."', '".$tahun_pembayaran."/".$bulan_pembayaran."/01', '".date("Y-m-d")."')";
					if(mysql_query($insert_donasi_to_dana)){
						echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Laporan Dana berhasil disimpan</div>"; 	
			
					}
				}
			}
			
			}else{
				$kalimat_dua_baru=strtolower(bulan($bulan_pembayaran));
			$nama_table_baru="donasi_".$kalimat_dua_baru."_".$tahun_pembayaran."";
			$createsql="CREATE TABLE $nama_table_baru LIKE donasi_januari_2015";
			if(mysql_query($createsql)){
				$insertnewsql="INSERT INTO $nama_table_baru (dari, jumlah, perihal, tanggal_donasi) VALUES ('$dari', '$jumlah', '$perihal', '$tanggal_donasi')";
				$insertlaporandonasi="INSERT INTO donasi (bulan, tahun) VALUES ('$bulan_pembayaran', '$tahun_pembayaran')";
				
				if((mysql_query($insertnewsql)) AND (mysql_query($insertlaporandonasi))){
					$cek_dana_total="SELECT * FROM $nama_table_baru";
					$command_cek_dana_total=mysql_query($cek_dana_total);
					$danatot=0;
					while($dana_total=mysql_fetch_array($command_cek_dana_total)){
						$danatot=$danatot+$dana_total['jumlah'];
					}
					$create_dana_new_for_donasi="CREATE TABLE dana_".strtolower(bulan($bulan_pembayaran))."_".$tahun_pembayaran." LIKE dana_januari_2015";
						
					if(mysql_query($create_dana_new_for_donasi)){
						$insert_donasi_to_dana="INSERT INTO dana_".strtolower(bulan($bulan_pembayaran))."_".$tahun_pembayaran." (perihal, jenis, jumlah, tanggal_pembayaran, date_posted) VALUES ('Donasi ".bulan($bulan_pembayaran)." ".$tahun_pembayaran."', 'Masuk', '".$danatot."', '".$tahun_pembayaran."/".$bulan_pembayaran."/01', '".date("Y-m-d")."')";
					
					if(mysql_query($insert_donasi_to_dana)){
						$insertlaporandanalagi="INSERT INTO dana (bulan,tahun) VALUES ('$bulan_pembayaran', '$tahun_pembayaran')";
						if(mysql_query($insertlaporandanalagi)){
						echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Laporan Dana berhasil disimpan</div>"; 	
				
						}
						
					}
						
					}
				}
			}
			
				
			}
			$kalimat_dua_baru=strtolower(bulan($bulan_pembayaran));
			$nama_table_baru="donasi_".$kalimat_dua_baru."_".$tahun_pembayaran."";
			$createsql="CREATE TABLE $nama_table_baru LIKE donasi_januari_2015";
			$insertnewsql="INSERT INTO $nama_table_baru (dari, jumlah, perihal, tanggal_donasi) VALUES ('$dari', '$perihal', '$jumlah', '$tanggal_donasi')";
			$insertlaporandonasi="INSERT INTO donasi (bulan, tahun) VALUES ('$bulan_pembayaran', '$tahun_pembayaran')";
			if((mysql_query($createsql)) AND (mysql_query($insertnewsql)) AND (mysql_query($insertlaporandonasi))){
				echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Laporan Dana berhasil disimpan</div>"; 	
			
			}
		}
	}
	
}

function add_acara(){	
if(isset($_POST['add_acara'])){
	if((!empty($_POST['judul_acara'])) AND (!empty($_POST['tempat_acara'])) AND  (!empty($_POST['date_acara'])) AND (isset($_POST['jam_acara'])) AND (isset($_POST['menit_acara'])) AND (!empty($_POST['keterangan_acara']))){
	$date_posted= date("Y-m-d");
	$nama_acara=$_POST['judul_acara'];
	$keterangan=$_POST['keterangan_acara'];
	$tanggal=$_POST['date_acara'];
	$jam=$_POST['jam_acara'];
	$menit=$_POST['menit_acara'];
	$jam_total="". $jam .":". $menit .":00";
	$tempat=$_POST['tempat_acara'];
	$datetime=$tanggal." ".$jam_total."";
	
$pemberitahuan_acara=$_SESSION['username']." telah menambahkan Acara $nama_acara";
$pemberitahuan_berita=$_SESSION['username']." telah menambahkan Berita Acara $nama_acara";
$pemberitahuan_arsip=$_SESSION['username']." telah menambahkan Arsip Acara $nama_acara";
$table="''table''";
$nama=usernametoname($_SESSION['username']);
$crew=usernametocrew($_SESSION['username']);
$berita="".$keterangan."<br><br> Acara ". $nama_acara ." akan diadakan pada waktu dan tempat:<table class=$table><tbody><tr><td>Tanggal:</td><td>".tgl_detail($tanggal)."</td></tr><tr><td>Pukul:</td><td>".$jam_total."</td></tr><tr><td>Tempat:</td><td>".$tempat."</td></tr></tbody></table><br>Kami mohon partisipasi dan kedatanganya, saya $nama selaku $crew di KATAR 06. Mengucapkan terima kasih banyak";

$query="INSERT INTO acara (nama_acara, keterangan, date_posted, waktu, tempat) VALUES ('$nama_acara', '$keterangan', '$date_posted', '$datetime', '$tempat')";
mysql_query($query);
$sqll="SELECT * FROM acara ORDER BY id DESC LIMIT 1";
$commandd=mysql_query($sqll);
while($parent=mysql_fetch_array($commandd)){
$query2="INSERT INTO berita (judul, date_posted, isi, author, parent_id, parent_type) VALUES ('$nama_acara', '$date_posted', '$berita', '".$_SESSION['username']."', '".$parent['id']."', 'Acara')";	
mysql_query($query2);
}
$query3="INSERT INTO pemberitahuan (date, isi, url) VALUES ('$date_posted', '$pemberitahuan_acara', 'acara.php?order=date_posted&limit=10&sort=DESC')";
$query6="INSERT INTO pemberitahuan (date, isi, url) VALUES ('$date_posted', '$pemberitahuan_berita', 'post.php?order=date_posted&limit=10&sort=DESC')";
$query7="INSERT INTO pemberitahuan (date, isi, url) VALUES ('$date_posted', '$pemberitahuan_arsip', 'arsip.php?order=date&limit=10&sort=DESC')";
mysql_query($query6);
mysql_query($query7);
mysql_query($query3);



$query4="SELECT * FROM acara ORDER BY id DESC LIMIT 1";
		$sql4=mysql_query($query4);
		while($id_parent=mysql_fetch_array($sql4)){
			$tgll=substr($id_parent['waktu'], 0, 10	);
			$query5="INSERT INTO arsip (title, url, date, parent_id, parent_type) VALUES ('".$id_parent['nama_acara']."', 'arsip/surat/acara.php?nama=".$id_parent['nama_acara']."&waktu=".$id_parent['waktu']."&tempat=".$id_parent['tempat']."', '".$tgll."', '".$id_parent['id']."', 'Acara')";
			$sql5=mysql_query($query5);
		}
		
echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Acara berhasil ditambahkan</div>";
}
echo add_absen_acara();
}
}

function add_rapat(){
	if(isset($_POST['add_rapat'])){
		if((!empty($_POST['judul_rapat'])) AND (!empty($_POST['tempat_rapat'])) AND (!empty($_POST['date_rapat'])) AND (isset($_POST['jam_rapat'])) AND (isset($_POST['menit_rapat'])) AND (!empty($_POST['keterangan_rapat']))){
		$date_posted= date("Y-m-d");
		$topik=$_POST['judul_rapat'];
		$tanggal=$_POST['date_rapat'];
		$jam=$_POST['jam_rapat'];
		$menit=$_POST['menit_rapat'];
		$jam_total="". $jam .":". $menit .":00";
		$tempat=$_POST['tempat_rapat'];
		$datetime=$tanggal." ".$jam_total."";
		$keterangan=$_POST['keterangan_rapat'];
		
		$berita="$keterangan <br> Rapat tentang ". $topik ." akan diadakan pada waktu dan tempat:
<table class=''table''><tbody><tr><td>Tanggal:</td><td>".tgl_detail($tanggal)."</td></tr>
<tr><td>Pukul:</td><td>$jam_total</td></tr>
<tr><td>Tempat:</td><td>$tempat</td></tr>
</tbody></table><br>
Untuk para anggota KATAR 06 segera datang pada waktu dan tempat yang telah disebutkan, 
saya ".usernametoname($_SESSION['username'])." selaku ".usernametocrew($_SESSION['username'])." di KATAR 06. Mengucapkan terima kasih banyak ";
		
	$pemberitahuan_rapat=$_SESSION['username']." telah menambahkan Rapat dengan Topik $topik";
	$pemberitahuan_arsip=$_SESSION['username']." telah menambahkan Arsip Rapat $topik";
	$pemberitahuan_berita=$_SESSION['username']." telah menambahkan Berita Rapat $topik";
		
		$query="INSERT INTO rapat (topik, date_posted, waktu, author, tempat, keterangan) VALUES ('$topik', '$date_posted', '".$tanggal." ".$jam_total."', '".$_SESSION['username']."', '$tempat', '$keterangan')";
		$sql=mysql_query($query);
		
		$query1="INSERT INTO pemberitahuan (date, isi, url) VALUES ('$date_posted', '$pemberitahuan_rapat', 'rapat.php?order=date_posted&limit=1000&sort=DESC')";
		$sql1=mysql_query($query1);
		
		$query5="INSERT INTO pemberitahuan (date, isi, url) VALUES ('$date_posted', '$pemberitahuan_arsip', 'arsip.php?order=date&limit=1000&sort=DESC')";
		$sql5=mysql_query($query5);
		
		$query6="INSERT INTO pemberitahuan (date, isi, url) VALUES ('$date_posted', '$pemberitahuan_berita', 'post.php?order=date_posted&limit=1000&sort=DESC')";
		$sql6=mysql_query($query6);
		
		$sqll="SELECT * FROM rapat ORDER BY id DESC LIMIT 1";
		$commandd=mysql_query($sqll);
		while($parent=mysql_fetch_array($commandd)){
			$query2="INSERT INTO berita (judul, date_posted, isi, author, parent_id, parent_type) VALUES ('$topik', '$date_posted', '$berita', '".$_SESSION['username']."', '".$parent['id']."', 'Rapat')";
		}
		
		$sql2=mysql_query($query2);
		
		$query3="SELECT * FROM rapat ORDER BY id DESC LIMIT 1";
		$sql3=mysql_query($query3);
		while($id_parent=mysql_fetch_array($sql3)){
			$tgll=substr($id_parent['waktu'], 0, 10	);
			$query4="INSERT INTO arsip (title, url, date, parent_id, parent_type) VALUES ('".$id_parent['topik']."', 'arsip/surat/rapat.php?nama=".$id_parent['topik']."&waktu=".$id_parent['waktu']."&tempat=".$id_parent['tempat']."', '".$tgll."', '".$id_parent['id']."', 'Rapat')";
			$sql4=mysql_query($query4);
		}
		echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Rapat berhasil ditambahkan</div>";
	
		
	}
	echo add_absen_rapat();
}
}

function add_arsip(){
	if(isset($_POST['add_arsip'])){
		$name=$_POST['nama_arsip'];
		$date=$_POST['date_arsip'];
		$target_dir="arsip/";
		$arsip_nama=$_FILES['arsip']['name'];
		$arsip_tmp=$_FILES['arsip']['tmp_name'];
		$arsip_type=$_FILES['arsip']['type'];
		$type=".".pathinfo($_FILES['arsip']['name'],PATHINFO_EXTENSION)."";
		
		if (
		$type == ".doc" || 
		$type == ".pdf"
		){
		$sql="SELECT * FROM arsip";
		$command=mysql_query($sql);
		$c=1;
		while($title=mysql_fetch_array($command)){
			$cek_ext_name_parent=substr($title['title'], -4);
			$name_parent=basename($title['title'], $cek_ext_name_parent);
			while($name==$name_parent){
				$checkin=substr($name, -1);
				if(
				($checkin=="1") ||
				($checkin=="2") ||
				($checkin=="3") ||
				($checkin=="4") ||
				($checkin=="5") ||
				($checkin=="6") ||
				($checkin=="7") ||
				($checkin=="8") ||
				($checkin=="9") ||
				($checkin=="0")
				){ 
					$name=substr_replace($name, $c, -1, 1);
					$c=$c+1;
				}else{
				$name=$name."_".$c."";
				}}}
				
				$upload_arsip=$target_dir."".$name."".$type."";
		if(move_uploaded_file($arsip_tmp, $upload_arsip)){
			$pemberitahuan=$_SESSION['username']." telah menambahkan Arsip ".$name."".$type."";
			$sql="INSERT INTO arsip (title, url, date) VALUES ('".$name."".$type."', '$upload_arsip', '$date')";
			$sql2="INSERT INTO pemberitahuan (date, isi, url) VALUES ('".date('Y-m-d')."', '$pemberitahuan', 'arsip.php?order=date&limit=10&sort=DESC')";
			mysql_query($sql);
			mysql_query($sql2);
			echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil Upload  Dokumen!</div>";
		}else{
			$error=$error+1;
			echo "<div class='alert alert-danger' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Gagal Upload!</div>";
		}
		}else if($type == ".docx"){
			$sql="SELECT * FROM arsip";
		$command=mysql_query($sql);
		$c=1;
		while($title=mysql_fetch_array($command)){
			$cek_ext_name_parent=substr($title['title'], -5);
			$name_parent=basename($title['title'], $cek_ext_name_parent);
			while($name==$name_parent){
				$checkin=substr($name, -1);
				if(
				($checkin=="1") ||
				($checkin=="2") ||
				($checkin=="3") ||
				($checkin=="4") ||
				($checkin=="5") ||
				($checkin=="6") ||
				($checkin=="7") ||
				($checkin=="8") ||
				($checkin=="9") ||
				($checkin=="0")
				){ 
					$name=substr_replace($name, $c, -1, 1);
					$c=$c+1;
				}else{
				$name=$name."_".$c."";
				}}}
				
				$upload_arsip=$target_dir."".$name."".$type."";
		if(move_uploaded_file($arsip_tmp, $upload_arsip)){
			$sql="INSERT INTO arsip (title, url, date_upload) VALUES ('".$name."".$type."', '$upload_arsip', '$date')";
			$commandd=mysql_query($sql);
			echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil Upload  Dokumen!</div>";
		}else{
			$error=$error+1;
			echo "<div class='alert alert-danger' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Gagal Upload!</div>";
		}
		}else{
			echo "<div class='alert alert-danger' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Arsip harus DOCX/DOC/PDF.</div>";
		break;
		}
	}
}

function add_pesan(){
	if(isset($_POST['add_pesan'])){
		$kepada=$_POST['kepada_pesan'];
		$isi=$_POST['isi_pesan'];
		date_default_timezone_set('Asia/Jakarta');
		$date=date('Y-m-d');
		$time=date('H:i');
		$sql_check="SELECT * FROM user WHERE username = '$kepada'";
		$query_check=mysql_query($sql_check) or die("<meta http-equiv='refresh' content='0;url=index.php'>");;
		if(mysql_num_rows($query_check)==1){
		$sql="INSERT INTO pesan (kepada, isi, date_send, time_send, dari) VALUES ('$kepada', '$isi', '$date', '$time', '".$_SESSION['username']."')";
		if(mysql_query($sql)){
			echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil Mengirim!</div>";
		}
		}else{
			echo "<div class='alert alert-danger' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Tujuan Tidak Diketahui!</div>";
		}
	}
}

function add_feedback(){
	if(isset($_POST['add_feedback'])){
		$to=$_GET['with'];
		$subject="[NO REPLY]Feedback KATAR 06";
		$kepada=$_POST['kepada_feedback'];
		$isi=$_POST['isi_feedback'];
		date_default_timezone_set('Asia/Jakarta');
		$date=date('Y-m-d');
		$time=date('H:i');
		$sql="INSERT INTO saran_kritik (kepada, dari, isi, date_send, time_send, cek) VALUES ('$kepada', 'admin', '$isi', '$date', '$time', 1)";
		mail( $kepada , $subject , $isi , "From: Admin/Staff Katar 06" );
		if(mysql_query($sql)){
			echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil Mengirim!</div>";
		}
	}
}

function add_crew(){
	if(isset($_POST['add_crew'])){
		
		$nama=$_POST['nama_anggota'];
		$username=$_POST['username_anggota'];
		$password=$_POST['password_anggota'];
		$password2=$_POST['ulangi_password_anggota'];
		$sebagai=$_POST['sebagai_anggota'];
		$jabatan=$_POST['jabatan_anggota'];
		if($password==$password2){
		$sql="INSERT INTO user (foto, username, nama, password, jabatan, crew) VALUES ('foto/default.jpg', '$username', '$nama', '$password', '$sebagai', '$jabatan')";
	if(mysql_query($sql)){
			echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil Menambakan Crew!</div>";
		}
		}
	}
	
}

function add_absen_acara(){
	$sql="SELECT * FROM acara ORDER BY id DESC LIMIT 1";
	$command=mysql_query($sql) or die("<meta http-equiv='refresh' content='0;url=index.php'>");;
	while($id=mysql_fetch_array($command)){
		$sql1="INSERT INTO absen (type, id_parent) VALUES ('Acara', '".$id['id']."')";
		mysql_query($sql1) or die("<meta http-equiv='refresh' content='0;url=index.php'>");
		$nama_table="absen_acara_".$id['id']."";
		$sql2="CREATE TABLE $nama_table LIKE absen_acara_62";
		$command2=mysql_query($sql2) or die("<meta http-equiv='refresh' content='0;url=index.php'>");
		$sql3="SELECT * FROM user ORDER BY id DESC";
		$command3=mysql_query($sql3) or die("<meta http-equiv='refresh' content='0;url=index.php'>");
		while($data_user=mysql_fetch_array($command3)){
			$sql4="INSERT INTO $nama_table (nama, kehadiran) VALUES ('".$data_user['nama']."', 0)";
			mysql_query($sql4) or die("<meta http-equiv='refresh' content='0;url=index.php'>");
		}
	}
}

function add_absen_rapat(){
	$sql="SELECT * FROM rapat ORDER BY id DESC LIMIT 1";
	$command=mysql_query($sql) or die("<meta http-equiv='refresh' content='0;url=index.php'>");;
	while($id=mysql_fetch_array($command)){
		$sql1="INSERT INTO absen (type, id_parent) VALUES ('Rapat', '".$id['id']."')";
		mysql_query($sql1) or die("<meta http-equiv='refresh' content='0;url=index.php'>");
		$nama_table="absen_rapat_".$id['id']."";
		$sql2="CREATE TABLE $nama_table LIKE absen_rapat_21";
		$command2=mysql_query($sql2) or die("<meta http-equiv='refresh' content='0;url=index.php'>");
		$sql3="SELECT * FROM user ORDER BY id DESC";
		$command3=mysql_query($sql3) or die("<meta http-equiv='refresh' content='0;url=index.php'>");
		while($data_user=mysql_fetch_array($command3)){
			$sql4="INSERT INTO $nama_table (nama, kehadiran) VALUES ('".$data_user['nama']."', 0)";
			mysql_query($sql4) or die("<meta http-equiv='refresh' content='0;url=index.php'>");
		}
	}
}


function arsip($sort, $limit, $order){
	$actual_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
	$sql="SELECT * FROM arsip ORDER BY $order $sort LIMIT $limit";
	$command=mysql_query($sql) or die("<meta http-equiv='refresh' content='0;url=index.php'>");
	while($arsip=mysql_fetch_array($command)){
		if(substr($arsip['url'], 6, 6)=="surat/"){
		echo "<tr><td>".$arsip['title']."</td><td>".$arsip['date']."</td><td><a target='_blank' href='".$arsip['url']."'>Print</a> | <a href='".$actual_link."&key=delarsip&id=".$arsip['id']."'>Hapus</a></td></tr>";
		}
	else{
		echo "<tr><td>".$arsip['title']."</td><td>".$arsip['date']."</td><td><a target='_blank' href='".$arsip['url']."'>Download</a> | <a href='".$actual_link."&key=delarsip&id=".$arsip['id']."'>Hapus</a></td></tr>";	
	}
		}
}

function acara($sort, $limit, $order){
	$actual_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
	$sql="SELECT * FROM acara ORDER BY $order $sort LIMIT $limit";
	$command=mysql_query($sql) or die("<meta http-equiv='refresh' content='0;url=index.php'>");
	while($acara=mysql_fetch_array($command)){
		echo "<tr><td>".$acara['nama_acara']."</td><td>".$acara['date_posted']."</td><td><a href='".$actual_link."&key=delacara&id=".$acara['id']."'>Hapus</a></td></tr>";
		
	}
}

function acara_anggota(){
	$sql="SELECT * FROM acara ORDER BY date_posted";
	$command=mysql_query($sql) or die("<meta http-equiv='refresh' content='0;url=index.php'>");
	while($acara=mysql_fetch_array($command)){
		echo "<tr><td>".$acara['nama_acara']."</td><td>".$acara['waktu']."</td><td>".$acara['tempat']."</td></tr>";
		
	}
}

function rapat($sort, $limit, $order){
	$actual_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
	$sql="SELECT * FROM rapat ORDER BY $order $sort LIMIT $limit";
	$command=mysql_query($sql) or die("<meta http-equiv='refresh' content='0;url=index.php'>");
	while($rapat=mysql_fetch_array($command)){
		echo "<tr><td>".$rapat['topik']."</td><td>".$rapat['date_posted']."</td><td><a href='".$actual_link."&key=delrapat&id=".$rapat['id']."'>Hapus</a></td></tr>";
		}
}

function rapat_anggota(){
	$sql="SELECT * FROM rapat ORDER BY date_posted";
	$command=mysql_query($sql) or die("<meta http-equiv='refresh' content='0;url=index.php'>");
	while($acara=mysql_fetch_array($command)){
		echo "<tr><td>".$acara['topik']."</td><td>".$acara['waktu']."</td><td>".$acara['tempat']."</td></tr>";
		
	}
}

function dana($sort, $limit, $order){
	$sql="SELECT * FROM dana ORDER BY $order $sort LIMIT $limit";
	$command=mysql_query($sql) or die("<meta http-equiv='refresh' content='0;url=index.php'>");
	while($dana=mysql_fetch_array($command)){
		echo "<tr><td>Dana ".bulan($dana['bulan'])." ".$dana['tahun']."</td><td><a href='dana-detail.php?order=tanggal_pembayaran&sort=DESC&limit=10&bulan=".bulan($dana['bulan'])."&tahun=".$dana['tahun']."'>Buka</a> | <a href='dana/index.php?bulan=".bulan($dana['bulan'])."&tahun=".$dana['tahun']."'> Print </a></td></tr>";
	}
}

function donasi($sort, $limit, $order){
	$sql="SELECT * FROM donasi ORDER BY $order $sort LIMIT $limit";
	$command=mysql_query($sql) or die("<meta http-equiv='refresh' content='0;url=index.php'>");
	while($donasi=mysql_fetch_array($command)){
		echo "<tr><td>Donasi ".bulan($donasi['bulan'])." ".$donasi['tahun']."</td><td><a href='donasi-detail.php?order=tanggal_donasi&sort=DESC&limit=10&bulan=".bulan($donasi['bulan'])."&tahun=".$donasi['tahun']."'>Buka</a> | <a href='donasi/index.php?bulan=".bulan($donasi['bulan'])."&tahun=".$donasi['tahun']."'> Print </a></td></tr>";
		
	}
}

function post($sort, $limit, $order){
	$cek_jabatan=cek_jabatan();
	$sql="SELECT * FROM berita ORDER BY $order $sort LIMIT $limit";
	$command=mysql_query($sql) or die ("<meta http-equiv='refresh' content='0;url=index.php'>");
	while($post=mysql_fetch_array($command)){
		echo "<tr><td><a target='_blank' href='../berita.php?id=".$post['id']."'>".$post['judul']."</a></td><td>".$post['date_posted']."</td><td>".$post['author']."</td><td><a href=post.php?order=".$order."&limit=".$limit."&sort=".$sort."&key=delpost&id=".$post['id'].">Hapus</a></td></tr>";
		
	}
}

function post_anggota(){
	$cek_jabatan=cek_jabatan();
	$sql="SELECT * FROM berita ORDER BY date_posted";
	$command=mysql_query($sql) or die ("<meta http-equiv='refresh' content='0;url=index.php'>");
	while($post=mysql_fetch_array($command)){
		echo "<tr><td><a style='color:black;' target='_blank' href='berita.php?id=".$post['id']."'>".$post['judul']."</a></td><td>".$post['date_posted']."</td><td>".$post['author']."</td></tr>";}
}

function pesan($limit){
	$cek="none";
	$ceklimit=0;
	$sql="SELECT * FROM pesan WHERE dari='".$_SESSION['username']."' OR kepada='".$_SESSION['username']."' ORDER BY dari, kepada";
	$command=mysql_query($sql) or die ("<meta http-equiv='refresh' content='0;url=index.php'>");
	while($pesan=mysql_fetch_array($command)){
		if($pesan['dari']==$_SESSION['username']){
			if($cek!=$pesan['kepada']){
				if($ceklimit<$limit){
					$ceklimit=$ceklimit+1;
			$cek=$pesan['kepada'];
			$sqlname="SELECT * FROM user WHERE username = '".$pesan['kepada']."'";
			$queryname=mysql_query($sqlname);
			while($nama=mysql_fetch_array($queryname)){
				echo "<li style='border-bottom:1px solid #DDD;'><a style='color:black;' href='pesan-detail.php?lmt=5&limit=5&with=".$pesan['kepada']."'>
      <h4 class='media-heading'>".$nama['nama']."</h4>
    ".$pesan['isi']."
	</a></li>";
			}}}
		}else if($pesan['kepada']==$_SESSION['username']){
			if($cek!=$pesan['dari']){
				if($ceklimit<$limit){
					$ceklimit=$ceklimit+1;
			$cek=$pesan['dari'];
			$sqlname="SELECT * FROM user WHERE username = '".$pesan['dari']."'";
			$queryname=mysql_query($sqlname);
			while($nama=mysql_fetch_array($queryname)){
			echo "<li style='border-bottom:1px solid #DDD;'><a style='color:black;' href='pesan-detail.php?lmt=5&limit=5&with=".$pesan['dari']."'>
      <h4 class='media-heading'>".$nama['nama']."</h4>
    ".$pesan['isi']."
	</a></li>";
			}
		}}}
		
	}
}

function crew_katar($sort, $limit, $order){
	$sql="SELECT * FROM user ORDER BY $order $sort LIMIT $limit";
	$actual_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
	$command=mysql_query($sql) or die ("<meta http-equiv='refresh' content='0;url=index.php'>");
	while($crew=mysql_fetch_array($command)){
		echo "<tr><td>".$crew['nama']."</td><td>".$crew['username']."</td><td>".$crew['crew']."</td><td>".$crew['jabatan']."</td><td><a href='".$actual_link."&key=delcrew&id=".$crew['id']."'>Hapus</a> | <a href='#' type='button' data-toggle='modal' data-target='#editcrew".$crew['id']."'>Edit</a> | <a href='#' type='button' data-toggle='modal' data-target='#fotocrew".$crew['id']."'>View Image</a> </td></tr>";
	}
}


function feedback($limit){
	$cek="none";
	$ceklimit=0;
	$sql="SELECT * FROM saran_kritik WHERE kepada='".$_SESSION['jabatan']."' ORDER BY dari LIMIT $limit";
	$query=mysql_query($sql) or die ("<meta http-equiv='refresh' content='0;url=index.php'>");
	
	while($feedback=mysql_fetch_array($query)){
		if($cek!=$feedback['dari']){
			if($ceklimit<$limit){
					$ceklimit=$ceklimit+1;
			$cek=$feedback['dari'];
			echo "<li style='border-bottom:1px solid #DDD;'><a style='color:black;' href='feedback-detail.php?lmt=5&limit=5&with=".$feedback['dari']."'>
      <h4 class='media-heading'>".$feedback['dari']."</h4>
    ".$feedback['isi']."
	<br><div class='text-muted'>".tgl_detail($feedback['date_send'])." ".$feedback['time_send']."</div></a></li>";
			}
		}
		
	}
}

function feedback_detail($lmt, $with){
	$sql="SELECT * FROM saran_kritik WHERE (dari='".$_SESSION['jabatan']."' OR kepada='".$_SESSION['jabatan']."') AND (dari='$with' OR kepada='$with') ORDER BY date_send ASC LIMIT $lmt";
	$command=mysql_query($sql) or die ("<meta http-equiv='refresh' content='0;url=index.php'>");
	if(mysql_num_rows($command)==0){echo "<meta http-equiv='refresh' content='0;url=index.php'>";}
	while($pesan=mysql_fetch_array($command)){
		echo "<li style='border-bottom:1px solid #DDD;'><a style='color:black;''>
      <h4 class='media-heading'>".$pesan['dari']."</h4>
    ".$pesan['isi']."
	<br><div class='text-muted'>".tgl_detail($pesan['date_send'])." ".$pesan['time_send']."</div></a></li>";
			
	}
}


function pesan_detail($lmt,$with){
	$sqlck="SELECT * FROM user WHERE username='$with'";
	$queryck=mysql_query($sqlck) or die ("<meta http-equiv='refresh' content='0;url=index.php'>");
	if(mysql_num_rows($queryck)==1){
	$sql="SELECT * FROM pesan WHERE (dari='".$_SESSION['username']."' OR kepada='".$_SESSION['username']."') AND (dari='$with' OR kepada='$with') ORDER BY date_send DESC LIMIT $lmt";
	$command=mysql_query($sql);
	while($pesan=mysql_fetch_array($command)){
		$sqlname="SELECT * FROM user WHERE username = '".$pesan['dari']."'";
			$queryname=mysql_query($sqlname);
			while($nama=mysql_fetch_array($queryname)){
			echo "<li style='border-bottom:1px solid #DDD;'><a style='color:black;''>
      <h4 class='media-heading'>".$nama['nama']."</h4>
    ".$pesan['isi']."
	<br><div class='text-muted'>".tgl_detail($pesan['date_send'])." ".$pesan['time_send']."</div></a></li>";
			}
	}}else{echo "<meta http-equiv='refresh' content='0;url=pesan.php?limit=5'>"; }
	
}

function dana_detail($sort, $limit, $order, $bulan, $tahun){
	$actual_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
	$tanggal=$bulan." ".$tahun."";
	$tanggal_convert=convert_kalimat($tanggal);
	$sql="SELECT * FROM dana_".$tanggal_convert." ORDER BY $order $sort LIMIT $limit";
	$command=mysql_query($sql) or die ("<meta http-equiv='refresh' content='0;url=index.php'>");
	while($dana=mysql_fetch_array($command)){
		echo "<tr><td>".$dana['perihal']."</td><td>".$dana['jenis']."</td><td>".$dana['jumlah']."</td><td>".tgl_angka($dana['tanggal_pembayaran'])."</td><td><a href='".$actual_link."&key=deldanadetail&id=".$dana['id']."&date=".$tanggal_convert."'>Hapus</a></td></tr>";
	}
}

function donasi_detail($sort, $limit, $order, $bulan, $tahun){
	$actual_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
	$tanggal=$bulan." ".$tahun."";
	$tanggal_convert=convert_kalimat($tanggal);
	$sql="SELECT * FROM donasi_".$tanggal_convert." ORDER BY $order $sort LIMIT $limit";
	$command=mysql_query($sql) or die ("<meta http-equiv='refresh' content='0;url=index.php'>");
	while($dana=mysql_fetch_array($command)){
		echo "<tr><td>".$dana['perihal']."</td><td>".$dana['jumlah']."</td><td>".tgl_angka($dana['tanggal_donasi'])."</td><td><a href='".$actual_link."&key=deldonasidetail&id=".$dana['id']."&date=".$tanggal_convert."'>Hapus</a></td></tr>";
	}
}

function absen_acara($sort, $limit, $order){
	$sql="SELECT * FROM absen WHERE type = 'Acara' ORDER BY $order $sort LIMIT $limit";
	$command=mysql_query($sql) or die("<meta http-equiv='refresh' content='0;url=index.php'>");
	while($absen=mysql_fetch_array($command)){
		$sql2="SELECT * FROM ".strtolower($absen['type'])." WHERE id=".$absen['id_parent']." LIMIT 1";
		$command2=mysql_query($sql2) or die("<meta http-equiv='refresh' content='0;url=index.php'>");
	while($absen2=mysql_fetch_array($command2)){
		echo "<tr><td>Absen ".$absen['type']." ".$absen2['nama_acara']."</td><td><a href='arsip/absen/index.php?type=".strtolower($absen['type'])."&id=".$absen['id_parent']."'> Print </a>| <a href='absen-acara-detail.php?id=".$absen['id_parent']."&sort=ASC&limit=1000&order=nama'>Detail</a></td></tr>";
		}
	}
}

function absen_acara_detail($sort, $limit, $order, $id){
	$sql="SELECT * FROM absen_acara_".$id." ORDER BY $order $sort LIMIT $limit";
	$command=mysql_query($sql) or die("<meta http-equiv='refresh' content='0;url=index.php'>");
	while($absen_acara=mysql_fetch_array($command)){
			echo "<tr><td>".$absen_acara['nama']."</td><td><label class='radio-inline'><input type='radio' name='absen[".$absen_acara['id']."][1]' value='1'";
			if($absen_acara['kehadiran']==1){echo "checked";}
			echo">Masuk</label><label class='radio-inline'><input type='radio' name='absen[".$absen_acara['id']."][1]' value='0'";
			if($absen_acara['kehadiran']==0){echo "checked";}
			echo">Absen</label></td></tr>";
			echo "<input type='hidden' name='id_absen' value='$id'>";
			echo "<input type='hidden' name='absen[".$absen_acara['id']."][2]' value='".$absen_acara['id']."'>";
		
	}
}

function save_absen_acara(){
	if(isset($_POST['simpan_acara'])){
		$id_absen=$_POST['id_absen'];
		foreach($_POST['absen'] as $absens){
			$sql="UPDATE absen_acara_$id_absen SET kehadiran='$absens[1]' WHERE id='$absens[2]'";
				if(mysql_query($sql)){
					echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil Save</div>";
				}
				
			}
	}
}



function absen_rapat($sort, $limit, $order){
	$sql="SELECT * FROM absen WHERE type = 'Rapat' ORDER BY $order $sort LIMIT $limit";
	$command=mysql_query($sql) or die("<meta http-equiv='refresh' content='0;url=index.php'>");
	while($absen=mysql_fetch_array($command)){
		$sql2="SELECT * FROM ".strtolower($absen['type'])." WHERE id=".$absen['id_parent']." LIMIT 1";
		$command2=mysql_query($sql2) or die("<meta http-equiv='refresh' content='0;url=index.php'>");
	while($absen2=mysql_fetch_array($command2)){
		echo "<tr><td>Absen ".$absen['type']." ".$absen2['topik']."</td><td><a href='arsip/absen/index.php?type=".strtolower($absen['type'])."&id=".$absen['id_parent']."'> Print </a> | <a href='absen-rapat-detail.php?id=".$absen['id_parent']."&sort=ASC&limit=1000&order=nama'>Detail</a></td></tr>";
		}
	}
}

function absen_rapat_detail($sort, $limit, $order, $id){
	$sql="SELECT * FROM absen_rapat_".$id." ORDER BY $order $sort LIMIT $limit";
	$command=mysql_query($sql) or die("<meta http-equiv='refresh' content='0;url=index.php'>");
	while($absen_rapat=mysql_fetch_array($command)){
			echo "<tr><td>".$absen_rapat['nama']."</td><td><label class='radio-inline'><input type='radio' name='absen[".$absen_rapat['id']."][1]' value='1'";
			if($absen_rapat['kehadiran']==1){echo "checked";}
			echo">Masuk</label><label class='radio-inline'><input type='radio' name='absen[".$absen_rapat['id']."][1]' value='0'";
			if($absen_rapat['kehadiran']==0){echo "checked";}
			echo">Absen</label></td></tr>";
			echo "<input type='hidden' name='id_absen' value='$id'>";
			echo "<input type='hidden' name='absen[".$absen_rapat['id']."][2]' value='".$absen_rapat['id']."'>";
		
	}
}

function save_absen_rapat(){
	if(isset($_POST['simpan_rapat'])){
		$id_absen=$_POST['id_absen'];
		foreach($_POST['absen'] as $absens){
			$sql="UPDATE absen_rapat_$id_absen SET kehadiran='$absens[1]' WHERE id='$absens[2]'";
				if(mysql_query($sql)){
					echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil Save</div>";
				}
				
			}
	}
}

function theme(){
	$themesql="SELECT * FROM theme WHERE active='1'";
$themecommand=mysql_query($themesql);
while($theme=mysql_fetch_array($themecommand)){
	echo "<link href='css/theme-color/".$theme['name_theme']."/extension.css' rel='stylesheet'>
	<link href='css/theme-color/".$theme['name_theme']."/bootstrap.css' rel='stylesheet'>";
}
}

function theme_admin(){
		$themesql="SELECT * FROM theme WHERE active='1'";
$themecommand=mysql_query($themesql);
while($theme=mysql_fetch_array($themecommand)){
	echo "<link href='../css/theme-color/".$theme['name_theme']."/extension.css' rel='stylesheet'>
	<link href='../css/theme-color/".$theme['name_theme']."/bootstrap.css' rel='stylesheet'>
	<link href='../css/theme-color/".$theme['name_theme']."/sb-admin.css' rel='stylesheet'>";
}
}

	
function set_theme(){
	if(isset($_POST['setting_theme'])){
		$theme=$_POST['theme'];
	$sql="UPDATE theme SET active = '0'";
	$sql2="UPDATE theme SET active= '1' WHERE name_theme='$theme'";
	If(mysql_query($sql)){
	If(mysql_query($sql2)){
		echo "<div class='alert alert-success' role='alert' style='position:fixed;right:10px;top:70px;z-index:1000;' id='notifikasi'>Berhasil Memasang Theme</div>";
		echo "<meta http-equiv='refresh' content='0;url=setting.php'>";
		}
}
	}
}

function user_profile(){
	$sql="SELECT * FROM user WHERE username = '".$_SESSION['username']."'";
	$command=mysql_query($sql);
	while($user=mysql_fetch_array($command)){
		echo "<tr><td>Nama: </td><td>".$user['nama']."</td></tr>";
		echo "<tr><td>Username: </td><td>".$user['username']."</td></tr>";
		echo "<tr><td>Sebagai: </td><td>".$user['jabatan']."</td></tr>";
		echo "<tr><td>Jabatan: </td><td>".$user['crew']."</td></tr>";
	}
}

function user_image(){
	$sql="SELECT * FROM user WHERE username = '".$_SESSION['username']."'";
	$command=mysql_query($sql);
	while($user=mysql_fetch_array($command)){
		echo "<image class='center-block' src='".$user['foto']."' width='150' height='200'>";
	}
}

?>