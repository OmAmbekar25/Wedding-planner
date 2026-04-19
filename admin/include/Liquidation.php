<?php

class Liquidation extends DB_Object
{
    protected static $db_table = "tbl_liquidation";
    protected static $db_table_fields = array(
        'id',
        'event_id',
        'booking_id',
        'user_id',
        'payment',
        'cash',
        'credit',
        'date_modified',
        'date_issue'
    );

    public $id;
    public $event_id;
    public $booking_id;
    public $user_id;
    public $payment;
    public $cash;
    public $credit;
    public $date_issue;
    public $date_modified;
    public $title;

    public static function find_by_liquadate_all($id) {
        return self::_query(
            "SELECT * FROM " . static::$db_table . " WHERE booking_id = :id ORDER BY booking_id DESC",
            [':id' => (int)$id]
        );
    }
    public static function getTotalAmount($id) {
        return self::_scalar(
            "SELECT SUM(payment) FROM " . static::$db_table . " WHERE booking_id = :id",
            [':id' => (int)$id]
        );
    }
    public static function getTotalAmountCash($id) {
        return self::_scalar(
            "SELECT SUM(cash) FROM " . static::$db_table . " WHERE booking_id = :id",
            [':id' => (int)$id]
        );
    }
    public static function getTotalAmountCredit($id) {
        return self::_scalar(
            "SELECT SUM(credit) FROM " . static::$db_table . " WHERE booking_id = :id",
            [':id' => (int)$id]
        );
    }
}

?>


