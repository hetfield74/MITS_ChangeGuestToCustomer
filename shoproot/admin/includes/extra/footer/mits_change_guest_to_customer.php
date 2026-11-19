<?php
/**
 * --------------------------------------------------------------
 * File: mits_change_guest_to_customer.php
 * Date: 25.04.2022
 * Time: 08:10
 *
 * Author: Hetfield
 * Copyright: (c) 2022 - MerZ IT-SerVice
 * Web: https://www.merz-it-service.de
 * Contact: info@merz-it-service.de
 * --------------------------------------------------------------
 */

if (defined('FILENAME_CUSTOMERS') && basename($PHP_SELF) == FILENAME_CUSTOMERS) {
  if (isset($cInfo) && is_object($cInfo) && isset($cInfo->customers_id) && !empty($cInfo->customers_id)) {
    $MITS_GuestToCustomer = '';
    $MITS_GuestToCustomerButton = ($is_changed == 1 && $cInfo->customers_id == $mits_change_to_customer_id) ? false : true;
    if ($cInfo->account_type == 1 && $MITS_GuestToCustomerButton !== false) {
      switch ($_SESSION['language_code']) {
        case 'de':
          $mits_change_guest_to_customer_buttontext = 'Gastkonto zu Kundenkonto umwandeln und Passwort zusenden';
          break;
        default:
          $mits_change_guest_to_customer_buttontext = 'Convert guest account to customer account and send password';
          break;
      }
      $mits_action_url = htmlspecialchars(xtc_href_link(FILENAME_CUSTOMERS, 'cID=' . (int)$cInfo->customers_id), ENT_QUOTES, 'UTF-8');
      $mits_token = isset($_SESSION['MITS_CHANGE_GUEST_TO_CUSTOMER_CSRF']) ? (string)$_SESSION['MITS_CHANGE_GUEST_TO_CUSTOMER_CSRF'] : '';
      $mits_core_csrf_field = '';
      if (isset($_SESSION['CSRFName'], $_SESSION['CSRFToken'])) {
        $mits_core_csrf_field = '<input type="hidden" name="' . htmlspecialchars((string)$_SESSION['CSRFName'], ENT_QUOTES, 'UTF-8') . '" value="' . htmlspecialchars((string)$_SESSION['CSRFToken'], ENT_QUOTES, 'UTF-8') . '">';
      }
      $MITS_GuestToCustomer = '<table class="contentTable"><tbody><tr class="infoBoxHeading"><td class="infoBoxHeading">
 <div id="mits_change_guest_to_customer">
 <form method="post" action="' . $mits_action_url . '">
 ' . $mits_core_csrf_field . '
 <input type="hidden" name="cID" value="' . (int)$cInfo->customers_id . '">
 <input type="hidden" name="mits_change_to_customer" value="1">
 <input type="hidden" name="send_password_mail" value="yes">
 <input type="hidden" name="mits_change_guest_csrf" value="' . htmlspecialchars($mits_token, ENT_QUOTES, 'UTF-8') . '">
 <button type="submit" class="button">' . htmlspecialchars($mits_change_guest_to_customer_buttontext, ENT_QUOTES, 'UTF-8') . '</button>
 </form></div></td></tr></tbody></table>';
      ?>
      <script>
        $(document).ready(function () {
          $('.boxRight .contentTable:last').after(<?php echo json_encode($MITS_GuestToCustomer, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>);
        });
      </script>
      <style>
        #mits_change_guest_to_customer {
          text-align: center;
          padding: 6px;
          background: #ffe;
          box-shadow: 0 0 0.4em #6a9;
          -moz-box-shadow: 0 0 0.4em #6a9;
          -webkit-box-shadow: 0 0 0.4em #6a9;
          border: 0.125em solid #ffe;
        }
      </style>
      <?php
    }
  }
}