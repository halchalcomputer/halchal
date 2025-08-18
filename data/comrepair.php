			<div class="about-col">
              <div class="img">
                <img src="images/repair.jpg" alt="" class="img-responsive">
              
              </div>
              <h2 class="title text-center"><a href="#">Computer Repair</a></h2>

		
		
		
		<?php $string = "We offer on-site computer repair, upgrades, cable/dsl modem installation, 
		networking, data backup, system security and new custom built boxes within 48 hours of the order." ;
if (strlen($string) > 150) {
$trimstring = substr($string, 0, 150). ' <a href="#">Read more...</a>';
} else {
$trimstring = $string;
}
echo $trimstring;
//Output : Lorem Ipsum is simply dum [readmore...][1]
?>
			  
			  </div>