<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Public API to fetch users with filters
     * 
     * Filters:
     * - gender
     * - city
     * - country
     * - limit
     * - fields
     */
    public function index(Request $request)
    {
        // Base query with relationships
        $query = User::with(['detail', 'location']);

        /**
         * -------------------------
         * APPLY FILTERS
         * -------------------------
         */

        // Filter by gender
        if ($request->filled('gender')) {
            $query->whereHas('detail', function ($q) use ($request) {
                $q->where('gender', $request->gender);
            });
        }

        // Filter by city
        if ($request->filled('city')) {
            $query->whereHas('location', function ($q) use ($request) {
                $q->where('city', $request->city);
            });
        }

        // Filter by country
        if ($request->filled('country')) {
            $query->whereHas('location', function ($q) use ($request) {
                $q->where('country', $request->country);
            });
        }

        /**
         * -------------------------
         * LIMIT RESULTS
         * -------------------------
         */
        $limit = $request->integer('limit', 10);

        $users = $query->limit($limit)->get();

        /**
         * -------------------------
         * DYNAMIC FIELD SELECTION
         * -------------------------
         */
        $requestedFields = $request->filled('fields')
            ? explode(',', $request->fields)
            : [];

        /**
         * -------------------------
         * RESPONSE MAPPING
         * -------------------------
         */
        return response()->json(
            $users->map(function ($user) use ($requestedFields) {

                $data = [
                    'name'    => $user->name,
                    'email'   => $user->email,
                    'gender'  => $user->detail->gender ?? null,
                    'city'    => $user->location->city ?? null,
                    'country' => $user->location->country ?? null,
                ];

                // Return only requested fields if specified
                if (!empty($requestedFields)) {
                    return array_intersect_key(
                        $data,
                        array_flip($requestedFields)
                    );
                }

                return $data;
            })
        );
    }
}
