<section>
    <header>
        <h2 class="text-2xl font-bold text-slate-900">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-slate-600">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 grid max-w-3xl grid-cols-1 gap-4">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="mb-1 block text-sm font-semibold text-slate-700">{{ __('Current Password') }}</label>
            <input id="update_password_current_password" name="current_password" type="password" class="input" autocomplete="current-password" />
            @if ($errors->updatePassword->has('current_password'))
                <p class="mt-1 text-sm text-rose-600">{{ $errors->updatePassword->first('current_password') }}</p>
            @endif
        </div>

        <div>
            <label for="update_password_password" class="mb-1 block text-sm font-semibold text-slate-700">{{ __('New Password') }}</label>
            <input id="update_password_password" name="password" type="password" class="input" autocomplete="new-password" />
            @if ($errors->updatePassword->has('password'))
                <p class="mt-1 text-sm text-rose-600">{{ $errors->updatePassword->first('password') }}</p>
            @endif
        </div>

        <div>
            <label for="update_password_password_confirmation" class="mb-1 block text-sm font-semibold text-slate-700">{{ __('Confirm Password') }}</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="input" autocomplete="new-password" />
            @if ($errors->updatePassword->has('password_confirmation'))
                <p class="mt-1 text-sm text-rose-600">{{ $errors->updatePassword->first('password_confirmation') }}</p>
            @endif
        </div>

        <div class="flex items-center gap-3 pt-1">
            <button type="submit" class="btn-primary">{{ __('Save Password') }}</button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-slate-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
