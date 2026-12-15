/**
 * SUMMIT TRAVELS UAE - CLIENT INTERACTIVITY
 * Vanilla ES6 JS: Navigation Drawer (<dialog>), Quick Inquiry Widget,
 * Airline Filter, and WhatsApp Form Dispatch.
 */

document.addEventListener('DOMContentLoaded', () => {
  const rawWhatsApp = (window.summitTravelsConfig && window.summitTravelsConfig.whatsappNumber) || '971589128891';
  const WHATSAPP_NUMBER = String(rawWhatsApp).replace(/\D+/g, '') || '971589128891';

  const buildWhatsAppUrl = (text) =>
    `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(text)}`;

  // 1. Sticky Header Shadow & Scroll-Aware Floating WhatsApp Button
  const header = document.querySelector('.site-header');
  const heroSection = document.querySelector('.hero');
  const floatingWhatsApp = document.querySelector('.floating-whatsapp');

  if (floatingWhatsApp && heroSection) {
    document.body.classList.add('has-hero-fab');
  }

  const syncScrollUI = () => {
    if (header) {
      header.classList.toggle('scrolled', window.scrollY > 36);
    }
    if (floatingWhatsApp && heroSection) {
      const revealAt = Math.max(320, heroSection.offsetHeight - 280);
      floatingWhatsApp.classList.toggle('is-visible', window.scrollY >= revealAt);
    }
  };

  window.addEventListener('scroll', syncScrollUI, { passive: true });
  window.addEventListener('resize', syncScrollUI, { passive: true });
  syncScrollUI();

  // 2. Mobile Navigation Drawer (<dialog> + scroll snap + IntersectionObserver)
  const drawer = document.getElementById('drawer');
  const openBtn = document.getElementById('drawer-open');
  const closeBtn = document.getElementById('drawer-close');

  if (drawer && openBtn && closeBtn) {
    const scroller = drawer.querySelector('.Drawer-scroller');
    const sheet = drawer.querySelector('.Drawer-sheet');

    if (!CSS.supports('animation-timeline: scroll()')) {
      scroller.addEventListener('scroll', () => {
        const ratio = Math.max(0, Math.min(1, 1 - scroller.scrollLeft / sheet.offsetWidth));
        drawer.style.setProperty('--drawer-backdrop', String(ratio));
      }, { passive: true });
    }

    async function openDrawer() {
      drawer.showModal();
      if (!CSS.supports('scroll-initial-target', 'nearest')) {
        scroller.scrollTo({ left: scroller.offsetWidth, behavior: 'instant' });
        await new Promise((resolve) =>
          requestAnimationFrame(() => requestAnimationFrame(resolve))
        );
      }
      scroller.scrollTo({ left: 0, behavior: 'auto' });
    }

    function closeDrawer() {
      scroller.scrollTo({ left: scroller.offsetWidth, behavior: 'auto' });
    }

    const visibleThreshold = Math.max(0.01, 1 / Math.max(320, window.innerWidth));
    const observer = new IntersectionObserver(
      (entries) => {
        const entry = entries.at(-1);
        if (!entry) return;
        if (entry.intersectionRatio < visibleThreshold && drawer.open) {
          drawer.close();
          openBtn.setAttribute('aria-expanded', 'false');
        }
        if (entry.intersectionRatio >= 0.99) {
          openBtn.setAttribute('aria-expanded', 'true');
        }
      },
      { root: drawer, threshold: [visibleThreshold, 0.99] }
    );
    observer.observe(sheet);

    openBtn.addEventListener('click', openDrawer);
    closeBtn.addEventListener('click', closeDrawer);

    drawer.addEventListener('click', (event) => {
      if (!sheet.contains(event.target)) {
        closeDrawer();
      }
    });

    drawer.addEventListener('cancel', (event) => {
      if (event.cancelable) {
        event.preventDefault();
        closeDrawer();
      }
    });

    drawer.querySelectorAll('a[href^="#"]').forEach((link) => {
      link.addEventListener('click', () => {
        closeDrawer();
      });
    });
  }

  // 3. Hero Quick Inquiry Widget Tabs & WhatsApp Builder
  const tabs = document.querySelectorAll('.widget-tab');
  const heroForm = document.getElementById('hero-inquiry-form');
  const dynamicGroup = document.getElementById('widget-dynamic-fields');
  const widgetHeading = document.getElementById('widget-heading');
  const widgetSub = document.getElementById('widget-sub');

  const tabConfigs = {
    flights: {
      heading: 'Flight Ticket Inquiry',
      sub: 'Philippines to Dubai/Abu Dhabi & global air ticket quotes.',
      fields: `
        <div class="trip-toggle" role="radiogroup" aria-label="Trip type">
          <label class="trip-option">
            <input type="radio" name="tripType" value="Round Trip" checked>
            <span>Round Trip</span>
          </label>
          <label class="trip-option">
            <input type="radio" name="tripType" value="One Way">
            <span>One Way</span>
          </label>
        </div>
        <div class="form-row-2">
          <div class="field">
            <label for="inq-from">Departure City</label>
            <input id="inq-from" name="from" type="text" placeholder="Manila, Cebu, Davao" required>
            <span class="field-error" aria-live="polite"></span>
          </div>
          <div class="field">
            <label for="inq-to">Arrival City</label>
            <input id="inq-to" name="to" type="text" placeholder="Dubai or Abu Dhabi" required>
            <span class="field-error" aria-live="polite"></span>
          </div>
        </div>
        <div class="form-row-2">
          <div class="field">
            <label for="inq-date">Travel Date</label>
            <input id="inq-date" name="date" type="date" required>
            <span class="field-error" aria-live="polite"></span>
          </div>
          <div class="field">
            <label for="inq-airline">Preferred Airline</label>
            <select id="inq-airline" name="airline">
              <option value="Any Airline">Any Airline</option>
              <option value="Emirates">Emirates</option>
              <option value="Cebu Pacific">Cebu Pacific</option>
              <option value="Etihad Airways">Etihad Airways</option>
              <option value="Philippine Airlines">Philippine Airlines</option>
            </select>
          </div>
        </div>
      `,
      summarize: (data) =>
        `Hello Summit Travels! I would like an air ticket quote.\n- Trip Type: ${data.get('tripType') || 'Round Trip'}\n- Route: ${data.get('from')} to ${data.get('to')}\n- Travel Date: ${data.get('date')}\n- Airline: ${data.get('airline')}\n- Name: ${data.get('name')}\n- Phone: ${data.get('phone')}`
    },
    visa: {
      heading: 'UAE Visa & Visa Change',
      sub: 'Tourist visa, A2A airport change, and B2B bus visa change.',
      fields: `
        <div class="form-row-2">
          <div class="field">
            <label for="inq-visa-type">Visa Service</label>
            <select id="inq-visa-type" name="visaType">
              <option value="UAE Tourist Visa">UAE Tourist Visa</option>
              <option value="A2A Visa Change (Airport-to-Airport)">A2A Visa Change (Airport-to-Airport)</option>
              <option value="B2B Visa Change (Bus-to-Bus)">B2B Visa Change (Bus-to-Bus)</option>
            </select>
          </div>
          <div class="field">
            <label for="inq-date">Target Date</label>
            <input id="inq-date" name="date" type="date" required>
            <span class="field-error" aria-live="polite"></span>
          </div>
        </div>
        <div class="field">
          <label for="inq-nationality">Passport Nationality</label>
          <input id="inq-nationality" name="nationality" type="text" placeholder="e.g. Philippines, India, UAE Resident" required>
          <span class="field-error" aria-live="polite"></span>
        </div>
      `,
      summarize: (data) =>
        `Hello Summit Travels! I need assistance with UAE Visa services.\n- Service: ${data.get('visaType')}\n- Target Date: ${data.get('date')}\n- Nationality: ${data.get('nationality')}\n- Name: ${data.get('name')}\n- Phone: ${data.get('phone')}`
    },
    holidays: {
      heading: 'Holiday Packages from Dubai',
      sub: 'Curated trips to Armenia, Azerbaijan, Georgia & Kazakhstan.',
      fields: `
        <div class="form-row-2">
          <div class="field">
            <label for="inq-dest">Destination</label>
            <select id="inq-dest" name="destination">
              <option value="Georgia">Georgia</option>
              <option value="Armenia">Armenia</option>
              <option value="Kazakhstan">Kazakhstan</option>
              <option value="Azerbaijan">Azerbaijan</option>
              <option value="Custom Multi-Country Holiday">Custom Package</option>
            </select>
          </div>
          <div class="field">
            <label for="inq-guests">Travelers</label>
            <select id="inq-guests" name="guests">
              <option value="1 Traveler">1 Traveler</option>
              <option value="2 Travelers (Couple)">2 Travelers</option>
              <option value="3-5 Travelers (Family/Group)">3-5 Travelers</option>
              <option value="6+ Group">6+ Group</option>
            </select>
          </div>
        </div>
        <div class="field">
          <label for="inq-date">Preferred Departure Date</label>
          <input id="inq-date" name="date" type="date" required>
          <span class="field-error" aria-live="polite"></span>
        </div>
      `,
      summarize: (data) =>
        `Hello Summit Travels! I want details for a Holiday Package from Dubai.\n- Destination: ${data.get('destination')}\n- Travelers: ${data.get('guests')}\n- Departure Date: ${data.get('date')}\n- Name: ${data.get('name')}\n- Phone: ${data.get('phone')}`
    },
    tours: {
      heading: 'UAE City Tours & Safari',
      sub: 'Desert Safari Dubai and Abu Dhabi & Dubai guided tours.',
      fields: `
        <div class="form-row-2">
          <div class="field">
            <label for="inq-tour">Select Tour</label>
            <select id="inq-tour" name="tour">
              <option value="Desert Safari Dubai">Desert Safari Dubai</option>
              <option value="Dubai & Abu Dhabi City Tour">Dubai & Abu Dhabi City Tour</option>
              <option value="Desert Safari + City Tour Combo">Both Experiences</option>
            </select>
          </div>
          <div class="field">
            <label for="inq-guests">Guests</label>
            <select id="inq-guests" name="guests">
              <option value="1-2 Guests">1-2 Guests</option>
              <option value="3-5 Guests">3-5 Guests</option>
              <option value="6+ Group / Private">6+ Group / Private</option>
            </select>
          </div>
        </div>
        <div class="field">
          <label for="inq-date">Tour Date</label>
          <input id="inq-date" name="date" type="date" required>
          <span class="field-error" aria-live="polite"></span>
        </div>
      `,
      summarize: (data) =>
        `Hello Summit Travels! I would like to book a UAE Tour.\n- Experience: ${data.get('tour')}\n- Guests: ${data.get('guests')}\n- Tour Date: ${data.get('date')}\n- Name: ${data.get('name')}\n- Phone: ${data.get('phone')}`
    }
  };

  let activeTab = 'flights';

  function bindValidation(container) {
    container.querySelectorAll('input, select, textarea').forEach((field) => {
      field.addEventListener('blur', () => {
        if (!field.checkValidity()) {
          field.setAttribute('aria-invalid', 'true');
          const err = field.parentElement.querySelector('.field-error');
          if (err) err.textContent = field.validationMessage;
        }
      });
      field.addEventListener('input', () => {
        if (field.checkValidity()) {
          field.removeAttribute('aria-invalid');
          const err = field.parentElement.querySelector('.field-error');
          if (err) err.textContent = '';
        }
      });
    });
  }

  function renderWidgetTab(tabKey) {
    const cfg = tabConfigs[tabKey];
    if (!cfg || !dynamicGroup) return;
    activeTab = tabKey;
    widgetHeading.textContent = cfg.heading;
    widgetSub.textContent = cfg.sub;
    dynamicGroup.innerHTML = cfg.fields;
    bindValidation(dynamicGroup);
  }

  if (tabs.length && heroForm) {
    renderWidgetTab('flights');
    bindValidation(heroForm);

    tabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        tabs.forEach((t) => t.setAttribute('aria-selected', 'false'));
        tab.setAttribute('aria-selected', 'true');
        renderWidgetTab(tab.dataset.tab);
      });
    });

    heroForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const firstInvalid = heroForm.querySelector(':invalid');
      if (firstInvalid) {
        firstInvalid.setAttribute('aria-invalid', 'true');
        const err = firstInvalid.parentElement.querySelector('.field-error');
        if (err) err.textContent = firstInvalid.validationMessage;
        firstInvalid.focus();
        return;
      }

      const data = new FormData(heroForm);
      const msg = tabConfigs[activeTab].summarize(data);
      window.open(buildWhatsAppUrl(msg), '_blank', 'noopener');
    });
  }

  // 4. Air Ticket Filter Pills
  const filterBtns = document.querySelectorAll('.filter-pill[data-route-filter]');
  const flightCards = document.querySelectorAll('[data-route-category]');

  if (filterBtns.length && flightCards.length) {
    filterBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        filterBtns.forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');
        const filter = btn.dataset.routeFilter;

        flightCards.forEach((card) => {
          const cats = (card.dataset.routeCategory || '').split(' ');
          const match = filter === 'all' || cats.includes(filter);
          card.hidden = !match;
        });
      });
    });
  }

  // 5. Contact Section Detailed Inquiry Form
  const contactForm = document.getElementById('contact-inquiry-form');
  const contactStatus = document.getElementById('contact-form-status');

  if (contactForm && contactStatus) {
    bindValidation(contactForm);

    contactForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const firstInvalid = contactForm.querySelector(':invalid');
      if (firstInvalid) {
        firstInvalid.setAttribute('aria-invalid', 'true');
        const err = firstInvalid.parentElement.querySelector('.field-error');
        if (err) err.textContent = firstInvalid.validationMessage;
        firstInvalid.focus();
        return;
      }

      const data = new FormData(contactForm);
      const summary = [
        `Hello Summit Travels!`,
        `Name: ${data.get('fullName')}`,
        `Phone / WhatsApp: ${data.get('phone')}`,
        `Service Needed: ${data.get('service')}`,
        `Message: ${data.get('message')}`
      ].join('\n');

      contactStatus.textContent = 'Opening WhatsApp with your travel inquiry ready to send.';
      contactStatus.hidden = false;
      window.open(buildWhatsAppUrl(summary), '_blank', 'noopener');
    });
  }
});
