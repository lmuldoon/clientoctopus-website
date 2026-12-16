import {
	throttle,
	debounce
} from "./__event-utilities";
import {
	gsap
} from "gsap";
import {
	ScrollTrigger
} from "gsap/ScrollTrigger";



export function initAnimations() {

	init();
	setUpHeader();
	setUpFooter();
	animateHero();
	animateElements();
	animatePricingCards();
	animateFlowParagraph();
	initMagneticButtons();

	$('html').removeClass('no-gsap').addClass('gsap');

}

function init() {
	gsap.registerPlugin(ScrollTrigger);

	gsap.config({
		nullTargetWarn: false,
		force3D: false
	});
	gsap.defaults({
		ease: "power2.out",
		duration: 0.75
	});

	ScrollTrigger.config({
		limitCallbacks: true,
	});

	// refresh trigger points for Safari to calculate correct height of footer
	setTimeout(function () {
		ScrollTrigger.refresh();
	}, 1000);
}

function setUpHeader() {
	const $siteHeader = $('#js-site-header');

	function storeHeaderHeight() {
		$('html').css('--header-height', `${Math.ceil($siteHeader.outerHeight(true))}px`);
	}

	storeHeaderHeight();
	$(window).on('resize', debounce(storeHeaderHeight, 150));
	$(window).on('scroll', throttle(storeHeaderHeight, 100));
}

function setUpFooter() {
	const $siteFooter = $('.site-footer');

	function storeFooterHeight() {
		$('html').css('--footer-height', `${Math.ceil($siteFooter.outerHeight(true))}px`);
	}

	storeFooterHeight();
}


// ─── HERO ──────────────────────────────────────────────────────────────────────
// Word-by-word title reveal + eyebrow + subtitle + CTA + image

function animateHero() {
	const h1 = document.querySelector('.hero h1');
	const eyebrow = document.querySelector('.hero__eyebrow');
	const sub = document.querySelector('.hero__lede');
	const actions = document.querySelector('.hero__actions');
	// Scoped to the hero: unscoped, this grabbed the first .browser-frame on pages
	// whose hero has none (e.g. a how-it-works screenshot) and scaled it.
	const heroImg = document.querySelector('.hero .browser-frame');

	// ── Split H1 into word spans ──────────────────────────────────────────────
	if (h1) {
		// Walk text nodes and element nodes separately to preserve .hero__accent span
		function wrapWords(node) {
			if (node.nodeType === Node.TEXT_NODE) {
				const words = node.textContent.split(/(\s+)/);
				const frag = document.createDocumentFragment();
				words.forEach(w => {
					if (!w.trim()) {
						frag.appendChild(document.createTextNode(w));
					} else {
						const outer = document.createElement('span');
						outer.className = 'hero-word';
						const inner = document.createElement('span');
						inner.className = 'hero-word__inner';
						inner.textContent = w;
						outer.appendChild(inner);
						frag.appendChild(outer);
					}
				});
				node.parentNode.replaceChild(frag, node);
			} else if (node.nodeType === Node.ELEMENT_NODE) {
				// Wrap .hero__accent children too
				Array.from(node.childNodes).forEach(wrapWords);
			}
		}

		Array.from(h1.childNodes).forEach(wrapWords);

		const wordInners = h1.querySelectorAll('.hero-word__inner');
		gsap.set(wordInners, { y: '115%' });

		gsap.to(wordInners, {
			y: '0%',
			stagger: 0.055,
			duration: 0.75,
			ease: 'power3.out',
			delay: 0.4
		});
	}

	// ── Eyebrow ───────────────────────────────────────────────────────────────
	if (eyebrow) {
		gsap.from(eyebrow, {
			opacity: 0,
			y: 18,
			duration: 0.6,
			ease: 'power2.out',
			delay: 0.2
		});
	}

	// ── Sub-heading ───────────────────────────────────────────────────────────
	if (sub) {
		gsap.from(sub, {
			opacity: 0,
			y: 22,
			duration: 0.7,
			ease: 'power2.out',
			delay: 0.8
		});
	}

	// ── CTA buttons ───────────────────────────────────────────────────────────
	if (actions) {
		gsap.from(actions.children, {
			opacity: 0,
			y: 16,
			stagger: 0.1,
			duration: 0.6,
			ease: 'power2.out',
			delay: 1
		});
	}

	// ── Hero image ────────────────────────────────────────────────────────────
	if (heroImg) {
		const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

		// Entrance: fade and rise only. Scale belongs to the scroll effect below,
		// so the two never fight over the same property.
		gsap.fromTo(heroImg,
			{ opacity: 0, y: 36 },
			{ opacity: 1, y: 0, duration: 1.1, ease: 'power3.out', delay: 0.55 }
		);

		// Scroll: the screenshot grows to full width as you scroll down, anchored to
		// the bottom of the hero so it stays sitting on the section edge.
		if (!reduceMotion) {
			gsap.fromTo(heroImg,
				{ scale: 1, transformOrigin: '50% 100%' },
				{
					scale: 1.15,
					ease: 'none',
					scrollTrigger: {
						trigger: '.hero',
						start: 'top top',
						end: 'bottom top',
						scrub: 0.4,
					},
				}
			);
		}
	}

	// ── Header drop-in ────────────────────────────────────────────────────────
	const headerInner = document.querySelector('.js-site-header .site-header__inner');
	if (headerInner) {
		gsap.from(headerInner, {
			y: -40,
			opacity: 0,
			duration: 0.9,
			ease: 'power2.out',
			delay: 0.1
		});
	}
}


