
            <div class="about-col">
              <div class="img">
                <img src="images/print.jpg" alt="" class="img-responsive">
              
              </div>
              <h2 class="title text-center"><a href="#">Printer Maintanance</a></h2>


				
<?php $string = "We can provide printer repair and maintenance. We Repair: Dot Matrix, 
Laser Printer, Ink-Jet Printer. Provide AMC: Yes. We Can Fix: Ink Problem, Hardware Problem, Display 
Problem, Cartridge Problem and we're confident that we can fix any issue that your Printer." ;
if (strlen($string) > 150) {
$trimstring = substr($string, 0, 150). ' <a href="#">Read more...</a>';
} else {
$trimstring = $string;
}
echo $trimstring;
//Output : Lorem Ipsum is simply dum [readmore...][1]
?>

</div>
       