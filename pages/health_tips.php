<?php
session_start();
// Security: Only logged-in Donors (Role 2)
// if(!isset($_SESSION['role']) || $_SESSION['role'] != 2) { 
//     header("Location: ../login.php"); 
//     exit(); 
// }

require_once '../includes/db_connection.php';
include '../includes/donor_header.php';
?>

<div class="container">
    <div class="page-inner">
        <div class="page-header d-flex justify-content-between align-items-center">
            <h3 class="fw-bold mb-3"><i class="fas fa-heartbeat text-danger me-2"></i>Health & Eligibility Guide</h3>
            <span class="badge bg-info px-3 py-2">Last Updated: 2026</span>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card card-round shadow-sm border-0">
                    <div class="card-header bg-white">
                        <h4 class="card-title fw-bold text-dark">Can I Donate Blood?</h4>
                    </div>
                    <div class="card-body">
                        <p class="text-muted">Most people can give blood if they are in good health. Check the basic requirements below:</p>
                        
                        <div class="row mt-4">
                            <div class="col-6 col-md-3 text-center mb-4">
                                <i class="fas fa-birthday-cake fa-2x text-danger mb-2"></i>
                                <h6 class="fw-bold">Age</h6>
                                <p class="small text-muted">17 - 65 Years</p>
                            </div>
                            <div class="col-6 col-md-3 text-center mb-4">
                                <i class="fas fa-weight fa-2x text-danger mb-2"></i>
                                <h6 class="fw-bold">Weight</h6>
                                <p class="small text-muted">At least 50kg</p>
                            </div>
                            <div class="col-6 col-md-3 text-center mb-4">
                                <i class="fas fa-vial fa-2x text-danger mb-2"></i>
                                <h6 class="fw-bold">Hemoglobin</h6>
                                <p class="small text-muted">Min 12.5 g/dL</p>
                            </div>
                            <div class="col-6 col-md-3 text-center mb-4">
                                <i class="fas fa-calendar-check fa-2x text-danger mb-2"></i>
                                <h6 class="fw-bold">Gap</h6>
                                <p class="small text-muted">Every 3 Months</p>
                            </div>
                        </div>

                        <hr>

                        <h5 class="fw-bold mt-4 mb-3 text-danger">Temporary Deferrals (Wait before donating)</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-exclamation-triangle text-warning me-3"></i>
                                <span><strong>Flu/Fever:</strong> Wait 1 week after full recovery.</span>
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-syringe text-warning me-3"></i>
                                <span><strong>Tattoo/Piercing:</strong> Wait 6 months from the date of procedure.</span>
                            </li>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="fas fa-pills text-warning me-3"></i>
                                <span><strong>Antibiotics:</strong> Wait 7 days after the last dose.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-round shadow-sm border-0 bg-danger text-white">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4"><i class="fas fa-utensils me-2"></i>Pre-Donation Tips</h5>
                        <div class="mb-3">
                            <h6 class="fw-bold">Hydrate Well</h6>
                            <p class="small op-8">Drink at least 500ml of water or fruit juice before your appointment.</p>
                        </div>
                        <div class="mb-3">
                            <h6 class="fw-bold">Healthy Meal</h6>
                            <p class="small op-8">Eat a low-fat, iron-rich meal. Avoid donating on an empty stomach.</p>
                        </div>
                        <div class="mb-0">
                            <h6 class="fw-bold">Sleep Tight</h6>
                            <p class="small op-8">Ensure you get at least 7-8 hours of sleep the night before.</p>
                        </div>
                    </div>
                </div>

                <div class="card card-round shadow-sm border-0 mt-3">
                    <div class="card-body">
                        <h6 class="fw-bold"><i class="fas fa-ban text-danger me-2"></i>Who cannot donate?</h6>
                        <p class="small text-muted">Individuals with Hepatitis B/C, HIV, or Chronic heart diseases are permanently excluded from donation for safety.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>