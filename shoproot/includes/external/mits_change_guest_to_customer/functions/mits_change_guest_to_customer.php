<?php
/**
 * --------------------------------------------------------------
 * File: mits_change_guest_to_customer.php
 * Date: 07.12.2026
 * Time: 10:38
 *
 * Author: Hetfield
 * Copyright: (c) 2022 - MerZ IT-SerVice
 * Web: https://www.merz-it-service.de
 * Contact: info@merz-it-service.de
 * --------------------------------------------------------------
 */

defined('_VALID_XTC') or die('Direct Access to this location is not allowed.');

/**
 * @param mixed $value
 * @return int
 */
function mits_guest_to_customer_id($value): int
{
    if (!is_string($value) && !is_int($value)) {
        return 0;
    }
    $id = filter_var($value, FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
    return $id === false ? 0 : $id;
}

/**
 * @return bool
 */
function mits_guest_to_customer_admin_allowed(): bool
{
    $id = mits_guest_to_customer_id($_SESSION['customer_id'] ?? null);
    if (!defined('RUN_MODE_ADMIN') || !RUN_MODE_ADMIN || $id < 1
        || (string)($_SESSION['customers_status']['customers_status_id'] ?? '') !== '0'
        || !function_exists('get_admin_access')) {
        return false;
    }
    $query = xtc_db_query("SELECT customers_id FROM " . TABLE_CUSTOMERS . " WHERE customers_id = " . $id . " AND customers_status = 0 LIMIT 1");
    if ($query === false || xtc_db_num_rows($query) !== 1) {
        return false;
    }
    if ($id === 1) {
        return true;
    }
    $access = get_admin_access($id, false);
    return is_array($access) && (string)($access['customers'] ?? '') === '1';
}

/**
 * @return string
 */
function mits_guest_to_customer_token(): string
{
    $token = $_SESSION['MITS_CHANGE_GUEST_TO_CUSTOMER_CSRF'] ?? null;
    if (!is_string($token) || preg_match('/\A[a-f0-9]{64}\z/D', $token) !== 1) {
        $token = bin2hex(random_bytes(32));
        $_SESSION['MITS_CHANGE_GUEST_TO_CUSTOMER_CSRF'] = $token;
    }
    return $token;
}

/**
 * @return bool
 */
function mits_guest_to_customer_action_allowed(): bool
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !mits_guest_to_customer_admin_allowed()) {
        return false;
    }
    $expected = $_SESSION['MITS_CHANGE_GUEST_TO_CUSTOMER_CSRF'] ?? null;
    $token = $_POST['mits_change_guest_csrf'] ?? null;
    if (!is_string($expected) || preg_match('/\A[a-f0-9]{64}\z/D', $expected) !== 1
        || !is_string($token) || !hash_equals($expected, $token)) {
        return false;
    }
    if (defined('CSRF_TOKEN_SYSTEM') && CSRF_TOKEN_SYSTEM === 'true') {
        $name = $_SESSION['CSRFName'] ?? null;
        $core = $_SESSION['CSRFToken'] ?? null;
        $posted = is_string($name) && $name !== '' ? ($_POST[$name] ?? null) : null;
        if (!is_string($core) || $core === '' || !is_string($posted) || !hash_equals($core, $posted)) {
            return false;
        }
    }
    return true;
}

/**
 * @param object $messageStack
 * @return void
 */
