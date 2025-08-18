
            <div class="about-col">
              <div class="img">
                <img src="images/network.jpg" alt="" class="img-responsive">
              
              </div>
              <h2 class="title text-center"><a href="#">Networking</a></h2>

		
			<?php $string = "The comprehensive Networking Installation support that we provide to our 
			clients is eagerly sought after for their clever solutions and time bound features" ;
if (strlen($string) > 150) {
$trimstring = substr($string, 0, 150). ' <a href="#">Read more...</a>';
} else {
$trimstring = $string;
}
echo $trimstring;
//Output : Lorem Ipsum is simply dum [readmore...][1]
?>	
		
		
            </div>
       
