<?php
require_once __DIR__ . '/pdo.php';

/**
 * DB_Object — base "ActiveRecord" for the admin app.
 *
 * Rewritten 2026-04: all internal SQL now uses PDO prepared statements
 * (named params for WHERE clauses, positional for column lists).
 * Public method signatures unchanged — subclasses and 60+ admin pages
 * keep working without modification. The legacy mysqli-style
 * find_by_query(string $sql) entry point is preserved for callers that
 * hand-build SQL, but new code should use parameterized methods.
 */
class DB_Object
{
    // ----- Generic finders (parameterized) -----

    public static function find_all() {
        return static::_find_where('', [], 'id DESC');
    }

    public static function find_booking_all() {
        return static::_find_where('', [], 'booking_id DESC');
    }

    public static function find_by_event_all($id) {
        return static::_find_where('booking_id = :id', [':id' => (int)$id], 'id DESC');
    }

    public static function find_by_id($id) {
        $rows = static::_find_where('id = :id', [':id' => (int)$id], 'id DESC', 1);
        return !empty($rows) ? array_shift($rows) : false;
    }

    public static function find_by_feature_all($id) {
        return static::_find_where('category_id = :id', [':id' => (int)$id], 'category_id DESC', 10);
    }

    public static function find_by_feature_all_a($id) {
        return static::_find_where('category_id = :id', [':id' => (int)$id], 'category_id DESC');
    }

    public static function find_by_feature_no_limit($id) {
        return static::_find_where('category_id = :id', [':id' => (int)$id], 'category_id DESC');
    }

    public static function find_by_feature_id($id) {
        $rows = static::_find_where('feature_id = :id', [':id' => (int)$id]);
        return !empty($rows) ? array_shift($rows) : false;
    }

    public static function find_by_user_id($id) {
        $rows = static::_find_where('user_id = :id', [':id' => (int)$id], 'user_id DESC', 1);
        return !empty($rows) ? array_shift($rows) : false;
    }

    public static function find_by_booking_id($id) {
        $rows = static::_find_where('booking_id = :id', [':id' => (int)$id], 'booking_id DESC', 1);
        return !empty($rows) ? array_shift($rows) : false;
    }

    public static function find_by_customer_id($id) {
        $rows = static::_find_where('customer_id = :id', [':id' => (int)$id], null, 1);
        return !empty($rows) ? array_shift($rows) : false;
    }

    // Legacy escape hatch: callers pass a raw SQL string.
    // Still goes through mysqli ($db) so subclass methods that rely on it
    // (escape_string + interpolation) keep working unchanged.
    public static function find_by_query($sql) {
        global $db;
        $result_set = $db->query($sql);
        $the_object_array = array();
        if ($result_set) {
            while ($row = mysqli_fetch_array($result_set)) {
                $the_object_array[] = static::instantiation($row);
            }
        }
        return $the_object_array;
    }

    // Parameterized internal finder used by all the static helpers above.
    protected static function _find_where($where, array $params = [], $orderBy = null, $limit = null) {
        $sql = "SELECT * FROM " . static::$db_table;
        if ($where !== '') { $sql .= " WHERE " . $where; }
        if ($orderBy)      { $sql .= " ORDER BY " . $orderBy; }
        if ($limit !== null) { $sql .= " LIMIT " . (int)$limit; }

        $stmt = app_pdo()->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $out = [];
        foreach ($rows as $row) { $out[] = static::instantiation($row); }
        return $out;
    }

    // ----- Instantiation / property helpers -----

    public static function instantiation($the_record) {
        $calling_class = get_called_class();
        $the_object = new $calling_class;
        foreach ($the_record as $the_attribute => $value) {
            if ($the_object->has_the_attribute($the_attribute)) {
                $the_object->$the_attribute = $value;
            }
        }
        return $the_object;
    }

    private function has_the_attribute($the_attribute) {
        return array_key_exists($the_attribute, get_object_vars($this));
    }

    protected function properties() {
        $properties = array();
        foreach (static::$db_table_fields as $db_field) {
            if (property_exists($this, $db_field)) {
                $properties[$db_field] = $this->$db_field;
            }
        }
        return $properties;
    }

    // Kept for back-compat (some subclasses call it). Now a no-op passthrough
    // because prepared-statement writes don't need pre-escaping.
    protected function clean_properties() {
        return $this->properties();
    }

    // ----- save() family -----

    public function save() {
        return isset($this->id) ? $this->update() : $this->create();
    }

    public function save_booking() {
        return isset($this->booking_id) ? $this->update_booking() : $this->create();
    }

    public function save_user() {
        return isset($this->user_id) ? $this->update_user() : $this->create();
    }

    public function save_account() {
        return isset($this->user_id) ? $this->update_user_account() : $this->create();
    }

    // ----- Writes (all parameterized) -----

    public function create() {
        $props = $this->properties();
        // Strip auto-inc 'id' when it's unset/null so MySQL assigns it.
        if (array_key_exists('id', $props) && ($props['id'] === null || $props['id'] === '')) {
            unset($props['id']);
        }
        $cols = array_keys($props);
        $placeholders = array_map(fn($c) => ":$c", $cols);
        $sql = "INSERT INTO " . static::$db_table . " (" . implode(',', $cols) . ") "
             . "VALUES (" . implode(',', $placeholders) . ")";
        $pdo = app_pdo();
        $stmt = $pdo->prepare($sql);
        $bind = [];
        foreach ($props as $k => $v) { $bind[":$k"] = $v; }
        $ok = $stmt->execute($bind);
        if ($ok) {
            $newId = $pdo->lastInsertId();
            if (property_exists($this, 'id') && !$this->id) { $this->id = $newId; }
            return true;
        }
        return false;
    }

    public function update()              { return $this->_update_by('id',         $this->id ?? null); }
    public function update_booking()      { return $this->_update_by('booking_id', $this->booking_id ?? null); }
    public function update_user()         { return $this->_update_by('user_id',    $this->user_id ?? null); }
    public function update_user_account() { return $this->_update_by('user_id',    $this->user_id ?? null); }
    public function update_feature($id)   { return $this->_update_by('feature_id', $id); }

    protected function _update_by($keyCol, $keyVal) {
        $props = $this->properties();
        $sets = [];
        foreach (array_keys($props) as $col) { $sets[] = "$col = :$col"; }
        $sql = "UPDATE " . static::$db_table . " SET " . implode(', ', $sets)
             . " WHERE $keyCol = :__key";
        $stmt = app_pdo()->prepare($sql);
        $bind = [];
        foreach ($props as $k => $v) { $bind[":$k"] = $v; }
        $bind[':__key'] = $keyVal;
        return $stmt->execute($bind);
    }

    public function delete() {
        $stmt = app_pdo()->prepare("DELETE FROM " . static::$db_table . " WHERE id = :id LIMIT 1");
        return $stmt->execute([':id' => $this->id]);
    }

    public function delete_feature($id) {
        $stmt = app_pdo()->prepare("DELETE FROM " . static::$db_table . " WHERE feature_id = :id LIMIT 1");
        return $stmt->execute([':id' => $id]);
    }

    public static function count_all() {
        $stmt = app_pdo()->query("SELECT COUNT(*) FROM " . static::$db_table);
        return (int)$stmt->fetchColumn();
    }

    // Helpers for subclasses: run a raw parameterized SQL.
    protected static function _query($sql, array $params = []) {
        $stmt = app_pdo()->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $out = [];
        foreach ($rows as $row) { $out[] = static::instantiation($row); }
        return $out;
    }

    protected static function _scalar($sql, array $params = []) {
        $stmt = app_pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    }
}
