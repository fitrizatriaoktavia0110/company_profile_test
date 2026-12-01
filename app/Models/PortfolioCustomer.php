<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioCustomer extends Model
{
    protected $fillable = ['company_name', 'logo', 'website_url', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
