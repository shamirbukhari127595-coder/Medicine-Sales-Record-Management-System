<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Medicine extends Model
{
    protected $fillable = ['name', 'brand', 'category', 'description'];
    public function sales(): HasMany { return $this->hasMany(Sale::class); }
}
