@php
    $roleUsernames = [
        'admin_gudang' => 'admin.gudang',
        'admin_bengkel' => 'admin.bengkel',
        'owner' => 'owner',
    ];

    $roleNames = [
        'admin_gudang' => 'Admin Gudang',
        'admin_bengkel' => 'Admin Bengkel',
        'owner' => 'Pemilik / Owner',
    ];

    $selectedRole = request('role');

    $selectedUsername = $roleUsernames[$selectedRole] ?? '';
    $selectedRoleName = $roleNames[$selectedRole] ?? null;
@endphp

<x-layouts::auth :title="__('Login MM Joko Motor')">

    <div class="flex flex-col gap-6">

        <x-auth-header
            :title="$selectedRoleName
            ? 'Login ' . $selectedRoleName
            : 'Login MM Joko Motor'"
            :description="'Masukkan username dan password untuk melanjutkan.'"
/>

        <!-- Session Status -->
        <x-auth-session-status
            class="text-center"
            :status="session('status')"
        />

        <!-- Pesan Error -->
        @if (session('error'))
            <div class="rounded-lg bg-red-100 p-3 text-sm text-red-600">
                {{ session('error') }}
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('login.store') }}"
            class="flex flex-col gap-6"
        >

            @csrf

            <!-- Username -->
             <flux:input
                name="username"
                label="Username"
                :value="old('username', $selectedUsername)"
                type="text"
                required
                autofocus
                autocomplete="username"
                placeholder="Masukkan username"
            />

            <!-- Password -->
            <flux:input
                name="password"
                label="Password"
                type="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan password"
                viewable
            />

            <!-- Remember Me -->
            <flux:checkbox
                name="remember"
                label="Ingat saya"
                :checked="old('remember')"
            />

            <!-- Tombol Login -->
            <div class="flex items-center justify-end">

                <flux:button
                    variant="primary"
                    type="submit"
                    class="w-full"
                    data-test="login-button"
                >
                    Masuk
                </flux:button>

            </div>

        </form>

        <div class="text-center text-sm text-zinc-500">
            Sistem Inventaris MM Joko Motor
        </div>

    </div>

</x-layouts::auth>
