<?php
include './includes/shared/header.php';
include './includes/shared/sidebar.php';
include './includes/shared/topbar.php';

// Ensure services table exists and seed if empty
mysqli_query($con, "CREATE TABLE IF NOT EXISTS services (ServiceID BIGINT AUTO_INCREMENT PRIMARY KEY, Name VARCHAR(200) NOT NULL, Icon VARCHAR(100) DEFAULT 'fa-tools', CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
$countRes = mysqli_query($con, "SELECT COUNT(*) AS cnt FROM services");
$cnt = $countRes ? (mysqli_fetch_assoc($countRes)['cnt'] ?? 0) : 0;
if ($cnt == 0) {
    $defaultServices = ['Plumber','Electrician','Maid','Cook','Laundry','Gym','Carpenter','Painter','Pest Control','AC Service','Driver','Tutor','Yoga Trainer','Security Equipment','Gardener','Courier','IT Support','Mobile Repair','Nurse','Baby Sitter'];
    foreach ($defaultServices as $svc) {
        $stmt = mysqli_prepare($con, "INSERT INTO services (Name) VALUES (?)");
        mysqli_stmt_bind_param($stmt, 's', $svc);
        mysqli_stmt_execute($stmt);
    }
}

$services = mysqli_query($con, "SELECT * FROM services ORDER BY Name ASC");
?>

<style>
.service-card { transition: transform .2s ease, box-shadow .2s ease; }
.service-card:hover { transform: translateY(-4px); box-shadow: 0 0.75rem 1rem rgba(0,0,0,.1); }
</style>

<div class="container-fluid">
    <h4 class="font-weight-bold text-primary mb-4">Nearby Services</h4>
    <div class="row">
        <?php while ($s = mysqli_fetch_assoc($services)) { ?>
            <div class="col-md-3 mb-3">
                <a href="/Society-Management-System-main/user/service_detail.php?service=<?php echo urlencode($s['Name']); ?>" class="text-decoration-none">
                    <div class="border rounded p-3 service-card h-100 d-flex flex-column justify-content-between">
                        <div>
                            <h6 class="font-weight-bold mb-1"><?php echo htmlspecialchars($s['Name']); ?></h6>
                            <div class="small text-muted">Click to view local providers</div>
                        </div>
                        <div class="mt-2 text-right">
                            <span class="badge badge-light">Demo</span>
                        </div>
                    </div>
                </a>
            </div>
        <?php } ?>
    </div>
</div>

<?php
include './includes/shared/footer.php';
include './includes/shared/scripts.php';
?>