<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .register-container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
            text-align: center;
        }

        h2 {
            margin-bottom: 10px;
            color: #333;
        }

        p.subtitle {
            color: #777;
            margin-bottom: 25px;
            font-size: 14px;
        }


        input, select {
            width: 100%;
            padding: 12px 15px;
            margin: 10px 0;
            display: inline-block;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box; 
            font-size: 16px;
            transition: border-color 0.3s;
            background-color: #fff;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #4A90E2;
        }


        button {
            width: 100%;
            background-color: #4A90E2;
            color: white;
            padding: 12px;
            margin: 15px 0 10px 0;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #357ABD;
        }


        .alert-error {
            background-color: #fde8e8;
            color: #c81e1e;
            border: 1px solid #f8b4b4;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: left;
        }

        ul {
            margin: 0;
            padding-left: 20px;
        }

        .login-link {
            display: inline-block;
            margin-top: 10px;
            text-decoration: none;
            color: #4A90E2;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="register-container">
        <h2>Create Account</h2>
        <p class="subtitle">Join us by filling out the form below</p>

        @if ($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <input type="text" name="name" placeholder="Full Name" value="{{ old('name') }}">
            
            <input type="email" name="email" placeholder="Email Address" value="{{ old('email') }}">
            
            <input type="password" name="password" placeholder="Password (min. 6 chars)">
            
            <input type="password" name="password_confirmation" placeholder="Confirm Password">
            
            <select name="role" required>
                <option value="" disabled {{ old('role') ? '' : 'selected' }}>Select your role</option>
                <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>Customer</option>
                <option value="shop_owner" {{ old('role') == 'shop_owner' ? 'selected' : '' }}>Shop Owner</option>
                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
            
            <button type="submit">Register</button>
        </form>

        <p style="color: #888; font-size: 14px; margin-top: 20px;">
            Already have an account? 
            <a href="{{ route('login') }}" class="login-link">Login here</a>
        </p>
    </div>

</body>
</html>