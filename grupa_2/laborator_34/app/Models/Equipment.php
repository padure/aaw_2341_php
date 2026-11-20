<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $table = "equipments";
    protected $fillable = [
        "inventory_code", "name", "category", "quantity", "unit_price", "purchase_date", "status"
    ];
}