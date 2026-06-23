<section>
    @php
        $jenjangOptions = ['SMK', 'D3', 'D4', 'S1'];
    @endphp

    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="space-y-3">
            <label for="photo" class="block text-sm font-medium text-gray-700">{{ __('Foto Profil') }}</label>
            <div class="flex items-center gap-4">
                <img id="photoPreview" src="{{ $user->profile_photo_path ? asset('storage/' . $user->profile_photo_path) : asset('favicon/logo.png') }}" alt="Preview Foto Profil" class="h-20 w-20 rounded-full object-cover border border-slate-200" />
                <div class="flex-1">
                    <input id="photo" name="photo" type="file" accept="image/*" class="block w-full text-sm text-slate-900 file:mr-4 file:rounded-full file:border-0 file:bg-blue-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white" onchange="previewImage(event)">
                    <p class="mt-2 text-sm text-slate-500">Unggah foto profil baru untuk memperbarui tampilan Anda.</p>
                    <x-input-error class="mt-2" :messages="$errors->get('photo')" />
                </div>
            </div>
        </div>

        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">{{ __('Nama Lengkap') }}</label>
            <input id="name" name="name" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" value="{{ old('name', $user->name) }}" autocomplete="name">
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label for="nim" class="block text-sm font-medium text-gray-700">{{ __('NIM') }}</label>
                <input id="nim" name="nim" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" value="{{ old('nim', $user->nim) }}">
                <x-input-error class="mt-2" :messages="$errors->get('nim')" />
            </div>

            <div>
                <label for="jenjang" class="block text-sm font-medium text-gray-700">{{ __('Jenjang') }}</label>
                <select id="jenjang" name="jenjang" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">{{ __('Pilih jenjang') }}</option>
                    @foreach ($jenjangOptions as $option)
                        <option value="{{ $option }}" {{ old('jenjang', $user->jenjang) === $option ? 'selected' : '' }}>{{ $option }}</option>
                    @endforeach
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('jenjang')" />
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label for="jurusan" class="block text-sm font-medium text-gray-700">{{ __('Jurusan') }}</label>
                <input id="jurusan" name="jurusan" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" value="{{ old('jurusan', $user->jurusan) }}">
                <x-input-error class="mt-2" :messages="$errors->get('jurusan')" />
            </div>

            <div>
                <label for="asal_kampus" class="block text-sm font-medium text-gray-700">{{ __('Asal Kampus') }}</label>
                <input id="asal_kampus" name="asal_kampus" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" value="{{ old('asal_kampus', $user->asal_kampus) }}">
                <x-input-error class="mt-2" :messages="$errors->get('asal_kampus')" />
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700">{{ __('No HP') }}</label>
                <input id="phone" name="phone" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" value="{{ old('phone', $user->phone) }}">
                <x-input-error class="mt-2" :messages="$errors->get('phone')" />
            </div>

            <div>
                <label for="divisi_magang" class="block text-sm font-medium text-gray-700">{{ __('Divisi Magang') }}</label>
                <input id="divisi_magang" name="divisi_magang" type="text" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" value="{{ old('divisi_magang', $user->divisi_magang) }}">
                <x-input-error class="mt-2" :messages="$errors->get('divisi_magang')" />
            </div>
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">{{ __('Email') }}</label>
            <input id="email" name="email" type="email" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" value="{{ old('email', $user->email) }}" autocomplete="username">
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
