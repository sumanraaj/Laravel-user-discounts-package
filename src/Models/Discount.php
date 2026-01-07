<?php

namespace UserDiscounts\Models;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    protected $fillable = ['name', 'type', 'value', 'active', 'expires_at'];

    
    public function isValid()
    {
        return $this->active && (!$this->expires_at || $this->expires_at->isFuture());
    }
}
