<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Tag;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\UpdateProductRequest;

class ProductController extends Controller
{
   
    public function index()
    {
        $products = Product::with(['category' , 'store'])->paginate();
        return view('dashboard.products.index',compact('products'));
    }

   
    public function create()
    {
        
    }

    
    public function store(Request $request)
    {
       
    }

   
    public function show(string $id)
    {
       
    }

  
    public function edit(string $id)
    {
       $product = Product::findOrFail($id);
       $categories = Category::select('id','name','status')->get();
       $tags =$product->tags()->pluck('name')->toArray();
       return view('dashboard.products.edit',compact('product','categories','tags')); 
    }

   
    public function update(UpdateProductRequest $request, Product $product)
    {
       $data = $request->except(['tags','_token','_method']);
       $product->update($data);
       $tags = explode(',' , $request->post('tags'));
       $tag_ids =[];
       $saved_tags = Tag::all();
       foreach($tags as $tag_name){
        $slug = Str::slug($tag_name);
        $tag = $saved_tags->where('slug', $slug)->first();
        if(!$tag){
            $tag =Tag::create(
               [ 'name'=>$tag_name,
               'slug' => $slug
               ]
            );
        
        }
        $tag_ids[] = $tag->id; 

       }

       $product->tags()->sync($tag_ids);
       return to_route('products.index')->with('success','Updated Successfully');
    }

   
    public function destroy(string $id)
    {
        
    }
}
