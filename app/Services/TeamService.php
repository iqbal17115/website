<?php

namespace App\Services;

use App\Models\Team;
use Exception;
use Illuminate\Database\Eloquent\Collection;

class TeamService
{
    /**
     * Store Team
     *
     * @param array $data
     * @return mixed
     * @throws Exception
     */
    public function storeTeam(array $data): mixed
    {
        //Add Team
        $content = Team::create($data);

        //Image Upload
        if (isset($data['image'])) {
            $content->media()->create([
                'mediaable_id' => $content->id,
                // Set the mediaable_id
                'mediaable_type' => Team::class,
                'file_path' => $data['image']->store('images', 'public')
            ]);
        }

        return $content;
    }

    /**
     * Update Team
     *
     * @param $team
     * @param array $data
     * @return mixed|void
     */
    public function updateTeam($team, array $data)
    {
        $team->update($data);

        if (isset($data['image']) && $data['image']) {
            $media = $team->media()->firstOrNew([
                'mediaable_type' => Team::class,
            ]);

            // Update the media file path
            $media->file_path = $data['image']->store('images', 'public');
            $media->save();
        }

        return $team;
    }

    /**
     * Delete Team
     *
     * @param $team
     * @return void
     */
    function deleteTeam($team): void
    {
        // Delete the associated media file
        $team->media()->delete();

        // Delete the team
        $team->delete();
    }
}