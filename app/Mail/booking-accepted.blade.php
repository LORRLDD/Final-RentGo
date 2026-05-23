<h2>Hello {{ $booking->user->name ?? 'Customer' }},</h2>

<p>Your RentGo booking has been accepted.</p>

<p>
    <strong>Car:</strong>
    {{ $booking->car->Brand ?? 'Car' }} {{ $booking->car->Model ?? '' }}
</p>

<p><strong>Pickup Date:</strong> {{ $booking->PickupDate }}</p>
<p><strong>Return Date:</strong> {{ $booking->ReturnDate }}</p>
<p><strong>Total Amount:</strong> ₱{{ number_format($booking->TotalAmount, 2) }}</p>

<p>You may now proceed to payment in your RentGo account.</p>

<p>Thank you,<br>RentGo</p>