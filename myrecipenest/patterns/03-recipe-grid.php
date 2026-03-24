<?php
/**
 * Title: Latest Recipes Grid
 * Slug: myrecipenest/recipe-grid
 * Categories: myrecipenest, myrecipenest-sections, query
 * Description: Dynamic 3-column recipe grid using Query Loop — shows latest 6 posts with featured image, category, title, excerpt, and read more link.
 * Keywords: recipes, grid, posts, latest, query loop
 * Viewport Width: 1280
 * Block Types: core/query
 */
?>
<!-- ============================================================
     BLOCK 4 — LATEST RECIPES GRID
     Dynamic Query Loop | 3-column grid | Cream background
     ============================================================ -->

<!-- wp:group {"align":"full","className":"recipe-grid-section","style":{"color":{"background":"#FFFAF5"},"spacing":{"padding":{"top":"4rem","bottom":"4rem","left":"2rem","right":"2rem"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull recipe-grid-section" style="background-color:#FFFAF5;padding-top:4rem;padding-bottom:4rem;padding-left:2rem;padding-right:2rem">

  <!-- SECTION HEADER -->
  <!-- wp:group {"className":"section-header","layout":{"type":"constrained","contentSize":"560px"},"style":{"spacing":{"margin":{"bottom":"3rem"}}}} -->
  <div class="wp-block-group section-header" style="margin-bottom:3rem;max-width:560px;margin-left:auto;margin-right:auto;text-align:center">

    <!-- wp:html -->
    <span class="section-label">Fresh From the Kitchen</span>
    <!-- /wp:html -->

    <!-- wp:heading {"level":2,"textAlign":"center","className":"section-heading fade-up","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--playfair)","fontWeight":"700"},"color":{"text":"#2D1B0E"}}} -->
    <h2 class="wp-block-heading has-text-align-center section-heading fade-up" style="font-family:var(--wp--preset--font-family--playfair);font-weight:700;color:#2D1B0E">Latest Recipes</h2>
    <!-- /wp:heading -->

    <!-- wp:paragraph {"textAlign":"center","className":"section-subheading fade-up","style":{"color":{"text":"#6B4F3A"},"typography":{"fontSize":"1rem"}}} -->
    <p class="has-text-align-center section-subheading fade-up" style="color:#6B4F3A;font-size:1rem">New recipes every week — all tested, tasted, and ready for your table.</p>
    <!-- /wp:paragraph -->

  </div>
  <!-- /wp:group -->

  <!-- DYNAMIC QUERY LOOP -->
  <!-- wp:query {"queryId":1,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"recipe-query"} -->
  <div class="wp-block-query recipe-query">

    <!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->

      <!-- wp:group {"className":"recipe-card fade-up","layout":{"type":"constrained"},"style":{"color":{"background":"#ffffff"},"border":{"radius":"12px"},"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"}}}} -->
      <div class="wp-block-group recipe-card fade-up" style="background-color:#ffffff;border-radius:12px;overflow:hidden">

        <!-- RECIPE IMAGE -->
        <!-- wp:group {"className":"recipe-card-image","style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"}}}} -->
        <div class="wp-block-group recipe-card-image">
          <!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","style":{"border":{"radius":"0"}}} /-->
        </div>
        <!-- /wp:group -->

        <!-- CARD BODY -->
        <!-- wp:group {"className":"recipe-card-body","style":{"spacing":{"padding":{"top":"1.25rem","bottom":"1.25rem","left":"1.25rem","right":"1.25rem"}}}} -->
        <div class="wp-block-group recipe-card-body" style="padding:1.25rem">

          <!-- Category tag -->
          <!-- wp:post-terms {"term":"category","className":"recipe-category-tag","style":{"typography":{"fontSize":"0.72rem","fontWeight":"700","letterSpacing":"0.1em","textTransform":"uppercase"},"color":{"text":"#D4500A"}}} /-->

          <!-- Recipe title -->
          <!-- wp:post-title {"isLink":true,"level":3,"className":"recipe-card-title","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--playfair)","fontSize":"1.15rem","fontWeight":"700","lineHeight":"1.3"},"color":{"text":"#2D1B0E"},"spacing":{"margin":{"top":"0.5rem","bottom":"0.5rem"}}}} /-->

          <!-- Excerpt -->
          <!-- wp:post-excerpt {"moreText":"View Recipe →","showMoreOnNewLine":false,"excerptLength":18,"className":"recipe-card-excerpt","style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.6"},"color":{"text":"#6B4F3A"}}} /-->

        </div>
        <!-- /wp:group -->

      </div>
      <!-- /wp:group -->

    <!-- /wp:post-template -->

    <!-- PAGINATION -->
    <!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"},"className":"recipe-pagination","style":{"spacing":{"margin":{"top":"3rem"}}}} -->
    <div class="wp-block-query-pagination recipe-pagination" style="margin-top:3rem;display:flex;justify-content:center">
      <!-- wp:query-pagination-previous {"label":"← Previous"} /-->
      <!-- wp:query-pagination-numbers /-->
      <!-- wp:query-pagination-next {"label":"Next →"} /-->
    </div>
    <!-- /wp:query-pagination -->

    <!-- NO RESULTS -->
    <!-- wp:query-no-results -->
    <!-- wp:paragraph {"textAlign":"center","style":{"color":{"text":"#6B4F3A"}}} -->
    <p class="has-text-align-center" style="color:#6B4F3A">No recipes found. Check back soon!</p>
    <!-- /wp:paragraph -->
    <!-- /wp:query-no-results -->

  </div>
  <!-- /wp:query -->

  <!-- VIEW ALL BUTTON -->
  <!-- wp:group {"className":"view-all-wrap fade-up","layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"2.5rem"}}}} -->
  <div class="wp-block-group view-all-wrap fade-up" style="margin-top:2.5rem;display:flex;justify-content:center">
    <!-- wp:button {"className":"btn-outline","style":{"border":{"radius":"50px","color":"#D4500A","width":"2px"},"color":{"background":"transparent","text":"#D4500A"},"typography":{"fontWeight":"700","fontSize":"0.95rem"},"spacing":{"padding":{"top":"0.7rem","bottom":"0.7rem","left":"1.75rem","right":"1.75rem"}}}} -->
    <div class="wp-block-button btn-outline">
      <a class="wp-block-button__link wp-element-button" href="/recipes/" style="border-radius:50px;border:2px solid #D4500A;background:transparent;color:#D4500A;font-weight:700;font-size:0.95rem;padding:0.7rem 1.75rem">View All Recipes →</a>
    </div>
    <!-- /wp:button -->
  </div>
  <!-- /wp:group -->

</div>
<!-- /wp:group -->
