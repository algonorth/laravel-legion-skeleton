<x-page0>
    <section>
        <grid class="auth">
            <div col="1/1">

                <a href="/"><img src="{{ asset('logo/legion-icon-logo.png') }}" style="display: block; margin: 0 auto; padding: 1.5rem;" width="200px" alt="legion icon logo"></a>
                
                <card>
                    <grid>

                        <div col="1/1">
                            <h2>Login to your account</h2>
                        </div>

                        @if (session('status'))
                            <div col="1/1">
                                {{ session('status') }}
                            </div>
                        @endif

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

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            
                            <div col="1/1">
                                <label>{{ __('Email') }}</label>
                                <input type="email" name="email" value="{{ old('email') }}" required autofocus />
                            </div>
                    
                            <div col="1/1">
                                <label>{{ __('Password') }}</label>
                                <input type="password" name="password" required autocomplete="current-password" />
                            </div>
                    
                            <span>
                                <label>
                                    <input type="checkbox" name="remember"> {{ __('Remember me') }}
                                </label>
                                
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}">
                                        {{ __('Forgot your password?') }}
                                    </a>
                                @endif
                            </span>
                    
                            <div col="1/1">
                                <button type="submit">
                                    {{ __('Login') }}
                                </button>
                            </div>
                        </form>

                    </grid>
                </card>

                <p>
                    Don't have an account yet? <a href="{{ route('register') }}">Sign Up</a>
                </p>

            </div>
        </grid>
    </section>
</x-page0>
