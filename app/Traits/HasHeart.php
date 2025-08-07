<?php

namespace App\Traits;

use App\Models\Heart;

trait HasHeart {

    public function hearts() {
        return $this->morphMany(Heart::class, 'heartable');
    }

    public function isLiked() {
        if ($this->relationLoaded('hearts')) {
            return $this->hearts->isNotEmpty();
        }

        return $this->hearts()->where('user_id', 1)->exists();
    }

    public function doLike() {
        return $this->hearts()->create(['user_id' => auth()->id()]);
    }

    public function doDislike() {
        return $this->hearts()->where('user_id', 1)->delete();
    }

}
