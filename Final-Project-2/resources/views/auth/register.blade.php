<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SetupSpace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary py-5">
    <div class="container" style="max-width: 720px;">
        <div class="card border-secondary-subtle shadow-lg rounded-4">
            <div class="card-body p-4 p-md-5">
                <h3 class="fw-bold mb-1">Buat Akun SetupSpace</h3>
                <p class="text-secondary small mb-4">Lengkapi seluruh data berikut untuk bergabung ke komunitas.</p>

                <form action="{{ route('register.post') }}" method="POST" enctype="multipart/form-data" novalidate>
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Contoh: Raka Pratama" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="npm" class="form-label">NPM / Member ID</label>
                            <input type="text" id="npm" name="npm" value="{{ old('npm') }}"
                                   class="form-control @error('npm') is-invalid @enderror"
                                   placeholder="Contoh: DEV-2026-010" required>
                            @error('npm')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label">Alamat</label>
                            <textarea id="address" name="address" rows="2"
                                      class="form-control @error('address') is-invalid @enderror"
                                      placeholder="Alamat lengkap Anda" required>{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label">Telepon</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                                   maxlength="19" inputmode="numeric"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   placeholder="xxxx-xxxx-xxxx-xxxx" required>
                            <div class="form-text">Otomatis terformat 16 digit (xxxx-xxxx-xxxx-xxxx).</div>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="xxx@xxx.xxx" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Minimal 8 karakter" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="form-control"
                                   placeholder="Ulangi password" required>
                        </div>

                        <div class="col-md-6">
                            <label for="photo" class="form-label">Upload Foto Profil</label>
                            <input type="file" id="photo" name="photo"
                                   accept=".jpg,.jpeg,.png,.webp"
                                   class="form-control @error('photo') is-invalid @enderror" required>
                            <div class="form-text">Format: JPG/JPEG/PNG/WEBP, maks. 2 MB.</div>
                            @error('photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <img id="photo-preview" src="#" alt="Preview Foto"
                                 class="mt-2 rounded-circle object-fit-cover border d-none"
                                 style="width: 72px; height: 72px;">
                        </div>

                        <div class="col-md-6">
                            <label for="captcha" class="form-label">Captcha</label>
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <img id="captcha-img" src="{{ route('captcha.image') }}" alt="Captcha"
                                     class="rounded border border-secondary-subtle">
                                <button type="button" id="refresh-captcha" class="btn btn-outline-secondary btn-sm">
                                    Refresh
                                </button>
                            </div>
                            <input type="text" id="captcha" name="captcha" autocomplete="off"
                                   class="form-control text-uppercase @error('captcha') is-invalid @enderror"
                                   placeholder="Masukkan 5 karakter di atas" required>
                            @error('captcha')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold mt-4">Daftar</button>
                </form>

                <p class="text-center small text-secondary mt-4 mb-0">
                    Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none">Login di sini</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        // 1. Auto-format telepon: xxxx-xxxx-xxxx-xxxx
        document.getElementById('phone').addEventListener('input', function (e) {
            const digits = e.target.value.replace(/\D/g, '').slice(0, 16);
            e.target.value = digits.match(/.{1,4}/g)?.join('-') ?? '';
        });

        // 2. Refresh gambar captcha tanpa reload halaman
        document.getElementById('refresh-captcha').addEventListener('click', function () {
            document.getElementById('captcha-img').src = '{{ route('captcha.image') }}?t=' + Date.now();
        });

        // 3. Preview foto sebelum diunggah
        document.getElementById('photo').addEventListener('change', function (e) {
            const file = e.target.files[0];
            const preview = document.getElementById('photo-preview');
            if (!file) {
                preview.classList.add('d-none');
                return;
            }
            const reader = new FileReader();
            reader.onload = function (evt) {
                preview.src = evt.target.result;
                preview.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    </script>
</body>
</html>