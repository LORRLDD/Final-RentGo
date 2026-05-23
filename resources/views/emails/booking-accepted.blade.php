<!DOCTYPE html>
<html>
<head>
    <title>Booking Accepted</title>
</head>
<body style="font-family: Arial, sans-serif;">

    <h2>Hello {{ $booking->user->name }},</h2>

    <p>Your booking has been <strong>ACCEPTED</strong>.</p>

    <p>You may now proceed to payment.</p>

    <hr>

    <p><strong>Booking ID:</strong> {{ $booking->BookingID }}</p>
    <p><strong>Car:</strong>
        {{ $booking->car->Brand }}
        {{ $booking->car->Model }}
    </p>
    <p><strong>Total Amount:</strong> ₱{{ number_format($booking->TotalAmount, 2) }}</p>

    <br>
    <p>Thank you for choosing RENTGO.</p>

</body>
</html>