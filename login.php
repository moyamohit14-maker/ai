<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Western Pizza Hub — A Place Of Happiness | Smart QR &amp; NFC Menu</title>
  <meta name="description" content="Order fresh pizzas, burgers, breads, sides, fries, dips, shakes, desserts, combos, and Buy 2 Get 1 Free deals at Western Pizza Hub (Rohini, Delhi &amp; Gandhinagar, Gujarat)." />
  <meta name="keywords" content="Western Pizza Hub, A Place Of Happiness, pizza menu, Rohini Delhi pizza, Gandhinagar pizza, Buy 2 Get 1 Free, student discount, QR menu, NFC menu" />
  <meta name="author" content="Western Pizza Hub" />
  <meta name="robots" content="index, follow" />
  <meta name="theme-color" content="#101044" />

  <!-- Open Graph / Social Sharing -->
  <meta property="og:type" content="restaurant" />
  <meta property="og:site_name" content="Western Pizza Hub" />
  <meta property="og:title" content="Western Pizza Hub — A Place Of Happiness" />
  <meta property="og:description" content="Explore our full menu, customize pizzas, sizes, cheese &amp; toppings, apply offers, and send your order directly on WhatsApp." />
  <meta property="og:url" content="https://yourdomain.com/western-pizza-hub/" />
  <meta property="og:image" content="https://yourdomain.com/western-pizza-hub/assets/logo.png" />

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="Western Pizza Hub — A Place Of Happiness" />
  <meta name="twitter:description" content="Fresh pizzas, burgers, combos &amp; Buy 2 Get 1 Free offers. Order via WhatsApp or scan at your table." />
  <meta name="twitter:image" content="https://yourdomain.com/western-pizza-hub/assets/logo.png" />

  <!-- Favicon & PWA Manifest -->
  <link rel="icon" type="image/png" href="assets/logo.png" />
  <link rel="shortcut icon" type="image/png" href="assets/logo.png" />
  <link rel="apple-touch-icon" href="assets/logo.png" />
  <link rel="manifest" href="manifest.json" />

  <!-- Fonts & Stylesheet -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css" />

  <!-- Restaurant Schema Markup (JSON-LD) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Restaurant",
    "name": "Western Pizza Hub",
    "slogan": "A Place Of Happiness",
    "url": "https://yourdomain.com/western-pizza-hub/",
    "telephone": "+917428744300",
    "priceRange": "₹₹",
    "servesCuisine": ["Pizza", "Burgers", "Fast Food", "Beverages", "Desserts"],
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "Shop No. 288, GF, Pocket 8, Sector-24, Rohini",
      "addressLocality": "Delhi",
      "addressRegion": "DL",
      "postalCode": "110085",
      "addressCountry": "IN"
    }
  }
  </script>
