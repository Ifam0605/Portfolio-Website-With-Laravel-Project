<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\About;
use App\Models\MultiImage;
use Intervention\Image\Facades\Image; //chat gpt code
use Carbon\Carbon; //chat gpt code



class AboutController extends Controller
{
    public function AboutPage()
    {
        $aboutpage = About::find(1);
        return view('admin.about_page.about_page_all', compact('aboutpage'));
    } // End Method 

     public function UpdateAbout(Request $request)
    {
        $about_id = $request->id;

        if ($request->file('about_image')) {
            $image = $request->file('about_image');
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension(); 
           
            Image::make($image)->resize(523, 605)->save('upload/home_about/'.$name_gen);

            $save_url = 'upload/home_about/'.$name_gen; 

            About::findOrFail($about_id)->update([
                'titel' => $request->titel, 
                'short_titel' => $request->short_titel,
                'short_description' => $request->short_description,
                'long_description' => $request->long_description,
                'about_image' => $save_url,
            ]);

            $notification = [
                'message' => 'About Page Updated with Image Successfully', 
                'alert-type' => 'success'
            ];

            return redirect()->back()->with($notification);
        } else {
            About::findOrFail($about_id)->update([
                'titel' => $request->titel, 
                'short_titel' => $request->short_titel,
                'short_description' => $request->short_description,
                'long_description' => $request->long_description,
            ]);

            $notification = [
                'message' => 'About Page Updated without Image Successfully', 
                'alert-type' => 'success'
            ];

            return redirect()->back()->with($notification);
        } // End Else
    } // End Method

    public function HomeAbout(){
        $aboutpage = About::find(1);
        return view('frontend.about_page',compact('aboutpage'));
    }// End Method

    public function AboutMultiImage(){

        return view('admin.about_page.multimage');


    }// End Method

    public function StoreMultiImage(Request $request)
{
    $images = $request->file('multi_image');
    
    foreach ($images as $multi_image) {
        $name_gen = hexdec(uniqid()).'.'.$multi_image->getClientOriginalExtension(); 
       
        Image::make($multi_image)->resize(220, 220)->save('upload/multi_image/'.$name_gen);

        $save_url = 'upload/multi_image/'.$name_gen; 

        MultiImage::insert([
            'multi_image' => $save_url,
            'created_at' => Carbon::now()
        ]);

    } // end for the forech

    $notification = [
        'message' => 'Multi Image Inserted Successfully', 
        'alert-type' => 'success'
    ];

    return redirect()->route('all.multi.image')->with($notification);

    } // End Method 

    public function AllMultiImage() {

        $allMultiImage = MultiImage::all();
        return view ('admin.about_page.all_multiimage',compact ('allMultiImage'));

    } // End Method 

    public function EditMultiImage($id){

        $multiImage = MultiImage::findOrFail($id);
        return view('admin.about_page.edit_multi_image',compact('multiImage'));


    }// End Method 

    public function UpdatMultiImage(Request $request){

        $multi_image_id = $request->id;

        if ($request->file('multi_image')) {
            $image = $request->file('multi_image');
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension(); 
           
            Image::make($image)->resize(220, 220)->save('upload/multi_image/'.$name_gen);

            $save_url = 'upload/multi_image/'.$name_gen; 

            MultiImage::findOrFail($multi_image_id)->update([
            
                'multi_image' => $save_url,
            ]);

            $notification = [
                'message' => 'Multi Image Successfully', 
                'alert-type' => 'success'
            ];

            return redirect()->route('all.multi.image')->with($notification);
        } 


    }// end code

    public function DeleteMultiImage($id){

        $multi = MultiImage::findOrFail($id);
        $img = $multi->multi_image;
        unlink($img);

        MultiImage::findOrFail($id)->delete();

        $notification = array(
                'message' => 'Multi Image Delete Successfully', 
                'alert-type' => 'success'
            );

            return redirect()->route('all.multi.image')->with($notification);

        }



}












