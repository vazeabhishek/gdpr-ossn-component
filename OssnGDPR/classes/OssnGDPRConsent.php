<?php
/**
 * OssnGDPRConsent
 *
 * Handles all database interactions for the GDPR component:
 *  - Consent logging
 *  - Plugin settings CRUD
 *  - User data export
 *  - User data deletion
 *
 * Uses OSSN's OssnDatabase API:
 *  insert(['into'=>table, 'names'=>[], 'values'=>[]])
 *  update(['table'=>t, 'names'=>[], 'values'=>[], 'wheres'=>[]])
 *  select(['from'=>t, 'wheres'=>[], 'limit'=>n])  → fetch() / fetch(true)
 *  statement($sql) + execute([$val,...]) + fetch() for raw queries
 */
class OssnGDPRConsent extends OssnDatabase {

    // ── Consent Logging ───────────────────────────────────────────────────────

    /**
     * Record a consent decision.
     *
     * @param  string      $choice     'accepted' | 'rejected' | 'custom'
     * @param  array|null  $categories Selected category keys for 'custom' choice
     * @return bool
     */
    public static function logConsent($choice, $categories = null) {
        $user_id    = ossn_isLoggedin() ? ossn_loggedin_user()->guid : null;
        $ip_address = self::getClientIP();
        $user_agent = isset($_SERVER['HTTP_USER_AGENT'])
            ? substr($_SERVER['HTTP_USER_AGENT'], 0, 512)
            : '';

        $cats_json = null;
        if ($choice === 'custom' && is_array($categories)) {
            $cats_json = json_encode(array_map('addslashes', $categories));
        }

        // Use a raw statement so PDO binds NULL correctly for guest user_id.
        // OssnDatabase::insert() converts null → '' which MySQL rejects on INT columns.
        $db = new self();
        $db->statement(
            "INSERT INTO ossn_gdpr_consent_logs
                (user_id, ip_address, choice, categories, user_agent)
             VALUES (?, ?, ?, ?, ?)"
        );
        return $db->execute([$user_id, $ip_address, $choice, $cats_json, $user_agent]);
    }

    /**
     * Return the most-recent consent record for the current/given user.
     *
     * @param  int|null $user_id
     * @return object|false
     */
    public static function getUserLatestConsent($user_id = null) {
        if ($user_id === null && ossn_isLoggedin()) {
            $user_id = ossn_loggedin_user()->guid;
        }
        if (!$user_id) {
            return false;
        }
        $db = new self();
        return $db->select([
            'from'     => 'ossn_gdpr_consent_logs',
            'wheres'   => ["user_id='{$user_id}'"],
            'order_by' => 'id DESC',
            'limit'    => 1,
        ]);
    }

    // ── Settings ──────────────────────────────────────────────────────────────

    /**
     * Retrieve all settings as an associative array.
     *
     * @return array
     */
    public static function getSettings() {
        $db   = new self();
        $rows = $db->select(['from' => 'ossn_gdpr_settings'], true);
        $out  = [];
        if ($rows) {
            foreach ($rows as $r) {
                $out[$r->setting_key] = $r->setting_val;
            }
        }
        return $out;
    }

    /**
     * Get a single setting value.
     *
     * @param  string $key
     * @param  mixed  $default
     * @return mixed
     */
    public static function getSetting($key, $default = null) {
        $key = addslashes($key);
        $db  = new self();
        $row = $db->select([
            'from'   => 'ossn_gdpr_settings',
            'wheres' => ["setting_key='{$key}'"],
            'limit'  => 1,
        ]);
        return ($row && isset($row->setting_val)) ? $row->setting_val : $default;
    }

