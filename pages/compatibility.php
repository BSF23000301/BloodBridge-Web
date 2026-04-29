<?php
session_start();
include '../includes/patient_header.php';
?>

<div class="container">
    <div class="page-inner">
        <div class="page-header">
            <h3 class="fw-bold mb-3 text-danger"><i class="fas fa-notes-medical me-2"></i>Blood Compatibility Guide</h3>
            <p class="text-muted">Understand which blood types are compatible for a safe transfusion.</p>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card card-round bg-danger-gradient text-white shadow-sm border-0">
                    <div class="card-body p-4 text-center">
                        <h1 class="fw-bold">O-</h1>
                        <h4 class="mb-2">Universal Donor</h4>
                        <p class="small op-8">O-negative blood can be given to patients of any blood type in an emergency.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card card-round bg-secondary-gradient text-white shadow-sm border-0">
                    <div class="card-body p-4 text-center">
                        <h1 class="fw-bold">AB+</h1>
                        <h4 class="mb-2">Universal Recipient</h4>
                        <p class="small op-8">AB-positive patients can safely receive blood from any blood group.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card card-round border-0 shadow-sm">
                    <div class="card-header border-0 pb-0">
                        <div class="card-title fw-bold">Who Can Give Blood To Whom?</div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-head-bg-danger text-center align-middle">
                                <thead>
                                    <tr>
                                        <th>Patient Type</th>
                                        <th>Can Receive From</th>
                                        <th>Can Give To</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="fw-bold">A+</td>
                                        <td>A+, A-, O+, O-</td>
                                        <td>A+, AB+</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">A-</td>
                                        <td>A-, O-</td>
                                        <td>A+, A-, AB+, AB-</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">B+</td>
                                        <td>B+, B-, O+, O-</td>
                                        <td>B+, AB+</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">B-</td>
                                        <td>B-, O-</td>
                                        <td>B+, B-, AB+, AB-</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">O+</td>
                                        <td>O+, O-</td>
                                        <td>O+, A+, B+, AB+</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-danger">O-</td>
                                        <td>O-</td>
                                        <td class="fw-bold">Everyone (Universal)</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">AB+</td>
                                        <td class="fw-bold text-success">Everyone (Universal)</td>
                                        <td>AB+</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">AB-</td>
                                        <td>AB-, A-, B-, O-</td>
                                        <td>AB+, AB-</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="alert alert-info border-0 shadow-sm card-round d-flex align-items-center" role="alert">
            <i class="fas fa-info-circle fa-2x me-3"></i>
            <div>
                <h5 class="fw-bold mb-0">Safety First!</h5>
                <p class="mb-0 small">Always consult with a medical professional. This chart is for general information only.</p>
            </div>
        </div>
    </div>
</div>

<style>
    .table-head-bg-danger thead {
        background-color: #8A0303 !important;
        color: white !important;
    }
    .bg-secondary-gradient {
        background: linear-gradient(-45deg, #2c3e50, #4ca1af) !important;
    }
</style>

<?php include '../includes/footer.php'; ?>