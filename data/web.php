
            <div class="about-col">
              <div class="img">
                <img src="images/web.jpg" alt="" class="img-responsive">
              
              </div>
              <h2 class="title text-center"><a href="#">Web Development</a></h2>


				
<?php $string = "We offer professional web design services at affordable rates to help 
your business attract more visitors and keep them on your site! More than beautiful design" ;
if (strlen($string) > 150) {
$trimstring = substr($string, 0, 150). ' <a href="#">Read more...</a>';
} else {
$trimstring = $string;
}
echo $trimstring;
//Output : Lorem Ipsum is simply dum [readmore...][1]
?>

</div>
       