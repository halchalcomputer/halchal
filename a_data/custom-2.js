

$(function() {
$('#myCarousel').carousel({
	interval: 3000,
	pause: "false"
});
$('#playButton').click(function() {
	$('#myCarousel').carousel('cycle');
});
$('#pauseButton').click(function() {
	$('#myCarousel').carousel('pause');
});
});



/* Menu Accesss */
(function($) { //create closure so we can safely use $ as alias for jQuery
$(document).ready(function() {
	// initialise plugin
	var example = $('#navaccess, #menu').superfish({
		//add options here if required
	});
	// buttons to demonstrate Superfish's public methods
	$('.destroy').on('click', function() {
		example.superfish('destroy');
	});
	$('.init').on('click', function() {
		example.superfish();
	});
	$('.open').on('click', function() {
		example.children('li:first').superfish('show');
	});
	$('.close').on('click', function() {
		example.children('li:first').superfish('hide');
	});
});
})(jQuery);




jQuery(document).ready(function () {
jQuery('#main-nav nav').meanmenu()
});






$(document).ready(function() {

var multilines = $('#multilines .newsticker').newsTicker({
row_height: 62,
speed: 800,

stopButton: $('#btn_play .stop-button'),
startButton: $('#btn_play .start-button'),
});

var multilines1 = $('#multilines1 .newsticker1').newsTicker({
row_height: 92,
speed: 800,

/* 	stopButton: $('#btn_up .up-button'),
	startButton: $('#btn_doun .down-button'),*/

prevButton: $('#btn_up .up-button'),
nextButton: $('#multilines .next-button'),
});

});



$(document).ready(function(){
//$(function(){
		$('#vertical-ticker').totemticker({
		row_height	:	'55px'   ,
		next		:	'#ticker-next',
		previous	:	'#ticker-previous',
		stop		:	'#stop',
		start		:	'#start',
		mousestop	:	true
	});
		$('#vertical-ticker1').totemticker({
		row_height	:	'55px'   ,
		next		:	'#ticker-next',
		previous	:	'#ticker-previous',
		stop		:	'#stop',
		start		:	'#start',
		mousestop	:	true
	});
		$('#vertical-ticker2').totemticker({
		row_height	:	'55px'   ,
		next		:	'#ticker-next',
		previous	:	'#ticker-previous',
		stop		:	'#stop',
		start		:	'#start',
		mousestop	:	true
	});

//});		
});	


// initialise plugins
if (getCookie("mysheet") == "change") {
setStylesheet("change");
} else if (getCookie("mysheet") == "style") {
setStylesheet("style");
} else {
setStylesheet("");
};
