<?php
include __DIR__ . '/includes/db.php';
$page_title = 'Home';

// Featured products: top 6 by stock, mixed categories
$featured = $conn->query("SELECT * FROM product_view ORDER BY RAND() LIMIT 6");

// Category cards
$cats = $conn->query("SELECT * FROM categories ORDER BY category_name");

include __DIR__ . '/includes/header.php';
?>

<div class="container">

    <!-- HERO -->
    <section class="hero">
        <h1>Wear a memory.<br><span class="accent">Crafted in scent.</span></h1>
        <p>Hand-blended luxury fragrances built around real ingredients — aged oud, Bulgarian rose, sea salt, suede. Discover a signature that tells your story without saying a word.</p>
        <div class="actions">
            <a href="<?= e(base_url('products/index.php')) ?>" class="btn btn-gold"><i class="fa-solid fa-spray-can-sparkles"></i> Explore Collection</a>
            <a href="<?= e(base_url('products/index.php?category=2')) ?>" class="btn btn-ghost">For Her</a>
        </div>

        <div class="hero-meta">
            <div><strong>9+</strong><span>Signature blends</span></div>
            <div><strong>3</strong><span>Curated lines</span></div>
            <div><strong>100%</strong><span>Hand-poured</span></div>
        </div>
    </section>

    <!-- CATEGORIES -->
    <section class="section">
        <div class="section-head">
            <h2>Shop by mood</h2>
            <p class="muted">Three lines, one philosophy.</p>
        </div>
        <div class="product-grid">
            <?php while($c = $cats->fetch_assoc()):
                $img = match($c['category_name']) {
                    'Men'    => 'https://images.unsplash.com/photo-1594035910387-fea47794261f?w=600',
                    'Women'  => 'https://images.unsplash.com/photo-1615634260167-c8cdede054de?w=600',
                    default  => 'https://images.unsplash.com/photo-1610461888750-10bfc601b874?w=600',
                };
            ?>
                <a class="product-card" href="<?= e(base_url('products/index.php?category=' . $c['category_id'])) ?>">
                    <div class="product-img" style="background-image:url('<?= e($img) ?>')">
                        <span class="product-tag">Collection</span>
                    </div>
                    <div class="product-body">
                        <span class="brand">Q Scents</span>
                        <h3><?= e($c['category_name']) ?></h3>
                        <p class="desc">Discover the <?= e(strtolower($c['category_name'])) ?> line — distinct character, unmistakable presence.</p>
                        <div class="meta"><span class="price" style="font-size:1rem">Browse →</span></div>
                    </div>
                </a>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- FEATURED -->
    <section class="section">
        <div class="section-head">
            <h2>Tonight's selection</h2>
            <a class="muted" href="<?= e(base_url('products/index.php')) ?>">See all →</a>
        </div>

        <div class="product-grid">
            <?php while($p = $featured->fetch_assoc()):
                $img = $p['image_url'] ?: 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=600';
                $low = (int)$p['stock'] <= 5;
            ?>
                <div class="product-card">
                    <div class="product-img" style="background-image:url('<?= e($img) ?>')">
                        <span class="product-tag"><?= e($p['price_tier']) ?></span>
                    </div>
                    <div class="product-body">
                        <span class="brand"><?= e($p['brand']) ?></span>
                        <h3><?= e($p['name']) ?></h3>
                        <p class="desc"><?= e(mb_substr($p['description'] ?? '', 0, 90)) ?><?= mb_strlen($p['description'] ?? '') > 90 ? '…' : '' ?></p>
                        <div class="meta">
                            <span class="price">Rs. <?= number_format($p['price'], 0) ?></span>
                            <span class="stock <?= $low ? 'low' : '' ?>"><?= $low ? 'Only ' . $p['stock'] . ' left' : 'In stock' ?></span>
                        </div>
                        <button class="btn btn-gold btn-block" onclick="addToCart(<?= (int)$p['product_id'] ?>)">
                            <i class="fa-solid fa-bag-shopping"></i> Add to Cart
                        </button>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>

</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
