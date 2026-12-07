/**
 * NK Designs E-Commerce Platform — Storefront UI Interactions
 * Preserves Phase 2 prototype interactions across reusable PHP templates.
 */

(function () {
  "use strict";

  // Mobile Menu Toggle
  const menuToggle = document.getElementById("mobile-menu-toggle");
  const mobileDrawer = document.getElementById("mobile-nav-drawer");
  if (menuToggle && mobileDrawer) {
    menuToggle.addEventListener("click", () => {
      const expanded = menuToggle.getAttribute("aria-expanded") === "true";
      menuToggle.setAttribute("aria-expanded", String(!expanded));
      mobileDrawer.classList.toggle("hidden");
    });
  }

  // Hero Carousel (Homepage)
  const eyebrowEl = document.getElementById("hero-eyebrow");
  const headlineEl = document.getElementById("hero-headline");
  const subtitleEl = document.getElementById("hero-subtitle");
  const heroImgEl = document.getElementById("hero-image");
  const dots = document.querySelectorAll(".hero-dot");

  if (headlineEl && dots.length > 0) {
    const slides = [
      {
        eyebrow: "Desktop PCs • Hardware Upgrades • IT Services",
        headline: "POWER YOUR DIGITAL WORLD.",
        subtitle:
          "Shop reliable desktop PCs, memory upgrades, and accessories in Zambian Kwacha, customise your PC with image-previewed skins, or book IT installations via WhatsApp.",
        image:
          "https://lh3.googleusercontent.com/aida/ALJJyrAk_hfR28dE0PqxUAzVMSzs83hN8rQ4OeUjeyFmd7Skth4TYk_jW7r8K8gBlhu4CT5QlGA3Tl4f2c4-8Upox68do-bTiEF7kmJVOiuhr5TTPv30DEuBv0-Y3T6rz8NCaRfsJXusUDIeh0-MxYcj8c3VPxbLq4HLmHiPHRn-tuV7gRal1Cp4JtFNhyRatT3hNJQfRfZJdXGBHiIJ-4WwVz4vtg1B18ZTmXS-BZrBj6e3VamExf68H-ryEg",
      },
      {
        eyebrow: "Signature Feature • Image-Based Skin Previews",
        headline: "CUSTOMISE YOUR DESKTOP PC.",
        subtitle:
          "Pick an available PC model, preview precision-cut skins side-by-side, see the exact Kwacha total, and add to cart or generate a PDF quotation.",
        image:
          "https://lh3.googleusercontent.com/aida/ALJJyrAfR7OLwH_5fy6WupfOUKKH6sHBN1m9I3_2Xv1GGvAZHs7qJsw8VE2CYBZpD0SSN2Jonfqe0UXq3MCoWcmWMk2b8mFIY7eINQmm0o2OcCzLuHqs1J9RMEQyF-s22hctpWxJvcrDiUbuKJdqEaoBcmvh9r6L0Rxic9G-LcXRs6orMsn3aJNJ9uSgR-BGtFImS0S7gaIGhRu23-BvUNbBcAWqjSjVm7yKDnUIXoZeU1aXybParRJjCqAQ6g",
      },
      {
        eyebrow: "OS Setup • Genuine Licensing • Direct WhatsApp",
        headline: "RELIABLE IT SERVICES.",
        subtitle:
          "Request Windows 11, Windows 10, Microsoft Office, or Linux installations directly via WhatsApp with no account registration required.",
        image:
          "https://lh3.googleusercontent.com/aida/ALJJyrCXnB6T2CgiI4cFPvSavrEwhkUfCUj59afP7_HL0aKBYG4yU91vq_SYugGUsbOnWldxVyZYZNOZoHSsTbLUFLrOzni6F_kMxMyw0iDLRXxrHT9Ixsm0Afj9DdAx0uuPuDktEdWsqY4BmcGgpHk5Fujc_WN0OUSFVcX9KocY5-xFUg7y0teJbA0G0a8NZ33F61tGxL61TH0jCPrThVypMTNBKjpCtQhEvChhqahMz4LULcCBlngj",
      },
    ];

    let currentSlide = 0;

    const renderSlide = (idx) => {
      currentSlide = (idx + slides.length) % slides.length;
      const s = slides[currentSlide];
      if (eyebrowEl) eyebrowEl.textContent = s.eyebrow;
      if (headlineEl) headlineEl.textContent = s.headline;
      if (subtitleEl) subtitleEl.textContent = s.subtitle;
      if (heroImgEl) heroImgEl.src = s.image;
      dots.forEach((d, i) => {
        const active = i === currentSlide;
        d.setAttribute("aria-selected", String(active));
        d.className = active
          ? "hero-dot w-6 h-2 rounded-full bg-cyan-accent transition-colors duration-state-change"
          : "hero-dot w-2 h-2 rounded-full bg-surface-container opacity-50 hover:opacity-100 transition-colors duration-state-change";
      });
    };

    document
      .getElementById("hero-prev")
      ?.addEventListener("click", () => renderSlide(currentSlide - 1));
    document
      .getElementById("hero-next")
      ?.addEventListener("click", () => renderSlide(currentSlide + 1));
    dots.forEach((d, i) => d.addEventListener("click", () => renderSlide(i)));
  }

  // Custom PC Skin Quick Preview
  const skinButtons = document.querySelectorAll(".skin-switch-btn");
  const skinLabelEl = document.getElementById("builder-skin-label");
  const totalPriceEl = document.getElementById("builder-total-price");
  const builderImgEl = document.getElementById("builder-preview-img");

  if (skinButtons.length > 0) {
    skinButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        skinButtons.forEach((b) => {
          b.className =
            "skin-switch-btn px-gutter-md py-gutter-xs rounded border border-outline-variant bg-surface-container-low text-on-surface font-label text-label-md hover:border-primary";
        });
        btn.className =
          "skin-switch-btn px-gutter-md py-gutter-xs rounded border-2 border-primary bg-primary-container text-on-primary-container font-label text-label-md";
        if (skinLabelEl) skinLabelEl.textContent = btn.dataset.skin || "";
        if (totalPriceEl) totalPriceEl.textContent = btn.dataset.total || "";
        if (builderImgEl && btn.dataset.img) {
          builderImgEl.src = btn.dataset.img;
        }
      });
    });
  }

  // Add to Cart Counter Feedback (Preview until Phase 6 Cart API is wired)
  const cartCountEl = document.getElementById("cart-count");
  let cartItems = cartCountEl ? parseInt(cartCountEl.textContent || "0", 10) || 0 : 0;

  document.querySelectorAll(".add-to-cart-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
      cartItems += 1;
      if (cartCountEl) cartCountEl.textContent = String(cartItems);
      btn.innerHTML =
        '<span class="material-symbols-outlined text-body-lg" aria-hidden="true">check</span><span>Added</span>';
    });
  });
})();
