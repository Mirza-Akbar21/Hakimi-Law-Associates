/**
 * Hakimi Law Associates — Theme Interactivity & GSAP Animations
 *
 * Content remains visible if JS fails; respects prefers-reduced-motion.
 */
(function () {
	'use strict';

	const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	// 1. GA4 Event Helper
	function trackEvent(eventName, params) {
		if (typeof window.gtag === 'function') {
			window.gtag('event', eventName, params || {});
		}
	}

	document.addEventListener('click', function (e) {
		const link = e.target.closest('a[data-ga-event], a[href^="tel:"]');
		if (!link) return;
		if (link.dataset.gaEvent === 'whatsapp_click') {
			trackEvent('whatsapp_click', { link_url: link.href });
		} else if (link.href && link.href.startsWith('tel:')) {
			trackEvent('phone_click', { phone_number: link.href });
		}
	});

	// 2. Sticky Header Scroll State + Top Scroll Progress Bar
	const header = document.querySelector('[data-hla-header]');
	const progressBar = document.createElement('div');
	progressBar.className = 'hla-scroll-progress';
	progressBar.setAttribute('aria-hidden', 'true');
	document.body.appendChild(progressBar);

	const updateScrollUI = function () {
		const y = window.scrollY;
		if (header) {
			header.classList.toggle('is-scrolled', y > 36);
		}
		const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
		const ratio = maxScroll > 0 ? Math.min(1, Math.max(0, y / maxScroll)) : 0;
		progressBar.style.transform = 'scaleX(' + ratio + ')';
	};
	updateScrollUI();
	window.addEventListener('scroll', updateScrollUI, { passive: true });

	// 2b. Subtle Cursor-Tracking Glow on Cards
	if (!prefersReducedMotion) {
		document.querySelectorAll('.hla-card').forEach((card) => {
			card.addEventListener('pointermove', function (e) {
				const rect = card.getBoundingClientRect();
				card.style.setProperty('--mx', (e.clientX - rect.left) + 'px');
				card.style.setProperty('--my', (e.clientY - rect.top) + 'px');
			});
		});
	}

	// 2c. Active Pillar Highlighting on Scroll
	const pillars = document.querySelectorAll('.hla-pillar');
	if (pillars.length && 'IntersectionObserver' in window) {
		const pillarIO = new IntersectionObserver(
			(entries) => {
				entries.forEach((entry) => {
					entry.target.classList.toggle('is-active', entry.isIntersecting);
				});
			},
			{ rootMargin: '-35% 0px -45% 0px', threshold: 0.1 }
		);
		pillars.forEach((p) => pillarIO.observe(p));
	}

	// 3. Mobile Drawer (<1200px)
	const drawer = document.getElementById('hla-mobile-drawer');
	const openBtn = document.querySelector('[data-drawer-open]');
	const closeBtn = document.querySelector('[data-drawer-close]');

	function setDrawer(open) {
		if (!drawer) return;
		drawer.classList.toggle('is-open', open);
		drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
		if (openBtn) openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
		document.body.style.overflow = open ? 'hidden' : '';
		if (open && closeBtn) closeBtn.focus();
		if (!open && openBtn) openBtn.focus();
	}

	if (openBtn) openBtn.addEventListener('click', () => setDrawer(true));
	if (closeBtn) closeBtn.addEventListener('click', () => setDrawer(false));

	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') {
			if (drawer && drawer.classList.contains('is-open')) setDrawer(false);
			document.querySelectorAll('[data-mega-parent].is-open').forEach((el) => {
				el.classList.remove('is-open');
				const trigger = el.querySelector('.hla-nav__link');
				if (trigger) trigger.setAttribute('aria-expanded', 'false');
			});
		}
	});

	document.querySelectorAll('[data-drawer-acc]').forEach((btn) => {
		btn.addEventListener('click', function () {
			const expanded = btn.getAttribute('aria-expanded') === 'true';
			btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
			const sub = btn.nextElementSibling;
			if (sub) sub.classList.toggle('is-open', !expanded);
		});
	});

	// 4. Tabs (Documents Required)
	document.querySelectorAll('[data-hla-tabs]').forEach((tabGroup) => {
		const buttons = tabGroup.querySelectorAll('[role="tab"]');
		const panels = tabGroup.querySelectorAll('[role="tabpanel"]');
		buttons.forEach((btn) => {
			btn.addEventListener('click', function () {
				const targetId = btn.getAttribute('aria-controls');
				buttons.forEach((b) => b.setAttribute('aria-selected', 'false'));
				panels.forEach((p) => p.classList.remove('is-active'));
				btn.setAttribute('aria-selected', 'true');
				const target = tabGroup.querySelector('#' + CSS.escape(targetId));
				if (target) target.classList.add('is-active');
			});
		});
	});

	// 5. FAQ Accordion
	document.querySelectorAll('[data-hla-faq-btn]').forEach((btn) => {
		btn.addEventListener('click', function () {
			const expanded = btn.getAttribute('aria-expanded') === 'true';
			btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
			const panel = btn.nextElementSibling;
			if (panel) panel.classList.toggle('is-open', !expanded);
		});
	});

	// 6. Insights Category Filter
	const filterBtns = document.querySelectorAll('[data-insight-filter]');
	const insightCards = document.querySelectorAll('[data-insight-cat]');
	if (filterBtns.length && insightCards.length) {
		filterBtns.forEach((btn) => {
			btn.addEventListener('click', function () {
				const cat = btn.dataset.insightFilter;
				filterBtns.forEach((b) => b.setAttribute('aria-pressed', 'false'));
				btn.setAttribute('aria-pressed', 'true');
				insightCards.forEach((card) => {
					card.style.display = (cat === 'all' || card.dataset.insightCat === cat) ? '' : 'none';
				});
			});
		});
	}

	// 7. Floating WhatsApp: hide when user is interacting with a form
	const waFloat = document.querySelector('.hla-whatsapp-float');
	if (waFloat) {
		const forms = document.querySelectorAll('form.hla-form');
		if ('IntersectionObserver' in window && forms.length) {
			const io = new IntersectionObserver(
				(entries) => {
					const anyVisible = entries.some((entry) => entry.isIntersecting);
					waFloat.classList.toggle('is-hidden-near-form', anyVisible);
				},
				{ threshold: 0.25 }
			);
			forms.forEach((f) => io.observe(f));
		}
	}

	// 8. Calculator Interaction GA4 Event
	const calcSlot = document.querySelector('[data-hla-calculator]');
	if (calcSlot) {
		let fired = false;
		calcSlot.addEventListener('change', () => {
			if (!fired) {
				fired = true;
				trackEvent('calculator_use', { page: window.location.pathname });
			}
		});
		calcSlot.addEventListener('submit', () => {
			trackEvent('calculator_use', { page: window.location.pathname });
		});
	}

	// 9. AJAX Form Submission
	document.querySelectorAll('form[data-hla-form]').forEach((form) => {
		form.addEventListener('submit', async function (e) {
			if (!window.hakimiData || !window.fetch) return;
			e.preventDefault();

			const statusEl = form.querySelector('.hla-form-status');
			const submitBtn = form.querySelector('button[type="submit"]');
			form.querySelectorAll('.hla-field-error').forEach((el) => (el.textContent = ''));
			if (statusEl) statusEl.innerHTML = '';
			if (submitBtn) submitBtn.disabled = true;

			try {
				const fd = new FormData(form);
				fd.append('action', 'hakimi_submit_enquiry');
				const res = await fetch(window.hakimiData.ajaxUrl, {
					method: 'POST',
					body: fd,
					credentials: 'same-origin',
				});
				const json = await res.json();
				if (json.success) {
					if (statusEl) {
						statusEl.innerHTML = '<div class="hla-alert hla-alert--success"></div>';
						statusEl.firstElementChild.textContent = json.data.message;
					}
					form.reset();
					trackEvent('form_submit', { form_type: form.dataset.hlaForm });
				} else {
					const data = json.data || {};
					if (statusEl) {
						statusEl.innerHTML = '<div class="hla-alert hla-alert--error"></div>';
						statusEl.firstElementChild.textContent = data.message || 'Please check your input.';
					}
					if (data.errors) {
						Object.keys(data.errors).forEach((field) => {
							const err = form.querySelector('[data-error-for="' + field + '"]');
							if (err) err.textContent = data.errors[field];
						});
					}
				}
			} catch (err) {
				if (statusEl) {
					statusEl.innerHTML = '<div class="hla-alert hla-alert--error">Unable to submit right now. Please try again.</div>';
				}
			} finally {
				if (submitBtn) submitBtn.disabled = false;
			}
		});
	});

	// 10. GSAP + ScrollTrigger Animations (refined, 0.5-0.8s, ease-out)
	if (!prefersReducedMotion && typeof window.gsap !== 'undefined') {
		try {
			const gsap = window.gsap;
			if (typeof window.ScrollTrigger !== 'undefined') {
				gsap.registerPlugin(window.ScrollTrigger);
			}

			// Hero entrance
			const heroLines = document.querySelectorAll('.hla-hero__line');
			if (heroLines.length) {
				gsap.from(heroLines, {
					y: 28,
					opacity: 0,
					duration: 0.75,
					stagger: 0.1,
					ease: 'power2.out',
					clearProps: 'transform,opacity',
				});
			}
			gsap.from('.hla-hero__copy, .hla-hero__actions', {
				y: 18,
				opacity: 0,
				duration: 0.65,
				delay: 0.2,
				stagger: 0.08,
				ease: 'power2.out',
				clearProps: 'transform,opacity',
			});
			gsap.from('.hla-hero__media img', {
				scale: 1.08,
				duration: 0.8,
				ease: 'power2.out',
				clearProps: 'transform',
			});

			// Card grids 80ms stagger
			document.querySelectorAll('[data-hla-stagger]').forEach((grid) => {
				const items = grid.children;
				if (!items.length) return;
				gsap.from(items, {
					y: 22,
					opacity: 0,
					duration: 0.6,
					stagger: 0.08,
					ease: 'power2.out',
					clearProps: 'transform,opacity',
					scrollTrigger: {
						trigger: grid,
						start: 'top 85%',
						once: true,
					},
				});
			});

			// Two-column sections: clip-path wipe + text slide-up
			document.querySelectorAll('[data-hla-split]').forEach((section) => {
				const media = section.querySelector('.hla-media-wrap');
				const text = section.querySelector('[data-hla-split-text]');
				if (media) {
					gsap.from(media, {
						clipPath: 'inset(0 100% 0 0)',
						duration: 0.75,
						ease: 'power2.out',
						clearProps: 'clipPath',
						scrollTrigger: {
							trigger: section,
							start: 'top 82%',
							once: true,
						},
					});
				}
				if (text) {
					gsap.from(text, {
						y: 24,
						opacity: 0,
						duration: 0.65,
						ease: 'power2.out',
						clearProps: 'transform,opacity',
						scrollTrigger: {
							trigger: section,
							start: 'top 82%',
							once: true,
						},
					});
				}
			});

			// Section headings subtle slide-up on scroll
			document.querySelectorAll('.hla-section__head').forEach((head) => {
				gsap.from(head.children, {
					y: 18,
					opacity: 0,
					duration: 0.6,
					stagger: 0.08,
					ease: 'power2.out',
					clearProps: 'transform,opacity',
					scrollTrigger: {
						trigger: head,
						start: 'top 86%',
						once: true,
					},
				});
			});

			// Process steps connecting line draw
			document.querySelectorAll('.hla-timeline__progress').forEach((line) => {
				gsap.from(line, {
					scaleX: 0,
					duration: 0.8,
					ease: 'power2.out',
					clearProps: 'transform',
					scrollTrigger: {
						trigger: line.parentElement,
						start: 'top 85%',
						once: true,
					},
				});
			});
		} catch (e) {
			// Fail silently; content remains visible.
		}
	}
})();
