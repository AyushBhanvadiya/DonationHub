# 🌍 Donation System Website

A production-ready starter for a **Donation Management System** with **Money, Book, and Cloth** donations, **Razorpay** payments (QR & cards), **receipts**, **transparent activities**, **contact form**, and a built-in **website chatbot**.

## ✨ Features
- User **Registration/Login** (PHP + MySQL, secure password hash).
- **Money Donation** via Razorpay Checkout (order creation + signature verification).
- **Book** & **Cloth** donation pledges (saved to DB).
- **Receipts** page + downloadable HTML receipt.
- **Activities** page showing NGO/charity usage.
- **Contact Us** page with DB storage.
- **Chatbot** widget (FAQ-based).
- Clean, responsive UI with modern CSS.
- Uses high-quality images hosted on Unsplash (see attributions below).

## 🧰 Tech Stack
- **Backend:** PHP 8+, MySQL
- **Frontend:** HTML5, CSS, Vanilla JS
- **Payments:** Razorpay Checkout (test mode)
- **Auth:** PHP Sessions
- **DB Admin:** phpMyAdmin (optional)

## 🚀 Quick Start
1. **Clone** this folder into your web root (e.g., `htdocs/donation-system` for XAMPP).
2. Copy `config.php` from `config.php` in the root and set your values:
   ```php
   define('DB_HOST','localhost');
   define('DB_USER','root');
   define('DB_PASS','');
   define('DB_NAME','donation_db');
   define('RAZORPAY_KEY_ID','rzp_test_XXXXXXXXXXXXXX');
   define('RAZORPAY_KEY_SECRET','your_test_key_secret');
   define('BASE_URL','http://localhost/donation-system');
   ```
3. Create the database and tables:
   - Import `init.sql` into MySQL (phpMyAdmin → Import).
4. Visit `http://localhost/donation-system` in your browser.
5. Register, login, then donate!

> ⚠️ **Razorpay Test Mode:** Use your test keys and test cards/UPI from Razorpay dashboard. For live mode, switch to live keys and HTTPS.

## 📁 Structure
```
/donation-system
├── assets/
│   ├── css/style.css
│   └── js/{main.js, chatbot.js}
├── middleware/auth.php
├── partials/{header.php, navbar.php, footer.php}
├── index.php, donate.php, donate_money.php, donate_book.php, donate_cloth.php
├── payment.php, verify_payment.php, receipt.php, receipt_pdf.php
├── register.php, login.php, logout.php, contact.php, contact_submit.php
├── db.php, config.php (you create from sample), init.sql
└── README.md
```

## 🗄 Database Schema
See `init.sql`. Core tables:
- `users(id, name, email, password_hash, created_at)`
- `ngos(id, name, description)`
- `donations(id, user_id, type, amount, item_title, quantity, ngo_id, payment_id, status, created_at)`
- `receipts(id, donation_id, receipt_number, created_at)`
- `contacts(id, name, email, message, created_at)`

## 💳 Payment Flow (Razorpay)
1. User enters **amount** → client calls `payment.php` to create **Order** (server → Razorpay).
2. Razorpay Checkout opens (supports **QR, UPI, Cards, Netbanking**).
3. On success, client posts IDs to `verify_payment.php`.
4. Server verifies **HMAC signature**, records donation, creates receipt.
5. User is redirected to `receipt.php`.

## 🧠 Chatbot
A lightweight, privacy-friendly FAQ chatbot (`chatbot.php` + `assets/js/chatbot.js`). You can extend the `$answers` map in `chatbot.php` for more Q&A.

## 🖼 Image Credits (Unsplash)
- Secure payments: https://unsplash.com/photos/efe14ef6055d
- Transparency: https://unsplash.com/photos/d06e58bcb0ea
- Chatbot: https://unsplash.com/photos/f91add269bed
- Hero: https://unsplash.com/photos/5387ec356754
- Money: https://unsplash.com/photos/efe14ef6055d
- Books: https://unsplash.com/photos/d06e58bcb0ea
- Clothes: https://unsplash.com/photos/6745cdb1723f

> These are hotlinked via Unsplash CDN in the code. Replace with your own assets if needed.

## 🔒 Security Notes
- Never commit real **Razorpay keys**; use environment secrets.
- Use HTTPS in production.
- Add CSRF tokens, stronger validation, and rate limiting for production.
- Replace the simple HTML receipt with a PDF library if required.

## 📌 Roadmap (optional)
- Donor dashboard (history, export).
- Admin panel (approve/mark pledges fulfilled, activity feed).
- Email/SMS receipts and status updates.
- More payment methods and recurring donations.

## 🤝 Contributing
PRs and suggestions are welcome!

## 📄 License
MIT
