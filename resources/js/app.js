import './jquery-setup';  
import 'preline';    
import 'owl.carousel'; 

import _, { method } from 'lodash'; 
import dropzone from 'dropzone';   
import Toastify from 'toastify-js'; 
import noUiSlider from 'nouislider';
import ApexCharts from 'apexcharts'; 
import DataTable from 'datatables.net-dt'; 
import confetti from 'canvas-confetti';
import Clipboard from 'clipboard';
import Swal from 'sweetalert2';
import 'parsleyjs';  
import { Calendar } from 'vanilla-calendar-pro';

import Echo from 'laravel-echo';

import Pusher from 'pusher-js';
import { HSOverlay } from 'preline';


/*-------------------------------------------
     BIND ALL NPM PACKAGES TO WINDOW
---------------------------------------------*/
 
window._ = _; 
window.ApexCharts = ApexCharts;
window.noUiSlider = noUiSlider;
window.Toastify = Toastify;
window.Dropzone = dropzone;
window.DataTable = DataTable; 
window.confetti = confetti; 
window.Clipboard = Clipboard; 
window.Pusher = Pusher; 
window.Calendar = Calendar;
window.Swal = Swal;
  
window.HSStaticMethods.autoInit()

Dropzone.autoDiscover = false;

/*-------------------------------------------
        SETUP LARAVEL ECHO WEBSOCKET
---------------------------------------------*/

window.Echo = new Echo({
	broadcaster: 'reverb',
	key: import.meta.env.VITE_REVERB_APP_KEY,
	wsHost: import.meta.env.VITE_REVERB_HOST,
	wsPort: import.meta.env.VITE_REVERB_PORT ?? 80,
	wssPort: import.meta.env.VITE_REVERB_PORT ?? 443,
	forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
	enabledTransports: ['ws', 'wss'],
});


/*========================================================== 
                      DOM LOADED
============================================================ */
 
/*--------------------------------------------------
 FETCH MAPS FOOR CONTACT US OUTSIDE DOAM LOAD EVENT
----------------------------------------------------*/
if (document.getElementById('hs-grayscale-leaflet')){
(function () {
	const map = L.map('hs-grayscale-leaflet').setView([26.1445, 91.7362], 7);

	L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
	  maxZoom: 19,
	  minZoom: 2,
	  attribution: '© <a href="https://carto.com/attributions">CARTO</a>'
	}).addTo(map);

	const locations = [
			  {name: "Guwahati", lat: 26.149833, lng: 91.801663, address: " Kali Mandir, Hengrabari Rd, Hengrabari, Guwahati, Assam 781036"},
			  {name: "Jorhat", lat: 26.747679, lng: 94.192511, address: "House No.-107, Sonari Gaon, Tarajan"},
			  {name: "Lakhimpur", lat: 27.235330 , lng: 94.105469, address: "DK Road, Near SBI, North Lakhimpur"},
			  {name: "Tezpur", lat: 26.622753 , lng: 92.797311, address: "Red Cross Building, Ganesh Ghat, near DC Office, Mahabhairab, Tezpur, Assam 784001"}
		  ];

		  const customSvgIcon = `
	  data:image/svg+xml,
	  <svg   xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
	`;

		  const customIcon = L.icon({
	  iconUrl: customSvgIcon,
	  iconSize: [32, 32],
	  iconAnchor: [16, 32],
	  popupAnchor: [0, -32]
	});
		  
		  locations.forEach(location => {
			  const marker = L.marker([location.lat, location.lng], {icon: customIcon}).addTo(map);
			  marker.bindPopup(`<strong>Goridez - ${location.name}</strong><br>${location.address}`);
		  });
  })();
}

$(function() {

 
/*========================================================== 
                      WEBSITE JS
============================================================ */


 $('.newsletterForm').on('submit', function (e) {
        e.preventDefault();

        $.ajax({
            url:  route('newsletter.subscribe'),
            method: "POST",
             headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
            data: { 
                email: $('#email').val()
            },
            success: function (response) {
                if (response.status === 'exists') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Already Subscribed',
                        text: 'You are already subscribed to our newsletter!'
                    });
                } else if (response.status === 'subscribed') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Thank You!',
                        text: 'Thanks for subscribing to our newsletter.'
                    });
                    $('#email').val('');
                }
            }
        });
    });




  const textToType = "Self Drive Car Rental Service in Guwahati";
    const typingSpeed = 90;  
    const deletingSpeed = 50;  
    const pauseTime = 2000;  
    
    let i = 0;
    let isDeleting = false;
    
     function typeWriter() {
        const $typingElement = $('#typing-text');
        
        if (!isDeleting && i < textToType.length) {
            // Typing forward
            let currentText = textToType.substring(0, i + 1);
            // Apply styling only after the complete word "Guwahati" is typed
            if (currentText.includes('Guwahati') && i >= textToType.indexOf('Guwahati') + 'Guwahati'.length - 1) {
                currentText = currentText.replace(/Guwahati/g, '<span class="text-yellow-400 italic">Guwahati</span>');
                $typingElement.html(currentText);
            } else {
                $typingElement.text(currentText);
            }
            i++;
            setTimeout(typeWriter, typingSpeed);
        } 
        else if (isDeleting && i > 0) { 
            let currentText = textToType.substring(0, i - 1); 
            if (currentText.includes('Guwahati') && i > textToType.indexOf('Guwahati') + 'Guwahati'.length) {
                currentText = currentText.replace(/Guwahati/g, '<span class="text-yellow-400 italic">Guwahati</span>');
                $typingElement.html(currentText);
            } else {
                $typingElement.text(currentText);
            }
            i--;
            setTimeout(typeWriter, deletingSpeed);
        } 
        else if (i === textToType.length) { 
            isDeleting = true;
            setTimeout(typeWriter, pauseTime);
        } 
        else if (i === 0 && isDeleting) { 
            isDeleting = false;
            setTimeout(typeWriter, 500);
        }
    }
     
    typeWriter();
     
     
     



 const btn = $('#contact-popup');
  const options = $('#action-options');
  let isOpen = false;
   
  btn.on('click', function(e) {
    e.stopPropagation();
    isOpen = !isOpen;
    
    if (isOpen) {
      options.removeClass('opacity-0 invisible translate-y-4')
             .addClass('opacity-100 visible translate-y-0');
      btn.find('span');
    } else {
      options.removeClass('opacity-100 visible translate-y-0')
             .addClass('opacity-0 invisible translate-y-4');
      btn.find('span');
    }
  });
   
  $(document).on('click', function() {
    if (isOpen) {
      options.removeClass('opacity-100 visible translate-y-0')
             .addClass('opacity-0 invisible translate-y-4');
      btn.find('span').removeClass('rotate-45');
      isOpen = false;
    }
  });

 var clipboard = new Clipboard('.copy-btn');

        clipboard.on('success', function (e) { 
            let btn = $(e.trigger);
            btn.html('<svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check-icon lucide-check"><path d="M20 6 9 17l-5-5"/></svg>');
            setTimeout(() => {
                btn.html(' <svg class="size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-files-icon lucide-files"><path d="M20 7h-3a2 2 0 0 1-2-2V2"/><path d="M9 18a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h7l4 4v10a2 2 0 0 1-2 2Z"/><path d="M3 7.6v12.8A1.6 1.6 0 0 0 4.6 22h9.8"/></svg>');
            }, 1500);
        });

        clipboard.on('error', function (e) {
            alert('Copy failed! Please try manually.');
        });

$('.owl-carousel').owlCarousel({
	loop: true,
	margin: 24,
	nav: false,
	dots: false,
	autoplay: true,
	autoplayTimeout: 5000,
	responsive: {
		0: {
			items: 1
		},
		640: {
			items: 2
		},
		1024: {
			items: 2
		}
	},
	stageClass: 'flex justify-start',
	responsiveClass: true
});
$('.owl-next').click(function() {
	$('.owl-carousel').trigger('next.owl.carousel');
});
$('.owl-prev').click(function() {
	$('.owl-carousel').trigger('prev.owl.carousel');
});


$('.owl-trending-offers').owlCarousel({
	loop: false, 
	margin: 24,
	nav: false,
	dots: false,
	autoplay: false,
	autoplayTimeout: 5000,
	responsive: {
		0: {
			items: 1,
			
		},
		640: {
			items: 2
		},
		1024: {
			items: 3
		}
	},
	stageClass: 'flex justify-start',
	responsiveClass: true
});
$('.owl-next-coupon').click(function() {
	$('.owl-trending-offers').trigger('next.owl.carousel');
});
$('.owl-prev-coupon').click(function() {
	$('.owl-trending-offers').trigger('prev.owl.carousel');
});


   $('.reviewCarousel').owlCarousel({
            loop: true,
            margin: 20,
            nav: false,
            dots: true,
            autoplay: true,
            autoplayTimeout: 5000,
            autoplayHoverPause: true,
            smartSpeed: 700,
            responsive: {
                0: {
                    items: 1
                },
                640: {
                    items: 2
                },
                1024: {
                    items: 3
                }
            }
        });

        // Custom navigation
        $('.review-prev').click(function() {
            $('.reviewCarousel').trigger('prev.owl.carousel');
        });

        $('.review-next').click(function() {
            $('.reviewCarousel').trigger('next.owl.carousel');
        });
  



$('.owl-carousel-tempo').owlCarousel({
	loop: false, 
	margin: 24,
	nav: false,
	dots: false,
	autoplay: false,
	autoplayTimeout: 5000,
	responsive: {
		0: {
			items: 1,
			
		},
		640: {
			items: 2
		},
		1024: {
			items: 3
		}
	},
	stageClass: 'flex justify-start',
	responsiveClass: true
});
$('.owl-next-tempo').click(function() {
	$('.owl-carousel-tempo').trigger('next.owl.carousel');
});
$('.owl-prev-tempo').click(function() {
	$('.owl-carousel-tempo').trigger('prev.owl.carousel');
});


$('.testimonial-carousel').owlCarousel({
	loop: true,
	margin: 24,
	nav: false,
	dots: false,
	autoplay: true,
	autoplayTimeout: 5000,
	responsive: {
		0: {
			items: 1
		},
		640: {
			items: 2
		},
		1024: {
			items: 3
		}
	},
	stageClass: 'flex justify-start',
	responsiveClass: true
});
$(".tariff-bike-slider").owlCarousel({
	loop: true,
	margin: 24,
	nav: false,
	dots: false,
	autoplay: true,
	autoplayTimeout: 5000,
	responsive: {
		0: {
			items: 1
		},
		640: {
			items: 2
		},
		1024: {
			items: 3
		}
	},
	stageClass: 'flex justify-start',
	responsiveClass: true
 });
$(".tariff-scooter-slider").owlCarousel({
	loop: true,
	margin: 24,
	nav: false,
	dots: false,
	autoplay: true,
	autoplayTimeout: 5000,
	responsive: {
		0: {
			items: 1
		},
		640: {
			items: 2
		},
		1024: {
			items: 3
		}
	},
	stageClass: 'flex justify-start',
	responsiveClass: true
 });

 let a = 0;
 $(window).scroll(function() { 
	 const counterBox = $("#counter-box");
	 if (a === 0 && counterBox.length && $(window).scrollTop() > counterBox.offset().top - window.innerHeight) {
		 $(".counter").each(function() {
			 let $this = $(this),
				 countTo = $this.data("number");
			 $({
				 countNum: $this.text()
			 }).animate({
				 countNum: countTo
			 }, {
				 duration: 850,
				 easing: "swing",
				 step: function(now) {
					 $this.text(countTo % 1 ? now.toFixed(2) : Math.floor(now));
				 }
			 });
		 });
		 a = 1;
	 }
 });



            
    $('.category-slider').trigger('destroy.owl.carousel'); 
    $('.category-slider').owlCarousel({
        loop: false,
        nav: false,
        dots: false,
        margin: 10,
        responsive: {
            0: {
                items: 1
            },
            768: {
                items: 2
            },
            1024: {
                items: 4
            }
        }
		 });
             
           
            $('.owl-prev-category').click(function() {
                $('.category-slider').trigger('prev.owl.carousel');
            });
            $('.owl-next-category').click(function() {
                $('.category-slider').trigger('next.owl.carousel');
            });

            $('input[name="category"]').change(function() { 
            $('.category-label').removeClass('bg-red-500 text-white').addClass('bg-white text-black'); 
            $(this).siblings('.category-label').removeClass('bg-white text-black').addClass('bg-red-500 text-white');
            });
 
            $('input[name="category"]:checked').trigger('change');


 if(document.getElementById('tariffLocationSelect')) {
function getTariff(location = '',category = '')
{
	if(location == '')
	{
        const select = window.HSSelect.getInstance('#tariffLocationSelect');
		location = select.value;
	} 
	 $.ajax({
         url: route('get.tariff.data'),
         data: {location:location,category:category},
         type: 'POST',
         dataType: 'json',
        headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		beforeSend:function(){
			$('#owlTariffContainer').html('<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-5"><div class="item"> <div class=" w-full z-20 max-w-md bg-white rounded-3xl border border-dashed border-gray-300 overflow-hidden transition-all duration-300 hover:shadow-sm hover:-translate-y-2"> <!-- Image Section --> <div class="relative h-56 overflow-hidden"> <div class="w-full h-full bg-gray-200 animate-pulse"></div> <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/20 blur-xl to-transparent p-4"></div> <div class="text-sm absolute bottom-4 left-4 bg-gray-200 bg-opacity-90 rounded-xl shadow-md py-2 px-4 w-24 h-8 animate-pulse"></div> </div> <div class="p-6"> <!-- Title and Rating --> <div class="flex justify-between items-center mb-4"> <div class="h-6 w-40 bg-gray-200 rounded animate-pulse"></div> <div class="flex items-center"> <div class="h-5 w-12 bg-gray-200 rounded animate-pulse"></div> </div> </div> <!-- Features Grid --> <div class="grid grid-cols-2 gap-3 mb-6 sm:grid-cols-2"> <!-- Feature 1 --> <div class="flex items-center p-2.5 bg-gray-50 rounded-xl"> <div class="w-10 h-10 rounded-lg bg-gray-200 animate-pulse mr-3"></div> <div> <div class="h-4 w-20 bg-gray-200 rounded animate-pulse mb-1"></div> <div class="h-3 w-16 bg-gray-200 rounded animate-pulse"></div> </div> </div> <!-- Feature 2 --> <div class="flex items-center p-2.5 bg-gray-50 rounded-xl"> <div class="w-10 h-10 rounded-lg bg-gray-200 animate-pulse mr-3"></div> <div> <div class="h-4 w-20 bg-gray-200 rounded animate-pulse mb-1"></div> <div class="h-3 w-16 bg-gray-200 rounded animate-pulse"></div> </div> </div> <!-- Feature 3 --> <div class="flex items-center p-2.5 bg-gray-50 rounded-xl"> <div class="w-10 h-10 rounded-lg bg-gray-200 animate-pulse mr-3"></div> <div> <div class="h-4 w-20 bg-gray-200 rounded animate-pulse mb-1"></div> <div class="h-3 w-16 bg-gray-200 rounded animate-pulse"></div> </div> </div> <!-- Feature 4 --> <div class="flex items-center p-2.5 bg-gray-50 rounded-xl"> <div class="w-10 h-10 rounded-lg bg-gray-200 animate-pulse mr-3"></div> <div> <div class="h-4 w-20 bg-gray-200 rounded animate-pulse mb-1"></div> <div class="h-3 w-16 bg-gray-200 rounded animate-pulse"></div> </div> </div> </div> <!-- Amenities Section --> <div class="bg-gray-50 p-4 rounded-2xl mb-6"> <div class="h-4 w-32 bg-gray-200 rounded animate-pulse mb-3"></div> <div class="grid grid-cols-2 gap-y-2 gap-x-4"> <div class="flex items-center"> <div class="h-3 w-3 bg-gray-200 rounded-full mr-2 animate-pulse"></div> <div class="h-3 w-24 bg-gray-200 rounded animate-pulse"></div> </div> <div class="flex items-center"> <div class="h-3 w-3 bg-gray-200 rounded-full mr-2 animate-pulse"></div> <div class="h-3 w-24 bg-gray-200 rounded animate-pulse"></div> </div> <div class="flex items-center"> <div class="h-3 w-3 bg-gray-200 rounded-full mr-2 animate-pulse"></div> <div class="h-3 w-24 bg-gray-200 rounded animate-pulse"></div> </div> <div class="flex items-center"> <div class="h-3 w-3 bg-gray-200 rounded-full mr-2 animate-pulse"></div> <div class="h-3 w-24 bg-gray-200 rounded animate-pulse"></div> </div> </div> </div> <!-- Buttons --> <div class="flex gap-3"> <div class="flex-1 h-10 bg-gray-200 rounded-3xl animate-pulse"></div> <div class="flex-1 h-10 bg-gray-200 rounded-3xl animate-pulse"></div> </div> </div> </div> </div><div class="item"> <div class="hidden md:inline-block w-full z-20 max-w-md bg-white rounded-3xl border border-dashed border-gray-300 overflow-hidden transition-all duration-300 hover:shadow-sm hover:-translate-y-2"> <!-- Image Section --> <div class="relative h-56 overflow-hidden"> <div class="w-full h-full bg-gray-200 animate-pulse"></div> <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/20 blur-xl to-transparent p-4"></div> <div class="text-sm absolute bottom-4 left-4 bg-gray-200 bg-opacity-90 rounded-xl shadow-md py-2 px-4 w-24 h-8 animate-pulse"></div> </div> <div class="p-6"> <!-- Title and Rating --> <div class="flex justify-between items-center mb-4"> <div class="h-6 w-40 bg-gray-200 rounded animate-pulse"></div> <div class="flex items-center"> <div class="h-5 w-12 bg-gray-200 rounded animate-pulse"></div> </div> </div> <!-- Features Grid --> <div class="grid grid-cols-2 gap-3 mb-6 sm:grid-cols-2"> <!-- Feature 1 --> <div class="flex items-center p-2.5 bg-gray-50 rounded-xl"> <div class="w-10 h-10 rounded-lg bg-gray-200 animate-pulse mr-3"></div> <div> <div class="h-4 w-20 bg-gray-200 rounded animate-pulse mb-1"></div> <div class="h-3 w-16 bg-gray-200 rounded animate-pulse"></div> </div> </div> <!-- Feature 2 --> <div class="flex items-center p-2.5 bg-gray-50 rounded-xl"> <div class="w-10 h-10 rounded-lg bg-gray-200 animate-pulse mr-3"></div> <div> <div class="h-4 w-20 bg-gray-200 rounded animate-pulse mb-1"></div> <div class="h-3 w-16 bg-gray-200 rounded animate-pulse"></div> </div> </div> <!-- Feature 3 --> <div class="flex items-center p-2.5 bg-gray-50 rounded-xl"> <div class="w-10 h-10 rounded-lg bg-gray-200 animate-pulse mr-3"></div> <div> <div class="h-4 w-20 bg-gray-200 rounded animate-pulse mb-1"></div> <div class="h-3 w-16 bg-gray-200 rounded animate-pulse"></div> </div> </div> <!-- Feature 4 --> <div class="flex items-center p-2.5 bg-gray-50 rounded-xl"> <div class="w-10 h-10 rounded-lg bg-gray-200 animate-pulse mr-3"></div> <div> <div class="h-4 w-20 bg-gray-200 rounded animate-pulse mb-1"></div> <div class="h-3 w-16 bg-gray-200 rounded animate-pulse"></div> </div> </div> </div> <!-- Amenities Section --> <div class="bg-gray-50 p-4 rounded-2xl mb-6"> <div class="h-4 w-32 bg-gray-200 rounded animate-pulse mb-3"></div> <div class="grid grid-cols-2 gap-y-2 gap-x-4"> <div class="flex items-center"> <div class="h-3 w-3 bg-gray-200 rounded-full mr-2 animate-pulse"></div> <div class="h-3 w-24 bg-gray-200 rounded animate-pulse"></div> </div> <div class="flex items-center"> <div class="h-3 w-3 bg-gray-200 rounded-full mr-2 animate-pulse"></div> <div class="h-3 w-24 bg-gray-200 rounded animate-pulse"></div> </div> <div class="flex items-center"> <div class="h-3 w-3 bg-gray-200 rounded-full mr-2 animate-pulse"></div> <div class="h-3 w-24 bg-gray-200 rounded animate-pulse"></div> </div> <div class="flex items-center"> <div class="h-3 w-3 bg-gray-200 rounded-full mr-2 animate-pulse"></div> <div class="h-3 w-24 bg-gray-200 rounded animate-pulse"></div> </div> </div> </div> <!-- Buttons --> <div class="flex gap-3"> <div class="flex-1 h-10 bg-gray-200 rounded-3xl animate-pulse"></div> <div class="flex-1 h-10 bg-gray-200 rounded-3xl animate-pulse"></div> </div> </div> </div> </div><div class="item"> <div class="w-full z-20 max-w-md hidden lg:inline-block bg-white rounded-3xl border border-dashed border-gray-300 overflow-hidden transition-all duration-300 hover:shadow-sm hover:-translate-y-2"> <!-- Image Section --> <div class="relative h-56 overflow-hidden"> <div class="w-full h-full bg-gray-200 animate-pulse"></div> <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/20 blur-xl to-transparent p-4"></div> <div class="text-sm absolute bottom-4 left-4 bg-gray-200 bg-opacity-90 rounded-xl shadow-md py-2 px-4 w-24 h-8 animate-pulse"></div> </div> <div class="p-6"> <!-- Title and Rating --> <div class="flex justify-between items-center mb-4"> <div class="h-6 w-40 bg-gray-200 rounded animate-pulse"></div> <div class="flex items-center"> <div class="h-5 w-12 bg-gray-200 rounded animate-pulse"></div> </div> </div> <!-- Features Grid --> <div class="grid grid-cols-2 gap-3 mb-6 sm:grid-cols-2"> <!-- Feature 1 --> <div class="flex items-center p-2.5 bg-gray-50 rounded-xl"> <div class="w-10 h-10 rounded-lg bg-gray-200 animate-pulse mr-3"></div> <div> <div class="h-4 w-20 bg-gray-200 rounded animate-pulse mb-1"></div> <div class="h-3 w-16 bg-gray-200 rounded animate-pulse"></div> </div> </div> <!-- Feature 2 --> <div class="flex items-center p-2.5 bg-gray-50 rounded-xl"> <div class="w-10 h-10 rounded-lg bg-gray-200 animate-pulse mr-3"></div> <div> <div class="h-4 w-20 bg-gray-200 rounded animate-pulse mb-1"></div> <div class="h-3 w-16 bg-gray-200 rounded animate-pulse"></div> </div> </div> <!-- Feature 3 --> <div class="flex items-center p-2.5 bg-gray-50 rounded-xl"> <div class="w-10 h-10 rounded-lg bg-gray-200 animate-pulse mr-3"></div> <div> <div class="h-4 w-20 bg-gray-200 rounded animate-pulse mb-1"></div> <div class="h-3 w-16 bg-gray-200 rounded animate-pulse"></div> </div> </div> <!-- Feature 4 --> <div class="flex items-center p-2.5 bg-gray-50 rounded-xl"> <div class="w-10 h-10 rounded-lg bg-gray-200 animate-pulse mr-3"></div> <div> <div class="h-4 w-20 bg-gray-200 rounded animate-pulse mb-1"></div> <div class="h-3 w-16 bg-gray-200 rounded animate-pulse"></div> </div> </div> </div> <!-- Amenities Section --> <div class="bg-gray-50 p-4 rounded-2xl mb-6"> <div class="h-4 w-32 bg-gray-200 rounded animate-pulse mb-3"></div> <div class="grid grid-cols-2 gap-y-2 gap-x-4"> <div class="flex items-center"> <div class="h-3 w-3 bg-gray-200 rounded-full mr-2 animate-pulse"></div> <div class="h-3 w-24 bg-gray-200 rounded animate-pulse"></div> </div> <div class="flex items-center"> <div class="h-3 w-3 bg-gray-200 rounded-full mr-2 animate-pulse"></div> <div class="h-3 w-24 bg-gray-200 rounded animate-pulse"></div> </div> <div class="flex items-center"> <div class="h-3 w-3 bg-gray-200 rounded-full mr-2 animate-pulse"></div> <div class="h-3 w-24 bg-gray-200 rounded animate-pulse"></div> </div> <div class="flex items-center"> <div class="h-3 w-3 bg-gray-200 rounded-full mr-2 animate-pulse"></div> <div class="h-3 w-24 bg-gray-200 rounded animate-pulse"></div> </div> </div> </div> <!-- Buttons --> <div class="flex gap-3"> <div class="flex-1 h-10 bg-gray-200 rounded-3xl animate-pulse"></div> <div class="flex-1 h-10 bg-gray-200 rounded-3xl animate-pulse"></div> </div> </div> </div> </div></div>');
		},
         success: function(response) {

			 
			var appendElement = '';

		if ((response.data).length !== 0) {
            console.log(response.data)
                 
              $.each(response.data, function(index, vechile) {

                if(response.showdiscount == 'yes')
                {

				appendElement += '<div class="item"> <div class="w-full z-20 max-w-md bg-white rounded-3xl border border-dashed border-gray-200 overflow-hidden transition-all duration-300 hover:shadow-sm hover:-translate-y-2"> <div class="relative h-56 overflow-hidden"> <img src="' + vechile["thumbnail"] + '" alt="' + vechile["name"] + '" class="h-55 w-full lg:w-30 lg:h-55 bg-white object-contain transition-transform duration-500 ease-in-out hover:scale-105"> <div class="absolute top-0 left-0   bg-rose-500 text-white text-xs font-bold px-5 py-1.5 rounded-br-lg"><i class="fa-regular mr-0.5 fa-badge-percent"></i> Special Discount</div> <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/20 blur-xl to-transparent p-4 text-white font-VietanamPro"> </div> <div class="text-sm absolute bottom-4 right-4 bg-white bg-opacity-90 text-GoridezRed font-bold py-2 px-4 rounded-xl shadow-md"> <span class="line-through text-xs text-amber-500">₹' + vechile["min_rate"] + '</span> <span class="text-rose-500  ml-1 text-md lg:text-lg  block">₹' +  (Math.round(vechile["min_rate"] - vechile["min_rate"] * 0.10)).toFixed(2) + '<span class="text-xs text-gray-500">/day</span> </span> </div> </div> <div class="p-6"> <div class="flex items-start justify-between"><div class="flex justify-between items-center mb-4"> <h2 class="text-md lg:text-xl font-semibold text-gray-800 font-Funnel">' + vechile["name"] + '</h2> </div> <div class="flex flex-wrap gap-2">' + (function() { let modelYearTags = ''; if (vechile["model_years"] && Array.isArray(vechile["model_years"])) { vechile["model_years"].forEach(function(year) { modelYearTags += '<span class="inline-block font-VietanamPro bg-violet-500 text-white text-xs font-medium px-2.5 py-1 rounded-full">' + year + '</span>'; }); } return modelYearTags; })() + '</div></div> <div class="grid grid-cols-2 gap-3 mt-5 mb-6 sm:grid-cols-2 font-VietanamPro"> <div class="flex items-center p-2.5 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors"> <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-blue-50 text-blue-500 mr-3"> <i class="fa-regular fa-users"></i> </div> <div> <p class="font-medium text-gray-800 text-sm">' + vechile["seats"] + ' Seater</p> <p class="text-[10px] text-gray-500">Spacious interior</p> </div> </div> <div class="flex items-center p-2.5 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors"> <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-green-50 text-green-500 mr-3"> <i class="fa-regular fa-gas-pump"></i> </div> <div> <p class="font-medium text-gray-800 text-sm">' + vechile["fuel_type"].replace(/\b\w/g, c => c.toUpperCase()) + '</p> <p class="text-[10px] text-gray-500">Fuel efficient</p> </div> </div> </div> <div class="bg-gray-50 p-4 rounded-2xl mb-6 font-Poppins"> <h3 class="flex items-center text-gray-700 font-semibold mb-3 text-xs"> <i class="fa-duotone fa-check-circle text-green-500 mr-2"></i> Comfort & Amenities </h3> <div class="grid grid-cols-2 gap-y-2 gap-x-4"> <div class="flex items-center text-green-500 text-xs"> <i class="fas fa-check mr-2"></i> <span class="text-gray-600">Comfortable Journey</span> </div> <div class="flex items-center text-green-500 text-xs"> <i class="fas fa-check mr-2"></i> <span class="text-gray-600">Ample Luggage Space</span> </div> </div> </div> <div class="flex gap-3"> <a class="tariff_details_btn flex-1 flex items-center justify-center gap-2 bg-rose-50 text-GoridezRed font-medium py-3 px-4 rounded-3xl hover:bg-rose-100 transition-colors text-sm"> <i class="fas fa-info-circle"></i> <span>Details</span> </a> <a href="https://wa.me/+918761080440" target="_blank" class="flex-1 flex items-center justify-center gap-2 bg-GoridezRed text-white font-medium py-2 px-4 rounded-3xl transition-colors text-xs"> <i class="fas fa-paper-plane"></i> <span>Enquire Now</span> </a> </div> </div> </div> </div>';

                }
                else
                {
                    appendElement += '<div class="item"> <div class="w-full z-20 max-w-md bg-white rounded-3xl border border-dashed border-gray-200 overflow-hidden transition-all duration-300 hover:shadow-sm hover:-translate-y-2"> <div class="relative h-56 overflow-hidden"> <img src="' + vechile["thumbnail"] + '" alt="' + vechile["name"] + '" class="h-55 w-full lg:w-30 lg:h-55 bg-white object-contain transition-transform duration-500 ease-in-out hover:scale-105">  <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/20 blur-xl to-transparent p-4 text-white font-VietanamPro"> </div> <div class="text-sm absolute bottom-4 right-4 bg-white bg-opacity-90 text-GoridezRed font-bold py-2 px-4 rounded-xl shadow-md"><span class="text-rose-500  ml-1 text-md lg:text-lg  block">₹' +  vechile["min_rate"] + '<span class="text-xs text-gray-500">/day</span> </span> </div> </div> <div class="p-6"> <div class="flex items-start justify-between"><div class="flex justify-between items-center mb-4"> <h2 class="text-md lg:text-xl font-semibold text-gray-800 font-Funnel">' + vechile["name"] + '</h2> </div> <div class="flex flex-wrap gap-2">' + (function() { let modelYearTags = ''; if (vechile["model_years"] && Array.isArray(vechile["model_years"])) { vechile["model_years"].forEach(function(year) { modelYearTags += '<span class="inline-block font-VietanamPro bg-violet-500 text-white text-xs font-medium px-2.5 py-1 rounded-full">' + year + '</span>'; }); } return modelYearTags; })() + '</div></div> <div class="grid grid-cols-2 gap-3 mt-5 mb-6 sm:grid-cols-2 font-VietanamPro"> <div class="flex items-center p-2.5 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors"> <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-blue-50 text-blue-500 mr-3"> <i class="fa-regular fa-users"></i> </div> <div> <p class="font-medium text-gray-800 text-sm">' + vechile["seats"] + ' Seater</p> <p class="text-[10px] text-gray-500">Spacious interior</p> </div> </div> <div class="flex items-center p-2.5 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors"> <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-green-50 text-green-500 mr-3"> <i class="fa-regular fa-gas-pump"></i> </div> <div> <p class="font-medium text-gray-800 text-sm">' + vechile["fuel_type"].replace(/\b\w/g, c => c.toUpperCase()) + '</p> <p class="text-[10px] text-gray-500">Fuel efficient</p> </div> </div> </div> <div class="bg-gray-50 p-4 rounded-2xl mb-6 font-Poppins"> <h3 class="flex items-center text-gray-700 font-semibold mb-3 text-xs"> <i class="fa-duotone fa-check-circle text-green-500 mr-2"></i> Comfort & Amenities </h3> <div class="grid grid-cols-2 gap-y-2 gap-x-4"> <div class="flex items-center text-green-500 text-xs"> <i class="fas fa-check mr-2"></i> <span class="text-gray-600">Comfortable Journey</span> </div> <div class="flex items-center text-green-500 text-xs"> <i class="fas fa-check mr-2"></i> <span class="text-gray-600">Ample Luggage Space</span> </div> </div> </div> <div class="flex gap-3"> <a class="tariff_details_btn flex-1 flex items-center justify-center gap-2 bg-rose-50 text-GoridezRed font-medium py-3 px-4 rounded-3xl hover:bg-rose-100 transition-colors text-sm"> <i class="fas fa-info-circle"></i> <span>Details</span> </a> <a href="https://wa.me/+918761080440" target="_blank" class="flex-1 flex items-center justify-center gap-2 bg-GoridezRed text-white font-medium py-2 px-4 rounded-3xl transition-colors text-xs"> <i class="fas fa-paper-plane"></i> <span>Enquire Now</span> </a> </div> </div> </div> </div>';
                }
                 
		      });

			  $('#owlTariffContainer').html(appendElement);

              $('.owl-carousel-tariff').trigger('destroy.owl.carousel'); 
               $('.owl-carousel-tariff').owlCarousel({
                loop: false,
                margin: 20,
                nav: false,
                dots: false,
                responsive: {
                    0: {
                        items: 1
                    },
                    768: {
                        items: 2
                    },
                    1024: {
                        items: 3
                    }
                }
				
            });

            $('.owl-next-tariff').click(function() {
	        $('.owl-carousel-tariff').trigger('next.owl.carousel');
            });
            $('.owl-prev-tariff').click(function() {
	        $('.owl-carousel-tariff').trigger('prev.owl.carousel');
             });
		   }
		   else
				{
                    $("#owlTariffContainer").html('<div class="grid grid-cols-3 gap-x-5"><div class="item"> <div class="w-full z-20 max-w-md bg-white rounded-3xl border border-dashed border-gray-300 overflow-hidden transition-all duration-300 hover:shadow-sm hover:-translate-y-2"> <!-- Image Section (mimics original height) --> <div class="relative h-56 overflow-hidden"> <div class="w-full h-full bg-gray-100 flex items-center justify-center"><svg class="w-10 h-10 text-gray-200 dark:text-gray-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 18"> <path d="M18 0H2a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2Zm-5.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3Zm4.376 10.481A1 1 0 0 1 16 15H4a1 1 0 0 1-.895-1.447l3.5-7A1 1 0 0 1 7.468 6a.965.965 0 0 1 .9.5l2.775 4.757 1.546-1.887a1 1 0 0 1 1.618.1l2.541 4a1 1 0 0 1 .028 1.011Z"/> </svg></div> <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/20 blur-xl to-transparent p-4"></div> </div> <div class="p-6"> <!-- Title and Rating Section (mimics spacing) --> <div class="flex justify-between items-center mb-4"> <div class="h-6 w-40"></div> <div class="h-5 w-12"></div> </div> <!-- Message Section (replacing features grid) --> <div class="mb-6 text-center"> <h2 class="text-xl font-semibold text-gray-800 font-Funnel mb-2">No Car Available</h2> <p class="text-sm text-gray-500 font-VietanamPro">Please check back later or contact us for assistance.</p> </div> <!-- Spacer to match features grid height (~120px) --> <div class="h-10"></div> <!-- Amenities Section (empty to match height) --> <div class="bg-gray-50 p-4 rounded-2xl mb-6"> <div class="h-4 w-32 mb-3"></div> <div class="grid grid-cols-2 gap-y-2 gap-x-4 h-16"></div> </div> <!-- Buttons (mimics original buttons) --> </div> </div> </div> <div class="item"> <div class="w-full z-20 max-w-md bg-white rounded-3xl border border-dashed border-gray-300 overflow-hidden transition-all duration-300 hover:shadow-sm hover:-translate-y-2"> <!-- Image Section (mimics original height) --> <div class="relative h-56 overflow-hidden"> <div class="w-full h-full bg-gray-100 flex items-center justify-center"><svg class="w-10 h-10 text-gray-200 dark:text-gray-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 18"> <path d="M18 0H2a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2Zm-5.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3Zm4.376 10.481A1 1 0 0 1 16 15H4a1 1 0 0 1-.895-1.447l3.5-7A1 1 0 0 1 7.468 6a.965.965 0 0 1 .9.5l2.775 4.757 1.546-1.887a1 1 0 0 1 1.618.1l2.541 4a1 1 0 0 1 .028 1.011Z"/> </svg></div> <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/20 blur-xl to-transparent p-4"></div> </div> <div class="p-6"> <!-- Title and Rating Section (mimics spacing) --> <div class="flex justify-between items-center mb-4"> <div class="h-6 w-40"></div> <div class="h-5 w-12"></div> </div> <!-- Message Section (replacing features grid) --> <div class="mb-6 text-center"> <h2 class="text-xl font-semibold text-gray-800 font-Funnel mb-2">No Car Available</h2> <p class="text-sm text-gray-500 font-VietanamPro">Please check back later or contact us for assistance.</p> </div> <!-- Spacer to match features grid height (~120px) --> <div class="h-10"></div> <!-- Amenities Section (empty to match height) --> <div class="bg-gray-50 p-4 rounded-2xl mb-6"> <div class="h-4 w-32 mb-3"></div> <div class="grid grid-cols-2 gap-y-2 gap-x-4 h-16"></div> </div> <!-- Buttons (mimics original buttons) --> </div> </div> </div><div class="item"> <div class="w-full z-20 max-w-md bg-white rounded-3xl border border-dashed border-gray-300 overflow-hidden transition-all duration-300 hover:shadow-sm hover:-translate-y-2"> <!-- Image Section (mimics original height) --> <div class="relative h-56 overflow-hidden"> <div class="w-full h-full bg-gray-100 flex items-center justify-center"><svg class="w-10 h-10 text-gray-200 dark:text-gray-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 18"> <path d="M18 0H2a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2Zm-5.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3Zm4.376 10.481A1 1 0 0 1 16 15H4a1 1 0 0 1-.895-1.447l3.5-7A1 1 0 0 1 7.468 6a.965.965 0 0 1 .9.5l2.775 4.757 1.546-1.887a1 1 0 0 1 1.618.1l2.541 4a1 1 0 0 1 .028 1.011Z"/> </svg></div> <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/20 blur-xl to-transparent p-4"></div> </div> <div class="p-6"> <!-- Title and Rating Section (mimics spacing) --> <div class="flex justify-between items-center mb-4"> <div class="h-6 w-40"></div> <div class="h-5 w-12"></div> </div> <!-- Message Section (replacing features grid) --> <div class="mb-6 text-center"> <h2 class="text-xl font-semibold text-gray-800 font-Funnel mb-2">No Car Available</h2> <p class="text-sm text-gray-500 font-VietanamPro">Please check back later or contact us for assistance.</p> </div> <!-- Spacer to match features grid height (~120px) --> <div class="h-10"></div> <!-- Amenities Section (empty to match height) --> <div class="bg-gray-50 p-4 rounded-2xl mb-6"> <div class="h-4 w-32 mb-3"></div> <div class="grid grid-cols-2 gap-y-2 gap-x-4 h-16"></div> </div> <!-- Buttons (mimics original buttons) --> </div> </div> </div></div>');
				}
         },

         error: function(error) { 
            console.log(error);
         }
      });

}

getTariff();
 
$('input[name="category"]').on('change',function(){
	getTariff('',$(this).val());
})

const tariffLocationselect = window.HSSelect.getInstance('#tariffLocationSelect');
tariffLocationselect.on('change', (val) => {
	getTariff(val);
       $('.category-label').removeClass('bg-red-500 text-white').addClass('bg-white text-black'); 

});


}

