{{--
    Verification Banner Component
    Shows a dismissible warning strip when a logged-in user's email is not verified.
    Include this in the app layout so it appears on all public pages.
    Usage: <x-verification-banner />
--}}
@auth
    @if(!auth()->user()->hasVerifiedEmail())
    <div id="verification-banner" class="w-full bg-amber-50 dark:bg-amber-900/20 border-b border-amber-200 dark:border-amber-700/40 px-5 py-3">
        <div class="max-w-[1280px] mx-auto flex items-center justify-between gap-4 flex-wrap">
            <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-amber-600 dark:text-amber-400 text-[20px] shrink-0">mark_email_unread</span>
                <p class="font-body-md text-sm text-amber-800 dark:text-amber-200">
                    <strong>Your email is not verified.</strong>
                    Please verify your email to create recipes and submit reviews.
                </p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit"
                            class="text-sm font-semibold text-amber-700 dark:text-amber-300 hover:text-amber-900 dark:hover:text-amber-100 underline underline-offset-2 transition-colors">
                        Resend Email
                    </button>
                </form>
                <button onclick="document.getElementById('verification-banner').remove()"
                        class="text-amber-500 hover:text-amber-700 transition-colors" title="Dismiss">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>
        </div>
    </div>
    @endif
@endauth
