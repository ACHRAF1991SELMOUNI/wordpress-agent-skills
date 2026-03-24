<?php
/**
 * Title: Featured Recipe
 * Slug: myrecipenest/featured-recipe
 * Categories: myrecipenest, myrecipenest-sections
 * Description: Two-column featured recipe block — large food image on the left, recipe details (badge, title, description, quick info, CTA) on the right.
 * Keywords: featured, recipe, highlight, showcase
 * Viewport Width: 1280
 */
?>
<!-- ============================================================
     BLOCK 5 — FEATURED RECIPE SECTION
     2-column layout | Image left | Details right
     Replace image placeholder with your featured recipe photo.
     ============================================================ -->

<!-- wp:group {"align":"full","className":"featured-recipe-section fade-up","style":{"color":{"background":"#ffffff"},"spacing":{"padding":{"top":"4rem","bottom":"4rem","left":"2rem","right":"2rem"}}},"layout":{"type":"constrained","contentSize":"1100px"}} -->
<div class="wp-block-group alignfull featured-recipe-section fade-up" style="background-color:#ffffff;padding-top:4rem;padding-bottom:4rem;padding-left:2rem;padding-right:2rem">

  <!-- SECTION LABEL -->
  <!-- wp:group {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"bottom":"3rem"}}}} -->
  <div class="wp-block-group" style="margin-bottom:3rem;display:flex;justify-content:center">
    <!-- wp:html -->
    <span class="section-label">Staff Pick</span>
    <!-- /wp:html -->
  </div>
  <!-- /wp:group -->

  <!-- 2-COLUMN LAYOUT -->
  <!-- wp:columns {"isStackedOnMobile":true,"className":"featured-recipe-inner","style":{"spacing":{"blockGap":{"top":"3.5rem","left":"3.5rem"}}}} -->
  <div class="wp-block-columns featured-recipe-inner" style="gap:3.5rem;align-items:center">

    <!-- LEFT COLUMN — IMAGE -->
    <!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
    <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">

      <!-- Image placeholder (replace with wp:image linking to the featured recipe) -->
      <!-- wp:group {"className":"featured-recipe-image","style":{"border":{"radius":"24px"},"color":{"background":"linear-gradient(135deg,#F5EDE6,#DFC5AF)"},"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"}}}} -->
      <div class="wp-block-group featured-recipe-image" style="border-radius:24px;overflow:hidden;background:linear-gradient(135deg,#F5EDE6,#DFC5AF)">

        <!-- wp:image {"id":0,"sizeSlug":"recipe-featured","linkDestination":"custom","style":{"border":{"radius":"24px"}},"className":"feature-img"} -->
        <figure class="wp-block-image size-recipe-featured feature-img" style="border-radius:24px;overflow:hidden">
          <!-- Replace src with your featured recipe image -->
          <!-- wp:html -->
          <div style="aspect-ratio:4/3;background:linear-gradient(135deg,#F5EDE6 0%,#E8C9AC 40%,#D4AA80 100%);display:flex;align-items:center;justify-content:center;font-size:5rem;border-radius:24px">🥘</div>
          <!-- /wp:html -->
        </figure>
        <!-- /wp:image -->

      </div>
      <!-- /wp:group -->

    </div>
    <!-- /wp:column -->

    <!-- RIGHT COLUMN — RECIPE DETAILS -->
    <!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
    <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">

      <!-- FEATURED BADGE -->
      <!-- wp:html -->
      <span class="featured-badge">⭐ Featured Recipe</span>
      <!-- /wp:html -->

      <!-- RECIPE TITLE -->
      <!-- wp:heading {"level":2,"className":"featured-recipe-title","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--playfair)","fontWeight":"700","lineHeight":"1.2"},"color":{"text":"#2D1B0E"},"spacing":{"margin":{"bottom":"1rem"}}}} -->
      <h2 class="wp-block-heading featured-recipe-title" style="font-family:var(--wp--preset--font-family--playfair);font-weight:700;line-height:1.2;color:#2D1B0E;margin-bottom:1rem">Creamy Tuscan Garlic Chicken with Sun-Dried Tomatoes</h2>
      <!-- /wp:heading -->

      <!-- RECIPE DESCRIPTION -->
      <!-- wp:paragraph {"className":"featured-recipe-desc","style":{"typography":{"fontSize":"1rem","lineHeight":"1.7"},"color":{"text":"#6B4F3A"},"spacing":{"margin":{"bottom":"1.5rem"}}}} -->
      <p class="featured-recipe-desc" style="font-size:1rem;line-height:1.7;color:#6B4F3A;margin-bottom:1.5rem">A restaurant-quality dinner that comes together in just 30 minutes. Tender chicken breasts smothered in a rich, garlicky cream sauce with sun-dried tomatoes and fresh spinach — served over pasta or crusty bread.</p>
      <!-- /wp:paragraph -->

      <!-- QUICK INFO BAR -->
      <!-- wp:html -->
      <div class="recipe-quick-info fade-up">
        <div class="recipe-quick-info-item">
          <span class="info-icon">⏱</span>
          <span class="info-value">30 min</span>
          <span class="info-label">Total Time</span>
        </div>
        <div class="recipe-quick-info-item">
          <span class="info-icon">👥</span>
          <span class="info-value">4</span>
          <span class="info-label">Servings</span>
        </div>
        <div class="recipe-quick-info-item">
          <span class="info-icon">📊</span>
          <span class="info-value">Easy</span>
          <span class="info-label">Difficulty</span>
        </div>
        <div class="recipe-quick-info-item">
          <span class="info-icon">🔥</span>
          <span class="info-value">480</span>
          <span class="info-label">Calories</span>
        </div>
      </div>
      <!-- /wp:html -->

      <!-- INGREDIENT PREVIEW -->
      <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.88rem","fontWeight":"600","letterSpacing":"0.05em"},"color":{"text":"#9A7D6B"},"spacing":{"margin":{"top":"1.25rem","bottom":"0.5rem"}}}} -->
      <p style="font-size:0.88rem;font-weight:600;letter-spacing:0.05em;color:#9A7D6B;margin-top:1.25rem;margin-bottom:0.5rem">KEY INGREDIENTS:</p>
      <!-- /wp:paragraph -->

      <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.9rem"},"color":{"text":"#6B4F3A"},"spacing":{"margin":{"bottom":"1.75rem"}}}} -->
      <p style="font-size:0.9rem;color:#6B4F3A;margin-bottom:1.75rem">Chicken breasts · Garlic · Heavy cream · Sun-dried tomatoes · Baby spinach · Parmesan · Italian herbs</p>
      <!-- /wp:paragraph -->

      <!-- CTA BUTTON -->
      <!-- wp:buttons {"style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
      <div class="wp-block-buttons">

        <!-- wp:button {"className":"btn-primary","style":{"border":{"radius":"50px"},"color":{"background":"#D4500A","text":"#ffffff"},"typography":{"fontWeight":"700","fontSize":"1rem"},"spacing":{"padding":{"top":"0.85rem","bottom":"0.85rem","left":"2rem","right":"2rem"}}}} -->
        <div class="wp-block-button btn-primary">
          <a class="wp-block-button__link wp-element-button" href="/tuscan-garlic-chicken/" style="border-radius:50px;background-color:#D4500A;color:#ffffff;font-weight:700;font-size:1rem;padding:0.85rem 2rem">Get the Recipe →</a>
        </div>
        <!-- /wp:button -->

        <!-- wp:button {"style":{"border":{"radius":"50px","color":"#EAD8CB","width":"1.5px"},"color":{"background":"transparent","text":"#6B4F3A"},"typography":{"fontWeight":"600","fontSize":"0.9rem"},"spacing":{"padding":{"top":"0.85rem","bottom":"0.85rem","left":"1.5rem","right":"1.5rem"}}}} -->
        <div class="wp-block-button">
          <a class="wp-block-button__link wp-element-button" href="/category/dinner/" style="border-radius:50px;border:1.5px solid #EAD8CB;background:transparent;color:#6B4F3A;font-weight:600;font-size:0.9rem;padding:0.85rem 1.5rem">More Dinner Recipes</a>
        </div>
        <!-- /wp:button -->

      </div>
      <!-- /wp:buttons -->

    </div>
    <!-- /wp:column -->

  </div>
  <!-- /wp:columns -->

</div>
<!-- /wp:group -->
