<?php

namespace App\Http\Controllers;

use App\Models\Logbook;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class SupervisorLogbookController extends Controller
{
    /**
     * Daftar karyawan beserta statistik logbook mereka.
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'employee');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('division')) {
            $query->where('division', $request->division);
        }

        $allEmployees = $query->orderBy('name')->get();
        $employeeIds = $allEmployees->pluck('id');

        $logbookStats = Logbook::selectRaw(
            "user_id,
             COUNT(*) as total_count,
             SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count,
             SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved_count,
             SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected_count"
        )
            ->whereIn('user_id', $employeeIds)
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        $allEmployees->each(function ($employee) use ($logbookStats) {
            $stat = $logbookStats->get($employee->id);
            $employee->total_logbooks_count = (int) ($stat->total_count ?? 0);
            $employee->pending_logbooks_count = (int) ($stat->pending_count ?? 0);
            $employee->approved_logbooks_count = (int) ($stat->approved_count ?? 0);
            $employee->rejected_logbooks_count = (int) ($stat->rejected_count ?? 0);
        });

        $sorted = $allEmployees->sortBy([
            ['pending_logbooks_count', 'desc'],
            ['name', 'asc'],
        ])->values();

        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $employees = new LengthAwarePaginator(
            $sorted->forPage($currentPage, $perPage)->values(),
            $sorted->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        // Ambil daftar divisi untuk filter
        $divisions = User::where('role', 'employee')->whereNotNull('division')->pluck('division')->unique()->sort()->values();

        return view('supervisor.logbooks.index', compact('employees', 'divisions'));
    }

    /**
     * Detail semua logbook dari satu karyawan.
     */
    public function employeeDetail(User $user)
    {
        abort_unless($user->role === 'employee', 404);

        $logbooks = $user->logbooks()
            ->latest('date')
            ->latest('id')
            ->get();

        $total    = $logbooks->count();
        $approved = $logbooks->where('status', 'approved')->count();
        $rejected = $logbooks->where('status', 'rejected')->count();
        $pending  = $logbooks->where('status', 'pending')->count();
        
        $latestApproved = $logbooks->where('status', 'approved')->whereNotNull('progress')->sortByDesc('date')->sortByDesc('id')->first();
        $progress = $latestApproved ? (int) $latestApproved->progress : 0;

        return view('supervisor.logbooks.employee-detail', compact(
            'user', 'logbooks', 'total', 'approved', 'rejected', 'pending', 'progress'
        ));
    }

    /**
     * Approve / Reject satu logbook.
     */
    public function review(Request $request, Logbook $logbook)
    {
        $validated = $request->validate([
            'decision'    => 'required|in:approved,rejected',
            'review_note' => 'nullable|string|max:2000',
        ]);

        $logbook->update([
            'status'      => $validated['decision'],
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
            'review_note' => $validated['review_note'] ?? null,
        ]);

        $action = $validated['decision'] === 'approved' ? 'diapprove' : 'direject';
        return back()->with('success', "Logbook berhasil {$action}.");
    }
}