
            <div class="about-col">
              <div class="img">
                <img src="images/digi.jpg" alt="" class="img-responsive">
              
              </div>
              <h2 class="title text-center"><a href="#">Digital Signature</a></h2>


				
<?php $string = "We offer Class 3 Digital Signature (DSC) to individuals and organizations 
DSC for both Indian and foreign applicant. The main function of this certificate is to authenticate 
the details of the signer. It re-affirms the already mentioned data of the user." ;
if (strlen($string) > 150) {
$trimstring = substr($string, 0, 150). ' <a href="#">Read more...</a>';
} else {
$trimstring = $string;
}
echo $trimstring;
//Output : Lorem Ipsum is simply dum [readmore...][1]
?>

</div>
       