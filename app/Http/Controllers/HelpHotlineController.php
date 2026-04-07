<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Repository\HelpHotline;

use App\Rules\PhoneNumber;

use Session;
use Auth;

class HelpHotlineController extends Controller
{
    protected $helpHotline;
    public function __construct(HelpHotline $hh)
    {
        $this->helpHotline = $hh;
    }

    public function index($type = null)
    {
        if (!Auth::check()) return redirect('/');

        $files = $this->helpHotline->getMyFiles();   
        return view('pages.help-hotline')->with([
            'files' => $files,
            'type' => $type
        ]);
    }

    public function getFileName($id) {
        $id = decrypt($id);
        if (is_numeric($id)) {
            $file = $this->helpHotline->getMyFile($id);  
            if (!is_null($file)) {
                return response()->json($file->name, 200);
            } 
        }

        return '';
    }

    public function submit(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'phone_number' => ['required', new PhoneNumber],
            'file' => 'nullable|mimes:jpeg,pdf,png,jpg,docx,xlsx,doc|max:10240'
        ]);

        $helpHotline = $this->helpHotline->insert($request);
        // dd($helpHotline);

        Session::flash('message','Request has been sent successfully');
        return redirect()->route('hh.index', $request->type);

    }

    public function myFiles()
    {
        $files = $this->helpHotline->getMyFiles();   
        return view('pages.files')->with([
            'files' => $files
        ]);
    }

    public function deleteFiles(Request $request) 
    {
        if (isset($request->fileId)) {
            foreach($request->fileId as $fileId) {
                $this->helpHotline->deleteFile($fileId);
            }
        }
        else {
            Session::flash('error', 'Please, select some files to delete files');
            return redirect()->back();
        }
        
        Session::flash('message','Files has been deleted successfully');
        return redirect()->back();
    }

    public function saveFile(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:jpeg,pdf,png,jpg,docx,xlsx,doc|max:10240'
        ]);

        $this->helpHotline->saveFile($request);
        Session::flash('message','File has been saved successfully');
        return redirect()->back();
    }

    public function rename(Request $request)
    {
        $this->helpHotline->renameFile($request);
        Session::flash('message', 'File has been renamed successfully');
        return redirect()->back();
    }

    
}