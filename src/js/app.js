require('bootstrap');

// Add your custom JS here.
jQuery(document).ready(function($) {
    $('.grid').masonry({
        // options
        itemSelector: '.grid-item',
        columnWidth: 300
      });

    // Open and close navbar toggler menu on mobile

    const navbarToggler = document.querySelector('#navbar-toggler');
    const menu = document.querySelector('.navbar-collapse');
    const mobileImage = document.querySelector('.logo-container');

    navbarToggler.onclick = function() {
      navbarToggler.classList.toggle('active');
      menu.classList.toggle('active');
      mobileImage.classList.toggle('active');
    }

    document.addEventListener('click', e => {

      if(!navbarToggler.contains(e.target) && !menu.contains(e.target)) {
         
        navbarToggler.classList.remove('active');
        menu.classList.remove('active');
        mobileImage.classList.remove('active');
      }
    });

   

});

(function ($) {
  /*----------------------------------------
          SVG Inject With Vivus(After Inject) 
     ------------------------------------------*/
     SVGInject(document.querySelectorAll("img.svgInject"), {
         makeIdsUnique: true,
         afterInject: function (img, svg) {
             new Vivus(svg, {
                 duration: 80
             });
         }
     });
     /* Vivus On Hover */
     $('[data-vivus-hover]').hover(function () {
         var svg = $(this).find('svg')[0];
         new Vivus(svg, {
             duration: 50
         });
     })
 

 
 })(jQuery);