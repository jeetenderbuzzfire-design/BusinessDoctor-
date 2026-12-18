(() => {
  "use strict";

  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  const finePointer = window.matchMedia("(hover: hover) and (pointer: fine)").matches;
  const progress = document.querySelector(".scroll-progress");
  const parallaxItems = document.querySelectorAll("[data-parallax]");
  const siteHeader = document.querySelector(".site-header");
  const siteNavigation = document.querySelector(".site-nav");
  const navigationToggle = document.querySelector(".nav-toggle");

  // 1. Auto-typing hero headline
  const typewriter = document.querySelector("[data-typewriter]");
  if (typewriter) {
    const text = typewriter.querySelector("[data-typewriter-text]");
    const sizer = typewriter.querySelector(".hero-typing-sizer");
    const liveRegion = typewriter.querySelector("[data-typewriter-live]");
    const phrases = [
      "Build a Stronger Digital Presence.",
      "Accelerate Your Business Growth.",
      "Transform Your Online Success."
    ];

    if (text && sizer && liveRegion) {
      sizer.textContent = phrases[1];
      if (reducedMotion) {
        typewriter.classList.add("is-static");
        text.textContent = phrases[0];
        liveRegion.textContent = phrases[0];
      } else {
        let phraseIndex = 0;
        let characterIndex = 0;
        let deleting = false;
        text.textContent = "";

        const typeNextCharacter = () => {
          const phrase = phrases[phraseIndex];
          if (deleting) {
            characterIndex = Math.max(0, characterIndex - 1);
            text.textContent = phrase.slice(0, characterIndex);
            if (characterIndex === 0) {
              deleting = false;
              phraseIndex = (phraseIndex + 1) % phrases.length;
              window.setTimeout(typeNextCharacter, 220);
              return;
            }
            window.setTimeout(typeNextCharacter, 28);
            return;
          }

          characterIndex += 1;
          text.textContent = phrase.slice(0, characterIndex);
          if (characterIndex === phrase.length) {
            liveRegion.textContent = phrase;
            window.setTimeout(() => {
              deleting = true;
              typeNextCharacter();
            }, 1700);
            return;
          }

          const lastCharacter = phrase.charAt(characterIndex - 1);
          const delay = lastCharacter === " " ? 90 : /[.,!?]/.test(lastCharacter) ? 240 : 52;
          window.setTimeout(typeNextCharacter, delay);
        };

        window.setTimeout(typeNextCharacter, 360);
      }
    }
  }

  // 2. Sticky Header, Animated Mega Menu & Mobile Drawer
  if (siteHeader && siteNavigation && navigationToggle) {
    const megaItem = siteNavigation.querySelector(".nav-mega-item");
    const megaTrigger = siteNavigation.querySelector(".nav-mega-trigger");
    let hoverCloseTimer = null;

    const megaMenu = megaItem ? megaItem.querySelector(".mega-menu") : null;

    const setMegaOpen = (open) => {
      if (!megaItem || !megaTrigger) return;
      megaItem.classList.toggle("is-open", open);
      megaTrigger.setAttribute("aria-expanded", String(open));
      if (megaMenu && window.innerWidth <= 900) {
        megaMenu.style.maxHeight = open ? `${megaMenu.scrollHeight + 36}px` : "0px";
      }
    };

    const closeNavigation = () => {
      siteNavigation.classList.remove("is-open");
      navigationToggle.setAttribute("aria-expanded", "false");
      navigationToggle.setAttribute("aria-label", "Open navigation menu");
      setMegaOpen(false);
    };

    if (megaItem && megaTrigger) {
      megaTrigger.addEventListener("click", (event) => {
        event.stopPropagation();
        const isOpen = megaItem.classList.contains("is-open");
        setMegaOpen(!isOpen);
      });

      window.addEventListener("resize", () => {
        if (megaMenu && window.innerWidth > 900) {
          megaMenu.style.maxHeight = "";
        }
      }, { passive: true });

      if (finePointer) {
        megaItem.addEventListener("pointerenter", () => {
          if (window.innerWidth <= 900) return;
          if (hoverCloseTimer) window.clearTimeout(hoverCloseTimer);
          setMegaOpen(true);
        });
        megaItem.addEventListener("pointerleave", () => {
          if (window.innerWidth <= 900) return;
          hoverCloseTimer = window.setTimeout(() => setMegaOpen(false), 160);
        });
      }
    }

    navigationToggle.addEventListener("click", () => {
      const isExpanded = navigationToggle.getAttribute("aria-expanded") === "true";
      navigationToggle.setAttribute("aria-expanded", String(!isExpanded));
      navigationToggle.setAttribute("aria-label", isExpanded ? "Open navigation menu" : "Close navigation menu");
      siteNavigation.classList.toggle("is-open", !isExpanded);
    });

    siteNavigation.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", (event) => {
        closeNavigation();
        const href = link.getAttribute("href") || "";
        const hashIndex = href.indexOf("#");
        if (hashIndex !== -1) {
          const targetUrl = new URL(link.href, location.href);
          if (targetUrl.origin === location.origin && targetUrl.pathname === location.pathname && targetUrl.hash) {
            const targetEl = document.querySelector(targetUrl.hash);
            if (targetEl) {
              event.preventDefault();
              const headerH = siteHeader ? siteHeader.offsetHeight : 78;
              const tocEl = document.querySelector(".services-toc");
              const tocH = tocEl && targetEl.closest("#capabilities") ? tocEl.offsetHeight + 20 : 20;
              const y = Math.max(0, targetEl.getBoundingClientRect().top + window.scrollY - (headerH + tocH));
              window.scrollTo({ top: y, behavior: reducedMotion ? "auto" : "smooth" });
              history.replaceState(null, "", targetUrl.hash);
              window.dispatchEvent(new CustomEvent("toc:select", { detail: { id: targetUrl.hash.slice(1), targetY: y } }));
            }
          }
        }
      });
    });

    document.addEventListener("pointerdown", (event) => {
      if (!siteHeader.contains(event.target)) {
        closeNavigation();
      } else if (megaItem && !megaItem.contains(event.target)) {
        setMegaOpen(false);
      }
    });

    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape") closeNavigation();
    });

    window.addEventListener("resize", () => {
      if (window.innerWidth > 900) {
        siteNavigation.classList.remove("is-open");
        navigationToggle.setAttribute("aria-expanded", "false");
        setMegaOpen(false);
      }
    }, { passive: true });

    const currentPage = document.body.dataset.page;
    const currentPageLink = siteNavigation.querySelector(`[data-page-link="${currentPage}"]`);
    if (currentPageLink) currentPageLink.setAttribute("aria-current", "page");
  }

  // 3. Scroll Progress, Sticky Elevation & Subtle Scroll Parallax
  const autoParallaxTargets = document.querySelectorAll(".page-hero-aside, .faq-intro-col");
  autoParallaxTargets.forEach((el) => {
    if (!el.hasAttribute("data-parallax")) el.dataset.parallax = "0.028";
  });
  const allParallaxItems = document.querySelectorAll("[data-parallax]");

  let scrollTicking = false;
  const updateScroll = () => {
    const scrollable = document.documentElement.scrollHeight - window.innerHeight;
    const amount = scrollable > 0 ? (window.scrollY / scrollable) * 100 : 0;
    if (progress) progress.style.width = `${amount}%`;
    if (siteHeader) siteHeader.classList.toggle("is-scrolled", window.scrollY > 18);

    if (!reducedMotion && window.scrollY > 0) {
      allParallaxItems.forEach((item) => {
        const bounds = item.getBoundingClientRect();
        const speed = Number(item.dataset.parallax) || 0;
        const rawOffset = (bounds.top + bounds.height / 2 - window.innerHeight / 2) * speed;
        const offset = Math.max(-16, Math.min(16, rawOffset));
        item.style.transform = `translate3d(0, ${-offset.toFixed(2)}px, 0)`;
      });
    } else if (window.scrollY === 0) {
      allParallaxItems.forEach((item) => {
        if (item.style.transform) item.style.transform = "";
      });
    }
    scrollTicking = false;
  };

  window.addEventListener("scroll", () => {
    if (!scrollTicking) {
      scrollTicking = true;
      window.requestAnimationFrame(updateScroll);
    }
  }, { passive: true });
  window.requestAnimationFrame(updateScroll);

  // 4. Interactive 3D Hero Mouse-Responsive Parallax & Perspective Stage
  const heroStage = document.getElementById("hero-3d-stage");
  const heroScene = heroStage ? heroStage.querySelector("[data-hero-scene]") : null;
  if (heroStage && heroScene && !reducedMotion && finePointer) {
    const depthLayers = heroScene.querySelectorAll("[data-depth]");
    let targetX = 0;
    let targetY = 0;
    let currentX = 0;
    let currentY = 0;
    let animatingHero = false;

    const renderHero3D = () => {
      currentX += (targetX - currentX) * 0.08;
      currentY += (targetY - currentY) * 0.08;

      const rotateY = currentX * 8;
      const rotateX = -currentY * 7;
      heroScene.style.transform = `perspective(1350px) rotateX(${rotateX.toFixed(2)}deg) rotateY(${rotateY.toFixed(2)}deg)`;

      depthLayers.forEach((layer) => {
        const depth = Number(layer.dataset.depth) || 20;
        const moveX = currentX * depth * 0.55;
        const moveY = currentY * depth * 0.45;
        layer.style.setProperty("--px", `${moveX.toFixed(2)}px`);
        layer.style.setProperty("--py", `${moveY.toFixed(2)}px`);
      });

      if (Math.abs(targetX - currentX) > 0.002 || Math.abs(targetY - currentY) > 0.002) {
        window.requestAnimationFrame(renderHero3D);
      } else {
        animatingHero = false;
      }
    };

    const kickHeroAnim = () => {
      if (!animatingHero) {
        animatingHero = true;
        window.requestAnimationFrame(renderHero3D);
      }
    };

    heroStage.addEventListener("pointermove", (event) => {
      const bounds = heroStage.getBoundingClientRect();
      targetX = ((event.clientX - bounds.left) / bounds.width - 0.5) * 2;
      targetY = ((event.clientY - bounds.top) / bounds.height - 0.5) * 2;
      kickHeroAnim();
    }, { passive: true });

    heroStage.addEventListener("pointerleave", () => {
      targetX = 0;
      targetY = 0;
      kickHeroAnim();
    });
  }

  // 5. Scroll Reveal (Fade-Up, Slide-In Text, Staggered Cards & Image Reveals)
  document.querySelectorAll(".intro-copy-col .reveal-up, .transformation-copy .reveal-up, .contact-details.reveal-up, .blog-feature-copy").forEach((el) => {
    if (!el.classList.contains("reveal-slide-left")) {
      el.classList.add("reveal-slide-left");
    }
  });
  const revealItems = document.querySelectorAll(".reveal-up, .reveal-slide-left, .reveal-slide-right, .image-reveal");
  const revealVisibleNow = () => {
    const viewBottom = window.innerHeight + 140;
    revealItems.forEach((item) => {
      if (item.classList.contains("is-visible")) return;
      const rect = item.getBoundingClientRect();
      if (rect.top <= viewBottom) {
        item.classList.add("is-visible");
      }
    });
  };

  if ("IntersectionObserver" in window) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
          window.setTimeout(() => {
            if (entry.target.style.transitionDelay) entry.target.style.transitionDelay = "";
          }, 800);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.01, rootMargin: "140px 0px 140px 0px" });

    revealItems.forEach((item) => {
      const parent = item.parentElement;
      if (parent && (item.classList.contains("reveal-up") || item.classList.contains("reveal-slide-left"))) {
        const siblings = Array.from(parent.children).filter((child) =>
          child.classList.contains("reveal-up") || child.classList.contains("reveal-slide-left")
        );
        item.style.transitionDelay = `${Math.min(Math.max(siblings.indexOf(item), 0), 6) * 65}ms`;
      }
      revealObserver.observe(item);
    });
    window.addEventListener("scroll", revealVisibleNow, { passive: true });
    window.addEventListener("hashchange", () => window.setTimeout(revealVisibleNow, 80));
    window.requestAnimationFrame(revealVisibleNow);
  } else {
    revealItems.forEach((item) => item.classList.add("is-visible"));
  }

  // 6. Animated Statistics Counters
  const counters = document.querySelectorAll("[data-count]");
  if (counters.length) {
    const runCounter = (element) => {
      if (element.dataset.counted === "1") return;
      element.dataset.counted = "1";
      const target = Number(element.dataset.count);
      const currentText = element.textContent.trim();
      const prefix = element.dataset.countPrefix || "";
      const suffix = element.dataset.countSuffix || "";
      const decimals = Number(element.dataset.countDecimals) || 0;
      const digits = /^\d+$/.test(currentText) ? currentText.length : 0;
      const formatCount = (value) => `${prefix}${Number(value).toFixed(decimals).padStart(digits, "0")}${suffix}`;

      if (!Number.isFinite(target) || reducedMotion) {
        element.textContent = Number.isFinite(target) ? formatCount(target) : element.dataset.count;
        element.classList.add("is-counted");
        return;
      }

      const startedAt = performance.now();
      const duration = 1280;
      const animate = (now) => {
        const p = Math.min((now - startedAt) / duration, 1);
        const eased = 1 - Math.pow(1 - p, 4);
        element.textContent = formatCount(target * eased);
        if (p < 1) {
          window.requestAnimationFrame(animate);
        } else {
          element.textContent = formatCount(target);
          element.classList.add("is-counted");
        }
      };
      window.requestAnimationFrame(animate);
    };

    if ("IntersectionObserver" in window) {
      const counterObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          runCounter(entry.target);
          observer.unobserve(entry.target);
        });
      }, { threshold: 0.2, rootMargin: "0px 0px -24px 0px" });
      counters.forEach((counter) => counterObserver.observe(counter));
    } else {
      counters.forEach(runCounter);
    }
  }

  // 7. FAQ Accordions (Smooth Single-Open)
  const setFaqItemState = (item, open) => {
    if (!item) return;
    const button = item.querySelector("button");
    const answer = item.querySelector(".faq-answer");
    const icon = button ? button.querySelector("i") : null;
    item.classList.toggle("is-open", open);
    if (button) button.setAttribute("aria-expanded", String(open));
    if (icon) icon.textContent = open ? "−" : "+";
    if (answer) {
      answer.hidden = false;
      answer.setAttribute("aria-hidden", String(!open));
      answer.style.maxHeight = open ? `${answer.scrollHeight + 28}px` : "0px";
    }
  };

  document.querySelectorAll(".faq-item").forEach((item) => {
    const button = item.querySelector("button");
    const isInitiallyOpen = button ? button.getAttribute("aria-expanded") === "true" : false;
    setFaqItemState(item, isInitiallyOpen);
  });

  document.querySelectorAll(".faq-item button").forEach((button) => {
    button.addEventListener("click", () => {
      const item = button.closest(".faq-item");
      const list = item ? item.closest(".faq-list") : null;
      const isExpanded = button.getAttribute("aria-expanded") === "true";

      if (list) {
        list.querySelectorAll(".faq-item.is-open").forEach((openItem) => {
          if (openItem !== item) setFaqItemState(openItem, false);
        });
      }

      setFaqItemState(item, !isExpanded);
    });
  });

  window.addEventListener("resize", () => {
    document.querySelectorAll(".faq-item.is-open .faq-answer").forEach((answer) => {
      answer.style.maxHeight = `${answer.scrollHeight + 28}px`;
    });
  }, { passive: true });

  // 7b. Blog Category Filters & Article Reader
  const blogGrid = document.querySelector(".blog-grid");
  const blogFilters = document.querySelectorAll(".blog-filter");
  const blogCountLabel = document.getElementById("blogCount");

  if (blogGrid && blogFilters.length) {
    const blogCards = Array.from(blogGrid.querySelectorAll(".blog-card"));
    let activeCategory = "all";
    const renderBlogGrid = () => {
      const matching = blogCards.filter((card) => activeCategory === "all" || card.dataset.category === activeCategory);
      let shownCount = 0;

      blogCards.forEach((card) => {
        const isMatch = activeCategory === "all" || card.dataset.category === activeCategory;
        if (isMatch) {
          card.hidden = false;
          card.classList.add("is-visible");
          shownCount += 1;
        } else {
          card.hidden = true;
        }
      });

      if (blogCountLabel) {
        blogCountLabel.textContent = `Showing ${shownCount} of ${matching.length} article${matching.length === 1 ? "" : "s"}`;
      }

    };

    blogFilters.forEach((filterBtn) => {
      filterBtn.addEventListener("click", () => {
        activeCategory = filterBtn.dataset.blogFilter || "all";
        blogFilters.forEach((btn) => {
          const isMatch = btn === filterBtn;
          btn.classList.toggle("is-active", isMatch);
          btn.setAttribute("aria-pressed", String(isMatch));
        });
        renderBlogGrid();
      });
    });

    renderBlogGrid();
  }

  const blogReader = document.getElementById("blogReader");
  if (blogReader) {
    const readerClose = document.getElementById("blogReaderClose");
    const readerCover = document.getElementById("blogReaderCover");
    const readerMeta = document.getElementById("blogReaderMeta");
    const readerTitle = document.getElementById("blogReaderTitle");
    const readerBody = document.getElementById("blogReaderBody");
    let lastReaderFocus = null;

    const closeBlogReader = () => {
      blogReader.classList.remove("is-open");
      blogReader.setAttribute("aria-hidden", "true");
      if (lastReaderFocus && typeof lastReaderFocus.focus === "function") {
        lastReaderFocus.focus();
      }
    };

    const openBlogReader = (container) => {
      if (!container) return;
      const img = container.querySelector("img");
      const meta = container.querySelector(".article-meta");
      const title = container.querySelector("h2, h3");
      const fullContent = container.querySelector(".blog-full-content");

      if (readerCover && img) {
        readerCover.src = img.getAttribute("src") || "";
        readerCover.alt = img.getAttribute("alt") || "";
      }
      if (readerMeta && meta) readerMeta.innerHTML = meta.innerHTML;
      if (readerTitle && title) readerTitle.textContent = title.textContent.trim();
      if (readerBody) {
        readerBody.innerHTML = fullContent ? fullContent.innerHTML : `<p>${container.querySelector("p")?.textContent || ""}</p>`;
      }

      lastReaderFocus = document.activeElement;
      blogReader.classList.add("is-open");
      blogReader.setAttribute("aria-hidden", "false");
      if (readerClose) window.setTimeout(() => readerClose.focus(), 40);
    };

    document.querySelectorAll("[data-blog-read]").forEach((trigger) => {
      trigger.addEventListener("click", (event) => {
        event.preventDefault();
        const card = trigger.closest(".blog-card, .blog-featured");
        openBlogReader(card);
      });
    });

    if (readerClose) readerClose.addEventListener("click", closeBlogReader);
    blogReader.addEventListener("click", (event) => {
      if (event.target === blogReader) closeBlogReader();
    });
    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && blogReader.classList.contains("is-open")) {
        closeBlogReader();
      }
    });
  }

  // 8. Technology Stack Filters
  const technologyFilters = document.querySelectorAll(".technology-filter");
  const technologyCards = document.querySelectorAll(".technology-card");
  technologyFilters.forEach((filter) => {
    filter.addEventListener("click", () => {
      const selectedCategory = filter.dataset.filter;
      technologyFilters.forEach((item) => item.classList.toggle("is-active", item === filter));
      technologyCards.forEach((card) => {
        const visible = selectedCategory === "all" || card.dataset.category === selectedCategory;
        card.hidden = !visible;
        if (visible) card.classList.add("is-visible");
      });
    });
  });

  // 9. Process Timeline Draw
  const timeline = document.querySelector(".timeline");
  if (timeline && "IntersectionObserver" in window) {
    const timelineObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        timeline.classList.add("is-visible");
        observer.unobserve(timeline);
      });
    }, { threshold: 0.2 });
    timelineObserver.observe(timeline);
  }

  // 10. 3D Card Tilt with Specular Spotlight & Magnetic Buttons
  if (!reducedMotion && finePointer) {
    const tiltTargets = new Set(document.querySelectorAll(
      ".tilt-card, .service-box-item, .value-item, .service-card-panel, .related-service-card, .service-showcase-card, .technology-card"
    ));
    tiltTargets.forEach((card) => {
      card.addEventListener("pointermove", (event) => {
        const bounds = card.getBoundingClientRect();
        const x = (event.clientX - bounds.left) / bounds.width;
        const y = (event.clientY - bounds.top) / bounds.height;
        card.style.setProperty("--mx", `${(x * 100).toFixed(1)}%`);
        card.style.setProperty("--my", `${(y * 100).toFixed(1)}%`);
        const isBento = card.classList.contains("bento-card");
        const isLargePanel = card.classList.contains("service-card-panel") || card.classList.contains("service-showcase-card");
        const tiltY = isBento ? 6.5 : isLargePanel ? 3.2 : 4.5;
        const tiltX = isBento ? 5.5 : isLargePanel ? 2.8 : 4;
        card.style.transform = `perspective(1100px) rotateX(${((0.5 - y) * tiltX).toFixed(2)}deg) rotateY(${((x - 0.5) * tiltY).toFixed(2)}deg) translateY(-5px) scale(1.01)`;
      });
      card.addEventListener("pointerleave", () => {
        card.style.transform = "";
      });
    });

    const magneticTargets = new Set(document.querySelectorAll(
      ".magnetic, .bd-cta-btn, .bd-cta-secondary, .home-btn, .banner-cta, .hero-secondary, .service-btn-primary, .nav-cta, .submit-button, .enquiry-submit"
    ));
    magneticTargets.forEach((button) => {
      button.addEventListener("pointermove", (event) => {
        const bounds = button.getBoundingClientRect();
        const x = event.clientX - bounds.left - bounds.width / 2;
        const y = event.clientY - bounds.top - bounds.height / 2;
        button.style.transform = `translate(${(x * 0.11).toFixed(2)}px, ${(y * 0.14 - 2).toFixed(2)}px)`;
      });
      button.addEventListener("pointerleave", () => {
        button.style.transform = "";
      });
    });
  }

  // 11. Contact form submission is handled by assets/js/form-handler.js (real backend).

  // 12. Projects Gallery Drag
  const projectGallery = document.querySelector(".project-gallery");
  if (projectGallery) {
    let pointerStart = 0;
    let initialScroll = 0;
    let dragged = false;
    projectGallery.addEventListener("pointerdown", (event) => {
      if (event.pointerType === "mouse" && event.button !== 0) return;
      pointerStart = event.clientX;
      initialScroll = projectGallery.scrollLeft;
      dragged = false;
      projectGallery.setPointerCapture(event.pointerId);
    });
    projectGallery.addEventListener("pointermove", (event) => {
      if (!projectGallery.hasPointerCapture(event.pointerId)) return;
      const distance = event.clientX - pointerStart;
      if (Math.abs(distance) > 5) dragged = true;
      if (dragged) projectGallery.scrollLeft = initialScroll - distance;
    });
    projectGallery.addEventListener("pointerup", (event) => {
      if (projectGallery.hasPointerCapture(event.pointerId)) projectGallery.releasePointerCapture(event.pointerId);
      if (dragged) {
        projectGallery.classList.add("is-dragging");
        window.setTimeout(() => projectGallery.classList.remove("is-dragging"), 120);
      }
    });
    projectGallery.addEventListener("click", (event) => {
      if (dragged) {
        event.preventDefault();
        event.stopPropagation();
        dragged = false;
      }
    }, true);
  }

  // 13. Smooth Page Transitions
  document.querySelectorAll('a[href$=".html"]').forEach((link) => {
    link.addEventListener("click", (event) => {
      const targetUrl = new URL(link.href, location.href);
      if (targetUrl.origin !== location.origin || targetUrl.pathname === location.pathname) return;
      if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || link.target === "_blank") return;
      const transition = document.querySelector(".page-transition") || document.body.appendChild(document.createElement("div"));
      transition.classList.add("page-transition", "is-active");
      event.preventDefault();
      window.setTimeout(() => { location.href = targetUrl.href; }, reducedMotion ? 0 : 280);
    });
  });

  // 14. Immediate Hero Ready State (Non-blocking Preloader)
  const preloader = document.querySelector(".preloader");
  let loadedFinished = false;
  const finishLoad = () => {
    if (loadedFinished) return;
    loadedFinished = true;
    if (preloader) preloader.classList.add("is-hidden");
    document.body.classList.remove("is-loading");
    document.body.classList.add("is-ready");
    if (location.hash) {
      const targetEl = document.querySelector(location.hash);
      if (targetEl) {
        const headerH = siteHeader ? siteHeader.offsetHeight : 78;
        const tocEl = document.querySelector(".services-toc");
        const tocH = tocEl && targetEl.closest("#capabilities") ? tocEl.offsetHeight + 20 : 20;
        const y = targetEl.getBoundingClientRect().top + window.scrollY - (headerH + tocH);
        window.scrollTo({ top: Math.max(0, y), behavior: "instant" });
      }
    }
    window.requestAnimationFrame(revealVisibleNow);
  };
  finishLoad();

  // 15. Services Page Table of Contents (Smooth Scroll & Active Section Highlight)
  const servicesToc = document.querySelector(".services-toc");
  if (servicesToc) {
    const tocList = servicesToc.querySelector(".services-toc-list");
    const tocLinks = Array.from(servicesToc.querySelectorAll('.services-toc-link[href^="#"]'));
    const tocActiveLabel = document.getElementById("tocActiveLabel");
    const tocEntries = tocLinks
      .map((link) => {
        const id = link.getAttribute("href").slice(1);
        const section = document.getElementById(id);
        return section ? { id, link, section } : null;
      })
      .filter(Boolean);

    if (tocEntries.length) {
      let activeId = "";
      let pinnedId = "";
      let pinnedTargetY = 0;
      let pinnedUntil = 0;
      let tocTicking = false;

      const getTocOffset = (section) => {
        const headerH = siteHeader ? siteHeader.offsetHeight : 78;
        const tocH = section && section.closest("#capabilities") ? servicesToc.offsetHeight + 20 : 20;
        return headerH + tocH;
      };

      const setActiveTocLink = (id) => {
        if (!id || id === activeId) return;
        activeId = id;
        tocEntries.forEach(({ id: entryId, link }) => {
          const isMatch = entryId === id;
          link.classList.toggle("is-active", isMatch);
          if (isMatch) {
            link.setAttribute("aria-current", "location");
            if (tocActiveLabel) {
              tocActiveLabel.textContent = link.dataset.tocTitle || link.textContent.trim();
            }
            if (tocList && tocList.scrollWidth > tocList.clientWidth + 4) {
              const targetLeft = link.offsetLeft - (tocList.clientWidth - link.offsetWidth) / 2;
              tocList.scrollTo({ left: Math.max(0, targetLeft), behavior: reducedMotion ? "auto" : "smooth" });
            }
          } else {
            link.removeAttribute("aria-current");
          }
        });
      };

      const updateActiveToc = () => {
        tocTicking = false;
        const now = performance.now();
        if (pinnedId) {
          if (now < pinnedUntil || Math.abs(window.scrollY - pinnedTargetY) < 110) {
            setActiveTocLink(pinnedId);
            return;
          }
          pinnedId = "";
        }

        const nearBottom = window.scrollY + window.innerHeight >= document.documentElement.scrollHeight - 40;
        if (nearBottom) {
          setActiveTocLink(tocEntries[tocEntries.length - 1].id);
          return;
        }

        let current = tocEntries[0].id;
        for (let i = 0; i < tocEntries.length; i += 1) {
          const entry = tocEntries[i];
          const threshold = getTocOffset(entry.section) + 42;
          if (entry.section.getBoundingClientRect().top <= threshold) {
            current = entry.id;
          } else {
            break;
          }
        }
        setActiveTocLink(current);
      };

      tocEntries.forEach(({ id, link, section }) => {
        link.addEventListener("click", (event) => {
          event.preventDefault();
          const targetY = Math.max(0, section.getBoundingClientRect().top + window.scrollY - getTocOffset(section));
          pinnedId = id;
          pinnedTargetY = targetY;
          pinnedUntil = performance.now() + 900;
          setActiveTocLink(id);
          window.scrollTo({ top: targetY, behavior: reducedMotion ? "auto" : "smooth" });
          history.replaceState(null, "", `#${id}`);
        });
      });

      window.addEventListener("scroll", () => {
        if (!tocTicking) {
          tocTicking = true;
          window.requestAnimationFrame(updateActiveToc);
        }
      }, { passive: true });

      window.addEventListener("hashchange", () => {
        const hashId = location.hash.replace(/^#/, "");
        const match = tocEntries.find((entry) => entry.id === hashId);
        if (match) setActiveTocLink(match.id);
      });

      window.addEventListener("toc:select", (event) => {
        const detail = event.detail || {};
        const match = tocEntries.find((entry) => entry.id === detail.id);
        if (match) {
          pinnedId = match.id;
          pinnedTargetY = Number.isFinite(detail.targetY) ? detail.targetY : window.scrollY;
          pinnedUntil = performance.now() + 900;
          setActiveTocLink(match.id);
        }
      });

      const initialHash = location.hash.replace(/^#/, "");
      const initialMatch = tocEntries.find((entry) => entry.id === initialHash);
      setActiveTocLink(initialMatch ? initialMatch.id : tocEntries[0].id);
    }
  }


  // BUSINESS DOCTOR CHATBOT

  const chatbotWidget = document.querySelector(".chatbot-widget");
  const chatbotToggle = document.getElementById("chatbotToggle");
  const chatbotBox = document.getElementById("chatbotBox");
  const chatbotClose = document.getElementById("chatbotClose");
  const chatForm = document.getElementById("chatForm");
  const chatInput = document.getElementById("chatInput");
  const chatMessages = document.getElementById("chatMessages");

  if (chatbotWidget && chatbotToggle && chatbotBox && chatbotClose &&
      chatForm && chatInput && chatMessages) {

    const setChatOpen = (open, restoreFocus = false) => {
      chatbotWidget.classList.toggle("is-open", open);
      chatbotBox.classList.toggle("active", open);
      chatbotToggle.setAttribute("aria-expanded", String(open));
      chatbotToggle.setAttribute("aria-label", open ? "Close Business Doctor AI assistant" : "Open Business Doctor AI assistant");
      chatbotBox.setAttribute("aria-hidden", String(!open));
      if (open) {
        window.setTimeout(() => chatInput.focus(), 40);
      } else if (restoreFocus) {
        chatbotToggle.focus();
      }
    };

    // TOGGLE CHAT
    chatbotToggle.addEventListener("click", () => {
      const isOpen = chatbotBox.classList.contains("active");
      setChatOpen(!isOpen);
    });

    // CLOSE CHAT
    chatbotClose.addEventListener("click", () => {
      setChatOpen(false, true);
    });

    // ADD MESSAGE
    function addMessage(message, type) {
      const div = document.createElement("div");
      div.className = type + "-message";
      div.textContent = message;
      chatMessages.appendChild(div);
      chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    // BOT REPLIES (Predefined keyword responses)
    function getBotReply(message) {
      const text = message.toLowerCase();

      if (text.includes("service")) {
        return "We offer SEO, PPC, Social Media Marketing, SMO, Web Development, E-Commerce Management, Google Business Profile, Graphic Design, Video Editing, and Product Photography.";
      }

      if (text.includes("seo")) {
        return "Our SEO services help improve website visibility, technical health, and organic search rankings.";
      }

      if (text.includes("price") || text.includes("cost") || text.includes("quote")) {
        return "Our pricing depends on your business requirements. Please reach out via our Contact page for a tailored quote.";
      }

      if (text.includes("contact")) {
        return "You can visit our Contact page or email hello@example.com to send us an enquiry.";
      }

      if (text.includes("hello") || text.includes("hi") || text.includes("hey")) {
        return "Hello! Welcome to Business Doctor. How can I help you today?";
      }

      return "Thanks for your message! Please tell me more about the service you are interested in, or visit our Contact page to speak with our team.";
    }

    // SEND MESSAGE WITH TYPING ANIMATION
    function sendMessage(message) {
      const cleanMessage = message.trim();
      if (!cleanMessage) return;

      addMessage(cleanMessage, "user");

      const typing = document.createElement("div");
      typing.className = "bot-message typing-indicator";
      typing.setAttribute("aria-label", "Typing reply");
      typing.innerHTML = "<span></span><span></span><span></span>";

      chatMessages.appendChild(typing);
      chatMessages.scrollTop = chatMessages.scrollHeight;

      window.setTimeout(() => {
        typing.remove();
        addMessage(getBotReply(cleanMessage), "bot");
      }, 850);
    }

    // INPUT FORM
    chatForm.addEventListener("submit", (event) => {
      event.preventDefault();

      const message = chatInput.value.trim();
      if (!message) return;

      sendMessage(message);
      chatInput.value = "";
      chatInput.focus();
    });

    // QUICK REPLY BUTTONS
    chatbotWidget.querySelectorAll(".chatbot-quick button").forEach((button) => {
      button.addEventListener("click", () => {
        const question = button.dataset.question || button.textContent || "";
        sendMessage(question);
      });
    });

    // ESCAPE TO CLOSE
    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && chatbotBox.classList.contains("active")) {
        setChatOpen(false, true);
      }
    });
  }

  // 16. SHARED ENQUIRY FORM VALIDATION & SUBMISSION + ONCE-PER-PAGE-SESSION POPUP
  const initEnquiryForm = (formEl) => {
    if (!formEl) return;
    const nameInput = formEl.querySelector('[name="name"]');
    const phoneInput = formEl.querySelector('[name="phone"]');
    const emailInput = formEl.querySelector('[name="email"]');
    const serviceSelect = formEl.querySelector('[name="service"]');
    const messageInput = formEl.querySelector('[name="message"]');
    const statusEl = formEl.querySelector(".enquiry-status");
    const submitBtn = formEl.querySelector(".enquiry-submit");

    const setFieldError = (field, message) => {
      if (!field) return;
      const errorEl = field.closest(".enquiry-field")?.querySelector(".enquiry-error");
      field.classList.toggle("is-invalid", Boolean(message));
      field.setAttribute("aria-invalid", String(Boolean(message)));
      if (errorEl) errorEl.textContent = message || "";
    };

    const setFormStatus = (type, text) => {
      if (!statusEl) return;
      statusEl.className = "enquiry-status";
      if (type) statusEl.classList.add(`is-${type}`);
      statusEl.textContent = text || "";
    };

    const validateEnquiry = () => {
      let firstInvalid = null;

      const nameVal = (nameInput?.value || "").trim();
      if (nameVal.length < 2) {
        setFieldError(nameInput, "Please enter your full name (at least 2 characters).");
        firstInvalid = firstInvalid || nameInput;
      } else {
        setFieldError(nameInput, "");
      }

      const phoneVal = (phoneInput?.value || "").trim();
      const phoneDigits = phoneVal.replace(/\D/g, "");
      if (!phoneVal || !/^[\d\s()+-]+$/.test(phoneVal) || phoneDigits.length < 7 || phoneDigits.length > 15) {
        setFieldError(phoneInput, "Please enter a valid phone number (7 to 15 digits).");
        firstInvalid = firstInvalid || phoneInput;
      } else {
        setFieldError(phoneInput, "");
      }

      const emailVal = (emailInput?.value || "").trim();
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(emailVal)) {
        setFieldError(emailInput, "Please enter a valid email address.");
        firstInvalid = firstInvalid || emailInput;
      } else {
        setFieldError(emailInput, "");
      }

      const serviceVal = (serviceSelect?.value || "").trim();
      if (!serviceVal) {
        setFieldError(serviceSelect, "Please select a project enquiry type.");
        firstInvalid = firstInvalid || serviceSelect;
      } else {
        setFieldError(serviceSelect, "");
      }

      if (firstInvalid) {
        setFormStatus("error", "Please fix the highlighted fields above before submitting.");
        firstInvalid.focus();
        return null;
      }

      setFormStatus("", "");
      return {
        name: nameVal,
        phone: phoneVal,
        email: emailVal,
        service: serviceVal,
        message: (messageInput?.value || "").trim(),
        page: location.href
      };
    };

    [nameInput, phoneInput, emailInput, serviceSelect].forEach((field) => {
      if (!field) return;
      const evt = field.tagName === "SELECT" ? "change" : "input";
      field.addEventListener(evt, () => {
        setFieldError(field, "");
        if (statusEl?.classList.contains("is-error")) setFormStatus("", "");
      });
    });

    formEl.addEventListener("submit", async (event) => {
      event.preventDefault();
      const payload = validateEnquiry();
      if (!payload) return;

      const endpoint = (formEl.dataset.endpoint || formEl.getAttribute("action") || "").trim();
      if (!endpoint) {
        setFormStatus(
          "warning",
          "Validation passed, but no enquiry backend or form endpoint is connected yet. Add your Formspree, Web3Forms, or API endpoint to submit enquiries."
        );
        return;
      }

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = "Submitting...";
      }

      try {
        const response = await fetch(endpoint, {
          method: "POST",
          headers: {
            "Accept": "application/json",
            "Content-Type": "application/json"
          },
          body: JSON.stringify(payload)
        });

        if (!response.ok) {
          throw new Error(`HTTP ${response.status}`);
        }

        formEl.reset();
        setFormStatus("success", "Thank you! Your project enquiry has been submitted successfully. Our team will get in touch with you.");
      } catch (_) {
        setFormStatus("error", "Unable to submit your enquiry right now. Please try again or visit our Contact page.");
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.textContent = submitBtn.dataset.label || "Submit Enquiry";
        }
      }
    });
  };

  document.querySelectorAll(".js-enquiry-form").forEach(initEnquiryForm);

  const sitePopup = document.getElementById("sitePopup");
  if (sitePopup) {
    const pageId = (document.body.dataset.serviceSlug || document.body.dataset.page || location.pathname.replace(/[^a-z0-9]+/gi, "_") || "page").toLowerCase();
    const POPUP_SESSION_KEY = `bd_enquiry_popup_${pageId}`;
    const popupClose = document.getElementById("sitePopupClose");
    const enquiryForm = document.getElementById("enquiryPopupForm");
    let popupShownThisLoad = false;
    let previousFocus = null;

    initEnquiryForm(enquiryForm);

    const hasSeenPopup = () => {
      try {
        return window.sessionStorage.getItem(POPUP_SESSION_KEY) === "1";
      } catch (_) {
        return false;
      }
    };

    const markPopupSeen = () => {
      try {
        window.sessionStorage.setItem(POPUP_SESSION_KEY, "1");
      } catch (_) {
        // Ignore storage errors in restricted browsing modes
      }
    };

    const closePopup = (restoreFocus = false) => {
      markPopupSeen();
      sitePopup.classList.remove("is-open");
      sitePopup.setAttribute("aria-hidden", "true");
      if (restoreFocus && previousFocus && typeof previousFocus.focus === "function") {
        previousFocus.focus();
      }
    };

    const openPopup = (force = false) => {
      if (sitePopup.classList.contains("is-open")) {
        return;
      }
      if (!force && (popupShownThisLoad || hasSeenPopup())) {
        return;
      }
      popupShownThisLoad = true;
      markPopupSeen();
      previousFocus = document.activeElement;
      sitePopup.classList.add("is-open");
      sitePopup.setAttribute("aria-hidden", "false");
      const nameField = document.getElementById("enquiryName");
      if (force && nameField) {
        window.setTimeout(() => nameField.focus(), 60);
      } else if (popupClose) {
        window.setTimeout(() => popupClose.focus(), 60);
      }
    };

    document.querySelectorAll("[data-open-enquiry]").forEach((trigger) => {
      trigger.addEventListener("click", (event) => {
        event.preventDefault();
        openPopup(true);
      });
    });

    if (popupClose) {
      popupClose.addEventListener("click", () => closePopup(true));
    }

    sitePopup.addEventListener("click", (event) => {
      if (event.target === sitePopup) {
        closePopup(true);
      }
    });

    document.addEventListener("keydown", (event) => {
      if (event.key === "Escape" && sitePopup.classList.contains("is-open")) {
        closePopup(true);
      }
    });

    if (!hasSeenPopup()) {
      const schedulePopup = () => {
        if (hasSeenPopup() || popupShownThisLoad) return;
        window.setTimeout(() => {
          if (!hasSeenPopup() && !popupShownThisLoad) {
            openPopup();
          }
        }, reducedMotion ? 300 : 1200);
      };

      if (document.readyState === "complete") {
        schedulePopup();
      } else {
        window.addEventListener("load", schedulePopup, { once: true });
      }
    }
  }

})();
