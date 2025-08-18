	

	<div class="about-col">
              <div class="img">
                <img src="products/image/Lab.jpg" alt="" class="img-responsive">
              
              </div>
              <h1 class="text-center"><a href="hclabmain.php">H C Lab</a></h1>

		
		
		
		<?php $string = "H C Lab is a Windows based application software to provide Medical Laboratory 
		Management Solutions to help businesses in health care Industry. The solution offers features 
		and functionalities such as patient registration, Patient Test reports, billing etc." ;
if (strlen($string) > 150) {
$trimstring = substr($string, 0, 150). ' <a href="hclabmain.php">Read more...</a>';
} else {
$trimstring = $string;
}
echo $trimstring;
//Output : Lorem Ipsum is simply dum [readmore...][1]
?>
			  
			  </div>