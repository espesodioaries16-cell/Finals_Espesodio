<?php
include("auth.php");
include("config.php");

date_default_timezone_set("Asia/Manila"); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST['fullname']);
    $address  = trim($_POST['address']);
    $contact  = trim($_POST['contact']);
    $school   = trim($_POST['school_office']);
    $purpose  = $_POST['purpose'];

    $date = date("Y-m-d");
    $time = date("H:i:s");

    if (!empty($fullname) && !empty($purpose)) {
        $stmt = $conn->prepare("INSERT INTO visitors 
            (fullname, date, time, address, contact, school_office, purpose) 
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", 
            $fullname, $date, $time, $address, $contact, $school, $purpose
        );
        $stmt->execute();

        header("Location: dashboard.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Visitor</title>
    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }
        .navbar {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            background: linear-gradient(90deg, #dc3545 0%, #b02a37 100%) !important; /* Red gradient */
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        }
        .card-header {
            background: linear-gradient(90deg, #dc3545 0%, #a71e2a 100%) !important; /* Red gradient for header */
            color: white;
            border-radius: 15px 15px 0 0 !important;
        }
        .btn {
            border-radius: 25px;
            transition: all 0.2s ease;
        }
        .btn:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
            <img src="assets/img/ccdi_logo.jpg" alt="Logo" height="40" class="me-2" />
            <div>
                <div class="fw-bold">Visitor Logging System</div>
            </div>
        </a>
        <div class="d-flex align-items-center">
            <a href="dashboard.php" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to Dashboard</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="bi bi-person-plus me-2"></i>Add New Visitor</h5>
                </div>
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label for="fullname" class="form-label"><i class="bi bi-person me-1"></i>Full Name</label>
                            <input type="text" name="fullname" class="form-control" id="fullname" required>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label"><i class="bi bi-house me-1"></i>Address</label>
                            <input type="text" name="address" class="form-control" id="address">
                        </div>

                        <div class="mb-3">
                            <label for="contact" class="form-label"><i class="bi bi-telephone me-1"></i>Contact Number</label>
                            <input type="text" name="contact" class="form-control" id="contact">
                        </div>

                        <div class="mb-3">
                            <label for="school_office" class="form-label"><i class="bi bi-building me-1"></i>School/Office</label>
                            <input type="text" name="school_office" class="form-control" id="school_office">
                        </div>

                        <div class="mb-3">
                            <label for="purpose" class="form-label"><i class="bi bi-tag me-1"></i>Purpose</label>
                            <select name="purpose" class="form-select" id="purpose" required>
                                <option value="" disabled selected>Select Purpose</option>
                                <option value="Visit">Visit</option>
                                <option value="Inquiry">Inquiry</option>
                                <option value="Exam">Exam</option>
                            </select>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-1"></i>Date and Time are recorded automatically upon submission.
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success"><i class="bi bi-check-circle me-1"></i>Save Visitor</button>
                            <a href="dashboard.php" class="btn btn-secondary"><i class="bi bi-x-circle me-1"></i>Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>