    /**
     * Upsert a setting.
     *
     * @param  string $key
     * @param  mixed  $value
     * @return bool
     */
    public static function saveSetting($key, $value) {
        $key    = addslashes($key);
        $db     = new self();
        $exists = $db->select([
            'from'   => 'ossn_gdpr_settings',
            'wheres' => ["setting_key='{$key}'"],
            'limit'  => 1,
        ]);
        if ($exists) {
            return $db->update([
                'table'  => 'ossn_gdpr_settings',
                'names'  => ['setting_val'],
                'values' => [$value],
                'wheres' => ["setting_key='{$key}'"],
            ]);
        }
        return $db->insert([
            'into'   => 'ossn_gdpr_settings',
            'names'  => ['setting_key', 'setting_val'],
            'values' => [$key, $value],
        ]);
    }

    /**
     * Save multiple settings at once.
     *
     * @param  array $settings  associative array key => value
     * @return bool
     */
    public static function saveSettings(array $settings) {
        foreach ($settings as $key => $value) {
            if (!self::saveSetting(addslashes($key), $value)) {
                return false;
            }
        }
        return true;
    }

    // ── User Data Export ──────────────────────────────────────────────────────

    /**
     * Compile all personal data for a user into an array.
     *
     * @param  int $user_id
     * @return array
     */
    public static function exportUserData($user_id) {
        $user_id = (int) $user_id;
        $db      = new self();

        $user = ossn_user_by_guid($user_id);

        $data = [
            'profile' => [
                'guid'       => $user->guid ?? null,
                'username'   => $user->username ?? null,
                'fullname'   => ($user->first_name ?? '') . ' ' . ($user->last_name ?? ''),
                'email'      => $user->email ?? null,
                'created_at' => $user->time_created ?? null,
            ],
            'consent_logs' => [],
            'wall_posts'   => [],
        ];

        // Consent logs via raw statement (needs JOIN-like filtering)
        $db->statement("SELECT choice, categories, created_at, ip_address
                         FROM ossn_gdpr_consent_logs
                         WHERE user_id = ?
                         ORDER BY created_at DESC");
        if ($db->execute([$user_id])) {
            $logs = $db->fetch(true);
            if ($logs) {
                $data['consent_logs'] = $logs;
            }
        }

        // Wall posts
        if (class_exists('OssnWall')) {
            $db->statement("SELECT id, post, time_created
                             FROM ossn_wall
                             WHERE owner_guid = ?
                             ORDER BY time_created DESC");
            if ($db->execute([$user_id])) {
                $wall = $db->fetch(true);
                if ($wall) {
                    $data['wall_posts'] = $wall;
                }
            }
        }

        return $data;
    }

    // ── User Data Deletion (Right to be Forgotten) ────────────────────────────

    /**
     * Anonymise / delete all personal data for a user then deactivate the account.
     *
     * @param  int $user_id
     * @return bool
     */
    public static function deleteUserData($user_id) {
        $user_id = (int) $user_id;
        $db      = new self();

        // Anonymise consent logs – keep for audit but remove PII
        $db->update([
            'table'  => 'ossn_gdpr_consent_logs',
            'names'  => ['user_id', 'ip_address', 'user_agent'],
            'values' => [null, '0.0.0.0', null],
            'wheres' => ["user_id='{$user_id}'"],
        ]);

        // Delegate full account removal to OSSN core
        if (function_exists('ossn_delete_user')) {
            return ossn_delete_user($user_id);
        }

        // Fallback: disable the account
        $db->update([
            'table'  => 'ossn_users',
            'names'  => ['active'],
            'values' => [0],
            'wheres' => ["guid='{$user_id}'"],
        ]);
        return true;
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    /**
     * Best-effort client IP, respecting common proxy headers.
     *
     * @return string
     */
    private static function getClientIP() {
        $headers = [
            'HTTP_CF_CONNECTING_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_REAL_IP',
            'REMOTE_ADDR',
        ];
        foreach ($headers as $h) {
            if (!empty($_SERVER[$h])) {
                $ip = trim(explode(',', $_SERVER[$h])[0]);
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }
        return '0.0.0.0';
    }
}