$(document).on('click','.tariff_details_btn',function(){
  HSOverlay.open('#car-details-modal');
})
if (document.getElementById('home') || document.getElementById('searchresults') || document.getElementById('instantBooking')) {
 
   

function fetchMinimumDateRange() {
    return new Promise((resolve, reject) => {
        $.ajax({
            url: route('booking.gap'),
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response && response.minDateRange !== undefined) {
                    const result = {
                        minDateRange: parseInt(response.minDateRange, 10),
                        disabledDates: response.disabled_dates ? JSON.parse(response.disabled_dates) : []
                    };
                    resolve(result);
                } else {
                    resolve({ minDateRange: 1, disabledDates: [] });
                }
            },
            error: function(xhr, status, error) {
                resolve({ minDateRange: 1, disabledDates: [] });
                reject(error);
            }
        });
    });
}

function parseCustomDateTime(dateTimeStr) {
    const [datePart, timePart] = dateTimeStr.split(' ');
    const [day, month, year] = datePart.split('-');
    const [time, period] = timePart.split(' ');
    const [hoursStr, minutesStr] = time.split(':');
    let hours = parseInt(hoursStr, 10);
    const minutes = parseInt(minutesStr, 10);
    if (period === 'PM' && hours !== 12) {
        hours += 12;
    } else if (period === 'AM' && hours === 12) {
        hours = 0;
    }
    return new Date(year, month - 1, day, hours, minutes);
}

function getPickupDateTime(pickupInput) {
    const pickupVal = pickupInput.val();
    if (pickupVal) {
        const pickupDateTime = moment(pickupVal, 'DD-MM-YYYY hh:mm A');
        if (pickupDateTime.isValid()) {
            return pickupDateTime;
        }
    }
    return null;
}

function getMinimumPickupTime() {
    const now = moment();
    const minTime = now.clone().add(2, 'hours');
    const today = now.clone().startOf('day');
    const businessEnd = today.clone().set({ hour: 21, minute: 0, second: 0 }); 
    
    if (minTime.isAfter(businessEnd)) {
        return today.clone().add(1, 'day').set({ hour: 7, minute: 0, second: 0 });
    }
    
    return minTime;
}

function isValidPickupTime(selectedDateTime) {
    const now = moment();
    const minTime = now.clone().add(2, 'hours');
    const selectedDate = selectedDateTime.clone().startOf('day');
    const today = now.clone().startOf('day');
    
    if (selectedDate.isSame(today, 'day')) {
        const businessStart = today.clone().set({ hour: 7, minute: 0 });
        const businessEnd = today.clone().set({ hour: 21, minute: 0 });
        
        return selectedDateTime.isSameOrAfter(minTime) && 
               selectedDateTime.isSameOrAfter(businessStart) && 
               selectedDateTime.isSameOrBefore(businessEnd);
    } else {
        const dayStart = selectedDate.clone().set({ hour: 7, minute: 0 });
        const dayEnd = selectedDate.clone().set({ hour: 21, minute: 0 });
        
        return selectedDateTime.isSameOrAfter(dayStart) && 
               selectedDateTime.isSameOrAfter(minTime) &&
               selectedDateTime.isSameOrBefore(dayEnd);
    }
}

function getMinimumDropoffTime(pickupDateTime) {
    return pickupDateTime.clone().add(24, 'hours');
}

function isValidDropoffTime(selectedDateTime, pickupDateTime) {
    if (!pickupDateTime) return false;
    
    const minDropoffTime = getMinimumDropoffTime(pickupDateTime);
    const selectedDate = selectedDateTime.clone().startOf('day');
    const minDropoffDate = minDropoffTime.clone().startOf('day');
    
    if (selectedDate.isSame(minDropoffDate, 'day')) {
        return selectedDateTime.isSameOrAfter(minDropoffTime);
    }
    
    if (selectedDate.isAfter(minDropoffDate, 'day')) {
        const earliestTimeOnDate = selectedDate.clone().add(7, 'hours');
        return selectedDateTime.isSameOrAfter(earliestTimeOnDate);
    }
    
    return false;
}

function getPickupCalendarMinDate() {
    const now = moment();
    const minTime = now.clone().add(2, 'hours');
    const today = now.clone().startOf('day');
    const businessEnd = today.clone().set({ hour: 21, minute: 0, second: 0 });  
     
    if (minTime.isAfter(businessEnd)) {
        return today.clone().add(1, 'day').toDate();
    }
    
    return today.toDate();
}

 
function getPreviousDatesToDisable() {
    const today = moment().startOf('day');
    const disableDates = [];
    
 
    for (let i = 365; i >= 1; i--) {
        disableDates.push(today.clone().subtract(i, 'days').format('YYYY-MM-DD'));
    }
    
    return disableDates;
}
 
function getAllDisabledDates(databaseDisabledDates = []) {
    const previousDates = getPreviousDatesToDisable();
    const allDisabledDates = [...previousDates];
 
    if (databaseDisabledDates && Array.isArray(databaseDisabledDates)) {
        allDisabledDates.push(...databaseDisabledDates);
    }
   
    return [...new Set(allDisabledDates)];
}

function updateDropoffCalendar(pickupInput, dropoffCalendar, pairContainer) {
    if(document.getElementById('variantSelect') && document.getElementById('vehicleSelect')) {
        const userSelect = window.HSSelect.getInstance('#user');
        userSelect.setValue('');
        const variantSelect = window.HSSelect.getInstance('#variantSelect');
        variantSelect.setValue('');
        const vehicleSelect = window.HSSelect.getInstance('#vehicleSelect');
        vehicleSelect.setValue('');
        $('#totalPayable').val('');
    }

    const pickupDateTime = getPickupDateTime(pickupInput);

    if (pickupDateTime) {
        fetchMinimumDateRange().then(result => {
            const { minDateRange, disabledDates } = result;
            const minDate = pickupDateTime.clone().add(minDateRange, 'days').startOf('day');
            const disableDates = [];
            let currentDate = pickupDateTime.clone();
            while (currentDate.isBefore(minDate, 'day')) {
                disableDates.push(currentDate.clone().format('YYYY-MM-DD'));
                currentDate.add(1, 'day');
            }
 
            if (disabledDates && Array.isArray(disabledDates)) {
                disableDates.push(...disabledDates);
            }

         
            const uniqueDisableDates = [...new Set(disableDates)];

            const minDropoffTime = getMinimumDropoffTime(pickupDateTime);
            const minDropoffDate = minDropoffTime.clone().startOf('day');
            
            dropoffCalendar.set({
                dateMin: minDropoffDate.toDate(),
                disableDates: uniqueDisableDates,
                selectedMonth: minDropoffDate.month(),
                selectedYear: minDropoffDate.year()
            });

            const dropoffInput = pairContainer.find('.dropoff');
            const dropoffVal = dropoffInput.val();
            if (dropoffVal) {
                const currentDropoffDateTime = moment(dropoffVal, 'DD-MM-YYYY hh:mm A');
                if (!currentDropoffDateTime.isValid() || !isValidDropoffTime(currentDropoffDateTime, pickupDateTime)) {
                    dropoffInput.val('');
                }
            }
        }).catch(error => {
            console.error('Error updating dropoff calendar:', error);
            const minDropoffTime = getMinimumDropoffTime(pickupDateTime);
            const minDropoffDate = minDropoffTime.clone().startOf('day');
            
            dropoffCalendar.set({
                dateMin: minDropoffDate.toDate(),
                disableDates: [pickupDateTime.format('YYYY-MM-DD')],
                selectedMonth: minDropoffDate.month(),
                selectedYear: minDropoffDate.year()
            });
        });
    } else {
        const tomorrow = moment().add(1, 'days').startOf('day');
        dropoffCalendar.set({
            dateMin: tomorrow.toDate(),
            disableDates: [],
            selectedMonth: tomorrow.month(),
            selectedYear: tomorrow.year()
        });
    }
}

function updateInputValue(calendarInstance, input, isPickup = false, isTimeChange = false) {
    const selectedDate = calendarInstance.context.selectedDates[0];
    const timeString = calendarInstance.context.selectedTime;

    if (selectedDate && timeString) {
        const timeMoment = moment(timeString, 'hh:mm A');
        const combinedDateTime = moment(selectedDate)
            .set({
                hour: timeMoment.hours(),
                minute: timeMoment.minutes(),
                second: 0
            });

        if (isPickup) {
            if (!isValidPickupTime(combinedDateTime)) {
                const minTime = getMinimumPickupTime();
                 
                const selectedDateOnly = moment(selectedDate).startOf('day');
                const today = moment().startOf('day');
                
                if (selectedDateOnly.isSame(today, 'day')) { 
                    calendarInstance.set({
                        selectedDates: [minTime.toDate()],
                        selectedTime: minTime.format('hh:mm A')
                    });
                    input.val(minTime.format('DD-MM-YYYY hh:mm A'));
                     
                    
                    return true;
                } else { 
                    calendarInstance.set({
                        selectedDates: [minTime.toDate()],
                        selectedTime: minTime.format('hh:mm A')
                    });
                    input.val(minTime.format('DD-MM-YYYY hh:mm A'));
                    return false;
                }
            }
        } else {
            const pickupInput = input.closest('.calendar-pair').find('.pickup');
            const pickupDateTime = getPickupDateTime(pickupInput);
            
            if (pickupDateTime) {
                if (combinedDateTime.isSame(pickupDateTime, 'day')) {
                    const nextDay = pickupDateTime.clone().add(1, 'day').startOf('day').add(7, 'hours');
                    calendarInstance.set({
                        selectedDates: [nextDay.toDate()],
                        selectedTime: nextDay.format('hh:mm A')
                    });
                    input.val(nextDay.format('DD-MM-YYYY hh:mm A'));
                    
                    
                    return true;
                }
                
                if (!isValidDropoffTime(combinedDateTime, pickupDateTime)) {
                    const minDropoffTime = getMinimumDropoffTime(pickupDateTime);
                    const selectedDate = combinedDateTime.clone().startOf('day');
                    const minDropoffDate = minDropoffTime.clone().startOf('day');
                    
                    if (selectedDate.isSame(minDropoffDate, 'day')) {
                        calendarInstance.set({
                            selectedDates: [minDropoffTime.toDate()],
                            selectedTime: minDropoffTime.format('hh:mm A')
                        });
                        input.val(minDropoffTime.format('DD-MM-YYYY hh:mm A'));
                    } else {
                        const earliestTimeOnDate = selectedDate.clone().add(7, 'hours');
                        calendarInstance.set({
                            selectedDates: [earliestTimeOnDate.toDate()],
                            selectedTime: earliestTimeOnDate.format('hh:mm A')
                        });
                        input.val(earliestTimeOnDate.format('DD-MM-YYYY hh:mm A'));
                    }
                    
                    
                    return true;
                }
            }
        }

        input.val(combinedDateTime.format('DD-MM-YYYY hh:mm A')); 
        if (!isTimeChange) {
            
        }
        return true;
    }
    return false;
}

$('.calendar-pair').each(function() {
    const pairContainer = $(this);
    const pickupInput = pairContainer.find('.pickup');
    const dropoffInput = pairContainer.find('.dropoff');

    let selectedDates = [];
    const pickupValue = pickupInput.val();
    if (pickupValue) {
        try {
            const parsedDate = parseCustomDateTime(pickupValue);
            if (!isNaN(parsedDate.getTime())) {
                selectedDates.push(parsedDate);
            } else {
                console.warn('Invalid pickup date:', pickupValue);
            }
        } catch (e) {
            console.error('Pickup date parsing failed:', e);
        }
    }
 
    fetchMinimumDateRange().then(result => {
        const { disabledDates } = result;
        const allDisabledDates = getAllDisabledDates(disabledDates);

        const pickupCalendar = new Calendar(pickupInput.get(0), {
            selectedTheme: 'light',
            enableJumpToSelectedDate: true,
            selectedDates: selectedDates,
            positionToInput: 'auto',
            selectionTimeMode: 12,
            timeMinHour: 7,
            timeMaxHour: 21,
            inputMode: true,
            type: "default",
            dateMin: getPickupCalendarMinDate(),
            disableDates: allDisabledDates,
            timeStepMinute: 15,
            input: true,

            onClickDate(self) { 
                updateInputValue(self, pickupInput, true);
                dropoffInput.val('');
                updateDropoffCalendar(pickupInput, dropoffCalendar, pairContainer);
            },

            onChangeTime(self) {
                dropoffInput.val('');
                updateInputValue(self, pickupInput, true, true);
            }
        });

        let selectedDropDates = [];
        const dropoffValue = dropoffInput.val();
        if (dropoffValue) {
            try {
                const parsedDDate = parseCustomDateTime(dropoffValue);
                if (!isNaN(parsedDDate.getTime())) {
                    selectedDropDates.push(parsedDDate);
                } else {
                    console.warn('Invalid dropoff date:', dropoffValue);
                }
            } catch (e) {
                console.error('Dropoff date parsing failed:', e);
            }
        }

        const dropoffCalendar = new Calendar(dropoffInput.get(0), {
            selectedTheme: 'light',
            selectionTimeMode: 12,
            timeMinHour: 7,
            timeMaxHour: 21,
            inputMode: true,
            positionToInput: 'auto',
            type: "default",
            dateMin: pickupInput.val() 
                ? moment(pickupInput.val(), 'DD-MM-YYYY hh:mm A').add(1, 'days').startOf('day').toDate()
                : moment().add(1, 'days').startOf('day').toDate(),
            timeStepMinute: 15,
            input: true,
            selectedDates: selectedDropDates,

            onClickDate(self) { 
                updateInputValue(self, dropoffInput, false);
                if(document.getElementById('variantSelect') && document.getElementById('vehicleSelect')) {
                    const userSelect = window.HSSelect.getInstance('#user');
                    userSelect.setValue('');
                    const variantSelect = window.HSSelect.getInstance('#variantSelect');
                    variantSelect.setValue('');
                    const vehicleSelect = window.HSSelect.getInstance('#vehicleSelect');
                    vehicleSelect.setValue('');
                    $('#totalPayable').val('');
                }
            },

            onChangeTime(self) {
                updateInputValue(self, dropoffInput, false, true);
            },

            onOpen(self) {
                const pickupDateTime = getPickupDateTime(pickupInput);
                if (pickupDateTime) {
                    const minDate = pickupDateTime.clone().add(1, 'days').startOf('day');
                    self.set({
                        dateMin: minDate.toDate()
                    });
                }
                updateDropoffCalendar(pickupInput, dropoffCalendar, pairContainer);
            }
        });

        pickupCalendar.init();
        dropoffCalendar.init();

        if (pickupInput.val()) {
            updateDropoffCalendar(pickupInput, dropoffCalendar, pairContainer);
        }
    }).catch(error => {
        console.error('Error fetching disabled dates:', error);
     
        const pickupCalendar = new Calendar(pickupInput.get(0), {
            selectedTheme: 'light',
            enableJumpToSelectedDate: true,
            selectedDates: selectedDates,
            positionToInput: 'auto',
            selectionTimeMode: 12,
            timeMinHour: 7,
            timeMaxHour: 21,
            inputMode: true,
            type: "default",
            dateMin: getPickupCalendarMinDate(),
            disableDates: getPreviousDatesToDisable(),
            timeStepMinute: 15,
            input: true,

            onClickDate(self) { 
                updateInputValue(self, pickupInput, true);
                dropoffInput.val('');
                updateDropoffCalendar(pickupInput, dropoffCalendar, pairContainer);
            },

            onChangeTime(self) {
                dropoffInput.val('');
                updateInputValue(self, pickupInput, true, true);
            }
        });
 
        let selectedDropDates = [];
        const dropoffValue = dropoffInput.val();
        if (dropoffValue) {
            try {
                const parsedDDate = parseCustomDateTime(dropoffValue);
                if (!isNaN(parsedDDate.getTime())) {
                    selectedDropDates.push(parsedDDate);
                }
            } catch (e) {
                console.error('Dropoff date parsing failed:', e);
            }
        }

        const dropoffCalendar = new Calendar(dropoffInput.get(0), {
            selectedTheme: 'light',
            positionToInput: 'auto',
            selectionTimeMode: 12,
            timeMinHour: 7,
            timeMaxHour: 21,
            inputMode: true,
            type: "default",
            dateMin: pickupInput.val() 
                ? moment(pickupInput.val(), 'DD-MM-YYYY hh:mm A').add(1, 'days').startOf('day').toDate()
                : moment().add(1, 'days').startOf('day').toDate(),
            timeStepMinute: 15,
            input: true,
            selectedDates: selectedDropDates,

            onClickDate(self) { 
                updateInputValue(self, dropoffInput, false);
                if(document.getElementById('variantSelect') && document.getElementById('vehicleSelect')) {
                    const userSelect = window.HSSelect.getInstance('#user');
                    userSelect.setValue('');
                    const variantSelect = window.HSSelect.getInstance('#variantSelect');
                    variantSelect.setValue('');
                    const vehicleSelect = window.HSSelect.getInstance('#vehicleSelect');
                    vehicleSelect.setValue('');
                    $('#totalPayable').val('');
                }
            },

            onChangeTime(self) {
                updateInputValue(self, dropoffInput, false, true);
            },

            onOpen(self) {
                const pickupDateTime = getPickupDateTime(pickupInput);
                if (pickupDateTime) {
                    const minDate = pickupDateTime.clone().add(1, 'days').startOf('day');
                    self.set({
                        dateMin: minDate.toDate()
                    });
                }
                updateDropoffCalendar(pickupInput, dropoffCalendar, pairContainer);
            }
        });

        pickupCalendar.init();
        dropoffCalendar.init();

        if (pickupInput.val()) {
            updateDropoffCalendar(pickupInput, dropoffCalendar, pairContainer);
        }
    });
});




}
 
/*-------------------------------------------
           USER REGESTRATION
---------------------------------------------*/
 
$("#register").parsley();
window.Parsley.on('field:error', function() {
	let errorField = this.$element;
	errorField.addClass('border-red-500 focus:border-red-500 focus:ring-red-500');
	$(errorField).closest('div.validation-target').addClass('error');

});


window.Parsley.on('field:success', function() {
	let successField = this.$element;
	successField.removeClass('border-red-500 focus:border-red-500 focus:ring-red-500');
	$(successField).closest('div.error').removeClass('error');
});

$('#register').submit(function(e) {
	e.preventDefault();
	const form = $(this);
	if (!form.parsley().validate()) {
		return;
	}

	$.ajax({
		url: route('register'),
		method: 'POST',
		data: $(this).serialize(),
		dataType: 'JSON',
		headers: {
			'X-CSRF-TOKEN': $('input[name="_token"]').val()
		},
		beforeSend: function() {
			$('#save').html('<svg class="inline-block mr-2" width="20" height="20" stroke="#fff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg>  Processing...').prop('disabled', true);
		},
		success: function(response) {
			if (response.success) {
				const Toast = Swal.mixin({
					toast: true,
					position: "top-end",
					showConfirmButton: false,
					timer: 3000,
					timerProgressBar: true,
					didOpen: (toast) => {
						toast.onmouseenter = Swal.stopTimer;
						toast.onmouseleave = Swal.resumeTimer;
					}
				});
				Toast.fire({
					icon: "success",
					title: "Registration Succesfull"
				});

				form[0].reset();
				form.parsley().reset();

				$('#register').fadeOut(400, function() {

					$('#otpForm').fadeIn(400);
				});
			} else {
				$('#errorContainer').removeClass('hidden');
				$('#errorMsg').text(response.message);
			}
		},
		error: function(xhr) {
			let errorMessage = 'An error occurred';
			try {
				const response = JSON.parse(xhr.responseText);
				errorMessage = response.message || errorMessage;
			} catch (e) {}
			alert(errorMessage);
		},
		complete: function() {
			$('#save').html('Create Account').prop('disabled', false);
		}
	});
});

 
/*-------------------------------------------
  USER OTP VERIFICATION AFTER REGESTRATION
---------------------------------------------*/
$('#otpForm').submit(function(e) {
	e.preventDefault();

	const emailOtp = $(this).find('[data-hs-pin-input]').first().find('input')
		.map(function() {
			return $(this).val();
		}).get().join('');

	// const phoneOtp = $(this).find('[data-hs-pin-input]').last().find('input')
	// 	.map(function() {
	// 		return $(this).val();
	// 	}).get().join('');

	if (emailOtp.length !== 6 /*|| phoneOtp.length !== 6*/) {
		Swal.fire({
			icon: 'error',
			title: 'Invalid OTP',
			text: 'Please enter complete 6-digit codes for email'
		});
		return;
	}

	$.ajax({
		url: route('verifyotp'),
		method: 'POST',
		data: {
			email_otp: emailOtp
			//phone_otp: phoneOtp
		},
		headers: {
			'X-CSRF-TOKEN': $('input[name="_token"]').val()
		},
		beforeSend: function() {
			$('button[type="submit"]').prop('disabled', true).html('<svg class="inline-block mr-2 -mt-0.5" width="20" height="20" stroke="#fff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg> Verifying...');
		},
		success: function(response) {
			if (response.success) { 
				const Toast = Swal.mixin({
					toast: true,
					position: "top-end",
					showConfirmButton: false,
					timer: 2000,
					timerProgressBar: true,
					didOpen: (toast) => {
						toast.onmouseenter = Swal.stopTimer;
						toast.onmouseleave = Swal.resumeTimer;
					}
				});
				Toast.fire({
					icon: "success",
					title: "Verification Succesfull"
				}).then(() => {
					window.location.href = response.redirect;
				});
			} else {
				Swal.fire({
					icon: 'error',
					title: 'Verification Failed',
					text: response.message
				});
			}
		},
		error: function(xhr) {
			let errorMessage = xhr.responseJSON?.message || 'An error occurred during verification';
			Swal.fire({
				icon: 'error',
				title: 'Error',
				text: errorMessage
			});
		},
		complete: function() {
			$('button[type="submit"]').prop('disabled', false).html('Verify Account');
		}
	});
});


 
/*-------------------------------------------
           USER LOGIN
---------------------------------------------*/
$("#login").parsley(); 
$('#login').submit(function(e) {
	e.preventDefault();
	const form = $(this);

	if (!form.parsley().validate()) {
		return;
	}

	$.ajax({
		url: route('login'),
		method: 'POST',
		data: form.serialize(),
		dataType: 'JSON',
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		beforeSend: function() {
			$('#save').html('<svg class="inline-block mr-2" width="20" height="20" stroke="#fff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg>  Processing...').prop('disabled', true);
		},
		success: function(response) {
			if (response.success) {
				const Toast = Swal.mixin({
					toast: true,
					position: "top-end",
					showConfirmButton: false,
					timer: 1500,
					timerProgressBar: true,
					didOpen: (toast) => {
						toast.onmouseenter = Swal.stopTimer;
						toast.onmouseleave = Swal.resumeTimer;
					}
				});
				Toast.fire({
					icon: "success",
					title: response.message
				});

				form[0].reset();
				form.parsley().reset();

				setTimeout(() => {
					window.location.href = response.redirect;
				}, 1600);

			} else {
				const Toast = Swal.mixin({
					toast: true,
					position: "top-end",
					showConfirmButton: false,
					timer: 3000,
					timerProgressBar: true,
					didOpen: (toast) => {
						toast.onmouseenter = Swal.stopTimer;
						toast.onmouseleave = Swal.resumeTimer;
					}
				});
				Toast.fire({
					icon: "error",
					title: response.message
				});
			}
		},
		error: function(xhr) {},
		complete: function() {
			$('#save').html('Sign In').prop('disabled', false);
		}
	});
});

  $('#request-password-form').parsley();
  
   $('#request-password-form').submit(function(e) {
	e.preventDefault();
	const form = $(this);

	if (!form.parsley().validate()) {
		return;
	}

	$.ajax({
		url: route('password.email'),
		method: 'POST',
		data: form.serialize(),
		dataType: 'JSON',
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		beforeSend: function() {
			$('#save').html('<svg class="inline-block mr-2" width="20" height="20" stroke="#fff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg>  Processing...').prop('disabled', true);
		},
		success: function(response) {
			if (response.success) {
				const Toast = Swal.mixin({
					toast: true,
					position: "top-end",
					showConfirmButton: false,
					timer: 1500,
					timerProgressBar: true,
					didOpen: (toast) => {
						toast.onmouseenter = Swal.stopTimer;
						toast.onmouseleave = Swal.resumeTimer;
					}
				});
				Toast.fire({
					icon: "success",
					title: response.message
				});

				form[0].reset();
				form.parsley().reset();

				 
			} else {
				const Toast = Swal.mixin({
					toast: true,
					position: "top-end",
					showConfirmButton: false,
					timer: 2000,
					timerProgressBar: true,
					didOpen: (toast) => {
						toast.onmouseenter = Swal.stopTimer;
						toast.onmouseleave = Swal.resumeTimer;
					}
				});
				Toast.fire({
					icon: "error",
					title: response.message
				});
			}
		},
		error: function(xhr) {},
		complete: function() {
			$('#save').html('Reset Password').prop('disabled', false);
		}
	});
});

  
    
    
   function togglePassword(inputId) {
        const passwordInput = $('#' + inputId);
        const eyeIcon = $('#eye-' + inputId);
        
        if (passwordInput.attr('type') === 'password') {
            passwordInput.attr('type', 'text');
            eyeIcon.html(`
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"/>
            `);
        } else {
            passwordInput.attr('type', 'password');
            eyeIcon.html(`
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            `);
        }
    }
 
    window.togglePassword = togglePassword;
 
    function checkPasswordStrength(password) {
        let strength = 0;
         
        if (password.length >= 8) {
            strength += 1;
            $('#req-length svg').removeClass('text-gray-400').addClass('text-green-500');
            $('#req-length svg').html('<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>');
        } else {
            $('#req-length svg').removeClass('text-green-500').addClass('text-gray-400');
            $('#req-length svg').html('<circle cx="12" cy="12" r="10"/>');
        }
 
        if (/[A-Z]/.test(password)) {
            strength += 1;
            $('#req-upper svg').removeClass('text-gray-400').addClass('text-green-500');
            $('#req-upper svg').html('<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>');
        } else {
            $('#req-upper svg').removeClass('text-green-500').addClass('text-gray-400');
            $('#req-upper svg').html('<circle cx="12" cy="12" r="10"/>');
        } 
        if (/[a-z]/.test(password)) {
            strength += 1;
            $('#req-lower svg').removeClass('text-gray-400').addClass('text-green-500');
            $('#req-lower svg').html('<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>');
        } else {
            $('#req-lower svg').removeClass('text-green-500').addClass('text-gray-400');
            $('#req-lower svg').html('<circle cx="12" cy="12" r="10"/>');
        }
 
        if (/\d/.test(password)) {
            strength += 1;
            $('#req-number svg').removeClass('text-gray-400').addClass('text-green-500');
            $('#req-number svg').html('<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>');
        } else {
            $('#req-number svg').removeClass('text-green-500').addClass('text-gray-400');
            $('#req-number svg').html('<circle cx="12" cy="12" r="10"/>');
        }
 
        const strengthBar = $('#strength-bar');
        const strengthText = $('#strength-text');
        
        strengthBar.removeClass('strength-weak strength-medium strength-strong strength-very-strong');
        
        switch(strength) {
            case 0:
            case 1:
                strengthBar.addClass('strength-weak').css('width', '25%');
                strengthText.text('Weak password').removeClass().addClass('text-xs text-red-600 mt-1');
                break;
            case 2:
                strengthBar.addClass('strength-medium').css('width', '50%');
                strengthText.text('Medium password').removeClass().addClass('text-xs text-yellow-600 mt-1');
                break;
            case 3:
                strengthBar.addClass('strength-strong').css('width', '75%');
                strengthText.text('Strong password').removeClass().addClass('text-xs text-blue-600 mt-1');
                break;
            case 4:
                strengthBar.addClass('strength-very-strong').css('width', '100%');
                strengthText.text('Very strong password').removeClass().addClass('text-xs text-green-600 mt-1');
                break;
        }
    }
 
    $('#password').on('input', function() {
        const password = $(this).val();
        checkPasswordStrength(password);
    });
 
    if (!$('style#password-strength-css').length) {
        $('<style id="password-strength-css">')
            .text(`
                .password-strength {
                    width: 100%;
                    height: 4px;
                    background-color: #e5e7eb;
                    border-radius: 2px;
                    overflow: hidden;
                }
                .strength-bar {
                    height: 100%;
                    border-radius: 2px;
                    transition: all 0.3s ease;
                    width: 0%;
                }
                .strength-weak { background-color: #ef4444; }
                .strength-medium { background-color: #f59e0b; }
                .strength-strong { background-color: #3b82f6; }
                .strength-very-strong { background-color: #10b981; }
            `)
            .appendTo('head');
    }

    
    $('#resetForm').submit(function(e) {
    e.preventDefault();
    const form = $(this);
    const submitBtn = form.find('button[type="submit"]');

    if (!form.parsley().validate()) {
        return;
    }

    $.ajax({
        url: route('password.update'),  
        method: 'POST',
        data: form.serialize(),
        dataType: 'JSON',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function() {
            submitBtn.html(`
                <svg class="inline-block mr-2" width="20" height="20" stroke="#fff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style>
                    <g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g>
                </svg>
                Updating Password...
            `).prop('disabled', true);
        },
        success: function(response) {
            if (response.success) { 
                form.closest('div').fadeOut(300, function() {
                    $('#success-card').removeClass('hidden').hide().fadeIn(300);
                });
 
                let countdown = 5;
                const countdownInterval = setInterval(function() {
                    $('#success-card').find('p').html(`
                        Your password has been successfully updated.<br>
                        Redirecting to login in <strong class="text-green-600">${countdown}</strong> seconds...
                    `);
                    countdown--;
                    
                    if (countdown < 0) {
                        clearInterval(countdownInterval);
                        window.location.href = route('login'); 
                    }
                }, 1000);
 
                $('#success-card').find('a').html('→ Continue to sign in (Redirecting...)').addClass('pointer-events-none');

                const Toast = Swal.mixin({
                    toast: true,
                    position: "top-end",
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.onmouseenter = Swal.stopTimer;
                        toast.onmouseleave = Swal.resumeTimer;
                    }
                });
                Toast.fire({
                    icon: "success",
                    title: response.message
                });
            } else {
                const Toast = Swal.mixin({
                    toast: true,
                    position: "top-end",
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.onmouseenter = Swal.stopTimer;
                        toast.onmouseleave = Swal.resumeTimer;
                    }
                });
                Toast.fire({
                    icon: "error",
                    title: response.message
                });
            }
        },
        error: function(xhr) {
            let errorMessage = 'An error occurred. Please try again.';
            
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMessage = xhr.responseJSON.message;
            } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                const errors = Object.values(xhr.responseJSON.errors).flat();
                errorMessage = errors.join('<br>');
            }

            const Toast = Swal.mixin({
                toast: true,
                position: "top-end",
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.onmouseenter = Swal.stopTimer;
                    toast.onmouseleave = Swal.resumeTimer;
                }
            });
            Toast.fire({
                icon: "error",
                title: errorMessage
            });
        },
        complete: function() { 
            if (!$('#success-card').is(':visible')) {
                submitBtn.html('Update Password').prop('disabled', false);
            }
        }
    });
});
    
   
 


