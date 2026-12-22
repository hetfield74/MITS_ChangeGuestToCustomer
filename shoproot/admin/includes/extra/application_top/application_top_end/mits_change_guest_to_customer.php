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

if (defined('FILENAME_CUSTOMERS') && basename((string)($PHP_SELF ?? '')) === FILENAME_CUSTOMERS) {
    defined('MITS_CHANGE_GUEST_TO_CUSTOMER_VERSION') || define('MITS_CHANGE_GUEST_TO_CUSTOMER_VERSION', '1.0.2');
    require_once DIR_FS_EXTERNAL . 'mits_change_guest_to_customer/functions/mits_change_guest_to_customer.php';
    if (mits_guest_to_customer_admin_allowed()) {
        mits_guest_to_customer_token();
        mits_guest_to_customer_process($messageStack);
    } elseif (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['mits_change_to_customer'])) {
        http_response_code(403);
        exit;
    }
}
