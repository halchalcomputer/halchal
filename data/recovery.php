
            <div class="about-col">
              <div class="img">
                <img src="images/data.jpg" alt="" class="img-responsive">
              
              </div>
              <h2 class="title text-center"><a href="#">Data Recovery</a></h2>


				
<?php $string = "The cost of a Data Loss Event is directly related to the 
value of the data and the length of time that it is needed. Min Charges Rs: 1500/-. 
The services in data recovery  are at present in the process of expanding its customer 
base in Mumbai and the region to enhance its presence in the domestic market." ;
if (strlen($string) > 150) {
$trimstring = substr($string, 0, 150). ' <a href="#">Read more...</a>';
} else {
$trimstring = $string;
}
echo $trimstring;
//Output : Lorem Ipsum is simply dum [readmore...][1]
?>

</div>
       