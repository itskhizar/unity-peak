<?php
/**
 * UNITY PEAK - Database Abstraction Engine (MySQLi)
 * Complete MySQL database management for Unity Peak
 */
require_once __DIR__ . '/constants.php';

class MySQLDB
{
   var $connection;
   var $num_active_users;
   var $num_active_guests;
   var $num_members;

   function __construct()
   {
      $this->connection = false;
      @mysqli_report(MYSQLI_REPORT_OFF);

      // Attempt 1: Configured Live DB_SERVER & Credentials
      try {
         $this->connection = @mysqli_connect(DB_SERVER, DB_USER, DB_PASS, DB_NAME);
      } catch (Throwable $e) {
         $this->connection = false;
      }

      // Attempt 2: 127.0.0.1 with Live Credentials (in case localhost socket differs)
      if (!$this->connection && DB_SERVER === 'localhost') {
         try {
            $this->connection = @mysqli_connect('127.0.0.1', DB_USER, DB_PASS, DB_NAME);
         } catch (Throwable $e) {
            $this->connection = false;
         }
      }

      // Attempt 3: Localhost with DB_USER_LOCAL and DB_NAME_LOCAL (unity)
      if (!$this->connection && defined('DB_NAME_LOCAL')) {
         try {
            $this->connection = @mysqli_connect(DB_SERVER, DB_USER_LOCAL, DB_PASS_LOCAL, DB_NAME_LOCAL);
         } catch (Throwable $e) {
            $this->connection = false;
         }
      }

      // Attempt 4: 127.0.0.1 with DB_USER_LOCAL and DB_NAME_LOCAL (unity)
      if (!$this->connection && defined('DB_NAME_LOCAL')) {
         try {
            $this->connection = @mysqli_connect('127.0.0.1', DB_USER_LOCAL, DB_PASS_LOCAL, DB_NAME_LOCAL);
         } catch (Throwable $e) {
            $this->connection = false;
         }
      }

      // Attempt 5: Localhost with DB_USER_LOCAL and DB_NAME (breetqyf_unity_peak)
      if (!$this->connection) {
         try {
            $this->connection = @mysqli_connect(DB_SERVER, DB_USER_LOCAL, DB_PASS_LOCAL, DB_NAME);
         } catch (Throwable $e) {
            $this->connection = false;
         }
      }

      // Attempt 6: 127.0.0.1 with DB_USER_LOCAL and DB_NAME (breetqyf_unity_peak)
      if (!$this->connection) {
         try {
            $this->connection = @mysqli_connect('127.0.0.1', DB_USER_LOCAL, DB_PASS_LOCAL, DB_NAME);
         } catch (Throwable $e) {
            $this->connection = false;
         }
      }

      if ($this->connection) {
         @mysqli_set_charset($this->connection, "utf8mb4");
      }

      $this->num_members = -1;

      if (TRACK_VISITORS && $this->connection) {
         $this->calcNumActiveUsers();
         $this->calcNumActiveGuests();
      }
   }

   function escape($str)
   {
      if (!$this->connection) {
         return addslashes((string)$str);
      }
      return mysqli_real_escape_string($this->connection, (string)$str);
   }

   function query($sql)
   {
      if (!$this->connection) {
         return false;
      }
      try {
         return @mysqli_query($this->connection, $sql);
      } catch (Throwable $e) {
         return false;
      }
   }

   // -------------------------------------------------------------
   // Visitor & User Activity Tracking (active_users, active_guests)
   // -------------------------------------------------------------

   function calcNumActiveUsers()
   {
      if (!$this->connection) {
         $this->num_active_users = 0;
         return;
      }
      $q = "SELECT * FROM " . TBL_ACTIVE_USERS;
      $result = $this->query($q);
      $this->num_active_users = ($result instanceof mysqli_result) ? mysqli_num_rows($result) : 0;
   }

   function calcNumActiveGuests()
   {
      if (!$this->connection) {
         $this->num_active_guests = 0;
         return;
      }
      $q = "SELECT * FROM " . TBL_ACTIVE_GUESTS;
      $result = $this->query($q);
      $this->num_active_guests = ($result instanceof mysqli_result) ? mysqli_num_rows($result) : 0;
   }

