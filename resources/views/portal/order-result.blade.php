<!DOCTYPE html>
<html lang="fa" dir="rtl" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} | نپتون ERP</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-4 font-sans text-slate-800">
    <div class="max-w-lg w-full bg-white rounded-3xl shadow-xl border border-slate-200 p-6 sm:p-8 space-y-6">
        <div class="flex items-center gap-3">
            @if ($success)
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-2xl font-bold">✓</div>
            @elseif (!empty($pendingGateway))
                <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-2xl font-bold">⏳</div>
            @else
                <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center text-2xl font-bold">✕</div>
            @endif
            <div>
                <h1 class="text-lg font-extrabold text-slate-900">{{ $title }}</h1>
                <p class="text-xs text-slate-500 mt-0.5">پورتال اشتراک و لایسنس نپتون ERP</p>
            </div>
        </div>

        <p class="text-sm leading-relaxed text-slate-700 bg-slate-50 p-4 rounded-2xl border border-slate-200">
            {{ $message }}
        </p>

        <div class="space-y-2.5 text-sm bg-slate-50 rounded-2xl p-4 border border-slate-200">
            <div class="flex justify-between">
                <span class="text-slate-500">کد پیگیری سفارش:</span>
                <span class="font-mono font-bold text-slate-900">{{ $order->order_reference }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">پکیج انتخابی:</span>
                <span class="font-bold text-slate-900">{{ $order->plan_label }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">مبلغ:</span>
                <span class="font-mono font-bold text-slate-900">{{ number_format($order->total_price) }} تومان</span>
            </div>
            @if ($order->payment_reference)
                <div class="flex justify-between border-t border-slate-200 pt-2">
                    <span class="text-slate-500">شماره مرجع بانکی:</span>
                    <span class="font-mono font-bold text-emerald-700">{{ $order->payment_reference }}</span>
                </div>
            @endif
        </div>

        <div class="flex flex-col sm:flex-row gap-3">
            @if (!$success && empty($pendingGateway))
                <a href="{{ route('order.pay', ['orderReference' => $order->order_reference]) }}"
                   class="btn btn-success text-white flex-1 rounded-2xl text-xs font-bold">
                    تلاش مجدد برای پرداخت آنلاین
                </a>
            @endif
            <a href="{{ url('/') }}" class="btn btn-outline flex-1 rounded-2xl text-xs font-bold">
                بازگشت به صفحه اصلی
            </a>
        </div>
    </div>
</body>
</html>
