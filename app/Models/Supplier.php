<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    public $timestamps = false;
    protected $primaryKey = 'supplier_id';

    protected $fillable = ['name', 'contact_person', 'email', 'phone', 'address'];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_supplier', 'supplier_id', 'product_id');
    }

    // wa.me needs digits only, with the country code (0812... becomes 62812...)
    public function whatsappUrl(): string
    {
        $number = preg_replace('/\D/', '', $this->phone);
        $number = preg_replace('/^0/', '62', $number);
        $message = 'Halo ' . ($this->contact_person ?: $this->name) . ', kami dari Crystal.';

        return 'https://wa.me/' . $number . '?text=' . rawurlencode($message);
    }
}
