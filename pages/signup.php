<?php
session_start();
require_once '../includes/db_connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join BloodBridge | Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --blood-red: #DC2626; --bg-light: #FEF2F2; }
        body { 
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                        url('https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?q=80&w=2053&auto=format&fit=crop');
            background-size: cover;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
            padding: 40px 0;
        }
        .register-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            overflow: hidden;
            border: none;
        }
        .card-header { background: var(--blood-red); color: white; text-align: center; padding: 30px; border: none; }
        .form-label { font-weight: 600; font-size: 0.85rem; color: #4b5563; }
        .form-control, .form-select {
            border-radius: 10px; padding: 10px 15px; border: 1px solid #d1d5db;
        }
        .form-control:focus { border-color: var(--blood-red); box-shadow: none; }
        .role-option {
            border: 2px solid #e5e7eb; border-radius: 12px; padding: 10px;
            cursor: pointer; transition: 0.3s; text-align: center; width: 100%;
        }
        .role-check:checked + .role-option {
            border-color: var(--blood-red); background: var(--bg-light); color: var(--blood-red);
        }
        .btn-register {
            background: var(--blood-red); color: white; border-radius: 12px;
            padding: 12px; font-weight: bold; border: none; width: 100%; transition: 0.3s;
        }
        .btn-register:hover { background: #991B1B; transform: translateY(-2px); }
        .hidden-field { display: none; }
    </style>
</head>
<body>

<div class="card register-card">
    <div class="card-header">
        <i class="fas fa-hand-holding-heart fa-3x mb-2"></i>
        <h3 class="fw-bold mb-0">Join BloodBridge</h3>
        <p class="small mb-0 opacity-75">University of Education, Jauharabad</p>
    </div>

    <div class="card-body p-4 p-md-5">
        <form action="process_signup.php" method="POST" id="signupForm">
            
            <label class="form-label d-block text-center mb-3">SELECT YOUR ROLE</label>
            <div class="row g-2 mb-4">
                <?php $roles = ['Donor', 'Patient', 'Hospital']; 
                foreach($roles as $role): ?>
                <div class="col-4">
                    <input type="radio" class="btn-check role-check" name="role" id="role_<?= $role ?>" value="<?= $role ?>" <?= $role=='Donor'?'checked':'' ?> onchange="toggleFields(this.value)">
                    <label class="role-option" for="role_<?= $role ?>"><?= $role ?></label>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">FULL NAME</label>
                    <input type="text" name="name" class="form-control" placeholder="John Doe" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">EMAIL ADDRESS</label>
                    <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">PASSWORD</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">PHONE NUMBER</label>
                    <input type="text" name="phone" class="form-control" placeholder="0343XXXXXXX" required>
                </div>

                <div class="col-md-6" id="bloodGroupDiv">
                    <label class="form-label">BLOOD GROUP</label>
                    <select name="blood_group" class="form-select">
                        <option value="">Select Group</option>
                        <option>A+</option><option>A-</option><option>B+</option><option>B-</option>
                        <option>O+</option><option>O-</option><option>AB+</option><option>AB-</option>
                    </select>
                </div>

                <div class="col-md-6" id="lastDonationDiv">
                    <label class="form-label">LAST DONATION DATE</label>
                    <input type="date" name="last_donation" class="form-control">
                </div>

                <div class="col-md-6">
                    <label class="form-label">CITY</label>
                    <input type="text" name="city" class="form-control" placeholder="Jauharabad" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label">FULL ADDRESS</label>
                    <textarea name="address" class="form-control" rows="2" placeholder="Street, Sector, Area..." required></textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-register mt-4">
                CREATE ACCOUNT <i class="fas fa-user-plus ms-2"></i>
            </button>

            <div class="text-center mt-4">
                <p class="small text-muted mb-0">Already have an account? 
                    <a href="login.php" class="text-danger fw-bold text-decoration-none">Sign In</a>
                </p>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleFields(role) {
        const bloodDiv = document.getElementById('bloodGroupDiv');
        const donationDiv = document.getElementById('lastDonationDiv');

        if (role === 'Hospital') {
            bloodDiv.classList.add('hidden-field');
            donationDiv.classList.add('hidden-field');
        } else if (role === 'Patient') {
            bloodDiv.classList.remove('hidden-field');
            donationDiv.classList.add('hidden-field');
        } else { // Donor
            bloodDiv.classList.remove('hidden-field');
            donationDiv.classList.remove('hidden-field');
        }
    }

    // Initial check on load
    window.onload = () => toggleFields('Donor');
</script>

</body>
</html>