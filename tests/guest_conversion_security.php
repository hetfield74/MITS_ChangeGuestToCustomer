<?php
declare(strict_types=1);
define('_VALID_XTC', true);
define('RUN_MODE_ADMIN', true);
define('TABLE_CUSTOMERS', 'customers');
define('CSRF_TOKEN_SYSTEM', 'true');
$liveAdmin = true;
$permission = true;
function xtc_db_query($sql) { return $GLOBALS['liveAdmin'] ? 1 : 0; }
function xtc_db_num_rows($query) { return $query; }
function get_admin_access($id, $cache) { return array('customers'=>$GLOBALS['permission'] ? '1' : '0'); }
require dirname(__DIR__).'/shoproot/includes/external/mits_change_guest_to_customer/functions/mits_change_guest_to_customer.php';
function check(bool $ok, string $message): void
{
    if (!$ok) throw new RuntimeException($message);
    echo 'PASS: '.$message.PHP_EOL;
}
$_SESSION = array('customer_id'=>42,'customers_status'=>array('customers_status_id'=>'0'),'CSRFName'=>'core','CSRFToken'=>'expected');
$_POST = array('mits_change_guest_csrf'=>mits_guest_to_customer_token(),'core'=>'expected');
$_SERVER['REQUEST_METHOD']='POST';
check(mits_guest_to_customer_action_allowed(), 'Authorized admin with both tokens accepted');
$_SERVER['REQUEST_METHOD']='GET';
check(!mits_guest_to_customer_action_allowed(), 'GET rejected');
$_SERVER['REQUEST_METHOD']='POST';
$permission=false;
check(!mits_guest_to_customer_action_allowed(), 'Delegated administrator missing customers permission rejected');
$_SESSION['customer_id']=1;
check(mits_guest_to_customer_action_allowed(), 'Primary administrator retains customers permission');
$_SESSION['customer_id']=42;
$permission=true;
$liveAdmin=false;
check(!mits_guest_to_customer_action_allowed(), 'Revoked admin status rejected');
$liveAdmin=true;
$_POST['core']='wrong';
check(!mits_guest_to_customer_action_allowed(), 'Incorrect native token rejected');
$_POST['core']='expected';
$_POST['mits_change_guest_csrf']=array('bad');
check(!mits_guest_to_customer_action_allowed(), 'Array token rejected');
foreach (array(array(1), '1e3', '-1', '0', '1.5', '') as $id) check(mits_guest_to_customer_id($id)===0,'Invalid ID rejected');
check(mits_guest_to_customer_id('42')===42,'Valid ID accepted');
echo "PASS: fixture complete\n";
