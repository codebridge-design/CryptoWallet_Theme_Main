document.addEventListener('DOMContentLoaded', function () {
    const header = document.querySelector('.cw-header');
    const burger = document.querySelector('.cw-header__burger');
    const menuLinks = document.querySelectorAll(
        '.cw-header__menu a[href], .cw-footer__menu a[href]'
    );

    function getHeaderOffset() {
        return header ? header.offsetHeight : 0;
    }

    if (header && burger) {
        burger.addEventListener('click', function () {
            header.classList.toggle('is-open');

            const expanded = burger.getAttribute('aria-expanded') === 'true';
            burger.setAttribute('aria-expanded', String(!expanded));
        });
    }

    menuLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            const href = link.getAttribute('href') || '';

            const isAnchor = href.startsWith('#');
            const isLangSwitcherParent = !!link.closest('.pll-parent-menu-item');

            if (!isAnchor || isLangSwitcherParent) {
                return;
            }

            const target = document.querySelector(href);
            if (!target) {
                return;
            }

            e.preventDefault();

            const targetY =
                target.getBoundingClientRect().top +
                window.pageYOffset -
                getHeaderOffset() -
                16;

            window.scrollTo({
                top: targetY,
                behavior: 'smooth'
            });

            if (header && burger) {
                header.classList.remove('is-open');
                burger.setAttribute('aria-expanded', 'false');
            }
        });
    });
});



jQuery(function ($) {
    const $slider = $('.cw-testimonials__slider');
    if ($slider.length) {
        $slider.slick({
            dots: false,
            arrows: true,
            autoplay: false,
            autoplaySpeed: 5000,
            speed: 400,
            adaptiveHeight: true,
            pauseOnHover: true,
            infinite: false,
        });
    }

    $(function () {
        const $header = $('.cw-header');

        function getHeaderOffset() {
            return $header.length ? $header.outerHeight() : 0;
        }

        $('.cw-header__menu').on('click', 'a[href^="#"]', function (e) {
            const href = this.getAttribute('href');

            if (!href || href === '#') return;

            const $target = $(href);
            if (!$target.length) {
                return;
            }

            e.preventDefault();

            const offsetTop = $target.offset().top - getHeaderOffset() - 16;

            $('html, body')
                .stop(true)
                .animate(
                    { scrollTop: offsetTop },
                    1500,
                    'swing'
                );

            if (history.replaceState) {
                history.replaceState(null, '', href);
            }
        });
    });
});
