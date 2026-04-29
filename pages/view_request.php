<?php
session_start();
require_once '../includes/db_connection.php';

// Security Check
if(!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

$req_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Updated Query: Using 'address' and 'city' from hospitals table
$stmt = $conn->prepare("SELECT br.*, h.name as hospital_name, h.address as h_address, h.city as h_city 
                        FROM blood_requests br 
                        LEFT JOIN hospitals h ON br.hospital_id = h.id 
                        WHERE br.id = ?");
$stmt->bind_param("i", $req_id);
$stmt->execute();
$req = $stmt->get_result()->fetch_assoc();

// If no request found
if(!$req) { 
    die("<div class='container' style='padding-top:150px; text-center'>
            <div class='alert alert-danger rounded-4 shadow-sm'>
                <h4 class='fw-bold mb-0'><i class='fas fa-exclamation-circle me-2'></i>Request not found or has been removed.</h4>
                <a href='search_requests.php' class='btn btn-danger mt-3 rounded-pill'>Back to Requests</a>
            </div>
         </div>"); 
}

include '../includes/donor_header.php';
?>

<div class="container-fluid px-4 px-md-5" style="padding-top: 100px; padding-bottom: 50px;">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden animate__animated animate__fadeInUp">
                
                <div class="bg-danger p-4 text-white d-flex justify-content-between align-items-center">
                    <div>
                        <span class="badge bg-white text-danger fw-bold px-3 py-2 rounded-pill mb-2">URGENT CASE</span>
                        <h2 class="fw-bold mb-0"><?php echo $req['blood_group']; ?> Needed</h2>
                        <small class="opacity-75">Posted on: <?php echo date('d M, Y', strtotime($req['created_at'])); ?></small>
                    </div>
                    <div class="text-end">
                        <i class="fas fa-heartbeat fa-3x opacity-50 mb-2"></i>
                        <p class="mb-0 small fw-bold">ID: #<?php echo $req['id']; ?></p>
                    </div>
                </div>

                <div class="card-body p-4 p-md-5">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="small text-muted d-block text-uppercase fw-bold mb-1">Patient Name</label>
                            <span class="fw-bold fs-5 text-dark"><?php echo htmlspecialchars($req['patient_name']); ?></span>
                        </div>

                        <div class="col-md-6">
                            <label class="small text-muted d-block text-uppercase fw-bold mb-1">Quantity Required</label>
                            <span class="fw-bold fs-5 text-danger"><?php echo $req['units_required']; ?> Unit(s)</span>
                        </div>

                        <div class="col-12">
                            <label class="small text-muted d-block text-uppercase fw-bold mb-1">Hospital Details</label>
                            <span class="fw-bold fs-5 text-dark">
                                <i class="fas fa-hospital text-danger me-2"></i><?php echo htmlspecialchars($req['hospital_name']); ?>
                            </span>
                        </div>

                        <div class="col-12 border-start border-4 border-danger ps-3 py-1">
                            <label class="small text-muted d-block text-uppercase fw-bold mb-1">Full Address</label>
                            <span class="text-muted">
                                <?php echo htmlspecialchars($req['h_address']); ?>, <strong class="text-dark"><?php echo htmlspecialchars($req['h_city']); ?></strong>
                            </span>
                        </div>

                        <div class="col-12 bg-light p-4 rounded-4 mt-4">
                            <label class="small text-muted d-block text-uppercase fw-bold mb-2">Reason / Medical Condition</label>
                            <p class="mb-0 text-dark fs-6" style="line-height: 1.6;">
                                <?php echo nl2br(htmlspecialchars($req['reason'] ?? 'Emergency blood requirement for medical treatment.')); ?>
                            </p>
                        </div>
                    </div>

                    <div class="mt-5">
                        <div class="d-grid gap-3">
                            <form action="accept_request_logic.php" method="POST">
                                <input type="hidden" name="request_id" value="<?php echo $req['id']; ?>">
                                <button type="submit" class="btn btn-danger btn-lg w-100 rounded-pill fw-bold py-3 shadow-sm hover-up">
                                    <i class="fas fa-hand-holding-heart me-2"></i> Accept This Request
                                </button>
                            </form>

                            <a href="https://www.google.com/maps/search/?api=1&query=<?php echo urlencode($req['hospital_name'] . ' ' . $req['h_city']); ?>" 
                               target="_blank" class="btn btn-outline-dark btn-lg rounded-pill py-3">
                                <i class="fas fa-directions me-2 text-danger"></i> Get Directions
                            </a>
                        </div>
                    </div>
                    
                    <div class="text-center mt-4 pt-2">
                        <a href="search_requests.php" class="text-muted text-decoration-none small">
                            <i class="fas fa-chevron-left me-1"></i> Back to All Requests
                        </a>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4 px-3">
                <p class="small text-muted op-7">
                    <i class="fas fa-info-circle me-1"></i> Please ensure you are healthy and meet the eligibility criteria before accepting a request.
                </p>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-up:hover {
        transform: translateY(-3px);
        transition: all 0.3s ease;
        box-shadow: 0 10px 20px rgba(220, 53, 69, 0.2) !important;
    }
    .card-body label {
        letter-spacing: 1px;
    }
</style>

<?php include '../includes/footer.php'; ?>