<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
require_once '../includes/db_connection.php';

$sys_phone = "+92-343-8897337";
$sys_email = "support@bloodbridge.pk";
$sys_location = "UE Campus, Jauharabad";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | BloodBridge</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #DC2626; --primary-dark: #991B1B; }
        body { font-family: 'DM Sans', sans-serif; background: #fff; }
        h1, h2, h3 { font-family: 'Outfit', sans-serif; }
        .contact-hero { background: radial-gradient(circle at top center, #FEF2F2, #ffffff); padding: 80px 0; border-bottom: 1px solid #eee; }
        .contact-card { border: none; border-radius: 20px; box-shadow: 0 20px 50px rgba(0,0,0,0.05); border: 1px solid #eee; background: white; }
        .info-pill { background: #fee2e2; color: var(--primary); padding: 8px 20px; border-radius: 50px; font-weight: bold; margin-bottom: 20px; display: inline-block; }
        .form-control { border-radius: 10px; padding: 12px; border: 1px solid #e5e7eb; background: #f9fafb; transition: 0.3s; }
        .form-control:focus { background: #fff; border-color: var(--primary); box-shadow: none; }
        .btn-submit { border-radius: 50px; padding: 15px; background: var(--primary); color: white; font-weight: bold; border: none; width: 100%; transition: 0.3s; }
        .btn-submit:hover { background: var(--primary-dark); transform: translateY(-2px); box-shadow: 0 5px 15px rgba(220,38,38,0.3); }
        .info-item { display: flex; align-items: center; margin-bottom: 25px; }
        .info-icon { width: 50px; height: 50px; background: #fee2e2; color: var(--primary); display: flex; align-items: center; justify-content: center; border-radius: 12px; margin-right: 15px; }
    </style>
</head>
<body>

    <?php include('../includes/frontend_header.php'); ?>

    <section class="contact-hero text-center">
        <div class="container py-4">
            <span class="info-pill"><i class="fas fa-headset me-2"></i> 24/7 SUPPORT</span>
            <h1 class="display-4 fw-bold">Get in <span class="text-danger">Touch</span></h1>
            <p class="text-muted mx-auto" style="max-width: 600px;">Have questions about blood donation or partnership? Send us a message and our team will respond shortly.</p>
        </div>
    </section>

    <section class="py-5 mt-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-5">
                    <h2 class="fw-bold mb-4">Contact Details</h2>
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-phone"></i></div>
                        <div><h6 class="mb-0 fw-bold">Phone</h6><p class="text-muted mb-0"><?php echo $sys_phone; ?></p></div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-envelope"></i></div>
                        <div><h6 class="mb-0 fw-bold">Email</h6><p class="text-muted mb-0"><?php echo $sys_email; ?></p></div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-location-dot"></i></div>
                        <div><h6 class="mb-0 fw-bold">Location</h6><p class="text-muted mb-0"><?php echo $sys_location; ?></p></div>
                    </div>
                    <div class="mt-4 rounded-4 overflow-hidden border shadow-sm" style="height: 250px; background: #f1f5f9; display: flex; align-items: center; justify-content: center;">
                        <div class="text-center">
                            <i class="fas fa-map-marked-alt fa-3x text-danger mb-2"></i>
                            <p class="text-muted mb-0">University of Education<br>Jauharabad Campus</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <?php if (isset($_SESSION['msg'])): ?>
                        <div class="alert alert-<?php echo $_SESSION['msg_type']; ?> alert-dismissible fade show mb-4" role="alert">
                            <?php echo $_SESSION['msg']; unset($_SESSION['msg']); unset($_SESSION['msg_type']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <div class="contact-card p-4 p-md-5">
                        <form action="process_contact.php" method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">FULL NAME</label>
                                    <input type="text" name="name" class="form-control" placeholder="Enter name" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">EMAIL ADDRESS</label>
                                    <input type="email" name="email" class="form-control" placeholder="Enter email" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold">SUBJECT</label>
                                    <select name="subject" class="form-select form-control">
                                        <option>General Support</option>
                                        <option>Urgent Blood Help</option>
                                        <option>Partnership Inquiry</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold">MESSAGE</label>
                                    <textarea name="message" class="form-control" rows="5" placeholder="How can we help?" required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn-submit">Send Message <i class="fas fa-paper-plane ms-2"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include('../includes/frontend_footer.php'); ?>

</body>
</html>