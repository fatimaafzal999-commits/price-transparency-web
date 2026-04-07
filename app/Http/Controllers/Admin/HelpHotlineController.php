<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Toastr;

use App\Repository\HelpHotline;

class HelpHotlineController extends Controller
{
    public function __construct(HelpHotline $hh)
    {
        $this->helpHotline = $hh;
    }

    public function index(Request $request)
    {
        $agent = $request->route('agent');

        if (!is_null($agent)) {
            $helpQueries = $this->helpHotline->getallHelpQueriesByAgent($agent);
        }
        else {
            $helpQueries = $this->helpHotline->getallHelpQueriesPaginated(15);
        }

        $agents = $this->helpHotline->agents();

        return view('admin.requests.index')->with([
            'helpQueries' => $helpQueries,
            'agents' => $agents
        ]);
    }

    public function indexAssignedByAdmin()
    {
        $helpQueries = $this->helpHotline->getallHelpQueriesPaginated(15);

        return view('admin.requests.assigned')->with([
            'helpQueries' => $helpQueries
        ]);
    }

    public function ajaxAssignedByAdmin()
    {
        $helpQueries = $this->helpHotline->getallHelpQueriesAssignedPaginated(15);
        return response()->json($helpQueries, 200);
    }

    public function indexAjax()
    {
        $helpQueries = $this->helpHotline->getallHelpQueriesPaginated(15);
        return response()->json($helpQueries, 200);
    }

    public function changeStatus(Request $request)
    {
        $status = $request->route('status');
        $helpHotlineId = $request->route('helpId');

        $resp = $this->helpHotline->changeStatus($status, $helpHotlineId);
        if (!$resp) {
            Toastr::error('Status has been already updated. You cannot change status again');
            return redirect()->back();
        }

        Toastr::success('Status Changed', 'Congrats, Status changed successfully');
        return redirect()->back();
    }

    public function update(Request $request)
    {
        $request->validate([
            'priorty' => 'required|string',
            'notes' => 'nullable|string',
            'queryId' => 'required|numeric'
        ]);

        $this->helpHotline->updatePrioty($request);
        Toastr::success('Updated', 'Ticket record has been updated successfully');
        return redirect()->back();
    }

    public function ajaxSearch(Request $request)
    {
        $data = $this->helpHotline->search($request);
        return response()->json($data, 200);
    }

    public function find(Request $request)
    {
        $id = $request->route('id');
        $data = $this->helpHotline->find($id);
        return response()->json($data, 200);
    }

    public function assignToAgent(Request $request)
    {
        if (!auth()->user()->hasRole('administrator')) {
            abort(403);
        }

        $this->helpHotline->assignToAgent($request);
        Toastr::success('Assigned', 'Ticket has been assigned successfully');
        return redirect()->back();
    }

}
