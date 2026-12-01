<?php
$pagetitle = "";
$meta_keywords = "";
$meta_description = "";
?>
<?php include 'header.php'; ?>
<!-- ================= PAGE: VENUE & GENERAL INFORMATION ================= -->
<section class="japan-venue-page">

    <!-- Hero Banner & Breadcrumbs -->
    <div class="hk-venue-hero">
        <div class="container">
            <div class="hk-hero-content">
                <span class="hk-eyebrow">
                    Ai and Automation in Drug Development CONFERENCE 2027
                </span>

                <h1>Venue & General Information</h1>

                <p>
                    Discover Japan's vibrant culture, distinctive cuisine,
                    and convenient international travel experience.
                </p>

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb hk-breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="index.php">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Venue & General Information
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <!-- General Information -->
    <div class="hk-general-section">
        <div class="container">

            <div class="hk-section-heading">
                <span class="hk-section-label">PLAN YOUR VISIT</span>
                <h2>General <span>Information</span></h2>
                <p>
                    Essential information to help conference attendees prepare
                    for their visit to Japan.
                </p>
            </div>

            <div class="row g-4">

                <!-- Currency -->
                <div class="col-lg-6">
                    <article class="hk-info-card">
                        <div class="hk-info-icon">
                            <i class="fa-solid fa-money-bill-wave"></i>
                        </div>

                        <div class="hk-info-content">
                            <span class="hk-card-number">01 / INFORMATION</span>
                            <h3>Currency</h3>

                            <p>
                                The official currency of Japan is the
                                <strong>Japan Dollar (HKD, HK$)</strong>.
                                Credit and debit cards are widely accepted at
                                hotels, restaurants, shopping malls, and many
                                retail outlets. IC transportation cards such as Suica and PASMO and contactless
                                payment options are also commonly used for public
                                transportation and everyday purchases. It is
                                advisable to carry a small amount of cash for
                                local markets, smaller shops, and traditional eateries.
                            </p>
                        </div>
                    </article>
                </div>

                <!-- Language -->
                <div class="col-lg-6">
                    <article class="hk-info-card">
                        <div class="hk-info-icon">
                            <i class="fa-solid fa-language"></i>
                        </div>

                        <div class="hk-info-content">
                            <span class="hk-card-number">02 / INFORMATION</span>
                            <h3>Language</h3>

                            <p>
                                <strong>Japanese</strong> is the official and most widely spoken language
                                in Japan. English is commonly understood in major
                                international hotels, airports, tourist destinations,
                                and business districts, although proficiency can vary
                                in smaller cities and local establishments. Major
                                railway stations and public transportation systems
                                often provide English signage and announcements.
                            </p>
                        </div>
                    </article>
                </div>

            </div>
        </div>
    </div>

    <!-- Japan Destination Image -->
    <div class="hk-destination-section">
        <div class="container">
            <div class="hk-destination-card">

                <div class="hk-destination-image">
                    <img
                        src="https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=1400&q=85"
                        alt="Japan skyline and Victoria Harbour"
                        loading="lazy">

                    <span class="hk-image-tag">
                        <i class="fa-solid fa-location-dot"></i>
                        Japan
                    </span>
                </div>

                <div class="hk-destination-content">
                    <span class="hk-section-label">YOUR CONFERENCE DESTINATION</span>

                    <h2>A Land of <span>Tradition & Innovation</span></h2>

                    <p>
                        Experience a dynamic international destination where
                        business, culture, culinary traditions, and modern
                        city life come together.
                    </p>

                    <div class="hk-destination-points">
                        <div>
                            <i class="fa-solid fa-globe"></i>
                            <span>International Business & Technology Hub</span>
                        </div>

                        <div>
                            <i class="fa-solid fa-utensils"></i>
                            <span>Rich Cultural Heritage</span>
                        </div>

                        <div>
                            <i class="fa-solid fa-language"></i>
                            <span>Distinctive Japanese Culinary Traditions</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    
<!-- ==========================================
     JAPAN DESTINATIONS – INTERACTIVE MAP
     Bootstrap 5 + Leaflet
=========================================== -->

<!-- Leaflet CSS -->
<link rel="stylesheet"
      href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<style>
/* SECTION */
.japan-explore {
    padding: 90px 0;
    background: #f5f8fb;
    overflow: hidden;
}

.japan-heading {
    text-align: center;
    margin-bottom: 50px;
}

.japan-heading .eyebrow {
    color: #c58c48;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 3px;
    text-transform: uppercase;
}

.japan-heading h2 {
    color: #102b45;
    font-size: clamp(30px, 4vw, 46px);
    font-weight: 800;
    margin: 12px 0;
}

.japan-heading p {
    color: #718096;
    max-width: 700px;
    margin: auto;
    line-height: 1.8;
}

/* MAIN LAYOUT */
.japan-map-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.65fr) minmax(300px, .85fr);
    gap: 25px;
    align-items: stretch;
}

/* MAP */
.japan-map-panel {
    position: relative;
    min-width: 0;
    background: #dce8ed;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 45px rgba(16,43,69,.12);
}

#japanMap {
    width: 100%;
    height: 820px;
    z-index: 1;
}

.japan-map-tag {
    position: absolute;
    z-index: 500;
    top: 20px;
    left: 20px;
    padding: 12px 18px;
    border-radius: 10px;
    background: rgba(255,255,255,.95);
    color: #102b45;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1px;
    box-shadow: 0 4px 15px rgba(0,0,0,.12);
}

