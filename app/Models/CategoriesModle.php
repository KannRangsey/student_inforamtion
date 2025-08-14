<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoriesModle extends Model
{
    // If your table name is not "categories_modles", define it explicitly
    protected $table = 'categories'; // Recommended: change table name accordingly

    // Mass-assignable fields
    protected $fillable = ['name', 'status'];
}
