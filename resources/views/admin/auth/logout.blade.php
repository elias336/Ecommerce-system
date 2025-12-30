@extends('layouts.admin')

@section('title', 'Logging Out')

@section('content')
<style>
    body {
        background: #f0f4f8;
        font-family: Arial, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .logout-box {
        text-align: center;
        background: white;
        padding: 30px 25px;
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        animation: fadeIn 1s ease-in-out;
    }

    .logout-box h2 {
        font-size: 1.8rem;
        color: #1f2937;
        margin-bottom: 15px;
    }

    .logout-box p {
        font-size: 16px;
        color: #4b5563;
        margin-bottom: 20px;
    }

    .spinner {
        border: 4px solid #f3f3f3;
        border-top: 4px solid #3b82f6;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        margin: 0 auto;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @keyframes fadeIn {
        0% { opacity: 0; transform: translateY(-10px); }
        100% { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="logout-box">
    <h2>Logging Out</h2>
    <p>Please wait, you are being logged out...</p>
    <div class="spinner"></div>

    <!-- Logout form -->
    <form id="logoutForm" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
        @csrf
        <button type="submit">Logout</button>
    </form>
</div>

<script>
    // Automatically submit the logout form after 1 second
    setTimeout(function() {
        document.getElementById('logoutForm').submit();
    }, 1000);
</script>

@endsection
