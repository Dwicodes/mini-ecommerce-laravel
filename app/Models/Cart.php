<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
        'price',
        'product_options',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'product_options' => 'array',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Accessors
    public function getTotalAttribute()
    {
        return $this->quantity * $this->price;
    }

    // Methods
    public static function addToCart($userId, $productId, $quantity = 1, $options = [])
    {
        $product = Product::findOrFail($productId);
        
        $existingCart = self::where('user_id', $userId)
            ->where('product_id', $productId)
            ->where('product_options', json_encode($options))
            ->first();

        if ($existingCart) {
            $existingCart->update([
                'quantity' => $existingCart->quantity + $quantity
            ]);
            return $existingCart;
        }

        return self::create([
            'user_id' => $userId,
            'product_id' => $productId,
            'quantity' => $quantity,
            'price' => $product->final_price,
            'product_options' => $options,
        ]);
    }

    public static function getCartTotal($userId)
    {
        return self::where('user_id', $userId)->sum(\DB::raw('quantity * price'));
    }

    public static function getCartItemsCount($userId)
    {
        return self::where('user_id', $userId)->sum('quantity');
    }
}
