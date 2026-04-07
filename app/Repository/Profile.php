<?php 

namespace App\Repository;

class Profile
{
    public function update($request)
    {
        $user = auth()->user();
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->phone_number = $request->phone_number;
        $user->insurance = $request->insurance;

        if($request->hasFile('picture')) {
            $this->saveProfile($request);
        }

        $user->save();
        return $user;
    }

    public function saveProfile($request)
    {   
        $image = $request->file('picture');
        $name = time().'.'.$image->getClientOriginalExtension();
        $destinationPath = public_path('/upload/profiles');
        $image->move($destinationPath, $name);
       
        $user = auth()->user();
        $user->picture = ('/upload/profiles/' . $name);
        $user->save();
        
        return ('/upload/profiles/' . $name);
    }
}