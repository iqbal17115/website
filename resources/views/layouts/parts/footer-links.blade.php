<!-- Scripts -->
<script src="{{ URL::asset('tyro-trade/') }}/vendor/jquery/jquery.min.js"></script>
<script src="{{ URL::asset('tyro-trade/') }}/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="{{ URL::asset('tyro-trade/') }}/assets/js/owl-carousel.js"></script>
<script src="{{ URL::asset('tyro-trade/') }}/assets/js/animation.js"></script>
<script src="{{ URL::asset('tyro-trade/') }}/assets/js/imagesloaded.js"></script>
<script src="{{ URL::asset('tyro-trade/') }}/assets/js/templatemo-custom.js"></script>

<!-- Bootstrap JS and dependencies -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const mainImageWrapper = document.querySelector('.product-image-wrapper');
        const mainImage = document.getElementById('main-image');

        let isZoomed = false;
        let originX, originY;

        // Handle mini image click
        document.querySelectorAll('.mini-image').forEach(function(miniImage) {
            miniImage.addEventListener('click', function() {
                mainImage.src = this
                    .src; // Change main image source to clicked mini image source
            });
        });

        if (mainImageWrapper) {
            // Toggle zoom on click
            mainImageWrapper.addEventListener('click', function(e) {
                if (isZoomed) {
                    mainImageWrapper.classList.remove('zoom');
                    mainImage.style.transform = 'translate(0, 0) scale(1)';
                    isZoomed = false;
                } else {
                    const rect = mainImage.getBoundingClientRect();
                    originX = e.clientX - rect.left; // X position within the image
                    originY = e.clientY - rect.top; // Y position within the image
                    mainImageWrapper.classList.add('zoom');
                    mainImage.style.transformOrigin =
                        `${(originX / rect.width) * 100}% ${(originY / rect.height) * 100}%`;
                    isZoomed = true;
                }
            });

            // Handle image movement with mouse
            mainImageWrapper.addEventListener('mousemove', function(e) {
                if (isZoomed) {
                    const rect = mainImageWrapper.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    const offsetX = ((x - originX) / rect.width) * 100;
                    const offsetY = ((y - originY) / rect.height) * 100;

                    mainImage.style.transform = `translate(${offsetX}%, ${offsetY}%) scale(2)`;
                }
            });
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        var collapseElement = document.getElementById('categoriesCollapse');
        var toggleIcon = document.getElementById('toggleIcon');

        if (collapseElement) {
            collapseElement.addEventListener('show.bs.collapse', function() {
                toggleIcon.classList.remove('fa-caret-right');
                toggleIcon.classList.add('fa-caret-down');
            });

            collapseElement.addEventListener('hide.bs.collapse', function() {
                toggleIcon.classList.remove('fa-caret-down');
                toggleIcon.classList.add('fa-caret-right');
            });
        }
    });

    window.onload = function() {
        // Function to lazy load images
        function lazyLoad() {
            const lazyImages = document.querySelectorAll('.lazy-load');

            lazyImages.forEach(img => {
                // Load the image only if it's in the viewport
                if (img.getBoundingClientRect().top <= window.innerHeight && img.getBoundingClientRect()
                    .bottom >= 0 && getComputedStyle(img).display !== 'none') {
                    img.src = img.dataset.src;
                    img.classList.remove('lazy-load');
                }
            });
        }

        // Set up an IntersectionObserver to detect when the images are in view
        var options = {
            rootMargin: '0px',
            threshold: 0.1
        };

        var observer = new IntersectionObserver(function(entries, observer) {
            entries.forEach(function(entry) {
                // If the image is in the viewport, load it by setting its `src` attribute to the appropriate URL
                if (entry.isIntersecting) {
                    var image = entry.target;
                    var imageUrl = image.getAttribute('data-src');
                    image.src = imageUrl;
                    image.classList.remove(
                        'lazy-load'
                        ); // Remove the class to prevent the image from being loaded again
                    observer.unobserve(image); // Stop observing the image once it has been loaded
                }
            });
        }, options);

        // Get an array of all the image elements you want to load
        var images = document.getElementsByClassName('lazy-load');

        // Delay the loading of images to ensure full page load first
        setTimeout(function() {
            // Loop through all the image elements and observe them with the IntersectionObserver
            for (var i = 0; i < images.length; i++) {
                var image = images[i];
                observer.observe(image);
            }

            // Also check and load images that are already in view after the delay
            lazyLoad();
        }, 500); // Delay in milliseconds (500ms in this example, adjust as needed)
    };
</script>
