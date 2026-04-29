<?php
session_start();
require_once '../includes/db_connection.php';
require_once '../includes/auth.php';
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$u_id = (int)$_SESSION['user_id'];
$userStmt = $conn->prepare('SELECT * FROM users WHERE id = ?');
$userStmt->bind_param('i', $u_id);
$userStmt->execute();
$user = $userStmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Digital ID Card</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .id-wrapper { perspective: 1000px; padding: 20px; }
        .id-card {
            max-width: 380px; margin: 0 auto;
            background: linear-gradient(135deg, #b91c1c 0%, #7f1d1d 100%);
            border-radius: 25px; color: white; padding: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2); position: relative;
            overflow: hidden;
        }
        .id-card::before {
            content: ''; position: absolute; top: -50px; right: -50px;
            width: 150px; height: 150px; background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        .profile-box { width: 110px; height: 110px; border-radius: 20px; border: 4px solid rgba(255,255,255,0.3); margin: 0 auto 15px; background: white; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .blood-group-circle { width: 70px; height: 70px; background: white; color: #b91c1c; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 28px; font-weight: 900; margin: 15px auto; box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
        @media print { .no-print { display: none; } body { background: white; } .id-card { box-shadow: none; } }
    </style>
</head>
<body class="bg-light">
    <?php include '../includes/donor_header.php'; ?>

    <div class="container py-5 text-center">
        <h3 class="fw-bold mb-4 no-print">Digital <span class="text-danger">ID Card</span></h3>
        
        <div class="id-wrapper">
            <div class="id-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <small class="fw-bold border border-white border-opacity-25 px-2 rounded">BLOOD BRIDGE</small>
                    <i class="fas fa-tint"></i>
                </div>

                <div class="profile-box">
                    <img src="https://ui-avatars.com/api/?name=<?php echo $user['name']; ?>&size=128&background=fff&color=b91c1c" class="img-fluid">
                </div>

                <h4 class="fw-bold mb-1"><?php echo strtoupper(htmlspecialchars($user['name'])); ?></h4>
                <p class="small opacity-75 mb-3 text-uppercase tracking-widest">Verified Donor</p>

                <div class="blood-group-circle"><?php echo $user['blood_group']; ?></div>

                <div class="row g-0 mt-4 border-top border-white border-opacity-25 pt-3">
                    <div class="col-6 border-end border-white border-opacity-25">
                        <small class="d-block opacity-75">Donor ID</small>
                        <span class="fw-bold">#BB-<?php echo str_pad($user['id'], 4, '0', STR_PAD_LEFT); ?></span>
                    </div>
                    <div class="col-6">
                        <small class="d-block opacity-75">Joined</small>
                        <span class="fw-bold"><?php echo date('M Y', strtotime($user['created_at'])); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 no-print">
            <button onclick="window.print()" class="btn btn-dark rounded-pill px-4 me-2"><i class="fas fa-print me-2"></i> Print Card</button>
            <a href="donor_dashboard.php" class="btn btn-outline-secondary rounded-pill px-4">Back to Home</a>
        </div>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>