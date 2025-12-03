<?php
include './includes/shared/header.php';
include './includes/shared/sidebar.php';
include './includes/shared/topbar.php';

// Tables
mysqli_query($con, "CREATE TABLE IF NOT EXISTS services (ServiceID BIGINT AUTO_INCREMENT PRIMARY KEY, Name VARCHAR(200) NOT NULL, Icon VARCHAR(100) DEFAULT 'fa-tools', CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
mysqli_query($con, "CREATE TABLE IF NOT EXISTS service_providers (ProviderID BIGINT AUTO_INCREMENT PRIMARY KEY, ServiceID BIGINT NOT NULL, Name VARCHAR(200) NOT NULL, Phone VARCHAR(20), Address VARCHAR(255), Location VARCHAR(120), FOREIGN KEY (ServiceID) REFERENCES services(ServiceID) ON DELETE CASCADE)");

// Seed demo services (idempotent)
$defaultServices = ['Plumber','Electrician','Maid','Cook','Laundry','Gym','Carpenter','Painter','Pest Control','AC Service','Driver','Tutor','Yoga Trainer','Security Equipment','Gardener','Courier','IT Support','Mobile Repair','Nurse','Baby Sitter'];
foreach ($defaultServices as $svc) {
    $exists = mysqli_query($con, "SELECT 1 FROM services WHERE Name='".mysqli_real_escape_string($con, $svc)."' LIMIT 1");
    if (!$exists || mysqli_num_rows($exists) === 0) {
        $stmt = mysqli_prepare($con, "INSERT INTO services (Name) VALUES (?)");
        mysqli_stmt_bind_param($stmt, 's', $svc);
        mysqli_stmt_execute($stmt);
    }
}

// Handle add service
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_service'])) {
    $name = trim($_POST['service_name'] ?? '');
    if ($name !== '') {
        $stmt = mysqli_prepare($con, "INSERT INTO services (Name) VALUES (?)");
        mysqli_stmt_bind_param($stmt, 's', $name);
        mysqli_stmt_execute($stmt);
    }
}

// Handle delete service
if (isset($_GET['delete_service'])) {
    $sid = intval($_GET['delete_service']);
    mysqli_query($con, "DELETE FROM services WHERE ServiceID=".$sid);
}

$services = mysqli_query($con, "SELECT * FROM services ORDER BY Name ASC");
?>

<div class="container-fluid">
    <h4 class="font-weight-bold text-primary mb-4">Manage Services</h4>

    <div class="card mb-4">
        <div class="card-body">
            <form method="post" class="form-inline">
                <label class="mr-2 font-weight-bold">Add Service:</label>
                <input type="text" name="service_name" class="form-control mr-2" placeholder="Service name" required>
                <button class="btn btn-primary" name="add_service">Add</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <?php while ($s = mysqli_fetch_assoc($services)) { ?>
                    <div class="col-md-3 mb-3">
                        <div class="border rounded p-3 h-100 d-flex flex-column justify-content-between">
                            <div>
                                <h6 class="font-weight-bold"><?php echo htmlspecialchars($s['Name']); ?></h6>
                                <div class="small text-muted">Demo providers shown on user side</div>
                            </div>
                            <div class="mt-2">
                                <a class="btn btn-sm btn-outline-danger" href="?delete_service=<?php echo $s['ServiceID']; ?>" onclick="return confirm('Delete this service?');">Delete</a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<?php
include './includes/shared/footer.php';
include './includes/shared/scripts.php';
?>