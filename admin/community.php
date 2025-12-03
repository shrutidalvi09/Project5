<?php
include './includes/shared/header.php';
include './includes/shared/sidebar.php';
include './includes/shared/topbar.php';

// Create tables if not exist (simple bootstrap for dev)
mysqli_query($con, "CREATE TABLE IF NOT EXISTS communities (CommunityID BIGINT AUTO_INCREMENT PRIMARY KEY, Name VARCHAR(200) NOT NULL, Description TEXT, CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
mysqli_query($con, "CREATE TABLE IF NOT EXISTS community_groups (GroupID BIGINT AUTO_INCREMENT PRIMARY KEY, CommunityID BIGINT NOT NULL, Name VARCHAR(200) NOT NULL, Description TEXT, CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (CommunityID) REFERENCES communities(CommunityID) ON DELETE CASCADE)");
mysqli_query($con, "CREATE TABLE IF NOT EXISTS community_members (MemberID BIGINT AUTO_INCREMENT PRIMARY KEY, GroupID BIGINT NOT NULL, FlatID BIGINT NOT NULL, JoinedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (GroupID) REFERENCES community_groups(GroupID) ON DELETE CASCADE)");
mysqli_query($con, "CREATE TABLE IF NOT EXISTS community_messages (MessageID BIGINT AUTO_INCREMENT PRIMARY KEY, GroupID BIGINT NOT NULL, FlatID BIGINT NOT NULL, Message TEXT NOT NULL, CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (GroupID) REFERENCES community_groups(GroupID) ON DELETE CASCADE)");

// Handle create community
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_community'])) {
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    if ($name !== '') {
        $stmt = mysqli_prepare($con, "INSERT INTO communities (Name, Description) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, 'ss', $name, $desc);
        mysqli_stmt_execute($stmt);
    }
}

// Handle create group
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_group'])) {
    $cid = intval($_POST['community_id'] ?? 0);
    $gname = trim($_POST['group_name'] ?? '');
    $gdesc = trim($_POST['group_description'] ?? '');
    if ($cid && $gname !== '') {
        $stmt = mysqli_prepare($con, "INSERT INTO community_groups (CommunityID, Name, Description) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'iss', $cid, $gname, $gdesc);
        mysqli_stmt_execute($stmt);
    }
}

// Handle delete group
if (isset($_GET['delete_group'])) {
    $gid = intval($_GET['delete_group']);
    mysqli_query($con, "DELETE FROM community_groups WHERE GroupID=" . $gid);
}

// Handle delete community
if (isset($_GET['delete_community'])) {
    $cid = intval($_GET['delete_community']);
    mysqli_query($con, "DELETE FROM communities WHERE CommunityID=" . $cid);
}

// Handle remove member
if (isset($_GET['remove_member'])) {
    $mid = intval($_GET['remove_member']);
    mysqli_query($con, "DELETE FROM community_members WHERE MemberID=" . $mid);
}

// Load data
$communities = mysqli_query($con, "SELECT * FROM communities ORDER BY CreatedAt DESC");
?>

<div class="container-fluid">
    <h4 class="font-weight-bold text-primary mb-4">Community Management</h4>

    <div class="card mb-4">
        <div class="card-body">
            <h5 class="font-weight-bold">Create Community</h5>
            <form method="post">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" class="form-control" name="name" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea class="form-control" name="description"></textarea>
                </div>
                <button class="btn btn-primary" name="create_community">Create</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="font-weight-bold">Communities & Groups</h5>
            <?php while ($c = mysqli_fetch_assoc($communities)) { 
                $grpCountRes = mysqli_query($con, "SELECT COUNT(*) AS cnt FROM community_groups WHERE CommunityID=".$c['CommunityID']);
                $grpCount = mysqli_fetch_assoc($grpCountRes)['cnt'] ?? 0;
                $memCountRes = mysqli_query($con, "SELECT COUNT(*) AS cnt FROM community_members m JOIN community_groups g ON m.GroupID=g.GroupID WHERE g.CommunityID=".$c['CommunityID']);
                $memCount = mysqli_fetch_assoc($memCountRes)['cnt'] ?? 0;
            ?>
                <div class="border rounded p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <strong><?php echo htmlspecialchars($c['Name']); ?></strong>
                            <div class="text-muted small"><?php echo htmlspecialchars($c['Description']); ?></div>
                        </div>
                        <div>
                            <span class="badge badge-primary mr-2"><?php echo intval($grpCount); ?> groups</span>
                            <span class="badge badge-info mr-3"><?php echo intval($memCount); ?> members</span>
                            <a class="btn btn-sm btn-outline-danger" href="?delete_community=<?php echo $c['CommunityID']; ?>" onclick="return confirm('Delete this community and all its groups?');">Delete Community</a>
                        </div>
                    </div>
                    <hr>
                    <?php 
                        $groups = mysqli_query($con, "SELECT * FROM community_groups WHERE CommunityID=".$c['CommunityID']." ORDER BY CreatedAt DESC");
                    ?>
                    <h6>Groups</h6>
                    <ul>
                        <?php while ($g = mysqli_fetch_assoc($groups)) { ?>
                            <li>
                                <?php echo htmlspecialchars($g['Name']); ?>
                                <span class="text-muted"> - <?php echo htmlspecialchars($g['Description']); ?></span>
                                <a class="btn btn-sm btn-outline-danger ml-2" href="?delete_group=<?php echo $g['GroupID']; ?>" onclick="return confirm('Delete this group?');">Delete</a>
                                <?php 
                                    // List members
                                    $members = mysqli_query($con, "SELECT m.MemberID, m.FlatID FROM community_members m WHERE m.GroupID=".$g['GroupID']);
                                ?>
                                <div class="mt-2">
                                    <strong>Members:</strong>
                                    <ul class="mb-1">
                                        <?php while ($m = mysqli_fetch_assoc($members)) { ?>
                                            <li>
                                                FlatID: <?php echo intval($m['FlatID']); ?>
                                                <a class="btn btn-xs btn-outline-danger ml-2" href="?remove_member=<?php echo intval($m['MemberID']); ?>">Remove</a>
                                            </li>
                                        <?php } ?>
                                    </ul>
                                </div>
                            </li>
                        <?php } ?>
                    </ul>
                    <form method="post" class="mt-2">
                        <input type="hidden" name="community_id" value="<?php echo $c['CommunityID']; ?>">
                        <div class="form-row">
                            <div class="col-md-4">
                                <input type="text" class="form-control" name="group_name" placeholder="Group name" required>
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="group_description" placeholder="Description">
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-success btn-block" name="create_group">Add Group</button>
                            </div>
                        </div>
                    </form>
                </div>
            <?php } ?>
        </div>
    </div>
</div>

<?php
include './includes/shared/footer.php';
include './includes/shared/scripts.php';
?>