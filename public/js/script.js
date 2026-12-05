
document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll("form[data-terms-consent]")
        .forEach(function (form) {
            const checkbox = form.querySelector("[data-terms-checkbox]");
            if (!checkbox) return;

            const message = "Please accept the Terms and Conditions before submitting.";

            checkbox.addEventListener("invalid", function () {
                checkbox.setCustomValidity(message);
            });

            checkbox.addEventListener("change", function () {
                checkbox.setCustomValidity("");
            });

            form.addEventListener("submit", function (event) {
                if (!checkbox.checked) {
                    event.preventDefault();
                    checkbox.setCustomValidity(message);
                    checkbox.reportValidity();
                }
            });
        });

    /* =====================================
       COMMON TESTIMONIAL SLIDER FUNCTION
    ===================================== */

    function initializeTestimonialSlider(sliderId, dotsId) {

        const slider = document.getElementById(sliderId);
        const dotsContainer = document.getElementById(dotsId);

        // Stop if slider is not available on this page
        if (!slider || !dotsContainer) return null;

        function getSlideWidth() {
            const slide = slider.querySelector(".testimonial-slide");

            if (!slide) return 0;

            const gap = parseFloat(getComputedStyle(slider).gap) || 0;

            return slide.offsetWidth + gap;
        }

        function getMaxScroll() {
            return Math.max(0, slider.scrollWidth - slider.clientWidth);
        }

        function getCurrentIndex() {
            const width = getSlideWidth();

            if (!width) return 0;

            return Math.round(slider.scrollLeft / width);
        }

        function updateDots() {

            const slides = slider.querySelectorAll(".testimonial-slide");
            const width = getSlideWidth();

            if (!slides.length || !width) {
                dotsContainer.innerHTML = "";
                return;
            }

            const maxScroll = getMaxScroll();
            const maxIndex = Math.ceil(maxScroll / width);
            const currentIndex = getCurrentIndex();

            dotsContainer.innerHTML = "";

            for (let i = 0; i <= maxIndex; i++) {

                const dot = document.createElement("button");

                dot.type = "button";
                dot.className =
                    "testimonial-dot" +
                    (i === currentIndex ? " active" : "");

                dot.setAttribute(
                    "aria-label",
                    "Go to testimonial " + (i + 1)
                );

                dot.addEventListener("click", function () {

                    slider.scrollTo({
                        left: Math.min(i * width, maxScroll),
                        behavior: "smooth"
                    });

                });

                dotsContainer.appendChild(dot);
            }
        }

        function move(direction) {

            const width = getSlideWidth();

            if (!width) return;

            const maxScroll = getMaxScroll();

            let nextPosition = slider.scrollLeft + (direction * width);

            if (nextPosition > maxScroll + 5) {
                nextPosition = 0;
            }
            else if (nextPosition < -5) {
                nextPosition = maxScroll;
            }

            slider.scrollTo({
                left: nextPosition,
                behavior: "smooth"
            });
        }

        slider.addEventListener("scroll", updateDots);

        window.addEventListener("resize", updateDots);

        updateDots();

        return {
            move: move,
            update: updateDots
        };
    }


    /* =====================================
       WRITTEN TESTIMONIAL SLIDER
    ===================================== */

    const writtenSlider = initializeTestimonialSlider(
        "testimonialSlider",
        "testimonialDots"
    );

    // Used by existing HTML onclick="moveTestimonial(-1)"
    window.moveTestimonial = function (direction) {

        if (writtenSlider) {
            writtenSlider.move(direction);
        }

    };


    /* =====================================
       VIDEO TESTIMONIAL SLIDER
    ===================================== */

    const videoSlider = initializeTestimonialSlider(
        "videoTestimonialSlider",
        "videoTestimonialDots"
    );

    // Used by HTML onclick="moveVideoTestimonial(-1)"
    window.moveVideoTestimonial = function (direction) {

        if (videoSlider) {
            videoSlider.move(direction);
        }

    };


    /* =====================================
       VIDEO PLAY CONTROL
       Pause other videos when one starts
    ===================================== */

    document.querySelectorAll(".video-testimonial-card video")
        .forEach(function (video) {

            video.addEventListener("play", function () {

                document.querySelectorAll(".video-testimonial-card video")
                    .forEach(function (otherVideo) {

                        if (otherVideo !== video) {
                            otherVideo.pause();
                        }

                    });

            });

        });


    /* =====================================
       MOBILE NAVIGATION
    ===================================== */

    document.querySelectorAll("#mainMenu .nav-link")
        .forEach(function (link) {

            link.addEventListener("click", function () {

                const menu = document.getElementById("mainMenu");

                if (!menu || typeof bootstrap === "undefined") return;

                const instance = bootstrap.Collapse.getInstance(menu);

                if (instance) {
                    instance.hide();
                }

            });

        });


    /* =====================================
       ADMISSION POPUP
    ===================================== */

    const admissionPopup = document.getElementById("admissionPopup");

    window.closeAdmissionPopup = function () {

        if (admissionPopup) {
            admissionPopup.style.display = "none";
        }

        document.body.classList.remove("popup-open");

        setTimeout(function () {
            startCourseAnimation();
        }, 300);

    };

    if (admissionPopup) {

        setTimeout(function () {

            admissionPopup.style.display = "flex";
            document.body.classList.add("popup-open");

        }, 500);

        admissionPopup.addEventListener("click", function (e) {

            if (e.target === admissionPopup) {
                window.closeAdmissionPopup();
            }

        });

    }


    /* =====================================
       COURSE CARD ANIMATION
    ===================================== */

    let courseAnimationStarted = false;

    function startCourseAnimation() {

        if (courseAnimationStarted) return;

        courseAnimationStarted = true;

        const courseCards = document.querySelectorAll(".course-card");

        if (!courseCards.length) return;

        courseCards.forEach(function (card) {
            card.classList.remove("show");
        });

        if (!("IntersectionObserver" in window)) {

            courseCards.forEach(function (card) {
                card.classList.add("show");
            });

            return;
        }

        const observer = new IntersectionObserver(function (entries, obs) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {

                    entry.target.classList.add("show");
                    obs.unobserve(entry.target);

                }

            });

        }, {
            threshold: 0.15
        });

        courseCards.forEach(function (card) {
            observer.observe(card);
        });

    }


    // Start immediately if no admission popup exists
    if (!admissionPopup) {
        startCourseAnimation();
    }

});
 function togglePassword() {
            const password = document.getElementById("password");
            const icon = document.getElementById("eyeIcon");

            if (password.type === "password") {
                password.type = "text";
                icon.classList.replace("bi-eye", "bi-eye-slash");
            } else {
                password.type = "password";
                icon.classList.replace("bi-eye-slash", "bi-eye");
            }
        }

           function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (input.type === "password") {
            input.type = "text";
            icon.classList.replace("bi-eye", "bi-eye-slash");
        } else {
            input.type = "password";
            icon.classList.replace("bi-eye-slash", "bi-eye");
        }
    }

   document.addEventListener("DOMContentLoaded", function () {

    const studentPanel = document.querySelector(".academic-student-panel");

    if (!studentPanel) return;

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                studentPanel.classList.add("image-visible");

                // Animation only once
                observer.unobserve(studentPanel);
            }
        });
    }, {
        threshold: 0.25
    });

    observer.observe(studentPanel);

});