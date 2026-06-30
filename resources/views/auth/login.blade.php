@extends('frontend.layouts.app')

@section('title', 'Login Admin')

@section('hideNavbar')
@endsection

@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <div class="p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex p-3 mb-2">
                    <i class="fa-solid fa-seedling fs-3 text-success"></i>
                </div>
            </div>
            <h2 class="fw-bold mb-1">Selamat Datang</h2
                    <p class="text-muted mb-4">Masuk untuk mengelola data tanaman kebun.</p>

                    @if(session('error'))
                        <div class="alert alert-danger border-0 rounded-3">{{ session('error') }}</div>
                    @endif
                    @if(session('success'))
                        <div class="alert alert-success border-0 rounded-3">{{ session('success') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 rounded-3">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.process') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" value="{{ old('username') }}" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>

                        <button type="submit" class="btn btn-success w-100 rounded-pill py-2">
                            <i class="fa-solid fa-right-to-bracket me-1"></i> Masuk
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-2 text-muted border-top">
                        <small>Demo Login: Uasmiaharmiati / 241011750057</small>
                    </div>

                    <div class="text-center mt-4">
                        <a href="{{ route('home') }}" class="small text-muted"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke beranda</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
