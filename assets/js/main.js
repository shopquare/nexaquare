document.addEventListener("DOMContentLoaded", () => {
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || "";
  const baseUrl = document.querySelector('meta[name="base-url"]')?.content || "";

  // Reusable AJAX helper with duplicate-submit guard & CSRF
  const submitAjaxForm = async (form, msgEl, onSuccess) => {
    const btn = form.querySelector('button[type="submit"]');
    if (btn?.disabled) return;

    const origText = btn ? btn.textContent : "";
    if (btn) {
      btn.disabled = true;
      btn.textContent = "Please wait...";
    }
    if (msgEl) {
      msgEl.textContent = "";
      msgEl.className = "form-msg";
    }

    try {
      const formData = new FormData(form);
      const res = await fetch(form.getAttribute("action"), {
        method: "POST",
        headers: {
          "X-CSRF-TOKEN": csrfToken,
          Accept: "application/json",
        },
        body: formData,
      });
      const json = await res.json();
      if (!res.ok || !json.success) {
        const firstErr = json.errors ? Object.values(json.errors).flat()[0] : null;
        if (msgEl) {
          msgEl.textContent = firstErr || json.message || "Request failed. Please try again.";
          msgEl.className = "form-msg err";
        }
      } else {
        if (msgEl) {
          msgEl.textContent = json.message || "Success!";
          msgEl.className = "form-msg ok";
        }
        if (typeof onSuccess === "function") onSuccess(json);
      }
    } catch {
      if (msgEl) {
        msgEl.textContent = "Network error. Please try again.";
        msgEl.className = "form-msg err";
      }
    } finally {
      if (btn) {
        btn.disabled = false;
        btn.textContent = origText;
      }
    }
  };

  // Sticky header shadow & back-to-top button
  const header = document.querySelector(".site-header");
  const backTop = document.getElementById("backToTop");
  window.addEventListener("scroll", () => {
    const y = window.scrollY;
    if (header) header.classList.toggle("scrolled", y > 20);
    if (backTop) backTop.classList.toggle("show", y > 320);
  });

  if (backTop) {
    backTop.addEventListener("click", () => {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  }

  // Mobile menu toggle
  const toggleBtn = document.getElementById("menuToggle");
  const drawer = document.getElementById("mobileDrawer");
  if (toggleBtn && drawer) {
    toggleBtn.addEventListener("click", () => {
      const open = drawer.classList.toggle("open");
      toggleBtn.setAttribute("aria-expanded", String(open));
    });
    drawer.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", () => {
        drawer.classList.remove("open");
        toggleBtn.setAttribute("aria-expanded", "false");
      });
    });
  }

  // Request Quote Modal (#hrq)
  const modal = document.getElementById("quoteModal");
  const openModal = () => modal?.classList.add("open");
  const closeModal = () => modal?.classList.remove("open");

  document.querySelectorAll('a[href="#hrq"], [data-open-quote]').forEach((el) => {
    el.addEventListener("click", (e) => {
      e.preventDefault();
      openModal();
    });
  });

  if (modal) {
    modal.querySelector(".modal-close")?.addEventListener("click", closeModal);
    modal.addEventListener("click", (e) => {
      if (e.target === modal) closeModal();
    });
  }

  // Quote Form AJAX
  const quoteForm = document.getElementById("quoteForm");
  if (quoteForm) {
    quoteForm.addEventListener("submit", (e) => {
      e.preventDefault();
      submitAjaxForm(quoteForm, quoteForm.querySelector(".form-msg"), () => quoteForm.reset());
    });
  }

  // Newsletter Forms AJAX
  document.querySelectorAll(".newsletter-form").forEach((form) => {
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      const msg = form.parentElement.querySelector(".form-msg");
      submitAjaxForm(form, msg, () => form.reset());
    });
  });

  // Contact Form AJAX
  const contactForm = document.getElementById("contactForm");
  if (contactForm) {
    contactForm.addEventListener("submit", (e) => {
      e.preventDefault();
      submitAjaxForm(contactForm, contactForm.querySelector(".form-msg"), () => contactForm.reset());
    });
  }

  // Customer Cabinet Login Form AJAX
  const loginForm = document.getElementById("cabinetLoginForm");
  if (loginForm) {
    loginForm.addEventListener("submit", (e) => {
      e.preventDefault();
      submitAjaxForm(loginForm, loginForm.querySelector(".form-msg"), (json) => {
        if (json.data?.redirect) {
          window.location.href = json.data.redirect;
        }
      });
    });
  }

  // FAQ Accordion
  document.querySelectorAll(".faq-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
      const item = btn.closest(".faq-item");
      const isOpen = item.classList.contains("open");
      document.querySelectorAll(".faq-item.open").forEach((el) => el.classList.remove("open"));
      if (!isOpen) item.classList.add("open");
    });
  });

  // Animated Counters
  const counters = document.querySelectorAll("[data-count]");
  if (counters.length) {
    const animateCount = (el) => {
      const target = parseInt(el.dataset.count, 10) || 0;
      const suffix = el.dataset.suffix || "";
      let current = 0;
      const step = Math.max(1, Math.ceil(target / 30));
      const timer = setInterval(() => {
        current += step;
        if (current >= target) {
          current = target;
          clearInterval(timer);
        }
        el.textContent = current + suffix;
      }, 28);
    };
    const obs = new IntersectionObserver(
      (entries, observer) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            animateCount(entry.target);
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.3 }
    );
    counters.forEach((c) => obs.observe(c));
  }

  // Animated Progress Bars
  const bars = document.querySelectorAll(".progress-fill[data-width]");
  if (bars.length) {
    const barObs = new IntersectionObserver(
      (entries, observer) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.style.width = entry.target.dataset.width;
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.25 }
    );
    bars.forEach((b) => barObs.observe(b));
  }

  // Founder's Note Carousel
  const slides = document.querySelectorAll(".founder-slide");
  const dots = document.querySelectorAll(".carousel-dot");
  if (slides.length) {
    let idx = 0;
    const showSlide = (n) => {
      idx = (n + slides.length) % slides.length;
      slides.forEach((s, i) => s.classList.toggle("active", i === idx));
      dots.forEach((d, i) => d.classList.toggle("active", i === idx));
    };
    document.querySelector(".carousel-arrow.prev")?.addEventListener("click", () => showSlide(idx - 1));
    document.querySelector(".carousel-arrow.next")?.addEventListener("click", () => showSlide(idx + 1));
    dots.forEach((d, i) => d.addEventListener("click", () => showSlide(i)));
  }

  // Hero Dynamic Live Search
  const heroSearch = document.getElementById("heroSearchForm");
  if (heroSearch) {
    const input = document.getElementById("heroSearchInput");
    const clearBtn = document.getElementById("heroSearchClear");
    const resultsBox = document.getElementById("heroSearchResults");
    const chips = document.querySelectorAll(".search-chip");
    let debounceTimer = null;
    let activeIdx = -1;
    let currentItems = [];

    const escapeHtml = (str) =>
      String(str ?? "").replace(/[&<>"']/g, (ch) => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;",
      }[ch]));

    const highlightMatch = (text, query) => {
      const safe = escapeHtml(text);
      if (!query) return safe;
      const escapedQ = query.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
      return safe.replace(new RegExp(`(${escapedQ})`, "ig"), "<mark>$1</mark>");
    };

    const closeResults = () => {
      if (!resultsBox || !input) return;
      resultsBox.hidden = true;
      resultsBox.innerHTML = "";
      input.setAttribute("aria-expanded", "false");
      activeIdx = -1;
      currentItems = [];
    };

    const renderResults = (items, query) => {
      if (!resultsBox || !input) return;
      currentItems = items || [];
      activeIdx = -1;

      if (!currentItems.length) {
        resultsBox.innerHTML = `
          <div class="search-empty">
            No exact matches for <strong>${escapeHtml(query)}</strong>.
            <a href="${escapeHtml(baseUrl)}/services?q=${encodeURIComponent(query)}">Browse all services →</a>
          </div>`;
        resultsBox.hidden = false;
        input.setAttribute("aria-expanded", "true");
        return;
      }

      const header = query
        ? `<div class="search-results-head">Results for "${escapeHtml(query)}"</div>`
        : `<div class="search-results-head">Quick Suggestions</div>`;

      const rows = currentItems
        .map((item, idx) => {
          const titleHtml = highlightMatch(item.title, query);
          const sub = item.subtitle ? `<span class="sr-sub">${escapeHtml(item.subtitle)}</span>` : "";
          return `
            <a class="search-result-item" role="option" data-idx="${idx}" href="${escapeHtml(item.url)}">
              <span class="sr-badge sr-badge-${escapeHtml(String(item.type || "page").toLowerCase())}">${escapeHtml(item.type)}</span>
              <span class="sr-text">
                <span class="sr-title">${titleHtml}</span>
                ${sub}
              </span>
            </a>`;
        })
        .join("");

      resultsBox.innerHTML = header + rows;
      resultsBox.hidden = false;
      input.setAttribute("aria-expanded", "true");
    };

    const fetchSearch = async (query) => {
      if (!resultsBox) return;
      try {
        const res = await fetch(`${baseUrl}/api/search?q=${encodeURIComponent(query)}`, {
          headers: { Accept: "application/json" },
        });
        const json = await res.json();
        if (json?.success && json.data) {
          renderResults(json.data.results || [], query);
        }
      } catch {
        // Fallback silently on network error
      }
    };

    const setActive = (nextIdx) => {
      const links = resultsBox?.querySelectorAll(".search-result-item") || [];
      if (!links.length) return;
      activeIdx = (nextIdx + links.length) % links.length;
      links.forEach((el, i) => {
        el.classList.toggle("active", i === activeIdx);
      });
      links[activeIdx]?.scrollIntoView({ block: "nearest" });
    };

    if (input) {
      input.addEventListener("focus", () => {
        fetchSearch(input.value.trim());
      });

      input.addEventListener("input", () => {
        const q = input.value.trim();
        if (clearBtn) clearBtn.hidden = input.value.length === 0;
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => fetchSearch(q), 180);
      });

      input.addEventListener("keydown", (e) => {
        if (resultsBox?.hidden) return;
        if (e.key === "ArrowDown") {
          e.preventDefault();
          setActive(activeIdx + 1);
        } else if (e.key === "ArrowUp") {
          e.preventDefault();
          setActive(activeIdx - 1);
        } else if (e.key === "Escape") {
          closeResults();
        } else if (e.key === "Enter" && activeIdx >= 0 && currentItems[activeIdx]) {
          e.preventDefault();
          window.location.href = currentItems[activeIdx].url;
        }
      });
    }

    if (clearBtn && input) {
      clearBtn.addEventListener("click", () => {
        input.value = "";
        clearBtn.hidden = true;
        input.focus();
        fetchSearch("");
      });
    }

    chips.forEach((chip) => {
      chip.addEventListener("click", () => {
        const q = chip.getAttribute("data-query") || "";
        if (!input) return;
        input.value = q;
        if (clearBtn) clearBtn.hidden = false;
        input.focus();
        fetchSearch(q);
      });
    });

    document.addEventListener("click", (e) => {
      if (!e.target.closest(".hero-search-wrap")) {
        closeResults();
      }
    });

    heroSearch.addEventListener("submit", (e) => {
      e.preventDefault();
      if (activeIdx >= 0 && currentItems[activeIdx]) {
        window.location.href = currentItems[activeIdx].url;
        return;
      }
      const q = (input?.value || "").trim();
      if (q.toLowerCase().includes("edu") || q.toLowerCase().includes("school") || q.toLowerCase().includes("erp")) {
        window.location.href = `${baseUrl}/products`;
      } else {
        window.location.href = q ? `${baseUrl}/services?q=${encodeURIComponent(q)}` : `${baseUrl}/services`;
      }
    });
  }

  // Brochure Download Action
  const brochureBtn = document.getElementById("downloadBrochureBtn");
  if (brochureBtn) {
    brochureBtn.addEventListener("click", (e) => {
      e.preventDefault();
      const text = [
        "NEXAQUARE — Silent Partner. Smart Solutions.",
        "============================================",
        "Website: https://nexaquare.com/",
        "Email: hey@nexaquare.com",
        "Phone: +91 8840844737",
        "Location: Goplapur, New Shivpuri Colony, Gorakhpur, Uttar Pradesh",
        "",
        "Core Offerings:",
        "- White-Label Web & Software Development",
        "- Smart Digital Solutions & Automation",
        "- Data Intelligence & Managed IT Services",
        "- EduQuare: All-in-One Cloud School Management ERP",
      ].join("\n");
      const blob = new Blob([text], { type: "text/plain" });
      const blobUrl = URL.createObjectURL(blob);
      const a = document.createElement("a");
      a.href = blobUrl;
      a.download = "NexaQuare-Brochure.txt";
      a.click();
      URL.revokeObjectURL(blobUrl);
    });
  }
});
