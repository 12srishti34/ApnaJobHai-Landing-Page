<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class SubscriptionController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        $name = trim($request->name);
        $email = strtolower(trim($request->email));

        $exists = DB::table('subscribers')
            ->where('email', $email)
            ->exists();

        if ($exists) {
            return back()->with(
                'error',
                'You are already subscribed!'
            );
        }

        DB::table('subscribers')->insert([
            'name' => $name,
            'email' => $email,
            'created_at' => now(),
            'updated_at' => now(),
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
            $mail->Subject = 'New Blog Subscriber - ApnaJobHai';

            $mail->Body =
                "New Blog Subscriber\n\n" .
                "Name: " . $name . "\n" .
                "Email: " . $email;

            $mail->send();

        } catch (Exception $e) {
            \Log::error(
                'Subscription email failed: ' . $mail->ErrorInfo
            );
        }

        return back()->with(
            'success',
            'Thank you for subscribing!'
        );
    }
}
