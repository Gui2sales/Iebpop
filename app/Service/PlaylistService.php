<?php

namespace App\Service;

use App\Models\Playlist;

class PlaylistService
{
    public function create(array $data): Playlist
    {
        return Playlist::create($data);
    }

    public function update(array $data, Playlist $playlist): bool
    {
        return $playlist->update($data);
    }

    public function delete(Playlist $playlist): bool
    {
        return $playlist->delete();
    }
}
