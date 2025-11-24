<?php

namespace App\Jobs;

use App\Services\TelegramService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendTelegramMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public string $message,
        public ?string $chatId = null
    ) {
    }

    public function handle(TelegramService $telegramService): void
    {
        Log::info('Processing Telegram message job', [
            'chat_id' => $this->chatId,
            'message_length' => strlen($this->message),
        ]);

        $success = $telegramService->sendMessage($this->message, $this->chatId);

        if (!$success) {
            Log::warning('Telegram message job failed, retrying...');
            $this->release(60); // Повторити через 60 секунд
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('Telegram message job failed permanently', [
            'error' => $exception->getMessage(),
            'message' => $this->message,
            'chat_id' => $this->chatId,
        ]);
    }
}
