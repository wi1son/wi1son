
$(function($) {
      if ( !$.browser.webkit ) 
      $("#cube").show()
});
     
$('li').click(function(){
       return $(this).gfxExplodeOut({
         reset: false
       }).delay(1).gfxExplodeIn();
     });

$(function($) {
	$("#cube").gfxCube({
        width: 600,
        height: 650
     });
        });
       
$(".front").click(function() {
  return $("#cube").trigger("cube", "left");
});

$(".back").click(function() {
  return $("#cube").trigger("cube", "front");
});

$(".left").click(function() {
  return $("#cube").trigger("cube", "right");
});

$(".right").click(function() {
  return $("#cube").trigger("cube", "top");
});

$(".top").click(function() {
  return $("#cube").trigger("cube", "bottom");
});

$(".bottom").click(function() {
  return $("#cube").trigger("cube", "front");
});
 
 });

    



//-- GFX 3D Lib animation -->
/*
//-- Explode on link click animation -->
    $(".navmain").click(function() {
       return $(this).gfxExplodeOut({
         reset: false
       }).delay(300).gfxExplodeIn();
     });

//-- Cube animation -->
jQuery(function($) {
	$("#cube").gfxCube({
        width: 500,
        height: 290
     });
     
$(".front").click(function() {
  return $("#cube").trigger("cube", "right");
});

$(".back").click(function() {
  return $("#cube").trigger("cube", "top");
});

$(".left").click(function() {
  return $("#cube").trigger("cube", "back");
});

$(".right").click(function() {
  return $("#cube").trigger("cube", "left");
});

$(".top").click(function() {
  return $("#cube").trigger("cube", "bottom");
});

$(".bottom").click(function() {
  return $("#cube").trigger("cube", "front");
});


/*   
$(document).ready(function() {
	$("#cube").gfxCube({
  width: 500,
  height: 600
});


});
*/


//-- Center Up animation -->


  

  /* Didn't work...


	  $(document).ready(function() {
	   $("[href]").each(function() {
	    if (this.href == window.location.href) {
	      $(li.navmain).color("#000000");
		    }
		 });
	     });
	

  $(document).ready(function(){
  $(".col").onmouseover(function(){
    $(".col").animate({
    backgroundPositionX:"+=100px", 
    backgroundPositionY:"+=200px"
    });
  });

$(window).load(function() {
  $("#centerup").animate({bottom:"-=300px"});
  	});

 var canSee = true;

$(window).scroll(function() {
    if ($(this).scrollTop() > 100 && canSee) {
        $("#centerup").animate({up:"-=200px"});
        canSee = false;
    } else if ($(this).scrollTop() <= 100 && !canSee) {
        $("#centerup").animate({up:"+=200px"});
        canSee = true;
    }
});
});

//$(document).ready(function() {
//	$('#centerup').animate({ left: '+=800' }, 8000); // this is RELATIVE positioning
    // or
//    $('#centerup').animate({ left: '1000px' }, 8000); // this is ABSOLUTE positioning
	});
	
*/