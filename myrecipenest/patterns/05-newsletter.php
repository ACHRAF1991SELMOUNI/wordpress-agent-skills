<?php
/**
 * Title: Newsletter Section
 * Slug: myrecipenest/newsletter
 * Categories: myrecipenest, myrecipenest-sections
 * Description: Full-width newsletter signup with dark background, headline, description, and email form.
 * Keywords: newsletter, subscribe, email, signup
 * Viewport Width: 1280
 */
?>
<!-- ============================================================
     BLOCK 6 — NEWSLETTER SECTION
     Dark background with texture | Centered email form
     ============================================================ -->

<!-- wp:cover {"dimRatio":0,"overlayColor":"","customOverlayColor":"","gradient":"","customGradient":"linear-gradient(135deg, #2D1B0E 0%, #4A2D1A 40%, #5E3A1E 100%)","align":"full","minHeight":420,"minHeightUnit":"px","contentPosition":"center center","className":"newsletter-section","isDark":true,"style":{"spacing":{"padding":{"top":"5rem","bottom":"5rem","left":"2rem","right":"2rem"}}}} -->
<div class="wp-block-cover alignfull newsletter-section" style="min-height:420px;padding-top:5rem;padding-bottom:5rem;padding-left:2rem;padding-right:2rem">

  <span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim" style="background:linear-gradient(135deg,#2D1B0E 0%,#4A2D1A 40%,#5E3A1E 100%);opacity:1"></span>

  <div class="wp-block-cover__inner-container">

    <!-- wp:group {"className":"newsletter-inner","layout":{"type":"constrained","contentSize":"580px"}} -->
    <div class="wp-block-group newsletter-inner" style="max-width:580px;margin:0 auto;text-align:center">

      <!-- ICON -->
      <!-- wp:html -->
      <span class="newsletter-icon animate-fade-up">📬</span>
      <!-- /wp:html -->

      <!-- HEADING -->
      <!-- wp:heading {"level":2,"textAlign":"center","className":"newsletter-heading animate-fade-up animate-delay-1","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--playfair)","fontWeight":"700"},"color":{"text":"#ffffff"},"spacing":{"margin":{"bottom":"0.75rem"}}}} -->
      <h2 class="wp-block-heading has-text-align-center newsletter-heading animate-fade-up animate-delay-1" style="font-family:var(--wp--preset--font-family--playfair);font-weight:700;color:#ffffff;margin-bottom:0.75rem">Never Miss a Recipe</h2>
      <!-- /wp:heading -->

      <!-- DESCRIPTION -->
      <!-- wp:paragraph {"textAlign":"center","className":"newsletter-desc animate-fade-up animate-delay-2","style":{"typography":{"fontSize":"1rem","lineHeight":"1.65"},"color":{"text":"rgba(255,255,255,0.75)"},"spacing":{"margin":{"bottom":"2rem"}}}} -->
      <p class="has-text-align-center newsletter-desc animate-fade-up animate-delay-2" style="font-size:1rem;line-height:1.65;color:rgba(255,255,255,0.75);margin-bottom:2rem">Join 50,000+ food lovers who get new recipes, meal planning tips, and kitchen secrets delivered every week — completely free.</p>
      <!-- /wp:paragraph -->

      <!-- EMAIL FORM -->
      <!-- wp:html -->
      <form class="newsletter-form animate-fade-up animate-delay-3" action="#" method="post">
        <input
          type="email"
          name="email"
          placeholder="Enter your email address…"
          required
          aria-label="Email address for newsletter"
        />
        <button type="submit">Subscribe Free</button>
      </form>
      <!-- /wp:html -->

      <!-- SOCIAL PROOF -->
      <!-- wp:paragraph {"textAlign":"center","className":"newsletter-note animate-fade-up","style":{"typography":{"fontSize":"0.78rem"},"color":{"text":"rgba(255,255,255,0.45)"},"spacing":{"margin":{"top":"1rem"}}}} -->
      <p class="has-text-align-center newsletter-note animate-fade-up" style="font-size:0.78rem;color:rgba(255,255,255,0.45);margin-top:1rem">No spam, ever. Unsubscribe at any time. By subscribing you agree to our <a href="/privacy-policy/" style="color:rgba(255,255,255,0.65)">Privacy Policy</a>.</p>
      <!-- /wp:paragraph -->

      <!-- PERKS ROW -->
      <!-- wp:html -->
      <div class="hero-stats" style="margin-top:2rem;gap:2rem">
        <div class="hero-stat">
          <strong>Weekly</strong>
          <span>New Recipes</span>
        </div>
        <div class="hero-stat">
          <strong>Free</strong>
          <span>Meal Plans</span>
        </div>
        <div class="hero-stat">
          <strong>50K+</strong>
          <span>Subscribers</span>
        </div>
      </div>
      <!-- /wp:html -->

    </div>
    <!-- /wp:group -->

  </div>

</div>
<!-- /wp:cover -->
