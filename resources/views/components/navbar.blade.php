<div class="navbar">
   <div>home</div>
   <div>about</div>
   <div>contact us</div>
   <div>store</div>
   <div>{{ $msg }}</div>
</div>
<div>
	<h1>{{$msg}}</h1>
</div>

<style>
* {
	margin: 0;
	padding: 0;
	box-sizing: border-box;
}

.navbar{
	background-color: gray;
	color: white;
	display:flex;
	justify-content: start;
	gap: 20px;
	margin: 0%;
	padding: 2px;
	align-items:center;
}
</style>