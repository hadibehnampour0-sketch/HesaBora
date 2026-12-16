<footer class="py-4 border-t border-base-200 text-center text-xs text-base-content/60 bg-base-100/50">
    <div class="max-w-4xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-2">
        <div>
            © {{ date('Y') }} سامانه مالی نپتون (Neptune ERP) • {{ __('تمامی حقوق محفوظ است.') }}
        </div>
        <div class="flex items-center gap-3 text-[11px]">
            <a href="{{ route('landing') }}" class="hover:text-red-600 transition">{{ __('معرفی محصول') }}</a>
            <span>•</span>
            <a href="{{ route('pricing') }}" class="hover:text-red-600 transition">{{ __('تعرفه‌ها') }}</a>
            <span>•</span>
            <a href="tel:02188884422" class="hover:text-red-600 transition font-bold text-red-600">۰۲۱-۸۸۸۸۴۴۲۲</a>
        </div>
    </div>
</footer>
