<?php
include('conf.php');
$msg="";
if(isset($_POST['name']) && isset($_POST['email']) && isset($_POST['mobile']) && isset($_POST['comment'])){
	$name=mysqli_real_escape_string($link,$_POST['name']);
	$email=mysqli_real_escape_string($link,$_POST['email']);
	$mobile=mysqli_real_escape_string($link,$_POST['mobile']);
	$comment=mysqli_real_escape_string($link,$_POST['comment']);
	
	mysqli_query($link,"insert into contact(name,email,mobile,comment) values('$name','$email','$mobile','$comment')");
	$msg="Thank you for getting in touch!<br> 

We appreciate you contacting us. One of our colleagues will get back in touch with you soon!Have a great day!";
	
	$html="<table><tr><td>Name</td><td>$name</td></tr><tr><td>Email</td><td>$email</td></tr><tr><td>Mobile</td><td>$mobile</td></tr><tr><td>Comment</td><td>$comment</td></tr></table>";
	
	include('smtp/PHPMailerAutoload.php');
	$mail=new PHPMailer(true);
	$mail->isSMTP();
	$mail->Host="smtp.gmail.com";
	$mail->Port=587;
	$mail->SMTPSecure="tls";
	$mail->SMTPAuth=true;
	$mail->Username="shashibittu82@gmail.com";
	$mail->Password="elishavipin";
	$mail->SetFrom("shashibittu82@gmail.com");
	$mail->addAddress("halchalcomputer@gmail.com");
	$mail->IsHTML(true);
	$mail->Subject="$name";
	$mail->Body=$html;
	$mail->SMTPOptions=array('ssl'=>array(
		'verify_peer'=>false,
		'verify_peer_name'=>false,
		'allow_self_signed'=>false
	));
	if($mail->send()){
		//echo "Mail send";
	}else{
		//echo "Error occur";
	}
	echo $msg;
}
?>