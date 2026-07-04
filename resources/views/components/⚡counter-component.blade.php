<?php

use Livewire\Component;

new class extends Component {
    public $name = 'John';
    public $age;
    protected $cat = 'Murz';

    public function mount($name = '', $age = null)
    {
        $this->name = $name;
        $this->age = $age;
    }


};
?>

<div>
    <h1>Hello world!</h1>
    <p>Name: {{$name}}</p>
    <p>Age: {{$age}}</p>
    <p>Cat: {{$this->cat}}</p>
</div>

<style>
    h1, p {
        color: #fafafa;
    }
</style>
