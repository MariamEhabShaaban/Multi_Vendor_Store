<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory,SoftDeletes;
    
    protected $fillable =[
        'name',
        'description',
        'parent_id',
        'image',
        'slug'
    ];


    public static function scopeFilter(Builder $query,$filter){
        $name= $filter['name']??'';
        $status = $filter['status']??'';

        if($name){
            $query->where('categories.name','LIKE',"%{$name}%");
        }

         if($status){
            $query->where('categories.status',$status);
        }

    }

    public function products(){
        return $this->hasMany(Product::class);
    }

    public function parent(){
        return $this->belongsTo(Category::class,'parent_Id','id');
    }

 
}
