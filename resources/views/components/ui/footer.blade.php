<footer {{ $attributes->merge(['class' => 'bg-canvas border-t border-subtle']) }}>
    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10 pt-12 pb-8">
        <div class="flex flex-col md:flex-row justify-between gap-10">
            <div class="max-w-sm">
                <a href="{{ route('home') }}" class="inline-flex items-center focus-visible:outline-none focus-visible:shadow-focus-ring rounded-sm">
                    <x-ui.logo size="md" />
                </a>
                <p class="mt-3 text-body-s text-secondary">
                    Platform pemesanan venue &amp; lapangan olahraga dengan jadwal real-time dan pembayaran otomatis.
                </p>
            </div>

            <div class="min-w-[160px]">
                <h3 class="text-label-m uppercase tracking-wider text-primary mb-3">
                    Contact
                </h3>
                <ul class="space-y-2.5 text-body-s text-secondary">
                    <li>
                        <a href="mailto:hello@movo.id" class="hover:text-primary transition-colors">
                            hello@movo.id
                        </a>
                    </li>
                    <li>
                        <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="hover:text-primary transition-colors">
                            Instagram
                        </a>
                    </li>
                    <li>
                        <a href="https://wa.me/628110000000" target="_blank" rel="noopener noreferrer" class="hover:text-primary transition-colors">
                            WhatsApp
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-10">
        <div class="border-t border-subtle py-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-caption text-secondary">
            <p>© {{ date('Y') }} Movo.</p>
            <p>Built for players and sports venues in Indonesia.</p>
        </div>
    </div>
</footer>
