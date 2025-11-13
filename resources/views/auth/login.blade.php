<x-layouts.guest title="Login">
    <div class="login-box d-flex flex-column justify-content-center align-items-center w-100 vh-100">
        <div class="card card-outline card-primary shadow">
            <div class="card-header text-center">
                <a href="#" class="h1"><b>Poli</b>klinik</a>
            </div>

            <div class="card-body">
                <p class="login-box-msg">Masukkan email dan password untuk masuk</p>

                {{-- Form Login --}}
                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    {{-- Input Email --}}
                    <div class="input-group mb-3">
                        <input type="email" class="form-control" name="email" placeholder="Email" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                    </div>

                    {{-- Input Password --}}
                    <div class="input-group mb-3">
                        <input type="password" class="form-control" name="password" placeholder="Password" required>
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>

                    {{-- Error Message --}}
                    @if ($errors->any())
                        <div class="alert alert-danger py-2 text-center">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    {{-- Tombol Login --}}
                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-sign-in-alt mr-1"></i> Login
                            </button>
                        </div>
                    </div>
                </form>

                {{-- Link ke Register --}}
                <div class="mt-3 text-center">
                    <p>Belum punya akun?
                        <a href="{{ route('register') }}" class="text-primary">Daftar Sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.guest>