/* DESTINATION TIMELINE */
.japan-timeline {
    height: 820px;
    overflow-y: auto;
    padding: 22px;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 15px 45px rgba(16,43,69,.08);
}

.japan-timeline::-webkit-scrollbar {
    width: 5px;
}

.japan-timeline::-webkit-scrollbar-thumb {
    background: #cbd5df;
    border-radius: 10px;
}

.japan-timeline-title {
    padding-bottom: 18px;
    border-bottom: 1px solid #edf0f3;
    margin-bottom: 20px;
}

.japan-timeline-title span {
    color: #c58c48;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 2px;
}

.japan-timeline-title h3 {
    color: #102b45;
    font-size: 23px;
    font-weight: 800;
    margin: 6px 0 0;
}

/* DESTINATION ITEM */
.japan-destination {
    position: relative;
    display: flex;
    gap: 14px;
    padding: 13px;
    margin-bottom: 12px;
    border: 1px solid #edf0f3;
    border-radius: 13px;
    cursor: pointer;
    transition: .3s ease;
    background: #fff;
}

.japan-destination:hover,
.japan-destination.active {
    border-color: #c58c48;
    background: #fffaf3;
    transform: translateX(4px);
    box-shadow: 0 7px 20px rgba(16,43,69,.08);
}

.japan-destination img {
    width: 105px;
    min-width: 105px;
    height: 88px;
    object-fit: cover;
    border-radius: 9px;
}

.japan-destination-info {
    min-width: 0;
    align-self: center;
}

.japan-destination-info .number {
    display: block;
    color: #c58c48;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
    margin-bottom: 4px;
}

.japan-destination-info h4 {
    color: #102b45;
    font-size: 16px;
    font-weight: 800;
    margin: 0 0 5px;
}

.japan-destination-info p {
    color: #788797;
    font-size: 12px;
    line-height: 1.5;
    margin: 0;
}

/* MAP MARKERS */
.japan-marker {
    background: transparent;
    border: none;
}

.japan-marker-number {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 38px;
    height: 38px;
    border: 3px solid #fff;
    border-radius: 50%;
    background: #102b45;
    color: #fff;
    font-size: 13px;
    font-weight: 800;
    box-shadow: 0 3px 12px rgba(0,0,0,.3);
    transition: .25s ease;
}

.japan-marker.active .japan-marker-number,
.japan-marker:hover .japan-marker-number {
    background: #c58c48;
    transform: scale(1.2);
}

/* PHOTO POPUP */
.leaflet-popup-content-wrapper {
    padding: 0;
    border-radius: 14px;
    overflow: hidden;
}

.leaflet-popup-content {
    width: 260px !important;
    margin: 0 !important;
}

.japan-popup {
    overflow: hidden;
    background: #fff;
}

.japan-popup img {
    display: block;
    width: 100%;
    height: 155px;
    object-fit: cover;
}

.japan-popup-body {
    padding: 15px;
}

.japan-popup-body span {
    color: #c58c48;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.japan-popup-body h4 {
    color: #102b45;
    font-size: 19px;
    font-weight: 800;
    margin: 7px 0;
}

.japan-popup-body p {
    color: #6e7c8b;
    font-size: 12px;
    line-height: 1.6;
    margin: 0;
}

/* ROUTE ANIMATION */
.japan-route-line {
    animation: japanRouteFlow 18s linear infinite;
}

@keyframes japanRouteFlow {
    to {
        stroke-dashoffset: -100;
    }
}

/* MAP FOOTNOTE */
.japan-map-note {
    text-align: center;
    color: #8492a0;
    font-size: 12px;
    margin-top: 20px;
}

/* RESPONSIVE */
@media(max-width: 991px) {
    .japan-map-layout {
        grid-template-columns: 1fr;
    }

    #japanMap {
        height: 580px;
    }

    .japan-timeline {
        height: auto;
        max-height: 650px;
    }
}

@media(max-width: 575px) {
    .japan-explore {
        padding: 60px 0;
    }

    #japanMap {
        height: 460px;
    }

    .japan-timeline {
        padding: 15px;
    }

    .japan-destination img {
        width: 90px;
        min-width: 90px;
        height: 78px;
    }

    .japan-destination-info h4 {
        font-size: 14px;
    }

    .japan-destination-info p {
        font-size: 11px;
    }
}
</style>


<section class="japan-explore" id="japan-destinations">

    <div class="container">

        <!-- SECTION HEADING -->
        <div class="japan-heading">
            <span class="eyebrow">Discover Japan</span>

            <h2>Explore the Beauty of Japan</h2>

            <p>
                From vibrant metropolitan cities and historic temples
                to breathtaking mountains and tropical islands,
                discover the remarkable destinations of Japan.
                Select a destination to explore its location and highlights.
            </p>
        </div>


        <!-- MAP + DESTINATION LIST -->
        <div class="japan-map-layout">

            <!-- INTERACTIVE MAP -->
            <div class="japan-map-panel">

                <div class="japan-map-tag">
                    <i class="bi bi-geo-alt-fill"></i>
                    JAPAN DESTINATION MAP
                </div>

                <div id="japanMap"></div>

            </div>


            <!-- VERTICAL DESTINATION TIMELINE -->
            <div class="japan-timeline">

                <div class="japan-timeline-title">
                    <span>10 PLACES TO DISCOVER</span>
                    <h3>Explore Destinations</h3>
                </div>

                <div id="japanDestinationList"></div>

            </div>

        </div>

        <p class="japan-map-note">
            <i class="bi bi-info-circle"></i>
            The connecting line is illustrative and does not represent
            an actual transport route or travel schedule.
        </p>

    </div>

