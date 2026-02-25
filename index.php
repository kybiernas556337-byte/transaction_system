<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Form</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
        }
        .container {
            background: #fff;
            border-radius: 16px;
            padding: 40px;
            width: 100%; max-width: 420px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }
        .header { text-align: center; margin-bottom: 28px; }
        .header .icon { font-size: 40px; }
        h2 { font-size: 22px; color: #2c3e50; margin: 6px 0 4px; }
        .subtitle { font-size: 13px; color: #999; }
        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #555; margin-bottom: 6px; }
        input[type="text"], input[type="number"] {
            width: 100%; padding: 11px 14px;
            border: 1.5px solid #e0e0e0; border-radius: 8px;
            font-size: 14px; color: #333; outline: none; transition: border 0.2s;
        }
        input:focus { border-color: #667eea; }
        button[type="submit"] {
            width: 100%; padding: 13px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none; border-radius: 8px;
            color: #fff; font-size: 15px; font-weight: 700;
            cursor: pointer; margin-top: 8px; transition: opacity 0.2s;
        }
        button[type="submit"]:hover { opacity: 0.88; }
        .note { text-align:center; font-size:11px; color:#bbb; margin-top:16px; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div class="icon">🛍️</div>
        <h2>Transaction Form</h2>
        <p class="subtitle">Fill in the details to process your order</p>
    </div>
    <form action="process.php" method="POST">
        <div class="form-group">
            <label for="item_name">Item Name</label>
            <input type="text" id="item_name" name="item_name" placeholder="e.g. Wireless Mouse" required>
        </div>
        <div class="form-group">
            <label for="price">Price (₱)</label>
            <input type="number" id="price" name="price" placeholder="0.00" step="0.01" min="0.01" required>
        </div>
        <div class="form-group">
            <label for="quantity">Quantity</label>
            <input type="number" id="quantity" name="quantity" placeholder="1" min="1" required>
        </div>
        <button type="submit">Process Transaction →</button>
    </form>
    <p class="note">10% discount on orders above ₱1,000 &bull; 12% VAT applies</p>
</div>
</body>
</html>
