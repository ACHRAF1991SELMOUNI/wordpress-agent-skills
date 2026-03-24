<?php
/**
 * Title: Hero Section
 * Slug: myrecipenest/hero
 * Categories: myrecipenest, myrecipenest-sections
 * Description: Full-width hero with food image background, tagline, headline, and CTA buttons.
 * Keywords: hero, banner, header, homepage, recipe
 * Viewport Width: 1280
 * Block Types: core/cover
 */
?>
<!-- ============================================================
     BLOCK 2 — HERO SECTION
     Full-width cover | Gradient overlay | Title + CTA + Stats
     Replace the background color/image with your food photo.
     ============================================================ -->

<!-- wp:cover {"url":"","id":0,"dimRatio":55,"overlayColor":"","customOverlayColor":"","gradient":"","customGradient":"linear-gradient(160deg, rgba(30,18,10,0.75) 0%, rgba(74,45,26,0.65) 50%, rgba(45,27,14,0.70) 100%)","minHeight":600,"minHeightUnit":"px","contentPosition":"center center","isDark":true,"align":"full","className":"hero-section","style":{"color":{"gradient":"linear-gradient(160deg, rgba(30,18,10,0.80) 0%, rgba(90,50,20,0.65) 50%, rgba(30,18,10,0.80) 100%)"},"spacing":{"padding":{"top":"5rem","bottom":"5rem"}}}} -->
<div class="wp-block-cover alignfull is-light hero-section" style="min-height:600px;padding-top:5rem;padding-bottom:5rem">

  <!-- Background gradient (replace with your food image) -->
  <span aria-hidden="true" class="wp-block-cover__background has-background-dim" style="background:linear-gradient(160deg,rgba(30,18,10,0.80) 0%,rgba(90,50,20,0.65) 50%,rgba(30,18,10,0.80) 100%);opacity:1"></span>

  <!-- wp:cover__inner-container -->
  <div class="wp-block-cover__inner-container">

    <!-- wp:group {"layout":{"type":"constrained","contentSize":"640px"},"style":{"spacing":{"padding":{"top":"0","bottom":"0"}}}} -->
    <div class="wp-block-group" style="max-width:640px;margin:0 auto;text-align:center">

      <!-- LABEL BADGE -->
      <!-- wp:html -->
      <span class="hero-label animate-fade-up">Welcome to MyRecipenest</span>
      <!-- /wp:html -->

      <!-- MAIN HEADLINE -->
      <!-- wp:heading {"level":1,"textAlign":"center","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--playfair)","fontSize":"clamp(2rem, 5vw, 3.5rem)","fontWeight":"700","lineHeight":"1.2"},"color":{"text":"#ffffff"},"spacing":{"margin":{"bottom":"1rem"}}},"className":"animate-fade-up animate-delay-1"} -->
      <h1 class="wp-block-heading has-text-align-center animate-fade-up animate-delay-1" style="font-family:var(--wp--preset--font-family--playfair);font-size:clamp(2rem,5vw,3.5rem);font-weight:700;line-height:1.2;color:#ffffff;margin-bottom:1rem">Recipes Made with<br>Love &amp; Flavor</h1>
      <!-- /wp:heading -->

      <!-- TAGLINE -->
      <!-- wp:paragraph {"textAlign":"center","style":{"typography":{"fontSize":"1.125rem","lineHeight":"1.65"},"color":{"text":"rgba(255,255,255,0.88)"},"spacing":{"margin":{"bottom":"2rem"}}},"className":"hero-description animate-fade-up animate-delay-2"} -->
      <p class="has-text-align-center hero-description animate-fade-up animate-delay-2" style="font-size:1.125rem;line-height:1.65;color:rgba(255,255,255,0.88);margin-bottom:2rem">From quick weeknight dinners to showstopping desserts — every recipe is tested, tasted, and made for real home cooks.</p>
      <!-- /wp:paragraph -->

      <!-- CTA BUTTONS -->
      <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"},"className":"hero-buttons animate-fade-up animate-delay-3","style":{"spacing":{"blockGap":{"top":"1rem","left":"1rem"}}}} -->
      <div class="wp-block-buttons hero-buttons animate-fade-up animate-delay-3">

        <!-- wp:button {"className":"hero-btn-primary","style":{"border":{"radius":"50px"},"typography":{"fontWeight":"700","fontSize":"1rem"},"spacing":{"padding":{"top":"0.8rem","bottom":"0.8rem","left":"2rem","right":"2rem"}},"color":{"background":"#D4500A","text":"#ffffff"}}} -->
        <div class="wp-block-button hero-btn-primary">
          <a class="wp-block-button__link wp-element-button" href="/recipes/" style="border-radius:50px;font-weight:700;font-size:1rem;padding:0.8rem 2rem;background-color:#D4500A;color:#ffffff">Browse Recipes</a>
        </div>
        <!-- /wp:button -->

        <!-- wp:button {"className":"hero-btn-outline","style":{"border":{"radius":"50px","color":"rgba(255,255,255,0.8)","width":"2px"},"typography":{"fontWeight":"700","fontSize":"1rem"},"spacing":{"padding":{"top":"0.8rem","bottom":"0.8rem","left":"2rem","right":"2rem"}},"color":{"background":"transparent","text":"#ffffff"}}} -->
        <div class="wp-block-button hero-btn-outline">
          <a class="wp-block-button__link wp-element-button" href="/about/" style="border-radius:50px;border:2px solid rgba(255,255,255,0.8);font-weight:700;font-size:1rem;padding:0.8rem 2rem;background:transparent;color:#ffffff">About Me</a>
        </div>
        <!-- /wp:button -->

      </div>
      <!-- /wp:buttons -->

      <!-- STATS BAR -->
      <!-- wp:html -->
      <div class="hero-stats fade-up">
        <div class="hero-stat">
          <strong>500+</strong>
          <span>Recipes</span>
        </div>
        <div class="hero-stat">
          <strong>50K+</strong>
          <span>Monthly Readers</span>
        </div>
        <div class="hero-stat">
          <strong>15+</strong>
          <span>Cuisine Types</span>
        </div>
        <div class="hero-stat">
          <strong>100%</strong>
          <span>Tested &amp; Tasted</span>
        </div>
      </div>
      <!-- /wp:html -->

    </div>
    <!-- /wp:group -->

  </div>
  <!-- /wp:cover__inner-container -->

</div>
<!-- /wp:cover -->
