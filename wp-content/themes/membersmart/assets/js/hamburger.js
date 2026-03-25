document.addEventListener("DOMContentLoaded", () => {
    const burger = document.querySelector(".burger");
    const mobileMenu = document.querySelector(".mobile-menu");
    const closeMenu = document.querySelector(".close-menu");

    burger.addEventListener("click", () => {
        mobileMenu.classList.add("open");
    });

    closeMenu.addEventListener("click", () => {
        mobileMenu.classList.remove("open");
    });

    const menuItems = document.querySelectorAll('.mobile-menu__list .menu-item-has-children > a');

    menuItems.forEach(link => {
        link.addEventListener('click', function(event) {
            event.preventDefault();
            const parentItem = this.parentElement;
            const subMenu = this.nextElementSibling;

            document.querySelectorAll('.mobile-menu__list .menu-item-has-children').forEach(item => {
                if (item !== parentItem) {
                    item.classList.remove('open');
                    item.querySelector('.sub-menu').style.maxHeight = null;
                }
            });


            if (parentItem.classList.contains('open')) {
                parentItem.classList.remove('open');
                subMenu.style.maxHeight = null;
            } else {
                parentItem.classList.add('open');
                subMenu.style.maxHeight = subMenu.scrollHeight + "px";
            }
        });
    });
});