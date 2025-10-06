<?php

use Illuminate\Database\Capsule\Manager as Capsule;

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly!");
}

function get_env($vars)
{
    return (object) [
        'service_id' => $vars['service_id'] ?? null
    ];
}

try {
    $post_fields = get_env(get_defined_vars());

    if (!isset($post_fields->service_id) || $post_fields->service_id <= 0) {
        throw new Exception("service_id is required");
    }

    $service_id = $post_fields->service_id;

    $moduleInterface = new WHMCS\Module\Server();
    $moduleInterface->loadByServiceID($service_id);
    $results = $moduleInterface->getSingleSignOnUrlForService();

    $apiresults = [
        "result" => "success",
        "redirectTo" => $results
    ];
} catch (Exception $e) {
    $apiresults = [
        "result" => "error",
        "message" => $e->getMessage()
    ];
}
