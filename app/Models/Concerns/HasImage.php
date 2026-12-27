<?php

namespace App\Models\Concerns;

use App\Support\Media;

trait HasImage
{
    public function getImageUrlAttribute(): ?string
    {
        return Media::url($this->image);
    }
}