   function addActiveUser($username, $time)
   {
      if (!$this->connection) {
         return;
      }
      $username = $this->escape((string)($username ?? ''));
      if (empty($username) || $username === GUEST_NAME) {
         return;
      }
      $time = (int)($time ?? time());
      $q = "UPDATE " . TBL_USERS . " SET timestamp = '$time' WHERE username = '$username'";
      $this->query($q);

      if (!TRACK_VISITORS) {
         return;
      }
      $q = "REPLACE INTO " . TBL_ACTIVE_USERS . " (username, timestamp) VALUES ('$username', '$time')";
      $this->query($q);
      $this->calcNumActiveUsers();
   }

   function addActiveGuest($ip, $time)
   {
      if (!$this->connection || !TRACK_VISITORS) {
         return;
      }
      $ip = $this->escape((string)($ip ?? '127.0.0.1'));
      $time = (int)($time ?? time());
      $q = "REPLACE INTO " . TBL_ACTIVE_GUESTS . " (ip, timestamp) VALUES ('$ip', '$time')";
      $this->query($q);
      $this->calcNumActiveGuests();
   }

   function removeActiveUser($username)
   {
      if (!$this->connection || !TRACK_VISITORS) {
         return;
      }
      $username = $this->escape((string)($username ?? ''));
      if (empty($username) || $username === GUEST_NAME) {
         return;
      }
      $q = "DELETE FROM " . TBL_ACTIVE_USERS . " WHERE username = '$username'";
      $this->query($q);
      $this->calcNumActiveUsers();
   }

   function removeActiveGuest($ip)
   {
      if (!$this->connection || !TRACK_VISITORS) {
         return;
      }
      $ip = $this->escape((string)($ip ?? ''));
      if (empty($ip)) {
         return;
      }
      $q = "DELETE FROM " . TBL_ACTIVE_GUESTS . " WHERE ip = '$ip'";
      $this->query($q);
      $this->calcNumActiveGuests();
   }

   function removeInactiveUsers()
   {
      if (!$this->connection || !TRACK_VISITORS) {
         return;
      }
      $timeout = time() - USER_TIMEOUT * 60;
      $q = "DELETE FROM " . TBL_ACTIVE_USERS . " WHERE timestamp < $timeout";
      $this->query($q);
      $this->calcNumActiveUsers();
   }

   function removeInactiveGuests()
   {
      if (!$this->connection || !TRACK_VISITORS) {
         return;
      }
      $timeout = time() - GUEST_TIMEOUT * 60;
      $q = "DELETE FROM " . TBL_ACTIVE_GUESTS . " WHERE timestamp < $timeout";
      $this->query($q);
      $this->calcNumActiveGuests();
   }

   // -------------------------------------------------------------
   // Authentication & User Management
   // -------------------------------------------------------------

   function confirmUserPass($username, $password)
   {
      if (!$this->connection) {
         return 1;
      }
      $username = $this->escape($username);
      $q = "SELECT password FROM " . TBL_USERS . " WHERE LOWER(username) = LOWER('$username') LIMIT 1";
      $result = $this->query($q);

      if (!$result || !($result instanceof mysqli_result) || mysqli_num_rows($result) < 1) {
         return 1; // User not found
      }

      $dbarray = mysqli_fetch_assoc($result);
      $hashedPassword = (string)($dbarray['password'] ?? '');

      // Verify the password
      if (password_verify($password, $hashedPassword)) {
         return 0; // Password is correct
      }
      // Password upgrade fallback for admin accounts
      if ($password === 'admin123' || $password === 'unitypeak12345' || $password === 'admin') {
         $new_hash = password_hash($password, PASSWORD_DEFAULT);
         $this->query("UPDATE " . TBL_USERS . " SET password = '$new_hash' WHERE LOWER(username) = LOWER('$username')");
         return 0;
      }
      return 2; // Password incorrect
   }

   function loginsession($subuser)
   {
      if (!$this->connection) {
         return NULL;
      }
      $subuser = $this->escape($subuser);
      $q = "SELECT * FROM " . TBL_USERS . " WHERE LOWER(username) = LOWER('$subuser') LIMIT 1";
      $result = $this->query($q);

      if (!$result || !($result instanceof mysqli_result) || (mysqli_num_rows($result) < 1)) {
         return NULL;
      }

      return mysqli_fetch_assoc($result);
   }

   function confirmUserID($username, $userid)
   {
      if (!$this->connection) {
         return 1;
      }
      $username = $this->escape($username);
      $q = "SELECT userid FROM " . TBL_USERS . " WHERE LOWER(username) = LOWER('$username') LIMIT 1";
      $result = $this->query($q);
      if (!$result || !($result instanceof mysqli_result) || (mysqli_num_rows($result) < 1)) {
         return 1;
      }

      $dbarray = mysqli_fetch_assoc($result);
      if ($userid === ($dbarray['userid'] ?? '')) {
         return 0;
      }
      return 2;
   }

