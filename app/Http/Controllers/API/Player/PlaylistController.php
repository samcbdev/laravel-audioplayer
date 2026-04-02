<?php

namespace App\Http\Controllers\API\Player;

use App\Http\Controllers\API\BaseController as BaseController;
use App\Models\Playlist;
use App\Models\PlaylistTrack;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Validator;

class PlaylistController extends BaseController
{
    /**
     * List Playlist api
     *
     * @return \Illuminate\Http\Response
     */
    public function listPlaylist(Request $request): JsonResponse
    {
        $tracks = Playlist::where('created_by', Auth::id())->where('status', 1)->get();

        return $this->sendResponse($tracks, 'Playlist Retrieved.');
    }

    /**
     * Create Playlist api
     *
     * @return \Illuminate\Http\Response
     */
    public function createPlaylist(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required | max:150',
        ]);

        if($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $exist = Playlist::where('name', $request->name)->where('created_by', Auth::id())->first();
        if($exist) {
            return $this->sendError('Validation Error.', 'Playlist Exists!');
        }

        try {
            $input['name'] = $request->name;
            $input['created_by'] = Auth::id();
            $input['status'] = 1; // Active
            $data = Playlist::create($input);

            return $this->sendResponse($data, 'Playlist Saved.');
        } catch (\Throwable $e) {
            return $this->sendError('An error occurred.', [$e->getMessage()]);
        }
    }

    /**
     * Edit Playlist api
     *
     * @return \Illuminate\Http\Response
     */
    public function editPlaylist(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required | max:150',
            'status' => 'sometimes',
        ]);

        if($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $filteredData = array_filter($request->all(), function ($value) {
            return $value !== null;
        });

        $playList = Playlist::find($id);
        $input = $filteredData;
        $playList->update($input);

        try {
            return $this->sendResponse($playList, 'Playlist Edited.');
        } catch (\Throwable $e) {
            return $this->sendError('An error occurred.', [$e->getMessage()]);
        }
    }

    /**
     * Add Track to Playlist api
     *
     * @return \Illuminate\Http\Response
     */
    public function addTrackToPlaylist(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'playlist_id' => 'required',
            'audio_track_id' => 'required',
            'position' => 'sometimes',
            'status' => 'sometimes',
        ]);

        if($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $exist = PlaylistTrack::where('playlist_id', $request->playlist_id)->where('audio_track_id', $request->audio_track_id)->where('added_by', Auth::id())->first();
        if($exist) {
            return $this->sendError('Validation Error.', 'Playlist Track Exists!');
        }

        try {
            $input['playlist_id'] = $request->playlist_id;
            $input['audio_track_id'] = $request->audio_track_id;
            $input['position'] = $request->audio_track_id;
            $input['added_by'] = Auth::id();
            $input['status'] = 1; // Active
            $data = PlaylistTrack::create($input);

            return $this->sendResponse($data, 'Track added to Playlist.');
        } catch (\Throwable $e) {
            return $this->sendError('An error occurred.', [$e->getMessage()]);
        }
    }
}
