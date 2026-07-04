<?php

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new class extends Component {
    public $postId;
    public $test;
    public $title = 'Edit';

    public function mount($id = null): void
    {
        $this->postId = $id;
        $this->test = '111!!!';
    }

    #[Computed]
    public function users()
    {
        return [
            ['name' => 'John', 'age' => 26],
            ['name' => 'Jack', 'age' => 35],
        ];
    }


    public function render(): View
    {
        return $this->view([
            'param1' => '222!!!',
            'param2' => '333!!!',
        ])->title($this->title);
    }
};
?>

<div>
    <h3>Hello from post.edit!</h3>
    <p>Post ID: {{$postId}}</p>
    <p>Test: {{$test}}</p>
    <p>Param_1: {{$param1}}</p>
    <p>Param_2: {{$param2}}</p>
    <button wire:click="$refresh">Refresh</button>

    <div>
        @foreach($this->users as $user)
            Name: {{$user['name']}}, Age: {{$user['age']}}<br>
        @endforeach
    </div>

</div>