/*--------------------------------
          SEARCH RESULTS
---------------------------------*/
$('#searchForm').submit(function(e) {
    e.preventDefault();
    e.stopPropagation();  

    $.ajax({
        url: route('process.search'),
        method: 'POST',
        data: $(this).serialize(),
        dataType: 'JSON',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function() {
            $('#findcar').html(`<svg class="inline-block" width="18" height="18" stroke="#fff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg>`).prop('disabled', true);
        },
        success: function(response) { 
            if (response.success) {
                window.location.href = response.url;
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Something went wrong. Please try again!'
                });
            }
        },
        error: function(xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Something went wrong. Please check your input!'
            });
        },
        complete: function() {
            $('#findcar').html('<svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search-icon lucide-search"><path d="m21 21-4.34-4.34"/><circle cx="11" cy="11" r="8"/></svg>').prop('disabled', false);
        }
    });
});


 
/*-------------------------------------------
         RENT NOW FUNCTIONALITY
---------------------------------------------*/

$(document).on('click','.rentNow',function(){
	$.ajax({
        url: route('create.checkout.session'),
        method: 'POST',
        data: {
			vehicle_id:$(this).data('vehicleid'),
			variant_id:$(this).data('variantid'),
			starttrip:$(this).data('starttrip'),
			endtrip:$(this).data('endtrip'),
			location:$(this).data('location'),
		},
        dataType: 'JSON',
		context:this,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function() {
            $(this).html(`<svg class="inline-block" width="12" height="12" stroke="#fff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg> Processing`).prop('disabled', true);
        },
        success: function(response) {
            if (response.success) { 
				window.location.href = route('checkout');
			  
            } else {
 
               window.location.href = route('login');
            }
        },
        error: function(xhr) { 
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Something Went Wrong!'
            });
        },
        complete: function() {
            $(this).html(' <div class="absolute inset-0 bg-gradient-to-r from-white/0 to-white/20 opacity-0 hover:opacity-100 transition-opacity -rotate-45 w-1/2"></div> <!-- Button Content --> <div class="relative z-10 flex items-center gap-1 text-xs cursor-pointer" > <i class="fa-solid fa-bolt   animate-pulse"></i> Rent Now </div>').prop('disabled', false);
        }
    });

})


 
/*-------------------------------------------
           SEARCH PAGE FIND CAR
---------------------------------------------*/

$('.inPageSearchForm').submit(function(e) {
    e.preventDefault();
    e.stopPropagation();  

    $.ajax({
        url: route('process.search'),
        method: 'POST',
        data: $(this).serialize(),
        dataType: 'JSON',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function() {
            $('.findcar').html(`Search <svg class="inline-block" width="18" height="18" stroke="#fff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg> `).prop('disabled', true);
			$("#vehicles-container").html('<div class="group relative cursor-pointer rounded-xl transition-all duration-200 mt-4 animate-pulse"> <div class="relative mb-3 h-60 w-full overflow-hidden rounded-2xl border-2 border-gray-100 border-dashed"> <div class="h-full w-full flex items-center justify-center bg-gray-300"></div> </div>  <div class="space-y-1.5">  <div class="flex items-center justify-between"> <div class="h-4 w-1/2 bg-gray-300 rounded"></div> <div class="h-4 w-12 bg-gray-300 rounded"></div> </div>  <div class="h-3 w-3/4 bg-gray-300 rounded"></div>  <div class="mt-3 mb-2"> <div class="flex flex-wrap gap-2"> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> </div> </div>  <div class="pt-2 flex items-center justify-between mt-4"> <div class="flex flex-col"> <div class="h-4 w-24 bg-gray-300 rounded mb-1"></div> <div class="h-3 w-16 bg-gray-300 rounded"></div> </div> <div class="h-10 w-24 bg-gray-300 rounded-3xl"></div> </div> </div>  <div class="absolute left-3 top-3"> <div class="h-7 w-24 bg-gray-300 rounded-full"></div> </div> </div><div class="group relative cursor-pointer rounded-xl transition-all duration-200 mt-4 animate-pulse"> <div class="relative mb-3 h-60 w-full overflow-hidden rounded-2xl border-2 border-gray-100 border-dashed"> <div class="h-full w-full flex items-center justify-center bg-gray-300"></div> </div>  <div class="space-y-1.5">  <div class="flex items-center justify-between"> <div class="h-4 w-1/2 bg-gray-300 rounded"></div> <div class="h-4 w-12 bg-gray-300 rounded"></div> </div>  <div class="h-3 w-3/4 bg-gray-300 rounded"></div>  <div class="mt-3 mb-2"> <div class="flex flex-wrap gap-2"> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> </div> </div>  <div class="pt-2 flex items-center justify-between mt-4"> <div class="flex flex-col"> <div class="h-4 w-24 bg-gray-300 rounded mb-1"></div> <div class="h-3 w-16 bg-gray-300 rounded"></div> </div> <div class="h-10 w-24 bg-gray-300 rounded-3xl"></div> </div> </div>  <div class="absolute left-3 top-3"> <div class="h-7 w-24 bg-gray-300 rounded-full"></div> </div> </div><div class="group relative cursor-pointer rounded-xl transition-all duration-200 mt-4 animate-pulse"> <div class="relative mb-3 h-60 w-full overflow-hidden rounded-2xl border-2 border-gray-100 border-dashed"> <div class="h-full w-full flex items-center justify-center bg-gray-300"></div> </div>  <div class="space-y-1.5">  <div class="flex items-center justify-between"> <div class="h-4 w-1/2 bg-gray-300 rounded"></div> <div class="h-4 w-12 bg-gray-300 rounded"></div> </div>  <div class="h-3 w-3/4 bg-gray-300 rounded"></div>  <div class="mt-3 mb-2"> <div class="flex flex-wrap gap-2"> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> </div> </div>  <div class="pt-2 flex items-center justify-between mt-4"> <div class="flex flex-col"> <div class="h-4 w-24 bg-gray-300 rounded mb-1"></div> <div class="h-3 w-16 bg-gray-300 rounded"></div> </div> <div class="h-10 w-24 bg-gray-300 rounded-3xl"></div> </div> </div>  <div class="absolute left-3 top-3"> <div class="h-7 w-24 bg-gray-300 rounded-full"></div> </div> </div><div class="group relative cursor-pointer rounded-xl transition-all duration-200 mt-4 animate-pulse"> <div class="relative mb-3 h-60 w-full overflow-hidden rounded-2xl border-2 border-gray-100 border-dashed"> <div class="h-full w-full flex items-center justify-center bg-gray-300"></div> </div>  <div class="space-y-1.5">  <div class="flex items-center justify-between"> <div class="h-4 w-1/2 bg-gray-300 rounded"></div> <div class="h-4 w-12 bg-gray-300 rounded"></div> </div>  <div class="h-3 w-3/4 bg-gray-300 rounded"></div>  <div class="mt-3 mb-2"> <div class="flex flex-wrap gap-2"> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> </div> </div>  <div class="pt-2 flex items-center justify-between mt-4"> <div class="flex flex-col"> <div class="h-4 w-24 bg-gray-300 rounded mb-1"></div> <div class="h-3 w-16 bg-gray-300 rounded"></div> </div> <div class="h-10 w-24 bg-gray-300 rounded-3xl"></div> </div> </div>  <div class="absolute left-3 top-3"> <div class="h-7 w-24 bg-gray-300 rounded-full"></div> </div> </div><div class="group relative cursor-pointer rounded-xl transition-all duration-200 mt-4 animate-pulse"> <div class="relative mb-3 h-60 w-full overflow-hidden rounded-2xl border-2 border-gray-100 border-dashed"> <div class="h-full w-full flex items-center justify-center bg-gray-300"></div> </div>  <div class="space-y-1.5">  <div class="flex items-center justify-between"> <div class="h-4 w-1/2 bg-gray-300 rounded"></div> <div class="h-4 w-12 bg-gray-300 rounded"></div> </div>  <div class="h-3 w-3/4 bg-gray-300 rounded"></div>  <div class="mt-3 mb-2"> <div class="flex flex-wrap gap-2"> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> </div> </div>  <div class="pt-2 flex items-center justify-between mt-4"> <div class="flex flex-col"> <div class="h-4 w-24 bg-gray-300 rounded mb-1"></div> <div class="h-3 w-16 bg-gray-300 rounded"></div> </div> <div class="h-10 w-24 bg-gray-300 rounded-3xl"></div> </div> </div>  <div class="absolute left-3 top-3"> <div class="h-7 w-24 bg-gray-300 rounded-full"></div> </div> </div><div class="group relative cursor-pointer rounded-xl transition-all duration-200 mt-4 animate-pulse"> <div class="relative mb-3 h-60 w-full overflow-hidden rounded-2xl border-2 border-gray-100 border-dashed"> <div class="h-full w-full flex items-center justify-center bg-gray-300"></div> </div>  <div class="space-y-1.5">  <div class="flex items-center justify-between"> <div class="h-4 w-1/2 bg-gray-300 rounded"></div> <div class="h-4 w-12 bg-gray-300 rounded"></div> </div>  <div class="h-3 w-3/4 bg-gray-300 rounded"></div>  <div class="mt-3 mb-2"> <div class="flex flex-wrap gap-2"> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> </div> </div>  <div class="pt-2 flex items-center justify-between mt-4"> <div class="flex flex-col"> <div class="h-4 w-24 bg-gray-300 rounded mb-1"></div> <div class="h-3 w-16 bg-gray-300 rounded"></div> </div> <div class="h-10 w-24 bg-gray-300 rounded-3xl"></div> </div> </div>  <div class="absolute left-3 top-3"> <div class="h-7 w-24 bg-gray-300 rounded-full"></div> </div> </div><div class="group relative cursor-pointer rounded-xl transition-all duration-200 mt-4 animate-pulse"> <div class="relative mb-3 h-60 w-full overflow-hidden rounded-2xl border-2 border-gray-100 border-dashed"> <div class="h-full w-full flex items-center justify-center bg-gray-300"></div> </div>  <div class="space-y-1.5">  <div class="flex items-center justify-between"> <div class="h-4 w-1/2 bg-gray-300 rounded"></div> <div class="h-4 w-12 bg-gray-300 rounded"></div> </div>  <div class="h-3 w-3/4 bg-gray-300 rounded"></div>  <div class="mt-3 mb-2"> <div class="flex flex-wrap gap-2"> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> </div> </div>  <div class="pt-2 flex items-center justify-between mt-4"> <div class="flex flex-col"> <div class="h-4 w-24 bg-gray-300 rounded mb-1"></div> <div class="h-3 w-16 bg-gray-300 rounded"></div> </div> <div class="h-10 w-24 bg-gray-300 rounded-3xl"></div> </div> </div>  <div class="absolute left-3 top-3"> <div class="h-7 w-24 bg-gray-300 rounded-full"></div> </div> </div><div class="group relative cursor-pointer rounded-xl transition-all duration-200 mt-4 animate-pulse"> <div class="relative mb-3 h-60 w-full overflow-hidden rounded-2xl border-2 border-gray-100 border-dashed"> <div class="h-full w-full flex items-center justify-center bg-gray-300"></div> </div>  <div class="space-y-1.5">  <div class="flex items-center justify-between"> <div class="h-4 w-1/2 bg-gray-300 rounded"></div> <div class="h-4 w-12 bg-gray-300 rounded"></div> </div>  <div class="h-3 w-3/4 bg-gray-300 rounded"></div>  <div class="mt-3 mb-2"> <div class="flex flex-wrap gap-2"> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> <div class="h-7 w-20 bg-gray-300 rounded-sm"></div> </div> </div>  <div class="pt-2 flex items-center justify-between mt-4"> <div class="flex flex-col"> <div class="h-4 w-24 bg-gray-300 rounded mb-1"></div> <div class="h-3 w-16 bg-gray-300 rounded"></div> </div> <div class="h-10 w-24 bg-gray-300 rounded-3xl"></div> </div> </div>  <div class="absolute left-3 top-3"> <div class="h-7 w-24 bg-gray-300 rounded-full"></div> </div> </div>'); 
        },
        success: function(response) {
            if (response.success) { 
			
				  history.pushState({},'', response.url);  
				  $('#filter-modal input[type="checkbox"]').each(function() {
                  $(this).prop('checked', false);  
                  }); 
				  $('#location_id_filter').val(response.locationid);
                  $('#start_trip_filter').val(response.start);
                  $('#end_trip_filter').val(response.end); 

				  $('.showLocationInShort').html(response.locationname);
				  $('.showStartTripInShort').html(moment(response.start).format("MMM D"));
				  $('.showEndTripInShort').html(moment(response.end).format("MMM D"));


				  $('#total-cars-count').text('Show ' + response.vehicles.length + ' Cars');
				  
				  resetFilters();
			      displayVehicles(response.vehicles);
			 
			
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Something went wrong. Please try again!'
                });
            }
			$('.findcar').html(`  Search <i class="fa-solid fa-arrow-right-long ml-1"></i>`).prop('disabled', false);
			HSOverlay.close('#findCar-modal');
        },
        error: function(xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Something went wrong. Please check your input!'
            });
        },
        complete: function() {
            $('#findcar').html('Search <i class="fa-solid fa-arrow-right-long ml-1"></i>').prop('disabled', false);
        }
    });
});


 
/*-------------------------------------------
    SEARCH RESULTS FILTERS
---------------------------------------------*/
let selectedSeats = [];
let selectedFuelTypes = [];
let selectedManufacturers = [];
let selectedTransmissions = [];
let sortOrder = 'low_to_high';

 
function resetFilters() {
    selectedSeats = [];
    selectedFuelTypes = [];
    selectedManufacturers = [];
    selectedTransmissions = [];
    sortOrder = 'low_to_high';
 
    $('input[name="seats[]"]').prop('checked', false);
    $('input[name="fuel[]"]').prop('checked', false);
    $('input[name="manufacturer[]"]').prop('checked', false);
    $('#transmission-content input[name="transmission[]"]').prop('checked', false); 
	const sortSelect = window.HSSelect.getInstance('#sortCars');
    sortSelect.setValue('low_to_high'); 
}
 
$('input[name="seats[]"]').on('change', function() {
    selectedSeats = $('input[name="seats[]"]:checked')
        .map(function() {
            return parseInt($(this).val());
        }).get();
    fetchVehicles();
});
 
$('input[name="fuel[]"]').on('change', function() {
    selectedFuelTypes = $('input[name="fuel[]"]:checked')
        .map(function() {
            return $(this).val();
        }).get();
    fetchVehicles();
});

 
$('input[name="manufacturer[]"]').on('change', function() {
    selectedManufacturers = $('input[name="manufacturer[]"]:checked')
        .map(function() {
            return parseInt($(this).val());
        }).get();
    fetchVehicles();
});
 
$('#transmission-content input[name="transmission[]"]').on('change', function() {
    selectedTransmissions = $('#transmission-content input[name="transmission[]"]:checked')
        .map(function() {
            return $(this).val();
        }).get();
    fetchVehicles();
});
 
$('#sortCars').on('change', function() {
    sortOrder = $(this).val();
    fetchVehicles(true);  
});

$('#show-cars-btn').on('click', function() {
    HSOverlay.close('#filter-modal');
    fetchVehicles(true);
});

