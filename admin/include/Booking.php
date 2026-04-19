<?php

class Booking extends DB_Object
{
    protected static $db_table = "tblweddingbook";
    protected static $db_table_fields = array(
        'booking_id',
        'user_id',
        'bride',
        'groom',
        'wedding_type',
        'user_email',
        'wedding_date',
        'organizer_id'
    );

    public $booking_id;
    public $user_id;
    public $bride;
    public $groom;
    public $wedding_date;
    public $firstname;
    public $lastname;
    public $user_email;
    public $wedding_type;
    public $phone;
    public $organizer_id;

    public function check_wedding_date($date) {
        $c = (int) self::_scalar(
            "SELECT COUNT(*) FROM " . self::$db_table . " WHERE wedding_date = :d",
            [':d' => $date]
        );
        return $c === 1;
    }

    public static function getBooking() {
        return self::_query(
            "SELECT * FROM tblaccounts_detail
             INNER JOIN tblweddingbook ON tblweddingbook.user_id = tblaccounts_detail.user_id
             WHERE tblaccounts_detail.status = :s
             ORDER BY booking_id ASC",
            [':s' => 'pending']
        );
    }

    public static function ConfirmedBooking() {
        return self::_query(
            "SELECT * FROM tblaccounts_detail
             INNER JOIN tblweddingbook ON tblweddingbook.user_id = tblaccounts_detail.user_id
             WHERE tblaccounts_detail.status = :s
             ORDER BY booking_id ASC",
            [':s' => 'confirm']
        );
    }

    public static function count_booking() {
        return (int) self::_scalar("SELECT COUNT(booking_id) FROM " . self::$db_table);
    }

}

?>