</section>





    <!-- Local Cuisine -->
    <div class="hk-cuisine-section">
        <div class="container">

            <div class="hk-section-heading">
                <span class="hk-section-label">DISCOVER LOCAL FLAVOURS</span>
                <h2>Local <span>Cuisine</span></h2>

                <p>
                    Japan offers a vibrant culinary scene influenced by
                    <strong>traditional Japanese cooking techniques, seasonal ingredients, and regional specialities</strong>.
                    From sushi restaurants and traditional ramen shops to street-food markets
                    and fine-dining establishments, conference attendees can discover
                    a remarkable variety of authentic Japanese dishes throughout the country.
                </p>
            </div>

            <!-- Food Image Gallery -->
            <div class="row g-4 hk-food-gallery">

                <div class="col-md-6 col-lg-4">
                    <figure class="hk-food-image">
                        <img
                            src="https://images.unsplash.com/photo-1579871494447-9811cf80d66c?auto=format&fit=crop&w=900&q=85"
                            alt="Traditional Japanese sushi"
                            loading="lazy">
                        <figcaption>
                            <span>01</span>
                            <div>
                                <h3>Sushi</h3>
                                <p>Fresh seafood and carefully prepared vinegared rice</p>
                            </div>
                        </figcaption>
                    </figure>
                </div>

                <div class="col-md-6 col-lg-4">
                    <figure class="hk-food-image">
                        <img
                            src="https://images.unsplash.com/photo-1615361200141-f45040f367be?auto=format&fit=crop&w=900&q=85"
                            alt="Japanese ramen noodles"
                            loading="lazy">
                        <figcaption>
                            <span>02</span>
                            <div>
                                <h3>Ramen</h3>
                                <p>Japanese noodle soup with rich and flavourful broth</p>
                            </div>
                        </figcaption>
                    </figure>
                </div>

                <div class="col-md-6 col-lg-4">
                    <figure class="hk-food-image">
                        <img
                            src="https://images.unsplash.com/photo-1615361200141-f45040f367be?auto=format&fit=crop&w=900&q=85"
                            alt="Japanese tempura"
                            loading="lazy">
                        <figcaption>
                            <span>03</span>
                            <div>
                                <h3>Tempura</h3>
                                <p>Lightly battered and delicately fried seafood and vegetables</p>
                            </div>
                        </figcaption>
                    </figure>
                </div>

            </div>

        </div>
    </div>

    <!-- Signature Japan Dishes -->
    <div class="hk-dishes-section">
        <div class="container">

            <div class="hk-subsection-heading">
                <div>
                    <span class="hk-section-label">TASTE OF HONG KONG</span>
                    <h2>Signature <span>Japan Dishes</span></h2>
                </div>
                <span class="hk-heading-decoration">
                    <i class="fa-solid fa-bowl-food"></i>
                </span>
            </div>

            <div class="row g-3">

                <div class="col-md-6 col-lg-4">
                    <article class="hk-dish-card">
                        <span class="hk-dish-icon">
                            <i class="fa-solid fa-utensils"></i>
                        </span>
                        <div>
                            <h3>Sushi</h3>
                            <p>
                                A traditional Japanese dish featuring vinegared rice accompanied
                                by fresh seafood, vegetables, and other carefully
                                selected ingredients.
                            </p>
                        </div>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4">
                    <article class="hk-dish-card">
                        <span class="hk-dish-icon">
                            <i class="fa-solid fa-fire-burner"></i>
                        </span>
                        <div>
                            <h3>Ramen</h3>
                            <p>
                                A popular noodle soup served with flavourful broth, noodles,
                                meat, vegetables, and a variety of toppings.
                            </p>
                        </div>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4">
                    <article class="hk-dish-card">
                        <span class="hk-dish-icon">
                            <i class="fa-solid fa-bowl-rice"></i>
                        </span>
                        <div>
                            <h3>Tempura</h3>
                            <p>
                                Seafood and vegetables coated in a light batter and deep-fried
                                until crisp and golden.
                            </p>
                        </div>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4">
                    <article class="hk-dish-card">
                        <span class="hk-dish-icon">
                            <i class="fa-solid fa-drumstick-bite"></i>
                        </span>
                        <div>
                            <h3>Yakitori</h3>
                            <p>
                                Japanese-style grilled chicken skewers, seasoned with salt
                                or a savoury soy-based glaze.
                            </p>
                        </div>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4">
                    <article class="hk-dish-card">
                        <span class="hk-dish-icon">
                            <i class="fa-solid fa-cookie-bite"></i>
                        </span>
                        <div>
                            <h3>Japan Egg Tarts</h3>
                            <p>
                                A savoury Japanese pancake prepared with cabbage, flour,
                                eggs, and a selection of additional ingredients.
                            </p>
                        </div>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4">
                    <article class="hk-dish-card">
                        <span class="hk-dish-icon">
                            <i class="fa-solid fa-bread-slice"></i>
                        </span>
                        <div>
                            <h3>Mochi</h3>
                            <p>
                                A traditional Japanese rice cake made from glutinous rice,
                                enjoyed in sweet and savoury varieties.
                            </p>
                        </div>
                    </article>
                </div>

            </div>
        </div>
    </div>

    <!-- Traditional & Cultural Influences -->
    <div class="hk-culture-section">
        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-5">
                    <div class="hk-culture-image">
                        <img
                            src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1000&q=85"
                            alt="Restaurant dining atmosphere"
                            loading="lazy">

                        <div class="hk-culture-image-caption">
                            <i class="fa-solid fa-champagne-glasses"></i>
                            <div>
                                <strong>Traditional & Cultural Influences</strong>
                                <span>Explore the flavours of Japan</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <span class="hk-section-label">CULTURE & CULINARY HERITAGE</span>

                    <h2 class="hk-culture-title">
                        Traditional & <span>Cultural Influences</span>
                    </h2>

                    <p class="hk-culture-intro">
                        Discover Japan's distinctive culinary traditions, regional specialities,
                        and the cultural influences that have shaped its internationally
                        recognised food culture.
                    </p>

                    <div class="hk-culture-list">

                        <div class="hk-culture-item">
                            <span class="hk-culture-item-icon">
                                <i class="fa-solid fa-fish"></i>
                            </span>
                            <div>
                                <h3>Japanese Tea Culture</h3>
                                <p>
                                    Experience traditional Japanese green tea, including matcha,
                                    which plays an important role in Japanese hospitality
                                    and cultural ceremonies.
                                </p>
                            </div>
                        </div>

                        <div class="hk-culture-item">
                            <span class="hk-culture-item-icon">
                                <i class="fa-solid fa-mug-hot"></i>
                            </span>
                            <div>
                                <h3>Japan Milk Tea</h3>
                                <p>
                                    A traditional Japanese soup prepared with fermented soybean paste,
                                    often served with tofu, seaweed, and seasonal ingredients.
                                </p>
                            </div>
                        </div>

                        <div class="hk-culture-item">
                            <span class="hk-culture-item-icon">
                                <i class="fa-solid fa-bowl-rice"></i>
                            </span>
                            <div>
                                <h3>Udon & Soba</h3>
                                <p>
                                    Traditional Japanese noodles made from wheat or buckwheat,
                                    served hot in broth or chilled with dipping sauces.
                                </p>
                            </div>
                        </div>

                        <div class="hk-culture-item">
                            <span class="hk-culture-item-icon">
                                <i class="fa-solid fa-store"></i>
                            </span>
                            <div>
                                <h3>Street Food</h3>
                                <p>
                                    Discover popular local favourites such as takoyaki, yakisoba,
                                    taiyaki, and Japanese-style grilled snacks.
                                </p>
                            </div>
                        </div>

                        <div class="hk-culture-item">
                            <span class="hk-culture-item-icon">
                                <i class="fa-solid fa-earth-asia"></i>
                            </span>
                            <div>
                                <h3>International Cuisine</h3>
                                <p>
                                    Japan offers an extensive selection of international dining experiences,
                                    including Italian, French, Indian, Korean, Chinese,
                                    and other global cuisines, particularly in major cities.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Closing Banner -->
    <div class="hk-venue-closing">
        <div class="container">
            <div class="hk-closing-inner">
                <span class="hk-closing-icon">
                    <i class="fa-solid fa-location-dot"></i>
                </span>

                <h2>Experience Japan</h2>

                <p>
                    Make the most of your conference visit by discovering Japan's rich
                    cultural heritage, exceptional culinary traditions, technological
                    innovation, and welcoming international atmosphere.
                </p>
            </div>
        </div>
    </div>

