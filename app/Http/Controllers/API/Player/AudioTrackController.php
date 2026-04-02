<?php

namespace App\Http\Controllers\API\Player;

use Alaouy\Youtube\Facades\Youtube;
use App\Http\Controllers\API\BaseController as BaseController;
use App\Models\AudioTrack;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Validator;
use Illuminate\Http\JsonResponse;
use getID3;
use getid3_lib;
use Illuminate\Support\Facades\Storage;

class AudioTrackController extends BaseController
{
    /**
     * List Audio api
     *
     * @return \Illuminate\Http\Response
     */
    public function listAudio(Request $request): JsonResponse
    {
        $tracks = AudioTrack::where('status', 1)->get();

        return $this->sendResponse($tracks, 'Tracks Retrieved.');
    }

    /**
     * Add Audio api
     *
     * @return \Illuminate\Http\Response
     */
    public function addAudio(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required | max:255',
            'artist' => 'required | max:100',
            'movie' => 'required | max:100',
            // 'audio_url' => 'required'
            'audio' => 'required | mimes:mp3'
        ]);

        if($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        try {
            $input = $request->all();
            $audio = $request->file('audio');

            $title = str_replace(' ', '-', strtolower($request->title));
            $movie = str_replace(' ', '-', strtolower($request->movie));
            $folder = 'tracks/' . $movie;
            $fileName = $title . '.' . $audio->getClientOriginalExtension();

            if (Storage::disk('secured')->exists($folder . '/' . $fileName)) {
                $path = $audio->storeAs('secured/' . $folder, $fileName);
                // return $this->sendError('Validation Error.', 'File Already Exists');
            } else {
                $path = $audio->storeAs('secured/' . $folder, $fileName);
            }

            $getID3 = new \getID3();
            $fileInfo = $getID3->analyze($audio->path());
            $audioQuality = isset($fileInfo['audio']['bitrate']) ? round($fileInfo['audio']['bitrate'] / 1000) : null;

            $input['file_path'] = $path;

            $input['quality'] = $audioQuality . ' kbps';
            $input['duration'] = round($fileInfo['playtime_seconds']); // seconds

            $input['uploaded_by'] = Auth::id();
            $input['status'] = 1; // Active

            $data = AudioTrack::create($input);

            $success['data'] = $data;

            return $this->sendResponse($success, 'Track Uploaded.');
        } catch (\Throwable $e) {
            return $this->sendError('An error occurred.', [$e->getMessage()]);
        }
    }

    /**
     * Edit Audio api
     *
     * @return \Illuminate\Http\Response
     */
    public function editAudio(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes | max:255',
            'artist' => 'sometimes | max:100',
            'movie' => 'sometimes | max:100',
            // 'audio_url' => 'sometimes'
            // 'audio' => 'sometimes | mimes:mp3'
        ]);

        if($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $filteredData = array_filter($request->all(), function ($value) {
            return $value !== null;
        });

        $audioTrack = AudioTrack::find($id);
        $input = $filteredData;
        $audioTrack->update($input);

        $success['data'] = $audioTrack;

        try {
            return $this->sendResponse($success, 'Track Edited.');
        } catch (\Throwable $e) {
            return $this->sendError('An error occurred.', [$e->getMessage()]);
        }
    }
}
