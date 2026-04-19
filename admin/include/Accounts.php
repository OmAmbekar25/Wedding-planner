<?php

class Accounts extends DB_Object
{
    protected static $db_table = "tblaccounts";
    protected static $db_table_fields = array(
        'user_id',
        'user_email',
        'user_password',
        'access_level'
    );

    public $user_id;
    public $user_email;
    public $user_password;
    public $access_level;

    public static function login_user($email, $password)
    {
        $rows = self::_query(
            "SELECT * FROM " . self::$db_table . " WHERE user_email = :e AND user_password = :p",
            [':e' => $email, ':p' => md5($password)]
        );
        return !empty($rows) ? array_shift($rows) : false;
    }

    public static function email_exists($email) {
        $c = (int) self::_scalar(
            "SELECT COUNT(user_id) FROM " . self::$db_table . " WHERE user_email = :e",
            [':e' => $email]
        );
        return $c >= 1;
    }

}

?>


