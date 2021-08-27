<script src="js/jquery-2.2.3.min.js"></script>
<!-- //js -->
<!-- script for password match -->
<!-- script for password match -->
<!-- testimonials  Responsiveslides -->
<script src="js/responsiveslides.min.js"></script>
<script>
  function showData(url)
  {
    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () 
    {
      if (this.readyState == 4 && this.status == 200)
      {
        document.getElementById("rate_list").innerHTML = this.responseText;
      }
    };
    xhttp.open("GET", url, true);
    xhttp.send();
  }
  
  function mouseOverRating(rating) 
  {
    resetRatingStars();
   
    for (var i = 1; i <= rating; i++)
    {
      var ratingId =i;
      document.getElementById(ratingId).style.color = "#ff6e00";
    }
  }
   
  function resetRatingStars()
  {
    for (var i = 1; i <= 5; i++)
    {
      var ratingId =i;
      document.getElementById(ratingId).style.color = "#9E9E9E";
    }
  }
   
  function mouseOutRating(userRating) 
  {
    var ratingId;
    if(userRating !=0) 
    {
      for (var i = 1; i <= userRating; i++) 
      {
        ratingId = i;
        document.getElementById(ratingId).style.color = "#ff6e00";
      }
   }
   if(userRating <= 5) 
   {
      for (var i = (userRating+1); i <= 5; i++) 
      {
        ratingId = i;
        document.getElementById(ratingId).style.color = "#9E9E9E";
      }
    }
  }
  
  function addRating (ratingValue) 
  {
    var xhttp = new XMLHttpRequest();
   showData('getRatingData.php');
    xhttp.onreadystatechange = function ()
    {
      if (this.readyState == 4 && this.status == 200) 
      {
        showData('getRatingData.php');
  
        if(this.responseText != "success") 
        {
          alert(this.responseText);
        }
      }
    };
   
    xhttp.open("POST", "insertRating.php", true);
    xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    var parameters = "index=" + ratingValue;
    xhttp.send(parameters);
  }
  // You can also use"$(window).load(function() {"
  
  $(function () 
  {
        // Slideshow 4
    $("#slider3").responsiveSlides({
        auto: true,
        pager: true,
        nav: false,
        speed: 500,
        namespace: "callbacks",
        before: function () {
            $('.events').append("<li>before event fired.</li>");
        },
        after: function () {
            $('.events').append("<li>after event fired.</li>");
        }
    });
    
  });
</script>
<!-- //testimonials  Responsiveslides -->
<!-- start-smooth-scrolling -->
<script src="js/move-top.js"></script>
<script src="js/easing.js"></script>
<script>
  function fixheader() {
  var x = $(window).width();
  var isInIFrame = (window.location != window.parent.location);
  
  if(isInIFrame==true){document.getElementById('header').style.display = "none";}
  else {
  if ( ! $( 'body' ).hasClass( 'fixed-header' ) ) {
  $( 'body' ).css( 'padding-top', 0 );
  } else {
  $( 'body' ).css( 'padding-top', $( '#header' ).outerHeight() - 4 );
  }
  }
  
  
  }
       jQuery(document).ready(function ($) {
        
       
           $(".scroll").click(function (event) {
               event.preventDefault();
       
               $('html,body').animate({
                   scrollTop: $(this.hash).offset().top
               }, 1000);
           });
       });
    
</script>
<!-- //end-smooth-scrolling -->
<!-- smooth-scrolling-of-move-up -->
<script>
  $(document).ready(function () {
     $('.alert').delay(5000).fadeOut();
  
      $().UItoTop({
          easingType: 'easeOutQuart'
      });
  
  });
</script>
<script src="js/SmoothScroll.min.js"></script>
<!-- //smooth-scrolling-of-move-up -->
<script src="js/counter.js"></script>
<!-- //stats -->
<!-- Bootstrap core JavaScript
  ================================================== -->
<!-- Placed at the end of the document so the pages load faster -->
<script src="js/bootstrap.js"></script>
<script type="text/javascript">
  function myFunction() 
  {
    var dots = document.getElementById("dots");
    var moreText = document.getElementById("more1");
    var btnText = document.getElementById("myBtn");
    
    if (dots.style.display === "none") 
    {
      dots.style.display = "inline";
      btnText.innerHTML = "Read more";
      moreText.style.display = "none";
    } 
    else
    {
      dots.style.display = "none";
      btnText.innerHTML = "Read less";
      moreText.style.display = "inline";
    }
  }
  
</script>