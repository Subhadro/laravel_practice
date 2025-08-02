{{-- {{ url()->full() }}
<br>
{{url()->previous()}} --}}
<div class="form-css">
    <form action="login" method="post">
			@csrf
			<label for="name">Name:</label>
			<input value="{{old('name')}}" type="text" name="name" id="" class={{($errors->first('name'))?'input-error' :""}}>
			@error('name')
				<span style="color: red;">{{ $message }}</span>
			@enderror
			<label for="password">Password:</label>
			<input type="text" name="password" id="" class="{{ ($errors->first('password')) ? 'input-error' : '' }}">
			@error('password')
				<span style="color: red;">{{ $message }}</span>
			@enderror
			<label for="email">Email:</label>
			<input value="{{old('email')}}" type="text" name="email" id="" class="{{ ($errors->first('email')) ? 'input-error' : '' }}">
			@error('email')
				<span style="color: red;">{{ $message }}</span>
			@enderror
			<div>
				<label>Skill:</label>
				<label><input type="radio" name="skill" value="tennis"> Tennis</label>
				<label><input type="radio" name="skill" value="football"> Football</label>
				<label><input type="radio" name="skill" value="chess"> Chess</label>
			</div>
			<button type="submit">Submit</button>
		</form>
		
		@if(isset($data))
			@foreach ($data as $firstname=>$item)
				@if ($firstname != '_token')
					<h3>{{$firstname}}: {{$item}}</h3>
				@endif
			@endforeach
		@endif
</div>
<style>
.form-css {
	background-color: lightgray;
	padding: 20px;
	border-radius: 5px;
}

.form-css form {
	display: flex;
	flex-direction: column;
	gap: 10px;
}

.form-css input {
	padding: 8px;
	border: 1px solid #ccc;
	border-radius: 3px;
}

.form-css button {
	padding: 10px;
	background-color: #007bff;
	color: white;
	border: none;
	border-radius: 3px;
	cursor: pointer;
}
.form-css .input-error {
	outline: 2px solid red;
}
</style>