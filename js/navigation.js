/**
 * DecoBlnd Navigation
 *
 * @package DecoBlnd
 */
(function() {
  'use strict';

  // Mobile menu toggle
  var menuToggle = document.querySelector('.menu-toggle');
  var primaryMenu = document.querySelector('.primary-menu');

  if (menuToggle && primaryMenu) {
    menuToggle.addEventListener('click', function() {
      primaryMenu.classList.toggle('active');
      this.setAttribute('aria-expanded', primaryMenu.classList.contains('active'));
      document.body.classList.toggle('no-scroll');
    });

    // Close menu on escape key
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && primaryMenu.classList.contains('active')) {
        primaryMenu.classList.remove('active');
        menuToggle.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('no-scroll');
      }
    });
  }

  // Dropdown keyboard navigation
  var menuItems = document.querySelectorAll('.primary-menu > li');
  menuItems.forEach(function(item) {
    var link = item.querySelector('a');
    var subMenu = item.querySelector('.sub-menu');

    if (link && subMenu) {
      link.addEventListener('focus', function() {
        item.classList.add('focus');
      });

      link.addEventListener('blur', function() {
        setTimeout(function() {
          if (!item.contains(document.activeElement)) {
            item.classList.remove('focus');
          }
        }, 100);
      });
    }
  });

  // Sticky header scroll behavior
  var header = document.querySelector('.site-header');
  var lastScroll = 0;

  if (header) {
    window.addEventListener('scroll', function() {
      var currentScroll = window.pageYOffset;

      if (currentScroll > 100) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }

      lastScroll = currentScroll;
    });
  }

})();