function fetchVehicles(showResults = false) {
    $.ajax({
        url: route('vehicles.filter'),
        method: 'POST',
        data: {
            location_id: $('#locationSelect').val(),
            start_trip: $('#start_trip_filter').val(),
            end_trip: $('#end_trip_filter').val(),
            seats: selectedSeats,
            fuel_types: selectedFuelTypes,
            manufacturers: selectedManufacturers,
            transmissions: selectedTransmissions,
            sort: sortOrder,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function() {
            $('#total-cars-count').html('<div class="flex justify-center items-center space-x-2"> <div class="w-2.5 h-2.5 bg-white rounded-full dot-pulse dot-1"></div> <div class="w-2.5 h-2.5 bg-white rounded-full dot-pulse dot-2"></div> <div class="w-2.5 h-2.5 bg-white rounded-full dot-pulse dot-3"></div> </div>');
        },
        success: function(response) {
            if (response.success) {
				
                
                if (response.total_vehicles == 0) {
                    $('#show-cars-btn').attr('disabled', true).addClass('w-48');
                    $('#total-cars-count').text('No Matches Found');
                } else {
                    $('#show-cars-btn').attr('disabled', false).removeClass('w-48');
                    $('#total-cars-count').text('Show ' + response.total_vehicles + ' Cars');
                }

                if (showResults) { 
                    displayVehicles(response.vehicles); 
                }
            }
        },
        error: function(xhr) {
            console.error('Error fetching vehicles:', xhr.responseText);
        }
    });
}

function displayVehicles(vehicles) {
	$("#totalAvailableCars").text(vehicles.length);
    let html = '';
    if (vehicles.length > 0) {
        vehicles.forEach(vehicle => {
            const defaultVariant = vehicle.variants[vehicle.default_variant_index];
            html += `
              <div style="box-shadow: rgba(161, 165, 170, 0.2) 0px 8px 24px;" class="group relative cursor-pointer rounded-2xl transition-all   p-4 duration-200 hover:-translate-y-1 mt-4">
                    <div class="relative mb-3 h-60 w-full overflow-hidden rounded-2xl   transition-all">
                        <div class="h-full w-full flex items-center justify-center transition-all duration-300 group-hover:scale-105 relative">
                            <img src="${vehicle.thumbnail}" class="w-full h-full object-contain" alt="${vehicle.name}">
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <h3 class="truncate font-semibold font-VietanamPro">${vehicle.name}</h3>
                             
                        </div>
                        <p class="text-gray-500 text-xs font-Poppins font-medium">${vehicle.transmission.charAt(0).toUpperCase() + vehicle.transmission.slice(1)} • ${vehicle.fuel_type.charAt(0).toUpperCase() + vehicle.fuel_type.slice(1)} • ${vehicle.seats} Seater</p>
                        <div class="mt-3 mb-2">
                            <div class="variant-options flex flex-wrap gap-2">
                                ${vehicle.variants.map((variant, index) => `
                                    <label class="variant-option ${!variant.is_available ? 'opacity-50' : ''}" title="${variant.available_count}/${variant.total_count} available">
                                        <input type="radio" name="variant_${vehicle.id}" 
                                            class="variant-radio hidden" 
                                            value="${variant.id}"
                                            data-price="${variant.total_price}" 
                                            data-tax="${variant.tax_amount}"
                                            data-vehicle-detail-id="${variant.vehicle_detail_id}"
                                            data-ac="${variant.ac}"
                                            data-sunroof="${variant.sunroof}"
                                            data-music-system="${variant.music_system}"
                                            ${index === vehicle.default_variant_index ? 'checked' : ''}
                                            ${!variant.is_available ? 'disabled' : ''}>
                                        <span class="text-xs px-3 py-1.5 rounded-sm cursor-pointer inline-block relative
                                            ${index === vehicle.default_variant_index ? 'bg-GoridezRed text-white' : 'bg-gray-100 text-gray-700'}
                                            ${!variant.is_available ? '!cursor-not-allowed border border-gray-300 border-dashed' : ''}">
                                            ${variant.name}
                                        </span>
                                    </label>
                                `).join('')}
                            </div>
                        </div>
                        <div class="feature-badges">
                            ${defaultVariant.ac === 'yes' ? '<p class="text-gray-700 text-[10px] mr-1 font-Poppins font-medium bg-gray-100 rounded-md px-3 py-1.5 inline feature-badge" data-feature="ac"><i class="fa-regular fa-snowflake mt-4 mr-1 text-cyan-500"></i> AC </p>' : ''}
                            ${defaultVariant.sunroof === 'yes' ? '<p class="text-gray-700 text-[10px] mr-1 font-Poppins font-medium bg-gray-100 rounded-md px-3 py-1.5 inline feature-badge" data-feature="sunroof"><i class="fa-duotone fa-sun mt-4 mr-1 text-amber-500"></i> Sunroof </p>' : ''}
                            ${defaultVariant.music_system === 'yes' ? '<p class="text-gray-700 text-[10px] mr-1 font-Poppins font-medium bg-gray-100 rounded-md px-3 py-1.5 inline feature-badge" data-feature="music_system"><i class="fa-regular fa-speaker mt-4 mr-1 text-violet-500"></i> Music </p>' : ''}
                        </div>
                        <div class="pt-2 font-VietanamPro flex items-center justify-between mt-4">
                            <div class="price-container" data-vehicle-id="${vehicle.id}">
                                <span class="font-semibold text-md text-gray-900">₹ ${defaultVariant.total_price}</span>
                                <span class="ml-2 text-[10px] text-gray-500">+ ₹ ${defaultVariant.tax_amount} taxes</span>
                            </div>
                            <button class="bg-GoridezRed text-white px-4 py-2 rounded-3xl text-sm font-medium hover:scale-105 transition-all hover:shadow-rose-300/30 relative overflow-hidden rentNow"
                                data-vehicleid="${vehicle.id}"
                                data-variantid="${defaultVariant.id}"
                                data-vehicledetailid="${defaultVariant.vehicle_detail_id}"
                                data-starttrip="${vehicle.starttrip}"
                                data-endtrip="${vehicle.endtrip}"
                                data-location="${vehicle.locationid}">
                                <div class="absolute inset-0 bg-gradient-to-r from-white/0 to-white/20 opacity-0 hover:opacity-100 transition-opacity -rotate-45 w-1/2"></div>
                                <div class="relative z-0 flex items-center gap-1 text-xs cursor-pointer">
                                    <i class="fa-solid fa-bolt animate-pulse"></i>
                                    Rent Now
                                </div>
                            </button>
                        </div>
                    </div>
                   <div class="absolute left-3 top-3 w-full flex justify-between items-center gap-2">
  <!-- Availability Badge -->
  <span class="rounded-full bg-white px-3 py-1.5 text-[10px] shadow-lg font-Poppins flex items-center">
    <i class="fa-solid fa-check-circle text-green-500 mr-1 text-sm"></i> Available
  </span>
  
  <!-- Details Badge with Violet Gradient -->
  <span class="cursor-pointer tariff_details_btn rounded-full mr-5 bg-gradient-to-tr from-violet-500 to-fuchsia-600 text-white px-3 py-1.5 text-[10px] shadow-lg font-Poppins flex items-center">
    <i class="fa-regular fa-circle-info fa-lg mr-1"></i> Details
  </span>
</div>
                </div>
            `;
        });
    } else {
        html = '<p class="text-center text-gray-500">No vehicles found matching your criteria.</p>';
    }
    $('#vehicles-container').html(html);
}
/*------------------------
        CHECKOUT              
-------------------------- */
if(document.getElementById('checkout')) {
    const pickup = HSSelect.getInstance('#pickupSelect');
    const dropoff = HSSelect.getInstance('#dropoffSelect');
    const destination = HSSelect.getInstance('#destinationSelect');
 
    let previousPickupPrice = 0;
    let previousDropoffPrice = 0;
 
    pickup.el.addEventListener('change', () => {
        const selectedOption = pickup.el.options[pickup.el.selectedIndex];
        const selectedText = selectedOption.text;
        const charge = parseInt(selectedOption.getAttribute('data-charge')) || 0;
        const type = selectedOption.getAttribute('data-type');
        
        $('#pickupText').text(selectedText);

        let currentTotal = parseInt($('#totalInp').val()) || 0;
 
        currentTotal -= previousPickupPrice;
 
        currentTotal += charge;
        previousPickupPrice = charge;
 
        if (charge > 0) { 
            $('#pickPriceBar').find('.text-gray-600').text(selectedText + ' Pick');
            $('#pickPriceBar').find('.font-medium').html('<i class="fa-regular fa-indian-rupee-sign"></i> ' + 
                new Intl.NumberFormat('en-IN', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).format(charge));
            
            $("#pickPriceBar").removeClass('hidden').addClass('flex');
        } else {
            $("#pickPriceBar").removeClass('flex').addClass('hidden');
        }
 
        $('#total').text(new Intl.NumberFormat('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(currentTotal));

        $('#totalInp').val(currentTotal);
    });
 
    dropoff.el.addEventListener('change', () => {
        const selectedOption = dropoff.el.options[dropoff.el.selectedIndex];
        const selectedText = selectedOption.text;
        const charge = parseInt(selectedOption.getAttribute('data-charge')) || 0;
        const type = selectedOption.getAttribute('data-type');
        
        $('#dropoffText').text(selectedText);

        let currentTotal = parseInt($('#totalInp').val()) || 0;
 
        currentTotal -= previousDropoffPrice;
 
        currentTotal += charge;
        previousDropoffPrice = charge;
 
        if (charge > 0) {
             
            $('#dropPriceBar').find('.text-gray-600').text(selectedText + ' Drop');
            $('#dropPriceBar').find('.font-medium').html('<i class="fa-regular fa-indian-rupee-sign"></i> ' + 
                new Intl.NumberFormat('en-IN', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }).format(charge));
            
            $("#dropPriceBar").removeClass('hidden').addClass('flex');
        } else {
            $("#dropPriceBar").removeClass('flex').addClass('hidden');
        }
 
        $('#total').text(new Intl.NumberFormat('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(currentTotal));

        $('#totalInp').val(currentTotal);
    });
 
    destination.el.addEventListener('change', () => {
        const selectedOption = destination.el.options[destination.el.selectedIndex];
        
        if(selectedOption.text == 'Other') {
            const inputHtml = `<input type="text" name="manual_destination" 
                class="py-3 pl-4 pr-9 pe-11 block w-full border-gray-200 border rounded-tr-xl rounded-xl text-sm 
                focus:border-gray-600 focus:ring-0 disabled:opacity-50 disabled:pointer-events-none" 
                placeholder="Enter Your Destination" required>`;
            
            $('#extrainput').html(inputHtml).hide().fadeIn(300, 'swing');
        } else { 
            $('#extrainput').fadeOut(300, 'swing', function() {
                $(this).empty();
            });
        }
    });
}



$('#applyCouponBtn').on('click', function() {
    let couponCode = $('#coupon_code').val().trim();
    if (!couponCode) {
        Swal.fire('Error', 'Please Insert A Valid Coupon', 'warning');
        return;
    }

    $(this).prop('disabled', true).text('Applying...');
    let hasPick = $('#airport-pick').is(':checked');
    let hasDrop = $('#airport-drop').is(':checked');
    let airportFees = (hasPick ? 600 : 0) + (hasDrop ? 600 : 0); 
  
    $.ajax({
        url: route('apply-coupon'),
        type: 'POST',
        data: { 
            coupon_code: couponCode 
        },
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) { 
                let finalAmount = parseFloat(response.data.discounted_total) + airportFees;  
                $('#totalInp').val(finalAmount); 
				$('#total').text(new Intl.NumberFormat('en-IN', {
                  minimumFractionDigits: 2,
                  maximumFractionDigits: 2
                }).format(finalAmount));
                $('#totalInp').val(finalAmount);  
				$('#discount_amount').html('- <i class="fa-regular fa-indian-rupee-sign"></i> '+ response.data.coupon.discount_amount);
               $('.coupon_summary').removeClass('hidden').addClass('flex');
				Swal.fire('Yayy', 'Coupon Code Applied', 'success');
            } else {
                Swal.fire('Oops!', response.message, 'warning');
            }
        },
        error: function(xhr) {
            let errorMsg = xhr.responseJSON?.message || 'Error applying coupon.';
            $('#coupon_message').removeClass('text-success').addClass('text-danger').text(errorMsg);
        },
        complete: function() {
            $('#applyCouponBtn').prop('disabled', false).text('Apply');
        }
    });
});
  
/*-------------------------------------------
           PAYMENT
---------------------------------------------*/
$('#checkoutForm').parsley();
$('#checkoutForm').on('submit', function(e) {
    e.preventDefault();
   
    const form = $(this);
     
    const termsCheckbox = $('input[type="checkbox"][required]');
    
    if (!termsCheckbox.is(':checked')) {
       Swal.fire({
    title: 'Oops!',
    text: 'Please agree to the Terms and Conditions and Privacy Policy',
    icon: 'warning',
    confirmButtonColor: '#e11d48',
    customClass: {
        title: 'font-VietanamPro',
        htmlContainer: 'font-Poppins',
        confirmButton: 'font-VietanamPro'
    }
});
        return;
    }
 
    if (!form.parsley().isValid()) {
        Swal.fire('Error','Please Fill All The Fields!','error');
        return;
    }

    $.ajax({
        url: route('payment'),
        method: 'POST',
        data: form.serialize(),
        dataType: 'JSON',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function() { 
            $('#makePayment').html('<svg class="inline-block mr-2" width="20" height="20" stroke="#fff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg>  Processing...').prop('disabled', true);
        },
        success: function(response) {
            $('html, body').animate({ scrollTop: 0 }, 500);
            $('#makePayment').html(' Proceed to Booking').prop('disabled', false);
            var options = {
                "key": import.meta.env.VITE_RAZORPAY_KEY, 
                "amount": response.amount,  
                "currency": "INR",
                "name": "Goridez",  
                "description": "Booking Payment", 
                "order_id": response.order_id,   
                "handler": function (razorpayResponse) { 
                    $.ajax({
                        url:  route('payment.callback'),
                        method: 'POST',
                        data: {
                            razorpay_payment_id: razorpayResponse.razorpay_payment_id,
                            razorpay_order_id: razorpayResponse.razorpay_order_id,
                            razorpay_signature: razorpayResponse.razorpay_signature
                        },
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }, 
                        success: function (response) {
                            if(response.success) {  
                                $('#checkOutContainer').fadeOut(300, function() {
                                    $('#paymentSuccessContainer').fadeIn(300, function() { 
                                        const audio = new Audio('/sounds/booked.mp3');
                                        audio.play();  
                                        confetti({
                                            particleCount: 250,
                                            spread: 100,
                                            origin: {
                                                y: 0.6
                                            }
                                        });  
                                    });
                                });
                                
                                let seconds = 10;
                                const countdownElement = $('#countdown'); 
                                const countdownInterval = setInterval(() => {
                                    seconds--;
                                    countdownElement.text(seconds);
                                    if (seconds <= 0) {
                                        clearInterval(countdownInterval);
                                        window.location.href = route('dashboard'); 
                                    }
                                }, 1000);
                                
                                $('#userEmail').text(response.useremail); 
                                $('#bookingPNR').text(response.pnr);
                                $('#paymentTotal').text('₹ '+response.totalamount+'.00')
                                $('#orderID').text(response.orderid);
                                $('#bookingDateTime').text(response.datetime);
                            }
                        },
                        error: function (xhr) {
                            Swal.fire('Error','Payment verification failed','error');
                        }
                    });
                },
                "prefill": { 
                    "name": response.name, 
                    "email": response.email,
                    "contact": response.contact 
                }
            };
            var rzp = new Razorpay(options); 
            rzp.open(); 
        }, 
        complete: function() {
            $('#makePayment').html(' Proceed to Booking').prop('disabled', false);
        }
    });
});

/*========================================================== 
                   USER  JS
============================================================ */



 
/*-------------------------------------------
           USER DOCUMENT SECTION
---------------------------------------------*/
$("#uploadUserDocForm").parsley();
$("#uploadUserDocForm").on('submit', function(e) {
    e.preventDefault();
    e.stopPropagation();
    if (!$(this).parsley().isValid()) {
        return;
    }
	const formData = new FormData(this);
 
	 
    const userElementLicense = HSFileUpload.getInstance('#userLicenseUpload', true);
	 
    const userDocumentsValid = [userElementLicense].every(instance => {
        return instance?.element?.dropzone?.files.length > 0;
    }); 
    if (!userDocumentsValid) {
        Swal.fire({
            icon: 'warning',
            text: 'Please upload the required document: License'
        });
        return;
    }
  
    formData.append('license', userElementLicense.element.dropzone.getAcceptedFiles()[0]);
 
    $.ajax({
        url: route('usersdoc.store'),
        method: 'POST',
        data: formData,
        dataType: 'JSON',
        processData: false,
        contentType: false,
		context:this,
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		beforeSend: function() { 
			$(this).find('#save')
           .html('<svg class="inline-block mr-2" width="20" height="20" stroke="#fff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg>  Processing...')
           .prop('disabled', true);
		},
        success: function(response) {
            if (response.success) {
                Swal.fire('Success!', response.message, 'success');
				[userElementLicense].forEach(instance => {
					instance?.element?.dropzone?.removeAllFiles(true);
				}); 
                $("#uploadUserDocForm")[0].reset();
                $("#uploadUserDocForm").parsley().reset(); 

				$("#uploadUserDocForm").html('<label class="text-sm font-bold text-gray-700  block mb-2">Documents <sup><i class="fad fa-asterisk text-rose-500 ml-0.5"></i></sup></label> <div class="mt-4 pb-6"> <div class="font-VietanamPro bg-emrald-50 border border-dashed border-green-500 text-sm text-green-600 rounded-lg p-4" role="alert" tabindex="-1" aria-labelledby="hs-with-list-label"> <div class="flex"> <div class="shrink-0"> <i class="fa-regular fa-check-circle fa-lg"></i> </div> <div class="ms-2"> <h3 id="hs-with-list-label" class="text-sm font-semibold"> Thanks for submitting your documents; we\'ll get back to you soon after verification. </h3> <div class="mt-2 text-xs text-green-600"> <ul class=" space-y-1 ps-1 list-unstyled"> <li> <i class="fa-duotone fa-check-circle mr-1"></i>  License Image Uploaded. </li> </ul> </div> </div> </div> </div> </div>');

				$(this).find('#save').html('Upload').prop('disabled', false);
            }
        },
        error: function(xhr) {
            const error = xhr.responseJSON?.message || 'Submission failed. Please try again.';
            Swal.fire('Error!', error, 'error');
        }
    });
});

 /*-------------------------------------------
           USER BOOKING SECTION
---------------------------------------------*/

if(document.getElementById('user_live_bookings'))
{
	 const  userLiveBookings = new HSDataTable('#user_live_bookings', {
        processing: true,
        serverSide: true,
		responsive: true,
        ajax: {
            url: route("user.live.bookings.data"),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        },
        "language": {
            "zeroRecords": getNoRecordsTemplate,
			"emptyTable" : getNoRecordsTemplate
        },
        columns: [
            { 
                data: 'booking_pnr',
                name: 'booking_pnr',
                orderable: true,
                render: function(data, type, row) {
                    return `<span class="font-medium">${data}</span>`;
                }
            },
            { 
                data: 'car_make',
                name: 'car_make',
                orderable: true
            },
			 { 
                data: 'variant_name',
                name: 'variant_name',
                orderable: true
            },
			 { 
                data: 'category_name',
                name: 'category_name',
                orderable: true
            },
			 { 
                data: 'seats',
                name: 'seats',
                orderable: true
            },
             
            { 
                data: 'starttrip',
                name: 'starttrip',
                orderable: true
            },
			{ 
                data: 'trip_duration',
                name: 'trip_duration',
                orderable: true
            },
             
             
            { 
                data: 'action',
                name: 'action',
                className: 'text-end pr-2',
                orderable: false,
                searchable: false
            }
        ],
        order: [[4, 'desc']],
        columnDefs: [
            { targets: [5, 6], orderable: false },
            { 
                className: "border-gray-200 whitespace-nowrap py-3 ps-3 border-r dark:border-neutral-700 text-sm", 
                targets: "_all" 
            }
        ]
    });
}

if(document.getElementById('user_upcoming_bookings'))
{
	 const  userUpcomingBookings = new HSDataTable('#user_upcoming_bookings', {
        processing: true,
        serverSide: true,
		responsive: true,
        ajax: {
            url: route("user.upcoming.bookings.data"),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        },
        "language": {
            "zeroRecords": getNoRecordsTemplate,
			"emptyTable" : getNoRecordsTemplate
        },
        columns: [
            { 
                data: 'booking_pnr',
                name: 'booking_pnr',
                orderable: true,
                render: function(data, type, row) {
                    return `<span class="font-medium">${data}</span>`;
                }
            },
            { 
                data: 'car_make',
                name: 'car_make',
                orderable: true
            },
			 { 
                data: 'variant_name',
                name: 'variant_name',
                orderable: true
            },
			 { 
                data: 'category_name',
                name: 'category_name',
                orderable: true
            },
			 { 
                data: 'seats',
                name: 'seats',
                orderable: true
            },
             
            { 
                data: 'starting_datetime',
                name: 'starting_datetime',
                orderable: true
            },
			{ 
                data: 'payment_status',
                name: 'payment_status',
                orderable: true
            },
			  
            { 
                data: 'action',
                name: 'action',
                className: 'text-end pr-2',
                orderable: false,
                searchable: false
            }
        ],
        order: [[4, 'desc']],
        columnDefs: [
            { targets: [5], orderable: false },
            { 
                className: "border-gray-200 whitespace-nowrap whitespace-nowrap py-3 ps-3 border-r dark:border-neutral-700 text-sm", 
                targets: "_all" 
            }
        ]
    });

$(document).on('click','.user-cancel-booking',function(){
	const id = $(this).attr('id');
	$('#bookingIDForCancellation').val(id);
	HSOverlay.open('#cancelBooking-modal'); 
})
 
$(document).on('click', '#confirmCancel', function () {
	HSOverlay.close('#cancelBooking-modal'); 
	const id = $('#bookingIDForCancellation').val();
	const $button = $(this);   
	Swal.fire({
		title: 'Are you sure?',
		text: "Do you really want to cancel this booking?",
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#d33',
		cancelButtonColor: '#3085d6',
		confirmButtonText: 'Yes, cancel it!',
		cancelButtonText: 'No, keep it'
	}).then((result) => {
		if (result.isConfirmed) {
			$.ajax({
				url: route('user.cancel.booking'),
				method: 'POST',
				data: { id: id },
				dataType: 'JSON',
				context: $button,
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				beforeSend: function () {
					$button.html('<div class="animate-spin inline-block size-2.5 mr-1 border-1 border-current border-t-transparent text-white-600 rounded-full" role="status" aria-label="loading"></div> Cancelling')
						.prop('disabled', true).addClass('opacity-70');
				},
				success: function (response) {
					if (response.success) {
						Swal.fire(
							'Cancelled!',
							'Booking Cancelled Successfully.',
							'success'
						);
						userUpcomingBookings.dataTable.ajax.reload();  
					}
					$button.html('<i class="fa-solid fa-ban mr-1"></i>Cancel')
						.prop('disabled', false).removeClass('opacity-70');
				},
				error: function (xhr) {
					Swal.fire(
						'Error!',
						'Error : ' + (xhr.responseJSON?.message || 'Unknown error'),
						'error'
					);
					$button.html('<i class="fa-solid fa-ban mr-1"></i>Cancel')
						.prop('disabled', false).removeClass('opacity-70');
				}
			});
		}
	});
});




}


if(document.getElementById('user_completed_bookings'))
{
	 const  userCompletedBookings = new HSDataTable('#user_completed_bookings', {
        processing: true,
        serverSide: true,
		responsive: true,
        ajax: {
            url: route("user.completed.bookings.data"),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        },
        "language": {
            "zeroRecords": getNoRecordsTemplate,
			"emptyTable" : getNoRecordsTemplate
        },
        columns: [
            { 
                data: 'booking_pnr',
                name: 'booking_pnr',
                orderable: true,
                render: function(data, type, row) {
                    return `<span class="font-medium">${data}</span>`;
                }
            },
            { 
                data: 'car_make',
                name: 'car_make',
                orderable: true
            },
			 { 
                data: 'variant_name',
                name: 'variant_name',
                orderable: true
            },
			 { 
                data: 'category_name',
                name: 'category_name',
                orderable: true
            },
			 { 
                data: 'amount',
                name: 'amount',
                orderable: true
            },
             
            { 
                data: 'endtrip_datetime',
                name: 'endtrip_datetime',
                orderable: true
            },
			{ 
                data: 'payment_status',
                name: 'payment_status',
                orderable: true
            },
			  
            { 
                data: 'action',
                name: 'action',
                className: 'text-end pr-2',
                orderable: false,
                searchable: false
            }
        ],
        order: [[4, 'desc']],
        columnDefs: [
            { targets: [5], orderable: false },
            { 
                className: "border-gray-200 whitespace-nowrap py-3 ps-3 border-r dark:border-neutral-700 text-sm", 
                targets: "_all" 
            }
        ]
    });

  
}

if(document.getElementById('user_cancelled_bookings'))
{
	 const  userCancelledBookings = new HSDataTable('#user_cancelled_bookings', {
        processing: true,
        serverSide: true,
		responsive: true,
        ajax: {
            url: route("user.cancelled.bookings.data"),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        },
        "language": {
            "zeroRecords": getNoRecordsTemplate,
			"emptyTable" : getNoRecordsTemplate
        },
        columns: [
            { 
                data: 'booking_pnr',
                name: 'booking_pnr',
                orderable: true,
                render: function(data, type, row) {
                    return `<span class="font-medium">${data}</span>`;
                }
            },
            { 
                data: 'car_make',
                name: 'car_make',
                orderable: true
            },
			 { 
                data: 'variant_name',
                name: 'variant_name',
                orderable: true
            },
			 { 
                data: 'booking_datetime',
                name: 'booking_datetime',
                orderable: true
            },
			 { 
                data: 'cancelled_time',
                name: 'cancelled_time',
                orderable: true
            },
             
			{ 
                data: 'payment_status',
                name: 'payment_status',
                orderable: true
            },
			  { 
                data: 'refund_status',
                name: 'refund_status',
                orderable: true
            },
			  
            { 
                data: 'action',
                name: 'action',
                className: 'text-end pr-2',
                orderable: false,
                searchable: false
            }
        ],
        order: [[4, 'desc']],
        columnDefs: [
            { targets: [5], orderable: false },
            { 
                className: "border-gray-200 whitespace-nowrap py-3 ps-3 border-r dark:border-neutral-700 text-sm", 
                targets: "_all" 
            }
        ]
    });

  
}
/*-------------------------------------------
           USER COUPON SECTION
---------------------------------------------*/

if(document.getElementById('userCoupon'))
{
	document.querySelectorAll('.sc__wrapper').forEach((wrapper, index) => {
		const container = wrapper.querySelector('.sc__container'); 
	
		const couponid = wrapper.dataset.couponid;
		const coupon = wrapper.dataset.coupon;
		const discount = wrapper.dataset.discount;
		const description = wrapper.dataset.description;
		const date = wrapper.dataset.date; 
		const revealed = wrapper.dataset.revealed;  
	
		const htmlBackground = `
		  <div class="coupon-card bg-[#4286f5] shadow-md relative" style="-webkit-mask-image: radial-gradient(circle at 50px 10px, transparent 10px, red 10.5px); -webkit-mask-position: 0 -10px;">
			<div class="relative p-6">
			  <div class="mb-6 flex items-center justify-between">
				<div class="flex items-center space-x-2">
				  <div class="rounded-lg bg-white/10 p-2 backdrop-blur-sm">
					<svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
					  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
						d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
					</svg>
				  </div>
				  <span class="text-sm font-semibold text-white font-Funnel">First Order Special</span>
				</div>
				<div class="text-xs text-white/80 font-VietanamPro">
				  <i class="fa-regular fa-clock mr-1"></i> ${date}
				</div>
			  </div>
			  <div class="mb-4 text-center font-Funnel">
				<h2 class="text-2xl font-bold text-white drop-shadow-md">${discount}</h2>
				<p class="mt-2 text-sm text-white/90">${description}</p>
			  </div>
			  <div class="group relative mb-2 cursor-pointer">
				<div class="rounded-xl bg-white/10 p-4 backdrop-blur-sm transition-all duration-300 hover:bg-white/20">
				  <div class="flex items-center justify-between">
					<span class="font-mono text-md font-bold tracking-widest text-white" id="coupon-code-${index}">${coupon}</span>
					<button class="text-xs text-white font-medium font-VietenamPro copy-code" id="${index}">
					  <i class="fa-regular fa-copy text-xl text-white/80 transition-colors group-hover:text-white"></i>
					</button>
				  </div>
				</div>
			  </div>
			  <div class="shine"></div>
			</div>
		  </div>`; 
	
		if (revealed) { 
		  container.innerHTML = htmlBackground; 
		  container.classList.add('revealed'); 
		} else { 
		  const sc = new ScratchCard(container, {
			scratchType: SCRATCH_TYPE.CIRCLE,
			containerWidth: container.offsetWidth,
			containerHeight: 260,
			brushSrc: '',
			imageForwardSrc: '../images/couponcover.svg',
			imageBackgroundSrc: '',
			htmlBackground: htmlBackground,
			clearZoneRadius: 20,
			nPoints: 20,
			percentToFinish: 20,
			pointSize: 4,
			callback: function () {

				$.ajax({
					url: route("usercoupon.update"),
					type: 'POST',
					data: {id:couponid}, 
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					success: function(response) { 
						 if(response.success)
						 {
							confetti({
								particleCount: 250,
								spread: 100,
								origin: {
									y: 0.6
								}
							}); 
						 }
					}
				}); 
             
				

			}
		  });
	 
		  sc.init();
		}
	  });
}
 

$(document).on('click', '.copy-code', function() {
    const $button = $(this);
    const code = $button.siblings('span').text();   
    navigator.clipboard.writeText(code).then(() => { 
        const originalContent = $button.html(); 
        $button.html('<i class="fa-regular fa-check text-xl text-white"></i>'); 
        setTimeout(() => {
            $button.html(originalContent);
        }, 2000);
    }).catch(err => {
        console.error('Failed to copy text:', err);
    });
});

$('#contactForm').parsley();
$('#contactForm').submit(function(e){
	e.preventDefault();
	e.stopPropagation();

      $.ajax({
		url:  route("contact.submit"),
		type: 'POST',
		dataType:'JSON',
		context:this,
		data: $(this).serialize(),
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		beforeSend: function() {
			$(this).find('#save').html('<div class="animate-spin inline-block size-4 border-2 border-current border-t-transparent text-white-600 rounded-full" role="status" aria-label="loading"> <span class="sr-only">Loading...</span> </div>Processing...').prop('disabled', true);
		},
		success: function(response) {
			Swal.fire('Success', response.message, 'success');
			$(this)[0].reset();
			$(this).parsley().reset();
		},
		complete:function(){
			$(this).find('#save').html('Send Message').prop('disabled', false);
		},
		error: function(xhr) {
			console.error(xhr.responseText);
		}
	});

});
 
 
/*-------------------------------------------
           USER PROFILE SECTION
---------------------------------------------*/
$('.upload-image-btn').click(function() {
	$('#image_upload').click();
});

$('#image_upload').change(function(e) {
	let formData = new FormData();
	formData.append('image', e.target.files[0]); 

	$.ajax({
		url: route("profile.upload-image"),
		type: 'POST',
		data: formData,
		contentType: false,
		processData: false,
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		success: function(response) { 
			const Toast = Swal.mixin({
				toast: true,
				position: "top-end",
				showConfirmButton: false,
				timer: 1500,
				timerProgressBar: true,
				didOpen: (toast) => {
					toast.onmouseenter = Swal.stopTimer;
					toast.onmouseleave = Swal.resumeTimer;
				}
			});
			Toast.fire({
				icon: "success",
				title: "Profile Image Updated"
			});
			let imgSrc = response.image_url; 
			$('img.avatar').attr('src', imgSrc);
		},
		error: function(xhr) {
			console.error(xhr.responseText);
		}
	});
});

$('#profileForm').parsley();
$('#profileForm').submit(function(e) {
	e.preventDefault();
	
	$.ajax({
		url:  route("profile.update"),
		type: 'POST',
		dataType:'JSON',
		context:this,
		data: $(this).serialize(),
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		beforeSend: function() {
			$(this).find('#save').html('<div class="animate-spin inline-block size-4 border-2 border-current border-t-transparent text-white-600 rounded-full" role="status" aria-label="loading"> <span class="sr-only">Loading...</span> </div>Updating...').prop('disabled', true);
		},
		success: function(response) {
			Swal.fire('Success', response.message, 'success');
		},
		complete:function(){
			$(this).find('#save').html('Update Profile').prop('disabled', false);
		},
		error: function(xhr) {
			console.error(xhr.responseText);
		}
	});
});

/*========================================================== 
                      ADMIN JS
============================================================ */


 
/*-------------------------------------------
          MEILISEARCH BOOKINGS
---------------------------------------------*/

 if(document.getElementById('admin-search-input')){

 const adminSearchInput = document.getElementById('admin-search-input');
    const overlayInstance = HSOverlay.getInstance('#admin-search', true);

    if (adminSearchInput) { 
        window.addEventListener("keydown", function (evt) {
            if (evt.code === "Slash" && (evt.metaKey || evt.ctrlKey)) {
                evt.preventDefault();
                if (!overlayInstance.element.el.classList.contains('open')) {
                    overlayInstance.element.open();
                    setTimeout(() => adminSearchInput.focus(), 100); // focus after opening
                }
            }
        });

        adminSearchInput.addEventListener('click', function () {
            if (!overlayInstance.element.el.classList.contains('open')) {
                overlayInstance.element.open();
            }
        });

        const searchInput = $('#booking-search-input');
        const searchResults = $('#booking-search-results');
        const resultsContainer = searchResults.find('div');
        let searchTimeout;

        function performSearch() {
            const query = searchInput.val().trim();

            if (query.length < 2) {
                searchResults.addClass('hidden');
                resultsContainer.empty();
                return;
            }

            $.ajax({
                url: route("bookings.search"),
                method: 'POST',
                data: { query: query },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function () {
                    searchResults.removeClass('hidden');
                    resultsContainer.html(`
                        <div class="p-4 animate-pulse border-b border-gray-200 border-dashed">
                            <p class="h-3 bg-gray-200 rounded-full dark:bg-neutral-700" style="width: 40%;"></p>
                            <ul class="mt-5 space-y-3">
                                <li class="w-full h-2 bg-gray-200 rounded-full dark:bg-neutral-700"></li>
                                <li class="w-20 h-10 bg-gray-200 rounded-lg dark:bg-neutral-700"></li>
                            </ul>
                        </div>
                    `);
                },
                success: function (response) {
                    resultsContainer.empty();
                    if (response.bookings.length === 0) {
                        resultsContainer.html('<div class="p-4 text-center font-Funnel text-gray-500">No Booking Found!</div>');
                        return;
                    }

                    const resultsList = $('<div class="space-y-2"></div>');
                    response.bookings.forEach(function (booking) {
                        const resultItem = `
                            <a href="${booking.booking_url}" tabindex="0" class="block px-3 pb-5 pt-3 hover:bg-gray-50 border-b border-gray-200 border-dashed dark:hover:bg-neutral-800 rounded-md">
                                <div class="flex justify-between">
                                    <div>
                                        <span class="font-medium text-blue-800 text-sm font-Funnel">
                                            <i class="fa-duotone fa-bookmark mr-1"></i>
                                        </span> ${booking.booking_pnr}
                                        ${booking.payment_status === 'Paid'
                                ? '<span class="inline-flex text-slate-900 items-center gap-1.5 px-2 py-1 rounded-full ml-3 text-[11px] font-medium border border-gray-200 border-dashed"><i class="fa-solid fa-check-circle  text-green-500"></i> Paid </span>'
                                : '<span class="inline-flex text-slate-900 items-center gap-1.5 px-2 py-1 rounded-full ml-3 text-[11px] font-medium border border-gray-200 border-dashed"><i class="fa-solid fa-circle-exclamation  text-red-500"></i> Due </span>'
                            }
                                    </div>
                                    <span class="text-xs px-4 py-1 font-VietanamPro rounded-3xl ${booking.status === 'Completed' ? 'text-emerald-500 bg-emerald-50' : booking.status === 'Cancelled' ? 'text-red-500 bg-red-50' : 'text-amber-500 bg-amber-50'}">
                                        ${booking.status}
                                    </span>
                                </div>
                                <div class="text-xs text-gray-600 dark:text-gray-300 mt-1.5 font-VietanamPro">
                                    <i class="fa-regular fa-user mr-1"></i> ${booking.user_name} · ${booking.user_email} · ${booking.user_phone}
                                </div>
                                <div class="text-xs mt-2 text-gray-500 dark:text-gray-400 font-VietanamPro">
                                    <i class="fa-regular fa-scroll"></i> Order ID: ${booking.order_id || 'N/A'} | Payment ID: ${booking.payment_id || 'N/A'}
                                </div>
                                <div class="text-xs mt-2 text-gray-500 dark:text-gray-400 font-VietanamPro">
                                    <i class="fa-solid fa-location-dot mr-1 text-green-500"></i> ${booking.location}
                                </div>
                            </a>
                        `;
                        resultsList.append(resultItem);
                    });

                    resultsContainer.append(resultsList);
                },
                error: function (err) {
                    resultsContainer.html('<div class="p-4 text-center text-red-500">Error occurred while searching</div>');
                    console.error('Search error:', err);
                }
            });
        }

        
        searchInput.on('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(performSearch, 300);
        });

       
        $(document).on('click', function (event) {
            if (!$(event.target).closest('.relative').length && !$(event.target).is('#booking-search-input')) {
                searchResults.addClass('hidden');
            }
        });
 
        searchInput.on('focus', function () {
            if (searchInput.val().trim().length >= 2) {
                searchResults.removeClass('hidden');
            }
        });
 
        searchInput.on('keydown', function (e) {
            if (e.key === 'Escape') {
                searchResults.addClass('hidden');
            } else if (e.key === 'ArrowDown') {
                e.preventDefault();
                const firstResult = resultsContainer.find('a').first();
                firstResult.focus();
            }
        });

        resultsContainer.on('keydown', 'a', function (e) {
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                $(this).next('a').focus();
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                const prev = $(this).prev('a');
                if (prev.length) {
                    prev.focus();
                } else {
                    searchInput.focus();
                }
            }
        });
    }

 }
/*--------------------------------
          ADMIN LOGIN              
---------------------------------- */
$("#adminlogin").parsley();
$('#adminlogin').on('submit', function(e) {
	e.preventDefault();
	const form = $(this);

	if (!form.parsley().validate()) {
		return;
	}

	$.ajax({
		url: route('login'),
		method: 'POST',
		data: form.serialize(),
		dataType: 'JSON',
		headers: {
			'X-CSRF-TOKEN': $('input[name="_token"]').val()
		},
		beforeSend: function() {
			$('#save').html('<svg class="inline-block mr-2" width="20" height="20" stroke="#fff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg>  Processing...').prop('disabled', true);
		},
		success: function(response) {
			if (response.success) {
				const Toast = Swal.mixin({
					toast: true,
					position: "top-end",
					showConfirmButton: false,
					timer: 1500,
					timerProgressBar: true,
					didOpen: (toast) => {
						toast.onmouseenter = Swal.stopTimer;
						toast.onmouseleave = Swal.resumeTimer;
					}
				});
				Toast.fire({
					icon: "success",
					title: response.message
				});

				form[0].reset();
				form.parsley().reset();

				setTimeout(() => {
					window.location.href = route('admin.dashboard');
				}, 1600);

			} else {
				const Toast = Swal.mixin({
					toast: true,
					position: "top-end",
					showConfirmButton: false,
					timer: 3000,
					timerProgressBar: true,
					didOpen: (toast) => {
						toast.onmouseenter = Swal.stopTimer;
						toast.onmouseleave = Swal.resumeTimer;
					}
				});
				Toast.fire({
					icon: "error",
					title: response.message
				});
			}
		},
		error: function(xhr) {},
		complete: function() {
			$('#save').html('Sign In').prop('disabled', false);
		}
	});
});


 
/*-------------------------------------------
           ALL ADMINS DATATABLE
---------------------------------------------*/
if(document.getElementById('admins-datatable')){ 

	const  adminsDataTable  = new HSDataTable('#admins-datatable',{
		processing: true,
		serverSide: true,
		ajax: {
			url: route("admins.data"),
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
		},
		"language": {
			 "zeroRecords": getNoRecordsTemplate,
			 "emptyTable" : getNoRecordsTemplate
		},
		columns: [ 
			{ 
				data: 'checkbox', 
				name: 'checkbox',
				orderable: false,
				searchable: false
			}, 
			{ 
				data: 'name',
				name: 'first_name',
				orderable: true,
				render: function(data, type, row) {
					return data; 
				}
			}, 
			{ 
				data: 'phone',
				name: 'phone', 
				orderable: true
			}, 
			{ 
				data: 'email',
				name: 'email',
				className:'group relative',
				orderable: true
			}, 
			{ 
				data: 'status_badge',
				name: 'status',
				orderable: true
			} 
			
		],
		order: [[1, 'asc']],
		columnDefs: [
			{ targets: [0, 4], orderable: false },
			{ className: "whitespace-nowrap border-gray-200 py-3 ps-3 border-r dark:border-neutral-700 text-sm", targets: "_all" }
		]
	});
	
	}


  
/*-------------------------------------------
           CREATE NEW ADMIN
---------------------------------------------*/
$("#addNewAdminForm").parsley();
$("#addNewAdminForm").on('submit', function(e) {
    e.preventDefault();
    e.stopPropagation();
    if (!$(this).parsley().isValid()) {
        return;
    }
	const formData = new FormData(this);

	let {element} = HSFileUpload.getInstance('#admin-image', true);
	let { dropzone } = element; 

	if (!(dropzone.files.length < 1)) {
		const adminimage = dropzone.getAcceptedFiles(); 
		formData.append('adminimage', adminimage[0]); 
	} 
	  
    $.ajax({
        url: route('admin.store'),
        method: 'POST',
        data: formData,
        dataType: 'JSON',
        processData: false,
        contentType: false,
		context:this,
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		beforeSend: function() { 
			$(this).find('#save')
           .html('<svg class="inline-block mr-2" width="20" height="20" stroke="#fff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg>  Processing...')
           .prop('disabled', true);
		},
        success: function(response) {
            if (response.success) {
                Swal.fire('Success!', response.message, 'success');
				if (!(dropzone.files.length < 1)) {
					dropzone.removeAllFiles();
				}  
                $("#addNewAdminForm")[0].reset();
                $("#addNewAdminForm").parsley().reset();
				$(this).find('#save').html('Create Admin').prop('disabled', false);
            }
        },
        error: function(xhr) {
            const error = xhr.responseJSON?.message || 'Submission failed. Please try again.';
            Swal.fire('Error!', error, 'error');
        }
    });
});


 

 
/*-------------------------------------------
           USERS DATATABLE
---------------------------------------------*/

function getNoRecordsTemplate() {
    const uniqueId = `filter-${Math.random().toString(36).substr(2, 9)}`;
    
    return `
    <div class="p-5 h-full flex flex-col justify-center items-center text-center">
  <svg class="w-48 mx-auto mb-4" width="178" height="90" viewBox="0 0 178 90" fill="none" xmlns="http://www.w3.org/2000/svg">
    <rect x="27" y="50.5" width="124" height="39" rx="7.5" fill="currentColor" class="fill-white dark:fill-neutral-800"/>
    <rect x="27" y="50.5" width="124" height="39" rx="7.5" stroke="currentColor" class="stroke-gray-50 dark:stroke-neutral-700/10"/>
    <rect x="34.5" y="58" width="24" height="24" rx="4" fill="currentColor" class="fill-gray-50 dark:fill-neutral-700/30"/>
    <rect x="66.5" y="61" width="60" height="6" rx="3" fill="currentColor" class="fill-gray-50 dark:fill-neutral-700/30"/>
    <rect x="66.5" y="73" width="77" height="6" rx="3" fill="currentColor" class="fill-gray-50 dark:fill-neutral-700/30"/>
    <rect x="19.5" y="28.5" width="139" height="39" rx="7.5" fill="currentColor" class="fill-white dark:fill-neutral-800"/>
    <rect x="19.5" y="28.5" width="139" height="39" rx="7.5" stroke="currentColor" class="stroke-gray-100 dark:stroke-neutral-700/30"/>
    <rect x="27" y="36" width="24" height="24" rx="4" fill="currentColor" class="fill-gray-100 dark:fill-neutral-700/70"/>
    <rect x="59" y="39" width="60" height="6" rx="3" fill="currentColor" class="fill-gray-100 dark:fill-neutral-700/70"/>
    <rect x="59" y="51" width="92" height="6" rx="3" fill="currentColor" class="fill-gray-100 dark:fill-neutral-700/70"/>
    <g filter="url(#filter0)">
      <rect x="12" y="6" width="154" height="40" rx="8" fill="currentColor" class="fill-white dark:fill-neutral-800" shape-rendering="crispEdges"/>
      <rect x="12.5" y="6.5" width="153" height="39" rx="7.5" stroke="currentColor" class="stroke-gray-100 dark:stroke-neutral-700/60" shape-rendering="crispEdges"/>
      <rect x="20" y="14" width="24" height="24" rx="4" fill="currentColor" class="fill-gray-200 dark:fill-neutral-700"/>
      <rect x="52" y="17" width="60" height="6" rx="3" fill="currentColor" class="fill-gray-200 dark:fill-neutral-700"/>
      <rect x="52" y="29" width="106" height="6" rx="3" fill="currentColor" class="fill-gray-200 dark:fill-neutral-700"/>
    </g>
    <defs>
      <filter id="filter0" x="0" y="0" width="178" height="64" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
        <feFlood flood-opacity="0" result="BackgroundImageFix"/>
        <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
        <feOffset dy="6"/>
        <feGaussianBlur stdDeviation="6"/>
        <feComposite in2="hardAlpha" operator="out"/>
        <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.03 0"/>
        <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_1187_14810"/>
        <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_1187_14810" result="shape"/>
      </filter>
    </defs>
  </svg>
  <div class="max-w-sm mx-auto">
    <p class="mt-2 text-sm text-gray-600 dark:text-neutral-400">No Data Found!</p>
  </div>
</div>`;
}

