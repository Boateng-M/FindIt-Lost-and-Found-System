<?php
require_once 'db_connect.php';
require_once 'models.php';
require_once 'notifications.php';

assert_options(ASSERT_ACTIVE, 1);
assert_options(ASSERT_BAIL, 1);

$pdo = getDatabase('findit_system');
echo "Starting FindIt Automated Test Suite...\n";

// Test 1: Create Item
$created = createItem($pdo, "Test Umbrella", "Other", "Found", "Main Gate", "Blue foldable umbrella", "Tester", "0200000000");
assert($created === true, "Test 1 Failed: Item creation failed.");
echo "[PASS] Test 1: Item created successfully.\n";

// Test 2: Search Item
$found = searchItems($pdo, "Test Umbrella", "Found");
assert(count($found) >= 1, "Test 2 Failed: Item search returned no results.");
$testId = $found[0]['id'];
echo "[PASS] Test 2: Search filter located item ID #$testId.\n";

// Test 3: Submit Claim & SMS Sandbox
$claimed = submitClaim($pdo, $testId, "Ama Owusu", "0500000000", "Has broken tip");
$sms     = sendSmsNotification("0200000000", "Test Umbrella", "Ama Owusu", "Has broken tip");
assert($claimed === true && $sms['status'] === 'sandbox_logged', "Test 3 Failed: Claim or SMS failed.");
echo "[PASS] Test 3: Claim recorded in 'claims' table and SMS logged.\n";

// Test 4: Approve Return & Cleanup Test Record
$returned = approveReturn($pdo, $testId);
assert($returned === true, "Test 4 Failed: Return approval failed.");
$pdo->prepare("DELETE FROM items WHERE id = :id")->execute([':id' => $testId]);
echo "[PASS] Test 4: Item marked Returned and test data cleaned up.\n";
