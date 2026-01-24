<?php

use Illuminate\Database\Capsule\Manager as Capsule;

if (!defined("WHMCS")) {
    die("This file cannot be accessed directly");
}

try {

    // GID opsiyonel
    $gid = isset($_REQUEST['gid']) ? (int) $_REQUEST['gid'] : 0;

    $query = Capsule::table('tblproductgroups')
        ->select('id', 'name')
        ->where('hidden', 0);

    if ($gid > 0) {
        $query->where('id', $gid);
    }

    $groups = $query->get();

    if ($groups->isEmpty()) {
        throw new Exception("No product groups found");
    }

    $apiresults = [
        "result" => "success",
        "total"  => count($groups),
        "groups" => $groups
    ];

} catch (Exception $e) {
    $apiresults = [
        "result"  => "error",
        "message" => $e->getMessage()
    ];
}
