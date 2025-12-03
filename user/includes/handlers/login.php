<?php

// Static login: BlockNumber + FlatNumber only, then redirect to dashboard
if (isset($_POST["flatno"]) && isset($_POST['blockno'])) {
    $flatno = trim($_POST["flatno"]);
    $blockno = strtoupper(trim($_POST['blockno']));

    $db = mysqli_connect('localhost', 'root', '', 'sms') or
        die('Error connecting to MySQL server.');

    // Validate existence directly in allotments (table contains BlockNumber & FlatNumber)
    $sql = "SELECT FlatID, FlatNumber, BlockNumber FROM allotments WHERE FlatNumber = ? AND BlockNumber = ? LIMIT 1";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, 'ss', $flatno, $blockno);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        // Set default role and required session vars
        $_SESSION['login_role'] = 'owner';
        $_SESSION['flatno'] = $row['FlatNumber'];
        $_SESSION['blockno'] = $row['BlockNumber'];
        $_SESSION['flatid'] = $row['FlatID'];

        // Redirect using project base path to avoid 404 on localhost
        header('Location: /Society-Management-System-main/user/index.php');
        exit;
    } else {
        echo "<script>alert('Flat number and block number not found.');</script>";
    }

    mysqli_close($db);
}