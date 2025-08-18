
<head>
	<meta charaet="UFT-8">
	<title>Halchal Computer</title>

	<link rel="stylesheet" href="css/bootstrap.css" />
	<link rel="stylesheet" href="css/mystyle.css" />
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.6.3/css/font-awesome.min.css" />
	
	
	<link rel="icon" type="image/png" href="images/icons/favicon.ico"/>
	<link rel="stylesheet" type="text/css" href="css/util.css">
	<link rel="stylesheet" type="text/css" href="css/main.css">


	
</head>

<?php include "base/menu.php";?>
<?php include "base/logo.php";?>
<?php include "base/button.php";?>
</br>
<?php include "base/slider.php";?>
</br>


<div class="container" >
<div class="row" style="text-align:center;"> 
<h4><span style="color:red;" id="msg"></span></h4>
</div>
</div>

<div class="container-fluid">
	<div class="row"> 
			<div class="col-sm-12 img-thumbnail">
		<div class="container" style="text-align: center;">
		<h1> VIPAN KUMAR </h1>
		<h3>  </h3>
		<h4> Address </h4>
		<h5> Near HP State Co-Operative Bank,</br> 1st Floor, Gandhi Chowk,</br> Ghumarwin, Distt. Bilaspur </br> Himachal Pradesh - 174021 </br>India </h5>
		</div>
		</div>
	</div>
</div>	


<Div class="container" >
	<div class="row"> 


	
		<div class="col-sm-12">
			<div class="container-fluid" style="background-color:lightblue;">

			<form method="post" id="frmContactus" class="">
				<span class="" style="text-align: center;">
					<h1>Get in Touch</h1>
				</span>
				
				<div class="col-sm-6">
			<div class="container" >
		<div class="wrap-contact100">
				<div class="wrap-input100 validate-input" data-validate="Name is required">
					<input class="input100" id="name" type="text" name="name" placeholder="Name" required>

				</div>

				<div class="wrap-input100 validate-input" data-validate = "Valid email is required: ex@abc.xyz">
					<input class="input100" id="email" type="text" name="email" placeholder="Email" required>
					<label class="label-input100" for="email">
						<span class="lnr lnr-envelope"></span>
					</label>
				</div>

				<div class="wrap-input100 validate-input" data-validate = "Mobile is required">
					<input class="input100" id="mobile" type="text" name="mobile" placeholder="Mobile No." required>
					<label class="label-input100" for="phone">
						<span class="lnr lnr-phone-handset"></span>
					</label>
				</div>
				
				</div>
				</div>
				</div>
				

				
				<div class="col-sm-6">
				<div class="container">
				<div class="wrap-contact100">

				<div class="validate-input" data-validate = "Message is required">
					<textarea style="width: 90%; max-width: 90%;" rows="13" class="" name="comment" id="comment" placeholder="Your message..." required></textarea>
				</div>

				</div>
				</div>
				</div>
				

				
				<div class="col-sm-12">
				<div class="container-contact100-form-btn">
					<div class="wrap-contact100-form-btn" style="margin-left:auto;margin-right:auto;">
						<div class="contact100-form-bgbtn"></div>
						<button  type="submit" class="contact100-form-btn"  name="submit" id="submit">
							Send Email
						</button>
						
					</div>
				</div>
				</div>
			</form>

	</div>
		</div>
	</div>
</div>



	  <script>
	  jQuery('#frmContactus').on('submit',function(e){
		jQuery('#msg').html('');
		jQuery('#submit').html('Please wait');
		jQuery('#submit').attr('disabled',true);
		jQuery.ajax({
			url:'submit.php',
			type:'post',
			data:jQuery('#frmContactus').serialize(),
			success:function(result){
				jQuery('#msg').html(result);
				jQuery('#submit').html('Submit');
				jQuery('#submit').attr('disabled',false);
				jQuery('#frmContactus')[0].reset();
			}
		});
		e.preventDefault();
	  });
	  </script>
	  



<Div class="container-fluid" >
	<div class="row">
                <div class="col-sm-12">
				</div>
	</div>
</div>

<?php include ("base/footer.php");?>


