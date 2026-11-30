@extends('layouts.app')

@section('title', 'Admin Login | ' . config('barkalin.name'))
@section('body_class', 'page-inner page-login')

@section('content')
<section class="section" style="min-height: 80vh; display: flex; align-items: center; justify-content: center; background: #0f1416;">
    <div style="width: 100%; max-width: 440px; margin: 0 auto; padding: 40px 32px; background: #181d20; border-radius: 8px; border: 1px solid rgba(255,255,255,0.08); box-shadow: 0 20px 40px rgba(0,0,0,0.4);">
        <div style="text-align: center; margin-bottom: 28px;">
            <span class="eyebrow" style="color: var(--color-gold); font-size: 0.8rem; letter-spacing: 0.1em;">INTERNAL PORTAL</span>
            <h1 style="color: #fff; font-size: 1.8rem; margin: 8px 0 0;">Admin Login</h1>
            <p style="color: #8b9296; font-size: 0.9rem; margin-top: 6px;">Masuk untuk mengelola data website Barkalin</p>
        </div>

        @if ($errors->any())
            <div style="background: rgba(220, 53, 69, 0.15); border-left: 3px solid #dc3545; color: #ff6b6b; padding: 12px 16px; border-radius: 4px; margin-bottom: 20px; font-size: 0.88rem;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="/login" method="POST">
            @csrf

            <div style="margin-bottom: 20px;">
                <label for="email" style="display: block; color: #d1d5db; font-size: 0.88rem; margin-bottom: 8px; font-weight: 500;">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="admin@barkalin.com"
                    style="width: 100%; padding: 12px 14px; background: #121517; border: 1px solid rgba(255,255,255,0.12); border-radius: 4px; color: #fff; font-size: 0.95rem; box-sizing: border-box;"
                >
            </div>

            <div style="margin-bottom: 26px;">
                <label for="password" style="display: block; color: #d1d5db; font-size: 0.88rem; margin-bottom: 8px; font-weight: 500;">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    placeholder="••••••••"
                    style="width: 100%; padding: 12px 14px; background: #121517; border: 1px solid rgba(255,255,255,0.12); border-radius: 4px; color: #fff; font-size: 0.95rem; box-sizing: border-box;"
                >
            </div>

            <button
                type="submit"
                class="btn btn--gold"
                style="width: 100%; padding: 13px; font-weight: 600; font-size: 0.95rem; border-radius: 4px; cursor: pointer; justify-content: center;"
            >
                Masuk ke Dashboard
            </button>
        </form>
    </div>
</section>
@endsection
