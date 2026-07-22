<?php

include "includes/header.php";

if(isset($_GET['search'])){

$search="%".$_GET['search']."%";

$stmt=$conn->prepare("SELECT * FROM products
WHERE title LIKE ? ORDER BY id DESC");

$stmt->execute([$search]);

$products=$stmt->fetchAll(PDO::FETCH_ASSOC);

}else{

$products=getProducts();

}

?>

<!-- Hero Section -->
<div class="hero">
    <div class="container">
        <div class="hero-copy">
            <span class="eyebrow">Resume Store</span>
            <h1>Find the right resume for your next opportunity</h1>
            <p>Search our marketplace for professional resume templates built for clarity, modern design, and applicant tracking systems.</p>
        </div>
        <div class="hero-banner">
            <div class="banner-card">
                <h3>Templates for Every Role</h3>
                <p>Browse entry-level, professional, and executive resume options.</p>
            </div>
            <div class="banner-card">
                <h3>Fast Delivery</h3>
                <p>Access your resume template immediately after purchase.</p>
            </div>
        </div>
    </div>
</div>

<!-- Search & Filter Section -->
<div class="container my-4">
    <form action="shop.php" method="GET" class="search-form">
        <div class="row g-2 align-items-center">
            <div class="col-md-9">
                <input type="text" name="search" class="form-control" 
                       placeholder="Search by skills, name, or keywords..." 
                       value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Search Templates</button>
            </div>
        </div>
    </form>
</div>

<!-- Results Info -->
<div class="container mb-4">
    <div class="section-header">
        <h2 class="section-title">All Resumes</h2>
        <div class="section-meta"><?php echo count($products); ?> templates available</div>
    </div>
    <p class="section-subtitle">
        <?php 
        if(isset($_GET['search'])){
            echo "Search results for <strong>" . htmlspecialchars($_GET['search']) . "</strong>";
        } else {
            echo "Browse our full resume collection.";
        }
        ?>
    </p>
</div>

<!-- Resumes Grid -->
<div class="container py-4">
    <?php if(count($products) > 0){ ?>
        <div class="row g-4">
            <?php foreach($products as $product){ ?>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100">
                        <img src="assets/uploads/<?php echo htmlspecialchars($product['image']); ?>" 
                             class="card-img-top" 
                             alt="<?php echo htmlspecialchars($product['title']); ?>">
                        
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['title']); ?></h5>
                            
                            <div class="price"><?php echo currency($product['price']); ?></div>
                            
                            <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } else { ?>
        <div class="alert alert-warning" role="alert">
            <h4 class="alert-heading">No Results Found</h4>
            <p>We couldn't find any resumes matching your search. Please try different keywords.</p>
            <a href="shop.php" class="btn btn-primary btn-sm">View All Resumes</a>
        </div>
    <?php } ?>
</div>

<?php include "includes/footer.php"; ?>