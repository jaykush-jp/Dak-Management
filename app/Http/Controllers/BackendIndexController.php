<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Dak;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class BackendIndexController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today()->format('Y-m-d');
        $cacheKey = 'priority_days_decremented_' . $today;

        if (!\Cache::has($cacheKey)) {
            Dak::whereIn('status', ['Pending', 'In Progress'])
                ->whereNotNull('priority_days')
                ->decrement('priority_days', 1);

            \Cache::put($cacheKey, true, now()->endOfDay());
        }

        if (Auth::user()->role_id == 1) {

            $adminDaks = Dak::all()->count();
            $users = User::where('role_id', 2)->count();
            $pendingDaks = Dak::where('status', 'Pending')->count();
            $processingDaks = Dak::where('status', 'In Progress')->count();
            $completeDaks = Dak::where('status', 'Completed')->count();

            $overdueDaks = Dak::whereIn('status', ['Pending', 'In Progress'])
                ->whereNotNull('priority_days')
                ->where('priority_days', '<=', 0)
                ->count();

            // Priority Counts
            $urgentPriority = Dak::whereIn('status', ['Pending', 'In Progress'])
                ->whereBetween('priority_days', [1, 5])
                ->count();

            $chartData = [
                'Pending' => $pendingDaks,
                'In Progress' => $processingDaks,
                'Completed' => $completeDaks,
                'Overdue' => $overdueDaks,
            ];

            // ✅ NEW - Filtered table query
            $dakQuery = Dak::with(['user', 'histories.sender', 'histories.assignedUser']);

            if ($request->filled('source')) {
                $dakQuery->where('type', 'like', '%' . $request->source . '%');
            }
            if ($request->filled('user')) {
                $dakQuery->where('user_id', $request->user);
            }
            if ($request->filled('letter_number')) {
                $dakQuery->where('letter_number', 'like', '%' . $request->letter_number . '%');
            }
            if ($request->filled('date')) {
                $dakQuery->whereDate('received_date', $request->date);
            }
            if ($request->filled('status')) {
                if ($request->status === 'Overdue') {
                    $dakQuery->whereIn('status', ['Pending', 'In Progress'])
                        ->whereNotNull('priority_days')
                        ->where('priority_days', '<=', 0);
                } else {
                    $dakQuery->where('status', $request->status);
                }
            }
            if ($request->filled('subject')) {
                $dakQuery->where('subject', 'like', '%' . $request->subject . '%');
            }

            $hasFilters = $request->hasAny(['source', 'user', 'letter_number', 'date', 'status', 'subject']);

            $filteredDaks = $request->filled('source')
                || $request->filled('user')
                || $request->filled('letter_number')
                || $request->filled('date')
                || $request->filled('status')
                || $request->filled('subject');
            $filteredDaks = $dakQuery->latest()->get();

            $allUsers = User::all();

            return view('admin.index', compact('adminDaks', 'users', 'pendingDaks', 'completeDaks', 'overdueDaks', 'processingDaks', 'urgentPriority', 'chartData', 'filteredDaks', 'hasFilters', 'allUsers'));
        } elseif (Auth::user()->role_id == 2) {

            $userId = auth()->id();
            $userDaks = Dak::where('user_id', Auth::id())
                ->count();
            $userpendingDaks = Dak::where('status', 'Pending')->where('user_id', Auth::id())->count();
            $usercompleteDaks = Dak::where('status', 'Completed')->where('user_id', Auth::id())->count();
            $userProgressDaks = Dak::where('status', 'In Progress')->where('user_id', Auth::id())->count();

            $baseScope = function ($q) use ($userId) {
                $q->where('user_id', $userId)
                    ->orWhere(function ($sub) use ($userId) {
                        $sub->where('assigned_by', $userId)
                            ->where('status', '!=', 'Completed');
                    });
            };

            $userOverdueDaks = Dak::where($baseScope)
                ->whereIn('status', ['Pending', 'In Progress'])
                ->whereNotNull('priority_days')
                ->where('priority_days', '<=', 0)
                ->count();

            $userurgentPriority = Dak::where($baseScope)
                ->whereIn('status', ['Pending', 'In Progress'])
                ->whereBetween('priority_days', [1, 5])
                ->count();

            $userChartData = [
                'Pending' => $userpendingDaks,
                'In Progress' => $userProgressDaks,
                'Completed' => $usercompleteDaks,
                'Overdue' => $userOverdueDaks,
            ];

            // ✅ Filtered query with user scope
            $dakQuery = Dak::with(['user', 'histories.sender', 'histories.assignedUser'])->where($baseScope);

            if ($request->filled('source')) {
                $dakQuery->where('type', 'like', '%' . $request->source . '%');
            }
            if ($request->filled('letter_number')) {
                $dakQuery->where('letter_number', 'like', '%' . $request->letter_number . '%');
            }
            if ($request->filled('date')) {
                $dakQuery->whereDate('received_date', $request->date);
            }
            if ($request->filled('status')) {
                if ($request->status === 'Overdue') {
                    $dakQuery->whereIn('status', ['Pending', 'In Progress'])
                        ->whereNotNull('priority_days')
                        ->where('priority_days', '<=', 0);
                } else {
                    $dakQuery->where('status', $request->status);
                }
            }
            if ($request->filled('subject')) {
                $dakQuery->where('subject', 'like', '%' . $request->subject . '%');
            }

            $hasFilters = $request->hasAny(['source', 'user', 'letter_number', 'date', 'status', 'subject']);

            $filteredDaks = $dakQuery->latest()->get();

            return view('user.index', compact('userDaks', 'usercompleteDaks', 'userpendingDaks', 'userProgressDaks', 'userOverdueDaks', 'userurgentPriority', 'filteredDaks', 'hasFilters', 'userChartData'));
        }

        return redirect()->route('login');
    }

    public function profile()
    {
        $user = Auth::user();
        return view('admin.profile.profile', compact('user'));
    }

    public function profileUpdate(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|string|email',
            'mobile' => 'required',
            'dob' => 'nullable|date_format:Y-m-d|before:today',
            'gender' => 'nullable|in:male,female',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $data = $request->only(['name', 'email', 'mobile', 'dob', 'gender']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('avatar')) {
            $avatar = $request->file('avatar');
            $filename = time() . '.' . $avatar->getClientOriginalExtension();
            $avatar->move(public_path('uploads/avatars'), $filename);
            $data['avatar'] = $filename;
        }

        if ($user->email !== $request->email) {
            $data['email_verified_at'] = null;
        }

        $user->update($data);

        return redirect()->route('profile.view')->with('success', 'Profile updated successfully.');
    }
}
