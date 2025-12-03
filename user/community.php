<?php
include './includes/shared/header.php';
include './includes/shared/sidebar.php';
include './includes/shared/topbar.php';

// Ensure tables exist (dev bootstrap)
mysqli_query($con, "CREATE TABLE IF NOT EXISTS communities (CommunityID BIGINT AUTO_INCREMENT PRIMARY KEY, Name VARCHAR(200) NOT NULL, Description TEXT, CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
mysqli_query($con, "CREATE TABLE IF NOT EXISTS community_groups (GroupID BIGINT AUTO_INCREMENT PRIMARY KEY, CommunityID BIGINT NOT NULL, Name VARCHAR(200) NOT NULL, Description TEXT, CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (CommunityID) REFERENCES communities(CommunityID) ON DELETE CASCADE)");
mysqli_query($con, "CREATE TABLE IF NOT EXISTS community_members (MemberID BIGINT AUTO_INCREMENT PRIMARY KEY, GroupID BIGINT NOT NULL, FlatID BIGINT NOT NULL, JoinedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (GroupID) REFERENCES community_groups(GroupID) ON DELETE CASCADE)");
mysqli_query($con, "CREATE TABLE IF NOT EXISTS community_messages (MessageID BIGINT AUTO_INCREMENT PRIMARY KEY, GroupID BIGINT NOT NULL, FlatID BIGINT NOT NULL, Message TEXT NOT NULL, CreatedAt TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (GroupID) REFERENCES community_groups(GroupID) ON DELETE CASCADE)");

$flatid = $_SESSION['flatid'] ?? null;
$selectedGroupId = isset($_GET['group']) ? intval($_GET['group']) : 0;

// Join group
if (isset($_GET['join']) && $flatid) {
    $gid = intval($_GET['join']);
    // Prevent duplicates
    $exists = mysqli_query($con, "SELECT 1 FROM community_members WHERE GroupID=".$gid." AND FlatID=".intval($flatid)." LIMIT 1");
    if (!$exists || mysqli_num_rows($exists) === 0) {
        $stmt = mysqli_prepare($con, "INSERT INTO community_members (GroupID, FlatID) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, 'ii', $gid, $flatid);
        mysqli_stmt_execute($stmt);
    }
}

// Leave group
if (isset($_GET['leave']) && $flatid) {
    $gid = intval($_GET['leave']);
    $del = mysqli_prepare($con, "DELETE FROM community_members WHERE GroupID=? AND FlatID=?");
    mysqli_stmt_bind_param($del, 'ii', $gid, $flatid);
    mysqli_stmt_execute($del);
}

// Post message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post_message']) && $flatid) {
    $gid = intval($_POST['post_group_id'] ?? 0);
    $text = trim($_POST['message'] ?? '');
    if ($gid && $text !== '') {
        $stmt = mysqli_prepare($con, "INSERT INTO community_messages (GroupID, FlatID, Message) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'iis', $gid, intval($flatid), $text);
        mysqli_stmt_execute($stmt);
    }
}

// Load communities & groups
$communities = mysqli_query($con, "SELECT * FROM communities ORDER BY CreatedAt DESC");

// Build a flattened group list with community names for sidebar
$groupList = mysqli_query($con, "SELECT g.GroupID, g.Name AS GroupName, g.Description, c.Name AS CommunityName,
    (SELECT COUNT(*) FROM community_members m WHERE m.GroupID=g.GroupID) AS MemberCount
    FROM community_groups g JOIN communities c ON g.CommunityID=c.CommunityID ORDER BY c.Name, g.Name");

// Default selected group if none provided
if ($selectedGroupId === 0 && $groupList && mysqli_num_rows($groupList) > 0) {
    $first = mysqli_fetch_assoc($groupList);
    $selectedGroupId = intval($first['GroupID']);
    // Reset pointer to reuse later
    mysqli_data_seek($groupList, 0);
}
?>

<style>
.community-layout { min-height: 70vh; }
.group-list { max-height: 70vh; overflow-y: auto; }
.chat-box { max-height: 60vh; min-height: 60vh; overflow-y: auto; background: #f8f9fc; border: 1px solid #e3e6f0; }
.chat-message { background: #fff; border-radius: 8px; padding: 8px 12px; margin-bottom: 10px; border: 1px solid #e3e6f0; }
.chat-meta { font-size: 0.8rem; color: #6c757d; }
</style>

<div class="container-fluid community-layout">
    <h4 class="font-weight-bold text-primary mb-4">Community</h4>
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="font-weight-bold mb-3">Groups</h6>
                    <div class="list-group group-list">
                        <?php if ($groupList && mysqli_num_rows($groupList) > 0) { while ($gl = mysqli_fetch_assoc($groupList)) { ?>
                            <a class="list-group-item list-group-item-action <?php echo ($selectedGroupId == intval($gl['GroupID'])) ? 'active' : ''; ?>"
                               href="?group=<?php echo intval($gl['GroupID']); ?>">
                                <div class="d-flex w-100 justify-content-between">
                                    <strong><?php echo htmlspecialchars($gl['GroupName']); ?></strong>
                                    <span class="badge badge-light"><?php echo intval($gl['MemberCount']); ?></span>
                                </div>
                                <div class="small text-muted"><?php echo htmlspecialchars($gl['CommunityName']); ?></div>
                            </a>
                        <?php } } else { ?>
                            <div class="text-muted small">No groups yet.</div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <?php if ($selectedGroupId) { 
                        $gInfoRes = mysqli_query($con, "SELECT g.Name, g.Description, c.Name AS CommunityName FROM community_groups g JOIN communities c ON g.CommunityID=c.CommunityID WHERE g.GroupID=".$selectedGroupId." LIMIT 1");
                        $gInfo = $gInfoRes ? mysqli_fetch_assoc($gInfoRes) : null;
                        $isMemberRes = $flatid ? mysqli_query($con, "SELECT 1 FROM community_members WHERE GroupID=".$selectedGroupId." AND FlatID=".intval($flatid)." LIMIT 1") : false;
                        $isMember = ($isMemberRes && mysqli_num_rows($isMemberRes) > 0);
                        $msgRes = mysqli_query($con, "SELECT Message, CreatedAt, FlatID FROM community_messages WHERE GroupID=".$selectedGroupId." ORDER BY CreatedAt ASC LIMIT 100");
                        $memberCountRes = mysqli_query($con, "SELECT COUNT(*) AS cnt FROM community_members WHERE GroupID=".$selectedGroupId);
                        $memberCount = $memberCountRes ? (mysqli_fetch_assoc($memberCountRes)['cnt'] ?? 0) : 0;
                    ?>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <h5 class="mb-0"><?php echo htmlspecialchars($gInfo['Name'] ?? 'Group'); ?></h5>
                                <div class="small text-muted"><?php echo htmlspecialchars($gInfo['CommunityName'] ?? ''); ?> • <?php echo htmlspecialchars($gInfo['Description'] ?? ''); ?></div>
                            </div>
                            <div>
                                <?php if ($flatid) { ?>
                                    <?php if ($isMember) { ?>
                                        <a class="btn btn-sm btn-outline-secondary" href="?group=<?php echo $selectedGroupId; ?>&leave=<?php echo $selectedGroupId; ?>">Leave</a>
                                    <?php } else { ?>
                                        <a class="btn btn-sm btn-primary" href="?group=<?php echo $selectedGroupId; ?>&join=<?php echo $selectedGroupId; ?>">Join</a>
                                    <?php } ?>
                                <?php } ?>
                                <span class="badge badge-info ml-2"><?php echo intval($memberCount); ?> members</span>
                            </div>
                        </div>
                        <div id="chatBox" class="chat-box p-3 mb-3">
                            <?php if ($msgRes && mysqli_num_rows($msgRes) > 0) { while ($msg = mysqli_fetch_assoc($msgRes)) { ?>
                                <div class="chat-message">
                                    <div class="chat-meta">Flat <?php echo intval($msg['FlatID']); ?> • <?php echo htmlspecialchars($msg['CreatedAt']); ?></div>
                                    <div><?php echo nl2br(htmlspecialchars($msg['Message'])); ?></div>
                                </div>
                            <?php } } else { ?>
                                <div class="text-muted small">No messages yet. Say hello!</div>
                            <?php } ?>
                        </div>
                        <div class="d-flex">
                            <form method="post" class="w-100 d-flex">
                                <input type="hidden" name="post_group_id" value="<?php echo $selectedGroupId; ?>">
                                <textarea class="form-control mr-2" name="message" rows="2" placeholder="Write a message..." <?php echo $isMember ? 'required' : 'disabled'; ?>></textarea>
                                <button class="btn btn-success" name="post_message" <?php echo $isMember ? '' : 'disabled'; ?>>Send</button>
                            </form>
                        </div>
                    <?php } else { ?>
                        <div class="text-muted">Select a group to start chatting.</div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-scroll chat to bottom on load
const chat = document.getElementById('chatBox');
if (chat) { chat.scrollTop = chat.scrollHeight; }
</script>

<?php
include './includes/shared/footer.php';
include './includes/shared/scripts.php';
?>