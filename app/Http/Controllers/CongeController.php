<?php

namespace App\Http\Controllers;

use App\Models\Conge;
use App\Services\CongeService;
use App\Services\NotificationService;
use App\Http\Requests\Conge\StoreCongeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CongeController extends Controller
{
    public function __construct(
        protected CongeService $congeService,
        protected NotificationService $notificationService
    ) {}

    /**
     * Display a listing of leave requests (history).
     */
    public function index()
    {
        $conges = $this->congeService->getLeaveHistoryForAuthUser();
        return view('conges.index', compact('conges'));
    }

    /**
     * Show the form for creating a leave request.
     */
    public function create()
    {
        return view('conges.create');
    }

    /**
     * Store a new leave request.
     */
    public function store(StoreCongeRequest $request)
    {
        try {
            $conge = $this->congeService->createLeaveRequest($request->validated(), auth()->user()->employee);
            $this->notificationService->notifyManagersOfNewLeave($conge);
            
            return redirect()->route('conges.index')->with('success', 'Leave request submitted successfully.');
        } catch (\Exception $e) {
            Log::error('Error submitting leave: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Failed to submit leave request.']);
        }
    }

    /**
     * Display the leave request details.
     */
    public function show(Conge $conge)
    {
        return view('conges.show', compact('conge'));
    }

    /**
     * Approve or reject a leave request.
     */
    public function updateStatus(Request $request, Conge $conge)
    {
        $request->validate(['status' => 'required|in:approved,rejected']);
        
        try {
            $this->congeService->updateLeaveStatus($conge, $request->status, auth()->user());
            $this->notificationService->notifyEmployeeOfLeaveStatus($conge);
            
            return redirect()->route('conges.show', $conge)->with('success', 'Leave status updated successfully.');
        } catch (\Exception $e) {
            Log::error('Error updating leave status: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to update leave status.']);
        }
    }
}
