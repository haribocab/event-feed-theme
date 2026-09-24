<?php
add_action( 'wp_footer', function () {   if( !is_admin() ) {  ?>
    <script>
        var loadMoreElementsSettings = {
            elementsContainer: "#load-more-elements",
            elementSelector: ".element",
            loadMoreButton: "#load-more-btn",
            initialVisible: 10,
            increment: 10
        };
    </script>
    <script>
        const settings = window.loadMoreElementsSettings;

        const elementsContainer = document.querySelector(settings.elementsContainer);
        const loadMoreButton = document.querySelector(settings.loadMoreButton);

        if(elementsContainer && loadMoreButton) {
            const elements = elementsContainer.querySelectorAll(settings.elementSelector);

            if (elements.length > 0) {
                let visibleCards = settings.initialVisible;

                const showCards = () => {
                    elements.forEach((card, index) => {
                        if (index < visibleCards) {
                            card.style.display = "block";
                            setTimeout(() => {
                                card.classList.add("show");
                            }, 100);
                        }
                    });
                };

                if (visibleCards >= elements.length) {
                    loadMoreButton.style.display = "none";
                }

                loadMoreButton.addEventListener("click", () => {
                    visibleCards += settings.increment;
                    showCards();

                    if (visibleCards >= elements.length) {
                        loadMoreButton.style.display = "none";
                    }
                });

                showCards();
            }
        }
    </script>
    <style>
        #load-more-elements .element {
            display: none;
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }
        #load-more-elements .element.show {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }
        #load-more-btn {
            display: inline-block;
            border-radius: 9999px;
            border-width: 1px;
            --tw-border-opacity: 1;
            border-color: rgb(255 255 255 / var(--tw-border-opacity));
            background-color: transparent;
            padding: 0.5rem 2rem;
            font-weight: 600;
            --tw-text-opacity: 1;
            color: rgb(255 255 255 / var(--tw-text-opacity));
            transition-property: color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter, -webkit-backdrop-filter;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms;
        }
    </style>
<?php  } } );