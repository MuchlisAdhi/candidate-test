<section class="space-y-6">
    <header>
        <h2 class="text-2xl font-bold text-slate-900">
            {{ __('Delete Account') }}
        </h2>

        <p class="mt-1 max-w-3xl text-sm text-slate-600">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.destroy') }}" class="max-w-3xl confirmable-action" data-confirm-title="Delete Account" data-confirm-message="This action is permanent. Your account and related data will be removed. Continue?" data-confirm-button="Delete Account">
        @csrf
        @method('delete')

        <label for="delete_password" class="mb-1 block text-sm font-semibold text-slate-700">{{ __('Confirm with Password') }}</label>
        <input
            id="delete_password"
            name="password"
            type="password"
            class="input"
            placeholder="{{ __('Enter your current password') }}"
            autocomplete="current-password"
        />

        @if ($errors->userDeletion->has('password'))
            <p class="mt-1 text-sm text-rose-600">{{ $errors->userDeletion->first('password') }}</p>
        @endif

        <button class="btn-danger mt-4" type="submit">
            {{ __('Delete Account') }}
        </button>
    </form>
</section>
