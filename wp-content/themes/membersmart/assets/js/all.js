// Video block - play video
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll("[data-modal-video]").forEach(btn => {
        btn.addEventListener("click", function() {
            const videoUrl = btn.dataset.modalVideo;
            const wrap = btn.closest(".video-wrapper");

            if (!videoUrl || !wrap) return;

            const videoId = youtubeParser(videoUrl);
            if (!videoId) return;

            wrap.innerHTML = `
                <iframe 
                    width="560" 
                    height="315" 
                    style="z-index: 9999; height: 100%; width: 100%; position: absolute; top: 0; left: 0;"
                    src="https://www.youtube.com/embed/${videoId}?autoplay=1" 
                    title="YouTube video player" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe>`;
        });
    });
});

// Get youtube link
function youtubeParser(url) {
    const regExp = /(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/;
    const match = url.match(regExp);
    return match ? match[1] : null;
}

// Tailored Benefits for Your Industry - switch content
document.addEventListener("DOMContentLoaded", function () {
    const buttons = document.querySelectorAll(".tailored-benefits-switch-button");
    const contents = {
        associations: document.getElementById("associations-content"),
        nonprofits: document.getElementById("nonprofits-content")
    };

    if (buttons.length > 0) {
        buttons[0].classList.add("active");
    }

    buttons.forEach(button => {
        button.addEventListener("click", function () {
            const target = this.getAttribute("data-target");

            Object.values(contents).forEach(content => content.style.display = "none");
            contents[target].style.display = "block";

            buttons.forEach(btn => btn.classList.remove("active"));
            this.classList.add("active");
        });
    });
});

// FAQ Page accordion
document.addEventListener("DOMContentLoaded", function() {
    const accordionHeaders = document.querySelectorAll(".accordion-header");

    accordionHeaders.forEach(header => {
        header.addEventListener("click", function() {
            const accordionItem = this.parentElement;
            const isExpanded = this.getAttribute("aria-expanded") === "true";

            this.setAttribute("aria-expanded", !isExpanded);
            accordionItem.setAttribute("aria-expanded", !isExpanded);

            const content = this.nextElementSibling;
            content.style.maxHeight = isExpanded ? null : content.scrollHeight + "px";

            if (!isExpanded) {
                accordionItem.style.backgroundColor = "#EFF2F6";
                this.style.backgroundColor = "#EFF2F6";
            } else {
                accordionItem.style.backgroundColor = "#FFFFFF";
                this.style.backgroundColor = "#FFFFFF";
            }
        });
    });
});


// SLIDER
const slides = document.querySelectorAll('.slide-item');
const sliderContainer = document.querySelector('.slider-container');
if (sliderContainer) {
    let currentIndex = 1;
    const maxVisibleSlides = 5;
    
    function updateSlides() {
        const totalSlides = slides.length;
    
        slides.forEach((slide) => {
            slide.classList.remove('active', 'left', 'right', 'left-left', 'right-right');
            slide.style.display = 'none';
        });
    
        for (let i = 0; i < Math.min(maxVisibleSlides, totalSlides); i++) {
            const index = (currentIndex - 1 + i + totalSlides) % totalSlides; 
            const slide = slides[index];
    
            if (i === 0) {
                slide.classList.add('left');
            } else if (i === 1) {
                slide.classList.add('active');
            } else if (i === 2) {
                slide.classList.add('right');
            } else if (i === 3) {
                slide.classList.add('right-right');
            } else if (i === 4) {
                slide.classList.add('left-left');
            }
    
            slide.style.display = 'block';
        }
    }
    
    document.querySelector('.slide-prev-btn').addEventListener('click', () => {
        currentIndex = (currentIndex - 1 + slides.length) % slides.length;
        updateSlides();
    });
    
    document.querySelector('.slide-next-btn').addEventListener('click', () => {
        currentIndex = (currentIndex + 1) % slides.length; 
        updateSlides();
    });
    
    updateSlides();
    
    let startX = 0;
    let isDragging = false;
    
    const swipeThreshold = 120; 
    
    // Mobile (swap)
    sliderContainer.addEventListener('touchstart', (e) => {
        startX = e.touches[0].clientX;
    });
    
    sliderContainer.addEventListener('touchend', (e) => {
        const deltaX = e.changedTouches[0].clientX - startX;
        if (Math.abs(deltaX) > swipeThreshold) { 
            if (deltaX < 0) {
                currentIndex = (currentIndex + 1) % slides.length;
            } else {
                currentIndex = (currentIndex - 1 + slides.length) % slides.length;
            }
            updateSlides();
        }
    });
    
    // Desktop (drag)
    sliderContainer.addEventListener('mousedown', (e) => {
        isDragging = true;
        startX = e.clientX;
    });
    
    sliderContainer.addEventListener('mouseup', (e) => {
        if (!isDragging) return;
        const deltaX = e.clientX - startX;
        if (Math.abs(deltaX) > swipeThreshold) { 
            if (deltaX < 0) {
                currentIndex = (currentIndex + 1) % slides.length;
            } else {
                currentIndex = (currentIndex - 1 + slides.length) % slides.length;
            }
            updateSlides();
        }
        isDragging = false;
    });
    
    sliderContainer.addEventListener('mouseleave', () => {
        isDragging = false;
    });
}

// CONTACT PAGE POPUPS
let contactButtons = [
    { id: 'contact-sales-button', form: '#contact-sales-form' },
    { id: 'contact-support-button', form: '#contact-support-form' },
    { id: 'download-pager-btn', form: '#download-pager-form' },
    { id: 'download-ebook-btn', form: '#download-ebook-form' },
    { id: 'lets-chat-form-btn', form: '#lets-chat-form' }
];

// Function for handling buttons and opening Fancybox
function setupPopupButtons(buttons) {
    buttons.forEach(button => {
        let element = document.getElementById(button.id);
        if (element) {
            element.addEventListener('click', function (e) {
                e.preventDefault();

                Fancybox.show([{ src: button.form, type: "inline" }], {
                    on: {
                        done: () => {
                            setTimeout(() => {
                                handlePhoneInput(); 
                            }, 50);
                        }
                    }
                });
            });
        }
    });
}

setupPopupButtons(contactButtons);

// Function for validating phone number
function handlePhoneInput() {
    const phoneInputs = document.querySelectorAll('input[name="user-phone"]'); 
    phoneInputs.forEach(phoneInput => {
        if (phoneInput) {
            phoneInput.setAttribute('placeholder', 'Phone number*');

            phoneInput.addEventListener('input', function() {
                if (phoneInput.value.length === 1 && phoneInput.value !== '+') {
                    phoneInput.value = '+' + phoneInput.value;
                }

                if (phoneInput.value.indexOf('+') !== 0) {
                    phoneInput.value = '+' + phoneInput.value.replace(/\+/g, ''); 
                }

                if (phoneInput.value.length > 20) {
                    phoneInput.value = phoneInput.value.slice(0, 20);
                }
            });

            phoneInput.addEventListener('keydown', function(event) {
                if (event.key === 'Backspace' && phoneInput.value === '+') {
                    event.preventDefault();
                }
            });

            phoneInput.setAttribute('pattern', '^[\\+0-9\\-\\s]+$');
            phoneInput.setAttribute('title', 'Please enter a valid phone number with only numbers, spaces, dashes, and a leading +.');
        }
    });
}

// Applying validation to static phone fields
const staticPhoneInput = document.querySelector('input[name="user-phone"]'); 
handlePhoneInput(staticPhoneInput);

function validateEmail(email) {
    var re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
    return re.test(String(email).toLowerCase());
}

// Change color of CF-7 select and validate checkbox and select
document.addEventListener("DOMContentLoaded", function () {
    const select = document.querySelector(".form-contact__input--select select");

    if (select) {
        
        updatePlaceholderVisibility();

        select.addEventListener("change", function () {
            const isDefault = this.selectedIndex === 0;
            this.style.color = isDefault ? "#F9A0AE" : "#0E0F0F";
            const parent = select.closest(".form-contact__input--select");
            parent.style.setProperty("--arrow-color", isDefault ? "#F9A0AE" : "#0E0F0F");

            updatePlaceholderVisibility();
        });

    }

    function updatePlaceholderVisibility() {
        const parent = select.closest(".form-contact__input--select");
        const isDefault = select.selectedIndex === 0;

        const placeholder = parent.querySelector("::before");
        if (!isDefault) {
            parent.style.setProperty('--placeholder-opacity', '0');
            parent.style.setProperty('--placeholder-visibility', 'hidden');
        } else {
            parent.style.setProperty('--placeholder-opacity', '1');
            parent.style.setProperty('--placeholder-visibility', 'visible');
        }
    }
});

// Redirect from contact forms to thank you pages
document.addEventListener('wpcf7mailsent', function( e ) {
    if (e && e.detail && e.detail.contactFormId)
    {
        switch (e.detail.contactFormId)
        {
            case 215:
                window.location.replace('/thank-you-sales/');
                break;
            case 226:
                window.location.replace('/thank-you-support/');
                break;
            case 624:
            case 954:
            case 1035:
            case 1036:
                window.location.replace('/thank-you-ebook/');
                break;
            case 621:
                window.location.replace('/thank-you-pager/');
                break;
            case 584:
                window.location.replace('/thank-you-faq/');
                break;
            case 672:
                window.location.replace('/thank-you-lets-chat/');
                break;
            case 371:
                window.location.replace('/thank-you-personalized-demo/');
                break;
        }
    }
}, false);

// For webinar popup
document.addEventListener('DOMContentLoaded', function () {
    if (sessionStorage.getItem('popupShown')) return;

    setTimeout(() => {
        const popup = document.getElementById('webinar-popup');
        if (!popup) return;

        popup.classList.remove('webinar-popup-hidden');
        popup.classList.add('webinar-popup-visible');

        Fancybox.show([{ src: '#webinar-popup', type: 'inline' }]);

        sessionStorage.setItem('popupShown', 'true');
    }, 5000);
});

// For Sticky Popup show ones on a session
document.addEventListener('DOMContentLoaded', function () {
    const banner = document.getElementById('side-banner');

    if (!banner || sessionStorage.getItem('sideBannerClosed')) {
        if (banner) banner.style.display = 'none';
        return;
    }

    const closeBtn = banner.querySelector('.close-banner-btn');

    if (closeBtn) {
        closeBtn.addEventListener('click', function () {
            banner.style.display = 'none';
            sessionStorage.setItem('sideBannerClosed', 'true');
        });
    }
});

// EBOOK POPUPS
document.addEventListener('DOMContentLoaded', () => {
    let ebookPopupButtons = [
        { buttonId: 'popup-ebook-smarter-member-engagement', form: 'ebook-form-smarter-member-engagement' },
        { buttonId: 'popup-ebook-alternative-sources-revenue-for-associations', form: 'ebook-form-alternative-sources-revenue' },
    ];

    ebookPopupButtons.forEach(({buttonId, form}) => {
        let element = document.querySelector(`[data-button-id="${buttonId}"]`);
        if (element) {
            element.addEventListener('click', function (e) {
                e.preventDefault();
                Fancybox.show([{ src: `#${form}`, type: "inline" }]);
            });
        } else {
            console.warn(`Button with data-button-id="${buttonId}" not found`);
        }
    });
});

// INFOGRAPHIC BUTTON - DOWNLOAD FILE
const infographicButton = document.querySelector('[data-button-id="content-library-infographic-button"]');

if (infographicButton) {
    infographicButton.addEventListener('click', function (e) {
        e.preventDefault();

        const fileUrl = 'https://membersmart.ai/wp-content/uploads/2025/06/infographics-scaled.webp';

        const link = document.createElement('a');
        link.href = fileUrl;
        link.download = 'infographics.png';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    });
}



