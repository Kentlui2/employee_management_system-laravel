@extends('layouts.app')

@section('title', 'Add Employee')

@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500&family=Playfair+Display:wght@500&display=swap" rel="stylesheet">

<style>
    .form-wrap * { box-sizing: border-box; }
    .form-wrap { font-family: 'DM Sans', sans-serif; min-height: 100vh; background: #f5f5f2; padding: 32px 24px; }
    .form-inner { max-width: 520px; margin: 0 auto; }

    /* Back link */
    .back-link { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: #888780; text-decoration: none; margin-bottom: 24px; transition: color 0.12s; }
    .back-link:hover { color: #185FA5; text-decoration: none; }
    .back-link svg { width: 14px; height: 14px; }

    /* Page title */
    .form-title { font-family: 'Playfair Display', serif; font-size: 28px; color: #1a1a18; font-weight: 500; }
    .form-subtitle { font-size: 13px; color: #888780; margin-top: 4px; margin-bottom: 28px; }

    /* Card */
    .form-card { background: #fff; border: 0.5px solid #d3d1c7; border-radius: 12px; overflow: hidden; }

    /* Card header */
    .form-card-header { padding: 20px 24px; border-bottom: 0.5px solid #e8e6e0; display: flex; align-items: center; gap: 14px; }
    .form-avatar-placeholder { width: 44px; height: 44px; border-radius: 50%; background: #E6F1FB; border: 0.5px solid #B5D4F4; display: flex; align-items: center; justify-content: center; }
    .form-avatar-placeholder svg { width: 20px; height: 20px; color: #185FA5; }
    .form-card-header-text { font-size: 14px; font-weight: 500; color: #1a1a18; }
    .form-card-header-sub { font-size: 12px; color: #888780; margin-top: 2px; }

    /* Form body */
    .form-body { padding: 24px; display: flex; flex-direction: column; gap: 20px; }

    /* Field */
    .field { display: flex; flex-direction: column; gap: 7px; }
    .field-label { font-size: 12px; font-weight: 500; color: #5F5E5A; letter-spacing: 0.03em; }
    .field-required { color: #E24B4A; margin-left: 2px; }
    .field-input { height: 40px; border-radius: 8px; border: 0.5px solid #d3d1c7; background: #fff; padding: 0 14px; font-size: 14px; color: #1a1a18; font-family: 'DM Sans', sans-serif; outline: none; width: 100%; transition: border-color 0.15s, box-shadow 0.15s; }
    .field-input:hover { border-color: #b4b2a9; }
    .field-input:focus { border-color: #378ADD; box-shadow: 0 0 0 3px #E6F1FB; }
    .field-input::placeholder { color: #b4b2a9; }
    .field-input.has-prefix { padding-left: 32px; }
    .field-input.is-invalid { border-color: #E24B4A; box-shadow: 0 0 0 3px #FCEBEB; }
    .field-prefix-wrap { position: relative; }
    .field-prefix { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 14px; color: #888780; pointer-events: none; font-weight: 500; }
    .field-error { font-size: 11px; color: #A32D2D; }

    /* Name row */
    .name-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    @media (max-width: 480px) { .name-row { grid-template-columns: 1fr; } }

    /* Divider */
    .form-divider { height: 0.5px; background: #e8e6e0; }

    /* Footer */
    .form-footer { padding: 16px 24px; display: flex; align-items: center; justify-content: flex-end; gap: 10px; }
    .btn-cancel { padding: 9px 18px; border-radius: 8px; border: 0.5px solid #d3d1c7; background: transparent; font-size: 13px; color: #5F5E5A; cursor: pointer; font-family: 'DM Sans', sans-serif; text-decoration: none; display: inline-flex; align-items: center; transition: background 0.12s; }
    .btn-cancel:hover { background: #f5f5f2; color: #5F5E5A; text-decoration: none; }
    .btn-save { padding: 9px 20px; border-radius: 8px; border: none; background: #185FA5; font-size: 13px; font-weight: 500; color: #E6F1FB; cursor: pointer; font-family: 'DM Sans', sans-serif; display: inline-flex; align-items: center; gap: 7px; transition: background 0.15s; }
    .btn-save:hover { background: #0C447C; }
    .btn-save svg { width: 14px; height: 14px; }

    /* Unauthorised */
    .unauth { background: #FCEBEB; border-left: 3px solid #E24B4A; border-radius: 0 8px 8px 0; padding: 14px 18px; display: flex; align-items: center; gap: 10px; font-size: 13px; color: #A32D2D; }
    .unauth svg { width: 16px; height: 16px; flex-shrink: 0; }
</style>

<div class="form-wrap">
    <div class="form-inner">

        <a href="{{ route('employees.index') }}" class="back-link">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Employees
        </a>

        <div class="form-title">Add new employee</div>
        <div class="form-subtitle">Fill in the details below to create a record</div>

        @if(auth()->user()->role === 'admin')

            <div class="form-card">

                {{-- Card header --}}
                <div class="form-card-header">
                    <div class="form-avatar-placeholder">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="form-card-header-text">New employee</div>
                        <div class="form-card-header-sub">All fields are required</div>
                    </div>
                </div>

                <form action="{{ route('employees.store') }}" method="POST">
                    @csrf

                    <div class="form-body">

                        {{-- Name --}}
                        <div class="field">
                            <label for="name" class="field-label">
                                Full name <span class="field-required">*</span>
                            </label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name') }}"
                                class="field-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                placeholder="e.g. James Reyes"
                                required
                                autocomplete="name"
                            >
                            @error('name')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Position --}}
                        <div class="field">
                            <label for="position" class="field-label">
                                Position <span class="field-required">*</span>
                            </label>
                            <input
                                type="text"
                                name="position"
                                id="position"
                                value="{{ old('position') }}"
                                class="field-input {{ $errors->has('position') ? 'is-invalid' : '' }}"
                                placeholder="e.g. Senior Developer"
                                required
                            >
                            @error('position')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Salary --}}
                        <div class="field">
                            <label for="salary" class="field-label">
                                Monthly salary <span class="field-required">*</span>
                            </label>
                            <div class="field-prefix-wrap">
                                <span class="field-prefix">₱</span>
                                <input
                                    type="number"
                                    name="salary"
                                    id="salary"
                                    value="{{ old('salary') }}"
                                    step="0.01"
                                    min="0"
                                    class="field-input has-prefix {{ $errors->has('salary') ? 'is-invalid' : '' }}"
                                    placeholder="0.00"
                                    required
                                >
                            </div>
                            @error('salary')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>

                    <div class="form-divider"></div>

                    <div class="form-footer">
                        <a href="{{ route('employees.index') }}" class="btn-cancel">Cancel</a>
                        <button type="submit" class="btn-save">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Save employee
                        </button>
                    </div>

                </form>
            </div>

        @else
            <div class="unauth">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                You don't have permission to add employees.
            </div>
        @endif

    </div>
</div>

@endsection