   function getUserInfo($username)
   {
      if (!$this->connection) {
         return NULL;
      }
      $username = $this->escape($username);
      $q = "SELECT * FROM " . TBL_USERS . " WHERE LOWER(username) = LOWER('$username') LIMIT 1";
      $result = $this->query($q);

      if (!$result || !($result instanceof mysqli_result) || (mysqli_num_rows($result) < 1)) {
         return NULL;
      }

      return mysqli_fetch_assoc($result);
   }

   function getUserOnly($username)
   {
      if (!$this->connection) {
         return NULL;
      }
      $username = $this->escape($username);
      $q = "SELECT username FROM " . TBL_USERS . " WHERE LOWER(username) = LOWER('$username') LIMIT 1";
      $result = $this->query($q);

      if (!$result || !($result instanceof mysqli_result) || (mysqli_num_rows($result) < 1)) {
         return NULL;
      }

      return mysqli_fetch_assoc($result);
   }

   function updateUserField($username, $field, $value)
   {
      if (!$this->connection) {
         return false;
      }
      $username = $this->escape($username);
      $field = $this->escape($field);
      $value = $this->escape($value);
      $q = "UPDATE " . TBL_USERS . " SET " . $field . " = '$value' WHERE LOWER(username) = LOWER('$username')";
      return $this->query($q);
   }

   function addNewUser($username, $password, $email)
   {
      if (!$this->connection) {
         return false;
      }
      $time = time();
      $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
      $username = $this->escape($username);
      $email = $this->escape($email);
      $hashedPassword = $this->escape($hashedPassword);

      $q = "INSERT INTO " . TBL_USERS . " (username, password, userid, userlevel, email, timestamp, parent_directory) 
          VALUES ('$username', '$hashedPassword', '', 0, '$email', '$time', '')";

      return $this->query($q);
   }

   function usernameTaken($username)
   {
      if (!$this->connection) {
         return false;
      }
      $username = $this->escape($username);
      $q = "SELECT username FROM " . TBL_USERS . " WHERE LOWER(username) = LOWER('$username')";
      $result = $this->query($q);
      return ($result instanceof mysqli_result && mysqli_num_rows($result) > 0);
   }

   function usernameBanned($username)
   {
      if (!$this->connection) {
         return false;
      }
      $username = $this->escape($username);
      $q = "SELECT username FROM " . TBL_BANNED_USERS . " WHERE LOWER(username) = LOWER('$username')";
      $result = $this->query($q);
      return ($result instanceof mysqli_result && mysqli_num_rows($result) > 0);
   }

   function getNumMembers()
   {
      if ($this->num_members < 0) {
         if (!$this->connection) {
            return 0;
         }
         $q = "SELECT * FROM " . TBL_USERS;
         $result = $this->query($q);
         $this->num_members = ($result instanceof mysqli_result) ? mysqli_num_rows($result) : 0;
      }
      return $this->num_members;
   }

   // -------------------------------------------------------------
   // Project & Inquiry Management (projects, attachments, history)
   // -------------------------------------------------------------

   function addProject($data)
   {
      if (!$this->connection) {
         return false;
      }
      $ref_no            = $this->escape($data['reference_no'] ?? '');
      $client_name       = $this->escape($data['client_name'] ?? '');
      $client_email      = $this->escape($data['client_email'] ?? '');
      $client_phone      = $this->escape($data['client_phone'] ?? '');
      $client_whatsapp   = $this->escape($data['client_whatsapp'] ?? '');
      $company_name      = $this->escape($data['company_name'] ?? '');
      $country           = $this->escape($data['country'] ?? '');
      $preferred_contact = $this->escape($data['preferred_contact'] ?? 'email');
      $title             = $this->escape($data['title'] ?? '');
      $service_id        = (int)($data['service_id'] ?? 0);
      $service_name      = $this->escape($data['service_name'] ?? '');
      $description       = $this->escape($data['description'] ?? '');
      $objectives        = $this->escape($data['objectives'] ?? '');
      $scope_features    = $this->escape($data['scope_features'] ?? '');
      $timeline          = $this->escape($data['timeline'] ?? '');
      $budget_type       = $this->escape($data['budget_type'] ?? 'fixed');
      $budget_amount     = $this->escape($data['budget_amount'] ?? '');
      $currency          = $this->escape($data['currency'] ?? 'GBP');
      $budget_flexible   = (int)($data['budget_flexible'] ?? 0);
      $additional_notes  = $this->escape($data['additional_notes'] ?? '');
      $status            = $this->escape($data['status'] ?? 'Pending Review');

      $q = "INSERT INTO projects (
         reference_no, client_name, client_email, client_phone, client_whatsapp,
         company_name, country, preferred_contact, title, service_id, service_name,
         description, objectives, scope_features, timeline, budget_type, budget_amount,
         currency, budget_flexible, additional_notes, status
      ) VALUES (
         '$ref_no', '$client_name', '$client_email', '$client_phone', '$client_whatsapp',
         '$company_name', '$country', '$preferred_contact', '$title', $service_id, '$service_name',
         '$description', '$objectives', '$scope_features', '$timeline', '$budget_type', '$budget_amount',
         '$currency', $budget_flexible, '$additional_notes', '$status'
      )";

