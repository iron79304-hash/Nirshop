<?php
include "includes/header.php";

if(!isset($_GET['id'])){
    header("Location: shop.php");
    exit();
}

$product = getProduct($_GET['id']);

if(!$product){
    die("Product not found.");
}

$success = "";
$error = "";

if(isset($_POST['submit'])){

    $name = clean($_POST['name']);
    $phone = clean($_POST['phone']);
    $email = clean($_POST['email']);

    if(empty($name) || empty($phone) || empty($email)){
        $error = "Please fill all fields.";
    }else{

        // Save enquiry in database
        $stmt = $conn->prepare("INSERT INTO orders
        (product_id,customer_name,phone,email)
        VALUES(?,?,?,?)");

        $stmt->execute([
            $product['id'],
            $name,
            $phone,
            $email
        ]);

        // Send Email
        $to = ADMIN_EMAIL;
        $subject = "New Resume Purchase Request";

        $message = "
New Customer Details

Product : {$product['title']}

Name : $name

Phone : $phone

Email : $email
";

        $headers = "From: ".$email;
        $mailSent = false;

        // If SMTP is configured, use PHPMailer for authenticated SMTP delivery
        require_once __DIR__ . '/includes/smtp_config.php';
        if(defined('SMTP_HOST') && SMTP_HOST !== ''){
            require_once __DIR__ . '/vendor/phpmailer/src/Exception.php';
            require_once __DIR__ . '/vendor/phpmailer/src/PHPMailer.php';
            require_once __DIR__ . '/vendor/phpmailer/src/SMTP.php';

            // Use PHPMailer namespaced classes
            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            try{
                $mail->isSMTP();
                $mail->Host = SMTP_HOST;
                $mail->SMTPAuth = true;
                $mail->Username = SMTP_USER;
                $mail->Password = SMTP_PASS;
                $mail->SMTPSecure = SMTP_SECURE;
                $mail->Port = SMTP_PORT;
                $mail->CharSet = 'UTF-8';
                $mail->SMTPDebug = 0;
                $mail->Timeout = 15;
                $mail->SMTPKeepAlive = false;
                $mail->SMTPOptions = [
                    'ssl' => [
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true,
                    ],
                ];

                $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
                $mail->addAddress(ADMIN_EMAIL);
                $mail->addReplyTo($email);
                $mail->Subject = $subject;
                $mail->Body = nl2br($message);
                $mail->isHTML(true);

                $mailSent = $mail->send();
            } catch (PHPMailer\PHPMailer\Exception $e){
                error_log('PHPMailer Error: ' . $e->getMessage());
                $error = "Email delivery failed: " . $e->getMessage();
            }
        } else {
            // default PHP mail()
            $mailSent = mail($to,$subject,$message,$headers);
        }

        if($mailSent){
            $success = "Thank you! Your request has been submitted successfully.";
        } else {
            if($error === ""){
                $error = "Unable to send email. Please check your SMTP configuration.";
            }
        }
    }

}
?>

<div class="container mt-5">

<div class="row">

<div class="col-md-5">

<img src="assets/uploads/<?php echo $product['image']; ?>"
class="img-fluid rounded">

</div>

<div class="col-md-7">

<h2><?php echo $product['title']; ?></h2>

<h4 class="text-danger">
<?php echo currency($product['price']); ?>
</h4>

<p><?php echo nl2br($product['description']); ?></p>

<hr>

<?php if($success!=""){ ?>

<div class="alert alert-success">

<?php echo $success; ?>

</div>

<?php } ?>

<?php if($error!=""){ ?>

<div class="alert alert-danger">

<?php echo $error; ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label>Your Name</label>

<input
type="text"
name="name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Phone Number</label>

<input
type="text"
name="phone"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Email Address</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<button
name="submit"
class="btn btn-danger btn-lg">

Submit Request

</button>

</form>

</div>

</div>

</div>

<?php
include "includes/footer.php";
?>