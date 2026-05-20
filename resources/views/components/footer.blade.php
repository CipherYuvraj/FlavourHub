{{-- Footer Component matching reference homePage.html --}}
<footer class="bg-surface-container dark:bg-inverse-surface w-full py-stack-lg border-t border-surface-variant/30 mt-auto">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter px-5 md:px-16 max-w-[1280px] mx-auto">

        {{-- Brand --}}
        <div class="col-span-1">
            <a href="{{ route('home') }}" class="font-display-xl text-title-md text-primary dark:text-primary-fixed-dim mb-4 block tracking-tight">FlavorHub</a>
            <p class="font-body-md text-body-md text-on-surface-variant dark:text-surface-variant mb-4 leading-relaxed">
                Crafted for the sophisticated sous-chef. Share, discover, and celebrate great food.
            </p>
            <p class="font-label-sm text-label-sm text-on-surface-variant/60">© {{ date('Y') }} FlavorHub.</p>
        </div>

        {{-- Legal --}}
        <div>
            <h4 class="font-title-md text-title-md text-on-surface dark:text-inverse-on-surface mb-4">Legal</h4>
            <ul class="space-y-2">
                <li><a href="#" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors underline">Privacy Policy</a></li>
                <li><a href="#" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors underline">Terms of Service</a></li>
            </ul>
        </div>

        {{-- Support --}}
        <div>
            <h4 class="font-title-md text-title-md text-on-surface dark:text-inverse-on-surface mb-4">Support</h4>
            <ul class="space-y-2">
                <li><a href="#" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors underline">Help Center</a></li>
                <li><a href="{{ route('about') }}" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors underline">About Us</a></li>
                <li><a href="#" class="font-body-md text-body-md text-on-surface-variant hover:text-primary transition-colors underline">Contact</a></li>
            </ul>
        </div>

        {{-- Newsletter --}}
        <div>
            <h4 class="font-title-md text-title-md text-on-surface dark:text-inverse-on-surface mb-4">Newsletter</h4>
            <p class="font-body-md text-body-md text-on-surface-variant mb-3">Get fresh recipes weekly.</p>
            <div class="flex">
                <input type="email" placeholder="Email address"
                       class="w-full px-3 py-2 rounded-l-lg border border-surface-variant bg-surface-container-lowest text-on-surface focus:outline-none focus:border-primary font-body-md text-body-md text-sm">
                <button class="bg-primary text-on-primary px-4 py-2 rounded-r-lg hover:bg-primary-container transition-colors">
                    <span class="material-symbols-outlined text-[18px]">send</span>
                </button>
            </div>
        </div>
    </div>
</footer>
