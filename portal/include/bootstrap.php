<?php
// Customer portal bootstrap — mirrors admin/include/init.php surface but is
// self-contained for the /portal directory. Reuses the same DB and models.
session_start();
ob_start();
date_default_timezone_set('Asia/Kolkata');

define('PORTAL_ROOT', dirname(__DIR__));
define('APP_ROOT', dirname(PORTAL_ROOT));

// Reuse admin model classes (they contain the business logic)
require_once APP_ROOT . '/admin/include/Helper.php';
require_once APP_ROOT . '/admin/include/config.php';
require_once APP_ROOT . '/admin/include/database.php';
require_once APP_ROOT . '/admin/include/pdo.php';
require_once APP_ROOT . '/admin/include/db_object.php';
require_once APP_ROOT . '/admin/include/Accounts.php';
require_once APP_ROOT . '/admin/include/Account_Details.php';
require_once APP_ROOT . '/admin/include/Booking.php';
require_once APP_ROOT . '/admin/include/Categories.php';
require_once APP_ROOT . '/admin/include/EventWedding.php';
require_once APP_ROOT . '/admin/include/Features.php';
require_once APP_ROOT . '/admin/include/Gallery.php';

// Lightweight Venue model (new for the portal)
class Venue extends DB_Object {
    protected static $db_table = 'tblvenues';
    protected static $db_table_fields = ['id','name','tagline','description','address','capacity','price_per_day','image','amenities','status','created_at'];
    public $id, $name, $tagline, $description, $address, $capacity, $price_per_day, $image, $amenities, $status, $created_at;

    public static function active() {
        return self::_query(
            "SELECT * FROM tblvenues WHERE status = :s ORDER BY id ASC",
            [':s' => 'active']
        );
    }

    // Dates already requested/approved for this venue — for the availability calendar.
    public static function booked_dates($venue_id) {
        $stmt = app_pdo()->prepare(
            "SELECT DISTINCT wedding_date
             FROM tblweddingbook
             WHERE venue_id = :vid AND booking_status IN ('pending','approved','completed')"
        );
        $stmt->execute([':vid' => (int)$venue_id]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function amenity_list() {
        if (!$this->amenities) return [];
        return array_filter(array_map('trim', explode(',', $this->amenities)));
    }

    public function image_url() {
        return $this->image ? '../images/venues/' . $this->image : 'https://placehold.co/1200x600/e0e7ff/6366f1?text=' . urlencode($this->name);
    }

    public function price_formatted() {
        return '₹' . number_format((float)$this->price_per_day, 0);
    }
}

// Portal session helpers — a customer session is independent of the admin ($_SESSION['id'])
function portal_is_logged_in() {
    return !empty($_SESSION['portal_user_id']);
}
function portal_user_id() {
    return portal_is_logged_in() ? (int)$_SESSION['portal_user_id'] : null;
}
function portal_require_login() {
    if (!portal_is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}
function portal_login_user($account, $detail = null) {
    $_SESSION['portal_user_id'] = (int)$account->user_id;
    $_SESSION['portal_email']   = $account->user_email;
    if ($detail) {
        $_SESSION['portal_name'] = trim(($detail->firstname ?? '') . ' ' . ($detail->lastname ?? ''));
    }
}
function portal_logout() {
    unset($_SESSION['portal_user_id'], $_SESSION['portal_email'], $_SESSION['portal_name']);
}

// Flash message helpers
function portal_flash($msg, $type = 'info') {
    $_SESSION['portal_flash'] = ['msg' => $msg, 'type' => $type];
}
function portal_render_flash() {
    if (empty($_SESSION['portal_flash'])) return '';
    $f = $_SESSION['portal_flash']; unset($_SESSION['portal_flash']);
    $cls = 'alert-' . ($f['type'] === 'error' ? 'error' : ($f['type'] === 'success' ? 'success' : 'info'));
    return '<div class="alert ' . $cls . '">' . htmlspecialchars($f['msg']) . '</div>';
}
