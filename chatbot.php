<?php
header('Content-Type: application/json');
$q = strtolower(trim($_POST['q'] ?? ''));

// Enhanced chatbot responses with better training
$answers = [
    // Donation related
    'how to donate' => 'To donate, first register or login to your account. Then go to the Donate page, choose your donation type (Money, Books, Clothes, or Other), fill in the details, and follow the steps. For money donations, you can pay via Razorpay using cards, UPI, or netbanking.',
    'donate' => 'You can donate money, books, clothes, or other items. Visit the Donate page after logging in to get started. We accept various payment methods including cards, UPI, and netbanking through Razorpay.',
    'donation' => 'We accept donations in multiple categories: Money (via Razorpay), Books, Clothes, and Other items. All donations help make a positive impact in communities. Visit the Donate page to contribute.',
    
    // Payment related
    'payment' => 'We accept payments through Razorpay. You can pay using credit/debit cards, UPI, netbanking, or by scanning the QR code during checkout. All payments are secure and encrypted.',
    'payment methods' => 'You can pay via Razorpay using cards, netbanking, UPI, or scan the QR in checkout. All transactions are secure and encrypted for your safety.',
    'how to pay' => 'During checkout, you can choose from multiple payment options: Credit/Debit cards, UPI, Netbanking, or scan the QR code. All payments are processed securely through Razorpay.',
    'razorpay' => 'Razorpay is our secure payment gateway. It supports cards, UPI, netbanking, and wallet payments. All transactions are encrypted and secure.',
    
    // Receipt related
    'receipt' => 'After a successful payment or when your donation is fulfilled by admin, you will receive a receipt. You can view and download all your receipts from the "My Receipts" page. Receipts are available in PDF format for your records.',
    'download receipt' => 'You can download your receipt as a PDF from the "My Receipts" page. Click on any receipt and use the "Download PDF" button. Receipts are valid for tax purposes.',
    'my receipt' => 'Visit the "My Receipts" page in your account to view all your donation receipts. You can download them as PDFs anytime.',
    
    // Contact related
    'contact' => 'You can reach us through the Contact page form. We usually respond within 24-48 hours. You can also send us a message through the Messages section in your account.',
    'help' => 'For help, you can use the Contact page form or send a message through the Messages section in your account. Our support team responds within 24-48 hours.',
    'support' => 'Our support team is here to help! Use the Contact page or send a message through your account. We typically respond within 24-48 hours.',
    
    // Registration/Login
    'register' => 'To register, click on the Register link in the navigation. You will need to provide your name, email, mobile number, address, and create a password. Email verification via OTP is required.',
    'login' => 'Click on the Login link in the navigation. Enter your registered email and password to access your account.',
    'forgot password' => 'If you forgot your password, please contact our support team through the Contact page. We will help you reset your password.',
    
    // Activities
    'activities' => 'Visit the Activities page to see all our ongoing initiatives and how your donations are being used. Each activity shows the impact we are making together.',
    'what do you do' => 'We organize various activities and initiatives to help communities. Visit the Activities page to see our current projects and their impact.',
    
    // General
    'hello' => 'Hello! How can I help you today? You can ask me about donations, payments, receipts, or any other questions.',
    'hi' => 'Hi there! I am here to help. Ask me anything about donations, payments, receipts, or our activities.',
    'thanks' => 'You are welcome! If you have any more questions, feel free to ask.',
    'thank you' => 'You are welcome! Happy to help. If you need anything else, just ask!',
];

// Default response
$reply = 'Thanks for reaching out! I can help you with information about donations, payments, receipts, activities, or contact support. Please describe your question in more detail, or use the Contact page for urgent help.';

// Check for matches
foreach ($answers as $keyword => $answer) {
    if (strpos($q, $keyword) !== false) {
        $reply = $answer;
        break;
    }
}

// Check for multiple keywords for better matching
$keywords_found = [];
foreach ($answers as $keyword => $answer) {
    if (strpos($q, $keyword) !== false) {
        $keywords_found[] = $keyword;
    }
}

// If multiple keywords found, provide a more comprehensive answer
if (count($keywords_found) > 1) {
    $combined_reply = 'Based on your question, here is what I can tell you: ';
    foreach ($keywords_found as $kw) {
        if (isset($answers[$kw])) {
            $combined_reply .= $answers[$kw] . ' ';
            break; // Use the first match for now
        }
    }
    $reply = $combined_reply;
}

echo json_encode(['answer' => $reply]);
?>