if(document.getElementById('users-datatable')){ 

const   usersDataTable   = new HSDataTable('#users-datatable',{
	processing: true,
	serverSide: true,
	ajax: {
        url: route("users.data"),
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        data: function (d) {
                d.doc_status = $('#doc-status-filter').val();
            }
    },
	"language": {
		 "zeroRecords": getNoRecordsTemplate,
		 "emptyTable" : getNoRecordsTemplate
	},
	columns: [ 
		 
		{ 
			data: 'name',
			name: 'first_name',
			orderable: true,
			render: function(data, type, row) {
				return data; 
			}
		}, 
		{ 
			data: 'phone',
			name: 'phone', 
			orderable: true
		}, 
		{ 
			data: 'email',
			name: 'email',
			className:'group relative',
			orderable: true
		}, 
		{ 
			data: 'documents',
			name: 'documents',
			orderable: true,
			searchable: false
		}, 
        { 
			data: 'uploaded_time',
			name: 'uploaded_time',
			orderable: true,
			searchable: false
		}, 
		{ 
			data: 'status_badge',
			name: 'status',
			orderable: true
		}, 
		{ 
			data: 'action',
			name: 'action',
			className:'text-end pr-2',
			orderable: false,
			searchable: false
		}
	],
	order: [[1, 'asc']],
	columnDefs: [
		{ targets: [0, 4, 5, 6], orderable: false },
		{ className: "border-gray-200 whitespace-nowrap py-3 ps-3 border-r dark:border-neutral-700 text-sm", targets: "_all" }
	]
});

 $('#doc-status-filter').on('change', function() { 
       usersDataTable.dataTable.ajax.reload();
    });


// $(document).on('click','.user-overlay-right',function(){
 
// 	  HSOverlay.open('#hs-offcanvas-right');
// })



$(document).on('click', '.edit-user-btn', function() {
    let id = $(this).attr('id');  
    
    $.ajax({
        url: route('fetch.single.user'),
		data:{id:id},
        type: 'GET',
        dataType: 'json',
        success: function(response) { 
			 
            $('#edit_user_id').val(response.id);
            $('input[name="firstname"]').val(response.first_name);
            $('input[name="lastname"]').val(response.last_name);
            $('input[name="email"]').val(response.email); 
            $('input[name="phone"]').val(response.phone); 
			const phonecode = window.HSSelect.getInstance('#phonecode');
            phonecode.setValue(response.phone_code.toString()); 
            HSOverlay.open('#editUser-modal');
        },
        error: function(xhr) {
            console.error(xhr); 
        }
    });
});

$('#editUserForm').parsley();
$('#editUserForm').on('submit', function(e) {
    e.preventDefault(); 
    
    $.ajax({
        url: route('edit.user'),
        type: 'POST',
        data: $(this).serialize(),
		headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }, 
		beforeSend:function(){
           $('button[form="editUserForm"]').html('<svg class="inline-block mr-2" width="20" height="20" stroke="#fff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg>  Processing...')
           .prop('disabled', true);
		},
        success: function(response) {
            if(response.success)
			{
			usersDataTable.dataTable.ajax.reload(); 
            Swal.fire('Succes', 'User Data Updated!', 'success');
            HSOverlay.close('#editUser-modal'); 
			}

			$('button[form="editUserForm"]').html('Save').prop('disabled', false);
        },
        error: function(xhr) {
            console.error(xhr); 
        }
    });
});



$(document).on('click', '.delete-user-btn', function() {
	const id = $(this).attr('id');
	const $button = $(this);

	Swal.fire({
		title: 'Alert',
		text: 'You want to this User?',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Yes, delete it!'
	}).then((result) => {
		if (result.isConfirmed) {
			$.ajax({
				url: route('delete.user', {
					id: id
				}),
				method: 'DELETE',
				dataType: 'JSON',
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				success: function(response) {
				 
					if (response.success) {
						usersDataTable.dataTable.ajax.reload(); 
						Swal.fire(
							'Deleted!',
							'User has been deleted.',
							'success'
						);
						  
					}
				},
				error: function(xhr) {
					Swal.fire(
						'Error!',
						'Error deleting: ' + (xhr.responseJSON?.message || 'Unknown error'),
						'error'
					);
				}
			});
		}
	});
}); 
 



}

 
/*-------------------------------------------
           VIEW UPLOADED USER DOCS
---------------------------------------------*/

$(document).on('click', '.viewUserDocs', function() {
    const id = $(this).attr("id"); 
    
    $.ajax({
        url: route('users.fetch.docs'),
        method: 'POST',
        data: {id: id},
        dataType: 'JSON', 
        context: this,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }, 
        success: function(response) {
            if (response.success) {
                HSOverlay.open('#userDoc-modal');
                $('#userDocuments').html(response.html);
                 
                $('.docApprove').attr('id', response.id);
                $('.docReject').attr('id', response.id);
                 
                if (!response.id) {
                    $('.docApprove').prop('disabled', true);
                    $('.docReject').prop('disabled', true);
                     
                    $('.docApprove, .docReject').addClass('opacity-50 cursor-not-allowed');
                } else { 
                    $('.docApprove').prop('disabled', false);
                    $('.docReject').prop('disabled', false);
                     
                    $('.docApprove, .docReject').removeClass('opacity-50 cursor-not-allowed');
                }
            }
        },
        error: function(xhr) {
            const error = xhr.responseJSON?.message || 'Submission failed. Please try again.';
            Swal.fire('Error!', error, 'error');
        }
    });  
});

 let cropper;
let currentDocId = null;
$(document).on('click', '.editDoc', function () {
    const imgUrl = $(this).data("src");
    currentDocId = $(this).data("id");

    $("#cropperImage").attr("src", imgUrl);
    $("#editContainer").removeClass("hidden").hide().slideDown(300);

   
    if (cropper) {
        cropper.destroy();
    }

  
    const image = document.getElementById('cropperImage');
    cropper = new Cropper(image, {
        aspectRatio: NaN,  
        viewMode: 1,
        autoCropArea: 1,
    });

    
    $(".rotateLeft").off("click").on("click", function () {
        cropper.rotate(-90);
    });
    $(".rotateRight").off("click").on("click", function () {
        cropper.rotate(90);
    });


    HSOverlay.close('#userDoc-modal');
    $("html, body").animate({ scrollTop: 0 }, "smooth");
});

$(".saveCrop").off("click").on("click", function () {
        const canvas = cropper.getCroppedCanvas({
            width: 800,
            height: 800,
        });
        const base64 = canvas.toDataURL("image/png");

        $.ajax({
            url: route('users.docs.crop'),
            method: 'POST',
            data: {
                id: currentDocId,
                image: base64,
                _token: $('meta[name="csrf-token"]').attr("content")
            },
            success: function (res) {
                if (res.success) {
                    Swal.fire('Success!', 'Document updated successfully', 'success'); 

                    
                } else {
                    Swal.fire('Error!', res.message, 'error');
                }

                 $("#cropperImage").attr("src", '');
                 $("#editContainer").addClass("hidden");
            },
            error: function () {
                Swal.fire('Error!', 'Something went wrong.', 'error');
            }
        });
    });


    $(".cancelCrop").off("click").on("click", function () {
    $("#cropperImage").attr("src", '');
     $("#editContainer").slideUp(300, function () {
        $(this).addClass("hidden").css("display", "");  
    });
});
/*-------------------------------------------
   APPROVE OR REJECT UPLOADED USER DOCS
---------------------------------------------*/
 
$(document).on('click', '.docApprove', function () {
    const button = $(this);
    const id = button.attr('id');
    const originalText = button.html();

    $.ajax({
        url: route('user.doc.approve'),
        method: 'POST',
        data: {
            id: id,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function () {
            button.prop('disabled', true).html('Approving...');
        },
        success: function (response) {
            if (response.success) {
				HSOverlay.close('#userDoc-modal');
               Swal.fire('Approved', 'Documents Approved Successfully', 'success');
                
            }
        },
        error: function () {
            alert('An error occurred while approving the document.');
        },
        complete: function () {
            button.prop('disabled', false).html(originalText);
        }
    });
});

 
$(document).on('click', '.docReject', function () {
    const button = $(this);
    const id = button.attr('id');
    const originalText = button.html();

    $.ajax({
        url: route('user.doc.reject'),
        method: 'POST',
        data: {
            id: id,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function () {
            button.prop('disabled', true).html('Rejecting...');
        },
        success: function (response) {
            if (response.success) {
				HSOverlay.close('#userDoc-modal');
               Swal.fire('Rejected', 'Documents Rejected!', 'warning');
            }
        },
        error: function () {
            alert('An error occurred while rejecting the document.');
        },
        complete: function () {
            button.prop('disabled', false).html(originalText);
        }
    });
});



  
/*-------------------------------------------
           CREATE NEW USER
---------------------------------------------*/
$("#addNewUserForm").parsley();
$("#addNewUserForm").on('submit', function(e) {
    e.preventDefault();
    e.stopPropagation();
    if (!$(this).parsley().isValid()) {
        return;
    }
	const formData = new FormData(this);

	let {element} = HSFileUpload.getInstance('#user-image', true);
	let { dropzone } = element; 

	if (!(dropzone.files.length < 1)) {
		const userimage = dropzone.getAcceptedFiles(); 
		formData.append('userimage', userimage[0]); 
	} 
 
    const elementlicense = HSFileUpload.getInstance('#licenseUpload', true);
	 
	 
    const documentsValid = [elementlicense].every(instance => {
        return instance?.element?.dropzone?.files.length > 0;
    }); 
    if (!documentsValid) {
        Swal.fire({
            icon: 'warning',
            text: 'Please Upload Required Document:  License'
        });
        return;
    }
  
    formData.append('license', elementlicense.element.dropzone.getAcceptedFiles()[0]);
 
    $.ajax({
        url: route('users.store'),
        method: 'POST',
        data: formData,
        dataType: 'JSON',
        processData: false,
        contentType: false,
		context:this,
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		beforeSend: function() { 
			$(this).find('#save')
           .html('<svg class="inline-block mr-2" width="20" height="20" stroke="#fff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg>  Processing...')
           .prop('disabled', true);
		},
        success: function(response) {
            if (response.success) {
                Swal.fire('Success!', response.message, 'success');
				[elementlicense].forEach(instance => {
					instance?.element?.dropzone?.removeAllFiles(true);
				});
				if (!(dropzone.files.length < 1)) {
					dropzone.removeAllFiles();
				}  
                $("#addNewUserForm")[0].reset();
                $("#addNewUserForm").parsley().reset();

				$(this).find('#save').html('Create User').prop('disabled', false);
            }
        },
        error: function(xhr) {
            const error = xhr.responseJSON?.message || 'Submission failed. Please try again.';
            Swal.fire('Error!', error, 'error');
        }
    });
});


 
/*-------------------------------------------
           VENDORS DATATABLE
---------------------------------------------*/
if(document.getElementById('vendors-datatable')) {
    const   vendorsDataTable  = new HSDataTable('#vendors-datatable', {
        processing: true,
        serverSide: true,
        ajax: {
            url: route("vendors.data"), 
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        },
        "language": {
            "zeroRecords": getNoRecordsTemplate,
			"emptyTable" : getNoRecordsTemplate
        },
        columns: [ 
            
            { 
                data: 'name',
                name: 'name', 
                orderable: true,
                render: function(data, type, row) {
                    return data; 
                }
            }, 
            { 
                data: 'phone',
                name: 'phone', 
                orderable: true
            }, 
            { 
                data: 'email',
                name: 'email', 
                orderable: true
            }, 
			{ 
                data: 'address',
                name: 'address', 
                orderable: false
            },
           
            { 
                data: 'status_badge',
                name: 'status',
                orderable: true
            }, 
            { 
                data: 'action',
                name: 'action',
                className: 'text-end pr-2',
                orderable: false,
                searchable: false
            }
        ],
        order: [[1, 'asc']],  
        columnDefs: [ 
            { targets: [0, 4], orderable: false },
            { 
                className: "border-gray-200 whitespace-nowrap py-3 ps-3 border-r dark:border-neutral-700 text-sm", 
                targets: "_all" 
            }
        ]
    });




$(document).on('click', '.edit-vendor-btn', function() {
    let id = $(this).attr('id');   
    $.ajax({
        url: route('fetch.single.vendor'),
		data:{id:id},
        type: 'GET',
        dataType: 'json',
        success: function(response) { 
			 
            $('#edit_vendor_id').val(response.vendor['id']); 
            $('input[name="name"]').val(response.vendor['name']); 
			 $('input[name="phone"]').val(response.vendor['phone']); 
            $('input[name="email"]').val(response.vendor['email']);  
            $('input[name="city"]').val(response.vendor['city']); 
            $('input[name="pincode"]').val(response.vendor['pincode']); 
            $('textarea[name="address"]').val(response.vendor['address']); 
           
            
			window.HSSelect.getInstance('#vendorPhoneCode').setValue(response.vendor['phonecode'].toString()); 
            HSOverlay.open('#editVendor-modal');
        },
        error: function(xhr) {
            console.error(xhr); 
        }
    });
});

$('#editVendorForm').parsley();
$('#editVendorForm').on('submit', function(e) {
    e.preventDefault(); 
    
    $.ajax({
        url: route('edit.vendor'),
        type: 'POST',
        data: $(this).serialize(),
		headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }, 
		beforeSend:function(){
           $('button[form="editVendorForm"]').html('<svg class="inline-block mr-2" width="20" height="20" stroke="#fff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg>  Processing...')
           .prop('disabled', true);
		},
        success: function(response) {
            if(response.success)
			{
			vendorsDataTable.dataTable.ajax.reload(); 
            Swal.fire('Succes', 'Vendor Data Updated!', 'success');
            HSOverlay.close('#editVendor-modal'); 
			}

			$('button[form="editVendorForm"]').html('Save').prop('disabled', false);
        },
        error: function(xhr) {
            console.error(xhr); 
        }
    });
});



$(document).on('click', '.delete-vendor-btn', function() {
	const id = $(this).attr('id');
	const $button = $(this);

	Swal.fire({
		title: 'Alert',
		text: 'You want to this Vendor?',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Yes, delete it!'
	}).then((result) => {
		if (result.isConfirmed) {
			$.ajax({
				url: route('delete.vendor', {
					id: id
				}),
				method: 'DELETE',
				dataType: 'JSON',
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				success: function(response) {
				 
					if (response.success) {
						vendorsDataTable.dataTable.ajax.reload(); 
						Swal.fire(
							'Deleted!',
							'Vendor has been deleted.',
							'success'
						);
						  
					}
				},
				error: function(xhr) {
					Swal.fire(
						'Error!',
						'Error deleting: ' + (xhr.responseJSON?.message || 'Unknown error'),
						'error'
					);
				}
			});
		}
	});
}); 
 





	
}
 
 
/*-------------------------------------------
           CREATE NEW VENDOR
---------------------------------------------*/
$("#addNewVendorForm").parsley();
$("#addNewVendorForm").on('submit', function(e) {
    e.preventDefault();
    e.stopPropagation();
    if (!$(this).parsley().isValid()) {
        return;
    }
	const formData = new FormData(this);

	let {element} = HSFileUpload.getInstance('#vendor-image', true);
	let { dropzone } = element; 

	if (!(dropzone.files.length < 1)) {
		const adminimage = dropzone.getAcceptedFiles(); 
		formData.append('vendorimage', adminimage[0]); 
	} 
	  
    $.ajax({
        url: route('vendor.store'),
        method: 'POST',
        data: formData,
        dataType: 'JSON',
        processData: false,
        contentType: false,
		context:this,
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		beforeSend: function() { 
			$(this).find('#save')
           .html('<svg class="inline-block mr-2" width="20" height="20" stroke="#fff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg>  Processing...')
           .prop('disabled', true);
		},
        success: function(response) {
            if (response.success) {
                Swal.fire('Success!', response.message, 'success');
				if (!(dropzone.files.length < 1)) {
					dropzone.removeAllFiles();
				}  
                $("#addNewVendorForm")[0].reset();
                $("#addNewVendorForm").parsley().reset();
				$(this).find('#save').html('Create Vendor').prop('disabled', false);
            }
        },
        error: function(xhr) {
            const error = xhr.responseJSON?.message || 'Submission failed. Please try again.';
            Swal.fire('Error!', error, 'error');
        }
    });
});





 
/*-------------------------------------------
           ADD VEHICLE
---------------------------------------------*/

$("#addVehicleForm").parsley();
$("#addVehicleForm").on('submit', function(e) {
	e.preventDefault();
	e.stopPropagation();
	if (!$(this).parsley().isValid()) {
		return;
	}

	const {element} = HSFileUpload.getInstance('#hs-file-upload', true);
	const { dropzone } = element;

	if (dropzone.files.length < 1) {
		Swal.fire({
			icon: 'warning',
			text: 'Please upload a vehicle thumbnail'
		});
		return;
	}

	const formData = new FormData(this);
	const thumbnailFile = dropzone.getAcceptedFiles();
	formData.append('thumbnail', thumbnailFile[0]);
	formData.append('_token', $('input[name="_token"]').val());

	$.ajax({
		url: route('storevehicle'),
		method: 'POST',
		data: formData,
		dataType: 'JSON',
		context: this,
		processData: false,
		contentType: false,
		success: function(response) {
			if (response.success) {
				Swal.fire('Success!', response.message, 'success');
				dropzone.removeAllFiles(); 
				['#manufacturer_select', '#carmodel_select', '#category_select', '#drive_select', '#airbag_select', '#seat_select','color_select'].forEach(id => window.HSSelect.getInstance(id).setValue(''));
				$("#addVehicleForm")[0].reset();
				$("#addVehicleForm").parsley().reset();
			}
		}.bind(this),
		error: function(xhr) {
			const error = xhr.responseJSON?.errors?.thumbnail?.[0] ||
				'File upload failed. Please try again.';
			Swal.fire('Error!', error, 'error');
			dropzone.removeAllFiles();
		}
	});

});



$("#editVehicleForm").parsley();
$("#editVehicleForm").on('submit', function(e) {
	e.preventDefault();
	e.stopPropagation();
	if (!$(this).parsley().isValid()) {
		return;
	}

	const {element} = HSFileUpload.getInstance('#hs-file-upload', true);
	const { dropzone } = element;

	 
	const formData = new FormData(this); 

	 if (dropzone.files.length > 0) {
        const thumbnailFile = dropzone.getAcceptedFiles();
        formData.append('thumbnail', thumbnailFile[0]);
    }

	formData.append('_token', $('input[name="_token"]').val());

	$.ajax({
		url: route('vehicle.edit'),
		method: 'POST',
		data: formData,
		dataType: 'JSON',
		context: this,
		processData: false,
		contentType: false,
		success: function(response) {
			if (response.success) {
				Swal.fire('Success!', response.message, 'success');
				dropzone.removeAllFiles();  
				$("#editVehicleForm").parsley().reset();
			}
		}.bind(this),
		error: function(xhr) {
			const error = xhr.responseJSON?.errors?.thumbnail?.[0] ||
				'File upload failed. Please try again.';
			Swal.fire('Error!', error, 'error');
			dropzone.removeAllFiles();
		}
	});

});


 
/*-------------------------------------------
           ADD MANUFACTURER
---------------------------------------------*/
$('#addManufacturer').click(function() {
	const name = $('input[name="manufacturername"]').val();
	if (name) {
		$.ajax({
			url: route('addmanufacturer'),
			method: 'POST',
			data: {
				name: name
			},
			dataType: 'JSON',
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			success: function(response) {
				$('input[name="manufacturername"]').val('');
				if (response && response.id && response.name) {
					const newRow = `
                            <tr style="display: none;">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">${response.id}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">${response.name}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium">
                                    <button type="button" id="${response.id}" class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-rose-600 hover:text-rose-700 focus:outline-hidden  disabled:opacity-50 disabled:pointer-events-none cursor-pointer delete-manufacturer-btn"><i class="fad fa-trash-alt"></i> Delete</button>
                                </td>
                            </tr>
                        `;
					$('#manufacturersTable tbody').append(newRow);
					const noDataRow = $('#manufacturersTable tbody tr td[colspan="3"]').closest('tr');
					if (noDataRow.length) {
						noDataRow.remove();
					}
					$('#manufacturersTable tbody tr:last').fadeIn(400);

					const select = window.HSSelect.getInstance('#manufacturer_select');
					select.addOption([{
						title: response.name,
						val: response.id.toString(),
						selected: false
					}]);

					const modelManuselect = window.HSSelect.getInstance('.modelModalManufacturer');
					modelManuselect.addOption([{
						title: response.name,
						val: response.id.toString(),
						selected: false
					}]);
				}
			},
			error: function(xhr) {
				const errors = xhr.responseJSON.errors;
				if (errors && errors.name) {
					alert('Error: ' + errors.name[0]);
					console.log(errors.name[0]);
				}
			}
		});
	} else {
		alert('Please enter a manufacturer name');
	}
});
 
/*-------------------------------------------
           DELETE MANUFACTURER
---------------------------------------------*/
$(document).on('click', '.delete-manufacturer-btn', function() {
	const id = $(this).attr('id');
	const $button = $(this);

	Swal.fire({
		title: 'Are you sure?',
		text: 'You want to delete this manufacturer?',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Yes, delete it!'
	}).then((result) => {
		if (result.isConfirmed) {
			$.ajax({
				url: route('deletemanufacturer', {
					id: id
				}),
				method: 'DELETE',
				dataType: 'JSON',
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				success: function(response) {
					if (response.success) {
						$button.closest('tr').children('td').fadeOut(400, function() {
							$button.closest('tr').remove();
						});
						const select = window.HSSelect.getInstance('#manufacturer_select');
						select.removeOption(id);

						const modelManuselect = window.HSSelect.getInstance('.modelModalManufacturer');
						modelManuselect.removeOption(id);

						Swal.fire(
							'Deleted!',
							'Manufacturer has been deleted.',
							'success'
						);
					}
				},
				error: function(xhr) {
					Swal.fire(
						'Error!',
						'Error deleting manufacturer: ' + (xhr.responseJSON?.message || 'Unknown error'),
						'error'
					);
				}
			});
		}
	});
});


 
 
/*-------------------------------------------
        ADD CAR MODEL
---------------------------------------------*/
$('#addCarModel').click(function() {
	const manufacturerId = $('.modelModalManufacturer').val();
	const modelName = $('input[name="car_model"]').val().trim();

	if (!manufacturerId) {
		Swal.fire({
			icon: 'error',
			title: 'Missing Information',
			text: 'Please select a manufacturer'
		});
		return;
	}

	if (!modelName) {
		Swal.fire({
			icon: 'error',
			title: 'Missing Information',
			text: 'Please enter a model name'
		});
		return;
	}

	$.ajax({
		url: route('carmodel.store'),
		method: 'POST',
		data: {
			manufacturer_id: manufacturerId,
			name: modelName
		},
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		success: function(response) {
			$('input[name="car_model"]').val('');
			const select = window.HSSelect.getInstance('.modelModalManufacturer');
			select.setValue('');

			const formModelSelect = window.HSSelect.getInstance('#carmodel_select');
			formModelSelect.addOption([{
				title: response.name,
				val: response.id.toString(),
				selected: false
			}]);


			const newRow = `
                <tr style="display: none;">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">${response.id}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">${response.manufacturer.name}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-start text-sm text-gray-800">${response.name}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-end text-gray-800">
                        <button type="button" id="${response.id}"  class="delete-model-btn inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-rose-600 hover:text-rose-700 focus:outline-hidden  disabled:opacity-50 disabled:pointer-events-none cursor-pointer">
                            <i class="fad fa-trash-alt"></i> Delete
                        </button>
                    </td>
                </tr>
            `;

			const noDataRow = $('#carModelsTable tbody tr td[colspan="4"]').closest('tr');
			if (noDataRow.length) {
				noDataRow.remove();
			}
			$('#carModelsTable tbody').append(newRow);
			$('#carModelsTable tbody tr:last').fadeIn(400);

		},
		error: function(xhr) {
			const response = xhr.responseJSON;
			let errorMessage = 'An unexpected error occurred';

			if (xhr.status === 422 && response.errors) {
				errorMessage = Object.values(response.errors).flat().join('<br>');
			} else if (response?.message) {
				errorMessage = response.message;
			}

			Swal.fire({
				icon: 'error',
				title: 'Error',
				html: errorMessage,
				confirmButtonColor: '#3085d6',
			});
		}
	});
});

 
/*-------------------------------------------
        DELETE CAR MODEL
---------------------------------------------*/
$(document).on('click', '.delete-model-btn', function() {
	const id = $(this).attr('id');
	const $button = $(this);

	Swal.fire({
		title: 'Are you sure?',
		text: 'You want to delete this model?',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Yes, delete it!'
	}).then((result) => {
		if (result.isConfirmed) {
			$.ajax({
				url: route('carmodel.delete', {
					id: id
				}),
				method: 'DELETE',
				dataType: 'JSON',
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				success: function(response) {
					if (response.success) {
						$button.closest('tr').children('td').fadeOut(400, function() {
							$button.closest('tr').remove();
						});
						const select = window.HSSelect.getInstance('#carmodel_select');
						select.removeOption(id);

						Swal.fire(
							'Deleted!',
							'Car Model has been deleted.',
							'success'
						);
					}
				},
				error: function(xhr) {
					Swal.fire(
						'Error!',
						'Error deleting model: ' + (xhr.responseJSON?.message || 'Unknown error'),
						'error'
					);
				}
			});
		}
	});
});


 
/*-------------------------------------------
         ADD CAR CATEGORY
---------------------------------------------*/
$('#addCarCategory').click(function() {
	const name = $('input[name="categoryname"]').val();
	if (name) {
		$.ajax({
			url: route('carcategory.store'),
			method: 'POST',
			data: {
				name: name
			},
			dataType: 'JSON',
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			success: function(response) {
				$('input[name="categoryname"]').val('');
				if (response && response.id && response.name) {
					const newRow = `
                        <tr style="display: none;">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">${response.id}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">${response.name}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium">
                                <button type="button" id="${response.id}" class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-rose-600 hover:text-rose-700 focus:outline-hidden  disabled:opacity-50 disabled:pointer-events-none cursor-pointer delete-category-btn"><i class="fad fa-trash-alt"></i> Delete</button>
                            </td>
                        </tr>
                    `;
					$('#carCategoryTable tbody').append(newRow);
					const noDataRow = $('#carCategoryTable tbody tr td[colspan="3"]').closest('tr');
					if (noDataRow.length) {
						noDataRow.remove();
					}
					$('#carCategoryTable tbody tr:last').fadeIn(400);

					const select = window.HSSelect.getInstance('#category_select');
					select.addOption([{
						title: response.name,
						val: response.id.toString(),
						selected: false
					}]);

				}
			},
			error: function(xhr) {
				const errors = xhr.responseJSON.errors;
				if (errors && errors.name) {
					alert('Error: ' + errors.name[0]);
					console.log(errors.name[0]);
				}
			}
		});
	} else {
		alert('Please enter a category name');
	}
});


/*-------------------------------------------
         DELETE CAR CATEGORY
---------------------------------------------*/
$(document).on('click', '.delete-category-btn', function() {
	const id = $(this).attr('id');
	const $button = $(this);

	Swal.fire({
		title: 'Are you sure?',
		text: 'You want to delete this Category?',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Yes, delete it!'
	}).then((result) => {
		if (result.isConfirmed) {
			$.ajax({
				url: route('carcategory.delete', {
					id: id
				}),
				method: 'DELETE',
				dataType: 'JSON',
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				success: function(response) {
					if (response.success) {
						$button.closest('tr').children('td').fadeOut(400, function() {
							$button.closest('tr').remove();
						});
						const select = window.HSSelect.getInstance('#category_select');
						select.removeOption(id);

						Swal.fire(
							'Deleted!',
							'Category has been deleted.',
							'success'
						);
					}
				},
				error: function(xhr) {
					Swal.fire(
						'Error!',
						'Error deleting category: ' + (xhr.responseJSON?.message || 'Unknown error'),
						'error'
					);
				}
			});
		}
	});
});


/*-------------------------------------------
        VIEW VEHICLE DATATABLE
---------------------------------------------*/
if(document.getElementById('vehiclenamelist-datatable')) {
    const  vehicleNamesDataTable  = new HSDataTable('#vehiclenamelist-datatable', {
		processing: true,
		serverSide: true,
		ajax: {
			url: route("vehiclenames.data"),
			method: 'POST',
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
		},
		"language": {
			"zeroRecords": getNoRecordsTemplate,
			"emptyTable" : getNoRecordsTemplate
		},
		columns: [ 
			{ 
				data: 'name',
				name: 'vehicle.name',  
				orderable: true,
			}, 
			{ 
				data: 'manufacturer_name',
				name: 'car_manufacturer.name', 
				orderable: true
			},   
			{ 
				data: 'model_name',
				name: 'car_model.name',
				orderable: true
			}, 
			{ 
				data: 'fuel_type',
				name: 'vehicle.fuel_type',
				orderable: true
			},  
			{ 
				data: 'transmission',
				name: 'vehicle.transmission',
				orderable: true
			},  
			{ 
				data: 'seats',
				name: 'vehicle.seats',
				orderable: true
			},
			 
			{ 
				data: 'action',
				name: 'action',
				className: 'text-end pr-2',
				orderable: false,
				searchable: false
			}
		],
		order: [[1, 'asc']],
		columnDefs: [
			{ 
				className: "border-gray-200 whitespace-nowrap py-3 ps-3 border-r dark:border-neutral-700 text-sm", 
				targets: "_all" 
			}
		]
	});

    $(document).on('click', '.delete-vehicle-btn', function() {
	const id = $(this).attr('id');
	const $button = $(this);

	Swal.fire({
		title: 'Are you sure?',
		text: 'You want to delete this Vehicle?',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Yes, delete it!'
	}).then((result) => {
		if (result.isConfirmed) {
			$.ajax({
				url: route('vehicle.delete', {
					id: id
				}),
				method: 'DELETE',
				dataType: 'JSON',
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				success: function(response) {
					if (response.success) {
						vehicleNamesDataTable.dataTable.ajax.reload();  
						Swal.fire(
							'Deleted!',
							'Vehicle has been deleted.',
							'success'
						);
					}
				},
				error: function(xhr) {
					Swal.fire(
						'Error!',
						'Error deleting vehicle: ' + (xhr.responseJSON?.message || 'Unknown error'),
						'error'
					);
				}
			});
		}
	});
});

}

if(document.getElementById('registration_date')){
const registrationDate = new Calendar('#registration_date', {  
	    selectedTheme: 'light',
		inputMode: true,
          positionToInput: 'auto',
		type: "default",  
		input: true,

		onClickDate(self) {
			updateInputValue(self, '#registration_date');
			self.hide(); 
		},

		onChangeTime(self) {
			updateInputValue(self, '#registration_date'); 
		}
});
registrationDate.init();

function updateInputValue(calendarInstance, inputID) {
	  const selectedDate = calendarInstance.context.selectedDates[0];  
		$(inputID).val(selectedDate);
	}
 
  $('#assignVehicleForm').parsley();

	$('#assignVehicleForm').on('submit', function(e) {
		e.preventDefault();
 
	
		if ($(this).parsley().isValid()) {
			const formData = new FormData(this);
	  
			$.ajax({
				url: route('vehicle.assgin'),
				type: 'POST',
				data: formData,
				contentType: false,
				processData: false,
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				beforeSend:function()
				{
				  $('#save').html('<svg class="inline-block mr-2" width="20" height="20" stroke="#fff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg>  Processing...').prop('disabled', true);
					 
				},
				success: function(response) {
					Swal.fire({
						title: 'Success!',
						text: response.message || 'Vehicle Assigned Successfully',
						icon: 'success',
						confirmButtonColor: '#3085d6'
					})
 
					['#variant_id', '#location_id', '#vehicle_type', '#vehicle_party', '#gps', '#status']
					.forEach(id => window.HSSelect.getInstance(id).setValue(''));
					$('#assignVehicleForm')[0].reset();
				    $('#assignVehicleForm').parsley().reset(); 
					$('#save').html('Assign Vehicle').prop('disabled', false);

				},
				error: function(xhr) {
					$('#save').html('Assign Vehicle').prop('disabled', false);
					let errorMessage = 'Something went wrong! Please try again.'; 
					if (xhr.responseJSON && xhr.responseJSON.errors) {
						const errors = xhr.responseJSON.errors;
						errorMessage = Object.values(errors).flat().join('<br>');
					} else if (xhr.responseJSON && xhr.responseJSON.message) {
						errorMessage = xhr.responseJSON.message;
					}
					
	
					Swal.fire({
						title: 'Error!',
						html: errorMessage,
						icon: 'error',
						confirmButtonColor: '#3085d6'
					});
				}
			});
		}
	});





$('#addColor').click(function() {
	const name = $('input[name="colorname"]').val();
	if (name) {
		$.ajax({
			url: route('color.store'),
			method: 'POST',
			data: {
				name: name
			},
			dataType: 'JSON',
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			success: function(response) {
				$('input[name="colorname"]').val('');
				if (response && response.id && response.name) {
					const newRow = `
                            <tr style="display: none;">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">${response.id}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">${response.name}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium">
                                    <button type="button" id="${response.id}" class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-rose-600 hover:text-rose-700 focus:outline-hidden  disabled:opacity-50 disabled:pointer-events-none cursor-pointer delete-color-btn"><i class="fad fa-trash-alt"></i> Delete</button>
                                </td>
                            </tr>
                        `;
					$('#colorsTable tbody').append(newRow);
					const noDataRow = $('#colorsTable tbody tr td[colspan="3"]').closest('tr');
					if (noDataRow.length) {
						noDataRow.remove();
					}
					$('#colorsTable tbody tr:last').fadeIn(400);

					const select = window.HSSelect.getInstance('#color_select');
					select.addOption([{
						title: response.name,
						val: response.id.toString(),
						selected: false
					}]); 
				}
			},
			error: function(xhr) {
				const errors = xhr.responseJSON.errors;
				if (errors && errors.name) {
					alert('Error: ' + errors.name[0]);
					console.log(errors.name[0]);
				}
			}
		});
	} else {
		alert('Please enter a color name');
	}
});
$(document).on('click', '.delete-color-btn', function() {
	const id = $(this).attr('id');
	const $button = $(this);

	Swal.fire({
		title: 'Are you sure?',
		text: 'You want to delete this color?',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Yes, delete it!'
	}).then((result) => {
		if (result.isConfirmed) {
			$.ajax({
				url: route('color.delete', {
					id: id
				}),
				method: 'DELETE',
				dataType: 'JSON',
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				success: function(response) {
					if (response.success) {
						$button.closest('tr').children('td').fadeOut(400, function() {
							$button.closest('tr').remove();
						}); 
						  
						Swal.fire(
							'Deleted!',
							'Color has been deleted.',
							'success'
						);
					}
				},
				error: function(xhr) {
					Swal.fire(
						'Error!',
						'Error deleting color: ' + (xhr.responseJSON?.message || 'Unknown error'),
						'error'
					);
				}
			});
		}
	});
});

	

}


if(document.getElementById('vehicledetaillist-datatable')) {
    const  vehicledetaillist  = new HSDataTable('#vehicledetaillist-datatable', {
		processing: true,
		serverSide: true,
		ajax: {
			url: route("vehicledetails.data"),
			method: 'POST',
             data: function(d) {
                d.location_filter = $('#vehicle-location-filter').val();
                d.year_filter = $('#vehicle-modelyear-filter').val();
            },
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
		},
		"language": {
			"zeroRecords": getNoRecordsTemplate,
			"emptyTable" : getNoRecordsTemplate
		},
		columns: [ 
			{ 
				data: 'name',
				name: 'vehicle.name',  
				orderable: true,
			}, 
            { 
				data: 'location_name',
				name: 'location_name',  
				orderable: true,
			}, 
			{ 
				data: 'number',
				name: 'vehicle_details.number', 
				orderable: true
			},   
			{ 
				data: 'model_year',
				name: 'vehicle_details.model_year',
				orderable: true
			}, 
			{ 
				data: 'status',
				name: 'vehicle_details.status',
				orderable: true
			},  
			 
			 
			{ 
				data: 'action',
				name: 'action',
				className: 'text-end pr-2',
				orderable: false,
				searchable: false
			}
		],
		order: [[1, 'asc']],
		columnDefs: [
			{ 
				className: "border-gray-200 whitespace-nowrap py-3 ps-3 border-r dark:border-neutral-700 text-sm", 
				targets: "_all" 
			}
		]
	});

 $('#vehicle-location-filter, #vehicle-modelyear-filter').change(function() {
        vehicledetaillist.dataTable.ajax.reload(); 
    });





    $(document).on('click', '.delete-singlevehicle-btn', function() {
	const id = $(this).attr('id');
	const $button = $(this);

	Swal.fire({
		title: 'Are you sure?',
		text: 'You want to delete this Vehicle?',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Yes, delete it!'
	}).then((result) => {
		if (result.isConfirmed) {
			$.ajax({
				url: route('singlevehicle.delete', {
					id: id
				}),
				method: 'DELETE',
				dataType: 'JSON',
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				success: function(response) {
					if (response.success) {
						vehicledetaillist.dataTable.ajax.reload();  
						Swal.fire(
							'Deleted!',
							'Vehicle has been deleted.',
							'success'
						);
					}
				},
				error: function(xhr) {
					Swal.fire(
						'Error!',
						'Error deleting vehicle: ' + (xhr.responseJSON?.message || 'Unknown error'),
						'error'
					);
				}
			});
		}
	});
});

}

  $('#editAssignedVehicleForm').parsley();

	$('#editAssignedVehicleForm').on('submit', function(e) {
		e.preventDefault();
 
	
		if ($(this).parsley().isValid()) {
			const formData = new FormData(this);
	  
			$.ajax({
				url: route('singlevehicle.edit'),
				type: 'POST',
				data: formData,
				contentType: false,
				processData: false,
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				beforeSend:function()
				{
				  $('#save').html('<svg class="inline-block mr-2" width="20" height="20" stroke="#fff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg>  Processing...').prop('disabled', true);
					 
				},
				success: function(response) {
					Swal.fire({
						title: 'Success!',
						text: response.message || 'Vehicle Updated Successfully',
						icon: 'success',
						confirmButtonColor: '#3085d6'
					})
  
					$('#save').html('Assign Vehicle').prop('disabled', false);

				},
				error: function(xhr) {
					$('#save').html('Assign Vehicle').prop('disabled', false);
					let errorMessage = 'Something went wrong! Please try again.'; 
					if (xhr.responseJSON && xhr.responseJSON.errors) {
						const errors = xhr.responseJSON.errors;
						errorMessage = Object.values(errors).flat().join('<br>');
					} else if (xhr.responseJSON && xhr.responseJSON.message) {
						errorMessage = xhr.responseJSON.message;
					}
					
	
					Swal.fire({
						title: 'Error!',
						html: errorMessage,
						icon: 'error',
						confirmButtonColor: '#3085d6'
					});
				}
			});
		}
	});



/*-------------------------------------------
         VARIANTS DATATABLE
---------------------------------------------*/

if(document.getElementById("variants-datatable")){


const variantsDataTable = new HSDataTable('#variants-datatable', {
    processing: true,
    serverSide: true,
    ajax: {
        url: route("variants.data"),
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    },
    language: {
        zeroRecords: getNoRecordsTemplate,
        emptyTable: getNoRecordsTemplate
    },
	 
	 pagingOptions: {
    pageBtnClasses: "min-w-10 flex justify-center items-center text-gray-800 hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100 py-2.5 text-sm rounded-full disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:focus:bg-neutral-700 dark:hover:bg-neutral-700"
  },
    columns: [
        
        {
            data: 'name',
            name: 'vehicle.name',
            orderable: true
        },
		{
            data: 'variant_name',
            name: 'variants.name',
            orderable: true
        },
        {
            data: 'weekday_hourly_rate',
            name: 'variants.weekday_hourly_rate',
            orderable: true
        },
        {
            data: 'action',
            name: 'action',
            className: 'text-end pr-2',
            orderable: false,
            searchable: false
        }
    ],
    order: [[0, 'asc']],
    columnDefs: [
        {
            className: "border-gray-200 whitespace-nowrap py-3 ps-3 border-r dark:border-neutral-700 text-sm",
            targets: "_all"
        }
    ],
	 
});


/*-------------------------------------------
  CALCULATE RATE PER HOURS FROM RATE PER DAY
---------------------------------------------*/

$('input[name="rateperday"]').on('input', function () {
    let ratePerDay = parseFloat($(this).val());

    if (!isNaN(ratePerDay)) {
      let hourlyRate = ratePerDay / 24;
      $('input[name="hourlyrate"]').val(hourlyRate.toFixed(2));  
    } else {
      $('input[name="hourlyrate"]').val('');
    }
  });

/*-------------------------------------------
         ADD NEW CAR VARINAT
---------------------------------------------*/
  $('#addNewVariant').parsley();
  $('#addNewVariant').submit(function(e) {
       e.preventDefault();
       e.stopPropagation();
		$.ajax({
			url: route('variants.store'),
			method: 'POST',
			data: $(this).serialize(),
			dataType: 'JSON',
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			beforeSend:function()
			{
			  $('#save').html('<svg class="inline-block mr-2" width="20" height="20" stroke="#fff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg>  Processing...').prop('disabled', true);
				 
			},
			success: function(response) { 
				if (response.success) { 

					Swal.fire({
						title: 'Success!',
						text:   'Variant Added Successfully',
						icon: 'success',
						confirmButtonColor: '#3085d6'
					})

					window.HSSelect.getInstance('#vehicle_id').setValue('');
					$('#addNewVariant')[0].reset();
					$('#addNewVariant').parsley().reset(); 
					$('#save').html('Assign Vehicle').prop('disabled', false);

					variantsDataTable.dataTable.ajax.reload();  
				    HSOverlay.close('#variant-modal');
			  }
			},
			error: function(xhr) {
				const errors = xhr.responseJSON.errors;
				if (errors && errors.name) {
					alert('Error: ' + errors.name[0]);
					console.log(errors.name[0]);
				}
			}
		});
	 
});








$(document).on('click', '.edit-variant-btn', function() {
    let id = $(this).attr('id');   
    $.ajax({
        url: route('fetch.single.variant'),
		data:{id:id},
        type: 'GET',
        dataType: 'json',
        success: function(response) { 
			 console.log(response)
              $('#edit_variant_id').val(response.variant['id']); 
              $('input[name="variant"]').val(response.variant['name']); 
			  $('input[name="overrateperday"]').val(response.variant['over_rate']); 
			  $('input[name="rateperday"]').val(response.variant['rate_per_day']); 
              $('input[name="hourlyrate"]').val(response.variant['weekday_hourly_rate']);   
           
            
			window.HSSelect.getInstance('#vehicle_id_edit').setValue(response.variant['vehicle_id'].toString()); 
            HSOverlay.open('#edit-variant-modal');
        },
        error: function(xhr) {
            console.error(xhr); 
        }
    });
});

$('#editVariantForm').parsley();
$('#editVariantForm').on('submit', function(e) {
    e.preventDefault(); 
    
    $.ajax({
        url: route('edit.variant'),
        type: 'POST',
        data: $(this).serialize(),
		headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }, 
		beforeSend:function(){
           $('button[form="editVariantForm"]').html('<svg class="inline-block mr-2" width="20" height="20" stroke="#fff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg>  Processing...')
           .prop('disabled', true);
		},
        success: function(response) {
            if(response.success)
			{
			variantsDataTable.dataTable.ajax.reload(); 
            Swal.fire('Succes', 'Variant Data Updated!', 'success');
            HSOverlay.close('#edit-variant-modal'); 
			}

			$('button[form="editVariantForm"]').html('Save').prop('disabled', false);
        },
        error: function(xhr) {
            console.error(xhr); 
        }
    });
});



$(document).on('click', '.delete-variant-btn', function() {
	const id = $(this).attr('id');
	 

	Swal.fire({
		title: 'Alert',
		text: 'You want to this Variant?',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Yes, delete it!'
	}).then((result) => {
		if (result.isConfirmed) {
			$.ajax({
				url: route('delete.variant', {
					id: id
				}),
				method: 'DELETE',
				dataType: 'JSON',
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				success: function(response) {
				 
					if (response.success) {
						variantsDataTable.dataTable.ajax.reload(); 
						Swal.fire(
							'Deleted!',
							'Variant has been deleted.',
							'success'
						);
						  
					}
				},
				error: function(xhr) {
					Swal.fire(
						'Error!',
						'Error deleting: ' + (xhr.responseJSON?.message || 'Unknown error'),
						'error'
					);
				}
			});
		}
	});
}); 
 


}

