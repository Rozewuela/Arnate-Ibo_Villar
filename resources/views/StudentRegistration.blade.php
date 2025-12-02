<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Minimalist Signup</title>

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
        background: #f5f6fa;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .container {
        width: 100%;
        max-width: 420px;
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }

    h2 {
        margin: 0 0 10px;
        font-size: 20px;
        text-align: center;
    }

    label {
        font-size: 14px;
        color: #555;
        margin-bottom: 5px;
        display: block;
    }

    input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 6px;
        margin-bottom: 12px;
        font-size: 14px;
    }

    .row {
        display: flex;
        gap: 10px;
    }

    button {
        width: 100%;
        padding: 12px;
        background: #1a1a1a;
        border: none;
        color: white;
        font-size: 15px;
        border-radius: 6px;
        cursor: pointer;
        margin-top: 5px;
    }

    .note {
        text-align: center;
        margin-top: 10px;
        font-size: 13px;
        color: #444;
    }
</style>

</head>
<body>

<div class="container">
    <h2>Create Account</h2>

    {{-- Success Message --}}
@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
{{-- Validation Errors --}}
@if ($errors->any())
<div class="alert alert-danger">
<ul class="mb-0">
@foreach ($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

    <form action="{{route('student.register') }}" method="POST">
        @csrf

         <div>
                <label>Student ID</label>
                <input type="text"  pattern="[0-9]*" name="students_id" value="{{ old ('students_id')}}" required>
            </div>

        <div class="row">
            
            
            <div style="flex: 1;">
                <label>First Name</label>
                <input type="text" name="firstname" value="{{ old ('firstname')}}" required>
            </div>

            <div style="flex: 1;">
                <label>Last Name</label>
                <input type="text" name="lastname" value="{{ old ('lastname')}}" required>
            </div>
        </div>

        <label>CSPC Email (Will serve as your username)</label>
        <input type="email" name="email" value="{{ old ('email')}}"required pattern=".+@my\.cspc\.edu\.ph" placeholder="name@cspc.edu.ph">

        <label>Password</label>
        <input type="password" name="password" value="{{ old ('password')}}" id="pwd"
               required
               minlength="8"
               pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\W).{8,}"
               title="Must contain uppercase, lowercase, symbol, and at least 8 characters">

       

        <button type="submit" >Create Account</button>

        <p class="note">Save your info for next Log In.</p>

         <p style="text-align: center;">Already have an account? <a href="{{ route('student.login') }}">Click Here</a></p>
      

    </form>
</div>

</body>
</html>
