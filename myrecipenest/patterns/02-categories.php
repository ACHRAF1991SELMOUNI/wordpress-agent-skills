<?php
/**
 * Title: Categories Section
 * Slug: myrecipenest/categories
 * Categories: myrecipenest, myrecipenest-sections
 * Description: Horizontal category cards grid with icons — Breakfast, Lunch, Dinner, Desserts, Snacks, Drinks, etc.
 * Keywords: categories, browse, sections, icons
 * Viewport Width: 1280
 */
?>
<!-- ============================================================
     BLOCK 3 — CATEGORIES SECTION
     White background | Category card grid with emoji icons
     ============================================================ -->

<!-- wp:group {"align":"full","className":"categories-section","style":{"color":{"background":"#ffffff"},"spacing":{"padding":{"top":"3rem","bottom":"3.5rem","left":"2rem","right":"2rem"}}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
<div class="wp-block-group alignfull categories-section" style="background-color:#ffffff;padding-top:3rem;padding-bottom:3.5rem;padding-left:2rem;padding-right:2rem">

  <!-- SECTION HEADER -->
  <!-- wp:group {"textAlign":"center","layout":{"type":"constrained","contentSize":"560px"},"style":{"spacing":{"margin":{"bottom":"2.5rem"}}}} -->
  <div class="wp-block-group has-text-align-center" style="margin-bottom:2.5rem;max-width:560px;margin-left:auto;margin-right:auto">

    <!-- wp:html -->
    <span class="section-label">What Are You Craving?</span>
    <!-- /wp:html -->

    <!-- wp:heading {"level":2,"textAlign":"center","className":"section-heading fade-up","style":{"typography":{"fontFamily":"var(--wp--preset--font-family--playfair)","fontWeight":"700"},"color":{"text":"#2D1B0E"}}} -->
    <h2 class="wp-block-heading has-text-align-center section-heading fade-up" style="font-family:var(--wp--preset--font-family--playfair);font-weight:700;color:#2D1B0E">Explore by Category</h2>
    <!-- /wp:heading -->

    <!-- wp:paragraph {"textAlign":"center","className":"section-subheading fade-up","style":{"color":{"text":"#6B4F3A"},"typography":{"fontSize":"1rem"}}} -->
    <p class="has-text-align-center section-subheading fade-up" style="color:#6B4F3A;font-size:1rem">Find exactly what you need — from fast weeknight dinners to weekend baking projects.</p>
    <!-- /wp:paragraph -->

  </div>
  <!-- /wp:group -->

  <!-- CATEGORIES GRID (HTML for rich card layout) -->
  <!-- wp:html -->
  <div class="categories-grid fade-up">

    <a href="/category/breakfast/" class="category-card">
      <span class="category-icon">🍳</span>
      <p class="category-name">Breakfast</p>
      <span class="category-count">48 recipes</span>
    </a>

    <a href="/category/lunch/" class="category-card">
      <span class="category-icon">🥗</span>
      <p class="category-name">Lunch</p>
      <span class="category-count">62 recipes</span>
    </a>

    <a href="/category/dinner/" class="category-card">
      <span class="category-icon">🍝</span>
      <p class="category-name">Dinner</p>
      <span class="category-count">95 recipes</span>
    </a>

    <a href="/category/desserts/" class="category-card">
      <span class="category-icon">🍰</span>
      <p class="category-name">Desserts</p>
      <span class="category-count">73 recipes</span>
    </a>

    <a href="/category/snacks/" class="category-card">
      <span class="category-icon">🥪</span>
      <p class="category-name">Snacks</p>
      <span class="category-count">41 recipes</span>
    </a>

    <a href="/category/drinks/" class="category-card">
      <span class="category-icon">🥤</span>
      <p class="category-name">Drinks</p>
      <span class="category-count">29 recipes</span>
    </a>

    <a href="/category/soups/" class="category-card">
      <span class="category-icon">🍲</span>
      <p class="category-name">Soups</p>
      <span class="category-count">34 recipes</span>
    </a>

    <a href="/category/salads/" class="category-card">
      <span class="category-icon">🥬</span>
      <p class="category-name">Salads</p>
      <span class="category-count">27 recipes</span>
    </a>

    <a href="/category/baking/" class="category-card">
      <span class="category-icon">🥐</span>
      <p class="category-name">Baking</p>
      <span class="category-count">56 recipes</span>
    </a>

    <a href="/category/quick-meals/" class="category-card">
      <span class="category-icon">⚡</span>
      <p class="category-name">Quick Meals</p>
      <span class="category-count">38 recipes</span>
    </a>

    <a href="/category/healthy/" class="category-card">
      <span class="category-icon">🥦</span>
      <p class="category-name">Healthy</p>
      <span class="category-count">51 recipes</span>
    </a>

    <a href="/category/comfort-food/" class="category-card">
      <span class="category-icon">🍗</span>
      <p class="category-name">Comfort Food</p>
      <span class="category-count">44 recipes</span>
    </a>

  </div>
  <!-- /wp:html -->

</div>
<!-- /wp:group -->