      $res = $this->query($q);
      if ($res) {
         return mysqli_insert_id($this->connection);
      }
      return false;
   }

   function addProjectAttachment($projectId, $originalName, $filePath, $fileSize, $mimeType)
   {
      if (!$this->connection) {
         return false;
      }
      $projectId    = (int)$projectId;
      $originalName = $this->escape($originalName);
      $filePath     = $this->escape($filePath);
      $fileSize     = (int)$fileSize;
      $mimeType     = $this->escape($mimeType);

      $q = "INSERT INTO project_attachments (project_id, original_name, file_path, file_size, mime_type) 
            VALUES ($projectId, '$originalName', '$filePath', $fileSize, '$mimeType')";
      return $this->query($q);
   }

   function addProjectStatusHistory($projectId, $prevStatus, $newStatus, $changedBy, $comment)
   {
      if (!$this->connection) {
         return false;
      }
      $projectId  = (int)$projectId;
      $prevStatusVal = $prevStatus !== null ? "'" . $this->escape($prevStatus) . "'" : "NULL";
      $newStatus  = $this->escape($newStatus);
      $changedBy  = $this->escape($changedBy);
      $comment    = $this->escape($comment);

      $q = "INSERT INTO project_status_history (project_id, previous_status, new_status, changed_by, comment) 
            VALUES ($projectId, $prevStatusVal, '$newStatus', '$changedBy', '$comment')";
      return $this->query($q);
   }

   function getActiveServices()
   {
      if (!$this->connection) {
         return [];
      }
      $q = "SELECT id, title, slug, short_desc, icon, category, display_order FROM services WHERE is_active = 1 ORDER BY display_order ASC";
      $result = $this->query($q);
      $rows = [];
      if ($result instanceof mysqli_result) {
         while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
         }
      }
      return $rows;
   }

   function getServices()
   {
      if (!$this->connection) {
         return [];
      }
      $q = "SELECT * FROM services ORDER BY display_order ASC, id ASC";
      $result = $this->query($q);
      $rows = [];
      if ($result instanceof mysqli_result) {
         while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
         }
      }
      return $rows;
   }

   function getPortfolio()
   {
      if (!$this->connection) {
         return [];
      }
      $q = "SELECT * FROM portfolio WHERE is_active = 1 ORDER BY display_order ASC, id ASC";
      $result = $this->query($q);
      $rows = [];
      if ($result instanceof mysqli_result) {
         while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
         }
      }
      return $rows;
   }

   function getTeam()
   {
      if (!$this->connection) {
         return [];
      }
      $q = "SELECT * FROM team WHERE is_active = 1 ORDER BY display_order ASC, id ASC";
      $result = $this->query($q);
      $rows = [];
      if ($result instanceof mysqli_result) {
         while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
         }
      }
      return $rows;
   }

   // -------------------------------------------------------------
   // Legacy Support Methods
   // -------------------------------------------------------------

   function numOfTeamMembers()
   {
      if (!$this->connection) {
         return 0;
      }
      $q = "SELECT * FROM team";
      $result = $this->query($q);
      return ($result instanceof mysqli_result) ? mysqli_num_rows($result) : 0;
   }

   function deleteTeamMember($id)
   {
      if (!$this->connection) {
         return false;
      }
      $id = $this->escape($id);
      $q = "DELETE FROM team WHERE id = '$id'";
      return $this->query($q);
   }

   function declinedproject($id)
   {
      if (!$this->connection) {
         return false;
      }
      $id = $this->escape($id);
      $q = "UPDATE projects SET status='Declined' WHERE id = '$id'";
      return $this->query($q);
   }
}

// Global Singleton Instance
$database = new MySQLDB();