/*-------------------------------------------
         LOCATIONS DATATABLE
---------------------------------------------*/
if(document.getElementById('locations-datatable')) {
    const  vendorsDataTable  = new HSDataTable('#locations-datatable', {
        processing: true,
        serverSide: true,
        ajax: {
            url: route("location.data"), 
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        },
        "language": {
            "zeroRecords": getNoRecordsTemplate,
			"emptyTable" : getNoRecordsTemplate
        },
        columns: [ 
            
            { 
                data: 'id',
                name: 'id',  
                orderable: true,
                render: function(data, type, row) {
                    return data;  
                }
            }, 
            { 
                data: 'name',
                name: 'name', 
                orderable: true
            },  
            { 
                data: 'status_badge',
                name: 'status',
                orderable: true
            }, 
            { 
                data: 'action',
                name: 'action',
                className: 'text-end pr-2',
                orderable: false,
                searchable: false
            }
        ],
        order: [[1, 'asc']],
        columnDefs: [
           
            { 
                className: "border-gray-200 whitespace-nowrap py-3 ps-3 border-r dark:border-neutral-700 text-sm", 
                targets: "_all" 
            }
        ]
    });

/*-------------------------------------------
         ADD CAR CATEGORY
---------------------------------------------*/
 
$(document).on('click','.assign-location',function(e){
	e.preventDefault();
	e.stopPropagation();
	const id = $(this).attr('id');
	const name = $('input[name="locationid"]').val(id); 
	
	$.ajax({
		url: route('pickdrop.data'),
		method: 'POST',
		data: {
			location_id: id,
			_token: $('meta[name="csrf-token"]').attr('content')  
		},
		success: function(response) {
			if (response.success && response.locations && response.locations.length > 0) {
				const tbody = $('#pickdropTable tbody');
				tbody.empty();
				
				response.locations.forEach(location => {
					const newRow = `
						<tr style="display: none;">
							<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">${location.id}</td>
							<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">${location.name}</td>
							<td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium">
								<button type="button" id="${location.id}" 
										class="delete-pickdrop inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-rose-600 hover:text-rose-700 focus:outline-hidden  disabled:opacity-50 disabled:pointer-events-none cursor-pointer ">
									<i class="fad fa-trash-alt"></i> Delete
								</button>
							</td>
						</tr>
					`;
					tbody.append(newRow);
				});
	
			 
				const noDataRow = $('#pickdropTable tbody tr td[colspan="3"]').closest('tr');
				noDataRow.length && noDataRow.remove();
				
			 
				$('#pickdropTable tbody tr').fadeIn(400);
			} else {
				$('#pickdropTable tbody').html(`
					<tr>
						<td colspan="3" class="text-center py-4 text-gray-500">
							No locations found
						</td>
					</tr>
				`);
			}
		},
		error: function(xhr) {
			console.error('Error:', xhr.responseText);
		}
	});
 
	HSOverlay.open('#pickdroplocation-modal');
})

/*-------------------------------------------
         ADD NEW LOCATION
---------------------------------------------*/
$('#addNewLocation').click(function() {
	const name = $('input[name="locationname"]').val(); 
	if (name) {
		$.ajax({
			url: route('location.store'),
			method: 'POST',
			data: {name: name},
			dataType: 'JSON',
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			success: function(response) {
				$('input[name="locationname"]').val('');
				if (response.success) { 
				vendorsDataTable.dataTable.ajax.reload();  
				HSOverlay.close('#location-modal');
			  }
			},
			error: function(xhr) {
				const errors = xhr.responseJSON.errors;
				if (errors && errors.name) {
					alert('Error: ' + errors.name[0]);
					console.log(errors.name[0]);
				}
			}
		});
	} else {
		alert('Please Enter a Location Name');
	}
});


/*-------------------------------------------
         ADD PICK DROP LOCATION
---------------------------------------------*/

$('#addpickdroplocation').click(function() {
	const name = $('input[name="pickdroplocationname"]').val();
	const id = $('input[name="locationid"]').val();  
	if (name) {
		$.ajax({
			url: route('pickdroplocation.store'),
			method: 'POST',
			data: {
				name: name,
				location_id: id
			},
			dataType: 'JSON',
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			success: function(response) {
				$('input[name="pickdroplocationname"]').val('');
				if (response && response.id && response.name) {
					const newRow = `
                        <tr style="display: none;">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">${response.id}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">${response.name}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium">
                                <button type="button" id="${response.id}" class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-rose-600 hover:text-rose-700 focus:outline-hidden  disabled:opacity-50 disabled:pointer-events-none cursor-pointer delete-pickdrop"><i class="fad fa-trash-alt"></i> Delete</button>
                            </td>
                        </tr>
                    `;
					$('#pickdropTable tbody').append(newRow);
					const noDataRow = $('#pickdropTable tbody tr td[colspan="3"]').closest('tr');
					if (noDataRow.length) {
						noDataRow.remove();
					}
					$('#pickdropTable tbody tr:last').fadeIn(400);
 

				}
			},
			error: function(xhr) {
				const errors = xhr.responseJSON.errors;
				if (errors && errors.name) {
					alert('Error: ' + errors.name[0]);
					console.log(errors.name[0]);
				}
			}
		});
	} else {
		alert('Please Enter a Location Name');
	}
});

/*-------------------------------------------
         DELETE LOCATION
---------------------------------------------*/

$(document).on('click', '.delete-location', function() {
	const id = $(this).attr('id');
	const $button = $(this);

	Swal.fire({
		title: 'Are you sure?',
		text: 'You want to this Location?',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Yes, delete it!'
	}).then((result) => {
		if (result.isConfirmed) {
			$.ajax({
				url: route('location.delete', {
					id: id
				}),
				method: 'DELETE',
				dataType: 'JSON',
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				success: function(response) {
					if (response.success) {
						$button.closest('tr').children('td').fadeOut(400, function() {
							$button.closest('tr').remove();
						}); 
						Swal.fire(
							'Deleted!',
							'Location has been deleted.',
							'success'
						);
					}
				},
				error: function(xhr) {
					Swal.fire(
						'Error!',
						'Error deleting location: ' + (xhr.responseJSON?.message || 'Unknown error'),
						'error'
					);
				}
			});
		}
	});
});


/*-------------------------------------------
         DELETE PICKDROP
---------------------------------------------*/

$(document).on('click', '.delete-pickdrop', function() {
	const id = $(this).attr('id');
	const $button = $(this);

	Swal.fire({
		title: 'Are you sure?',
		text: 'You want to this Pick-Drop Location?',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Yes, delete it!'
	}).then((result) => {
		if (result.isConfirmed) {
			$.ajax({
				url: route('pickdrop.delete', {
					id: id
				}),
				method: 'DELETE',
				dataType: 'JSON',
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				success: function(response) {
					if (response.success) {
						$button.closest('tr').children('td').fadeOut(400, function() {
							$button.closest('tr').remove();
						}); 
						Swal.fire(
							'Deleted!',
							'Pick Drop Location has been deleted.',
							'success'
						);
						if ($('#pickdropTable tbody tr').length === 0) {
							$('#pickdropTable tbody').html(`
								<tr>
									<td colspan="3" class="text-center px-6 py-4 whitespace-nowrap text-sm text-gray-800">
										No Locations Found!
									</td>
								</tr>
							`);
						}
					 
					}
				},
				error: function(xhr) {
					Swal.fire(
						'Error!',
						'Error deleting location: ' + (xhr.responseJSON?.message || 'Unknown error'),
						'error'
					);
				}
			});
		}
	});
}); 




/*-------------------------------------------
         ASSIGN DESTINATION
---------------------------------------------*/
 
$(document).on('click','.assign-destination',function(e){
	e.preventDefault();
	e.stopPropagation();
	const id = $(this).attr('id');
	const name = $('input[name="locationidForDestination"]').val(id); 
	
	$.ajax({
		url: route('destination.data'),
		method: 'POST',
		data: {
			location_id: id,
			_token: $('meta[name="csrf-token"]').attr('content')  
		},
		success: function(response) {
			if (response.success && response.locations && response.locations.length > 0) {
				const tbody = $('#destinationTable tbody');
				tbody.empty();
				
				response.locations.forEach(location => {
					const newRow = `
						<tr style="display: none;">
							<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">${location.id}</td>
							<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">${location.name}</td>
							<td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium">
								<button type="button" id="${location.id}" 
										class="delete-destination inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-rose-600 hover:text-rose-700 focus:outline-hidden  disabled:opacity-50 disabled:pointer-events-none cursor-pointer ">
									<i class="fad fa-trash-alt"></i> Delete
								</button>
							</td>
						</tr>
					`;
					tbody.append(newRow);
				});
	
			 
				const noDataRow = $('#destinationTable tbody tr td[colspan="3"]').closest('tr');
				noDataRow.length && noDataRow.remove();
				
			 
				$('#destinationTable tbody tr').fadeIn(400);
			} else {
				$('#destinationTable tbody').html(`
					<tr>
						<td colspan="3" class="text-center py-4 text-gray-500">
							No locations found
						</td>
					</tr>
				`);
			}
		},
		error: function(xhr) {
			console.error('Error:', xhr.responseText);
		}
	});
 
	HSOverlay.open('#destination-modal');
})


/*-------------------------------------------
         ADD DESINATION
---------------------------------------------*/

$('#adddestination').click(function() {
	const name = $('input[name="destinationname"]').val();
	const id = $('input[name="locationidForDestination"]').val();  
	if (name) {
		$.ajax({
			url: route('destination.store'),
			method: 'POST',
			data: {
				name: name,
				location_id: id
			},
			dataType: 'JSON',
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			success: function(response) {
				$('input[name="pickdroplocationname"]').val('');
				if (response && response.id && response.name) {
					const newRow = `
                        <tr style="display: none;">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">${response.id}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">${response.name}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium">
                                <button type="button" id="${response.id}" class="inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent text-rose-600 hover:text-rose-700 focus:outline-hidden  disabled:opacity-50 disabled:pointer-events-none cursor-pointer delete-destination"><i class="fad fa-trash-alt"></i> Delete</button>
                            </td>
                        </tr>
                    `;
					$('#destinationTable tbody').append(newRow);
					const noDataRow = $('#destinationTable tbody tr td[colspan="3"]').closest('tr');
					if (noDataRow.length) {
						noDataRow.remove();
					}
					$('#destinationTable tbody tr:last').fadeIn(400);
 

				}
			},
			error: function(xhr) {
				const errors = xhr.responseJSON.errors;
				if (errors && errors.name) {
					alert('Error: ' + errors.name[0]);
					console.log(errors.name[0]);
				}
			}
		});
	} else {
		alert('Please Enter a Destination');
	}
});



/*-------------------------------------------
         DELETE DESTINATION
---------------------------------------------*/

$(document).on('click', '.delete-destination', function() {
	const id = $(this).attr('id');
	const $button = $(this);

	Swal.fire({
		title: 'Are you sure?',
		text: 'You want to this Destination?',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Yes, delete it!'
	}).then((result) => {
		if (result.isConfirmed) {
			$.ajax({
				url: route('destination.delete', {
					id: id
				}),
				method: 'DELETE',
				dataType: 'JSON',
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				success: function(response) {
					if (response.success) {
						$button.closest('tr').children('td').fadeOut(400, function() {
							$button.closest('tr').remove();
						}); 
						Swal.fire(
							'Deleted!',
							'Destination has been deleted.',
							'success'
						);
						if ($('#pickdropTable tbody tr').length === 0) {
							$('#pickdropTable tbody').html(`
								<tr>
									<td colspan="3" class="text-center px-6 py-4 whitespace-nowrap text-sm text-gray-800">
										No Destinations Found!
									</td>
								</tr>
							`);
						}
					 
					}
				},
				error: function(xhr) {
					Swal.fire(
						'Error!',
						'Error deleting destination: ' + (xhr.responseJSON?.message || 'Unknown error'),
						'error'
					);
				}
			});
		}
	});
}); 
 

}


/*-------------------------------------------
         MANAGE BOOKINGS
---------------------------------------------*/

// if(document.getElementById('booking-daterange')){
// 	const bookingRange = new Calendar('#booking-daterange', {  
// 		    selectedTheme: 'light',
// 		    positionToInput: 'right',
// 			inputMode: true,
// 			input: true,
// 			type: "multiple",    
//             displayDatesOutside: false,
//             disableDatesPast: true,
// 			enableEdgeDatesOnly: true,
// 			selectionDatesMode: 'multiple-ranged', 
	
// 			onClickDate(self) {
// 				updateInputValue(self, '#booking-daterange'); 
// 			},
	
// 			onChangeTime(self) {
// 				updateInputValue(self, '#booking-daterange'); 
// 			}
// 	});
// 	bookingRange.init();
// 	function updateInputValue(calendarInstance, inputID) {
// 		const selectedDate = calendarInstance.context.selectedDates[0];  
// 		  $(inputID).val(selectedDate);
// 	  }
// }
 
$('#export-bookings').click(function(){
     
    $.ajax({
    url: route('admin.export.bookings'),
    type: 'GET',
    dataType: 'JSON',
    context:this,
    beforeSend:function(){
      $(this).html('<svg class="inline-block mr-2" width="20" height="20" stroke="#fff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg>  Exporting...').prop('disabled',true);
    },
    success: function(response) {  
        var a = document.createElement('a');
        a.href = response.download_url;
        a.download = response.download_url.split('/').pop();
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a); 

        $(this).html('<i class="fa-regular fa-file-spreadsheet mr-0.5"></i> Export').prop('disabled',false);
    },
    error: function(xhr) {
        console.error('Error:', xhr.responseText);
    }
});
})
/*-------------------------------------------
    ADMIN NOTIFICATIONS WEBSOCKET             
--------------------------------------------- */ 
const audio = new Audio('/sounds/notification.wav');
 const $badge = $('#countBadge');
function addNotification(type, event) {
    const types = {
        'vehicle.booked': {
            icon: 'calendar-days',
            color: 'green',
            title: `New Car Booked By <span class="font-semibold">${event.username}</span>`,
            content: `Booking ID - ${event.booking_pnr}`
        },
        'booking.cancelled': {
            icon: 'calendar-xmark',
            color: 'red',
            title: `Booking Cancelled By <span class="font-semibold">${event.username}</span>`,
            content: `Booking ID - <span class="font-semibold">${event.booking_pnr}</span>`
        },
        'payment.captured': {
            icon: 'credit-card',
            color: 'blue',
            title: `<i class="fa-regular fa-indian-rupee-sign"></i> <span class="font-semibold inline-block mr-0.5">${event.amount}</span> Received From <span class="font-semibold">${event.username}</span>`,
            content: `Booking ID - <span class="font-semibold">${event.booking_pnr}</span>`
        },
        'refund.processed': {
            icon: 'circle-check',
            color: 'violet',
            title: `Refund Successfully Processed To <span class="font-semibold">${event.username}</span>`,
            content: `Booking ID - <span class="font-semibold">${event.booking_pnr}</span>`
        },
        'userdoc.uploaded': {
            icon: 'file-zipper',
            color: 'amber',
            title: `Documents Uploaded By <span class="font-semibold">${event.username}</span>`,
            content: `Email - <span class="font-semibold">${event.email}</span>`
        }
    };

    const config = types[type];
    
    audio.play().catch(error => console.log('Audio play failed:', error));
    $badge.removeClass('hidden').addClass('inline-flex');
    $badge.text((i, text) => (parseInt(text) || 0) + 1);
    
    $('#notificationPanel').prepend(`
        <div class="notification-item flex gap-x-3 p-4 hover:bg-gray-50 dark:hover:bg-neutral-700">
            <div class="shrink-0">
                <span class="inline-flex items-center justify-center size-10 rounded-full bg-${config.color}-50 text-${config.color}-600 dark:bg-${config.color}-500 dark:text-${config.color}-100">
                   <i class="fa-light fa-${config.icon} fa-lg"></i>
                </span>
            </div>
            <div class="grow">
                <p class="text-sm text-gray-800 dark:text-neutral-200">
                    ${config.title}
                </p>
                <p class="text-xs text-gray-500 dark:text-neutral-400 my-1.5">
                    ${config.content}
                </p>
                <p class="text-[10px] text-gray-500 dark:text-neutral-400 mt-1">
                    <span class="text-${config.color}-500 font-semibold">${event.timestamp || event.booked_at}</span>
                </p>
            </div>
            <div class="shrink-0 self-start">
                <span class="size-2 bg-${config.color}-500 rounded-full"></span>
            </div>
        </div>
    `);
}

 
window.Echo.private('admin-channel')
    .listen('.vehicle.booked', (event) => addNotification('vehicle.booked', event))
    .listen('.booking.cancelled', (event) => addNotification('booking.cancelled', event))
    .listen('.payment.captured', (event) => addNotification('payment.captured', event))
    .listen('.refund.processed', (event) => addNotification('refund.processed', event))
    .listen('.userdoc.uploaded', (event) => addNotification('userdoc.uploaded', event));
$(document).on('click', '.hs-dropdown-menu', function (e) {
  e.stopPropagation();
});
 
if(document.getElementById('notification-dropdown')) {
 
const notificationDropdown = HSDropdown.getInstance('#notification-dropdown',true);
notificationDropdown.element.on('open', () => {
 
  $.ajax({
            url:  route('admin.notifications.mark-all-read'),
            type: 'POST',
             headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) { 
                if (response.success) {  
                    $('#countBadge').removeClass('inline-flex').addClass('hidden'); 
                    $('#countBadge').text('0');
                }
            },
            error: function(xhr) {
                console.error('Error marking notifications as read:', xhr.responseText);
            }
        });
 });
}
 
