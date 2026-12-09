<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
        @csrf

        <div>
            <x-input-label for="name" value="Nama" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="npm" value="NPM" />
            <x-text-input id="npm" class="block mt-1 w-full" type="text" name="npm" :value="old('npm')" inputmode="numeric" required />
            <x-input-error :messages="$errors->get('npm')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="telepon" value="Telepon" />
            <x-text-input id="telepon" class="block mt-1 w-full" type="text" name="telepon" :value="old('telepon')" placeholder="0812-3456-7890-1234" maxlength="19" required />
            <x-input-error :messages="$errors->get('telepon')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Ulangi password" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="foto" value="Foto profil (JPG/PNG, maks. 2 MB)" />
            <input id="foto" class="block mt-1 w-full text-sm" type="file" name="foto" accept="image/png,image/jpeg" required>
            <x-input-error :messages="$errors->get('foto')" class="mt-2" />
        </div>

        <div class="mt-4">
            <div class="mb-2">{!! captcha_img() !!}</div>
            <x-input-label for="captcha" value="Ketik kode captcha di atas" />
            <x-text-input id="captcha" class="block mt-1 w-full" type="text" name="captcha" autocomplete="off" required />
            <x-input-error :messages="$errors->get('captcha')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6">
            <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('login') }}">
                Sudah punya akun?
            </a>

            <x-primary-button class="ms-4">Daftar</x-primary-button>
        </div>
    </form>
</x-guest-layout>