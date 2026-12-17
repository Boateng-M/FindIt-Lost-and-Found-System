<?php
session_start();
require_once 'db_connect.php';
require_once 'models.php';
require_once 'notifications.php';

$pdo = getDatabase();

// Handle POST Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'report_item') {
        $title           = trim($_POST['title'] ?? '');
        $category        = trim($_POST['category'] ?? 'Other');
        $itemType        = trim($_POST['item_type'] ?? 'Lost');
        $location        = trim($_POST['location'] ?? '');
        $description     = trim($_POST['description'] ?? '');
        $reporterName    = trim($_POST['reporter_name'] ?? '');
        $reporterContact = trim($_POST['reporter_contact'] ?? '');

        if ($title && $location && $reporterName && $reporterContact) {
            createItem($pdo, $title, $category, $itemType, $location, $description, $reporterName, $reporterContact);
            $_SESSION['alert'] = "$itemType item '$title' has been posted!";
        } else {
            $_SESSION['alert'] = "Please fill in all required fields.";
        }
        header("Location: index.php");
        exit;
    }

    if ($action === 'submit_claim') {
        $itemId          = (int)($_POST['item_id'] ?? 0);
        $claimantName    = trim($_POST['claimant_name'] ?? '');
        $claimantContact = trim($_POST['claimant_contact'] ?? '');
        $proofDetails    = trim($_POST['proof_details'] ?? '');

        $item = findItemById($pdo, $itemId);
        if ($item && $claimantName && $proofDetails) {
            if (submitClaim($pdo, $itemId, $claimantName, $claimantContact, $proofDetails)) {
                sendSmsNotification($item['reporter_contact'], $item['title'], $claimantName, $proofDetails);
                $_SESSION['alert'] = "Claim submitted! SMS alert sent to {$item['reporter_name']}.";
            }
        }
        header("Location: index.php");
        exit;
    }

    if ($action === 'approve_return') {
        $itemId = (int)($_POST['item_id'] ?? 0);
        if (approveReturn($pdo, $itemId)) {
            $_SESSION['alert'] = "Ownership verified! Item marked as Returned.";
        }
        header("Location: index.php");
        exit;
    }
}

// Handle GET Search & Filters
$keyword        = trim($_GET['keyword'] ?? '');
$typeFilter     = trim($_GET['type'] ?? '');
$categoryFilter = trim($_GET['category'] ?? '');

$items = searchItems($pdo, $keyword, $typeFilter, $categoryFilter);
$alert = $_SESSION['alert'] ?? null;
unset($_SESSION['alert']);

require 'view.php';
