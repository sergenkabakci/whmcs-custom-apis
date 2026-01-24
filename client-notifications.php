<?php

define('CLIENTAREA', true);
require_once __DIR__ . '/../init.php';

use Illuminate\Database\Capsule\Manager as Capsule;

header('Content-Type: application/json; charset=utf-8');

try {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Only POST requests allowed');
    }

    $clientId = isset($_POST['client_id']) ? (int) $_POST['client_id'] : 0;
    $limit    = isset($_POST['limit']) ? (int) $_POST['limit'] : 50;
    $offset   = isset($_POST['offset']) ? (int) $_POST['offset'] : 0;

    if ($clientId <= 0) {
        throw new Exception('client_id is required');
    }

    $client = Capsule::table('tblclients')->where('id', $clientId)->first();
    if (!$client) {
        throw new Exception('Client not found');
    }

    $notifications = [];

   
    $emails = Capsule::table('tblemails')
        ->where('userid', $clientId)
        ->orderBy('date', 'desc')
        ->limit($limit)
        ->get();

    foreach ($emails as $email) {
        $notifications[] = [
            'type'       => 'email',
            'title'      => $email->subject,
            'message'    => 'Email sent to client',
            'related_id' => $email->id,
            'date'       => $email->date
        ];
    }

  
    $tickets = Capsule::table('tbltickets')
        ->where('userid', $clientId)
        ->orderBy('lastreply', 'desc')
        ->limit($limit)
        ->get();

    foreach ($tickets as $ticket) {
        $notifications[] = [
            'type'       => 'ticket',
            'title'      => 'Ticket #' . $ticket->tid,
            'message'    => 'Ticket status: ' . $ticket->status,
            'related_id' => $ticket->id,
            'date'       => $ticket->lastreply
        ];
    }

  
    $invoices = Capsule::table('tblinvoices')
        ->where('userid', $clientId)
        ->orderBy('date', 'desc')
        ->limit($limit)
        ->get();

    foreach ($invoices as $invoice) {
        $notifications[] = [
            'type'       => 'invoice',
            'title'      => 'Invoice #' . $invoice->id,
            'message'    => 'Status: ' . $invoice->status,
            'related_id' => $invoice->id,
            'date'       => $invoice->date
        ];
    }

    usort($notifications, function ($a, $b) {
        return strtotime($b['date']) <=> strtotime($a['date']);
    });

  
    $notifications = array_slice($notifications, $offset, $limit);

    echo json_encode([
        'result'        => 'success',
        'client_id'     => $clientId,
        'total'         => count($notifications),
        'notifications' => $notifications
    ]);
    exit;

} catch (Exception $e) {
    echo json_encode([
        'result'  => 'error',
        'message' => $e->getMessage()
    ]);
    exit;
}
