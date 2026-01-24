<?php

use Illuminate\Database\Capsule\Manager as Capsule;
use WHMCS\Module\Server;

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

try {

    $serviceId = isset($_REQUEST['service_id']) ? (int) $_REQUEST['service_id'] : 0;

    if ($serviceId <= 0) {
        throw new Exception("service_id is required");
    }

    $serverModule = new Server();
    $serverModule->loadByServiceID($serviceId);

    $ssoUrl = $serverModule->getSingleSignOnUrlForService();

    if (empty($ssoUrl)) {
        throw new Exception("SSO URL could not be generated");
    }

    $apiresults = [
        "result"     => "success",
        "service_id" => $serviceId,
        "redirectTo" => $ssoUrl
    ];

} catch (Exception $e) {
    $apiresults = [
        "result"  => "error",
        "message" => $e->getMessage()
    ];
}
