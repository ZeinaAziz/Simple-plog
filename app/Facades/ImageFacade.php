<?php
namespace App\Facades;

use Illuminate\Support\Facades\Facade;
/**
 * @method static array store($file, string $folder = 'images', bool $isPublic = false)
 * @method static ?string getPublicUrl(string $path)
 * @method static bool delete(?string $path)
 * @method static array replace(?string $oldPath, $newFile, string $folder = 'images', bool $isPublic = false)
 *
 * @see \App\Services\V1\FileUpload\ImageService
 */
class ImageFacade extends Facade
{
    // تحديد الـ accessor للخدمة المسجلة في الـ Service Container
    protected static function getFacadeAccessor()
    {
        return 'Image'; // Name of service in Service Container (AppServiceProvider)
        // return ImageService::class;
    }
}


// getFacadeAccessor()
//    Service Container  يقوم بإرجاع الاسم الذي سنستخدمه للوصول إلى الخدمة في الـ 
// (الذي سيكون 'image' في هذه الحالة).



// use ImageService;

// ImageService::store($request->file('avatar'), 'avatars', true);

// ImageService::delete($user->avatar_path);
// $newImage = ImageService::replace($user->avatar_path, $request->file('avatar'), 'avatars', true);