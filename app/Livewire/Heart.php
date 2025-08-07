<?php

namespace App\Livewire;

use Illuminate\Database\Eloquent\Model;
use Livewire\Component;

class Heart extends Component
{

    public Model $modelFather;

    public function render()
    {
        return (
            view('livewire.heart', ['isLiked' => $this->modelFather->isLiked()])
        );
    }

    public function doLike() {
        $modelFather = $this->modelFather;
        if ($modelFather->isLiked()) {
            $modelFather->doDislike();
            return;
        }

        $modelFather->doLike();
    }
}
