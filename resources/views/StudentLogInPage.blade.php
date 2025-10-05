@extends('layout')

@section('title', 'Log In ')

@section('extra-css')
<link rel="stylesheet" href="{{ asset('css/StudentLogInPage.css') }}">
@endsection

@section('content')



  <div class="login-container">
    <div class="left-side">
      <h1>WELCOME</h1>

      <div class="input-box">
        <label>
          <img class="icon" src="../images/login/user.png" alt="User Icon"> Username
        </label>
        <input type="text" />
      </div>

      <div class="input-box">
        <label>
          <img class="icon key" src="../images/login/key.png" alt="Key Icon"> Password
        </label>
        <input type="password" />
      </div>

      <button   onclick="window.location.href='{{ route('student.home') }}'" id="space" class="login-btn">LOG IN</button>
    </div>

    <div class="right-side">
      <div class="lock"></div>
    </div>
  </div>


@endsection
