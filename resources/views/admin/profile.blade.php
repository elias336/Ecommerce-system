@extends('layouts.admin')

@section('title', 'My Profile')
@section('page-title', 'My Profile')

@section('content')

<style>
/* ===========================
   GLOBAL VARIABLES
=========================== */
:root {
    --primary: #4f46e5;
    --primary-dark: #3730a3;
    --secondary: #0ea5e9;
    --success: #22c55e;
    --danger: #ef4444;
    --warning: #f59e0b;
    --dark: #0f172a;
    --light: #f8fafc;
    --muted: #94a3b8;
    --glass-bg: rgba(255,255,255,0.85);
    --glass-border: rgba(255,255,255,0.25);
    --radius-xl: 20px;
}

/* ===========================
   PAGE BACKGROUND
=========================== */
.profile-page {
    min-height: 100vh;
    padding: 40px 20px;
    background:
        radial-gradient(circle at top left, rgba(79,70,229,.15), transparent 40%),
        radial-gradient(circle at bottom right, rgba(14,165,233,.15), transparent 40%),
        linear-gradient(135deg, #eef2ff, #f8fafc);
}

/* ===========================
   HEADER SECTION
=========================== */
.profile-header {
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    border-radius: var(--radius-xl);
    padding: 40px;
    color: #fff;
    box-shadow: 0 20px 40px rgba(0,0,0,.15);
    position: relative;
    overflow: hidden;
}

.profile-header::after {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 500px;
    height: 500px;
    background: rgba(255,255,255,0.15);
    border-radius: 50%;
}

.profile-header h1 {
    font-size: 2.2rem;
    font-weight: 700;
}

.profile-header p {
    opacity: .9;
    max-width: 600px;
}

/* ===========================
   GLASS CARD
=========================== */
.glass-card {
    background: var(--glass-bg);
    backdrop-filter: blur(14px);
    border: 1px solid var(--glass-border);
    border-radius: var(--radius-xl);
    box-shadow: 0 25px 50px rgba(0,0,0,.1);
}

/* ===========================
   AVATAR
=========================== */
.avatar-wrapper {
    position: relative;
    width: 180px;
    height: 180px;
    margin: auto;
}

.avatar-wrapper img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
    border: 6px solid #fff;
    box-shadow: 0 10px 30px rgba(0,0,0,.2);
}

.avatar-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,.5);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    opacity: 0;
    transition: .3s;
    cursor: pointer;
}

.avatar-wrapper:hover .avatar-overlay {
    opacity: 1;
}

/* ===========================
   TABS
=========================== */
.profile-tabs {
    display: flex;
    gap: 10px;
    border-bottom: 2px solid #e5e7eb;
}

.profile-tab {
    padding: 12px 20px;
    border-radius: 12px 12px 0 0;
    cursor: pointer;
    font-weight: 600;
    color: var(--muted);
}

.profile-tab.active {
    background: var(--light);
    color: var(--primary);
    border-bottom: 3px solid var(--primary);
}

/* ===========================
   FORM
=========================== */
.form-floating > label {
    color: var(--muted);
}

.form-control,
.form-select {
    border-radius: 14px;
    padding: 1rem;
}

.form-control:focus,
.form-select:focus {
    box-shadow: 0 0 0 4px rgba(79,70,229,.15);
    border-color: var(--primary);
}

/* ===========================
   BUTTONS
=========================== */
.btn-gradient {
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    color: #fff;
    border-radius: 14px;
    padding: 14px 30px;
    font-weight: 600;
    border: none;
}

.btn-gradient:hover {
    opacity: .9;
}

/* ===========================
   ANIMATIONS
=========================== */
.fade-up {
    animation: fadeUp .6s ease both;
}

@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

