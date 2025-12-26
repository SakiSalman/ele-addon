(function ($) {
  $(window).on("elementor/frontend/init", function () {
    const SlideBase = elementorModules.frontend.handlers.Base.extend({
      updateTestWidgetContent() {
        const $swiperEl = this.$element.find(".testimonial-swiper");

        if (!$swiperEl.length) return;
        if ($swiperEl.hasClass("swiper-initialized")) return;

        const settings = {
          spaceBetween: 32,
          slidesPerView: 1,
          pagination: {
            el: this.$element.find(".swiper-pagination")[0],
            clickable: true,
          },
          autoplay: {
            delay: 6000,
            disableOnInteraction: false,
          },
        };

        if (this.getElementSettings("slides_per_view")) {
          settings.breakpoints = {
            ...settings,
            ...settings.breakpoints,
            1024: {
              slidesPerView: this.getElementSettings("slides_per_view") || 3,
            },
            768: { slidesPerView: 1 },
          };
        } else {
          settings.breakpoints = {
            ...settings,
            ...settings.breakpoints,
            1024: { slidesPerView: 3 },
            768: { slidesPerView: 1 },
          };
        }

        console.log(
          "navigation enabled",
          this.getElementSettings("show_navigation")
        );
        if (this.getElementSettings("show_navigation") === "yes") {
          settings.navigation = {
            nextEl: this.$element.find(".swiper-button-next")[0],
            prevEl: this.$element.find(".swiper-button-prev")[0],
          };
        } else {
          settings.navigation = false;
        }

        new Swiper($swiperEl[0], {
          ...settings,
        });
      },

      onInit() {
        this.updateTestWidgetContent();
      },

      onElementChange(propertyName) {
        if (
          "some_number" === propertyName ||
          "show_navigation" === propertyName ||
          "slides_per_view" === propertyName
        ) {
          this.updateTestWidgetContent();
        }
      },
    });

    elementorFrontend.hooks.addAction(
      "frontend/element_ready/testimonial_slider.default",
      function ($scope) {
        elementorFrontend.elementsHandler.addHandler(SlideBase, {
          $element: $scope,
        });
      }
    );
  });
})(jQuery);
