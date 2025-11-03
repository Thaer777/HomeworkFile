<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FirstController extends Controller
{
  public function checkUserName()
  {
   // return response()->json(['message' => 'Login successful'], 200);
    $user_name = request()->query('user_name');
    if(!isset($user_name))
    {
            return response()->json(['message' => 'user_name is required'], 200);
    }
    $fileContent = file_get_contents(public_path('json_file.json'));
    $data = json_decode($fileContent, true);
    if(!in_array($user_name, $data))
    {
            return response()->json(['message' => 'Invalid user_name'], 200);
    }
    return response()->json(['message' => 'Valid user_name'], 200);
  }
    public function getAllName()
    {
        $fileContent = file_get_contents(public_path('json_file.json'));
        $data = json_decode($fileContent,true);
        $name = array_map(function($item){
        return strtoupper($item['name']);
        },$data);


    return response()->json(['names' => $name], 200);
    }

public function checkProfileExsit(Request $request)
{
    $validatedData = $request->validate([
        'name' => 'required|string',
        'email' => 'required|email',
        'phone' => 'required|string',
    ]);
  $name = $validatedData['name'];
    $email = $validatedData['email'];
    $phone = $validatedData['phone'];
    $fileContent = file_get_contents(public_path('profile.json'));
    $data = json_decode($fileContent, true);
    $hasExisting = false;
    foreach ($data as $item) {
     if($item['email']==$email||$item['phone']==$phone)
     {
        $hasExisting = true;
        break;
     }
    }
    if($hasExisting){
     $fileName = 'imported_profile.json';
     $newProfile = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
     ];
     file_put_contents(public_path($fileName), json_encode($newProfile));
             return response()->json([
            'message' => '✅ Success: JSON file created (existing email or phone found)',
            'file' => $fileName
        ], 200);
    }

            return response()->json([
        'message' => '❌ No existing email or phone found. File not created.'
    ], 422);
    
}

}
