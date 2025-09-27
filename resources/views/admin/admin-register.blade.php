<!DOCTYPE html> 
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>DevCollab - Admin Sign Up</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ url('/assets/css/authentication/signup.css') }}" />
</head>
<body>
    <form class="signup-form" action="{{url('/admin/register/store') }}" method="POST">
        @csrf

        <h2>Create <a href="{{ url('/') }}" class="logo">Admin Account</a></h2>
        <p>Register a new Admin for DevCollab.</p>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        @if (session('success'))
            <div class="message">{{ session('success') }}</div>
        @endif

        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" placeholder="John Admin" name="name" required />
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="email">Admin Email</label>
            <input type="email" id="email" placeholder="admin@example.com" name="email" required />
            <i class="fas fa-envelope input-icon"></i>
            @error('email') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="password-group">
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" placeholder="••••••••" name="password" required />
                <i class="fas fa-lock input-icon"></i>
                @error('password') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" placeholder="••••••••" name="password_confirmation" required />
                <i class="fas fa-lock input-icon"></i>
                @error('password_confirmation') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>

        {{-- Hidden fields: admin role + active status --}}
        <input type="hidden" name="role" value="admin">
        <input type="hidden" name="status" value="1">

        <button type="submit">Register Admin</button>
        <p class="login-link">Already have an account? <a href="{{ url('/user/login') }}">Login here</a></p>
    </form>
</body>
</html>
