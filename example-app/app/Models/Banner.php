<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Banner extends Model
{
    use SoftDeletes; // [cite: 91]
    
    // Đổi chữ 'banner' thành 'contact', 'menu', 'order', 'post', 'topic' tương ứng với từng file [cite: 92]
    protected $table = 'banner'; 
}