<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'fa' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Verify Your Account') }} | {{ $appName }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f8fafc; font-family: Vazirmatn, Tahoma, -apple-system, Segoe UI, Roboto, sans-serif; color: #1e293b; direction: {{ app()->getLocale() === 'fa' ? 'rtl' : 'ltr' }}; text-align: {{ app()->getLocale() === 'fa' ? 'right' : 'left' }};">
    <table role="presentation" cellspacing="0" cellpadding="0" width="100%" style="background-color: #f8fafc; padding: 32px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" cellspacing="0" cellpadding="0" width="100%" style="max-width: 580px; background-color: #ffffff; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.06); border: 1px solid #e2e8f0;">
                    <!-- Top Crimson Brand Ribbon -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); padding: 28px 24px; text-align: center;">
                            <a href="{{ $appUrl }}" style="text-decoration: none; color: #ffffff;">
                                <h2 style="margin: 0; font-size: 22px; font-weight: 800; letter-spacing: -0.5px; color: #ffffff;">
                                    {{ $appName }}
                                </h2>
                                <p style="margin: 6px 0 0; font-size: 12px; color: #fecaca; font-weight: normal;">
                                    سامانه یکپارچه مالی، حسابداری و مدیریت اصناف
                                </p>
                            </a>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 32px 28px; line-height: 1.8;">
                            <h3 style="margin: 0 0 12px; font-size: 18px; font-weight: 700; color: #0f172a;">
                                {{ __('Greetings.') }} 👋
                            </h3>

                            <p style="margin: 0 0 20px; font-size: 14px; color: #334155;">
                                به خانواده کاربران نپتون خوش آمدید. جهت تکمیل فرایند ثبت‌نام و فعال‌سازی حساب کاربری خود، می‌توانید از دکمه زیر یا کد ۶ رقمی استفاده نمایید:
                            </p>

                            <!-- Large Call To Action Button -->
                            <div style="text-align: center; margin: 28px 0;">
                                <a href="{!! $actionUrl !!}" style="display: inline-block; padding: 14px 32px; background: #dc2626; color: #ffffff; text-decoration: none; font-size: 15px; font-weight: bold; border-radius: 12px; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.35);">
                                    {{ $actionText }}
                                </a>
                            </div>

                            <!-- 6-Digit OTP Box -->
                            <div style="background-color: #fef2f2; border: 2px dashed #fca5a5; border-radius: 16px; padding: 24px 20px; text-align: center; margin: 24px 0;">
                                <span style="display: block; font-size: 13px; font-weight: bold; color: #991b1b; margin-bottom: 12px;">
                                    {{ __('کد تأیید ۶ رقمی یکبار مصرف') }}
                                </span>
                                <div style="display: inline-block; background-color: #ffffff; border: 1px solid #fecaca; border-radius: 12px; padding: 8px 24px; box-shadow: 0 2px 8px rgba(220, 38, 38, 0.08);">
                                    <span style="font-family: 'Courier New', Courier, monospace; font-size: 36px; font-weight: 900; letter-spacing: 14px; color: #dc2626;" dir="ltr">
                                        {{ $otp }}
                                    </span>
                                </div>
                                <span style="display: block; font-size: 12px; color: #991b1b; margin-top: 12px; font-weight: 500;">
                                    ⏳ {{ __('این کد به مدت :minutes دقیقه معتبر است.', ['minutes' => $expiresInMinutes]) }}
                                </span>
                            </div>

                            <p style="margin: 20px 0 0; font-size: 13px; color: #64748b;">
                                {{ __('If you did not create an account, no further action is required.') }}
                            </p>

                            <p style="margin: 16px 0 0; font-size: 13px; color: #334155; font-weight: bold;">
                                {{ __('Regards') }}، پشتیبانی فنی {{ $appName }}
                            </p>

                            <!-- Direct Link Fallback -->
                            <div style="margin-top: 28px; padding-top: 20px; border-top: 1px solid #e2e8f0; font-size: 12px; color: #94a3b8; line-height: 1.6;">
                                {{ __("If you're having trouble clicking the \":actionText\" button, use this link:", ['actionText' => $actionText]) }}
                                <br>
                                <a href="{!! $actionUrl !!}" style="color: #dc2626; word-break: break-all; direction: ltr; display: inline-block; margin-top: 4px;">
                                    {!! $actionUrl !!}
                                </a>
                            </div>
                        </td>
                    </tr>

                    <!-- Corporate Footer -->
                    <tr>
                        <td style="background-color: #f1f5f9; padding: 20px; text-align: center; font-size: 12px; color: #64748b; border-top: 1px solid #e2e8f0;">
                            <div>📞 خط ویژه پشتیبانی: <span style="direction: ltr; font-weight: bold; color: #dc2626;">۰۲۱ - ۹۱۰۰۰۰۰۰</span></div>
                            <div style="margin-top: 6px;">© {{ date('Y') }} {{ $appName }}. {{ __('All rights reserved.') }}</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
