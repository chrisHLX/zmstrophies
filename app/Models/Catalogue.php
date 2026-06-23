<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Catalogue extends Model
{
    protected $fillable = ['slug', 'display_name', 'file_path', 'sort_order'];

    public function hasPdf(): bool
    {
        return !empty($this->file_path);
    }
}
