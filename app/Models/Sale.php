<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Sale extends Model
{
    protected $fillable = ['invoice_number', 'medicine_id', 'quantity', 'unit_price', 'sale_date', 'customer_reference', 'total_amount'];
    protected $casts = ['sale_date' => 'date', 'unit_price' => 'decimal:2', 'total_amount' => 'decimal:2'];
    public function medicine(): BelongsTo { return $this->belongsTo(Medicine::class); }
}
