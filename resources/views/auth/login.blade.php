@extends("layouts.auth")
@section("style")
    <style>
        html,
        body {
            height: 100%;
        }
        .form-signin {
            max-width: 330px;
            padding: 1rem;
        }

        .form-signin .form-floating:focus-within {
            z-index: 2;
        }
        .form-signin input[type="email"] {
            margin-bottom: -1px;
            border-bottom-right-radius: 0;
            border-bottom-left-radius:0;
        }
        .form-signin input[type="password"] {
            border-bottom-right-radius: 0;
            border-bottom-left-radius:0;
        }
    </style>
@endsection

@section("content")
    <main class="form-signin w-100 m-auto">
        <form method="POST" action="{{route('login.post')}}">
            @csrf
            <img class="mb-4" src="{{asset('assets\img\logo.png')}}"
                 alt="" width="60" height="57">
                 
            <h1 class="h3 mb-3 fw-normal"> Please sign in </h1>

            <div class="form-floating">
                <input name="email" type="email" class="form-control"
                       id="floatingInput"
                       placeholder="name@example.com">
                <label for="floatingInput">Email address </label>
                @error('email')
                <span  class="text-danger">{{ $message}} </span>
                @enderror
            </div>
            
            <div class="form-floating">
            <input name="password" type="password" class="form-control"
                   id="floatingPassword"
                   placeholder="Password" required>
            <label for="floatingPassword">Password</label>
            @error('password')
            <span class="text-danger">{{ $message}} </span>
            @enderror
            </div>

            <div class="form-check text-start my-3">
                <input name="rememberme" class="form-check-input" type="checkbox"
                    value="remember-me" id="flexCheckDefault">
            <label class="form-check-label" for="flexCheckDefault">
                Remember me 
            </label>
            </div>

            @if(session()->has("success"))
                <div class="alert alter-success">
                    {{session()->get("success")}}
                </div>
            @endif
            @if(session("error"))
                <div class="alert alert-success">
                    {{session("error")}}
                </div>
            @endif
            <button class="btn btn-primary w-100 py-2" type="submit">
                Sign in</button>
            <a href="{{route('register')}}" class="text-center">
                Create new account</a>
            
        </form>    
    </main>
@endsection



                

                 
        

