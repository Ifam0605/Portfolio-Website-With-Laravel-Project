<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BlogCategory;

class BlogCategoryController extends Controller
{
    public function AllBlogCategory()
    {
        $blogcategory = BlogCategory::latest()->get();
        return view('admin.blog_category.blogcategory_all', compact('blogcategory'));
    } // End Method

    public function AddBlogCategory()
    {
        return view('admin.blog_category.blogcategory_add');
    } // End Method

    public function StoreBlogcategory(Request $request)
    {
        
        
            BlogCategory::insert([
                'blog_category' => $request->blog_category, 
                
            ]);

            $notification = array(
                'message' => 'Blog Category insert Successfully', 
                'alert-type' => 'success'
            );

            return redirect()->route('all.blog.category')->with($notification);

    }// End Method


    public function EtidBlogcategory($id)
    {

        $blogcategory = BlogCategory::findOrFail($id);
        return view('admin.blog_category.blogcategory_edit',compact('blogcategory'));

    }// ent method

    public function UpdateBlogcategory( Request $request,$id)
    {
        BlogCategory::findOrFail($id)->update([
                'blog_category' => $request->blog_category, 
                
            ]);

            $notification = array(
                'message' => 'Blog Category Updated Successfully', 
                'alert-type' => 'success'
            );

            return redirect()->route('all.blog.category')->with($notification);
    }//End Method

    public function DeleteBlogcategory($id)
    {
        BlogCategory::findOrFail($id)->delete();

        $notification = array(
                'message' => 'Blog Category Delete Successfully', 
                'alert-type' => 'success'
            );

            return redirect()->back()->with($notification);
    }
    
}