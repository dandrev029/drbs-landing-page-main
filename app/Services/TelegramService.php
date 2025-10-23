<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class TelegramService
{
    protected $botToken;
    protected $chatId;
    protected $enabled;

    public function __construct()
    {
        $this->botToken = env('TELEGRAM_BOT_TOKEN');
        $this->chatId = env('TELEGRAM_CHAT_ID');
        $this->enabled = env('TELEGRAM_NOTIFICATIONS_ENABLED', false);
    }

    /**
     * Send a message to Telegram
     *
     * @param string $message
     * @param string $parseMode
     * @return bool
     */
    public function sendMessage($message, $parseMode = 'HTML')
    {
        if (!$this->enabled || empty($this->botToken) || empty($this->chatId)) {
            Log::info('Telegram notification skipped (not configured)');
            return false;
        }

        try {
            $url = "https://api.telegram.org/bot{$this->botToken}/sendMessage";
            
            $data = [
                'chat_id' => $this->chatId,
                'text' => $message,
                'parse_mode' => $parseMode,
                'disable_web_page_preview' => true,
            ];
            
            // Use cURL for reliable delivery
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);
            
            if ($response === false) {
                Log::error('Telegram notification cURL error: ' . $error);
                return false;
            }
            
            if ($httpCode === 200) {
                $result = json_decode($response, true);
                if (isset($result['ok']) && $result['ok'] === true) {
                    Log::info('Telegram notification sent successfully');
                    return true;
                } else {
                    Log::error('Telegram API error: ' . ($result['description'] ?? 'Unknown error'));
                    return false;
                }
            } else {
                Log::error('Telegram notification HTTP error: ' . $httpCode . ' - ' . $response);
                return false;
            }
        } catch (\Exception $e) {
            Log::error('Telegram notification error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send registration notification
     *
     * @param \App\Models\Registration $registration
     * @return bool
     */
    public function sendRegistrationNotification($registration)
    {
        $message = "🎉 <b>NEW REGISTRATION</b>\n\n";
        $message .= "📋 <b>Registration #:</b> <code>{$registration->registration_number}</code>\n";
        $message .= "👤 <b>Name:</b> {$registration->first_name} {$registration->last_name}\n";
        $message .= "📧 <b>Email:</b> {$registration->email}\n";
        $message .= "📱 <b>Phone:</b> {$registration->phone}\n";
        $message .= "📦 <b>Plan:</b> " . strtoupper($registration->plan) . "\n";
        $message .= "🏢 <b>Location:</b> {$registration->building}, Floor {$registration->floor}, Unit {$registration->unit}\n";
        
        if ($registration->tower) {
            $message .= "🏗️ <b>Tower:</b> {$registration->tower}\n";
        }
        
        $message .= "📅 <b>Preferred Date:</b> " . \Carbon\Carbon::parse($registration->preferred_date)->format('M d, Y') . "\n";
        $message .= "⏰ <b>Submitted:</b> " . $registration->created_at->format('M d, Y h:i A') . "\n";
        
        if ($registration->referral_code) {
            $message .= "🎁 <b>Referral Code:</b> {$registration->referral_code}\n";
        }
        
        $message .= "\n✅ <b>Status:</b> " . ucfirst($registration->status);

        return $this->sendMessage($message);
    }

    /**
     * Send ticket notification
     *
     * @param \App\Models\Ticket $ticket
     * @return bool
     */
    public function sendTicketNotification($ticket)
    {
        $priorityEmoji = match($ticket->priority) {
            'high' => '🔴',
            'medium' => '🟡',
            'low' => '🟢',
            default => '⚪',
        };

        $message = "{$priorityEmoji} <b>NEW SUPPORT TICKET</b>\n\n";
        
        if ($ticket->priority === 'high') {
            $message .= "⚠️ <b>HIGH PRIORITY - URGENT!</b>\n\n";
        }
        
        $message .= "🎫 <b>Ticket #:</b> <code>{$ticket->ticket_number}</code>\n";
        $message .= "👤 <b>Name:</b> {$ticket->name}\n";
        $message .= "📧 <b>Email:</b> {$ticket->email}\n";
        $message .= "📱 <b>Phone:</b> {$ticket->phone}\n";
        
        if ($ticket->account_number) {
            $message .= "🏢 <b>Unit/Tower:</b> {$ticket->account_number}\n";
        }
        
        $message .= "📂 <b>Category:</b> {$ticket->category_name}\n";
        $message .= "⚡ <b>Priority:</b> " . strtoupper($ticket->priority) . "\n";
        $message .= "📝 <b>Subject:</b> {$ticket->subject}\n";
        $message .= "⏰ <b>Submitted:</b> " . $ticket->created_at->format('M d, Y h:i A') . "\n";
        
        // Truncate description if too long
        $description = $ticket->description;
        if (strlen($description) > 200) {
            $description = substr($description, 0, 200) . '...';
        }
        $message .= "\n💬 <b>Description:</b>\n<i>{$description}</i>\n";
        
        if ($ticket->attachments && count($ticket->attachments) > 0) {
            $message .= "\n📎 <b>Attachments:</b> " . count($ticket->attachments) . " file(s)";
        }

        return $this->sendMessage($message);
    }

    /**
     * Send a test notification
     *
     * @return bool
     */
    public function sendTestNotification()
    {
        $message = "🤖 <b>DRBS Telegram Bot Test</b>\n\n";
        $message .= "✅ Your Telegram notifications are working correctly!\n";
        $message .= "⏰ " . now()->format('M d, Y h:i A');

        return $this->sendMessage($message);
    }
}