</section>


<style>
/* ==========================================================
   JAPAN VENUE PAGE
   Bootstrap 5 compatible
   All styles scoped to .japan-venue-page
========================================================== */

.japan-venue-page {
    --hk-navy: #071a30;
    --hk-navy-light: #102e4d;
    --hk-blue: #1476d4;
    --hk-cyan: #35c8dc;
    --hk-heading: #14283f;
    --hk-text: #5b6a7b;
    --hk-light: #f3f7fb;
    color: var(--hk-text);
    overflow: hidden;
}

.japan-venue-page *,
.japan-venue-page *::before,
.japan-venue-page *::after {
    box-sizing: border-box;
}

.japan-venue-page img {
    max-width: 100%;
}

/* HERO */

.japan-venue-page .hk-venue-hero {
    position: relative;
    display: flex;
    align-items: center;
    min-height: 350px;
    padding: 75px 0;
    background:
        linear-gradient(105deg, rgba(5, 19, 37, .94), rgba(8, 42, 72, .79)),
        url("https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=2000&q=85")
        center 45% / cover no-repeat;
}

.japan-venue-page .hk-hero-content {
    position: relative;
    z-index: 1;
    max-width: 800px;
}

.japan-venue-page .hk-eyebrow,
.japan-venue-page .hk-section-label {
    display: inline-block;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.8px;
    line-height: 1.8;
    text-transform: uppercase;
    color: var(--hk-blue);
}

.japan-venue-page .hk-eyebrow {
    color: var(--hk-cyan);
    margin-bottom: 14px;
}

.japan-venue-page .hk-venue-hero h1 {
    color: #fff;
    font-size: clamp(34px, 5vw, 54px);
    font-weight: 800;
    line-height: 1.16;
    letter-spacing: -1.2px;
    margin: 0 0 18px;
}

.japan-venue-page .hk-hero-content > p {
    max-width: 650px;
    color: #d5e1ec;
    font-size: 15px;
    line-height: 1.9;
    margin: 0 0 25px;
}

.japan-venue-page .hk-breadcrumb {
    padding: 0;
    margin: 0;
    background: transparent;
}

.japan-venue-page .hk-breadcrumb .breadcrumb-item,
.japan-venue-page .hk-breadcrumb .breadcrumb-item.active {
    color: #c8d7e5;
    font-size: 13px;
}

