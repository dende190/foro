<?php

namespace App\Livewire;

use Illuminate\Database\Eloquent\Model;
use Livewire\Component;

class Comment extends Component
{
    public Model $modelFather;
    public bool $showForm = false;
    public string $content = '';

    public function render()
    {
        return (
            view(
                'livewire.comment',
                ['comments' => $this->modelFather->comments]
            )
        );
    }

    public function changeFormVisibility() {
        $this->showForm = !$this->showForm;
    }

    public function add() {
        (
            $this
            ->validate(
                [
                    'content' => 'required|string|max:255',
                ]
            )
        );
        (
            $this
            ->modelFather
            ->comments()
            ->create(
                [
                    'content' => $this->content,
                    'user_id' => auth()->id(),
                ]
            )
        );

        $this->reset('showForm', 'content');
    }
}
