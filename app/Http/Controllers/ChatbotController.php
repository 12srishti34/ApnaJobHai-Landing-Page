<?php

namespace App\Http\Controllers;

use App\Models\ChatbotConversation;
use App\Models\ChatbotMessage;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        // Get this visitor's conversation from the session
        $conversation = ChatbotConversation::find(
            session('chatbot_conversation_id')
        );

        if ($conversation && $conversation->current_step === 'completed') {
    $conversation = null;
    session()->forget('chatbot_conversation_id');
}

        // Create a new conversation if needed
        if (!$conversation) {
            $conversation = ChatbotConversation::create([
                'current_step' => 'ask_name',
            ]);

            session([
                'chatbot_conversation_id' => $conversation->id,
            ]);

            // Save the welcome message too
            $conversation->messages()->create([
                'sender' => 'bot',
                'message' => 'Hi! Welcome to ApnaJobHai. May I know your name?',
            ]);
        }

        $message = trim($request->message);

        // Save the visitor's message
        $conversation->messages()->create([
            'sender' => 'user',
            'message' => $message,
        ]);

        $reply = '';

        // Step 1: Ask for name
        if ($conversation->current_step === 'ask_name') {
            if (mb_strlen($message) < 2) {
                $reply = 'Please enter your name.';
            } else {
                $conversation->update([
                    'name' => $message,
                    'current_step' => 'ask_mobile',
                ]);

                $reply = 'Thanks, ' . $message .
                    '! Please enter your mobile number.';
            }
        }

        // Step 2: Ask for mobile number
        elseif ($conversation->current_step === 'ask_mobile') {
            $mobile = preg_replace('/\D+/', '', $message);

            if (strlen($mobile) === 12 && str_starts_with($mobile, '91')) {
                $mobile = substr($mobile, 2);
            }

            if (!preg_match('/^[6-9][0-9]{9}$/', $mobile)) {
                $reply = 'Please enter a valid 10-digit mobile number.';
            } else {
                $conversation->update([
                    'mobile' => $mobile,
                    'current_step' => 'ask_email',
                ]);

                $reply = 'Great! Now please enter your email address.';
            }
        }

        // Step 3: Ask for email
        elseif ($conversation->current_step === 'ask_email') {
            if (!filter_var($message, FILTER_VALIDATE_EMAIL)) {
                $reply = 'Please enter a valid email address.';
            } else {
                $conversation->update([
                    'email' => $message,
                    'current_step' => 'ask_enquiry',
                ]);

                $reply = 'Thanks! What kind of job or career help are you looking for?';
            }
        }

        // Step 4: Ask for enquiry
        elseif ($conversation->current_step === 'ask_enquiry') {
            $conversation->update([
                'current_step' => 'completed',
            ]);

            $reply = 'Thank you! Your details and enquiry have been saved. Our team can follow up with you.';
        } else {
            $reply = 'Your details have already been collected. Thank you for contacting ApnaJobHai!';
        }

        // Save the chatbot's reply
        $conversation->messages()->create([
            'sender' => 'bot',
            'message' => $reply,
        ]);

        return response()->json([
            'reply' => $reply,
        ]);
    }
}
