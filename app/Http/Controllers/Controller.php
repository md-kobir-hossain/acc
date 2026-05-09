<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

     protected function uploadFile($file, $directory = 'uploads/documents', $oldFilePath = null)
    {
        if (!$file) {
            return $oldFilePath;
        }
 
 
 
 
        if ($oldFilePath && file_exists(public_path($oldFilePath))) {
            unlink(public_path($oldFilePath));
        }
 
        // Original name without extension
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
 
 
        $safeName = \Illuminate\Support\Str::slug($originalName);
 
 
        $extension = strtolower($file->getClientOriginalExtension());
 
 
        $uniqueFileName = $safeName . '-' . uniqid() . '.' . $extension;
 
 
        // $directory = '../../' . $directory;
        $file->move(public_path($directory), $uniqueFileName);
 
 
        return $directory . '/' . $uniqueFileName;
    }
}
