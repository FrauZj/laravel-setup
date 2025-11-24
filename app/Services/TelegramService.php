<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    protected string $botToken;
    protected string $baseUrl;

    public function __construct()
    {
        $this->botToken = config('services.telegram.bot_token');
        $this->baseUrl = "https://api.telegram.org/bot{$this->botToken}";
    }

    public function sendMessage(string $message, string $chatId = null): bool
    {
        if (!$this->botToken) {
            Log::error('Telegram bot token not configured');
            return false;
        }

        $chatId = $chatId ?: config('services.telegram.chat_id');

        if (!$chatId) {
            Log::error('Telegram chat ID not configured');
            return false;
        }

        try {
            $response = Http::timeout(10)
                ->post("{$this->baseUrl}/sendMessage", [
                    'chat_id' => $chatId,
                    'text' => $message,
                    'parse_mode' => 'HTML',
                ]);

            if ($response->successful()) {
                $data = $response->json();
                Log::info('Telegram message sent successfully', [
                    'chat_id' => $chatId,
                    'message_id' => $data['result']['message_id'] ?? null,
                ]);
                return true;
            } else {
                Log::error('Telegram API error', [
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);
                return false;
            }
        } catch (\Exception $e) {
            Log::error('Telegram service exception', [
                'error' => $e->getMessage(),
                'chat_id' => $chatId,
            ]);
            return false;
        }
        }

        public function sendTaskCreatedNotification($task): bool
        {
            $message = "📋 <b>Нова задача створена</b>\n\n"
                . "📝 <b>Задача:</b> {$task->title}\n"
                . "🏷️ <b>Проект:</b> {$task->project->name}\n"
                . "👤 <b>Автор:</b> {$task->author->name}\n"
                . "🎯 <b>Виконавець:</b> " . ($task->assignee->name ?? 'Не призначено') . "\n"
                . "📊 <b>Статус:</b> " . $this->getStatusText($task->status) . "\n"
                . "🚨 <b>Пріоритет:</b> " . $this->getPriorityText($task->priority) . "\n"
                . "📅 <b>Термін:</b> " . ($task->due_date ? $task->due_date->format('d.m.Y') : 'Не встановлено');

            return $this->sendMessage($message);
        }

        public function sendCommentCreatedNotification($comment): bool
        {
            $message = "💬 <b>Новий коментар до задачі</b>\n\n"
                . "📝 <b>Задача:</b> {$comment->task->title}\n"
                . "👤 <b>Автор коментаря:</b> {$comment->author->name}\n"
                . "💭 <b>Коментар:</b> " . \Str::limit($comment->body, 100) . "\n"
                . "🏷️ <b>Проект:</b> {$comment->task->project->name}";

            return $this->sendMessage($message);
        }

        public function sendMessageWithButtons(string $message, array $buttons, string $chatId = null): bool
        {
            $keyboard = [
                'inline_keyboard' => $buttons
            ];

            $response = Http::post("{$this->baseUrl}/sendMessage", [
                'chat_id' => $chatId ?: config('services.telegram.chat_id'),
                'text' => $message,
                'parse_mode' => 'HTML',
                'reply_markup' => json_encode($keyboard)
            ]);

            return $response->successful();
        }

        public function testConnection(): bool
        {
            try {
                $response = Http::timeout(5)
                    ->get("{$this->baseUrl}/getMe");

                return $response->successful();
            } catch (\Exception $e) {
                Log::error('Telegram connection test failed', [
                    'error' => $e->getMessage(),
                ]);
                return false;
            }
        }

        protected function getStatusText(string $status): string
        {
            return match($status) {
                'todo' => '📝 To Do',
                'in_progress' => '🔄 В роботі',
                'review' => '👀 На перевірці',
                'done' => '✅ Виконано',
                default => $status,
            };
        }

        protected function getPriorityText(string $priority): string
        {
            return match($priority) {
                'low' => '📗 Низький',
                'medium' => '📘 Середній',
                'high' => '📙 Високий',
                'urgent' => '📕 Терміново',
                default => $priority,
            };
        }
    }
