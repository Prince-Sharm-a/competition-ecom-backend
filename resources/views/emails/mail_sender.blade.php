<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Booking Confirmed</title>
</head>
<body style="padding-top: 25px;">
    <div style="max-width:768px;margin:0 auto;">

  <!-- Header -->
  <div style="text-align:center;margin-bottom:32px;">
    <h1 style="font-size:36px;color:#16a34a;margin:0 0 8px;">
      Booking Confirmed! 🎉
    </h1>
    <p style="font-size:20px;color:#6b7280;margin:0;">
      Your sports session has been successfully booked
    </p>
  </div>

  <!-- Card -->
  <div style="border:2px solid #bbf7d0;border-radius:12px;padding:32px;margin-bottom:24px;">

    <!-- Reference -->
    <div style="background:#ecfdf5;border:2px solid #16a34a;border-radius:8px;padding:24px;margin-bottom:24px;text-align:center;">
      <p style="font-size:14px;color:#6b7280;margin:0 0 8px;">
        Booking Reference ID
      </p>
      <p style="font-size:30px;color:#16a34a;letter-spacing:2px;margin:0;">
        {{ $data['booking_reference_id'] }}
      </p>
    </div>

    <!-- Two columns -->
    <div style="display:flex;gap:24px;flex-wrap:wrap;">

      <!-- Event -->
      <div style="flex:1;min-width:260px;">
        <h3 style="font-size:18px;border-bottom:1px solid #e5e7eb;padding-bottom:8px;margin-bottom:16px;">
          Event Details
        </h3>

        <p style="font-size:14px;color:#6b7280;margin-bottom:4px;">Event Name</p>
        <p style="font-size:18px;margin-top:0;">Event 2</p>

        <div style="display:flex;gap:8px;align-items:flex-start;">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
            fill="none" stroke="#16a34a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
            style="margin-top:4px;">
            <path d="M8 2v4"></path>
            <path d="M16 2v4"></path>
            <rect width="18" height="18" x="3" y="4" rx="2"></rect>
            <path d="M3 10h18"></path>
          </svg>
          <div>
            <p style="font-size:14px;color:#6b7280;margin:0;">Date</p>
            <p style="font-size:18px;margin:0;">2026-02-13</p>
          </div>
        </div>
      </div>

      <!-- Participant -->
      <div style="flex:1;min-width:260px;">
        <h3 style="font-size:18px;border-bottom:1px solid #e5e7eb;padding-bottom:8px;margin-bottom:16px;">
          Participant Details
        </h3>

        <div style="display:flex;gap:8px;margin-bottom:12px;">
          <strong>Name:</strong> lsakldfj
        </div>

        <div style="display:flex;gap:8px;margin-bottom:12px;">
          <strong>Email:</strong> sldafjkl@gmail.com
        </div>

        <div style="display:flex;gap:8px;">
          <strong>Phone:</strong> 1234567890
        </div>
      </div>

    </div>

    <!-- Payment -->
    <div style="margin-top:24px;padding-top:24px;border-top:1px solid #e5e7eb;">
      <div style="background:#f9fafb;border-radius:8px;padding:16px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
          <span style="color:#6b7280;">Amount Paid</span>
          <span style="font-size:24px;color:#16a34a;">₹1000</span>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;font-size:14px;">
          <span style="color:#6b7280;">Payment Status</span>
          <span style="color:#16a34a;">✓ Completed</span>
        </div>
      </div>
    </div>
</div>

</body>
</html>
