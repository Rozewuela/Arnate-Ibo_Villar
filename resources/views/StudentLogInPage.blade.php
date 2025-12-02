@extends('layout')

@section('title', 'Log In ')

@section('extra-css')
<link rel="stylesheet" href="{{ asset('css/StudentLogInPage.css') }}">
@endsection

@section('content')



  <div class="login-container">
      

    <div class="left-side">
      <h1>Welcome, Student</h1>

      {{-- Success Message --}}

      @if (session('success'))

      <div style="color: green; text-align:center;" class="alert alert-success">{{ session('success') }}</div>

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

      <form method="POST" action="{{route('student.submit') }}">
        @csrf

      <div class="input-box">
        <label>
          <img class="icon" src="../images/login/user.png" alt="User Icon"> Username
        </label>
        <input type="text" name="email"  value="{{ old('email') }}"required />

        
      </div>

      <div class="input-box">
        <label>
          <img class="icon key" src="../images/login/key.png" alt="Key Icon"> Password
        </label>
        <input type="password" name="password" value=""required />
      </div>

      <button type="submit"  id="space" class="login-btn">LOG IN</button>
    </div>
        </form>


    <div class="right-side">
      <div class="lock"></div>
      <p>Don't have an account?</p>
      <a href="{{ route('student.register') }}">Register Here</a>
      
    </div>

    

   
  </div>


@endsection
