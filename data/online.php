
            <div class="about-col">
              <div class="img">
                <img src="images/online.jpg" alt="" class="img-responsive">
              
              </div>
              <h2 class="title text-center"><a href="#">Online Services</a></h2>


				
<?php $string = "We provide Various services like Forms Download and Submission, 
Online Tender Filling,Passport , Licenses, Permit , NIOS Registration, Aadhar Printing, IRCTC, 
Air and Bus Ticket Services, Examination Form, Results declaration, Students Admission etc." ;
if (strlen($string) > 150) {
$trimstring = substr($string, 0, 150). ' <a href="#">Read more...</a>';
} else {
$trimstring = $string;
}
echo $trimstring;
//Output : Lorem Ipsum is simply dum [readmore...][1]
?>

</div>
       