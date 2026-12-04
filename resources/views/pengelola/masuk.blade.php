@extends('kerangka.tata-letak')

@section('title', 'Login Admin')

@section('content')
    <section class="section login-section">
        <div class="container">
            <div class="course-card login-card">
                <header>
                    <h1>Login Admin</h1>
                    <p>Masuk untuk mengelola kursus dan pendaftaran.</p>
                </header>

                <form class="login-form" method="POST" action="{{ route('admin.login.store') }}">
                    @csrf

                    <div>
                        <label for="email">Email admin</label>
                        <input id="email" name="email" type="email"
                            value="{{ old('email') }}"
                            autocomplete="username" maxlength="255" required
                            @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>

                        @error('email')
                            <p id="email-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password">Kata sandi</label>
                        <input id="password" name="password" type="password"
                            autocomplete="current-password" maxlength="72" required
                            @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>

                        @error('password')
                            <p id="password-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="button">Masuk</button>
                </form>
            </div>
        </div>
    </section>
@endsection
