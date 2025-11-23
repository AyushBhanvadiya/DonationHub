<?php
include 'partials/header.php';
include 'partials/navbar.php';
include 'middleware/auth.php';
?>

<!DOCTYPE html>
<html>
<head>
  <title>Money Donation</title>
  <style>
    @keyframes floatBg { 0%,100%{ transform: translateY(0);} 50%{ transform: translateY(-15px);} }
    body {
      font-family: "Poppins", Arial, sans-serif;
      min-height: 100vh;
      margin: 0;
      color: #0f172a;
      background: radial-gradient(1200px 600px at 10% 10%, rgba(79,70,229,.18), transparent 60%),
                  radial-gradient(900px 500px at 90% 20%, rgba(236,72,153,.18), transparent 60%),
                  linear-gradient(135deg, #eef2ff 0%, #fff 60%);
      position: relative;
      overflow-x: hidden;
    }
    .bg-shape { position:absolute; inset:auto -120px auto -120px; height: 220px; filter: blur(40px); opacity:.6; animation: floatBg 8s ease-in-out infinite; }
    .bg-shape.one { top:60px; left:-80px; background: radial-gradient(circle, #a78bfa, transparent 60%);} 
    .bg-shape.two { top:220px; right:-120px; background: radial-gradient(circle, #f472b6, transparent 60%);} 
    .donation-box {
      background: rgba(255,255,255,.85);
      padding: 30px 26px;
      border-radius: 20px;
      box-shadow: 0 30px 80px rgba(0,0,0,0.15);
      width: 460px;
      text-align: center;
      margin: 70px auto 40px auto;
      backdrop-filter: blur(10px);
      border: 1px solid rgba(15,23,42,.06);
    }
    .donation-box h2 {
      margin-bottom: 20px;
      color: #333;
    }
    .donation-box input, .donation-box button, .donation-box select {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 16px;
    }
    .donation-box button {
      background: linear-gradient(135deg, #4f46e5, #7c3aed);
      color: white;
      border: none;
      cursor: pointer;
      transition: 0.3s;
    }
    .donation-box button:hover {
      filter: brightness(1.03);
      transform: translateY(-2px);
    }
  </style>
</head>
<body class="home" style="background-image: url('https://images.pexels.com/photos/7130532/pexels-photo-7130532.jpeg?auto=compress&cs=tinysrgb&w=1600')">
  <div class="bg-shape one"></div>
  <div class="bg-shape two"></div>
  <center>
  <div class="donation-box">
    <h2>Money Donation</h2>
    <p style="color:#555;margin-top:-4px">Pay securely via Razorpay (Card/UPI/Netbanking)</p>
    <form id="moneyForm">
      <input type="text" id="donor_name" placeholder="Your full name" required>
      <input type="email" id="donor_email" placeholder="Email address" required>
      <input type="tel" id="donor_phone" placeholder="Phone (10 digits)" pattern="[0-9]{10}" required>
      <input type="number" id="amount" placeholder="Enter amount (₹)" min="1" required>
      <select id="payment_via" required>
        <option value="upi">UPI</option>
        <option value="card">Card</option>
        <option value="netbanking">Netbanking</option>
      </select>
      <button type="submit">Donate Now</button>
    </form>
  </div>
  </center>
  <?php include 'partials/footer.php'; ?>
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <script>
    const form = document.getElementById('moneyForm');
    form.addEventListener('submit', async function(e){
      e.preventDefault();
      const amount = parseInt(document.getElementById('amount').value, 10);
      const name = document.getElementById('donor_name').value.trim();
      const email = document.getElementById('donor_email').value.trim();
      const phone = document.getElementById('donor_phone').value.trim();
      if (!amount || amount <= 0) { alert('Enter a valid amount'); return; }
      const res = await fetch('payment.php', { method: 'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body: new URLSearchParams({ amount }) });
      const data = await res.json();
      if (data.error) { alert(data.error); return; }
      const options = {
        key: data.key,
        amount: data.amount,
        currency: 'INR',
        name: 'DonationHub',
        description: 'Donation',
        order_id: data.order_id,
        prefill: { name, email, contact: phone },
        theme: { color: '#4f46e5' },
        handler: async function (response) {
          const verifyRes = await fetch('verify_payment.php', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body: new URLSearchParams({
            razorpay_payment_id: response.razorpay_payment_id,
            razorpay_order_id: response.razorpay_order_id,
            razorpay_signature: response.razorpay_signature,
            amount
          })});
          const verify = await verifyRes.json();
          if (verify.success) {
            window.location.href = 'receipt.php?id=' + verify.receipt_id;
          } else {
            alert('Payment verification failed');
          }
        }
      };
      const rzp = new Razorpay(options);
      rzp.open();
    });
  </script>
</body>
</html>
