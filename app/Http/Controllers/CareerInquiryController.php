<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CareerInquiry;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class CareerInquiryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'mobile' => 'required|string|max:20',
            'inquiry' => 'required|string|max:255',
        ]);

        $inquiry = CareerInquiry::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'inquiry' => $request->inquiry,
        ]);

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = env('MAIL_USERNAME');
            $mail->Password = env('MAIL_PASSWORD');
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom(
                env('MAIL_FROM_ADDRESS'),
                'ApnaJobHai'
            );

            $mail->addAddress(env('MAIL_FROM_ADDRESS'));

            $mail->isHTML(false);
            $mail->Subject = 'New Career Inquiry - ApnaJobHai';

            $mail->Body =
                "New Career Inquiry Received\n\n" .
                "Name: " . $inquiry->name . "\n" .
                "Email: " . $inquiry->email . "\n" .
                "Mobile: " . $inquiry->mobile . "\n" .
                "Inquiry: " . $inquiry->inquiry;

            $mail->send();

        } catch (Exception $e) {
            \Log::error('Career inquiry email failed: ' . $mail->ErrorInfo);
        }

        return redirect('/')
            ->with('success', 'Your career inquiry has been submitted successfully!');
    }
}
