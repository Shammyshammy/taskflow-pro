@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 fw-bold">System Settings</h4>
                <p class="text-muted mb-0">Manage your system configuration</p>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="table-card">
            <form action="{{ route('admin.updatewebinfo') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Hidden fields to prevent null values -->
                <input type="hidden" name="update" value="1">
                <input type="hidden" name="install_type" value="{{ $settings->install_type ?? 'Main' }}">
                <input type="hidden" name="merchant_key" value="{{ $settings->merchant_key ?? '' }}">
                <input type="hidden" name="tawk_to" value="{{ $settings->tawk_to ?? '' }}">
                <input type="hidden" name="site_address" value="{{ $settings->site_address ?? url('/') }}">
                <input type="hidden" name="welcome_message" value="{{ $settings->welcome_message ?? '' }}">
                <input type="hidden" name="whatsapp" value="{{ $settings->whatsapp ?? '' }}">
                <input type="hidden" name="twak" value="{{ $settings->twak ?? '' }}">
                <input type="hidden" name="tido" value="{{ $settings->tido ?? '' }}">
                <input type="hidden" name="trading_winrate" value="{{ $settings->trading_winrate ?? 62 }}">
                <input type="hidden" name="usertheme" value="{{ $settings->usertheme ?? 'dark' }}">
                <input type="hidden" name="purchase_code" value="{{ $settings->purchase_code ?? '' }}">

                <div class="row">
                    <!-- Site Name -->
                    <div class="col-md-6 mb-3">
                        <label for="site_name" class="form-label fw-semibold">Site Name</label>
                        <input type="text" class="form-control @error('site_name') is-invalid @enderror" 
                               id="site_name" name="site_name" value="{{ old('site_name', $settings->site_name ?? 'TaskFlow Pro') }}">
                        @error('site_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Site Title -->
                    <div class="col-md-6 mb-3">
                        <label for="site_title" class="form-label fw-semibold">Site Title</label>
                        <input type="text" class="form-control @error('site_title') is-invalid @enderror" 
                               id="site_title" name="site_title" value="{{ old('site_title', $settings->site_title ?? 'TaskFlow Pro') }}">
                        @error('site_title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="col-12 mb-3">
                        <label for="description" class="form-label fw-semibold">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3">{{ old('description', $settings->description ?? '') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Keywords -->
                    <div class="col-12 mb-3">
                        <label for="keywords" class="form-label fw-semibold">Keywords (comma separated)</label>
                        <input type="text" class="form-control @error('keywords') is-invalid @enderror" 
                               id="keywords" name="keywords" value="{{ old('keywords', $settings->keywords ?? '') }}">
                        @error('keywords')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="col-md-6 mb-3">
                        <label for="contact_email" class="form-label fw-semibold">Contact Email</label>
                        <input type="email" class="form-control @error('contact_email') is-invalid @enderror" 
                               id="contact_email" name="contact_email" value="{{ old('contact_email', $settings->contact_email ?? '') }}">
                        @error('contact_email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Timezone -->
                    <div class="col-md-6 mb-3">
                        <label for="timezone" class="form-label fw-semibold">Timezone</label>
                        <select class="form-select @error('timezone') is-invalid @enderror" id="timezone" name="timezone">
                            <option value="UTC" {{ old('timezone', $settings->timezone ?? 'UTC') == 'UTC' ? 'selected' : '' }}>UTC</option>
                            <option value="Africa/Lagos" {{ old('timezone', $settings->timezone ?? 'UTC') == 'Africa/Lagos' ? 'selected' : '' }}>Africa/Lagos</option>
                            <option value="Africa/Cairo" {{ old('timezone', $settings->timezone ?? 'UTC') == 'Africa/Cairo' ? 'selected' : '' }}>Africa/Cairo</option>
                            <option value="America/New_York" {{ old('timezone', $settings->timezone ?? 'UTC') == 'America/New_York' ? 'selected' : '' }}>America/New_York</option>
                            <option value="America/Los_Angeles" {{ old('timezone', $settings->timezone ?? 'UTC') == 'America/Los_Angeles' ? 'selected' : '' }}>America/Los_Angeles</option>
                            <option value="Europe/London" {{ old('timezone', $settings->timezone ?? 'UTC') == 'Europe/London' ? 'selected' : '' }}>Europe/London</option>
                            <option value="Europe/Berlin" {{ old('timezone', $settings->timezone ?? 'UTC') == 'Europe/Berlin' ? 'selected' : '' }}>Europe/Berlin</option>
                            <option value="Asia/Dubai" {{ old('timezone', $settings->timezone ?? 'UTC') == 'Asia/Dubai' ? 'selected' : '' }}>Asia/Dubai</option>
                            <option value="Asia/Singapore" {{ old('timezone', $settings->timezone ?? 'UTC') == 'Asia/Singapore' ? 'selected' : '' }}>Asia/Singapore</option>
                        </select>
                        @error('timezone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Currency -->
                    <div class="col-md-6 mb-3">
                        <label for="currency" class="form-label fw-semibold">Currency Symbol</label>
                        <input type="text" class="form-control @error('currency') is-invalid @enderror" 
                               id="currency" name="currency" value="{{ old('currency', $settings->currency ?? '$') }}">
                        @error('currency')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Currency Code -->
                    <div class="col-md-6 mb-3">
                        <label for="s_currency" class="form-label fw-semibold">Currency Code</label>
                        <input type="text" class="form-control @error('s_currency') is-invalid @enderror" 
                               id="s_currency" name="s_currency" value="{{ old('s_currency', $settings->s_currency ?? 'USD') }}">
                        @error('s_currency')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Logo Upload -->
                    <div class="col-md-6 mb-3">
                        <label for="logo" class="form-label fw-semibold">Logo</label>
                        <input type="file" class="form-control @error('logo') is-invalid @enderror" 
                               id="logo" name="logo" accept="image/*">
                        @error('logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if(!empty($settings->logo))
                            <small class="text-muted d-block mt-1">Current: {{ $settings->logo }}</small>
                        @endif
                    </div>

                    <!-- Favicon Upload -->
                    <div class="col-md-6 mb-3">
                        <label for="favicon" class="form-label fw-semibold">Favicon</label>
                        <input type="file" class="form-control @error('favicon') is-invalid @enderror" 
                               id="favicon" name="favicon" accept="image/*">
                        @error('favicon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if(!empty($settings->favicon))
                            <small class="text-muted d-block mt-1">Current: {{ $settings->favicon }}</small>
                        @endif
                    </div>

                    <!-- Submit -->
                    <div class="col-12">
                        <hr>
                        <div class="d-flex gap-2 justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Save Settings
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection