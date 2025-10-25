 // $(".circle-circle").hide();
$("#handover-desc").hide();
$("#qualityCheck-desc").hide();
$("#executation-desc").hide();
$("#DoTheDesign-desc").hide();
// $("#knowTheClient-decs").hide();

$("#handover").hover(
  function() {
    // $(".circle-circle").show();
    $("#handover-desc").show();
    $("#knowTheClient-decs").hide();
  },
  function() {
    // $(".circle-circle").hide();
    $("#handover-desc").hide();
    $("#knowTheClient-decs").show();
  }
);
$("#qualityCheck").hover(
  function() {
    // $(".circle-circle").show();
    $("#qualityCheck-desc").show();
    $("#knowTheClient-decs").hide();
  },
  function() {
    // $(".circle-circle").hide();
    $("#qualityCheck-desc").hide();
    $("#knowTheClient-decs").show();
  }
);
$("#executation").hover(
  function() {
    // $(".circle-circle").show();
    $("#executation-desc").show();
    $("#knowTheClient-decs").hide();
  },
  function() {
    // $(".circle-circle").hide();
    $("#executation-desc").hide();
    $("#knowTheClient-decs").show();
  }
);
$("#DoTheDesign").hover(
  function() {
    // $(".circle-circle").show();
    $("#DoTheDesign-desc").show();
    $("#knowTheClient-decs").hide();
  },
  function() {
    // $(".circle-circle").hide();
    $("#DoTheDesign-desc").hide();
    $("#knowTheClient-decs").show();
  }
);
$("#knowTheClient").hover(
  function() {
    // $(".circle-circle").show();
    $("#knowTheClient-decs").show();
  },
  function() {
    // $(".circle-circle").hide();
    // $("#knowTheClient-decs").();
  }
);

$(".regular").slick({
  dots: false,
  infinite: true,
  slidesToShow: 3,
  autoplay: true,
  autoplaySpeed: 1000,
  // slidesToScroll: 3,
  prevArrow: $(".sprev"),
  nextArrow: $(".snxt")
});

// $(document).ready(function() {
//   var wheight = $(window).height();

//   $(".fullheight").css("height", wheight);

//   $("#carouselExampleIndicators .carousel-item img").each(function() {
//     var imgSrc = $(this).attr("src");

//     $(this)
//       .parent()
//       .css({ "background-image": "url(" + imgSrc + ")" });

//     $(this).remove();

//     $(window).resize(function() {
//       wheight = $(window).height();

//       $(".fullheight").css("height", wheight);
//     });
//   });
// });

$(document).ready(function() {
  setTimeout(function() {
    $("#exampleModalCenter").modal("show");
  }, 15000);

  // $("#exampleModalCenter").modal("show");
});

// profile

var scrolled = 0;
var iScrollHeight = $(".desc .quote").prop("scrollHeight");
// alert(iScrollHeight);

$(".desc .down").on("click", function() {
  if (scrolled < iScrollHeight - 80) {
    scrolled = scrolled + 10;
    //alert(scrolled);
  }
  // alert('asas');

  $(".desc .quote").animate({
    scrollTop: scrolled
  });
});

$(".desc .up").on("click", function() {
  if (scrolled > 0) scrolled = scrolled - 10;
  // alert('asas');

  $(".desc .quote").animate({
    scrollTop: scrolled
  });
});

$(document).ready(function() {
  $(".bkg").click(function() {
    var bg = $(this).css("background-image");
    bg = bg
      .replace("url(", "")
      .replace(")", "")
      .replace(/\"/gi, "");
    // alert(bg);
    $("img.pic").attr("src", bg);
    $(".dt").text($(this).attr("data"));
    $(".book-pass").attr("href", $(this).attr("link"));
    $(".book-pass").css("display", "inline-block");
  });

  $("a[href^='#']").click(function(e) {
    e.preventDefault();

    var position = $($(this).attr("href")).offset().top - 56;

    $("body, html").animate(
      {
        scrollTop: position
      },
      1000
    );
  });
});

/* $(function() {
  $(".video-link").jqueryVideoLightning({
    autoplay: 1,
    backdrop_color: "#ddd",
    backdrop_opacity: 0.6,
    glow: 20,
    glow_color: "#000"
  });
}); */



$(document).ready(function(){
	
	// var wheight = $(window).height();
	
	// $('.slider_head #carouselheader .carousel-item').css('height',wheight);
	
	$('.slider_head #carouselheader .carousel-item img').each(function(){
		
		var imgSrc = $(this).attr('src');
		
		$(this).parent().css({'background-image':'url('+imgSrc+')'});
		
		$(this).remove();
		
		$(window).resize(function(){
			
			wheight = $(window).height();
			
			$('.slider_head #carouselheader .carousel-item').css('height',wheight);
			
		});
		
	});
	
});

// ===== Scroll to Top ==== 
$(window).scroll(function() {
  if ($(this).scrollTop() >= 50) {        // If page is scrolled more than 50px
      $('#return-to-top').fadeIn(200);    // Fade in the arrow
  } else {
      $('#return-to-top').fadeOut(200);   // Else fade out the arrow
  }
});
$('#return-to-top').click(function() {      // When arrow is clicked
  $('body,html').animate({
      scrollTop : 0                       // Scroll to top of body
  }, 500);
});


$('#carouselheader input').focus(function() { 
  $('#carouselheader').carousel('pause'); 
  // console.log('pause');
}); 

$('#carouselheader textarea').focus(function() { 
  $('#carouselheader').carousel('pause'); 
  // console.log('pause');
}); 

$('#carouselheader input').blur(function() { 
  $('#carouselheader').carousel('cycle'); 
  // console.log('pause');
}); 

$('#carouselheader textarea').blur(function() { 
  $('#carouselheader').carousel('cycle'); 
  // console.log('pause');
}); 



var elem = document.getElementById('contactform');
var opened = false; 
elem.style.right="-400px  "
document.getElementById('contact-button').onclick = function() {
if (opened) {
  // Animate(elem, 'left', 800, 0, -405);    
  console.log("close");
  elem.style.right = "0"
  opened = false;
} else {
  // Animate(elem, 'left', 800, -405, 0);
  console.log("open");
  elem.style.right = "-400px"
  opened = true;  
}  
}

var elem_sm = document.getElementById('contactform-sm');
elem_sm.style.bottom= "-416px";
var opened_sm = false; 
document.getElementById('contact-button-sm').onclick = function() {
if (opened_sm) {
  // Animate(elem, 'left', 800, 0, -405);    
  console.log("close-sm");
  elem_sm.style.bottom = "-27px";
  opened_sm = false;
} else {
  // Animate(elem, 'left', 800, -405, 0);
  console.log("open-sm");
  elem_sm.style.bottom= "-416px";
  opened_sm = true;  
}  
}

