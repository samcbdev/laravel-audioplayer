<?php

namespace App\Http\Controllers\API\Common;

use App\Http\Controllers\API\BaseController as BaseController;
use App\Models\TrackRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Validator;

class TrackRequestController extends BaseController
{
    /**
     * List Track Requests api
     *
     * @return \Illuminate\Http\Response
     */
    public function listTrackRequests(Request $request): JsonResponse
    {
        $tracks = TrackRequest::where('created_by', Auth::id())->get();

        return $this->sendResponse($tracks, 'Track Requests Retrieved.');
    }

    /**
     * Request Track api
     *
     * @return \Illuminate\Http\Response
     */
    public function requestTrack(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'movie' => 'required | max:100',
            'audio_link' => 'required | url',
        ]);

        if($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $exist = TrackRequest::where('audio_link', $request->audio_link)->where('created_by', Auth::id())->first();
        if($exist) {
            return $this->sendError('Validation Error.', 'Request raised with same link!');
        }

        try {
            $input = $request->all();

            $input['created_by'] = Auth::id();
            $input['status'] = 1; // Pending

            $data = TrackRequest::create($input);

            $success['data'] = $data;

            return $this->sendResponse($success, 'Track Uploaded.');
        } catch (\Throwable $e) {
            return $this->sendError('An error occurred.', [$e->getMessage()]);
        }
    }

    /**
     * Update Requested Track api
     *
     * @return \Illuminate\Http\Response
     */
    public function updateRequestedTrack(Request $request, $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'status' => 'sometimes',
        ]);

        if($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $filteredData = array_filter($request->all(), function ($value) {
            return $value !== null;
        });

        $playList = TrackRequest::find($id);
        $input = $filteredData;
        $playList->update($input);

        try {
            return $this->sendResponse($playList, 'Playlist Edited.');
        } catch (\Throwable $e) {
            return $this->sendError('An error occurred.', [$e->getMessage()]);
        }
    }
}
