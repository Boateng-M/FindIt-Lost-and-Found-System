<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FindIt – Campus Lost & Found System</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, sans-serif; max-width: 1020px; margin: 20px auto; padding: 0 15px; background: #f1f5f9; color: #1e293b; }
        header { background: #0f172a; color: #fff; padding: 20px 25px; border-radius: 8px; margin-bottom: 20px; }
        header h1 { margin: 0 0 5px; font-size: 24px; }
        header p { margin: 0; color: #cbd5e1; font-size: 14px; }
        .layout { display: grid; grid-template-columns: 340px 1fr; gap: 20px; }
        .card { background: #fff; padding: 18px; border-radius: 8px; margin-bottom: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        label { font-size: 13px; font-weight: 600; display: block; margin-top: 8px; }
        input, select, textarea, button { width: 100%; padding: 9px; margin-top: 4px; border: 1px solid #cbd5e1; border-radius: 5px; box-sizing: border-box; font-size: 14px; }
        button { background: #2563eb; color: #fff; border: none; font-weight: 600; cursor: pointer; margin-top: 12px; }
        button:hover { background: #1d4ed8; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 12px; font-weight: 700; color: #fff; }
        .Lost { background: #dc2626; }
        .Found { background: #16a34a; }
        .status { float: right; font-size: 12px; font-weight: 700; padding: 3px 8px; background: #e2e8f0; border-radius: 4px; }
        .alert { background: #dcfce7; border-left: 4px solid #16a34a; padding: 12px; border-radius: 4px; margin-bottom: 16px; font-weight: 600; }
        .claim-box { background: #f8fafc; border: 1px solid #e2e8f0; padding: 12px; border-radius: 6px; margin-top: 10px; }
    </style>
</head>
<body>

<header>
    <h1>FindIt – Lost & Found Management System</h1>
    <p>Report missing items, search found property, and verify ownership claims.</p>
</header>

<?php if ($alert): ?>
    <div class="alert"><?= htmlspecialchars($alert) ?></div>
<?php endif; ?>

<div class="layout">
    <!-- Left Sidebar: Report Form -->
    <div class="card">
        <h3 style="margin-top:0;">Post a Report</h3>
        <form action="index.php" method="POST">
            <input type="hidden" name="action" value="report_item">

            <label>Report Type *</label>
            <select name="item_type" required>
                <option value="Lost">Lost Item</option>
                <option value="Found">Found Item</option>
            </select>

            <label>Item Title *</label>
            <input type="text" name="title" placeholder="e.g., Samsung Galaxy Buds" required>

            <label>Category *</label>
            <select name="category">
                <option value="Electronics">Electronics</option>
                <option value="ID / Cards">ID / Cards</option>
                <option value="Keys">Keys</option>
                <option value="Books / Stationery">Books / Stationery</option>
                <option value="Other">Other</option>
            </select>

            <label>Location *</label>
            <input type="text" name="location" placeholder="e.g., Great Hall / Cafeteria" required>

            <label>Description</label>
            <textarea name="description" rows="2" placeholder="Color, serial marks, case details..."></textarea>

            <label>Your Name *</label>
            <input type="text" name="reporter_name" placeholder="Full Name" required>

            <label>Your Phone Number *</label>
            <input type="text" name="reporter_contact" placeholder="024XXXXXXX" required>

            <button type="submit">Submit Report</button>
        </form>
    </div>

    <!-- Right Area: Search & Feed -->
    <div>
        <div class="card">
            <form method="GET" action="index.php" style="display:flex; gap:8px; align-items:center;">
                <input type="text" name="keyword" placeholder="Search title, location..." value="<?= htmlspecialchars($keyword) ?>" style="margin:0;">
                <select name="type" style="width:130px; margin:0;">
                    <option value="">All Types</option>
                    <option value="Lost" <?= $typeFilter === 'Lost' ? 'selected' : '' ?>>Lost</option>
                    <option value="Found" <?= $typeFilter === 'Found' ? 'selected' : '' ?>>Found</option>
                </select>
                <select name="category" style="width:160px; margin:0;">
                    <option value="">All Categories</option>
                    <option value="Electronics" <?= $categoryFilter === 'Electronics' ? 'selected' : '' ?>>Electronics</option>
                    <option value="ID / Cards" <?= $categoryFilter === 'ID / Cards' ? 'selected' : '' ?>>ID / Cards</option>
                    <option value="Keys" <?= $categoryFilter === 'Keys' ? 'selected' : '' ?>>Keys</option>
                    <option value="Books / Stationery" <?= $categoryFilter === 'Books / Stationery' ? 'selected' : '' ?>>Books</option>
                    <option value="Other" <?= $categoryFilter === 'Other' ? 'selected' : '' ?>>Other</option>
                </select>
                <button type="submit" style="width:100px; margin:0;">Filter</button>
            </form>
        </div>

        <?php foreach ($items as $item): ?>
        <div class="card">
            <span class="badge <?= htmlspecialchars($item['item_type']) ?>"><?= htmlspecialchars($item['item_type']) ?></span>
            <span class="status"><?= htmlspecialchars($item['status']) ?></span>
            <h3 style="margin:8px 0 4px;"><?= htmlspecialchars($item['title']) ?></h3>
            <small style="color:#64748b;">
                <strong>Category:</strong> <?= htmlspecialchars($item['category']) ?> | 
                <strong>Location:</strong> <?= htmlspecialchars($item['location']) ?> | 
                <strong>Posted by:</strong> <?= htmlspecialchars($item['reporter_name']) ?>
            </small>
            <p><?= htmlspecialchars($item['description']) ?></p>

            <?php if ($item['status'] === 'Reported'): ?>
            <div class="claim-box">
                <form action="index.php" method="POST">
                    <input type="hidden" name="action" value="submit_claim">
                    <input type="hidden" name="item_id" value="<?= (int)$item['id'] ?>">
                    <strong>Claim / Match Item:</strong>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                        <input type="text" name="claimant_name" placeholder="Your Name" required>
                        <input type="text" name="claimant_contact" placeholder="Your Phone" required>
                    </div>
                    <input type="text" name="proof_details" placeholder="Ownership proof (serial no., unique mark)" required>
                    <button type="submit">Submit Ownership Claim</button>
                </form>
            </div>
            <?php elseif ($item['status'] === 'Claim Pending'): ?>
            <div class="claim-box" style="background:#eff6ff; border-color:#bfdbfe;">
                <p style="margin:0 0 8px;"><strong>Pending Claim by:</strong> <?= htmlspecialchars($item['claimant_name']) ?><br>
                <strong>Proof Provided:</strong> <?= htmlspecialchars($item['proof_details']) ?></p>
                <form action="index.php" method="POST">
                    <input type="hidden" name="action" value="approve_return">
                    <input type="hidden" name="item_id" value="<?= (int)$item['id'] ?>">
                    <button type="submit" style="background:#16a34a; margin-top:4px;">Verify & Mark Returned</button>
                </form>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
