<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-bold text-xl text-slate-900 dark:text-slate-100 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="p-6 sm:p-8 bg-white/70 dark:bg-slate-900/70 backdrop-blur-sm shadow-sm border border-slate-200/65 dark:border-slate-700/50 sm:rounded-2xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-white/70 dark:bg-slate-900/70 backdrop-blur-sm shadow-sm border border-slate-200/65 dark:border-slate-700/50 sm:rounded-2xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-white/70 dark:bg-slate-900/70 backdrop-blur-sm shadow-sm border border-slate-200/65 dark:border-slate-700/50 sm:rounded-2xl">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
