<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Send a WhatsApp message.
     * 
     * @param string $phone The recipient's phone number
     * @param string $message The message content
     * @return bool
     */
    public function sendMessage(string $phone, string $message): bool
    {
        // For local development/simulation, we just log the message.
        // In production, this would make an HTTP request to Fonnte, Wablas, Twilio, etc.
        
        $logMessage = sprintf(
            "==== WHATSAPP NOTIFICATION SENT ====\nTO: %s\nMESSAGE:\n%s\n===================================",
            $phone,
            $message
        );

        Log::info($logMessage);

        // Simulation always succeeds
        return true;
    }
}
