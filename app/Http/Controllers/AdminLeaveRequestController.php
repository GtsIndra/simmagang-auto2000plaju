<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;

class AdminLeaveRequestController extends Controller
{
    private function authorizeAdmin(): void
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
    }

    public function show(LeaveRequest $leaveRequest)
    {
        $this->authorizeAdmin();

        $leaveRequest->load(['user']);

        return view('admin.attendance-request-show', compact('leaveRequest'));
    }

    public function destroy(LeaveRequest $leaveRequest)
    {
        $this->authorizeAdmin();

        if ($leaveRequest->proof_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($leaveRequest->proof_path);
        }

        $leaveRequest->delete();

        return redirect()
            ->route('admin.attendance')
            ->with('success', 'Pengajuan berhasil dihapus.');
    }
}