.japan-venue-page .hk-breadcrumb a {
    color: var(--hk-cyan);
    text-decoration: none;
}

.japan-venue-page .hk-breadcrumb a:hover {
    color: #fff;
}

.japan-venue-page .hk-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
    color: #8ea3b8;
}

/* SECTION HEADINGS */

.japan-venue-page .hk-section-heading {
    max-width: 790px;
    margin: 0 auto 45px;
    text-align: center;
}

.japan-venue-page .hk-section-heading h2,
.japan-venue-page .hk-culture-title {
    color: var(--hk-heading);
    font-size: clamp(28px, 3.5vw, 39px);
    font-weight: 800;
    line-height: 1.3;
    letter-spacing: -.8px;
    margin: 12px 0 17px;
}

.japan-venue-page .hk-section-heading h2 span,
.japan-venue-page .hk-culture-title span {
    color: var(--hk-blue);
}

.japan-venue-page .hk-section-heading > p,
.japan-venue-page .hk-destination-content > p,
.japan-venue-page .hk-culture-intro {
    font-size: 14px;
    line-height: 1.9;
    margin-bottom: 0;
}

/* GENERAL INFORMATION */

.japan-venue-page .hk-general-section {
    padding: 80px 0;
    background: #fff;
}

.japan-venue-page .hk-info-card {
    display: flex;
    align-items: flex-start;
    gap: 22px;
    height: 100%;
    padding: 30px;
    background: #fff;
    border: 1px solid #e5edf5;
    border-radius: 17px;
    box-shadow: 0 10px 32px rgba(7, 26, 48, .045);
    transition: transform .3s ease, box-shadow .3s ease;
}

.japan-venue-page .hk-info-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 17px 40px rgba(7, 26, 48, .09);
}

.japan-venue-page .hk-info-icon {
    display: grid;
    place-items: center;
    flex: 0 0 58px;
    width: 58px;
    height: 58px;
    color: var(--hk-blue);
    background: #eaf4ff;
    border: 1px solid #dcecff;
    border-radius: 15px;
    font-size: 23px;
}

.japan-venue-page .hk-info-content {
    min-width: 0;
}

.japan-venue-page .hk-card-number {
    color: #8b9bad;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.4px;
}

.japan-venue-page .hk-info-content h3 {
    color: var(--hk-heading);
    font-size: 23px;
    font-weight: 800;
    margin: 9px 0 13px;
}

.japan-venue-page .hk-info-content p {
    color: var(--hk-text);
    font-size: 13px;
    line-height: 1.95;
    margin: 0;
}

.japan-venue-page .hk-info-content strong {
    color: var(--hk-heading);
}

/* DESTINATION */

.japan-venue-page .hk-destination-section {
    padding: 15px 0 85px;
    background: #fff;
}

.japan-venue-page .hk-destination-card {
    display: grid;
    grid-template-columns: 1fr 1fr;
    overflow: hidden;
    background: var(--hk-light);
    border: 1px solid #e5edf5;
    border-radius: 22px;
}

.japan-venue-page .hk-destination-image {
    position: relative;
    min-height: 390px;
    overflow: hidden;
}

.japan-venue-page .hk-destination-image img {
    display: block;
    width: 100%;
    height: 100%;
    min-height: 390px;
    object-fit: cover;
    transition: transform .6s ease;
}

.japan-venue-page .hk-destination-card:hover .hk-destination-image img {
    transform: scale(1.04);
}

.japan-venue-page .hk-image-tag {
    position: absolute;
    bottom: 20px;
    left: 20px;
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 11px 15px;
    color: #fff;
    background: rgba(7, 26, 48, .88);
    border: 1px solid rgba(255, 255, 255, .15);
    border-radius: 9px;
    font-size: 12px;
    font-weight: 700;
}

.japan-venue-page .hk-image-tag i {
    color: var(--hk-cyan);
}

.japan-venue-page .hk-destination-content {
    align-self: center;
    padding: 40px;
}

.japan-venue-page .hk-destination-content h2 {
    color: var(--hk-heading);
    font-size: clamp(25px, 3vw, 35px);
    font-weight: 800;
    line-height: 1.35;
    letter-spacing: -.6px;
    margin: 12px 0 16px;
}

.japan-venue-page .hk-destination-content h2 span {
    color: var(--hk-blue);
}

.japan-venue-page .hk-destination-points {
    display: grid;
    gap: 14px;
    margin-top: 26px;
}

.japan-venue-page .hk-destination-points > div {
    display: flex;
    align-items: center;
    gap: 12px;
    color: var(--hk-heading);
    font-size: 12px;
    font-weight: 700;
}

.japan-venue-page .hk-destination-points i {
    display: grid;
    place-items: center;
    flex: 0 0 34px;
    width: 34px;
    height: 34px;
    color: var(--hk-blue);
    background: #e2efff;
    border-radius: 10px;
}

/* CUISINE */

.japan-venue-page .hk-cuisine-section {
    padding: 85px 0;
    background: var(--hk-light);
}

.japan-venue-page .hk-cuisine-section .hk-section-heading {
    margin-bottom: 38px;
}

.japan-venue-page .hk-food-image {
    position: relative;
    height: 100%;
    min-height: 280px;
    margin: 0;
    overflow: hidden;
    background: #dfe8f0;
    border-radius: 17px;
    box-shadow: 0 12px 30px rgba(7, 26, 48, .08);
}

.japan-venue-page .hk-food-image::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
        180deg,
        transparent 35%,
        rgba(4, 18, 34, .84) 100%
    );
    pointer-events: none;
}