// ─── SCROLL REVEAL ─────────────────────────────────────────────────────────────

// "The whole thing, in one paragraph": the same masked word rise as the hero heading,
// played once when the paragraph scrolls into view. The step pills rise with the words.
// Without JS, or with reduced motion, the paragraph simply shows as normal.
function animateFlowParagraph() {
	const text = document.querySelector('.flow-paragraph__text');
	if (!text) return;

	// The stylesheet hides every .animated-up child until it is revealed; this paragraph
	// opts out of that reveal (data-split-words), so it has to un-hide itself.
	if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		gsap.set(text, { opacity: 1 });
		return;
	}

	const mask = (child) => {
		const outer = document.createElement('span');
		outer.className = 'hero-word';
		const inner = document.createElement('span');
		inner.className = 'hero-word__inner';
		inner.appendChild(child);
		outer.appendChild(inner);
		return outer;
	};

	Array.from(text.childNodes).forEach((node) => {
		if (node.nodeType === Node.ELEMENT_NODE && node.classList.contains('flow-tag')) {
			const placeholder = document.createComment('');
			node.replaceWith(placeholder);
			placeholder.replaceWith(mask(node));
			return;
		}
		if (node.nodeType !== Node.TEXT_NODE || !node.textContent.trim()) return;
		const frag = document.createDocumentFragment();
		node.textContent.split(/(\s+)/).forEach((part) => {
			if (!part) return;
			frag.appendChild(/^\s+$/.test(part) ? document.createTextNode(part) : mask(document.createTextNode(part)));
		});
		node.replaceWith(frag);
	});

	const inners = text.querySelectorAll('.hero-word__inner');
	gsap.set(inners, { y: '115%' });
	gsap.set(text, { opacity: 1 }); // words are now tucked below their masks, so show the paragraph

	let revealed = false;
	const reveal = () => {
		if (revealed) return;
		revealed = true;
		gsap.to(inners, {
			y: '0%',
			stagger: { amount: 1.4 },
			duration: 0.75,
			ease: 'power3.out',
		});
	};

	// Reveal from either direction. After a refresh the browser restores the scroll
	// position below the paragraph, so scrolling back up enters it from below
	// (onEnterBack), which onEnter alone never caught, leaving the words hidden.
	const trigger = ScrollTrigger.create({
		trigger: text,
		start: 'top 85%',
		end: 'bottom top',
		onEnter: reveal,
		onEnterBack: reveal,
		onLeave: reveal,
	});

	// Loaded already past it (e.g. refresh lower down the page): show it straight away.
	if (window.scrollY > trigger.start) reveal();
}

