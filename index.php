
<?php
$name = "";
$email = "";
$message = "";
$errors = [];
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if ($name === "") {
        $errors["name"] = "Please enter your name.";
    }

    if ($email === "") {
        $errors["email"] = "Please enter your email.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Please enter a valid email address.";
    }

    if ($message === "") {
        $errors["message"] = "Please enter a message.";
    }

    if (empty($errors)) {
        $success = true;
        $name = "";
        $email = "";
        $message = "";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="QuickPOS helps businesses manage sales, inventory and customers in one simple platform.">
    <title>QuickPOS | Run Your Business Smarter</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <div class="container nav-content">
        <a href="#home" class="logo">
            <span class="logo-icon">Q</span>
            Quick<span>POS</span>
        </a>

        <nav class="nav-links">
            <a href="#features">Features</a>
            <a href="#products">Products</a>
            <a href="#pricing">Pricing</a>
            <a href="#contact">Contact</a>
        </nav>

        <a href="#pricing" class="btn btn-small">Get Started <span>↗</span></a>
    </div>
</header>

<main>
    <section class="hero" id="home" aria-labelledby="hero-title">
        <div class="container hero-grid">

            <div class="hero-content">
                <div class="eyebrow">
                    <span class="status-dot" aria-hidden="true"></span>
                    SMARTER BUSINESS STARTS HERE
                </div>

                <h1 id="hero-title">
                    Run your business.<br>
                    Not your <span>headaches.</span>
                </h1>

                <p class="hero-description">
                    One simple platform to manage sales, track inventory
                    and understand your business — all in real time.
                </p>

                <div class="hero-actions">
                    <a href="#pricing" class="btn">Get Started Free <span aria-hidden="true">↗</span></a>
                    <a href="#features" class="btn btn-outline">Explore Features <span aria-hidden="true">→</span></a>
                </div>

                <div class="hero-proof">
                    <div class="avatar-stack" aria-hidden="true">
                        <span>A</span>
                        <span>M</span>
                        <span>S</span>
                    </div>
                    <div>
                        <strong>Built for growing businesses</strong>
                        <p>Simple, smart and reliable.</p>
                    </div>
                </div>
            </div>

            <div class="dashboard-wrap" role="img" aria-label="QuickPOS dashboard preview showing sales, orders, and performance">
                <div class="dashboard-glow"></div>

                <div class="dashboard">
                    <div class="dashboard-top">
                        <div class="dashboard-brand">
                            <span class="mini-logo">Q</span>
                            <div>
                                <strong>QuickPOS</strong>
                                <small>BUSINESS OVERVIEW</small>
                            </div>
                        </div>
                        <span class="live-badge"><span></span> Live dashboard</span>
                    </div>

                    <div class="dashboard-heading">
                        <div>
                            <h3>Good morning 👋</h3>
                            <p>Here's what's happening today.</p>
                        </div>
                        <span class="date-pill">Today ▾</span>
                    </div>

                    <div class="stats-grid">
                        <div class="stat-card">
                            <span class="stat-label">Total Sales</span>
                            <strong>$8,420</strong>
                            <small class="positive">↗ 12.8% this week</small>
                            <div class="stat-icon purple-icon">$</div>
                        </div>

                        <div class="stat-card">
                            <span class="stat-label">Orders</span>
                            <strong>248</strong>
                            <small class="positive">↗ 8.2% this week</small>
                            <div class="stat-icon pink-icon">▤</div>
                        </div>
                    </div>

                    <div class="chart-card">
                        <div class="chart-heading">
                            <div>
                                <strong>Sales performance</strong>
                                <p>This week</p>
                            </div>
                            <span class="date-pill">This week ▾</span>
                        </div>

                        <div class="chart">
                            <div class="chart-y-labels">
                                <span>$8k</span>
                                <span>$6k</span>
                                <span>$4k</span>
                                <span>$2k</span>
                            </div>

                            <div class="chart-area">
                                <div class="chart-grid-lines">
                                    <i></i><i></i><i></i><i></i>
                                </div>
                                <div class="bars">
                                    <div class="bar-item"><div class="bar" style="height:42%"></div><span>Mon</span></div>
                                    <div class="bar-item"><div class="bar" style="height:64%"></div><span>Tue</span></div>
                                    <div class="bar-item"><div class="bar" style="height:51%"></div><span>Wed</span></div>
                                    <div class="bar-item"><div class="bar" style="height:82%"></div><span>Thu</span></div>
                                    <div class="bar-item"><div class="bar bar-highlight" style="height:70%"></div><span>Fri</span></div>
                                    <div class="bar-item"><div class="bar" style="height:94%"></div><span>Sat</span></div>
                                    <div class="bar-item"><div class="bar" style="height:58%"></div><span>Sun</span></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="dashboard-bottom">
                        <div>
                            <span class="bottom-dot"></span>
                            <span>Inventory status</span>
                        </div>
                        <strong>All systems operational</strong>
                    </div>
                </div>

                <div class="floating-card">
                    <div class="floating-icon">↗</div>
                    <div>
                        <small>Sales growth</small>
                        <strong>+24.6%</strong>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section class="trust-strip">
        <div class="container trust-content">
            <span>MADE FOR EVERYDAY BUSINESS</span>
            <div><span class="trust-symbol">✳</span> Retail stores</div>
            <div><span class="trust-symbol">▦</span> Local shops</div>
            <div><span class="trust-symbol">◈</span> Growing teams</div>
        </div>
    </section>

    <section class="section features-section" id="features">
        <div class="container">
            <div class="section-heading">
                <span class="section-tag">EVERYTHING IN ONE PLACE</span>
                <h2>Less busywork.<br><span>More business.</span></h2>
                <p>Tools that make managing your daily operations easier, faster and more organized.</p>
            </div>

            <div class="features-grid">
                <article class="feature-card">
                    <div class="feature-icon icon-purple">▤</div>
                    <h3>Smart Inventory</h3>
                    <p>Keep track of your products, monitor stock levels and know when it's time to restock.</p>
                    <a href="#products">Explore products <span>→</span></a>
                </article>

                <article class="feature-card">
                    <div class="feature-icon icon-pink">↗</div>
                    <h3>Sales Analytics</h3>
                    <p>Understand your sales performance with clear summaries and easy-to-read reports.</p>
                    <a href="#pricing">Explore feature <span>→</span></a>
                </article>

                <article class="feature-card">
                    <div class="feature-icon icon-blue">♙</div>
                    <h3>Customer Management</h3>
                    <p>Keep customer information organized and build stronger customer relationships.</p>
                    <a href="#contact">Explore feature <span>→</span></a>
                </article>

                <article class="feature-card">
                    <div class="feature-icon icon-orange">⌘</div>
                    <h3>Easy Integration</h3>
                    <p>Bring your everyday business workflow together in one simple and convenient place.</p>
                    <a href="#pricing">Explore feature <span>→</span></a>
                </article>
            </div>
        </div>
    </section>

    <section class="benefits-section">
        <div class="container benefits-grid">
            <div class="benefits-content">
                <span class="section-tag">YOUR BUSINESS, SIMPLIFIED</span>
                <h2>Know what's happening.<br><span>Every single day.</span></h2>
                <p>Spend less time juggling spreadsheets and more time focusing on the work that matters.</p>

                <ul class="benefit-list">
                    <li><span>✓</span> See sales and orders at a glance</li>
                    <li><span>✓</span> Keep inventory organized</li>
                    <li><span>✓</span> Make informed business decisions</li>
                </ul>

                <a href="#pricing" class="btn">Find Your Plan <span>→</span></a>
            </div>

            <div class="benefit-visual">
                <div class="mini-report">
                    <div class="report-top">
                        <div>
                            <small>REVENUE OVERVIEW</small>
                            <h3>$24,680.00</h3>
                        </div>
                        <span class="positive-pill">+18.4%</span>
                    </div>
                    <p class="report-subtitle">Compared to the previous month</p>

                    <div class="report-chart">
                        <div class="report-bar" style="height:35%"></div>
                        <div class="report-bar" style="height:52%"></div>
                        <div class="report-bar" style="height:43%"></div>
                        <div class="report-bar" style="height:70%"></div>
                        <div class="report-bar" style="height:58%"></div>
                        <div class="report-bar" style="height:85%"></div>
                        <div class="report-bar report-bar-active" style="height:100%"></div>
                    </div>

                    <div class="report-labels">
                        <span>Jan</span><span>Feb</span><span>Mar</span>
                        <span>Apr</span><span>May</span><span>Jun</span><span>Jul</span>
                    </div>

                    <div class="report-footer">
                        <span><i class="legend-dot"></i> Total revenue</span>
                        <strong>Updated today</strong>
                    </div>
                </div>
                <div class="decorative-circle circle-one"></div>
                <div class="decorative-circle circle-two"></div>
            </div>
        </div>
    </section>

    <!-- Available Products with Search -->
    <section class="section available-products" id="products">
        <div class="container">
            <div class="section-heading">
                <span class="section-tag">OUR INVENTORY</span>
                <h2>View Available Products</h2>
                <p>Search our sample inventory to find the product you need.</p>
            </div>

            <div class="product-search">
                <label for="productSearch">Search products</label>
                <div class="search-input-wrap">
                    <span class="search-icon" aria-hidden="true">⌕</span>
                    <input
                        type="search"
                        id="productSearch"
                        placeholder="Enter a product name..."
                        autocomplete="off"
                        aria-label="Search products by name"
                    >
                    <button type="button" id="clearProductSearch" class="clear-search" hidden>
                        Clear
                    </button>
                </div>
                <p class="search-hint">Try Smartphone, Headphones or Watch.</p>
            </div>

            <p id="productResults" class="product-results" aria-live="polite">
                Showing 3 products
            </p>

            <div class="product-grid" id="productGrid">
                <article
                    class="product-card"
                    data-product-name="Smartphone"
                    data-product-category="Electronics"
                    data-product-description="Powerful smartphone with a vibrant display and ample storage for everyday use."
                >
                    <div class="product-icon">📱</div>
                    <h3>Smartphone</h3>
                    <p class="product-category">Electronics</p>
                    <div class="product-details">
                        <span>Price</span>
                        <strong>Rs. 45,000</strong>
                    </div>
                    <span class="stock-status">Available</span>
                    <button type="button" class="btn btn-product-details" aria-label="View details for Smartphone">
                        View Details
                    </button>
                </article>

                <article
                    class="product-card"
                    data-product-name="Wireless Headphones"
                    data-product-category="Accessories"
                    data-product-description="Wireless over-ear headphones with clear sound and comfortable cushioning."
                >
                    <div class="product-icon">🎧</div>
                    <h3>Wireless Headphones</h3>
                    <p class="product-category">Accessories</p>
                    <div class="product-details">
                        <span>Price</span>
                        <strong>Rs. 5,000</strong>
                    </div>
                    <span class="stock-status">Available</span>
                    <button type="button" class="btn btn-product-details" aria-label="View details for Wireless Headphones">
                        View Details
                    </button>
                </article>

                <article
                    class="product-card"
                    data-product-name="Smart Watch"
                    data-product-category="Wearables"
                    data-product-description="Smart watch with fitness tracking and notifications to keep you connected."
                >
                    <div class="product-icon">⌚</div>
                    <h3>Smart Watch</h3>
                    <p class="product-category">Wearables</p>
                    <div class="product-details">
                        <span>Price</span>
                        <strong>Rs. 8,500</strong>
                    </div>
                    <span class="stock-status">Available</span>
                    <button type="button" class="btn btn-product-details" aria-label="View details for Smart Watch">
                        View Details
                    </button>
                </article>
            </div>

            <div id="noProductsMessage" class="no-products-message" hidden>
                <div class="no-products-icon">⌕</div>
                <h3>No products found</h3>
                <p>Try another product name or clear your search.</p>
                <button type="button" id="resetProductSearch" class="btn">
                    Show All Products
                </button>
            </div>

            <dialog class="product-detail-dialog" id="productDetailsDialog" aria-labelledby="productDetailsTitle">
                <div class="product-detail-content">
                    <button type="button" class="product-detail-close" id="closeProductDetails" aria-label="Close product details">
                        &times;
                    </button>
                    <div class="product-detail-icon" id="productDetailsIcon" aria-hidden="true"></div>
                    <p class="product-detail-category" id="productDetailsCategory"></p>
                    <h3 id="productDetailsTitle"></h3>
                    <p class="product-detail-description" id="productDetailsDescription"></p>
                    <dl class="product-detail-facts">
                        <div>
                            <dt>Price</dt>
                            <dd id="productDetailsPrice"></dd>
                        </div>
                        <div>
                            <dt>Availability</dt>
                            <dd id="productDetailsAvailability"></dd>
                        </div>
                    </dl>
                </div>
            </dialog>
        </div>
    </section>

    <section class="section pricing-section" id="pricing">
        <div class="container">
            <div class="section-heading">
                <span class="section-tag">SIMPLE, TRANSPARENT PRICING</span>
                <h2>A plan for every <span>business.</span></h2>
                <p>Start with what you need today and choose the plan that fits your business.</p>
            </div>

            <div class="pricing-grid">
                <article class="pricing-card">
                    <div class="plan-name">Basic</div>
                    <p class="plan-description">For small shops getting started.</p>
                    <div class="price">$19 <span>/ month</span></div>
                    <a href="#contact" class="btn btn-pricing">Choose Basic</a>
                    <div class="plan-divider"></div>
                    <strong class="includes-title">What's included</strong>
                    <ul>
                        <li><span>✓</span> Sales tracking</li>
                        <li><span>✓</span> Basic inventory</li>
                        <li><span>✓</span> Daily sales summary</li>
                        <li><span>✓</span> Email support</li>
                    </ul>
                </article>

                <article class="pricing-card popular-plan">
                    <div class="popular-label">MOST POPULAR</div>
                    <div class="plan-name">Pro</div>
                    <p class="plan-description">For growing businesses.</p>
                    <div class="price">$49 <span>/ month</span></div>
                    <a href="#contact" class="btn">Choose Pro <span>→</span></a>
                    <div class="plan-divider"></div>
                    <strong class="includes-title">Everything in Basic, plus</strong>
                    <ul>
                        <li><span>✓</span> Advanced sales analytics</li>
                        <li><span>✓</span> Low-stock alerts</li>
                        <li><span>✓</span> Customer management</li>
                        <li><span>✓</span> Priority support</li>
                    </ul>
                </article>

                <article class="pricing-card">
                    <div class="plan-name">Enterprise</div>
                    <p class="plan-description">For larger teams and operations.</p>
                    <div class="price">$99 <span>/ month</span></div>
                    <a href="#contact" class="btn btn-pricing">Choose Enterprise</a>
                    <div class="plan-divider"></div>
                    <strong class="includes-title">Everything in Pro, plus</strong>
                    <ul>
                        <li><span>✓</span> Multiple locations</li>
                        <li><span>✓</span> Team management</li>
                        <li><span>✓</span> Custom reports</li>
                        <li><span>✓</span> Dedicated support</li>
                    </ul>
                </article>
            </div>
            <p class="pricing-note">Illustrative project pricing. No payments are collected on this demo website.</p>
        </div>
    </section>

    <section class="contact-section" id="contact">
        <div class="container contact-grid">
            <div class="contact-content">
                <span class="section-tag">LET'S TALK BUSINESS</span>
                <h2>Have a question?<br><span>We're here to help.</span></h2>
                <p>Tell us a little about what you need. Send us a message using the form and we'll show your submission status.</p>

                <div class="contact-detail">
                    <div class="contact-detail-icon">✉</div>
                    <div>
                        <strong>Get in touch</strong>
                        <p>Use the contact form to send your message.</p>
                    </div>
                </div>

                <div class="contact-detail">
                    <div class="contact-detail-icon">◷</div>
                    <div>
                        <strong>Built for busy teams</strong>
                        <p>Simple tools to help you focus on your business.</p>
                    </div>
                </div>
            </div>

            <div class="contact-form-card">
                <h3>Send us a message</h3>
                <p class="form-subtitle">Fill in the details below.</p>

                <?php if ($success): ?>
                    <div class="success-message" role="status">
                        Thank you! Your form has been submitted successfully.
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="error-summary" role="alert">
                        Please correct the highlighted fields.
                    </div>
                <?php endif; ?>

                <form action="#contact" method="post" class="contact-form">
                    <div class="form-group">
                        <label for="name">Your name</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Enter your name"
                            value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>"
                            required
                        >
                        <?php if (isset($errors["name"])): ?>
                            <small class="field-error"><?php echo htmlspecialchars($errors["name"], ENT_QUOTES, 'UTF-8'); ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="email">Email address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="you@example.com"
                            value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
                            required
                        >
                        <?php if (isset($errors["email"])): ?>
                            <small class="field-error"><?php echo htmlspecialchars($errors["email"], ENT_QUOTES, 'UTF-8'); ?></small>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="message">Your message</label>
                        <textarea
                            id="message"
                            name="message"
                            rows="4"
                            placeholder="How can we help you?"
                            required
                        ><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></textarea>
                        <?php if (isset($errors["message"])): ?>
                            <small class="field-error"><?php echo htmlspecialchars($errors["message"], ENT_QUOTES, 'UTF-8'); ?></small>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn submit-btn">Send Message <span>→</span></button>
                    <p class="form-note">Demo form only. Messages are validated but not stored or emailed.</p>
                </form>
            </div>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="container footer-main">
        <div class="footer-brand">
            <a href="#home" class="logo footer-logo">
                <span class="logo-icon">Q</span>
                Quick<span>POS</span>
            </a>
            <p>Simple tools for smarter business management.</p>
        </div>

        <div class="footer-links">
            <strong>Explore</strong>
            <a href="#features">Features</a>
            <a href="#products">Products</a>
            <a href="#pricing">Pricing</a>
            <a href="#contact">Contact</a>
        </div>

        <div class="footer-links">
            <strong>Get started</strong>
            <a href="#pricing">View plans</a>
            <a href="#contact">Talk to us</a>
            <a href="#home">Back to top ↑</a>
        </div>
    </div>

    <div class="container footer-bottom">
        <p>© <?php echo date("Y"); ?> QuickPOS. All rights reserved.</p>
        <p>Designed for growing businesses.</p>
    </div>
</footer>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("productSearch");
    const productCards = document.querySelectorAll("#productGrid .product-card");
    const resultsMessage = document.getElementById("productResults");
    const noProductsMessage = document.getElementById("noProductsMessage");
    const clearButton = document.getElementById("clearProductSearch");
    const resetButton = document.getElementById("resetProductSearch");
    const detailsDialog = document.getElementById("productDetailsDialog");
    const closeDetailsButton = document.getElementById("closeProductDetails");
    const detailsIcon = document.getElementById("productDetailsIcon");
    const detailsCategory = document.getElementById("productDetailsCategory");
    const detailsTitle = document.getElementById("productDetailsTitle");
    const detailsDescription = document.getElementById("productDetailsDescription");
    const detailsPrice = document.getElementById("productDetailsPrice");
    const detailsAvailability = document.getElementById("productDetailsAvailability");

    productCards.forEach(function (card) {
        const detailsButton = card.querySelector(".btn-product-details");

        detailsButton.addEventListener("click", function () {
            detailsIcon.textContent = card.querySelector(".product-icon").textContent;
            detailsCategory.textContent = card.dataset.productCategory;
            detailsTitle.textContent = card.querySelector("h3").textContent;
            detailsDescription.textContent = card.dataset.productDescription;
            detailsPrice.textContent = card.querySelector(".product-details strong").textContent;
            detailsAvailability.textContent = card.querySelector(".stock-status").textContent;
            detailsDialog.showModal();
        });
    });

    closeDetailsButton.addEventListener("click", function () {
        detailsDialog.close();
    });

    detailsDialog.addEventListener("click", function (event) {
        if (event.target === detailsDialog) {
            detailsDialog.close();
        }
    });

    function filterProducts() {
        const searchTerm = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        productCards.forEach(function (card) {
            const productName = card.dataset.productName.toLowerCase();
            const matches = productName.includes(searchTerm);

            card.hidden = !matches;

            if (matches) {
                visibleCount++;
            }
        });

        resultsMessage.textContent =
            "Showing " + visibleCount +
            (visibleCount === 1 ? " product" : " products");

        noProductsMessage.hidden = visibleCount !== 0;
        clearButton.hidden = searchInput.value.length === 0;
    }

    searchInput.addEventListener("input", filterProducts);

    clearButton.addEventListener("click", function () {
        searchInput.value = "";
        filterProducts();
        searchInput.focus();
    });

    resetButton.addEventListener("click", function () {
        searchInput.value = "";
        filterProducts();
        searchInput.focus();
    });

    filterProducts();
});
</script>

</body>
</html>
