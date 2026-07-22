<?php

include "includes/header.php";

if(!isset($_GET['id'])){

redirect("shop.php");

}

$product=getProduct($_GET['id']);

?>

<!-- Product Hero -->
<div class="hero product-hero">
    <div class="container">
        <div class="hero-copy">
            <span class="eyebrow">Resume Details</span>
            <h1><?php echo htmlspecialchars($product['title']); ?></h1>
            <p>Explore the resume template details and order securely for your next job application.</p>
        </div>
        <div class="hero-banner">
            <div class="banner-card">
                <h3>Modern Format</h3>
                <p>Designed to showcase your experience clearly and professionally.</p>
            </div>
            <div class="banner-card">
                <h3>ATS Friendly</h3>
                <p>Structured to perform well in applicant tracking systems.</p>
            </div>
        </div>
    </div>
</div>

<!-- Product Section -->
<div class="container product-page">
    <div class="product-summary">
        <div class="product-image">
            <img src="assets/uploads/<?php echo htmlspecialchars($product['image']); ?>" 
                 alt="<?php echo htmlspecialchars($product['title']); ?>">
        </div>
        <div class="product-details">
            <div class="product-meta">
                <span class="badge">Resume Template</span>
                <span class="badge">Professional</span>
            </div>
            <h1><?php echo htmlspecialchars($product['title']); ?></h1>
            <div class="product-price"><?php echo currency($product['price']); ?></div>
            <p class="product-description"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            <div class="product-specs">
                <h5 style="font-weight: 700; margin-bottom: 16px;">Template Highlights</h5>
                <ul>
                    <li>Professional resume layout with clean typography</li>
                    <li>ATS compatible structure and readable formatting</li>
                    <li>Fast access after purchase</li>
                    <li>Easy customization for your career profile</li>
                </ul>
            </div>
            <div class="product-actions">
                <a href="buy.php?id=<?php echo $product['id']; ?>" class="btn btn-primary btn-lg">Buy Now</a>
                <a href="shop.php" class="btn btn-outline-primary btn-lg">Back to Shop</a>
            </div>
        </div>
    </div>
</div>

<!-- Related Products Section -->
<div class="container py-5" style="border-top: 1px solid #e8e8e8; margin-top: 50px;">
    <h2 class="section-title mb-4">Similar Resumes</h2>
    <div class="row g-4">
        <?php 
        $stmt = $conn->prepare("SELECT * FROM products WHERE id != ? LIMIT 4");
        $stmt->execute([$product['id']]);
        $related = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if(count($related) > 0) {
            foreach($related as $item){ ?>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100">
                        <img src="assets/uploads/<?php echo htmlspecialchars($item['image']); ?>" 
                             class="card-img-top"
                             alt="<?php echo htmlspecialchars($item['title']); ?>">
                        
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($item['title']); ?></h5>
                            <div class="price"><?php echo currency($item['price']); ?></div>
                            <a href="product.php?id=<?php echo $item['id']; ?>" class="btn btn-primary">
                                View
                            </a>
                        </div>
                    </div>
                </div>
            <?php }
        } ?>
    </div>
</div>

<?php include "includes/footer.php"; ?>