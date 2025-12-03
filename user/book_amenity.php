<?php
include './includes/shared/header.php';
include './includes/shared/sidebar.php';
include './includes/shared/topbar.php';

mysqli_query($con, "CREATE TABLE IF NOT EXISTS amenities (AmenityID BIGINT AUTO_INCREMENT PRIMARY KEY, Name VARCHAR(200) NOT NULL, Description TEXT, IsActive TINYINT(1) DEFAULT 1, CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
mysqli_query($con, "CREATE TABLE IF NOT EXISTS amenity_bookings (BookingID BIGINT AUTO_INCREMENT PRIMARY KEY, AmenityID BIGINT NOT NULL, FlatID BIGINT NOT NULL, BookingDate DATE NOT NULL, Slot VARCHAR(50) DEFAULT 'Morning', CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (AmenityID) REFERENCES amenities(AmenityID) ON DELETE CASCADE)");

$amenityId = intval($_GET['amenity'] ?? 0);
$flatid = $_SESSION['flatid'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book'])) {
    $amenityId = intval($_POST['amenity_id'] ?? 0);
    $date = trim($_POST['booking_date'] ?? '');
    $slot = trim($_POST['slot'] ?? 'Morning');
    if ($amenityId && $flatid && $date !== '') {
        $stmt = mysqli_prepare($con, "INSERT INTO amenity_bookings (AmenityID, FlatID, BookingDate, Slot) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'iiss', $amenityId, $flatid, $date, $slot);
        mysqli_stmt_execute($stmt);
        $_SESSION['success_message'] = 'Booking created successfully';
        header('Location: /Society-Management-System-main/user/amenities.php');
        exit;
    } else {
        $_SESSION['error_message'] = 'Please fill all fields';
    }
}

$amenities = mysqli_query($con, "SELECT AmenityID, Name FROM amenities WHERE IsActive=1 ORDER BY Name ASC");
?>

<div class="container-fluid">
    <h4 class="font-weight-bold text-primary mb-4">Book Amenity</h4>
    <?php if (isset($_SESSION['error_message'])) { ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
    <?php } ?>
    <?php if (isset($_SESSION['success_message'])) { ?>
        <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
    <?php } ?>
    <div class="card">
        <div class="card-body">
            <form method="post" class="form-row">
                <div class="col-md-4">
                    <label class="font-weight-bold">Amenity</label>
                    <select name="amenity_id" class="form-control" required>
                        <?php while ($a = mysqli_fetch_assoc($amenities)) { ?>
                            <option value="<?php echo intval($a['AmenityID']); ?>" <?php echo ($amenityId === intval($a['AmenityID'])) ? 'selected' : ''; ?>><?php echo htmlspecialchars($a['Name']); ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="font-weight-bold">Date</label>
                    <input type="date" name="booking_date" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="font-weight-bold">Slot</label>
                    <select name="slot" class="form-control">
                        <option>Morning</option>
                        <option>Afternoon</option>
                        <option>Evening</option>
                    </select>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button class="btn btn-primary btn-block" name="book">Book</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
include './includes/shared/footer.php';
include './includes/shared/scripts.php';
?>