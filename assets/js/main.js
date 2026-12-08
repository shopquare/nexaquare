document.addEventListener("DOMContentLoaded", () => {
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
  const openModal = () => {
    if (modal) modal.classList.add("open");
  };
  const closeModal = () => {
    if (modal) modal.classList.remove("open");
  };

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

  // Quote Form submission
  const quoteForm = document.getElementById("quoteForm");
  if (quoteForm) {
    quoteForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const msg = quoteForm.querySelector(".form-msg");
      const name = quoteForm.querySelector('[name="name"]')?.value.trim();
      const email = quoteForm.querySelector('[name="email"]')?.value.trim();
      if (!name || !email || !email.includes("@")) {
        if (msg) {
          msg.textContent = "Please enter your name and a valid email address.";
          msg.className = "form-msg err";
        }
        return;
      }
      if (msg) {
        msg.textContent = "Thank you! Your quote request has been received. We will contact you shortly.";
        msg.className = "form-msg ok";
      }
      quoteForm.reset();
    });
  }

  // Newsletter Forms
  document.querySelectorAll(".newsletter-form").forEach((form) => {
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      const email = form.querySelector('input[type="email"]')?.value.trim();
      const msg = form.parentElement.querySelector(".form-msg");
      if (!email || !email.includes("@")) {
        if (msg) {
          msg.textContent = "Ops! Something went wrong, please enter a valid email.";
          msg.className = "form-msg err";
        }
        return;
      }
      if (msg) {
        msg.textContent = "You have been successfully Subscribed!";
        msg.className = "form-msg ok";
      }
      form.reset();
    });
  });

  // Contact Form
  const contactForm = document.getElementById("contactForm");
  if (contactForm) {
    contactForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const msg = contactForm.querySelector(".form-msg");
      const name = contactForm.querySelector('[name="name"]')?.value.trim();
      const email = contactForm.querySelector('[name="email"]')?.value.trim();
      const message = contactForm.querySelector('[name="message"]')?.value.trim();
      if (!name || !email || !email.includes("@") || !message) {
        if (msg) {
          msg.textContent = "Please fill in all required fields with a valid email.";
          msg.className = "form-msg err";
        }
        return;
      }
      if (msg) {
        msg.textContent = "Message sent! Our team at NexaQuare will reply within 24 hours.";
        msg.className = "form-msg ok";
      }
      contactForm.reset();
    });
  }

  // Customer Cabinet Login Form
  const loginForm = document.getElementById("cabinetLoginForm");
  if (loginForm) {
    loginForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const msg = loginForm.querySelector(".form-msg");
      const email = loginForm.querySelector('[name="email"]')?.value.trim();
      const pass = loginForm.querySelector('[name="password"]')?.value.trim();
      if (!email || !pass) {
        if (msg) {
          msg.textContent = "Please enter both your email address and password.";
          msg.className = "form-msg err";
        }
        return;
      }
      if (msg) {
        msg.textContent = "Sign-in request verified. Demo environment — contact hey@nexaquare.com for live tenant access.";
        msg.className = "form-msg ok";
      }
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

  // Blog Category Filter (on blogs.html)
  const filterBtns = document.querySelectorAll("[data-blog-filter]");
  if (filterBtns.length) {
    filterBtns.forEach((btn) => {
      btn.addEventListener("click", () => {
        const cat = btn.dataset.blogFilter;
        filterBtns.forEach((b) => b.classList.remove("btn-primary"));
        filterBtns.forEach((b) => b.classList.add("btn-outline"));
        btn.classList.remove("btn-outline");
        btn.classList.add("btn-primary");
        document.querySelectorAll("[data-blog-cat]").forEach((card) => {
          card.style.display = cat === "all" || card.dataset.blogCat === cat ? "" : "none";
        });
      });
    });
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
      const q = (heroSearch.querySelector("input")?.value || "").trim().toLowerCase();
      if (q.includes("edu") || q.includes("school") || q.includes("erp")) {
        window.location.href = "our-digital-products.html";
      } else {
        window.location.href = "services.html";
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
      const url = URL.createObjectURL(blob);
      const a = document.createElement("a");
      a.href = url;
      a.download = "NexaQuare-Brochure.txt";
      a.click();
      URL.revokeObjectURL(url);
    });
  }
});
