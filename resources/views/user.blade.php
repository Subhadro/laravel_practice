<h1>view page with {{  $name }}</h1>
@if ($userArray[0])
		<h2>user array</h2>
		<p>{{ $userArray[0] }}</p>
@endif
@for ($i = 0; $i < count($userArray); $i++)
	<p>{{ $userArray[$i] }}</p>
@endfor