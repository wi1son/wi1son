
//-- show on load -->

$(function(){
        $('#row').hide();
});
	$(window).load(function() {
        $("#row").show();
});

//-- Call fancyBox -->

$(document).ready(function() {
	$(".fancybox").fancybox();
	});
	

//-- Slider main -->
 
  var curentImageNumber = 0;
  var imageNumber;
  var imagesList;
  
  var mainDivWidth;
  
  function startShow(){
   imageList = $("#slider img");
   imagesNumber = imageList.length;
   
   
   
   $("#slider").html($("<div id='myDiv'>"));
   $("#myDiv").html($("<img id='myImage1'>"));
   $("#myDiv").append($("<img id='myImage2'>"));
   $("#myDiv").css('width', "200%");
   
   $("#slider").css('overflow','hidden');
   $("#slider").css('width', imageList.get(0).width);
   $("#slider").css('height', imageList.get(0).height);
   
   
   
   $("#myImage1").attr("src", imageList.get(0).src);
   $("#myImage2").attr("src", imageList.get(1).src);
   
   setTimeout(slideImagesLeft, 3000);
  };
  
  function setNextImages(){
  m = $("#slider").css("margin-left");
   curentImageNumber = (curentImageNumber + 1 ) % imagesNumber;
   nextImageNumber = (curentImageNumber + 1 ) % imagesNumber;
   
   
   $("#myImage1").attr("src", imageList.get(curentImageNumber).src);
   $("#myImage2").attr("src", imageList.get(nextImageNumber).src);
   
   $("#myDiv").css("margin-left", "0pt");
   setTimeout(slideImagesLeft, 6000);

  };
   
  function slideImagesLeft(){
    
   mainDivWidth = $("#slider").css("width");
   //Set the src of the image
   //We use the name of the img tag
   $("#myDiv").animate({
                          "margin-left": "-800px"
                         }, 2000, setNextImages);
  };

	
	
//-- Small Slideshows -->	

$(function() {
    var $slideshow = $('#slideshow'),
    $slides = [],
    active = null;
    
    // build the slides array from the children of the slideshow.  this will pull in any children, so adjust the scope if needed
    $slideshow.children().each(function(i) {
        var $thisSlide = $(this);
        
        // if its the active slide then set it to this index
        if ( $thisSlide.hasClass('active') ) active = i;
        
        $slides.push( $thisSlide );
    });
    
    // if no active slide, take the last one
    if ( active === null ) active = $slides.length - 1;
    
    function slideSwitch() {
        // add the last-active class to the previously active slide
        var $lastActive = $slides[active];
        $lastActive.addClass('last-active');
        
        // find the next slide
        active++;
        
        // set to zero if it's too high
        if ( active >= $slides.length ) active = 0;
        
        var $nextActive = $slides[active];
    
        $nextActive.css({opacity: 0.0})
            .addClass('active')
            .animate({opacity: 1.0}, 1000, function() {
                $lastActive.removeClass('active last-active');
            });
    }

    // start the interval
    setInterval( slideSwitch, 3000 );
});	
	
	


	






	


