/**
 * DecoBlnd Main JavaScript
 *
 * @package DecoBlnd
 */
(function() {
  'use strict';

  var ajaxUrl = (typeof decoblnd_ajax !== 'undefined') ? decoblnd_ajax.url : '/wp-admin/admin-ajax.php';
  var nonce = (typeof decoblnd_ajax !== 'undefined') ? decoblnd_ajax.nonce : '';

  function post(action, data, callback) {
    var fd = new FormData();
    fd.append('action', action);
    fd.append('nonce', nonce);
    if (data) {
      Object.keys(data).forEach(function(k) { fd.append(k, data[k]); });
    }
    var xhr = new XMLHttpRequest();
    xhr.open('POST', ajaxUrl, true);
    xhr.onload = function() {
      if (xhr.status === 200) {
        try { callback(null, JSON.parse(xhr.responseText)); }
        catch(e) { callback(e); }
      } else {
        callback(new Error('Request failed'));
      }
    };
    xhr.send(fd);
  }

  // ============================================
  // CART DRAWER
  // ============================================
  var cartDrawer = document.getElementById('cart-drawer');
  var cartOverlay = document.getElementById('cart-drawer-overlay');
  var cartContent = document.getElementById('cart-drawer-content');

  function openCartDrawer() {
    if (!cartDrawer) return;
    loadCartDrawer();
    cartDrawer.classList.add('open');
    cartOverlay.classList.add('active');
    document.body.classList.add('drawer-open');
  }

  function closeCartDrawer() {
    if (!cartDrawer) return;
    cartDrawer.classList.remove('open');
    cartOverlay.classList.remove('active');
    document.body.classList.remove('drawer-open');
  }

  function loadCartDrawer() {
    if (!cartContent) return;
    post('decoblnd_get_cart', {}, function(err, res) {
      if (!err && res.success) {
        cartContent.innerHTML = res.data.html;
        updateCartCount(res.data.count);
        bindCartDrawerEvents();
      }
    });
  }

  function updateCartCount(count) {
    var badges = document.querySelectorAll('.cart-count');
    badges.forEach(function(b) { b.textContent = count; });
  }

  function bindCartDrawerEvents() {
    var removeBtns = cartContent.querySelectorAll('.cart-item-remove');
    removeBtns.forEach(function(btn) {
      btn.addEventListener('click', function() {
        var key = this.dataset.key;
        post('decoblnd_remove_from_cart', { cart_item_key: key }, function(err, res) {
          if (!err && res.success) {
            loadCartDrawer();
            updateCartCount(res.data.count);
          }
        });
      });
    });

    var minusBtns = cartContent.querySelectorAll('.qty-minus');
    minusBtns.forEach(function(btn) {
      btn.addEventListener('click', function() {
        var wrapper = this.closest('.qty-control');
        var key = wrapper.dataset.key;
        var val = parseInt(wrapper.querySelector('.qty-value').textContent);
        if (val > 1) {
          post('decoblnd_update_cart_qty', { cart_item_key: key, quantity: val - 1 }, function(err, res) {
            if (!err && res.success) {
              loadCartDrawer();
              updateCartCount(res.data.count);
            }
          });
        }
      });
    });

    var plusBtns = cartContent.querySelectorAll('.qty-plus');
    plusBtns.forEach(function(btn) {
      btn.addEventListener('click', function() {
        var wrapper = this.closest('.qty-control');
        var key = wrapper.dataset.key;
        var val = parseInt(wrapper.querySelector('.qty-value').textContent);
        post('decoblnd_update_cart_qty', { cart_item_key: key, quantity: val + 1 }, function(err, res) {
          if (!err && res.success) {
            loadCartDrawer();
            updateCartCount(res.data.count);
          }
        });
      });
    });
  }

  // Cart icon click opens drawer
  document.querySelectorAll('.cart-link, .header-cart a').forEach(function(el) {
    el.addEventListener('click', function(e) {
      e.preventDefault();
      openCartDrawer();
    });
  });

  if (cartOverlay) {
    cartOverlay.addEventListener('click', closeCartDrawer);
  }
  var closeBtn = document.getElementById('cart-drawer-close');
  if (closeBtn) {
    closeBtn.addEventListener('click', closeCartDrawer);
  }

  // ============================================
  // AJAX ADD TO CART (on product pages)
  // ============================================
  document.querySelectorAll('.ajax_add_to_cart, .product_type_simple').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
      var productId = this.dataset.product_id || this.getAttribute('data-product-id');
      if (productId) {
        e.preventDefault();
        post('decoblnd_add_to_cart_drawer', { product_id: productId, quantity: 1 }, function(err, res) {
          if (!err && res.success) {
            updateCartCount(res.data.count);
            openCartDrawer();
          }
        });
      }
    });
  });

  // ============================================
  // WISHLIST
  // ============================================
  document.querySelectorAll('.wishlist-toggle').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      var productId = this.dataset.productId;
      var el = this;
      post('decoblnd_toggle_wishlist', { product_id: productId }, function(err, res) {
        if (!err && res.success) {
          if (res.data.in_wishlist) {
            el.classList.add('active');
            el.querySelector('svg').setAttribute('fill', 'var(--color-maroon)');
          } else {
            el.classList.remove('active');
            el.querySelector('svg').setAttribute('fill', 'none');
          }
          var counts = document.querySelectorAll('.wishlist-count');
          counts.forEach(function(c) { c.textContent = res.data.count; });
        }
      });
    });
  });

  // ============================================
  // QUICK VIEW
  // ============================================
  document.querySelectorAll('.quick-view-trigger').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      var productId = this.dataset.productId;
      post('decoblnd_quick_view', { product_id: productId }, function(err, res) {
        if (!err && res.success) {
          var wrapper = document.createElement('div');
          wrapper.id = 'quick-view-wrapper';
          wrapper.innerHTML = res.data.html;
          document.body.appendChild(wrapper);
          document.body.classList.add('drawer-open');

          var closeBtn = wrapper.querySelector('.quick-view-close');
          if (closeBtn) {
            closeBtn.addEventListener('click', function() {
              wrapper.remove();
              document.body.classList.remove('drawer-open');
            });
          }
          wrapper.addEventListener('click', function(e) {
            if (e.target === wrapper) {
              wrapper.remove();
              document.body.classList.remove('drawer-open');
            }
          });
        }
      });
    });
  });

  // ============================================
  // SMOOTH SCROLL
  // ============================================
  document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
    anchor.addEventListener('click', function(e) {
      var target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  // ============================================
  // LAZY LOAD IMAGES
  // ============================================
  if ('IntersectionObserver' in window) {
    var lazyImages = document.querySelectorAll('img[data-src]');
    var imageObserver = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          var img = entry.target;
          img.src = img.dataset.src;
          if (img.dataset.srcset) img.srcset = img.dataset.srcset;
          img.removeAttribute('data-src');
          img.removeAttribute('data-srcset');
          imageObserver.unobserve(img);
        }
      });
    }, { rootMargin: '50px' });
    lazyImages.forEach(function(img) { imageObserver.observe(img); });
  }

  // ============================================
  // BACK TO TOP
  // ============================================
  var backToTop = document.createElement('button');
  backToTop.innerHTML = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>';
  backToTop.className = 'back-to-top';
  backToTop.setAttribute('aria-label', 'Back to top');
  document.body.appendChild(backToTop);

  window.addEventListener('scroll', function() {
    backToTop.style.display = window.pageYOffset > 400 ? 'flex' : 'none';
  });
  backToTop.addEventListener('click', function() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  // ============================================
  // SEARCH ENHANCEMENT
  // ============================================
  document.querySelectorAll('.header-search input[type="search"]').forEach(function(input) {
    input.addEventListener('focus', function() {
      this.parentElement.classList.add('active');
    });
    input.addEventListener('blur', function() {
      this.parentElement.classList.remove('active');
    });
  });

  // ============================================
  // PRODUCT CARD HOVER
  // ============================================
  if (window.matchMedia('(min-width: 769px)').matches) {
    document.querySelectorAll('.product-card').forEach(function(card) {
      card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-4px)';
      });
      card.addEventListener('mouseleave', function() {
        this.style.transform = '';
      });
    });
  }

  // ============================================
  // HERO CAROUSEL
  // ============================================
  var heroCarousel = document.getElementById('hero-carousel');
  if (heroCarousel) {
    var heroSlides = heroCarousel.querySelectorAll('.hero-slide');
    var heroDots = heroCarousel.querySelectorAll('.hero-dot');
    var heroPrev = heroCarousel.querySelector('.hero-prev');
    var heroNext = heroCarousel.querySelector('.hero-next');
    var heroCurrent = 0;
    var heroTimer;

    function showHeroSlide(n) {
      heroSlides.forEach(function(s) { s.classList.remove('active'); });
      heroDots.forEach(function(d) { d.classList.remove('active'); });
      heroCurrent = (n + heroSlides.length) % heroSlides.length;
      heroSlides[heroCurrent].classList.add('active');
      if (heroDots[heroCurrent]) heroDots[heroCurrent].classList.add('active');
    }

    function nextHeroSlide() { showHeroSlide(heroCurrent + 1); }
    function startHeroTimer() { heroTimer = setInterval(nextHeroSlide, 5000); }
    function resetHeroTimer() { clearInterval(heroTimer); startHeroTimer(); }

    if (heroNext) heroNext.addEventListener('click', function() { nextHeroSlide(); resetHeroTimer(); });
    if (heroPrev) heroPrev.addEventListener('click', function() { showHeroSlide(heroCurrent - 1); resetHeroTimer(); });
    heroDots.forEach(function(dot) {
      dot.addEventListener('click', function() { showHeroSlide(parseInt(this.dataset.index)); resetHeroTimer(); });
    });

    startHeroTimer();
  }

  // ============================================
  // PRODUCT GALLERY
  // ============================================
  var galleryMain = document.getElementById('product-gallery-main');
  var galleryThumbs = document.getElementById('product-gallery-thumbs');
  if (galleryMain && galleryThumbs) {
    var slides = galleryMain.querySelectorAll('.gallery-slide');
    var thumbs = galleryThumbs.querySelectorAll('.thumb-btn');

    function showSlide(index) {
      slides.forEach(function(s) { s.classList.remove('active'); });
      thumbs.forEach(function(t) { t.classList.remove('active'); });
      if (slides[index]) slides[index].classList.add('active');
      if (thumbs[index]) thumbs[index].classList.add('active');
    }

    thumbs.forEach(function(btn) {
      btn.addEventListener('click', function() {
        showSlide(parseInt(this.dataset.index));
      });
    });

    var touchStartX = 0;
    galleryMain.addEventListener('touchstart', function(e) {
      touchStartX = e.touches[0].clientX;
    }, { passive: true });
    galleryMain.addEventListener('touchend', function(e) {
      var diff = touchStartX - e.changedTouches[0].clientX;
      var current = galleryMain.querySelector('.gallery-slide.active');
      var idx = parseInt(current.dataset.index);
      if (Math.abs(diff) > 50) {
        if (diff > 0 && idx < slides.length - 1) showSlide(idx + 1);
        else if (diff < 0 && idx > 0) showSlide(idx - 1);
      }
    }, { passive: true });
  }

  // ============================================
  // PRODUCT TABS
  // ============================================
  var tabsNav = document.querySelector('.tabs-nav');
  if (tabsNav) {
    tabsNav.querySelectorAll('.tab-btn').forEach(function(btn) {
      btn.addEventListener('click', function() {
        var tab = this.dataset.tab;
        tabsNav.querySelectorAll('.tab-btn').forEach(function(b) { b.classList.remove('active'); });
        this.classList.add('active');
        document.querySelectorAll('.tab-content').forEach(function(c) { c.classList.remove('active'); });
        var target = document.querySelector('[data-tab-content="' + tab + '"]');
        if (target) target.classList.add('active');
      });
    });
  }

})();
