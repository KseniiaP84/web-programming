<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Place;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendPlaceCreatedNotificationJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Place $place
    ) {}

    public function handle(): void
    {
        Log::info('Нове місце створено', [
            'place_id' => $this->place->id,
            'place_name' => $this->place->name,
            'user_id' => $this->place->user_id,
        ]);
    }
}
