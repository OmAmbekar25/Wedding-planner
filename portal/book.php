<?php
require_once __DIR__ . '/include/bootstrap.php';
portal_require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: venues.php'); exit;
}

$venue_id     = (int)($_POST['venue_id'] ?? 0);
$wedding_date = trim($_POST['wedding_date'] ?? '');
$note         = trim($_POST['note'] ?? '');

if (!$venue_id || !$wedding_date || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $wedding_date)) {
    portal_flash('Please pick a valid venue and date.', 'error');
    header('Location: venue.php?id=' . $venue_id); exit;
}

$venue = Venue::find_by_id($venue_id);
if (!$venue) {
    portal_flash('That venue could not be found.', 'error');
    header('Location: venues.php'); exit;
}

$uid    = portal_user_id();
$detail = Account_Details::find_by_user_id($uid);
$email  = $_SESSION['portal_email'] ?? '';

// Guard against double-booking at submission time
$stmt = app_pdo()->prepare(
    "SELECT COUNT(*) FROM tblweddingbook
     WHERE venue_id = :v AND wedding_date = :d
       AND booking_status IN ('pending','approved','completed')"
);
$stmt->execute([':v' => $venue_id, ':d' => $wedding_date]);
if ((int)$stmt->fetchColumn() > 0) {
    portal_flash('Sorry, that date was just taken. Please pick another.', 'error');
    header('Location: venue.php?id=' . $venue_id); exit;
}

// Insert booking request
try {
    $stmt = app_pdo()->prepare(
        "INSERT INTO tblweddingbook
           (user_id, bride, groom, wedding_type, user_email, wedding_date, organizer_id, venue_id, booking_status, request_note)
         VALUES
           (:uid, :bride, :groom, 0, :email, :wd, 0, :vid, 'pending', :note)"
    );
    $stmt->execute([
        ':uid'   => $uid,
        ':bride' => $detail->firstname ?? '',
        ':groom' => $detail->lastname  ?? '',
        ':email' => $email,
        ':wd'    => $wedding_date,
        ':vid'   => $venue_id,
        ':note'  => $note,
    ]);
    portal_flash('Your booking request has been sent! Our planner will reach out within 24 hours.', 'success');
} catch (Throwable $e) {
    portal_flash('Something went wrong submitting your request: ' . $e->getMessage(), 'error');
    header('Location: venue.php?id=' . $venue_id); exit;
}

header('Location: my_bookings.php');
exit;
