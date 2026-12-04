<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReportFilterRequest;
use App\Models\ReviewReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(ReportFilterRequest $request): View
    {
        $status = $request->validated('status');
        $reports = ReviewReport::with(['user', 'review' => fn ($query) => $query->withTrashed()->with(['user', 'media'])])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.reports.index', compact('reports', 'status'));
    }

    public function update(ReportFilterRequest $request, ReviewReport $report): RedirectResponse
    {
        $this->authorize('update', $report);
        $status = $request->validated('status');
        abort_if(! in_array($status, ['resolved', 'dismissed'], true), 422);
        $report->update(['status' => $status]);

        return back()->with('success', 'Le signalement a été mis à jour.');
    }
}
