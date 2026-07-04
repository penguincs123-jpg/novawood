<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Confirmation - Nova Wood</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f4f4;font-family:'Segoe UI',Arial,sans-serif;-webkit-font-smoothing:antialiased;">
  <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f4f4;padding:30px 0;">
    <tr>
      <td align="center">
        <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.06);">
          <!-- Header -->
          <tr>
            <td style="background:linear-gradient(135deg, #2d5a27 0%, #4a8a3f 100%);padding:40px;text-align:center;">
              <h1 style="margin:0;color:#ffffff;font-size:28px;font-weight:700;letter-spacing:-0.5px;">Nova Wood</h1>
              <p style="margin:6px 0 0;color:rgba(255,255,255,0.85);font-size:14px;font-weight:500;">Thank you for your order!</p>
            </td>
          </tr>
          
          <!-- Body -->
          <tr>
            <td style="padding:40px 40px 20px;">
              <h2 style="margin:0 0 10px;color:#1a1a1a;font-size:22px;font-weight:600;">Hi <?= htmlspecialchars($order['guest_name'] ?? $order['customer_name'] ?? 'Customer') ?>,</h2>
              <p style="margin:0 0 25px;color:#555555;font-size:15px;line-height:1.6;">
                Your order has been received and is currently being processed. Below are the details of your order.
              </p>
              
              <!-- Order Info Summary -->
              <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin-bottom:30px;">
                <tr>
                  <td style="padding:12px;background-color:#f9f9f9;border:1px solid #eeeeee;font-size:14px;color:#555;">
                    <strong>Order Number:</strong><br><span style="color:#2d5a27;font-weight:600;font-size:15px;"><?= htmlspecialchars($order['order_number']) ?></span>
                  </td>
                  <td style="padding:12px;background-color:#f9f9f9;border:1px solid #eeeeee;font-size:14px;color:#555;">
                    <strong>Date:</strong><br><span style="font-weight:600;"><?= date('M j, Y H:i', strtotime($order['created_at'])) ?></span>
                  </td>
                </tr>
              </table>
              
              <!-- Items Table -->
              <h3 style="margin:0 0 15px;color:#1a1a1a;font-size:16px;font-weight:600;border-bottom:2px solid #eeeeee;padding-bottom:8px;">Order Details</h3>
              <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin-bottom:35px;">
                <thead>
                  <tr style="border-bottom:1px solid #dddddd;">
                    <th align="left" style="padding:10px 0;font-size:14px;color:#888;font-weight:600;width:60%;">Item</th>
                    <th align="center" style="padding:10px 0;font-size:14px;color:#888;font-weight:600;width:15%;">Qty</th>
                    <th align="right" style="padding:10px 0;font-size:14px;color:#888;font-weight:600;width:25%;">Total</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($items as $item): ?>
                    <tr style="border-bottom:1px solid #eeeeee;">
                      <td style="padding:12px 0;font-size:14px;color:#333;">
                        <span style="font-weight:600;"><?= htmlspecialchars($item['product_name'] ?? $item['name']) ?></span>
                        <?php if (!empty($item['sku'])): ?>
                          <br><span style="font-size:12px;color:#888;">SKU: <?= htmlspecialchars($item['sku']) ?></span>
                        <?php endif; ?>
                      </td>
                      <td align="center" style="padding:12px 0;font-size:14px;color:#333;"><?= (int)$item['quantity'] ?></td>
                      <td align="right" style="padding:12px 0;font-size:14px;color:#333;font-weight:600;">EGP <?= number_format((float)$item['total'], 2) ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
              
              <!-- Totals -->
              <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin-bottom:35px;">
                <tr>
                  <td style="width:60%;"></td>
                  <td style="width:40%;">
                    <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                      <tr>
                        <td style="padding:8px 0;font-size:14px;color:#666;">Subtotal:</td>
                        <td align="right" style="padding:8px 0;font-size:14px;color:#333;font-weight:500;">EGP <?= number_format((float)$order['subtotal'], 2) ?></td>
                      </tr>
                      <?php if ((float)$order['discount_amount'] > 0): ?>
                        <tr>
                          <td style="padding:8px 0;font-size:14px;color:#666;">Discount:</td>
                          <td align="right" style="padding:8px 0;font-size:14px;color:#c0392b;font-weight:500;">-EGP <?= number_format((float)$order['discount_amount'], 2) ?></td>
                        </tr>
                      <?php endif; ?>
                      <tr>
                        <td style="padding:8px 0;font-size:14px;color:#666;">Shipping:</td>
                        <td align="right" style="padding:8px 0;font-size:14px;color:#333;font-weight:500;">EGP <?= number_format((float)$order['shipping_amount'], 2) ?></td>
                      </tr>
                      <tr style="border-top:2px solid #2d5a27;">
                        <td style="padding:12px 0;font-size:15px;color:#1a1a1a;font-weight:700;">Grand Total:</td>
                        <td align="right" style="padding:12px 0;font-size:16px;color:#2d5a27;font-weight:700;">EGP <?= number_format((float)$order['grand_total'], 2) ?></td>
                      </tr>
                    </table>
                  </td>
                </tr>
              </table>
              
              <!-- Shipping Address -->
              <?php 
                $address = [];
                if (is_string($order['shipping_address'])) {
                    $address = json_decode($order['shipping_address'], true) ?? [];
                } else if (is_array($order['shipping_address'])) {
                    $address = $order['shipping_address'];
                }
              ?>
              <?php if (!empty($address)): ?>
                <h3 style="margin:0 0 12px;color:#1a1a1a;font-size:16px;font-weight:600;border-bottom:2px solid #eeeeee;padding-bottom:8px;">Shipping Address</h3>
                <div style="background-color:#fafafa;padding:16px;border-radius:8px;border:1px solid #eeeeee;font-size:14px;color:#555555;line-height:1.6;margin-bottom:40px;">
                  <strong><?= htmlspecialchars($address['full_name'] ?? '') ?></strong><br>
                  <?= htmlspecialchars($address['address_line1'] ?? '') ?><br>
                  <?php if (!empty($address['address_line2'])): ?>
                    <?= htmlspecialchars($address['address_line2'] ?? '') ?><br>
                  <?php endif; ?>
                  <?= htmlspecialchars($address['city'] ?? '') ?>, <?= htmlspecialchars($address['state'] ?? '') ?><br>
                  <?= htmlspecialchars($address['country'] ?? 'Egypt') ?><br>
                  <strong>Phone:</strong> <?= htmlspecialchars($address['phone'] ?? '') ?>
                </div>
              <?php endif; ?>
            </td>
          </tr>
          
          <!-- Footer -->
          <tr>
            <td style="background-color:#fafafa;border-top:1px solid #eeeeee;padding:30px 40px;text-align:center;">
              <p style="margin:0 0 10px;color:#2d5a27;font-size:15px;font-weight:700;letter-spacing:-0.2px;">Nova Wood</p>
              <p style="margin:0 0 15px;color:#777777;font-size:13px;line-height:1.5;">
                Premium Woodwork & Furniture Solutions
              </p>
              <p style="margin:0;color:#999999;font-size:12px;">
                Support Phone: 01044195968 &bull; Support Email: novawood70@gmail.com
              </p>
              <p style="margin:12px 0 0;color:#aaaaaa;font-size:11px;">
                &copy; <?= date('Y') ?> Nova Wood. All rights reserved.
              </p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
