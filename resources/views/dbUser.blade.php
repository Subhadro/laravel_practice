<div>
    <h1>dbUser</h1>
    @foreach ($users as $user)
        <div>
            <p>ID: {{ $user->id }}</p>
            <p>Name: {{ $user->name }}</p>
            <p>Email: {{ $user->email }}</p>
        </div>
        <hr>
    @endforeach
</div>