/*-------------------------------------------
    VIEW BOOKINGS              
--------------------------------------------- */
if(document.getElementById('adminBookings')) {
    const  liveBookingsDataTable   = new HSDataTable('#live_bookings', {
        processing: true,
        serverSide: true,
		
        ajax: {
            url: route("live-bookings.data"),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: function(d) {
            d.location = $('#booking-location-filter').val();
            d.payment  = $('#booking-payment-filter').val();
            d.mode     = $('#booking-mode-filter').val();
           }
        },
        "language": {
            "zeroRecords": getNoRecordsTemplate,
			"emptyTable" : getNoRecordsTemplate
        },
        columns: [
            { 
                data: 'booking_pnr',
                name: 'booking_pnr',
                orderable: true,
                render: function(data, type, row) {
                    return `<span class="font-medium">${data}</span>`;
                }
            },
            { 
                data: 'car_make',
                name: 'car_make',
                orderable: true
            },
            { 
                data: 'user',
                name: 'user',
                orderable: true, 
            },
            { 
                data: 'phone',
                name: 'phone',
                orderable: true
            },
            { 
                data: 'booking_datetime',
                name: 'booking_datetime',
                orderable: true
            },
            { 
                data: 'status_badge',
                name: 'status',
                orderable: false,
				searchable: false
            },
            { 
                data: 'action',
                name: 'action',
                className: 'text-end pr-2',
                orderable: false,
                searchable: false
            }
        ],
        order: [[4, 'desc']],
        columnDefs: [
            { targets: [5, 6], orderable: false },
            { 
                className: "border-gray-200 whitespace-nowrap py-3 ps-3 border-r dark:border-neutral-700 text-sm", 
                targets: "_all" 
            }
        ]
    });

/*-------------------------------------------
         DROP CAR OF LIVE BOOKING
---------------------------------------------*/
$(document).on('click','.car-drop',function(){
	let id = $(this).data('cardrop-id');

	$.ajax({
		url: route('booking.cardrop'), 
		data :{ id: id },
		method: 'POST',
		dataType: 'JSON',
		context:this,
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		beforeSend: function(){
			$(this).html('<div class="animate-spin inline-block size-2.5 mr-1 border-1 border-current border-t-transparent text-white-600 rounded-full" role="status" aria-label="loading"></div> Dropping').prop('disabled', true).addClass('opacity-70');
		},
		success: function(response) {
			if (response.success) {
				 
				Swal.fire(
					'Dropped',
					'Car Dropped Succesfully',
					'success'
				); 
				$(this).html(' <i class="fa-solid fa-timer mr-1"></i> Dropped');
				liveBookingsDataTable.dataTable.ajax.reload(); 
			 
			}
			else
			{
				$(this).html(' <i class="fa-solid fa-timer mr-1"></i> Drop').prop('disabled', false);
			}
		}, 
		error: function(xhr) {
			Swal.fire(
				'Error!',
				'Error deleting destination: ' + (xhr.responseJSON?.message || 'Unknown error'),
				'error'
			);
		}
	});
 
})
/*-------------------------------------------
         END TRIP
---------------------------------------------*/
$(document).on('click','.endtrip',function(){
	 HSOverlay.open('#endtripModal');
	 $('#bookingPNR').text($(this).data('booking-pnr'));
	 $("#id").val($(this).data('endtrip-id')); 

const endtripDate = new Calendar('#ending_datetime', {  
	selectedTheme: 'light',
    positionToInput: 'auto',
	selectionTimeMode: 12,
	inputMode: true,  
	type: "default",  
	input: true, 
	onClickDate(self) {
		updateInputValue(self, '#ending_datetime');
		self.hide(); 
	},

	onChangeTime(self) {
		updateInputValue(self, '#ending_datetime'); 
	}
});
endtripDate.init();


	 
})



function updateInputValue(calendarInstance, inputID) {
	const selectedDate = calendarInstance.context.selectedDates[0];
	const timeString = calendarInstance.context.selectedTime;

	if (selectedDate && timeString) {
		const timeMoment = moment(timeString, 'hh:mm A');
		const combinedDateTime = moment(selectedDate)
			.set({
				hour: timeMoment.hours(),
				minute: timeMoment.minutes(),
				second: 0
			});

		$(inputID).val(combinedDateTime.format('DD-MM-YYYY hh:mm A'));
        $("#calculateExtendedPrice").prop("disabled", false);
	}
}


   $("#extendedTrip").change(function() {
            if (this.checked) {
                $("#extendedTripInputContainer").slideDown(300);
            } else {
                $("#extendedTripInputContainer").slideUp(300);
                $("#extendedTripPrice").val("").prop("disabled", true);
                $("#calculateExtendedPrice").prop("disabled", true);
            }
        });
        

        $("#calculateExtendedPrice").click(function() {
            if (!$("#ending_datetime").val()) {
                alert("Please select an ending datetime first");
                return;
            }

            const id = $('#id').val();
          
                 
                $.ajax({
		            url: route('booking.extendtrip.amount'), 
		            data: { 
                        id:id,
                        ending_datetime: $("#ending_datetime").val()
                    },
		            method: 'POST',
		            dataType: 'JSON',
		            context:this,
		            headers: {
			           'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		            },
		            beforeSend: function(){
		               $("#calculateExtendedPrice").html('<i class="fa-regular fa-sync-alt fa-lg"></i>').prop("disabled", false);
		            },
		            success: function(response) {
		            
			          if (response.success) {
			        	 $("#extendedTripPrice").val(response.amount);
			          } 

                      $("#calculateExtendedPrice").html('<i class="fa-duotone fa-calculator-simple fa-lg"></i>').prop("disabled", false);
			 
		            }, 
		            error: function(xhr) {
			          Swal.fire(
				       'Error!',
				       'Error : ' + (xhr.responseJSON?.message || 'Unknown error'),
				       'error'
			        );
		          }
	             }); 
           
        });
 
    



$('#endTripExtraCharges').parsley();
$('#endTripExtraCharges').submit(function(e){
	e.preventDefault();
	e.stopPropagation();

	$.ajax({
		url: route('booking.endtrip'), 
		data : $(this).serialize(),
		method: 'POST',
		dataType: 'JSON',
		context:this,
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		beforeSend: function(){
			$('#save').html('<div class="animate-spin inline-block size-2.5 mr-1 border-1 border-current border-t-transparent text-white-600 rounded-full" role="status" aria-label="loading"></div> Processing').prop('disabled', true).addClass('opacity-70');
		},
		success: function(response) {
			HSOverlay.close('#endtripModal');
			$('#endTripExtraCharges')[0].reset();
			if (response.success) {
				 
				Swal.fire(
					'Trip Ended',
					'Trip Ended Succesfully',
					'success'
				);  
				liveBookingsDataTable.dataTable.ajax.reload(); 
				completedBookingsDataTable.dataTable.ajax.reload(); 
			}
			 
			$('#save').html('<i class="fas fa-hourglass-half mr-1"></i> End').prop('disabled', false).removeClass('opacity-70');
			 
		}, 
		error: function(xhr) {
			Swal.fire(
				'Error!',
				'Error : ' + (xhr.responseJSON?.message || 'Unknown error'),
				'error'
			);
		}
	});

});





/*-------------------------------------------
        UPCOMING BOOKINGS
---------------------------------------------*/
 
    const  upcomingBookingsDataTable  = new HSDataTable('#upcoming_bookings', {
        processing: true,
        serverSide: true,
        ajax: {
            url: route("upcoming-bookings.data"),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: function(d) {
            d.location = $('#booking-location-filter').val();
            d.payment  = $('#booking-payment-filter').val();
            d.mode     = $('#booking-mode-filter').val();
           }
        },
        "language": {
            "zeroRecords": getNoRecordsTemplate,
			"emptyTable" : getNoRecordsTemplate

        },
        columns: [
            { 
                data: 'booking_pnr',
                name: 'booking_pnr',
                orderable: true,
                render: function(data, type, row) {
                    return `<span class="font-medium">${data}</span>`;
                }
            },
            { 
                data: 'car_make',
                name: 'car_make',
                orderable: true
            },
            { 
                data: 'user',
                name: 'user',
                orderable: true, 
            },
            { 
                data: 'phone',
                name: 'phone',
                orderable: true
            },
            { 
                data: 'starttrip',
                name: 'starttrip',
                orderable: true
            },
            { 
                data: 'status_badge',
                name: 'status',
                orderable: false,
				searchable: false
            },
            { 
                data: 'action',
                name: 'action',
                className: 'text-end pr-2',
                orderable: false,
                searchable: false
            }
        ],
        order: [[4, 'desc']],
        columnDefs: [
            { targets: [5, 6], orderable: false },
            { 
                className: "border-gray-200 whitespace-nowrap py-3 ps-3 border-r dark:border-neutral-700 text-sm", 
                targets: "_all" 
            }
        ]
    });


$(document).on('click', '.cancel-booking', function () {
	const id = $(this).attr('id');
	const $button = $(this);  

	Swal.fire({
		title: 'Are you sure?',
		text: "Do you really want to cancel this booking?",
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#d33',
		cancelButtonColor: '#3085d6',
		confirmButtonText: 'Yes, cancel it!',
		cancelButtonText: 'No, keep it'
	}).then((result) => {
		if (result.isConfirmed) {
			$.ajax({
				url: route('cancel.booking'),
				method: 'POST',
				data: { id: id },
				dataType: 'JSON',
				context: $button,
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				beforeSend: function () {
					$button.html('<div class="animate-spin inline-block size-2.5 mr-1 border-1 border-current border-t-transparent text-white-600 rounded-full" role="status" aria-label="loading"></div> Cancelling')
						.prop('disabled', true).addClass('opacity-70');
				},
				success: function (response) {
					if (response.success) {
						Swal.fire(
							'Cancelled!',
							'Booking Cancelled Successfully.',
							'success'
						);
						liveBookingsDataTable.dataTable.ajax.reload();
						completedBookingsDataTable.dataTable.ajax.reload();
						cancelledBookingsDataTable.dataTable.ajax.reload();
						upcomingBookingsDataTable.dataTable.ajax.reload();
					}
					$button.html('<i class="fa-solid fa-ban mr-1"></i>Cancel')
						.prop('disabled', false).removeClass('opacity-70');
				},
				error: function (xhr) {
					Swal.fire(
						'Error!',
						'Error : ' + (xhr.responseJSON?.message || 'Unknown error'),
						'error'
					);
					$button.html('<i class="fa-solid fa-ban mr-1"></i>Cancel')
						.prop('disabled', false).removeClass('opacity-70');
				}
			});
		}
	});
});



/*-------------------------------------------
         COMPLETED BOOKINGS
---------------------------------------------*/
    const  completedBookingsDataTable  = new HSDataTable('#completed_bookings', {
        processing: true,
        serverSide: true,
        ajax: {
            url: route("completed-bookings.data"),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: function(d) {
            d.location = $('#booking-location-filter').val();
            d.payment  = $('#booking-payment-filter').val();
            d.mode     = $('#booking-mode-filter').val();
           }
        },
        "language": {
            "zeroRecords": getNoRecordsTemplate,
			"emptyTable" : getNoRecordsTemplate
        },
        columns: [
            { 
                data: 'booking_pnr',
                name: 'booking_pnr',
                orderable: true,
                render: function(data, type, row) {
                    return `<span class="font-medium">${data}</span>`;
                }
            },
            { 
                data: 'car_make',
                name: 'car_make',
                orderable: true
            },
            { 
                data: 'user',
                name: 'user',
                orderable: true, 
            },
            { 
                data: 'phone',
                name: 'phone',
                orderable: true
            },
            { 
                data: 'starttrip',
                name: 'starttrip',
                orderable: true
            },
            { 
                data: 'status_badge',
                name: 'status',
                orderable: false,
				searchable: false
            },
            { 
                data: 'action',
                name: 'action',
                className: 'text-end pr-2',
                orderable: false,
                searchable: false
            }
        ],
        order: [[4, 'desc']],
        columnDefs: [
            { targets: [5, 6], orderable: false },
            { 
                className: "border-gray-200 whitespace-nowrap py-3 ps-3 border-r dark:border-neutral-700 text-sm", 
                targets: "_all" 
            }
        ]
    });

/*-------------------------------------------
         CANCELLED BOOKINGS
---------------------------------------------*/

    const  cancelledBookingsDataTable  = new HSDataTable('#cancelled_bookings', {
        processing: true,
        serverSide: true,
        ajax: {
            url: route("cancelled-bookings.data"),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: function(d) {
            d.location = $('#booking-location-filter').val();
            d.payment  = $('#booking-payment-filter').val();
            d.mode     = $('#booking-mode-filter').val();
           }
        },
        "language": {
            "zeroRecords": getNoRecordsTemplate,
			"emptyTable" : getNoRecordsTemplate
        },
        columns: [
            { 
                data: 'booking_pnr',
                name: 'booking_pnr',
                orderable: true,
                render: function(data, type, row) {
                    return `<span class="font-medium">${data}</span>`;
                }
            },
            { 
                data: 'car_make',
                name: 'car_make',
                orderable: true
            },
            { 
                data: 'user',
                name: 'user',
                orderable: true, 
            },
            { 
                data: 'phone',
                name: 'phone',
                orderable: true
            },
            { 
                data: 'starttrip',
                name: 'starttrip',
                orderable: true
            },
            { 
                data: 'status_badge',
                name: 'status',
                orderable: false,
				searchable: false
            },
            { 
                data: 'action',
                name: 'action',
                className: 'text-end pr-2',
                orderable: false,
                searchable: false
            }
        ],
        order: [[4, 'desc']],
        columnDefs: [
            { targets: [5, 6], orderable: false },
            { 
                className: "border-gray-200 whitespace-nowrap py-3 ps-3 border-r dark:border-neutral-700 text-sm", 
                targets: "_all" 
            }
        ]
    });



/*-------------------------------------------
         REFUND PROCESS ADMIN
---------------------------------------------*/
$("#issueRefundForm").parsley();
$(document).on('click','.refund-required-btn',function(){
 $('#refundAmount').val($(this).data('refundable'));
 $('#booking_id').val($(this).attr('id'));
 $('#payment_id').val($(this).data('paymentid'));
  HSOverlay.open("#issueRefund-modal");
})
 $('#issueRefundForm').on('submit', function(e) {
    e.preventDefault(); 
    if ($(this).parsley().isValid()) { 
      $.ajax({
        url: route('issue.refund'),
        method: 'POST',
        data: $(this).serialize(),
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
		beforeSend: function() {
			$('button[form="issueRefundForm"]').html('<svg class="inline-block mr-2" width="20" height="20" stroke="#fff" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg>  Processing...').prop('disabled', true);
		},
        success: function(response) {
		cancelledBookingsDataTable.dataTable.ajax.reload();  
         HSOverlay.close("#issueRefund-modal");
          Swal.fire({
            title: 'Success!',
            text: 'Refund has been processed successfully.',
            icon: 'success',
            confirmButtonText: 'OK'
          });
        },
	
        error: function(error) { 
          Swal.fire({
            title: 'Error!',
            text: error.responseJSON?.message || 'Something went wrong while processing the refund.',
            icon: 'error',
            confirmButtonText: 'OK'
          }); 
        },
		complete:function(){
			$('button[form="issueRefundForm"]').html('Refund').prop('disabled', false);
		}
      });
	}
});


$(document).on('click','.refund-initiated-btn',function(){
	  HSOverlay.open("#refundStatus-modal");
	  $.ajax({
        url: route('refund.status'),
        method: 'POST',
        data: {id:$(this).attr('id')},
		dataType:'JSON',
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
		 
        success: function(response) { 
		 $("#refundStatus-container").html(response.template); 
        }, 
        error: function(error) {  
          Swal.fire({
            title: 'Error!',
            text: error.responseJSON?.message || 'Something went wrong while processing the refund.',
            icon: 'error',
            confirmButtonText: 'OK'
          }); 
        }
      });
})



$('#booking-location-filter, #booking-payment-filter, #booking-mode-filter').on('change', function () {
    liveBookingsDataTable.dataTable.ajax.reload();
    upcomingBookingsDataTable.dataTable.ajax.reload();
    completedBookingsDataTable.dataTable.ajax.reload();
    cancelledBookingsDataTable.dataTable.ajax.reload();
});

	 
}

/*-------------------------------------------
    DEPOSIT OFFLINE BOOKING PAYMENTS          
--------------------------------------------- */

$('#partialBookingId').change(function() {
    var id = $(this).val();
    
    if (!id) {
        $('#paymentDetails').addClass('hidden');
        return;
    }

    $.ajax({
        url: route('booking.duepayment'),
        type: 'POST',
        data: {id: id},
        dataType: 'json',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function() { 
            $('#paymentDetails').addClass('hidden');
             
            if ($('#paymentDetailsSkeleton').length === 0) {
                $('#paymentDetails').before(`
                    <div id="paymentDetailsSkeleton" class="space-y-4 mt-4">
                        <div>
                            <div class="h-4 bg-gray-200 rounded-full w-1/4 mb-2"></div>
                            <div class="h-10 bg-gray-100 rounded-lg"></div>
                        </div>
                        <div>
                            <div class="h-4 bg-gray-200 rounded-full w-1/4 mb-2"></div>
                            <div class="h-10 bg-gray-100 rounded-lg"></div>
                        </div>
                        <div>
                            <div class="h-4 bg-gray-200 rounded-full w-1/4 mb-2"></div>
                            <div class="h-10 bg-gray-100 rounded-lg"></div>
                        </div>
                        <div>
                            <div class="h-4 bg-gray-200 rounded-full w-1/4 mb-2"></div>
                            <div class="h-10 bg-gray-100 rounded-lg"></div>
                        </div>
                    </div>
                `);
            } else {
                $('#paymentDetailsSkeleton').removeClass('hidden');
            }
        },
        success: function(response) {
            console.log(response);
             
            $('#totalAmount').val('₹' + parseFloat(response.total_amount).toFixed(2));
            $('#paidAmount').val('₹' + parseFloat(response.paid_amount).toFixed(2));
            $('#remainingAmount').val('₹' + parseFloat(response.remaining_amount).toFixed(2));
             
            $('#paymentAmount')
                .attr('max', response.remaining_amount)
                .attr('data-parsley-max', response.remaining_amount)
                .val('');
             
            $('#paymentDetailsSkeleton').addClass('hidden');
            $('#paymentDetails').removeClass('hidden');
        },
        error: function(xhr, status, error) {
            console.error('Error:', error);
            $('#paymentDetailsSkeleton').addClass('hidden');
            alert('Failed to load payment details. Please try again.');
        }
    });
});

 
$('#depositPaymentForm').submit(function(e) {
    e.preventDefault();
    
    if ($(this).parsley().validate()) {
        var formData = $(this).serialize();
        
        
        $.ajax({
            url: route('process.booking.duepayment'),
            type: 'POST',
            data: formData,
            dataType:'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function() {
                $('button[type="submit"]').prop('disabled', true)
                    .html('<i class="fas fa-spinner fa-spin"></i> Processing...');
            },
            success: function(response) {
                if (response.success) { 
                    Swal.fire({
                        title: 'Success!',
                        html: `Payment of <strong>₹${parseFloat(response.amount).toFixed(2)}</strong> received successfully.`,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then((result) => { 
                    	$("#depositPaymentForm")[0].reset();
				        $("#depositPaymentForm").parsley().reset();
                         
                        $('#paymentDetails').addClass('hidden');

	                    const select = window.HSSelect.getInstance('#partialBookingId');
                        select.setValue('');
                         
                        if (response.fully_paid) {
                             
                            
						        select.removeOption(response.id);
                        }
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: response.message,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr.responseText);
                Swal.fire({
                    title: 'Error!',
                    text: 'An error occurred. Please try again.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            },
            complete: function() {
                $('button[type="submit"]').prop('disabled', false)
                    .text('Process Payment');
            }
        });
    }
});
/*-------------------------------------------
    INSTANT BOOKING            
--------------------------------------------- */
if(document.getElementById('instantBooking'))
{


const instantDestination = HSSelect.getInstance('#instantDestinationSelect');
instantDestination.el.addEventListener('change', () => {
  const selectedOption = instantDestination.el.options[instantDestination.el.selectedIndex];
  
  if(selectedOption.text == 'Other') {
    const inputHtml = `<input type="text" name="manual_destination" 
      class="py-3 pl-4 pr-9 pe-11 block w-full border-gray-200 border rounded-tr-xl rounded-xl text-sm 
      focus:border-gray-600 focus:ring-0 disabled:opacity-50 disabled:pointer-events-none" 
      placeholder="Enter Your Destination" required>`;
     
    $('#extrainput').html(inputHtml).hide().fadeIn(300, 'swing');
    
    
    
  } else { 
    $('#extrainput').fadeOut(300, 'swing', function() {
      $(this).empty();
    });
    
    
  }
});


 
     const pickupSelect = window.HSSelect.getInstance('#instantPickupSelect'); 
	const locationSelect = HSSelect.getInstance('#location_id');
	
	locationSelect.on('change', (val) => { 
		['#user', '#variantSelect', '#vehicleSelect'].forEach(id => window.HSSelect.getInstance(id).setValue(''));
		$("#totalPayable").val('');
		
		$.ajax({
			url: route('fetchPickDrop'),
			method: 'POST',
			data: {
				location_id: val
			},
			dataType: 'JSON',
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			success: (response) => { 
				resetAndPopulateSelect('#instantPickupSelect', response.pickDropLocations); 
				resetAndPopulateSelect('#instantDropoffSelect', response.pickDropLocations); 
				resetAndPopulateSelect('#instantDestinationSelect', response.destinations);
			}
		});
	}); 
	function resetAndPopulateSelect(selectId, locations) {
		const $select = $(selectId);
		const selectInstance = window.HSSelect.getInstance(selectId); 
		$select.find('option:not([data-default-option])').remove();
		selectInstance.destroy(); 
		$select.append($('<option>', {
			value: "",
			text: ""
		}));
		$.each(locations, (index, location) => {
			$select.append($('<option>', {
				value: location.id.toString(),
				text: location.name
			}));
		}); 
		new window.HSSelect($select[0]);
	}

	const userSelect = HSSelect.getInstance('#user'); 
	userSelect.on('change', (val) => { 
		const locationId = $("#location_id").val();
		const pickupValue = $("#pickup").val();
		const dropOffValue = $("#dropoff").val(); 
		if (!locationId || !pickupValue || !dropOffValue) {
			Swal.fire({
				icon: 'error',
				title: 'Oops...',
				text: 'Please fill all required fields!',
			});
			return;
		}
	 
		const modifiedPickupValue = pickupValue.replace(/[ :]/g, '-');
		const modifiedDropOffValue = dropOffValue.replace(/[ :]/g, '-'); 
		$.ajax({
			url: route('fetchVehicles'),
			method: 'POST',
			data: {
				location_id: locationId,
				starttrip: modifiedPickupValue,
				endtrip: modifiedDropOffValue,
			},
			dataType: 'JSON',
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			success: (response) => { 
				if (!response || response.length === 0) {
					Swal.fire({
						icon: 'error',
						title: 'No Vehicles Available',
						text: 'Please Try Different Dates Or Location',
					});
					return;
				}
	 
				const select = window.HSSelect.getInstance('#vehicleSelect'); 
				response.forEach((vehicle) => {
					select.addOption({
						title: vehicle.name+' • '+vehicle.transmission+' • '+vehicle.seats+' Seats', 
						val: vehicle.id.toString(),
						selected:false
					});
				});
				 
				 
			},
			error: (xhr) => {
				Swal.fire({
					icon: 'error',
					title: 'Request Failed',
					text: xhr.responseJSON?.message || 'Something went wrong!',
				});
			}
		});
	});



	const vehicleSelect = HSSelect.getInstance('#vehicleSelect');

	vehicleSelect.on('change', (val) => { 
		const locationId = $("#location_id").val();
		const pickupValue = $("#pickup").val();
		const dropOffValue = $("#dropoff").val(); 
		if (!locationId || !pickupValue || !dropOffValue) {
			Swal.fire({
				icon: 'error',
				title: 'Oops...',
				text: 'Please fill all required fields!',
			});
			return;
		}
	 
		const modifiedPickupValue = pickupValue.replace(/[ :]/g, '-');
		const modifiedDropOffValue = dropOffValue.replace(/[ :]/g, '-'); 
		$.ajax({
			url: route('fetchVariants'),
			method: 'POST',
			data: {
				location_id: locationId,
				vehicle_id:val,
				starttrip: modifiedPickupValue,
				endtrip: modifiedDropOffValue,
			},
			dataType: 'JSON',
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			success: (response) => { 
				if (!response || response.length === 0) {
					Swal.fire({
						icon: 'error',
						title: 'No Vehicles Available',
						text: 'Please Try Different Dates Or Location',
					});
					return;
				} 
				 
		const $selectVariant = $('#variantSelect');
		const selectInstance = window.HSSelect.getInstance('#variantSelect'); 
		$selectVariant.find('option:not([data-default-option])').remove();
		selectInstance.destroy(); 
		$selectVariant.append($('<option>', {
			value: "",
			text: ""
		}));
		$.each(response, (index, variant) => {
			$selectVariant.append($('<option>', {
				text: variant.name+' ('+variant.available_count+' / '+variant.total_count+')'+' ~ '+variant.hourly_rate+'/hr', 
				val: variant.id.toString(),
				'data-total_price': variant.total_price,
				'data-tax': variant.tax
			}));
		}); 
		new window.HSSelect(document.querySelector('#variantSelect')); 
			},
			error: (xhr) => {
				Swal.fire({
					icon: 'error',
					title: 'Request Failed',
					text: xhr.responseJSON?.message || 'Something went wrong!',
				});
			}
		});
	});
 
	$('#variantSelect').on('change', function () {
    const selectedOption = $(this).find('option:selected'); 
    const totalPrice = parseFloat(selectedOption.data('total_price')) || 0;
    const tax = parseFloat(selectedOption.data('tax')) || 0; 
    const total = totalPrice + tax;
    $('#totalPayable').val(total);
});

function handleAirportCharge(selectId, amount) {
    const instance = window.HSSelect.getInstance(selectId);
    instance.on('change', (val) => {
        const currentValue = parseFloat($('#totalPayable').val()) || 0;
        $('#totalPayable').val(val.trim() === 'yes' ? currentValue + amount : currentValue - amount);
    });
}
 
handleAirportCharge('#fromairportSelect', 600);
handleAirportCharge('#toairport', 600);



/*-------------------------------------------
         INSERT INSTANT BOOKING
---------------------------------------------*/
$(document).on('submit','#instantBookingForm',function(e){
	e.preventDefault();
	e.stopPropagation();

	$.ajax({
		url: route('instantbooking.create'),
		method: 'POST',
		data:$(this).serialize(),
		dataType: 'JSON',
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		beforeSend: function() {
			$('#save').html('<div class="animate-spin inline-block size-2.5 mr-1 border-1 border-current border-t-transparent text-white-600 rounded-full" role="status" aria-label="loading"></div> Processing...').addClass('opacity-90').prop('disabled', true);
		},
		success: (response) => { 
			if (!response.success) {
				Swal.fire({
					icon: 'error',
					title: 'No Vehicles Available',
					text: 'Please Try Different Dates Or Location',
				});
				return;
			} 
			else{

				['#location_id', '#user', '#vehicleSelect', '#variantSelect', '#instantPickupSelect', '#instantDropoffSelect', '#instantDestinationSelect'].forEach(id => window.HSSelect.getInstance(id).setValue(''));
				$("#instantBookingForm")[0].reset();
				$("#instantBookingForm").parsley().reset();

				$('#viewBooking').attr('href', response.url); 
				$("#bookingPNR").text(response.pnr);
				$("#bookingTotal").text(response.amount);
				$("#paymentLink").text(response.payment_link);
				HSOverlay.open('#bookingConfirm-modal');
				const audio = new Audio('/sounds/booked.mp3');
                audio.play();
				confetti({
					particleCount: 200,
					spread: 100,
					origin: {
						y: 0.6
					}
				}); 
				
			} 

			$('#save').html('Confirm Booking').removeClass('opacity-80').prop('disabled', false);

		},
		error: (xhr) => {
			Swal.fire({
				icon: 'error',
				title: 'Request Failed',
				text: xhr.responseJSON?.message || 'Something went wrong!',
			});
		}
	});


})




const clipboard = new Clipboard('.js-clipboard-example'); 
clipboard.on('success', function(e) {
	const button = e.trigger;
	const defaultIcon = button.querySelector('.js-clipboard-default');
	const successIcon = button.querySelector('.js-clipboard-success');
	 
	defaultIcon.classList.add('hidden');
	successIcon.classList.remove('hidden');
	 
	setTimeout(() => {
		defaultIcon.classList.remove('hidden');
		successIcon.classList.add('hidden');
	}, 2000); 
	e.clearSelection();
});
 
}


/*-------------------------------------------
         FETCH NEWS LETTERS
---------------------------------------------*/
if(document.getElementById('newsletter-datatable')) {
   const newsletterDataTable = new HSDataTable('#newsletter-datatable', {
	processing: true,
	serverSide: true,
	ajax: {
		url: route("newsletter.data"),
		type: 'POST',  
		headers: {
			'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
		}
	},
	language: {
		zeroRecords: getNoRecordsTemplate(),
		emptyTable: getNoRecordsTemplate()
	},
	columns: [ 
		{ 
			data: 'id',
			name: 'id', // name should match column name in the select
			orderable: true
		}, 
		{ 
			data: 'email',
			name: 'email',
			orderable: false
		}
	], 
	columnDefs: [
		{ 
			className: "border-gray-200 whitespace-nowrap py-3 ps-3 border-r dark:border-neutral-700 text-sm", 
			targets: "_all" 
		}
	]
});


}
/*-------------------------------------------
         FETCH CONTACT US
---------------------------------------------*/
if(document.getElementById('contact-datatable')) {
   const contactDataTable = new HSDataTable('#contact-datatable', {
	processing: true,
	serverSide: true,
	ajax: {
		url: route("contact.data"),
		type: 'POST',  
		headers: {
			'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
		}
	},
	language: {
		zeroRecords: getNoRecordsTemplate(),
		emptyTable: getNoRecordsTemplate()
	},
	columns: [ 
		{ 
			data: 'id',
			name: 'id',  
			orderable: true
		}, 
		{ 
			data: 'name',
			name: 'name',
			className:'text-end whitespace-nowrap pr-2',
			orderable: true
		},
		{ 
			data: 'phone',
			name: 'phone',
			className:'text-end whitespace-nowrap pr-2',
			orderable: true
		},
		{ 
			data: 'email',
			name: 'email',
			className:'text-end whitespace-nowrap pr-2',
			orderable: true
		},
		{ 
			data: 'created',
			name: 'created',
			className:'text-end whitespace-nowrap pr-2',
			orderable: true
		},
		{ 
			data: 'message',
			name: 'message',
			orderable: true
		},
		{ 
				data: 'action',
				name: 'action',
				className:'text-end whitespace-nowrap pr-2',
				orderable: false,
				searchable: false
			}
	], 
	columnDefs: [
		{ 
			className: "border-gray-200  py-3 ps-3 border-r dark:border-neutral-700 text-sm", 
			targets: "_all" 
		}
	]
});


}

/*-------------------------------------------
         MARK AS READ CONTACT US
---------------------------------------------*/
$(document).on('click', '.mark-as-read', function () {
    let $btn = $(this); 
    let id = $btn.data('id');

    $.ajax({
        url: route('contact.read'),
        data: { id: id },
        method: 'POST',
        dataType: 'JSON',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function () {
            $btn.html('<i class="fas fa-spinner fa-spin"></i> Processing...');
            $btn.prop('disabled', true);
        },
        success: function (response) {
            if (response.success) {
                const Toast = Swal.mixin({
                    toast: true,
                    position: "top-end",
                    showConfirmButton: false,
                    timer: 1800,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.onmouseenter = Swal.stopTimer;
                        toast.onmouseleave = Swal.resumeTimer;
                    }
                });

                Toast.fire({
                    icon: "success",
                    title: "Marked As Read"
                });
 
                $btn.closest('#markasReadContainer').html(`
                    <button type="button" class="cursor-pointer text-xs p-2 inline-flex items-center gap-x-2 bg-emerald-500 text-white rounded-lg mark-as-read" disabled>
                        <i class="fa-solid fa-circle-check"></i> Contacted
                    </button>
                `);
            } else {
                $btn.html('<i class="fa-regular fa-circle-check"></i> Mark As Read');
                $btn.prop('disabled', false);
            }
        },
        error: function () {
            alert('Something went wrong.');
            $btn.html('<i class="fa-regular fa-circle-check"></i> Mark As Read');
            $btn.prop('disabled', false);
        }
    });
});


/*-------------------------------------------
         ADMIN MANAGE COUPONS
---------------------------------------------*/
if (document.getElementById('all-coupons-datatable')) {
    const couponForAllDataTable = new HSDataTable('#all-coupons-datatable', {
        processing: true,
        serverSide: true,
        ajax: {
            url: route("coupons.data.all"),
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        },
        language: {
            zeroRecords: getNoRecordsTemplate(),
            emptyTable: getNoRecordsTemplate()
        },
        columns: [
            
            { 
                data: 'name', 
                name: 'name',
                orderable: true 
            },
            { 
                data: 'discount_percentage', 
                name: 'discount_percentage',
                orderable: true 
            },
            { 
                data: 'description', 
                name: 'description',
                orderable: true 
            },
            { 
                data: 'expire', 
                name: 'expire',
                orderable: true 
            },
            { 
                data: 'status_badge', 
                name: 'status',
                orderable: false,
                searchable: false 
            },
            { 
                data: 'action', 
                name: 'action',
                className: 'text-end pr-2',
                orderable: false,
                searchable: false 
            }
        ],
        columnDefs: [
            {
                className: "border-gray-200 whitespace-nowrap py-3 px-3 border-r dark:border-neutral-700 text-sm",
                targets: "_all"
            }
        ]
    });

/*-------------------------------------------
    COUPONS FOR SPECIFIC USERS DATATABLE
---------------------------------------------*/
 
        const couponForSpecificDataTable = new HSDataTable('#user-coupons-datatable', {
            processing: true,
            serverSide: true,
            ajax: {
                url: route("coupons.data.specific"),
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            },
            language: {
                zeroRecords: getNoRecordsTemplate(),
                emptyTable: getNoRecordsTemplate()
            },
            columns: [
                { 
                    data: 'username', 
                    name: 'username',
                    orderable: false,
                    searchable: true 
                },
                { 
                    data: 'email', 
                    name: 'email',
                    orderable: true,
                    searchable: true 
                },
                { 
                    data: 'name', 
                    name: 'coupons.name',
                    orderable: true,
                    searchable: true 
                },
                { 
                    data: 'discount_percentage', 
                    name: 'discount_percentage',
                    orderable: true,
                    searchable: true 
                },
                { 
                    data: 'status_badge', 
                    name: 'status',
                    orderable: false,
                    searchable: false 
                },
                { 
                    data: 'expire', 
                    name: 'expire',
                    orderable: true,
                    searchable: false 
                },
                 
                { 
                    data: 'action', 
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    className: 'text-end pr-2'
                }
            ],
            columnDefs: [{
                className: "border-gray-200 whitespace-nowrap py-3 px-3 border-r dark:border-neutral-700 text-sm",
                targets: "_all"
            }]
        });
     



 
const couopnExpiry = new Calendar('#couponExpiry', {  
	    selectedTheme: 'light',
	    positionToInput: 'auto',
		inputMode: true,
        dateMin:"today",
		type: "default",  
		input: true,

		onClickDate(self) {
			updateInputValue(self, '#couponExpiry');
			self.hide(); 
		},

		onChangeTime(self) {
			updateInputValue(self, '#couponExpiry'); 
		}
});
couopnExpiry.init();

function updateInputValue(calendarInstance, inputID) {
	  const selectedDate = calendarInstance.context.selectedDates[0];  
		$(inputID).val(selectedDate);
	}
 

$("#newCouponForm").parsley();


/*-------------------------------------------
         CREATE NEW COUPON
---------------------------------------------*/

$(document).on('submit','#newCouponForm',function(e){
	e.preventDefault();
	e.stopPropagation();

	$.ajax({
		url: route('coupons.store'),
		method: 'POST',
		data:$(this).serialize(),
		dataType: 'JSON',
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		beforeSend: function() {
			$('#save').html('<div class="animate-spin inline-block size-2.5 mr-1 border-1 border-current border-t-transparent text-white-600 rounded-full" role="status" aria-label="loading"></div> Processing...').addClass('opacity-90').prop('disabled', true);
		},
		success: (response) => { 
			$('button[form="newCouponForm"]').html('Save').removeClass('opacity-80').prop('disabled', false);
			if (!response.success) {
				Swal.fire({
					icon: 'error',
					title: 'Oops',
					text: 'Something Went Wrong!',
				}); 
			} 
			else{

				Swal.fire({
					icon: 'success',
					title: 'Success',
					text: 'Coupon Added',
				});

				$("#newCouponForm")[0].reset();
				$("#newCouponForm").parsley().reset(); 

				couponForAllDataTable.dataTable.ajax.reload();  
				couponForSpecificDataTable.dataTable.ajax.reload(); 
				HSOverlay.close("#coupon-modal") 
				
			} 

		

		},
		error: (xhr) => {
			Swal.fire({
				icon: 'error',
				title: 'Request Failed',
				text: xhr.responseJSON?.message || 'Something went wrong!',
			});
			$('button[form="newCouponForm"]').html('Save').removeClass('opacity-80').prop('disabled', false);
		}
	});


})




$(document).on('click', '.delete-coupon-btn', function() {
	const id = $(this).attr('id');
	const $button = $(this);

	Swal.fire({
		title: 'Are you sure?',
		text: 'You want to delete this Coupon?',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Yes, delete it!'
	}).then((result) => {
		if (result.isConfirmed) {
			$.ajax({
				url: route('coupon.delete', {
					id: id
				}),
				method: 'DELETE',
				dataType: 'JSON',
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				success: function(response) {
					if (response.success) {
						couponForAllDataTable.dataTable.ajax.reload();  
			        	couponForSpecificDataTable.dataTable.ajax.reload(); 
						Swal.fire(
							'Deleted!',
							'Coupon has been deleted.',
							'success'
						);
					}
				},
				error: function(xhr) {
					Swal.fire(
						'Error!',
						'Error deleting vehicle: ' + (xhr.responseJSON?.message || 'Unknown error'),
						'error'
					);
				}
			});
		}
	});
});






}


 
/*-------------------------------------------
        ADMIN PROFILE SECTINON
---------------------------------------------*/
$('#profileAdminForm').parsley();
$('#profileAdminForm').submit(function(e) {
	e.preventDefault();
	
	$.ajax({
		url:  route("admin.profile.update"),
		type: 'POST',
		dataType:'JSON',
		context:this,
		data: $(this).serialize(),
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
		beforeSend: function() {
			$(this).find('#save').html('<div class="animate-spin inline-block size-4 border-2 border-current border-t-transparent text-white-600 rounded-full" role="status" aria-label="loading"> <span class="sr-only">Loading...</span> </div>Updating...').prop('disabled', true);
		},
		success: function(response) {
			Swal.fire('Success', response.message, 'success');
		},
		complete:function(){
			$(this).find('#save').html('Update Profile').prop('disabled', false);
		},
		error: function(xhr) {
			console.error(xhr.responseText);
		}
	});
});





/*-------------------------------------------
    DASHBOARD ANALYTICS          
--------------------------------------------- */
if(document.getElementById('dashboard')){
 const bookingStatChart = buildChart('#booking-chart', (mode) => ({
  chart: {
    height: 300,
    type: 'area',
    toolbar: { show: false },
    zoom: { enabled: false }
  },
  series: [
    {
      name: 'Online Bookings',
      data: [] 
    },
    {
      name: 'Offline Bookings',
      data: [] 
    }
  ],
  legend: { show: false },
  dataLabels: { enabled: false },
  stroke: {
    curve: 'straight',
    width: 2
  },
  grid: { strokeDashArray: 2 },
  fill: {
    type: 'gradient',
    gradient: {
      type: 'vertical',
      shadeIntensity: 1,
      opacityFrom: 0.1,
      opacityTo: 0.8
    }
  },
  xaxis: {
    type: 'category',
    tickPlacement: 'on',
    categories: [
      'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
      'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
    ],
    axisBorder: { show: false },
    axisTicks: { show: false },
    crosshairs: {
      stroke: { dashArray: 0 },
      dropShadow: { show: false }
    },
    tooltip: { enabled: false },
    labels: {
      style: {
        fontSize: '13px',
        fontFamily: 'Inter, sans-serif',
        fontWeight: 400
      }
    }
  },
  yaxis: {
    labels: {
      align: 'left',
      minWidth: 0,
      maxWidth: 140,
      style: {
        fontSize: '13px',
        fontFamily: 'Inter, sans-serif',
        fontWeight: 400
      },
      formatter: (value) => value >= 1000 ? `${value / 1000}k` : value
    }
  },
   
  responsive: [{
    breakpoint: 568,
    options: {
      chart: { height: 300 },
      labels: {
        style: {
          colors: '#9ca3af',
          fontSize: '11px',
          fontFamily: 'Poppins, sans-serif',
          fontWeight: 400
        },
        offsetX: -2,
        formatter: (title) => title.slice(0, 3)
      },
      yaxis: {
        labels: {
          align: 'left',
          minWidth: 0,
          maxWidth: 140,
          style: {
            colors: '#9ca3af',
            fontSize: '11px',
           fontFamily: 'Poppins, sans-serif',
            fontWeight: 400
          },
          formatter: (value) => value >= 1000 ? `${value / 1000}k` : value
        }
      },
    },
  }]
}), {
  colors: ['#2563eb', '#9333ea'],  
  fill: {
    gradient: {
      shadeIntensity: .1,
      opacityFrom: .5,
      opacityTo: 0,
      stops: [50, 100, 100, 100]
    }
  },
  xaxis: {
    labels: { style: { colors: '#9ca3af' } }
  },
  yaxis: {
    labels: { style: { colors: '#9ca3af' } }
  },
  grid: { borderColor: '#e5e7eb' }
}, {
  colors: ['#3b82f6', '#a855f7'],  
  fill: {
    gradient: {
      shadeIntensity: .1,
      opacityFrom: .5,
      opacityTo: 0,
      stops: [50, 100, 100, 100]
    }
  },
  xaxis: {
    labels: { style: { colors: '#a3a3a3' } }
  },
  yaxis: {
    labels: { style: { colors: '#a3a3a3' } }
  },
  grid: { borderColor: '#404040' }
});

$.ajax({
        url: route('booking.stats'),  
        method: 'POST',
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
        success: function(response) { 
			 
            bookingStatChart.updateSeries([
                {
                    name: 'Online Bookings',
                    data: response.online
                },
                {
                    name: 'Offline Bookings',
                    data: response.offline
                }
            ]);
        },
        error: function(error) {
            console.error('Error fetching booking stats:', error);
        }
    });



	 const chartContainer = $('#most-booked-vehicles-chart');
     
    chartContainer.html('<div class="text-center py-10"><div class="spinner-border text-primary" role="status"></div></div>');
     
    $.ajax({
        url: route('most.booked.vehicle'),
        method: 'POST',
		
        dataType: 'json',
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
        success: function(response) {
            if (response.status === 'success' && response.vehicles.length > 0) {
                createMostBookedChart(response.vehicles);
            } else {
                showNoDataMessage();
            }
        },
        error: function(error) {
            console.error('Error fetching most booked vehicles:', error);
            showNoDataMessage();
        }
    });
    
    function showNoDataMessage() {
        chartContainer.html(`
            <div class="text-center py-10">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No data available</h3>
                <p class="mt-1 text-sm text-gray-500">No booking data found for vehicles.</p>
            </div>
        `);
    }
    
    function createMostBookedChart(vehicles) { 
        const categories = vehicles.map(v => v.name);
        const seriesData = vehicles.map(v => v.booking_count);
        const images = vehicles.map(v => v.image);
         
        const customMarkers = images.map((img, index) => {
            return {
                offsetY: -45,  
                offsetX: 0,
                seriesIndex: 0,
                dataPointIndex: index,
                marker: {
                    children: [
                        `<div class="w-10 h-10 rounded-full overflow-hidden border-2 border-white shadow-md">
                            <img src="${img}" alt="${categories[index]}" class="w-full h-full object-contain">
                         </div>`
                    ]
                }
            };
        });
         
        const options = {
            series: [{
                name: 'Bookings',
                data: seriesData
            }],
            chart: {
                type: 'bar',
                height: 350,
                toolbar: { show: false },
                animations: {
                    enabled: true,
                    easing: 'easeinout',
                    speed: 800
                }
            },
            plotOptions: {
                bar: {
                    borderRadius: 4,
                    horizontal: false,
                    columnWidth: '55%',
                    dataLabels: {
                        position: 'top'
                    }
                }
            },
           dataLabels: {
    enabled: true,
    formatter: function(val) {
        return val;
    },
    offsetY: 20,
    style: {
        fontSize: '12px',
        fontFamily: 'Poppins, sans-serif',
        colors: ['#ffffff'], 
        background: '#000', 
        borderRadius: 6,  
        padding: {
            left: 8,
            right: 8,
            top: 4,
            bottom: 4
        },
        dropShadow: {
            enabled: false 
        }
    },
    background: {
        enabled: true,
        foreColor: '#000',  
        padding: 6,
        borderRadius: 4,
        borderWidth: 0,
        borderColor: '#93c5fd',
        opacity: 1,
        dropShadow: {
            enabled: false
        }
    }
},
            stroke: {
                show: true,
                width: 2,
                colors: ['transparent']
            },
            xaxis: {
                categories: categories,
                labels: {
                    style: {
                        fontSize: '12px',
                        fontFamily: 'Poppins, sans-serif',
                        fontWeight: 500
                    },
                    formatter: function(value) { 
                        return value.length > 12 ? value.substring(0, 10) + '...' : value;
                    }
                },
                axisBorder: { show: false },
                axisTicks: { show: false }
            },
            yaxis: {
                title: {
                    text: 'Number of Bookings',
                    style: {
                        fontSize: '12px',
                        fontFamily: 'Poppins, sans-serif',
                        fontWeight: 500
                    }
                },
                labels: {
                    style: {
                        fontSize: '12px',
                        fontFamily: 'Poppins, sans-serif'
                    }
                }
            },
            fill: {
                opacity: 1,
                colors: ['#3b82f6']
            },
            tooltip: {
                y: {
                    formatter: function(val) {
                        return val + " bookings";
                    }
                },
                custom: function({ series, seriesIndex, dataPointIndex, w }) {
                    const vehicle = vehicles[dataPointIndex];
                    return `
                        <div class="bg-white shadow-lg rounded-lg px-3 border border-gray-200">
                            <div class="flex items-center space-x-3 mb-2">
                                <div class="flex-shrink-0">
                                    <img class="h-20 w-20   object-contain" src="${vehicle.image}" alt="${vehicle.name}">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate">${vehicle.name}</p>
                                    <p class="text-sm text-gray-500 truncate">${vehicle.booking_count} Bookings</p>
                                </div>
                            </div>
                        </div>
                    `;
                }
            },
            annotations: {
                points: customMarkers
            },
            responsive: [{
                breakpoint: 768,
                options: {
                    chart: { height: 300 },
                    plotOptions: {
                        bar: {
                            columnWidth: '50%'
                        }
                    },
                    dataLabels: {
                        style: { fontSize: '10px' }
                    },
                    xaxis: {
                        labels: { style: { fontSize: '10px' } }
                    },
                    yaxis: {
                        title: { style: { fontSize: '10px' } },
                        labels: { style: { fontSize: '10px' } }
                    }
                }
            }]
        };
         
        const chart = new ApexCharts(chartContainer[0], options);
        chart.render();
        
 
        let resizeTimer;
        $(window).on('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                chart.updateOptions({
                    chart: { width: chartContainer.width() }
                });
            }, 200);
        });
    }


	$.ajax({
        url: route('location.booked.vehicle'),
        method: 'GET',
        dataType: 'json',
        success: function(response) { 
            initLocationBookingsChart(response.locationData);
            initBookingStatusChart(response.statusData);
        },
        error: function(xhr, status, error) {
            console.error('Error fetching booking statistics:', error);
        }
    });
    
   
    function initLocationBookingsChart(data) {
        buildChart('#location-bookings-chart', () => ({
            chart: {
                height: 'auto',
                type: 'pie',
                toolbar: {
                    show: false
                }
            },
            series: data.map(item => item.count),
            labels: data.map(item => item.name),
            dataLabels: {
                enabled: true,
                style: {
                    fontSize: '14px',
                    fontFamily: 'Poppins, sans-serif',
                    fontWeight: '500'
                },
                formatter: function(val) {
                    return Math.round(val) + '%';
                }
            },
            legend: {
                position: 'top',
                horizontalAlign: 'right',
                fontSize: '12px',
				fontFamily:'Poppins, sans-serif',
                markers: {
                    width: 12,
                    height: 12,
                    radius: 12
                }
            },
            stroke: {
                width: 0
            },
            tooltip: {
                y: {
                    formatter: function(value, { series, seriesIndex, dataPointIndex, w }) {
                        return `${data[seriesIndex].count} Bookings `;
                    }
                }
            }
        }), {
            colors: ['#37a2eb', '#ff6384', '#ffcd56']
        }, {
            colors: ['#37a2eb', '#ff6384', '#ffcd56']
        });
    }
    
  
    function initBookingStatusChart(data) {
        buildChart('#booking-status-chart', () => ({
            chart: {
                height: '100%',
                type: 'bubble',
                toolbar: {
                    show: false
                },
                zoom: {
                    enabled: false
                }
            },
            series: [
                {
                    name: 'Booked',
                    data: [[5, 6, data.booked.percentage]]
                },
                {
                    name: 'Completed',
                    data: [[8, 4, data.completed.percentage]]
                },
                {
                    name: 'Cancelled',
                    data: [[10, 9, data.cancelled.percentage]]
                }
            ],
            dataLabels: {
                enabled: true,
                style: {
                    fontSize: '16px',
                    fontFamily: 'Poppins, sans-serif',
                    fontWeight: '400',
                    colors: ['#fff', '#1f2937', '#fff']
                },
                formatter: (value) => value ? `${value}%` : ''
            },
            fill: {
                opacity: 1
            },
            legend: {
                show: true,
                 position: 'top',
                horizontalAlign: 'right',
                fontSize: '12px',
				fontFamily:'Poppins, sans-serif',
            },
            stroke: {
                width: 5
            },
            plotOptions: {
                bubble: {
                    zScaling: false,
                    minBubbleRadius: 40
                }
            },
            grid: {
                show: false,
                padding: {
                    top: 0,
                    bottom: 0,
                    left: 0,
                    right: 0
                }
            },
            xaxis: {
                min: 0,
                max: 15,
                labels: {
                    show: false
                },
                axisBorder: {
                    show: false
                },
                axisTicks: {
                    show: false
                }
            },
            yaxis: {
                min: 0,
                max: 15,
                labels: {
                    show: false
                }
            },
            tooltip: {
                enabled: true,
                custom: function({series, seriesIndex, dataPointIndex, w}) {
                    const status = seriesIndex === 0 ? 'Booked' : (seriesIndex === 1 ? 'Completed' : 'Cancelled');
                    const count = seriesIndex === 0 ? data.booked.count : 
                                 (seriesIndex === 1 ? data.completed.count : data.cancelled.count);
                    const percentage = series[seriesIndex][dataPointIndex][2];
                    
                    return `
                        <div class="bg-white dark:bg-gray-800 font-VietanamPro p-2 shadow-lg border border-white rounded">
                            <div class="text-sm font-medium">${status}</div>
                            <div class="text-sm">Total: ${count}</div> 
                        </div>
                    `;
                }
            },
            states: {
                hover: {
                    filter: {
                        type: 'none'
                    }
                }
            }
        }), {
            colors: ['#22d3ee','#e5e7eb', '#3b82f6'],
            markers: {
                strokeColors: 'rgb(255, 255, 255)'
            }
        }, {
            colors: ['#22d3ee','#404040', '#3b82f6'],
            markers: {
                strokeColors: 'rgb(38, 38, 38)'
            }
        });
    }


	
}
/*-------------------------------------------
        BOOKING SETTINGS
---------------------------------------------*/

if(document.getElementById('disabled_dates')) {
 let existingDatesString = $('#disabled_dates').val();
 
    let preselectedDates = existingDatesString
        ? existingDatesString.split(',').map(date => date.trim())
        : [];

 
    const disableddated = new Calendar('#disabled_dates', {
        selectedTheme: 'light',
        positionToInput: 'auto',
        inputMode: true,
        selectionDatesMode: 'multiple',
        type: "multiple",
        input: true, 
        disableDatesPast: true,
        enableEdgeDatesOnly: true, 
        selectedDates: preselectedDates,  

        onClickDate(self) {
            updateInputValue(self, '#disabled_dates');
        },

        onChangeTime(self) {
            updateInputValue(self, '#disabled_dates');
        }
    });

    disableddated.init();

function updateInputValue(calendarInstance, inputID) { 
    const selectedDates = calendarInstance.context.selectedDates; 
    const datesString = selectedDates.join(', '); 
    $(inputID).val(datesString);
     
}

}

$('#bookingSettings').parsley();
$('#bookingSettings').submit(function(e){
	e.preventDefault()
	$.ajax({
		url: route('save.booking.settings'),
        method: 'POST', 
        data: $(this).serialize(),
		headers: {
			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		},
        success: function(response) {
         if(response.success)
		 {
			Swal.fire({
			icon: 'success',
			title: 'Yayy',
			text: 'Settings Saved'
		  });
		 }
        },
        error: function(error) {
            console.error('Error fetching most booked vehicles:', error); 
        }
	});
});
 



/*-------------------------------------------
        UPLOAD SITEMAP SETTINGS
---------------------------------------------*/


$('#sitemapUploadForm').on('submit', function(e) {
    e.preventDefault();

    const {element} = HSFileUpload.getInstance('#sitemap-upload-container', true);
    const { dropzone } = element;

    if (dropzone.files.length < 1) {
        Swal.fire({
            icon: 'warning',
            title: 'Missing Sitemap',
            text: 'Please upload a sitemap.xml file'
        });
        return;
    }

    const formData = new FormData();
    const sitemapFile = dropzone.getAcceptedFiles()[0];
    formData.append('file', sitemapFile);

    const submitBtn = $(this).find('button[type="submit"]');
    const originalBtnText = submitBtn.html();
    submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Uploading...');

    $.ajax({
        url: route('upload.sitemap.settings'),
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    showConfirmButton: true
                });
                dropzone.removeAllFiles();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message || 'Failed to upload sitemap'
                });
            }
        },
        error: function(xhr) {
            let errorMessage = 'Failed to upload sitemap';
            if (xhr.responseJSON?.message) {
                errorMessage = xhr.responseJSON.message;
            }
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: errorMessage
            });
        },
        complete: function() {
            submitBtn.prop('disabled', false).html(originalBtnText);
        }
    });
});

  
    $('input[name="payment_type"]').change(function() {
        var newType = $(this).val(); 
      
            $.ajax({
                url: route('update.paymenttype.settings'),
                type: 'POST',
                data: {
                    payment_type: newType
                },
                headers: {
                     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                 },
                success: function(response) {
                    if (response.success) {  
                       Swal.fire({
    icon: 'success',
    title: 'Yayy',
    text: 'Payment mode updated to ' + newType.charAt(0).toUpperCase() + newType.slice(1) + ' payment',
    timer: 2000,
    background: '#f8f9fa',
     didOpen: (toast) => {
        toast.style.fontFamily = "'Poppins', sans-serif";
    }
});
                    }
                },
                error: function(xhr) {
                    console.error('Error:', xhr.responseText);  
                }
            });
      
    }); 
