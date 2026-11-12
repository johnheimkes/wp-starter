/**
 * Starter front-end enhancements (no dependencies).
 *
 * Carousels: Group blocks with the "Carousel" or "Slider" block style become
 * horizontally scrolling, snap-aligned tracks with previous/next buttons, dot
 * navigation and arrow-key support. Without JavaScript they still scroll.
 * Add the class "has-autoplay" to advance every 6 seconds (paused on hover and
 * focus, and never for visitors who prefer reduced motion).
 */
(function () {
	'use strict';

	var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	function initCarousel(root) {
		if (root.dataset.starterCarousel) {
			return;
		}
		root.dataset.starterCarousel = '1';

		var slides = Array.prototype.slice.call(root.children);
		if (slides.length < 2) {
			return;
		}

		var track = document.createElement('div');
		track.className = 'starter-carousel__track';
		track.setAttribute('tabindex', '0');
		track.setAttribute('role', 'region');
		track.setAttribute('aria-roledescription', 'carousel');
		track.setAttribute('aria-label', root.getAttribute('aria-label') || 'Carousel');
		slides.forEach(function (slide, i) {
			slide.classList.add('starter-carousel__slide');
			slide.setAttribute('role', 'group');
			slide.setAttribute('aria-roledescription', 'slide');
			slide.setAttribute('aria-label', (i + 1) + ' / ' + slides.length);
			track.appendChild(slide);
		});
		root.appendChild(track);

		var nav = document.createElement('div');
		nav.className = 'starter-carousel__nav';

		function button(dir, label) {
			var b = document.createElement('button');
			b.type = 'button';
			b.className = 'starter-carousel__arrow starter-carousel__arrow--' + dir;
			b.setAttribute('aria-label', label);
			b.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="' +
				(dir === 'prev' ? 'M15 5l-7 7 7 7' : 'M9 5l7 7-7 7') + '" fill="none" stroke="currentColor" stroke-width="1.5"/></svg>';
			return b;
		}

		var prev = button('prev', 'Previous slide');
		var next = button('next', 'Next slide');
		var dots = document.createElement('div');
		dots.className = 'starter-carousel__dots';

		root.appendChild(prev);
		root.appendChild(next);
		root.appendChild(dots);

		function perView() {
			var first = slides[0];
			return Math.max(1, Math.round(track.clientWidth / (first.getBoundingClientRect().width || 1)));
		}

		function pageCount() {
			return Math.max(1, slides.length - perView() + 1);
		}

		function current() {
			var w = slides[0].getBoundingClientRect().width + parseFloat(getComputedStyle(track).columnGap || 0);
			return Math.round(track.scrollLeft / (w || 1));
		}

		function goTo(index) {
			var max = pageCount() - 1;
			if (index < 0) {
				index = max;
			} else if (index > max) {
				index = 0;
			}
			var target = slides[index];
			track.scrollTo({
				left: target.offsetLeft - track.offsetLeft,
				behavior: reduceMotion ? 'auto' : 'smooth'
			});
		}

		function renderDots() {
			dots.innerHTML = '';
			var count = pageCount();
			for (var i = 0; i < count; i++) {
				var d = document.createElement('button');
				d.type = 'button';
				d.className = 'starter-carousel__dot';
				d.setAttribute('aria-label', 'Go to slide ' + (i + 1));
				d.addEventListener('click', goTo.bind(null, i));
				dots.appendChild(d);
			}
			update();
		}

		function update() {
			var i = current();
			Array.prototype.forEach.call(dots.children, function (d, n) {
				d.setAttribute('aria-current', n === i ? 'true' : 'false');
			});
		}

		prev.addEventListener('click', function () { goTo(current() - 1); });
		next.addEventListener('click', function () { goTo(current() + 1); });
		track.addEventListener('scroll', function () { window.requestAnimationFrame(update); }, { passive: true });
		track.addEventListener('keydown', function (e) {
			if (e.key === 'ArrowLeft') { e.preventDefault(); goTo(current() - 1); }
			if (e.key === 'ArrowRight') { e.preventDefault(); goTo(current() + 1); }
		});
		window.addEventListener('resize', renderDots);
		window.addEventListener('load', renderDots);

		// Optional autoplay for sliders: add the class "has-autoplay".
		if (root.classList.contains('has-autoplay') && !reduceMotion) {
			var timer = null;
			var start = function () { timer = window.setInterval(function () { goTo(current() + 1); }, 6000); };
			var stop = function () { window.clearInterval(timer); };
			root.addEventListener('mouseenter', stop);
			root.addEventListener('mouseleave', start);
			root.addEventListener('focusin', stop);
			root.addEventListener('focusout', start);
			start();
		}

		// Count pages once the final (is-ready) layout applies.
		root.classList.add('is-ready');
		renderDots();
	}

	function init() {
		document.querySelectorAll('.is-style-carousel, .is-style-slider').forEach(initCarousel);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
