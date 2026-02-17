<?php

namespace App\Services\V1;

use App\Models\V1\Ticket;
use App\Repositories\V1\SampleModelRepository;
use Illuminate\Database\Eloquent\Model;

class SampleService extends BaseService
{
    public function __construct(SampleModelRepository $repository)
    {
        parent::__construct($repository);
    }

    /**
     * Custom Business Logic for sample model Creation
     */
    public function createSample(array $data): Model
    {
        // Save the ticket using the repository
        $sample = $this->repository->create($data);

        // Business Logic: Auto-assign based on product_tier
        if ($data['product_tier'] === 'Gold') {
            $sample->update(['priority' => 'High', 'assigned_to' => 1]);
        }

        // Side Effects: Trigger events/notifications
        // event(new sampleCreated($sample));

        return $sample;
    }



    public function UploadAttachment(array $data)
    {
        if (isset($data['attachment'])) {
            // One line of code to handle the whole upload process
            $data['attachment_url'] = $this->uploadFile($data['attachment'], 'sample/attachments');
        }

        return $this->repository->create($data);
    }
}
