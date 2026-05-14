<x-app-layout>
    <div class="space-y-6">
        <div>
            <h1 class="text-4xl font-extrabold text-slate-900">Profile Settings</h1>
            <p class="mt-2 text-slate-600">Manage your account details and security credentials.</p>
        </div>

        <div class="card p-6">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="card p-6">
            @include('profile.partials.update-password-form')
        </div>

        <div class="card p-6">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>
