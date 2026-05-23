<!DOCTYPE html>
<html>
<head>
    <title>Payment Received</title>
</head>
<body style="font-family: Arial, sans-serif;">

    <h2>Hello {{ $booking->user->name ?? 'Customer' }},</h2>

    <p>Your payment has been <strong>received successfully</strong>.</p>

    <p><strong>Booking ID:</strong> #{{ $booking->BookingID }}</p>
    <p><strong>Car:</strong> {{ $booking->car->Brand ?? 'Car' }} {{ $booking->car->Model ?? '' }}</p>
    <p><strong>Total Paid:</strong> ₱{{ number_format($booking->TotalAmount, 2) }}</p>

    <p>Your booking status is now <strong>Paid</strong>.</p>

    <br>
    <p>Thank you for choosing RENTGO.</p>

</body>
</html>