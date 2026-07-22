<?php
include "includes/header.php";

if(isset($_POST['register'])){

$name = clean($_POST['name']);
$email = clean($_POST['email']);
$password = password_hash($_POST['password'],PASSWORD_DEFAULT);

$stmt=$conn->prepare("SELECT id FROM users WHERE email=?");
$stmt->execute([$email]);

if($stmt->rowCount()>0){

$error="Email already exists.";

}else{

$stmt=$conn->prepare("INSERT INTO users(name,email,password)
VALUES(?,?,?)");

$stmt->execute([$name,$email,$password]);

$success="Registration Successful. You can now <a href='login.php' style='color: var(--primary-color);'>login here</a>.";

}

}
?>

<!-- Hero Section -->
<div class="hero">
    <div class="container">
        <div class="hero-copy">
            <span class="eyebrow">Create Account</span>
            <h1>Join NirShop today</h1>
            <p>Register to access premium resume templates and manage your purchases easily.</p>
        </div>
    </div>
</div>

<!-- Registration Form -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="auth-card">
                <?php if(isset($error)){ ?>
                    <div class="alert alert-danger" role="alert">
                        <strong>Error!</strong> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php } ?>

                <?php if(isset($success)){ ?>
                    <div class="alert alert-success" role="alert">
                        <?php echo $success; ?>
                    </div>
                <?php } ?>

                <form method="POST">
                    <div class="mb-4">
                        <label class="form-label">Full Name</label>
                        <input type="text" 
                               name="name" 
                               class="form-control" 
                               placeholder="Enter your full name"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Email Address</label>
                        <input type="email" 
                               name="email" 
                               class="form-control" 
                               placeholder="Enter your email"
                               required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" 
                               name="password" 
                               class="form-control" 
                               placeholder="Create a strong password"
                               required>
                        <small class="text-muted d-block mt-2">Password must be at least 8 characters long</small>
                    </div>

                    <button type="submit" name="register" class="btn btn-primary w-100 py-3">
                        Create Account
                    </button>
                </form>

                <hr style="margin: 25px 0;">

                <p class="text-center mb-0">
                    Already have an account? 
                    <a href="login.php" class="text-primary" style="font-weight: 600;">
                        Sign in
                    </a>
                </p>
            </div>

            <div class="feature-panel text-center" style="margin-top: 20px;">
                <p class="text-muted" style="font-size: 14px; margin: 0;">
                    By registering, you agree to our
                    <a href="#" class="text-primary">Terms of Service</a>
                    and <a href="#" class="text-primary">Privacy Policy</a>.
                </p>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>