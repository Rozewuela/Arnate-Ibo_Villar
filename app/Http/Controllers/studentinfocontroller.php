<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\student_info;
use Illuminate\Support\Str;

class studentinfocontroller extends Controller
{
    public function index(){
        return view('StudentLogInPage');
    }

    public function register_student(){
          return view('StudentRegistration');

    }

    public function studentinfo_save(Request $request){

        // Validate input

        $request->validate([
            'students_id'=>'required|string|max:15',
            'firstname'=>'required|string|max:255',
            'lastname'=>'required|string|max:255',
            'email'=>'required|string|max:255',
            'password'=>'required|string|max:255'

        ]);


        // Save to database
        student_info::create([
            'students_id'=>$request->students_id,
            'firstname'=>$request->firstname,
            'lastname'=>$request->lastname,
            'email'=>$request->email,
            'password'=>$request->password,
  

        ]);
        return redirect()->route('student.register')->with('success','Student Information addedd successfuly');

    }

    public function authenticate(Request $request)
{
    // Validation
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string', 
    ]);

    // 2. the info
    $user = student_info::where('email', $request->email)->first(); 
    // Authentication Check
    if ($user && $request->password === $user->password) { 
        
        //Successful Login Actions:
    
        session()->flash('success', 'Welcome back, ' . $user->firstname . '!');
        
        //Redirect to the user's home page
        return redirect()->route('student.home'); 
        
    } else {
        // Failed Login
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }
}


/*

 public function stalllog(){
        return view('StallLogInPage');
    }

    public function register_stall(){
          return view('StallRegistration');

    }

  



*/
   
   
   
   
   
   
   
   
   
   
    // public function product_man
  // ge(){
   //     return view('products');
  //  }

  //  public function product_create(){
   //     return view('add_product');
   // }

}
