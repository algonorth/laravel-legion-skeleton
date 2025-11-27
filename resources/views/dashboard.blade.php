<x-page1>
    <x-slot name="title">
        · My Account
    </x-slot>

    <x-slot name="css">
        <style>
            hr {
                margin-top: 2.5rem;
            }
        </style>
    </x-slot>

    <x-slot name="content">
        <header>
            <div>
                <h6 id="about">ACCOUNT</h6>
                <h2>Account Settings</h2>
            </div>
        </header>

        <section>
            <grid class="auth">
                <div col="1/1">
                    <card>
                        <grid>

                            <div col="1/1">
                                @if (session('status'))
                                    <div>{{ session('status') }}</div>
                                @endif
                            </div>

                            <div col="1/1">
                                @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updateProfileInformation()))
                                    @include('profile.update-profile-information-form')
                                @endif
                            </div>

                            <div col="1/1">
                                @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                                    @include('profile.update-password-form')
                                @endif
                            </div>

                            <div col="1/1">
                                @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::twoFactorAuthentication()))
                                    @include('profile.two-factor-authentication-form')
                                @endif
                            </div>

                            <!-- <div col="1/1">
                                <p>You are logged in!</p>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <button type="submit">
                                        {{ __('Logout') }}
                                    </button>
                                </form>
                            </div> -->

                        </grid>
                    </card>
                <div>
            </grid>
        </section>
    </x-slot>

    <x-slot name="js">
    </x-slot>
</x-page1>