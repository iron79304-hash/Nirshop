<?php
include "includes/header.php";
$products = getProducts();
?>

<!-- Hero Section -->
<div class="hero">
    <div class="container">
        <div class="hero-copy">
            <span class="eyebrow">Resume Marketplace</span>
            <h1>Find a professional resume template for every career milestone</h1>
            <p>Explore a curated collection of ATS-friendly, recruiter-ready resume templates designed to make your profile stand out.</p>
            <div class="hero-actions">
                <a href="shop.php" class="btn btn-primary btn-lg">Browse Templates</a>
                <a href="contact.php" class="btn btn-outline-primary btn-lg">Get Support</a>
            </div>
        </div>
        <div class="hero-banner">
            <div class="banner-card">
                <h3>Fast & Convenient</h3>
                <p>Quickly discover professional resumes that are ready to download and customize.</p>
            </div>
            <div class="banner-card">
                <h3>Trusted Quality</h3>
                <p>Every template is built for clarity, readability, and modern hiring standards.</p>
            </div>
            <div class="banner-card">
                <h3>Designed for Results</h3>
                <p>Stand out in applicant tracking systems and catch the eye of hiring managers.</p>
            </div>
        </div>
    </div>
</div>

<!-- Search Section -->
<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <form action="shop.php" method="GET" class="search-form">
                <div class="row g-2 align-items-center">
                    <div class="col-md-9">
                        <input type="text" name="search" class="form-control" placeholder="Search by skills, title, or keyword...">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">Search Templates</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Featured Templates -->
<div class="container py-5">
    <div class="section-header">
        <div>
            <h2 class="section-title">Featured Resumes</h2>
            <p class="section-subtitle">Popular resume templates chosen by our users.</p>
        </div>
        <div class="section-meta">Browse all templates in the shop</div>
    </div>
    <div class="row g-4">
        <?php foreach($products as $product){ ?>
            <div class="col-md-6 col-lg-3">
                <div class="card">
                    <img src="assets/uploads/<?php echo htmlspecialchars($product['image']); ?>" 
                         class="card-img-top" 
                         alt="<?php echo htmlspecialchars($product['title']); ?>">
                    <div class="card-body">
                        <div class="badge">Resume</div>
                        <h5 class="card-title"><?php echo htmlspecialchars($product['title']); ?></h5>
                        <p class="card-text">Professional resume template for modern job applications.</p>
                        <div class="price"><?php echo currency($product['price']); ?></div>
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">View details</a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<?php include "includes/footer.php"; ?>