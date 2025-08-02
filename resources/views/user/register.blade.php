<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ isset($user) ? 'Edit' : 'Register' }} User</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">

    <style>

    </style>
</head>
<body>
    <div class="container">
        <h2>{{ isset($user) ? 'Edit' : 'Register' }} User</h2>

        <form method="POST" action="{{ route('register') }}">
            @csrf
            @if(isset($user)) @method('PUT') @endif

            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" value="{{ old('password') }}">
            </div>

            <div class="form-group">
                <label for="is_admin">
                    <input type="checkbox" name="is_admin" value="1" {{ old('is_admin', $user->is_admin ?? false) ? 'checked' : '' }}>
                    Is Admin
                </label>
            </div>

            <button type="submit">{{ isset($user) ? 'Update' : 'Register' }}</button>
        </form>

        <a class="back-link" href="{{ route('login') }}">← Back to Login</a>
    </div>
</body>
</html>
