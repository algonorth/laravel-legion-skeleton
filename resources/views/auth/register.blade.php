<x-page0>
    <section>
        <grid class="auth">
            <div col="1/1">

                <a href="/"><img src="{{ asset('logo/legion-icon-logo.png') }}" style="display: block; margin: 0 auto; padding: 1.5rem;" width="200px" alt="legion icon logo"></a>

                <card>
                    <grid>

                        <div col="1/1">
                            <h2>Create new account</h2>
                        </div>

                        @if ($errors->any())
                            <div col="1/1">
                                <div>{{ __('Whoops! Something went wrong.') }}</div>

                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div col="1/1">
                                <label>{{ __('Name') }}</label>
                                <input type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" />
                            </div>

                            <div col="1/1">
                                <label>{{ __('Email') }}</label>
                                <input type="email" name="email" value="{{ old('email') }}" required />
                            </div>

                            <div col="1/1">
                                <label>{{ __('Password') }}</label>
                                <input type="password" name="password" required autocomplete="new-password" />
                            </div>

                            <div col="1/1">
                                <label>{{ __('Confirm Password') }}</label>
                                <input type="password" name="password_confirmation" required autocomplete="new-password" />
                            </div>

                            <div col="1/1">
                                <button type="submit">Create New Account</button>
                            </div>
                        </form>

                    </grid>
                </card>

                <p>
                    Already have an account? <a href="{{ route('login') }}">Sign In</a>
                </p>

            </div>
        </grid>
    </section>
</x-page0>