.japan-venue-page .hk-food-image img {
    display: block;
    width: 100%;
    height: 300px;
    object-fit: cover;
    transition: transform .6s ease;
}

.japan-venue-page .hk-food-image:hover img {
    transform: scale(1.07);
}

.japan-venue-page .hk-food-image figcaption {
    position: absolute;
    z-index: 1;
    right: 20px;
    bottom: 20px;
    left: 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    color: #fff;
}

.japan-venue-page .hk-food-image figcaption > span {
    color: var(--hk-cyan);
    font-size: 29px;
    font-weight: 800;
}

.japan-venue-page .hk-food-image h3 {
    color: #fff;
    font-size: 19px;
    font-weight: 800;
    margin: 0 0 5px;
}

.japan-venue-page .hk-food-image figcaption p {
    color: #d4dfeb;
    font-size: 11px;
    margin: 0;
}

/* SIGNATURE DISHES */

.japan-venue-page .hk-dishes-section {
    padding: 85px 0;
    background: #fff;
}

.japan-venue-page .hk-subsection-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 35px;
}

.japan-venue-page .hk-subsection-heading h2 {
    color: var(--hk-heading);
    font-size: clamp(26px, 3vw, 36px);
    font-weight: 800;
    letter-spacing: -.6px;
    line-height: 1.35;
    margin: 10px 0 0;
}

.japan-venue-page .hk-subsection-heading h2 span {
    color: var(--hk-blue);
}

.japan-venue-page .hk-heading-decoration {
    display: grid;
    place-items: center;
    flex: 0 0 65px;
    width: 65px;
    height: 65px;
    color: var(--hk-blue);
    background: #eaf4ff;
    border-radius: 18px;
    font-size: 28px;
}

.japan-venue-page .hk-dish-card {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    height: 100%;
    padding: 22px;
    background: #fff;
    border: 1px solid #e6edf5;
    border-radius: 14px;
    transition: border-color .3s ease, transform .3s ease, box-shadow .3s ease;
}

.japan-venue-page .hk-dish-card:hover {
    transform: translateY(-4px);
    border-color: #c5def5;
    box-shadow: 0 12px 28px rgba(7, 26, 48, .06);
}

.japan-venue-page .hk-dish-icon {
    display: grid;
    place-items: center;
    flex: 0 0 43px;
    width: 43px;
    height: 43px;
    color: var(--hk-blue);
    background: #eaf4ff;
    border-radius: 12px;
    font-size: 17px;
}

.japan-venue-page .hk-dish-card h3 {
    color: var(--hk-heading);
    font-size: 16px;
    font-weight: 800;
    line-height: 1.45;
    margin: 0 0 8px;
}

.japan-venue-page .hk-dish-card p {
    color: var(--hk-text);
    font-size: 12px;
    line-height: 1.85;
    margin: 0;
}

/* TRADITIONAL & CULTURAL INFLUENCES */

.japan-venue-page .hk-culture-section {
    padding: 85px 0;
    background: var(--hk-light);
}

.japan-venue-page .hk-culture-image {
    position: relative;
    overflow: hidden;
    min-height: 540px;
    background: #e1e9f0;
    border-radius: 20px;
    box-shadow: 0 15px 38px rgba(7, 26, 48, .1);
}

.japan-venue-page .hk-culture-image > img {
    display: block;
    width: 100%;
    height: 540px;
    object-fit: cover;
    transition: transform .6s ease;
}

.japan-venue-page .hk-culture-image:hover > img {
    transform: scale(1.04);
}

.japan-venue-page .hk-culture-image-caption {
    position: absolute;
    right: 16px;
    bottom: 16px;
    left: 16px;
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 16px;
    color: #fff;
    background: rgba(7, 26, 48, .9);
    border: 1px solid rgba(255, 255, 255, .13);
    border-radius: 12px;
}

.japan-venue-page .hk-culture-image-caption > i {
    display: grid;
    place-items: center;
    flex: 0 0 42px;
    width: 42px;
    height: 42px;
    color: var(--hk-cyan);
    background: rgba(53, 200, 220, .12);
    border-radius: 10px;
    font-size: 18px;
}

.japan-venue-page .hk-culture-image-caption strong,
.japan-venue-page .hk-culture-image-caption span {
    display: block;
}

.japan-venue-page .hk-culture-image-caption strong {
    color: #fff;
    font-size: 12px;
    margin-bottom: 5px;
}

.japan-venue-page .hk-culture-image-caption span {
    color: #c7d7e6;
    font-size: 10px;
}

.japan-venue-page .hk-culture-title {
    margin-top: 12px;
}

.japan-venue-page .hk-culture-intro {
    margin-bottom: 25px;
}

.japan-venue-page .hk-culture-list {
    display: grid;
    gap: 0;
}

.japan-venue-page .hk-culture-item {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    padding: 18px 0;
    border-bottom: 1px solid #e0e8f0;
}

.japan-venue-page .hk-culture-item:last-child {
    border-bottom: 0;
}

.japan-venue-page .hk-culture-item-icon {
    display: grid;
    place-items: center;
    flex: 0 0 42px;
    width: 42px;
    height: 42px;
    color: var(--hk-blue);
    background: #e3efff;
    border-radius: 12px;
    font-size: 17px;
}

.japan-venue-page .hk-culture-item h3 {
    color: var(--hk-heading);
    font-size: 15px;
    font-weight: 800;
    margin: 1px 0 6px;
}

.japan-venue-page .hk-culture-item p {
    color: var(--hk-text);
    font-size: 12px;
    line-height: 1.85;
    margin: 0;
}

