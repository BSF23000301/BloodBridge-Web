<?php
session_start();
require_once '../includes/db_connection.php';
include '../includes/patient_header.php';

// Filter values fetch karein (Null coalescing use kiya hai taake error na aaye)
$type_filter = $_GET['type'] ?? 'All';
$city_filter = $_GET['city'] ?? '';

// Base Query
$query = "SELECT * FROM hospitals WHERE 1=1";

if ($type_filter !== 'All') {
    $query .= " AND type = '" . $conn->real_escape_string($type_filter) . "'";
}
if (!empty($city_filter)) {
    $query .= " AND city LIKE '%" . $conn->real_escape_string($city_filter) . "%'";
}

$result = $conn->query($query);
?>

<div class="container">
    <div class="page-inner">
        <div class="row mb-4">
            <div class="col-md-12">
                <form method="GET" class="card card-round border-0 shadow-sm p-3">
                    <div class="input-group bg-light rounded-pill px-3 py-1">
                        <input type="text" name="city" class="form-control border-0 bg-transparent" 
                               placeholder="Enter your city (e.g. Lahore, Jauharabad)..." 
                               value="<?php echo htmlspecialchars($city_filter); ?>">
                        <button class="btn btn-danger btn-round px-4 shadow-sm" type="submit">Search Nearby</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row">
            <?php if($result && $result->num_rows > 0): ?>
                <?php while($h = $result->fetch_assoc()): ?>
                    <div class="col-md-6 mb-4">
                        <div class="card card-round border-0 shadow-sm hospital-card h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-start justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <!-- <div class="me-3">
                                            <img src="../assets/img/hospital_icon.png" alt="H" style="width: 40px; height: 50px;">
                                        </div> -->
                                        <div>
                                            <h4 class="fw-bold mb-1 text-dark"><?php echo htmlspecialchars($h['name']); ?></h4>
                                            <span class="badge bg-light text-danger border border-danger-light small">
                                                <?php echo htmlspecialchars($h['type'] ?? 'Facility'); ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mt-4 info-section">
                                    <p class="text-muted mb-2">
                                        <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                        <?php echo htmlspecialchars($h['address']); ?>
                                    </p>
                                    <p class="text-muted fw-bold">
                                        <?php echo htmlspecialchars($h['phone'] ?? 'Contact not available'); ?>
                                    </p>
                                </div>

                                <div class="d-flex gap-2 mt-4">
                                    <a href="https://www.google.com/maps/search/<?php echo urlencode($h['name'] . ' ' . $h['city']); ?>" 
                                       target="_blank" class="btn btn-outline-secondary btn-round btn-sm px-4">
                                        <i class="fas fa-directions me-1"></i> Directions
                                    </a>
                                    <a href="p_request_blood.php?hospital_id=<?php echo $h['id']; ?>" 
                                       class="btn btn-danger btn-round btn-sm px-4 shadow-sm">
                                        <i class="fas fa-paper-plane me-1"></i> Request
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <h4 class="text-muted">No hospitals found matching your search.</h4>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    .hospital-card {
        transition: transform 0.3s ease;
        border-left: 5px solid transparent !important;
    }
    .hospital-card:hover {
        transform: translateY(-5px);
        border-left: 5px solid #8A0303 !important;
    }
    .btn-danger {
        background-color: #8A0303 !important;
        border-color: #8A0303 !important;
    }
    .border-danger-light {
        border-color: #f8d7da !important;
    }
</style>