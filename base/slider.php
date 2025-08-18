
<style>
* {box-sizing: border-box;}
body {font-family: Verdana, sans-serif;}
.mySlides {display: none;}
img {vertical-align: middle;}

/* Slideshow container */
.slideshow-container {
  max-width: 1000px;
  position: relative;
  margin: auto;
}

/* Caption text */
.text {
  color: #f2f2f2;
  font-size: 15px;
  padding: 8px 12px;
  position: absolute;
  bottom: 8px;
  width: 100%;
  text-align: center;
}


/* The dots/bullets/indicators */
.dot {
  height: 15px;
  width: 15px;
  margin: 0 2px;
  background-color: #bbb;
  border-radius: 50%;
  display: inline-block;
  transition: background-color 0.6s ease;
}

.active {
  background-color: #717171;
}

/* Fading animation */
.fade {
  -webkit-animation-name: fade;
  -webkit-animation-duration: .5s;
  animation-name: fade;
  animation-duration: 7.5s;
}

@-webkit-keyframes fade {
  from {opacity: .4} 
  to {opacity: 1}
}

@keyframes fade {
  from {opacity: .4} 
  to {opacity: 1}
}

/* On smaller screens, decrease text size */
@media only screen and (max-width: 300px) {
  .text {font-size: 11px}
}
</style>

					<!-- Slider Board -->



<div class="slideshow-container-fluid footer_display" >

<Div class="container " >
	<div class="row"> 
		<div class="col-sm-4 ">
	
	<img src="images/banner.jpg" style="width:80%">
	<h4 class="text-primary"> BUSINESS </h4>
	<p class="text-justify">The Perpose of a Business "It is to creat a customer who creates customers"</p>
		</div>






<div class="col-sm-8">

<div class="mySlides fade">
  <img src="images/slides/photo1.jpg" style="width:100%"> 
</div>

<div class="mySlides fade">
  <img src="images/slides/photo2.jpg" style="width:100%">  
</div>

<div class="mySlides fade">
  <img src="images/slides/photo3.jpg" style="width:100%">  
</div>

<div class="mySlides fade">
  <img src="images/slides/photo4.jpg" style="width:100%">
</div> 
 
<div class="mySlides fade">
  <img src="images/slides/photo5.jpg" style="width:100%">
</div>

<div class="mySlides fade">
  <img src="images/slides/photo6.jpg" style="width:100%"> 
</div>

<div class="mySlides fade">
  <img src="images/slides/photo7.jpg" style="width:100%">  
</div>

<div class="mySlides fade">
  <img src="images/slides/photo8.jpg" style="width:100%">  
</div>
<br>

<div style="text-align:center">
  <span class="dot"></span> 
  <span class="dot"></span> 
  <span class="dot"></span> 
  <span class="dot"></span>
  <span class="dot"></span> 
  <span class="dot"></span> 
  <span class="dot"></span> 
  <span class="dot"></span>
</div>

</div>
</div>
</div>
</div>




<script>
var slideIndex = 0;
showSlides();

function showSlides() {
  var i;
  var slides = document.getElementsByClassName("mySlides");
  var dots = document.getElementsByClassName("dot");
  for (i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";  
  }
  slideIndex++;
  if (slideIndex > slides.length) {slideIndex = 1}    
  for (i = 0; i < dots.length; i++) {
    dots[i].className = dots[i].className.replace(" active", "");
  }
  slides[slideIndex-1].style.display = "block";  
  dots[slideIndex-1].className += " active";
  setTimeout(showSlides, 4000); // Change image every 2 seconds
}
</script>

 