
$(document).ready(function(){
    try {
        // Load slides for first tab on page load
        loadSlides(1);

        // Desktop tab click handler
        $('.tab-item').on('click', function(){
            $('.tab-item').removeClass('active');
            $(this).addClass('active');
            let tabId = $(this).data('id');
            loadSlides(tabId);
        });

        // Mobile accordion handler
        $(document).on('click', '.mobile-accordion-header', function(){
            let $header = $(this);
            let $body = $header.next('.mobile-accordion-body');
            let $icon = $header.find('.accordion-icon');

            $('.mobile-accordion-body').not($body).slideUp(300);
            $('.mobile-accordion-header').not($header).removeClass('active');
            $('.mobile-accordion-header').not($header).find('.accordion-icon').text('+');

            $header.toggleClass('active');
            $body.slideToggle(300);

            if($header.hasClass('active')){
                $icon.text('−');
            } else {
                $icon.text('+');
            }

            let $slider = $body.find('.mobile-slider');
            if($header.hasClass('active') && !$slider.hasClass('slick-initialized')){
                setTimeout(function(){
                    $slider.slick({
                        dots: true,
                        arrows: false,
                        infinite: true,
                        autoplay: true,
                        autoplaySpeed: 5000,
                        speed: 300,
                        adaptiveHeight: true
                    });
                }, 350);
            }
        });
    } catch(e) {
        console.error('Error initializing:', e);
    }
});

// Load slides via AJAX and initialize desktop slider
function loadSlides(tabId){
    $.ajax({
        url: 'ajax/get-slider.php',
        method: 'GET',
        data: { tab_id: tabId },
        dataType: 'json',
        success: function(response){
            let slides = response;
            let sliderHtml = '';

            // Build slider HTML
            slides.forEach(function(slide, index){
                sliderHtml += `
                    <div class="slide-item" data-image="${slide.image}">
                        <div class="badge-box">
                            ${slide.badge}
                        </div>
                        <h2>${slide.title}</h2>
                        <a href="#">${slide.button_text}</a>
                    </div>
                `;
            });

            // Destroy existing slider if it exists
            if($('#contentSlider').hasClass('slick-initialized')){
                $('#contentSlider').slick('unslick');
            }

            // Insert new slider content
            $('#contentSlider').html(sliderHtml);

            // Initialize slick carousel
            $('#contentSlider').slick({
                dots: true,
                arrows: false,
                infinite: true,
                autoplay: true,
                autoplaySpeed: 5000,
                speed: 300
            });

            // Update image for first slide
            updateImage();

            // Update image on slide change
            $('#contentSlider').on('afterChange', function(event, slick, currentSlide){
                let $currentSlide = $('.slide-item').eq(currentSlide);
                $('#imageBox img').attr(
                    'src',
                    'assets/images/' + $currentSlide.data('image')
                );
            });
        },
        error: function(xhr, status, error){
            console.error('Error loading slides:', error);
            $('#contentSlider').html('<p style="color: red;">Error loading slides</p>');
        }
    });
}

// Update image to first slide's image
function updateImage(){
    let image = $('.slide-item').first().data('image');
    $('#imageBox img').attr('src', 'assets/images/' + image);
}