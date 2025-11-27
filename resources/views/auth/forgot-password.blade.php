<x-page0>
    <section>
        <grid class="auth">
            <div col="1/1">

                <h1>LEGION</h1>

                <card>
                    <grid>

                        <div col="1/1">
                            <h2>Forgot Password</h2>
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

                        <div col="1/1">
                            <p>
                                Enter your email address for a password reset link.
                            </p>
                        </div>

                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf
                            
                            <div col="1/1">
                                <label>{{ __('Email') }}</label>
                                <input type="email" name="email" value="{{ old('email') }}" required autofocus />
                            </div>
                        
                            <div col="1/1">
                                <button type="submit">
                                    {{ __('Email Password Reset Link') }}
                                </button>
                            </div>
                        </form>

                    </grid>
                </card>

                <p>
                    Forget it, <a href="{{ route('login') }}">send me back</a> to the sign in screen.
                </p>
            </div>
        </grid>
    </section>
</x-page0>