/*------------------------------------------------------------
                          BLOG
--------------------------------------------------------------*/
if(document.getElementById('content')) {
 
 tinymce.init({
      selector: '#content', 
      relative_urls: false,
      remove_script_host: false,
      convert_urls: true,
     content_style:
    "@import url('https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Funnel+Display:wght@300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');img { max-width: 100%; height: auto; }",
     onboarding: false,
     branding:false,
      plugins: [ 
        'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'code','image', 'link', 'lists', 'media', 'searchreplace', 'table', 'visualblocks', 'wordcount','fullscreen',
      
       ],
      toolbar: '  undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link code customimageradius image media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat | fullscreen',
      tinycomments_mode: 'embedded',

       font_family_formats:
    " Poppins=Poppins,sans-serif;Funnel=Funnel Display, sans-serif;Vietanam=Be Vietnam Pro, sans-serif;Andale Mono=andale mono,times; Arial=arial,helvetica,sans-serif; Arial Black=arial black,avant garde; Book Antiqua=book antiqua,palatino; Comic Sans MS=comic sans ms,sans-serif; Courier New=courier new,courier; Georgia=georgia,palatino; Helvetica=helvetica; Impact=impact,chicago; Symbol=symbol; Tahoma=tahoma,arial,helvetica,sans-serif; Terminal=terminal,monaco; Times New Roman=times new roman,times; Trebuchet MS=trebuchet ms,geneva; Webdings=webdings; Wingdings=wingdings,zapf dingbats",

    automatic_uploads: true,  
    file_picker_types: 'image',
   images_upload_handler: function (blobInfo, progress) {
    return new Promise((resolve, reject) => {
        const formData = new FormData();
        formData.append('file', blobInfo.blob(), 'img_' + Date.now() + '.jpg');
         
        
        fetch(route('upload.blog.image'), {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (progress) {
                progress(100);
            }
            
            if (data.success) {
                // Use the full URL if provided, otherwise construct it
                const imageUrl = data.url || '/storage/' + data.path;
                resolve(imageUrl);
            } else {
                reject(data.error || 'Upload failed');
            }
        })
        .catch(error => {
            console.error('Upload error:', error);
            reject(error.message || 'Upload failed');
        });
    });
},
   setup: function (editor) {
    editor.ui.registry.addButton('customimageradius', { 
      icon:'edit-image',
      tooltip: 'Edit Image Border Radius',
      onAction: function () {
        const selectedImg = editor.selection.getNode();
        if (selectedImg.tagName === 'IMG') {
          editor.windowManager.open({
            title: 'Image Border Radius',
            body: {
              type: 'panel',
              items: [{
                type: 'input',
                name: 'radius',
                label: 'Radius (e.g., 5px or 50%)',
                value: selectedImg.style.borderRadius || '0',
              }]
            },
            buttons: [
              {
                type: 'cancel',
                text: 'Cancel'
              },
              {
                type: 'submit',
                text: 'Apply',
                primary: true
              }
            ],
            onSubmit: function (api) {
              const radius = api.getData().radius;
              editor.dom.setStyle(selectedImg, 'border-radius', radius);
              api.close();
            }
          });
        } else {
          editor.notificationManager.open({
            text: 'Please select an image first!',
            type: 'warning',
            timeout: 3000
          });
        }
      }
    });
  },
    
  });
 
  $("#createBlog").parsley();
   
  $('#createBlog').on('submit', function(e) {
    e.preventDefault();
 
    if (!$(this).parsley().isValid()) {
        return;
    }
 
    const {element} = HSFileUpload.getInstance('#hs-blog-thumbnail-upload', true);
    const { dropzone } = element;

    if (dropzone.files.length < 1) {
        Swal.fire({
            icon: 'warning',
            title: 'Missing Thumbnail',
            text: 'Please upload a blog thumbnail image'
        });
        return;
    }
 
    const content = tinymce.get('content').getContent();
    if (!content.trim() || content.trim() === '<p></p>') {
        Swal.fire({
            icon: 'warning',
            title: 'Content Required',
            text: 'Please add some content to your blog post'
        });
        return;
    }
 
    const form = this;
    const formData = new FormData(form);
    const thumbnailFile = dropzone.getAcceptedFiles()[0];
    formData.append('thumbnail', thumbnailFile);
     
    formData.set('content', content);
 
    const submitBtn = $(form).find('button[type="submit"]');
    const originalBtnText = submitBtn.html();
    submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
 
    $.ajax({
        url: route('posts.store'),
        type: 'POST',
        data: formData,
        dataType:'JSON',
        processData: false,
        contentType: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                 Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message, 
                    showConfirmButton: true
                }) 
                $('#createBlog')[0].reset();
                tinyMCE.activeEditor.setContent('');
                dropzone.removeAllFiles();  
               
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message || 'An error occurred while saving the post'
                });
            }
        },
        error: function(xhr) {
            let errorMessage = 'An error occurred while saving the post';
            
            if (xhr.status === 422) { 
                const errors = xhr.responseJSON?.errors;
                if (errors) {
                    const firstError = Object.values(errors)[0];
                    errorMessage = Array.isArray(firstError) ? firstError[0] : firstError;
                }
            } else if (xhr.responseJSON?.message) {
                errorMessage = xhr.responseJSON.message;
            } else if (xhr.statusText) {
                errorMessage = xhr.statusText;
            }
            
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: errorMessage
            });
            
            console.error('Form submission error:', xhr);
        },
        complete: function() {
            submitBtn.prop('disabled', false).html(originalBtnText);
        }
    });
  });
}
if(document.getElementById('blogs-datatable')){ 

	const blogsDataTable = new HSDataTable('#blogs-datatable',{
		processing: true,
		serverSide: true,
		ajax: {
			url: route("bloglist.data"),
            method: 'POST',
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			}
		},
		"language": {
			 "zeroRecords": getNoRecordsTemplate,
			 "emptyTable" : getNoRecordsTemplate
		},
		columns: [ 
			{ 
				data: 'id', 
				name: 'id',
				orderable: true,
				searchable: false
			}, 
			{ 
				data: 'title',
				name: 'title',
				orderable: true,
				render: function(data, type, row) {
					return data; 
				}
			}, 
			{ 
				data: 'status_badge',
				name: 'status', 
				orderable: true
			}, 
			{ 
				data: 'created_at',
				name: 'created_at',
				className:'group relative',
				orderable: true
			},
            { 
				data: 'action',
				name: 'action', 
				orderable: false
			}
			
		],
		order: [[0, 'desc']],
		columnDefs: [
			{ targets: [2], orderable: false },
			{ className: "whitespace-nowrap border-gray-200 py-3 ps-3 border-r dark:border-neutral-700 text-sm", targets: "_all" }
		]
	});



$(document).on('click', '.delete-blog-btn', function() {
	const id = $(this).attr('id');
	const $button = $(this);

	Swal.fire({
		title: 'Alert',
		text: 'You want to this Blog?',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Yes, delete it!'
	}).then((result) => {
		if (result.isConfirmed) {
			$.ajax({
				url: route('admin.blog.delete', {
					id: id
				}),
				method: 'DELETE',
				dataType: 'JSON',
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				success: function(response) {
				 
					if (response.success) {
						blogsDataTable.dataTable.ajax.reload(); 
						Swal.fire(
							'Deleted!',
							'Blog has been deleted.',
							'success'
						);
						  
					}
				},
				error: function(xhr) {
					Swal.fire(
						'Error!',
						'Error deleting: ' + (xhr.responseJSON?.message || 'Unknown error'),
						'error'
					);
				}
			});
		}
	});
}); 
 


 
}



$("#editBlog").parsley();

$('#editBlog').submit(function(e) {
  e.preventDefault();

  if (!$(this).parsley().isValid()) {
    return;
  }

  const {element} = HSFileUpload.getInstance('#edit-blog-thumbnail-upload', true);
  const { dropzone } = element;

  // Check if content exists
  const content = tinymce.get('content').getContent();
  if (!content.trim() || content.trim() === '<p></p>') {
    Swal.fire({
      icon: 'warning',
      title: 'Content Required',
      text: 'Please add some content to your blog post'
    });
    return;
  }

  const form = this;
  const formData = new FormData(form);
  
 
  if (dropzone.getAcceptedFiles().length > 0) {
    const thumbnailFile = dropzone.getAcceptedFiles()[0];
    formData.append('thumbnail', thumbnailFile);
  }
  
  formData.set('content', content);

  const submitBtn = $(form).find('button[type="submit"]');
  const originalBtnText = submitBtn.html();
  submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');

  $.ajax({
    url:  route('admin.blog.edit'),
    type: 'POST',
    data: formData,
    dataType:'JSON',
    processData: false,
    contentType: false,
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    success: function(response) {
      if (response.success) {
        Swal.fire({
          icon: 'success',
          title: 'Success!',
          text: response.message, 
          showConfirmButton: true
        }).then((result) => {
          if (result.isConfirmed) {
    
          }
        });
      } else {
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: response.message || 'An error occurred while updating the post'
        });
      }
    },
    error: function(xhr) { 
      console.error('Form submission error:', xhr);
    },
    complete: function() {
      submitBtn.prop('disabled', false).html(originalBtnText);
    }
  });
});
 



  

/*------------------------------------------------------------
                        GENERATE REPORT
--------------------------------------------------------------*/
if(document.getElementById('start_date'))
{

const reportStartDate = new Calendar('#start_date', {  
	    selectedTheme: 'light',
	    positionToInput: 'auto',
		inputMode: true,
		type: "default",  
		input: true,

		onClickDate(self) {
			updateInputValue(self, '#start_date');
			self.hide(); 
		},

		onChangeTime(self) {
			updateInputValue(self, '#start_date'); 
		}
});
reportStartDate.init();

const reportEndDate = new Calendar('#end_date', {  
	    selectedTheme: 'light',
	    positionToInput: 'auto',
		inputMode: true,
		type: "default",  
		input: true,

		onClickDate(self) {
			updateInputValue(self, '#end_date');
			self.hide(); 
		},

		onChangeTime(self) {
			updateInputValue(self, '#end_date'); 
		}
});
reportEndDate.init();

function updateInputValue(calendarInstance, inputID) {
	  const selectedDate = calendarInstance.context.selectedDates[0];  
		$(inputID).val(selectedDate);
	}
 

$('#generatePaymentReport').submit(function(e){
    e.preventDefault();
   
    const submitBtn = $(this).find('button[type="submit"]');
    const originalBtnText = submitBtn.html();
    submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Generating...');

     $.ajax({
        url: route('report.payment'),
        type: 'POST',
        data: $(this).serialize(),
        dataType:'JSON', 
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            const audio = new Audio('/sounds/booked.mp3');
            audio.play();  
           const Toast = Swal.mixin({
				toast: true,
				position: "top-end",
				showConfirmButton: false,
				timer: 3000,
				timerProgressBar: true,
				didOpen: (toast) => {
					toast.onmouseenter = Swal.stopTimer;
					toast.onmouseleave = Swal.resumeTimer;
				}
			});
			Toast.fire({
				icon: "success",
				title: "Added To The Queue!"
			});
            $('#generatePaymentReport')[0].reset();
        },
        error: function(xhr) {
             
            console.error('Form submission error:', xhr);
        },
        complete: function() {
            submitBtn.prop('disabled', false).html(originalBtnText);
        }
    });
})
}

/*------------------------------------------------------------
                EXPORTS
--------------------------------------------------------------*/

$('.exportVehiclePdf').click(function(e) {
    e.preventDefault();
    var $btn = $(this);
    var originalHtml = $btn.html();
     
    
    $.ajax({
        url: route('export.vehicle.pdf'),  
        method: 'POST',
         headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        xhrFields: {
            responseType: 'blob'  
        },
        beforeSend: function() {
            $btn.html('<svg class="inline-block" width="18" height="18" stroke="#364153" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg>  Exporting...');
            $btn.prop('disabled', true);
        },
        success: function(data) { 
            var a = document.createElement('a');
            var url = window.URL.createObjectURL(data);
            a.href = url;
            a.download = 'VehicleDetails.pdf';
            document.body.appendChild(a);
            a.click(); 
            window.URL.revokeObjectURL(url);
            document.body.removeChild(a);
        },
        error: function(xhr) {
            console.error('Export failed:', xhr.responseText);
            alert('Failed to export PDF. Please try again.');
        },
        complete: function() { 
            $btn.html(originalHtml);
            $btn.prop('disabled', false);
        }
    });
});



$('.exportUserPdf').click(function(e) {
    e.preventDefault();
    var $btn = $(this);
    var originalHtml = $btn.html();
     
    
    $.ajax({
        url: route('export.user.pdf'),  
        method: 'POST',
         headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        xhrFields: {
            responseType: 'blob'  
        },
        beforeSend: function() {
            $btn.html('<svg class="inline-block" width="18" height="18" stroke="#364153" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><style>.spinner_V8m1{transform-origin:center;animation:spinner_zKoa 2s linear infinite}.spinner_V8m1 circle{stroke-linecap:round;animation:spinner_YpZS 1.5s ease-in-out infinite}@keyframes spinner_zKoa{100%{transform:rotate(360deg)}}@keyframes spinner_YpZS{0%{stroke-dasharray:0 150;stroke-dashoffset:0}47.5%{stroke-dasharray:42 150;stroke-dashoffset:-16}95%,100%{stroke-dasharray:42 150;stroke-dashoffset:-59}}</style><g class="spinner_V8m1"><circle cx="12" cy="12" r="9.5" fill="none" stroke-width="3"></circle></g></svg>  Exporting...');
            $btn.prop('disabled', true);
        },
        success: function(data) { 
            var a = document.createElement('a');
            var url = window.URL.createObjectURL(data);
            a.href = url;
            a.download = 'UserDetails.pdf';
            document.body.appendChild(a);
            a.click(); 
            window.URL.revokeObjectURL(url);
            document.body.removeChild(a);
        },
        error: function(xhr) {
            console.error('Export failed:', xhr.responseText);
            alert('Failed to export PDF. Please try again.');
        },
        complete: function() { 
            $btn.html(originalHtml);
            $btn.prop('disabled', false);
        }
    });
});

$(document).on('click','.downloadCompleteBill', function(){
    const pnr = $(this).attr('id');
     $.ajax({
        url: route('export.completebill.pdf'),  
        method: 'POST', 
        data:{
            pnr:pnr
        },
         headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        context:this,
        xhrFields: {
            responseType: 'blob'  
        },
        beforeSend: function() {
            $(this).html('<div class="animate-spin inline-block size-2.5 mr-1 border-1 border-current border-t-transparent text-white-600 rounded-full" role="status" aria-label="loading"></div>  Generating...');
            $(this).prop('disabled', true);
        },
        success: function(data) { 
            

            var a = document.createElement('a');
            var url = window.URL.createObjectURL(data);
            a.href = url;
            a.download = 'INVOICE_'+pnr;
            document.body.appendChild(a);
            a.click(); 
            window.URL.revokeObjectURL(url);
            document.body.removeChild(a);

        },
        error: function(xhr) {
            console.error('Export failed:', xhr.responseText);
            alert('Failed to export PDF. Please try again.');
        },
        complete: function() { 
            $(this).html($(this).data('text'));
            $(this).prop('disabled', false);
        }
    });
})

/*------------------------------------------------------------
                  MANAGE GOOGLE DRIVE
--------------------------------------------------------------*/
$('#uploadForm').on('submit', function(e) {
    e.preventDefault();
    
    const form = $(this);
    const formData = new FormData(this);
    const submitBtn = $('#submitBtn');
     
    $('#submitBtn').text('Uploading...');
    submitBtn.prop('disabled', true);
    
    $.ajax({
        url: route('drive.upload'),
        type: 'POST',
        data: formData,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        processData: false,
        contentType: false, 
        success: function(response) {
            if (response.success) {
               
                form.trigger('reset');
                
                
            }
        },
        error: function(xhr) {
            const errorMsg = xhr.responseJSON?.error || 'Something went wrong during upload'; 
        },
        complete: function() {
            submitBtn.prop('disabled', false);
              $('#submitBtn').text('Upload');
        }
    });

    
});
/*========================================================== 
                      DOM LOADED END
============================================================ */ 

});
 

console.log = function() {}
 

