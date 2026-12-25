<x-app-layout title="Login Admin - Portal Pusat Karier & Alumni">
  <div class="min-h-[calc(100vh-5rem)] flex flex-col justify-center items-center px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section bg-light-surface">
    <div class="w-full max-w-md flex flex-col gap-gutter-lg">
      <div class="flex flex-col items-center text-center gap-gutter-sm">
        <div class="w-12 h-12 rounded-md bg-light-primary text-light-on-primary flex items-center justify-center">
          <span class="material-symbols-outlined text-[28px]" aria-hidden="true">school</span>
        </div>
        <h1 class="text-headline-md text-light-primary">Login Admin Portal</h1>
        <p class="text-body-md text-light-on-surface-variant">
          Pusat Karier dan Alumni &mdash; Universitas Nusantara Jaya
        </p>
      </div>

      <form method="POST" action="{{ route('admin.login.store') }}" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
        @csrf

        @if ($errors->any())
          <div class="rounded border border-light-error bg-light-error-container px-gutter-md py-3 text-body-md text-light-on-error-container" role="alert">
            {{ $errors->first() }}
          </div>
        @endif

        <div class="flex flex-col gap-gutter-md">
          <label class="flex flex-col gap-gutter-xs">
            <span class="text-label-md text-light-on-surface">Email Admin</span>
            <div class="relative flex items-center">
              <span aria-hidden="true" class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-[20px]">mail</span>
              <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autocomplete="email"
                autofocus
                placeholder="admin.karier@unj.ac.id"
                class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-gutter-md py-2.5 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
              >
            </div>
          </label>

          <label class="flex flex-col gap-gutter-xs">
            <span class="text-label-md text-light-on-surface">Kata Sandi</span>
            <div class="relative flex items-center">
              <span aria-hidden="true" class="material-symbols-outlined absolute left-3 text-light-on-surface-variant text-[20px]">lock</span>
              <input
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan kata sandi"
                class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-gutter-md py-2.5 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary"
              >
            </div>
          </label>
        </div>

        <button
          type="submit"
          class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-150"
        >
          <span class="text-label-lg">Masuk ke Dashboard</span>
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">login</span>
        </button>
      </form>

      <div class="text-center">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-xs text-label-md text-light-primary hover:underline">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
          <span>Kembali ke Beranda Portal</span>
        </a>
      </div>
    </div>
  </div>
</x-app-layout>