function animateElements() {

	// Parallax hero image scroll-out
	gsap.utils.toArray(".parallax-up").forEach(item => {
		const overlay = $(item).find('.hero--overlay');
		const img = $(item).find('img');

		gsap.to(overlay, {
			opacity: 1,
			ease: "none",
			scrollTrigger: {
				trigger: item,
				scrub: 0.2,
				start: "top top",
				end: "bottom 20%"
			}
		});

		gsap.to(img, {
			opacity: 0,
			scale: 1.2,
			ease: "none",
			scrollTrigger: {
				trigger: item,
				scrub: 0.2,
				start: "top top",
				end: "bottom 10%"
			}
		});
	});

	// ── .animated — horizontal slide-in ─────────────────────────────────────
	gsap.utils.toArray(".animated").forEach((elem) => {
		const imgs = $(elem).find("img");

		gsap.set(elem.children, { opacity: 0 });

		imgs.each(function () {
			const $img = $(this);
			const isCarousel = $img.closest('.js-card-carousel').length > 0;
			const isHero = $img.closest('.parallax-up').length > 0;
			if (!isCarousel && !isHero) {
				gsap.set($img, { scale: 1.08 });
			}
		});

		ScrollTrigger.create({
			trigger: elem,
			start: "top 90%",
			once: true,
			onEnter: () => {
				gsap.fromTo(
					elem.children,
					{ x: 40, opacity: 0 },
					{ x: 0, opacity: 1, stagger: 0.1, duration: 0.7, ease: 'power2.out', clearProps: "transform, opacity" }
				);

				imgs.each(function () {
					const $img = $(this);
					if (!$img.closest('.js-card-carousel').length) {
						gsap.to($img, { scale: 1, duration: 1, ease: "power2.out", clearProps: "transform" });
					}
				});
			},
			onEnterBack: () => {
				gsap.to(elem.children, { duration: 0.3, opacity: 1, stagger: 0.05 });
			}
		});
	});

	// ── .animated-up — upward fade-in, slightly staggered ───────────────────
	gsap.utils.toArray(".animated-up").forEach((elem) => {
		// Children marked data-split-words run their own word animation
		const children = Array.from(elem.children).filter((child) => !child.hasAttribute('data-split-words'));

		ScrollTrigger.create({
			trigger: elem,
			start: "top 88%",
			once: true,
			immediateRender: false,
			onEnter: () => {
				gsap.fromTo(children,
					{ y: 40, opacity: 0 },
					{
						y: 0, opacity: 1,
						stagger: 0.12,
						duration: 0.75,
						ease: "power3.out",
						clearProps: "transform, opacity"
					}
				);
			},
			onEnterBack: () => {
				gsap.to(children, { opacity: 1, duration: 0.3, stagger: 0.05 });
			}
		});
	});
}


// ─── PRICING CARDS ─────────────────────────────────────────────────────────────
// Custom entrance: Free card slides from left, Pro card from right with a glow pulse

function animatePricingCards() {
	const pricingSection = document.querySelector('.pricing-cards');
	if (!pricingSection) return;

	const [freeCard, proCard] = pricingSection.querySelectorAll('.pricing-card');

	if (!freeCard || !proCard) return;

	gsap.set(freeCard, { opacity: 0, x: -30 });
	gsap.set(proCard, { opacity: 0, x: 30 });

	ScrollTrigger.create({
		trigger: pricingSection,
		start: 'top 78%',
		once: true,
		onEnter: () => {
			const tl = gsap.timeline();

			tl.to(freeCard, {
				opacity: 1, x: 0,
				duration: 0.75, ease: 'power3.out'
			})
			.to(proCard, {
				opacity: 1, x: 0,
				duration: 0.75, ease: 'power3.out'
			}, '-=0.5')
			// Glow pulse on Pro card after it lands
			.fromTo(proCard, {
				boxShadow: '0 0 0 1px rgba(2,172,233,0.08), 0 32px 80px rgba(2,116,165,0.28), 0 8px 24px rgba(0,0,0,0.3)'
			}, {
				boxShadow: '0 0 0 1px rgba(2,172,233,0.25), 0 32px 100px rgba(2,116,165,0.5), 0 8px 24px rgba(0,0,0,0.3)',
				duration: 0.5, ease: 'power2.out', yoyo: true, repeat: 1
			}, '-=0.1');
		}
	});
}


// ─── MAGNETIC BUTTONS ──────────────────────────────────────────────────────────
// Subtle cursor-tracking pull on primary CTA buttons

function initMagneticButtons() {
	const buttons = document.querySelectorAll('.button--primary, .button--nav');

	buttons.forEach(btn => {
		btn.addEventListener('mousemove', (e) => {
			const rect = btn.getBoundingClientRect();
			const cx = rect.left + rect.width / 2;
			const cy = rect.top + rect.height / 2;
			const dx = e.clientX - cx;
			const dy = e.clientY - cy;

			gsap.to(btn, {
				x: dx * 0.18,
				y: dy * 0.18,
				duration: 0.35,
				ease: 'power2.out'
			});
		});

		btn.addEventListener('mouseleave', () => {
			gsap.to(btn, {
				x: 0, y: 0,
				duration: 0.6,
				ease: 'elastic.out(1, 0.55)'
			});
		});
	});
}


export function refreshAnimations() {
	ScrollTrigger.refresh();
}
