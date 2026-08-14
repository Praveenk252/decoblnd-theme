/**
 * DecoBlnd Navigation
 *
 * @package DecoBlnd
 */
(function() {
  'use strict';

  var menuToggle = document.querySelector('.menu-toggle');
  var mainNav = document.querySelector('.main-navigation');

  if (menuToggle && mainNav) {
    menuToggle.addEventListener('click', function() {
      var isOpen = mainNav.classList.toggle('open');
      this.setAttribute('aria-expanded', isOpen);
      document.body.classList.toggle('no-scroll');
    });

    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && mainNav.classList.contains('open')) {
        mainNav.classList.remove('open');
        menuToggle.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('no-scroll');
      }
    });

    document.addEventListener('click', function(e) {
      if (mainNav.classList.contains('open') && !mainNav.contains(e.target) && !menuToggle.contains(e.target)) {
        mainNav.classList.remove('open');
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

  if (header) {
    window.addEventListener('scroll', function() {
      if (window.pageYOffset > 80) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }
    });
  }

})();