<div class="profile-page">

    {{-- HEADER --}}
    <div class="profile-header mb-5 fade-up">
        <h1>My Profile</h1>
        <p>Manage your personal information, profile image, security settings, and preferences.</p>
    </div>

    {{-- ALERTS --}}
    @if ($errors->any())
        <div class="alert alert-danger shadow-sm mb-4">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success shadow-sm mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        {{-- LEFT --}}
        <div class="col-lg-4 mb-4">
            <div class="glass-card p-4 text-center fade-up">
                <div class="avatar-wrapper mb-3">
                    <img src="{{ $admin->avatar ? asset('storage/'.$admin->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($admin->name) }}" id="avatarPreview">
                    <div class="avatar-overlay">
                        <i class="fas fa-camera fa-2x"></i>
                    </div>
                </div>

                <h4 class="fw-bold">{{ $admin->name }}</h4>
                <p class="text-muted mb-1">{{ $admin->email }}</p>
                <span class="badge bg-primary">{{ ucfirst(str_replace('_',' ', $admin->role)) }}</span>

                <hr>

                <p class="text-muted small">
                    Member since {{ $admin->created_at->format('M Y') }}
                </p>
            </div>
        </div>

        {{-- RIGHT --}}
        <div class="col-lg-8">
            <div class="glass-card p-4 fade-up">

                {{-- TABS --}}
                <div class="profile-tabs mb-4">
                    <div class="profile-tab active" data-tab="profile">Profile Info</div>
                    <div class="profile-tab" data-tab="security">Security</div>
                    <div class="profile-tab" data-tab="preferences">Preferences</div>
                </div>

                <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- PROFILE TAB --}}
                    <div class="tab-content" id="profile">
                        <div class="row g-3">
                            <div class="col-md-6 form-floating">
                                <input type="text" class="form-control" name="name" value="{{ old('name', $admin->name) }}" required>
                                <label>Name</label>
                            </div>

                            <div class="col-md-6 form-floating">
                                <input type="email" class="form-control" name="email" value="{{ old('email', $admin->email) }}" required>
                                <label>Email</label>
                            </div>

                            <div class="col-md-6 form-floating">
                                <input type="text" class="form-control" name="phone" value="{{ old('phone', $admin->phone) }}">
                                <label>Phone</label>
                            </div>

                            <div class="col-md-6 form-floating">
                                <select class="form-select" name="role">
                                    <option value="admin" {{ $admin->role=='admin'?'selected':'' }}>Admin</option>
                                    <option value="super_admin" {{ $admin->role=='super_admin'?'selected':'' }}>Super Admin</option>
                                    <option value="moderator" {{ $admin->role=='moderator'?'selected':'' }}>Moderator</option>
                                </select>
                                <label>Role</label>
                            </div>

                            <div class="col-12 form-floating">
                                <textarea class="form-control" style="height:120px" name="address">{{ old('address', $admin->address) }}</textarea>
                                <label>Address</label>
                            </div>

                            <div class="col-12">
                                <label class="fw-bold mb-2">Profile Image</label>
                                <input type="file" class="form-control" name="avatar" id="avatarInput">
                                <small class="text-muted">PNG, JPG up to 5MB</small>
                            </div>
                        </div>
                    </div>

                    {{-- SECURITY TAB --}}
                    <div class="tab-content d-none" id="security">
                        <div class="row g-3">
                            <div class="col-md-6 form-floating">
                                <input type="password" class="form-control">
                                <label>New Password</label>
                            </div>
                            <div class="col-md-6 form-floating">
                                <input type="password" class="form-control">
                                <label>Confirm Password</label>
                            </div>
                        </div>
                    </div>

                    {{-- PREFERENCES TAB --}}
                    <div class="tab-content d-none" id="preferences">
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" checked>
                            <label class="form-check-label">Email Notifications</label>
                        </div>

                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox">
                            <label class="form-check-label">Dark Mode</label>
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button class="btn btn-gradient">
                            <i class="fas fa-save me-2"></i> Save Changes
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

<script>
/* TABS */
document.querySelectorAll('.profile-tab').forEach(tab=>{
    tab.addEventListener('click', ()=>{
        document.querySelectorAll('.profile-tab').forEach(t=>t.classList.remove('active'));
        tab.classList.add('active');

        document.querySelectorAll('.tab-content').forEach(c=>c.classList.add('d-none'));
        document.getElementById(tab.dataset.tab).classList.remove('d-none');
    });
});

/* AVATAR PREVIEW */
document.getElementById('avatarInput')?.addEventListener('change', e=>{
    const file = e.target.files[0];
    if(file){
        document.getElementById('avatarPreview').src = URL.createObjectURL(file);
    }
});
</script>

@endsection