function mits_guest_to_customer_process(object $messageStack): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['mits_change_to_customer']) && $_POST['mits_change_to_customer'] === '1') {
      if (!mits_guest_to_customer_action_allowed()) {
        http_response_code(403);
        exit('Invalid security token. Please reload the page.');
      }
      $mits_change_to_customer_id = mits_guest_to_customer_id($_POST['cID'] ?? null);
      if ($mits_change_to_customer_id < 2) {
        http_response_code(400);
        exit('Invalid customer ID.');
      }
      $check_email_1 = xtc_db_query("SELECT customers_email_address,
                                            customers_firstname,
                                            customers_lastname,
                                            customers_gender,
                                            customers_status,
                                            customers_cid 
                                       FROM " . TABLE_CUSTOMERS . " 
                                      WHERE customers_id = " . $mits_change_to_customer_id . " AND account_type = 1 AND customers_status <> 0 LIMIT 1");
      if ($check_email_1 !== false && xtc_db_num_rows($check_email_1) === 1) {
        $check_email_1 = xtc_db_fetch_array($check_email_1);
        $check_email_2 = xtc_db_query("SELECT customers_email_address
                                         FROM " . TABLE_CUSTOMERS . "
                                        WHERE customers_email_address = '" . xtc_db_input($check_email_1['customers_email_address']) . "'
                                          AND account_type = 0
                                          AND customers_id != " . $mits_change_to_customer_id);
        if ($check_email_2 === false) {
          http_response_code(500);
          exit('Customer lookup failed.');
        }
        if (xtc_db_num_rows($check_email_2)) {
          $messageStack->add_session(WARNING_CUSTOMER_ALREADY_EXISTS, 'warning');
        } else {
          require_once(DIR_FS_INC . 'xtc_encrypt_password.inc.php');
          require_once(DIR_FS_INC . 'xtc_create_password.inc.php');
          require_once(DIR_FS_INC . 'xtc_php_mail.inc.php');
          require_once(DIR_FS_INC . 'generate_customers_cid.inc.php');
          $customers_status = (defined('DEFAULT_CUSTOMERS_STATUS_ID') && DEFAULT_CUSTOMERS_STATUS_ID != 0) ? DEFAULT_CUSTOMERS_STATUS_ID : 2;
          $status_query = xtc_db_query("SELECT customers_status_id FROM " . TABLE_CUSTOMERS_STATUS . " WHERE customers_status_id = " . (int)$customers_status . " AND customers_status_id > 0 LIMIT 1");
          if ($status_query === false || xtc_db_num_rows($status_query) !== 1) {
            http_response_code(500);
            exit('Invalid default customer group.');
          }
          $customers_password_encrypted = bin2hex(random_bytes(12));
          $customers_password = xtc_encrypt_password($customers_password_encrypted);
          $sql_data_update_array = array(
            'customers_cid'           => ((defined('MODULE_CUSTOMERS_CID_STATUS') && MODULE_CUSTOMERS_CID_STATUS == 'true') ? generate_customers_cid(true) : $check_email_1['customers_cid']),
            'customers_password'      => $customers_password,
            'account_type'            => 0,
            'customers_status'        => $customers_status,
            'customers_last_modified' => 'now()'
          );
          $updated = xtc_db_perform(TABLE_CUSTOMERS, $sql_data_update_array, 'update', "customers_id = " . $mits_change_to_customer_id . " AND account_type = 1 AND customers_status <> 0");
          if ($updated !== true || xtc_db_affected_rows() !== 1) {
            http_response_code(409);
            exit('Customer conversion was not applied.');
          }
          $sql_data_status_array = array('customers_id' => $mits_change_to_customer_id,
                                  'new_value' => $customers_status,
                                  'old_value' => $check_email_1['customers_status'],
                                  'date_added' => 'now()',
                                  'customer_notified' => '0');
          xtc_db_perform(TABLE_CUSTOMERS_STATUS_HISTORY, $sql_data_status_array);
  
          if (isset($_POST['send_password_mail']) && $_POST['send_password_mail'] === 'yes') {
            $smarty = new Smarty;
            $smarty->template_dir = DIR_FS_CATALOG . 'templates';
            $smarty->compile_dir = DIR_FS_CATALOG . 'templates_c';
            $smarty->config_dir = DIR_FS_CATALOG . 'lang';
  
            $smarty->assign('tpl_path', HTTP_SERVER . DIR_WS_CATALOG . 'templates/' . CURRENT_TEMPLATE . '/');
            $smarty->assign('logo_path', HTTP_SERVER . DIR_WS_CATALOG . 'templates/' . CURRENT_TEMPLATE . '/img/');
            $smarty->assign('GENDER', $check_email_1['customers_gender']);
            $smarty->assign('FIRSTNAME', $check_email_1['customers_firstname']);
            $smarty->assign('LASTNAME', $check_email_1['customers_lastname']);
            $smarty->assign('NAME', $check_email_1['customers_firstname'] . ' ' . $check_email_1['customers_lastname']);
            $smarty->assign('EMAIL', $check_email_1['customers_email_address']);
            $smarty->assign('COMMENTS', '');
            $smarty->assign('PASSWORD', $customers_password_encrypted);
  
            $smarty->caching = 0;
            $smarty->assign('language', $_SESSION['language']);
            $html_mail = $smarty->fetch(CURRENT_TEMPLATE . '/admin/mail/' . $_SESSION['language'] . '/create_account_mail.html');
            $txt_mail = $smarty->fetch(CURRENT_TEMPLATE . '/admin/mail/' . $_SESSION['language'] . '/create_account_mail.txt');
  
            xtc_php_mail(EMAIL_SUPPORT_ADDRESS,
              EMAIL_SUPPORT_NAME,
              $check_email_1['customers_email_address'],
              $check_email_1['customers_firstname'] . ' ' . $check_email_1['customers_lastname'],
              EMAIL_SUPPORT_FORWARDING_STRING,
              EMAIL_SUPPORT_REPLY_ADDRESS,
              EMAIL_SUPPORT_REPLY_ADDRESS_NAME,
              '',
              '',
              EMAIL_SUPPORT_SUBJECT,
              $html_mail,
              $txt_mail);
          }
        }
      }
      xtc_redirect(xtc_href_link(FILENAME_CUSTOMERS, 'cID=' . $mits_change_to_customer_id));
    }
}
