<?php

namespace App\Http\Controllers\Dashboard;

use Exception;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Category\StoreRequest;
use App\Http\Requests\Category\UpdateRequest;

class CategoriesController extends Controller
{

    public function index(Request $request)
    {
        $name = $request->name ?? '';
        $status =  $request->status ?? '';
        // $categories = Category::filter($request->query())
        // ->leftjoin('categories as parent','categories.parent_id','parent.id')
        // ->select([
        //     'categories.*',
        //     'parent.name as parent_name'
        // ])
        // ->orderBy('categories.name')->paginate(1);

        $categories = Category::with('parent')->withCount('products')->paginate(3);
        return view('dashboard.categories.index',compact('categories'));
    }


    public function create()
    {
      $parents = Category::pluck('name', 'id');

        $category = new Category();
        return view('dashboard.categories.create',compact('category','parents'));
        
    }


    public function store(StoreRequest $request)
    {
        $data = $request->validated();
        $data['slug']= Str::slug($data['name']);
        $data['image']= $this->uploadImage($request);

        Category::create($data);
        return to_route('categories.index');
    }


    public function show(Category $category)
    {
     
        return view('dashboard.categories.show',compact('category'));
    }


    public function edit(Category $category)
    {
            $parents = Category::where('id', '<>', $category->id)
                   ->pluck('name', 'id');

    
          return view('dashboard.categories.edit',compact('category','parents'));
    }

  
    public function update(UpdateRequest $request, string $id)
    {
        $data = $request->validated();
        try{
           $category = Category::findOrFail($id);
        
            $path= $this->uploadImage($request);
        
        if($request->hasFile('image') && isset($path)){
            
            Storage::disk('public')->delete($category->image??'');
            $data['image']=$path;
        }
        $category->update($data);
        return to_route('categories.index')->with('success','Updated Successfully');
        }
        catch (Exception $e){
            abort(404);
        }


    }


    public function destroy(string $id)
    {
        try{
         $category = Category::findOrFail($id);
         $category->delete();
      
        return to_route('categories.index')->with('success','Deleted Successfully');
        }
        catch (Exception $e){
            abort(404);
        }
    }

     public function trash(Request $request)
    {
        $name = $request->name ?? '';
        $status =  $request->status ?? '';
        $categories = Category::filter($request->query())
        ->leftjoin('categories as parent','categories.parent_id','parent.id')
        ->select([
            'categories.*',
            'parent.name as parent_name'
        ])->onlyTrashed()->orderBy('categories.name')->paginate(1);

        
        return view('dashboard.categories.trash',compact('categories'));
    }

    public function forceDelete($id){
    try{
         $category = Category::onlyTrashed()->findOrFail($id);
         $category->forceDelete();
            if($category->image){
            Storage::disk('public')->delete($category->image);
         }
        return to_route('categories.Trash')->with('success','Deleted Successfully');
        }
        catch (Exception $e){
            abort(404);
        }
    }


    public function restore($id){
         try{
         $category = Category::onlyTrashed()->findOrFail($id);
         $category->restore();
        return to_route('categories.trash')->with('success','Restored Successfully');
        }
        catch (Exception $e){
            abort(404);
        }
    }



  


    protected function uploadImage(Request $request){
          if(!$request->hasFile('image')){
            return;
        }
        
        $file = $request->file('image');
        $path= $file->store('categories','public');
        return $path;
    }
}
