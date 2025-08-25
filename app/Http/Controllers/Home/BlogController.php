<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\BlogCategory;
use Intervention\Image\Facades\Image; //charGpt
use Illuminate\Support\Carbon;

class BlogController extends Controller
{
    public function AllBlog(){

        $blogs = Blog::latest()->get();
        return view('admin.blogs.blogs_all',compact('blogs'));


    }// end method


    public function AddBlog(){

    $categories = BlogCategory::orderBy('blog_category', 'ASC')->get();
    return view('admin.blogs.blogs_add', compact('categories'));

    } // end method


    public function StoreBlog(Request $request){

        $image = $request->file('blog_image');
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension(); 
           
            Image::make($image)->resize(430, 327)->save('upload/blog/'.$name_gen);

            $save_url = 'upload/blog/'.$name_gen; 

            Blog::insert([
                'blog_category_id' => $request->blog_category_id, 
                'blog_title' => $request->blog_title,
                'blog_description' => $request->blog_description,
                'blog_tags' => $request->blog_tags,
                'blog_image' => $save_url,
                'created_at' => Carbon::now(),
            ]);

            $notification = array(
                'message' => 'Blog Inserted Successfully', 
                'alert-type' => 'success'
            );

            return redirect()->route('all.blog')->with($notification);

        }//End Method

        public function EditBlog($id){

        $blogs = Blog::findOrFail($id);
        $categories = BlogCategory::orderBy('blog_category', 'ASC')->get();
        return view('admin.blogs.blogs_edit',compact('blogs','categories'));

         }// ent method

        public function UpdateBlog(Request $request){

            $blog_id = $request->id;

        if ($request->file('blog_image')) {
            $image = $request->file('blog_image');
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension(); 
           
            Image::make($image)->resize(430, 327)->save('upload/blog/'.$name_gen);

            $save_url = 'upload/blog/'.$name_gen; 

            Blog::findOrFail($blog_id)->update([
                'blog_category_id' => $request->blog_category_id, 
                'blog_title' => $request->blog_title,
                'blog_description' => $request->blog_description,
                'blog_tags' => $request->blog_tags,
                'blog_image' => $save_url,
                
            ]);

            $notification = [
                'message' => 'Blog Updated with Image Successfully', 
                'alert-type' => 'success'
            ];

            return redirect()->route('all.blog')->with($notification);

        } else {

            Blog::findOrFail($blog_id)->update([
                'blog_category_id' => $request->blog_category_id, 
                'blog_title' => $request->blog_title,
                'blog_description' => $request->blog_description,
                'blog_tags' => $request->blog_tags,
               
            ]);

            $notification = array(
                'message' => 'Blog Updated without Image Successfully', 
                'alert-type' => 'success'
            );

             return redirect()->route('all.blog')->with($notification);
        } // End Else

    } // End Method


    public function DeleteBlog($id){

        $blogs = Blog::findOrFail($id);
        $img = $blogs->blog_image;
        unlink($img);

        Blog::findOrFail($id)->delete();

        $notification = array(
                'message' => 'Blog Delete Successfully', 
                'alert-type' => 'success'
            );

            return redirect()->back()->with($notification);

        } // End method

         
        public function BlogDetails($id){

            $allblogs = Blog::latest()->limit(5)->get();
            $categories = BlogCategory::orderBy('blog_category', 'ASC')->get();
            $blogs = Blog::findOrFail($id);
            return view ('frontend.blog_details',compact('blogs','allblogs','categories'));

        }// End method
    
        public function CategoryBlog($id){

            $blogpost = Blog::where('blog_category_id',$id)->orderby('id','DESC')->get();
            $allblogs = Blog::latest()->limit(5)->get();
            $categories = BlogCategory::orderBy('blog_category', 'ASC')->get();
            $categoryname = BlogCategory::findOrFail($id);
            return view('frontend.cat_blog_detils',compact('blogpost','allblogs','categories','categoryname'));

        }// End method

        public function HomeBlog(){

            $categories = BlogCategory::orderBy('blog_category', 'ASC')->get();
            $allblogs = Blog::latest()->paginate(3);
            return view('frontend.blog',compact('allblogs','categories'));
        }


}
