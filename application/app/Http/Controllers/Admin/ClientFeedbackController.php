<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClientFeedbackRequest;
use App\Models\ClientFeedback;
use Illuminate\Http\Request;

class ClientFeedbackController extends Controller
{
    public function index(Request $request)
    {
        $pageTitle = 'Client Feedback';
        $activeStatus = (string) $request->get('status', 'all');

        if (!in_array($activeStatus, ['all', 'approved', 'pending'], true)) {
            $activeStatus = 'all';
        }

        $summary = ClientFeedback::query()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('COALESCE(SUM(CASE WHEN is_approved = 1 THEN 1 ELSE 0 END), 0) as approved_count')
            ->selectRaw('COALESCE(SUM(CASE WHEN is_approved = 0 THEN 1 ELSE 0 END), 0) as pending_count')
            ->first();

        $stats = [
            'all' => (int) $summary->total,
            'approved' => (int) $summary->approved_count,
            'pending' => (int) $summary->pending_count,
        ];

        $feedback = ClientFeedback::query()
            ->when($activeStatus === 'approved', fn ($query) => $query->approved())
            ->when($activeStatus === 'pending', fn ($query) => $query->where('is_approved', false))
            ->orderBy('is_approved')
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.client_feedback.index', compact('pageTitle', 'feedback', 'stats', 'activeStatus'));
    }

    public function edit($id)
    {
        $pageTitle = 'Edit Client Feedback';
        $feedback = ClientFeedback::findOrFail($id);

        return view('admin.client_feedback.edit', compact('pageTitle', 'feedback'));
    }

    public function update(ClientFeedbackRequest $request, $id)
    {
        $request->validate(['is_approved' => 'required|boolean']);
        $feedback = ClientFeedback::findOrFail($id);
        $feedback->fill($request->validated());
        $feedback->is_approved = $request->boolean('is_approved');
        $feedback->save();

        return redirect()->route('admin.client-feedback.index')
            ->withNotify([['success', 'Feedback updated successfully']]);
    }

    public function approve($id)
    {
        $feedback = ClientFeedback::findOrFail($id);
        $feedback->is_approved = true;
        $feedback->save();

        return back()->withNotify([['success', 'Feedback approved successfully']]);
    }

    public function destroy($id)
    {
        ClientFeedback::findOrFail($id)->delete();

        return back()->withNotify([['success', 'Feedback deleted successfully']]);
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:client_feedback,id',
        ]);

        $count = ClientFeedback::whereIn('id', $request->ids)->delete();

        return back()->withNotify([['success', "{$count} feedback item(s) deleted successfully"]]);
    }

    public function bulkApprove(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:client_feedback,id',
        ]);

        $count = ClientFeedback::whereIn('id', $request->ids)->update(['is_approved' => true]);

        return back()->withNotify([['success', "{$count} feedback item(s) approved successfully"]]);
    }
}
