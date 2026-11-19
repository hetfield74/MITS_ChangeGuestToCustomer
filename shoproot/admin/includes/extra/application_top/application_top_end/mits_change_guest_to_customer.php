<?php
/**
 * --------------------------------------------------------------
 * File: mits_change_guest_to_customer.php
 * Date: 25.04.2022
 * Time: 10:38
 *
 * Author: Hetfield
 * Copyright: (c) 2022 - MerZ IT-SerVice
 * Web: https://www.merz-it-service.de
 * Contact: info@merz-it-service.de
 * --------------------------------------------------------------
 */

if (defined('FILENAME_CUSTOMERS') && basename($PHP_SELF) == FILENAME_CUSTOMERS) {
  defined('MITS_CHANGE_GUEST_TO_CUSTOMER_VERSION') || define('MITS_CHANGE_GUEST_TO_CUSTOMER_VERSION', '1.0.1');
  if (!isset($_SESSION['MITS_CHANGE_GUEST_TO_CUSTOMER_CSRF']) || !is_string($_SESSION['MITS_CHANGE_GUEST_TO_CUSTOMER_CSRF']) || strlen($_SESSION['MITS_CHANGE_GUEST_TO_CUSTOMER_CSRF']) !== 64) {
    $_SESSION['MITS_CHANGE_GUEST_TO_CUSTOMER_CSRF'] = bin2hex(random_bytes(32));
  }
  $is_changed = $mits_change_to_customer_id = 0;
  if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['mits_change_to_customer']) && $_POST['mits_change_to_customer'] === '1') {
    $submitted_token = isset($_POST['mits_change_guest_csrf']) && is_string($_POST['mits_change_guest_csrf']) ? $_POST['mits_change_guest_csrf'] : '';
    if (!hash_equals($_SESSION['MITS_CHANGE_GUEST_TO_CUSTOMER_CSRF'], $submitted_token)) {
      http_response_code(403);
      exit('Invalid security token. Please reload the page.');
    }
    $mits_change_to_customer_id = isset($_POST['cID']) ? (int)$_POST['cID'] : 0;
    if ($mits_change_to_customer_id < 1) {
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
                                    WHERE customers_id = " . $mits_change_to_customer_id . " AND account_type = 1 LIMIT 1");
    if (xtc_db_num_rows($check_email_1)) {
      $check_email_1 = xtc_db_fetch_array($check_email_1);
      $check_email_2 = xtc_db_query("SELECT customers_email_address
                                       FROM " . TABLE_CUSTOMERS . "
                                      WHERE customers_email_address = '" . xtc_db_input($check_email_1['customers_email_address']) . "'
                                        AND account_type = 0
                                        AND customers_id != " . $mits_change_to_customer_id);
      if (xtc_db_num_rows($check_email_2)) {
        $messageStack->add_session(WARNING_CUSTOMER_ALREADY_EXISTS, 'warning');
      } else {
        require_once(DIR_FS_INC . 'xtc_encrypt_password.inc.php');
        require_once(DIR_FS_INC . 'xtc_create_password.inc.php');
        require_once(DIR_FS_INC . 'xtc_php_mail.inc.php');
        require_once(DIR_FS_INC . 'generate_customers_cid.inc.php');
        $customers_status = (defined('DEFAULT_CUSTOMERS_STATUS_ID') && DEFAULT_CUSTOMERS_STATUS_ID != 0) ? DEFAULT_CUSTOMERS_STATUS_ID : 2;
        $customers_password_encrypted = bin2hex(random_bytes(12));
        $customers_password = xtc_encrypt_password($customers_password_encrypted);
        $sql_data_update_array = array(
          'customers_cid'           => ((defined('MODULE_CUSTOMERS_CID_STATUS') && MODULE_CUSTOMERS_CID_STATUS == 'true') ? generate_customers_cid(true) : $check_email_1['customers_cid']),
          'customers_password'      => $customers_password,
          'account_type'            => 0,
          'customers_status'        => $customers_status,
          'customers_last_modified' => 'now()'
        );
        xtc_db_perform(TABLE_CUSTOMERS, $sql_data_update_array, 'update', "customers_id = " . $mits_change_to_customer_id);
        $sql_data_status_array = array('customers_id' => $mits_change_to_customer_id,
                                'new_value' => $customers_status,
                                'old_value' => $check_email_1['customers_status'],
                                'date_added' => 'now()',
                                'customer_notified' => '0');
        xtc_db_perform(TABLE_CUSTOMERS_STATUS_HISTORY, $sql_data_status_array);
        $is_changed = 1;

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