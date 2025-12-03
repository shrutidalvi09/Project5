<?php
include './includes/shared/header.php';
include './includes/shared/sidebar.php';
include './includes/shared/topbar.php';

// Create tables if not exist
mysqli_query($con, "CREATE TABLE IF NOT EXISTS amenities (AmenityID BIGINT AUTO_INCREMENT PRIMARY KEY, Name VARCHAR(200) NOT NULL, Description TEXT, IsActive TINYINT(1) DEFAULT 1, CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
mysqli_query($con, "CREATE TABLE IF NOT EXISTS amenity_bookings (BookingID BIGINT AUTO_INCREMENT PRIMARY KEY, AmenityID BIGINT NOT NULL, FlatID BIGINT NOT NULL, BookingDate DATE NOT NULL, Slot VARCHAR(50) DEFAULT 'Morning', CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (AmenityID) REFERENCES amenities(AmenityID) ON DELETE CASCADE)");

// Seed some default amenities
$defaults = ['Gym','Swimming Pool','Banquet Hall','Tennis Court','Basketball Court','Community Center','Yoga Room','Kids Play Area'];
foreach ($defaults as $a) {
    $exists = mysqli_query($con, "SELECT 1 FROM amenities WHERE Name='".mysqli_real_escape_string($con, $a)."' LIMIT 1");
    if (!$exists || mysqli_num_rows($exists) === 0) {
        $stmt = mysqli_prepare($con, "INSERT INTO amenities (Name) VALUES (?)");
        mysqli_stmt_bind_param($stmt, 's', $a);
        mysqli_stmt_execute($stmt);
    }
}

// Add amenity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_amenity'])) {
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    if ($name !== '') {
        $stmt = mysqli_prepare($con, "INSERT INTO amenities (Name, Description) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, 'ss', $name, $desc);
        mysqli_stmt_execute($stmt);
    }
}

// Update amenity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_amenity'])) {
    $id = intval($_POST['amenity_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $active = isset($_POST['is_active']) ? 1 : 0;
    if ($id && $name !== '') {
        $stmt = mysqli_prepare($con, "UPDATE amenities SET Name=?, Description=?, IsActive=? WHERE AmenityID=?");
        mysqli_stmt_bind_param($stmt, 'ssii', $name, $desc, $active, $id);
        mysqli_stmt_execute($stmt);
    }
}

// Delete amenity
if (isset($_GET['delete_amenity'])) {
    $id = intval($_GET['delete_amenity']);
    mysqli_query($con, "DELETE FROM amenities WHERE AmenityID=".$id);
}

$amenities = mysqli_query($con, "SELECT * FROM amenities ORDER BY Name ASC");
?>

<div class="container-fluid">
    <h4 class="font-weight-bold text-primary mb-4">Manage Amenities</h4>

    <div class="card mb-4">
        <div class="card-body">
            <form method="post" class="form-inline">
                <label class="mr-2 font-weight-bold">Add Amenity:</label>
                <input type="text" name="name" class="form-control mr-2" placeholder="Amenity name" required>
                <input type="text" name="description" class="form-control mr-2" placeholder="Description">
                <button class="btn btn-primary" name="add_amenity">Add</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                <?php while ($a = mysqli_fetch_assoc($amenities)) { ?>
                    <div class="col-md-4 mb-3">
                        <div class="border rounded p-3 h-100 d-flex flex-column">
                            <form method="post" class="d-flex flex-column">
                                <input type="hidden" name="amenity_id" value="<?php echo intval($a['AmenityID']); ?>">
                                <label class="font-weight-bold">Name</label>
                                <input class="form-control mb-2" name="name" value="<?php echo htmlspecialchars($a['Name']); ?>" required>
                                <label class="font-weight-bold">Description</label>
                                <input class="form-control mb-2" name="description" value="<?php echo htmlspecialchars($a['Description']); ?>">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="is_active" id="active<?php echo $a['AmenityID']; ?>" <?php echo ($a['IsActive'] ? 'checked' : ''); ?>>
                                    <label class="form-check-label" for="active<?php echo $a['AmenityID']; ?>">Active</label>
                                </div>
                                <div class="mt-auto d-flex justify-content-between">
                                    <button class="btn btn-success" name="update_amenity">Update</button>
                                    <a class="btn btn-outline-danger" href="?delete_amenity=<?php echo intval($a['AmenityID']); ?>" onclick="return confirm('Delete this amenity?');">Delete</a>
                                </div>
                            </form>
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