<?php
// START SESSION safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include DB connection and auth
include("config.php");  // DB connection
include("auth.php");    // redirects if not logged in

$filter       = $_GET['purpose'] ?? '';
$search       = $_GET['search'] ?? '';
$filter_date  = $_GET['filter_date'] ?? '';
$filter_month = $_GET['filter_month'] ?? '';

// Build SQL
$sql = "SELECT * FROM visitors";
$conditions = [];
$params = [];
$types = '';

if ($filter) {
    $conditions[] = "purpose = ?";
    $params[] = $filter;
    $types .= 's';
}

if ($search) {
    $conditions[] = "(fullname LIKE ? OR contact LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= 'ss';
}

if ($filter_date) {
    $conditions[] = "DATE(date) = ?";
    $params[] = $filter_date;
    $types .= 's';
}

if ($filter_month) {
    $conditions[] = "DATE_FORMAT(date, '%Y-%m') = ?";
    $params[] = $filter_month;
    $types .= 's';
}

if ($conditions) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY date DESC, time DESC";

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Statistics
$count_today_row = $conn->query("SELECT COUNT(*) AS total FROM visitors WHERE DATE(date) = CURDATE()")->fetch_assoc();
$count_exam_row  = $conn->query("SELECT COUNT(*) AS total FROM visitors WHERE DATE(date) = CURDATE() AND purpose = 'Exam'")->fetch_assoc();
$count_others_row = $conn->query("SELECT COUNT(*) AS total FROM visitors WHERE DATE(date) = CURDATE() AND purpose IN ('Visit','Inquiry')")->fetch_assoc();

$count_today = $count_today_row['total'] ?? 0;
$count_exam  = $count_exam_row['total'] ?? 0;
$count_others = $count_others_row['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>CCDI Visitor Dashboard</title>
<!-- Bootstrap 5.3.3 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
<style>
    body {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        min-height: 100vh;
    }
    .navbar {
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        background: linear-gradient(90deg, #dc3545 0%, #b02a37 100%) !important; /* Changed to red gradient */
    }
    .navbar-brand img {
        /* Removed filter to revert logo to original color */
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
    .table {
        border-radius: 10px;
        overflow: hidden;
    }
    .table thead th {
        background: linear-gradient(90deg, #dc3545 0%, #a71e2a 100%); /* Changed to red gradient */
        color: white;
        border: none;
    }
    .btn {
        border-radius: 25px;
        transition: all 0.2s ease;
    }
    .btn:hover {
        transform: scale(1.05);
    }
    .stats-card {
        border-radius: 15px;
        transition: transform 0.3s ease;
    }
    .stats-card:hover {
        transform: translateY(-10px);
    }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="assets/img/ccdi_logo.jpg" alt="Logo" height="40" class="me-2" />
            <div>
                <div class="fw-bold">Visitor Logging System</div>
            </div>
        </a>
        <div class="d-flex align-items-center">
            <span class="navbar-text me-3"><i class="bi bi-person-circle me-1"></i>Welcome, <?= htmlspecialchars($_SESSION['username'] ?? 'Guest'); ?></span>
            <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
        </div>
    </div>
</nav>

<div class="container my-4">
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3 stats-card">
                <div class="card-body text-center">
                    <i class="bi bi-calendar-check display-4 mb-2"></i>
                    <h5 class="card-title">Today</h5>
                    <h2 class="card-text"><?= $count_today ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-warning mb-3 stats-card">
                <div class="card-body text-center">
                    <i class="bi bi-pencil-square display-4 mb-2"></i>
                    <h5 class="card-title">Exam</h5>
                    <h2 class="card-text"><?= $count_exam ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-white bg-info mb-3 stats-card">
                <div class="card-body text-center">
                    <i class="bi bi-people display-4 mb-2"></i>
                    <h5 class="card-title">Others</h5>
                    <h2 class="card-text"><?= $count_others ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-table me-2"></i>Visitor Records</h3>
        <a href="add_visitor.php" class="btn btn-success"><i class="bi bi-person-plus me-1"></i>New Visitor</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="get" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label"><i class="bi bi-funnel me-1"></i>Purpose</label>
                    <select name="purpose" class="form-select" onchange="this.form.submit()">
                        <option value="" <?= $filter == '' ? 'selected' : ''; ?>>All</option>
                        <option value="Visit" <?= $filter == 'Visit' ? 'selected' : ''; ?>>Visit</option>
                        <option value="Inquiry" <?= $filter == 'Inquiry' ? 'selected' : ''; ?>>Inquiry</option>
                        <option value="Exam" <?= $filter == 'Exam' ? 'selected' : ''; ?>>Exam</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="bi bi-calendar me-1"></i>Date</label>
                    <input type="date" name="filter_date" class="form-control" value="<?= htmlspecialchars($filter_date); ?>" onchange="this.form.submit()">
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="bi bi-calendar-month me-1"></i>Month</label>
                    <input type="month" name="filter_month" class="form-control" value="<?= htmlspecialchars($filter_month); ?>" onchange="this.form.submit()">
                </div>
                <div class="col-md-3">
                    <label class="form-label"><i class="bi bi-search me-1"></i>Search</label>
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Name or contact" value="<?= htmlspecialchars($search); ?>">
                        <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th><i class="bi bi-calendar-date me-1"></i>Date</th>
                    <th><i class="bi bi-clock me-1"></i>Time</th>
                    <th><i class="bi bi-person me-1"></i>Name</th>
                    <th><i class="bi bi-telephone me-1"></i>Contact</th>
                    <th><i class="bi bi-geo-alt me-1"></i>Address</th>
                    <th><i class="bi bi-building me-1"></i>School/Office</th>
                    <th><i class="bi bi-tag me-1"></i>Purpose</th>
                    <th><i class="bi bi-gear me-1"></i>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= date("d M Y", strtotime($row['date'])); ?></td>
                        <td><?= date("h:i A", strtotime($row['time'])); ?></td>
                        <td class="fw-bold"><?= htmlspecialchars($row['fullname']); ?></td>
                        <td><?= htmlspecialchars($row['contact']); ?></td>
                        <td><?= htmlspecialchars($row['address']); ?></td>
                        <td><?= htmlspecialchars($row['school_office']); ?></td>
                        <td>
                            <?php
                            $purp = trim($row['purpose']);
                            $badgeClass = 'bg-secondary';
                            if ($purp === 'Visit') $badgeClass = 'bg-success';
                            elseif ($purp === 'Inquiry') $badgeClass = 'bg-info';
                            elseif ($purp === 'Exam') $badgeClass = 'bg-warning text-dark';
                            ?>
                            <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($purp) ?></span>
                        </td>
                        <td>
                            <a href="edit_visitor.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm me-1" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                            <a href="delete_visitor.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this visitor?');" title="Delete"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="8" class="text-center text-muted"><i class="bi bi-info-circle me-2"></i>No visitor records found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>