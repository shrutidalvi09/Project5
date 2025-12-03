<?php
include './includes/shared/header.php';
include './includes/shared/sidebar.php';
include './includes/shared/topbar.php';

mysqli_query($con, "CREATE TABLE IF NOT EXISTS amenities (AmenityID BIGINT AUTO_INCREMENT PRIMARY KEY, Name VARCHAR(200) NOT NULL, Description TEXT, IsActive TINYINT(1) DEFAULT 1, CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
mysqli_query($con, "CREATE TABLE IF NOT EXISTS amenity_bookings (BookingID BIGINT AUTO_INCREMENT PRIMARY KEY, AmenityID BIGINT NOT NULL, FlatID BIGINT NOT NULL, BookingDate DATE NOT NULL, Slot VARCHAR(50) DEFAULT 'Morning', CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (AmenityID) REFERENCES amenities(AmenityID) ON DELETE CASCADE)");

$amenities = mysqli_query($con, "SELECT * FROM amenities WHERE IsActive=1 ORDER BY Name ASC");
?>

<style>
.amenity-card { transition: transform .2s ease, box-shadow .2s ease; }
.amenity-card:hover { transform: translateY(-4px); box-shadow: 0 0.75rem 1rem rgba(0,0,0,.1); }
</style>

<div class="container-fluid">
    <h4 class="font-weight-bold text-primary mb-4">Available Amenities</h4>
    <div class="row">
        <?php while ($a = mysqli_fetch_assoc($amenities)) { ?>
            <div class="col-md-4 mb-3">
                <div class="border rounded p-3 amenity-card h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h6 class="font-weight-bold mb-1"><?php echo htmlspecialchars($a['Name']); ?></h6>
                        <div class="small text-muted"><?php echo htmlspecialchars($a['Description']); ?></div>
                    </div>
                    <div class="mt-2 text-right">
                        <a class="btn btn-sm btn-primary" href="/Society-Management-System-main/user/book_amenity.php?amenity=<?php echo intval($a['AmenityID']); ?>">Book</a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<?php
include './includes/shared/footer.php';
include './includes/shared/scripts.php';
?>