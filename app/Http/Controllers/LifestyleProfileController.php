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
        $myProfile = LifestyleProfile::with('property')->where('user_id', Auth::id())->first();

        // Retrieve verified listings for the selection dropdown
        $verifiedProperties = Property::where('status', 'verified')->get();

        $candidates = collect();

        if ($myProfile) {
            // Strict institutional same-gender isolation policy
            $rawCandidates = LifestyleProfile::with(['user', 'property.landlord'])
                ->where('user_id', '!=', Auth::id())
                ->where('gender', $myProfile->gender)
                ->get();

            // Multi-Criteria Weighted Scoring Model (WSM) Weights (Total = 100%)
            $weights = [
                'smoking'     => 20,
                'sleeping'    => 15,
                'cleanliness' => 15,
                'study'       => 15,
                'ac'          => 10,
                'guest'       => 10,
                'cooking'     => 10,
                'transport'   => 5,
            ];

            $candidates = $rawCandidates->map(function ($c) use ($myProfile, $weights) {
                $score = 0;
                $details = [];

                // 1. Smoking / Vaping Policy
                $smokingMatch = ($myProfile->smoking_vaping === $c->smoking_vaping);
                if ($smokingMatch) {
                    $score += $weights['smoking'];
                }
                $details['smoking'] = [
                    'status' => $smokingMatch ? 'Match' : 'Conflict',
                    'label'  => $c->smoking_vaping === 'strictly_no' ? 'Non-Smoker' : 'Smoker / Vaper',
                ];

                // 2. Sleeping Routine
                $sleepingMatch = ($myProfile->sleeping_routine === $c->sleeping_routine);
                if ($sleepingMatch) {
                    $score += $weights['sleeping'];
                }
                $details['sleeping'] = [
                    'status' => $sleepingMatch ? 'Match' : 'Conflict',
                    'label'  => $c->sleeping_routine === 'early_bird' ? 'Early Bird (<12 AM)' : 'Night Owl (>12 AM)',
                ];

                // 3. Cleanliness Level
                $cleanMatch = ($myProfile->cleanliness_level === $c->cleanliness_level);
                if ($cleanMatch) {
                    $score += $weights['cleanliness'];
                }
                $details['cleanliness'] = [
                    'status' => $cleanMatch ? 'Match' : 'Conflict',
                    'label'  => ucfirst($c->cleanliness_level) . ' Hygiene',
                ];

                // 4. Study Environment
                $studyMatch = ($myProfile->study_environment === $c->study_environment);
                if ($studyMatch) {
                    $score += $weights['study'];
                }
                $details['study'] = [
                    'status' => $studyMatch ? 'Match' : 'Conflict',
                    'label'  => $c->study_environment === 'silent' ? 'Silent Study' : 'Ambient Music OK',
                ];

                // 5. Air-Cond / Electricity Split
                $acMatch = ($myProfile->ac_usage === $c->ac_usage);
                if ($acMatch) {
                    $score += $weights['ac'];
                }
                $details['ac'] = [
                    'status' => $acMatch ? 'Match' : 'Conflict',
                    'label'  => $c->ac_usage === 'aircond_shared' ? 'Air-Cond User' : 'Fan Only (Saver)',
                ];

                // 6. Guest Policy
                $guestMatch = ($myProfile->guest_policy === $c->guest_policy);
                if ($guestMatch) {
                    $score += $weights['guest'];
                }
                $details['guest'] = [
                    'status' => $guestMatch ? 'Match' : 'Conflict',
                    'label'  => $c->guest_policy === 'same_gender' ? 'Same-Gender Guests' : 'No Guests Policy',
                ];

                // 7. Cooking Habits
                $cookingMatch = ($myProfile->cooking_habit === $c->cooking_habit);
                if ($cookingMatch) {
                    $score += $weights['cooking'];
                }
                $details['cooking'] = [
                    'status' => $cookingMatch ? 'Match' : 'Conflict',
                    'label'  => $c->cooking_habit === 'frequent' ? 'Cooks Daily' : 'Dines Out / Light',
                ];

                // 8. Campus Commute
                $transportMatch = ($myProfile->transport_mode === 'own_transport' || $c->transport_mode === 'own_transport');
                if ($transportMatch) {
                    $score += $weights['transport'];
                }
                $details['transport'] = [
                    'status' => $transportMatch ? 'Match' : 'Conflict',
                    'label'  => $c->transport_mode === 'own_transport' ? 'Own Transport' : 'Needs Carpool',
                ];

                $c->compatibility_score = $score;
                $c->match_details = $details;

                return $c;
            })->sortByDesc('compatibility_score');
        }

        return view('student.housemates', compact('myProfile', 'candidates', 'verifiedProperties'));
    }

    /**
     * Store or update user lifestyle profile.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_id'       => ['nullable', 'exists:properties,id'],
            'gender'            => ['required', 'in:male,female'],
            'course_code'       => ['required', 'string', 'max:20'],
            'part_number'       => ['required', 'integer', 'min:1', 'max:10'],
            'roommates_needed'  => ['required', 'integer', 'min:1', 'max:10'],
            'target_unit'       => ['required', 'string', 'max:255'],
            'sleeping_routine'  => ['required', 'in:early_bird,night_owl'],
            'cleanliness_level' => ['required', 'in:strict,moderate'],
            'smoking_vaping'    => ['required', 'in:strictly_no,yes'],
            'guest_policy'      => ['required', 'in:same_gender,no_guests'],
            'study_environment' => ['required', 'in:silent,moderate'],
            'transport_mode'    => ['required', 'in:own_transport,need_carpool'],
            'cooking_habit'     => ['required', 'in:frequent,light_dining_out'],
            'ac_usage'          => ['required', 'in:aircond_shared,fan_minimal'],
        ]);

        if (!empty($validated['property_id'])) {
            $selectedProperty = Property::find($validated['property_id']);
            if ($selectedProperty) {
                $validated['target_unit'] = $selectedProperty->title;
            }
        }

        LifestyleProfile::updateOrCreate(
            ['user_id' => Auth::id()],
            $validated
        );

        return redirect()->route('housemates.index')->with('success', 'Your lifestyle profile and matching criteria have been successfully updated.');
    }
}
