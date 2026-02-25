<?php
// ============================================================
//  TRANSACTION SYSTEM - process.php
// ============================================================

// USER-DEFINED FUNCTION 1: Compute Subtotal
function computeSubtotal($price, $quantity) {
    return $price * $quantity;
}

// USER-DEFINED FUNCTION 2: Compute Discount (10% if subtotal > 1000)
function computeDiscount($subtotal) {
    return $subtotal > 1000 ? round($subtotal * 0.10, 2) : 0.00;
}

// USER-DEFINED FUNCTION 3: Compute Tax (12% VAT)
function computeTax($subtotal, $discount) {
    return round(($subtotal - $discount) * 0.12, 2);
}

// USER-DEFINED FUNCTION 4: Compute Final Amount
function computeFinalAmount($subtotal, $discount, $tax) {
    return round(($subtotal - $discount) + $tax, 2);
}

// USER-DEFINED FUNCTION 5: Format Currency
function formatCurrency($amount) {
    return '&#8369; ' . number_format($amount, 2); // Built-in: number_format()
}

// USER-DEFINED FUNCTION 6: Discount Label
function discountLabel($discount) {
    return $discount > 0 ? '10% Applied' : 'None';
}

// Redirect if accessed directly
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php'); exit;
}

// Retrieve $_POST data
$itemName = strtoupper(trim($_POST['item_name'] ?? '')); // Built-in: strtoupper(), trim()
$nameLen  = strlen($itemName);                           // Built-in: strlen()
$price    = (float)($_POST['price']    ?? 0);
$quantity = (int)  ($_POST['quantity'] ?? 0);

if ($nameLen === 0 || $price <= 0 || $quantity <= 0) {
    header('Location: index.php'); exit;
}

// Calculations
$subtotal    = computeSubtotal($price, $quantity);
$discount    = computeDiscount($subtotal);
$tax         = computeTax($subtotal, $discount);
$finalAmount = computeFinalAmount($subtotal, $discount, $tax);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Summary</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center; padding: 30px 20px;
        }
        .container {
            background: #fff; border-radius: 16px; padding: 40px;
            width: 100%; max-width: 460px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }
        .header { text-align:center; margin-bottom: 28px; }
        .header .icon { font-size: 38px; }
        h2 { font-size: 20px; color: #2c3e50; margin: 6px 0 4px; }
        .subtitle { font-size: 12px; color: #aaa; }
        table { width: 100%; border-collapse: collapse; }
        tr { border-bottom: 1px solid #f0f0f0; }
        td { padding: 13px 6px; font-size: 14px; color: #444; }
        td:first-child { font-weight: 600; color: #666; width: 55%; }
        td:last-child { text-align: right; color: #222; }
        tr.discount td:last-child { color: #27ae60; }
        tr.tax td:last-child { color: #e67e22; }
        tr.final { background: #f4f6ff; border-top: 2px solid #667eea; border-bottom: none; }
        tr.final td { font-size: 16px; font-weight: 800; color: #667eea; padding: 16px 6px; }
        .back-btn {
            display: block; text-align: center; margin-top: 26px; padding: 12px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #fff; text-decoration: none; border-radius: 8px;
            font-size: 14px; font-weight: 700; transition: opacity 0.2s;
        }
        .back-btn:hover { opacity: 0.88; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div class="icon">🧾</div>
        <h2>Transaction Summary</h2>
        <p class="subtitle">Here is your complete order breakdown</p>
    </div>

    <table>
        <tr>
            <td>Item Name</td>
            <td><?= htmlspecialchars($itemName) ?></td>
        </tr>
        <tr>
            <td>Price</td>
            <td><?= formatCurrency($price) ?></td>
        </tr>
        <tr>
            <td>Quantity</td>
            <td><?= $quantity ?></td>
        </tr>
        <tr>
            <td>Subtotal</td>
            <td><?= formatCurrency($subtotal) ?></td>
        </tr>
        <tr class="discount">
            <td>Discount (<?= discountLabel($discount) ?>)</td>
            <td>- <?= formatCurrency($discount) ?></td>
        </tr>
        <tr class="tax">
            <td>Tax (12% VAT)</td>
            <td>+ <?= formatCurrency($tax) ?></td>
        </tr>
        <tr class="final">
            <td>Final Amount to Pay</td>
            <td><?= formatCurrency($finalAmount) ?></td>
        </tr>
    </table>

    <a href="index.php" class="back-btn">← New Transaction</a>
</div>
</body>
</html>
