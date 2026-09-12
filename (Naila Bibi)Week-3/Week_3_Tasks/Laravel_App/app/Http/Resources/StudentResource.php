<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     * Day 19: API Resources - Clean response format for Student
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'name'          => $this->name,
            'email'         => $this->email,
            'age'           => (int) $this->age,
            'profile_image' => $this->profile_image
                ? asset('storage/' . $this->profile_image)
                : null,
            // Day 19: Relationship - Include course details when loaded
            'course'        => $this->whenLoaded('course', function () {
                return new CourseResource($this->course);
            }),
            'created_at'    => $this->created_at?->toDateTimeString(),
            'updated_at'    => $this->updated_at?->toDateTimeString(),
        ];
    }
}
