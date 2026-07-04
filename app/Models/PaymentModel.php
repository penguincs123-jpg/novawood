<?php
/**
 * Nova Wood - Payment Model
 */

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class PaymentModel extends Model
{
    protected string $table      = 'payments';
    protected bool   $timestamps = true;
    protected bool   $softDelete = false;
    protected array  $fillable   = [
        'order_id', 'user_id', 'transaction_id', 'gateway', 'method',
        'amount', 'currency', 'status', 'payload', 'paid_at',
    ];
}
