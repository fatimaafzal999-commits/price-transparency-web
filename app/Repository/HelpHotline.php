<?php 

namespace App\Repository;

use App\Models\HelpHotline as HH;
use App\Models\File;
use App\Models\HelpHotlineFile;
use App\Models\User;

class HelpHotline
{
    public function insert($request)
    {
        $helpHotline = new HH;
        $helpHotline->user_id = auth()->user()->id ?? 0;
        $helpHotline->type = $request->type;
        $helpHotline->detail = $request->detail ?? null;
        $helpHotline->phone_number = $request->phone_number;
        $helpHotline->save();

        if($request->hasFile('file')) {
            $file = $this->saveFile($request);

            $helpHotlineFile = new HelpHotlineFile;
            $helpHotlineFile->file_id = $file->id;
            $helpHotlineFile->help_hotline_id = $helpHotline->id;
            $helpHotlineFile->save();
        }

        return $helpHotline;
    }

    public function saveFile($request)
    {   
        $myFile = new File;
        $image = $request->file('file');
        $name = time().'.'.$image->getClientOriginalExtension();
        $destinationPath = public_path('/upload/files');
        $image->move($destinationPath, $name);
        $myFile->name = $image->getClientOriginalName();
        $myFile->path = '/upload/files/' . $name;
        $myFile->type = $image->getClientOriginalExtension();
        $myFile->user_id = auth()->user()->id ?? 0;
        $myFile->save();

        return $myFile;
    }

    public function renameFile($request) 
    {
        $file = File::where('id', decrypt($request->id))->where('user_id', auth()->user()->id)->first();
        if ($file) {
            $file->name = strip_tags($request->fileName);
            $file->save();
        }
        else {
            abort(404);
        }

        return $file;
    }

    public function getMyFiles()
    {
        return File::where('user_id', auth()->user()->id ?? 0)->get();
    }

    public function getMyFile($id)
    {
        return File::where('user_id', auth()->user()->id ?? 0)->where('id', $id)->first();
    }

    public function deleteFile($id)
    {
        File::where('id', $id)->where('user_id', auth()->user()->id)->delete($id);
    }

    public function getAllHelpQueries()
    {
        return HH::with([
            'user' => function($user) {
                $user->select('users.id', 'users.first_name', 'users.last_name');
            }, 
            'files' => function($files) {
                $files->select('files.id', 'files.path', 'files.name');
            }
        ])->get();
    }

    public function getAllHelpQueriesPaginated($limit)
    {
        return HH::with([
            'user' => function($user) {
                $user->select('users.id', 'users.first_name', 'users.last_name');
            }, 
            'files' => function($files) {
                $files->select('files.id', 'files.path', 'files.name');
            }, 
            'changedBy' => function($ch) {
                $ch->select('id', 'first_name', 'last_name');
            }
        ])->paginate($limit);
    }

    public function getallHelpQueriesAssignedPaginated($limit)
    {
        return HH::with([
            'user' => function($user) {
                $user->select('users.id', 'users.first_name', 'users.last_name');
            }, 
            'files' => function($files) {
                $files->select('files.id', 'files.path', 'files.name');
            }, 
            'changedBy' => function($ch) {
                $ch->select('id', 'first_name', 'last_name');
            }, 
            'assignedBy' => function($as) {
                $as->select('id', 'first_name', 'last_name');
            }, 
            'assignedTo' => function($as) {
                $as->select('id', 'first_name', 'last_name');
            }
        ])->where('assigned_by', '<>', null)->paginate($limit);
    }

    public function find($id)
    {
        return HH::with([
            'user' => function($user) {
                $user->select('users.id', 'users.first_name', 'users.last_name');
            }, 
            'files' => function($files) {
                $files->select('files.id', 'files.path', 'files.name');
            }, 
            'changedBy' => function($ch) {
                $ch->select('id', 'first_name', 'last_name');
            }, 
            'assignedBy' => function($as) {
                $as->select('id', 'first_name', 'last_name');
            }, 
            'assignedTo' => function($as) {
                $as->select('id', 'first_name', 'last_name');
            }
        ])->find($id);
    }

    public function getallHelpQueriesByAgent($agentId) 
    {
        return HH::where('status_changed_by', $agentId)->with([
            'user' => function($user) {
                $user->select('users.id', 'users.first_name', 'users.last_name');
            }, 
            'files' => function($files) {
                $files->select('files.id', 'files.path', 'files.name');
            }
        ])->get();
    }

    public function search($request) 
    {
        $x = $request->get('query');
        $type = $request->get('type') ?? null;
        $isId = false;

        if (!is_null($x)) {
            if ($x[0] == '#' || $x[0] == '0' || strtolower(substr($x, 0, 2)) == 'tk' || is_numeric($x) == 1) {
                $x = ltrim($x, '#TKtk0');
                $isId = true;
            }
        }
        

        return HH::with([
                    'user' => function($user) {
                        $user->select('users.id', 'users.first_name', 'users.last_name');
                    }, 
                    'files' => function($files) {
                        $files->select('files.id', 'files.path', 'files.name');
                    }, 
                    'changedBy' => function($ch) {
                        $ch->select('id', 'first_name', 'last_name');
                    }
                ])
                ->where(function($q) use ($type) {
                    if ($type == 'assigned') {
                        return $q->where('assigned_to', '<>', null);
                    }
                })
                ->where(function($q) use ($x, $isId) {
                    if ($isId) 
                        return $q->where('id', $x);
                    else 
                        return $q->whereHas('user', function($w) use ($x) {
                            return $w->where('first_name', 'LIKE', '%' . $x . '%')
                                    ->orWhere('last_name', 'LIKE', '%' . $x . '%');
                        });
                })
                ->get();
    }

    public function changeStatus($status, $helpHotlineId)
    {
        $hh = HH::find($helpHotlineId);
        if ($hh->status != 0) {
            return false;
        } 

        return HH::where('id', $helpHotlineId)->update([
            'status' => $status,
            'status_changed_by' => auth()->user()->id
        ]);
    }

    public function updatePrioty($request) 
    {
        return HH::where('id', $request->queryId)->update([
            'priorty' => $request->priorty,
            'status' => $request->status,
            'notes' => $request->notes
        ]);
    }

    public function agents()
    {
        return User::whereRoleIs('agent')->get();
    }

    public function assignToAgent($request)
    {
        return HH::where('id', $request->id)->update([
            'assigned_to' => $request->agentId,
            'assigned_by' => auth()->user()->id
        ]);
    }
}