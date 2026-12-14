<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Confirmed</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f8fafc; color: #0f172a; margin: 0; padding: 24px;">
    <div style="max-width: 560px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden;">
        <div style="background: #059669; color: #ffffff; padding: 20px 24px;">
            <p style="margin: 0; font-size: 12px; letter-spacing: 0.08em; text-transform: uppercase;">Traveler Booking Confirmation</p>
            <h1 style="margin: 6px 0 0; font-size: 20px;">Your tour booking is confirmed!</h1>
        </div>
        <div style="padding: 24px; font-size: 14px; line-height: 1.6;">
            <p style="margin-top: 0;">Hello <strong>{{ $booking->traveler_name }}</strong>,</p>
            <p>Great news! Your booking has been confirmed. Here are your trip details:</p>

            <table style="width: 100%; border-collapse: collapse; margin: 16px 0; font-size: 13px;">
                <tr>
                    <td style="padding: 8px 0; color: #64748b;">Booking Code</td>
                    <td style="padding: 8px 0; font-weight: 700; text-align: right;">{{ $booking->booking_code }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b; border-top: 1px solid #f1f5f9;">Tour / Package</td>
                    <td style="padding: 8px 0; font-weight: 600; text-align: right; border-top: 1px solid #f1f5f9;">{{ $booking->tourEvent?->title ?? $booking->package?->title ?? 'Tour' }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b; border-top: 1px solid #f1f5f9;">Travel Date</td>
                    <td style="padding: 8px 0; text-align: right; border-top: 1px solid #f1f5f9;">{{ optional($booking->travel_date)->format('d M Y') }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b; border-top: 1px solid #f1f5f9;">Travelers</td>
                    <td style="padding: 8px 0; text-align: right; border-top: 1px solid #f1f5f9;">{{ $booking->travelers_count }} person(s)</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b; border-top: 1px solid #f1f5f9;">Total Amount</td>
                    <td style="padding: 8px 0; font-weight: 700; text-align: right; border-top: 1px solid #f1f5f9;">৳{{ number_format((float) $booking->final_total, 2) }}</td>
                </tr>
                <tr>
                    <td style="padding: 8px 0; color: #64748b; border-top: 1px solid #f1f5f9;">Payment</td>
                    <td style="padding: 8px 0; text-align: right; border-top: 1px solid #f1f5f9;">{{ strtoupper((string) $booking->payment_method) }} ({{ $booking->payment_status }})</td>
                </tr>
            </table>

            @php
                $detailsUrl = $booking->tourEvent?->slug
                    ? url('/events/' . $booking->tourEvent->slug)
                    : ($booking->package?->slug ? url('/packages/' . $booking->package->slug) : url('/dashboard'));
            @endphp

            <p style="margin: 20px 0 0; text-align: center;">
                <a href="{{ $detailsUrl }}" style="display: inline-block; background: #059669; color: #ffffff; text-decoration: none; font-weight: 700; padding: 10px 20px; border-radius: 10px;">
                    View Tour Details
                </a>
            </p>
        </div>
    </div>
</body>
</html>
