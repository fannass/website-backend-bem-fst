<?php

use App\Livewire\Forms\LoginForm;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('admin.layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: RouteServiceProvider::HOME, navigate: true);
    }
}; ?>

<div class="wrapper vh-100">
    <div class="align-items-center h-100">
        <form class="col-lg-3 col-md-4 col-10 mx-auto text-center" wire:submit="login" style="top: 100px">
            @if (session('status'))
                <div class="alert alert-success alert-dismissible">
                    {{ session('status') }}
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible">
                    <strong>
                        {!! implode('<br/>', $errors->all('<span>:message</span>')) !!}
                    </strong>
                </div>
            @endif
            @csrf
            <a class="navbar-brand mx-auto mt-2 flex-fill text-center" href="">
                <img src="{{ asset('assets/images/logo_bem.png') }}" alt="BEM Logo" class="navbar-brand-img brand-md" style="max-width: 120px; height: auto;">
            </a>
            <h1 class="h6 mb-3">{{ __('Sign in') }}</h1>
            <div class="form-group">
                <label for="inputEmail" class="sr-only">{{ __('Email') }}</label>
                <input type="email" wire:model="form.email" id="inputEmail" class="form-control form-control-lg" placeholder="Email address" value="admin@mail.com" required autofocus>
            </div>
            <div class="form-group">
                <label for="inputPassword" class="sr-only">{{ __('Password') }}</label>
                <input type="password" wire:model="form.password" id="inputPassword" class="form-control form-control-lg" placeholder="Password" value="" required autocomplete="current-password">
            </div>
            <div class="checkbox mb-3">
                <label>
                    <input type="checkbox" value="remember-me" wire:model="form.remember"> {{ __('Remember me') }}
                </label>
            </div>
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('password.request') }}" wire:navigate>
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <button class="btn btn-lg btn-primary btn-block" type="submit">{{ __('Log in') }}</button>
            {{-- Register disabled - Single admin only --}}
            {{-- <a class="btn btn-lg btn-primary btn-block" href="{{ route('register') }}" wire:navigate="true">{{ __('Sign up') }}</a> --}}

            <p class="mt-5 mb-3 text-muted">© {{ date('Y') }}</p>
        </form>
    </div>
</div>
