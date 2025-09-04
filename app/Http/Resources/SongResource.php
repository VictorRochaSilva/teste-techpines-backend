<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SongResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'views' => $this->views,
            'formatted_views' => $this->formatViews($this->views),
            'youtube_id' => $this->youtube_id,
            'youtube_url' => "https://www.youtube.com/watch?v={$this->youtube_id}",
            'thumbnail' => $this->thumbnail,
            'status' => $this->status,
            'status_label' => $this->getStatusLabel($this->status),
            'user' => $this->whenLoaded('user', function () {
                return [
                    'id' => $this->user->id,
                    'name' => $this->user->name,
                    'email' => $this->user->email,
                ];
            }),
            'created_at' => $this->created_at?->format('d/m/Y H:i'),
            'updated_at' => $this->updated_at?->format('d/m/Y H:i'),
        ];
    }

    /**
     * Format views count for display
     */
    private function formatViews(int $views): string
    {
        if ($views >= 1000000000) {
            return number_format($views / 1000000000, 1) . 'B';
        }
        if ($views >= 1000000) {
            return number_format($views / 1000000, 1) . 'M';
        }
        if ($views >= 1000) {
            return number_format($views / 1000, 1) . 'K';
        }
        return (string) $views;
    }

    /**
     * Get human readable status label
     */
    private function getStatusLabel(string $status): string
    {
        return match ($status) {
            'pending' => 'Pendente',
            'approved' => 'Aprovada',
            'rejected' => 'Rejeitada',
            default => 'Desconhecido',
        };
    }
}
