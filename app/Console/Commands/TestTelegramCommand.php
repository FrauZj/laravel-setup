<?php

namespace App\Console\Commands;

use App\Services\TelegramService;
use Illuminate\Console\Command;

class TestTelegramCommand extends Command
{
    protected $signature = 'telegram:test
                            {message? : Тестове повідомлення}
                            {--chat-id= : Chat ID для відправки}';

    protected $description = 'Тестування інтеграції з Telegram';

    public function handle(TelegramService $telegramService): int
    {
        $message = $this->argument('message') ?? '🧪 Тестове повідомлення від Laravel додатку';
        $chatId = $this->option('chat-id');

        $this->info("Тестування Telegram інтеграції...");
        $this->info("Bot Token: " . (config('services.telegram.bot_token') ? '✅ Налаштовано' : '❌ Відсутній'));
        $this->info("Chat ID: " . ($chatId ?: config('services.telegram.chat_id') ?: '❌ Відсутній'));

        if (!$telegramService->testConnection()) {
            $this->error('❌ Не вдалося підключитися до Telegram API');
            return Command::FAILURE;
        }

        $this->info('✅ Підключення до Telegram API успішне');

        $success = $telegramService->sendMessage($message, $chatId);

        if ($success) {
            $this->info('✅ Повідомлення успішно відправлено');
        } else {
            $this->error('❌ Не вдалося відправити повідомлення');
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}