/* CLOSING BANNER */

.japan-venue-page .hk-venue-closing {
    padding: 70px 0;
    color: #d0deeb;
    background:
        radial-gradient(circle at 85% 15%, rgba(53, 200, 220, .14), transparent 30%),
        linear-gradient(125deg, #071a30, #103657);
}

.japan-venue-page .hk-closing-inner {
    max-width: 760px;
    margin: 0 auto;
    text-align: center;
}

.japan-venue-page .hk-closing-icon {
    display: grid;
    place-items: center;
    width: 62px;
    height: 62px;
    margin: 0 auto 20px;
    color: var(--hk-cyan);
    background: rgba(53, 200, 220, .12);
    border: 1px solid rgba(53, 200, 220, .25);
    border-radius: 18px;
    font-size: 25px;
}

.japan-venue-page .hk-closing-inner h2 {
    color: #fff;
    font-size: clamp(28px, 4vw, 40px);
    font-weight: 800;
    letter-spacing: -.6px;
    margin: 0 0 15px;
}

.japan-venue-page .hk-closing-inner p {
    color: #c8d8e7;
    font-size: 14px;
    line-height: 1.9;
    margin: 0;
}

/* RESPONSIVE */

@media (max-width: 991.98px) {
    .japan-venue-page .hk-info-card {
        padding: 25px;
    }

    .japan-venue-page .hk-destination-card {
        grid-template-columns: 1fr;
    }

    .japan-venue-page .hk-destination-image,
    .japan-venue-page .hk-destination-image img {
        min-height: 330px;
        height: 330px;
    }

    .japan-venue-page .hk-destination-content {
        padding: 32px;
    }

    .japan-venue-page .hk-culture-image,
    .japan-venue-page .hk-culture-image > img {
        min-height: 400px;
        height: 400px;
    }
}

@media (max-width: 575.98px) {
    .japan-venue-page .hk-venue-hero {
        min-height: 300px;
        padding: 55px 0;
    }

    .japan-venue-page .hk-venue-hero h1 {
        letter-spacing: -.6px;
    }

    .japan-venue-page .hk-hero-content > p {
        font-size: 13px;
    }

    .japan-venue-page .hk-general-section,
    .japan-venue-page .hk-cuisine-section,
    .japan-venue-page .hk-dishes-section,
    .japan-venue-page .hk-culture-section {
        padding: 50px 0;
    }

    .japan-venue-page .hk-section-heading {
        margin-bottom: 30px;
    }

    .japan-venue-page .hk-info-card {
        flex-direction: column;
        gap: 17px;
        padding: 23px;
    }

    .japan-venue-page .hk-info-content h3 {
        font-size: 21px;
    }

    .japan-venue-page .hk-destination-section {
        padding: 0 0 50px;
    }

    .japan-venue-page .hk-destination-image,
    .japan-venue-page .hk-destination-image img {
        min-height: 260px;
        height: 260px;
    }

    .japan-venue-page .hk-destination-content {
        padding: 25px;
    }

    .japan-venue-page .hk-food-image,
    .japan-venue-page .hk-food-image img {
        min-height: 260px;
        height: 260px;
    }

    .japan-venue-page .hk-subsection-heading h2 {
        font-size: 26px;
    }

    .japan-venue-page .hk-heading-decoration {
        flex-basis: 48px;
        width: 48px;
        height: 48px;
        font-size: 21px;
    }

    .japan-venue-page .hk-dish-card {
        padding: 18px;
    }

    .japan-venue-page .hk-culture-image,
    .japan-venue-page .hk-culture-image > img {
        min-height: 320px;
        height: 320px;
    }

    .japan-venue-page .hk-venue-closing {
        padding: 50px 0;
    }
}

@media (prefers-reduced-motion: reduce) {
    .japan-venue-page *,
    .japan-venue-page *::before,
    .japan-venue-page *::after {
        scroll-behavior: auto !important;
        transition-duration: .01ms !important;
        animation-duration: .01ms !important;
    }
}
</style>


<!-- Leaflet JavaScript -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    /* ==========================================
       DESTINATION DATA
    ========================================== */

    const destinations = [

        {
            name: "Tokyo",
            lat: 35.6762,
            lng: 139.6503,
            image: "https://www.cmgassets.com/s3fs-public/styles/opengraph/public/2025-12/minato-tokyo-tower-japan-takashi-miyazaki-via-unsplash.jpg",
            description: "Discover Japan's dynamic capital, with iconic skyscrapers, historic temples and vibrant city life."
        },

        {
            name: "Kyoto",
            lat: 35.0116,
            lng: 135.7681,
            image: "https://images.unsplash.com/photo-1764604186461-07354b3b1c68?auto=format&fit=crop&w=900&q=85",
            description: "Explore traditional temples, beautiful gardens and the timeless charm of old Japan."
        },

        {
            name: "Osaka",
            lat: 34.6937,
            lng: 135.5023,
            image: "https://2.bp.blogspot.com/-kIlzL9pkFrA/WkyKVURXl6I/AAAAAAABB3w/fet7zoY7w6MRB9F7LfdT3R9run3lnKN9ACLcBGAs/s1600/Osaka%2BFood%2BStreet%2B36.jpg",
            description: "Experience lively streets, dazzling neon lights and Japan's famous food culture."
        },

        {
            name: "Mount Fuji",
            lat: 35.3606,
            lng: 138.7274,
            image: "https://images.unsplash.com/photo-1717089634125-19f8ec12e86e?auto=format&fit=crop&w=900&q=85",
            description: "Admire Japan's iconic mountain and its spectacular surrounding landscapes."
        },

        {
            name: "Nara",
            lat: 34.6851,
            lng: 135.8048,
            image: "https://media.triple.guide/triple-cms/c_limit%2Cf_auto%2Ch_2048%2Cw_2048/c4a79110-0538-4089-b072-ce77c090d146.jpeg",
            description: "Visit historic temples and enjoy the famous free-roaming deer of Nara Park."
        },

        {
            name: "Hiroshima",
            lat: 34.3853,
            lng: 132.4553,
            image: "https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=900&q=85",
            description: "Discover a city of history, remembrance and remarkable cultural attractions."
        },

        {
            name: "Miyajima Island",
            lat: 34.2960,
            lng: 132.3197,
            image: "https://luxuryjapan.tv/cdn/shop/files/TE00010_miyajima.jpg?v=1737335950",
            description: "See the iconic floating torii gate and enjoy the island's scenic beauty."
        },

        {
            name: "Kanazawa",
            lat: 36.5613,
            lng: 136.6562,
            image: "https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=900&q=85",
            description: "Explore traditional districts, Japanese gardens and historic architecture."
        },

        {
            name: "Takayama",
            lat: 36.1461,
            lng: 137.2522,
            image: "https://images.unsplash.com/photo-1528360983277-13d401cdc186?auto=format&fit=crop&w=900&q=85",
            description: "Experience traditional mountain-town streets and beautiful alpine scenery."
        },

        {
            name: "Okinawa",
            lat: 26.2124,
            lng: 127.6809,
            image: "https://es.japanspecialist.com/documents/439822/3836087/1_Okinawa%2BIsland.jpg/636d9d95-fc79-6ef1-ab30-7355b0afd15f?download=true&t=1756118468430&version=1.0",
            description: "Enjoy tropical beaches, turquoise waters and the distinctive culture of Okinawa."
        }

    ];


    /* ==========================================
       CREATE MAP
    ========================================== */

    const map = L.map("japanMap", {
        scrollWheelZoom: false
    });

    L.tileLayer(
        "https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",
        {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 18
        }
    ).addTo(map);


    /* ==========================================
       MAP MARKERS + POPUPS
    ========================================== */

    const markerList = [];
    const mapPoints = [];

    destinations.forEach(function (place, index) {

        const number = String(index + 1).padStart(2, "0");

        const markerIcon = L.divIcon({
            className: "japan-marker",
            html: `<div class="japan-marker-number">${number}</div>`,
            iconSize: [38, 38],
            iconAnchor: [19, 19]
        });

        const marker = L.marker(
            [place.lat, place.lng],
            { icon: markerIcon }
        ).addTo(map);


        const popupHTML = `
            <div class="japan-popup">

                <img
                    src="${place.image}"
                    alt="${place.name}"
                    onerror="this.style.display='none'">

                <div class="japan-popup-body">

                    <span>DESTINATION ${number}</span>

                    <h4>${place.name}</h4>

                    <p>${place.description}</p>

                </div>

            </div>
        `;

        marker.bindPopup(popupHTML, {
            maxWidth: 280,
            minWidth: 260
        });

        marker.on("click", function () {
            selectDestination(index, true);
        });

        markerList.push(marker);

        mapPoints.push([place.lat, place.lng]);

    });


    /* ==========================================
       ANIMATED CONNECTING LINE
    ========================================== */

    const routeLine = L.polyline(mapPoints, {
        color: "#c58c48",
        weight: 3,
        opacity: 0.9,
        dashArray: "10 12",
        className: "japan-route-line"
    }).addTo(map);


    /* ==========================================
       INITIAL MAP VIEW
    ========================================== */

    map.fitBounds(routeLine.getBounds(), {
        padding: [35, 35]
    });


    /* ==========================================
       BUILD DESTINATION TIMELINE
    ========================================== */

    const destinationList =
        document.getElementById("japanDestinationList");

    destinations.forEach(function (place, index) {

        const number = String(index + 1).padStart(2, "0");

        const item = document.createElement("div");

        item.className = "japan-destination";

        item.innerHTML = `
            <img
                src="${place.image}"
                alt="${place.name}"
                loading="lazy"
                onerror="this.style.display='none'">

            <div class="japan-destination-info">

                <span class="number">
                    DESTINATION ${number}
                </span>

                <h4>${place.name}</h4>

                <p>${place.description}</p>

            </div>
        `;

        item.addEventListener("click", function () {
            selectDestination(index, true);
        });

        destinationList.appendChild(item);

    });


    /* ==========================================
       SELECT DESTINATION
    ========================================== */

    function selectDestination(index, openPopup) {

        const place = destinations[index];

        // Highlight selected timeline item
        document.querySelectorAll(".japan-destination")
            .forEach(function (item, itemIndex) {

                item.classList.toggle(
                    "active",
                    itemIndex === index
                );

            });

        // Highlight selected marker
        markerList.forEach(function (marker, markerIndex) {

            const element = marker.getElement();

            if (element) {
                element.classList.toggle(
                    "active",
                    markerIndex === index
                );
            }

        });

        // Zoom to destination
        map.flyTo(
            [place.lat, place.lng],
            9,
            {
                animate: true,
                duration: 1.3
            }
        );

        // Open destination photo popup
        if (openPopup) {

            setTimeout(function () {
                markerList[index].openPopup();
            }, 900);

        }

    }

});
</script>
<?php include 'footer.php'; ?>
