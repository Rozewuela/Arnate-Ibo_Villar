<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\stall_info;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;


class stallinfocontroller extends Controller
{
     public function stalllog(){
        return view('StallLogInPage');
    }

    public function register_stall(){
          return view('StallRegistration');

    }

    public function stallinfo_save(Request $request){

        // Validate input

        $request->validate([

            'firstname'=>'required|string|max:255',
            'lastname'=>'required|string|max:255',
            'phonenumber'=>'required|string|max:255',
            'stallname'=>'required|string|max:255',
            'email'=>'required|email|min:8|max:255',
            'password'=>'required|string|max:255',
            'picture_id'=>'required|image|mimes:jpeg,png,jpg,jfif|max:2048'

        ]);

        // Handle picture upload

        $filePath = null;

        if($request->hasFile('picture_id')){
            $file = $request->file('picture_id');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
             $file->storeAs('product_image',$fileName,'public');
            $filePath = Storage::url('product_image/' . $fileName);

        }


        // Save to database
        stall_info::create([
        
            'firstname'=>$request->firstname,
            'lastname'=>$request->lastname,
            'phonenumber'=>$request->phonenumber,
            'stallname'=>$request->stallname,
            'email'=>$request->email,
            'password'=>$request->password,
            'picture_id'=>$filePath,
  

        ]);
        return redirect()->route('stall.register')->with('success','Stall Information addedd successfuly');

    }

     public function stallauthenticate(Request $request)
{
    // Validation
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string', 
    ]);

    // 2. the info
    $user = stall_info::where('email', $request->email)->first(); 
    // Authentication Check
    if ($user && $request->password === $user->password) { 
        
        //Successful Login Actions:
    
        session()->flash('success', 'Welcome back, ' . $user->stallname . '!');
        
        //Redirect to the user's home page
        return redirect()->route('stall.home'); 
        
    } else {
        // Failed Login
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }
}



}
