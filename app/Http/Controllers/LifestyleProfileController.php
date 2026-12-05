<?php

namespace App\Http\Controllers;

use App\Models\LifestyleProfile;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LifestyleProfileController extends Controller
{
    /**
     * Display the compatibility match board.
     */
    public function index()
    {
        $user = Auth::user();
        $myProfile = LifestyleProfile::with(['property.rooms.tenants.student', 'room', 'user.roomTenant.room'])->where('user_id', $user->id)->first();

        // Retrieve verified listings with rooms and landlord for the selection dropdown
        $verifiedProperties = Property::with(['rooms.tenants.student', 'landlord'])->where('status', 'verified')->get();

        // Check if user currently occupies an active room tenancy
        $myTenancy = $user->roomTenant?->load(['room.property.landlord', 'room.activeTenants.student']);
        $myActiveRoom = $myTenancy?->room;
        $myVacancies = $myActiveRoom ? max(0, $myActiveRoom->capacity - $myActiveRoom->activeTenants->count()) : 0;
        $isHost = ($myActiveRoom && !$myActiveRoom->is_private && $myVacancies > 0);
        $isFull = ($myActiveRoom && ($myActiveRoom->is_private || $myVacancies === 0));

        $candidates = collect();

        // Strict institutional same-gender isolation policy (case-insensitive)
        $userGender = strtolower($myProfile?->gender ?? $user->gender ?? 'Male');

        if ($isFull) {
            // Room is full or private - no candidates needed, view shows dedicated full capacity state
            $candidates = collect();
        } elseif ($isHost) {
            // HOST MODE (e.g. Ikmal): Show compatible searchers (students without an active room) looking for housing
            $rawCandidates = LifestyleProfile::with(['user'])
                ->where('user_id', '!=', $user->id)
                ->whereRaw('LOWER(gender) = ?', [$userGender])
                ->whereDoesntHave('user.roomTenant')
                ->get();

            if ($rawCandidates->isNotEmpty()) {
                $candidates = $this->calculateCompatibilityScores($rawCandidates, $myProfile);
                $candidates = $candidates->map(function ($c) {
                    $c->is_searcher = true;
                    $c->current_room = null;
                    $c->property_payload = null;
                    return $c;
                });
                $candidates = $candidates->sortByDesc(fn($c) => $c->compatibility_score ?? 0)->values();
            }
        } else {
            // SEARCHER MODE (e.g. Abu, Daniel): Show hosts who occupy a room with available vacancy
            $rawCandidates = LifestyleProfile::with([
                'user.roomTenant.room.property.landlord',
                'user.roomTenant.room.tenants.student',
                'room',
                'property.landlord',
                'property.rooms.tenants.student'
            ])
                ->where('user_id', '!=', $user->id)
                ->whereRaw('LOWER(gender) = ?', [$userGender])
                ->whereHas('user.roomTenant.room', function ($q) {
                    $q->where('is_private', false);
                })
                ->get()
                ->filter(function ($c) {
                    $room = $c->user?->roomTenant?->room;
                    if (!$room || $room->is_private) {
                        return false;
                    }
                    $activeCount = $room->activeTenants()->count();
                    return ($room->capacity - $activeCount) > 0;
                })
                ->values();

            if ($rawCandidates->isNotEmpty()) {
                $candidates = $this->calculateCompatibilityScores($rawCandidates, $myProfile);

                $candidates = $candidates->map(function ($c) {
                    $c->is_searcher = false;
                    $assignedRoom = $c->user?->roomTenant?->room;
                    $prop = $assignedRoom?->property;

                    $c->current_property = $prop;
                    $c->current_room = $assignedRoom;

                    // Build rich property payload for Alpine modal matching directory details
                    if ($prop) {
                        $allImages = !empty($prop->property_images)
                            ? array_map(fn($img) => asset('storage/' . $img), (array) $prop->property_images)
                            : ($prop->property_image ? [asset('storage/' . $prop->property_image)] : []);

                        $capacitySum = $prop->rooms->sum('capacity') ?: ($prop->room_count * 2);
                        $effectiveGender = $prop->effective_gender_preference ?? $prop->gender_preference ?? 'Any / Mixed';
                        $isLocked = method_exists($prop, 'isLockedByTenants') ? $prop->isLockedByTenants() : false;

                        $roomList = $prop->rooms->map(function ($r) use ($c, $assignedRoom) {
                            $isCandidateRoom = ($assignedRoom && $assignedRoom->id === $r->id)
                                || $r->tenants->contains('user_id', $c->user_id);

                            return [
                                'id' => $r->id,
                                'room_name' => $r->room_name,
                                'capacity' => $r->capacity,
                                'is_private' => (bool) $r->is_private,
                                'tenants' => $r->activeTenants->map(fn($t) => ['id' => $t->id, 'name' => $t->student?->name ?? 'Occupant']),
                                'vacancies_count' => max(0, $r->capacity - $r->activeTenants->count()),
                                'is_candidate_room' => $isCandidateRoom,
                            ];
                        });

                        $estShare = $capacitySum > 0 ? (int) round($prop->monthly_rent / $capacitySum) : (int) round($prop->monthly_rent / ($prop->room_count * 2));

                        $c->property_payload = [
                            'id' => $prop->id,
                            'title' => $prop->title,
                            'address' => $prop->address,
                            'rent' => number_format($prop->monthly_rent, 0),
                            'est_share' => $estShare,
                            'distance' => (string) $prop->distance_km,
                            'gender_preference' => $effectiveGender,
                            'is_locked' => $isLocked,
                            'latitude' => $prop->latitude ? (float) $prop->latitude : 2.2280,
                            'longitude' => $prop->longitude ? (float) $prop->longitude : 102.4480,
                            'rooms_count' => $prop->room_count,
                            'furnishing' => $prop->furnishing,
                            'amenities' => $prop->amenities ?? [],
                            'images' => $allImages,
                            'video' => $prop->property_video ? asset('storage/' . $prop->property_video) : '',
                            'landlord_name' => $prop->landlord?->name ?? 'Verified Landlord',
                            'landlord_phone' => $prop->landlord?->phone_number ?? '-',
                            'landlord_id' => $prop->user_id,
                            'allowed_durations' => $prop->allowed_tenancy_durations_list,
                            'room_list' => $roomList,
                            'candidate_name' => $c->user->name,
                            'candidate_user_id' => $c->user_id,
                            'candidate_room_name' => $assignedRoom?->room_name ?? null,
                        ];
                    } else {
                        $c->property_payload = null;
                    }

                    return $c;
                });

                // Filter out candidates whose assigned room is full or private (ads automatically removed when full quota)
                $candidates = $candidates->filter(function ($c) {
                    if (!$c->current_room || $c->current_room->is_private) {
                        return false;
                    }
                    $vacancies = max(0, $c->current_room->capacity - $c->current_room->activeTenants->count());
                    return $vacancies > 0;
                });

                // Sort candidates by highest lifestyle compatibility score
                $candidates = $candidates->sortByDesc(fn($c) => $c->compatibility_score ?? 0)->values();
            }
        }

        return view('student.housemates', compact('myProfile', 'candidates', 'verifiedProperties', 'isHost', 'isFull', 'myActiveRoom', 'myVacancies'));
    }

    /**
     * Calculate 8-dimension lifestyle compatibility scores.
     */
    private function calculateCompatibilityScores($rawCandidates, $myProfile)
    {
        if (!$myProfile) {
            return $rawCandidates->map(function ($c) {
                $c->compatibility_score = null;
                $c->match_details = [];
                return $c;
            });
        }

        // Dynamic priority weights for searching student (1 = Low, 2 = Medium, 3 = High)
        $priorities = [
            'sleeping'    => (int) ($myProfile->weight_sleeping ?? 2),
            'cleanliness' => (int) ($myProfile->weight_cleanliness ?? 2),
            'smoking'     => (int) ($myProfile->weight_smoking ?? 2),
            'study'       => (int) ($myProfile->weight_study ?? 2),
            'ac'          => (int) ($myProfile->weight_ac ?? 2),
            'guest'       => (int) ($myProfile->weight_guest ?? 2),
            'cooking'     => (int) ($myProfile->weight_cooking ?? 2),
            'transport'   => (int) ($myProfile->weight_transport ?? 2),
        ];

        // Normalize weights dynamically: w_i = p_i / sum(p_1 .. p_8)
        $totalPriority = array_sum($priorities) ?: 16;
        $normalizedWeights = [];
        foreach ($priorities as $key => $priority) {
            $normalizedWeights[$key] = $priority / $totalPriority;
        }

        return $rawCandidates->map(function ($c) use ($myProfile, $priorities, $normalizedWeights) {
            $candidateTotalScore = 0;
            $details = [];

            // 1. Sleeping Routine
            $sleepingMatch = ($myProfile->sleeping_routine === $c->sleeping_routine);
            $candidateTotalScore += ($normalizedWeights['sleeping'] * ($sleepingMatch ? 1 : 0));
            $details['sleeping'] = [
                'status'   => $sleepingMatch ? 'Match' : 'Conflict',
                'label'    => $c->sleeping_routine === 'early_bird' ? 'Early Bird (<12 AM)' : 'Night Owl (>12 AM)',
                'priority' => $priorities['sleeping'],
            ];

            // 2. Cleanliness Level
            $cleanMatch = ($myProfile->cleanliness_level === $c->cleanliness_level);
            $candidateTotalScore += ($normalizedWeights['cleanliness'] * ($cleanMatch ? 1 : 0));
            $details['cleanliness'] = [
                'status'   => $cleanMatch ? 'Match' : 'Conflict',
                'label'    => ucfirst($c->cleanliness_level) . ' Hygiene',
                'priority' => $priorities['cleanliness'],
            ];

            // 3. Smoking / Vaping Policy
            $smokingMatch = ($myProfile->smoking_vaping === $c->smoking_vaping);
            $candidateTotalScore += ($normalizedWeights['smoking'] * ($smokingMatch ? 1 : 0));
            $details['smoking'] = [
                'status'   => $smokingMatch ? 'Match' : 'Conflict',
                'label'    => $c->smoking_vaping === 'strictly_no' ? 'Non-Smoker' : 'Smoker / Vaper',
                'priority' => $priorities['smoking'],
            ];

            // 4. Study Environment
            $studyMatch = ($myProfile->study_environment === $c->study_environment);
            $candidateTotalScore += ($normalizedWeights['study'] * ($studyMatch ? 1 : 0));
            $details['study'] = [
                'status'   => $studyMatch ? 'Match' : 'Conflict',
                'label'    => $c->study_environment === 'silent' ? 'Silent Study' : 'Ambient Music OK',
                'priority' => $priorities['study'],
            ];

            // 5. Air-Cond / Electricity Split
            $acMatch = ($myProfile->ac_usage === $c->ac_usage);
            $candidateTotalScore += ($normalizedWeights['ac'] * ($acMatch ? 1 : 0));
            $details['ac'] = [
                'status'   => $acMatch ? 'Match' : 'Conflict',
                'label'    => $c->ac_usage === 'aircond_shared' ? 'Air-Cond User' : 'Fan Only (Saver)',
                'priority' => $priorities['ac'],
            ];

            // 6. Guest Policy
            $guestMatch = ($myProfile->guest_policy === $c->guest_policy);
            $candidateTotalScore += ($normalizedWeights['guest'] * ($guestMatch ? 1 : 0));
            $details['guest'] = [
                'status'   => $guestMatch ? 'Match' : 'Conflict',
                'label'    => $c->guest_policy === 'same_gender' ? 'Same-Gender Guests' : 'No Guests Policy',
                'priority' => $priorities['guest'],
            ];

            // 7. Cooking Habits
            $cookingMatch = ($myProfile->cooking_habit === $c->cooking_habit);
            $candidateTotalScore += ($normalizedWeights['cooking'] * ($cookingMatch ? 1 : 0));
            $details['cooking'] = [
                'status'   => $cookingMatch ? 'Match' : 'Conflict',
                'label'    => $c->cooking_habit === 'frequent' ? 'Cooks Daily' : 'Dines Out / Light',
                'priority' => $priorities['cooking'],
            ];

            // 8. Campus Commute
            $transportMatch = ($myProfile->transport_mode === 'own_transport' || $c->transport_mode === 'own_transport');
            $candidateTotalScore += ($normalizedWeights['transport'] * ($transportMatch ? 1 : 0));
            $details['transport'] = [
                'status'   => $transportMatch ? 'Match' : 'Conflict',
                'label'    => $c->transport_mode === 'own_transport' ? 'Own Transport' : 'Needs Carpool',
                'priority' => $priorities['transport'],
            ];

            // Overall Score = sum(w_i * similarity_score) * 100
            $c->compatibility_score = (int) round($candidateTotalScore * 100);
            $c->match_details = $details;

            return $c;
        });
    }

    /**
     * Store or update user lifestyle profile.
     */
    public function storeOrUpdate(Request $request)
    {
        return $this->store($request);
    }

    /**
     * Store or update user lifestyle profile implementation.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_room_id'  => ['nullable', 'exists:property_rooms,id'],
            'gender'            => ['nullable', 'in:male,female,Male,Female'],
            'course_code'       => ['required', 'string', 'max:20'],
            'part_number'       => ['required', 'integer', 'min:1', 'max:10'],
            'roommates_needed'  => ['nullable', 'integer', 'min:1', 'max:10'],
            'target_unit'       => ['nullable', 'string', 'max:255'],
            'sleeping_routine'  => ['required', 'in:early_bird,night_owl'],
            'cleanliness_level' => ['required', 'in:strict,moderate'],
            'smoking_vaping'    => ['required', 'in:strictly_no,yes'],
            'guest_policy'      => ['required', 'in:same_gender,no_guests'],
            'study_environment' => ['required', 'in:silent,moderate'],
            'transport_mode'    => ['required', 'in:own_transport,need_carpool'],
            'cooking_habit'     => ['required', 'in:frequent,light_dining_out'],
            'ac_usage'          => ['required', 'in:aircond_shared,fan_minimal'],
            'weight_sleeping'    => ['nullable', 'integer', 'in:1,2,3'],
            'weight_cleanliness' => ['nullable', 'integer', 'in:1,2,3'],
            'weight_smoking'     => ['nullable', 'integer', 'in:1,2,3'],
            'weight_study'       => ['nullable', 'integer', 'in:1,2,3'],
            'weight_ac'          => ['nullable', 'integer', 'in:1,2,3'],
            'weight_guest'       => ['nullable', 'integer', 'in:1,2,3'],
            'weight_cooking'     => ['nullable', 'integer', 'in:1,2,3'],
            'weight_transport'   => ['nullable', 'integer', 'in:1,2,3'],
        ]);

        // Enforce user's verified institutional gender from account record
        $userGender = ucfirst(strtolower(Auth::user()->gender ?: $request->input('gender', 'male')));
        $validated['gender'] = $userGender;
        $validated['roommates_needed'] = (int) ($request->input('roommates_needed') ?: 1);
        $validated['target_unit'] = $request->input('target_unit') ?: null;

        // Auto-link active room tenancy if the student already occupies an assigned room
        $roomTenant = Auth::user()->roomTenant;
        if ($roomTenant) {
            $validated['property_room_id'] = $roomTenant->property_room_id;
        } else {
            $validated['property_room_id'] = null;
        }

        $validated['weight_sleeping']    = (int) $request->input('weight_sleeping', 2);
        $validated['weight_cleanliness'] = (int) $request->input('weight_cleanliness', 2);
        $validated['weight_smoking']     = (int) $request->input('weight_smoking', 2);
        $validated['weight_study']       = (int) $request->input('weight_study', 2);
        $validated['weight_ac']          = (int) $request->input('weight_ac', 2);
        $validated['weight_guest']       = (int) $request->input('weight_guest', 2);
        $validated['weight_cooking']     = (int) $request->input('weight_cooking', 2);
        $validated['weight_transport']   = (int) $request->input('weight_transport', 2);

        LifestyleProfile::updateOrCreate(
            ['user_id' => Auth::id()],
            $validated
        );

        return redirect()->route('housemates.index')->with('success', 'Your lifestyle profile and matching criteria have been successfully updated.');
    }
}
