<?php
require_once "includes/functions.php";

if(isset($_POST['login'])){

$email = clean($_POST['email']);
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
$stmt->execute([$email]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if($user){

if(password_verify($password,$user['password'])){

$_SESSION['user_id']=$user['id'];
$_SESSION['user_name']=$user['name'];

header("Location:index.php");
exit();

}else{

$error="Incorrect Password.";

}

}else{

$error="User Not Found.";

}

}
// include header (outputs HTML) after processing POST to allow redirects
include "includes/header.php";
?>

<!-- Hero Section -->
<div class="hero">
    <div class="container">
        <div class="hero-copy">
            <span class="eyebrow">Sign In</span>
            <h1>Welcome back</h1>
            <p>Access your account and manage your resume template orders.</p>
        </div>
    </div>
</div>

<!-- Login Form -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="auth-card">
                <?php if(isset($error)){ ?>
                    <div class="alert alert-danger" role="alert">
                        <strong>Error!</strong> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php } ?>

                <form method="POST">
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
                               placeholder="Enter your password"
                               required>
                    </div>

                    <button type="submit" name="login" class="btn btn-primary w-100 py-3">
                        Sign In
                    </button>
                </form>

                <hr style="margin: 25px 0;">

                <p class="text-center mb-0">
                    Don't have an account? 
                    <a href="register.php" class="text-primary" style="font-weight: 600;">
                        Create one
                    </a>
                </p>
            </div>

            <!-- Info Box -->
            <div class="feature-panel text-center" style="margin-top: 20px;">
                <p class="text-muted" style="font-size: 14px; margin: 0;">
                    <strong>Demo Account:</strong><br>
                    Email: demo@example.com<br>
                    Password: demo123
                </p>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>