<?php

class Guest extends DB_Object
{
    protected static $db_table = "tblguest";
    protected static $db_table_fields = array(
        'id',
        'booking_id',
        'fullname',
        'guestname',
        'address',
        'state',
        'zipcode',
        'priority',
        'out_of_town',
        'relationship',
        'tracks_and_gifts',
        'city'
    );

    public $id;
    public $booking_id;
    public $fullname;
    public $guestname;
    public $address;
    public $state;
    public $zipcode;
    public $priority;
    public $out_of_town;
    public $relationship;
    public $tracks_and_gifts;
    public $city;

    public static function getGuest($booking_id) {
        return self::_query(
            "SELECT * FROM tblguest WHERE booking_id = :id",
            [':id' => (int)$booking_id]
        );
    }

    public static function count_guest($id) {
        return (int) self::_scalar(
            "SELECT COUNT(booking_id) FROM " . static::$db_table . " WHERE booking_id = :id",
            [':id' => (int)$id]
        );
    }


}

?>


