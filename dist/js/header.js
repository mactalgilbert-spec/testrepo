
    // Get the header element
    var header = document.getElementById("main-header");

    // Function to handle scroll event
    function handleScroll() {
        // Check if user has scrolled down more than 100px
        if (window.scrollY > 100) {
            // Add class to header to change its background color
            header.classList.add("opaque-header");
        } else {
            // Remove class to make header transparent
            header.classList.remove("opaque-header");
        }
    }

    // Add scroll event listener
    window.addEventListener("scroll", handleScroll);

