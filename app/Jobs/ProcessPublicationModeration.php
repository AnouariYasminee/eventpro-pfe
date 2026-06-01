<?php

namespace App\Jobs;

use App\Models\Publication;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
class ProcessPublicationModeration implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Publication $publication) {}

    public function handle(): void
    {
        try {
            $result = $this->analyzeContent();

            if ($result['is_safe']) {
                $this->publication->update([
                    'status'              => 'approved',
                    'ai_moderated'        => true,
                    'ai_moderation_notes' => 'Content approved by AI moderation.',
                ]);
            } else {
                $this->publication->update([
                    'status'              => 'flagged',
                    'ai_moderated'        => true,
                    'ai_moderation_notes' => $result['reason'],
                ]);

                // Notifier admins
                User::where('role', 'admin')->each(function ($admin) {
                    \DB::table('notifications')->insert([
                        'id'              => \Str::uuid(),
                        'type'            => 'moderation_alert',
                        'notifiable_type' => 'App\Models\User',
                        'notifiable_id'   => $admin->id,
                        'data'            => json_encode([
                            'message'        => '🚨 New publication flagged for review.',
                            'publication_id' => $this->publication->id,
                        ]),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                });
            }

        } catch (\Exception $e) {
            Log::error('AI Moderation failed: ' . $e->getMessage());

            $this->publication->update([
                'status'       => 'pending',
                'ai_moderated' => false,
            ]);
        }
    }

    private function analyzeContent(): array
    {
        $caption   = strtolower($this->publication->caption ?? '');
        $forbidden = ['spam', 'scam', 'fake', 'arnaque', 'escroquerie', 'gratuit', 'urgent'];

        foreach ($forbidden as $word) {
            if (str_contains($caption, $word)) {
                return [
                    'is_safe' => false,
                    'reason'  => "Suspicious keyword detected: '{$word}'",
                ];
            }
        }

        return ['is_safe' => true, 'reason' => null];
    }
}