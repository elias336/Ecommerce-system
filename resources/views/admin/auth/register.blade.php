{{-- @extends('layouts.admin')

@section('title', 'Admin Register')

@section('content')

<style>
    body {
        background: #f0f4f8; /* light gray background */
        font-family: Arial, sans-serif;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .auth-form {
        max-width: 400px;
        width: 100%;
        background: white;
        padding: 30px 25px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .auth-form h2 {
        text-align: center;
        font-size: 1.8rem;
        font-weight: 700;
        color: #1f2937; /* dark gray */
        margin-bottom: 20px;
    }

    .auth-form label {
        font-weight: 600;
        margin-bottom: 5px;
        display: block;
        color: #374151; /* gray-700 */
    }

    .auth-form input[type="text"],
    .auth-form input[type="email"],
    .auth-form input[type="password"] {
        width: 100%;
        padding: 10px 12px;
        margin-bottom: 15px;
        border: 1px solid #d1d5db; /* gray-300 */
        border-radius: 6px;
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    .auth-form input:focus {
        outline: none;
        border-color: #10b981; /* green-500 */
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
    }

    .auth-form button {
        width: 100%;
        background-color: #10b981; /* green-600 */
        color: white;
        padding: 10px 0;
        font-size: 16px;
        font-weight: 600;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .auth-form button:hover {
        background-color: #059669; /* green-700 */
    }

    .auth-form .error-message {
        background-color: #fee2e2; /* red-100 */
        color: #b91c1c; /* red-700 */
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 15px;
        text-align: center;
        font-weight: 600;
    }

    .auth-form p {
        text-align: center;
        margin-top: 15px;
        color: #6b7280; /* gray-500 */
    }

    .auth-form a {
        color: #3b82f6;
        text-decoration: none;
        font-weight: 600;
    }

    .auth-form a:hover {
        text-decoration: underline;
    }
</style>

<div class="auth-form">

    <h2>Admin Register</h2>

    @if(session('error'))
        <div class="error-message">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('admin.register.post') }}" method="POST">
        @csrf

        <!-- Name -->
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Name" required>

        <!-- Email -->
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>

        <!-- Password -->
        <label>Password</label>
        <input type="password" name="password" placeholder="Create password" required>

        <!-- Confirm Password -->
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" placeholder="Confirm password" required>

        <!-- Register Button -->
        <button type="submit">
            Register
        </button>
    </form>

    <p>
        Already registered? 
<a href="{{ route('admin.logout') }}">Logout</a>
    </p>

</div>

@endsection --}}
