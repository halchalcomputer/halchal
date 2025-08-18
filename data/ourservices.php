	    
            <div class="about-col">
              <div class="img">
                <img src="images/it.jpg" alt="" class="img-responsive">
              
              </div>
              <h2 class="title text-center"><a href="#">Our Services</a></h2>

		
					<?php $string = "We provide computer Hardware & network maintenance, Internet related solutions, 
					OS Solutions, Laptop Services, Printer Maintenance, data recovery services etc." ;
if (strlen($string) > 150) {
$trimstring = substr($string, 0, 150). ' <a href="#">Read more...</a>';
} else {
$trimstring = $string;
}
echo $trimstring;
//Output : Lorem Ipsum is simply dum [readmore...][1]
?>
		
		
            </div>
    