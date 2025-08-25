<?php 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function logout()
    {
        Auth::logout();

        $notification = array(
            'message' => 'User Logout Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('login')->with($notification);
    }

    public function profile()
    {
    // Add authentication check
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $adminData = Auth::user(); // Simplified - no need to find() again
    return view('admin.admin_profile_view', compact('adminData'));
    }

    public function EditProfile()
    {
        $id = Auth::user()->id;
        $editData = User::find($id);
        return view('admin.admin_profile_edit', compact('editData')); 
    }

    public function storeProfile(Request $request)
    {
        $id = Auth::user()->id;
        $data = User::find($id);
        $data->name = $request->name;
        $data->email = $request->email;
        $data->username = $request->username;

        if($request->file('profile_image')) {
            $file = $request->file('profile_image');
            $filename = date('YmdHi').$file->getClientOriginalName(); 

            @unlink(public_path('upload/admin_images/'.$data->profile_image));
            
            // Delete old image if exists
            if($data->profile_image) {
                $oldImagePath = public_path('upload/admin_images/'.$data->profile_image);
                if(file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            
            $file->move(public_path('upload/admin_images'), $filename);
            $data->profile_image = $filename;
        }
        
        $data->save();

        $notification = array(
            'message' => 'Admin Profile Updated Successfully', // Fixed message text
            'alert-type' => 'success' // Changed to success for consistency
        );

        return redirect()->route('admin.profile')->with($notification);
    }

    public function ChangePassword()
    {
        return view('admin.admin_change_password');
    }

    public function UpdatePassword(Request $request)
    {   
        $validateData = $request->validate([
            'oldpassword' => 'required',
            'newpassword' => 'required',
            'confirm_password' => 'required|same:newpassword',
        ]);

        $hashedPassword = Auth::user()->password; // Renamed variable for clarity

        if(Hash::check($request->oldpassword, $hashedPassword)) {
            $user = User::find(Auth::id());
            $user->password = bcrypt($request->newpassword);
            $user->save(); 

            $notification = array( // Added notification array
                'message' => 'Password Updated Successfully',
                'alert-type' => 'success'
            );
            return redirect()->back()->with($notification);
        } else {
            $notification = array( // Added notification array
                'message' => 'Old Password Does Not Match',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }
    }
} 