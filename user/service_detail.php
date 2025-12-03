<?php
include './includes/shared/header.php';
include './includes/shared/sidebar.php';
include './includes/shared/topbar.php';

$service = isset($_GET['service']) ? trim($_GET['service']) : 'Service';

// Demo providers (static list)
$providers = [
    ['name' => 'Shree Solutions', 'phone' => '+91-98765-43210', 'address' => 'Shop 12, Market Road, Block A', 'location' => 'Near City Mall'],
    ['name' => 'Prime Care Services', 'phone' => '+91-99876-54321', 'address' => 'Plot 44, Sector 5, Block B', 'location' => 'Opp. Metro Station'],
    ['name' => 'QuickFix Hub', 'phone' => '+91-90909-80808', 'address' => 'No. 2, Residency Lane', 'location' => 'Beside Central Park'],
    ['name' => 'Neighborhood Pros', 'phone' => '+91-91234-56789', 'address' => 'Suite 7, Harmony Plaza', 'location' => 'Near Hospital Road'],
];
?>

<div class="container-fluid">
    <h4 class="font-weight-bold text-primary mb-4"><?php echo htmlspecialchars($service); ?> — Nearby Providers (Demo)</h4>
    <div class="row">
        <?php foreach ($providers as $p) { ?>
            <div class="col-md-6 mb-3">
                <div class="border rounded p-3 h-100">
                    <h6 class="font-weight-bold mb-1"><?php echo htmlspecialchars($p['name']); ?></h6>
                    <div class="small text-muted mb-2"><?php echo htmlspecialchars($p['location']); ?></div>
                    <div><strong>Phone:</strong> <?php echo htmlspecialchars($p['phone']); ?></div>
                    <div><strong>Address:</strong> <?php echo htmlspecialchars($p['address']); ?></div>
                </div>
            </div>
        <?php } ?>
    </div>
    <div class="alert alert-info">This is a demo page. Integrate real providers later.</div>
</div>

<?php
include './includes/shared/footer.php';
include './includes/shared/scripts.php';
?>