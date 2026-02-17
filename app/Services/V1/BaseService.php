<?php

namespace App\Services\V1;

use App\Repositories\V1\BaseRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

abstract class BaseService
{
    protected $repository;

    /**
     * Inject the specific repository into the service
     * The service requires a Repository to function. By injecting BaseRepository into the constructor, the service gains access to all your database methods (find, create, query, etc.).
     */
    public function __construct(BaseRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Proxy to the repository for basic queries
     * This is a PHP "magic method." It acts as a proxy between the Service and the Repository.
     * If you call a method on the Service that doesn't exist (like all() or find()), PHP automatically triggers __call().
     * It takes that method name and passes it directly to the Repository.
     * You don't have to manually rewrite every single CRUD method in your Service. It "borrows" them  from the Repository automatically.
     */
    public function __call($method, $arguments)
    {
        return $this->repository->{$method}(...$arguments);
    }


    /**
     * The Standard: Secure UUID Upload
     * Completely renames the file to a UUID to prevent IDOR and collisions.
     */
    protected function uploadFile(UploadedFile $file, string $folder = 'uploads', string $disk = 'public'): string
    {
        // Get the original extension (e.g., pdf, png)
        $extension = $file->getClientOriginalExtension();

        // Generate a unique UUID name (e.g., 550e8400-e29b-41d4-a716-446655440000.pdf)
        $fileName = (string) Str::uuid() . '.' . $extension;

        // Store the file
        $path = $file->storeAs($folder, $fileName, $disk);

        // Return the full URL for the Database
        return Storage::url($path);
    }


    
    /**
     * Advanced Upload: Returns both the UUID path AND the original name
     * Use this if your DB table has 'file_path' and 'original_name' columns.
     */
    protected function uploadWithMetadata(UploadedFile $file, string $folder = 'uploads'): array
    {
        return [
            'original_name' => $file->getClientOriginalName(),
            'file_url'      => $this->uploadFile($file, $folder),
            'mime_type'     => $file->getMimeType(),
            'size'          => $file->getSize(), // in bytes
        ];
    }
}
