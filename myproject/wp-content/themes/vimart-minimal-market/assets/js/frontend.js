jQuery(document).ready(function ($) {
    "use strict";

    var $body = $('body'),
        has_rtl = $body.hasClass('rtl');

    function minimal_market_vertical_menu($elem) {
        var _countLi = 0,
            _verticalMenu = $elem.find('.vertical-menu'),
            _blockNav = $elem.closest('.block-nav-category'),
            _blockTitle = $elem.find('.block-title');

        $elem.each(function () {
            var _dataItem = $(this).data('items') - 1;
            _countLi = $(this).find('.vertical-menu>li').length;

            if (_countLi > (_dataItem + 1)) {
                $(this).addClass('show-button-all');
            }
            $(this).find('.vertical-menu>li').each(function (i) {
                _countLi = _countLi + 1;
                if (i > _dataItem) {
                    $(this).addClass('link-other');
                }
            })
        });
        if (_verticalMenu.length > 0) {
            $(document).on('click', '.open-cate', function (e) {
                _blockNav.find('li.link-other').each(function () {
                    $(this).slideDown();
                });
                $(this).addClass('close-cate').removeClass('open-cate').html($(this).data('closetext'));
                e.preventDefault();
            });
            $(document).on('click', '.close-cate', function (e) {
                _blockNav.find('li.link-other').each(function () {
                    $(this).slideUp();
                });
                $(this).addClass('open-cate').removeClass('close-cate').html($(this).data('alltext'));
                e.preventDefault();
            });
        }
    }
    
    if ($('.block-nav-category').length) {
        minimal_market_vertical_menu($('.block-nav-category'));
    }

    $(document).on('keydown', '.header-mobile-menu, .header-search.vimart-minimal-market-dropdown .block-search, .shop-sidebar-filter', function (e) {
        const $menu = $(this);

        if (e.key === 'Escape') {
            $menu.removeClass('open');
            return;
        }

        if (e.key === 'Tab') {
            const $focusable = $menu.find('a, input, button').filter(':visible');
            const first = $focusable.first()[0];
            const last = $focusable.last()[0];
            const active = document.activeElement;

            if (e.shiftKey) {
                if (active === first) {
                    e.preventDefault();
                    $(last).focus();
                }
            }
            else {
                if (active === last) {
                    e.preventDefault();
                    $(first).focus();
                }
            }
        }
    });
    
    $(document).on("click", ".mobile-menu-toggle", function(e) {
        e.preventDefault();
        $('.header-mobile-menu').toggleClass('open');
    });
    function minimal_market_menu_caret() {
        $('.vimart-minimal-market-nav').each(function () {
            var _main = $(this);
            _main.children('.menu-item.menu-item-has-children').each(function () {
                var curent = $(this).find('.sub-menu');
                curent.before('<a href="#" class="caret"></a>');
            });
        });
    }
    if ($('.vimart-minimal-market-nav').length) {
        minimal_market_menu_caret();
    }

    $(document).on("click", ".main-menu-tab", function (e) {
        e.preventDefault();
        $(this).addClass('active');
        $('#main-menu-tab').addClass('active');
        $('.vertical-menu-tab, #vertical-menu-tab').removeClass('active');
    });

    $(document).on("click", ".vertical-menu-tab", function (e) {
        e.preventDefault();
        $(this).addClass('active');
        $('#vertical-menu-tab').addClass('active');
        $('.main-menu-tab, #main-menu-tab').removeClass('active');
    });

    $(document).on("click", ".mobile-menu-clone .caret", function (e) {
        e.preventDefault();
        let $this = $(this);
        let titleText = $this.siblings("a").text();
        let $menuItem = $this.closest(".menu-item");
        let $subMenu = $this.closest(".sub-menu");
        let $mobileMenuTitle = $this.closest(".mobile-menu-inner").siblings(".mobile-menu-title");
        $menuItem.toggleClass("show-sub-menu");
        $mobileMenuTitle.addClass('active');
        if($this.hasClass("active")) {
            if($subMenu.length) {
                titleText = $subMenu.siblings("a").text();
            } else {
                $mobileMenuTitle.removeClass('active');
            }
        }
        $mobileMenuTitle.text(titleText);
        $this.toggleClass("active");
    });

    function minimal_market_clone_menu(sourceSelector, targetSelector) {
        let $menu = $(sourceSelector).first();
        if ($menu.length && !$(targetSelector + ' .mobile-menu-clone').length) {
            let $clone = $menu.clone(false);
            $clone.removeAttr('id');
            $clone.find('.menu-item[id]').removeAttr('id');

            $(targetSelector).append(
                $('<div class="mobile-menu-clone"></div>').append($clone)
            );
        }
    }
    minimal_market_clone_menu('.vimart-minimal-market-nav.main-menu', '#main-mobile-menu');
    minimal_market_clone_menu('.vimart-minimal-market-nav.vertical-menu', '#vertical-mobile-menu');

    $('.header .menu-item, .vertical-wrapper.block-nav-category').on('mouseout', function () {
        $(this).removeClass('focus')
    });

    $('.header .menu-item > a, .vertical-wrapper.block-nav-category .block-title').on('focus', function () {
        var $anchor = $(this);

        $('.focus').each(function () {
            var $el = $(this);
            if (!$el.has($anchor).length) {
                $el.removeClass('focus');
            }
        });

        $anchor.parent().addClass('focus');
    });

    // minimal_market_dropdown
    $(document).on('click', function (event) {
        var _target = $(event.target).closest('.vimart-minimal-market-dropdown'),
            _parent = $('.vimart-minimal-market-dropdown');

        if (_target.length > 0) {
            _parent.not(_target).removeClass('open');
            if (
                $(event.target).is('[data-vimart-minimal-market="vimart-minimal-market-dropdown"]') ||
                $(event.target).closest('[data-vimart-minimal-market="vimart-minimal-market-dropdown"]').length > 0
            ) {
                _target.toggleClass('open');
                event.preventDefault();
            }
        } else {
            $('.vimart-minimal-market-dropdown').removeClass('open');
        }
    });

    if ($('.shop-categories-slide').length) {
        var swiper = new Swiper('.shop-categories-slide', {
            slidesPerView: 'auto',
            spaceBetween: 20,
        });
    }
});

jQuery(window).on('load', function() {
  jQuery('body').addClass('loaded');
});