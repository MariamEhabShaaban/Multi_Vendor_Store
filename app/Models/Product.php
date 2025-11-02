<?php

namespace App\Models;

use App\Models\Scopes\StoreScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;
    protected $fillable =['name','status','description' ,'price','compare_price','category_id','image'];
    

    public static function booted(){
        static::addGlobalScope('store',new StoreScope());
    }

     public function category(){
        return $this->belongsTo(Category::class);
    }

     public function store(){
        return $this->belongsTo(Store::class);
    }

    public function tags(){
        return $this->belongsToMany(Tag::class ,
        'product_tag' ,
        'product_id',
        'tag_id',
        'id',
        'id');
    }
}