</head>
<body>
  <!-- Loading Screen / Preloader -->
  <div id="preloader" class="preloader" aria-hidden="true">
    <div class="preloader-box">
      <div class="pizza-spinner">🍕</div>
      <p class="brand-font">WESTERN PIZZA HUB</p>
      <span>A Place Of Happiness</span>
    </div>
  </div>

  <!-- Top Promotional Banner -->
  <div class="promo-strip" role="region" aria-label="Promotional Offers">
    <div class="container promo-strip-inner">
      <span class="promo-badge" id="heroPromoBadge">BUY 2 GET 1 FREE</span>
      <p id="heroPromoText">Hot deals, combo meals &amp; student discounts — tap to explore offers or set up table QR &amp; NFC.</p>
      <button type="button" class="btn-link-light" id="openSmartToolsBtn" onclick="document.getElementById('smartTableSection').scrollIntoView({ behavior: 'smooth' });">QR &amp; NFC Tools</button>
    </div>
  </div>

  <!-- Sticky Restaurant Header & Navigation -->
  <header class="site-header" id="top">
    <div class="container header-top">
      <a href="#top" class="brand-lockup" aria-label="Western Pizza Hub Home">
        <img src="assets/logo.png" alt="Western Pizza Hub Logo" class="brand-logo" width="44" height="44" onerror="this.style.display='none'" />
        <div>
          <span class="brand-name brand-font">WESTERN PIZZA HUB</span>
          <span class="brand-tagline">A Place Of Happiness</span>
        </div>
      </a>

      <div class="header-meta">
        <span id="storeStatusBadge" class="status-pill status-open" aria-live="polite">● Open</span>
        <span id="tableBadge" class="table-pill" hidden>Table: —</span>
        <button type="button" class="cart-header-btn" id="openCartHeaderBtn" aria-label="Open Shopping Cart">
          <span>🛒 Cart</span>
          <span class="cart-count" id="headerCartCount">0</span>
        </button>
      </div>
    </div>

    <!-- Instant Search & Dietary / Highlight Filters -->
    <div class="container header-controls">
      <div class="search-wrap">
        <label for="searchInput" class="sr-only">Search menu items by name or description</label>
        <input type="search" id="searchInput" placeholder="Search pizzas, burgers, breads, fries, shakes, combos..." autocomplete="off" />
        <button type="button" id="clearSearchBtn" class="clear-btn" aria-label="Clear search" hidden>✕</button>
      </div>

      <div class="filter-pills" role="group" aria-label="Dietary and highlight filters">
        <button type="button" class="filter-pill active" data-filter="all">All</button>
        <button type="button" class="filter-pill veg" data-filter="veg">🟢 Veg</button>
        <button type="button" class="filter-pill nonveg" data-filter="non-veg">🔴 Non-Veg</button>
        <button type="button" class="filter-pill" data-filter="popular">🔥 Popular</button>
        <button type="button" class="filter-pill" data-filter="recommended">⭐ Recommended</button>
        <button type="button" class="filter-pill" data-filter="offers">🎁 Offers</button>
      </div>
    </div>

    <!-- Sticky 15-Category Navigation Bar (Populated & Synced by script.js) -->
    <nav class="category-nav" id="categoryNav" aria-label="Food menu categories"></nav>
  </header>

  <main id="mainContent">
    <!-- Hero Banner & Service Highlights -->
    <section class="hero-section" aria-labelledby="heroHeading">
      <div class="container hero-grid">
        <div class="hero-copy">
          <span class="eyebrow">DINE-IN · TAKEAWAY · DELIVERY</span>
          <h1 id="heroHeading" class="brand-font">Hot &amp; Fresh Slices at <span>Western Pizza Hub</span></h1>
          <p class="hero-sub">A Place Of Happiness — order fast by scanning your table QR code, tapping your NFC tag, or sending your customized order directly on WhatsApp.</p>
          <div class="hero-actions">
            <a href="#menuCatalog" class="btn btn-primary">Explore Full Menu</a>
            <button type="button" class="btn btn-accent" id="jumpOffersBtn">Offers &amp; Student Discount</button>
          </div>
          <div class="contact-strip">
            <span>📞 <a id="telPrimaryLink" href="tel:+917428744300">+91 7428744300</a></span>
            <span>📞 <a id="telSecondaryLink" href="tel:+917428742000">+91 7428742000</a></span>
            <span>📍 Rohini, Delhi &amp; Gandhinagar, Gujarat</span>
          </div>
        </div>

        <div class="hero-card">
          <div class="offer-highlight-card">
            <span class="tag-yellow">SIGNATURE OFFER</span>
            <h2 class="brand-font" id="cardPromoTitle">BUY 2 GET 1 FREE</h2>
            <p id="cardPromoDesc">Add 3 eligible items to your cart and let our calculator apply Buy 2 Get 1 Free savings automatically.</p>
            <div class="student-box">
              <strong>🎓 Student Discount</strong>
              <p id="studentOfferText">Special student offer available for students with valid ID (configurable in <code>script.js</code>; verify exact terms from printed menu).</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Offers, Combos & Discounts Section -->
    <section class="offers-section" id="offersSection" aria-labelledby="offersHeading">
      <div class="container">
        <div class="section-head">
          <div>
            <span class="eyebrow">PROMOTIONS &amp; DEALS</span>
            <h2 id="offersHeading" class="brand-font">Offers, Combos &amp; Discounts</h2>
          </div>
        </div>
        <div id="offersGrid" class="offers-grid"></div>
      </div>
    </section>

    <!-- Main Menu Catalog (15 Categories Rendered by script.js) -->
    <section class="menu-section" id="menuCatalog" aria-labelledby="menuCatalogHeading">
      <div class="container">
        <div class="section-head">
          <div>
            <span class="eyebrow">FRESHLY PREPARED</span>
            <h2 id="menuCatalogHeading" class="brand-font">Our Menu</h2>
          </div>
        </div>
        <div id="activeFilterSummary" class="filter-summary" hidden></div>
        <div id="menuContainer" class="menu-container"></div>
        <div id="emptyMenuState" class="empty-state" hidden>
          <h3>No matching items found</h3>
          <p>Try a different search keyword or reset your category and dietary filters.</p>
          <button type="button" class="btn btn-primary" id="resetFiltersBtn">Reset Filters</button>
        </div>
      </div>
    </section>

    <!-- Smart QR Code & NFC Table System Section -->
    <section class="smart-section" id="smartTableSection" aria-labelledby="smartTableHeading">
      <div class="container">
        <div class="section-head">
          <div>
            <span class="eyebrow">NO APP DOWNLOAD NEEDED</span>
            <h2 id="smartTableHeading" class="brand-font">Smart QR Code &amp; NFC Table System</h2>
          </div>
        </div>

        <div class="smart-grid">
          <!-- QR Generator Card -->
          <div class="smart-card">
            <h3>Table QR Code Generator</h3>
            <p>Generates QR codes pointing to your configured production HTTPS URL (never <code>localhost</code>) with automatic table detection (<code>?table=T01</code> through <code>T05</code>).</p>
            <div class="qr-controls">
              <label for="qrTargetSelect">Select Menu or Table</label>
              <select id="qrTargetSelect">
                <option value="">Main Menu (No Table)</option>
                <option value="T01">Table T01</option>
                <option value="T02">Table T02</option>
                <option value="T03">Table T03</option>
                <option value="T04">Table T04</option>
                <option value="T05">Table T05</option>
              </select>
              <div class="qr-btn-row">
                <button type="button" class="btn btn-primary" id="downloadQrBtn">Download PNG</button>
                <button type="button" class="btn btn-secondary" id="printQrBtn">Printable Stand View</button>
              </div>
            </div>
            <div class="qr-preview-box">
              <canvas id="qrCanvas" width="240" height="240" aria-label="Generated QR Code Preview"></canvas>
              <p class="qr-url-readout" id="qrUrlText"></p>
            </div>
            <p class="helper-note"><strong>Printing Instructions:</strong> Export PNGs (or save static files in <code>assets/qr/</code>), print at 300 DPI on sturdy laminated table tent cards with at least an 8×8 cm scannable QR box, and test with Android &amp; iOS camera apps before table placement.</p>
          </div>

          <!-- NFC Setup & Web NFC Writer Card -->
          <div class="smart-card">
            <h3>NFC Tag Setup &amp; Web NFC Writer</h3>
            <p>Program each table's NFC sticker with a standard <strong>NDEF URL record</strong> over HTTPS so tapping a phone opens the menu with the table number pre-detected.</p>
            <div id="nfcCompatBanner" class="nfc-status" role="status" aria-live="polite">Checking browser Web NFC support...</div>

            <div class="qr-controls">
              <label for="nfcTableSelect">Select Table for NDEF URL</label>
              <select id="nfcTableSelect">
                <option value="T01">Table T01</option>
                <option value="T02">Table T02</option>
                <option value="T03">Table T03</option>
                <option value="T04">Table T04</option>
                <option value="T05">Table T05</option>
              </select>
              <button type="button" class="btn btn-accent" id="writeNfcBtn">Write NFC Tag (Web NFC)</button>
              <p class="qr-url-readout" id="nfcTargetUrlText"></p>
            </div>

            <div class="nfc-guide">
              <h4>How to Write NFC Tags Using an NFC App</h4>
              <ol>
                <li>Open an NDEF-compatible app such as <strong>NFC Tools</strong> on a supported phone.</li>
                <li>Select <strong>Write → Add a record → URL / URI</strong>.</li>
                <li>Enter the full HTTPS table link (for example, <code>https://yourdomain.com/western-pizza-hub/?table=T01</code>).</li>
                <li>Hold the device against the NFC tag until written, and verify by tapping with another phone.</li>
              </ol>
              <p class="helper-note"><strong>QR Fallback:</strong> Not every smartphone or browser supports Web NFC writing. Always pair every NFC tag with a visible table QR code as a reliable fallback.</p>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Restaurant Footer -->
  <footer class="site-footer" id="footer">
    <div class="container footer-grid">
      <div>
        <div class="brand-lockup footer-brand">
          <img src="assets/logo.png" alt="Western Pizza Hub Logo" class="brand-logo" width="44" height="44" onerror="this.style.display='none'" />
          <div>
            <span class="brand-name brand-font">WESTERN PIZZA HUB</span>
            <span class="brand-tagline">A Place Of Happiness</span>
          </div>
        </div>
        <p class="footer-desc">Smart static QR &amp; NFC digital menu for dine-in, takeaway, and delivery. Orders are composed for WhatsApp and sent directly by you.</p>
        <p class="footer-hours" id="openingHoursText"></p>
      </div>

      <div>
        <h3>Branches &amp; Directions</h3>
        <div id="branchesList" class="branches-list"></div>
      </div>

      <div>
        <h3>Contact &amp; Policies</h3>
        <ul class="footer-links" id="footerContactLinks"></ul>
        <div class="legal-btns">
          <button type="button" class="btn-link-muted" id="openTermsBtn">Terms &amp; Conditions</button>
          <button type="button" class="btn-link-muted" id="openPrivacyBtn">Privacy Policy</button>
        </div>
      </div>
    </div>

    <div class="container footer-bottom">
      <p>© <span id="yearSpan">2026</span> Western Pizza Hub — A Place Of Happiness. Static QR &amp; NFC Menu.</p>
    </div>
  </footer>

  <!-- Floating Cart Button -->
  <button type="button" class="fab-cart" id="fabCartBtn" aria-label="View Shopping Cart">
    <span>🛒 View Cart</span>
    <span class="fab-badge" id="fabCartCount">0</span>
    <span class="fab-total" id="fabCartTotal">₹0</span>
  </button>

  <!-- Food Customization Modal / Bottom Sheet -->
  <div class="modal-backdrop" id="itemModalBackdrop" hidden>
    <div class="modal-sheet" role="dialog" aria-modal="true" aria-labelledby="modalItemTitle" tabindex="-1">
      <button type="button" class="modal-close" id="closeItemModalBtn" aria-label="Close food details">✕</button>
      <div class="modal-body" id="itemModalContent"></div>
    </div>
  </div>

  <!-- Shopping Cart & WhatsApp Order Drawer -->
  <div class="drawer-backdrop" id="cartDrawerBackdrop" hidden>
    <aside class="cart-drawer" role="dialog" aria-modal="true" aria-labelledby="cartDrawerTitle" tabindex="-1">
      <div class="drawer-header">
        <h2 id="cartDrawerTitle" class="brand-font">Your Order Cart</h2>
        <button type="button" class="modal-close" id="closeCartDrawerBtn" aria-label="Close shopping cart">✕</button>
      </div>

      <div id="cartItemsContainer" class="drawer-body"></div>

      <div id="cartCheckoutSection" class="drawer-footer">
        <div class="bill-summary" id="cartBillSummary"></div>

        <form id="whatsappOrderForm" class="checkout-form" novalidate>
          <h3>Order on WhatsApp</h3>
          <div class="form-row">
            <label for="custName">Customer Name *</label>
            <input type="text" id="custName" name="custName" required placeholder="Enter your name" />
          </div>
          <div class="form-row">
            <label for="custPhone">Mobile Number *</label>
            <input type="tel" id="custPhone" name="custPhone" required placeholder="+91 XXXXX XXXXX" />
          </div>
          <div class="form-row two-col">
            <div>
              <label for="orderType">Order Preference</label>
              <select id="orderType" name="orderType">
                <option value="Dine-In">Dine-In</option>
                <option value="Takeaway">Takeaway</option>
                <option value="Delivery">Delivery</option>
              </select>
            </div>
            <div>
              <label for="orderTable">Table Number</label>
              <input type="text" id="orderTable" name="orderTable" placeholder="e.g. T01" />
            </div>
          </div>
          <div class="form-row">
            <label for="orderBranch">Select Branch</label>
            <select id="orderBranch" name="orderBranch"></select>
          </div>
          <div class="form-row">
            <label for="orderNotes">Special Instructions</label>
            <textarea id="orderNotes" name="orderNotes" rows="2" placeholder="Spice level, delivery instructions, extra dips..."></textarea>
          </div>

          <button type="submit" class="btn btn-whatsapp btn-full">Prepare &amp; Open WhatsApp Order</button>
          <p class="handoff-note">This prepares your order summary in WhatsApp. Your order is <strong>not</strong> auto-confirmed until you tap <strong>Send</strong> inside WhatsApp.</p>
        </form>
      </div>
    </aside>
  </div>

  <!-- Info / Legal Modal -->
  <div class="modal-backdrop" id="infoModalBackdrop" hidden>
    <div class="modal-sheet modal-compact" role="dialog" aria-modal="true" aria-labelledby="infoModalTitle" tabindex="-1">
      <button type="button" class="modal-close" id="closeInfoModalBtn" aria-label="Close dialog">✕</button>
      <h2 id="infoModalTitle" class="brand-font"></h2>
      <div id="infoModalBody" class="info-modal-body"></div>
    </div>
  </div>

  <!-- Toast Notifications -->
  <div id="toastContainer" class="toast-container" aria-live="polite"></div>

  <script src="script.js"></script>
</body>
</html>