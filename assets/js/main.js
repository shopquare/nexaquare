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

  // Hero Service Search
  const heroSearch = document.getElementById("heroSearchForm");
  if (heroSearch) {
    heroSearch.addEventListener("submit", (e) => {
      e.preventDefault();
      const q = (heroSearch.querySelector("input")?.value || "").trim();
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
