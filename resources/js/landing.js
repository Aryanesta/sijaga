export function landingPage() {
    return {
        scrolled: false,
        showBackToTop: false,
        overHero: true,

        init() {
            this.onScroll();
            this.initReveal();
            this.initCarePath();
        },

        onScroll() {
            const hero = document.getElementById('hero');
            const end = hero ? hero.offsetTop + hero.offsetHeight - 72 : 400;

            this.overHero = window.pageYOffset < end;
            this.scrolled = window.pageYOffset > 24;
            this.showBackToTop = window.pageYOffset > 300;
        },

        scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        initReveal() {
            const elements = this.$root.querySelectorAll('.landing-reveal');

            if (!elements.length) {
                return;
            }

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                elements.forEach((el) => el.classList.add('landing-revealed'));

                return;
            }

            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('landing-revealed');
                            observer.unobserve(entry.target);
                        }
                    });
                },
                { rootMargin: '0px 0px -8% 0px', threshold: 0.12 },
            );

            elements.forEach((el) => observer.observe(el));
        },

        initCarePath() {
            const section = document.getElementById('about');
            const track = section?.querySelector('.landing-path-track');
            const steps = section?.querySelectorAll('.landing-path-step');
            const visual = section?.querySelector('.landing-path-visual');
            const visualImages = visual?.querySelectorAll('.landing-path-visual-img');

            if (!track || !steps?.length) {
                return;
            }

            const total = steps.length;
            const stepRatios = new Map();
            let maxIndex = -1;

            const setActiveVisual = (activeStep) => {
                if (!visual || !visualImages?.length) {
                    return;
                }

                const index = Math.max(0, Math.min(activeStep, total - 1));
                visual.dataset.activeStep = String(index);
                visualImages.forEach((img) => {
                    const imgStep = Number.parseInt(img.dataset.step ?? '0', 10);
                    img.classList.toggle('is-active', imgStep === index);
                });
            };

            const updateProgress = () => {
                const progress = maxIndex < 0 ? 0 : (maxIndex + 1) / total;
                track.style.setProperty('--path-progress', String(progress));
            };

            const pickActiveStep = () => {
                let bestIndex = 0;
                let bestRatio = -1;

                stepRatios.forEach((ratio, index) => {
                    if (ratio > 0 && ratio >= bestRatio) {
                        bestRatio = ratio;
                        bestIndex = index;
                    }
                });

                if (bestRatio <= 0 && maxIndex >= 0) {
                    return maxIndex;
                }

                return bestIndex;
            };

            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            if (reducedMotion) {
                steps.forEach((step) => step.classList.add('is-visible'));
                track.style.setProperty('--path-progress', '1');
                setActiveVisual(0);

                return;
            }

            const isNarrow = window.matchMedia('(max-width: 1023px)').matches;

            const observerOptions = isNarrow
                ? {
                      rootMargin: '0px 0px -8% 0px',
                      threshold: [0, 0.05, 0.15, 0.35],
                  }
                : {
                      rootMargin: '0px 0px -10% 0px',
                      threshold: [0, 0.15, 0.35, 0.55, 0.75, 1],
                  };

            const revealStepsInView = () => {
                const viewportHeight = window.innerHeight;
                const topThreshold = viewportHeight * 0.15;
                const bottomThreshold = viewportHeight * 0.92;

                steps.forEach((step) => {
                    const index = Number.parseInt(step.dataset.step ?? '0', 10);
                    const rect = step.getBoundingClientRect();

                    if (rect.bottom > topThreshold && rect.top < bottomThreshold) {
                        step.classList.add('is-visible');

                        if (index > maxIndex) {
                            maxIndex = index;
                        }
                    }
                });

                updateProgress();
            };

            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        const step = entry.target;
                        const index = Number.parseInt(step.dataset.step ?? '0', 10);

                        if (entry.isIntersecting) {
                            step.classList.add('is-visible');

                            if (index > maxIndex) {
                                maxIndex = index;
                            }
                        }

                        stepRatios.set(index, entry.isIntersecting ? entry.intersectionRatio : 0);
                    });

                    updateProgress();
                    setActiveVisual(pickActiveStep());
                },
                observerOptions,
            );

            steps.forEach((step) => observer.observe(step));
            setActiveVisual(0);

            if (isNarrow) {
                revealStepsInView();

                let scrollTicking = false;

                const onScrollReveal = () => {
                    if (scrollTicking) {
                        return;
                    }

                    scrollTicking = true;

                    window.requestAnimationFrame(() => {
                        revealStepsInView();
                        scrollTicking = false;
                    });
                };

                window.addEventListener('scroll', onScrollReveal, { passive: true });
            }
        },
    };
}

export function landingFooterAccordion() {
    const desktopQuery =
        typeof window !== 'undefined' ? window.matchMedia('(min-width: 1024px)') : null;

    return {
        isDesktop: desktopQuery?.matches ?? false,
        openSections: {},

        init() {
            const mediaQuery = desktopQuery ?? window.matchMedia('(min-width: 1024px)');
            this.isDesktop = mediaQuery.matches;

            mediaQuery.addEventListener('change', (event) => {
                this.isDesktop = event.matches;

                if (event.matches) {
                    this.openSections = {};
                }
            });
        },

        isOpen(key) {
            if (this.isDesktop) {
                return true;
            }

            return Boolean(this.openSections[key]);
        },

        toggle(key) {
            if (this.isDesktop) {
                return;
            }

            const next = !this.openSections[key];
            this.openSections = { ...this.openSections, [key]: next };
        },
    };
}

export function facilityCarousel(slideCount) {
    const count = Number(slideCount) || 1;

    return {
        active: 0,
        slideCount: count,
        autoplayEnabled: true,
        progressEpoch: 0,
        timer: null,
        intervalMs: 5500,

        init() {
            this.autoplayEnabled = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            if (this.autoplayEnabled) {
                this.scheduleNext();
            }
        },

        scheduleNext() {
            this.stopAutoplay();

            if (!this.autoplayEnabled) {
                return;
            }

            this.progressEpoch += 1;

            this.timer = window.setTimeout(() => {
                this.nextSlide();
            }, this.intervalMs);
        },

        stopAutoplay() {
            if (this.timer !== null) {
                window.clearTimeout(this.timer);
                this.timer = null;
            }
        },

        nextSlide() {
            this.active = (this.active + 1) % this.slideCount;
            this.scheduleNext();
        },

        next() {
            this.active = (this.active + 1) % this.slideCount;
            this.scheduleNext();
        },

        prev() {
            this.active = (this.active - 1 + this.slideCount) % this.slideCount;
            this.scheduleNext();
        },

        goTo(index) {
            this.active = index;
            this.scheduleNext();
        },
    };
}
