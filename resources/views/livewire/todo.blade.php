<div>
    <input type="text" wire:model="todo" placeholder="Add a new todo" class="border p-2 mb-4">
    <button wire:click="addTodo" class="bg-blue-500 text-white p-2 mb-4">Add Todo</button>
    <ul class="list-disc pl-5">
        @foreach($todos as $todo)
            <li class="mb-2">
                <span>{{ $todo}} </span>
                <button wire:click="removetodo('{{ $todo }}')" class="bg-red-500 text-white p-1">Remove</button>
        </li>
        @endforeach
        
</div>
