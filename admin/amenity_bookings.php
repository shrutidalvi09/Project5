<?php
include './includes/shared/header.php';
include './includes/shared/sidebar.php';
include './includes/shared/topbar.php';

mysqli_query($con, "CREATE TABLE IF NOT EXISTS amenities (AmenityID BIGINT AUTO_INCREMENT PRIMARY KEY, Name VARCHAR(200) NOT NULL, Description TEXT, IsActive TINYINT(1) DEFAULT 1, CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
mysqli_query($con, "CREATE TABLE IF NOT EXISTS amenity_bookings (BookingID BIGINT AUTO_INCREMENT PRIMARY KEY, AmenityID BIGINT NOT NULL, FlatID BIGINT NOT NULL, BookingDate DATE NOT NULL, Slot VARCHAR(50) DEFAULT 'Morning', CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (AmenityID) REFERENCES amenities(AmenityID) ON DELETE CASCADE)");

// Add booking (admin)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_booking'])) {
    $amenityId = intval($_POST['amenity_id'] ?? 0);
    $flatId = intval($_POST['flat_id'] ?? 0);
    $date = trim($_POST['booking_date'] ?? '');
    $slot = trim($_POST['slot'] ?? 'Morning');
    if ($amenityId && $flatId && $date !== '') {
        $stmt = mysqli_prepare($con, "INSERT INTO amenity_bookings (AmenityID, FlatID, BookingDate, Slot) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'iiss', $amenityId, $flatId, $date, $slot);
        mysqli_stmt_execute($stmt);
    }
}

// Delete booking
if (isset($_GET['delete_booking'])) {
    $bid = intval($_GET['delete_booking']);
    mysqli_query($con, "DELETE FROM amenity_bookings WHERE BookingID=".$bid);
}

$amenities = mysqli_query($con, "SELECT AmenityID, Name FROM amenities WHERE IsActive=1 ORDER BY Name ASC");
$bookings = mysqli_query($con, "SELECT b.BookingID, b.BookingDate, b.Slot, b.FlatID, a.Name FROM amenity_bookings b JOIN amenities a ON a.AmenityID=b.AmenityID ORDER BY b.BookingDate DESC, b.CreatedAt DESC");
?>

<div class="container-fluid">
    <h4 class="font-weight-bold text-primary mb-4">Amenity Bookings</h4>
    <div class="card mb-4">
        <div class="card-body">
            <form method="post" class="form-row">
                <div class="col-md-3">
                    <label class="font-weight-bold">Amenity</label>
                    <select name="amenity_id" class="form-control" required>
                        <?php while ($a = mysqli_fetch_assoc($amenities)) { ?>
                            <option value="<?php echo intval($a['AmenityID']); ?>"><?php echo htmlspecialchars($a['Name']); ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="font-weight-bold">FlatID</label>
                    <input type="number" class="form-control" name="flat_id" required>
                </div>
                <div class="col-md-3">
                    <label class="font-weight-bold">Date</label>
                    <input type="date" class="form-control" name="booking_date" required>
                </div>
                <div class="col-md-2">
                    <label class="font-weight-bold">Slot</label>
                    <select name="slot" class="form-control">
                        <option>Morning</option>
                        <option>Afternoon</option>
                        <option>Evening</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary btn-block" name="add_booking">Add Booking</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h6 class="font-weight-bold mb-3">Recent Bookings</h6>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Amenity</th>
                            <th>FlatID</th>
                            <th>Date</th>
                            <th>Slot</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($b = mysqli_fetch_assoc($bookings)) { ?>
                            <tr>
                                <td><?php echo intval($b['BookingID']); ?></td>
                                <td><?php echo htmlspecialchars($b['Name']); ?></td>
                                <td><?php echo intval($b['FlatID']); ?></td>
                                <td><?php echo htmlspecialchars($b['BookingDate']); ?></td>
                                <td><?php echo htmlspecialchars($b['Slot']); ?></td>
                                <td><a class="btn btn-sm btn-outline-danger" href="?delete_booking=<?php echo intval($b['BookingID']); ?>" onclick="return confirm('Delete this booking?');">Delete</a></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
include './includes/shared/footer.php';
include './includes/shared/scripts.php';
?>