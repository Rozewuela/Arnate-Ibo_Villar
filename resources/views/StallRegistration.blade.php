<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stall Partner Registration</title>
    
    <style>
        /* General Setup */
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        /* Card Container */
        .registration-wrapper {
            width: 100%;
            max-width: 500px;
            padding: 20px;
        }

        .register-card {
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        /* Typography */
        .main-title {
            font-size: 24px;
            color: #333;
            text-align: center;
            margin-bottom: 5px;
        }

        .subtitle {
            font-size: 14px;
            color: #666;
            text-align: center;
            margin-bottom: 25px;
        }

        /* --- Row Layout for Side-by-Side Fields --- */
        .row {
            display: flex;
            gap: 15px; /* Space between the two input groups */
            margin-bottom: 18px;
        }

        .row .input-group {
            flex: 1; /* Makes both groups take equal width */
            margin-bottom: 0; /* Clear margin since the row controls it */
        }
        /* ------------------------------------------------ */

        /* Input Groups */
        .input-group {
            margin-bottom: 18px;
        }

        .input-group label {
            font-size: 14px;
            color: #444;
            margin-bottom: 6px;
            display: block;
            font-weight: bold;
        }

        .input-group input[type="text"],
        .input-group input[type="email"],
        .input-group input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 15px;
            transition: border-color 0.3s;
        }

        .input-group input:focus {
            border-color: #5a5a5a;
            outline: none;
        }

        /* File Upload Specific Styles */
        .file-note {
            font-size: 12px;
            color: #888;
            margin-top: -10px;
            margin-bottom: 10px;
        }

        /* Submit Button */
        .submit-btn {
            width: 100%;
            padding: 14px;
            background: #1a1a1a;
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 15px;
            transition: background 0.3s;
        }

        .submit-btn:hover {
            background: #333;
        }

        /* Log In Link */
        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        .login-link a {
            color: #5a5a5a;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="registration-wrapper">
    <div class="register-card">
        
        <h1 class="main-title">Stall Partner Registration</h1>
        <p class="subtitle">Join our E-Menu system and upload your stall details.</p>

          {{-- Success Message --}}
         @if (session('success'))
         <div  style ="text-align: center;color:green" class="alert alert-success">{{ session('success') }}</div>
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

    <br> 
        
        <form action="{{route('stall.register') }}" method="POST" enctype="multipart/form-data">
         @csrf

            <label for="first_name">Contact Person</label>
            <div class="row">
                <div class="input-group">
                    <input type="text" id="first_name" name="firstname" value="{{ old ('firstname')}}" placeholder="First Name" required>
                </div>
                <div class="input-group">
                    <input type="text" id="last_name" name="lastname" value="{{ old ('lastname')}}" placeholder="Last Name" required>
                </div>
            </div>
            
            <div class="input-group">
                <label for="contact_number">Contact Number</label>
                <input type="text" id="contact_number" name="phonenumber" value="{{ old ('phonenumber')}}" placeholder="(e.g., 09xxxxxxxxx)" required>
            </div>

            <div class="input-group">
                <label for="stall_name">Business Name</label>
                <input type="text" id="stall_name" name="stallname" value="{{ old ('stallname')}}" required>
            </div>

            <div class="input-group">
                <label for="email">Primary Email (Used for Login)</label>
                <input type="email" id="email" name="email" value="{{ old ('email')}}" required>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" value="{{ old ('password')}}" required>
            </div>

            <div class="input-group file-upload-group">
                <label for="stall_cover">Stall Cover Photo / Logo</label>
                <br>
                
                <input type="file" id="stall_cover" name="picture_id" required>
            </div>
            
            <button type="submit" class="submit-btn">Register Stall</button>
        </form>

         
      
        <div class="login-link">
            <p>Already Registered? <a href="{{route('stall.login')}}">Log In Here</a></p>
        </div>

    </div>
</div>

</body>
</html>